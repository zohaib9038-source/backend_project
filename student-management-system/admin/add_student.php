<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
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

        <div class="card">

            <h2>Add Student</h2>

            
            <form id="addForm">

                <input type="text" id="name" placeholder="Student Name" required>

                <input type="email" id="email" placeholder="Student Email" required>

                <input type="text" id="course" placeholder="Course" required>

                <input type="text" id="phone" placeholder="Phone" required>

                <button type="submit">Add Student</button>

            </form>

        </div>

    </div>

    <script>
        
        document.getElementById('addForm').addEventListener('submit', function(e) {

            // to prevent Page reload 
            e.preventDefault();

            
            const formData = new FormData();
            formData.append('name',   document.getElementById('name').value);
            formData.append('email',  document.getElementById('email').value);
            formData.append('course', document.getElementById('course').value);
            formData.append('phone',  document.getElementById('phone').value);

            // REST API 
            fetch('../api/add_student.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {

                alert(data.message);

             
                if (data.status === 'success') {
                    window.location.href = 'view_students.php';
                }
            });
        });
    </script>

    <script src="../js/script.js"></script>
</body>

</html>
