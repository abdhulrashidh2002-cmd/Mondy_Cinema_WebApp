<?php
session_start();
require "dbFunctions/functions.php";
if (!isset($_SESSION['receipt'])) {
    echo "No receipt found. Please make a payment first.";
    exit;
}

$receipt = $_SESSION['receipt'];
$userID = $receipt['userID'] ?? 'N/A';
$showID = $receipt['showID'] ?? 'N/A';
$amount = $receipt['amount'] ?? 'N/A';

$seats = $receipt['seats'] ?? [];
if (!is_array($seats)) {
    $seats = [$seats];
}

$showDetails = getShowdeatailsbyID($showID);


$movieName = $showDetails['movieName'] ?? 'N/A';
$screenDate = $showDetails['screenDate'] ?? 'N/A';
$screenTime = $showDetails['screenTime'] ?? 'N/A';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
   <link rel="stylesheet" href="css/bill.css">
</head>
<body>
      

<div class="receipt">
    <h2>🎫 Booking Receipt</h2>
    <p><strong>User ID:</strong> <?= htmlspecialchars($userID) ?></p>
    <p><strong>Movie:</strong> <?= htmlspecialchars($movieName) ?></p>
    <p><strong>Show Date:</strong> <?= htmlspecialchars($screenDate) ?></p>
    <p><strong>Show Time:</strong> <?= htmlspecialchars($screenTime) ?></p>
      <p><strong>Seats:</strong> <?php echo !empty($seats) ? htmlspecialchars(implode(', ', $seats)) : 'None'; ?></p>
    <p><strong>Total Paid:</strong> $<?= htmlspecialchars($amount) ?></p>

    <button onclick="window.print()">
        🖨 Print / Save as PDF
    </button>
    <br>
    <button>
        <a href="index.php">Home</a>
    </button>
</div>

</body>
</html>
