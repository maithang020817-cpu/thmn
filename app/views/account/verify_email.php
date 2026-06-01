<?php include 'app/views/shares/header.php'; ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <?php if (!empty($verifySuccess)): ?>
            <div class="card border-success shadow">
                <div class="card-body p-5">
                    <div style="font-size:4rem;">✅</div>
                    <h3 class="text-success mt-3">Xác thực thành công!</h3>
                    <p style="color:var(--text-muted);font-size:0.85rem;"><?= htmlspecialchars($verifySuccess, ENT_QUOTES) ?></p>
                    <a href="/account/login" class="btn btn-success btn-lg">🔐 Đăng nhập ngay</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-danger shadow">
                <div class="card-body p-5">
                    <div style="font-size:4rem;">❌</div>
                    <h3 class="text-danger mt-3">Xác thực thất bại</h3>
                    <p style="color:var(--text-muted);font-size:0.85rem;"><?= htmlspecialchars($verifyError ?? 'Token không hợp lệ', ENT_QUOTES) ?></p>
                    <a href="/account/login" class="btn btn-tech-outline">Về trang đăng nhập</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'app/views/shares/footer.php'; ?>
