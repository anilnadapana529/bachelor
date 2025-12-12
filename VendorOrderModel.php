<?php

namespace Models;

use Core\Database;

class VendorOrderModel
{
    public static function getOrders($vendorId)
    {
        return Database::fetchAll("
            SELECT *
            FROM orders
            WHERE vendor_id = ?
            ORDER BY id DESC
        ", [$vendorId]);
    }

    public static function details($id)
    {
        return Database::fetch("SELECT * FROM orders WHERE id = ?", [$id]);
    }

    public static function updateStatus($id, $status)
    {
        Database::query("UPDATE orders SET status = ? WHERE id = ?", [$status, $id]);
    }
}
