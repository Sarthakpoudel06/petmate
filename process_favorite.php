<?php
session_start();
include 'includes/db.php';

// --- Security Checks ---
if (!isset($_SESSION['loggedin']) || !isset($_POST['pet_id']) || !is_numeric($_POST['pet_id'])) {
    // Redirect non-logged-in users or if the request is invalid
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$pet_id = (int)$_POST['pet_id'];

// --- Check if the pet is ALREADY a favorite ---
$stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND pet_id = ?");
$stmt->bind_param("ii", $user_id, $pet_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // --- It is a favorite, so REMOVE it ---
    $delete_stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND pet_id = ?");
    $delete_stmt->bind_param("ii", $user_id, $pet_id);
    $delete_stmt->execute();
} else {
    // --- It is NOT a favorite, so ADD it ---
    $insert_stmt = $conn->prepare("INSERT INTO favorites (user_id, pet_id) VALUES (?, ?)");
    $insert_stmt->bind_param("ii", $user_id, $pet_id);
    $insert_stmt->execute();
}

// Redirect the user back to the pet details page they were on
header("Location: pet_details.php?id=" . $pet_id);
exit();
?>