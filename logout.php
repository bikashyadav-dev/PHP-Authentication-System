<?php
session_start();

// Clear all session data and destroy the session.
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
