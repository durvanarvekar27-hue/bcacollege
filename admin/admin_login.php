<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $select = "SELECT * FROM admin 
    WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn,$select);

    if(mysqli_num_rows($result) > 0){

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: dashboard.php");
        exit();

    }else{
        $message = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>CCSR Admin Login</title>

<link rel="stylesheet" href="admin.css">

</head>

<body class="login-page">
    

<div class="login-container">

    <!-- LEFT -->

    <div class="login-left">

        <h1>CCSR Admin Panel</h1>

        <p>
            Welcome to College of Computer Studies & Research 
            Administration Dashboard.
        </p>

        <p style="margin-top:20px;">
            Manage students, notices, faculty, placements and website content easily.
        </p>

    </div>

    <!-- RIGHT -->

    <div class="login-right">

        <h2>Admin Login</h2>

        <p class="error-message">
            <?php echo $message; ?>
        </p>

        <form method="POST" class="login-form">

            <div class="input-box">
                <input type="email" 
                name="email" 
                placeholder="Enter Email"
                required>
            </div>

            <div class="input-box">
                <input type="password" 
                name="password" 
                placeholder="Enter Password"
                required>
            </div>

            <button type="submit" 
            name="login" 
            class="login-btn">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>