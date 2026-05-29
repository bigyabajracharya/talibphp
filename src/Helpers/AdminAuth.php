<?php

namespace App\Helpers;

class AdminAuth
{
    /**
     * Attempt to log in with email and password.
     * Sets session variables on success.
     *
     * @param string $email
     * @param string $password  Plain-text password
     * @param \PDO   $pdo
     * @return bool
     */
    public static function login(string $email, string $password, \PDO $pdo): bool
    {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            return true;
        }

        return false;
    }

    /**
     * Check whether an admin session is currently active.
     */
    public static function check(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['admin_id']);
    }

    /**
     * Destroy the current admin session.
     */
    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }

    /**
     * Require an active admin session.
     * Redirects to /admin if not authenticated.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /admin');
            exit;
        }
    }
}
