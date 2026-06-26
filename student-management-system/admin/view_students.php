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
    <title>View Students</title>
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

        <h2>All Students</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>

            <tbody id="studentTable"></tbody>
        </table>

    </div>

    <script>
        // REST API
        fetch('../api/get_students.php')
            .then(response => response.json())
            .then(data => {

                let html = '';

                data.forEach(student => {
                    html += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${student.name}</td>
                            <td>${student.email}</td>
                            <td>${student.course}</td>
                            <td>${student.phone}</td>
                            <td class="Edit_delete_btn">
                                <a class="edit-btn" href="edit_student.php?id=${student.id}">Edit</a>
                                <a class="delete-btn" href="#" onclick="deleteStudent(${student.id})">Delete</a>
                            </td>
                        </tr>
                    `;
                });

                document.getElementById('studentTable').innerHTML = html;
            });

        // Student delettion
        function deleteStudent(id) {

            if (confirm("Kya aap is student ko delete karna chahte hain?")) {

                fetch('../api/delete_student.php?id=' + id)
                    .then(response => response.json())
                    .then(data => {

                        alert(data.message);


                        location.reload();
                    });
            }
        }
    </script>

    <script src="../js/script.js"></script>
</body>

</html>