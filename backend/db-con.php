<?php 
$con = new mysqli('localhost','root','','ecom');
if($con->connect_error){
die("Connection error" . $con->connect_error);
}
// else
//     echo "con true";

?>