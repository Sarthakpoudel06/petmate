<?php
session_start();
include 'includes/db.php';

// Ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation
    if (empty($_POST['pet_id']) || !is_numeric($_POST['pet_id'])) {
        die("Invalid Request.");
    }

    $pet_id = (int)$_POST['pet_id'];
    $user_id = $_SESSION['user_id'];

    // --- Security Check: Verify the user owns this pet before making any changes ---
    $stmt = $conn->prepare("SELECT id FROM pets WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $pet_id, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        die("Unauthorized: You do not have permission to edit this pet.");
    }
    $stmt->close();

    // --- Collect and Sanitize Data ---
    // (You would add all fields from your edit form here)
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $breed = $conn->real_escape_string($_POST['breed']);
    $description = $conn->real_escape_string($_POST['description']);
    $adoption_fee = (float)$_POST['adoption_fee'];
    
    // --- Update Pet Details ---
    // After an edit, the pet's status is reset to 'pending' for the admin to re-approve.
    $update_stmt = $conn->prepare("UPDATE pets SET name = ?, type = ?, breed = ?, description = ?, adoption_fee = ?, status = 'pending' WHERE id = ?");
    $update_stmt->bind_param("ssssdi", $name, $type, $breed, $description, $adoption_fee, $pet_id);
    
    if(!$update_stmt->execute()) {
        die("Error updating record: " . $update_stmt->error);
    }
    $update_stmt->close();

    // --- Handle Optional New Image Upload ---
    if (isset($_FILES['primary_image']) && $_FILES['primary_image']['error'] == 0) {
        // 1. Get the old image path to delete it later
        $old_img_stmt = $conn->prepare("SELECT image_path FROM pet_images WHERE pet_id = ? AND is_primary = 1");
        $old_img_stmt->bind_param("i", $pet_id);
        $old_img_stmt->execute();
        $old_img_path = $old_img_stmt->get_result()->fetch_assoc()['image_path'];
        $old_img_stmt->close();

        // 2. Upload the new image (same logic as process_add_pet.php)
        $target_dir = "uploads/pets/";
        $file_extension = pathinfo($_FILES["primary_image"]["name"], PATHINFO_EXTENSION);
        $safe_filename = uniqid('pet_', true) . '.' . $file_extension;
        $target_file = $target_dir . $safe_filename;

        if (move_uploaded_file($_FILES["primary_image"]["tmp_name"], $target_file)) {
            // 3. Update the path in the pet_images table
            $update_img_stmt = $conn->prepare("UPDATE pet_images SET image_path = ? WHERE pet_id = ? AND is_primary = 1");
            $update_img_stmt->bind_param("si", $target_file, $pet_id);
            $update_img_stmt->execute();
            $update_img_stmt->close();

            // 4. Delete the old image file from the server
            if ($old_img_path && file_exists($old_img_path)) {
                unlink($old_img_path);
            }
        }
    }

    // Redirect back to the listings page
    header("Location: user/listings.php?status=updated");
    exit();
} else {
    header("Location: user/dashboard.php");
    exit();
}
?>