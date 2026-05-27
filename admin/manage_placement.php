<?php
include '../db.php';

/* =========================
   ADD PLACEMENT
========================= */

if(isset($_POST['add'])){

    $name = mysqli_real_escape_string($conn, trim($_POST['student_name']));
    $company = mysqli_real_escape_string($conn, trim($_POST['company']));
    $year = mysqli_real_escape_string($conn, trim($_POST['year']));

    $sql = "INSERT INTO placements(student_name, company, year)
            VALUES('$name','$company','$year')";

    mysqli_query($conn, $sql);

    header("Location: manage_placement.php?success=1");
    exit();
}

/* =========================
   DELETE PLACEMENT
========================= */

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    $delete = "DELETE FROM placements
               WHERE id='$id'
               LIMIT 1";

    mysqli_query($conn, $delete);

    header("Location: manage_placement.php?deleted=1");
    exit();
}

/* =========================
   FETCH DATA
========================= */

$result = mysqli_query($conn,
"SELECT * FROM placements
 ORDER BY year DESC, id DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Manage Placements</title>

<link rel="stylesheet" href="admin.css">

</head>

<body>

<!-- =========================
     ADMIN LAYOUT
========================= -->

<div class="admin-layout">

    <!-- SIDEBAR -->

    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <div class="admin-container">

            <h1>Manage Placements</h1>

            <!-- SUCCESS MESSAGE -->

            <?php if(isset($_GET['success'])){ ?>

                <div class="success-msg">
                    Placement Added Successfully
                </div>

            <?php } ?>

            <!-- DELETE MESSAGE -->

            <?php if(isset($_GET['deleted'])){ ?>

                <div class="delete-msg">
                    Placement Deleted Successfully
                </div>

            <?php } ?>

            <!-- FORM -->

            <form method="POST" class="placement-form">

                <input type="text"
                       name="student_name"
                       placeholder="Student Name"
                       required>

                <input type="text"
                       name="company"
                       placeholder="Company Name"
                       required>

                <input type="text"
                       name="year"
                       placeholder="Year"
                       required>

                <button type="submit" name="add">
                    Add Placement
                </button>

            </form>

            <!-- TABLE -->

            <div class="table-wrapper">

                <table>

                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Company</th>
                        <th>Year</th>
                        <th>Action</th>
                    </tr>

                    <?php
                    if(mysqli_num_rows($result) > 0){

                        while($row = mysqli_fetch_assoc($result)){
                    ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['student_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['company']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['year']); ?>
                        </td>

                        <td>

                            <a class="delete-btn"
                               href="?delete=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete this placement?')">

                               Delete

                            </a>

                        </td>

                    </tr>

                    <?php
                        }

                    } else {
                    ?>

                    <tr>

                        <td colspan="5">
                            No Placement Records Found
                        </td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>