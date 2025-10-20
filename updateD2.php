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
<?php
require 'connection.php';
$username=$_POST['username'];
$result = mysqli_query($con,"select * from doctor where username='$username' ");
$row = mysqli_fetch_array($result);
mysqli_close($con);
?>
<form method="post" action="">
 username :<input type="text" name="un" value ="<?php echo $row['username']; ?>" readonly><p>
 First name:<input type="text" name="fn" value ="<?php echo $row['firstname']; ?>" > <p>
 Last name :<input type="text" name="ln" value ="<?php echo $row['lastname']; ?>" > <p>
 Date of birth:<input type="text" name="date" value ="<?php echo $row['dateofbirth']; ?>" > <p>
 password:<input type="text" name="p" value ="<?php echo $row['password']; ?>" > <p>
 Specialities:<input type="text" name="s" value ="<?php echo $row['specialities']; ?>" > <p>

 <p><input type="submit" value="update" name="update">
</form>
<?php
	if(ISSET($_POST['update'])){
		
	
			$un = $_POST['un'];
			$fn =$_POST['fn'];
			$ln= $_POST['ln'];
			$date= $_POST['date'];
			$password= $_POST['password'];
			$s= $_POST['s'];
			require 'connection.php';
			$query = "update doctor set firstname='$fn',
			lastname='$ln',dateofbirth='$date',specialities='$s' where username='$un'";
			
			$res = mysqli_query($con,$query);
			mysqli_close($con);
			if ($res == 1){
				header("location: showdoctor.php");
				
			}else
				echo "error updating";
		}
	
	
?>
</div>
</body> 
</html>