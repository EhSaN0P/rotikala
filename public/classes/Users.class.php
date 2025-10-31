<?php

require_once "../classes/Table.php";

use classes\Table;
class Users extends Table{

    protected $data = array(
        "id" => 0,
        "username" => "",
        "email" => "",
        "password_hash" => "",
        "avatar" => "",
        "role" => 0,
        "last_login" => "",
        "created_at" => "",
        "updated_at" =>""

    );

    protected function getAllUsers()
    {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM `users`");
        $stmt->execute();
        self::disconnect();
        return $stmt;

    }

    public static function getDataForLogin($email){
        $conn = self::connect();
        $query = "SELECT id,password_hash FROM users WHERE email = ? ";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $email);
        $stmt->execute();
        $datas = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $datas["id"] = $row["id"];
            $datas["password_hash"] = $row["password_hash"];
        }
        return $datas;


    }
    public static function countUsers(){
        $conn = self::connect();
        $query = "SELECT COUNT(*) FROM users";
        $result = $conn->query($query);
        if ($result){
            $row = $result->fetch();
            return $row["COUNT(*)"];
        }
        else{
            return 0;
        }
    }

    public static function userExists($emailOrNumber) {
        $conn = self::connect();

        $query = "SELECT email, number FROM users WHERE email = ? OR number = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $emailOrNumber);
        $stmt->bindValue(2, $emailOrNumber);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $exists = !empty($result);

        self::disconnect();
        return $exists;
    }

    public static function emailVerification($email){
        $num1 = rand(0,9);
        $num2 = rand(0,9);
        $num3 = rand(0,9);
        $num4 = rand(0,9);
        $code = $num1.$num2.$num3.$num4;
        SignInVerificationCode($email, $code);
        return $code;

    }


    public static function resetPassword($email){
        $num1 = rand(0,9);
        $num2 = rand(0,9);
        $num3 = rand(0,9);
        $num4 = rand(0,9);
        $code = $num1.$num2.$num3.$num4;
        forgetPasswordCode($email, $code);
        return $code;

    }



    public static function signIn($email, $password) {
        try {
            $conn = self::connect();
            $defaultUsername = self::countUsers();
            $email = sanitize($email);
            $password = sanitize($password);
            $password = hash("sha1", $password);
            $query = "INSERT INTO users ( email,password_hash,username,first_name,avatar_url) VALUES(?,?,?,?,?)";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(1, $email);
            $stmt->bindValue(2, $password);
            $stmt->bindValue(3, $defaultUsername);
            $stmt->bindValue(4, "کاربر");
            $stmt->bindValue(5, "../assets/images/user.png");


            $stmt->execute();
            self::disconnect();
            return true;
        }
        catch (PDOException $e) {
            return false;
        }


    }



    public static function login($email, $password) {
        $conn = self::connect();
        $password = hash("sha1", $password);
        $user_datas = self::getDataForLogin($email);
        $user_id = $user_datas["id"];

        if ($user_datas["password_hash"] == $password) {
            Login::LogIn($user_id);
            $_SESSION['user_id'] = $user_id;
           return true;
        }
        return false;


    }


    public static function updatePassword($email, $newPassword) {
        $conn = self::connect();
        $password = hash("sha1", $newPassword);
        $query = "UPDATE users SET password_hash = ? WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $password);
        $stmt->bindValue(2, $email);
        $stmt->execute();
        self::disconnect();
        return true;
    }


    public static function getUserDataById($id)
    {
        $conn = self::connect();
        $query = "SELECT username,number,email,first_name,last_name,avatar_url,is_verified,role,created_at,updated_at FROM users WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
        self::disconnect();




    }


    public static function editUserName($new_user_name, $id) {
        $conn = self::connect();
        $query = "UPDATE users SET username = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $new_user_name);
        $stmt->bindValue(2, $id);
        $stmt->execute();
        self::disconnect();
    }

    public static function editUserNames($first_name, $last_name, $id) {
        $conn = self::connect();
        $query = "UPDATE users SET first_name = ? , last_name = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $first_name);
        $stmt->bindValue(2, $last_name);
        $stmt->bindValue(3, $id);
        $stmt->execute();
        self::disconnect();
    }


    public static function editUserProfile($avatar_url, $id) {
        $conn = self::connect();
        $query = "UPDATE users SET avatar_url = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $avatar_url);
        $stmt->bindValue(2, $id);
        $stmt->execute();
        self::disconnect();
    }

    public static function editPhoneNumber($number, $id) {
        $conn = self::connect();
        $query = "UPDATE users SET number = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $number);
        $stmt->bindValue(2, $id);
        $stmt->execute();
        self::disconnect();
    }

    public static function changePassword($userId, $currentPassword, $newPassword) {
        $conn = self::connect();

        $query = "SELECT password_hash FROM users WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(1, $userId);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            self::disconnect();
            return ["status" => false, "message" => "کاربر پیدا نشد"];
        }

        if ($user['password_hash'] !== sha1($currentPassword)) {
            self::disconnect();
            return ["status" => false, "message" => "پسورد فعلی اشتباه است"];
        }

        $newHash = sha1($newPassword);
        $update = "UPDATE users SET password_hash = ? WHERE id = ?";
        $stmt = $conn->prepare($update);
        $stmt->bindValue(1, $newHash);
        $stmt->bindValue(2, $userId);
        $stmt->execute();

        self::disconnect();
        return ["status" => true, "message" => "رمز عبور با موفقیت تغییر کرد"];
    }




}