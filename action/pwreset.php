<?php
 ob_start();
if(isset($_POST['change'])){

	session_start();
	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$UserID = filter_input(INPUT_POST, 'ID', FILTER_SANITIZE_STRING);
	$Mail = filter_input(INPUT_POST, 'Email', FILTER_SANITIZE_STRING);
	$NewPassword = filter_input(INPUT_POST, 'NewPassword', FILTER_SANITIZE_STRING);
	$NewConfirmPassword = filter_input(INPUT_POST, 'NewConfirmPassword', FILTER_SANITIZE_STRING);
	

	if(!empty($UserID) | !empty($Mail) | !empty($NewPassword) | !empty($NewConfirmPassword)){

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

		$query = "SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE UserID = ? or Email = ?";
		$stmt = odbc_prepare($conn, $query);
		$success = odbc_execute($stmt, array($UserID, $Mail));
		$count = odbc_result($stmt,"Count");
		if ($count == 0) {
   			$errors[]="<strong>ERROR |</strong> Your username or email address was not found!";
        }else {

		$sql = "SELECT Email,Pw,UserUID FROM PS_UserData.dbo.Users_Master WHERE UserID = ?";
		$pre = odbc_prepare($conn, $sql);
		$exec = odbc_execute($pre, array($UserID));
		$dbMail = odbc_result($pre, "Email");
		$dbPw = odbc_result($pre, "Pw");
		$UserUID = odbc_result($pre, "UserUID");
		}

if (strpos($NewPassword, '\'') !== false) {
			$errors[]="<strong>ERROR |</strong> The new password contains an invalid character.";
		}elseif (strpos($NewPassword, '"') !== false) {
			$errors[]="<strong>ERROR |</strong> The new password contains an invalid character.";
		}elseif (strpos($NewPassword, chr(32)) !== false) {
			$errors[]="<strong>ERROR |</strong> Please correct your password to continue.";
		}elseif (strpos($NewConfirmPassword, '\'') !== false) {
			$errors[]="<strong>ERROR |</strong> The new password contains an invalid character.";
		}elseif (strpos($NewConfirmPassword, '"') !== false) {
			$errors[]="<strong>ERROR |</strong> The new password contains an invalid character.";
		}elseif (strpos($NewConfirmPassword, chr(32)) !== false) {
			$errors[]="<strong>ERROR |</strong> Please correct your password to continue.";
		}elseif (strlen($NewPassword) < 6 ) {
            $errors[]="<strong>ERROR |</strong> The password is too short!";
        }elseif (strlen($NewPassword) > 12){
            $errors[]="<strong>ERROR |</strong> The password is too long!";
        }elseif ($NewPassword != $NewConfirmPassword) {
			$errors[]="<strong>ERROR |</strong> New passwords do not match!";
		}elseif ($dbPw == $NewPassword) {
			$errors[]="<strong>ERROR |</strong> The new password must not be the same as the old one!";
		}elseif ($Mail != $dbMail) {
			$errors[]="<strong>ERROR |</strong> Your email address does not match your username!";
		}elseif ($NewPassword == $UserID) {
			$errors[]="<strong>ERROR |</strong> The new password must not match your username!";
		}elseif ($robot == true) {
   			$errors[]="<strong>ERROR |</strong> Captcha could not be verified! Try again.";
        }else{

			$sql = 'UPDATE PS_UserData.dbo.Users_Master SET Pw =? WHERE UserID =?';
			$pre = odbc_prepare($conn, $sql);
			$change = odbc_execute($pre, array($NewPassword, $UserID) );

			if($change){
				$insert = 'INSERT INTO WebResource.dbo.PwChangeLog (UserUID, OldPw, NewPw, Date) VALUES (?, ?, ?, GETDATE())';
				$preins = odbc_prepare($conn, $insert);
				$change2 = odbc_execute($preins, array($UserUID, $dbPw, $NewPassword));

				$value = '<strong>SUCCESS |</strong> Your password has been changed!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/resetpass.php');
			}else{
				$errors[] = '<strong>ERROR |</strong> The password could not be changed. Try again.';
			}
		}

	}else{
		$errors[] = '<strong>ERROR |</strong> Please fill in all the blanks!';
	}

	if(isset($errors)){
		foreach ($errors as $value) {
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/resetpass.php');
		}
	 }

}else{
	header("Location: /");
}
