<?php

namespace Models;

use Core\Database;

class ListingModel
{
    public static function getListings($filters = [])
    {
        $sql = "SELECT * FROM listings WHERE status = 'active'";
        $params = [];

        if (!empty($filters["category_id"])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters["category_id"];
        }

        if (!empty($filters["subcategory_id"])) {
            $sql .= " AND subcategory_id = ?";
            $params[] = $filters["subcategory_id"];
        }

        if (!empty($filters["q"])) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $params[] = "%{$filters['q']}%";
            $params[] = "%{$filters['q']}%";
        }

        $sql .= " ORDER BY id DESC";

        return Database::fetchAll($sql, $params);
    }

    public static function getDetails($id)
    {
        return Database::fetch("
            SELECT l.*, v.name AS vendor_name
            FROM listings l
            LEFT JOIN vendors v ON v.id = l.vendor_id
            WHERE l.id = ?
        ", [$id]);
    }

    public static function getRelated($categoryId, $excludeId)
    {
        return Database::fetchAll("
            SELECT *
            FROM listings
            WHERE category_id = ?
            AND id != ?
            ORDER BY id DESC
            LIMIT 10
        ", [$categoryId, $excludeId]);
    }

    public static function search($q)
    {
        return Database::fetchAll("
            SELECT *
            FROM listings
            WHERE title LIKE ?
               OR description LIKE ?
            ORDER BY id DESC
        ", ["%$q%", "%$q%"]);
    }
}
