<?php
$host = "127.0.0.1";   // or 'localhost'
$user = "root";        // your MySQL username
$pass = "";            // or your Workbench password if set
$db   = "uobskill";    // ✅ your current database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// echo "✅ Connected to uobskill database successfully!";
?>
