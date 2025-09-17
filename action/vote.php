<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if(!isset($_SESSION["session_id"])){
    header("location: ../index.php");
}

if(isset($_POST['vote'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';

	$UserUID = $_SESSION["UserUID"];
	$UserIP = $_SERVER['REMOTE_ADDR'];
	$Site = $_POST['vote'];

	if($Site == 0){

		$firstCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    	$preFirstCheck = odbc_prepare($conn, $firstCheck);
    	$exeFirstCheck = odbc_execute($preFirstCheck, array($UserUID, 0));
    	$firstCheckResult = odbc_result($preFirstCheck, "TimeLeft");
		
		if($firstCheckResult < 0 | $firstCheckResult == NULL){
			$query = "INSERT INTO WebResource.dbo.Vote (UserUID, UserIP, Site, Date) VALUES (?, ?, ?, GETDATE())";
			$prepare = odbc_prepare($conn, $query);
			$execute = odbc_execute($prepare, array($UserUID, $UserIP, $Site));

			$insertDPoint = "UPDATE PS_UserData.dbo.Users_Master SET DPoint=DPoint + ? WHERE UserUID = ?";
			$prepareDPoint = odbc_prepare($conn, $insertDPoint);
			$resultDPoint = odbc_execute($prepareDPoint, array($voteReward, $UserUID));

			header('Location: http://www.gamingtop100.net/in-18974');
		}

	}else if($Site == 1){

		$secondCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    	$preSecondCheck = odbc_prepare($conn, $secondCheck);
    	$exeSecondCheck = odbc_execute($preSecondCheck, array($UserUID, 1));
    	$secondCheckResult = odbc_result($preSecondCheck, "TimeLeft");

		if($secondCheckResult < 0 | $secondCheckResult == NULL){
			$query = "INSERT INTO WebResource.dbo.Vote (UserUID, UserIP, Site, Date) VALUES (?, ?, ?, GETDATE())";
			$prepare = odbc_prepare($conn, $query);
			$execute = odbc_execute($prepare, array($UserUID, $UserIP, $Site));

			$insertDPoint = "UPDATE PS_UserData.dbo.Users_Master SET DPoint=DPoint + ? WHERE UserUID = ?";
			$prepareDPoint = odbc_prepare($conn, $insertDPoint);
			$resultDPoint = odbc_execute($prepareDPoint, array($voteReward, $UserUID));

			header('Location: https://www.xtremetop100.com/in.php?site=1132373852');
		}

	}else if($Site == 2){

		$thirdCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    	$preThirdCheck = odbc_prepare($conn, $thirdCheck);
    	$exeThirdCheck = odbc_execute($preThirdCheck, array($UserUID, 2));
    	$thirdCheckResult = odbc_result($preThirdCheck, "TimeLeft");

		if($thirdCheckResult < 0 | $thirdCheckResult == NULL){
			$query = "INSERT INTO WebResource.dbo.Vote (UserUID, UserIP, Site, Date) VALUES (?, ?, ?, GETDATE())";
			$prepare = odbc_prepare($conn, $query);
			$execute = odbc_execute($prepare, array($UserUID, $UserIP, $Site));

			$insertDPoint = "UPDATE PS_UserData.dbo.Users_Master SET DPoint=DPoint + ? WHERE UserUID = ?";
			$prepareDPoint = odbc_prepare($conn, $insertDPoint);
			$resultDPoint = odbc_execute($prepareDPoint, array($voteReward, $UserUID));

			header('Location: http://www.gamingtop100.net/in-18974');
		}


	}else if($Site == 3){

		$fourthCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    	$preFourthCheck = odbc_prepare($conn, $fourthCheck);
    	$exeFourthCheck = odbc_execute($preFourthCheck, array($UserUID, 3));
    	$fourthCheckResult = odbc_result($preFourthCheck, "TimeLeft");

		if($fourthCheckResult < 0 | $fourthCheckResult == NULL){
			$query = "INSERT INTO WebResource.dbo.Vote (UserUID, UserIP, Site, Date) VALUES (?, ?, ?, GETDATE())";
			$prepare = odbc_prepare($conn, $query);
			$execute = odbc_execute($prepare, array($UserUID, $UserIP, $Site));

			$insertDPoint = "UPDATE PS_UserData.dbo.Users_Master SET DPoint=DPoint + ? WHERE UserUID = ?";
			$prepareDPoint = odbc_prepare($conn, $insertDPoint);
			$resultDPoint = odbc_execute($prepareDPoint, array($voteReward, $UserUID));
			
			header('Location: https://www.xtremetop100.com/in.php?site=1132373852');
		}

	}else{
		$errors[] = '<strong>ERROR |</strong>';
	}



	if(isset($errors)){
		foreach ($errors as $value) {
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/vote.php');
		}
	}

}else{
	header("Location: ../page/vote.php");
}