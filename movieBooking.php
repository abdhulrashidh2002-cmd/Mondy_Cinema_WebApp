<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location:userLogin.php?error=login_need");
    exit();
}
$showsByDate = [];
require "dbFunctions/functions.php";
$movies = getMovie();

if (isset($_GET['movieID'])) 
{
    $id = $_GET['movieID'] ?? null;

    $shows = getscreenTime($id);
     $showsByDate = [];
    foreach ($shows as $st) {
        $showsByDate[$st['screenDate']][] = $st['screenTime'];
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST")
{
 $_SESSION["movieID"]=$_POST["movieID"];
 $_SESSION["showDate"] = $_POST["showDate"];
$_SESSION["showTime"] = $_POST["showTime"];
 
 header("location: seatPick.php");
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Booking</title>
    <link rel="stylesheet" href="css/booking.css">
    <script src="js/booking.js" defer></script>
</head>
<body>
    <div class="form-wrapper">
        <div class="form-inner">
        <form action="" method="get">
             <h3>🎬 Movie Booking </h3> 
            <div class="form-group">
                <label for="movie">Select Movie</label>
                <div class="movie-container">
                <?php foreach($movies as $row): ?>
                     <button type="submit" 
                                name="movieID" 
                                value="<?= $row['movie_id'] ?>" 
                                class="movie-option">
                            <?= $row['movieName'] ?>
                        </button>
                <?php endforeach; ?>
            </div>

            
            </div>
         </form>
            
         <form action="" method="post">
            <?php if (!empty($showsByDate)): ?>
                <h3>Select Show Time & Date.</h3>

            <div class="form-group">
                <label for="showDate">Select Date</label>
                <div class="movie-container" id="dateContainer">
                    <?php foreach ($showsByDate as $date => $times): ?>
                        <button type="button"  
                                class="date-button"
                                data-times='<?= json_encode($times) ?>'>
                            <?= $date ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

        <div class="form-group">
            <label for="showTime">Select Time</label>
            <div class="movie-container" id="timeContainer">
               
            </div>
        </div>

        <input type="hidden" name="showDate" id="showDate">
        <input type="hidden" name="showTime" id="showTime">
        <input type="hidden" name="movieID" value="<?= htmlspecialchars($_GET['movieID'] ?? '') ?>">

        <div class="form-group">
            <input type="submit" name="btnNext" value="Next" id="btnNext" style="display:none;">
            
        </div>
        
    <?php endif; ?>
    <button type="button"  class="home-btn" onclick="location.href='index.php'">Home</button>

</form>

         
        </div>
    </div>
</body>
</html>

