<?php

namespace Models;

use Core\Database;

class OrderModel
{
    public static function create($data)
    {
        Database::insert("orders", $data);
        return Database::lastId();
    }

    public static function getDetails($id)
    {
        return Database::fetch("
            SELECT o.*, u.name AS user_name, v.name AS vendor_name
            FROM orders o
            LEFT JOIN users u ON u.id = o.user_id
            LEFT JOIN vendors v ON v.id = o.vendor_id
            WHERE o.id = ?
        ", [$id]);
    }

    public static function getUserOrders($userId)
    {
        return Database::fetchAll("
            SELECT *
            FROM orders
            WHERE user_id = ?
            ORDER BY id DESC
        ", [$userId]);
    }

    public static function getVendorOrders($vendorId)
    {
        return Database::fetchAll("
            SELECT *
            FROM orders
            WHERE vendor_id = ?
            ORDER BY id DESC
        ", [$vendorId]);
    }

    public static function updateStatus($orderId, $status)
    {
        Database::query("
            UPDATE orders 
            SET status = ?
            WHERE id = ?
        ", [$status, $orderId]);
    }

    public static function cancel($orderId, $userId)
    {
        Database::query("
            UPDATE orders 
            SET status = 'cancelled'
            WHERE id = ? AND user_id = ?
        ", [$orderId, $userId]);
    }
}
