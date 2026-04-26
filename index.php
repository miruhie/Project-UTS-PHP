<?php
require_once 'includes/auth.php';
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>