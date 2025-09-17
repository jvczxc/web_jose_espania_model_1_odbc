 <?php
  ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $UserID = $_SESSION['UserID'];
    $UserUID = $_SESSION['UserUID'];
    $path = $_POST['path'];

if (isset($_POST['redeem'])) {
    $sql = 'SELECT COUNT(*) AS Count FROM WebResource.dbo.TieredRewardLog WHERE UserID = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($UserID));
    $Count = odbc_result($pre, "Count");

    switch ($Count) {
        case '0':
            $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($UserID));
            $SpentDPoint = odbc_result($pre, "DPoint");

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            $RewardDPoint = odbc_result($pre, "DPoint");

            if ($SpentDPoint >= $RewardDPoint) {

            $TieredArray = array();
            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            while ($rows = odbc_fetch_array($pre)) {
                array_push($TieredArray, $rows['ItemID']);
            }

            foreach ($TieredArray as $TieredReward) { 

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE ItemID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($TieredReward));
            $ItemID = odbc_result($pre, "ItemID");
            $Stack = odbc_result($pre, "Count");         

            $sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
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

            $InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
            $PreInsertItem = odbc_prepare($conn, $InsertItem);
            $ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

            } 

            $InsertLog = "INSERT INTO WebResource.dbo.TieredRewardLog (UserID, Tier, Date) VALUES (?, ?, GETDATE())";
            $PreInsertLog = odbc_prepare($conn, $InsertLog);
            $ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $Count+1));

            $value = "<strong>SUCCESS |</strong> Tiered reward Lv.1 redeemed.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path); 

            }
            else{

            $value = "<strong>ERROR |</strong> To unlock this tier, you need to spend $RewardDPoint DPoint!";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);

            }
            break;
        case '1':
            $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($UserID));
            $SpentDPoint = odbc_result($pre, "DPoint");

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            $RewardDPoint = odbc_result($pre, "DPoint");

            if ($SpentDPoint >= $RewardDPoint) {

            $TieredArray = array();
            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            while ($rows = odbc_fetch_array($pre)) {
                array_push($TieredArray, $rows['ItemID']);
            }

            foreach ($TieredArray as $TieredReward) { 

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE ItemID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($TieredReward));
            $ItemID = odbc_result($pre, "ItemID");
            $Stack = odbc_result($pre, "Count");         

            $sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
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

            $InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
            $PreInsertItem = odbc_prepare($conn, $InsertItem);
            $ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

            } 

            $InsertLog = "INSERT INTO WebResource.dbo.TieredRewardLog (UserID, Tier, Date) VALUES (?, ?, GETDATE())";
            $PreInsertLog = odbc_prepare($conn, $InsertLog);
            $ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $Count+1));

            $value = "<strong>SUCCESS |</strong> Tiered reward Lv.2 redeemed.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path); 

            }
            else{

            $value = "<strong>ERROR |</strong> To unlock this tier, you need to spend $RewardDPoint DPoint!";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);

            }
            break;  
        case '2':
            $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($UserID));
            $SpentDPoint = odbc_result($pre, "DPoint");

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            $RewardDPoint = odbc_result($pre, "DPoint");

            if ($SpentDPoint >= $RewardDPoint) {

            $TieredArray = array();
            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            while ($rows = odbc_fetch_array($pre)) {
                array_push($TieredArray, $rows['ItemID']);
            }

            foreach ($TieredArray as $TieredReward) { 

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE ItemID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($TieredReward));
            $ItemID = odbc_result($pre, "ItemID");
            $Stack = odbc_result($pre, "Count");         

            $sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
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

            $InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
            $PreInsertItem = odbc_prepare($conn, $InsertItem);
            $ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

            } 

            $InsertLog = "INSERT INTO WebResource.dbo.TieredRewardLog (UserID, Tier, Date) VALUES (?, ?, GETDATE())";
            $PreInsertLog = odbc_prepare($conn, $InsertLog);
            $ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $Count+1));

            $value = "<strong>SUCCESS |</strong> Tiered reward Lv.3 redeemed.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path); 

            }
            else{

            $value = "<strong>ERROR |</strong> To unlock this tier, you need to spend $RewardDPoint DPoint!";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);

            }
            break;
        case '3':
            $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($UserID));
            $SpentDPoint = odbc_result($pre, "DPoint");

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            $RewardDPoint = odbc_result($pre, "DPoint");

            if ($SpentDPoint >= $RewardDPoint) {

            $TieredArray = array();
            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            while ($rows = odbc_fetch_array($pre)) {
                array_push($TieredArray, $rows['ItemID']);
            }

            foreach ($TieredArray as $TieredReward) { 

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE ItemID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($TieredReward));
            $ItemID = odbc_result($pre, "ItemID");
            $Stack = odbc_result($pre, "Count");         

            $sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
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

            $InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
            $PreInsertItem = odbc_prepare($conn, $InsertItem);
            $ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

            } 

            $InsertLog = "INSERT INTO WebResource.dbo.TieredRewardLog (UserID, Tier, Date) VALUES (?, ?, GETDATE())";
            $PreInsertLog = odbc_prepare($conn, $InsertLog);
            $ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $Count+1));

            $value = "<strong>SUCCESS |</strong> Tiered reward Lv.4 redeemed.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path); 

            }
            else{

            $value = "<strong>ERROR |</strong> To unlock this tier, you need to spend $RewardDPoint DPoint!";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);

            }
            break;
        case '4':
            $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($UserID));
            $SpentDPoint = odbc_result($pre, "DPoint");

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            $RewardDPoint = odbc_result($pre, "DPoint");

            if ($SpentDPoint >= $RewardDPoint) {

            $TieredArray = array();
            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($Count+1));
            while ($rows = odbc_fetch_array($pre)) {
                array_push($TieredArray, $rows['ItemID']);
            }

            foreach ($TieredArray as $TieredReward) { 

            $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE ItemID = ?';
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($TieredReward));
            $ItemID = odbc_result($pre, "ItemID");
            $Stack = odbc_result($pre, "Count");         

            $sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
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

            $InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
            $PreInsertItem = odbc_prepare($conn, $InsertItem);
            $ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

            } 

            $InsertLog = "INSERT INTO WebResource.dbo.TieredRewardLog (UserID, Tier, Date) VALUES (?, ?, GETDATE())";
            $PreInsertLog = odbc_prepare($conn, $InsertLog);
            $ExeInsertLog = odbc_execute($PreInsertLog, array($UserID, $Count+1));

            $value = "<strong>SUCCESS |</strong> Tiered reward Lv.5 redeemed.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path); 

            }
            else{

            $value = "<strong>ERROR |</strong> To unlock this tier, you need to spend $RewardDPoint DPoint!";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);

            }
            break;         
        default:
            $value = "<strong>ERROR |</strong> You got every award you could get.";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path); 
            break;
    }


}

if (isset($_POST['again'])) {

    $sql = 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($UserID));
    $SpentDPoint = odbc_result($pre, "DPoint");

    if ($SpentDPoint > 0) {
        $pre = odbc_prepare($conn, "UPDATE WebResource.dbo.Tiered SET DPoint=0 WHERE UserID = ?");
        $exe = odbc_execute($pre, array($UserID));

        $sql = "DELETE FROM WebResource.dbo.TieredRewardLog WHERE UserID =?;";
        $pre = odbc_prepare($conn, $sql);
        $values = array($UserID);
        $success = odbc_execute($pre, $values);

        $value = "<strong>SUCCESS |</strong> All your progress has been deleted.";
        setcookie("suc", $value, time()+1,"/");
        header('Location: ..' . $path);
    }else{
         $value = "<strong>ERROR |</strong> You could not join again.";
         setcookie("errors", $value, time()+1,"/");
        header('Location: ..' . $path);
          }
    }
 
}else{
   header('Location: ..' . $path);
}
?>