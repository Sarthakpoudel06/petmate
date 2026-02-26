<?php
session_start();
include 'includes/db.php';

// --- Security and Validation ---
if (!isset($_SESSION['loggedin']) || $_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['pet_id']) || !is_numeric($_POST['pet_id'])) {
    header('Location: login.php');
    exit;
}

$buyer_id = (int)$_SESSION['user_id'];
$pet_id = (int)$_POST['pet_id'];

// Start a database transaction. This is crucial. If any step fails, we can roll back all changes.
$conn->begin_transaction();

try {
    // 1. Fetch Pet and Seller Info (and lock the row for update to prevent race conditions)
    $stmt = $conn->prepare("SELECT user_id AS seller_id, adoption_fee, status FROM pets WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $pet_result = $stmt->get_result();
    
    if ($pet_result->num_rows === 0) {
        throw new Exception("Pet does not exist.");
    }
    $pet = $pet_result->fetch_assoc();
    $seller_id = $pet['seller_id'];
    $adoption_fee = (float)$pet['adoption_fee'];

    // 2. Perform Critical Checks
    if ($pet['status'] !== 'approved') {
        throw new Exception("This pet is not available for purchase.");
    }
    if ($buyer_id === $seller_id) {
        throw new Exception("You cannot purchase your own pet.");
    }

    // 3. Fetch Buyer's Wallet Balance
    $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $buyer_id);
    $stmt->execute();
    $buyer_wallet_balance = (float)$stmt->get_result()->fetch_assoc()['wallet_balance'];

    if ($buyer_wallet_balance < $adoption_fee) {
        throw new Exception("Insufficient wallet balance.");
    }

    // 4. Fetch Commission Percentage from Settings
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = 'commission_percentage'");
    $stmt->execute();
    $commission_percentage = (float)$stmt->get_result()->fetch_assoc()['setting_value'];
    
    // 5. Calculate Commission and Payout
    $commission_amount = ($adoption_fee * $commission_percentage) / 100;
    $payout_to_seller = $adoption_fee - $commission_amount;

    // --- Perform the financial transfers ---

    // 6. Deduct full amount from Buyer's wallet
    $new_buyer_balance = $buyer_wallet_balance - $adoption_fee;
    $stmt = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
    $stmt->bind_param("di", $new_buyer_balance, $buyer_id);
    $stmt->execute();

    // 7. Add payout amount to Seller's wallet
    $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
    $stmt->bind_param("di", $payout_to_seller, $seller_id);
    $stmt->execute();

    // 8. Add commission to Admin's wallet (assuming admin is user ID 1)
    // In a real system, you might have a dedicated account.
    $admin_id = 1; // You must ensure an admin user with ID 1 exists.
    $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
    $stmt->bind_param("di", $commission_amount, $admin_id);
    $stmt->execute();

    // --- Log all transactions ---

    // 9. Log Buyer's purchase transaction
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, pet_id, related_user_id, status) VALUES (?, 'purchase', ?, ?, ?, 'completed')");
    $stmt->bind_param("idii", $buyer_id, $adoption_fee, $pet_id, $seller_id);
    $stmt->execute();

    // 10. Log Seller's payout transaction
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, pet_id, related_user_id, status) VALUES (?, 'payout', ?, ?, ?, 'completed')");
    $stmt->bind_param("idii", $seller_id, $payout_to_seller, $pet_id, $buyer_id);
    $stmt->execute();

    // 11. Log Admin's commission transaction
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, pet_id, related_user_id, status) VALUES (?, 'commission', ?, ?, ?, 'completed')");
    $stmt->bind_param("idii", $admin_id, $commission_amount, $pet_id, $seller_id);
    $stmt->execute();

    // 12. Update Pet's status to 'sold'
    $stmt = $conn->prepare("UPDATE pets SET status = 'sold' WHERE id = ?");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();

    // If all steps succeeded, commit the transaction
    $conn->commit();
    
    // Redirect to the pet page, which will now show the seller's contact info
    header("Location: pet_details.php?id=" . $pet_id . "&purchase=success");
    exit();

} catch (Exception $e) {
    // If any step failed, roll back all database changes
    $conn->rollback();
    die("Transaction Failed: " . $e->getMessage() . " <a href='pet_details.php?id=$pet_id'>Go back</a>");
}
?>