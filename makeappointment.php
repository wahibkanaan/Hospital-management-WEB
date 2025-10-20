<?php
session_start(); 

	
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>profile admin</title>
    <link rel="stylesheet" href="styleadmin.css">
</head>
<body>
    <div class="navbar">
        <img src="logo.jpg" class="logo">
        </div>
    <div class="wrapper">
 <ul>
    <li><a href="profileD.php">HOME</a></li>
	<li><a href="makeappointment.php">Make app</a></li>
    <li><a href="showappointment.php">Show app</a></li>
    <li><a href="deleteappointment.php">Delete app</a></li>    
    <li><a href="logout.php">LOGOUT</a></li>
	
    </div>
	<div class="pcrresult">
	<p><label for = "makeappointment">Make an appointment:</label>
	<p><label for = "username">username:</label>
<form method="post" accept-charset="utf-8" >
<?php
require 'connection.php';
	if($_SESSION['username'])
          echo ' <input type="text" name"username" value="'.$_SESSION['username'].'" readonly="readonly"></input>';



mysqli_close($con);
?>

</select> 
<p><label for = "Date">Date:</label>
<p><input name="date" type="date" size"20" placeholder="">
<p><label for = "time">Time:</label>
<p><input type="time" id="time" name="time"
       min="09:00" max="18:00" required>
  <p><input type="submit" value="ASSIGN appointment" name="sub">
</form>
<?php
    if(isset($_POST['sub'])) {
    $username= $_SESSION['username'];
	$date = $_POST['date'];
	$time = $_POST['time'];
	
	require 'connection.php';
    $check=mysqli_query($con,"select * from makeappointment where doctorusername='$username' and date='$date' and time='$time'");
    $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {
      echo "appointment already added";
   } else {  
    
      $query="INSERT INTO makeappointment VALUES (NULL,'$username','$date','$time')";

      $result = mysqli_query($con, $query) or die('Error querying database.');
      echo "Appointement is added";
      mysqli_close($con); 
    }
   
    };
  ?>
</div>
</body> 
</html>

