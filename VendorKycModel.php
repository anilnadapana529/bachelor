<?php

namespace Models;

use Core\Database;

class VendorKycModel
{
    public static function saveDocument($vendorId, $type, $path)
    {
        Database::insert("vendor_kyc", [
            "vendor_id" => $vendorId,
            "type" => $type,
            "file_path" => $path,
            "status" => "pending"
        ]);
    }

    public static function status($vendorId)
    {
        return Database::fetch("
            SELECT *
            FROM vendor_kyc
            WHERE vendor_id = ?
            ORDER BY id DESC
            LIMIT 1
        ", [$vendorId]);
    }
}
