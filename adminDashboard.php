<?php
session_start();



// Redirect if not logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location:adminlogin.php?error=admin_only");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/admin.css">
  <script src="js/change_tab.js" defer></script>
 
</head>
<body>

  <div class="topbar">
    
    <div class="logo">🎬 <span>Mondy-Cinema</span> Admin</div>

    
    <div class="search-box">
      <input type="text" placeholder="Search movies...">
    </div>

    
    <div class="top-actions">
      <button class="btn-add" onclick="location.href='addmovie.php'">+ Add Movie</button>
      <button class="btn-add" onclick="location.href='addShow.php'">+ Manage Shows</button>
      <div class="icon">🔔</div>
      
    </div>
  </div>


  <h2>Manage Content</h2>
      <!-- Tabs -->
  <div class="tabs">
    <button class="tab-button" data-tab="showing">Now Showing-movies</button>
    <button class="tab-button" data-tab="upComing">Up Coming-movies</button>
    <button class="tab-button" data-tab="messages">user-Messages</button>
    <button class="tab-button" data-tab="bookings">user-Bookings</button>
    <button class="tab-button" data-tab="shows">Shows</button>
    



  </div>

  
 
  

<div id="showing" class="content-section">
  <div class="table-container">
    <table>
      <thead>
          <tr>
            <th>Movie ID</th>
            <th>Title</th>
            <th>Released Date</th>
            <th>Language</th>
            <th>Duration</th>
            <th>Poster</th>
            <th>Slider</th>
            <th>Trailor link</th>
             <th>Description</th>
             <th>Action</th>
          </tr>
      </thead>

      <tbody>
   
        <?php
        require_once "dbFunctions/functions.php";
         $movieDetails=getMovie();
            foreach ($movieDetails as $movie) {
              echo "<tr>";
                echo "<td>";
                echo $movie ["movie_id"];
                echo "</td>";
                echo "<td>";
                echo $movie ["movieName"];
                echo "</td>";
                echo "<td>";
                echo $movie ["releaseDate"];
                echo "</td>";
                echo "<td>";
                echo $movie ["language"];
                echo "</td>";
                echo "<td>";
                echo $movie ["duration"];
                echo "</td>";
                echo "<td>";
                echo $movie ["moviePoster"];
                echo "</td>";
                echo "<td>";
                echo $movie ["slidePoster"];
                echo "</td>";
                echo "<td>";
               echo $movie ["trailor"];
                echo "</td>";
                echo "<td>";
               echo $movie ["description"];
                echo "</td>";
                echo "<td>";
                echo "<button class='edit-button' onclick=\"location.href='editMovie.php?id={$movie['movie_id']}'\">Edit</button>";

                echo "<button class='edit-button' onclick=\"location.href='deleteMovie.php?id={$movie['movie_id']}'\">Deelete</button>";



                echo "</td>";

              echo "</tr>";
            }

         ?>
      </tbody>

     </table>
  </div>
</div>

<div id="upComing" class="content-section">
    <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Movie ID</th>
              <th>Title</th>
              <th>Release Date</th>
              <th>Language</th>
              <th>Duration</th>
              <th>Poster</th>
              <th>Slider</th>
              <th>Trailor link</th>
              <th>Description</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <?php
              require_once "dbFunctions/functions.php";
              $upcomingMovies=upcomingMovie();

              foreach($upcomingMovies as $row)
              {
              echo "<tr>";
                echo "<td>";
                echo $row ["movie_id"];
                echo "</td>";
                echo "<td>";
                echo $row ["movieName"];
                echo "</td>";
                echo "<td>";
                echo $row ["releaseDate"];
                echo "</td>";
                echo "<td>";
                echo $row ["language"];
                echo "</td>";
                echo "<td>";
                echo $row ["duration"];
                echo "</td>";
                echo "<td>";
                echo $row ["moviePoster"];
                echo "</td>";
                echo "<td>";
                echo $row ["slidePoster"];
                echo "</td>";
                echo "<td>";
                echo $row ["trailor"];
                echo "</td>";
                echo "<td>";
                echo $row ["description"];
                echo "</td>";
                echo "<td>";
                echo "<button class='edit-button' onclick=\"location.href='editMovie.php?id={$row['movie_id']}'\">Edit</button>";

                echo "<button class='edit-button' onclick=\"location.href='deleteMovie.php?id={$row['movie_id']}'\">Deelete</button>";



                echo "</td>";

              echo "</tr>";
              }

            ?>
          </tbody>
        </table>
    </div>
</div>

<div id="messages" class="content-section">
    <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Message ID</th>
              <th>Name </th>
              <th>Email </th>
              <th>P.Number</th>
              <th>Message</th>
              
            </tr>
          </thead>

          <tbody>
            <?php
              require_once "dbFunctions/functions.php";
              $messages= getMessages();

              foreach($messages as $row)
              {
                echo "<tr>";
                  echo "<td>";
                  echo $row ["m_id"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["Name"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["Email"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["pNumber"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["Message"];
                  echo "</td>";
                echo "</tr>";
              }

            ?>
          </tbody>
        </table>
    </div>
</div>

<div id="bookings" class="content-section">
  <div class="table-container">
    <table>
      <thead>
          <tr>
            <th>Booking ID</th>
            <th>User ID</th>
            <th>Show ID</th>
            <th>Booked Date</th>
            <th>Seats Booked</th>
            <th>Amount Paid</th>
            
          </tr>
      </thead>

      <tbody>
   
        <?php
        require_once "dbFunctions/functions.php";
         $bookings=getBookings();
            foreach ($bookings as $movie) {
              echo "<tr>";
                echo "<td>";
                echo $movie ["bookingId"];
                echo "</td>";
                echo "<td>";
                echo $movie ["user_id"];
                echo "</td>";
                echo "<td>";
                echo $movie ["show_id"];
                echo "</td>";
                echo "<td>";
                echo $movie ["bookedDate"];
                echo "</td>";
                echo "<td>";
                echo $movie ["seatNo"];
                echo "</td>";
                echo "<td>";
                echo $movie ["paidAmount"];
                echo "</td>";
                
              echo "</tr>";
            }

         ?>
      </tbody>

     </table>
  </div>
</div>

<div id="shows" class="content-section">
    <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Show ID</th>
              <th>Screen Date </th>
              <th>Screen time </th>
              <th>Movie ID</th>
              <th>Action</th>
              
            </tr>
          </thead>

          <tbody>
            <?php
              require_once "dbFunctions/functions.php";
              $shows= getShows();

              foreach($shows as $row)
              {
                echo "<tr>";
                  echo "<td>";
                  echo $row ["show_id"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["screenDate"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["screenTime"];
                  echo "</td>";
                  echo "<td>";
                  echo $row ["movie_id"];
                  echo "</td>";
                   echo "<td>";
                   echo "<button class='edit-button' onclick=\"location.href='deleteShows.php?id={$row['show_id']}'\">Deelete</button>";
                  echo "</td>";
                
                echo "</tr>";
                 
              }

            ?>
          </tbody>
        </table>
    </div>
</div>

</body>
</html>
