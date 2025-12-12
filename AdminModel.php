<?php

namespace Models;

use Core\Database;

class AdminModel
{
    public static function checkLogin($email, $password)
    {
        $admin = Database::fetch("SELECT * FROM admins WHERE email = ?", [$email]);
        if (!$admin) return false;

        return password_verify($password, $admin["password"]) ? $admin : false;
    }

    public static function getById($id)
    {
        return Database::fetch("SELECT * FROM admins WHERE id = ?", [$id]);
    }
}
