<?php
session_start();
include "db.php";

// Step 1: User must be logged in
if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];

// Step 2: Course ID must exist
if (!isset($_POST['course_id'])) {
    echo "invalid_course";
    exit;
}

$course_id = intval($_POST['course_id']);

// Step 3: Check if already enrolled
$check = $conn->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
$check->bind_param("ii", $user_id, $course_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "already_enrolled";
    exit;
}

// Step 4: Insert enrollment
$insert = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
$insert->bind_param("ii", $user_id, $course_id);

if ($insert->execute()) {
    echo "enrolled";
} else {
    echo "error";
}

$insert->close();
$conn->close();
?>
