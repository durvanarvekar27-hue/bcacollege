<?php

include 'admin/db.php';

/* FETCH NOTICES */

$notices = mysqli_query($conn,

"SELECT * FROM notices ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>College Notices</title>

<!-- MAIN CSS -->

<link rel="stylesheet" href="style.css">

<!-- FONT AWESOME -->
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="notice-page">

<!-- HEADER -->

<!-- HEADER -->

<header>

<div class="navbar">

    <!-- LOGO -->

    <div class="logo">

        <img src="images/download.png" alt="College Logo">

        <img src="images/download 3.png" alt="College Logo">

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
            <li><a href="notice.php" class="active">Notice</a></li>
            <li><a href="faculty.php">Faculty</a></li>
            <li><a href="portfolio.php">Portfolio</a></li>
            <li><a href="placement.php">Placements</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php">Contact</a></li>

            <!-- PROFILE -->

            <li>

                <a href="profile.php" class="nav-icon">

                    <i class="fas fa-user"></i>

                </a>

            </li>

            <!-- REGISTER -->

            <li>

                <a href="register.php"
                class="nav-icon register-icon">

                    <i class="fas fa-user-plus"></i>

                </a>

            </li>

        </ul>

    </nav>

</div>

</header>

<!-- NOTICE HEADER -->

<section class="notice-header">

<div class="notice-bell">

<i class="fa-solid fa-bell"></i>

</div>

<h1>College Notices</h1>

<p>
Latest announcements, updates and activities
</p>

</section>

<!-- NOTICE SECTION -->

<div class="notice-section">



<?php

if(mysqli_num_rows($notices) > 0){

while($row = mysqli_fetch_assoc($notices)){

?>

<!-- NOTICE CARD -->

<div class="notice-card">

<div class="notice-top">

<h2>

<i class="fa-solid fa-bullhorn"></i>

<?php echo $row['title']; ?>

</h2>

<span class="notice-date">

<?php

echo date("d M Y",

strtotime($row['notice_date']));

?>

</span>

</div>

<div class="notice-description">

<?php echo $row['description']; ?>

</div>

</div>

<?php

}

}else{

?>

<!-- EMPTY NOTICE -->

<div class="empty-notice">

<i class="fa-solid fa-bell-slash"></i>

<h2>No Notices Available</h2>

<p>Please check again later.</p>

</div>

<?php } ?>

</div>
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