<?php
	$conn = mysqli_connect('localhost', 'fljgwpmc_casi', 'fljgwpmc_casi', 'fljgwpmc_casi');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>