<?php
// Start the session on every page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get the base path of the project
$base_path = '/petmate';
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    
    <!-- The <title> of each page will be set in the individual file -->
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link rel="stylesheet" href="style.css">
    
    <!-- Tailwind config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#a556f4ff",
                        "danger": "#EF4444", 
                        "primary-alt": "#FF7F50", 
                        "background-light": "#f7f6f8ff", 
                        "background-dark": "#030904ff",
                        "surface-light": "#ffffffff", 
                        "surface-dark": "#1a3821",
                        "text-light": "#0d1b10", 
                        "text-dark": "#e7f3e9", 
                        "text-muted-light": "#4c9a59", 
                        "text-muted-dark": "#a3d9af",
                        "border-light": "#e7f3e9", 
                        "border-dark": "#2d5436"
                    },
                    fontFamily: { "display": ["Spline Sans", "sans-serif"] },
                    borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" },
                },
            },
        }
    </script>

    <style>
      .material-symbols-outlined { 
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24 
      }
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>




</head>

<body class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark">
<div class="relative flex min-h-screen w-full flex-col">

    <!-- Universal Top Navigation Bar -->
    <header class="sticky top-0 z-50 w-full bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between whitespace-nowrap border-b border-solid border-border-light dark:border-border-dark h-16">

                <!-- Logo -->
                <a href="<?php echo $base_path; ?>/index.php" class="flex items-center gap-4 text-text-light dark:text-text-dark">
                    <div class="flex items-center size-6 text-primary">
                        <span class="material-symbols-outlined text-primary text-4xl" style="color: #a556f4ff;">pets</span>
                        <h2 class=" text-background-dark text-3xl font-bold leading-tight tracking-[-0.015em]">Petmate</h2>
                    </div>
                </a>

                <!-- Navigation -->
                <div class="flex flex-1 justify-end items-center gap-8">
                    <nav class="hidden md:flex items-center gap-9">

                        <!-- Home -->
                        <a class="text-sm font-medium leading-normal transition-colors font-bold hover:underline" 
                           href="<?php echo $base_path; ?>/index.php">Home</a>

                        <!-- Pets (login check applied) -->
                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                            <a class="text-sm font-medium leading-normal transition-colors font-bold hover:underline" 
                               href="<?php echo $base_path; ?>/pets.php">Pets</a>
                        <?php else: ?>
                            <a class="text-sm font-medium leading-normal transition-colors font-bold hover:underline" 
                               href="<?php echo $base_path; ?>/login.php">Pets</a>
                        <?php endif; ?>

                    </nav>

                    <!-- Right side buttons -->
                    <div class="flex gap-2">
                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

                            <a href="<?php echo $base_path; ?>/user/dashboard.php" 
                               class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 hover:bg-primary text-text-light text-sm font-bold">
                                <span>Dashboard</span>
                            </a>

                            <a href="<?php echo $base_path; ?>/logout.php" 
                               class="hidden sm:flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-surface-light hover:bg-danger dark:bg-surface-dark hover:text-white">
                                <span>Logout</span>
                            </a>

                        <?php else: ?>

                            <a href="<?php echo $base_path; ?>/login.php" 
                               class="hidden sm:flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-surface-light dark:bg-surface-dark font-bold hover:bg-primary">
                                <span>Login</span>
                            </a>

                            <a href="<?php echo $base_path; ?>/signup.php" 
                               class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 border hover:bg-primary text-text-light text-sm font-bold">
                                <span>Sign Up</span>
                            </a>

                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- The main content for each page will begin after this header -->
