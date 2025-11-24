<?php
session_start();
require 'databaseconnection.php';
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$total_failed_login = 3;
$lockout_time = 15; // minutes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $password = $_POST['password'];

    
    $stmt = $db->prepare('SELECT id, password, salt, failed_login, last_login FROM members WHERE username = ? LIMIT 1');
    $stmt->execute([$user]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $current_failed = (int)$row['failed_login'];

            
        if ($current_failed >= $total_failed_login) {
            $time_check = $db->prepare('SELECT TIMESTAMPDIFF(MINUTE, last_login, NOW()) FROM members WHERE username = ?');
            $time_check->execute([$user]);
            $minutes_passed = (int)$time_check->fetchColumn();

            if ($minutes_passed < $lockout_time) {
                $new_failed = $current_failed + 1;
                $db->prepare('UPDATE members SET failed_login = ? WHERE username = ?')->execute([$new_failed, $user]);

               $_SESSION['message'] = "Account locked. Try again later.";
                header("Location: main_login.php");
                exit();
            }

            // Reset counter after lockout expires
            $db->prepare('UPDATE members SET failed_login = 0 WHERE username = ?')->execute([$user]);
            $current_failed = 0;
        }

       
        $combined = $row['salt'] . $password;

        if (password_verify($combined, $row['password'])) {
            $_SESSION['username'] = $user;
            $_SESSION['userid'] = $row['id'];
            $_SESSION['message'] = "Login successful.";

            $db->prepare('UPDATE members SET failed_login = 0, last_login = NOW() WHERE username = ?')->execute([$user]);

            header("Location: main_login.php");
            exit();
        } else {
            $new_failed = $current_failed + 1;

            $query = ($new_failed === $total_failed_login)
                ? 'UPDATE members SET failed_login = ?, last_login = NOW() WHERE username = ?'
                : 'UPDATE members SET failed_login = ? WHERE username = ?';

            $db->prepare($query)->execute([$new_failed, $user]);

            $_SESSION['message'] = "Wrong username or password.";
            header("Location: main_login.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Wrong username or password.";
        header("Location: main_login.php");
        exit();
    }
} else {
    header("Location: main_login.php");
    exit();
}
?>
