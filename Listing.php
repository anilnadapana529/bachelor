<?php

namespace Models;

use Utils\DB;
use PDO;

class Listing {

    // General listing fetcher
    public static function get($filters = []) {

        $db = DB::connect();
        $sql = "SELECT * FROM listings WHERE status=1";
        $params = [];

        if (!empty($filters['module_id'])) {
            $sql .= " AND module_id=?";
            $params[] = $filters['module_id'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id=?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['subcategory_id'])) {
            $sql .= " AND subcategory_id=?";
            $params[] = $filters['subcategory_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND title LIKE ?";
            $params[] = "%".$filters['search']."%";
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Single listing details
    public static function find($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM listings WHERE id=? AND status=1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get vendor-id of listing
    public static function getVendorId($listing_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT vendor_id FROM listings WHERE id=?");
        $stmt->execute([$listing_id]);
        return $stmt->fetchColumn();
    }

    // Related listings: same category
    public static function related($category_id, $exclude_id) {
        $db = DB::connect();
        $stmt = $db->prepare("
            SELECT * FROM listings 
            WHERE category_id=? AND id!=? AND status=1
            LIMIT 10
        ");
        $stmt->execute([$category_id, $exclude_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vendor listings
    public static function byVendor($vendor_id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM listings WHERE vendor_id=?");
        $stmt->execute([$vendor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function addImages($listing_id, $images) {
    $db = DB::connect();

    $stmt = $db->prepare("INSERT INTO listing_images (listing_id, image_url) VALUES (?, ?)");

    foreach ($images as $img) {
        $stmt->execute([$listing_id, $img]);
    }
}

public static function images($listing_id) {
    $db = DB::connect();

    $stmt = $db->prepare("SELECT image_url FROM listing_images WHERE listing_id=?");
    $stmt->execute([$listing_id]);

    return $stmt->fetchAll(\PDO::FETCH_COLUMN);
}

}
