<?php
include 'auth.php';

requireLogin();

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>