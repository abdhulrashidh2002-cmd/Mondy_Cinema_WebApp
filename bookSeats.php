<?php 
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location:userLogin.php?error=login_need");
    exit();
}
require "dbFunctions/functions.php";

$selectedSeats = $_SESSION['selectedSeats'] ?? [];
$show_id = $_SESSION['show_id'] ?? null;
$bookedCount = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $_SESSION["show_id"] = $_POST['show_id'] ?? null;
    $_SESSION["user_id"] = $_POST['user_id'] ?? null;
    $_SESSION["selectedSeats"] = $_POST['seats'] ?? [];

    //intialized for easy use in html
    $selectedSeats = $_SESSION["selectedSeats"];
    $show_id = $_SESSION["show_id"];
    $user_id = $_SESSION["user_id"];
    
    $maxSeats = 120;
    $bookedCount = getSeats_count( $show_id);

    if ($bookedCount + count( $selectedSeats) > $maxSeats) 
    {
    die("Booking failed: Not enough seats available.");
    }

    $alreadyBooked = getBookedSeats( $show_id);
    foreach ( $selectedSeats as $seat) 
    {
    if (in_array($seat, $alreadyBooked, true)) 
    {
        die("Seat $seat is already booked. Please go back and select other seats.");
    }
    }
    
    function getSeatPrice($seatNumber) 
    {
    if ($seatNumber <= 30) return 10;     
    elseif ($seatNumber <= 90) return 8;  
    else return 5;                        
    }

    // for calculate the bill\
    $totalPrice=0;
    foreach($selectedSeats as $seat){
        $totalPrice=$totalPrice+getSeatPrice($seat);
    }
    $_SESSION['amount'] = $totalPrice;

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Summary</title>
    <link rel="stylesheet" href="css/seats.css">
</head>
<body>
    <div class="booking-summary">
        <h2>🎟 Booking Summary</h2>
        <p><strong>User ID:</strong> <?= htmlspecialchars($user_id) ?></p>
        <p><strong>Show ID:</strong> <?= htmlspecialchars($show_id) ?></p>
        <p><strong>Booked Seats:</strong> <span class="highlight"><?= implode(", ", $selectedSeats) ?></span></p>
        <p><strong>Seat Count:</strong> <?= count($selectedSeats) ?></p>
        <p><strong>Total Amount:</strong> $<?= $totalPrice ?></p>

        <form action="payment.php" method="post" >
            <input type="hidden" name="show_id" value="<?= htmlspecialchars($show_id) ?>">
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id) ?>">
            <input type="hidden" name="seats" value="<?= htmlspecialchars(json_encode($selectedSeats)) ?>">
            <input type="hidden" name="amount" value="<?= $totalPrice ?>">

            <button type="submit" class="payment-btn">💳 Proceed to Payment</button>
            <br>
            <button type="button"  class="payment-btn" onclick="location.href='index.php'">Home</button>
        </form>
    </div>
</body>
</html>