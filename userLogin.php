<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
   <form class="signup-form" action="" method="post">
       
       <div class="form-group">
           <label for="email">User-Email</label>
           <input type="text" id="email" name="email" required>
          
       </div>
       
       <div class="form-group">
           <label for="password">Password</label>
           <input type="password" id="password" name="password" required>
          
       </div>


       <button type="submit" class="submitBtn">Login -></button>
   </form>

   <p>if you don't have an acoount click here to register  <a href="register.php">Register</a></p>



</div>
<?php
 if($_SERVER["REQUEST_METHOD"]=="POST")
 {
    $useremail=$_POST["email"];
    $password = $_POST["password"];

    require "dbFunctions/dbconnect.php";
    try {
        $query="SELECT `user_id`, `user_email`, `password` FROM `user` WHERE  user_email=:email And password= :password; ";
        $stmt=$pdo->prepare($query);
        $stmt->bindParam(':email', $useremail);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        if ($stmt->rowCount() === 1)
            {
                // Login successful
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION["success"] = "login successfull!";
        
                header("Location:index.php");
                exit();

          
            } 
            else {
            // Login failed
            echo "login Failed enter a valid Username and Password";
            }

    } catch (PDOException $err) {
        die("Login not working.." .$err->getMessage());
    }
 }
?>
</body>
</html>