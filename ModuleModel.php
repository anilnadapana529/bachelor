<?php

namespace Models;

use Core\Database;

class ModuleModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM modules ORDER BY sort_order ASC");
    }

    public static function getActive()
    {
        return Database::fetchAll("
            SELECT *
            FROM modules
            WHERE status = 'active'
            ORDER BY sort_order ASC
        ");
    }

    public static function getDetails($id)
    {
        return Database::fetch("
            SELECT *
            FROM modules
            WHERE id = ?
        ", [$id]);
    }

    public static function getHomeModules()
    {
        return Database::fetchAll("
            SELECT *
            FROM modules
            WHERE show_in_home = 1
            ORDER BY sort_order ASC
        ");
    }
}
