<?php

namespace Models;

use Utils\DB;
use PDO;

class Payment {

    public static function create($data) {
        $db = DB::connect();

        $stmt = $db->prepare("
            INSERT INTO payments(
                order_id, user_id, amount,
                payment_gateway, payment_status, transaction_id
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['order_id'],
            $data['user_id'],
            $data['amount'],
            $data['gateway'],
            $data['status'],
            $data['transaction_id']
        ]);

        return $db->lastInsertId();
    }

    public static function getByOrder($order_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM payments WHERE order_id=? LIMIT 1");
        $stmt->execute([$order_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
