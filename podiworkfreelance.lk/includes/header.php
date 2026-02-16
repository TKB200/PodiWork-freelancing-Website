<?php include_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podiwork | Sri Lanka's Local Freelance Marketplace</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="assets/script.js" defer></script>
</head>

<body>
    <nav class="navbar">
        <div class="logo">Podi<span>work</span></div>
        <div class="nav-links">
            <a href="index.php" class="nav-link">Home</a>
            <a href="categories.php" class="nav-link">Categories</a>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="auth/login.php" class="nav-link">Sign In</a>
            <button class="btn btn-outline" onclick="location.href='auth/register.php'">Join Podiwork</button>
        </div>
    </nav>