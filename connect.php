<?php   
$hostname = 'localhost';
$username = 'root';
$password = '';
$db ='julycohort_db';


$connect = new mysqli($hostname, $username, $password, $db);
if(!$connect) {
    echo 'not connected'.$connect -> connect_error;
} else{
    // echo 'connected successfully';
}




?>