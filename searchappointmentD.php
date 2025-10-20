<?php
session_start(); 

	
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>profile admin</title>
    <link rel="stylesheet" href="search.css">
	<style>
	table{
 position:absolute;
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
	<Table border='1' width='70%' bgcolor='white' align='center'>
	 <script>
function showHint(str)
{
	if (str.length==0)	{ 
		document.getElementById("txtHint").innerHTML="";
		return;
	}
	xmlhttp=new XMLHttpRequest();	
	xmlhttp.onreadystatechange=function(){
		if (xmlhttp.readyState==4 && xmlhttp.status==200)   {
			document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","gethintDB5.php?q="+str,true);
	xmlhttp.send();
}
</script>

<p><b>Search for appointment:</b></p>
<form> 
Enter first name: <input type="text" onkeyup="showHint(this.value)">
<p> <div id="txtHint">
the result will be shown here</div></p>
</form>
</table>
</body>

</html>