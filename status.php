<?php
$online_shaiya = 0;
try {
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "http://127.0.0.1");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_ENCODING , "");
	$site = curl_exec($ch);
	curl_close($ch);
    
    preg_match('/There are <strong>([0-9]*)<\/strong>/', $site, $matches);
    $online_shaiya = $matches[1];
} catch(Exception $e) {}
try {
} catch(Exception $e) {}

$response = array(
    "online" => "$online_shaiya Players online",
);
echo json_encode($response);
?>