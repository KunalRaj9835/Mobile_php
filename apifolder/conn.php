<?php

/*

This file contains database config.phpuration assuming you are running mysql using user "root" and password ""

*/

date_default_timezone_set('Asia/Kolkata');

define('DB_SERVER', 'localhost');          // no port here, MySQL is on 3306 by default
define('DB_USERNAME', 'sikkim_user');      // the user we created
define('DB_PASSWORD', 'StrongPass123!');   // the password we set
define('DB_NAME', 'sikkim_local');






// Try connecting to the Database

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);



//Check the connection

if($conn == false){

    dir('Error: Cannot connect');

    Echo"Fail";

}



?>