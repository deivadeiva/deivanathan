<?php
session_start();

session_unset();
session_destroy();

header("location: logup.php");
exit;
?>