<?php

namespace Models;

use Core\Database;

class ChatModel
{
    public static function createRoom($userId, $vendorId)
    {
        Database::insert("chat_rooms", [
            "user_id" => $userId,
            "vendor_id" => $vendorId
        ]);

        return Database::lastId();
    }

    public static function myRooms($userId)
    {
        return Database::fetchAll("
            SELECT r.*, 
                v.name AS vendor_name
            FROM chat_rooms r
            LEFT JOIN vendors v ON v.id = r.vendor_id
            WHERE r.user_id = ?
        ", [$userId]);
    }

    public static function history($roomId)
    {
        return Database::fetchAll("
            SELECT *
            FROM chat_messages
            WHERE room_id = ?
            ORDER BY id ASC
        ", [$roomId]);
    }

    public static function sendMessage($roomId, $sender, $message)
    {
        Database::insert("chat_messages", [
            "room_id" => $roomId,
            "sender" => $sender,
            "message" => $message
        ]);
    }

    public static function markRead($roomId, $userType)
    {
        Database::query("
            UPDATE chat_messages
            SET is_read = 1
            WHERE room_id = ? AND sender != ?
        ", [$roomId, $userType]);
    }

    public static function unreadCount($userId)
    {
        return Database::fetch("
            SELECT COUNT(*) AS unread
            FROM chat_messages m
            JOIN chat_rooms r ON r.id = m.room_id
            WHERE r.user_id = ?
            AND m.is_read = 0
        ", [$userId])["unread"];
    }
}
