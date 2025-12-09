<?php
	$conn = mysqli_connect('localhost', 'u355458919_Sikkim', 'Kavya6300@', 'u355458919_Sikkim');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>