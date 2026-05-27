<?php
include 'db.php';

/* FETCH PLACEMENTS */
$placements = mysqli_query($conn, "SELECT * FROM placements ORDER BY year DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us | College of Computer Studies & Research Sawantwadi</title>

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
<li><a href="about.php" class="active">About</a></li>
<li><a href="course.php">Course</a></li>
<li><a href="admission.php">Admission</a></li>
<li><a href="notice.php">Notice</a></li>
<li><a href="faculty.php">Faculty</a></li>
<li><a href="portfolio.php">Portfolio</a></li>
<li><a href="placement.php">Placements</a></li>
<li><a href="projects.php">Projects</a></li>
<li><a href="contact.php">Contact</a></li>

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

<!-- ABOUT BANNER -->

<section class="about-banner">

<div class="about-banner-content">

<h1>About Our College</h1>

<p>
Learn more about College of Computer Studies & Research Sawantwadi
</p>

</div>

</section>

<!-- ABOUT SECTION -->

<section class="about-page">

<!-- IMAGE -->

<div class="about-page-image">

<img src="images/ChatGPT Image May 20, 2026, 04_01_27 PM.png"
alt="College Image">

</div>

<!-- TEXT -->

<div class="about-page-text">

<h2>Welcome to CCSR Sawantwadi</h2>

<p>
Centre for Education, Technology and Health (CETH)
governs College of Computer Studies and Research (CCSR)
Sawantwadi.

It was established in 2006 to impart quality technical
education at affordable cost and contribute to the
industrial growth of our nation.

The institution is approved by Higher and Technical
Education Department of Maharashtra State Government
(HTE, Govt. Of Maharashtra), Mumbai.

College Of Computer Studies And Research is recognized
by Government of Maharashtra and affiliated to
SNDT Women’s University, Mumbai.

The new approval process of AICTE is in progress.
</p>

<br>

<p>
Situated on the coast of western Maharashtra,
CETH-CCSR is one of the reputed computer college
institutes in the region and state.

The institute is known for its quality technical
education and has a distinct identity in the
SNDT Women’s University for its consistently
outstanding results.
</p>

<br>

<p>
The institute provides various incentives in the form
of scholarships and prizes, and co-curricular and
extracurricular platforms to foster leadership,
team skills, creativity and entrepreneurial values
among students.
</p>

</div>

</section>

<!-- VISION & MISSION -->

<section class="vision-mission">

<!-- VISION -->

<div class="vm-card">

<h2>Our Vision</h2>

<p>
To become a center of excellence in computer
education and research by providing high-quality
learning opportunities and innovative technological
solutions.
</p>

</div>

<!-- MISSION -->

<div class="vm-card">

<h2>Our Mission</h2>

<p>
To empower students with knowledge, practical skills,
discipline, and values required for professional and
personal success in the IT industry.
</p>


</div>
</section>

<!-- FACILITIES -->

<!-- <section class="facilities">

<h2>College Facilities</h2>

<div class="facility-container">



<div class="facility-card">

<h3>Modern Computer Labs</h3>

<p>
Advanced computer laboratories with latest software
and internet facilities.
</p>

</div>



<div class="facility-card">

<h3>Experienced Faculty</h3>

<p>
Highly qualified and supportive teaching staff
for student guidance.
</p>

</div>



<div class="facility-card">

<h3>Library</h3>

<p>
Well-equipped library with books, journals,
and digital learning resources.
</p>

</div>



<div class="facility-card">

<h3>Placement Support</h3>

<p>
Career guidance and placement assistance
for final year students.
</p>

</div>

</div>

</section> -->

<!-- FOOTER -->

<footer class="footer">

<div class="footer-container">

<!-- ABOUT -->

<div class="footer-box">

<h2>ABOUT US</h2>

<p>
First Women’s College in Sindhudurg and affiliated
to Shreemati Nathibai Damodar Thackersey Women’s
University, Mumbai.

This is a three years DEGREE i.e. B.C.A.

This degree helps students for careers in the
IT sector.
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
All Rights Reserved.
</p>

<div class="top-btn">

<i class="fas fa-angle-double-up"></i>

</div>

</div>

</footer>

</body>
</html>