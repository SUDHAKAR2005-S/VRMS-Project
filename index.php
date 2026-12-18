<?php
// Main entry point of VRMS
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: frontend/pages/dashboard.php");
} else {
    header("Location: frontend/pages/login.php");
}
exit;
?>