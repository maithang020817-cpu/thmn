<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-2">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?php include 'app/views/account/profile_sidebar.php'; ?>
    </div>

    <div class="col-md-9">
        <div class="tz-card" style="padding:0;">
            <div style="background:rgba(0,0,0,0.3);border-bottom:1px solid var(--border);padding:1.2rem 1.5rem;">
                <h5 class="mb-0">🔒 Đổi mật khẩu</h5>
            </div>
            <div class="card-body p-4">

                <?php if (!empty($success)): ?>
                    <div class="tz-alert-ok p-3 rounded">✅ <?= htmlspecialchars($success, ENT_QUOTES) ?></div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="tz-alert-err p-3 rounded">
                        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/account/doChangePassword">
                    <div class="form-group">
                        <label>Mật khẩu hiện tại</label>
                        <input type="password" name="old_password" class="form-control" placeholder="Nhập mật khẩu hiện tại" required>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Ít nhất 6 ký tự" required>
                    </div>
                    <div class="form-group">
                        <label>Xác nhận mật khẩu mới</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
                    </div>
                    <button type="submit" class="btn btn-dark btn-lg">💾 Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
