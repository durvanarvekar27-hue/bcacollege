<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

/* INSERT NOTICE */

if(isset($_POST['add_notice'])){

    $title = $_POST['title'];

    $description = $_POST['description'];

    $date = $_POST['notice_date'];

    mysqli_query($conn,

    "INSERT INTO notices(title,description,notice_date)

    VALUES('$title','$description','$date')");

}

/* FETCH NOTICES */

$notices = mysqli_query($conn,

"SELECT * FROM notices ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Notices</title>

<link rel="stylesheet" href="admin.css">

</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->

 <?php include 'sidebar.php'; ?>

<!-- MAIN CONTENT -->

<div class="main-content">

<div class="topbar">

<h2>Notice Management</h2>

</div>

<!-- FORM -->

<div class="notice-form-container">

<form method="POST" class="notice-form">

<h2>Add New Notice</h2>

<input type="text"
name="title"
placeholder="Enter Notice Title"
required>

<textarea
name="description"
placeholder="Enter Notice Description"
required></textarea>

<input type="date"
name="notice_date"
required>

<button type="submit"
name="add_notice">
Add Notice
</button>

</form>

</div>

<!-- NOTICE LIST -->

<div class="notice-list">

<h2>All Notices</h2>

<?php while($row = mysqli_fetch_assoc($notices)){ ?>

<div class="admin-notice-card">

    <h3>

        <?php echo $row['title']; ?>

    </h3>

    <p>

        <?php echo $row['description']; ?>

    </p>

    <span>

        <?php echo $row['notice_date']; ?>

    </span>

    <!-- ACTION BUTTON -->

    <div class="notice-actions">

        <a href="delete_notice.php?id=<?php echo $row['id']; ?>"
        class="delete-notice-btn"

        onclick="return confirm('Are you sure you want to delete this notice?')">

            Cancel Notice

        </a>

    </div>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>