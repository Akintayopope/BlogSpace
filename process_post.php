<?php
session_start();
require_once 'config.php';
require_once 'databaseconnection.php';

// Debug check
if (!isset($db)) {
    die("ERROR: \$db is not set. Check databaseconnection.php");
}

function create_new_post($title, $content) {
    global $db;
    $sql = "INSERT INTO posts (title, content, created_at) VALUES (:title, :content, NOW())";
    $stmt = $db->prepare($sql);
    return $stmt->execute([':title' => $title, ':content' => $content]);
}

function validated_post($title, $content) {
    return ((strlen($title) >= 1) && (strlen($content) >= 1));
}

if (!$_POST || !isset($_POST['command']) || !isset($_POST['title']) || !isset($_POST['content'])) {
    redirect();
}

$title = $_POST['title'];
$content = $_POST['content'];

if (!validated_post($title, $content)) {
    $error_msg = 'Both the title and content must be at least one character.';
} else if (create_new_post($title, $content)) {
    redirect();
} else {
    $error_msg = 'Database submission error. [create]';
}

$g_title = "Error";
require 'header.php';
?>

<h1>An error occurred while processing your post.</h1>
<p><?= $error_msg ?></p>
<a href="index.php">Return Home</a>

<?php require 'footer.php'; ?>
