<?php
require_once __DIR__ . '/../config/app.php';
$page_title = 'Thống Kê';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/Database.php';
require_once '../includes/helper.php';

requireAdmin();

$db = new Database();
$conn = $db->connect();

// Basic aggregates
$total_users = (int)($conn->query('SELECT COUNT(*) as c FROM users WHERE role = "user"')->fetch_assoc()['c'] ?? 0);
$total_products = (int)($conn->query('SELECT COUNT(*) as c FROM products')->fetch_assoc()['c'] ?? 0);
$total_orders = (int)($conn->query('SELECT COUNT(*) as c FROM orders')->fetch_assoc()['c'] ?? 0);
$total_revenue = (float)($conn->query('SELECT SUM(total_price) as s FROM orders WHERE status = "completed"')->fetch_assoc()['s'] ?? 0);

// Orders by status
$status_counts = [];
$res = $conn->query("SELECT status, COUNT(*) as c FROM orders GROUP BY status");
while ($row = $res->fetch_assoc()) {
    $status_counts[$row['status']] = (int)$row['c'];
}

// Average order value
$avg_order = (float)($conn->query('SELECT AVG(total_price) as a FROM orders')->fetch_assoc()['a'] ?? 0);

// Monthly revenue (last 6 months)
$monthly = [];
$res = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(total_price) as s FROM orders WHERE status = 'completed' GROUP BY ym ORDER BY ym DESC LIMIT 6");
while ($row = $res->fetch_assoc()) {
    $monthly[$row['ym']] = (float)$row['s'];
}

// Top 5 products by quantity sold
$top_products = [];
$res = $conn->query("SELECT p.id, p.name, SUM(oi.quantity) as qty FROM order_items oi JOIN products p ON oi.product_id = p.id GROUP BY p.id, p.name ORDER BY qty DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
    $top_products[] = $row;
}

// Recent orders (10)
$recent_orders = [];
$res = $conn->query("SELECT id, user_id, total_price, status, created_at FROM orders ORDER BY created_at DESC LIMIT 10");
while ($row = $res->fetch_assoc()) {
    $recent_orders[] = $row;
}

// --- Thống kê doanh thu theo ngày / tháng / năm ---
$revenue_filter = $_GET['filter'] ?? ''; // day | month | year
$revenue_result = null;   // ['label' => ..., 'revenue' => ..., 'orders_count' => ..., 'details' => [...]]
$revenue_error = null;

if ($revenue_filter && in_array($revenue_filter, ['day', 'month', 'year'], true)) {
    if ($revenue_filter === 'day') {
        $date = $_GET['date'] ?? '';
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
        } else {
            $revenue_error = 'Chọn ngày hợp lệ (Định dạng: Năm-Tháng-Ngày).';
        }
    } elseif ($revenue_filter === 'month') {
        $year_m = $_GET['year_for_month'] ?? '';
        $month_m = $_GET['month_num'] ?? '';
        $ym = (preg_match('/^\d{4}$/', $year_m) && preg_match('/^\d{1,2}$/', $month_m))
            ? $year_m . '-' . str_pad((int)$month_m, 2, '0', STR_PAD_LEFT) : '';
        if ($ym !== '') {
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
            $revenue_error = 'Chọn tháng hợp lệ (Tháng và Năm).';
        }
    } else { // year
        $year = $_GET['year'] ?? '';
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
        } else {
            $revenue_error = 'Chọn năm hợp lệ (4 chữ số).';
        }
    }
}

// Năm có đơn để build dropdown năm
$years_with_orders = [];
$res = $conn->query("SELECT DISTINCT YEAR(created_at) as y FROM orders ORDER BY y DESC");
while ($row = $res->fetch_assoc()) { $years_with_orders[] = (int)$row['y']; }
if (empty($years_with_orders)) { $years_with_orders = [date('Y')]; }

// --- Biểu đồ doanh thu: lựa chọn theo ngày / tuần / tháng / năm ---
$chart_filter = $_GET['chart_filter'] ?? 'month'; // day | week | month | year
$chart_labels = [];
$chart_data = [];

