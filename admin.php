<?php
session_start();

// Only admin can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once "db.php";

// Fetch students
$students = $conn->query("SELECT id, name, email, student_id, department FROM users WHERE role='student'");

// Fetch courses
$courses = $conn->query("SELECT * FROM courses");

// Fetch enrollments
$enrollments = $conn->query("
    SELECT e.id, u.name AS student, c.title AS course, e.status 
    FROM enrollments e
    JOIN users u ON e.user_id = u.id
    JOIN courses c ON e.course_id = c.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - UOBSkill</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2563eb;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .btn-logout {
            background: #ef4444;
            color: white;
            font-weight: 500;
            padding: .6rem 1.4rem;
            border-radius: 8px;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 2rem auto;
        }

        h2 {
            margin-top: 2rem;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: .8rem;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            font-weight: 600;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <i class="fas fa-user-shield"></i> Admin Panel
    </div>
    <a href="logout.php" class="btn-logout">Logout</a>
</div>

<div class="container">

    <!-- STUDENTS LIST -->
    <h2>Students</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Student ID</th>
            <th>Department</th>
        </tr>

        <?php while($row = $students->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['student_id']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>


    <!-- COURSES LIST -->
    <h2>Courses</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Instructor</th>
        </tr>

        <?php while($row = $courses->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= htmlspecialchars($row['instructor']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>


    <!-- ENROLLMENTS -->
    <h2>Enrollments</h2>
    <table>
        <tr>
            <th>Student</th>
            <th>Course</th>
            <th>Status</th>
        </tr>

        <?php while($row = $enrollments->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['student']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
