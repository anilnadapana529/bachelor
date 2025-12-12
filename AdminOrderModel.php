<?php

namespace Models;

use Core\Database;

class AdminOrderModel
{
    public static function getAll()
    {
        return Database::fetchAll("
            SELECT o.*, u.name AS user_name, v.name AS vendor_name
            FROM orders o
            LEFT JOIN users u ON u.id = o.user_id
            LEFT JOIN vendors v ON v.id = o.vendor_id
            ORDER BY o.id DESC
        ");
    }

    public static function updateStatus($id, $status)
    {
        Database::query("UPDATE orders SET status = ? WHERE id = ?", [$status, $id]);
    }
}
