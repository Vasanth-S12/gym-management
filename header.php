<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IGNITE FITNESS</title>
    <!-- Add SEO Meta Tags -->
    <meta name="description" content="Ignite Fitness - Premium gym offering crossfit, yoga, weightlifting, and elite personal training. Join today to transform your body.">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="index.php" class="logo"><span class="text-gradient">IGNITE</span> FITNESS</a>
            <ul class="nav-links">
                <li><a href="index.php" <?= $current_page == 'index.php' ? 'class="active"' : '' ?>>Home</a></li>
                <li><a href="programs.php" <?= $current_page == 'programs.php' ? 'class="active"' : '' ?>>Programs</a></li>
                <li><a href="trainers.php" <?= $current_page == 'trainers.php' ? 'class="active"' : '' ?>>Trainers</a></li>
                <li><a href="schedule.php" <?= $current_page == 'schedule.php' ? 'class="active"' : '' ?>>Schedule</a></li>
                <li><a href="contact.php" <?= $current_page == 'contact.php' ? 'class="active"' : '' ?>>Contact</a></li>
                <li><a href="membership.php" class="btn btn-primary" style="padding: 8px 20px;">Join Now</a></li>
            </ul>
        </nav>
    </div>
</header>
<main>
