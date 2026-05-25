<?php include 'app/views/shares/header.php'; ?>

<?php
$method = $_SESSION['payment_method'] ?? 'cod';
$notes  = [
    'cod'   => ['icon'=>'🚚', 'text'=>'Đơn hàng COD — Thanh toán tiền mặt khi nhận hàng.'],
    'momo'  => ['icon'=>'💜', 'text'=>'Đã thanh toán qua MoMo thành công.'],
    'bank'  => ['icon'=>'🏦', 'text'=>'Chuyển khoản ngân hàng đã được ghi nhận.'],
    'vnpay' => ['icon'=>'💙', 'text'=>'Đã thanh toán qua VNPay thành công.'],
];
$note = $notes[$method] ?? $notes['cod'];
unset($_SESSION['order_total'], $_SESSION['order_name'], $_SESSION['payment_method']);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="bg-white rounded text-center p-5" style="border:1px solid #eee;">
            <div style="width:80px;height:80px;background:#d70018;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2.5rem;">✅</div>
            <h3 class="mt-4 font-weight-800" style="color:#1a1a1a;font-weight:800;">Đặt hàng thành công!</h3>
            <p class="text-muted mt-2"><?php echo $note['icon'] . ' ' . $note['text']; ?></p>
            <hr>
            <div style="background:#fff8f8;border-radius:8px;padding:16px;text-align:left;font-size:0.88rem;line-height:1.9;">
                ✔ Chúng tôi sẽ liên hệ xác nhận đơn hàng trong vòng 30 phút<br>
                ✔ Giao hàng dự kiến trong 2-3 ngày làm việc<br>
                ✔ Hotline hỗ trợ: <strong style="color:#d70018;">1800 2097</strong>
            </div>
            <a href="/webbanhang/Product" class="btn btn-cpn-primary btn-lg mt-4 px-5">
                🛍️ Tiếp tục mua sắm
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>