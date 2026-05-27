<?php

session_start();

include 'db.php';

/* CHECK LOGIN */

if(!isset($_SESSION['student_id'])){

    header("Location: login.php");
    exit();

}

/* FETCH STUDENT DATA */

$user_id = $_SESSION['student_id'];

$select = "SELECT * FROM students WHERE id='$user_id'";

$result = mysqli_query($conn, $select);

$user = mysqli_fetch_assoc($result);

/* CHANGE PASSWORD */

$password_message = "";

if(isset($_POST['change_password'])){

    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);

    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);

    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    /* CHECK CURRENT PASSWORD */

    if($current_password != $user['password']){

        $password_message = "Current Password is Incorrect";

    }
    elseif($new_password != $confirm_password){

        $password_message = "New Password and Confirm Password do not match";

    }
    else{

        $update = "UPDATE students 
                   SET password='$new_password' 
                   WHERE id='$user_id'";

        if(mysqli_query($conn, $update)){

            $password_message = "Password Updated Successfully";

            /* REFRESH USER DATA */

            $result = mysqli_query($conn, $select);

            $user = mysqli_fetch_assoc($result);

        }else{

            $password_message = "Something Went Wrong";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Profile | CCSR Sawantwadi</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>
    <header>

<div class="navbar">

<div class="logo">

<img src="images/download.png" alt="CCSR Logo">

<img src="images/download 3.png" alt="CCSR Logo">

<div class="logo-text">

<h2>College Of Computer Studies & Research</h2>

<span>Sawantwadi</span>

</div>

</div>

<nav>

<ul>

<li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="course.php">Course</a></li>
<li><a href="admission.php">Admission</a></li>
<li><a href="notice.php">Notice</a></li>
<li><a href="faculty.php">Faculty</a></li>
<li><a href="portfolio.php">Portfolio</a></li>
<li><a href="projects.php">Projects</a></li>
<li><a href="contact.php">Contact</a></li>

<li>
<a href="profile.php" class="nav-icon" class="active">
<i class="fas fa-user"></i>
</a>
</li>

<li>
<a href="register.php" class="nav-icon register-icon">
<i class="fas fa-user-plus"></i>
</a>
</li>

</ul>

</nav>

</div>

</header>
<section class="profile-banner">

<div class="about-banner-content">

<h1>Student Profile</h1>

<p>
Generated profiles can be get viewed here 
</p>

</div>

</section>

<!-- PROFILE SECTION -->

<section class="student-profile-section">

<div class="profile-container">

    <!-- LEFT SIDE -->

    <div class="profile-left">

        <!-- <img src="images/student.jpg" alt="Student"> -->

        <h2>
            <?php echo $user['fullname']; ?>
        </h2>

        <h4>
            <?php echo $user['qualification']; ?>
        </h4>

        <!-- <div class="profile-social">

            <a href="#">
                <i class="fab fa-github"></i>
            </a>

            <a href="#">
                <i class="fab fa-linkedin-in"></i>
            </a>

            <a href="#">
                <i class="fab fa-instagram"></i>
            </a>

        </div> -->

        <a href="edit-profile.php" class="update-profile-btn">
            <i class="fas fa-user-pen"></i>
            Update Profile
        </a>
        <a href="logout.php" class="logout-btn">
            Logout
        </a>
    </div>

    <!-- RIGHT SIDE -->

    <div class="profile-right">

        <!-- ABOUT -->

        <div class="profile-card">

            <h3>About Student</h3>

            <p>
                Welcome to your student profile dashboard.
                Here you can manage your profile information,
                academic details and account settings.
            </p>

        </div>

        <!-- ACADEMIC DETAILS -->

        <div class="profile-card">

            <h3>Academic Details</h3>

            <ul>

                <li>
                    <strong>Course :</strong>
                    <?php echo $user['qualification']; ?>
                </li>

                <li>
                    <strong>College Name :</strong>
                    <?php echo $user['college_name']; ?>
                </li>

                <li>
                    <strong>Email :</strong>
                    <?php echo $user['email']; ?>
                </li>

                <li>
                    <strong>Phone :</strong>
                    <?php echo $user['phone']; ?>
                </li>

                <li>
                    <strong>Address :</strong>
                    <?php echo $user['address']; ?>
                </li>

                <li>
                    <strong>Birthdate :</strong>
                    <?php echo $user['birthdate']; ?>
                </li>

            </ul>

        </div>

        <!-- CHANGE PASSWORD -->

        <div class="profile-card">

            <h3>Change Password</h3>

            <?php

            if($password_message != ""){

                echo "<p style='color:green; margin-bottom:15px;'>$password_message</p>";

            }

            ?>

            <form class="change-password-form" method="POST">

                <!-- CURRENT PASSWORD -->

                <div class="input-box">

                    <i class="fas fa-lock"></i>

                    <input type="password"
                    name="current_password"
                    placeholder="Current Password"
                    required>

                </div>

                <!-- NEW PASSWORD -->

                <div class="input-box password-box">

                    <i class="fas fa-key"></i>

                    <input type="password"
                    name="new_password"
                    placeholder="New Password"
                    id="newPassword"
                    required>

                    <span class="toggle-password"
                    onclick="togglePassword('newPassword','eye1')">

                        <i class="fas fa-eye" id="eye1"></i>

                    </span>

                </div>

                <!-- CONFIRM PASSWORD -->

                <div class="input-box password-box">

                    <i class="fas fa-lock"></i>

                    <input type="password"
                    name="confirm_password"
                    placeholder="Confirm Password"
                    id="confirmPassword"
                    required>

                    <span class="toggle-password"
                    onclick="togglePassword('confirmPassword','eye2')">

                        <i class="fas fa-eye" id="eye2"></i>

                    </span>

                </div>

                <button type="submit"
                name="change_password"
                class="change-btn">

                    Update Password

                </button>

            </form>

        </div>

    </div>

</div>

</section>

<!-- JS -->

<script>

function togglePassword(inputId, iconId){

let password = document.getElementById(inputId);

let eyeIcon = document.getElementById(iconId);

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

<footer class="footer">

<div class="footer-container">

    <!-- About -->

    <div class="footer-box">
        <h2>ABOUT US</h2>

        <p>
            First Women’s College in Sindhudurg and was affiliated to
            Shreemati Nathibai Damodar Thackersey Women’s University,
            Mumbai. This is three years DEGREE i.e. B.C.A.
            This degree helps students for career in IT SECTOR.
        </p>

        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- Contact -->

    <div class="footer-box">
        <h2>CONTACT INFO</h2>

        <h3>College Office</h3>
        <p>+91 8390821120</p>

        <h3>Email</h3>
        <p>wccsrbca@gmail.com</p>
    </div>

    <!-- Quick Links

    <div class="footer-box">
        <h2>QUICK LINKS</h2>

        <ul class="quick-links">
            <li><a href="#">UGC</a></li>
            <li><a href="#">SNDT University of Mumbai</a></li>
            <li><a href="#">NAAC</a></li>
        </ul>
    </div> -->

</div>

<!-- Bottom Footer -->

<div class="bottom-footer">

<p>
Copyright © 2026 ,College Of Computer Studies and Research Sawantwadi.
All rights reserved
</p>

<div class="top-btn">
    <i class="fas fa-angle-double-up"></i>
</div>

</div>

</footer>
</body>

</html>