<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="tz-card" style="padding:2.2rem;">
            <div class="tz-heading mb-4">✏️ Chỉnh sửa <em>sản phẩm</em></div>

            <?php if (!empty($errors)): ?>
            <div class="tz-alert-err mb-3">
                <ul class="mb-0 pl-3">
                    <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err, ENT_QUOTES) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="/Product/update" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $product->id ?>">
                <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Giá (VND)</label>
                        <input type="number" name="price" class="form-control" step="1000" min="0" value="<?= htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Danh mục</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->id ?>" <?= $category->id == $product->category_id ? 'selected' : '' ?>><?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <?php if (!empty($product->image)): ?>
                    <div class="mb-2">
                        <img src="/<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>" style="max-height:90px;border-radius:8px;border:1px solid var(--border);">
                        <small style="color:var(--muted);display:block;margin-top:4px;">Ảnh hiện tại — tải ảnh mới để thay đổi</small>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*" style="padding:.45rem .9rem;">
                </div>
                <div class="d-flex justify-content-between mt-3" style="gap:10px;">
                    <a href="/Product" class="btn-ghost-neon" style="padding:.52rem 1.3rem;text-decoration:none;border-radius:8px;">← Quay lại</a>
                    <button type="submit" class="btn-neon" style="padding:.58rem 2rem;border-radius:9px;cursor:pointer;border:none;">💾 Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
