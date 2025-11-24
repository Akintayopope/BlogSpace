<?php
session_start();
require 'config.php';

$g_title = BLOG_NAME . ' - Privacy Policy';
$g_page = 'privacy';

require 'header.php';
require 'menu.php';
?>

<div id="all_blogs" style="max-width: 800px; margin: 20px auto; font-family: Arial, sans-serif; line-height: 1.6;">
    <h1 style="text-align:center;">Privacy Policy for Stung Eye</h1>
    <p style="text-align:center; font-size: 14px; color: gray;">Effective Date: June 2025</p>

    <p>At <strong>Stung Eye</strong>, we respect and protect your privacy. This Privacy Policy explains the types of information we collect, how we use it, and the measures we take to safeguard your data when you visit or interact with our blog.</p>
    
    <h3>1. Information We Collect</h3>
    <ul>
        <li><strong>Personal Information:</strong> When you register, we collect your username, email address, and password (securely stored and hashed).</li>
        <li><strong>Usage Data:</strong> We may collect non-identifiable information, such as browser type, IP address, and referring pages, for analytics and performance optimization.</li>
    </ul>

    <h3>2. How We Use Your Information</h3>
    <ul>
        <li>To maintain and improve the website experience.</li>
        <li>To authenticate users and enable posting or other site features.</li>
        <li>To send updates or important notices, if you have opted in to receive such communications.</li>
    </ul>

    <h3>3. Cookies</h3>
    <p>We may use cookies for session management, improved usability, and analytics. You can disable cookies in your browser settings, but some site features may not function properly without them.</p>

    <h3>4. Third-Party Links</h3>
    <p>Our blog may contain links to third-party websites. We are not responsible for the content, security, or privacy practices of these external sites.</p>

    <h3>5. Data Security</h3>
    <p>We take the protection of your data seriously. Passwords are hashed using industry-standard encryption methods, and all user data is stored securely. We implement appropriate security measures to prevent unauthorized access or disclosure.</p>

    <h3>6. Your Rights</h3>
    <p>If you have an account with us, you can request account deletion or updates to your data by contacting us at 
    <a href="mailto:blog_admin@stungeye.com">blog_admin@stungeye.com</a>.</p>

    <h3>7. Changes to This Policy</h3>
    <p>This Privacy Policy may be updated periodically. Any changes will be posted on this page with the revised effective date.</p>

    <h3>8. Contact Us</h3>
    <p>If you have any questions, concerns, or complaints about this Privacy Policy, please contact us at 
    <a href="mailto:blog_admin@stungeye.com">blog_admin@stungeye.com</a>.</p>
</div>

<?php require 'footer.php'; ?>
