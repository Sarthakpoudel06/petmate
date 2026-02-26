<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include '../includes/db.php';

$users = $conn->query("SELECT id, full_name, email, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin - User Management</title><!-- Include standard admin head -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="admin.css" />

    <script
        id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#13ec37", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>

<body class="bg-background-light">
    <div class="flex min-h-screen">
        <!-- Admin Sidebar -->
        <aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r"><a href="index.php"
                class="flex items-center gap-2 mb-6">
                <h1 class="text-xl font-bold">Petmate Admin</h1>
            </a>
            <nav class="flex flex-col gap-2">
                <a href="index.php"><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a>
                <a href="pet_approvals.php"><span class="material-symbols-outlined">task_alt</span><span>Pet Approvals</span></a>
                <a href="transactions.php"><span class="material-symbols-outlined">payments</span><span>Top-Up Approvals</span></a>
                <a href="users.php" class="active font-bold"><span class="material-symbols-outlined">group</span><span>User Management</span></a>
                <a href="wallets.php"><span class="material-symbols-outlined">account_balance_wallet</span><span>Wallet Management</span></a>
                <a href="settings.php"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
            </nav>
            <div class="mt-auto"><a href="../logout.php">Logout</a></div>
        </aside>
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold">User Management</h1>
            <div class="mt-6 bg-surface-light rounded-xl border overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Joined</th>
                            <th class="p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr class="border-b">
                                <td class="p-3"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td class="p-3"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="p-3"><?php echo date("M d, Y", strtotime($user['created_at'])); ?></td>
                                <td class="p-3"><a href="delete_user.php?id=<?php echo $user['id']; ?>"
                                        onclick="return confirm('WARNING: Deleting this user will also delete all their pet listings and transaction history permanently. Are you sure?')"
                                        class="text-red-500 hover:underline">Delete</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>