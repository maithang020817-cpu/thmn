<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="tz-card" style="padding:2.2rem;">
            <div class="tz-heading mb-4">+ Thêm <em>sản phẩm</em></div>

            <?php if (!empty($errors)): ?>
            <div class="tz-alert-err mb-3">
                <ul class="mb-0 pl-3">
                    <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err, ENT_QUOTES) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="/Product/save" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tên sản phẩm <span style="color:var(--neon3);">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="VD: MacBook Pro M3 16-inch"
                           value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES) ?>" required>
                </div>
                <div class="form-group">
                    <label>Mô tả sản phẩm</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Mô tả chi tiết tính năng, thông số kỹ thuật..."><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES) ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Giá (VND) <span style="color:var(--neon3);">*</span></label>
                        <input type="number" name="price" class="form-control" placeholder="VD: 35000000"
                               value="<?= htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES) ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Danh mục</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Chọn danh mục --</option>
                            <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= (($_POST['category_id'] ?? '') == $cat->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Hình ảnh sản phẩm</label>
                    <input type="file" name="image" class="form-control" accept="image/*" style="padding:.45rem .9rem;">
                </div>
                <div class="d-flex justify-content-between mt-3" style="gap:10px;">
                    <a href="/Product" class="btn-ghost-neon" style="padding:.52rem 1.3rem;text-decoration:none;border-radius:8px;">← Quay lại</a>
                    <button type="submit" class="btn-neon" style="padding:.58rem 2rem;border-radius:9px;cursor:pointer;border:none;">Lưu sản phẩm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
