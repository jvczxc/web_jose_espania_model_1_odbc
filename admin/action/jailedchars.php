 <?php
   ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $AdminID = $_SESSION['UserID'];


 if (isset($_POST['unjail'])) {
 $CharName = filter_input(INPUT_POST, 'Char', FILTER_SANITIZE_STRING);

 $sql = "UPDATE PS_GameData.dbo.Chars SET Map = 42,PosX = '200',PosY = '3', PosZ = '72' WHERE CharName =?";
 $pre = odbc_prepare($conn, $sql);
 $values = array($CharName);
 $success = odbc_execute($pre, $values);

if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'UNJAIL',getdate())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID,  $CharName);
    $success = odbc_execute($pre, $values);

         $value = '<strong>SUCCESS |</strong> Character has been teleported to auction house.';
         setcookie("suc", $value, time()+1,"/");
         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../jailedchars.php");
    }else{
         $value = '<strong>ERROR |</strong> Character could not teleported to auction house.Try again.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../jailedchars.php");
          }

 }

}else{
    header("Location: /");
}
?>