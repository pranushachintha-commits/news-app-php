<?php
// LOGOUT: end the session.
require 'includes/db.php';
$_SESSION = [];
session_destroy();

$pageTitle = 'Logout - News App';
// session is gone, so the header will show Login / Sign up
session_start();
require 'includes/header.php';
?>
<h2>You have been logged out</h2>
<p>Thank you for visiting News App.</p>
<p><a href="login.php">Login again</a> | <a href="index.php">Go to Home</a></p>
<?php require 'includes/footer.php'; ?>
