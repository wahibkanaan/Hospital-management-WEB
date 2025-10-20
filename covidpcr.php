<?php
session_start(); 

	
?>
<html>
 <head>
        <meta name="viewport" content="width=device-width", initial-scale=1.0">
        <title>profile</title>
        <link rel="stylesheet" href="styletakeapp.css">
      

    </head>
<body>
        <div class="container">
<div class="navbar">
<img src="logo.jpg" class="logo">
<nav>
   <ul class="nav-links">
        <li><a class="nav-links" href="profileP.php">Home</a></li>
        <li><a class="nav-links" href="desease.php">Disease</a></li>
        <li><a class="nav-links" href="covid19helper.php">Covid 19 helper</a></li>
        <li><a class="nav-links" href="contactus.php">Contact us</a></li>
	    <li><a class="nav-links" href="logout.php">Logout</a></li>

    </ul>
</nav>

</div>
<style>
.pcr{
	padding-top:20%;
	max-width:350px;
	margin:auto ;
	margin-top:10%;
	border-radius:5px;
	background:#fff;
	padding:20px
	
	
}
input[type=text], select{
	width:100%;
	padding:20px 20px;
	margin:8px 0;
	display:inline-block;
	border:1px solid black;
	border-radius:4px;
	box-sizing:border-box;
}
input[type=submit]{
	width:100%;
	background:blue;
	color:white;
	padding:14px 20px;
	margin:8px 0 ;
	border:none;
	border-radius:4px;
	cursor:pointer;
}
input[type=submit]:hover{
background: #000;
}
</style>
<div class="pcr">
<form method="post" accept-charset="utf-8" >
    <label for="username">Username:</label>
<?php
require 'connection.php';
	if($_SESSION['username'])
          echo ' <input type="text" name"username" value="'.$_SESSION['username'].'"></input>';
mysqli_close($con);
?> 
 <P><label for="date">Date:</label>
  <P><input name="date" type="date" size"20" placeholder="">
  <p>  <label for="time">Time:</label>
<p><input type="time" id="time" name="time"
       min="08:00" max="18:00" required>
  <p><input type="submit" value="ASSIGN appointment" name="sub">
</form>

</div>
</body>

</html>
<?php
    if(isset($_POST['sub'])) {
    $username= $_SESSION['username'];
	$date = $_POST['date'];
	$time = $_POST['time'];
	require 'connection.php';
    $check=mysqli_query($con,"select * from covidpcr where date='$date' and time='$time'");
    $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {
      echo "Date and time already taken";
   } else {  
    
      $query="INSERT INTO covidpcr VALUES (NULL,'$username','$date','$time')";

      $result = mysqli_query($con, $query) or die('Error querying database.');
      echo "pcr test is added";
      mysqli_close($con); 
    }
   
    };
  ?>