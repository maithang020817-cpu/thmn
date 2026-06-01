<?php include 'app/views/shares/header.php'; ?>

<section style="min-height:78vh;display:flex;align-items:center;padding:2rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="tz-card" style="padding:2.5rem 2.2rem;">
                    <div class="text-center mb-4">
                        <div style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:var(--text);margin-bottom:4px;display:flex;align-items:center;justify-content:center;gap:8px;">
                            <span style="width:8px;height:8px;border-radius:50%;background:var(--neon);box-shadow:0 0 10px var(--neon);display:inline-block;"></span>
                            Tech<span style="color:var(--neon);">Zone</span>
                        </div>
                        <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text);margin-bottom:4px;">Đăng nhập</div>
                        <p style="color:var(--muted);font-size:.82rem;">Chào mừng trở lại!</p>
                    </div>

                    <?php if (!empty($error)): ?>
                    <div class="tz-alert-err mb-3">⚠️ <?= htmlspecialchars($error, ENT_QUOTES) ?></div>
                    <?php endif; ?>

                    <form action="/account/checklogin" method="POST">
                        <?php $redirectUrl = $_GET['redirect'] ?? ''; if ($redirectUrl): ?>
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectUrl) ?>">
                        <?php endif; ?>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập"
                                   value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu</label>
                            <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                        </div>
                        <div class="form-group d-flex justify-content-between align-items-center">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember_me">
                                <label class="custom-control-label" for="rememberMe" style="color:var(--muted);font-size:.82rem;">Ghi nhớ</label>
                            </div>
                            <a href="/account/forgotPassword" style="color:var(--neon);font-size:.82rem;text-decoration:none;">Quên mật khẩu?</a>
                        </div>
                        <button class="btn-neon" type="submit" style="width:100%;padding:.6rem;font-size:.95rem;border-radius:9px;cursor:pointer;border:none;">Đăng nhập</button>
                        <div class="text-center mt-3" style="color:var(--muted);font-size:.82rem;">
                            Chưa có tài khoản? <a href="/account/register" style="color:var(--neon);font-weight:600;text-decoration:none;">Đăng ký ngay</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'app/views/shares/footer.php'; ?>
