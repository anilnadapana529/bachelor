<?php

namespace Models;

use Core\Database;

class AdminCouponModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM coupons ORDER BY id DESC");
    }

    public static function add($data)
    {
        Database::insert("coupons", $data);
        return Database::lastId();
    }

    public static function update($data)
    {
        $id = $data["id"];
        unset($data["id"]);

        Database::update("coupons", $data, "id = ?", [$id]);
    }
}
