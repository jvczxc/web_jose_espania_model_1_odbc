<?php
 ob_start();
session_start();
$_SESSION = [];

setcookie('PHPSESSID', null, -1, '/');
session_unset();
session_destroy();

header("location: /");

?>