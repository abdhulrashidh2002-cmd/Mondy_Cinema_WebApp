<?php


function addMovie($title,$duration,$language,$description,$poster,$slider,$releaseDate,$trailorLink,$status)
{
    try {
      require "dbconnect.php";

        $query=" INSERT INTO `movie`(`movieName`, `language`, `duration`, `moviePoster`, `slidePoster`, `description`, `trailor`, `movieStatus`, `releaseDate`) 
                    VALUES (:title, :language, :duration, :poster, :slider, :description, :trailor, :status, :releaseDate);";

        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":title", $title);
        
        $stmt->bindParam(":language", $language);
        $stmt->bindParam(":duration", $duration);
        $stmt->bindParam(":poster", $poster);
        $stmt->bindParam(":slider", $slider);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":trailor", $trailorLink);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":releaseDate", $releaseDate);

        

        $stmt->execute();
        $pdo=null;
        $stmt=null;

        $_SESSION["success_message"] = "Movie added successfully!";
         header("location:adminDashboard.php");
       

    } catch (PDOException $e) {
        die("Query failed " .$e->getMessage());
    }
}

function getMoviebyID($id)
{
    try {
     require "dbconnect.php";
     $query = "SELECT * FROM `movie` WHERE movie_id= :id";

     $stmt = $pdo->prepare ($query);

     $stmt->execute(['id' => $id]);

     $movie = $stmt->fetch(PDO::FETCH_ASSOC); 

     return $movie ?: null;

    } catch (PDOException $e) {
        echo "error here";
       die("Database Error!!!!!!!" . $e->getMessage());
    }
}

function updateMovie($id,$title,$language,$duration,$description,$trailor,$status,$releaseDate,$poster,$slider)
{
    require "dbconnect.php";

    try {
       
        $query = "UPDATE `movie` 
                SET `movieName`=:title,
                `language`=:language,
                `duration`=:duration,
                `moviePoster`=:poster,
                `slidePoster`=:slider,
                `description`=:description,
                `trailor`=:trailor,
                `movieStatus`=:status,
                `releaseDate`= :releaseDate
                WHERE movie_id=:id ";


            

             $stmt = $pdo->prepare($query);

        $stmt->execute([
            'title'      => $title,
            'language'   => $language,
            'duration'   => $duration,
            'poster'   => $poster,
            'slider'   => $slider,
            'description'   => $description,
            'trailor'   => $trailor,
            'status'   => $status,
            'releaseDate'   => $releaseDate,
            'id'   => $id
            
            
        ]);

        return $stmt->rowCount(); // Number of affected rows

    } catch (PDOException $e) {
        die("Database Error!!!!!!! " . $e->getMessage());
    }
}

function getMovie()
{
    $movieDetails = null;


    try {
     
      
    $pdo = require "dbconnect.php";
    $query = "SELECT * FROM `movie` WHERE movieStatus='Now Showing' ;";
    $stmt = $pdo->prepare ($query);

    $stmt->execute();

    $movieDetails= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

    return $movieDetails;

    } catch (PDOException $e) {
       die("Database Error!!!!!!!" . $e->getMessage());
    }
}

function upcomingMovie()
{
    $upcomingMovies=null;
    
    try {
        $pdo = require "dbconnect.php";

        $query="SELECT * FROM `movie` WHERE movieStatus='upComing' ;";

        $stmt = $pdo->prepare($query);
        $stmt->execute();

        $upcomingMovies=$stmt->fetchAll(PDO::FETCH_ASSOC);

        return $upcomingMovies;

    } catch (PDOException $err) {
       die("Database Error!!!!!!!" . $err->getMessage());
    }
}



function deleteMovie($id)
{
    require "dbconnect.php";

    try {
     

     $query = "DELETE FROM `movie` WHERE movie_id=:id";


     $stmt = $pdo->prepare ($query);

     $stmt->execute([':id'=>$id]);

     $result= $stmt->rowCount();

    

     return $result;
            

    } catch (PDOException $e) {
         error_log("Delete failed: " . $e->getMessage());
    }
}

function getALL_movie()
{
    $movies = null;


    try {
     
      require "dbconnect.php";
     $query = "SELECT * FROM `movie` ;";


     $stmt = $pdo->prepare ($query);

     $stmt->execute();

     $movies= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

     return $movies;

    } catch (PDOException $e) {
       die("movie not found!!!!!!!" . $e->getMessage());
    }
}

function addShow($movieID,$showDate, $showTime)
{
    try {
      require "dbconnect.php";

        $query="INSERT INTO `screening`( `screenDate`, `screenTime`,`movie_id`)
                 VALUES(:showDate, :showTime, :movieID); ";

        $stmt = $pdo->prepare($query);

        $stmt->bindParam(":showDate", $showDate);
        
        $stmt->bindParam(":showTime", $showTime);

        $stmt->bindParam(":movieID", $movieID);
       

        

        $stmt->execute();
        $pdo=null;
        $stmt=null;

        $_SESSION["success_message"] = "show added successfully!";
         header("location:adminDashboard.php");
       

    } catch (PDOException $e) {
        die("Query failed- show adding failed"  .$e->getMessage());
    }
}

