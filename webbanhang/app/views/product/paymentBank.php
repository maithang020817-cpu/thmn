<?php include 'app/views/shares/header.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<?php
$banks = [
    'vcb' => ['label'=>'Vietcombank', 'name'=>'VIETCOMBANK', 'stk'=>'1234567890', 'color'=>'#006b3c'],
    'tcb' => ['label'=>'Techcombank', 'name'=>'TECHCOMBANK', 'stk'=>'9876543210', 'color'=>'#d32f2f'],
    'mb'  => ['label'=>'MB Bank',     'name'=>'MB BANK',     'stk'=>'0123456789', 'color'=>'#1565c0'],
];
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow text-center">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">🏦 Chuyển khoản ngân hàng</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Chọn ngân hàng và chuyển khoản theo thông tin bên dưới</p>

                <div class="btn-group mb-3" role="group">
                    <?php foreach ($banks as $code => $b): ?>
                    <button type="button" class="btn btn-bank"
                            id="tab-<?php echo $code; ?>"
                            onclick="switchBank('<?php echo $code; ?>')"
                            style="background:<?php echo $b['color']; ?>;color:#fff;border:none;opacity:<?php echo $code==='vcb'?'1':'0.6'; ?>">
                        <?php echo $b['label']; ?>
                    </button>
                    <?php endforeach; ?>
                </div>

                <div style="background:#fff;border-radius:12px;padding:14px;display:inline-block;margin:6px auto">
                    <canvas id="bankQR"></canvas>
                </div>

                <div class="list-group mt-3 text-left" id="bankInfo"></div>

                <div class="alert alert-info mt-3 text-left">
                    ⚠️ Ghi đúng nội dung chuyển khoản để đơn hàng được xác nhận tự động.
                </div>

                <a href="/webbanhang/Product/orderConfirmation" class="btn btn-success btn-lg mt-2">
                    ✅ Tôi đã chuyển khoản xong
                </a>
            </div>
        </div>
    </div>
</div>

<script>
var banks = <?php echo json_encode($banks); ?>;
var total = <?php echo $total; ?>;
var orderName = '<?php echo addslashes(strtoupper($order_name)); ?>';
var qr;

function switchBank(code) {
    var b = banks[code];
    Object.keys(banks).forEach(k => {
        document.getElementById('tab-'+k).style.opacity = k===code ? '1' : '0.6';
    });
    if (!qr) {
        qr = new QRious({ element: document.getElementById('bankQR'), size: 220, level: 'H' });
    }
    qr.foreground = b.color;
    qr.value = 'STK:'+b.stk+'|NH:'+b.name+'|ST:'+total+'|ND:DH '+orderName;

    document.getElementById('bankInfo').innerHTML =
        row('Ngân hàng', b.name) +
        row('Số tài khoản', b.stk + ' <button class="btn btn-sm btn-outline-secondary py-0" onclick="cp(\''+b.stk+'\')">Copy</button>') +
        row('Chủ tài khoản', 'NGUYEN VAN A') +
        row('Số tiền', '<span class="text-danger font-weight-bold">'+fmt(total)+' VND</span>') +
        row('Nội dung CK', 'DH '+orderName+' <button class="btn btn-sm btn-outline-secondary py-0" onclick="cp(\'DH '+orderName+'\')">Copy</button>');
}

function row(l, v) {
    return '<div class="list-group-item d-flex justify-content-between align-items-center"><span>'+l+'</span><strong>'+v+'</strong></div>';
}
function fmt(n) { return new Intl.NumberFormat('vi-VN').format(n); }
function cp(txt) { navigator.clipboard.writeText(txt).then(() => alert('✅ Đã copy!')); }

switchBank('vcb');
</script>

<?php include 'app/views/shares/footer.php'; ?>