<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if(!isset($_SESSION["session_id"])){
    header("location: ../index.php");
}

if(isset($_POST['inform'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);
	$text = filter_input(INPUT_POST, 'text', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);
	$UserID = $_SESSION["UserID"];
	$UserIP = $_SERVER['REMOTE_ADDR'];

	$robot = null;

	$url = 'https://www.google.com/recaptcha/api/siteverify';
	$data = array(
		'secret' => $secret,
		'response' => $_POST["g-recaptcha-response"]
	);
	$options = array(
		'http' => array (
			'header' => "Content-Type: application/x-www-form-urlencoded\r\n"."Content-Length: ".strlen(http_build_query($data))."\r\n"."User-Agent:MyAgent/1.0\r\n",
			'method' => 'POST',
			'content' => http_build_query($data)
		)
	);
	$context  = stream_context_create($options);
	$verify = file_get_contents($url, false, $context);
	$captcha_success=json_decode($verify);

	if ($captcha_success->success==false) {
		$robot = true;//echo "<p>You are a bot! Go away!</p>";
	} else if ($captcha_success->success==true) {
		$robot = false;//echo "<p>You are not not a bot!</p>";
	}

	if(!empty($title) && !empty($text)){

		if ($robot == true) {
   			$errors[]="<strong>ERROR |</strong> Incorrect captcha! Try again!";
		}else{
	    	$query = "INSERT INTO WebResource.dbo.Support (UserID, UserIP,  Date, Title, Text, Status) VALUES (?, ?,  GETDATE(), ?, ?, ?)";
	    	$pre = odbc_prepare($conn, $query);
	    	$exe = odbc_execute($pre, array($UserID, $UserIP,  $title, $text, 0));

	    	if($exe){
	    		$value = '<strong>SUCCESS |</strong> Support request sent!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/support.php');
	    	}else{
	    		$value = '<strong>ERROR |</strong> Try again.';
	    		setcookie("errors", $value, time()+1,"/");
				header('Location: ../page/support.php');
	    	}
	    }
	}else{
		$errors[]="<strong>ERROR |</strong> Please fill in all the blanks.";
	}

	if(isset($errors)){
		foreach ($errors as $value) {
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/support.php');
		}
	}

}else{
	header("Location: ../page/support.php");
}