<?php include 'app/views/shares/header.php'; ?>

<div class="row">
    <!-- Form -->
    <div class="col-md-7 mb-4">
        <div class="bg-white rounded" style="border:1px solid #eee;overflow:hidden;">
            <div style="background:#d70018;padding:14px 20px;">
                <h5 class="mb-0 text-white font-weight-700">📋 Thông tin đặt hàng</h5>
            </div>
            <div class="p-4">
                <form method="POST" action="/webbanhang/Product/processCheckout" onsubmit="return validateCheckout()">
                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Họ và tên</label>
                        <input type="text" name="name" class="form-control" placeholder="Nhập họ tên người nhận" required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Số điện thoại</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Nhập số điện thoại" required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Địa chỉ giao hàng</label>
                        <textarea id="address" name="address" class="form-control" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" required></textarea>
                    </div>

                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Phương thức thanh toán</label>

                        <div class="pm-option active-pm" onclick="selectPM(this,'cod')">
                            <span style="font-size:22px;">🚚</span>
                            <div>
                                <div style="font-weight:600;font-size:0.9rem;">Thanh toán khi nhận hàng (COD)</div>
                                <small class="text-muted">Trả tiền mặt cho shipper khi nhận hàng</small>
                            </div>
                        </div>

                        <div class="pm-option" onclick="selectPM(this,'momo')">
                            <span style="width:36px;height:36px;background:#ae2070;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:16px;flex-shrink:0;">M</span>
                            <div>
                                <div style="font-weight:600;font-size:0.9rem;">Ví MoMo</div>
                                <small class="text-muted">Quét mã QR để thanh toán qua MoMo</small>
                            </div>
                        </div>

                        <div class="pm-option" onclick="selectPM(this,'bank')">
                            <span style="font-size:24px;">🏦</span>
                            <div>
                                <div style="font-weight:600;font-size:0.9rem;">Chuyển khoản ngân hàng</div>
                                <small class="text-muted">Vietcombank · Techcombank · MB Bank</small>
                            </div>
                        </div>

                        <div class="pm-option" onclick="selectPM(this,'vnpay')">
                            <span style="width:36px;height:36px;background:#006dff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:16px;flex-shrink:0;">V</span>
                            <div>
                                <div style="font-weight:600;font-size:0.9rem;">VNPay</div>
                                <small class="text-muted">Thẻ ATM, thẻ quốc tế, QR Pay</small>
                            </div>
                        </div>

                        <input type="hidden" name="payment_method" id="payment_method" value="cod">
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="/webbanhang/Product/cart" class="btn btn-outline-secondary">← Quay lại</a>
                        <button type="submit" class="btn btn-cpn-primary btn-lg px-4">✅ Đặt hàng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tóm tắt -->
    <div class="col-md-5">
        <div class="bg-white rounded" style="border:1px solid #eee;overflow:hidden;">
            <div style="background:#222;padding:14px 20px;">
                <h6 class="mb-0 text-white font-weight-700">📦 Đơn hàng của bạn</h6>
            </div>
            <div class="p-0">
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $id => $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <div class="d-flex align-items-center p-3" style="border-bottom:1px solid #f0f0f0;">
                    <?php if (!empty($item['image'])): ?>
                        <img src="/webbanhang/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                             style="width:48px;height:48px;object-fit:contain;border-radius:6px;background:#fafafa;margin-right:12px;">
                    <?php else: ?>
                        <div style="width:48px;height:48px;background:#fafafa;border-radius:6px;display:flex;align-items:center;justify-content:center;margin-right:12px;font-size:1.3rem;">📱</div>
                    <?php endif; ?>
                    <div style="flex:1;">
                        <div style="font-size:0.85rem;font-weight:600;color:#1a1a1a;">
                            <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div style="font-size:0.8rem;color:#888;">x<?php echo $item['quantity']; ?></div>
                    </div>
                    <div style="color:#d70018;font-weight:700;font-size:0.9rem;">
                        <?php echo number_format($subtotal, 0, ',', '.'); ?>₫
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="p-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.88rem;">
                        <span class="text-muted">Tạm tính</span>
                        <span><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                        <span class="text-muted">Phí vận chuyển</span>
                        <span class="text-success font-weight-600">Miễn phí</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span style="font-weight:700;">Tổng cộng</span>
                        <span style="color:#d70018;font-weight:800;font-size:1.1rem;">
                            <?php echo number_format($total, 0, ',', '.'); ?>₫
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectPM(el, method) {
    document.querySelectorAll('.pm-option').forEach(o => o.classList.remove('active-pm'));
    el.classList.add('active-pm');
    document.getElementById('payment_method').value = method;
}
function validateCheckout() {
    let phone   = document.getElementById('phone').value.trim();
    let address = document.getElementById('address').value.trim();
    let errors  = [];
    if (!/^\d{9,11}$/.test(phone)) errors.push('Số điện thoại phải có 9-11 chữ số.');
    if (address.length < 10)       errors.push('Địa chỉ phải có ít nhất 10 ký tự.');
    if (errors.length > 0) { alert(errors.join('\n')); return false; }
    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>