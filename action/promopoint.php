<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if(!isset($_SESSION["session_id"])){
    header("location: ../index.php");
}

if(isset($_POST['promo'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$UserUID = $_SESSION["UserUID"];
	$promocode = filter_input(INPUT_POST, 'promocode', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);

	print_r($_POST);

	if(!empty($promocode)){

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

		$query = "SELECT TOP 1 * FROM WebResource.dbo.Promo WHERE PromoID = ? AND Used = 0";
		$prepare = odbc_prepare($conn, $query);
		$execute = odbc_execute($prepare, array($promocode));
		$count = odbc_num_rows($prepare);

		echo $count.'<br>';
		
		if ($count != 1) {
   			$errors[]="<strong>ERROR |</strong> Incorrect promo code.";
        }elseif ($robot == true) {
   			$errors[]="<strong>ERROR |</strong> Incorrect captcha! Try again!";
        }else{
        	$query = "SELECT TOP 1 * FROM WebResource.dbo.Promo WHERE PromoID = ?";
        	$prepare = odbc_prepare($conn, $query);
			$execute = odbc_execute($prepare, array($promocode));

			$DPoint = odbc_result($prepare, "DPoint");

			$UserIP = $_SERVER['REMOTE_ADDR'];

			$updatePromo = "UPDATE WebResource.dbo.Promo SET UserUID = ?, UserIP = ?, UseTime = GETDATE(), Used = ? WHERE PromoID = ?";
			$updPrepare = odbc_prepare($conn, $updatePromo);
			$execute = odbc_execute($updPrepare, array($UserUID, $UserIP, 1, $promocode));

			if($execute){
				$sql = 'UPDATE PS_UserData.dbo.Users_Master SET DPoint = DPoint+? WHERE UserUID =?';
				$pre = odbc_prepare($conn, $sql);
 				$change = odbc_execute($pre, array($DPoint,$UserUID));
				if($change){
					$value = '<strong>SUCCESS |</strong> Promo code used!';
					setcookie("suc", $value, time()+1,"/");
					header('Location: ../page/promocode.php');
				}
			}


        }

	}else{
		$errors[] = "<strong>ERROR |</strong> This field should not be empty!";
	}

	if(isset($errors)){
		foreach ($errors as $value) {
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/promocode.php');
		}
	}

}else{
	header("Location: ../page/promocode.php");
}