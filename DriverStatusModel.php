<?php

namespace Models;

use Core\Database;

class DriverStatusModel
{
    public static function setOnline($driverId)
    {
        Database::query("
            UPDATE drivers 
            SET is_online = 1
            WHERE id = ?
        ", [$driverId]);
    }

    public static function setOffline($driverId)
    {
        Database::query("
            UPDATE drivers 
            SET is_online = 0
            WHERE id = ?
        ", [$driverId]);
    }
}
