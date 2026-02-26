<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
include '../includes/db.php';

// Handle form submission to UPDATE settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_commission = (float)$_POST['commission_percentage'];
    $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'commission_percentage'");
    $stmt->bind_param("d", $new_commission);
    $stmt->execute();
    // flash and redirect to avoid resubmission
    $_SESSION['success'] = 'Settings updated successfully.';
    header('Location: settings.php');
    exit;
}

// Get current commission
$commission = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'commission_percentage'")->fetch_assoc()['setting_value'];
?>
<!DOCTYPE html><html><head><title>Admin - Settings</title><!-- Include standard admin head --><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<link rel="stylesheet" href="admin.css" />
<script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#13ec37", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script></head><body class="bg-background-light"><div class="flex min-h-screen">

    <!-- Admin Sidebar --><aside class="w-64 flex-shrink-0 bg-surface-light p-4 border-r"><a href="index.php" class="flex items-center gap-2 mb-6"><h1 class="text-xl font-bold">Petmate Admin</h1></a><nav class="flex flex-col gap-2"><a href="index.php">Dashboard</a><a href="pet_approvals.php">Pet Approvals</a><a href="transactions.php">Top-Up Approvals</a><a href="users.php">User Management</a><a href="wallets.php">Wallet Management</a><a href="settings.php" class="font-bold">Settings</a></nav><div class="mt-auto"><a href="../logout.php">Logout</a></div></aside>

<!-- Main Content --><main class="flex-1 p-6"><h1 class="text-3xl font-bold">Site Settings</h1>
    <div class="mt-6 max-w-lg">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-4 p-3 rounded bg-green-50 text-green-700 border border-green-200"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <form method="POST" class="bg-surface-light p-6 rounded-xl border space-y-4">
            <div><label for="commission" class="block font-medium">Commission Percentage (%)</label><input type="number" name="commission_percentage" id="commission" value="<?php echo htmlspecialchars($commission); ?>" step="0.1" min="0" max="100" class="mt-1 w-full rounded-md border-gray-300"></div>
            <button type="submit" class="px-4 py-2 bg-primary text-text-light font-semibold rounded-lg">Save Settings</button>
        </form>
    </div>

</main>
</div></body></html>