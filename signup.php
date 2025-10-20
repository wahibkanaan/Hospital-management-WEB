<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sign up</title>
    <link rel="stylesheet" href="style2.css">
    <!---we had linked our css file----->
</head>

<body>
<form class="box" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
    <div class="login-box">
        <h1>Sign Up</h1>
        <div class="textbox">
            <input name="un" type="text" size"20" placeholder="USERNAME">
        </div>
        <div class="textbox">
           <input name="fn" type="text" size"20" placeholder="FIRST NAME">
        </div >
		<div class="textbox">
        <input name="ln" type="text" size"20" placeholder="LAST NAME">
    </div >
	   <div class="textbox">
        <input name="pass1" type="password" size"20" placeholder="PASSWORD">
    </div>
	   <div class="textbox">
       <input name="pass2" type="password" size"20" placeholder="RETYPE PASSWORD">
    </div>
	   <div class="textbox">
       <input name="date" type="date" size"20" placeholder="yyyy/dd/mm">
    </div>
	 <div class="textbox">
        <input type="reset" value=" Clear " >
		</div>
	<div class="textbox">
	 <input type="submit" value="save" name="submit" >
	</div><p><A class="link"Href="signin.php">Already have account? GO TO LOGIN  </A>
    </div>
</form>
</body>

</html>



<?php
 if (isset($_POST['submit'])) {
	$un = $_POST['un'];
	$pass1=$_POST['pass1'];	
	$pass2=$_POST['pass2'];	
	$fn = $_POST['fn'];
	$ln = $_POST['ln'];
	$date = $_POST['date'];
	if (!empty($un) && !empty($pass1) && !empty($pass2) && !empty($fn) && !empty($ln) && !empty($date)){
		if($pass1!=$pass2){
			echo "passwords doesnt match";
		}else{
			require ('connection.php'); 			
			$q="insert into patient values('$un','$fn','$ln','$pass1','$date')";
			$result=mysqli_query($con,$q) ;		
			print "<h1>you have registered sucessfully</h1>";
			header("location: signin.php");
		   
		
		}
	}else {
		echo"Please fill all fields";
	}
}



?>
