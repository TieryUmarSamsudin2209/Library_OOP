<?php

require_once("Controllers.php");
require_once("./models/User.php");

class AuthController extends Controllers
{
    static function index()
    {
        return self::view("views/auth.php");
    }
    static function store()
    {
        if(
            $_REQUEST["full_name"] == "" ||
            $_REQUEST["email"] == "" ||
            $_REQUEST["password"] == "" ||
            $_REQUEST["phone"] == ""
        ){
            session_start();
            $_SESSION['ERROR'] = "All fields must be filled";
            return header("Location: http://localhost:8000/auth");
        }
        $user = new User();
        $user->register(
            $_REQUEST['full_name'],
            $_REQUEST['email'],
            $_REQUEST['password'],
            $_REQUEST['phone']
        );
    }
}
