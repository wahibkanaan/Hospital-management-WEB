<!DOCTYPE html>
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
    <li><a href="profileA.php">HOME</a></li>

<li>SHOW
    <ul>
        <li><a href="showpatient.php">Patients</a></li>
        <li><a href="showdoctor.php"> Doctors</a></li>
        <li><a href="showallappointment.php">Apointments</a></li>
        <li><a href="showmsg.php">Messages</a></li>
        <li><a href="showpcr.php">Pcr</a></li>
        </ul>
        </li>
    <li>ADD
        <ul>
            <li><a href="pcrresult.php">Pcr result</a></li>
            <li><a href="adddoctor.php">Doctors</a></li>
            </ul>
    </li>
	<li>Delete/Update
        <ul>
		<li><a href="deleteD.php">Delete Doctor</a></li>
		<li><a href="updateD.php">update Doctor </a></li>
            </ul>
    </li>
    <li><a href="logout.php">LOGOUT</a></li>
    </div>
	<div class="pcrresult">
<form method="post" accept-charset="utf-8" action=updateD2.php>
<?php
require 'connection.php';
$result = mysqli_query($con,"SELECT * FROM doctor");
echo "<select name= 'username' size=5>";
while($row = mysqli_fetch_array($result)) {
	echo "<option value=".$row['username'] .">" .$row['username'] ."-".$row['firstname'] . "-".$row['lastname']."-".$row['dateofbirth']."-".$row['specialities']." </option>";
}
echo "</select>";
mysqli_close($con);
?>
</select> 
  <p><input type="submit" value="Edit Doctor">
</form>
</div>
</body> 
</html>