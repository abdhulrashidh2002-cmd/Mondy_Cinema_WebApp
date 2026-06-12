<?php
session_start();
$userID = $_SESSION['user_id'] ?? null;

if (!$userID) {
   
    header("Location:userLogin.php?error=login_need");
    exit();
}
require "dbFunctions/functions.php";
$info = getUser($userID);

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["upd-btn"]))
{
            $email=$_POST["email"];
            $password=$_POST["password"];
            $name=$_POST["name"];
            $dob=$_POST["dob"];
            $pnumber=$_POST["pNumber"];
            
           
           


        if (!empty($_FILES['profile']['name'])) 
        {
   
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

           
            $profile = time() . "_" . basename($_FILES['profile']['name']);

    
            if (!move_uploaded_file($_FILES['profile']['tmp_name'], $uploadDir . $profile)) {
                $profile = $info["profile"]; // fallback if upload failed
            }

        } else 
        {
            $profile = $info["profile"]; 
        }


            

            updateUser($userID,$email,$password,$name,$dob,$pnumber,$profile);
                header("location:profile.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Details</title>
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
<?php foreach ($info as $row):?>
    <div class="form-container">
        <h2>Sign UP</h2>
        <p><span style="color:red;"></span>Update the required details</p>
        <br>
        <strong>Keep your new email and password safe for future logins.</strong>
        <form class="signup-form" action="" method="post" enctype="multipart/form-data">
       
            <div class="form-group">
                    <span style="color:red;">*</span>
                <label for="email">Email</label>
                <input type="text" id="email" name="email" required value="<?= $row["user_email"]?>">
                
            </div>
            
            <div class="form-group">
                    <span style="color:red;">*</span>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required value="<?= $row["password"]?>">
                
            </div>

            <div class="form-group">
                
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= $row["Full Name"]?>">
                
            </div>
            <div class="form-group">
                <label for="dob">Date Of Birth</label>
                <input type="date" id="dob" name="dob" value="<?= $row["DOB"]?>">
                
            </div>
            <div class="form-group">
                <label for="pNumber">Phone Number</label>
                <input type="number" id="pNumber" name="pNumber" value="<?= $row["p_number"]?>" >
                
            </div>
        
            <div class="form-group">
                <label for="profile">Select Profile Picture</label>
                <input type="file" id="profile" name="profile" accept="">
                <?php if (!empty($row["profile"])): ?>
                    <p>Current poster: <img src="uploads/<?= htmlspecialchars($row["profile"]) ?>" alt="Poster" height="80"></p>
                <?php endif; ?>
            </div>


            <button type="submit" class="submitBtn" name="upd-btn">Update Details</button>
        </form>



    </div>
<?php endforeach; ?>
</body>
</html>