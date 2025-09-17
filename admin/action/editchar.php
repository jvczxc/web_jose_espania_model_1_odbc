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
         header("location: ../editchar.php");
         break;     
     default:
         $sql = 'SELECT * FROM PS_GameData.dbo.Chars A
                 FULL OUTER JOIN PS_UserData.dbo.Users_Master B 
                 ON A.UserUID = B.UserUID
                 WHERE A.CharName = ?';
         $pre = odbc_prepare($conn, $sql);
         $exe = odbc_execute($pre, array($Charname));
         $value = '<strong>SUCCESS |</strong> Character found.';
         setcookie("suc", $value, time()+1,"/");
         break;
 }
 
 while ($rows = odbc_fetch_array($pre)) {
 $UserID = $rows['UserID'];
 $UserIP = $rows['UserIp'];
 $CharID = $rows['CharID'];
 $Char = $rows['CharName'];
 $Slot = $rows['Slot'];
 $Family = $rows['Family'];
 $Job = $rows['Job'];
 $Level = $rows['Level'];
 $Map = $rows['Map'];
 $Money = $rows['Money'];
 $K1 = $rows['K1'];
 $K2 = $rows['K2'];

 $value = "
 <form method='POST' action='action/editchar.php'>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>USER</label>
<div class='col-sm-10'><input name='UserID' value='$UserID' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>CHARACTER</label>
<div class='col-sm-10'><input name='Char' value='$Char' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>IP</label>
<div class='col-sm-10'><input name='UserIP' value='$UserIP' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>SLOT</label>
<div class='col-sm-10'><input name='Slot' value='$Slot' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>FAMILY</label>
<div class='col-sm-10'><input name='Family' value='$Family' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>JOB</label>
<div class='col-sm-10'><input name='Job' value='$Job' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>LEVEL</label>
<div class='col-sm-10'><input name='Level' value='$Level' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>MAP</label>
<div class='col-sm-10'><input name='Map' value='$Map' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>GOLD</label>
<div class='col-sm-10'><input name='Money' value='$Money' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>KILL</label>
<div class='col-sm-10'><input name='K1' value='$K1' type='text' class='form-control'></div>
</div>
<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>DEATH</label>
<div class='col-sm-10'><input name='K2' value='$K2' type='text' class='form-control'></div>
</div>

<input type='hidden' name='CharID' value='$CharID'>

<div class='col-sm-10 offset-sm-2'>
<button class='btn btn-danger' name='cancel'><i class='metismenu-icon pe-7s-close-circle'></i> CANCEL</button>
<button class='btn btn-success' name='save'><i class='metismenu-icon pe-7s-check'></i> SAVE</button>
</div>
</div>
</form>";
setcookie("table", $value, time()+1,"/");
header("location: ../editchar.php");
}
}

if (isset($_POST['save'])) {
 $CharID = filter_input(INPUT_POST, 'CharID', FILTER_SANITIZE_STRING);
 $Char = filter_input(INPUT_POST, 'Char', FILTER_SANITIZE_STRING);
 $Slot = filter_input(INPUT_POST, 'Slot', FILTER_SANITIZE_STRING);
 $Family = filter_input(INPUT_POST, 'Family', FILTER_SANITIZE_STRING);
 $Job = filter_input(INPUT_POST, 'Job', FILTER_SANITIZE_STRING);
 $Level = filter_input(INPUT_POST, 'Level', FILTER_SANITIZE_STRING);
 $Map = filter_input(INPUT_POST, 'Map', FILTER_SANITIZE_STRING);
 $Money = filter_input(INPUT_POST, 'Money', FILTER_SANITIZE_STRING);
 $K1 = filter_input(INPUT_POST, 'K1', FILTER_SANITIZE_STRING);
 $K2 = filter_input(INPUT_POST, 'K2', FILTER_SANITIZE_STRING);

 $sql = 'UPDATE PS_GameData.dbo.Chars SET CharName =?,Slot =?,Family =?,Job =?,Level =?,Map =?, Money =?, K1 =?,K2 =? WHERE CharID =?';
 $pre = odbc_prepare($conn, $sql);
 $success = odbc_execute($pre, array($Char,$Slot,$Family,$Job,$Level,$Map,$Money,$K1,$K2,$CharID));

  if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'EDIT CHARACTER',GETDATE())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $Char);
    $success = odbc_execute($pre, $values);

    $value = '<strong>SUCCESS |</strong> Changes saved.';
    setcookie("suc", $value, time()+1,"/");
    $value = '';
    setcookie("table", $value, time()+1,"/");
    header("location: ../editchar.php");
 }else{
    $value = '<strong>ERROR |</strong> Changes could not saved.Try again.';
    setcookie("errors", $value, time()+1,"/");
    header("location: ../editchar.php");
 }
}

if (isset($_POST['cancel'])) {  

         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../editchar.php");   
    }

}else{
    header("Location: /");
}
?>