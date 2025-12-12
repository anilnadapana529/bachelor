<?php

namespace Models;

use Core\Database;

class UserWishlistModel
{
    public static function add($userId, $listingId)
    {
        Database::insert("wishlist", [
            "user_id" => $userId,
            "listing_id" => $listingId
        ]);
    }

    public static function remove($userId, $listingId)
    {
        Database::query(
            "DELETE FROM wishlist WHERE user_id = ? AND listing_id = ?",
            [$userId, $listingId]
        );
    }

    public static function list($userId)
    {
        return Database::fetchAll("
            SELECT l.*
            FROM wishlist w
            JOIN listings l ON l.id = w.listing_id
            WHERE w.user_id = ?
        ", [$userId]);
    }
}
