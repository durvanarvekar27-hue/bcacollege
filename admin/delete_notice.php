<?php

session_start();

include 'db.php';

/* CHECK ADMIN LOGIN */

if(!isset($_SESSION['admin_id'])){

    header("Location: admin_login.php");

    exit();

}

/* DELETE NOTICE */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn,

    "DELETE FROM notices WHERE id='$id'");

}

/* REDIRECT */

header("Location: manage_notice.php");

?>