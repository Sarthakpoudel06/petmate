<?php
session_start();
include '../includes/db.php';
include '../includes/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['loggedin'])) { header('Location: ../login.php'); exit; }

// Fetch all pets favorited by the current user
$user_id = $_SESSION['user_id'];
$query = "SELECT p.* FROM pets p JOIN favorites f ON p.id = f.pet_id WHERE f.user_id = ? ORDER BY f.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>My Favorites - Petmate</title>
    <!-- Re-using the same head content as the user dashboard -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#13ec37", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
<div class="relative flex min-h-screen w-full">
    <!-- Sidebar -->
    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 border-r">
        <!-- Sidebar content similar to other dashboard pages -->
        <a href="../index.php" class="flex items-center gap-2 mb-8"><span class="material-symbols-outlined text-primary text-3xl">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
        <nav class="flex flex-col gap-2">
             <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php">
                <span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary" href="favorites.php">
                <span class="material-symbols-outlined text-2xl">favorite</span><p>My Favorites</p>
            </a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php">
                <span class="material-symbols-outlined text-2xl">pets</span><p>My Listings</p>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-6xl mx-auto">
            <div class="mb-6">
                <h1 class="text-4xl font-black">My Favorite Pets</h1>
                <p class="text-base text-text-muted-light">Pets you've saved for later.</p>
            </div>

            <!-- Favorites Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($pet = $result->fetch_assoc()): ?>
                        <div class="group flex flex-col overflow-hidden rounded-xl bg-surface-light border shadow-sm">
                            <a href="../pet_details.php?id=<?php echo $pet['id']; ?>" class="relative">
                                <div class="w-full bg-center bg-no-repeat aspect-[4/3] bg-cover" style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div>
                            </a>
                            <div class="p-5">
                                <h3 class="text-lg font-bold"><?php echo htmlspecialchars($pet['name']); ?></h3>
                                <p class="text-sm text-text-muted-light"><?php echo htmlspecialchars($pet['breed']); ?></p>
                                <a href="../pet_details.php?id=<?php echo $pet['id']; ?>" class="mt-4 block w-full text-center py-2 px-4 rounded-lg bg-primary/20 text-primary text-sm font-medium hover:bg-primary/30">
                                    View Profile
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-16 border-2 border-dashed rounded-xl">
                        <p class="text-text-muted-light">You haven't favorited any pets yet.</p>
                        <a href="../pets.php" class="mt-2 inline-block text-primary hover:underline">Start browsing</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
</body>
</html>