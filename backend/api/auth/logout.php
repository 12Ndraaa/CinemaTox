<?php
session_start();
session_unset();
session_destroy();
header('Location: /CinemaTox/cinematox-auth/login.php');
exit;
?>