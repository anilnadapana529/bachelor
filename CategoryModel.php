<?php

namespace Models;

use Core\Database;

class CategoryModel
{
    public static function getByModule($moduleId)
    {
        return Database::fetchAll("
            SELECT *
            FROM categories
            WHERE module_id = ?
            ORDER BY sort_order ASC
        ", [$moduleId]);
    }

    public static function getHomeCategories()
    {
        return Database::fetchAll("
            SELECT *
            FROM categories
            WHERE show_in_home = 1
            ORDER BY sort_order ASC
        ");
    }

    public static function details($id)
    {
        return Database::fetch("
            SELECT *
            FROM categories
            WHERE id = ?
        ", [$id]);
    }

    public static function banners($categoryId)
    {
        return Database::fetchAll("
            SELECT *
            FROM category_banners
            WHERE category_id = ?
            ORDER BY id DESC
        ", [$categoryId]);
    }
}
