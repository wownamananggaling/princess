<?php
session_start();

$role = $_SESSION['role'];

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== $role) {
    die("Access Denied. You do not have permission to access this page.");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <h2>Dashboard Controls</h2>

    <?php if ($role === "admin"): ?>
        <ul>
            <li><a href='role_admin_manageUsers.php'>Manage Users</a></li>
            <li><a href='role_admin_systemSettings.php'>System Settings</a></li>
        </ul>
    <?php elseif ($role === "faculty"): ?>
        <ul>
            <li><a href='role_faculty_uploadMaterial.php'>Upload Material</a></li>
            <li><a href='role_faculty_manageGrades.php'>Manage Grades</a></li>
        </ul>
    <?php elseif ($role === "student"): ?>
        <ul>
            <li><a href='role_student_viewMaterial.php'>View Material</a></li>
            <li><a href='role_student_submitAssignment.php'>Submit Assignment</a></li>
        </ul>
    <?php else: ?>
        <p>No dashboard available.</p>
    <?php endif; ?>
</div>