<?php include 'app/views/shares/header.php'; ?>

<div class="section-header">
    <h2>📦 Danh sách sản phẩm</h2>
    <a href="/webbanhang/Product/add" class="btn btn-cpn-primary">➕ Thêm sản phẩm</a>
</div>

<?php if (empty($products)): ?>
    <div class="card text-center py-5" style="border-radius:10px;border:none;">
        <div style="font-size:4rem">📦</div>
        <h5 class="mt-3 text-muted">Chưa có sản phẩm nào</h5>
        <a href="/webbanhang/Product/add" class="btn btn-cpn-primary mt-3 mx-auto" style="width:fit-content">➕ Thêm sản phẩm đầu tiên</a>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($products as $product): ?>
        <div class="col-6 col-md-4 col-lg-3 mb-4">
            <div class="product-card">
                <?php if (!empty($product->image)): ?>
                    <img src="/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                         class="card-img w-100" alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                <?php else: ?>
                    <div class="card-img-placeholder">📱</div>
                <?php endif; ?>

                <div class="card-body">
                    <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" style="text-decoration:none">
                        <div class="product-name"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></div>
                    </a>
                    <div class="product-price"><?php echo number_format($product->price, 0, ',', '.'); ?>₫</div>
                    <span class="badge-cat"><?php echo htmlspecialchars($product->category_name ?? 'Khác', ENT_QUOTES, 'UTF-8'); ?></span>

                    <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-add-cart">
                        🛒 Thêm vào giỏ
                    </a>

                    <div class="d-flex mt-2" style="gap:6px">
                        <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-edit-sm flex-fill text-center">✏️ Sửa</a>
                        <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>"
                           class="btn btn-del-sm flex-fill text-center"
                           onclick="return confirm('Xóa sản phẩm này?')">🗑️ Xóa</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>