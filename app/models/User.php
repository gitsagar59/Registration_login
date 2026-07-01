<?php

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/../../config/config.php";

class User {

    private $conn;
    function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    function emailExists($email){
        $sql = "SELECT id FROM users WHERE email=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->rowCount();
    }

    function mobileExists($mobile){
        $sql = "SELECT id FROM users WHERE mobile=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$mobile]);
        return $stmt->rowCount();
    }

    function register($data){
        $sql = "INSERT INTO users(name,email,mobile,password) VALUES(?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $pass = password_hash($data['password'], PASSWORD_DEFAULT);
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['mobile'],
            $pass
        ]);
    }

    function login($email,$password){
        $sql = "SELECT * FROM users WHERE email=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if($result){
            if(password_verify($password,$result['password'])){
                return $result;
            }
        }
        return false;
    }

    function getUsers(){
        $sql = "SELECT id,name,email,mobile FROM users";
        $data = $this->conn->query($sql);
        return $data;
    }
}