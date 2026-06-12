<?php 
session_start();
    if($_SERVER["REQUEST_METHOD"]="POST" && (isset($_POST["btnMessage"])))
    {
        $name = $_POST["YourName"];
        $email= $_POST["YourEmail"];
        $number=$_POST["number"];
        $message=$_POST["YourMessage"];

        try {
            require_once "dbFunctions/dbconnect.php";

            $query="INSERT INTO `messages`( `Name`, `Email`, `pNumber`, `Message`) 
                    VALUES (:name, :email, :number, :message) ;";

            $stmt=$pdo->prepare($query);

            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":number",$number);
            $stmt->bindParam(":message", $message);

            $stmt->execute();
            $pdo=null;
            $stmt=null;
             
            $_SESSION["success_message"] = "message sent successfully";
            header("location:index.php");
            exit();

        } catch (PDOException $e) {
           die("Query failed " .$e->getMessage());
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact </title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/footer.css">
    
</head>
<body>
    <div class="top-wrapper">
        <div class="top-navigator">
            <div class="name"><h1>Mondy Cinema</h1></div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="movie.php">Movies</a>
                <a href="#">Contact US</a>
                <button onclick="location.href='movieBooking.php'">BUY TICKETS</button>
            
            </div>
        </div>
    </div>
    <div class="note">
        <h1>Whether you are a movie distributor, an aspiring 
            producer or looking to advertise your brand at our 
            cinemas, or simply feedback on your experience, 
            we would love to hear from you.</h1>
    </div>

    <section class="contact-body">
        <div class="contact-inner">
            <div class="inner-left-contact">
                <div class="left-content-top">
                    <span>// contact details</span>
                    <h1>Contact us</h1>
                    Give us a call or drop by anytime, we endeavour to answer all enquiries within 24 hours on business days.
                     We will be happy to answer your questions.
                </div>
                <div class="left-content-down">
                    <div class="left-icon">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <div class="left-content">
                        <h4>Our Address:</h4>
                        335,Singhapura Paragahadeniya Weuda
                    </div>
                </div>
                <div class="left-content-down">
                     <div class="left-icon">
                        <i class="fa-solid fa-envelope"></i>
                     </div>
                    <div class="left-content">
                        <h4>Our Mailbox:</h4>
                        mondycinema@gmail.com
                    </div>
                </div>
                <div class="left-content-down">
                     <div class="left-icon">
                        <i class="fa-solid fa-phone-volume"></i>
                     </div>
                    <div class="left-content">
                        <h4>Our Phone:</h4>
                        +94 765 669 093
                    </div>
                </div>
            </div>
            <div class="inner-left-contact">
                <div class="form-container">
                    <h1>Contact US</h1>
                    
                    <form action="" method="post">
                        <label for="name">Your Name</label>
                        <input type="text" name="YourName" placeholder="Enter Your FUllName" Required>
                            <br>

                        <label for="email">your Email</label>
                        <input type="text" name="YourEmail" placeholder="Enter Your Email" Required>
                            <br>
                        <label for="number">Phone Number</label>
                        <input type="number" name="number" placeholder="Enter Phone Number" required>
                        <br>

                        <label for="message">Your Message</label>
                        <input  class= "message-form" type="text" name="YourMessage" placeholder="Your Message" Required>
                            <br>

                        <input class="button-message" type="submit" name="btnMessage" value="SEND MESSAGE">
                   
                   
                    </form>
                
                </div>
            </div>
        </div>

    
    </section>


    <!--footer-start-->
<div class="footer-context">
    <div class="company-name-wrapper">
        <h2>Mondy Cinema </h2>
    </div>
    <div class="footer-contact-wrapper">
        <div class="footer-contact-elements">
             <i class="fa-solid fa-address-card"></i>
            <h5>
                335, Singhapura Paragahadeniya Weuda..
            </h5>
            <h6>Our Address</h6>
        </div>
        <div class="footer-contact-elements">
            
            <h5>
                mondycinema@gmail.com
            </h5>
            <h6>Our Mailbox</h6>
        </div>
        <div class="footer-contact-elements">
            
            <h5>
                +94 76 569 093
            </h5>
            <h6>Our Phone</h6>
        </div>
    </div>
    <div class="footer-nav-wrapper">
        <ul>
            <li>
                <a href="index.php">HOME</a>
            </li>
            <li>
                <a href="movies.php">MOVIES</a>
            </li>
            <li>
                <a href="contact.php">CONTACT</a>
            </li>
            
        </ul>
    </div>
    <div class="footer-rights-wrapper">
        <p>Copyright © 2025 ocean byte IT solution by OceanThemes. All Rights Reserved.</p>
    </div>
    
</div>
<!--footer-end-->

</body>
</html>