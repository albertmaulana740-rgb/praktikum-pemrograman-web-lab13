<?php
/**
 * Class Csrf (Praktikum 13)
 * Token anti Cross-Site Request Forgery untuk semua request POST.
 */
class Csrf
{
    public static function token()
    {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function field()
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    public static function valid($token)
    {
        return is_string($token) && !empty($_SESSION["csrf"])
            && hash_equals($_SESSION["csrf"], $token);
    }
}
