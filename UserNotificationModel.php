<?php

namespace Models;

use Core\Database;

class UserNotificationModel
{
    public static function list($userId)
    {
        return Database::fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC",
            [$userId]
        );
    }

    public static function markRead($id)
    {
        Database::query("UPDATE notifications SET is_read = 1 WHERE id = ?", [$id]);
    }

    public static function clear($userId)
    {
        Database::query("DELETE FROM notifications WHERE user_id = ?", [$userId]);
    }
}
