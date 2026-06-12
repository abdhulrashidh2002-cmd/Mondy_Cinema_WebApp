<?php
    session_start();

    require_once "dbFunctions/functions.php";
    $movieNames= getMovie();

    
   if($_SERVER["REQUEST_METHOD"]=="POST")
   {
    $movieID = $_POST["movieID"];
    $showDate = $_POST["showDate"];
    $showTime = $_POST["showTime"];

    addShow($movieID,$showDate,$showTime);
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD Shows</title>
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="form-container">
        <h2>ADD SHOWS</h2>
        <form class="signup-form" action="" method="post">

            <div class="form-group">
                <label for="id">Select Movie</label>
                <select name="movieID" id="movieID">
                    <?php foreach($movieNames as $row): ?>
                    <option value="<?= $row['movie_id'] ?>"> <?= $row['movieName'] ?> </option>
                    <?php endforeach ?>
                </select>
                
            </div>
            
            <div class="form-group">
                <label for="show_date">Show Date</label>
                <input type="date" id="showDate" name="showDate" required>
                
            </div>
            
            <div class="form-group">
                <label for="show_time">Show Time</label>
                <input type="time" id="showTime" name="showTime" required>
                
            </div>


            <button type="submit" class="submitBtn">ADD</button>
        </form>


        

    </div>
</body>
</html>