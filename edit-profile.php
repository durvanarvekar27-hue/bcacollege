<?php
session_start();
include 'db.php';

/* LOGIN CHECK */

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['student_id'];

/* FETCH STUDENT DATA */

$select = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $select);
$student = mysqli_fetch_assoc($result);

/* UPDATE PROFILE */

if(isset($_POST['update'])){

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);

    $update = "UPDATE students SET

    fullname='$fullname',
    phone='$phone',
    address='$address',
    birthdate='$birthdate',
    college_name='$college_name',
    qualification='$qualification'

    WHERE id='$id'";

    if(mysqli_query($conn, $update)){

        echo "<script>
        alert('Profile Updated Successfully');
        window.location.href='profile.php';
        </script>";
    
    }else{

        echo "<script>
        alert('Update Failed');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<section class="auth-section">

<div class="auth-container">

<div class="auth-right">

<form method="POST">

<h2>Edit Profile</h2>

<div class="input-box">
<input type="text"
name="fullname"
value="<?php echo $student['fullname']; ?>"
required>
</div>

<div class="input-box">
<input type="text"
name="phone"
value="<?php echo $student['phone']; ?>"
required>
</div>

<div class="input-box">
<textarea
name="address"
required><?php echo $student['address']; ?></textarea>
</div>

<div class="input-box">
<input type="date"
name="birthdate"
value="<?php echo $student['birthdate']; ?>"
required>
</div>

<div class="input-box">

<input type="text"
name="college_name"
value="<?php echo $student['college_name']; ?>"
placeholder="College Name"
required>

</div>

<div class="input-box">

<select name="qualification" required>

<option>
<?php echo $student['qualification']; ?>
</option>

<option>10th Pass</option>
<option>12th Pass</option>
<option>Diploma</option>
<!-- <option>BCA</option>
<option>BSc IT</option>
<option>MCA</option> -->

</select>

</div>

<button type="submit" name="update">
Update Profile
</button>

</form>

</div>

</div>

</section>

</body>
</html>