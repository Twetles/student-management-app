<?php
require_once __DIR__ . '/../config/database.php';

class Student {

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getStudents(){

        $sql = "SELECT * FROM students";
        return $this->conn->query($sql);
    }

    public function createStudent($name,$email){

        $sql = "INSERT INTO students(student_name,student_email)
                VALUES('$name','$email')";

        return $this->conn->query($sql);
    }

    public function deleteStudent($id){

        $sql = "DELETE FROM students WHERE id=$id";
        return $this->conn->query($sql);
    }
}