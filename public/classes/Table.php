<?php

namespace classes;
use \PDO;

class Table{
    protected $data = array();

    public function __construct($data){
        foreach($data as $key => $value){
            if (array_key_exists($key,$this->data)){
                if (is_numeric($value)){
                    $this->data[$key] = (int)$value;
                }
                else{
                    $this->data[$key] = $value;
                }
            }
        }
    }


    public function __get($property){
        if (array_key_exists($property, $this->data)){
            return $this->data[$property];
        }
    }

    public static function connect() {
        try {
            $conn = new PDO("mysql:host=localhost;dbname=rotikala", "root", "");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->exec("SET NAMES utf8");
            return $conn;
        } catch (PDOException $e) {
            echo "<hr>";
            echo "Connection failed: " . $e->getMessage();
            echo "<hr>";
            return null;
        }
    }

    public static function disconnect(){
        unset($conn);
    }


}

