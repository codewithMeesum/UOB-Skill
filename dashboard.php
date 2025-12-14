<?php
session_start();

// If not logged in → go back to home page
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
    <title>Student Dashboard - UOBSkill</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
/* -----------------------------------------------------
   GLOBAL STYLES
----------------------------------------------------- */
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: 'Poppins', sans-serif;
    background: #f8fafc;
    color: #1e293b;
}

/* -----------------------------------------------------
   NAVBAR
----------------------------------------------------- */
.navbar {
    background: white;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 1000;
}
.nav-container {
    max-width: 1200px;
    margin: auto;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.logo {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: #2563eb;
}

/* navbar links */
.nav-links {
    display: flex;
    gap: 1rem;
    align-items: center;
}
.nav-links a {
    font-weight: 500;
    color: #1e293b;
    padding: .5rem 1rem;
    border-radius: 8px;
    transition: .2s;
}
.nav-links a:hover {
    color: #2563eb;
    background: #eef2ff;
}

/* logout button */
.logout-btn {
    padding: .6rem 1.3rem;
    border-radius: 8px;
    background: #ef4444;
    color: white !important;
    font-weight: 600;
    border: none;
}
.logout-btn:hover { background: #dc2626; }

/* -----------------------------------------------------
   DASHBOARD LAYOUT
----------------------------------------------------- */
.container {
    max-width: 1200px;
    margin: 110px auto 40px;
    padding: 2rem;
}

/* header */
.dashboard-header {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
    padding: 2.2rem;
    border-radius: 16px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.dashboard-header h1 {
    font-size: 2rem;
    margin-bottom: .3rem;
}

/* stats */
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 1.5rem;
}
.stat-card {
    background: white;
    padding: 1.7rem;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    transition: .2s;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.stat-icon {
    width: 60px; height: 60px;
    border-radius: 14px;
    display: flex; justify-content: center; align-items: center;
    color: white; font-size: 1.6rem;
}
.blue  { background: linear-gradient(135deg,#2563eb,#7c3aed); }
.green { background: linear-gradient(135deg,#10b981,#059669); }
.orange{ background: linear-gradient(135deg,#f59e0b,#d97706); }
.purple{ background: linear-gradient(135deg,#8b5cf6,#7c3aed); }

/* two-column dashboard */
.dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

/* sections */
.dashboard-section {
    background: white;
    padding: 2rem;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}
.section-header-dash {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 1rem;
    margin-bottom: 1.2rem;
    border-bottom: 2px solid #e2e8f0;
}
.btn-small {
    padding: .5rem 1rem;
    background: #2563eb;
    color: white;
    border-radius: 6px;
    font-size: .85rem;
}
.btn-small:hover {
    background: #1d4ed8;
}

/* enrolled courses */
.enrolled-course {
    padding: 1.5rem;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    margin-bottom: 1rem;
    transition: .2s;
}
.enrolled-course:hover {
    border-color: #2563eb;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}
.course-header-dash {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
}
.course-status {
    padding: .4rem .9rem;
    border-radius: 25px;
    font-size: .8rem;
    font-weight: 600;
}
.status-active { background: #dcfce7; color: #166534; }
.status-completed { background: #dbeafe; color: #1e40af; }

/* progress bars */
.progress-bar {
    height: 8px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: .5rem;
}
.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #2563eb, #7c3aed);
}

/* Upcoming Section */
.upcoming-item {
    padding: 1rem;
    background: #f1f5f9;
    border-left: 4px solid #2563eb;
    border-radius: 6px;
    margin-bottom: 1rem;
}
.upcoming-date {
    display: inline-block;
    margin-top: .5rem;
    font-size: .85rem;
    background: #2563eb;
    color: white;
    padding: .3rem .7rem;
    border-radius: 6px;
}
    </style>
</head>

<body>

<!-- -----------------------------------------------------
     NAVIGATION BAR
------------------------------------------------------ -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i> UobSkill
        </div>

        <div class="nav-links">
           
            <a href="courses.php">Courses</a>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- -----------------------------------------------------
     DASHBOARD CONTENT
------------------------------------------------------ -->
<div class="container">

    <div class="dashboard-header">
        <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <p>Continue your learning journey</p>
    </div>

    <!-- Stats -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-book"></i></div>
            <div><h3>4</h3><p>Enrolled Courses</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div><h3>2</h3><p>Completed</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
            <div><h3>48</h3><p>Learning Hours</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-certificate"></i></div>
            <div><h3>2</h3><p>Certificates</p></div>
        </div>
    </div>

    <!-- Grid Sections -->
    <div class="dashboard-grid">

        <!-- My Courses -->
        <div class="dashboard-section">
            <div class="section-header-dash">
                <h2><i class="fas fa-book-reader"></i> My Courses</h2>
                <a href="courses.php" class="btn-small">Browse More</a>
            </div>

            <div class="enrolled-course">
                <div class="course-header-dash">
                    <div>
                        <h3>Web Development Fundamentals</h3>
                        <p>By Sir Dilawar</p>
                    </div>
                    <span class="course-status status-active">In Progress</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:65%;"></div></div>
                <p>65% Complete - 13 of 20 lessons</p>
            </div>

            <div class="enrolled-course">
                <div class="course-header-dash">
                    <div>
                        <h3>Database Management Systems</h3>
                        <p>By Mam Sarah</p>
                    </div>
                    <span class="course-status status-active">In Progress</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:40%;"></div></div>
                <p>40% Complete - 8 of 20 lessons</p>
            </div>

            <div class="enrolled-course">
                <div class="course-header-dash">
                    <div>
                        <h3>UI/UX Design Principles</h3>
                        <p>By Mam Nafeesa</p>
                    </div>
                    <span class="course-status status-completed">Completed</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:100%;"></div></div>
                <p>100% Complete - Certificate Available</p>
            </div>
        </div>

        <!-- Upcoming -->
        <div class="dashboard-section">
            <div class="section-header-dash">
                <h2><i class="fas fa-calendar-alt"></i> Upcoming</h2>
            </div>

            <div class="upcoming-item">
                <h4>Assignment: Database Design Project</h4>
                <p>Database Management Systems</p>
                <span class="upcoming-date">Due: Dec 15, 2025</span>
            </div>

            <div class="upcoming-item">
                <h4>Quiz: JavaScript Fundamentals</h4>
                <p>Web Development Fundamentals</p>
                <span class="upcoming-date">Due: Dec 10, 2025</span>
            </div>

            <div class="upcoming-item">
                <h4>Live Session: CSS Grid & Flexbox</h4>
                <p>Web Development Fundamentals</p>
                <span class="upcoming-date">Dec 8, 2025 at 3:00 PM</span>
            </div>

            <div class="upcoming-item">
                <h4>Project Submission: Portfolio Website</h4>
                <p>Web Development Fundamentals</p>
                <span class="upcoming-date">Due: Dec 20, 2025</span>
            </div>

        </div>
    </div>
</div>

</body>
</html>
