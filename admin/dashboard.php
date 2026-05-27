<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

/* TOTAL STUDENTS */

$student_query = mysqli_query($conn,
"SELECT * FROM students");

$total_students = mysqli_num_rows($student_query);

/* TOTAL NOTICES */

$notice_query = mysqli_query($conn,
"SELECT * FROM notices");

$total_notices = mysqli_num_rows($notice_query);

/* TOTAL PLACEMENTS */

$placement_query = mysqli_query($conn,
"SELECT * FROM placements");

$total_placements = mysqli_num_rows($placement_query);

/* TOTAL MESSAGES */

$message_query = mysqli_query($conn,
"SELECT * FROM contact_messages");

$total_messages = mysqli_num_rows($message_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CCSR Admin Dashboard</title>

    <link rel="stylesheet" href="admin.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h2>Welcome Back 👋</h2>
                <p><?php echo $_SESSION['admin_name']; ?></p>
            </div>

            <div class="admin-profile">
                <i class="fa fa-user-circle"></i>
            </div>

        </div>

        <!-- HERO SECTION -->

        <div class="hero-section">

            <div>
                <h1>College Admin Dashboard</h1>
                <p>Manage students, notices, faculty and placements easily.</p>
            </div>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card card1">
                <i class="fa fa-users"></i>

                <div>
                    <h3>Total Students</h3>
                    <p><?php echo $total_students; ?></p>
                </div>
            </div>

            <div class="card card2">
                <i class="fa fa-bullhorn"></i>

                <div>
                    <h3>Notices</h3>
                    <p><?php echo $total_notices; ?></p>
                </div>
            </div>

            <div class="card card3">
                <i class="fa fa-briefcase"></i>

                <div>
                    <h3>Placements</h3>
                    <p><?php echo $total_placements; ?></p>
                </div>
            </div>

            <!-- <div class="card card4">
                <i class="fa fa-envelope"></i>

                <div>
                    <h3>Messages</h3>
                    <p><?php echo $total_messages; ?></p>
                </div>
            </div> -->

        </div>

        <!-- QUICK ACTIONS -->

        <div class="section">

            <h2>Quick Actions</h2>

            <div class="quick-actions">

                <a href="manage_notice.php">Add Notice</a>

                <a href="manage_faculty.php">Add Faculty</a>

                <a href="manage_placement.php">Add placements</a>

                <a href="https://docs.google.com/forms/d/1mCPHY5r_klrH8nRTcXC4n-fS-JVH_AertsGJLIHFzZ8/edit#responses">View Admissions</a>

            </div>

        </div>

        <!-- RECENT ACTIVITIES -->

        <div class="section">

            <h2>Recent Activities</h2>

            <div class="activity-box">
                <p>✔ New student registered</p>
                <p>✔ Placement updated</p>
                <p>✔ Notice added</p>
                <p>✔ New contact message received</p>
            </div>

        </div>

    </div>

</div>

</body>
</html>