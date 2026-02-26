<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../includes/db.php';
include '../includes/functions.php';

// Get all pets that are pending approval
$pets = $conn->query("SELECT p.*, u.full_name as owner_name 
                     FROM pets p 
                     JOIN users u ON p.user_id = u.id 
                     WHERE p.status = 'pending' 
                     ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Pet Approvals</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link rel="stylesheet" href="admin.css" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec37",
                        "primary-alt": "#FF7F50",
                        "background-light": "#f6f8f6",
                        "background-dark": "#102213",
                        "surface-light": "#FFFFFF",
                        "surface-dark": "#1a3821",
                        "text-light": "#0d1b10",
                        "text-dark": "#e7f3e9",
                        "text-muted-light": "#4c9a59",
                        "text-muted-dark": "#a3d9af",
                        "border-light": "#e7f3e9",
                        "border-dark": "#2d5436"
                    },
                    fontFamily: {
                        "display": ["Spline Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-background-light">
    <div class="flex min-h-screen">
        <!-- Admin Sidebar -->
        <aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r">
            <a href="index.php" class="flex items-center gap-2 mb-6">
                <h1 class="text-xl font-bold">Petmate Admin</h1>
            </a>
            <nav class="flex flex-col gap-2">
                <a href="index.php"><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a>
                <a href="pet_approvals.php" class="active font-bold"><span class="material-symbols-outlined">task_alt</span><span>Pet Approvals</span></a>
                <a href="transactions.php"><span class="material-symbols-outlined">payments</span><span>Top-Up Approvals</span></a>
                <a href="wallets.php"><span class="material-symbols-outlined">account_balance_wallet</span><span>Wallet Management</span></a>
                <a href="users.php"><span class="material-symbols-outlined">group</span><span>User Management</span></a>
                <a href="settings.php"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
            </nav>
            <div class="mt-auto">
                <a href="../logout.php">Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Pet Approvals</h1>
            
            <?php if ($pets->num_rows === 0): ?>
                <div class="bg-surface-light p-6 rounded-xl border text-center">
                    <p class="text-lg">No pending pet approvals at this time.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while($pet = $pets->fetch_assoc()): ?>
                        <div class="bg-surface-light rounded-xl border overflow-hidden">
                            <?php $img = get_primary_image($pet['id'], $conn); ?>
                            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($pet['name']); ?>" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="text-xl font-bold"><?php echo htmlspecialchars($pet['name']); ?></h3>
                                <p class="text-text-muted-light">
                                    Listed by: <?php echo htmlspecialchars($pet['owner_name']); ?>
                                </p>
                                <p class="mt-2"><?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
                                <div class="mt-4 flex gap-2">
                                    <a href="approve_pet.php?id=<?php echo $pet['id']; ?>&action=approve" 
                                       class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-opacity-90">
                                        Approve
                                    </a>
                                    <a href="approve_pet.php?id=<?php echo $pet['id']; ?>&action=reject" 
                                       class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-opacity-90">
                                        Reject
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
