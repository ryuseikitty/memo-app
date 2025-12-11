<?php

use Fuel\Core\DB;

class Model_Memo
{
    protected static $table = 'memos';

    public static function get_by_user($user_id)
    {
        return DB::select()
            ->from(self::$table)
            ->where('user_id', $user_id)
            ->order_by('updated_at', 'desc')  // ← ★ 新しい順にする
            ->execute()
            ->as_array();
    }
    
    public static function find($id)
    {
        return DB::select()
            ->from(self::$table)
            ->where('id', $id)
            ->execute()
            ->current();
    }

    public static function create($data)
    {
        return DB::insert(self::$table)
            ->set($data)
            ->execute();
    }

    public static function update_memo($id, $data)
    {
        return DB::update(self::$table)
            ->set($data)
            ->where('id', $id)
            ->execute();
    }

    public static function delete($id)
    {
        return DB::delete(self::$table)
            ->where('id', $id)
            ->execute();
    }
}
