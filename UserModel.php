<?php

namespace Models;

use Core\Database;

class UserModel
{
    public static function getById($id)
    {
        return Database::fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function updateProfile($id, $data)
    {
        $fields = [];
        $values = [];

        foreach ($data as $key => $val) {
            $fields[] = "$key = ?";
            $values[] = $val;
        }

        $values[] = $id;

        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
        return Database::query($sql, $values);
    }

    public static function checkLogin($email, $password)
    {
        $user = Database::fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if (!$user) return false;

        return password_verify($password, $user["password"]) ? $user : false;
    }
}
