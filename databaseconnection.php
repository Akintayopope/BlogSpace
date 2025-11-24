<?php
define('DB_DSN', 'mysql:host=localhost;dbname=blog;charset=utf8');
define('DB_USER', 'bloguser');
define('DB_PASSWORD', 'password');

try {
    $db = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Database connection failed: ' . $e->getMessage();
    exit();
}

function find_all_blogs($limit = false) {
    global $db;
    $sql = "SELECT * FROM posts ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($blogs as &$blog) {
        $blog['created_at'] = format_mysql_datetime($blog['created_at']);
    }
    return $blogs;
}
?>
