<?php

namespace Models;

use Core\Database;

class FilterModel
{
    public static function getFilters($categoryId)
    {
        return Database::fetchAll("
            SELECT *
            FROM filters
            WHERE category_id = ?
            ORDER BY id ASC
        ", [$categoryId]);
    }
}
