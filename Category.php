<?php

namespace Models;

use Utils\DB;
use PDO;

class Category {

    public static function byModule($module_id) {
        $db = DB::connect();
        $stmt = $db->prepare("
            SELECT * FROM categories 
            WHERE module_id=? AND is_active=1 
            ORDER BY priority ASC
        ");
        $stmt->execute([$module_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function get($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function withMode($mode, $module_id) {

        $db = DB::connect();

        $sql = "
            SELECT c.*, ms.priority 
            FROM categories c
            LEFT JOIN mode_settings ms 
                  ON ms.category_id = c.id AND ms.mode = ?
            WHERE c.module_id=? AND c.is_active=1
            ORDER BY ms.priority ASC, c.priority ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$mode, $module_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getBanners($category_id) {
        $db = DB::connect();
        $stmt = $db->prepare("
            SELECT * FROM banners 
            WHERE category_id=? AND status=1
            ORDER BY priority ASC
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
