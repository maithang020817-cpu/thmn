<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-2">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?php include 'app/views/account/profile_sidebar.php'; ?>
    </div>

    <div class="col-md-9">
        <div class="tz-card" style="padding:0;">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">👥 Quản lý người dùng</h5>
                <span class="badge badge-light"><?= count($accounts) ?> tài khoản</span>
            </div>
            <div class="card-body" style="padding:1.5rem;">

                <!-- Tìm kiếm -->
                <form method="GET" action="/account/manageUsers" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="🔍 Tìm theo username, họ tên, email..."
                               value="<?= htmlspecialchars($search ?? '', ENT_QUOTES) ?>">
                        <div class="input-group-append">
                            <button class="btn btn-ghost-neon" type="submit">Tìm</button>
                            <?php if (!empty($search)): ?>
                                <a href="/account/manageUsers" class="btn btn-outline-danger">✕ Xoá</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead style="">
                            <tr>
                                <th>#</th>
                                <th>Người dùng</th>
                                <th>Email</th>
                                <th>Vai trò</th>
                                <th>Trạng thái</th>
                                <th>Email xác thực</th>
                                <th>Ngày tạo</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($accounts as $acc): ?>
                            <tr class="<?= !$acc->is_active ? 'table-secondary' : '' ?>">
                                <td><?= $acc->id ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php
                                        $avatarSrc = !empty($acc->avatar)
                                            ? '/' . $acc->avatar
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($acc->fullname) . '&size=32&background=6c757d&color=fff';
                                        ?>
                                        <img src="<?= $avatarSrc ?>" class="rounded-circle mr-2"
                                             style="width:32px;height:32px;object-fit:cover;" alt="">
                                        <div>
                                            <strong><?= htmlspecialchars($acc->fullname, ENT_QUOTES) ?></strong><br>
                                            <small style="color:var(--muted);font-size:0.85rem;">@<?= htmlspecialchars($acc->username, ENT_QUOTES) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><small><?= htmlspecialchars($acc->email ?? '—', ENT_QUOTES) ?></small></td>
                                <td>
                                    <?php if ($acc->role !== 'admin'): ?>
                                    <form method="POST" action="/account/updateRole" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $acc->id ?>">
                                        <select name="role" class="form-control form-control-sm"
                                                style="width:80px;display:inline;"
                                                onchange="this.form.submit()">
                                            <option value="user"  <?= $acc->role == 'user'  ? 'selected' : '' ?>>User</option>
                                            <option value="admin" <?= $acc->role == 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                    </form>
                                    <?php else: ?>
                                        <span style="background:rgba(239,68,68,0.15);color:var(--danger);border:1px solid rgba(239,68,68,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($acc->is_active): ?>
                                        <span style="background:rgba(16,185,129,0.15);color:var(--success);border:1px solid rgba(16,185,129,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">✓ Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">✗ Bị khoá</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($acc->email_verified): ?>
                                        <span style="background:rgba(16,185,129,0.15);color:var(--success);border:1px solid rgba(16,185,129,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">✓</span>
                                    <?php else: ?>
                                        <span style="background:rgba(245,158,11,0.15);color:var(--warning);border:1px solid rgba(245,158,11,0.3);border-radius:4px;padding:3px 8px;font-size:0.75rem;">Chưa</span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= date('d/m/Y', strtotime($acc->created_at)) ?></small></td>
                                <td>
                                    <?php if ($acc->role !== 'admin'): ?>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/account/toggleActive?id=<?= $acc->id ?>"
                                           class="btn <?= $acc->is_active ? 'btn-warning' : 'btn-success' ?>"
                                           title="<?= $acc->is_active ? 'Khoá' : 'Mở khoá' ?>"
                                           onclick="return confirm('<?= $acc->is_active ? 'Khoá tài khoản này?' : 'Mở khoá tài khoản này?' ?>')">
                                            <?= $acc->is_active ? '🔒' : '🔓' ?>
                                        </a>
                                        <a href="/account/deleteUser?id=<?= $acc->id ?>"
                                           class="btn btn-red" title="Xoá"
                                           onclick="return confirm('Xác nhận xoá tài khoản <?= htmlspecialchars($acc->username, ENT_QUOTES) ?>?')">
                                            🗑
                                        </a>
                                    </div>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($accounts)): ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">Không tìm thấy tài khoản nào.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
