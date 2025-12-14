<?php

class User extends Model {
    
    public static function getUserByUsername($username){
        $db = new Database;
        return $db->table(static::getTableName())->where('username', $username)->get();   
    }
}