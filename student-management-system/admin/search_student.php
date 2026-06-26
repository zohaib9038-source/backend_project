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
    <title>Search Student</title>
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

    <div class="container show">

        <h2>Search Student</h2>

        <form id="searchForm">

            <input type="text" id="searchInput" placeholder="Enter Name">

            <button type="submit">Search</button>

        </form>


        <div id="searchResults"></div>

    </div>

    <script>
        document.getElementById('searchForm').addEventListener('submit', function(e) {


            e.preventDefault();

            const name = document.getElementById('searchInput').value;

            // REST API 
            fetch('../api/search_student.php?search=' + name)
                .then(response => response.json())
                .then(data => {

                    let html = '';

                    if (data.length === 0) {
                        html = '<p>No student found</p>';
                    } else {
                        data.forEach(student => {
                            html += `<p>${student.name} - ${student.email}</p>`;
                        });
                    }

                    document.getElementById('searchResults').innerHTML = html;
                });
        });
    </script>

    <script src="../js/script.js"></script>
</body>

</html>