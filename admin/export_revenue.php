<?php
/**
 * Xuất thống kê doanh thu: Excel (CSV) hoặc PDF (trang in).
 * GET: format=excel|pdf, filter, date, month_num, year_for_month, year (giống statistics.php)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/helper.php';

requireAdmin();

$format = isset($_GET['format']) ? strtolower($_GET['format']) : '';
if (!in_array($format, ['excel', 'csv', 'pdf'], true)) {
    header('Location: statistics.php');
    exit;
}

$db = new Database();
$conn = $db->connect();

$revenue_filter = $_GET['filter'] ?? 'day';
$revenue_result = null;

if (in_array($revenue_filter, ['day', 'month', 'year'], true)) {
    if ($revenue_filter === 'day') {
        $date = $_GET['date'] ?? date('Y-m-d');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $stmt = $conn->prepare("SELECT SUM(total_price) as s, COUNT(*) as c FROM orders WHERE status = 'completed' AND DATE(created_at) = ?");
            $stmt->bind_param('s', $date);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $revenue_result = [
                'label' => 'Doanh thu ngày ' . date('d/m/Y', strtotime($date)),
                'revenue' => (float)($row['s'] ?? 0),
                'orders_count' => (int)($row['c'] ?? 0),
                'details' => []
            ];
            $res = $conn->prepare("SELECT id, total_price, created_at FROM orders WHERE status = 'completed' AND DATE(created_at) = ? ORDER BY created_at DESC");
            $res->bind_param('s', $date);
            $res->execute();
            $rs = $res->get_result();
            while ($r = $rs->fetch_assoc()) { $revenue_result['details'][] = $r; }
        }
    } elseif ($revenue_filter === 'month') {
        $year_m = $_GET['year_for_month'] ?? date('Y');
        $month_m = $_GET['month_num'] ?? date('n');
        $ym = (preg_match('/^\d{4}$/', $year_m) && (int)$month_m >= 1 && (int)$month_m <= 12)
            ? $year_m . '-' . str_pad((int)$month_m, 2, '0', STR_PAD_LEFT) : date('Y-m');
        $stmt = $conn->prepare("SELECT SUM(total_price) as s, COUNT(*) as c FROM orders WHERE status = 'completed' AND DATE_FORMAT(created_at, '%Y-%m') = ?");
        $stmt->bind_param('s', $ym);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $revenue_result = [
            'label' => 'Doanh thu tháng ' . date('m/Y', strtotime($ym . '-01')),
            'revenue' => (float)($row['s'] ?? 0),
            'orders_count' => (int)($row['c'] ?? 0),
            'details' => []
        ];
        $res = $conn->prepare("SELECT DATE(created_at) as d, SUM(total_price) as s, COUNT(*) as c FROM orders WHERE status = 'completed' AND DATE_FORMAT(created_at, '%Y-%m') = ? GROUP BY DATE(created_at) ORDER BY d DESC");
        $res->bind_param('s', $ym);
        $res->execute();
        $rs = $res->get_result();
        while ($r = $rs->fetch_assoc()) { $revenue_result['details'][] = $r; }
    } else {
        $year = $_GET['year'] ?? date('Y');
        if (preg_match('/^\d{4}$/', $year)) {
            $stmt = $conn->prepare("SELECT SUM(total_price) as s, COUNT(*) as c FROM orders WHERE status = 'completed' AND YEAR(created_at) = ?");
            $stmt->bind_param('s', $year);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $revenue_result = [
                'label' => 'Doanh thu năm ' . $year,
                'revenue' => (float)($row['s'] ?? 0),
                'orders_count' => (int)($row['c'] ?? 0),
                'details' => []
            ];
            $res = $conn->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(total_price) as s, COUNT(*) as c FROM orders WHERE status = 'completed' AND YEAR(created_at) = ? GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY ym DESC");
            $res->bind_param('s', $year);
            $res->execute();
            $rs = $res->get_result();
            while ($r = $rs->fetch_assoc()) { $revenue_result['details'][] = $r; }
        }
    }
}

$db->disconnect();

if ($revenue_result === null) {
    header('Location: statistics.php');
    exit;
}

$filename_base = 'thong-ke-doanh-thu-' . date('Y-m-d-His');

// --- Xuất Excel (CSV) ---
if ($format === 'excel' || $format === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename_base . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
    fputcsv($out, [$revenue_result['label']]);
    fputcsv($out, ['Tổng doanh thu (VNĐ)', number_format($revenue_result['revenue'], 0, ',', '.')]);
    fputcsv($out, ['Số đơn hoàn thành', $revenue_result['orders_count']]);
    fputcsv($out, []);
    if ($revenue_filter === 'day' && !empty($revenue_result['details'])) {
        fputcsv($out, ['ID đơn', 'Doanh thu (VNĐ)', 'Thời gian']);
        foreach ($revenue_result['details'] as $d) {
            fputcsv($out, [(int)$d['id'], number_format($d['total_price'], 0, ',', '.'), $d['created_at']]);
        }
    } elseif ($revenue_filter === 'month' && !empty($revenue_result['details'])) {
        fputcsv($out, ['Ngày', 'Doanh thu (VNĐ)', 'Số đơn']);
        foreach ($revenue_result['details'] as $d) {
            fputcsv($out, [date('d/m/Y', strtotime($d['d'])), number_format($d['s'], 0, ',', '.'), (int)$d['c']]);
        }
    } elseif ($revenue_filter === 'year' && !empty($revenue_result['details'])) {
        fputcsv($out, ['Tháng', 'Doanh thu (VNĐ)', 'Số đơn']);
        foreach ($revenue_result['details'] as $d) {
            fputcsv($out, [date('m/Y', strtotime($d['ym'] . '-01')), number_format($d['s'], 0, ',', '.'), (int)$d['c']]);
        }
    }
    fclose($out);
    exit;
}

// --- Xuất PDF: trang in (HTML), user chọn "Lưu dưới dạng PDF" khi in ---
if ($format === 'pdf') {
    header('Content-Type: text/html; charset=UTF-8');
    $label = htmlspecialchars($revenue_result['label']);
    $revenue_fmt = number_format($revenue_result['revenue'], 0, ',', '.');
    $count = $revenue_result['orders_count'];
    $rows = '';
    if ($revenue_filter === 'day' && !empty($revenue_result['details'])) {
        $rows .= '<tr><th>ID đơn</th><th>Doanh thu (VNĐ)</th><th>Thời gian</th></tr>';
        foreach ($revenue_result['details'] as $d) {
            $rows .= '<tr><td>' . (int)$d['id'] . '</td><td>' . number_format($d['total_price'], 0, ',', '.') . ' đ</td><td>' . htmlspecialchars($d['created_at']) . '</td></tr>';
        }
    } elseif ($revenue_filter === 'month' && !empty($revenue_result['details'])) {
        $rows .= '<tr><th>Ngày</th><th>Doanh thu (VNĐ)</th><th>Số đơn</th></tr>';
        foreach ($revenue_result['details'] as $d) {
            $rows .= '<tr><td>' . date('d/m/Y', strtotime($d['d'])) . '</td><td>' . number_format($d['s'], 0, ',', '.') . ' đ</td><td>' . (int)$d['c'] . '</td></tr>';
        }
    } elseif ($revenue_filter === 'year' && !empty($revenue_result['details'])) {
        $rows .= '<tr><th>Tháng</th><th>Doanh thu (VNĐ)</th><th>Số đơn</th></tr>';
        foreach ($revenue_result['details'] as $d) {
            $rows .= '<tr><td>' . date('m/Y', strtotime($d['ym'] . '-01')) . '</td><td>' . number_format($d['s'], 0, ',', '.') . ' đ</td><td>' . (int)$d['c'] . '</td></tr>';
        }
    }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $label; ?> - Xuất PDF</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 8px; }
        .meta { margin-bottom: 16px; color: #666; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .note { margin-top: 20px; padding: 10px; background: #fff3cd; border-radius: 4px; font-size: 14px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <h1><?php echo $label; ?></h1>
    <div class="meta">
        <p><strong>Tổng doanh thu:</strong> <?php echo $revenue_fmt; ?> đ</p>
        <p><strong>Số đơn hoàn thành:</strong> <?php echo $count; ?></p>
        <p>Ngày xuất: <?php echo date('d/m/Y H:i'); ?></p>
    </div>
    <?php if ($rows): ?>
    <table>
        <thead><?php echo $rows; ?></thead>
    </table>
    <?php endif; ?>
    <div class="note no-print">
        Bấm <kbd>Ctrl+P</kbd> (hoặc Cmd+P trên Mac), chọn <strong>Lưu dưới dạng PDF</strong> để tải file PDF.
    </div>
    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 300);
        };
    </script>
</body>
</html>
<?php
    exit;
}
