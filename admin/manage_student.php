<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$students = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Students</title>

<link rel="stylesheet" href="admin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h2>Student Management</h2>
                <p>View all registered students</p>
            </div>

            <div class="admin-profile">
                <i class="fa fa-user-circle"></i>
            </div>

        </div>

        <!-- PAGE HEADER -->

        <div class="page-header">

            <h1>Students List</h1>

            <input type="text"
            id="searchInput"
            placeholder="Search Student..."
            onkeyup="searchTable()">

        </div>

        <!-- TABLE -->

        <div class="table-container">

            <table id="studentTable">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($students)){ ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['fullname']; ?></td>

                        <td><?php echo $row['email']; ?></td>

                        <td><?php echo $row['phone']; ?></td>

                        <td><?php echo $row['qualification']; ?></td>

                        <td>

<div class="action-buttons">

<a href="edit_student.php?id=<?php echo $row['id']; ?>"
class="edit-btn">
    Edit
</a>

<a href="delete_student.php?id=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this student?')">
    Delete
</a>

</div>

</td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- SEARCH SCRIPT -->

<script>

function searchTable(){

    let input = document.getElementById("searchInput");

    let filter = input.value.toLowerCase();

    let table = document.getElementById("studentTable");

    let tr = table.getElementsByTagName("tr");

    for(let i=1; i<tr.length; i++){

        let td = tr[i].getElementsByTagName("td")[1];

        if(td){

            let textValue = td.textContent || td.innerText;

            if(textValue.toLowerCase().indexOf(filter) > -1){

                tr[i].style.display = "";

            }else{

                tr[i].style.display = "none";

            }
        }
    }
}

</script>

</body>
</html>