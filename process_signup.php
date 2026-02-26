<?php
session_start();
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']); // Get confirm password
    $contact_info = isset($_POST['contact_info']) ? trim($_POST['contact_info']) : '';

    // ****** UPDATED VALIDATION ******
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password) || empty($contact_info)) {
        die("Error: Please fill all fields. <a href='signup.php'>Go back</a>");
    }
    if ($password !== $confirm_password) {
       echo "<script>
    alert('The password donot.');
    window.location.href = 'signup.php';
</script>";
exit;
    }
    if (strlen($password) < 6) {
    
echo "<script>
    alert('The password must contain more than six letter.');
    window.location.href = 'signup.php';
</script>";
exit;

    }
    
    // Check if user already exists (same as before)
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>
    alert('The Email already exists.');
    window.location.href = 'signup.php';
</script>";
exit;
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, contact_info) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $contact_info);
        
        if ($stmt->execute()) {
            header("Location: login.php?signup=success");
            exit();
        } else {
            die("Error during registration: " . $stmt->error);
        }
    }
    $stmt->close();
    $conn->close();
}
?>