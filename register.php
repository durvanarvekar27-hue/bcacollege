<?php
session_start();

/* DATABASE CONNECTION */

$conn = mysqli_connect("localhost", "root", "", "ccsr_db", 3307);

/* CHECK CONNECTION */

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}

/* REGISTER SYSTEM */

if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    /* CHECK EMAIL */

    $checkEmail = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($conn, $checkEmail);

    if(mysqli_num_rows($result) > 0){

        echo "<script>
        alert('Email already registered');
        window.location.href='register.php';
        </script>";

    }
    else{

        /* INSERT DATA */

        $insert = "INSERT INTO students
        (fullname, email, phone, address, birthdate, college_name, qualification, password)
        
        VALUES
        
        ('$fullname', '$email', '$phone', '$address',
        '$birthdate','$college_name', '$qualification', '$password')";

        if(mysqli_query($conn, $insert)){

            $_SESSION['student_name'] = $fullname;
            $_SESSION['student_email'] = $email;

            echo "<script>
            alert('Registration Successful');
            window.location.href='profile.php';
            </script>";

        }
        else{

            echo "<script>
            alert('Registration Failed');
            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register | CCSR Sawantwadi</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<!-- REGISTER SECTION -->

<section class="auth-section">

<div class="auth-container">

<!-- LEFT SIDE -->

<div class="auth-left">

<h1>Create Account</h1>

<p>
Register yourself to access student portal,
projects, notices and academic resources.
</p>

<img src="images/register.png" alt="Register Image">

</div>

<!-- RIGHT SIDE -->

<div class="auth-right">

<form method="POST">

<h2>Student Register</h2>

<!-- Full Name -->

<div class="input-box">

<i class="fas fa-user"></i>

<input type="text"
name="fullname"
placeholder="Full Name"
required>

</div>

<!-- Email -->

<div class="input-box">

<i class="fas fa-envelope"></i>

<input type="email"
name="email"
placeholder="Email Address"
required>

</div>

<!-- Phone -->

<div class="input-box">

<i class="fas fa-phone"></i>

<input type="tel"
name="phone"
placeholder="Phone Number"
required>

</div>

<!-- Address -->

<div class="input-box">

<i class="fas fa-location-dot"></i>

<textarea
name="address"
placeholder="Address"
required></textarea>

</div>

<!-- Birthdate -->

<div class="input-box">

<i class="fas fa-calendar"></i>

<input type="date"
name="birthdate"
required>

</div>
<!-- college name -->
<div class="input-box">

<i class="fas fa-building"></i>

<input type="text"
name="college_name"
placeholder="College Name"
required>

</div>

<!-- Qualification -->

<div class="input-box">

<i class="fas fa-graduation-cap"></i>

<select name="qualification" required>

<option value="">
Select Qualification
</option>

<option>10th Pass</option>
<option>12th Pass</option>
<option>Diploma</option>
<!-- <option>BSc IT</option> -->
</select>

</div>

<!-- Password -->

<div class="input-box password-box">

<i class="fas fa-lock"></i>

<input type="password"
name="password"
id="password"
placeholder="Password"
required>

<span class="toggle-password"
onclick="togglePassword()">

<i class="fas fa-eye"
id="eyeIcon"></i>

</span>

</div>

<!-- BUTTON -->

<button type="submit" name="register">
Register Now
</button>

<!-- LOGIN LINK -->

<div class="switch-page">

Already have an account?

<a href="login.php">
Login
</a>

</div>

</form>

</div>

</div>

</section>

<!-- JAVASCRIPT -->

<script>

/* SHOW PASSWORD */

function togglePassword(){

let password =
document.getElementById("password");

let eyeIcon =
document.getElementById("eyeIcon");

if(password.type === "password"){

password.type = "text";

eyeIcon.classList.remove("fa-eye");
eyeIcon.classList.add("fa-eye-slash");

}
else{

password.type = "password";

eyeIcon.classList.remove("fa-eye-slash");
eyeIcon.classList.add("fa-eye");

}

}

</script>

</body>
</html>