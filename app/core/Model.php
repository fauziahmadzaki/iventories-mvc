<?php

class Model {
    protected static $table;
    protected static $pk = "id";

    public static function __callStatic($method, $args){
        $db = new  Database;

        $table = static::$table;
        if(!$table){
            $className = static::class;
            $table = strtolower($className).'s';
        }

        $db->table($table);


        return call_user_func_array([$db, $method], $args);
    }

    public static function all(){
        $db = new  Database;
        $table = static::getTableName();
        return $db->table($table)->get();
    }

    public static function find($id){
        $db = new  Database;
        $table = static::getTableName();
        return $db->table($table)->where(static::$pk, $id)->first();
    }


    public static function create($data){
        $db = new  Database;
        $table = static::getTableName();
        return $db->table($table)->insert($data);
    }



    public static function getTableName(){
        if(!static::$table){
            $className = static::class;
            return strtolower($className).'s';
        }

        return static::$table;
    }
}