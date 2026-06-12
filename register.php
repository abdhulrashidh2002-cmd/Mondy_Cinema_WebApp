<?php
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email=$_POST["email"];
    $password=$_POST["password"];
    $name= !empty($_POST['name']) ? $_POST['name'] : null;
    $dob= !empty($_POST['dob']) ? $_POST['dob'] : null;
    $number= !empty($_POST['pNumber']) ? $_POST['pNumber'] : null;
    
    
    $profile = null;
    if (!empty($_FILES['profile']['name'])) {
        $targetDir = "uploads/"; 
        $fileName = time() . "_" . basename($_FILES["profile"]["name"]);
        $targetFile = $targetDir . $fileName;

        
        if (move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFile)) {
            $profile = $fileName;
        } else {
            die("❌ File upload failed!");
        }
    }

    try {
        require_once "dbFunctions/dbconnect.php";
        $query = "INSERT INTO `user`( `user_email`, `password`, `Full Name`, `DOB`, `p_number`, `profile`) 
        VALUES (:email, :password, :name, :dob, :number, :profile) ;";
        $stmt= $pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password',$password);
        $stmt->bindParam(':name',$name);
        $stmt->bindParam(':dob',$dob);
        $stmt->bindParam(':number',$number);
        $stmt->bindParam(':profile',$profile);

        $stmt->execute();

        $pdo=null;
        $stmt=null;
        $_SESSION['success'] = "✅ Registration Successful!";
        header("location:index.php");
        exit();

    } catch (PDOException $e) {
        die("Register failed" .$e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Register</title>
    <link rel="stylesheet" href="css/forms.css">
    
</head>
<body>
    <div class="form-container">
   <h2>Sign UP</h2>
   <p><span style="color:red;">*</span>when you are registering you can provide all details or either you can fill the required field and can submit</p>
   <form class="signup-form" action="" method="post" enctype="multipart/form-data">
       
       <div class="form-group">
            <span style="color:red;">*</span>
           <label for="email">Email</label>
           <input type="text" id="email" name="email" required>
           
       </div>
       
       <div class="form-group">
            <span style="color:red;">*</span>
           <label for="password">Password</label>
           <input type="password" id="password" name="password" required>
           
       </div>

       <div class="form-group">
        
           <label for="name">Full Name</label>
           <input type="text" id="name" name="name">
           
       </div>
       <div class="form-group">
           <label for="dob">Date Of Birth</label>
           <input type="date" id="dob" name="dob">
           
       </div>
       <div class="form-group">
           <label for="pNumber">Phone Number</label>
           <input type="number" id="pNumber" name="pNumber" >
           
       </div>
       <div class="form-group">
           <label for="profile">Select Profile Picture</label>
           <input type="file" id="profile" name="profile">
           
       </div>


       <button type="submit" class="submitBtn">Create Account</button>
       <p>if you have an acoount 
        <a href="userLogin.php">Login</a>
       </p>
   </form>



</div>


</body>
</html>