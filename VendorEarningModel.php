<?php

namespace Models;

use Core\Database;

class VendorEarningModel
{
    public static function summary($vendorId)
    {
        return Database::fetch("
            SELECT 
                SUM(amount) AS total_earnings,
                COUNT(id) AS total_orders
            FROM earnings
            WHERE vendor_id = ?
        ", [$vendorId]);
    }

    public static function records($vendorId)
    {
        return Database::fetchAll("
            SELECT *
            FROM earnings
            WHERE vendor_id = ?
            ORDER BY id DESC
        ", [$vendorId]);
    }

    public static function monthly($vendorId)
    {
        return Database::fetchAll("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') AS month,
                SUM(amount) AS total
            FROM earnings
            WHERE vendor_id = ?
            GROUP BY month
        ", [$vendorId]);
    }
}
