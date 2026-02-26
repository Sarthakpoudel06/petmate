<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../includes/db.php';
include '../includes/functions.php';

// Fetch stats for the dashboard
$admin_id = 1; // Assuming admin is user ID 1

// ****** ERROR FIX IS HERE ******
// 1. Admin Wallet Balance (with a check)
$admin_wallet_balance = 0.00; // Default value
$result = $conn->query("SELECT wallet_balance FROM users WHERE id = $admin_id");
if ($row = $result->fetch_assoc()) {
    $admin_wallet_balance = $row['wallet_balance'];
}

// 2. Pending Pet Approvals
$pending_pets = $conn->query("SELECT COUNT(id) as count FROM pets WHERE status = 'pending'")->fetch_assoc()['count'];

// 3. Pending Top-up Requests
$pending_topups = $conn->query("SELECT COUNT(id) as count FROM transactions WHERE type = 'topup' AND status = 'pending'")->fetch_assoc()['count'];

// 4. Total Active Users
$total_users = $conn->query("SELECT COUNT(id) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title><!-- Include standard admin head -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="admin.css" />

    <script
        id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>

<body class="bg-background-light">
    <div class="flex min-h-screen">
        <!-- Admin Sidebar -->
        <aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r">
            <a href="index.php" class="flex items-center gap-2 mb-6">
                <h1 class="text-xl font-bold">Petmate Admin</h1>
            </a>
            <nav class="flex flex-col gap-2">
                <a href="index.php" class="active font-bold "><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a>
                <a href="pet_approvals.php"><span class="material-symbols-outlined">task_alt</span><span>Pet Approvals</span></a>
                <a href="transactions.php"><span class="material-symbols-outlined">payments</span><span>Top-Up Approvals</span></a>
                <a href="users.php"><span class="material-symbols-outlined">group</span><span>User Management</span></a>
                <a href="wallets.php"><span class="material-symbols-outlined">account_balance_wallet</span><span>Wallet Management</span></a>
                <a href="settings.php"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
            </nav>
            <div class="mt-auto"><a href="../logout.php">Logout</a></div>
        </aside>
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold">Admin Dashboard</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                <!-- Admin Wallet Card -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <p class="text-sm font-medium text-text-muted-light">Commission Wallet</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo format_currency($admin_wallet_balance); ?>
                    </p>
                    <a href="wallets.php"
                        class="text-sm font-semibold text-primary-alt hover:underline mt-2 inline-block">Manage
                        Wallets</a>
                </div>
                <!-- Pet Approvals Card -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <p class="text-sm font-medium text-text-muted-light">Pending Pet Approvals</p>
                    <p class="text-3xl font-bold"><?php echo $pending_pets; ?></p>
                    <a href="pet_approvals.php"
                        class="text-sm font-semibold text-primary-alt hover:underline mt-2 inline-block">View Pets</a>
                </div>
                <!-- Top-Up Approvals Card -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <p class="text-sm font-medium text-text-muted-light">Pending Top-Ups</p>
                    <p class="text-3xl font-bold"><?php echo $pending_topups; ?></p>
                    <a href="transactions.php"
                        class="text-sm font-semibold text-primary-alt hover:underline mt-2 inline-block">View
                        Requests</a>
                </div>
                <!-- Total Users Card -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <p class="text-sm font-medium text-text-muted-light">Active Users</p>
                    <p class="text-3xl font-bold"><?php echo $total_users; ?></p>
                    <a href="users.php"
                        class="text-sm font-semibold text-primary-alt hover:underline mt-2 inline-block">Manage
                        Users</a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>