<?php

namespace Models;

use Core\Database;

class AnalyticsModel
{
    public static function overview()
    {
        return [
            "total_users"   => Database::fetch("SELECT COUNT(*) AS c FROM users")["c"],
            "total_vendors" => Database::fetch("SELECT COUNT(*) AS c FROM vendors")["c"],
            "total_orders"  => Database::fetch("SELECT COUNT(*) AS c FROM orders")["c"],
            "revenue"       => Database::fetch("SELECT SUM(amount) AS total FROM payments")["total"] ?? 0,
        ];
    }

    public static function revenue()
    {
        return Database::fetchAll("
            SELECT DATE(created_at) AS date, SUM(amount) AS total
            FROM payments
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
    }

    public static function orders()
    {
        return Database::fetchAll("
            SELECT DATE(created_at) AS date, COUNT(*) AS total
            FROM orders
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
    }

    public static function users()
    {
        return Database::fetchAll("
            SELECT DATE(created_at) AS date, COUNT(*) AS total
            FROM users
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
    }

    public static function vendors()
    {
        return Database::fetchAll("
            SELECT DATE(created_at) AS date, COUNT(*) AS total
            FROM vendors
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
    }
}
