<?php

namespace Models;

use Utils\DB;
use PDO;

class Module {

    public static function all() {
        $db = DB::connect();
        $stmt = $db->query("SELECT * FROM modules ORDER BY display_priority ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function active() {
        $db = DB::connect();
        $stmt = $db->query("SELECT * FROM modules WHERE is_active=1 ORDER BY display_priority ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM modules WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function byMode($mode) {

        $db = DB::connect();

        $sql = "
            SELECT m.*, ms.priority 
            FROM modules m
            LEFT JOIN mode_settings ms ON ms.module_id = m.id AND ms.mode = ?
            WHERE m.is_active = 1
            ORDER BY ms.priority ASC, m.display_priority ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$mode]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
