<?php

namespace Models;

use Core\Database;

class DriverLocationModel
{
    public static function updateLocation($driverId, $lat, $lng)
    {
        Database::query("
            UPDATE drivers
            SET lat = ?, lng = ?
            WHERE id = ?
        ", [$lat, $lng, $driverId]);
    }
}
