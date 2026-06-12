<?php
session_start();
require "dbFunctions/dbconnect.php";
 if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) 
  {
    
    header("Location: userLogin.php?error=login_required");
    exit();
  }

  if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["pay-btn"]))
  {
    $showID=$_POST["show_id"];
    $userID=$_POST["user_id"];
    $seats=$_POST["seats"];
    $amount=$_SESSION["amount"];

    try {
        $query = "INSERT INTO `movie_booking`( `user_id`, `show_id`,`seatNo`, `paidAmount`) 
                VALUES (:userID, :showID, :seats, :amount) ;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":userID",$userID);
        $stmt->bindParam(":showID",$showID);
        $stmt->bindParam(":seats",$seats);
        $stmt->bindParam(":amount",$amount);

        $stmt->execute();
        $pdo=null;
        $stmt=null;
        $_SESSION["success_message"] = "Payment successful!";
        $_SESSION['receipt'] = [
            'userID' => $userID,
            'showID' => $showID,
            'seats' => $_SESSION['selectedSeats'],
            'amount' => $amount
        ];
         header("location:bill.php");
        
    } catch (PDOException $e) {
        die("Payment addin to database is failed" .$e->getMessage());
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
 <div class="payment-container">
  <h2>Payment Details</h2>
   <div class="logos">
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa Logo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="MasterCard Logo">
    </div>

  <form id="paymentForm" action="" method="post">

    <input type="hidden" name="show_id" value="<?= htmlspecialchars($_SESSION['show_id'] ?? '') ?>">
    <input type="hidden" name="user_id" value="<?= htmlspecialchars($_SESSION['user_id'] ?? '') ?>">
    <input type="hidden" name="seats" value='<?= htmlspecialchars(json_encode($_SESSION['selectedSeats'] ?? [])) ?>'>
    <input type="hidden" name="amount" value="<?= htmlspecialchars($_SESSION['amount'] ?? '') ?>">


    <label for="cardName">Cardholder Name</label>
    <input type="text" id="cardName" name="cardName" placeholder="John Doe" required />

    <label for="cardNumber">Card Number</label>
    <input type="number" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" maxlength="16" minlength="10" />

    <label for="expiry">Expiry Date (MM/YY)</label>
    <input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5" required />

    <label for="cvv">CVV</label>
    <input type="number" id="cvv" name="cvv" placeholder="123" maxlength="4" required />

    <button type="submit" class="btn-pay" name="pay-btn">Pay Now</button>
  </form>
</div>
</body>
</html>