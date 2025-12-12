<?php

namespace Models;

use Core\Database;

class AdminVendorModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM vendors ORDER BY id DESC");
    }

    public static function setStatus($id, $status)
    {
        Database::query("UPDATE vendors SET status = ? WHERE id = ?", [$status, $id]);
    }
}
