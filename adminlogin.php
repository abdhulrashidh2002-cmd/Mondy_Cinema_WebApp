



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form class="signup-form" action="" method="post">

            <div class="form-group">
                <label for="id">Enter ID</label>
                <input type="text" id="id" name="id" required>
                
            </div>
            
            <div class="form-group">
                <label for="Email">Email</label>
                <input type="text" id="email" name="email" required>
                
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                
            </div>


            <button type="submit" class="submitBtn">Login</button>
        </form>


        <?php
        session_start();
        require 'dbFunctions/dbconnect.php';


        if ($_SERVER["REQUEST_METHOD"] === "POST") 
        {
                $id=$_POST["id"];
                $email = $_POST["email"];
                $password = $_POST["password"];

            try {
                //check admin table
                $sql="SELECT * FROM `admin` WHERE Admin_id= :id AND Admin_email= :email AND Admin_password=:password";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $password);
       

                    $stmt->execute();

                    if ($stmt->rowCount() === 1) {
                        // Login successful
                        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_email'] = $email;
                        $_SESSION['admin_id'] = $id; 
                        
                        $_SESSION["success_message"] = "Welcome admin!";
                        header("location: adminDashboard.php");
                        exit();

                    
                    }
                    } catch (Throwable $th) {
                    // In production, log errors instead of showing them
                    error_log("Login error: " . $th->getMessage());
                    header("Location: login.php");
                    exit();
                }
        }
        ?>

    </div>
</body>
</html>