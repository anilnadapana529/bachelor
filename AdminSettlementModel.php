<?php

namespace Models;

use Core\Database;

class AdminSettlementModel
{
    public static function getAll()
    {
        return Database::fetchAll("SELECT * FROM settlements ORDER BY id DESC");
    }

    public static function update($data)
    {
        $id = $data["id"];
        unset($data["id"]);

        Database::update("settlements", $data, "id = ?", [$id]);
    }
}
