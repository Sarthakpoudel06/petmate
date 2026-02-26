<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header('Location: ../login.php'); exit; }
// Prevent admin accounts from accessing user interface
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { header('Location: ../admin/index.php'); exit; }
include '../includes/db.php';
include '../includes/functions.php';

$user_id = $_SESSION['user_id'];

// Get user's current wallet balance
$wallet_stmt = $conn->prepare("SELECT wallet_balance, contact_info FROM users WHERE id = ?");
$wallet_stmt->bind_param("i", $user_id);
$wallet_stmt->execute();
$user_data = $wallet_stmt->get_result()->fetch_assoc();
$wallet_balance = $user_data['wallet_balance'];
$contact_info = $user_data['contact_info'];

// Get user's transaction history
$trans_stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
$trans_stmt->bind_param("i", $user_id);
$trans_stmt->execute();
$transactions = $trans_stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Wallet - Petmate</title>
    <!-- Include the standard dashboard head content -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/><script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>
<body class="font-display bg-background-light">
<div class="relative flex min-h-screen w-full">
    <!-- Sidebar -->
    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 border-r flex flex-col justify-between">
        <div><a href="../index.php" class="flex items-center gap-2 mb-8"><span class="material-symbols-outlined text-primary text-3xl">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
        <nav class="flex flex-col gap-2">
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php"><span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="profile.php"><span class="material-symbols-outlined text-2xl">account_circle</span><p>My Profile</p></a>

                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php"><span class="material-symbols-outlined text-2xl">pets</span><p>My Listings</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5 bg-primary/10 text-primary" href="wallet.php"><span class="material-symbols-outlined text-2xl">account_balance_wallet</span><p>My Wallet</p></a>
            </nav>
        </div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" href="../logout.php"><span class="material-symbols-outlined">logout</span><p>Logout</p></a>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold">My Wallet</h1>
            <div class="mt-6 p-6 bg-surface-light rounded-xl border shadow-sm">
                <p class="text-sm text-text-muted-light">Available Balance</p>
                <p  class="text-4xl font-bold text-green-500"><?php echo format_currency($wallet_balance); ?></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                <!-- Top-Up Wallet Section -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <h2 class="text-xl font-bold mb-4">Top-Up Your Wallet</h2>
                    <form action="../process_topup.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label for="amount" class="block text-sm font-medium">Amount (रु)</label>
                            <input type="number" name="amount" id="amount" required min="1" step="0.01" class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label for="screenshot" class="block text-sm font-medium">Proof of Payment</label>
                            <input type="file" name="screenshot" id="screenshot" required accept="image/*" class="mt-1 block w-full text-sm">
                            <p class="text-xs text-text-muted-light mt-1">Upload a screenshot of your transaction. Your top-up will be processed after admin approval.</p>
                        </div>
                         <div>
                            <label for="contact_info" class="block text-sm font-medium">Your Contact Info (Phone)</label>
                            <input type="text" name="contact_info" id="contact_info" required value="<?php echo htmlspecialchars($contact_info); ?>" class="mt-1 block w-full rounded-md border-gray-300" placeholder="Required for sellers to contact you">
                        </div>
                        <button type="submit" class="w-full py-2 px-4 rounded-lg bg-primary text-text-light font-semibold">Request Top-Up</button>
                    </form>
                </div>

                <!-- Transaction History -->
                <div class="bg-surface-light p-6 rounded-xl border">
                    <h2 class="text-xl font-bold mb-4">Transaction History</h2>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        <?php if ($transactions->num_rows > 0): while($tx = $transactions->fetch_assoc()): ?>
                            <div class="flex justify-between items-center border-b pb-2">
                                <div>
                                    <p class="font-semibold capitalize"><?php echo htmlspecialchars($tx['type']); ?>
                                        <?php if ($tx['type'] == 'topup'): ?>
                                            <span class="text-xs font-normal">(<?php echo htmlspecialchars($tx['status']); ?>)</span>
                                        <?php endif; ?>
                                    </p>
                                    <p class="text-xs text-text-muted-light"><?php echo date("M d, Y", strtotime($tx['created_at'])); ?></p>
                                </div>
                                <p class="font-bold <?php echo ($tx['type'] == 'payout' || $tx['type'] == 'topup') ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo ($tx['type'] == 'payout' || ($tx['type'] == 'topup' && $tx['status'] == 'approved')) ? '+' : '-'; ?><?php echo format_currency($tx['amount']); ?>
                                </p>
                            </div>
                        <?php endwhile; else: ?>
                            <p class="text-sm text-text-muted-light">No transactions yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>