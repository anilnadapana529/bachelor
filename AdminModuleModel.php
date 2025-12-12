<?php

namespace Models;

use Core\Database;

class AdminModuleModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM modules ORDER BY id DESC");
    }

    public static function add($data)
    {
        Database::insert("modules", $data);
        return Database::lastId();
    }

    public static function update($data)
    {
        $id = $data["id"];
        unset($data["id"]);
        Database::update("modules", $data, "id = ?", [$id]);
    }

    public static function status($id, $status)
    {
        Database::query("UPDATE modules SET status = ? WHERE id = ?", [$status, $id]);
    }
}
