<?php
namespace classes;
require_once "Table.php";
use classes\Table;

class Banners extends Table {
    protected $data = [
        "id" => 0,
        "title" => "",
        "image_url" => "",
        "link" => "",
        "created_at" => "",
        "updated_at" => ""
    ];

    public static function getAllBanners(){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM banners");
        $stmt->execute();
        self::disconnect();
        return $stmt->fetchAll();
    }

    public static function getBannerById($id){
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM banners WHERE id=?");
        $stmt->bindValue(1,$id);
        $stmt->execute();
        self::disconnect();
        return $stmt->fetch();
    }

    public static function createBanner($data){
        $conn = self::connect();
        $stmt = $conn->prepare("INSERT INTO banners (title,image_url,link) VALUES (?,?,?)");
        $stmt->execute([
            $data['title'],
            $data['image_url'],
            $data['link']
        ]);
        self::disconnect();
    }

    public static function updateBanner($id,$data){
        $conn = self::connect();
        $stmt = $conn->prepare("UPDATE banners SET title=?, image_url=?, link=? WHERE id=?");
        $stmt->execute([
            $data['title'],
            $data['image_url'],
            $data['link'],
            $id
        ]);
        self::disconnect();
    }

    public static function deleteBanner($id){
        $conn = self::connect();
        $stmt = $conn->prepare("DELETE FROM banners WHERE id=?");
        $stmt->bindValue(1,$id);
        $stmt->execute();
        self::disconnect();
    }
}
