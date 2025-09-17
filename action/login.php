<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['login'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$UserID = filter_input(INPUT_POST, 'ID', FILTER_SANITIZE_STRING);
	$UserPw = filter_input(INPUT_POST, 'Password', FILTER_SANITIZE_STRING);

	if(!empty($UserID) | !empty($UserPw)){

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

		$query = "SELECT * FROM PS_UserData.dbo.Users_Master where UserID = ?";
		$stmt = odbc_prepare($conn, $query);
		$result = odbc_execute($stmt, array($UserID));
		$count = odbc_num_rows($stmt);

		if ($robot != true) {
			if ($count > 0) {
				while($row = odbc_fetch_array($stmt)){
					$DbUser = $row['UserID'];
					$DbPass = $row['Pw'];
				}

				if ($UserID == $DbUser && $UserPw == $DbPass) {

					$UserUID = odbc_result($stmt, "UserUID");

					session_start();
					$_SESSION['UserID'] = $UserID;
					$_SESSION['UserUID'] = $UserUID;
					$_SESSION['session_id']=createSession($UserID);

					header("Location: /");
				}else if ($UserID == $DbUser && $UserPw != $DbPass) {
					$errors[] = '<strong>ERROR |</strong> Username or password is incorrect!';
				}
			}else{
				$errors[] = '<strong>ERROR |</strong> Username or password is incorrect!';
			}
		}else{
			$errors[] = '<strong>ERROR |</strong> Captcha could not be verified! Try again.';
		}

	}else{
		$errors[] = '<strong>ERROR |</strong> Please fill in all the blanks!';
	}

	if(isset($errors)){
		foreach ($errors as $value) {
			setcookie("errors", $value, time()+1,"/");
			header('Location: /');
		}
	}
}else{
	header("Location: /");
}