<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center mt-2">
    <div class="col-md-7 col-lg-6">
        <div class="tz-card" style="padding:2.5rem 2.2rem;">
            <div class="text-center mb-4">
                <div style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:var(--text);display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:4px;">
                    <span style="width:8px;height:8px;border-radius:50%;background:var(--neon);box-shadow:0 0 10px var(--neon);display:inline-block;"></span>
                    Tech<span style="color:var(--neon);">Zone</span>
                </div>
                <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text);">Tạo tài khoản</div>
            </div>

            <?php if (!empty($success)): ?>
            <div class="tz-alert-ok mb-3">✅ <?= htmlspecialchars($success, ENT_QUOTES) ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="tz-alert-err mb-3">
                <ul class="mb-0 pl-3">
                    <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err, ENT_QUOTES) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (empty($success)): ?>
            <form method="POST" action="/account/save">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Username <span style="color:var(--neon3);">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập"
                               value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES) ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Họ và tên <span style="color:var(--neon3);">*</span></label>
                        <input type="text" name="fullname" class="form-control" placeholder="Họ tên đầy đủ"
                               value="<?= htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES) ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email <span style="color:var(--neon3);">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="Địa chỉ email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES) ?>" required>
                    <small style="color:var(--muted);font-size:.76rem;">Dùng để xác thực tài khoản</small>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Mật khẩu <span style="color:var(--neon3);">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Ít nhất 6 ký tự" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Xác nhận mật khẩu <span style="color:var(--neon3);">*</span></label>
                        <input type="password" name="confirmpassword" class="form-control" placeholder="Nhập lại" required>
                    </div>
                </div>
                <button type="submit" class="btn-neon" style="width:100%;padding:.6rem;font-size:.95rem;border-radius:9px;cursor:pointer;border:none;">Tạo tài khoản</button>
                <div class="text-center mt-3" style="color:var(--muted);font-size:.82rem;">
                    Đã có tài khoản? <a href="/account/login" style="color:var(--neon);font-weight:600;text-decoration:none;">Đăng nhập</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
