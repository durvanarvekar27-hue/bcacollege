<?php
session_start();

include 'db.php';

/* CONTACT FORM MESSAGE */

$message = "";

if(isset($_POST['send_message'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $message_text = mysqli_real_escape_string($conn, $_POST['message']);

    $insert = "INSERT INTO contact_messages(name,email,message)
               VALUES('$name','$email','$message_text')";

    if(mysqli_query($conn, $insert)){

        $message = "Message Sent Successfully";

    }else{

        $message = "Something Went Wrong";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Durva Narvekar | Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f5f7fb;
    color:#222;
}

/* NAVBAR */

nav{
    width:100%;
    background:#0d1b2a;
    padding:18px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
}

nav h2{
    color:#fff;
    font-size:28px;
}

nav ul{
    display:flex;
    list-style:none;
    gap:25px;
}

nav ul li a{
    color:#fff;
    text-decoration:none;
    transition:0.3s;
    font-weight:500;
}

nav ul li a:hover{
    color:#00b4d8;
}

/* HERO */

.hero{
    min-height:90vh;

    background:
    linear-gradient(rgba(0,0,0,0.65),
    rgba(0,0,0,0.65)),
    url('images/pflogo.png');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;

    color:#fff;
    padding:20px;
}

.hero-content h1{
    font-size:60px;
    margin-bottom:15px;
}

.hero-content p{
    font-size:20px;
    margin-bottom:30px;
}

.hero-content a{
    display:inline-block;
    padding:14px 35px;
    background:#0077b6;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
    margin:5px;
}

.hero-content a:hover{
    background:#00b4d8;
}

/* ABOUT */

.about{
    padding:80px 10%;
    background:#fff;
}

.section-title{
    text-align:center;
    margin-bottom:50px;
}

.section-title h2{
    font-size:40px;
    color:#0d1b2a;
}

.about-container{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
}

.about img{
    width:100%;
    border-radius:15px;
}

.about-text h3{
    font-size:32px;
    margin-bottom:20px;
    color:#0077b6;
}

.about-text p{
    line-height:1.9;
    color:#555;
}

/* SKILLS */

.skills{
    padding:80px 10%;
    background:#f1f5f9;
}

.skills-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.skill-box{
    background:#fff;
    padding:35px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.skill-box:hover{
    transform:translateY(-10px);
}

.skill-box h3{
    color:#0077b6;
    margin-bottom:10px;
}

/* PROJECTS */

.projects{
    padding:80px 10%;
    background:#fff;
}

.project-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}

.project-card{
    background:#f8fafc;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.project-card:hover{
    transform:scale(1.03);
}

.project-card img{
    width:100%;
    height:210px;
    object-fit:cover;
}

.project-info{
    padding:25px;
}

.project-info h3{
    margin-bottom:10px;
    color:#0d1b2a;
}

.project-info p{
    color:#555;
    line-height:1.7;
}

/* CONTACT */

.contact{
    padding:80px 10%;
    background:#f1f5f9;
}

.contact-container{
    max-width:700px;
    margin:auto;
}

.contact form{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.contact input,
.contact textarea{
    padding:15px;
    border:none;
    border-radius:10px;
    outline:none;
    font-size:16px;
}

.contact button{
    padding:15px;
    border:none;
    background:#0077b6;
    color:#fff;
    font-size:18px;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

.contact button:hover{
    background:#00b4d8;
}

.success-message{
    background:#d4edda;
    color:#155724;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}

/* FOOTER */

footer{
    background:#0d1b2a;
    color:#fff;
    text-align:center;
    padding:25px;
}

/* RESPONSIVE */

@media(max-width:900px){

.about-container{
    grid-template-columns:1fr;
}

.hero-content h1{
    font-size:40px;
}

nav{
    flex-direction:column;
    gap:15px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav>

<h2>Portfolio</h2>

<ul>

<li><a href="#home">Home</a></li>

<li><a href="#about">About</a></li>

<li><a href="#skills">Skills</a></li>

<li><a href="#projects">Projects</a></li>

<li><a href="#contact">Contact</a></li>

</ul>

</nav>

<!-- HERO -->

<section class="hero" id="home">

<div class="hero-content">

<h1>Hi, I'm Durva Narvekar</h1>

<p>
Web Developer | Designer | Computer Science Student
</p>

<a href="https://narvekarmasala.infinityfreeapp.com/">
View Projects
</a>

<br><br>

<a href="index.php"
style="background:#ffffff; color:#0d1b2a;">

Back To Website

</a>

</div>

</section>

<!-- ABOUT -->

<section class="about" id="about">

<div class="section-title">

<h2>About Me</h2>

</div>

<div class="about-container">

<img src="images/WhatsApp Image 2026-05-20 at 10.55.25 AM.jpeg"
alt="Profile">

<div class="about-text">

<h3>Professional Web Developer</h3>

<p>

I am a passionate Computer Science student and web developer with strong knowledge of HTML, CSS, JavaScript, PHP, and MySQL.

<br><br>

I enjoy creating modern, responsive, and professional websites with attractive user interfaces and smooth user experiences.

<br><br>

I have worked on multiple projects including e-commerce websites, college websites, and management systems.

</p>

</div>

</div>

</section>

<!-- SKILLS -->

<section class="skills" id="skills">

<div class="section-title">

<h2>My Skills</h2>

</div>

<div class="skills-container">

<div class="skill-box">

<h3>HTML5</h3>

<p>
Professional webpage structure and semantic design.
</p>

</div>

<div class="skill-box">

<h3>CSS3</h3>

<p>
Responsive layouts, animations, and modern UI design.
</p>

</div>

<div class="skill-box">

<h3>JavaScript</h3>

<p>
Interactive website functionality and dynamic effects.
</p>

</div>

<div class="skill-box">

<h3>PHP & MySQL</h3>

<p>
Backend development and database management.
</p>

</div>

</div>

</section>

<!-- PROJECTS -->

<section class="projects" id="projects">

<div class="section-title">

<h2>My Projects</h2>

</div>

<div class="project-container">

<div class="project-card">

<img src="images/logo 2.png" alt="Project">

<div class="project-info">

<h3>Narvekar Masala Website</h3>

<p>
Professional e-commerce website for online spice selling with cart, wishlist, and order management system.
</p>

</div>

</div>

<div class="project-card">

<img src="images/ccsr-banner.png" alt="Project">

<div class="project-info">

<h3>College Website</h3>

<p>
Responsive and modern college management website with courses, admission, faculty, and gallery sections.
</p>

</div>

</div>

</div>

</section>

<!-- CONTACT -->

<section class="contact" id="contact">

<div class="section-title">

<h2>Contact Me</h2>

</div>

<div class="contact-container">

<?php
if($message != ""){
    echo "<div class='success-message'>$message</div>";
}
?>

<form method="POST">

<input type="text"
name="name"
placeholder="Enter Your Name"
required>

<input type="email"
name="email"
placeholder="Enter Your Email"
required>

<textarea rows="6"
name="message"
placeholder="Enter Your Message"
required></textarea>

<button type="submit"
name="send_message">

Send Message

</button>

</form>

</div>

</section>

<!-- FOOTER -->

<footer>

<p>
© 2026 Durva Narvekar | All Rights Reserved
</p>

</footer>

</body>

</html>