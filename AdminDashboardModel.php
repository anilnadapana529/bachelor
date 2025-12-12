<?php

namespace Models;

use Core\Database;

class AdminDashboardModel
{
    public static function getStats()
    {
        return [
            "total_users"   => Database::fetch("SELECT COUNT(*) AS c FROM users")["c"],
            "total_vendors" => Database::fetch("SELECT COUNT(*) AS c FROM vendors")["c"],
            "total_orders"  => Database::fetch("SELECT COUNT(*) AS c FROM orders")["c"],
            "total_revenue" => Database::fetch("SELECT SUM(amount) AS total FROM payments")["total"] ?? 0,
        ];
    }
}
