 <?php
  ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $AdminID = $_SESSION['UserID'];


 if (isset($_POST['read'])) {

 $RowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);
 $sql = 'SELECT RowID,UserID,Title,Text,Answer FROM WebResource.dbo.Support WHERE RowID = ?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($RowID);
 $success = odbc_execute($pre,$values);

 while ($rows = odbc_fetch_array($pre)) {
 $RowID = $rows['RowID'];
 $UserID = $rows['UserID'];
 $Title = $rows['Title'];
 $Text = $rows['Text'];
 $Answer = $rows['Answer'];

         
 $value = "
<form method='POST' action='action/supportrequests.php'>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'><strong>USER</strong></label>
<div class='col-sm-10'><input name='UserID' value='$UserID' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'><strong>TITLE</strong></label>
<div class='col-sm-10'><input name='Title' value='$Title' type='text' class='form-control' readonly></div>
</div>

<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'><strong>USER MESSAGE</strong></label>
<div class='col-sm-10'><textarea style='resize:none;' class='form-control' rows='5' readonly>$Text</textarea></div>
</div>
<div class='position-relative row form-group'>
<label class='col-sm-2 col-form-label'><strong>ANSWER</strong></label>
<div class='col-sm-10'><textarea class='form-control' style='resize:none;' rows='5' name='Answer'></textarea></div>
</div>

<input type='hidden' name='RowID' value='$RowID'>
<div class='col-sm-10 offset-sm-2'>
<button class='btn btn-danger' name='cancel'><i class='metismenu-icon pe-7s-close-circle'></i> CANCEL</button>
<button class='btn btn-success' name='reply'><i class='metismenu-icon pe-7s-check'></i> SAVE</button>
</div>

</form>";

    setcookie("table", $value, time()+1,"/");
    header("location: ../supportrequests.php");
 }
}


 if (isset($_POST['reply'])) {
 $RowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);
 $Answer = filter_input(INPUT_POST, 'Answer', FILTER_SANITIZE_STRING);
 $UserID = filter_input(INPUT_POST, 'UserID', FILTER_SANITIZE_STRING);

 $sql = 'UPDATE WebResource.dbo.Support SET Answer =?,Status = 1 WHERE RowID =?';
 $pre = odbc_prepare($conn, $sql);
 $values = array($Answer, $RowID);
 $success = odbc_execute($pre, $values);

if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'REPLY TICKET',GETDATE())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $UserID);
    $success = odbc_execute($pre, $values);

         $value = '<strong>SUCCESS |</strong> Support request has been replied.';
         setcookie("suc", $value, time()+1,"/");
         $value = "";
         setcookie("table", $value, time()+1,"/");
         header("location: ../supportrequests.php");
    }else{
         $value = '<strong>ERROR |</strong> Support request could not replied.Try again.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../supportrequests.php");
          }

 }



 if (isset($_POST['delete'])) {

    $RowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);
    $UserID = filter_input(INPUT_POST, 'UserID', FILTER_SANITIZE_STRING);

    $sql = "UPDATE WebResource.dbo.Support SET Status = 2 WHERE RowID =?;";
    $pre = odbc_prepare($conn, $sql);
    $values = array($RowID);
    $success = odbc_execute($pre, $values);
    
    if($success){

    $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, ?, 'DELETE TICKET',GETDATE())";
    $pre = odbc_prepare($conn, $sql);
    $values = array($AdminID, $UserID);
    $success = odbc_execute($pre, $values);

        $value = '<strong>SUCCESS |</strong> Support request has been deleted.';
         setcookie("suc", $value, time()+1,"/");
         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../supportrequests.php");
    }else{
         $value = '<strong>ERROR |</strong> Support request could not deleted.Try again.';
         setcookie("errors", $value, time()+1,"/");
         header("location: ../supportrequests.php");
          }
    }

if (isset($_POST['cancel'])) {
    

         $value = '';
         setcookie("table", $value, time()+1,"/");
         header("location: ../supportrequests.php");   
    }

}else{
    header("Location: /");
}
?>