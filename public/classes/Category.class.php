<?php

namespace classes;
require_once "../classes/Table.php";

use classes\Table;

class Category extends Table
{

    protected $data = array(
        "id" => 0,
        "name" => "",
        "slug" => "",
        "ip" => "",
        "parent_id" => 0,
        "floor" => 0,
    );

    public static function getAllCategories(){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM categories");
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }

    public  static function getCategoryById($id){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->bindValue(1, $id);
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }
    public static function getCategoryByParentId($parent_id){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM categories WHERE parent_id = ?");
        $stmt->bindValue(1, $parent_id);
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }

    public static function getCategoryByFloor($floor){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM categories WHERE floor = ?");
        $stmt->bindValue(1, $floor);
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }

    public static function getCategoryByParentIdAndFloor($parent_id , $floor){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM categories WHERE parent_id = ? AND floor = ?");
        $stmt->bindValue(1, $parent_id);
        $stmt->bindValue(2, $floor);
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }

    public static function getParentNameByParentID($parentId){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT name FROM categories WHERE parent_id = ?");
        $stmt->bindValue(1, $parentId);
        $stmt->execute();
        self::disconnect();
        return $stmt;
    }



}