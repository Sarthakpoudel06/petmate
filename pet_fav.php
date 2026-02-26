<?php
session_start();
include 'includes/db.php';

// --- Security Checks ---
// 1. Ensure user is logged in
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}


if(isset($_GET['status']) and $_GET['status'] == 0){
    $pet_id = (int)$_GET['id'];
    $user_id = (int)  $_SESSION['user_id'];

    $fdsql = "delete from favorites where pet_id = '$pet_id' and user_id = '$user_id' ";
    // echo $fdsql;
    // exit;
    mysqli_query($conn,$fdsql);

}
else if(isset($_GET['status']) and $_GET['status']==1){

    $pet_id = (int)$_GET['id'];
    $user_id = (int)  $_SESSION['user_id'];

    $sql = "insert into favorites (user_id,pet_id,created_at) values ($user_id,$pet_id,now())";
    // echo $sql;
    // exit;
    mysqli_query($conn,$sql);
}
header('location:pets.php');
