<?php
 ob_start();
if(isset($_POST['twist'])){
	session_start();
	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';
	$chardel = filter_input(INPUT_POST, 'chardel', FILTER_VALIDATE_INT);
	$UserUID = $_SESSION['UserUID'];
	$chances = array();
	$getprices = odbc_exec($conn, "SELECT * FROM WebResource.dbo.Roulette ORDER BY Rate DESC");
	// $prizecount = odbc_num_rows($getprices);
	while($pricesarray = odbc_fetch_array($getprices)){
		$ItemID = $pricesarray["ItemID"];
		$Rate = $pricesarray["Rate"];
		$chances += [$ItemID => $Rate];
	}
	//print_r($chances);
	// echo $prizecount;
	function getRandomItem(array $chances){
		$selectArray = []; // Массив, из которого будем выбирать рандомное значение
		foreach ($chances as $item => $chance) {
			$selectArray = array_merge($selectArray, array_fill(0, $chance, $item));
		}
		shuffle($selectArray);
		return $selectArray[rand(0, sizeof($selectArray)-1)];
	}
	$results = [];
	$iters = 1;
	for ($i = 0; $i < $iters; $i++) {
		$result = getRandomItem($chances);
		$results[$result] = ($results[$result] ?? 0) + 1;
	}
	//print_r($results);
	//ksort($results);
	foreach ($results as $item => $chance) {
        $pre = odbc_prepare($conn, "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?");
        $result = odbc_execute($pre, array($item));
        $itemName = odbc_result($pre, "ItemName");
        $itemName = mb_convert_encoding($itemName, "UTF-8", "Windows-1254");
        //$upd = odbc_prepare($conn, "query_string")
        $queryCheckSlot = 'SELECT Slot FROM PS_Billing.dbo.Users_Product WHERE UserUID = ?';
		$prepareCheckSlot = odbc_prepare($conn, $queryCheckSlot);
		$resultCheckSlot = odbc_execute($prepareCheckSlot, array($UserUID));
		$slots = array();
		while ($row = odbc_fetch_array($prepareCheckSlot)) {array_push($slots, $row['Slot']);}
		$slot = 0;
		$limit = true;
		for ($i = 240; $i >= 0; $i--) {
			if (!in_array($i, $slots)) {
				$slot = $i;
				$limit = false;
			}
		}
		$prepo = odbc_prepare($conn, "SELECT Point FROM PS_UserData.dbo.Users_Master WHERE UserUID = ?");
		$exepo = odbc_execute($prepo, array($UserUID));
		$point = odbc_result($prepo, "Point");
		if($point >= $twist){
			$prepo2 = odbc_prepare($conn, "UPDATE PS_UserData.dbo.Users_Master SET Point=Point-? WHERE UserUID = ?");
			$exepo2 = odbc_execute($prepo2, array($twist, $UserUID));
			$itemCount = odbc_prepare($conn, "SELECT TOP 1 * FROM WebResource.dbo.Roulette WHERE ItemID = ?");
			$exeItemCount = odbc_execute($itemCount, array($item));
			$resItemCount = odbc_result($itemCount, "Count");
			$query = "INSERT INTO WebResource.dbo.RouletteLog (UserUID, Date) VALUES (?,GETDATE())";
	        $prepare = odbc_prepare($conn, $query);
	        $execute = odbc_execute($prepare, array($UserUID));
			$vare = odbc_exec($conn, "SELECT TOP 1 * FROM WebResource.dbo.Roulette ORDER BY NEWID()");
			$variablep = odbc_fetch_array($vare);
			$ItemID = $variablep['ItemID'];
			$Count = $variablep['Count'];
			$SQLUser = 'JoseSh2022';
			$SQLPass = '55bf09fa19f10be97b8c68ea8632aa27A';
			if(($dbConn = @odbc_connect("Driver={SQL Server};Server=127.0.0.1;",$SQLUser,$SQLPass)) == false)
			die('Error no conecto a la base de datos en roulette.php!');
		

			$de = odbc_prepare ($dbConn, "
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (?, ?, ?, ?, 'Ruleta_Premio', '', GETDATE())
				");
			$fffff = odbc_execute($de, array($UserUID, $slot, $ItemID, $Count));
			if($fffff>0)
			{
			$value = "<strong>SUCCESS |</strong> You received $itemName.";
			setcookie("suc", $value, time()+1,"/");
			header('Location: ../page/luckybox.php');
			}
	}else{
			$value = "<strong>ERROR |</strong> You do not have enough points.";
			setcookie("errors", $value, time()+1,"/");
			header('Location: ../page/luckybox.php');
	}
	}
}else{
	header("Location: ../page/luckybox.php");
}