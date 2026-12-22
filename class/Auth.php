<?php
/**
 * Class Auth
 * Mengelola login dan hak akses pengguna.
 */

class Auth
{
    // Memeriksa apakah pengguna sudah login
    public static function check()
    {
        return isset($_SESSION["user"])
            && is_array($_SESSION["user"]);
    }

    // Mengambil data pengguna yang login
    public static function user()
    {
        return self::check() ? $_SESSION["user"] : null;
    }

    // Memeriksa apakah pengguna adalah admin
    public static function isAdmin()
    {
        return self::check()
            && strtolower($_SESSION["user"]["role"] ?? "") === "admin";
    }

    // Memastikan pengguna sudah login
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    // Memastikan pengguna memiliki role tertentu
    public static function requireRole($role)
    {
        self::requireLogin();

        $userRole = strtolower($_SESSION["user"]["role"] ?? "");
        $requiredRole = strtolower($role);

        if ($userRole !== $requiredRole) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }

    // Memastikan pengguna adalah admin
    public static function requireAdmin()
    {
        self::requireRole("admin");
    }
}
