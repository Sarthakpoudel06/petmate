<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['loggedin'])) { header('Location: login.php'); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $amount = (float)$_POST['amount'];
    $contact_info = trim($_POST['contact_info']);

    // ****** NEW VALIDATION STEP ******
    // Before doing anything, verify the user_id from the session still exists in the database.
    $user_check_stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $user_check_stmt->bind_param("i", $user_id);
    $user_check_stmt->execute();
    $user_result = $user_check_stmt->get_result();
    if ($user_result->num_rows === 0) {
        // The user doesn't exist. Destroy their session and force a re-login.
        session_destroy();
        die("Authentication error: Your user account could not be found. Please <a href='login.php'>log in again</a>.");
    }
    $user_check_stmt->close();


    if ($amount <= 0 || empty($_FILES['screenshot']['name']) || empty($contact_info)) {
        die("Invalid amount, missing proof of payment, or missing contact info. <a href='user/wallet.php'>Go back</a>.");
    }

    // --- Update user's contact info ---
    $contact_stmt = $conn->prepare("UPDATE users SET contact_info = ? WHERE id = ?");
    $contact_stmt->bind_param("si", $contact_info, $user_id);
    $contact_stmt->execute();
    $contact_stmt->close();

    // --- Handle Screenshot Upload ---
    $target_dir = "uploads/proofs/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
    
    $file_extension = pathinfo($_FILES["screenshot"]["name"], PATHINFO_EXTENSION);
    $safe_filename = uniqid('proof_', true) . '.' . $file_extension;
    $target_file = $target_dir . $safe_filename;

    if (move_uploaded_file($_FILES["screenshot"]["tmp_name"], $target_file)) {
        // --- Create a pending transaction record ---
        $status = 'pending';
        $type = 'topup';

        $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, status, screenshot_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $user_id, $type, $amount, $status, $target_file);
        
        // This is the line that was causing the error (line 38)
        if ($stmt->execute()) {
            header("Location: user/wallet.php?status=topup_requested");
            exit();
        } else {
            unlink($target_file); // Delete uploaded file if DB insert fails
            die("Database Error: Could not create transaction record. Error: " . $stmt->error);
        }
    } else {
        die("Error uploading proof of payment.");
    }
}
?>