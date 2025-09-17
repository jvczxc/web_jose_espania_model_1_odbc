<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'SOPORTE Requests';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

     if(!isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> Tienes que iniciar sesion para acceder a esta pagina.';
        setcookie("errors", $value, time()+1,"/");
        header("location: ../");
    }

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';

    ?>
    <title><?= $servername ?> | <?= $pageName ?></title>

<?php require_once $root . '/template/body.php';    ?>
  <aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">
  <div class='content_header border_box'>
        <span><?= $servername ?> | <i><?= $pageName ?></i></span><br><br>

    <?php

$UserID = $_SESSION["UserID"];

$allquery = "SELECT * FROM WebResource.dbo.SOPORTE WHERE UserID = ? and Status = ? ORDER BY RowID desc";
$preallquery = odbc_prepare($conn, $allquery);
$exeallquery = odbc_execute($preallquery, array($UserID,1));

while ($rows = odbc_fetch_array($preallquery)) {

    $Title = $rows['Title'];   
    $Answer = $rows['Answer'];
    $Answer = mb_convert_encoding($Answer, "UTF-8", "Windows-1254");   


    echo "
    <div style='width:90%;margin-left:5%;' class='nice_button'>
            <div>
               <h6 style='font-weight: bold;color:#ccc;''>$Title</h6></p><br>
            </div>
            
                <div class='text'><p markdown='1'>$Answer</p>
                </div>         
        </div> <br><br>";
}
                                    ?>

    
                             
      
                </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>
   