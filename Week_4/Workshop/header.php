<?php
$pageTitle = $pageTitle ?? 'StudyHub - Student Learning Resources';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>StudyHub</h1>
        <p>Your place for learning resources, courses, and study materials.</p>
    </header>

    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <nav>
        <label for="nav-toggle" class="nav-icon" aria-label="Toggle navigation menu">
            <span></span>
            <span></span>
            <span></span>
        </label>
        <ul>
            <li><a href="index.php#home">Home</a></li>
            <li>
                <a href="index.php#courses">Courses</a>
                <ul class="dropdown">
                    <li><a href="index.php?filter=Beginner#courses">Beginner Courses</a></li>
                    <li><a href="index.php?filter=Intermediate#courses">Intermediate Courses</a></li>
                    <li><a href="index.php?filter=Advanced#courses">Advanced Courses</a></li>
                </ul>
            </li>
            <li><a href="index.php#resources">Resources</a></li>
            <li><a href="index.php#multimedia">Multimedia</a></li>
            <li><a href="index.php#announcements">Announcements</a></li>
            <li><a href="add.php">Add Course</a></li>
        </ul>
    </nav>
