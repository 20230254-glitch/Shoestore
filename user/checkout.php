<?php
require_once __DIR__ . '/../app/core/bootstrap.php';
require_once __DIR__ . '/../config/Database.php';
$page_title = 'Thanh Toán';

requireLogin();

// If cart page posted (selected items or full cart), clear any previous single-item checkout
// But preserve checkout_single if coming directly from product-detail (no cart form data)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['confirm_order'])) {
    // Only clear if this is a cart form submission
    if (isset($_POST['selected_keys']) || isset($_POST['selected_checkout'])) {
        unset($_SESSION['checkout_single']);
        if (isset($_POST['selected_keys'])) {
            $_SESSION['checkout_selected'] = array_values($_POST['selected_keys']);
        } else {
            // Full cart checkout via POST button
            unset($_SESSION['checkout_selected']);
        }
    }
    // If no cart form data, it might be a re-POST to the checkout page - preserve existing session state
}

// Determine whether this is a full-cart checkout, single-item, or selected-items checkout
$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];
$total_price = 0;
$cart_items = [];

// Priority order: selected items > single-item > full cart
if (!empty($_SESSION['checkout_selected'])) {
    // selected-items checkout (keys reference entries in $_SESSION['cart'])
    $selected_keys = $_SESSION['checkout_selected'];
    if (empty($_SESSION['cart'])) {
        header('Location: ' . BASE_URL . '/user/cart.php');
        exit;
    }
    foreach ($selected_keys as $sel_key) {
        if (empty($_SESSION['cart'][$sel_key])) continue;
        $item = $_SESSION['cart'][$sel_key];
        $product_id = (int)$item['product_id'];

        $stmt = $conn->prepare('SELECT id, name, price FROM products WHERE id = ?');
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();

            $qty = (int)$item['quantity'];
            $price = (float)$product['price'];
            $subtotal = $price * $qty;

            $cart_items[] = [
                'product_id' => $product_id,
                'name'       => $product['name'],
                'price'      => $price,
                'quantity'   => $qty,
                'subtotal'   => $subtotal,
                'size'       => $item['size'] ?? null,
                'color'      => $item['color'] ?? null,
                'cart_key'   => $sel_key
            ];

            $total_price += $subtotal;
        }

        $stmt->close();
    }

} elseif (!empty($_SESSION['checkout_single'])) {
    // single-item checkout
    $single = $_SESSION['checkout_single'];
    $product_id = (int)$single['product_id'];

    $stmt = $conn->prepare('SELECT id, name, price FROM products WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $qty = (int)$single['quantity'];
        $price = (float)$product['price'];
        $subtotal = $price * $qty;
        $cart_items[] = [
            'product_id' => $product_id,
            'name'       => $product['name'],
            'price'      => $price,
            'quantity'   => $qty,
            'subtotal'   => $subtotal,
            'size'       => $single['size'] ?? null,
            'color'      => $single['color'] ?? null
        ];
        $total_price += $subtotal;
    }
    $stmt->close();

} else {
    // full cart checkout
    if (empty($_SESSION['cart'])) {
        header('Location: ' . BASE_URL . '/user/cart.php');
        exit;
    }

    // Get cart items details
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $stmt = $conn->prepare('SELECT id, name, price FROM products WHERE id = ?');
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();

            $qty = (int)$item['quantity'];
            $price = (float)$product['price'];
            $subtotal = $price * $qty;

            $cart_items[] = [
                'product_id' => $product_id,
                'name'       => $product['name'],
                'price'      => $price,
                'quantity'   => $qty,
                'subtotal'   => $subtotal,
                'size'       => $item['size'] ?? null,
                'color'      => $item['color'] ?? null
            ];

            $total_price += $subtotal;
        }

        $stmt->close();
    }

}


