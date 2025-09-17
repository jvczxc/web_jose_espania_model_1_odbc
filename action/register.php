<?php
 ob_start();
if(isset($_POST['send'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$UserID = filter_input(INPUT_POST, 'ID', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);
	$Email = filter_input(INPUT_POST, 'Email', FILTER_VALIDATE_EMAIL);
	$UserPw = filter_input(INPUT_POST, 'Password', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);
	$UserPwConf = filter_input(INPUT_POST, 'Password_confirmation', FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH | FILTER_SANITIZE_STRING | FILTER_FLAG_NO_ENCODE_QUOTES);


	if (!empty($UserID) | !empty($Email) | !empty($UserPw) | !empty($UserPwConf)) {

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
		$success = odbc_execute($stmt, array($UserID, $Email));
		$count = odbc_result($stmt,"Count");

		if(strpos($UserID, '!') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '#') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '$') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '%') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '&') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '(') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, ')') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '*') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '+') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, ',') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '-') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '.') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '/') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, ':') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, ';') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '<') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '=') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '>') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '?') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '@') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '[') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '\\') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, ']') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '^') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '_') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '{') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '|') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '}') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '~') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '\'') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, '"') !== false) {
			$errors[]="<strong>ERROR |</strong> Username contains an invalid character.";
		}elseif (strpos($UserID, chr(32)) !== false) {
			$errors[]="<strong>ERROR |</strong> Please correct your username to continue.";
		}elseif(strpos($Email, '!') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '#') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '$') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '%') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '&') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, "'") !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '*') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '+') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '=') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '?') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '^') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '`') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '{') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '|') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '}') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '~') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, '[') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strpos($Email, ']') !== false) {
			$errors[]="<strong>ERROR |</strong> E-Mail contains an invalid character.";
		}elseif (strlen($Email) > 50) {
			$errors[]="<strong>ERROR |</strong> Your E-Mail address is too long!";
		}elseif (strpos($UserPw, '\'') !== false) {
			$errors[]="<strong>ERROR |</strong> The password contains an invalid character.";
		}elseif (strpos($UserPw, '"') !== false) {
			$errors[]="<strong>ERROR |</strong> The password contains an invalid character.";
		}elseif (strpos($UserPw, chr(32)) !== false) {
			$errors[]="<strong>ERROR |</strong> Please fix your password to continue.";
		}elseif (strpos($UserPwConf, '\'') !== false) {
			$errors[]="<strong>ERROR |</strong> The password contains an invalid character.";
		}elseif (strpos($UserPwConf, '"') !== false) {
			$errors[]="<strong>ERROR |</strong> The password contains an invalid character.";
		}elseif (strpos($UserPwConf, chr(32)) !== false) {
			$errors[]="<strong>ERROR |</strong> Please fix your password to continue.";
		}elseif (strlen($UserPw) < 6 ) {
            $errors[]="<strong>ERROR |</strong> The password is too short!";
        }elseif (strlen($UserPw) > 12){
            $errors[]="<strong>ERROR |</strong> The password is too long!";
        }elseif (strlen($UserID) < 5 ) {
            $errors[]="<strong>ERROR |</strong> Username cannot be shorter than 5 characters!";
        }elseif (strlen($UserID) > 15){
            $errors[]="<strong>ERROR |</strong> Username cannot be longer than 15 characters!";
        }elseif ($UserPw != $UserPwConf){
            $errors[]="<strong>ERROR |</strong> The new passwords do not match!";
        }elseif ($UserID == $UserPw | $UserID == $UserPwConf) {
   			$errors[]="<strong>ERROR |</strong> Username and password must not be the same!";
        }elseif ($count != 0) {
   			$errors[]="<strong>ERROR |</strong> Your username or email address is already in use!";
        }elseif ($robot == true) {
   			$errors[]="<strong>ERROR |</strong> Captcha could not be verified! Try again.";
        }else{

        	$UserIp = $_SERVER['REMOTE_ADDR'];

        	if(isset($_COOKIE['ref'])){
				$ref = $_COOKIE['ref'];
			}else{
				$ref = 0;
			}

        	$insQuery = "INSERT INTO PS_UserData.dbo.Users_Master (UserID,Pw,JoinDate,Admin,AdminLevel,UseQueue,Status,Leave,LeaveDate,UserType,UserIp,DPoint,Email) 
        				 VALUES (?,?,GETDATE(),0,0,0,0,0,NULL,'N',?,0,?)";
        	$stmt = odbc_prepare($conn, $insQuery);
        	$values = array($UserID, $UserPw, $UserIp, $Email);
			$success = odbc_execute($stmt, $values);

			session_start();
			$value = "<strong>SUCCESS |</strong> Your account has been successfully registered as $UserID.";
			setcookie("suc", $value, time()+1,"/");
			header('Location: ../page/register.php');
        }

	}else{
		$errors[] = '<strong>ERROR |</strong> Please fill in all the blanks!';
	}

	if(isset($errors)){
		foreach ($errors as $value) {
			session_start();
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/register.php');
		}
	}

}else{
	header("Location: /");
}