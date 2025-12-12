<?php

namespace Models;

use Core\Database;

class SubcategoryModel
{
    public static function getByCategory($categoryId)
    {
        return Database::fetchAll("
            SELECT *
            FROM subcategories
            WHERE category_id = ?
            ORDER BY sort_order ASC
        ", [$categoryId]);
    }
}
