<?php
 require "dbFunctions/functions.php";
 if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];  

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        if ($_POST['confirm'] === "yes")
        {
             $delete=deleteShow($id);

            if($delete){
                header("location:adminDashboard.php");
                exit;
            }
    
        }
        else{
           header("location:adminDashboard.php");
           exit;
        }
    }
    

   
    



}
else{
    echo "id not assigned";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete shows</title>
    <link rel="stylesheet" href="css/confirm.css">
</head>
<body>
    <div class="confirm-box">
    <h3>Are you sure you want to delete?</h3>
    <form method="post">
      <button type="submit" name="confirm" value="yes" class="btn yes">Yes</button>
      <button type="submit" name="confirm" value="no" class="btn no">No</button>
    </form>
  </div>
</body>
</html>