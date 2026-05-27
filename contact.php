<?php
include 'db.php';

/* CONTACT FORM SUBMIT */

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages
    (name, email, phone, subject, message)
    
    VALUES
    
    ('$name', '$email', '$phone', '$subject', '$message')";

    $result = mysqli_query($conn, $sql);

    if($result){
        echo "<script>alert('Message Sent Successfully');</script>";
    }
    else{
        echo "<script>alert('Failed To Send Message');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Contact Us | College of Computer Studies & Research Sawantwadi
</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

</head>

<body>

<!-- HEADER -->

<header>

<div class="navbar">

<!-- LOGO -->

<div class="logo">

<img src="images/download.png" alt="CCSR Logo">

<img src="images/download 3.png" alt="CCSR Logo">

<div class="logo-text">

<h2>College Of Computer Studies & Research</h2>

<span>Sawantwadi</span>

</div>

</div>

<!-- NAVIGATION -->

<nav>

<ul>

<li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="course.php">Course</a></li>
<li><a href="admission.php">Admission</a></li>
<li><a href="notice.php">Notice</a></li>
<li><a href="faculty.php">Faculty</a></li>
<li><a href="portfolio.php">Portfolio</a></li>
<li><a href="placement.php">Placements</a></li>
<li><a href="projects.php">Projects</a></li>
<li><a href="contact.php" class="active">Contact</a></li>

<li>
<a href="profile.php" class="nav-icon">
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

<!-- CONTACT BANNER -->

<section class="admission-banner">

<div class="admission-banner-content">

<h1>Contact Us</h1>

<p>
Get In Touch With College of Computer Studies & Research Sawantwadi
</p>

</div>

</section>

<!-- CONTACT SECTION -->

<section class="admission-form-section">

<div class="form-container">

<!-- HEADER -->

<div class="form-header">

<h2>Send Your Message</h2>

<p>
We would love to hear from you.
</p>

</div>

<!-- CONTACT FORM -->

<form class="college-form"
method="POST"
action="">

<!-- NAME -->

<div class="form-group">

<label>Full Name</label>

<input type="text"
name="name"
placeholder="Enter Your Full Name"
required>

</div>

<!-- EMAIL -->

<div class="form-group">

<label>Email Address</label>

<input type="email"
name="email"
placeholder="Enter Your Email"
required>

</div>

<!-- PHONE -->

<div class="form-group">

<label>Phone Number</label>

<input type="tel"
name="phone"
placeholder="Enter Your Phone Number"
required>

</div>

<!-- SUBJECT -->

<div class="form-group">

<label>Subject</label>

<input type="text"
name="subject"
placeholder="Enter Subject"
required>

</div>

<!-- MESSAGE -->

<div class="form-group">

<label>Message</label>

<textarea rows="5"
name="message"
placeholder="Write Your Message"
required></textarea>

</div>

<!-- BUTTON -->

<button type="submit"
name="submit"
class="submit-btn">

Send Message

</button>

</form>

</div>

</section>

<!-- CONTACT INFO -->

<section class="admission-section">

<h2>College Contact Information</h2>

<div class="admission-container">

<!-- CARD 1 -->

<div class="admission-card">

<h3>🏫Address</h3>

<p>
📍College Of Computer Studies & Research,
Sawantwadi, Maharashtra, India
</p>

</div>

<!-- CARD 2 -->

<div class="admission-card">

<h3>📱Phone</h3>

<p>
📞8390821120
</p>

</div>

<!-- CARD 3 -->

<div class="admission-card">

<h3>📩Email</h3>

<p>
wccsrbca@gmail.com
</p>

</div>

</div>

</section>

<!-- FOOTER -->

<footer class="footer">

<div class="footer-container">

<!-- ABOUT -->

<div class="footer-box">

<h2>ABOUT US</h2>

<p>
First Women’s College in Sindhudurg and was
affiliated to Shreemati Nathibai Damodar
Thackersey Women’s University, Mumbai.

This is three years DEGREE i.e. B.C.A.

This degree helps students for career
in IT SECTOR.
</p>

<div class="social-icons">

<a href="#">
<i class="fab fa-facebook-f"></i>
</a>

<a href="#">
<i class="fab fa-instagram"></i>
</a>

<a href="#">
<i class="fab fa-youtube"></i>
</a>

</div>

</div>

<!-- CONTACT -->

<div class="footer-box">

<h2>CONTACT INFO</h2>

<h3>College Office</h3>

<p>+91 8390821120</p>

<h3>Email</h3>

<p>wccsrbca@gmail.com</p>

</div>

</div>

<!-- BOTTOM FOOTER -->

<div class="bottom-footer">

<p>
Copyright © 2026,
College Of Computer Studies and Research Sawantwadi.
All rights reserved.
</p>

<div class="top-btn">

<i class="fas fa-angle-double-up"></i>

</div>

</div>

</footer>

</body>
</html>