<?php

session_start();

include 'db.php';

/* CHECK ADMIN LOGIN */

if(!isset($_SESSION['admin_id'])){

    header("Location: admin_login.php");

    exit();

}

/* ADD FACULTY */

if(isset($_POST['add_faculty'])){

    $faculty_name = $_POST['faculty_name'];

    $faculty_post = $_POST['faculty_post'];

    $qualification = $_POST['qualification'];

    /* INSERT */

    mysqli_query($conn,

    "INSERT INTO faculty(

    faculty_name,
    faculty_post,
    qualification

    )

    VALUES(

    '$faculty_name',
    '$faculty_post',
    '$qualification'

    )");

}

/* FETCH FACULTY */

$faculty = mysqli_query($conn,

"SELECT * FROM faculty ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Faculty</title>

<link rel="stylesheet"
href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

<?php include 'sidebar.php'; ?>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="topbar">

<h2>Faculty Management</h2>

</div>

<!-- ADD FACULTY FORM -->

<div class="faculty-form-container">

<form method="POST"
class="faculty-form">

<h2>Add Faculty</h2>

<input type="text"
name="faculty_name"
placeholder="Faculty Name"
required>

<input type="text"
name="faculty_post"
placeholder="Faculty Position"
required>

<input type="text"
name="qualification"
placeholder="Qualification"
required>

<button type="submit"
name="add_faculty">

Add Faculty

</button>

</form>

</div>

<!-- FACULTY LIST -->

<div class="faculty-grid">

<?php

if(mysqli_num_rows($faculty) > 0){

while($row = mysqli_fetch_assoc($faculty)){

?>

<!-- CARD -->

<div class="faculty-card">

<h2>

<?php echo $row['faculty_name']; ?>

</h2>

<h3>

<?php echo $row['faculty_post']; ?>

</h3>

<p class="faculty-qualification">

Qualification :

<?php echo $row['qualification']; ?>

</p>

<!-- ACTIONS -->

<div class="faculty-actions">

<a href="delete_faculty.php?id=<?php echo $row['id']; ?>"

class="delete-btn"

onclick="return confirm('Delete Faculty?')">

Delete

</a>

</div>

</div>

<?php

}

}else{

?>

<div class="empty-box">

<h2>No Faculty Added</h2>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>