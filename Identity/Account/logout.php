<?php


session_start();
session_destroy();
header("Location:login.php?message=Logout successful");
exit();
?>