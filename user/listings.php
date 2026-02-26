<?php
session_start();
include '../includes/db.php';
include '../includes/functions.php';

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../login.php');
    exit;
}
// Prevent admin accounts from accessing user interface
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: ../admin/index.php');
    exit;
}

// Fetch all pets listed by the currently logged-in user
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM pets WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Manage Your Listings - Petmate</title>
    <!-- Re-using the same head content as the user dashboard -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
<div class="relative flex min-h-screen w-full">
    <!-- Sidebar -->
    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 flex flex-col justify-between border-r">
        <div>
            <a href="../index.php" class="flex items-center gap-2 mb-8"><span class="material-symbols-outlined text-primary text-3xl">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
            
            

            <nav class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php"><span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="profile.php"><span class="material-symbols-outlined text-2xl">account_circle</span><p>My Profile</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary" href="listings.php">
                        <span class="material-symbols-outlined text-2xl">pets</span>
                        <p class="text-sm font-medium">My Listings</p>
                    </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="wallet.php">
  <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
  <p>My Wallet</p>
</a>

                </nav>
        </div>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" href="../logout.php"><span class="material-symbols-outlined">logout</span><p>Logout</p></a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <p class="text-4xl font-black">Manage Your Listings</p>
                    <p class="text-base text-text-muted-light">View, edit, and track the status of all your pet listings.</p>
                </div>
                <a href="add_pet.php" class="flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-text-light text-sm font-bold">
                    <span>Post a New Pet</span>
                </a>
            </div>

            <!-- Listings Table -->
            <div class="overflow-x-auto bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs text-text-muted-light uppercase bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 font-medium">Pet Name</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium">Date Posted</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light dark:divide-border-dark">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($pet = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="px-6 py-4 font-medium whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-md size-10" style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div>
                                            <div>
                                                <div class="font-bold"><?php echo htmlspecialchars($pet['name']); ?></div>
                                                <div class="text-xs text-text-muted-light"><?php echo htmlspecialchars($pet['breed']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                            <?php if ($pet['status'] == 'approved') echo 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300';
                                                  elseif ($pet['status'] == 'pending') echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300';
                                                  elseif ($pet['status'] == 'rejected') echo 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300';
                                                  else echo 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300'; ?>">
                                            <?php echo ucfirst(htmlspecialchars($pet['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-text-muted-light"><?php echo date("M d, Y", strtotime($pet['created_at'])); ?></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="edit_pet.php?id=<?php echo $pet['id']; ?>" class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700" title="Edit"><span class="material-symbols-outlined text-xl">edit</span></a>
                                            <a href="../process_delete_pet.php?id=<?php echo $pet['id']; ?>" onclick="return confirm('Are you sure you want to delete this listing permanently?');" class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 text-red-500" title="Delete"><span class="material-symbols-outlined text-xl">delete</span></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-10 text-text-muted-light">You have not listed any pets yet. <a href="add_pet.php" class="text-primary hover:underline">Click here to start.</a></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>