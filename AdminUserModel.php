<?php

namespace Models;

use Core\Database;

class AdminUserModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM users ORDER BY id DESC");
    }

    public static function details($id)
    {
        return Database::fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function setStatus($id, $status)
    {
        Database::query("UPDATE users SET status = ? WHERE id = ?", [$status, $id]);
    }
}
