<?php
session_start();
require_once '../ADMIN/configdb.php';

/* ================= REGISTER ================= */
if (isset($_POST['register'])) {

    $name  = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    

    // CHECK IF EMAIL EXISTS
    $checkEmail = $conn->query("SELECT id FROM db_sts WHERE email = '$email'");
    if ($checkEmail && $checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email is already registered";
        $_SESSION['active_form'] = 'register';
        header("Location: login.php");
        exit();
    }

    // TO ADD NEW USER 
    $insert = $conn->query(
        "INSERT INTO db_sts (name, email, password)
     VALUES ('$name', '$email', '$password')"
                            );


    // IF ERROR GO BACK TO LOGIN
    if (!$insert) {
        $_SESSION['register_error'] = "Registration failed";
        $_SESSION['active_form'] = 'register';
        header("Location: login.php");
        exit();
    }

    // SUCCESSFUL REGISTER → GO TO LOGIN FORM
    $_SESSION['active_form'] = 'login';
    header("Location: login.php");
    exit();
}

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM db_sts WHERE email = '$email'");

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            // ✅ redirect on success
            header("Location: dashboard.php");
            exit();
        }
    }

    // ❌ only if login fails
    $_SESSION['login_error'] = "Incorrect email or password";
    $_SESSION['active_form'] = 'login';
    header("Location: login.php");
    exit();
}
