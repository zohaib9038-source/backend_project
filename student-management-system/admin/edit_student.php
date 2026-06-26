<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="container show">

        <h2>Edit Student</h2>


        <input type="hidden" id="studentId">

        <form id="editForm">

            <input type="text" id="name" placeholder="Student Name">

            <input type="email" id="email" placeholder="Student Email">

            <input type="text" id="course" placeholder="Course">

            <input type="text" id="phone" placeholder="Phone">

            <button type="submit">Update Student</button>

        </form>

    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const id = urlParams.get('id');


        fetch('../api/get_single_student.php?id=' + id)
            .then(response => response.json())
            .then(student => {

                document.getElementById('studentId').value = student.id;
                document.getElementById('name').value = student.name;
                document.getElementById('email').value = student.email;
                document.getElementById('course').value = student.course;
                document.getElementById('phone').value = student.phone;
            });


        document.getElementById('editForm').addEventListener('submit', function(e) {

            // Page reload rokna
            e.preventDefault();


            const formData = new FormData();
            formData.append('id', document.getElementById('studentId').value);
            formData.append('name', document.getElementById('name').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('course', document.getElementById('course').value);
            formData.append('phone', document.getElementById('phone').value);

            // REST API 
            fetch('../api/update_student.php', {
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