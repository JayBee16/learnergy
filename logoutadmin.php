<?php
session_start();

// Unset the specific session variable 'umail'
unset($_SESSION["umail"]);

// Optionally, clear all session variables and destroy the session
session_unset(); // free all session variables
session_destroy(); // destroy the session

header('Location: index.php');
exit();
?>
