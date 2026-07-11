<?php

    $db_server = "127.0.0.1";
    $db_user = "root";
    $db_password = "";
    $db_name = "cocolani_battle"; 
    
    $url_admin = "http://localhost/cocolani/admin";
    $url_from_root = "/cocolani/";
	
	// Check if mysqli is enabled, otherwise suppress error or handle gracefully if possible, but for now just fix the connection.
	$connect = mysqli_connect($db_server, $db_user, $db_password, $db_name);
	if (!$connect) {
		// die("Connection failed: " . mysqli_connect_error());
	}



