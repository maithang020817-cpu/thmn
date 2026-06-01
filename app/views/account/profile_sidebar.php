<?php
$avatarSrc = !empty($_SESSION['avatar']) ? '/' . $_SESSION['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['fullname'] ?? 'User') . '&background=6c757d&color=fff&size=100';
$currentUri = $_SERVER['REQUEST_URI'];
?>
<div class="card shadow mb-3">
    <div class="card-body text-center">
        <img src="<?= $avatarSrc ?>" alt="Avatar" class="rounded-circle mb-3"
             style="width:90px;height:90px;object-fit:cover;border:3px solid #dee2e6;">
        <h6 class="font-weight-bold mb-0"><?= htmlspecialchars($_SESSION['fullname'] ?? '', ENT_QUOTES) ?></h6>
        <small style="color:var(--muted);font-size:0.85rem;">@<?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES) ?></small>
        <br>
        <span class="badge badge-<?= SessionHelper::isAdmin() ? 'danger' : 'secondary' ?> mt-1">
            <?= SessionHelper::getRole() ?>
        </span>
        <?php if (empty($_SESSION['email_verified'])): ?>
            <div class="mt-2">
                <span style="background:rgba(245,158,11,0.15);color:var(--warning);border:1px solid rgba(245,158,11,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">⚠ Email chưa xác thực</span>
                <br>
                <a href="/account/resendVerify" class="small text-warning">Gửi lại email</a>
            </div>
        <?php else: ?>
            <div class="mt-1"><span style="background:rgba(16,185,129,0.15);color:var(--success);border:1px solid rgba(16,185,129,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">✓ Email đã xác thực</span></div>
        <?php endif; ?>
    </div>
    <div class="list-group list-group-flush">
        <a href="/account/profile"
           class="list-group-item list-group-item-action <?= strpos($currentUri, '/profile') !== false ? 'active' : '' ?>">
            👤 Hồ sơ cá nhân
        </a>
        <a href="/account/changePassword"
           class="list-group-item list-group-item-action <?= strpos($currentUri, '/changePassword') !== false ? 'active' : '' ?>">
            🔒 Đổi mật khẩu
        </a>
        <?php if (SessionHelper::isAdmin()): ?>
        <a href="/account/manageUsers"
           class="list-group-item list-group-item-action text-danger <?= strpos($currentUri, '/manageUsers') !== false ? 'active' : '' ?>">
            👥 Quản lý người dùng
        </a>
        <?php endif; ?>
        <a href="/account/logout" class="list-group-item list-group-item-action text-danger">
            🚪 Đăng xuất
        </a>
    </div>
</div>
