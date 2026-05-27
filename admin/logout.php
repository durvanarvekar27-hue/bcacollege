<?php

session_start();

/* DESTROY ALL SESSION DATA */

session_unset();

session_destroy();

/* REDIRECT TO ADMIN LOGIN PAGE */

header("Location: admin_login.php");

exit();

?>