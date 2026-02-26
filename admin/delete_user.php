<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
include '../includes/db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { die("Invalid request."); }
$user_id_to_delete = (int)$_GET['id'];
// Prevent admin from deleting themselves
if ($user_id_to_delete === $_SESSION['user_id'] || $user_id_to_delete === 1) { die("Cannot delete this user."); }
// The CASCADE constraint in the DB will handle deleting related pets, favorites, and transactions.
$stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
$stmt->bind_param("i", $user_id_to_delete);
$stmt->execute();
header("Location: users.php?status=deleted");
exit();
?>