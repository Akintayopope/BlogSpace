<?php
session_start();
require 'config.php';

$g_title = BLOG_NAME . ' - Login';
$g_page  = 'login';

$loggedOut = isset($_GET['loggedout']) && $_GET['loggedout'] === 'true';
$message = '';

if ($loggedOut) {
    $message = "You have successfully logged out.";
} elseif (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

require 'header.php';
require 'menu.php';
?>

<div id="all_blogs">
    <!-- Display login/logout messages -->
    <?php if ($message): ?>
        <p style="text-align:center; 
                  color: <?= (strpos($message, 'Wrong') !== false || strpos($message, 'locked') !== false) ? 'red' : 'green'; ?>;
                  font-weight:bold;
                  margin-bottom: 12px;">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php if (!isset($_SESSION['username'])): ?>
        <!-- Login Form -->
        <form method="post" action="checklogin.php" style="margin-top: 10px;">
            <table width="300" border="0" cellpadding="0" cellspacing="1">
                <tr>
                    <td>
                        <table width="100%" border="0" cellpadding="3" cellspacing="1">
                            <tr>
                                <td colspan="3" style="text-align:center;">
                                    <strong>Member Login</strong>
                                </td>
                            </tr>
                            <tr>
                                <td width="78">Username</td>
                                <td width="6">:</td>
                                <td width="294">
                                    <input type="text" name="username" id="username" required autofocus>
                                </td>
                            </tr>
                            <tr>
                                <td>Password</td>
                                <td>:</td>
                                <td>
                                    <input type="password" name="password" id="password" required>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" align="center">
                                    <input type="submit" name="submit" value="Login">
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </form>
    <?php else: ?>
        <!-- Already Logged In -->
        <p style="text-align:center; color: green; font-weight:bold;">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>! You are already logged in.
        </p>
        <div style="text-align:center;">
           
        </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