function getscreenTime($id)
{
    try {
        require "dbFunctions/dbconnect.php";
        $query = "SELECT  `screenDate`, `screenTime` FROM `screening` WHERE movie_id=:id ;" ;
        $stmt= $pdo->prepare($query);
        $stmt->execute([':id'=>$id]);
         $showTimes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $showTimes;

        

    } catch (PDOException $e) {
        die("cannot find any shows" . $e->getMessage());
    }
}

function getshowTimes($date)
{
    try {
        require "dbFunctions/dbconnect.php";
        $query = "SELECT  `screenDate`, `screenTime` FROM `screening` WHERE screenDate=:date ;" ;
        $stmt= $pdo->prepare($query);
        $stmt->execute([':date'=>$date]);
         $showTimes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $showTimes;

        

    } catch (PDOException $e) {
        die("cannot find any shows" . $e->getMessage());
    }
}
function getSeats_count($showID)
{
    try {
        require "dbFunctions/dbconnect.php";
        $query = "SELECT COUNT(*) FROM movie_booking WHERE show_id =:movieID ;";
        $stmt=$pdo->prepare($query);
        $stmt->execute([':movieID'=>$showID]);

        $seats = $stmt->fetch(PDO::FETCH_ASSOC);
       return isset($seats['total']) ? (int)$seats['total'] : 0;

    } catch (PDOException $e) {
        die("seta selection failed " .$e->getMessage());
    }
}
function getBookedSeats($showID)
{
    try {
        require "dbconnect.php";
        $query="SELECT seatNo FROM movie_booking WHERE show_id = :showID ;";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':showID' => $showID]);
        $seat= $stmt->fetchAll(PDO::FETCH_COLUMN);

        $bookedSeats = [];

        foreach ($seat as $row) {
           
            $seats = json_decode($row, true);
            if (is_array($seats)) {
                foreach ($seats as $s) {
                    $bookedSeats[] = (int)$s;
                }
            }
        }
         return $bookedSeats;
        
    } catch (PDOException $e) {
        die("Fetching booked seats failed: " . $e->getMessage());
    }
}

function getShowdeatailsbyID($showID)
{
    require "dbFunctions/dbconnect.php";
    $query = " SELECT s.screenDate, s.screenTime, s.movie_id, m.movieName
                FROM screening s
                JOIN movie m ON s.movie_id = m.movie_id
                WHERE s.show_id = :showID";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':showID' => $showID]);
    $details=$stmt->fetch(PDO::FETCH_ASSOC);
    return $details;


}

function getMessages()
{
    
    try {
     
      require "dbFunctions/dbconnect.php";
     $query = "SELECT * FROM `messages` ;";


     $stmt = $pdo->prepare ($query);

     $stmt->execute();

     $messages= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

     return $messages;

    } catch (PDOException $e) {
       die("message finding failed!!!!!!!" . $e->getMessage());
    }
}

function getUser($userID)
{
    
    try {
     
      require "dbFunctions/dbconnect.php";
     $query = "SELECT * FROM `user` WHERE user_id=:userID ;";


     $stmt = $pdo->prepare ($query);
    $stmt->execute([':userID' => $userID]);
     $stmt->execute();

     $details= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

     return $details;

    } catch (PDOException $e) {
       die("message finding failed!!!!!!!" . $e->getMessage());
    }
}

function updateUser($userID, $email, $password, $name, $dob, $pnumber, $profile)
{
    require "dbconnect.php";

    try {
        $query = "UPDATE `user` 
                  SET `user_email` = :email,
                      `password` = :password,
                      `Full Name` = :name,
                      `DOB` = :dob,
                      `p_number` = :number,
                      `profile` = :profile
                  WHERE user_id = :id";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'email'    => $email,
            'password' => $password,
            'name'     => $name,
            'dob'      => $dob,
            'number'   => $pnumber,
            'profile'  => $profile,
            'id'       => $userID
        ]);

        return $stmt->rowCount();

    } catch (PDOException $e) {
        die("Database Error!!!!!!! " . $e->getMessage());
    }
}

function getBookings()
{
    
    try {
     
      require "dbFunctions/dbconnect.php";
     $query = "SELECT * FROM `movie_booking` ;";


     $stmt = $pdo->prepare ($query);

     $stmt->execute();

     $bookings= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

     return $bookings;

    } catch (PDOException $e) {
       die("message finding failed!!!!!!!" . $e->getMessage());
    }
}
function getShows()
{
    
    try {
     
      require "dbFunctions/dbconnect.php";
     $query = "SELECT * FROM `screening` ;";


     $stmt = $pdo->prepare ($query);

     $stmt->execute();

     $shows= $stmt->fetchAll(PDO::FETCH_ASSOC);

    

     return $shows;

    } catch (PDOException $e) {
       die("message finding failed!!!!!!!" . $e->getMessage());
    }
}
function deleteShow($id)
{
    require "dbconnect.php";

    try {
     

     $query = "DELETE FROM `screening` WHERE show_id=:id";


     $stmt = $pdo->prepare ($query);

     $stmt->execute([':id'=>$id]);

     $result= $stmt->rowCount();

    

     return $result;
            

    } catch (PDOException $e) {
         error_log("Delete failed: " . $e->getMessage());
    }
}
?>
