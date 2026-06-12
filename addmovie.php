<?php


session_start();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $title=$_POST["title"];
    $duration= $_POST["duration"];
    $language= $_POST["language"];
    $description= $_POST["description"];
    $releaseDate=$_POST["release_date"];
    $trailorLink=$_POST["trailer"];
    $status=$_POST["status"];

     // ✅ Handle file upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) 
    {
            $uploadDir = 'uploads/';
            $originalName = $_FILES['poster']['name'];
            $fileTmpPath = $_FILES['poster']['tmp_name'];

            // ✅ Clean filename
            $posterFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $originalName);
            $destPath = $uploadDir . $posterFileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (!move_uploaded_file($fileTmpPath, $destPath)) {
                die("Failed to move uploaded file.");
            }
    } 
    
    else 
    {
        die("poster upload failed.");
    }
    $poster = $posterFileName;



    if (isset($_FILES['sliderImage']) && $_FILES['sliderImage']['error'] === UPLOAD_ERR_OK) 
    {
            $uploadDir = 'uploads/';
            $originalName = $_FILES['sliderImage']['name'];
            $fileTmpPath = $_FILES['sliderImage']['tmp_name'];

            // ✅ Clean filename
            $sliderFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $originalName);
            $destPath = $uploadDir .  $sliderFileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (!move_uploaded_file($fileTmpPath, $destPath)) {
                die("Failed to move uploaded file.");
            }
    } 
    
    else 
    {
        die("slider image upload failed.");
    }
   $slider = $sliderFileName;

   try {
    require "dbFunctions/functions.php";
    addMovie($title,$duration,$language,$description,$poster,$slider,$releaseDate,$trailorLink,$status);

   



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
    <title>Add movie</title>
    <link rel="stylesheet" href="css/forms.css">
</head>
<body>
    <div class="form-container">
        <h2>Add New Movie</h2>
        <form action="" method="POST" enctype="multipart/form-data">
        
            <div class="form-group">
                <label for="title">Movie Title</label>
                <input type="text" id="title" name="title" placeholder="Enter movie title" required>
            </div>


            <div class="form-group">
                <label for="duration">Duration (minutes)</label>
                <input type="time" id="duration" name="duration" placeholder="e.g. 2.30" required>
            </div>

            

            <div class="form-group">
                <label for="language">Language</label>
                <select name="language" id="language" >
                    <option value="Tamil">Tamil</option>
                    <option value="English">English</option>
                    <option value="Singahala">Singhala</option>
                </select>
                
            </div>

            <div class="form-group">
                <label for="poster">Upload Poster</label>
                <input type="file" id="poster" name="poster" accept="image/*">
            </div>

            <div class="form-group">
                <label for="sliderImage">slider image</label>
                <input type="file" id="sliderImage" name="sliderImage" accept="image/*">
            </div>
            
            <div class="form-group">
                <label for="release_date">Release Date:</label><br>
                <input type="date" id="release_date" name="release_date" required><br><br>
            </div>

            <div class="form-group">
                  <label for="trailer">Trailer Link:</label><br>
                    <input type="url" id="trailer" name="trailer"><br><br>
            </div>

            <div class="form-group">
                 <label for="status">Status:</label><br>
                    <select id="status" name="status">
                    <option value="Upcoming" selected>Upcoming</option>
                    <option value="Now Showing">Now Showing</option>
                    <option value="Archived">Archived</option>
                    </select><br><br>
            </div>
            <div class="form-group">
                <label for="description">Movie Description</label>
                <textarea id="description" name="description" placeholder="Write a short description..."></textarea>
            </div>

          <button type="submit" class="btn-submit">Add Movie</button>
        </form>
  </div>
</body>
</html>