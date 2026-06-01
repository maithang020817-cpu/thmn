<?php include 'app/views/shares/header.php'; ?>

<div class="tz-heading mb-4">💳 Thanh <em>toán</em></div>

<div class="row">
    <!-- FORM -->
    <div class="col-md-7 mb-4">
        <div class="tz-card" style="padding:2rem;">
            <div style="font-family:'Syne',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--neon);margin-bottom:1.4rem;">Thông tin đặt hàng</div>
            <form method="POST" action="/Product/processCheckout" onsubmit="return validateCheckout()">
                <div class="form-group">
                    <label>Họ và tên người nhận</label>
                    <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" required>
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="0912 345 678" required>
                </div>
                <div class="form-group">
                    <label>Địa chỉ giao hàng</label>
                    <textarea id="address" name="address" class="form-control" rows="3" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố" required></textarea>
                </div>

                <div class="form-group">
                    <label style="margin-bottom:.9rem;">Phương thức thanh toán</label>
                    <div class="pm-opt active-pm" onclick="selPM(this,'cod')">
                        <span style="font-size:1.4rem;">🚚</span>
                        <div><div style="font-weight:600;font-size:.88rem;color:var(--text);">Thanh toán khi nhận hàng (COD)</div>
                        <small style="color:var(--muted);">Trả tiền mặt cho shipper</small></div>
                    </div>
                    <div class="pm-opt" onclick="selPM(this,'momo')">
                        <span style="width:34px;height:34px;background:#ae2070;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:1rem;flex-shrink:0;">M</span>
                        <div><div style="font-weight:600;font-size:.88rem;color:var(--text);">Ví MoMo</div>
                        <small style="color:var(--muted);">Quét mã QR thanh toán</small></div>
                    </div>
                    <div class="pm-opt" onclick="selPM(this,'bank')">
                        <span style="font-size:1.4rem;">🏦</span>
                        <div><div style="font-weight:600;font-size:.88rem;color:var(--text);">Chuyển khoản ngân hàng</div>
                        <small style="color:var(--muted);">Vietcombank · Techcombank · MB Bank</small></div>
                    </div>
                    <div class="pm-opt" onclick="selPM(this,'vnpay')">
                        <span style="width:34px;height:34px;background:#006dff;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;flex-shrink:0;">V</span>
                        <div><div style="font-weight:600;font-size:.88rem;color:var(--text);">VNPay</div>
                        <small style="color:var(--muted);">Thẻ ATM · Thẻ quốc tế · QR Pay</small></div>
                    </div>
                    <input type="hidden" name="payment_method" id="payment_method" value="cod">
                </div>

                <div class="d-flex justify-content-between mt-2" style="gap:10px;">
                    <a href="/Product/cart" class="btn-ghost-neon" style="padding:.52rem 1.2rem;text-decoration:none;border-radius:8px;">← Quay lại</a>
                    <button type="submit" class="btn-neon" style="padding:.58rem 2rem;font-size:.95rem;border-radius:9px;cursor:pointer;">Đặt hàng ngay ✅</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="col-md-5">
        <div class="tz-card" style="padding:1.5rem;position:sticky;top:80px;">
            <div style="font-family:'Syne',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--neon);margin-bottom:1.2rem;">Tóm tắt đơn hàng</div>
            <?php $total = 0; foreach ($_SESSION['cart'] as $id => $item):
                $sub = $item['price'] * $item['quantity']; $total += $sub; ?>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:.75rem 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-size:.85rem;font-weight:600;color:var(--text);"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></div>
                    <small style="color:var(--muted);">x<?= $item['quantity'] ?> × <?= number_format($item['price'], 0, ',', '.') ?>₫</small>
                </div>
                <span style="color:var(--neon);font-weight:700;font-family:'Syne',sans-serif;white-space:nowrap;margin-left:1rem;"><?= number_format($sub, 0, ',', '.') ?>₫</span>
            </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding-top:1.1rem;">
                <span style="color:var(--muted);font-size:.88rem;">Tổng cộng:</span>
                <span style="font-family:'Syne',sans-serif;font-size:1.45rem;font-weight:800;color:var(--neon);"><?= number_format($total, 0, ',', '.') ?>₫</span>
            </div>
        </div>
    </div>
</div>

<style>
.pm-opt {
    cursor:pointer; border:1px solid var(--border); border-radius:10px;
    padding:11px 14px; margin-bottom:7px;
    display:flex; align-items:center; gap:12px;
    transition:all .2s; background:transparent;
}
.pm-opt:hover { border-color:rgba(77,240,193,0.3); background:rgba(77,240,193,0.03); }
.active-pm { border-color:var(--neon) !important; background:rgba(77,240,193,0.05) !important; }
</style>
<script>
function selPM(el, method) {
    document.querySelectorAll('.pm-opt').forEach(o => o.classList.remove('active-pm'));
    el.classList.add('active-pm');
    document.getElementById('payment_method').value = method;
}
function validateCheckout() {
    let phone = document.getElementById('phone').value.trim();
    let address = document.getElementById('address').value.trim();
    let errors = [];
    if (!/^\d{9,11}$/.test(phone)) errors.push('Số điện thoại phải có 9–11 chữ số.');
    if (address.length < 10) errors.push('Địa chỉ phải có ít nhất 10 ký tự.');
    if (errors.length > 0) { alert(errors.join('\n')); return false; }
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
