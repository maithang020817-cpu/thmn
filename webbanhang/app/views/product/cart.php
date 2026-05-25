<?php include 'app/views/shares/header.php'; ?>

<div class="section-header">
    <h2>🛒 Giỏ hàng của bạn</h2>
</div>

<?php if (!empty($cart)): ?>
    <?php
        $total = 0;
        foreach ($cart as $item) { $total += $item['price'] * $item['quantity']; }
    ?>
    <div class="row">
        <!-- Bảng giỏ hàng -->
        <div class="col-md-7 mb-4">
            <div class="bg-white rounded" style="border:1px solid #e8e8e8;overflow:hidden;">
                <div style="background:#f8f8f8;padding:12px 20px;border-bottom:1px solid #eee;">
                    <span style="font-weight:700;font-size:0.95rem;color:#333;">
                        Sản phẩm (<?php echo count($cart); ?>)
                    </span>
                </div>
                <?php foreach ($cart as $id => $item): ?>
                <div class="d-flex align-items-center p-3" style="border-bottom:1px solid #f5f5f5;gap:14px;">
                    <!-- Ảnh -->
                    <?php if (!empty($item['image'])): ?>
                        <img src="/webbanhang/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                             style="width:72px;height:72px;object-fit:contain;background:#fafafa;border-radius:8px;padding:4px;flex-shrink:0;">
                    <?php else: ?>
                        <div style="width:72px;height:72px;background:#fafafa;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;flex-shrink:0;">📱</div>
                    <?php endif; ?>

                    <!-- Tên -->
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;font-size:0.9rem;color:#1a1a1a;line-height:1.4;">
                            <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div style="font-size:0.8rem;color:#999;margin-top:4px;">Bảo hành 12 tháng</div>
                    </div>

                    <!-- Số lượng -->
                    <div style="text-align:center;flex-shrink:0;">
                        <div style="font-size:0.75rem;color:#999;margin-bottom:4px;">Số lượng</div>
                        <span style="background:#f5f5f5;border-radius:6px;padding:4px 14px;font-weight:700;font-size:0.9rem;">
                            <?php echo $item['quantity']; ?>
                        </span>
                    </div>

                    <!-- Giá -->
                    <div style="text-align:right;flex-shrink:0;min-width:110px;">
                        <div style="color:#d70018;font-weight:800;font-size:1rem;">
                            <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫
                        </div>
                        <div style="font-size:0.78rem;color:#bbb;text-decoration:line-through;">
                            <?php echo number_format($item['price'], 0, ',', '.'); ?>₫/sp
                        </div>
                    </div>

                    <!-- Xóa -->
                    <a href="/webbanhang/Product/removeFromCart/<?php echo $id; ?>"
                       onclick="return confirm('Xóa sản phẩm này?')"
                       style="color:#ccc;font-size:1.1rem;text-decoration:none;flex-shrink:0;padding:4px 8px;border-radius:4px;transition:color 0.2s;"
                       onmouseover="this.style.color='#d70018'" onmouseout="this.style.color='#ccc'">✕</a>
                </div>
                <?php endforeach; ?>

                <div class="p-3">
                    <a href="/webbanhang/Product" class="btn btn-outline-secondary btn-sm">
                        ← Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>

        <!-- Tóm tắt đơn hàng -->
        <div class="col-md-5 mb-4">
            <div class="bg-white rounded" style="border:1px solid #e8e8e8;overflow:hidden;position:sticky;top:20px;">
                <div style="background:#f8f8f8;padding:12px 20px;border-bottom:1px solid #eee;">
                    <span style="font-weight:700;font-size:0.95rem;color:#333;">Tóm tắt đơn hàng</span>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-3" style="font-size:0.9rem;">
                        <span style="color:#666;">Tạm tính</span>
                        <span style="font-weight:600;"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3" style="font-size:0.9rem;">
                        <span style="color:#666;">Phí vận chuyển</span>
                        <span style="color:#27ae60;font-weight:600;">Miễn phí</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3" style="font-size:0.9rem;">
                        <span style="color:#666;">Giảm giá</span>
                        <span style="color:#d70018;font-weight:600;">—</span>
                    </div>

                    <div style="border-top:2px dashed #eee;margin:16px 0;"></div>

                    <div class="d-flex justify-content-between mb-4">
                        <span style="font-weight:700;font-size:1rem;">Tổng cộng</span>
                        <span style="color:#d70018;font-weight:800;font-size:1.3rem;">
                            <?php echo number_format($total, 0, ',', '.'); ?>₫
                        </span>
                    </div>

                    <a href="/webbanhang/Product/checkout"
                       class="btn btn-block btn-lg"
                       style="background:#d70018;color:#fff;font-weight:700;border-radius:8px;font-size:1rem;padding:14px;">
                        💳 Thanh toán ngay
                    </a>

                    <div class="text-center mt-3" style="font-size:0.8rem;color:#999;">
                        🔒 Thanh toán an toàn & bảo mật
                    </div>

                    <!-- Phương thức thanh toán -->
                    <div class="mt-3 d-flex justify-content-center" style="gap:8px;flex-wrap:wrap;">
                        <span style="background:#f5f5f5;border-radius:4px;padding:4px 10px;font-size:0.75rem;color:#555;">💳 COD</span>
                        <span style="background:#f5f5f5;border-radius:4px;padding:4px 10px;font-size:0.75rem;color:#ae2070;font-weight:600;">MoMo</span>
                        <span style="background:#f5f5f5;border-radius:4px;padding:4px 10px;font-size:0.75rem;color:#006dff;font-weight:600;">VNPay</span>
                        <span style="background:#f5f5f5;border-radius:4px;padding:4px 10px;font-size:0.75rem;color:#006b3c;font-weight:600;">ATM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="bg-white rounded text-center py-5" style="border:1px solid #eee;">
        <div style="font-size:4rem;">🛒</div>
        <h5 class="mt-3 text-muted">Giỏ hàng của bạn đang trống</h5>
        <a href="/webbanhang/Product" class="btn mt-3" style="background:#d70018;color:#fff;font-weight:600;border-radius:8px;padding:10px 28px;">
            🛍️ Mua sắm ngay
        </a>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>