<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_POST['user_id'];
    $amount = (float)$_POST['amount'];
    $admin_id = $_SESSION['user_id'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // 1. Get current balance with FOR UPDATE to lock the row
        $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ? FOR UPDATE");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("User not found.");
        }
        
        $current_balance = $result->fetch_assoc()['wallet_balance'];
        
        // 2. Validate sufficient balance
        if ($amount <= 0) {
            throw new Exception("Amount must be greater than zero.");
        }
        
        if ($current_balance < $amount) {
            throw new Exception("Insufficient balance for withdrawal.");
        }
        
        // 3. Update user's wallet balance
        $new_balance = $current_balance - $amount;
        $update_stmt = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
        $update_stmt->bind_param("di", $new_balance, $user_id);
        $update_stmt->execute();
        
        if ($update_stmt->affected_rows === 0) {
            throw new Exception("Failed to update wallet balance.");
        }
        
        // 4. Record the transaction (columns: user_id, type, amount, status)
        $txn_stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, status) VALUES (?, 'withdrawal', ?, 'completed')");
        $txn_stmt->bind_param("id", $user_id, $amount);
        $txn_stmt->execute();
        
        if ($txn_stmt->affected_rows === 0) {
            throw new Exception("Failed to record transaction.");
        }
        
        // Commit transaction
        $conn->commit();
        
        // Redirect with success message
        $_SESSION['success'] = "Withdrawal processed successfully.";
        header("Location: wallets.php");
        exit();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error'] = "Error processing withdrawal: " . $e->getMessage();
        header("Location: wallets.php");
        exit();
    }
} else {
    // If not a POST request, redirect to wallets page
    header("Location: wallets.php");
    exit();
}
?>
