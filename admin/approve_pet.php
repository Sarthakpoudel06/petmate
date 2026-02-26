<?php
session_start();
include '../includes/db.php';

// --- Security Check: Ensure user is logged in AND is an admin ---
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Check if the required URL parameters are present
if (isset($_GET['id']) && is_numeric($_GET['id']) && isset($_GET['action'])) {

    $pet_id = (int) $_GET['id'];
    $action = $_GET['action'];
    $new_status = '';

    // Determine the new status based on the action
    if ($action === 'approve') {
        $new_status = 'approved';
    } elseif ($action === 'reject') {
        $new_status = 'rejected';
    } else {
        // If the action is not 'approve' or 'reject', it's invalid.
        die("Invalid action specified.");
    }

    // Prepare and execute the SQL UPDATE statement
    $stmt = $conn->prepare("UPDATE pets SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $pet_id);

    if ($stmt->execute()) {
        // If the update is successful, redirect back to the admin dashboard
        header("Location: pet_approvals.php?status=success");
        exit();
    } else {
        // If there's an error, display it
        die("Error updating record: " . $conn->error);
    }

    $stmt->close();
    $conn->close();

} else {
    // If parameters are missing, the request is invalid.
    die("Invalid Request: Missing required parameters.");
}
?>