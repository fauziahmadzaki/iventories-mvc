<?php

class Validator {
    private $data;
    private $errors = [];
    private $db;
    private $messages = [];


    public function __construct($data){
        $this->data = $data;
        $this->db = new Database();
    }

    public function setRules($rules, $messages = []){
        $this->messages = $messages;
        foreach($rules as $field => $ruleString){
            $ruleArray = explode("|", $ruleString);

            foreach($ruleArray as $rule){
                $ruleParts = explode(':', $rule);
                $ruleName = $ruleParts[0];
                $ruleValue = $ruleParts[1] ?? null;

                if(method_exists($this, $ruleName)){
                    $this->$ruleName($field, $ruleValue);
                }
            }
        }
    }

    public function setMessages($field, $rule, $params = []){
        $messageKey = $field . '.' .$rule;
        if(isset($this->messages[$messageKey])){
            $this->errors[$field] = $this->messages[$messageKey];
        }else{
            $this->errors[$field] = $this->defaultMessage($field, $rule, $params);
        }
    }

    public function defaultMessage($field, $rule, $params){
        switch($rule){
            case "required": return "Field $field wajib diisi";
            case "min": return "Field $field minimal $params karakter";
            case "max": return "Field $field tidak boleh melebihi $params karakter";
            case "email": return "Field $field tidak valid, format harus email";
            case "match": return "Field $field tidak sama dengan $params";
            case "unique": return "Field $field sudah ada di database";
            default: return "$field tidak valid";
        }
    }

    public function passes(){
        return empty($this->errors);
    }

    public function fails(){
        return !empty($this->errors);
    }

    public function errors(){
        return $this->errors;
    }

    public function required($field){
        if(empty(trim($this->data[$field]))){
            $this->setMessages($field, 'required');
        }
    }

    public function email($field){
        if(!filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)){
            $this->setMessages($field, 'email');
        }
    }

    public function min($field, $value){
        if(strlen($this->data[$field]) < $value){
            $this->setMessages($field, 'min', $value);
        }
    }
    
    public function max($field, $value){
        if(strlen($this->data[$field]) > $value){
            $this->setMessages($field, 'max', $value);
        }
    }
    
    public function match($field, $targetField){
        if($this->data[$field] !== $this->data[$targetField]){
            $this->setMessages($field, 'match', $value);
        }
    }
    
    public function unique($field, $table){
        $result = $this->db->table($table)->where($field, $this->data[$field])->get();
        if($result){
            $this->setMessages($field, 'unique', $value);
            
        }

    }


}