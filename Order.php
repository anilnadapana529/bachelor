<?php

namespace Models;

use Utils\DB;
use PDO;

class Order {

    public static function create($data) {
        $db = DB::connect();

        $stmt = $db->prepare("
            INSERT INTO orders(
                user_id, vendor_id, module_id, listing_id,
                order_type, date_from, date_to, quantity,
                address, latitude, longitude,
                total_amount, payment_method, payment_status, order_status, meta
            )
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $data['user_id'],
            $data['vendor_id'],
            $data['module_id'],
            $data['listing_id'],
            $data['order_type'],
            $data['date_from'],
            $data['date_to'],
            $data['quantity'],
            $data['address'],
            $data['latitude'],
            $data['longitude'],
            $data['total_amount'],
            $data['payment_method'],
            'pending',
            'pending',
            json_encode($data['meta'])
        ]);

        return $db->lastInsertId();
    }

    public static function get($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function byUser($user_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function byVendor($vendor_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM orders WHERE vendor_id=? ORDER BY id DESC");
        $stmt->execute([$vendor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
