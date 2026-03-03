<?php
session_start();
include "../ADMIN/configdb.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['update_account'])){

    $currentEmail = $_SESSION['email'];

    $name = trim($_POST['account_name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $password = trim($_POST['password']);

    if(!empty($password)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE db_sts SET name=?, email=?, address=?, password=? WHERE email=?");
        $stmt->bind_param("sssss", $name, $email, $address, $hashedPassword, $currentEmail);
    } else {
        $stmt = $conn->prepare("UPDATE db_sts SET name=?, email=?, address=? WHERE email=?");
        $stmt->bind_param("ssss", $name, $email, $address, $currentEmail);
    }

    if($stmt->execute()){

        // 🔥 VERY IMPORTANT
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $name;

        echo "<script>alert('Profile updated successfully!'); window.location='myprof.php';</script>";
    }
}
?>