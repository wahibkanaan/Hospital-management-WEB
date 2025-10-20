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
.appointment{
	padding-top:20%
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
<div class="appointment">
<form method="post" accept-charset="utf-8" >
<label for = "username">User Name:</label>
<?php
require 'connection.php';
	if($_SESSION['username'])
          echo ' <input type="text" name"username" value="'.$_SESSION['username'].'"readonly="readonly"></input>';
mysqli_close($con);
?>
<p><label for = "appointment">Take appointment:</label>

<?php
require 'connection.php';
$result = mysqli_query($con,"SELECT id,firstname,lastname,date,time,specialities FROM makeappointment,doctor where specialities='pediatrician' and username=doctorusername ");
echo "<select name= 'appointment' size=1>";
while($row = mysqli_fetch_array($result)) {
	echo "<option value=".$row['id'] .">".$row['firstname'] ."-".$row['date'] . "-".$row['time']."-".$row['specialities']." </option>";
}
echo "</select>";
mysqli_close($con);
?>
</select> 

  <p><input type="submit" value="ASSIGN appointment" name="sub">
</form>
</div>
<div class="result">
<?php
    if(isset($_POST['sub']) && isset($_POST['appointment']) ) {
    $username= $_SESSION['username'];
	$appointment = $_POST['appointment'];
	require 'connection.php';
    $check=mysqli_query($con,"select * from takeappointment where makeappointmentid='$appointment'");
    $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {
      echo "appointment already taken";
   } else {  
    
      $query="INSERT INTO takeappointment VALUES (NULL,'$username','$appointment')";

      $result = mysqli_query($con, $query) or die('Error querying database.');
      echo "Appointement is added";
      mysqli_close($con); 
    }
   
    };
  ?> 
</div>
</body> 
</html>

