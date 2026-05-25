<?php include 'app/views/shares/header.php'; ?>

<div class="section-header">
    <h2>📂 Quản lý danh mục</h2>
    <a href="/webbanhang/Category/add" class="btn btn-cpn-primary">➕ Thêm danh mục</a>
</div>

<?php if (empty($categories)): ?>
    <div class="bg-white rounded text-center py-5" style="border:1px solid #eee;">
        <div style="font-size:3rem;">📂</div>
        <h5 class="mt-3 text-muted">Chưa có danh mục nào</h5>
        <a href="/webbanhang/Category/add" class="btn btn-cpn-primary mt-3">➕ Thêm danh mục đầu tiên</a>
    </div>
<?php else: ?>
    <div class="bg-white rounded" style="border:1px solid #e8e8e8;overflow:hidden;">
        <table class="table mb-0" style="font-size:0.9rem;">
            <thead style="background:#f8f8f8;">
                <tr>
                    <th style="width:60px;color:#555;font-weight:700;border:none;">#</th>
                    <th style="color:#555;font-weight:700;border:none;">Tên danh mục</th>
                    <th style="color:#555;font-weight:700;border:none;">Mô tả</th>
                    <th style="color:#555;font-weight:700;border:none;text-align:center;width:120px;">Sản phẩm</th>
                    <th style="color:#555;font-weight:700;border:none;text-align:center;width:150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr style="border-color:#f5f5f5;">
                    <td style="color:#999;vertical-align:middle;"><?php echo $cat->id; ?></td>
                    <td style="vertical-align:middle;">
                        <span style="font-weight:600;color:#1a1a1a;">
                            <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td style="vertical-align:middle;color:#777;font-size:0.85rem;">
                        <?php echo htmlspecialchars($cat->description ?? '—', ENT_QUOTES, 'UTF-8'); ?>
                    </td>
                    <td style="vertical-align:middle;text-align:center;">
                        <span style="background:#fff0f0;color:#d70018;border-radius:20px;padding:3px 12px;font-size:0.82rem;font-weight:700;">
                            <?php echo $cat->product_count; ?> sp
                        </span>
                    </td>
                    <td style="vertical-align:middle;text-align:center;">
                        <div class="d-flex justify-content-center" style="gap:6px;">
                            <a href="/webbanhang/Category/edit/<?php echo $cat->id; ?>"
                               class="btn btn-sm"
                               style="background:#fff;border:1px solid #ddd;color:#555;border-radius:6px;font-size:12px;padding:4px 12px;">
                                ✏️ Sửa
                            </a>
                            <a href="/webbanhang/Category/delete/<?php echo $cat->id; ?>"
                               onclick="return confirm('Xóa danh mục «<?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>»?\nCác sản phẩm thuộc danh mục này sẽ không bị xóa.')"
                               class="btn btn-sm"
                               style="background:#fff;border:1px solid #ffd0d0;color:#d70018;border-radius:6px;font-size:12px;padding:4px 12px;">
                                🗑️ Xóa
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>