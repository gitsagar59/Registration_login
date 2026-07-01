<?php

require_once __DIR__ . "/../models/User.php";

class AuthController{

    private $user;
    function __construct(){
        $this->user = new User();
    }

    function register(){
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $mobile = trim($_POST['mobile']);
        $password = trim($_POST['password']);
        if(empty($name)){
            exit("Name Required");
        }
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            exit("Invalid Email");
        }
        if(!preg_match('/^[0-9]{10}$/',$mobile)){
            exit("Invalid Mobile");
        }
        if(strlen($password) < 6){
            exit("Password must be 6 characters");
        }
        $emailCheck = $this->user->emailExists($email);
        if($emailCheck){
            exit("Email already exists");
        }
        $mobileCheck = $this->user->mobileExists($mobile);
        if($mobileCheck){
            exit("Mobile already exists");
        }
        $this->user->register($_POST);
        echo "success";
    }

    function login(){
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $checkUser = $this->user->login($email,$password);
        if($checkUser) {
            session_start();
            $_SESSION['user'] = $checkUser;
            echo "success";
        }
        else{
            echo "Username or Password Wrong";
        }
    }

}