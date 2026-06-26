<?php

session_set_cookie_params(0);
session_start();

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}
$_SESSION['last_activity'] = time();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
}

/* TOTAL STUDENTS */

$student_query = "SELECT * FROM students";
$student_result = mysqli_query($conn, $student_query);
$total_students = mysqli_num_rows($student_result);

/* TOTAL COURSES */

$course_query = "SELECT DISTINCT course FROM students";
$course_result = mysqli_query($conn, $course_query);
$total_courses = mysqli_num_rows($course_result);

/* TOTAL ADMINS */

$admin_query = "SELECT * FROM admin";
$admin_result = mysqli_query($conn, $admin_query);
$total_admins = mysqli_num_rows($admin_result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <button id="menu-btn">☰</button>

    <div class="sidebar" id="sidebar">
        <button id="close-btn">✖</button>

        <h2>Admin Panel</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="add_student.php">Add Student</a>
        <a href="view_students.php">View Students</a>
        <a href="search_student.php">Search Student</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">

        <h1 class="title">
            Welcome Admin
        </h1>

        <div class="dashboard-cards">

            <!-- TOTAL STUDENTS -->

            <div class="dashboard-card">

                <h3>Total Students</h3>

                <h1>
                    <?php echo $total_students; ?>
                </h1>

            </div>

            <!-- TOTAL COURSES -->

            <div class="dashboard-card">

                <h3>Total Courses</h3>

                <h1>
                    <?php echo $total_courses; ?>
                </h1>

            </div>

            <!-- TOTAL ADMINS -->

            <div class="dashboard-card">

                <h3>Admin Users</h3>

                <h1>
                    <?php echo $total_admins; ?>
                </h1>

            </div>

        </div>

    </div>

    <script src="../js/script.js"></script>
</body>

</html>