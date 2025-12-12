<?php

namespace Models;

use Core\Database;

class UserAddressModel
{
    public static function add($data)
    {
        Database::insert("user_addresses", $data);
        return Database::lastId();
    }

    public static function updateAddress($id, $data)
    {
        Database::update("user_addresses", $data, "id = ?", [$id]);
    }

    public static function deleteAddress($id)
    {
        Database::query("DELETE FROM user_addresses WHERE id = ?", [$id]);
    }

    public static function getAddresses($userId)
    {
        return Database::fetchAll("SELECT * FROM user_addresses WHERE user_id = ?", [$userId]);
    }

    public static function setDefault($userId, $id)
    {
        Database::query("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?", [$userId]);
        Database::query("UPDATE user_addresses SET is_default = 1 WHERE id = ?", [$id]);
    }
}
