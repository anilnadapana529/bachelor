<?php

namespace Models;

use Core\Database;

class DriverOrderModel
{
    public static function list($driverId)
    {
        return Database::fetchAll("
            SELECT *
            FROM orders
            WHERE driver_id = ?
            ORDER BY id DESC
        ", [$driverId]);
    }

    public static function accept($orderId, $driverId)
    {
        Database::query("
            UPDATE orders 
            SET driver_id = ?, status = 'accepted'
            WHERE id = ?
        ", [$driverId, $orderId]);
    }

    public static function reject($orderId)
    {
        Database::query("
            UPDATE orders 
            SET status = 'rejected'
            WHERE id = ?
        ", [$orderId]);
    }

    public static function picked($orderId)
    {
        Database::query("
            UPDATE orders 
            SET status = 'picked'
            WHERE id = ?
        ", [$orderId]);
    }

    public static function delivered($orderId)
    {
        Database::query("
            UPDATE orders 
            SET status = 'delivered'
            WHERE id = ?
        ", [$orderId]);
    }
}
