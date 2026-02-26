<?php
// A simple script to create/update an admin user.
// You should DELETE this file from your server after using it for security reasons.
include 'includes/db.php';

// --- Configuration ---
// Set the desired admin credentials here.
$admin_email = "admin@petmate.com";
$admin_password = "password123"; // Choose a strong password

// --- Script Logic ---
echo "<h2>Admin User Setup</h2>";

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if the admin user already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // If user exists, UPDATE their password and role
    $update_stmt = $conn->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
    $update_stmt->bind_param("ss", $hashed_password, $admin_email);
    if ($update_stmt->execute()) {
        echo "<p style='color: blue;'>Admin user '$admin_email' already existed. Password has been updated and role set to admin.</p>";
    } else {
        echo "<p style='color: red;'>Error updating admin user: " . $update_stmt->error . "</p>";
    }
    $update_stmt->close();
} else {
    // If user does not exist, CREATE them
    $insert_stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES ('Admin', ?, ?, 'admin')");
    $insert_stmt->bind_param("ss", $admin_email, $hashed_password);
    if ($insert_stmt->execute()) {
        echo "<p style='color: green;'>Admin user '$admin_email' created successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error creating admin user: " . $insert_stmt->error . "</p>";
    }
    $insert_stmt->close();
}

echo "<b>Email:</b> " . htmlspecialchars($admin_email) . "<br>";
echo "<b>Password:</b> " . htmlspecialchars($admin_password) . "<br>";
echo "<p style='color: red; font-weight: bold;'>IMPORTANT: Please delete this 'auth.php' file from your server immediately.</p>";

$stmt->close();
$conn->close();
?>