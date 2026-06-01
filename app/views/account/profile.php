<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-2">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?php include 'app/views/account/profile_sidebar.php'; ?>
    </div>

    <div class="col-md-9">

        <?php if (!empty($success)): ?>
            <div class="tz-alert-ok p-3 rounded">✅ <?= htmlspecialchars($success, ENT_QUOTES) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="tz-alert-err p-3 rounded">
                <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <!-- Ảnh đại diện -->
        <div class="card shadow mb-3">
            <div class="card-header"><h6 class="mb-0">🖼 Ảnh đại diện</h6></div>
            <div class="card-body" style="padding:1.5rem;">
                <div class="d-flex align-items-center">
                    <?php
                    $avatarSrc = !empty($account->avatar)
                        ? '/' . $account->avatar
                        : 'https://ui-avatars.com/api/?name=' . urlencode($account->fullname) . '&background=6c757d&color=fff&size=100';
                    ?>
                    <img src="<?= $avatarSrc ?>" alt="Avatar"
                         class="rounded-circle mr-4" style="width:80px;height:80px;object-fit:cover;border:3px solid #dee2e6;">
                    <div>
                        <form method="POST" action="/account/uploadAvatar" enctype="multipart/form-data">
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="avatarFile" name="avatar"
                                           accept="image/*" onchange="previewAvatar(this)">
                                    <label class="custom-file-label" for="avatarFile">Chọn ảnh...</label>
                                </div>
                                <div class="input-group-append">
                                    <button class="btn btn-tech" type="submit">📤 Tải lên</button>
                                </div>
                            </div>
                            <small style="color:var(--muted);font-size:0.85rem;">JPG, PNG, GIF, WEBP. Tối đa 2MB.</small>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin cá nhân -->
        <div class="tz-card" style="padding:0;">
            <div class="card-header"><h6 class="mb-0">📋 Thông tin cá nhân</h6></div>
            <div class="card-body p-4">
                <form method="POST" action="/account/updateProfile">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Họ và tên <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="fullname" class="form-control"
                                   value="<?= htmlspecialchars($account->fullname ?? '', ENT_QUOTES) ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Username <small style="color:var(--muted);font-size:0.85rem;">(không thể thay đổi)</small></label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($account->username ?? '', ENT_QUOTES) ?>" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Email <span style="color:var(--danger);">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($account->email ?? '', ENT_QUOTES) ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" class="form-control"
                                   placeholder="Nhập số điện thoại"
                                   value="<?= htmlspecialchars($account->phone ?? '', ENT_QUOTES) ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="2"
                                  placeholder="Nhập địa chỉ"><?= htmlspecialchars($account->address ?? '', ENT_QUOTES) ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Vai trò</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($account->role ?? 'user', ENT_QUOTES) ?>" disabled>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Ngày tạo</label>
                            <input type="text" class="form-control"
                                   value="<?= $account->created_at ?? '' ?>" disabled>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">💾 Cập nhật thông tin</button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const label = document.querySelector('.custom-file-label');
        label.textContent = input.files[0].name;
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
