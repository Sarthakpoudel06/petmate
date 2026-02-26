<?php
session_start();
include 'includes/db.php';

// Ensure the user is logged in before processing
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Ensure the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Validation ---
    $required_fields = ['name', 'type', 'breed', 'age', 'gender', 'size', 'location', 'vaccination_status', 'description', 'adoption_fee'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            die("Error: Please fill all required fields. '$field' was missing.");
        }
    }
    if (empty($_FILES['primary_image']['name'])) {
        die("Error: A primary image is required.");
    }

    $user_id = $_SESSION['user_id'];

    // --- Collect and Sanitize Data ---
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $breed = $conn->real_escape_string($_POST['breed']);
    $age = $conn->real_escape_string($_POST['age']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $size = $conn->real_escape_string($_POST['size']);
    $location = $conn->real_escape_string($_POST['location']);
    $vaccination_status = $conn->real_escape_string($_POST['vaccination_status']);
    $description = $conn->real_escape_string($_POST['description']);
    $adoption_fee = (float) $_POST['adoption_fee'];

    // --- Handle File Upload ---
    $target_dir = "uploads/pets/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true); // Create directory if it doesn't exist
    }

    $image_info = getimagesize($_FILES["primary_image"]["tmp_name"]);
    if ($image_info === false) {
        die("Error: Uploaded file is not a valid image.");
    }

    $file_extension = pathinfo($_FILES["primary_image"]["name"], PATHINFO_EXTENSION);
    $safe_filename = uniqid('pet_', true) . '.' . $file_extension;
    $target_file = $target_dir . $safe_filename;

    if (move_uploaded_file($_FILES["primary_image"]["tmp_name"], $target_file)) {
        // --- Insert into Database ---
        // 1. Insert into `pets` table
        $stmt = $conn->prepare("INSERT INTO pets (user_id, name, type, breed, age, gender, size, location, vaccination_status, description, adoption_fee) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssssd", $user_id, $name, $type, $breed, $age, $gender, $size, $location, $vaccination_status, $description, $adoption_fee);

        if ($stmt->execute()) {
            $pet_id = $stmt->insert_id; // Get the ID of the pet we just created

            // 2. Insert image path into `pet_images` table
            $stmt_img = $conn->prepare("INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES (?, ?, 1)");
            $stmt_img->bind_param("is", $pet_id, $target_file);
            $stmt_img->execute();
            $stmt_img->close();

            // Redirect to the listings page with a success message
            header("Location: user/listings.php?status=added");
            exit();
        } else {
            // If DB insert fails, delete the uploaded file to prevent orphaned images
            unlink($target_file);
            die("Database Error: " . $stmt->error);
        }
        $stmt->close();
    } else {
        die("Error: There was a problem uploading your file.");
    }
    $conn->close();
} else {
    header("Location: user/add_pet.php");
    exit();
}
?>