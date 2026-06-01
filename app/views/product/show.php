<?php include 'app/views/shares/header.php'; ?>

<div class="mb-3">
    <a href="/Product" class="btn-ghost-neon" style="padding:.38rem .9rem;border-radius:7px;text-decoration:none;font-size:0.82rem;">← Quay lại</a>
</div>

<?php if ($product): ?>
<div class="tz-card" style="padding:2.2rem;">
    <div class="row">
        <!-- IMAGE -->
        <div class="col-md-5 mb-4 mb-md-0">
            <?php if (!empty($product->image)): ?>
                <img src="/<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>"
                     style="width:100%;border-radius:12px;object-fit:cover;max-height:370px;border:1px solid var(--border);">
            <?php else: ?>
                <div style="height:300px;background:var(--c2);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:1rem;border:1px solid var(--border);">
                    <span style="font-size:4rem;opacity:.3;">💻</span>
                    <span style="color:var(--muted);font-size:0.8rem;">Chưa có hình ảnh</span>
                </div>
            <?php endif; ?>
        </div>
        <!-- INFO -->
        <div class="col-md-7">
            <div style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Chi tiết sản phẩm</div>
            <h2 class="tz-heading" style="font-size:1.75rem;margin-bottom:0.8rem;">
                <?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <div style="margin-bottom:1rem;">
                <span class="tz-badge"><?= htmlspecialchars($product->category_name ?? 'Công nghệ', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div style="border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:1.1rem 0;margin-bottom:1.5rem;">
                <p style="color:var(--mid);line-height:1.8;font-size:0.87rem;margin:0;">
                    <?= nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')) ?>
                </p>
            </div>
            <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--neon);margin-bottom:1.5rem;">
                <?= number_format($product->price, 0, ',', '.') ?>
                <span style="font-size:0.9rem;color:var(--muted);font-weight:400;margin-left:4px;">₫</span>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="/Product/addToCart/<?= $product->id ?>" class="btn-neon" style="padding:.6rem 1.6rem;text-decoration:none;border-radius:9px;">
                    🛒 Thêm vào giỏ hàng
                </a>
                <?php if (SessionHelper::isAdmin()): ?>
                <a href="/Product/edit/<?= $product->id ?>" class="btn-amber" style="padding:.55rem 1.2rem;text-decoration:none;border-radius:8px;">✏️ Sửa</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="tz-card text-center" style="padding:4rem;">
    <div style="font-size:3rem;opacity:.3;margin-bottom:1rem;">❌</div>
    <p style="color:var(--muted);">Không tìm thấy sản phẩm!</p>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
