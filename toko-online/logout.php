<?php
require_once 'config.php';

// Hancurkan semua data session
$_SESSION = array();
session_destroy();

// Redirect ke halaman login
header("location: login.php");
exit;
?>