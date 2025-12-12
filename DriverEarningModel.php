<?php

namespace Models;

use Core\Database;

class DriverEarningModel
{
    public static function earnings($driverId)
    {
        return Database::fetchAll("
            SELECT *
            FROM driver_earnings
            WHERE driver_id = ?
            ORDER BY id DESC
        ", [$driverId]);
    }

    public static function settlements($driverId)
    {
        return Database::fetchAll("
            SELECT *
            FROM driver_settlements
            WHERE driver_id = ?
            ORDER BY id DESC
        ", [$driverId]);
    }
}
