<?php

namespace Models;

use Utils\DB;
use PDO;

class User {

    public static function existsEmail($email) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getByEmail($email) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save() {
        $db = DB::connect();
        $stmt = $db->prepare("INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)");
        $stmt->execute([$this->name, $this->email, $this->phone, $this->password]);
        $this->id = $db->lastInsertId();
    }
}
