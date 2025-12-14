<?php

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $db_name = DB_NAME;

    private $dbh;
    private $stmt;

    // Query builder props
    private $tableName;
    private $where = [];
    private $select = '*';
    private $params = [];
    private $limit = '';
    private $orderBy = '';

    public function __construct(){
        $dsn = 'mysql:host='.$this->host.';dbname='.$this->db_name;
        $option = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $option);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public function query($query){
        $this->stmt = $this->dbh->prepare($query);
    }

    public function bind($param, $value, $type = null){
        if(is_null($type)){
            switch(true){
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute(){
        $this->stmt->execute();
    }

    // --- QUERY BUILDER ---

    public function table($tableName){
        $this->tableName = $tableName;
        $this->where = [];
        $this->params = [];
        $this->select = '*';
        $this->orderBy = '';
        $this->limit = '';
        return $this;
    }

    public function select($columns = '*'){
        $this->select = $columns;
        return $this;
    }

    public function where($field, $operator, $value = null){
        if($value === null){
            $value = $operator;
            $operator = '=';
        }

        $this->where[] = "$field $operator :w_$field";
        $this->params[":w_$field"] = $value;
        return $this;
    }

    public function orderBy($field, $direction = 'ASC')
    {
        $this->orderBy = "ORDER BY {$field} {$direction}";
        return $this;
    }
    
    public function limit($limit)
    {
        $this->limit = "LIMIT $limit";
        return $this;
    }

    public function get(){
        // FIX 1: Syntax variable interpolation {$this->...}
        $query = "SELECT {$this->select} FROM {$this->tableName} ";

        if (!empty($this->where)) {
            $query .= " WHERE " . implode(' AND ', $this->where);
        }

        $query .= " $this->orderBy $this->limit";

        $this->query($query);

        foreach ($this->params as $param => $value) {
            $this->bind($param, $value);
        }

        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first(){
        // FIX: Method limit() belum ada di kodemu tadi, saya tambahkan di atas, 
        // atau set manual property-nya:
        $this->limit = 'LIMIT 1'; 
        $data = $this->get();
        return !empty($data)? $data[0] : null;
    }

    public function insert($data){
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':'.implode(', :', $keys);

        
        $query = "INSERT INTO {$this->tableName} ({$fields}) VALUES ({$placeholders})";

        $this->query($query);

        foreach($data as $key => $value){
            $this->bind(':'.$key, $value);
        }

        $this->execute();
        return $this->stmt->rowCount();
    }

    public function update($data){
        $setPart = [];
        foreach($data as $key => $value){
            $setPart[] = "$key = :u_$key";
            $this->params[":u_$key"] = $value;
        }
        $setString = implode(', ', $setPart);

        $query = "UPDATE {$this->tableName} SET {$setString}";

        if(!empty($this->where)){
            $query .= " WHERE ".implode(' AND ', $this->where);
        }

        $this->query($query);

        foreach($this->params as $param => $value){
            $this->bind($param, $value);
        }

        $this->execute();
        return $this->stmt->rowCount();
    }

    public function delete(){
        $query = "DELETE FROM {$this->tableName}";
        
        if (!empty($this->where)) {
            $query .= " WHERE " . implode(' AND ', $this->where);
        }
        
        $this->query($query);
        
        foreach ($this->params as $param => $value) {
            $this->bind($param, $value);
        }
        
        $this->execute();
        return $this->stmt->rowCount();
    }


    public function resultSet(){
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function single(){
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function rowCount(){
        return $this->stmt->rowCount();
    }
}