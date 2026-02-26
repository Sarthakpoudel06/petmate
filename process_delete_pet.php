<?php
session_start();
include 'includes/db.php';

// --- Security Checks ---
// 1. Ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

// 2. Ensure a pet ID was provided in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Request: No pet ID provided.");
}

$pet_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// --- Delete Files from Server ---
// 1. Prepare to select all image paths for the specified pet,
//    while also joining with the pets table to verify the current user is the owner.
$stmt = $conn->prepare(
    "SELECT pi.image_path 
     FROM pet_images pi 
     JOIN pets p ON pi.pet_id = p.id 
     WHERE p.id = ? AND p.user_id = ?"
);
$stmt->bind_param("ii", $pet_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// 2. Check if the query returned any images (this also implicitly confirms ownership)
if ($result->num_rows > 0) {
    // 3. Loop through all found image paths and delete the physical files
    while($row = $result->fetch_assoc()) {
        if (!empty($row['image_path']) && file_exists($row['image_path'])) {
            unlink($row['image_path']);
        }
    }
    
    // --- Delete Records from Database ---
    // Now that the files are gone, delete the pet record from the `pets` table.
    // Because of the "ON DELETE CASCADE" rule in our SQL setup, all corresponding
    // records in the `pet_images` table will be deleted automatically.
    $delete_stmt = $conn->prepare("DELETE FROM pets WHERE id = ? AND user_id = ?");
    $delete_stmt->bind_param("ii", $pet_id, $user_id);
    
    if ($delete_stmt->execute()) {
        // If deletion is successful, redirect to the listings page with a success message.
        header("Location: user/listings.php?status=deleted");
        exit();
    } else {
        die("Error: Could not delete the record from the database.");
    }
} else {
    // If no records were found, it means the pet does not exist or the user does not own it.
    die("Access Denied: You do not have permission to delete this listing.");
}

$stmt->close();
$conn->close();
?>