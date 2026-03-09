<?php
require_once __DIR__ . '/../models/User.php';

session_start();

$user = new User();

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user->register($username,$email,$password);

    header("Location: /student-management-app/views/login.php");
    exit();
}

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $user->login($email,$password);

    if($result){

        $_SESSION['user'] = $result;

        header("Location: /student-management-app/views/dashboard.php");
        exit();
    }
    else{

        echo "Login Failed";
    }
}