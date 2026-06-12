<?php
require "dbFunctions/functions.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];  

    $movieD=getMoviebyID($id);
   

    if($movieD)
    {
        $title=$movieD ["movieName"];
        $language =$movieD ["language"];
        $duration=$movieD ["duration"];
        $poster=$movieD["moviePoster"];
        $slider=$movieD["slidePoster"];
        $description=$movieD["description"];
        $trailor=$movieD["trailor"];
        $status=$movieD["movieStatus"];
        $releaseDate=$movieD["releaseDate"];

        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $title=$_POST["title"];
            $language=$_POST["language"];
            $duration=$_POST["duration"];
            $description=$_POST["description"];
            $trailor=$_POST["trailer"];
            $status=$_POST["status"];
            $releaseDate=$_POST["release_date"];


             if (!empty($_FILES['poster']['name'])) 
            {
                $poster = $_FILES['posterr']['name'];
                move_uploaded_file($_FILES['poster']['tmp_name'], "../uploads/" . $poster);

            } else {
                $poster = $movieD["moviePoster"]; // Assign previous image from databas
            }

             if (!empty($_FILES['sliderImage']['name'])) 
            {
                $slider = $_FILES['sliderImage']['name'];
                move_uploaded_file($_FILES['sliderImage']['tmp_name'], "../uploads/" . $poster);

            } else {
                $slider = $movieD["slidePoster"]; // Assign previous image from databas
            }

             updateMovie($id,$title,$language,$duration,$description,$trailor,$status,$releaseDate,$poster,$slider);
                header("location:adminDashboard.php");
        }
       
    }
    
}
else{
    echo "id not get";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit movie details</title>
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="form-container">
        <h2>Update-Movie</h2>
        <form action="" method="POST" enctype="multipart/form-data">
        
            <div class="form-group">
                <label for="title">Movie Title</label>
                <input type="text" id="title" name="title"
                value="<?=htmlspecialchars($title ?? '')?>" placeholder="Enter movie title" required>
            </div>


            <div class="form-group">
                <label for="duration">Duration (minutes)</label>
                <input type="time" id="duration" name="duration"
                value="<?= htmlspecialchars($duration ?? '')?>" placeholder="e.g. 2.30" required>
            </div>

            

            <div class="form-group">
                <label for="language">Language</label>
                <select name="language" id="language"  >
                    <option value="Tamil" <?= htmlspecialchars($language === "Tamil") ? 'selected' : '' ?>>Tamil</option>
                    <option value="English" <?= htmlspecialchars($language === "English") ? 'selected' : '' ?>>English</option>
                    <option value="Singahala" <?= htmlspecialchars($language === "Singhala") ? 'selected' : '' ?>>Singhala</option>
                </select>
                
            </div>

            <div class="form-group">
                <label for="poster">Upload Poster</label>
                <input type="file" id="poster" name="poster" accept="image/*">
                <?php if (!empty($poster)): ?>
                    <p>Current poster: <img src="uploads/<?= htmlspecialchars($poster) ?>" alt="Poster" height="80"></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="sliderImage">slider image</label>
                <input type="file" id="sliderImage" name="sliderImage" accept="image/*">
                <?php if (!empty($poster)): ?>
                    <p>Current poster: <img src="uploads/<?= htmlspecialchars($slider) ?>" alt="Poster" height="80"></p>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="release_date">Release Date:</label><br>
                <input type="date" id="release_date" name="release_date"
                value="<?= htmlspecialchars($releaseDate ?? '')?>" required><br><br>
            </div>

            <div class="form-group">
                  <label for="trailer">Trailer Link:</label><br>
                    <input type="url" id="trailer" name="trailer" value="<?= htmlspecialchars($trailor ?? '')?>"><br><br>
            </div>

            <div class="form-group">
                 <label for="status">Status:</label><br>
                    <select id="status" name="status">
                    <option value="Upcoming" <?=htmlspecialchars($status=='Upcoming' ? 'selected' : '') ?>>Upcoming</option>
                    <option value="Now Showing" <?=htmlspecialchars($status=='Now Showing' ? 'selected' : '') ?>>Now Showing</option>
                    <option value="Archived" <?=htmlspecialchars($status=='Archived' ? 'selected' : '') ?>>Archived</option>
                    </select><br><br>
            </div>
            <div class="form-group">
                <label for="description">Movie Description</label>
                <textarea id="description" name="description"  placeholder="Write a short description...">
                    <?= htmlspecialchars($description ?? '')?>
                </textarea>
            </div>

          <button type="submit" class="btn-submit">Add Movie</button>
        </form>
  </div>
</body>
</html>