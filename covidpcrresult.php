<?php
session_start(); 

	
?>


<html> 
    <head>
        <meta name="viewport" content="width=device-width", initial-scale=1.0">
        <title>Result</title>
        <link rel="stylesheet" href="style.css">
      <style>
	table{
 position: absolute;
 z-index: 2;
 left: 50%;
 top: 50%;
 transform: translate(-50%,-50%);
 width: 60%; 
 border-collapse: collapse;
 border-spacing: 0;
 box-shadow: 0 2px 15px rgba(64,64,64,.7);
 border-radius: 12px 12px 0 0;
 overflow: hidden;

}
td , th{
 padding: 15px 20px;
 text-align: center;
 

}
th{
 background-color: #333;
 color: #fafafa;
 font-family: 'Open Sans',Sans-serif;
 font-weight: 200;
 text-transform: uppercase;

}
tr{
 width: 100%;
 background-color: #fafafa;
 font-family: 'Montserrat', sans-serif;
}
tr:nth-child(even){
 background-color: #eeeeee;
}
	  </style>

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
<Table border='1' width='70%' bgcolor='white' align='center'>

<TR>
	<TH>Username</TH><TH>FIRST NAME</TH><TH>LAST NAME</TH><TH>Result</TH>
	
</TR>
<?php

require'connection.php';
$username = $_SESSION['username'];
$query="SELECT username,firstname,lastname,result from patient,pcrresult where patientusername='".$_SESSION['username'] ."' and patientusername=username";

$result=mysqli_query($con,$query);

while($row=mysqli_fetch_array($result)){
	echo "<tr align=center>";
	echo "<td>" . $row['username'] . "</td>";
	echo "<td>" . $row['firstname'] . "</td>";
	echo "<td>" . $row['lastname'] . "</td>";
	echo "<td>" . $row['result'] . "</td>";
	echo "</tr>";
}
mysqli_close($con);
?> 
</table>
</body>
</html>