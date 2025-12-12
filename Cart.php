<?php

namespace Models;

use Utils\DB;
use PDO;

class Cart {

    public static function findOrCreate($user_id) {

        $db = DB::connect();

        // check existing cart
        $stmt = $db->prepare("SELECT id FROM cart WHERE user_id=? LIMIT 1");
        $stmt->execute([$user_id]);
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cart) return $cart['id'];

        // create new cart
        $stmt = $db->prepare("INSERT INTO cart(user_id) VALUES(?)");
        $stmt->execute([$user_id]);

        return $db->lastInsertId();
    }

    public static function getItems($cart_id) {

        $db = DB::connect();
        $stmt = $db->prepare("
            SELECT ci.*, l.title, l.base_price, l.images
            FROM cart_items ci
            JOIN listings l ON l.id = ci.listing_id
            WHERE ci.cart_id=?
        ");
        $stmt->execute([$cart_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
