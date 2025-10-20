<?php
session_start(); 

	
?>
<html>
    <head>
        <meta name="viewport" content="width=device-width", initial-scale=1.0">
        <title>profile</title>
        <link rel="stylesheet" href="style1.css">
      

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
<div class="row">
    <div class="col" >
<h1>Lebanon Medical center</h1>

    </div>
    <div class="col"  >
        <div class="card card1"  >
            <a class="nav-links" href="takeappointment.php"style="color: #cc0000">Take appointment</a> 
            <p>U can take appointment from the available doctor in our medical center</p>
        </div>
        <div class="card card2" >
            <a class="nav-links" href="searchdoctor.php" style="color: #cc0000">Search doctor</a> 
            <p>u can search for the availale doctor and theire details </p>
        
        </div>
        <div class="card card3">
            <a class="nav-links" href="covid19.php"style="color: #cc0000">Covid 19 pcr/vaccive/result</a> 
            <p>u can register for covid19 pcr and check ur result or apply for covide19 vaccine  </p>
        
        </div>
    </div>
</div>
        </div>

    </body>
</html>