<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location:userLogin.php?error=login_need");
    exit();
}
$movieID = $_SESSION["movieID"];
$showDate =  $_SESSION["showDate"] ;
$showTime = $_SESSION["showTime"] ;
$userID = $_SESSION["user_id"];


if(!$movieID || !$showDate || !$showTime)
{
   header("Location: movieBooking.php");
    exit(); 

}

require "dbFunctions/dbconnect.php";
require "dbFunctions/functions.php";
$stmt = $pdo->prepare("SELECT show_id FROM screening WHERE movie_id = ? AND screenDate = ? AND screenTime = ?");
$stmt->execute([$movieID, $showDate, $showTime]);
$show = $stmt->fetch(PDO::FETCH_ASSOC);
$showID = $show['show_id'];
$_SESSION['show_id'] = $showID;

$bookedSeats = getBookedSeats($showID);
$bookedSeats_count = getSeats_count($showID);
$max_seats = 120;

$remainingSeats = $max_seats-$bookedSeats_count;




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style/seats.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Seats</title>
    <link rel="stylesheet" href="css/seats.css">
</head>
<body>
    <h2>Select Your Seats</h2>
    

    <?php if ($remainingSeats <= 0): ?>
        <p>All seats are booked for this show.</p>
    <?php endif; ?>

    <div class="cinema-screen">
        🎥 CINEMA SCREEN
    </div>

    <form method="post" action="bookSeats.php">
        <input type="hidden" name="show_id" value="<?= htmlspecialchars($showID) ?>">
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($userID) ?>">

        <table class="seat-map">
            <?php
            $no = 1;
            $bookedSeats = getBookedSeats($showID);

            for ($r = 0; $r < 8; $r++) {
                echo "<tr>";
                for ($c = 0; $c < 15; $c++) {
                    if (in_array($no, $bookedSeats, true)) {
                        // Booked seat
                        echo "<td class='seat booked'>$no<br><input type='checkbox' disabled></td>";
                    } else {
                        // Available seat
                        echo "<td class='seat available'>$no<br><input type='checkbox' name='seats[]' value='$no'></td>";
                    }
                    $no++;
                }
                echo "</tr>";
            }
            ?>
        </table>

        <input type="submit" value="Book Selected Seats" class="btn-book">
        <button type="button"  class="btn-book" onclick="location.href='movieBooking.php'">Back</button>
    </form>
</body>

</html>