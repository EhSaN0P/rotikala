<?php
require_once "../classes/Table.php";
use classes\Table;

class Login extends Table{

    protected $data = array(
        "id" => 0,
        "user_id" => 0,
        "browser" => "",
        "ip" => "",
        "action" => 0,
        "time" => ""
    );

    public static function Browser(){
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $browser = "Unknown";

        if (strpos($userAgent, 'Firefox') !== false) {
            $browser = "Firefox";
        } elseif (strpos($userAgent, 'Chrome') !== false && strpos($userAgent, 'Edge') === false && strpos($userAgent, 'OPR') === false) {
            $browser = "Chrome";
        } elseif (strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false) {
            $browser = "Safari";
        } elseif (strpos($userAgent, 'Edge') !== false) {
            $browser = "Edge";
        } elseif (strpos($userAgent, 'OPR') !== false || strpos($userAgent, 'Opera') !== false) {
            $browser = "Opera";
        } elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
            $browser = "Internet Explorer";
        }

        return $browser;
    }

    public static  function IP(){
        return $_SERVER["REMOTE_ADDR"];
    }

    public static function LogIn($user_id){
        $conn = self::connect();

        $browser = self::Browser();
        $ip = self::IP();
        $action = 1;
        $time = time();
        //for 2hours
        $session_time = time() + 7200;

        $query = "INSERT INTO login (user_id, browser, ip, action,time,session_time) VALUES(?,?,?,?,?,?)";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $user_id);
        $stmt->bindValue(2, $browser);
        $stmt->bindValue(3, $ip);
        $stmt->bindValue(4, $action);
        $stmt->bindValue(5, $time);
        $stmt->bindValue(6, $session_time);
        $stmt->execute();

        self::Disconnect();
        return true;

    }
    public static function LogOut($user_id){
        $conn = self::connect();

        $browser = self::Browser();
        $ip = self::IP();
        $action = 2;
        $time = time();
        //for 2hours


        $query = "INSERT INTO login (user_id, browser, ip, action,time) VALUES(?,?,?,?,?)";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $user_id);
        $stmt->bindValue(2, $browser);
        $stmt->bindValue(3, $ip);
        $stmt->bindValue(4, $action);
        $stmt->bindValue(5, $time);

        $stmt->execute();

        self::Disconnect();
        return true;

    }



}