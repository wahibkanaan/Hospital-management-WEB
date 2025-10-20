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
   <p>ADD Pcr result:</p>
   <label for = "username">patients:</label>
<form method="post" accept-charset="utf-8" >
<p><?php
require 'connection.php';
$result = mysqli_query($con,"SELECT username,firstname,lastname,dateofbirth FROM patient,covidpcr where username=patientusername");
echo "<select name= 'username' size=5>";
while($row = mysqli_fetch_array($result)) {
	echo "<option value=".$row['username'] .">" .$row['username'] ."-".$row['firstname'] ."-".$row['lastname'] ."-".$row['dateofbirth']." </option>";
}
echo "</select>";
mysqli_close($con);
?>
</select> 
<p><label for = "result">Result:</label>
<p><select name='result'>  
  <option value="Positive">Positive</option>
  <option value="Negative">Negative</option>   
</select>
  <p><input type="submit" value="Assign pcr Result" name="sub">
   
</form>
</div>


<?php
if (isset($_POST['sub']) && isset($_POST['username']) ){

	$patientusername= $_POST['username'];
	$result = $_POST['result'];
	
			require 'connection.php';
			$query="INSERT INTO pcrresult VALUES (NULL,'$patientusername','$result')";

			if ( mysqli_query($con,$query) ) //run the query
				echo "";
			else
				echo "";
			mysqli_close($con);
	
		
	
}
		


?>

</body> 
</html>