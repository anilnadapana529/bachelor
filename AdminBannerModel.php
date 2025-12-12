<?php

namespace Models;

use Core\Database;

class AdminBannerModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM banners ORDER BY id DESC");
    }

    public static function add($data)
    {
        Database::insert("banners", $data);
        return Database::lastId();
    }

    public static function update($id, $data, $image = null)
    {
        if ($image) $data["image"] = $image;

        Database::update("banners", $data, "id = ?", [$id]);
    }
}
