<?php
// We MUST start the session to store login information
session_start();

// Include the database connection
include 'includes/db.php';

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Trim whitespace from inputs
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // --- Validation ---
    if (empty($email) || empty($password)) {
        // Redirect back with an error if fields are empty
        header("Location: login.php?error=empty");
        exit();
    }

    // --- Find the user in the database ---
    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if a user with that email was found
    if ($stmt->num_rows > 0) {
        // Bind the results from the database to PHP variables
        $stmt->bind_result($id, $full_name, $hashed_password, $role);
        $stmt->fetch();

        // --- Verify the password ---
        // Use password_verify() to compare the submitted password with the hashed one from the database
        if (password_verify($password, $hashed_password)) {
            
            // --- Login Successful ---
            // Store user data in the session. This is what keeps them "logged in".
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = $role;

            // Redirect the user based on their role
            if ($role == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();

        } else {
            // If the password does not match, redirect back with an error
            header("Location: login.php?error=invalid");
            exit();
        }
    } else {
        // If no user was found with that email, redirect back with an error
        header("Location: login.php?error=invalid");
        exit();
    }
    
    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // Redirect if accessed directly
    header("Location: login.php");
    exit();
}
?>