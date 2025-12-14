<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

$user_name = $_SESSION['user_name'] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses - UOBSkill</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background:#f8fafc;
            margin:0;
            padding:0;
        }

        /* ===== NAVBAR ===== */
        .navbar{
            background:#fff;
            box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);
            position:fixed;
            top:0;
            width:100%;
            z-index:1000;
        }
        .nav-container{
            max-width:1200px;
            margin:auto;
            padding:1rem 2rem;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .logo{
            display:flex;
            align-items:center;
            gap:.5rem;
            font-size:1.5rem;
            font-weight:700;
            color:#2563eb;
        }
        .nav-menu{
            list-style:none;
            display:flex;
            align-items:center;
            gap:2rem;
        }
        .nav-link{
            text-decoration:none;
            color:#1e293b;
            font-weight:500;
        }
        .nav-link:hover{
            color:#2563eb;
        }
        .btn{
            padding:.6rem 1.5rem;
            border-radius:8px;
            background:#2563eb;
            color:white;
            text-decoration:none;
        }
        .btn:hover{
            background:#1d4ed8;
        }
        .logout-btn{
            background:#ef4444;
        }
        .logout-btn:hover{
            background:#dc2626;
        }

        /* ===== COURSES PAGE ===== */
        .courses-page {
            margin-top:100px;
            padding:2rem;
            max-width:1200px;
            margin-left:auto;
            margin-right:auto;
        }
        .section-header { text-align:center; margin-bottom:2rem; }
        .section-header h2 { font-size:2rem; }

        .filter-tabs {
            display:flex;
            justify-content:center;
            gap:1rem;
            margin-bottom:2rem;
        }
        .filter-tab {
            padding:.6rem 1.5rem;
            border-radius:25px;
            background:#e2e8f0;
            border:none;
            cursor:pointer;
            font-weight:500;
        }
        .filter-tab.active,
        .filter-tab:hover {
            background:#2563eb;
            color:white;
        }

        .courses-grid {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:2rem;
        }

        .course-card {
            background:white;
            border-radius:12px;
            box-shadow:0 4px 6px rgba(0,0,0,0.1);
            overflow:hidden;
            cursor:pointer;
            transition:.3s;
        }
        .course-card:hover { transform:translateY(-5px); }

        .course-image {
            height:200px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:3rem;
            color:white;
            background:linear-gradient(135deg,#667eea,#764ba2);
            position:relative;
        }
        .course-badge {
            position:absolute;
            top:1rem;
            right:1rem;
            background:#10b981;
            padding:.3rem .8rem;
            color:white;
            border-radius:20px;
            font-size:.8rem;
        }

        .course-content { padding:1.5rem; }
        .course-category { color:#2563eb; font-weight:600; }
        .course-title { font-size:1.3rem; margin-bottom:.3rem; }
        .course-description { color:#64748b; margin-bottom:1rem; }

        .course-footer {
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .course-price { color:#10b981; font-weight:700; }

        .btn-enroll {
            background:#2563eb;
            color:white;
            border:none;
            padding:.6rem 1.2rem;
            border-radius:8px;
            cursor:pointer;
        }
        .btn-enroll:hover { background:#1d4ed8; }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo"><i class="fas fa-graduation-cap"></i> UobSkill</div>
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
            <li><a href="logout.php" class="btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>

<!-- COURSES SECTION -->
<div class="courses-page">

    <div class="section-header">
        <h2>Popular Courses</h2>
        <p>Select a course to enroll</p>
    </div>

    <div class="filter-tabs">
        <button class="filter-tab active">All Courses</button>
        <button class="filter-tab">Programming</button>
        <button class="filter-tab">Data Science</button>
        <button class="filter-tab">Business</button>
        <button class="filter-tab">Design</button>
    </div>

    <div class="courses-grid">

        <!-- Course 1 -->
        <div class="course-card">
            <div class="course-image">
                <i class="fas fa-code"></i>
                <span class="course-badge">Popular</span>
            </div>
            <div class="course-content">
                <div class="course-category">Programming</div>
                <h3 class="course-title">Web Development Fundamentals</h3>
                <p class="course-description">Learn HTML, CSS, JS and build websites.</p>
                <div class="course-footer">
                    <div class="course-price">Free</div>
                    <button class="btn-enroll" onclick="enrollCourse(1)">Enroll Now</button>
                </div>
            </div>
        </div>

        <!-- Course 2 -->
        <div class="course-card">
            <div class="course-image">
                <i class="fas fa-database"></i>
                <span class="course-badge">New</span>
            </div>
            <div class="course-content">
                <div class="course-category">Database</div>
                <h3 class="course-title">Database Management Systems</h3>
                <p class="course-description">SQL, MySQL, database design, normalization.</p>
                <div class="course-footer">
                    <div class="course-price">Free</div>
                    <button class="btn-enroll" onclick="enrollCourse(2)">Enroll Now</button>
                </div>
            </div>
        </div>

        <!-- Course 3 -->
        <div class="course-card">
            <div class="course-image">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="course-content">
                <div class="course-category">Data Science</div>
                <h3 class="course-title">Data Analytics with Python</h3>
                <p class="course-description">NumPy, Pandas, Matplotlib.</p>
                <div class="course-footer">
                    <div class="course-price">Free</div>
                    <button class="btn-enroll" onclick="enrollCourse(3)">Enroll Now</button>
                </div>
            </div>
        </div>

        <!-- Add course 4, 5, 6 later -->

    </div>
</div>

<!-- ENROLL SCRIPT -->
<script>
function enrollCourse(courseId) {
    if (!confirm("Do you want to enroll in this course?")) return;

    const fd = new FormData();
    fd.append("course_id", courseId);

    fetch("enroll.php", { method: "POST", body: fd })
        .then(res => res.text())
        .then(data => {
            if (data === "enrolled") {
                alert("✅ Enrollment successful!");
                window.location.href = "dashboard.php";
            }
            else if (data === "already") {
                alert("⚠️ You are already enrolled.");
            }
            else if (data === "not_logged_in") {
                alert("⚠️ Please login first.");
                window.location.href = "index.html";
            }
            else {
                alert("Error: " + data);
            }
        });
}
</script>

</body>
</html>
