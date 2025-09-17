 <?php
   ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $AdminID = $_SESSION['UserID'];


if (isset($_POST['unban'])) {
 $UserID = filter_input(INPUT_POST, 'UserID', FILTER_SANITIZE_STRING);

 $sql = 'UPDATE PS_UserData.dbo.Users_Master SET Status = 0 WHERE UserID =?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($UserID);
 $success = odbc_execute($pre, $values);

if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'UNBAN',getdate())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $UserID);
    $success = odbc_execute($pre, $values);

         $value = '<strong>SUCCESS |</strong> User status has been changed.';
         setcookie("suc", $value, time()+1,"/");
         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../bannedusers.php");
    }else{
         $value = '<strong>ERROR |</strong> User status could not changed.Try again.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../bannedusers.php");
          }

 }

}else{
    header("Location: /");
}
?>