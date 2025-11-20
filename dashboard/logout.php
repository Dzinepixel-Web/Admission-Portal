<?php
session_start();
session_unset();
session_destroy();
header('Location: cgu-login.php');
?>