<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ini_set('display_errors', 0);
// ini_set('display_startup_errors', 0);
// error_reporting(0);

include ('settings.php');
include ('functions.php');

$shaiya_host = '51.161.120.113'; 
$shaiya_user = 'UserDFG2023!';
$shaiya_pass = 'VP6123has';
$shaiya_base = 'PS_UserData';

try {
	$conn = odbc_connect("Driver={SQL Server};Server=$shaiya_host;Database=$shaiya_base;", $shaiya_user, $shaiya_pass);

	if($conn != true){
		throw new Exception('Error connecting to the database.');
	}
}

catch (Exception $ex){
	echo $ex->getMessage();
	die();
}

