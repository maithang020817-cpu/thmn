<?php include 'app/views/shares/header.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<?php $orderId = 'VNP' . substr(time(), -8); ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow text-center">
      <div class="card-header text-white" style="background:#006dff">
        <h4 class="mb-0">💙 Thanh toán VNPay</h4>
      </div>
      <div class="card-body">
        <p class="text-muted">Mở app ngân hàng hoặc ví VNPay → Quét mã QR bên dưới</p>

        <div style="background:#fff;border-radius:12px;padding:14px;display:inline-block;margin:10px auto;border:1px solid #eee">
          <canvas id="vnpayQR"></canvas>
        </div>

        <div class="list-group mt-3 text-left">
          <div class="list-group-item d-flex justify-content-between">
            <span>Mã đơn hàng</span><strong><?php echo $orderId; ?></strong>
          </div>
          <div class="list-group-item d-flex justify-content-between">
            <span>Số tiền</span>
            <strong class="text-danger"><?php echo number_format($total,0,',','.'); ?> VND</strong>
          </div>
          <div class="list-group-item d-flex justify-content-between">
            <span>Hiệu lực QR</span>
            <strong class="text-success" id="timer">15:00</strong>
          </div>
        </div>

        <div class="mt-3">
          <span class="badge badge-primary p-2 mr-1">💳 Thẻ ATM</span>
          <span class="badge badge-warning p-2 mr-1">💳 Visa/Master</span>
          <span class="badge badge-success p-2">📱 App ngân hàng</span>
        </div>

        <div class="alert alert-primary mt-3 text-left">
          🔒 Giao dịch được bảo mật bởi VNPay &amp; SSL 256-bit.
        </div>

        <a href="/webbanhang/Product/orderConfirmation" class="btn btn-success btn-lg mt-2">
          ✅ Tôi đã thanh toán xong
        </a>
      </div>
    </div>
  </div>
</div>

<script>
new QRious({
  element: document.getElementById('vnpayQR'),
  size: 220,
  level: 'H',
  foreground: '#006dff',
  value: 'vnpay://pay?amount=<?php echo $total; ?>&order=<?php echo $orderId; ?>&name=<?php echo urlencode($order_name); ?>'
});

var secs = 900;
var iv = setInterval(function() {
  secs--;
  var el = document.getElementById('timer');
  if (!el) { clearInterval(iv); return; }
  if (secs <= 0) { el.textContent='Hết hạn'; el.style.color='red'; clearInterval(iv); return; }
  var m = String(Math.floor(secs/60)).padStart(2,'0');
  var s = String(secs%60).padStart(2,'0');
  el.textContent = m+':'+s;
  if (secs < 60) el.style.color='red';
}, 1000);
</script>

<?php include 'app/views/shares/footer.php'; ?>