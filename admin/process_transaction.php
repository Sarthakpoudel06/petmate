<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['action'])) { die("Invalid request."); }

$transaction_id = (int)$_GET['id'];
$action = $_GET['action'];

$conn->begin_transaction();
try {
    // Get transaction details
    $stmt = $conn->prepare("SELECT user_id, amount, status FROM transactions WHERE id = ? AND type = 'topup' FOR UPDATE");
    $stmt->bind_param("i", $transaction_id);
    $stmt->execute();
    $tx_result = $stmt->get_result();
    if ($tx_result->num_rows === 0) { throw new Exception("Transaction not found."); }
    $tx = $tx_result->fetch_assoc();
    
    if ($tx['status'] !== 'pending') { throw new Exception("This transaction has already been processed."); }

    if ($action === 'approve') {
        // Add amount to user's wallet
        $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
        $stmt->bind_param("di", $tx['amount'], $tx['user_id']);
        $stmt->execute();
        
        // Update transaction status to 'approved'
        $stmt = $conn->prepare("UPDATE transactions SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();

    } elseif ($action === 'reject') {
        // Update transaction status to 'rejected'
        $stmt = $conn->prepare("UPDATE transactions SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        // Note: We don't delete the screenshot so there's a record of the request.
    } else {
        throw new Exception("Invalid action.");
    }
    
    $conn->commit();
    header("Location: transactions.php?status=success");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    die("Transaction failed: " . $e->getMessage());
}
?>