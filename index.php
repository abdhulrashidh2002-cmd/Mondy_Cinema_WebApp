<?php
    session_start();
    require_once "dbFunctions/functions.php";

    $movies= getALL_movie();
   $slidePosters= [];

   if ($movies) 
    {
     $slidePosters = array_column($movies, 'slidePoster'); 

        
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/footer.css">
    <script src="js/index.js" defer></script>
    <script src="https://kit.fontawesome.com/eb215731b6.js" crossorigin="anonymous"></script>

</head>
<body>
   <?php if (isset($_SESSION['success'])): ?>
    <div id="successMsg" style="
        background-color: #d4edda;
        color: #15862fff;
        padding: 10px;
        border-radius: 5px;
        width: fit-content;
        margin: 10px auto;
        text-align: center;
        font-weight: bold;
    ">
        <?= $_SESSION['success']; ?>
    </div>
    <script>
        setTimeout(function(){
            document.getElementById('successMsg').style.display = 'none';
        }, 4000);
    </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="top-container" id="top-container"
     data-slide='<?= htmlspecialchars(json_encode($slidePosters), ENT_QUOTES, 'UTF-8') ?>'>

        
        <div class="top-navigator">
            <div class="name"><h1>Mondy Cinema</h1></div>
            <div class="nav-links">
                <a href="#">Home</a>
                <a href="movie.php">Movies</a>
                <a href="contact.php">Contact US</a>
                <button onclick="location.href='movieBooking.php'">BUY TICKETS</button>
                <a href="profile.php" title="Go to Profile">
                <i class="fa-solid fa-user" style="font-size: 26px;"></i>
                </a>
            </div>
        </div>
        
    </div>

    <div class="now-showing">
        <h3>Now Showing</h3>
     <div class="scroll-content">
        <?php
        require_once "dbFunctions/functions.php";

        $nowShowing = getMovie();

        if (!empty($nowShowing)) {
        foreach ($nowShowing as $movie): ?>
            
            <div class="details-container">
                <div class="poster-wrapper">
                    <img src="uploads/<?= htmlspecialchars($movie['moviePoster']) ?>" 
                         alt="<?= htmlspecialchars($movie['movieName']) ?>" 
                         >
                </div>
                <div class="details-wrapper">
                    <h2><?= htmlspecialchars($movie['movieName']) ?></h2>
                    <p><strong></strong> <?= htmlspecialchars($movie['language']) ?></p>
                    <p><strong></strong> <?= htmlspecialchars($movie['movieStatus']) ?></p>
                    <p><strong></strong> <?= htmlspecialchars($movie['duration']) ?></p>
                    
                </div>
                <div class="button-wrapper">
                    <button class="buy" onclick="location.href='movieBooking.php'">Buy TICKETS</button>
                    <a href="<?= htmlspecialchars($movie['trailor']) ?>" target="_blank">
                        <button class="see-trailor">See trailer</button>
                    </a>
                </div>
            </div>

        <?php endforeach;
        } else {
            echo "<p>No movies are currently showing.</p>";
        }

        
        ?>
    </div>
    <div class="scroll-indicator left">‹</div>
    <div class="scroll-indicator right">›</div>
</div>

<div class="now-showing">
    <h3>Up Coming</h3>
     <div class="scroll-content">
        <?php
        require_once "dbFunctions/functions.php";

        $upcoming = upcomingMovie();

        if (!empty($upcoming)) {
        foreach ($upcoming as $movie): ?>
            
            <div class="details-container">
                <div class="poster-wrapper">
                    <img src="uploads/<?= htmlspecialchars($movie['moviePoster']) ?>" 
                         alt="<?= htmlspecialchars($movie['movieName']) ?>" 
                         >
                </div>
                <div class="details-wrapper">
                    <h2><?= htmlspecialchars($movie['movieName']) ?></h2>
                    <p><strong></strong> <?= htmlspecialchars($movie['language']) ?></p>
                    <p><strong></strong> <?= htmlspecialchars($movie['movieStatus']) ?></p>
                    <p><strong></strong> <?= htmlspecialchars($movie['duration']) ?></p>
                    
                </div>
                <div class="button-wrapper">
                    <span> From: <?=htmlspecialchars($movie['releaseDate']) ?></span>
                    <a href="<?= htmlspecialchars($movie['trailor']) ?>" target="_blank">
                        <button class="see-trailor">See trailer</button>
                    </a>
                </div>
            </div>

        <?php endforeach;
        } else {
            echo "<p>No movies are currently showing.</p>";
        }

        
        ?>
    </div>
    <div class="scroll-indicator left">‹</div>
    <div class="scroll-indicator right">›</div>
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