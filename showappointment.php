<?php
session_start(); 

	
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>profile admin</title>
    <link rel="stylesheet" href="styleadmin.css">
	<style>
	table{
margin-top:100px;		
 position:absolute;
 z-index: 2;
 left: 20%;
 top: 10%;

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
 background-color: #4ac9b8;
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
	<div class="search">
<a href="searchappointmentD.php">
  <button>Search appointment</button>
</a>
<Table border='1' width='70%' bgcolor='white' align='center'>

<TR>
	<TH>first name</TH><TH>LAST NAME</TH><TH>Date of birth</TH><TH> Appointment Date</TH><TH>TIME</TH>
	
</TR>
<?php

require'connection.php';
$username = $_SESSION['username'];
$query="SELECT firstname,lastname,dateofbirth,date,time FROM takeappointment,patient,makeappointment where doctorusername='".$_SESSION['username'] ."' and username=patientusername and id=makeappointmentid order by date desc ";

$result=mysqli_query($con,$query);

while($row=mysqli_fetch_array($result)){
	echo "<tr align=center>";
	echo "<td>" . $row['firstname'] . "</td>";
	echo "<td>" . $row['lastname'] . "</td>";
	echo "<td>" . $row['dateofbirth'] . "</td>";
	echo "<td>" . $row['date'] . "</td>";
	echo "<td>" . $row['time'] . "</td>";
	echo "</tr>";
}
mysqli_close($con);
?> 
</table>
</body>
</html>