<?php

namespace Models;

use Utils\DB;
use PDO;

class Subcategory {

    public static function byCategory($category_id) {
        $db = DB::connect();
        $stmt = $db->prepare("
            SELECT * FROM subcategories 
            WHERE category_id=? AND is_active=1
            ORDER BY priority ASC
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
