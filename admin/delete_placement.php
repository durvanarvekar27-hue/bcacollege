<?php
include 'db.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM placements WHERE id=$id");
}

header("Location: manage_placement.php");
exit();
?>