<?php include 'app/views/shares/header.php'; ?>

<div class="tz-heading mb-4">🛒 Giỏ hàng <em>của bạn</em></div>

<?php if (!empty($cart)):
    $total = 0;
    foreach ($cart as $item) { $total += $item['price'] * $item['quantity']; }
?>
<div class="tz-card mb-4" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="tz-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-right">Thành tiền</th>
                    <th class="text-center">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $id => $item): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <?php if (!empty($item['image'])): ?>
                                <img src="/<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid var(--border);">
                            <?php else: ?>
                                <div style="width:52px;height:52px;background:var(--c2);border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.3rem;opacity:.4;">💻</div>
                            <?php endif; ?>
                            <span style="font-family:'Syne',sans-serif;font-weight:600;font-size:0.9rem;">
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                    </td>
                    <td style="color:var(--muted);font-size:0.85rem;"><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
                    <td class="text-center">
                        <span style="background:rgba(77,240,193,0.1);color:var(--neon);border:1px solid rgba(77,240,193,0.25);border-radius:6px;padding:3px 14px;font-weight:700;font-family:'Syne',sans-serif;"><?= $item['quantity'] ?></span>
                    </td>
                    <td class="text-right" style="font-family:'Syne',sans-serif;font-weight:800;color:var(--neon);"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>₫</td>
                    <td class="text-center">
                        <a href="/Product/removeFromCart/<?= $id ?>" class="btn-red" style="text-decoration:none;" onclick="return confirm('Xóa sản phẩm này?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div style="padding:1.4rem 1.5rem;border-top:1px solid var(--border);display:flex;justify-content:flex-end;align-items:center;gap:1rem;">
        <span style="color:var(--muted);font-size:0.85rem;">Tổng cộng:</span>
        <span style="font-family:'Syne',sans-serif;font-size:1.55rem;font-weight:800;color:var(--neon);"><?= number_format($total, 0, ',', '.') ?>₫</span>
    </div>
</div>

<div class="d-flex justify-content-between" style="flex-wrap:wrap;gap:10px;">
    <a href="/Product" class="btn-ghost-neon" style="padding:.52rem 1.3rem;text-decoration:none;">← Tiếp tục mua</a>
    <a href="/Product/checkout" class="btn-neon" style="padding:.6rem 2rem;font-size:0.95rem;text-decoration:none;border-radius:9px;">💳 Thanh toán ngay</a>
</div>

<?php else: ?>
<div class="tz-card text-center" style="padding:5rem 2rem;">
    <div style="font-size:4rem;opacity:.25;margin-bottom:1.2rem;">🛒</div>
    <h5 style="color:var(--muted);margin-bottom:1.5rem;">Giỏ hàng của bạn đang trống</h5>
    <a href="/Product" class="btn-neon" style="padding:.6rem 2rem;text-decoration:none;border-radius:9px;">Khám phá sản phẩm</a>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
