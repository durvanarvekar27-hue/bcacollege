<?php
session_start();
include 'db.php';

/* MESSAGE VARIABLE */

$message = "";

/* LOGIN SYSTEM */

if(isset($_POST['login'])){

    // GET FORM DATA

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // CHECK EMAIL

    $select = "SELECT * FROM students WHERE email='$email'";

    $result = mysqli_query($conn, $select);

    // IF EMAIL EXISTS

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        // CHECK PASSWORD

        if($row['password'] == $password){

            // SESSION VARIABLES

            $_SESSION['student_id'] = $row['id'];

            $_SESSION['student_name'] = $row['fullname'];

            $_SESSION['student_email'] = $row['email'];

            // REDIRECT

            header("Location: profile.php");
            exit();

        }
        else{

            $message = "Incorrect Password";

        }

    }
    else{

        $message = "Email Not Found";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | CCSR Sawantwadi</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

</head>

<body>

<!-- LOGIN SECTION -->

<section class="auth-section">

<div class="auth-container">

<!-- LEFT SIDE -->

<div class="auth-left">

<h1>Welcome Back</h1>

<p>
Login to access student portal,
projects, notices and academic resources.
</p>

<img src="images/login.jpeg" alt="Login Image">

</div>

<!-- RIGHT SIDE -->

<div class="auth-right">

<form method="POST">

<h2>Student Login</h2>

<!-- MESSAGE -->

<?php
if($message != ""){
    echo "<p class='error-message'>$message</p>";
}
?>

<!-- EMAIL -->

<div class="input-box">

<i class="fas fa-envelope"></i>

<input type="email"
name="email"
placeholder="Enter Email"
required>

</div>

<!-- PASSWORD -->

<div class="input-box password-box">

<i class="fas fa-lock"></i>

<input type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<span class="toggle-password"
onclick="togglePassword()">

<i class="fas fa-eye"
id="eyeIcon"></i>

</span>

</div>

<!-- REMEMBER -->

<div class="remember-box">

<label>

<input type="checkbox">

Remember Me

</label>

<a href="#">
Forgot Password?
</a>

</div>

<!-- BUTTON -->

<button type="submit" name="login">

Login

</button>

<!-- REGISTER -->

<p class="switch-page">

Don't have an account?

<a href="register.php">
Register
</a>

</p>

</form>

</div>

</div>

</section>

<!-- JAVASCRIPT -->

<script>

/* SHOW / HIDE PASSWORD */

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