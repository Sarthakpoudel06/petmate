<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header('Location: ../login.php'); exit; }
// Prevent admin accounts from accessing user interface
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { header('Location: ../admin/index.php'); exit; }

include '../includes/db.php';
include '../includes/functions.php';

// Fetch current user's wallet balance
$user_id = $_SESSION['user_id'];
$wallet_balance = 0.00; // Default to 0

$stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// ****** ERROR FIX IS HERE ******
// Check if a result was actually returned before trying to access it.
if ($row = $result->fetch_assoc()) {
    $wallet_balance = $row['wallet_balance'];
}
// If no user is found (which is unlikely if they are logged in), the balance will safely remain 0.

// The rest of the page logic for buyer/seller mode remains the same
$mode = isset($_GET['mode']) && $_GET['mode'] === 'seller' ? 'seller' : 'buyer';

if ($mode === 'buyer') {
    $fav_query = "SELECT p.* FROM pets p JOIN favorites f ON p.id = f.pet_id WHERE f.user_id = ? ORDER BY f.created_at DESC";
    $stmt = $conn->prepare($fav_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $buyer_result = $stmt->get_result();
} else { // seller mode
    $listings_query = "SELECT * FROM pets WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($listings_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $seller_result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/><title>Petmate Dashboard</title>
    <!-- Standard head content -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/><script id="tailwind-config"> tailwind.config = { darkMode: "class", theme: { extend: { colors: { "primary": "#a556f4ff", "primary-alt": "#FF7F50", "background-light": "#f6f8f6", "background-dark": "#102213", "surface-light": "#FFFFFF", "surface-dark": "#1a3821", "text-light": "#0d1b10", "text-dark": "#e7f3e9", "text-muted-light": "#4c9a59", "text-muted-dark": "#a3d9af", "border-light": "#e7f3e9", "border-dark": "#2d5436" }, fontFamily: { "display": ["Spline Sans", "sans-serif"] }, borderRadius: { "DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px" }, }, }, } </script>
</head>
<body class="font-display bg-background-light">
<div class="relative flex min-h-screen w-full">
    <!-- Sidebar -->
    <aside class="sticky top-0 h-screen w-72 flex-shrink-0 bg-surface-light p-6 flex flex-col justify-between border-r">
        <div>
            <a href="../index.php" class="flex items-center gap-2 mb-8"><span class="material-symbols-outlined text-primary text-3xl" style="color: #a556f4ff;">pets</span><h1 class="text-2xl font-bold">Petmate</h1></a>
            
            <div class="p-4 rounded-xl bg-background-light border border-border-light mb-6">
                <p class="text-sm font-bold text-text-light">My Wallet</p>
                <p class="text-2xl font-bold text-green-500">
    <?php echo format_currency($wallet_balance); ?>
</p>

                <a href="wallet.php" class="text-sm font-semibold text-primary hover:underline">Manage Wallet</a>
            </div>

            <nav class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary" href="dashboard.php"><span class="material-symbols-outlined text-2xl">dashboard</span><p>Dashboard</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="profile.php"><span class="material-symbols-outlined text-2xl">account_circle</span><p>My Profile</p></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-black/5" href="listings.php">
                        <span class="material-symbols-outlined text-2xl" >pets</span>
                        <p class="text-sm font-medium ">My Listings</p>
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
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <p class="text-3xl font-bold">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
                    <p class="text-base text-text-muted-light">You are in <?php echo ucfirst($mode); ?> Mode.</p>
                </div>
                <!-- MODE SWITCHING TOGGLE -->
                <div class="flex h-12 w-full max-w-sm items-center justify-center rounded-xl bg-gray-200 dark:bg-gray-700 p-1">
                    <a href="?mode=buyer" class="flex h-full grow items-center justify-center rounded-lg px-2 text-sm font-medium <?php echo $mode === 'buyer' ? 'bg-primary text-white shadow-lg' : 'text-gray-600'; ?>">Buyer Mode</a>
                    <a href="?mode=seller" class="flex h-full grow items-center justify-center rounded-lg px-2 text-sm font-medium <?php echo $mode === 'seller' ? 'bg-primary text-white shadow-lg' : 'text-gray-600'; ?>">Seller Mode</a>
                </div>
            </div>

            <!-- DYNAMIC CONTENT AREA -->
            <div class="mt-8">
                <?php if ($mode === 'buyer'): ?>
                    <h2 class="text-xl font-bold mb-4">My Favorite Pets</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php 
// Output all favorite pets if available
if ($buyer_result->num_rows > 0): 
    while($pet = $buyer_result->fetch_assoc()): ?>
        <div class="group flex flex-col rounded-xl bg-surface-light border shadow-sm">
            <a href="../pet_details.php?id=<?php echo $pet['id']; ?>" class="relative">
                <div class="w-full bg-center aspect-[4/3] bg-cover rounded-t-xl"
                     style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div>
            </a>
            <div class="p-4">
                <h3 class="font-bold"><?php echo htmlspecialchars($pet['name']); ?></h3>
                <p class="text-sm text-text-muted-light"><?php echo htmlspecialchars($pet['breed']); ?></p>
            </div>
        </div>
<?php 
    endwhile; 
endif; 
?>

<?php 
// If favorites exist
if ($buyer_result->num_rows > 0): 
    while($pet = $buyer_result->fetch_assoc()): ?>
        <div class="group flex flex-col rounded-xl bg-surface-light border shadow-sm">
            <a href="../pet_details.php?id=<?php echo $pet['id']; ?>" class="relative">
                <div class="w-full bg-center aspect-[4/3] bg-cover rounded-t-xl"
                     style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div>
            </a>
            <div class="p-4">
                <h3 class="font-bold"><?php echo htmlspecialchars($pet['name']); ?></h3>
                <p class="text-sm text-text-muted-light"><?php echo htmlspecialchars($pet['breed']); ?></p>
            </div>
        </div>
<?php 
    endwhile; 
?>

    <!-- BROWSE MORE (shown only if favorites exist) -->
    <div class="col-span-full text-center py-12 border-2 border-dashed rounded-xl mt-6">
        <p class="text-text-muted-light">
            <a href="../pets.php" class="text-primary hover:underline">Browse more</a>
        </p>
    </div>

<?php else: ?>

    <!-- NO FAVORITES FOUND -->
    <div class="col-span-full text-center py-12 border-2 border-dashed rounded-xl">
        <p class="text-text-muted-light">
            You haven't favorited any pets yet. 
            <a href="../pets.php" class="text-primary hover:underline">Start browsing</a>
        </p>
    </div>

<?php endif; ?>


                    </div>
                <?php else: // seller mode ?>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Your Pet Listings</h2>
                        <a href="add_pet.php" class="flex items-center justify-center gap-2 rounded-lg h-10 px-4 bg-primary text-text-light text-sm font-medium">List a New Pet</a>
                    </div>
                    <div class="overflow-x-auto bg-surface-light rounded-xl border"><table class="w-full text-left text-sm"><thead><tr class="text-xs uppercase bg-gray-50"><th class="px-6 py-3 font-medium">Pet</th><th class="px-6 py-3 font-medium">Status</th><th class="px-6 py-3 font-medium text-right">Actions</th></tr></thead><tbody class="divide-y">
                        <?php if ($seller_result->num_rows > 0): while($pet = $seller_result->fetch_assoc()): ?>
                            <tr><td class="px-6 py-4"><div class="flex items-center gap-4"><div class="bg-center aspect-square bg-cover rounded-md size-10" style='background-image: url("<?php echo htmlspecialchars(get_primary_image($pet['id'], $conn)); ?>");'></div><div><div class="font-bold"><?php echo htmlspecialchars($pet['name']); ?></div><div class="text-xs text-text-muted-light"><?php echo htmlspecialchars($pet['breed']); ?></div></div></div></td><td class="px-6 py-4"><span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold <?php if ($pet['status'] == 'approved') echo 'bg-green-100 text-green-800'; elseif ($pet['status'] == 'pending') echo 'bg-yellow-100 text-yellow-800'; else echo 'bg-red-100 text-red-800'; ?>"><?php echo ucfirst(htmlspecialchars($pet['status'])); ?></span></td><td class="px-6 py-4 text-right"><div class="flex justify-end gap-2"><a href="edit_pet.php?id=<?php echo $pet['id']; ?>" class="p-2 rounded-md hover:bg-gray-100"><span class="material-symbols-outlined text-xl">edit</span></a><a href="../process_delete_pet.php?id=<?php echo $pet['id']; ?>" onclick="return confirm('Are you sure?');" class="p-2 rounded-md hover:bg-gray-100 text-red-500"><span class="material-symbols-outlined text-xl">delete</span></a></div></td></tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="3" class="text-center py-12 text-text-muted-light">You have no pet listings.</td></tr>
                        <?php endif; ?>
                    </tbody></table></div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
</body>
</html>