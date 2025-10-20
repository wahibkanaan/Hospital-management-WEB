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
<p><label for = "delete">Select the appointment to delete:</label>
<form action="" method="post" >
<?php

require 'connection.php';
$username = $_SESSION['username'];
$result = mysqli_query($con,"SELECT id,firstname,date,time FROM makeappointment,doctor where doctorusername='".$_SESSION['username'] ."' and  username=doctorusername");

echo "<select name= 'make' size=5>";
while($row = mysqli_fetch_array($result)) {
	echo "<option value=".$row['id'] .">" .$row['id'] ."-".$row['firstname'] . "-".$row['date']."-".$row['time']." </option>";
}
echo "</select>";

mysqli_close($con);
?>
<p><input type="submit" name="del" value="DELETE">
</form>

<?php
if(ISSET($_POST['del'])){

	require 'connection.php';
	$id  = $_POST['make'];
	$query = "delete FROM makeappointment where id=".$id;


	if ( mysqli_query($con,$query) )
		echo "the appointment with id $id was deleted" ;
	else
		echo "error while deleting";

	
}
?>
</div>
</body> 
</html>
