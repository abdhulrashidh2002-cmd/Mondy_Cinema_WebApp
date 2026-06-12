<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/movie.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>
    <div class="top-container" id="top-container">
            <div class="top-navigator">
                <div class="name"><h1>Mondy Cinema</h1></div>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="#">Movies</a>
                    <a href="contact.php">Contact US</a>
                    <button onclick="location.href='movieBooking.php'">BUY TICKETS</button>
                    <button onclick="location.href='userLogin.php'">Login</button>
                    
                </div>
        </div>
        
    </div>

<div class="content-wrapper">
    <?php
    require "dbFunctions/functions.php";
        $result = getALL_movie();

        if(empty($result))
        {
            echo '<div class="Error-content">';
            echo "<p> No Movies Found!!!</p>";
            echo '</div>';
        }
    ?>

    <?php foreach ($result as $row): ?>
        <?php $sid = $row["movie_id"]?>

        <div class="service-card">
            <h2><?= $row["movieName"]?></h2>
            <img src="uploads/<?=$row['moviePoster'] ?>" alt="Movie Poster">
            <p><?php echo "Language: " .$row["language"] ?></p>
            <p><?php echo "Duration: " .$row["duration"] ?></p>
            <p><?php echo "Status: " .$row["movieStatus"] ?></p>
            <p><?php echo "Description: " .$row["description"] ?></p>

            <div class="button-wrapper">
                <button class="buy" onclick="location.href='movieBooking.php'">Buy TICKETS</button>
                <a href="<?= htmlspecialchars($row['trailor']) ?>" target="_blank">
                    <button class="see-trailor">See trailer</button>
                </a>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<!--footer-start-->
<div class="footer-context">
    <div class="company-name-wrapper">
        <h2>Mondy Cinema </h2>
    </div>
    <div class="footer-contact-wrapper">
        <div class="footer-contact-elements">
            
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