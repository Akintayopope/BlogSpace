<?php
session_start();
ob_start();
require 'databaseconnection.php';

$tbl_name = "members";
$errors = [];

$myusername      = trim($_POST['myusername']);
$myemail         = trim($_POST['email']);
$mypassword      = $_POST['mypassword'];
$verify_password = $_POST['verify_password'];

if (empty($myusername)) array_push($errors, "Username is required!");
if (empty($myemail)) array_push($errors, "Email is required!");
if (!filter_var($myemail, FILTER_VALIDATE_EMAIL)) array_push($errors, "Invalid email format!");
if (empty($mypassword)) array_push($errors, "Password is required!");
if ($mypassword !== $verify_password) array_push($errors, "Passwords do not match.");

if (count($errors) === 0) {
    $check_stmt = $db->prepare("SELECT username, email FROM $tbl_name WHERE username = :username OR email = :email LIMIT 1");
    $check_stmt->bindParam(':username', $myusername);
    $check_stmt->bindParam(':email', $myemail);
    $check_stmt->execute();
    $existing = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        if ($existing['username'] === $myusername) $errors[] = "Username already exists!";
        if ($existing['email'] === $myemail) $errors[] = "Email already exists!";
    }
}


if (count($errors) > 0) {
    $_SESSION['register_error'] = implode("<br>", $errors);
    header("Location: register.php");
    exit();
}

$salt = bin2hex(random_bytes(16)); // 32-character hex salt
$combined = $salt . $mypassword;
$hashed_password = password_hash($combined, PASSWORD_DEFAULT);

$insert_stmt = $db->prepare("
    INSERT INTO $tbl_name (username, email, password, salt, failed_login, last_login)
    VALUES (:username, :email, :password, :salt, 0, NOW())
");
$insert_stmt->bindParam(':username', $myusername);
$insert_stmt->bindParam(':email', $myemail);
$insert_stmt->bindParam(':password', $hashed_password);
$insert_stmt->bindParam(':salt', $salt);

if ($insert_stmt->execute()) {
    $_SESSION['register_success'] = "Registration successful!";
    header("Location: register.php");
    exit();
} else {
    $_SESSION['register_error'] = "Registration failed. Please try again.";
    header("Location: register.php");
    exit();
}

ob_end_flush();
?>
