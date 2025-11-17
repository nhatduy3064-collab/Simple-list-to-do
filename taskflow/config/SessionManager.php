<?php
class SessionManager {
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function setUserSession($userId, $userName) {
        self::startSession();
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $userName;
        $_SESSION['is_logged_in'] = true;
    }
    
    public static function isUserLoggedIn() {
        self::startSession();
        return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
    }
    
    public static function getCurrentUserId() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function getCurrentUsername() {
        self::startSession();
        return $_SESSION['username'] ?? null;
    }
    
    public static function destroySession() {
        self::startSession();
        session_unset();
        session_destroy();
    }
    
    public static function requireLogin() {
        if (!self::isUserLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
}

