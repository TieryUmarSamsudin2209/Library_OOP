<?php

require 'controllers/AuthController.php';
require 'controllers/HomeController.php';
require 'controllers/BookController.php';

$server = $_SERVER["REQUEST_URI"];

if ($server == "/") {
    return HomeController::index();
}

if ($server == "/book") {
    return BookController::index();
}

if ($server == "/auth") {
    $method = $_SERVER["REQUEST_METHOD"];
    if($method == "GET"){
        return AuthController::index();
    }
    return AuthController::store();
}

if ($server == "/dashboard") {
    return HomeController::home();
}

return require "views/notFoundPage.php";
