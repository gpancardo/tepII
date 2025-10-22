<?php

class Database {
    private static $users = [];

    public static function getUsers() {
        return self::$users;
    }

    public static function addUser($user) {
        self::$users[] = $user;
    }

    public static function findUserByEmail($email) {
        foreach (self::$users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }

    public static function updateUser($email, $data) {
        foreach (self::$users as &$user) {
            if ($user['email'] === $email) {
                $user = array_merge($user, $data);
                return true;
            }
        }
        return false;
    }
}