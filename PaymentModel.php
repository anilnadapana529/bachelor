<?php

namespace Models;

use Core\Database;

class PaymentModel
{
    public static function create($data)
    {
        Database::insert("payments", $data);
        return Database::lastId();
    }

    public static function updateStatus($paymentId, $status, $response = null)
    {
        Database::query("
            UPDATE payments
            SET status = ?, response_log = ?
            WHERE id = ?
        ", [$status, $response, $paymentId]);
    }

    public static function getByOrderId($orderId)
    {
        return Database::fetch("
            SELECT *
            FROM payments
            WHERE order_id = ?
        ", [$orderId]);
    }

    public static function refund($orderId, $amount)
    {
        Database::insert("refunds", [
            "order_id" => $orderId,
            "amount"   => $amount,
            "status"   => "initiated"
        ]);
    }
}
