<?php

namespace Models;

use Core\Database;

class VendorListingModel
{
    public static function getListings($vendorId, $page = 1, $limit = 20)
    {
        $offset = ($page - 1) * $limit;

        return Database::fetchAll("
            SELECT * FROM listings
            WHERE vendor_id = ?
            ORDER BY id DESC
            LIMIT $limit OFFSET $offset
        ", [$vendorId]);
    }

    public static function getDetails($id)
    {
        return Database::fetch("SELECT * FROM listings WHERE id = ?", [$id]);
    }

    public static function add($data)
    {
        Database::insert("listings", $data);
        return Database::lastId();
    }

    public static function updateListing($id, $data)
    {
        Database::update("listings", $data, "id = ?", [$id]);
    }

    public static function deleteListing($id)
    {
        Database::query("DELETE FROM listings WHERE id = ?", [$id]);
    }

    public static function getImages($listingId)
    {
        return Database::fetchAll("
            SELECT * FROM listing_images
            WHERE listing_id = ?
        ", [$listingId]);
    }

    public static function deleteImage($id)
    {
        Database::query("DELETE FROM listing_images WHERE id = ?", [$id]);
    }

    public static function search($vendorId, $q, $status)
    {
        $sql = "SELECT * FROM listings WHERE vendor_id = ?";
        $params = [$vendorId];

        if ($q) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $params[] = "%$q%";
            $params[] = "%$q%";
        }

        if ($status !== "") {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY id DESC";

        return Database::fetchAll($sql, $params);
    }
}
