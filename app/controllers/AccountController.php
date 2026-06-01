<?php
require_once('app/config/database.php');
require_once('app/models/AccountModel.php');
require_once('app/helpers/SessionHelper.php');
require_once('app/helpers/MailHelper.php');

class AccountController {
    private $accountModel;
    private $db;

    public function __construct() {
        $this->db           = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
        // Kiểm tra Remember Me cookie khi khởi tạo
        $this->checkRememberMe();
    }

    // ===================== ĐĂNG KÝ =====================

    public function register() {
        if (SessionHelper::isLoggedIn()) {
            header('Location: /Product'); exit;
        }
        include_once 'app/views/account/register.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/register'); exit;
        }

        $username        = trim($_POST['username']        ?? '');
        $fullName        = trim($_POST['fullname']        ?? '');
        $email           = trim($_POST['email']           ?? '');
        $password        = $_POST['password']             ?? '';
        $confirmPassword = $_POST['confirmpassword']      ?? '';
        $role            = $_POST['role']                 ?? 'user';

        $errors = [];
        if (empty($username)) $errors['username'] = "Vui lòng nhập username!";
        if (empty($fullName)) $errors['fullname'] = "Vui lòng nhập họ tên!";
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors['email'] = "Email không hợp lệ!";
        if (empty($password)) $errors['password'] = "Vui lòng nhập mật khẩu!";
        if (strlen($password) < 6) $errors['password'] = "Mật khẩu ít nhất 6 ký tự!";
        if ($password != $confirmPassword) $errors['confirmPass'] = "Mật khẩu xác nhận chưa khớp!";
        if ($this->accountModel->getAccountByUsername($username))
            $errors['account'] = "Username này đã được đăng ký!";
        if ($this->accountModel->getAccountByEmail($email))
            $errors['email'] = "Email này đã được sử dụng!";

        if (!empty($errors)) {
            include_once 'app/views/account/register.php';
            return;
        }

        $verifyToken = $this->accountModel->save($username, $fullName, $email, $password, 'user');
        if ($verifyToken) {
            // Gửi email xác thực
            MailHelper::sendVerifyEmail($email, $fullName, $verifyToken);
            $success = "Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.";
            include_once 'app/views/account/register.php';
        } else {
            $errors['general'] = "Có lỗi xảy ra, vui lòng thử lại!";
            include_once 'app/views/account/register.php';
        }
    }

    // ===================== ĐĂNG NHẬP =====================

    public function login() {
        if (SessionHelper::isLoggedIn()) {
            header('Location: /Product'); exit;
        }
        include_once 'app/views/account/login.php';
    }

    public function checklogin() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/login'); exit;
        }

        $username   = trim($_POST['username']   ?? '');
        $password   = $_POST['password']        ?? '';
        $rememberMe = isset($_POST['remember_me']);

        $account = $this->accountModel->getAccountByUsername($username);

        if (!$account || !password_verify($password, $account->password)) {
            $error = $account ? "Mật khẩu không đúng!" : "Không tìm thấy tài khoản!";
            include_once 'app/views/account/login.php';
            return;
        }

        if (!$account->is_active) {
            $error = "Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.";
            include_once 'app/views/account/login.php';
            return;
        }

        // Tạo session
        $this->createSession($account);

        // Xử lý Remember Me
        if ($rememberMe) {
            $token = bin2hex(random_bytes(32));
            $this->accountModel->saveRememberToken($account->id, $token);
            setcookie('remember_me', $token, time() + (30 * 24 * 3600), '/', '', false, true);
        }

        $redirect = $_POST['redirect'] ?? '/Product';
        header('Location: ' . $redirect);
        exit;
    }

    // ===================== ĐĂNG XUẤT =====================

    public function logout() {
        SessionHelper::start();
        $userId = SessionHelper::getUserId();
        if ($userId) {
            $this->accountModel->clearRememberToken($userId);
        }
        setcookie('remember_me', '', time() - 3600, '/');
        session_destroy();
        header('Location: /account/login');
        exit;
    }

    // ===================== XÁC THỰC EMAIL =====================

    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            $verifyError = "Token không hợp lệ!";
        } else {
            $account = $this->accountModel->verifyEmail($token);
            if ($account) {
                $verifySuccess = "Email đã được xác thực thành công! Bạn có thể đăng nhập.";
            } else {
                $verifyError = "Token không hợp lệ hoặc đã hết hạn!";
            }
        }
        include_once 'app/views/account/verify_email.php';
    }

    // Gửi lại email xác thực
    public function resendVerify() {
        SessionHelper::requireLogin();
        $userId  = SessionHelper::getUserId();
        $account = $this->accountModel->getAccountById($userId);
        if (!$account || $account->email_verified) {
            header('Location: /account/profile');
            exit;
        }
        if (!empty($account->email_verify_token)) {
            MailHelper::sendVerifyEmail($account->email, $account->fullname, $account->email_verify_token);
        }
        $success = "Email xác thực đã được gửi lại!";
        include_once 'app/views/account/profile.php';
    }

    // ===================== QUÊN MẬT KHẨU =====================

    public function forgotPassword() {
        include_once 'app/views/account/forgot_password.php';
    }

    public function sendResetLink() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/forgotPassword'); exit;
        }
        $email   = trim($_POST['email'] ?? '');
        $message = '';
        $type    = 'success';

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Email không hợp lệ!";
            $type    = 'danger';
        } else {
            $account = $this->accountModel->getAccountByEmail($email);
            // Luôn thông báo chung chung để tránh lộ thông tin email có tồn tại không
            if ($account && $account->is_active) {
                $token = bin2hex(random_bytes(32));
                $this->accountModel->saveResetToken($email, $token);
                MailHelper::sendResetPasswordEmail($email, $account->fullname, $token);
            }
            $message = "Nếu email tồn tại trong hệ thống, chúng tôi đã gửi liên kết đặt lại mật khẩu. Vui lòng kiểm tra hộp thư.";
        }
        include_once 'app/views/account/forgot_password.php';
    }

    public function resetPassword() {
        $token   = $_GET['token'] ?? '';
        $account = $token ? $this->accountModel->getAccountByResetToken($token) : null;
        if (!$account) {
            $tokenError = "Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn!";
        }
        include_once 'app/views/account/reset_password.php';
    }

    public function doResetPassword() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/forgotPassword'); exit;
        }
        $token           = $_POST['token']           ?? '';
        $password        = $_POST['password']        ?? '';
        $confirmPassword = $_POST['confirmpassword'] ?? '';

        $account = $token ? $this->accountModel->getAccountByResetToken($token) : null;

        if (!$account) {
            $tokenError = "Liên kết không hợp lệ hoặc đã hết hạn!";
            include_once 'app/views/account/reset_password.php';
            return;
        }

        $errors = [];
        if (empty($password) || strlen($password) < 6) $errors[] = "Mật khẩu ít nhất 6 ký tự!";
        if ($password != $confirmPassword)               $errors[] = "Xác nhận mật khẩu không khớp!";

        if (!empty($errors)) {
            include_once 'app/views/account/reset_password.php';
            return;
        }

        $this->accountModel->changePassword($account->id, $password);
        $this->accountModel->clearResetToken($account->id);
        $resetSuccess = "Mật khẩu đã được đặt lại thành công! Bạn có thể đăng nhập.";
        include_once 'app/views/account/reset_password.php';
    }

    // ===================== ĐỔI MẬT KHẨU =====================

    public function changePassword() {
        SessionHelper::requireLogin();
        include_once 'app/views/account/change_password.php';
    }

    public function doChangePassword() {
        SessionHelper::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/changePassword'); exit;
        }

        $userId      = SessionHelper::getUserId();
        $account     = $this->accountModel->getAccountById($userId);
        $oldPassword = $_POST['old_password']    ?? '';
        $newPassword = $_POST['new_password']    ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (!password_verify($oldPassword, $account->password))
            $errors[] = "Mật khẩu hiện tại không đúng!";
        if (strlen($newPassword) < 6)
            $errors[] = "Mật khẩu mới phải ít nhất 6 ký tự!";
        if ($newPassword != $confirmPass)
            $errors[] = "Xác nhận mật khẩu không khớp!";

        if (!empty($errors)) {
            include_once 'app/views/account/change_password.php';
            return;
        }

        $this->accountModel->changePassword($userId, $newPassword);
        $success = "Mật khẩu đã được thay đổi thành công!";
        include_once 'app/views/account/change_password.php';
    }

    // ===================== HỒ SƠ CÁ NHÂN =====================

    public function profile() {
        SessionHelper::requireLogin();
        $userId  = SessionHelper::getUserId();
        $account = $this->accountModel->getAccountById($userId);
        include_once 'app/views/account/profile.php';
    }

    public function updateProfile() {
        SessionHelper::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/profile'); exit;
        }

        $userId   = SessionHelper::getUserId();
        $fullName = trim($_POST['fullname'] ?? '');
        $email    = trim($_POST['email']    ?? '');
        $phone    = trim($_POST['phone']    ?? '');
        $address  = trim($_POST['address']  ?? '');

        $errors = [];
        if (empty($fullName)) $errors[] = "Vui lòng nhập họ tên!";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ!";

        // Kiểm tra email trùng với người khác
        $existingEmail = $this->accountModel->getAccountByEmail($email);
        if ($existingEmail && $existingEmail->id != $userId)
            $errors[] = "Email này đã được sử dụng bởi tài khoản khác!";

        $account = $this->accountModel->getAccountById($userId);

        if (!empty($errors)) {
            include_once 'app/views/account/profile.php';
            return;
        }

        $this->accountModel->updateProfile($userId, $fullName, $email, $phone, $address);
        // Cập nhật session
        $_SESSION['fullname'] = $fullName;
        $account = $this->accountModel->getAccountById($userId);
        $success = "Cập nhật hồ sơ thành công!";
        include_once 'app/views/account/profile.php';
    }

    // ===================== ẢNH ĐẠI DIỆN =====================

    public function uploadAvatar() {
        SessionHelper::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /account/profile'); exit;
        }

        $userId = SessionHelper::getUserId();
        $errors = [];

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] != UPLOAD_ERR_OK) {
            $errors[] = "Vui lòng chọn file ảnh!";
        } else {
            $file     = $_FILES['avatar'];
            $maxSize  = 2 * 1024 * 1024; // 2MB
            $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            if ($file['size'] > $maxSize)
                $errors[] = "File ảnh không được vượt quá 2MB!";

            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowed))
                $errors[] = "Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP!";

            if (empty($errors)) {
                $uploadDir = 'uploads/avatars/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $dest     = $uploadDir . $filename;

                // Xoá avatar cũ
                $oldAccount = $this->accountModel->getAccountById($userId);
                if ($oldAccount->avatar && file_exists($oldAccount->avatar)) {
                    unlink($oldAccount->avatar);
                }

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $this->accountModel->updateAvatar($userId, $dest);
                    $_SESSION['avatar'] = $dest;
                    $success = "Ảnh đại diện đã được cập nhật!";
                } else {
                    $errors[] = "Không thể tải ảnh lên, vui lòng thử lại!";
                }
            }
        }

        $account = $this->accountModel->getAccountById($userId);
        include_once 'app/views/account/profile.php';
    }

    // ===================== QUẢN LÝ NGƯỜI DÙNG (ADMIN) =====================

    public function manageUsers() {
        SessionHelper::requireAdmin();
        $search   = trim($_GET['search'] ?? '');
        $accounts = $this->accountModel->getAllAccounts($search);
        include_once 'app/views/account/manage_users.php';
    }

    public function toggleActive() {
        SessionHelper::requireAdmin();
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->accountModel->toggleActive($id);
        }
        header('Location: /account/manageUsers');
        exit;
    }

    public function updateRole() {
        SessionHelper::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id   = intval($_POST['id']   ?? 0);
            $role = $_POST['role']        ?? '';
            if ($id > 0) $this->accountModel->updateRole($id, $role);
        }
        header('Location: /account/manageUsers');
        exit;
    }

    public function deleteUser() {
        SessionHelper::requireAdmin();
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->accountModel->deleteAccount($id);
        }
        header('Location: /account/manageUsers');
        exit;
    }

    // ===================== PRIVATE HELPERS =====================

    private function createSession($account) {
        SessionHelper::start();
        $_SESSION['user_id']  = $account->id;
        $_SESSION['username'] = $account->username;
        $_SESSION['fullname'] = $account->fullname;
        $_SESSION['role']     = $account->role;
        $_SESSION['avatar']   = $account->avatar ?? null;
        $_SESSION['email']    = $account->email  ?? null;
        $_SESSION['email_verified'] = $account->email_verified ?? 0;
    }

    private function checkRememberMe() {
        if (!SessionHelper::isLoggedIn() && isset($_COOKIE['remember_me'])) {
            $token   = $_COOKIE['remember_me'];
            $account = $this->accountModel->getAccountByRememberToken($token);
            if ($account) {
                $this->createSession($account);
            }
        }
    }
}
?>
