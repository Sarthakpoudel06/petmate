<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
include '../includes/db.php';
include '../includes/functions.php';

// Fetch all pending top-up transactions
$query = "SELECT t.*, u.full_name FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.type = 'topup' AND t.status = 'pending' ORDER BY t.created_at ASC";
$transactions = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head><title>Admin - Top-Up Approvals</title><!-- Include standard admin head content --><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<link rel="stylesheet" href="admin.css" />
<script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#13ec37", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script></head>

<body class="bg-background-light"><div class="flex min-h-screen">
    <!-- Admin Sidebar -->
    <aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r">
        <a href="index.php" class="flex items-center gap-2 mb-6"><h1 class="text-xl font-bold">Petmate Admin</h1></a>
        <nav class="flex flex-col gap-2">
            <a href="index.php"><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a>
            <a href="pet_approvals.php"><span class="material-symbols-outlined">task_alt</span><span>Pet Approvals</span></a>
            <a href="transactions.php" class="active font-bold"><span class="material-symbols-outlined">payments</span><span>Top-Up Approvals</span></a>
            <a href="users.php"><span class="material-symbols-outlined">group</span><span>User Management</span></a>
            <a href="wallets.php"><span class="material-symbols-outlined">account_balance_wallet</span><span>Wallet Management</span></a>
            <a href="settings.php"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
        </nav>

        <div class="mt-auto"><a href="../logout.php">Logout</a></div>
    </aside>
    <!-- Main Content -->
    <main class="flex-1 p-6"><h1 class="text-3xl font-bold">Top-Up Approvals</h1>
        <div class="mt-6 bg-surface-light rounded-xl border overflow-x-auto"><table class="w-full">
            <thead><tr class="border-b"><th class="p-3 text-left">User</th><th class="p-3 text-left">Amount</th><th class="p-3 text-left">Date</th><th class="p-3 text-left">Proof</th><th class="p-3 text-left">Actions</th></tr></thead>
            <tbody>
            <?php if ($transactions->num_rows > 0): while($tx = $transactions->fetch_assoc()): ?>
                <tr class="border-b"><td class="p-3"><?php echo htmlspecialchars($tx['full_name']); ?></td><td class="p-3"><?php echo format_currency($tx['amount']); ?></td><td class="p-3"><?php echo date("M d, Y", strtotime($tx['created_at'])); ?></td><td class="p-3"><a href="../<?php echo htmlspecialchars($tx['screenshot_path']); ?>" target="_blank" class="text-blue-500 underline">View</a></td><td class="p-3"><div class="flex gap-2"><a href="process_transaction.php?id=<?php echo $tx['id']; ?>&action=approve" class="px-3 py-1 text-sm rounded-md bg-green-500 text-white">Approve</a><a href="process_transaction.php?id=<?php echo $tx['id']; ?>&action=reject" class="px-3 py-1 text-sm rounded-md bg-red-500 text-white">Reject</a></div></td></tr>
            <?php endwhile; else: ?>
                <tr><td colspan="5" class="text-center p-6 text-gray-500">No pending top-up requests.</td></tr>
            <?php endif; ?>
            </tbody>
        </table></div>
    </main>
</div></body></html>