<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];

$select = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

$row = mysqli_fetch_assoc($select);

if(isset($_POST['update_student'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $qualification = $_POST['qualification'];

    mysqli_query($conn,"UPDATE students SET

    fullname='$fullname',
    email='$email',
    phone='$phone',
    qualification='$qualification'

    WHERE id='$id'
    ");

    header("Location: manage_student.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

<link rel="stylesheet" href="admin.css">

</head>


<body class="edit-page">
    

<div class="edit-container">

    <h1>Edit Student</h1>

    <form method="POST" class="edit-form">

        <div class="form-group">
            <label>Full Name</label>

            <input type="text"
            name="fullname"
            value="<?php echo $row['fullname']; ?>"
            required>
        </div>

        <div class="form-group">
            <label>Email</label>

            <input type="email"
            name="email"
            value="<?php echo $row['email']; ?>"
            required>
        </div>

        <div class="form-group">
            <label>Phone</label>

            <input type="text"
            name="phone"
            value="<?php echo $row['phone']; ?>"
            required>
        </div>

        <div class="form-group">
            <label>Qualification</label>

            <input type="text"
            name="qualification"
            value="<?php echo $row['qualification']; ?>"
            required>
        </div>

        <div class="form-buttons">

            <button type="submit"
            name="update_student"
            class="update-btn">
                Update Student
            </button>

            <a href="manage_student.php"
            class="cancel-btn">
                Cancel
            </a>

        </div>

    </form>

</div>

</body>
</html>