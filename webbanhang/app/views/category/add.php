<?php include 'app/views/shares/header.php'; ?>

<!-- Breadcrumb -->
<nav style="font-size:13px;margin-bottom:16px;">
    <a href="/webbanhang/Category" style="color:#d70018;text-decoration:none;">📂 Danh mục</a>
    <span class="text-muted mx-2">/</span>
    <span class="text-muted">Thêm danh mục</span>
</nav>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="bg-white rounded" style="border:1px solid #e8e8e8;overflow:hidden;">
            <div style="background:#d70018;padding:14px 20px;">
                <h5 class="mb-0 text-white font-weight-700">➕ Thêm danh mục mới</h5>
            </div>
            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" style="border-radius:8px;font-size:0.88rem;">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/webbanhang/Category/add">
                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               placeholder="VD: Điện thoại, Laptop, Phụ kiện..."
                               value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600;font-size:0.9rem;">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Mô tả ngắn về danh mục này..."><?php echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="/webbanhang/Category" class="btn btn-outline-secondary">← Quay lại</a>
                        <button type="submit" class="btn btn-cpn-primary px-4">💾 Lưu danh mục</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>