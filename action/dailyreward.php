<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if(!isset($_SESSION["session_id"])){
    header("location: ../index.php");
}

if(isset($_POST['getdailyreward'])){

	$root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';

	$UserUID = $_SESSION["UserUID"];
	$UserIP = $_SERVER['REMOTE_ADDR'];

	$checkDay = "SELECT TOP 1 DATEDIFF (DAY, Date, GETDATE()) as DateDiff, Day FROM WebResource.dbo.DailyRewardLog WHERE UserUID = ? order by RowID desc";
    $preCheckDay = odbc_prepare($conn, $checkDay);
    $exeCheckDay = odbc_execute($preCheckDay, array($UserUID));
    $dateDiff = odbc_result($preCheckDay, "DateDiff");
    $dayy = odbc_result($preCheckDay, "Day");

    //	Day 1
    if($dayy == NULL and $dateDiff == NULL){
        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);

    }

    //	Day 1
    elseif ($dayy == 7 && $dateDiff == 1) {

        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);

    }elseif ($dayy == 7 && $dateDiff == 0) {

        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 7 && $dateDiff > 1) {

        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 7
    elseif ($dayy == 6 && $dateDiff == 1) {

        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 7, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 7 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(7);

    }elseif ($dayy == 6 && $dateDiff == 0) {

        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 6 && $dateDiff > 1) {

        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 6
    elseif ($dayy == 5 && $dateDiff == 1) {

    	$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 6, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 6 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(6);

    }elseif ($dayy == 5 && $dateDiff == 0) {
        
        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 5 && $dateDiff > 1) {

		$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 5
    elseif ($dayy == 4 && $dateDiff == 1) {

    	$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 5, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 5 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(5);

    }elseif ($dayy == 4 && $dateDiff == 0) {

        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 4 && $dateDiff > 1) {

        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 4
    elseif ($dayy == 3 && $dateDiff == 1) {

    	$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 4, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 4 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(4);

    }elseif ($dayy == 3 && $dateDiff == 0) {

        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 3 && $dateDiff > 1) {
        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 3
    elseif ($dayy == 2 && $dateDiff == 1) {

    	$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 3, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 3 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(3);

    }elseif ($dayy == 2 && $dateDiff == 0) {

    	$value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');
        $checkmark = array(1,1,0,0,0,0,0);

    }elseif ($dayy == 2 && $dateDiff > 1) {
        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

    //	Day 2
    elseif ($dayy == 1 && $dateDiff == 1) {
    	$query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 2, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 2 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(2);

    }elseif ($dayy == 1 && $dateDiff == 0) {

        $value = "<strong>ERROR |</strong> You have already received the award today!";
        setcookie("errors", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

    }elseif ($dayy == 1 && $dateDiff > 1) {
        $query = "INSERT INTO [WebResource].[dbo].[DailyRewardLog] (UserUID, Day, Date) VALUES (?, 1, GETDATE())";
        $prepare = odbc_prepare($conn, $query);
        $execute = odbc_execute($prepare, array($UserUID));

        $value = "<strong>SUCCESS |</strong> You received a reward for 1 day!";
        setcookie("suc", $value, time()+1,"/");
		header('Location: ../page/dailyrewards.php');

		DailyReward(1);
    }

	header("Location: ../page/dailyrewards.php");

}else{
	header("Location: ../page/dailyrewards.php");
}