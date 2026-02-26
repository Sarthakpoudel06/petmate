<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
include '../includes/db.php';
include '../includes/functions.php';

// Fetch all users and their wallet balances
$users = $conn->query("SELECT id, full_name, email, wallet_balance FROM users ORDER BY full_name ASC");
// Fetch recent withdrawals
$withdrawals = $conn->query("SELECT t.id, t.user_id, t.amount, t.status, t.created_at, u.full_name\n                             FROM transactions t\n                             JOIN users u ON t.user_id = u.id\n                             WHERE t.type = 'withdrawal'\n                             ORDER BY t.created_at DESC\n                             LIMIT 50");
?>
<!DOCTYPE html><html><head><title>Admin - Wallet Management</title><!-- Include standard admin head --><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<link rel="stylesheet" href="admin.css" />
<script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script></head><body class="bg-background-light"><div class="flex min-h-screen">
    <!-- Admin Sidebar --><aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r"><a href="index.php" class="flex items-center gap-2 mb-6"><h1 class="text-xl font-bold">Petmate Admin</h1></a><nav class="flex flex-col gap-2"><a href="index.php"><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a><a href="pet_approvals.php"><span class="material-symbols-outlined">task_alt</span><span>Pet Approvals</span></a><a href="transactions.php"><span class="material-symbols-outlined">payments</span><span>Top-Up Approvals</span></a><a href="users.php"><span class="material-symbols-outlined">group</span><span>User Management</span></a><a href="wallets.php" class="active font-bold"><span class="material-symbols-outlined">account_balance_wallet</span><span>Wallet Management</span></a><a href="settings.php"><span class="material-symbols-outlined">settings</span><span>Settings</span></a></nav><div class="mt-auto"><a href="../logout.php">Logout</a></div></aside>

    <!-- Main Content --><main class="flex-1 p-6">
        <h1 class="text-3xl font-bold">Wallet Management</h1>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mt-4 p-3 rounded bg-green-50 text-green-700 border border-green-200"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="mt-4 p-3 rounded bg-red-50 text-red-700 border border-red-200"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
            <div class="lg:col-span-2 bg-surface-light rounded-xl border overflow-x-auto">
                <table class="w-full"><thead><tr><th class="p-3 text-left">User</th><th class="p-3 text-left">Balance</th></tr></thead><tbody>
                    <?php while($user = $users->fetch_assoc()): ?>
                        <tr><td class="p-3"><?php echo htmlspecialchars($user['full_name']); ?></td><td class="p-3 font-mono"><?php echo format_currency($user['wallet_balance']); ?></td></tr>
                    <?php endwhile; ?>
                </tbody></table>
            </div>
            <div class="bg-surface-light p-6 rounded-xl border">
                <h2 class="font-bold mb-4">Process a Withdrawal</h2>
                <form action="process_withdrawal.php" method="POST" class="space-y-4">
                    <div><label for="user_id" class="block text-sm">User</label><select name="user_id" id="user_id" required class="mt-1 w-full rounded-md border-gray-300">
                        <?php $users->data_seek(0); while($user = $users->fetch_assoc()): ?><option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['full_name']); ?></option><?php endwhile; ?>
                    </select></div>
                    <div><label for="amount" class="block text-sm">Amount (रु)</label><input type="number" name="amount" id="amount" required step="0.01" min="0.01" class="mt-1 w-full rounded-md border-gray-300"></div>
                    <button type="submit" class="w-full py-2 bg-primary text-white font-semibold rounded-lg">Submit Withdrawal</button>
                </form>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="mt-8 bg-surface-light rounded-xl border overflow-x-auto">
            <div class="p-4 border-b"><h2 class="text-xl font-bold">Recent Withdrawal Transactions</h2></div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">User</th>
                        <th class="p-3 text-left">Amount</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Date</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php if ($withdrawals && $withdrawals->num_rows > 0): ?>
                        <?php while($w = $withdrawals->fetch_assoc()): ?>
                            <tr class="border-t">
                                <td class="p-3 font-mono">#<?php echo (int)$w['id']; ?></td>
                                <td class="p-3"><?php echo htmlspecialchars($w['full_name']); ?> (ID: <?php echo (int)$w['user_id']; ?>)</td>
                                <td class="p-3 font-mono"><?php echo format_currency((float)$w['amount']); ?></td>
                                <td class="p-3"><span class="px-2 py-1 rounded bg-green-100 text-green-700"><?php echo htmlspecialchars($w['status']); ?></span></td>
                                <td class="p-3"><?php echo htmlspecialchars($w['created_at']); ?></td>
                                
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">No withdrawal transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</div></body></html>