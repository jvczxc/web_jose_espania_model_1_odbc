 <?php
  ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $AdminID = $_SESSION['UserID'];

if (isset($_POST['search'])) {
 $UserID = filter_input(INPUT_POST, 'UserID', FILTER_SANITIZE_STRING);
 $sql = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE UserID = ?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($UserID);
 $success = odbc_execute($pre,$values);
 $count = odbc_result($pre,"Count");

 switch ($count) {
     case '0':
         $value = '<strong>ERROR |</strong> User could not found.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../edituser.php");
         break;     
     default:
         $sql = 'SELECT UserID,Pw,DPoint,Status,Leave,Email,UserIP FROM PS_UserData.dbo.Users_Master WHERE UserID = ?';
         $pre = odbc_prepare($conn, $sql);
         $values = array($UserID);
         $success = odbc_execute($pre,$values);
         $value = '<strong>SUCCESS |</strong> User found.';
         setcookie("suc", $value, time()+1,"/");
         break;
 }

 while ($rows = odbc_fetch_array($pre)) {
 $UID = $rows['UserID'];
 $Pw = $rows['Pw'];
 $DPoint = $rows['DPoint'];
 $Status = $rows['Status'];
 $Leave = $rows['Leave'];
 $UserIP = $rows['UserIP'];
 $Email = $rows['Email'];

 switch ($Status) {
     case '-5':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5' selected='selected'>BANNED</option>     
     </select>";
         break;
     case '16':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16' selected='selected'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>     
     </select>";
         break;
     case '32':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32' selected='selected'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>     
     </select>";
         break;
     case '48':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48' selected='selected'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>     
     </select>";
         break;
     case '64':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64' selected='selected'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>     
     </select>";
         break; 
     case '80':
     $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' >NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80' selected='selected'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>     
     </select>";
         break; 
    default:
    $SelectStatus="
     <select name='Status' class='form-control'>
     <option value='0' selected='selected'>NORMAL</option>
     <option value='16'>ADMIN</option>
     <option value='32'>Lv.4 GM</option>
     <option value='48'>Lv.3 GM</option>
     <option value='64'>Lv.2 GM</option>
     <option value='80'>Lv.1 GM</option>
     <option value='-5'>BANNED</option>
     </select>";
         break;
 }

$value = "
 <form method='POST' action='action/edituser.php'>
 
<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>USER</label>
<div class='col-sm-10'><input name='UID' value='$UID' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>PASSWORD</label>
<div class='col-sm-10'><input name='Pw' value='$Pw' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>E-MAIL</label>
<div class='col-sm-10'><input name='Email' value='$Email' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>STATUS</label>
<div class='col-sm-10'>$SelectStatus</div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>IP</label>
<div class='col-sm-10'><input name='UserIP' value='$UserIP' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>DPoint</label>
<div class='col-sm-10'><input name='DPoint' value='$DPoint' type='text' class='form-control'></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'>LEAVE</label>
<div class='col-sm-10'><input name='DPoint' value='$Leave' type='text' class='form-control'></div>
</div>

<div class='col-sm-10 offset-sm-2'>
<button class='btn btn-danger' name='cancel'><i class='metismenu-icon pe-7s-close-circle'></i> CANCEL</button>
<button class='btn btn-success' name='save'><i class='metismenu-icon pe-7s-check'></i> SAVE</button>
</div>
</div>
</form>";
setcookie("table", $value, time()+1,"/");
header("location: ../edituser.php");
}
}

if (isset($_POST['save'])) {
 $UID = filter_input(INPUT_POST, 'UID', FILTER_SANITIZE_STRING);
 $Pw = filter_input(INPUT_POST, 'Pw', FILTER_SANITIZE_STRING);
 $DPoint = filter_input(INPUT_POST, 'DPoint', FILTER_SANITIZE_STRING);
 $Leave = filter_input(INPUT_POST, 'Leave', FILTER_SANITIZE_STRING);
 $Status = filter_input(INPUT_POST, 'Status', FILTER_SANITIZE_STRING);

 $sql = 'UPDATE PS_UserData.dbo.Users_Master SET UserID =?,Pw =?,Status =?,Leave =?,DPoint =? WHERE UserID =?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($UID,$Pw,$Status,$Leave,$DPoint,$UID);
 $success = odbc_execute($pre,$values);

 if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'EDIT USER',GETDATE())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $UID);
    $success = odbc_execute($pre, $values);

    $value = '<strong>SUCCESS |</strong> Changes saved.';
    setcookie("suc", $value, time()+1,"/");
    $value = '';
    setcookie("table", $value, time()+1,"/");
    header("location: ../edituser.php");
 }else{
    $value = '<strong>ERROR |</strong> Changes could not saved.Try again.';
    setcookie("errors", $value, time()+1,"/");
    header("location: ../edituser.php");
 }

}

if (isset($_POST['cancel'])) {  

         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../edituser.php");   
    }

}else{
    header("Location: /");
}
?>