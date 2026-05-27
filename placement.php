<?php
include 'db.php';

// Fetch all placements
$query = "SELECT * FROM placements ORDER BY year DESC, student_name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>
        Student Placements | College Portal
    </title>

    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<header>

<div class="navbar">

    <div class="logo">

        <img src="images/download.png"
        alt="CCSR Logo">

        <img src="images/download 3.png"
        alt="CCSR Logo">

        <div class="logo-text">

            <h2>
                College Of Computer Studies & Research
            </h2>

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
            <li><a href="placement.php"class="active">Placements</a></li>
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

<!-- =========================
     PLACEMENT HEADER
========================= -->

<section class="placement-header">

    <h1>
        Student Placements
    </h1>

    <p>
        Proudly celebrating our students'
        professional success.
    </p>

</section>

<!-- =========================
     PLACEMENT CARDS
========================= -->

<div class="grid-container">

<?php

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        $name = htmlspecialchars(
            $row['student_name']
        );

        // Generate Initials
        $words = explode(" ", $name);

        $initials = strtoupper(
            substr($words[0],0,1) .
            (isset($words[1])
            ? substr($words[1],0,1)
            : '')
        );
?>

    <!-- CARD -->

    <div class="placement-card">

        <!-- Initial Circle -->

        <div class="student-icon">

            <?php echo $initials; ?>

        </div>

        <!-- Student Name -->

        <h2 class="student-name">

            <?php echo $name; ?>

        </h2>

        <!-- Company Badge -->

        <div class="company-badge">

            <?php
            echo htmlspecialchars(
                $row['company']
            );
            ?>

        </div>

        <!-- Placement Year -->

        <div class="info-row">

            <span class="label">

                Placement Year

            </span>

            <span class="value">

                <?php
                echo htmlspecialchars(
                    $row['year']
                );
                ?>

            </span>

        </div>

    </div>

<?php

    }

}else{

    echo "

    <div class='no-data'>

        No placement records found.

    </div>

    ";

}

?>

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

</body>
</html>