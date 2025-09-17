 <?php
  ob_start();
if (!empty($_POST)) {

	session_start();
	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';	
	$UserUID = $_SESSION['UserUID'];
	$UserID = $_SESSION['UserID'];
	$path = $_POST['path'];
	$CartPrice = filter_input(INPUT_POST, 'CartPrice', FILTER_SANITIZE_STRING);	

if (isset($_POST['purchase'])) {

	$pre = odbc_prepare($conn, "SELECT DPoint FROM PS_UserData.dbo.Users_Master WHERE UserID = ?");
	$exe = odbc_execute($pre, array($UserID));
	$DPoint = odbc_result($pre, "DPoint");	

	if ($DPoint >= $CartPrice) {

		$CartItemRowID = array();
		$sql = 'SELECT ItemRowID FROM WebResource.dbo.Cart WHERE UserID = ?';
		$pre = odbc_prepare($conn, $sql);
		$exe = odbc_execute($pre, array($UserID));
		while ($rows = odbc_fetch_array($pre)) {
			array_push($CartItemRowID, $rows['ItemRowID']);
		}
		foreach ($CartItemRowID as $ItemRowID) {	

		$sql = 'SELECT BasketCount FROM WebResource.dbo.Cart WHERE ItemRowID = ?';
		$pre = odbc_prepare($conn, $sql);
		$exe = odbc_execute($pre, array($ItemRowID));
		$BasketCount = odbc_result($pre, "BasketCount");

		$sql = 'SELECT * FROM WebResource.dbo.Itemmall WHERE RowID = ?';
		$pre = odbc_prepare($conn, $sql);
		$exe = odbc_execute($pre, array($ItemRowID));
		$ItemID = odbc_result($pre, "ItemID");
		$Count = odbc_result($pre, "Count");		
		$Price = odbc_result($pre, "Price");		

		$sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoreDPointItems WHERE UserUID = ?';
		$pre = odbc_prepare($conn, $sql);
		$exe = odbc_execute($pre, array($UserUID));

		$DatabaseSlots = array();
		while ($row = odbc_fetch_array($pre)) {
			array_push($DatabaseSlots, $row['Slot']);
		}

		$Slot = 0;
		$limit = true;
		for ($i = 240; $i >= 0; $i--) {
			if (!in_array($i, $DatabaseSlots)) {
				$Slot = $i;
				$limit = false;
			}
		}		

		$i = 0;
		while ($i < $BasketCount) {
		$InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
		$PreInsertItem = odbc_prepare($conn, $InsertItem);
		$ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Count));

		$InsertLog = "INSERT INTO WebResource.dbo.ItemmallLog (UserID, ItemID, Count, Price, Date) VALUES (?, ?, ?, ?, GETDATE())";
		$PreInsertLog = odbc_prepare($conn, $InsertLog);
		$ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $ItemID, $Count, $Price));	
		$Slot++;
		$i++;
		}		

	 	}
	
		$pre = odbc_prepare($conn, "UPDATE PS_UserData.dbo.Users_Master SET DPoint=DPoint-? WHERE UserUID = ?");
		$exe = odbc_execute($pre, array($CartPrice, $UserUID));

	    $sql = 'SELECT COUNT(*) AS Count FROM WebResource.dbo.Tiered WHERE UserID = ?';
	    $pre = odbc_prepare($conn, $sql);
	    $exe = odbc_execute($pre, array($UserID));
	    $Count = odbc_result($pre, "Count");

		if ($Count == 0) {
			$pre = odbc_prepare($conn, "INSERT INTO WebResource.dbo.Tiered (UserID,DPoint) VALUES (?,?)");
			$exe = odbc_execute($pre, array($UserID, $CartPrice));
		}else{
			$pre = odbc_prepare($conn, "UPDATE WebResource.dbo.Tiered SET DPoint=DPoint+? WHERE UserID = ?");
			$exe = odbc_execute($pre, array($CartPrice, $UserID));
		}		

		$pre = odbc_prepare($conn, "DELETE FROM WebResource.dbo.Cart WHERE UserID = ?");
		$exe = odbc_execute($pre, array($UserID));

		$value = "<strong>SUCCESS |</strong> Your DPoint is gone xD.";
        setcookie("suc", $value, time()+1,"/");
        header('Location: ..' . $path);	
	
	}else{
		  $value = "<strong>ERROR |</strong> You do not have enough DPoint.";
          setcookie("errors", $value, time()+1,"/");
          header('Location: ..' . $path);
      } 

}
 
 if (isset($_POST['empty'])) {

    $sql = "DELETE FROM WebResource.dbo.Cart WHERE UserID =?;";
    $pre = odbc_prepare($conn, $sql);
    $values = array($UserID);
    $success = odbc_execute($pre, $values);
    
    if($success){ 

        $value = "<strong>SUCCESS |</strong> Cart has been emptied.";
         setcookie("suc", $value, time()+1,"/");
         $value = '';
         setcookie("table", $value, time()+1,"/");
         header('Location: ..' . $path);
    }else{
         $value = "<strong>ERROR |</strong> Cart could not emptied.Try again.";
         setcookie("errors", $value, time()+1,"/");
        header('Location: ..' . $path);
          }
    }


 
}else{
   header('Location: ..' . $path);
}
?>