<?php
$q=$_GET["q"];//get the q parameter from URL
//echo $q;
require'connection.php';
$r = mysqli_query($con, "select * from patient,contactus where patientusername=username and firstname like'$q'" ) ;
echo "<TABLE border=1>";

 while($row = mysqli_fetch_array($r) ) {
      echo "<TR><td>".$row['firstname']."</td>";
	  echo "<td>".$row['lastname']."</td>";
	  echo "<td>".$row['dateofbirth']."</td>";
	  echo "<td>".$row['message']."</td> 
	  </TR>";
	  
	  //echo $q;
 }  	
echo"<TABLE>";
 mysqli_close($con);
 
?>



