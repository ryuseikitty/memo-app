<?php
// path: fuel/app/classes/model/User.php

namespace Model;

use Fuel\Core\DB;

class User
{
    protected static $table = 'user';

    /**
     * find by id
     * @param int $id
     * @return array|false
     */
    public static function find($id)
    {
        $result = DB::select()
            ->from(self::$table)
            ->where('id', '=', (int)$id)
            ->execute()
            ->current();

        return $result ?: false;
    }

    /**
     * find by username
     * @param string $username
     * @return array|false
     */
    public static function findByUsername($username)
    {
        $result = DB::select()
            ->from(self::$table)
            ->where('username', '=', $username)
            ->execute()
            ->current();

        return $result ?: false;
    }

    /**
     * create user
     * returns inserted id or false
     */
    public static function create($username, $plain_password)
    {
        // basic validation
        if (empty($username) || empty($plain_password)) {
            return false;
        }

        // username unique check
        if (self::findByUsername($username)) {
            return false; // already exists
        }

        $password_hash = password_hash($plain_password, PASSWORD_DEFAULT);

        $result = DB::insert(self::$table)
            ->columns(['username', 'password'])
            ->values([$username, $password_hash])
            ->execute();

        // DB::insert returns array (insert_id, rows_affected) in Fuel
        if (is_array($result) && isset($result[0])) {
            return (int)$result[0];
        }

        return false;
    }

    /**
     * verify credentials, return user array on success, false on failure
     */
    public static function verify($username, $plain_password)
    {
        $user = self::findByUsername($username);
        if (!$user) {
            return false;
        }

        if (password_verify($plain_password, $user['password'])) {
            // optionally rehash if algorithm updated
            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($plain_password, PASSWORD_DEFAULT);
                DB::update(self::$table)
                    ->set(['password' => $newHash])
                    ->where('id', '=', $user['id'])
                    ->execute();
            }
            return $user;
        }

        return false;
    }

    /**
     * update password
     */
    public static function updatePassword($user_id, $plain_password)
    {
        $hash = password_hash($plain_password, PASSWORD_DEFAULT);
        return DB::update(self::$table)
            ->set(['password' => $hash])
            ->where('id', '=', (int)$user_id)
            ->execute();
    }

    /**
     * delete user (physical delete)
     */
    public static function delete($user_id)
    {
        return DB::delete(self::$table)
            ->where('id', '=', (int)$user_id)
            ->execute();
    }
}
