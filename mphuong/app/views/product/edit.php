<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/public/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/index.php"><i class="bi bi-shop"></i> Shop HUTECH</a>
    </div>
</nav>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Sửa sản phẩm</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="/index.php?url=Product/edit/<?php echo $product->getID(); ?>"
                          enctype="multipart/form-data" onsubmit="return validateForm();">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?php echo htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8'); ?>" required>
                            <div class="form-text">Tối thiểu 10 ký tự, tối đa 100 ký tự.</div>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Giá (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="price" name="price"
                                   value="<?php echo htmlspecialchars($product->getPrice(), ENT_QUOTES, 'UTF-8'); ?>"
                                   step="1" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Hình ảnh sản phẩm</label>
                            <?php if ($product->getImage()): ?>
                                <div class="mb-2">
                                    <p class="text-muted small mb-1">Ảnh hiện tại:</p>
                                    <img src="/public/images/<?php echo htmlspecialchars($product->getImage(), ENT_QUOTES, 'UTF-8'); ?>"
                                         id="preview-img"
                                         style="width:150px;height:150px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                                </div>
                            <?php else: ?>
                                <div class="mb-2" id="preview-container" style="display:none;">
                                    <img id="preview-img" src="" alt="Preview"
                                         style="width:150px;height:150px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this);">
                            <div class="form-text">Để trống nếu không muốn thay đổi ảnh. Tối đa 2MB.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Lưu thay đổi</button>
                            <a href="/index.php?url=Product/list" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại danh sách</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            const container = document.getElementById('preview-container');
            if (container) container.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function validateForm() {
    let name = document.getElementById('name').value.trim();
    let price = document.getElementById('price').value;
    let errors = [];
    if (name.length < 10 || name.length > 100) errors.push('Tên sản phẩm phải có từ 10 đến 100 ký tự.');
    if (parseFloat(price) <= 0 || isNaN(parseFloat(price))) errors.push('Giá phải là một số dương lớn hơn 0.');
    if (errors.length > 0) { alert(errors.join('\n')); return false; }
    return true;
}
</script>
</body>
</html>
