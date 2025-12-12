<?php

namespace Models;

use Core\Helper;
use Core\Database;

class ImageUploadModel
{
    public static function saveListingImage($listingId, $file)
    {
        $path = Helper::uploadImage($file, "uploads/listings/");

        Database::insert("listing_images", [
            "listing_id" => $listingId,
            "image"      => $path
        ]);

        return $path;
    }

    public static function saveVendorDocument($vendorId, $type, $file)
    {
        $path = Helper::uploadImage($file, "uploads/vendor_docs/");

        Database::insert("vendor_kyc", [
            "vendor_id" => $vendorId,
            "type" => $type,
            "file_path" => $path
        ]);

        return $path;
    }

    public static function saveBanner($file)
    {
        return Helper::uploadImage($file, "uploads/banners/");
    }
}
