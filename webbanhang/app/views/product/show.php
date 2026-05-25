<?php include 'app/views/shares/header.php'; ?>

<!-- Breadcrumb -->
<nav class="cpn-breadcrumb mb-3" style="background:transparent;padding:0">
    <a href="/webbanhang/Product">Trang chủ</a>
    <span class="text-muted mx-2">/</span>
    <span class="text-muted"><?php echo htmlspecialchars($product->name ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
</nav>

<?php if ($product): ?>
<div class="row">
    <!-- Ảnh sản phẩm -->
    <div class="col-md-5 mb-4">
        <div class="bg-white rounded" style="border:1px solid #eee;padding:20px;text-align:center;">
            <?php if (!empty($product->image)): ?>
                <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                     class="img-fluid" style="max-height:320px;object-fit:contain;"
                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
            <?php else: ?>
                <div style="height:280px;display:flex;align-items:center;justify-content:center;font-size:6rem;color:#ddd;">📱</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="col-md-7">
        <div class="bg-white rounded p-4" style="border:1px solid #eee;">
            <span class="badge-cat mb-2 d-inline-block"><?php echo htmlspecialchars($product->category_name ?? 'Khác', ENT_QUOTES, 'UTF-8'); ?></span>
            <h2 class="font-weight-800 mt-1" style="font-size:1.4rem;color:#1a1a1a;font-weight:800;">
                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
            </h2>

            <div style="font-size:1.8rem;font-weight:800;color:#d70018;margin:12px 0;">
                <?php echo number_format($product->price, 0, ',', '.'); ?>₫
            </div>

            <!-- Khuyến mãi giả lập -->
            <div style="background:#fff8f8;border:1px solid #ffd0d0;border-radius:8px;padding:12px 16px;margin-bottom:16px;">
                <div style="font-weight:700;color:#d70018;font-size:0.9rem;margin-bottom:6px;">🎁 Ưu đãi kèm theo</div>
                <div style="font-size:0.82rem;color:#555;line-height:1.8">
                    ✔ Bảo hành chính hãng 12 tháng<br>
                    ✔ Hỗ trợ đổi trả 30 ngày<br>
                    ✔ Miễn phí giao hàng toàn quốc
                </div>
            </div>

            <p style="color:#555;font-size:0.9rem;line-height:1.7">
                <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
            </p>

            <div class="d-flex mt-4" style="gap:10px;flex-wrap:wrap;">
                <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>"
                   class="btn btn-cpn-primary btn-lg" style="flex:1;min-width:160px;">
                    🛒 Thêm vào giỏ hàng
                </a>
                <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>"
                   class="btn btn-outline-secondary">✏️ Sửa</a>
                <a href="/webbanhang/Product" class="btn btn-outline-secondary">← Quay lại</a>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <div class="alert alert-danger">Không tìm thấy sản phẩm!</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>