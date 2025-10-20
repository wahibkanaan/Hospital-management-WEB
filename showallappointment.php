<?php
session_start(); 

	
?>
<html>
<head>
<link href="styleadmin.css" rel="stylesheet" type="text/css">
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
	<div class="search">
<a href="searchappointment.php">
  <button>Search appointment</button>
</a>
</body>
<Table border='1' width='70%' bgcolor='white' align='center'>

<TR>
	<TH>first name</TH><TH>LAST NAME</TH><TH>Date of birth</TH><TH> Appointment Date</TH><TH>TIME</TH>
	
</TR>

<?php

require'connection.php';

$query="SELECT firstname,lastname,dateofbirth,date,time FROM takeappointment,patient,makeappointment where  username=patientusername and id=makeappointmentid order by date desc";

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
</html>