<?php

namespace Models;

use Core\Database;

class AdminCategoryModel
{
    public static function getCategories()
    {
        return Database::fetchAll("SELECT * FROM categories ORDER BY id DESC");
    }

    public static function add($data)
    {
        Database::insert("categories", $data);
        return Database::lastId();
    }

    public static function update($data)
    {
        $id = $data["id"];
        unset($data["id"]);
        Database::update("categories", $data, "id = ?", [$id]);
    }

    public static function getSubCategories($catId)
    {
        return Database::fetchAll("SELECT * FROM subcategories WHERE category_id = ?", [$catId]);
    }

    public static function addSub($data)
    {
        Database::insert("subcategories", $data);
        return Database::lastId();
    }

    public static function updateSub($data)
    {
        $id = $data["id"];
        unset($data["id"]);
        Database::update("subcategories", $data, "id = ?", [$id]);
    }
}
