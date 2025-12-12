<?php

namespace Models;

use Core\Database;

class DriverModel
{
    public static function register($data)
    {
        Database::insert("drivers", $data);
        return Database::lastId();
    }

    public static function login($email, $password)
    {
        $driver = Database::fetch("SELECT * FROM drivers WHERE email = ?", [$email]);
        if (!$driver) return false;

        return password_verify($password, $driver["password"]) ? $driver : false;
    }

    public static function getById($id)
    {
        return Database::fetch("SELECT * FROM drivers WHERE id = ?", [$id]);
    }

    public static function update($id, $data)
    {
        return Database::update("drivers", $data, "id = ?", [$id]);
    }
}
