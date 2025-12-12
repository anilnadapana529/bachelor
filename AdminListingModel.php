<?php

namespace Models;

use Core\Database;

class AdminListingModel
{
    public static function getAll()
    {
        return Database::fetchAll("
            SELECT l.*, v.name AS vendor_name
            FROM listings l
            LEFT JOIN vendors v ON v.id = l.vendor_id
            ORDER BY l.id DESC
        ");
    }

    public static function setStatus($id, $status)
    {
        Database::query("UPDATE listings SET status = ? WHERE id = ?", [$status, $id]);
    }
}
