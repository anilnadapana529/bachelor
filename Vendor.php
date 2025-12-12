<?php

namespace Models;

use Utils\DB;
use PDO;

class Vendor {

    public static function get($user_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM vendors WHERE user_id=?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = DB::connect();

        $stmt = $db->prepare("
            INSERT INTO vendors(user_id, business_name, business_type, description, address)
            VALUES(?,?,?,?,?)
        ");

        $stmt->execute([
            $data['user_id'],
            $data['business_name'],
            $data['business_type'],
            $data['description'],
            $data['address']
        ]);
    }
}
