<?php

namespace classes;
require_once "../classes/Table.php";


use classes\Table;

class CommentsContent extends Table
{
    protected $data = array(
        "id" => 0,
        "comment_id" => 0,
        "title" => "",
        "body" => "",
        "likes" => 0,
        "suggested" => 0,
        "dislikes" => 0,
        "ip" => "",
        "browser" => ""
    );


    public static function getContentByCommentId($commentId) {
        $conn = self::connect();
        $sql = "SELECT * FROM products_comments_content WHERE comment_id = :cid";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":cid", $commentId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }



}