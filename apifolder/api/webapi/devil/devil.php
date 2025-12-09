<?php
define('DB_SERVER', 'localhost');          // no port here, MySQL is on 3306 by default
define('DB_USERNAME', 'sikkim_user');      // the user we created
define('DB_PASSWORD', 'StrongPass123!');   // the password we set
define('DB_NAME', 'sikkim_local');

function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
