<?php
class SessionHelper {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }

    public static function isAdmin() {
        self::start();
        return self::isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public static function getRole() {
        self::start();
        return $_SESSION['role'] ?? 'guest';
    }

    public static function hasRole($role) {
        self::start();
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    public static function getUserId() {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }

    public static function getFullName() {
        self::start();
        return $_SESSION['fullname'] ?? ($_SESSION['username'] ?? 'Khách');
    }

    public static function getAvatar() {
        self::start();
        return $_SESSION['avatar'] ?? null;
    }

    // Yêu cầu đăng nhập, nếu chưa thì redirect
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /account/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
            exit;
        }
    }

    // Yêu cầu quyền Admin
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: /Product');
            exit;
        }
    }
}
?>
