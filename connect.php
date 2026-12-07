<?php 

//Database connection
$con = mysqli_connect('localhost','u173028069_cd', 'DEMO', 'u173028069_abc');




//get the post records
$Name=$_POST['Name'];
$Email=$_POST['Email'];
$phoneNumber=$_POST['phoneNumber'];
$comments=$_POST['comments'];

//database insert sql code


$sql = "INSERT INTO `contactinfo` ( `Name`, `Email`, `phoneNumber`, `comments`) VALUES ('$Name', '$Email', '$phoneNumber', '$comments')";


// insert in database 
$rs = mysqli_query($con, $sql);

if($rs)
{
	echo "OK";
}

?>
