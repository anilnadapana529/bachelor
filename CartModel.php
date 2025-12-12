<?php

namespace Models;

use Core\Database;

class CartModel
{
    public static function add($userId, $listingId, $qty)
    {
        $row = Database::fetch("
            SELECT id FROM cart
            WHERE user_id = ? AND listing_id = ?
        ", [$userId, $listingId]);

        if ($row) {
            Database::query("
                UPDATE cart
                SET quantity = quantity + ?
                WHERE id = ?
            ", [$qty, $row["id"]]);
        } else {
            Database::insert("cart", [
                "user_id" => $userId,
                "listing_id" => $listingId,
                "quantity" => $qty
            ]);
        }
    }

    public static function update($userId, $listingId, $qty)
    {
        Database::query("
            UPDATE cart
            SET quantity = ?
            WHERE user_id = ? AND listing_id = ?
        ", [$qty, $userId, $listingId]);
    }

    public static function remove($userId, $listingId)
    {
        Database::query("
            DELETE FROM cart
            WHERE user_id = ? AND listing_id = ?
        ", [$userId, $listingId]);
    }

    public static function clear($userId)
    {
        Database::query("DELETE FROM cart WHERE user_id = ?", [$userId]);
    }

    public static function getDetails($userId)
    {
        return Database::fetchAll("
            SELECT c.*, l.title, l.price
            FROM cart c
            JOIN listings l ON l.id = c.listing_id
            WHERE c.user_id = ?
        ", [$userId]);
    }
}
