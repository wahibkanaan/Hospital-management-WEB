<?php
session_start(); 

	
?>
<html>
 <head>
        <meta name="viewport" content="width=device-width", initial-scale=1.0">
        <title>covidvaccine</title>
        <link rel="stylesheet" href="style.css">
      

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
.vaccine{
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
<div class="vaccine">
<label for = "username">User Name:</label>
<form method="post" accept-charset="utf-8" >
<?php
require 'connection.php';
	if($_SESSION['username'])
          echo ' <input type="text" name"username" value="'.$_SESSION['username'].'"></input>';



mysqli_close($con);
?>

</select>
 
<label for = "phonenumber">Phone number:</label>
<div class="textbox">
            <input name="phonenumber" type="number" size"20" placeholder="phone number">
        </div>
		<div>
	 <input type="submit" value="save" name="sub" class="btn">
	</div>
</form>
<?php
    if(isset($_POST['sub'])) {
    $username= $_SESSION['username'];
	$phonenumber = $_POST['phonenumber'];
	require 'connection.php';
    $check=mysqli_query($con,"select * from covidvaccine where patientusername='$username'");
    $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {
      echo "U have already registered for Covid Vaccine ";
   } else {  
    
      $query="INSERT INTO covidvaccine VALUES (NULL,'$username','$phonenumber')";
      $result = mysqli_query($con, $query) or die('Error querying database.');
      echo "U have succesfuly registered for Covid Vaccine ";
      mysqli_close($con); 
    }
   
    };
  ?>
</div>
</body>

</html>