// Get user info
$stmt = $conn->prepare('SELECT full_name, email, phone, address FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$message = '';
$message_type = '';

// Handle order submission (only when final confirmation is posted)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $shipping_address = trim($_POST['shipping_address']);
    $phone_number = trim($_POST['phone_number']);
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $notes = trim($_POST['notes']);

    if (empty($shipping_address) || empty($phone_number)) {
        $message = 'Vui lòng nhập đầy đủ thông tin';
        $message_type = 'error';
    } else {
        // Start transaction
        $conn->begin_transaction();

        try {
            // Create order - try with payment_method column, fallback if it doesn't exist
            $stmt = $conn->prepare('INSERT INTO orders (user_id, total_price, status, shipping_address, phone_number, notes) 
                                   VALUES (?, ?, ?, ?, ?, ?)');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }
            $status = 'pending';
            $stmt->bind_param('idssss', $user_id, $total_price, $status, $shipping_address, $phone_number, $notes);
            if (!$stmt->execute()) {
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            $order_id = $conn->insert_id;
            $stmt->close();

            // Add order items
            $stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');

            foreach ($cart_items as $item) {
                $stmt->bind_param('iiii', $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $stmt->execute();

                // Update product quantity
                $update_stmt = $conn->prepare('UPDATE products SET quantity = quantity - ? WHERE id = ?');
                $update_stmt->bind_param('ii', $item['quantity'], $item['product_id']);
                $update_stmt->execute();
                $update_stmt->close();
            }
            $stmt->close();

            // Commit transaction
            $conn->commit();

            // Clear only relevant checkout state:
            if (!empty($_SESSION['checkout_single'])) {
                // single-item checkout: remove the single flag
                unset($_SESSION['checkout_single']);
            } elseif (!empty($_SESSION['checkout_selected'])) {
                // selected-items checkout: remove only those keys from cart
                foreach ($_SESSION['checkout_selected'] as $sel_key) {
                    if (isset($_SESSION['cart'][$sel_key])) unset($_SESSION['cart'][$sel_key]);
                }
                unset($_SESSION['checkout_selected']);
            } else {
                // full cart checkout: clear entire cart
                $_SESSION['cart'] = [];
            }

            $message = 'Đơn hàng đã được tạo thành công! ID: ' . $order_id;
            $message_type = 'success';

            // Redirect after 3 seconds
            header('Refresh: 3; URL=' . BASE_URL . '/user/orders.php');

        } catch (Exception $e) {
            $conn->rollback();
            $message = 'Có lỗi xảy ra: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

$db->disconnect();
?>
<?php include '../includes/header.php'; ?>

<div class="checkout-container">
    <h1>💳 Thanh Toán</h1>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (empty($message) || $message_type !== 'success'): ?>
        <div class="checkout-content">
            <div class="checkout-form">
                <h2>Thông Tin Giao Hàng</h2>
                <form method="POST" class="form">
                    <div class="form-group">
                        <label for="full_name">Tên:</label>
                        <input type="text" id="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="shipping_address">Địa Chỉ Giao Hàng: *</label>
                        <textarea id="shipping_address" name="shipping_address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="phone_number">Số Điện Thoại: *</label>
                        <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Ghi Chú:</label>
                        <textarea id="notes" name="notes"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Phương Thức Thanh Toán: *</label>
                        <div style="margin-top:12px;">
                            <div style="margin-bottom:12px; display:flex; align-items:center;">
                                <input type="radio" id="payment_cod" name="payment_method" value="cod" checked onchange="togglePaymentForm()" style="cursor:pointer; width:18px; height:18px; margin:0; accent-color:#00FF00;">
                                <label for="payment_cod" style="display:inline; margin-left:8px; cursor:pointer; font-size:15px;">Thanh Toán Khi Nhận Hàng (COD)</label>
                            </div>
                            <div style="display:flex; align-items:center;">
                                <input type="radio" id="payment_bank" name="payment_method" value="bank_transfer" onchange="togglePaymentForm()" style="cursor:pointer; width:18px; height:18px; margin:0; accent-color:#00FF00;">
                                <label for="payment_bank" style="display:inline; margin-left:8px; cursor:pointer; font-size:15px;">Chuyển Khoản Ngân Hàng</label>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code Section - Hiển thị khi chọn Chuyển Khoản -->
                    <div id="qr_bank_section" style="display:none;">
                        <?php
                        /* ======= THÔNG TIN NGƯỜI NHẬN TIỀN ======= */
                        // VietQR
                        $bank   = "BIDV";
                        $stk    = "8840424440";
                        $name   = "Phan Dinh Thi";
                        $amount = (int)$total_price;
                        $note   = "DONHANG";

                        $qrUrl = "https://img.vietqr.io/image/BIDV-{$stk}-compact2.png"
                               . "?amount={$amount}&addInfo={$note}&accountName={$name}";

                        echo "<div style='border:2px solid #0a7; padding:15px; width:420px; margin-top:20px;'>";
                        echo "<h3>THÔNG TIN NGƯỜI NHẬN TIỀN</h3>";
                        echo "Ngân hàng: <b>{$bank}</b><br>";
                        echo "Số tài khoản: <b>{$stk}</b><br>";
                        echo "Chủ tài khoản: <b>{$name}</b><br>";
                        echo "Số tiền: <b>" . number_format($amount) . " VNĐ</b><br>";
                        echo "Nội dung CK: <b>{$note}</b><br><br>";
                        echo "<img src='{$qrUrl}' alt='QR chuyển khoản' style='width:100%;max-width:300px;'><br>";
                        echo "<i>Quét QR để thanh toán</i>";
                        echo "</div><br>";
                        ?>
                    </div>

                    <!-- Bank Transfer Payment Form (hidden by default) -->
                    <div id="bank_payment_form" style="display:none; margin-top:16px;">
                        <div class="form-group">
                            <label for="transaction_id">Mã Giao Dịch / Reference Number: (tuỳ chọn)</label>
                            <input type="text" id="transaction_id" name="transaction_id" placeholder="VD: MB123456789" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                            <small style="display:block;margin-top:4px;color:#666;">Nhập mã giao dịch từ ngân hàng của bạn để xác nhận thanh toán</small>
                        </div>

                        <div class="form-group">
                            <label for="transfer_proof">Ảnh Chứng Minh Chuyển Khoản: (tuỳ chọn)</label>
                            <input type="file" id="transfer_proof" name="transfer_proof" accept="image/*" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                            <small style="display:block;margin-top:4px;color:#666;">Tải ảnh chứng minh chuyển khoản để xác nhận nhanh hơn</small>
                        </div>
                    </div>

                    <button type="submit" name="confirm_order" class="btn btn-primary">Xác Nhận Đặt Hàng</button>
                </form>
            </div>

            <div class="order-summary">
                <h2>Tóm Tắt Đơn Hàng</h2>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Sản Phẩm</th>
                            <th>Giá</th>
                            <th>Số Lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($item['subtotal'], 0, ',', '.'); ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <h3 class="total">Tổng Tiền: <?php echo number_format($total_price, 0, ',', '.'); ?> đ</h3>
            </div>
        </div>
        <h3 style="margin-top:20px; text-align:center;">TỔNG THANH TOÁN: <?php echo number_format($total_price, 0, ',', '.'); ?> VNĐ</h3>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

<script>
function togglePaymentForm() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const bankForm = document.getElementById('bank_payment_form');
    const qrSection = document.getElementById('qr_bank_section');
    
    if (paymentMethod === 'bank_transfer') {
        bankForm.style.display = 'block';
        qrSection.style.display = 'block';
    } else {
        bankForm.style.display = 'none';
        qrSection.style.display = 'none';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePaymentForm();
});
</script>
