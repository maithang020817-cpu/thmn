<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="tz-card" style="padding:0;">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">✏️ Sửa danh mục</h4>
            </div>
            <div class="card-body" style="padding:1.5rem;">
                <form method="POST" action="/Category/update/<?php echo $category->id; ?>">
                    <div class="form-group">
                        <label><strong>Tên danh mục</strong></label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label><strong>Mô tả</strong></label>
                        <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning btn-block">💾 Cập nhật</button>
                    <a href="/Category/list" class="btn btn-secondary btn-block mt-2">← Quay lại</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
