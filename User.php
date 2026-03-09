<?php
require_once __DIR__ . '/../config/database.php';

class User {

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function register($username,$email,$password){

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username,email,password)
                VALUES ('$username','$email','$password')";

        return $this->conn->query($sql);
    }

    public function login($email,$password){

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $this->conn->query($sql);

        if($result->num_rows == 1){

            $user = $result->fetch_assoc();

            if(password_verify($password,$user['password'])){
                return $user;
            }
        }

        return false;
    }
}