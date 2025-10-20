<?php
session_start();
?>

<?php
$error='';
if (isset($_POST['submit'])) {
	if (empty($_POST['username']) || empty($_POST['password'])) {
		$error = "Username or Password is invalid";
	}else{
		$username=$_POST['username'];
		$password=$_POST['password'];		
		$username = stripslashes($username);
		$password = stripslashes($password);
		require ('connection.php');
		$sql="select * from patient where password='".$password."' AND username='".$username."'";
		$result=mysqli_query($con,$sql);
		$rows=mysqli_num_rows($result);
		if ($rows == 1) { 
			$_SESSION['login_user']=$username; 
			$res = mysqli_fetch_array($result);
			$_SESSION['username']=$res['username'];
			$_SESSION['firstname']=$res['firstname'];
			$_SESSION['lastname']=$res['lastname'];
			$_SESSION['dateofbirth']=$res['dateofbirth'];
			header("location: profileP.php"); 
		}
			else if ($rows!=1){		
			$sql2="select * from doctor where password='".$password."' AND username='".$username."'";
		    $result2=mysqli_query($con,$sql2);
		    $rows2=mysqli_num_rows($result2);
			 if ($rows2 == 1) {
				 $_SESSION['login_user']=$username; 
		    $res2 = mysqli_fetch_array($result2);
		    $_SESSION['username']=$res2['username'];
			$_SESSION['firstname']=$res2['firstname'];
			$_SESSION['lastname']=$res2['lastname'];
			$_SESSION['dateofbirth']=$res2['dateofbirth'];
			$_SESSION['specialities']=$res2['specialities'];
            header("location: profileD.php"); 
                }
				else if ($rows2!=1){		
			$sql3="select * from admin where password='".$password."' AND username='".$username."'";
		    $result3=mysqli_query($con,$sql3);
		    $rows3=mysqli_num_rows($result3);
			 if ($rows3 == 1) {
				  $_SESSION['login_user']=$username; 
				   $res2 = mysqli_fetch_array($result2);
				    header("location: profileA.php"); 
			 } 
			
		}
			}
	
		mysqli_close($con);
	}
}
			 
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>seek coding</title>
    <link rel="stylesheet" href="style2.css">
</head>

<body>
<form class="box" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
    <div class="login-box">
        <h1>Sign In</h1>
        <div class="textbox">
            <input type="text" name="username" value="" placeholder="Username">
        </div>
        <div class="textbox">
            <input type="password" name="password" value="" placeholder="password">
        </div>
        <input name="submit" type="submit" value=" Sign In " class="btn">
		<span><?php echo $error; ?></span>
    </div>
    </div>
</form>
</body>

</html>