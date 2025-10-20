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
   <p>ADD Doctor:</p>
<form class="box" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
    <div class="login-box">
       <label for = "username">username:<label>
        <div class="textbox">
            <input name="un" type="text" size"20" placeholder="USERNAME">
        </div>
		<label for = "firtname">First name:<label>
        <div class="textbox">
           <input name="fn" type="text" size"20" placeholder="FIRST NAME">
        </div >
		<label for = "lastname">Last name:<label>
		<div class="textbox">
        <input name="ln" type="text" size"20" placeholder="LAST NAME">
    </div >
	<label for = "password">Password:<label>
	   <div class="textbox">
        <input name="pass1" type="password" size"20" placeholder="PASSWORD">
    </div>
	<label for = "rp">RETYPE password:<label>
	   <div class="textbox">
       <input name="pass2" type="password" size"20" placeholder="RETYPE PASSWORD">
    </div>
	<label for = "date">Date of Birth:<label>
	   <div class="textbox">
       <input name="date" type="date" size"20" placeholder="yyyy/dd/mm">
    </div>
	<div>
	<select name="spec" >
  <option value="nose">Nose</option>
  <option value="bones">Bones</option>
   <option value="lungs">Lungs</option>
  <option value="heart">Heart</option>
   <option value="pediatrician">Pediatrician</option>
  <option value="eyes">Eyes</option>
</select>
</div>
	 </div> 
        <input type="submit" value="Add Doctor" name="submit" class="btn">
    </div>
    </div>
</form>






<?php
 if (isset($_POST['submit'])) {
	$un = $_POST['un'];
	$pass1=$_POST['pass1'];	
	$pass2=$_POST['pass2'];	
	$fn = $_POST['fn'];
	$ln = $_POST['ln'];
	$date = $_POST['date'];
	$spec = $_POST['spec'];
	if (!empty($un) && !empty($pass1) && !empty($pass2) && !empty($fn) && !empty($ln) && !empty($date)){
		if($pass1!=$pass2){
			echo "passwords doesnt match";
		}else{
			require ('connection.php'); 			
			$q="insert into doctor values('$un','$fn','$ln','$pass1','$date','$spec')";
			$result=mysqli_query($con,$q) ;		
			print "<h1>Doctor is added sucessfully</h1>";
		   
		
		}
	}else {
		echo"Please fill all fields";
	}
}



?>
</body>
</html>