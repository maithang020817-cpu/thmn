<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy tài khoản theo username
    public function getAccountByUsername($username) {
        $query = "SELECT * FROM {$this->table_name} WHERE username = :username LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tài khoản theo email
    public function getAccountByEmail($email) {
        $query = "SELECT * FROM {$this->table_name} WHERE email = :email LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tài khoản theo ID
    public function getAccountById($id) {
        $query = "SELECT * FROM {$this->table_name} WHERE id = :id LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tài khoản theo reset_token
    public function getAccountByResetToken($token) {
        $query = "SELECT * FROM {$this->table_name} WHERE reset_token = :token AND reset_token_expiry > NOW() LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tài khoản theo verify token
    public function getAccountByVerifyToken($token) {
        $query = "SELECT * FROM {$this->table_name} WHERE email_verify_token = :token LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy tài khoản theo remember_token
    public function getAccountByRememberToken($token) {
        $query = "SELECT * FROM {$this->table_name} WHERE remember_token = :token AND is_active = 1 LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Tạo tài khoản mới
    public function save($username, $fullName, $email, $password, $role = 'user') {
        if ($this->getAccountByUsername($username)) return false;

        $verifyToken = bin2hex(random_bytes(32));
        $query = "INSERT INTO {$this->table_name} 
                  SET username=:username, fullname=:fullname, email=:email, password=:password, 
                      role=:role, email_verify_token=:verify_token, is_active=1, email_verified=0";
        $stmt = $this->conn->prepare($query);

        $username    = htmlspecialchars(strip_tags($username));
        $fullName    = htmlspecialchars(strip_tags($fullName));
        $email       = htmlspecialchars(strip_tags($email));
        $hashedPass  = password_hash($password, PASSWORD_BCRYPT);
        $role        = in_array($role, ['admin','user']) ? $role : 'user';

        $stmt->bindParam(":username",     $username);
        $stmt->bindParam(":fullname",     $fullName);
        $stmt->bindParam(":email",        $email);
        $stmt->bindParam(":password",     $hashedPass);
        $stmt->bindParam(":role",         $role);
        $stmt->bindParam(":verify_token", $verifyToken);

        if ($stmt->execute()) {
            return $verifyToken; // trả về token để gửi email xác thực
        }
        return false;
    }

    // Đổi mật khẩu
    public function changePassword($id, $newPassword) {
        $query = "UPDATE {$this->table_name} SET password=:password WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt->bindParam(":password", $hashed);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Lưu reset token
    public function saveResetToken($email, $token) {
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $query  = "UPDATE {$this->table_name} SET reset_token=:token, reset_token_expiry=:expiry WHERE email=:email";
        $stmt   = $this->conn->prepare($query);
        $stmt->bindParam(":token",  $token);
        $stmt->bindParam(":expiry", $expiry);
        $stmt->bindParam(":email",  $email);
        return $stmt->execute();
    }

    // Xoá reset token sau khi dùng
    public function clearResetToken($id) {
        $query = "UPDATE {$this->table_name} SET reset_token=NULL, reset_token_expiry=NULL WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Xác thực email
    public function verifyEmail($token) {
        $account = $this->getAccountByVerifyToken($token);
        if (!$account) return false;
        $query = "UPDATE {$this->table_name} SET email_verified=1, email_verify_token=NULL WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $account->id, PDO::PARAM_INT);
        return $stmt->execute() ? $account : false;
    }

    // Cập nhật hồ sơ
    public function updateProfile($id, $fullName, $email, $phone, $address) {
        $query = "UPDATE {$this->table_name} SET fullname=:fullname, email=:email, phone=:phone, address=:address WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":fullname", $fullName);
        $stmt->bindParam(":email",    $email);
        $stmt->bindParam(":phone",    $phone);
        $stmt->bindParam(":address",  $address);
        $stmt->bindParam(":id",       $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Cập nhật avatar
    public function updateAvatar($id, $avatarPath) {
        $query = "UPDATE {$this->table_name} SET avatar=:avatar WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":avatar", $avatarPath);
        $stmt->bindParam(":id",     $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Lưu remember token
    public function saveRememberToken($id, $token) {
        $query = "UPDATE {$this->table_name} SET remember_token=:token WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->bindParam(":id",    $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Xoá remember token
    public function clearRememberToken($id) {
        $query = "UPDATE {$this->table_name} SET remember_token=NULL WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Lấy tất cả tài khoản (Admin)
    public function getAllAccounts($search = '') {
        if (!empty($search)) {
            $query = "SELECT id, username, fullname, email, role, is_active, email_verified, avatar, created_at 
                      FROM {$this->table_name} 
                      WHERE username LIKE :search OR fullname LIKE :search OR email LIKE :search 
                      ORDER BY created_at DESC";
            $stmt  = $this->conn->prepare($query);
            $like  = "%{$search}%";
            $stmt->bindParam(":search", $like);
        } else {
            $query = "SELECT id, username, fullname, email, role, is_active, email_verified, avatar, created_at 
                      FROM {$this->table_name} ORDER BY created_at DESC";
            $stmt  = $this->conn->prepare($query);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Khoá / Mở khoá tài khoản
    public function toggleActive($id) {
        $query = "UPDATE {$this->table_name} SET is_active = 1 - is_active WHERE id = :id AND role != 'admin'";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Cập nhật role
    public function updateRole($id, $role) {
        if (!in_array($role, ['admin', 'user'])) return false;
        $query = "UPDATE {$this->table_name} SET role=:role WHERE id=:id";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":role", $role);
        $stmt->bindParam(":id",   $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Xoá tài khoản
    public function deleteAccount($id) {
        $query = "DELETE FROM {$this->table_name} WHERE id=:id AND role != 'admin'";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
