<?php
include 'includes/db.php';
include 'includes/functions.php';
include 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { die("Invalid pet ID."); }
$pet_id = (int)$_GET['id'];
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

// Get pet details
$stmt = $conn->prepare("SELECT p.*, u.full_name as owner_name, u.contact_info as owner_contact FROM pets p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$pet_result = $stmt->get_result();
if ($pet_result->num_rows === 0) { die("Pet not found."); }
$pet = $pet_result->fetch_assoc();

// Get current user's wallet balance if logged in
$wallet_balance = 0;
if ($user_id) {
    $wallet_stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $wallet_stmt->bind_param("i", $user_id);
    $wallet_stmt->execute();
    $wallet_balance = $wallet_stmt->get_result()->fetch_assoc()['wallet_balance'];
}
?>
<title><?php echo htmlspecialchars($pet['name']); ?>'s Profile - Petmate</title>

<main class="container mx-auto py-8 px-4">
    <!-- Breadcrumbs -->
    <nav class="text-sm mb-6">
        <ol class="flex space-x-2">
            <li><a href="index.php" class="text-primary hover:underline">Home</a></li>
            <li class="text-text-muted-light">/</li>
            <li class="text-text-muted-light"><?php echo htmlspecialchars($pet['name']); ?></li>
        </ol>
    </nav>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">
        <div class="md:col-span-2">
            <!-- Pet Images -->
            <div class="bg-white rounded-xl border overflow-hidden mb-6">
                <?php 
                // Use helper to resolve the correct primary image from pet_images table
                $image_path = get_primary_image($pet_id, $conn);
                ?>
                <?php if (!empty($image_path)): ?>
                    <img src="<?php echo htmlspecialchars($image_path); ?>" 
                         alt="<?php echo htmlspecialchars($pet['name']); ?>" 
                         class="w-full h-96 object-cover"
                         onerror="this.onerror=null; this.src='assets/images/placeholder.jpg';">
                <?php else: ?>
                    <div class="w-full h-96 bg-gray-100 flex items-center justify-center">
                        <span class="text-gray-400">No image available</span>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (isset($_GET['debug']) && $_GET['debug'] === 'img'): ?>
            <div class="mb-6 p-4 rounded border border-yellow-300 bg-yellow-50 text-sm text-yellow-900">
                <div class="font-bold mb-2">Image Debug Info</div>
                <ul class="list-disc pl-5 space-y-1">
                    <li>Resolved path (get_primary_image): <?php echo htmlspecialchars($image_path ?? ''); ?></li>
                    <li>Script: <?php echo htmlspecialchars($_SERVER['SCRIPT_NAME']); ?></li>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- Pet Details -->
            <div class="bg-white rounded-xl border p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">About <?php echo htmlspecialchars($pet['name']); ?></h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-lg font-semibold text-primary">Type</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['type'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Breed</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['breed'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Age</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['age'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Gender</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['gender'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Size</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['size'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Location (City, State)</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['location'] ?? 'Not specified'); ?></p>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-primary">Vaccination Status</p>
                        <p class="font-medium"><?php echo htmlspecialchars($pet['vaccination_status'] ?? 'Not specified'); ?></p>
                    </div>
                </div>

                <h3 class="text-lg font-semibold mt-6 mb-2 text-primary">Description</h3>
                <p class="font-medium"><?php echo nl2br(htmlspecialchars($pet['description'] ?? 'No description provided.')); ?></p>
            </div>
        </div>
        <div class="md:col-span-1 flex flex-col gap-6">
            <!-- Right side info card -->
            <!-- ... -->
            
            <!-- ****** DYNAMIC PURCHASE BUTTON AREA ****** -->
            <div class="p-6 bg-surface-light rounded-xl border">
                <p class="text-sm text-background-dark">Adoption Fee</p>
                <p class="text-3xl font-bold text-text-muted-light"><?php echo format_currency($pet['adoption_fee']); ?></p>
                
                <?php if (isset($_SESSION['loggedin'])): ?>
                    <?php if ($pet['status'] === 'sold'): ?>
                        <button class="w-full mt-4 py-3 px-4 rounded-lg bg-gray-400 text-white font-bold cursor-not-allowed">Already Sold</button>
                    <?php elseif ($pet['user_id'] === $user_id): ?>
                        <button class="w-full mt-4 py-3 px-4 rounded-lg bg-gray-400 text-white font-bold cursor-not-allowed">This is Your Listing</button>
                    <?php elseif ($wallet_balance < $pet['adoption_fee']): ?>
                        <p class="mt-4 text-sm text-red-600">Insufficient wallet balance. <a href="user/wallet.php" class="font-bold underline">Top-up here.</a></p>
                        <button class="w-full mt-2 py-3 px-4 rounded-lg bg-gray-400 text-white font-bold cursor-not-allowed">Purchase Pet</button>
                    <?php else: ?>
                        <form action="process_purchase.php" method="POST" onsubmit="return confirm('Confirm purchase of <?php echo htmlspecialchars($pet['name']); ?> for <?php echo format_currency($pet['adoption_fee']); ?>? This cannot be undone.');">
                            <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                            <button type="submit" class="w-full mt-4 py-3 px-4 rounded-lg bg-primary-alt text-white font-bold hover:bg-orange-600">Purchase Pet</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="block text-center w-full mt-4 py-3 px-4 rounded-lg bg-primary-alt text-white font-bold hover:bg-orange-600">Login to Purchase</a>
                <?php endif; ?>
            </div>

            <!-- Show Seller Contact Info AFTER Purchase -->
            <?php
                // Check if the current user is the one who BOUGHT this sold pet
                $show_contact = false;
                if ($user_id && $pet['status'] === 'sold') {
                    $purchase_check_stmt = $conn->prepare("SELECT id FROM transactions WHERE type='purchase' AND user_id = ? AND pet_id = ?");
                    $purchase_check_stmt->bind_param("ii", $user_id, $pet_id);
                    $purchase_check_stmt->execute();
                    if ($purchase_check_stmt->get_result()->num_rows > 0) {
                        $show_contact = true;
                    }
                }
            ?>
            <?php if ($show_contact): ?>
            <div class="p-6 bg-green-100 rounded-xl border border-green-300">
                <h3 class="font-bold text-green-800">Purchase Complete!</h3>
                <p class="text-sm text-green-700 mt-2">You can now contact the seller:</p>
                <p class="text-lg font-semibold text-green-800 mt-1"><?php echo htmlspecialchars($pet['owner_contact']); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>