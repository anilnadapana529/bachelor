<?php

namespace Models;

use Core\Database;

class VendorSettingModel
{
    public static function updatePassword($vendorId, $old, $new)
    {
        $vendor = Database::fetch("SELECT password FROM vendors WHERE id = ?", [$vendorId]);

        if (!password_verify($old, $vendor["password"])) {
            return false;
        }

        $newHash = password_hash($new, PASSWORD_BCRYPT);

        Database::query("UPDATE vendors SET password = ? WHERE id = ?", [$newHash, $vendorId]);

        return true;
    }

    public static function updatePhoto($vendorId, $path)
    {
        Database::query("UPDATE vendors SET photo = ? WHERE id = ?", [$path, $vendorId]);
    }
}
