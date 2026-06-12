<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location:userLogin.php?error=login_need");
    exit();
}
$userID =  $_SESSION['user_id'];

require "dbFunctions/functions.php";
$details=getUser($userID);



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
    <?php foreach($details as $row): ?>

    <div class="profile-container">
         <div class="profile-header">
            <img src="uploads/<?=$row["profile"] ?>" alt="User Avatar">
            <h2><?php echo "Name: ".$row["Full Name"] ?></h2>
            <p><?php echo "Date Of Birth: ".$row["DOB"] ?></p>
            <span><?php echo "Phone Number: " .$row["p_number"] ?></span>
            <br>
            <strong><?php echo "Email: ".$row["user_email"] ?></strong>
            <br>
            <strong><?php echo "Password: ".$row["password"] ?></strong>

            <button onclick="location.href='userEdit.php'">Edit</button>
            <button onclick="location.href='index.php'">Home</button>
        </div>
    </div>

    <?php endforeach;?>
</body>
</html>