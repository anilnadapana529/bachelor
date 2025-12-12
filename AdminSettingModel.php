<?php

namespace Models;

use Core\Database;

class AdminSettingModel
{
    public static function getSettings()
    {
        return Database::fetch("SELECT * FROM settings LIMIT 1");
    }

    public static function updateSettings($data)
    {
        Database::update("settings", $data, "id = 1");
    }
}
