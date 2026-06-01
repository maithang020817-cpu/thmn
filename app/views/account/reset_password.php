<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="tech-card" style="padding:0;">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">🔑 Đặt lại mật khẩu</h4>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($tokenError)): ?>
                    <div class="alert alert-danger text-center">
                        <strong>❌ <?= htmlspecialchars($tokenError, ENT_QUOTES) ?></strong>
                    </div>
                    <div class="text-center">
                        <a href="/account/forgotPassword" class="btn btn-warn-tech">Yêu cầu liên kết mới</a>
                    </div>
                <?php elseif (!empty($resetSuccess)): ?>
                    <div class="alert alert-success text-center">
                        ✅ <?= htmlspecialchars($resetSuccess, ENT_QUOTES) ?>
                    </div>
                    <div class="text-center">
                        <a href="/account/login" class="btn btn-tech">🔐 Đăng nhập ngay</a>
                    </div>
                <?php else: ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert-danger-tech p-3 rounded">
                            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES) ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="/account/doResetPassword">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES) ?>">
                        <div class="form-group">
                            <label>Mật khẩu mới</label>
                            <input type="password" name="password" class="form-control form-control-lg"
                                   placeholder="Ít nhất 6 ký tự" required>
                        </div>
                        <div class="form-group">
                            <label>Xác nhận mật khẩu mới</label>
                            <input type="password" name="confirmpassword" class="form-control form-control-lg"
                                   placeholder="Nhập lại mật khẩu" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">💾 Đặt lại mật khẩu</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
