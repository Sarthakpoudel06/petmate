<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header('Location: ../login.php'); exit; }
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { header('Location: ../admin/index.php'); exit; }
include '../includes/db.php';
include '../includes/functions.php';
include '../includes/components.php';

$user_id = $_SESSION['user_id'];
$flash = ['type' => null, 'msg' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'profile_update') {
        $full_name = trim($_POST['full_name'] ?? '');
        $contact_info = trim($_POST['contact_info'] ?? '');
        if ($full_name === '' || $contact_info === '') {
            $flash = ['type' => 'error', 'msg' => 'Please fill in name and phone.'];
        } else {
            $stmt = $conn->prepare('UPDATE users SET full_name = ?, contact_info = ? WHERE id = ?');
            $stmt->bind_param('ssi', $full_name, $contact_info, $user_id);
            if ($stmt->execute()) { $_SESSION['full_name'] = $full_name; $flash = ['type' => 'success', 'msg' => 'Profile updated successfully.']; }
            else { $flash = ['type' => 'error', 'msg' => 'Failed to update profile.']; }
            $stmt->close();
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'password_change') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        if ($new_password === '' || $confirm_password === '' || $current_password === '') {
            $flash = ['type' => 'error', 'msg' => 'Please fill all password fields.'];
        } elseif ($new_password !== $confirm_password) {
            $flash = ['type' => 'error', 'msg' => 'New password and confirmation do not match.'];
        } elseif (strlen($new_password) < 6) {
            $flash = ['type' => 'error', 'msg' => 'New password must be at least 6 characters.'];
        } else {
            $stmt = $conn->prepare('SELECT password FROM users WHERE id = ?');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $hash = $stmt->get_result()->fetch_assoc()['password'] ?? '';
            $stmt->close();
            if (!$hash || !password_verify($current_password, $hash)) {
                $flash = ['type' => 'error', 'msg' => 'Current password is incorrect.'];
            } else {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $up = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                $up->bind_param('si', $new_hash, $user_id);
                if ($up->execute()) { $flash = ['type' => 'success', 'msg' => 'Password updated successfully.']; }
                else { $flash = ['type' => 'error', 'msg' => 'Failed to update password.']; }
                $up->close();
            }
        }
    }
}

$stmt = $conn->prepare('SELECT full_name, email, contact_info FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>My Profile - Petmate</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#A556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#23db42ff", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>
<body class="font-display bg-background-light">
<div class="relative flex min-h-screen w-full">
    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 border-r flex flex-col justify-between">
        <div>
            <a href="../index.php" class="flex items-center gap-2 mb-8"><span class="material-symbols-outlined text-primary text-3xl">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
            <nav class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="dashboard.php"><span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary" href="profile.php"><span class="material-symbols-outlined text-2xl">account_circle</span><p>My Profile</p></a>

                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php"><span class="material-symbols-outlined text-2xl">pets</span><p>My Listings</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="wallet.php"><span class="material-symbols-outlined text-2xl">account_balance_wallet</span><p>My Wallet</p></a>
            </nav>
        </div>
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" href="../logout.php"><span class="material-symbols-outlined">logout</span><p>Logout</p></a>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-4">My Profile</h1>
            <?php if ($flash['type']) { render_alert($flash['type'], $flash['msg']); } ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <form method="POST" class="bg-surface-light p-6 rounded-xl border space-y-4">
                    <input type="hidden" name="action" value="profile_update" />
                    <div>
                        <label class="block text-sm font-medium">Full Name</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email (not editable)</label>
                        <input class="mt-1 w-full rounded-md border-gray-300 bg-gray-100" type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Phone</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="text" name="contact_info" value="<?php echo htmlspecialchars($user['contact_info'] ?? ''); ?>" required />
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-text-muted-light text-black font-semibold">Save Profile</button>
                    </div>
                </form>

                <form method="POST" class="bg-surface-light p-6 rounded-xl border space-y-4">
                    <input type="hidden" name="action" value="password_change" />
                    <div>
                        <label class="block text-sm font-medium">Current Password</label>
                        <input class="mt-1 w-full rounded-md border-gray-300" type="password" name="current_password" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">New Password</label>
                            <input class="mt-1 w-full rounded-md border-gray-300" type="password" name="new_password" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Confirm New Password</label>
                            <input class="mt-1 w-full rounded-md border-gray-300" type="password" name="confirm_password" required />
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary-alt text-white font-semibold">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>
