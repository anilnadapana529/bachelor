<?php

namespace Models;

use Core\Database;

class VendorModel
{
    public static function signup($data)
    {
        Database::insert("vendors", $data);
        return Database::lastId();
    }

    public static function login($email, $password)
    {
        $vendor = Database::fetch("SELECT * FROM vendors WHERE email = ?", [$email]);
        if (!$vendor) return false;

        return password_verify($password, $vendor["password"]) ? $vendor : false;
    }

    public static function getById($id)
    {
        return Database::fetch("SELECT * FROM vendors WHERE id = ?", [$id]);
    }

    public static function update($id, $data)
    {
        return Database::update("vendors", $data, "id = ?", [$id]);
    }
}
