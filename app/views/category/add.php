<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="tz-card" style="padding:0;">
            <div style="background:rgba(16,185,129,0.1);border-bottom:1px solid var(--border);padding:1.2rem 1.5rem;">
                <h4 class="mb-0">➕ Thêm danh mục mới</h4>
            </div>
            <div class="card-body" style="padding:1.5rem;">
                <form method="POST" action="/Category/save">
                    <div class="form-group">
                        <label><strong>Tên danh mục</strong></label>
                        <input type="text" name="name" class="form-control" placeholder="Nhập tên danh mục" required>
                    </div>
                    <div class="form-group">
                        <label><strong>Mô tả</strong></label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Nhập mô tả"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">💾 Lưu danh mục</button>
                    <a href="/Category/list" class="btn btn-secondary btn-block mt-2">← Quay lại</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