if ($chart_filter === 'day') {
    $chart_date = $_GET['chart_date'] ?? date('Y-m-d');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $chart_date)) $chart_date = date('Y-m-d');
    $end = new DateTime($chart_date);
    $start = (clone $end)->modify('-6 days');
    $labels = [];
    $data = [];
    for ($d = clone $start; $d <= $end; $d->modify('+1 day')) {
        $dStr = $d->format('Y-m-d');
        $labels[] = $d->format('d/m');
        $stmt = $conn->prepare("SELECT COALESCE(SUM(total_price),0) as s FROM orders WHERE status = 'completed' AND DATE(created_at) = ?");
        $stmt->bind_param('s', $dStr);
        $stmt->execute();
        $data[] = (float)($stmt->get_result()->fetch_assoc()['s'] ?? 0);
    }
    $chart_labels = $labels;
    $chart_data = $data;
} elseif ($chart_filter === 'week') {
    $chart_week = $_GET['chart_week'] ?? date('Y-m-d');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $chart_week)) $chart_week = date('Y-m-d');
    $dt = new DateTime($chart_week);
    $dt->modify('Monday this week');
    $labels = [];
    $data = [];
    for ($i = 0; $i < 7; $i++) {
        $dStr = $dt->format('Y-m-d');
        $labels[] = $dt->format('d/m') . ' (' . ['T2','T3','T4','T5','T6','T7','CN'][$i] . ')';
        $stmt = $conn->prepare("SELECT COALESCE(SUM(total_price),0) as s FROM orders WHERE status = 'completed' AND DATE(created_at) = ?");
        $stmt->bind_param('s', $dStr);
        $stmt->execute();
        $data[] = (float)($stmt->get_result()->fetch_assoc()['s'] ?? 0);
        $dt->modify('+1 day');
    }
    $chart_labels = $labels;
    $chart_data = $data;
} elseif ($chart_filter === 'month') {
    $chart_y = $_GET['chart_year_m'] ?? date('Y');
    $chart_m = isset($_GET['chart_month_num']) ? (int)$_GET['chart_month_num'] : (int)date('n');
    $chart_ym = (preg_match('/^\d{4}$/', $chart_y) && $chart_m >= 1 && $chart_m <= 12)
        ? $chart_y . '-' . str_pad($chart_m, 2, '0', STR_PAD_LEFT) : date('Y-m');
    $daysInMonth = (int)date('t', strtotime($chart_ym . '-01'));
    $labels = [];
    $data = [];
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $dStr = $chart_ym . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
        $labels[] = (string)$day;
        $stmt = $conn->prepare("SELECT COALESCE(SUM(total_price),0) as s FROM orders WHERE status = 'completed' AND DATE(created_at) = ?");
        $stmt->bind_param('s', $dStr);
        $stmt->execute();
        $data[] = (float)($stmt->get_result()->fetch_assoc()['s'] ?? 0);
    }
    $chart_labels = $labels;
    $chart_data = $data;
} else { // year
    $chart_year = $_GET['chart_year'] ?? date('Y');
    if (!preg_match('/^\d{4}$/', $chart_year)) $chart_year = date('Y');
    $labels = [];
    $data = [];
    for ($m = 1; $m <= 12; $m++) {
        $ym = $chart_year . '-' . str_pad($m, 2, '0', STR_PAD_LEFT);
        $labels[] = 'T' . $m;
        $stmt = $conn->prepare("SELECT COALESCE(SUM(total_price),0) as s FROM orders WHERE status = 'completed' AND DATE_FORMAT(created_at, '%Y-%m') = ?");
        $stmt->bind_param('s', $ym);
        $stmt->execute();
        $data[] = (float)($stmt->get_result()->fetch_assoc()['s'] ?? 0);
    }
    $chart_labels = $labels;
    $chart_data = $data;
}

$db->disconnect();

