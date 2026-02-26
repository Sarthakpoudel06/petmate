<?php
// Function to get the primary image for a pet.
// It returns a placeholder if no image is found.
function get_primary_image($pet_id, $conn) {
    // We need to determine if we are in a subdirectory like /user/ or /admin/
    // to correctly reference the image path from the root.
    $current_script = $_SERVER['SCRIPT_NAME'];
    $path_prefix = '';
    if (strpos($current_script, '/user/') !== false || strpos($current_script, '/admin/') !== false) {
        $path_prefix = '../';
    }

    $stmt = $conn->prepare("SELECT image_path FROM pet_images WHERE pet_id = ? AND is_primary = 1 LIMIT 1");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $image = $result->fetch_assoc();
        $image_file = $path_prefix . $image['image_path'];
        // Check if the file actually exists on the server
        if (file_exists($image_file)) {
             return $image_file;
        }
    }
    
    // If no image is found, or the file is missing, return a default placeholder.
    // Make sure you create an 'images' folder inside an 'assets' folder and place a 'placeholder.jpg' inside it.
    return $path_prefix . 'assets/images/placeholder.jpg';
}

// Format amounts in Nepali Rupee with two decimals
function format_currency($amount) {
    $amount = (float)$amount;
    return 'रु ' . number_format($amount, 2);
}
?>