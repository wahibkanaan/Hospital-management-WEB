<?php
session_start(); 

	
?>
<html>
 <head>
        <meta name="viewport" content="width=device-width", initial-scale=1.0">
        <title>profile</title>
        <link rel="stylesheet" href="contact.css">
      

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
<div class="contact-box">
<form method="post" accept-charset="utf-8" >
<?php
require 'connection.php';
	if($_SESSION['username'])
          echo ' <input type="text" name"username" class="input-field" value="'.$_SESSION['username'].'"readonly="readonly"></input>';



mysqli_close($con);
?>

</select>
 

<div class="textbox">
            <input name="phonenumber" type="number" size"20" class="input-field" placeholder="phone number must be added">
            <textarea name="message" type="text"   placeholder=" Your message" class="input-field textarea-field"></textarea>		
	        <input type="submit" value="Send message" name="sub" class="btn">
	
</form>
<?php
if (isset($_POST['sub']) ){

	$username= $_SESSION['username'];
	$phonenumber = $_POST['phonenumber'];
	$message = $_POST['message'];
	
			require 'connection.php';
			$query="INSERT INTO contactus VALUES (NULL,'$username','$phonenumber','$message')";

			if ( mysqli_query($con,$query) ) //run the query
				echo "the msg is succesfuly sent";
			else
				echo "the theres something missing!!!";
			mysqli_close($con);
	
		
	
}
		


?> 
</div>
</body>

</html>
</html>
</html>
</html>
</html>
</html>
</html>
</html>