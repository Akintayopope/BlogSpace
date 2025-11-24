<?php
session_start();
require 'config.php';

$g_title = BLOG_NAME . ' - Register';
$g_page = 'register';

require 'header.php';
require 'menu.php';
?>

<div id="all_blogs">
    <!-- Display Error Message -->
    <?php if (isset($_SESSION['register_error'])): ?>
        <p style="text-align:center; color: red; font-weight:bold;">
            <?= htmlspecialchars($_SESSION['register_error']); ?>
        </p>
        <?php unset($_SESSION['register_error']); ?>
    <?php endif; ?>

    <!-- Display Success Message -->
    <?php if (isset($_SESSION['register_success'])): ?>
        <p style="text-align:center; color: green; font-weight:bold;">
            <?= htmlspecialchars($_SESSION['register_success']); ?>
        </p>
        <script>
            // Redirect to login page after 3 seconds
            setTimeout(function() {
                window.location.href = 'main_login.php';
            }, 3000);
        </script>
        <?php unset($_SESSION['register_success']); ?>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="post" action="process_register.php">
        <table width="300" border="0" cellpadding="0" cellspacing="1">
            <tr>
                <td>
                    <table width="100%" border="0" cellpadding="3" cellspacing="1">
                        <tr><td colspan="3"><strong>Member Register</strong></td></tr>
                        <tr>
                            <td width="78">Username</td>
                            <td width="6">:</td>
                            <td width="294">
                                <input name="myusername" type="text" id="myusername" required>
                            </td>
                        </tr>
                        <tr>
                            <td>E-mail</td>
                            <td>:</td>
                            <td>
                                <input name="email" type="email" id="email" required>
                            </td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td>:</td>
                            <td>
                                <input name="mypassword" type="password" id="mypassword" required>
                            </td>
                        </tr>
                        <tr>
                            <td>Verify Password</td>
                            <td>:</td>
                            <td>
                                <input name="verify_password" type="password" id="verify_password" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" align="center">
                                <input type="submit" name="Submit" value="Register">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require 'footer.php'; ?>
