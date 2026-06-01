<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4" style="flex-wrap:wrap;gap:10px;">
    <div class="tz-heading">📂 Danh <em>mục</em></div>
    <a href="/Category/add" class="btn-neon" style="padding:.45rem 1.2rem;text-decoration:none;border-radius:8px;">+ Thêm danh mục</a>
</div>

<?php if (!empty($success)): ?>
<div class="tz-alert-ok mb-3">✅ <?= htmlspecialchars($success, ENT_QUOTES) ?></div>
<?php endif; ?>

<?php if (!empty($categories)): ?>
<div class="tz-card" style="overflow:hidden;">
    <table class="tz-table">
        <thead><tr>
            <th>#</th><th>Tên danh mục</th><th>Slug</th><th class="text-center">Thao tác</th>
        </tr></thead>
        <tbody>
            <?php foreach ($categories as $i => $cat): ?>
            <tr>
                <td style="color:var(--muted);"><?= $i+1 ?></td>
                <td style="font-weight:600;"><?= htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8') ?></td>
                <td style="color:var(--muted);font-size:.82rem;font-family:monospace;"><?= htmlspecialchars($cat->slug ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-center">
                    <div style="display:flex;gap:6px;justify-content:center;">
                        <a href="/Category/edit/<?= $cat->id ?>" class="btn-amber" style="padding:.32rem .8rem;text-decoration:none;border-radius:6px;">✏️ Sửa</a>
                        <a href="/Category/delete/<?= $cat->id ?>" class="btn-red" style="padding:.32rem .8rem;text-decoration:none;border-radius:6px;" onclick="return confirm('Xóa danh mục này?')">🗑️ Xóa</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="tz-card text-center" style="padding:3.5rem;">
    <p style="color:var(--muted);">Chưa có danh mục nào.</p>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