$extra_styles = '<link rel="stylesheet" href="' . BASE_URL . '/assets/css/admin.css">';
?>
<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-sidebar">
        <?php include 'admin_sidebar.php'; ?>
    </div>

    <div class="admin-content">
        <h1>Thống Kê</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Tổng Người Dùng</h3>
                <p class="stat-number"><?php echo $total_users; ?></p>
            </div>

            <div class="stat-card">
                <h3>Tổng Sản Phẩm</h3>
                <p class="stat-number"><?php echo $total_products; ?></p>
            </div>

            <div class="stat-card">
                <h3>Tổng Đơn Hàng</h3>
                <p class="stat-number"><?php echo $total_orders; ?></p>
            </div>

            <div class="stat-card">
                <h3>Doanh Thu (Hoàn thành)</h3>
                <p class="stat-number"><?php echo number_format($total_revenue, 0, ',', '.'); ?> đ</p>
            </div>
        </div>

        <!-- Thống kê doanh thu theo ngày / tháng / năm -->
        <div class="revenue-filter-box" style="margin-top:20px;background:#fff;padding:16px;border-radius:8px;border:1px solid #f0f0f0;">
            <h3>Thống kê doanh thu</h3>
            <form method="get" action="statistics.php" id="revenueFilterForm" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                <input type="hidden" name="filter" id="revenueFilterType" value="<?php echo htmlspecialchars($revenue_filter ?: 'day'); ?>">

                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="radio" name="filter_radio" value="day" <?php echo ($revenue_filter === 'day' || !$revenue_filter) ? 'checked' : ''; ?>>
                    <span>Theo ngày</span>
                </label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="radio" name="filter_radio" value="month" <?php echo $revenue_filter === 'month' ? 'checked' : ''; ?>>
                    <span>Theo tháng</span>
                </label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="radio" name="filter_radio" value="year" <?php echo $revenue_filter === 'year' ? 'checked' : ''; ?>>
                    <span>Theo năm</span>
                </label>

                <div id="revenueInputDay" class="revenue-input-group" style="display:<?php echo ($revenue_filter === 'month' || $revenue_filter === 'year') ? 'none' : 'block'; ?>">
                    <label>Chọn ngày</label>
                    <input type="date" name="date" value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : date('Y-m-d'); ?>" style="padding:6px 10px;">
                </div>
                <div id="revenueInputMonth" class="revenue-input-group" style="display:<?php echo $revenue_filter === 'month' ? 'block' : 'none'; ?>">
                    <label>Tháng</label>
                    <select name="month_num" style="padding:6px 10px;">
                        <?php
                        $sel_month_num = isset($_GET['month_num']) ? (int)$_GET['month_num'] : (int)date('n');
                        for ($m = 1; $m <= 12; $m++) {
                            echo '<option value="' . $m . '"' . ($sel_month_num === $m ? ' selected' : '') . '>Tháng ' . $m . '</option>';
                        }
                        ?>
                    </select>
                    <label style="margin-left:8px;">Năm</label>
                    <select name="year_for_month" style="padding:6px 10px;">
                        <?php $sel_year_month = isset($_GET['year_for_month']) ? (int)$_GET['year_for_month'] : (int)date('Y'); ?>
                        <?php foreach ($years_with_orders as $y): ?>
                            <option value="<?php echo $y; ?>" <?php echo $sel_year_month === $y ? ' selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="revenueInputYear" class="revenue-input-group" style="display:<?php echo $revenue_filter === 'year' ? 'block' : 'none'; ?>">
                    <label>Chọn năm</label>
                    <select name="year" style="padding:6px 10px;">
                        <?php foreach ($years_with_orders as $y): ?>
                            <option value="<?php echo $y; ?>" <?php echo (isset($_GET['year']) && (int)$_GET['year'] === $y) || (!isset($_GET['year']) && $y === (int)date('Y')) ? 'selected' : ''; ?>><?php echo $y; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Xem</button>
            </form>

            <?php if ($revenue_error): ?>
                <p style="margin-top:12px;color:#c00;"><?php echo htmlspecialchars($revenue_error); ?></p>
            <?php endif; ?>

            <?php if ($revenue_result !== null && $revenue_error === null): ?>
                <?php
                $export_params = ['format' => 'excel'];
                if ($revenue_filter) $export_params['filter'] = $revenue_filter;
                if (!empty($_GET['date'])) $export_params['date'] = $_GET['date'];
                if (isset($_GET['month_num'])) $export_params['month_num'] = $_GET['month_num'];
                if (!empty($_GET['year_for_month'])) $export_params['year_for_month'] = $_GET['year_for_month'];
                if (!empty($_GET['year'])) $export_params['year'] = $_GET['year'];
                $export_url = 'export_revenue.php?' . http_build_query($export_params);
                $export_url_pdf = 'export_revenue.php?' . http_build_query(array_merge($export_params, ['format' => 'pdf']));
                ?>
                <div class="revenue-result" style="margin-top:16px;padding:12px;background:#f8f9fa;border-radius:6px;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:8px;">
                        <h4 style="margin:0;"><?php echo htmlspecialchars($revenue_result['label']); ?></h4>
                        <a href="<?php echo htmlspecialchars($export_url); ?>" class="btn btn-primary" style="padding:6px 12px;font-size:14px;text-decoration:none;">Xuất Excel</a>
                        <a href="<?php echo htmlspecialchars($export_url_pdf); ?>" class="btn btn-primary" target="_blank" rel="noopener" style="padding:6px 12px;font-size:14px;text-decoration:none;background:#c00;">Xuất PDF</a>
                    </div>
                    <p class="stat-number" style="font-size:1.5rem;margin:8px 0;"><?php echo number_format($revenue_result['revenue'], 0, ',', '.'); ?> đ</p>
                    <p style="color:#666;">Số đơn hoàn thành: <?php echo $revenue_result['orders_count']; ?></p>
                    <?php if (!empty($revenue_result['details'])): ?>
                        <table class="admin-table" style="margin-top:12px;">
                            <?php if ($revenue_filter === 'day'): ?>
                                <thead><tr><th>ID đơn</th><th>Doanh thu</th><th>Thời gian</th></tr></thead>
                                <tbody>
                                    <?php foreach ($revenue_result['details'] as $d): ?>
                                        <tr>
                                            <td><?php echo (int)$d['id']; ?></td>
                                            <td><?php echo number_format($d['total_price'], 0, ',', '.'); ?> đ</td>
                                            <td><?php echo htmlspecialchars($d['created_at']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php elseif ($revenue_filter === 'month'): ?>
                                <thead><tr><th>Ngày</th><th>Doanh thu</th><th>Số đơn</th></tr></thead>
                                <tbody>
                                    <?php foreach ($revenue_result['details'] as $d): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($d['d'])); ?></td>
                                            <td><?php echo number_format($d['s'], 0, ',', '.'); ?> đ</td>
                                            <td><?php echo (int)$d['c']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php else: ?>
                                <thead><tr><th>Tháng</th><th>Doanh thu</th><th>Số đơn</th></tr></thead>
                                <tbody>
                                    <?php foreach ($revenue_result['details'] as $d): ?>
                                        <tr>
                                            <td><?php echo date('m/Y', strtotime($d['ym'] . '-01')); ?></td>
                                            <td><?php echo number_format($d['s'], 0, ',', '.'); ?> đ</td>
                                            <td><?php echo (int)$d['c']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php endif; ?>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Charts -->
        <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:18px;align-items:flex-start;">
            <div style="flex:1;min-width:320px;background:#fff;padding:12px;border-radius:8px;border:1px solid #f0f0f0;">
                <h3>Đơn hàng theo trạng thái</h3>
                <canvas id="chartStatus" width="400" height="250"></canvas>
            </div>

            <div style="flex:1;min-width:320px;background:#fff;padding:12px;border-radius:8px;border:1px solid #f0f0f0;">
                <h3>Biểu đồ doanh thu</h3>
                <form method="get" action="statistics.php" id="chartRevenueForm" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px;">
                    <?php
                    $preserve = ['filter','date','month_num','year_for_month','year'];
                    foreach ($preserve as $k) { if (isset($_GET[$k])) { echo '<input type="hidden" name="'.htmlspecialchars($k).'" value="'.htmlspecialchars($_GET[$k]).'">'; } }
                    ?>
                    <input type="hidden" name="chart_filter" id="chartFilterType" value="<?php echo htmlspecialchars($chart_filter); ?>">
                    <label style="display:flex;align-items:center;gap:4px;cursor:pointer;"><input type="radio" name="chart_radio" value="day" <?php echo $chart_filter === 'day' ? 'checked' : ''; ?>><span>Ngày</span></label>
                    <label style="display:flex;align-items:center;gap:4px;cursor:pointer;"><input type="radio" name="chart_radio" value="week" <?php echo $chart_filter === 'week' ? 'checked' : ''; ?>><span>Tuần</span></label>
                    <label style="display:flex;align-items:center;gap:4px;cursor:pointer;"><input type="radio" name="chart_radio" value="month" <?php echo $chart_filter === 'month' ? 'checked' : ''; ?>><span>Tháng</span></label>
                    <label style="display:flex;align-items:center;gap:4px;cursor:pointer;"><input type="radio" name="chart_radio" value="year" <?php echo $chart_filter === 'year' ? 'checked' : ''; ?>><span>Năm</span></label>
                    <div id="chartInputDay" class="chart-input-group" style="display:<?php echo $chart_filter === 'day' ? 'inline-block' : 'none'; ?>">
                        <label>Đến ngày</label>
                        <input type="date" name="chart_date" value="<?php echo isset($_GET['chart_date']) ? htmlspecialchars($_GET['chart_date']) : date('Y-m-d'); ?>" style="padding:4px 8px;">
                    </div>
                    <div id="chartInputWeek" class="chart-input-group" style="display:<?php echo $chart_filter === 'week' ? 'inline-block' : 'none'; ?>">
                        <label>Tuần (chọn 1 ngày)</label>
                        <input type="date" name="chart_week" value="<?php echo isset($_GET['chart_week']) ? htmlspecialchars($_GET['chart_week']) : date('Y-m-d'); ?>" style="padding:4px 8px;">
                    </div>
                    <div id="chartInputMonth" class="chart-input-group" style="display:<?php echo $chart_filter === 'month' ? 'inline-block' : 'none'; ?>">
                        <label>Tháng</label>
                        <select name="chart_month_num" style="padding:4px 8px;">
                            <?php
                            $sel_chart_m = isset($_GET['chart_month_num']) ? (int)$_GET['chart_month_num'] : (int)date('n');
                            for ($m = 1; $m <= 12; $m++) {
                                echo '<option value="'.$m.'"'.($sel_chart_m === $m ? ' selected' : '').'>Tháng '.$m.'</option>';
                            }
                            ?>
                        </select>
                        <label style="margin-left:4px;">Năm</label>
                        <select name="chart_year_m" style="padding:4px 8px;">
                            <?php $sel_chart_y = isset($_GET['chart_year_m']) ? (int)$_GET['chart_year_m'] : (int)date('Y'); ?>
                            <?php foreach ($years_with_orders as $y): ?>
                                <option value="<?php echo $y; ?>" <?php echo $sel_chart_y === $y ? ' selected' : ''; ?>><?php echo $y; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="chartInputYear" class="chart-input-group" style="display:<?php echo $chart_filter === 'year' ? 'inline-block' : 'none'; ?>">
                        <label>Năm</label>
                        <select name="chart_year" style="padding:4px 8px;">
                            <?php foreach ($years_with_orders as $y): ?>
                                <option value="<?php echo $y; ?>" <?php echo (isset($_GET['chart_year']) && (int)$_GET['chart_year'] === $y) || (!isset($_GET['chart_year']) && $y === (int)date('Y')) ? 'selected' : ''; ?>><?php echo $y; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:6px 12px;">Xem</button>
                </form>
                <canvas id="chartMonthly" width="400" height="250"></canvas>
            </div>
        </div>

        <div style="margin-top:18px;background:#fff;padding:12px;border-radius:8px;border:1px solid #f0f0f0;">
            <h3>Top sản phẩm bán chạy</h3>
            <canvas id="chartTopProducts" width="800" height="250"></canvas>
        </div>

        <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:12px;">
            <div style="flex:1;min-width:320px;">
                <h3>Đơn hàng theo trạng thái</h3>
                <table class="admin-table">
                    <thead><tr><th>Trạng thái</th><th>Số lượng</th></tr></thead>
                    <tbody>
                        <?php foreach ($status_counts as $st => $c): ?>
                            <tr><td><?php echo htmlspecialchars($st); ?></td><td><?php echo $c; ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3 style="margin-top:18px;">Doanh thu theo tháng (6 tháng gần nhất)</h3>
                <table class="admin-table">
                    <thead><tr><th>Tháng</th><th>Doanh thu</th></tr></thead>
                    <tbody>
                        <?php foreach ($monthly as $m => $s): ?>
                            <tr><td><?php echo htmlspecialchars($m); ?></td><td><?php echo number_format($s,0,',','.'); ?> đ</td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="width:360px;">
                <h3>Top sản phẩm bán chạy</h3>
                <table class="admin-table">
                    <thead><tr><th>Sản phẩm</th><th>Số lượng</th></tr></thead>
                    <tbody>
                        <?php foreach ($top_products as $p): ?>
                            <tr><td><?php echo htmlspecialchars($p['name']); ?></td><td><?php echo (int)$p['qty']; ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3 style="margin-top:18px;">Đơn hàng gần đây</h3>
                <table class="admin-table">
                    <thead><tr><th>ID</th><th>Người dùng</th><th>Giá</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        <?php foreach ($recent_orders as $o): ?>
                            <tr>
                                <td><?php echo $o['id']; ?></td>
                                <td><?php echo $o['user_id']; ?></td>
                                <td><?php echo number_format($o['total_price'],0,',','.'); ?> đ</td>
                                <td><?php echo htmlspecialchars($o['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Thống kê doanh thu: chuyển tab theo ngày / tháng / năm
(function(){
    var form = document.getElementById('revenueFilterForm');
    if (!form) return;
    var typeInput = document.getElementById('revenueFilterType');
    var dayBox = document.getElementById('revenueInputDay');
    var monthBox = document.getElementById('revenueInputMonth');
    var yearBox = document.getElementById('revenueInputYear');
    var radios = form.querySelectorAll('input[name="filter_radio"]');
    function toggle() {
        var v = typeInput.value;
        dayBox.style.display = (v === 'day') ? 'block' : 'none';
        monthBox.style.display = (v === 'month') ? 'block' : 'none';
        yearBox.style.display = (v === 'year') ? 'block' : 'none';
    }
    radios.forEach(function(r){
        r.addEventListener('change', function(){
            typeInput.value = this.value;
            toggle();
        });
    });
    toggle();
})();

// Biểu đồ doanh thu: chuyển tab Ngày / Tuần / Tháng / Năm
(function(){
    var form = document.getElementById('chartRevenueForm');
    if (!form) return;
    var typeInput = document.getElementById('chartFilterType');
    var dayBox = document.getElementById('chartInputDay');
    var weekBox = document.getElementById('chartInputWeek');
    var monthBox = document.getElementById('chartInputMonth');
    var yearBox = document.getElementById('chartInputYear');
    var radios = form.querySelectorAll('input[name="chart_radio"]');
    function toggle() {
        var v = typeInput.value;
        dayBox.style.display = (v === 'day') ? 'inline-block' : 'none';
        weekBox.style.display = (v === 'week') ? 'inline-block' : 'none';
        monthBox.style.display = (v === 'month') ? 'inline-block' : 'none';
        yearBox.style.display = (v === 'year') ? 'inline-block' : 'none';
    }
    radios.forEach(function(r){
        r.addEventListener('change', function(){
            typeInput.value = this.value;
            toggle();
        });
    });
    toggle();
})();
</script>
<script>
// Prepare data from PHP
const statusData = <?php echo json_encode(array_values($status_counts)); ?>;
const statusLabels = <?php echo json_encode(array_keys($status_counts)); ?>;

const chartRevenueLabels = <?php echo json_encode($chart_labels); ?>;
const chartRevenueData = <?php echo json_encode($chart_data); ?>;

const topProductLabels = <?php echo json_encode(array_map(function($p){return $p['name'];}, $top_products)); ?>;
const topProductData = <?php echo json_encode(array_map(function($p){return (int)$p['qty'];}, $top_products)); ?>;

// Status pie chart
const ctxStatus = document.getElementById('chartStatus').getContext('2d');
new Chart(ctxStatus, {
    type: 'pie',
    data: {
        labels: statusLabels,
        datasets: [{ data: statusData, backgroundColor: ['#ff9b6b','#ffd86b','#b8e986','#9ad3f5','#d3d3d3'] }]
    }
});

// Biểu đồ doanh thu (theo lựa chọn ngày / tuần / tháng / năm)
const ctxMonthly = document.getElementById('chartMonthly').getContext('2d');
new Chart(ctxMonthly, {
    type: 'bar',
    data: {
        labels: chartRevenueLabels,
        datasets: [{ label: 'Doanh thu (VNĐ)', data: chartRevenueData, backgroundColor: '#6bc1ff' }]
    },
    options: { scales: { y: { ticks: { callback: function(value){ return value.toLocaleString(); } } } } }
});

// Top products horizontal bar
const ctxTop = document.getElementById('chartTopProducts').getContext('2d');
new Chart(ctxTop, {
    type: 'bar',
    data: {
        labels: topProductLabels,
        datasets: [{ label: 'Số lượng đã bán', data: topProductData, backgroundColor: '#ff8a6b' }]
    },
    options: { indexAxis: 'y', scales: { x: { ticks: { precision:0 } } } }
});
</script>
