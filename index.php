<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UobSkill - University of Balochistan Skills Learning Platform</title>
    <meta name="description" content="UobSkill - Online learning platform for University of Balochistan students. Enroll in courses, enhance your skills, and achieve academic excellence.">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===== CSS VARIABLES ===== */
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --accent-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark: #1e293b;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --white: #ffffff;
            --bg-light: #f8fafc;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 30px -5px rgba(0, 0, 0, 0.15);
        }

        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background: var(--bg-light);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* ===== NAVIGATION BAR ===== */
        .navbar {
            background: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            cursor: pointer;
        }

        .logo i {
            font-size: 1.8rem;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: var(--white);
        }

        .mobile-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark);
        }

        /* ===== MODAL STYLES ===== */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
            position: relative;
            animation: slideDown 0.4s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: var(--danger-color);
        }

        .modal-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .modal-header h2 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .modal-header p {
            color: var(--gray);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
        }

        .form-footer a {
            color: var(--primary-color);
            font-weight: 500;
            cursor: pointer;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            margin-top: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4rem 2rem;
            text-align: center;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,117.3C1248,117,1344,139,1392,149.3L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ===== DASHBOARD SECTION ===== */
        .dashboard {
            display: none;
            padding: 4rem 2rem;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
        }

        .dashboard.active {
            display: block;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .dashboard-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .stat-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .dashboard-section {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .section-header-dash {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light-gray);
        }

        .section-header-dash h2 {
            font-size: 1.5rem;
            color: var(--dark);
        }

        .enrolled-course {
            padding: 1.5rem;
            border: 2px solid var(--light-gray);
            border-radius: 10px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .enrolled-course:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow);
        }

        .course-header-dash {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .course-title-dash {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.3rem;
        }

        .course-instructor {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .course-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--light-gray);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            transition: width 0.3s ease;
        }

        .progress-text {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .upcoming-item {
            padding: 1rem;
            border-left: 3px solid var(--primary-color);
            background: var(--bg-light);
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .upcoming-item h4 {
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
            color: var(--dark);
        }

        .upcoming-item p {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .upcoming-date {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.2rem 0.6rem;
            background: var(--primary-color);
            color: var(--white);
            border-radius: 5px;
            font-size: 0.8rem;
        }

        /* ===== ADMIN PANEL ===== */
        .admin-panel {
            display: none;
            padding: 4rem 2rem;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
        }

        .admin-panel.active {
            display: block;
        }

        .admin-header {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: var(--white);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .admin-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .admin-tab {
            padding: 0.8rem 1.5rem;
            background: var(--white);
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .admin-tab.active {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }

        .admin-content {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .admin-section {
            display: none;
        }

        .admin-section.active {
            display: block;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .data-table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--dark);
        }

        .data-table tr:hover {
            background: var(--bg-light);
        }

        .action-btns {
            display: flex;
            gap: 0.5rem;
        }

        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: var(--warning-color);
            color: var(--white);
        }

        .btn-delete {
            background: var(--danger-color);
            color: var(--white);
        }

        .btn-view {
            background: var(--primary-color);
            color: var(--white);
        }

        /* ===== COURSE DETAIL PAGE ===== */
        .course-detail {
            display: none;
            padding: 4rem 2rem;
            margin-top: 70px;
        }

        .course-detail.active {
            display: block;
        }

        .course-detail-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 3rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .course-detail-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .course-main {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .course-sidebar {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            height: fit-content;
            position: sticky;
            top: 90px;
        }

        .curriculum-item {
            padding: 1rem;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            margin-bottom: 0.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .curriculum-item:hover {
            border-color: var(--primary-color);
            background: var(--bg-light);
        }

        .review-card {
            padding: 1.5rem;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .review-author {
            font-weight: 600;
            color: var(--dark);
        }

        .review-rating {
            color: var(--warning-color);
        }

        /* ===== HOME PAGE SECTIONS ===== */
        .home-page {
            display: block;
        }

        .home-page.hidden {
            display: none;
        }

        .features {
            padding: 4rem 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .section-header p {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
        }

        .feature-card h3 {
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.6;
        }

        .courses {
            padding: 4rem 2rem;
            background: var(--white);
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.6rem 1.5rem;
            background: var(--bg-light);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: var(--primary-color);
            color: var(--white);
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .course-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .course-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
        }

        .course-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--success-color);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .course-content {
            padding: 1.5rem;
        }

        .course-category {
            color: var(--primary-color);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .course-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .course-description {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--light-gray);
            font-size: 0.9rem;
        }

        .course-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            color: var(--gray);
        }

        .course-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .course-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .course-price.free {
            color: var(--success-color);
        }

        .btn-enroll {
            padding: 0.7rem 1.5rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-enroll:hover {
            background: var(--secondary-color);
            transform: scale(1.05);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--dark);
            color: var(--white);
            padding: 3rem 2rem 1rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .footer-section p {
            color: var(--light-gray);
            line-height: 1.6;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: var(--light-gray);
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary-color);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            text-align: center;
            color: var(--light-gray);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .nav-menu {
                position: fixed;
                left: -100%;
                top: 70px;
                flex-direction: column;
                background: var(--white);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                box-shadow: var(--shadow-lg);
                padding: 2rem 0;
            }

            .nav-menu.active {
                left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .dashboard-grid,
            .course-detail-content {
                grid-template-columns: 1fr;
            }

            .courses-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- NAVIGATION BAR -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo" onclick="showHome()">
                <i class="fas fa-graduation-cap"></i>
                <span>UobSkill</span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a onclick="showHome()" class="nav-link">Home</a></li>
                <li><a onclick="showCourses()" class="nav-link">Courses</a></li>
                <!-- Dashboard temporarily hidden -->

                <li><a href="https://uobs.edu.pk" target="_blank">About Us</a></li>

                <li><a onclick="openLoginModal()" class="btn btn-outline">Login</a></li>
                <li><a onclick="openSignupModal()" class="btn btn-primary">Sign Up</a></li>
            </ul>
            <div class="mobile-toggle" id="mobileToggle" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- LOGIN MODAL -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeLoginModal()">&times;</span>
            <div class="modal-header">
                <h2>Welcome Back!</h2>
                <p>Login to access your courses</p>
            </div>
        <form onsubmit="handleLogin(event)">
    <div class="form-group">
        <label for="loginEmail">Email Address</label>
        <input type="email" id="loginEmail" name="email" placeholder="student@uob.edu.pk" required>
    </div>

    <div class="form-group">
        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
    </div>

    <button type="submit" class="form-submit">
        <i class="fas fa-sign-in-alt"></i> Login
    </button>

    <div class="form-footer">
        Don't have an account? <a onclick="switchToSignup()">Sign Up</a>
    </div>
</form>





        </div>
    </div>

    <!-- SIGNUP MODAL -->
    <div class="modal" id="signupModal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeSignupModal()">&times;</span>
            <div class="modal-header">
                <h2>Create Account</h2>
                <p>Join UobSkill and start learning</p>
            </div>
            <form onsubmit="handleSignup(event)">
                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input type="text" id="signupName" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="signupEmail">Email Address</label>
                    <input type="email" id="signupEmail" placeholder="student@uob.edu.pk" required>
                </div>
                <div class="form-group">
                    <label for="signupStudentId">Student ID</label>
                    <input type="text" id="signupStudentId" placeholder="UOB-2024-001" required>
                </div>
                <div class="form-group">
                    <label for="signupDepartment">Department</label>
                    <select id="signupDepartment" required>
                        <option value="">Select Department</option>
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IT">Information Technology</option>
                        <option value="BBA">Business Administration</option>
                        <option value="ENG">Engineering</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" placeholder="Create a strong password" required>
                </div>
                <button type="submit" class="form-submit">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
                <div class="form-footer">
                    Already have an account? <a onclick="switchToLogin()">Login</a>
                </div>
            </form>
        </div>
    </div>

    <!-- HOME PAGE CONTENT -->
    <div class="home-page" id="homePage">
        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-content">
                <h1>Learn Skills, Build Your Future</h1>
                <p>Join thousands of UOB students learning new skills through expert-led courses. Start your journey to success today!</p>
                <div class="hero-buttons">
                    <a onclick="showCourses()" class="btn btn-primary">
                        <i class="fas fa-play-circle"></i> Explore Courses
                    </a>
                    <a onclick="openSignupModal()" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i> Get Started Free
                    </a>
                </div>
            </div>
        </section>

     <!-- FEATURES SECTION -->
<section class="features">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose UobSkill?</h2>
            <p>Everything you need to enhance your learning experience</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Expert Instructors</h3>
                <p>Learn from experienced faculty members and industry professionals who are passionate about teaching.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Flexible Learning</h3>
                <p>Study at your own pace with 24/7 access to course materials and recorded lectures.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Certificates</h3>
                <p>Earn recognized certificates upon course completion to showcase your new skills.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Community Support</h3>
                <p>Join a vibrant community of learners, collaborate on projects, and network with peers.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3>Hands on Projects</h3>
                <p>Gain real-world experience by working on practical projects and applying what you learn.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is always available to assist you throughout your learning journey.</p>
            </div>
        </div>
    </div>
</section>
        <!-- COURSES SECTION -->
        <section class="courses" id="coursesSection">
            <div class="container">
                <div class="section-header">
                    <h2>Popular Courses</h2>
                    <p>Choose from our wide range of courses designed for UOB students</p>
                </div>

                <div class="filter-tabs">
                    <button class="filter-tab active">All Courses</button>
                    <button class="filter-tab">Programming</button>
                    <button class="filter-tab">Data Science</button>
                    <button class="filter-tab">Business</button>
                    <button class="filter-tab">Design</button>
                </div>

                <div class="courses-grid">
                    <div class="course-card" onclick="showCourseDetail(1)">
                        <div class="course-image">
                            <i class="fas fa-code"></i>
                            <span class="course-badge">Popular</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Programming</div>
                            <h3 class="course-title">Web Development Fundamentals</h3>
                            <p class="course-description">Learn HTML, CSS, and JavaScript from scratch. Build responsive websites and web applications.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 245 Students</span>
                                <span><i class="fas fa-clock"></i> 8 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.8</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(1)">Enroll Now</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-card" onclick="showCourseDetail(2)">
                        <div class="course-image">
                            <i class="fas fa-database"></i>
                            <span class="course-badge">New</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Database</div>
                            <h3 class="course-title">Database Management Systems</h3>
                            <p class="course-description">Master SQL, database design, and management. Learn MySQL, PostgreSQL, and MongoDB.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 189 Students</span>
                                <span><i class="fas fa-clock"></i> 6 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.9</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(2)">Enroll Now</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-card" onclick="showCourseDetail(3)">
                        <div class="course-image">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Data Science</div>
                            <h3 class="course-title">Data Analytics with Python</h3>
                            <p class="course-description">Analyze data, create visualizations, and make data-driven decisions using Python libraries.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 312 Students</span>
                                <span><i class="fas fa-clock"></i> 10 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.7</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(3)">Enroll Now</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-card" onclick="showCourseDetail(4)">
                        <div class="course-image">
                            <i class="fas fa-palette"></i>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Design</div>
                            <h3 class="course-title">UI/UX Design Principles</h3>
                            <p class="course-description">Create beautiful, user-friendly interfaces. Learn Figma, design thinking, and prototyping.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 198 Students</span>
                                <span><i class="fas fa-clock"></i> 7 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.9</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(4)">Enroll Now</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-card" onclick="showCourseDetail(5)">
                        <div class="course-image">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Mobile Development</div>
                            <h3 class="course-title">Android App Development</h3>
                            <p class="course-description">Build native Android apps using Java and Kotlin. From basics to advanced concepts.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 156 Students</span>
                                <span><i class="fas fa-clock"></i> 12 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.6</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(5)">Enroll Now</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-card" onclick="showCourseDetail(6)">
                        <div class="course-image">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Marketing</div>
                            <h3 class="course-title">Digital Marketing Essentials</h3>
                            <p class="course-description">Learn SEO, social media marketing, content strategy, and analytics to grow online presence.</p>
                            <div class="course-meta">
                                <span><i class="fas fa-user"></i> 278 Students</span>
                                <span><i class="fas fa-clock"></i> 6 Weeks</span>
                                <span><i class="fas fa-star"></i> 4.8</span>
                            </div>
                            <div class="course-footer">
                                <div class="course-price free">Free</div>
                                <button class="btn-enroll" onclick="event.stopPropagation(); enrollCourse(6)">Enroll Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- STUDENT DASHBOARD -->
    <div class="dashboard" id="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Welcome back, Student!</h1>
                <p>Continue your learning journey</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4</h3>
                        <p>Enrolled Courses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2</h3>
                        <p>Completed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>48</h3>
                        <p>Learning Hours</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2</h3>
                        <p>Certificates</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-section">
                    <div class="section-header-dash">
                        <h2><i class="fas fa-book-reader"></i> My Courses</h2>
                        <a onclick="showCourses()" class="btn btn-primary btn-small">Browse More</a>
                    </div>

                    <div class="enrolled-course">
                        <div class="course-header-dash">
                            <div>
                                <h3 class="course-title-dash">Web Development Fundamentals</h3>
                                <p class="course-instructor">Sir Dilawar</p>
                            </div>
                            <span class="course-status status-active">In Progress</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 65%;"></div>
                        </div>
                        <p class="progress-text">65% Complete - 13 of 20 lessons</p>
                    </div>

                    <div class="enrolled-course">
                        <div class="course-header-dash">
                            <div>
                                <h3 class="course-title-dash">Database Management Systems</h3>
                                <p class="course-instructor">Mam Saira</p>
                            </div>
                            <span class="course-status status-active">In Progress</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 40%;"></div>
                        </div>
                        <p class="progress-text">40% Complete - 8 of 20 lessons</p>
                    </div>

                    <div class="enrolled-course">
                        <div class="course-header-dash">
                            <div>
                                <h3 class="course-title-dash">UI/UX Design Principles</h3>
                                <p class="course-instructor">Mam Nafeesa</p>
                            </div>
                            <span class="course-status status-completed">Completed</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 100%;"></div>
                        </div>
                        <p class="progress-text">100% Complete - Certificate Available</p>
                    </div>
                </div>

                <div class="dashboard-section">
                    <div class="section-header-dash">
                        <h2><i class="fas fa-calendar-alt"></i> Upcoming</h2>
                    </div>

                    <div class="upcoming-item">
                        <h4>Assignment: Database Design Project</h4>
                        <p>Database Management Systems</p>
                        <span class="upcoming-date"><i class="fas fa-calendar"></i> Due: Nov 15, 2024</span>
                    </div>

                    <div class="upcoming-item">
                        <h4>Quiz: JavaScript Fundamentals</h4>
                        <p>Web Development Fundamentals</p>
                        <span class="upcoming-date"><i class="fas fa-calendar"></i> Due: Nov 10, 2024</span>
                    </div>

                    <div class="upcoming-item">
                        <h4>Live Session: CSS Grid & Flexbox</h4>
                        <p>Web Development Fundamentals</p>
                        <span class="upcoming-date"><i class="fas fa-calendar"></i> Nov 8, 2024 at 3:00 PM</span>
                    </div>

                    <div class="upcoming-item">
                        <h4>Project Submission: Portfolio Website</h4>
                        <p>Web Development Fundamentals</p>
                        <span class="upcoming-date"><i class="fas fa-calendar"></i> Due: Nov 20, 2024</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- COURSE DETAIL PAGE -->
    <div class="course-detail" id="courseDetail">
        <div class="container">
            <div class="course-detail-header">
                <button onclick="showHome()" class="btn btn-outline" style="margin-bottom: 1rem;">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </button>
                <h1 id="courseDetailTitle">Web Development Fundamentals</h1>
                <p id="courseDetailSubtitle">Master HTML, CSS, and JavaScript to build modern websites</p>
            </div>

            <div class="course-detail-content">
                <div class="course-main">
                    <h2>About This Course</h2>
                    <p style="line-height: 1.8; color: var(--gray); margin-bottom: 2rem;">
                        This comprehensive web development course covers everything you need to know to build modern, responsive websites. 
                        You'll start with HTML basics, move through CSS styling and layouts, and finish with JavaScript programming. 
                        Perfect for beginners with no prior coding experience.
                    </p>

                    <h2 style="margin-top: 2rem;">What You'll Learn</h2>
                    <ul style="line-height: 2; color: var(--gray); margin-bottom: 2rem; padding-left: 1.5rem;">
                        <li>HTML5 structure and semantic elements</li>
                        <li>CSS3 styling, animations, and responsive design</li>
                        <li>JavaScript fundamentals and DOM manipulation</li>
                        <li>Building interactive web applications</li>
                        <li>Best practices for web development</li>
                        <li>Version control with Git and GitHub</li>
                    </ul>

                    <h2 style="margin-top: 2rem;">Course Curriculum</h2>
                    <div style="margin-top: 1rem;">
                        <div class="curriculum-item">
                            <div>
                                <strong>Week 1: Introduction to HTML</strong>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">6 lessons • 2 hours</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="curriculum-item">
                            <div>
                                <strong>Week 2: HTML Forms and Tables</strong>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">5 lessons • 1.5 hours</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="curriculum-item">
                            <div>
                                <strong>Week 3-4: CSS Basics and Styling</strong>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">8 lessons • 3 hours</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="curriculum-item">
                            <div>
                                <strong>Week 5: Responsive Design</strong>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">6 lessons • 2.5 hours</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="curriculum-item">
                            <div>
                                <strong>Week 6-8: JavaScript Fundamentals</strong>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">12 lessons • 5 hours</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>

                    <h2 style="margin-top: 3rem;">Student Reviews</h2>
                    <div class="review-card">
                        <div class="review-header">
                            <span class="review-author">Ali Hassan</span>
                            <span class="review-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </span>
                        </div>
                        <p style="color: var(--gray); line-height: 1.6;">
                            Excellent course! The instructor explains everything clearly and the hands-on projects 
                            really helped me understand the concepts. Highly recommended for beginners.
                        </p>
                    </div>

                    <div class="review-card">
                        <div class="review-header">
                            <span class="review-author">Fatima Khan</span>
                            <span class="review-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </span>
                        </div>
                        <p style="color: var(--gray); line-height: 1.6;">
                            Best web development course I've taken. The curriculum is well-structured and the 
                            practical exercises are very helpful. I built my first website in just 6 weeks!
                        </p>
                    </div>
                </div>

                <div class="course-sidebar">
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <div class="course-price free" style="margin-bottom: 1rem;">Free</div>
                        <button class="btn btn-primary" style="width: 100%;" onclick="enrollCourse(1)">
                            <i class="fas fa-plus-circle"></i> Enroll Now
                        </button>
                    </div>

                    <div style="border-top: 2px solid var(--light-gray); padding-top: 1.5rem;">
                        <h3 style="margin-bottom: 1rem;">Course Details</h3>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                                <span>8 Weeks Duration</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-signal" style="color: var(--primary-color);"></i>
                                <span>Beginner Level</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-users" style="color: var(--primary-color);"></i>
                                <span>245 Students Enrolled</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-language" style="color: var(--primary-color);"></i>
                                <span>English & Urdu</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-certificate" style="color: var(--primary-color);"></i>
                                <span>Certificate Included</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-mobile-alt" style="color: var(--primary-color);"></i>
                                <span>Mobile Friendly</span>
                            </div>
                        </div>
                    </div>

                    <div style="border-top: 2px solid var(--light-gray); padding-top: 1.5rem; margin-top: 1.5rem;">
                        <h3 style="margin-bottom: 1rem;">Instructor</h3>
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 1.5rem;">
                                AK
                            </div>
                            <div>
                                <h4 style="margin-bottom: 0.2rem;">Dr. Ahmed Khan</h4>
                                <p style="font-size: 0.9rem; color: var(--gray); margin: 0;">Senior Lecturer, CS Dept</p>
                            </div>
                        </div>
                        <p style="font-size: 0.9rem; color: var(--gray); line-height: 1.6;">
                            PhD in Computer Science with 10+ years of teaching experience. Passionate about web technologies and student success.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADMIN PANEL -->
    <div class="admin-panel" id="adminPanel">
        <div class="container">
            <div class="admin-header">
                <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
                <p>Manage courses, students, and platform settings</p>
            </div>

            <div class="admin-tabs">
                <button class="admin-tab active" onclick="showAdminSection('students')">
                    <i class="fas fa-users"></i> Students
                </button>
                <button class="admin-tab" onclick="showAdminSection('courses')">
                    <i class="fas fa-book"></i> Courses
                </button>
                <button class="admin-tab" onclick="showAdminSection('enrollments')">
                    <i class="fas fa-clipboard-list"></i> Enrollments
                </button>
                <button class="admin-tab" onclick="showAdminSection('reports')">
                    <i class="fas fa-chart-bar"></i> Reports
                </button>
            </div>

            <div class="admin-content">
                <!-- Students Section -->
                <div class="admin-section active" id="adminStudents">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h2>Registered Students</h2>
                        <button class="btn btn-primary" onclick="alert('Add Student functionality')">
                            <i class="fas fa-user-plus"></i> Add Student
                        </button>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Enrolled Courses</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>UOB-2024-001</td>
                                <td>Ali Hassan</td>
                                <td>ali.hassan@uob.edu.pk</td>
                                <td>Computer Science</td>
                                <td>3</td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>UOB-2024-002</td>
                                <td>Fatima Khan</td>
                                <td>fatima.khan@uob.edu.pk</td>
                                <td>Software Engineering</td>
                                <td>4</td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>UOB-2024-003</td>
                                <td>Ahmed Raza</td>
                                <td>ahmed.raza@uob.edu.pk</td>
                                <td>Information Technology</td>
                                <td>2</td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Courses Section -->
                <div class="admin-section" id="adminCourses">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h2>Course Management</h2>
                        <button class="btn btn-primary" onclick="alert('Add Course functionality')">
                            <i class="fas fa-plus"></i> Add Course
                        </button>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Course ID</th>
                                <th>Course Name</th>
                                <th>Instructor</th>
                                <th>Category</th>
                                <th>Enrolled</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>CS-101</td>
                                <td>Web Development Fundamentals</td>
                                <td>Sir Dilawar</td>
                                <td>Programming</td>
                                <td>245</td>
                                <td><span class="status-active" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span></td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>DB-201</td>
                                <td>Database Management Systems</td>
                                <td>Mam Saira</td>
                                <td>Database</td>
                                <td>189</td>
                                <td><span class="status-active" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span></td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>DS-301</td>
                                <td>Data Analytics with Python</td>
                                <td>Sir Ahmad</td>
                                <td>Data Science</td>
                                <td>312</td>
                                <td><span class="status-active" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Active</span></td>
                                <td class="action-btns">
                                    <button class="btn-small btn-view">View</button>
                                    <button class="btn-small btn-edit">Edit</button>
                                    <button class="btn-small btn-delete">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Enrollments Section -->
                <div class="admin-section" id="adminEnrollments">
                    <h2 style="margin-bottom: 2rem;">Recent Enrollments</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Enrollment ID</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Date Enrolled</th>
                                <th>Progress</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>ENR-001</td>
                                <td>Ali Hassan</td>
                                <td>Web Development Fundamentals</td>
                                <td>Oct 15, 2024</td>
                                <td>65%</td>
                                <td><span class="status-active" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">In Progress</span></td>
                            </tr>
                            <tr>
                                <td>ENR-002</td>
                                <td>Fatima Khan</td>
                                <td>Database Management Systems</td>
                                <td>Oct 20, 2024</td>
                                <td>40%</td>
                                <td><span class="status-active" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">In Progress</span></td>
                            </tr>
                            <tr>
                                <td>ENR-003</td>
                                <td>Ahmed Raza</td>
                                <td>UI/UX Design Principles</td>
                                <td>Oct 10, 2024</td>
                                <td>100%</td>
                                <td><span class="status-completed" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem;">Completed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Reports Section -->
                <div class="admin-section" id="adminReports">
                    <h2 style="margin-bottom: 2rem;">Platform Statistics</h2>
                    <div class="dashboard-stats">
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3>1,234</h3>
                                <p>Total Students</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-info">
                                <h3>45</h3>
                                <p>Active Courses</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon orange">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div class="stat-info">
                                <h3>3,567</h3>
                                <p>Total Enrollments</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon purple">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="stat-info">
                                <h3>892</h3>
                                <p>Certificates Issued</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>About UobSkill</h3>
                    <p>UobSkill is the official learning platform of University of Baltistan, providing quality online courses to help students enhance their skills and achieve their career goals.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a onclick="showHome()">Home</a></li>
                        <li><a onclick="showCourses()">Courses</a></li>
                        <li><a onclick="showDashboard()">Dashboard</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p style="margin-bottom: 0.5rem;">University of Baltistan </p>
                    <p style="margin-bottom: 0.5rem;">Skardu, Pakistan</p>
                    <p style="margin-bottom: 1rem;">Email: info@uobskill.edu.pk</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 UobSkill , University of Baltistan All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
    // ===== NAVIGATION FUNCTIONS =====
    function showHome() {
        document.getElementById('homePage').classList.remove('hidden');
        document.getElementById('dashboard').classList.remove('active');
        document.getElementById('adminPanel').classList.remove('active');
        document.getElementById('courseDetail').classList.remove('active');
        window.scrollTo(0, 0);
    }

    function showCourses() {
        document.getElementById('homePage').classList.remove('hidden');
        document.getElementById('dashboard').classList.remove('active');
        document.getElementById('adminPanel').classList.remove('active');
        document.getElementById('courseDetail').classList.remove('active');
        document.getElementById('coursesSection').scrollIntoView({ behavior: 'smooth' });
    }

    function showDashboard() {
        document.getElementById('homePage').classList.add('hidden');
        document.getElementById('dashboard').classList.add('active');
        document.getElementById('adminPanel').classList.remove('active');
        document.getElementById('courseDetail').classList.remove('active');
        window.scrollTo(0, 0);
    }

    function showAdmin() {
        document.getElementById('homePage').classList.add('hidden');
        document.getElementById('dashboard').classList.remove('active');
        document.getElementById('adminPanel').classList.add('active');
        document.getElementById('courseDetail').classList.remove('active');
        window.scrollTo(0, 0);
    }

    function showCourseDetail(courseId) {
        document.getElementById('homePage').classList.add('hidden');
        document.getElementById('dashboard').classList.remove('active');
        document.getElementById('adminPanel').classList.remove('active');
        document.getElementById('courseDetail').classList.add('active');
        window.scrollTo(0, 0);
    }

    // ===== MODAL FUNCTIONS =====
    function openLoginModal() { document.getElementById('loginModal').classList.add('active'); }
    function closeLoginModal() { document.getElementById('loginModal').classList.remove('active'); }
    function openSignupModal() { document.getElementById('signupModal').classList.add('active'); }
    function closeSignupModal() { document.getElementById('signupModal').classList.remove('active'); }
    function switchToSignup() { closeLoginModal(); openSignupModal(); }
    function switchToLogin() { closeSignupModal(); openLoginModal(); }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const loginModal = document.getElementById('loginModal');
        const signupModal = document.getElementById('signupModal');
        if (event.target === loginModal) closeLoginModal();
        if (event.target === signupModal) closeSignupModal();
    };

    // ===== SIGNUP HANDLER =====
    function handleSignup(event) {
        event.preventDefault();

        const name = document.getElementById("signupName").value.trim();
        const email = document.getElementById("signupEmail").value.trim();
        const studentId = document.getElementById("signupStudentId").value.trim();
        const department = document.getElementById("signupDepartment").value;
        const password = document.getElementById("signupPassword").value;

        if (!name || !email || !studentId || !department || !password) {
            alert("⚠️ Please fill in all fields.");
            return;
        }

        const formData = new FormData();
        formData.append("name", name);
        formData.append("email", email);
        formData.append("student_id", studentId);
        formData.append("department", department);
        formData.append("password", password);

        fetch("signup.php", { method: "POST", body: formData })
        .then(res => res.text())
        .then(data => {
            console.log("Signup Response:", data);
            if (data === "success") {
                alert("✅ Account created successfully! You can now login.");
                closeSignupModal();
                openLoginModal();
            } else if (data === "error") {
                alert("❌ Signup failed. Email might already exist.");
            } else {
                alert("⚠️ Unexpected response: " + data);
            }
        })
        .catch(err => {
            console.error("Signup Error:", err);
            alert("⚠️ Unable to connect to the server.");
        });
    }

    // ===== LOGIN HANDLER =====
function handleLogin(event) {
    event.preventDefault();

    const fd = new FormData();
    fd.append("email", document.getElementById("loginEmail").value);
    fd.append("password", document.getElementById("loginPassword").value);

    fetch("login.php", {
        method: "POST",
        body: fd
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "admin") {
            window.location.href = "admin.php";
        }
        else if (data.trim() === "success") {
            window.location.href = "dashboard.php";
        }
        else {
            alert("ERROR: " + data);
        }
    });
}


    // ===== COURSE ENROLLMENT =====
    function enrollCourse(courseId) {
        const confirmEnroll = confirm('Do you want to enroll in this course?');
        if (confirmEnroll) {
            const formData = new FormData();
            formData.append("course_id", courseId);

            fetch("enroll.php", { method: "POST", body: formData })
            .then(res => res.text())
            .then(data => {
                if (data === "enrolled") {
                    alert("✅ Successfully enrolled! Check your dashboard.");
                    showDashboard();
                } else if (data === "not_logged_in") {
                    alert("⚠️ Please log in before enrolling in a course.");
                    openLoginModal();
                } else {
                    alert("⚠️ Error enrolling in course. Try again.");
                }
            });
        }
    }

    // ===== MOBILE MENU TOGGLE =====
    function toggleMobileMenu() {
        const navMenu = document.getElementById('navMenu');
        navMenu.classList.toggle('active');
    }

    // ===== ADMIN PANEL FUNCTIONS =====
    function showAdminSection(sectionName) {
        const tabs = document.querySelectorAll('.admin-tab');
        tabs.forEach(tab => tab.classList.remove('active'));

        const sections = document.querySelectorAll('.admin-section');
        sections.forEach(section => section.classList.remove('active'));

        event.target.classList.add('active');

        const sectionMap = {
            'students': 'adminStudents',
            'courses': 'adminCourses',
            'enrollments': 'adminEnrollments',
            'reports': 'adminReports'
        };
        document.getElementById(sectionMap[sectionName]).classList.add('active');
    }

    // ===== SCROLL EFFECT =====
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        navbar.style.boxShadow = window.scrollY > 50
            ? '0 4px 20px rgba(0, 0, 0, 0.1)'
            : '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
    });

    // ===== FILTER TABS =====
    const filterTabs = document.querySelectorAll('.filter-tab');
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        console.log('UobSkill Frontend Loaded ✅');
    });
</script>
</body>
</html>