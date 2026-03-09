<?php
require_once __DIR__ . '/../models/Student.php';

$student = new Student();

if(isset($_POST['create'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $student->createStudent($name,$email);

    header("Location: ../views/dashboard.php");
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $student->deleteStudent($id);

    header("Location: ../views/dashboard.php");
}