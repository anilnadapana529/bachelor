<?php

namespace Models;

use Core\Database;

class VendorNotificationModel
{
    public static function list($vendorId)
    {
        return Database::fetchAll("
            SELECT *
            FROM vendor_notifications
            WHERE vendor_id = ?
            ORDER BY id DESC
        ", [$vendorId]);
    }

    public static function markRead($id)
    {
        Database::query("UPDATE vendor_notifications SET is_read = 1 WHERE id = ?", [$id]);
    }

    public static function clear($vendorId)
    {
        Database::query("DELETE FROM vendor_notifications WHERE vendor_id = ?", [$vendorId]);
    }

    public static function unreadCount($vendorId)
    {
        return Database::fetch("
            SELECT COUNT(*) AS unread
            FROM vendor_notifications
            WHERE vendor_id = ? AND is_read = 0
        ", [$vendorId])["unread"];
    }
}
