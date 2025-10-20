<div class="tables">
<?php
$q=$_GET["q"];//get the q parameter from URL
//echo $q;
require'connection.php';
$r = mysqli_query($con, "select * from patient,makeappointment,takeappointment where firstname like'$q' and username=patientusername and id=makeappointmentid" ) ;
echo "<TABLE border=1>";
 while($row = mysqli_fetch_array($r) ) {
      echo "<TR><td>".$row['firstname']."</td>";
	  echo "<td>".$row['lastname']."</td>";
	  echo "<td>".$row['date']."</td>";
	  echo "<td>".$row['time']."</td> </TR>";
	  //echo $q;
 }  	
echo"<TABLE>";
 mysqli_close($con);
 
?>
</div>
