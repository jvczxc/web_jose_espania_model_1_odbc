 <?php
   ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $AdminID = $_SESSION['UserID'];

if (isset($_POST['search'])) {
 $Charname = filter_input(INPUT_POST, 'Charname', FILTER_SANITIZE_STRING);

 $sql = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE Charname = ?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($Charname);
 $exe = odbc_execute($pre, $values);
 $count = odbc_result($pre,"Count");

 switch ($count) {
     case '0':
         $value = '<strong>ERROR |</strong> Character could not found.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../senditem.php");
         break;     
     default:
         $sql = 'SELECT * FROM PS_GameData.dbo.Chars WHERE Charname = ?';
         $pre = odbc_prepare($conn, $sql);
         $exe = odbc_execute($pre, array($Charname));
         $value = '<strong>SUCCESS |</strong> Character found.';
         setcookie("suc", $value, time()+1,"/");
         break;
 }
 
 while ($rows = odbc_fetch_array($pre)) {
 $UserUID = $rows['UserUID'];
 $CharName = $rows['CharName'];


 $value = "
 <form method='POST' action='action/senditem.php'>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>ITEM ID</label>
<div class='col-sm-10'><input name='ItemID' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>STACK</label>
<div class='col-sm-10'><input name='Stack' type='text' class='form-control'></div>
</div>

<input type='hidden' name='UserUID' value='$UserUID'>
<input type='hidden' name='CharName' value='$CharName'>
<div class='col-sm-10 offset-sm-2'>
<button class='btn btn-danger' name='cancel'><i class='metismenu-icon pe-7s-close-circle'></i> CANCEL</button>
<button class='btn btn-success' name='send'><i class='metismenu-icon pe-7s-check'></i> SEND</button>
</div>
</div>
</form>";
setcookie("table", $value, time()+1,"/");
header("location: ../senditem.php");
}
}

if (isset($_POST['send'])) {
 $UserUID = filter_input(INPUT_POST, 'UserUID', FILTER_SANITIZE_STRING);
 $CharName = filter_input(INPUT_POST, 'CharName', FILTER_SANITIZE_STRING);
 $ItemID = filter_input(INPUT_POST, 'ItemID', FILTER_SANITIZE_STRING);
 $Stack = filter_input(INPUT_POST, 'Stack', FILTER_SANITIZE_STRING);

$sql = 'SELECT Slot FROM PS_GameData.dbo.UserStoredDPointItems WHERE UserUID = ?';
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

$InsertItem = "INSERT INTO PS_GameData.dbo.UserStoredDPointItems (UserUID, Slot, ItemID, ItemCount, BuyDate) VALUES (?, ?, ?, ?, GETDATE())";
$PreInsertItem = odbc_prepare($conn, $InsertItem);
$ExeInsertItem = odbc_execute($PreInsertItem, array($UserUID, $Slot, $ItemID, $Stack));

 if($ExeInsertItem){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'SEND ITEM',GETDATE())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $CharName);
    $success = odbc_execute($pre, $values);

    $value = "<strong>SUCCESS |</strong> Item sent to $CharName. ";
    setcookie("suc", $value, time()+1,"/");
    $value = '';
    setcookie("table", $value, time()+1,"/");
    header("location: ../senditem.php");
 }else{
    $value = '<strong>ERROR |</strong> Item could not to send to $CharName.';
    setcookie("errors", $value, time()+1,"/");
    header("location: ../senditem.php");
 }
}

if (isset($_POST['cancel'])) {  

         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../senditem.php");   
    }

}else{
    header("Location: /");
}
?>