<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="tz-card" style="padding:0;">
            <div class="card-header bg-warning text-dark text-center">
                <h4 class="mb-0">🔓 Quên mật khẩu</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-muted text-center">Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết đặt lại mật khẩu.</p>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= $type ?? 'info' ?>">
                        <?= htmlspecialchars($message, ENT_QUOTES) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/account/sendResetLink">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control form-control-lg"
                               placeholder="Nhập địa chỉ email" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES) ?>">
                    </div>
                    <button type="submit" class="btn btn-warning btn-block btn-lg">📧 Gửi liên kết đặt lại</button>
                </form>
                <div class="text-center mt-3">
                    <a href="/account/login">← Quay lại đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
