<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'SOPORTE';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

     if(!isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> You have to login to access this page.';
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
        <span><?= $servername ?> | <i><?= $pageName ?></i></span>
<br><br>

<center>
  <div style="width: 300px;"> 
    <form class="register-form" role="form" method="POST" action="../action/inform.php">
        <div class="item-1"style="width: 300px;">
          <input type="text" name="title" value="" placeholder="TOPIC" maxlength='50' required style="margin-top:20px;"/>  <br><br>
            <textarea rows="10" cols="39" name="text" placeholder="MESSAGE"></textarea>
           
        </div><br>
        <div class="item-2">
            <div class="g-recaptcha" data-theme="dark" data-sitekey="<?=$key?>"></div>
        </div><br>
        <button style="cursor: DPointer;" class="nice_button"  name="inform"><i class="fas fa-envelope"></i> ENVIAR</button>
    </form>
        <br><br><br>
    
  </div>
</center>
                           

         <table class="nice_table" style="text-align: center;">
     
        <tr>
          <td scope="col">TITULO</td>
          <td scope="col">ASUNTO</td>
          <td scope="col">ESTADO</td>
        </tr>
     

        <?php

            $UserID = $_SESSION["UserID"];

            $allquery = "SELECT * FROM WebResource.dbo.SOPORTE WHERE UserID = ? ORDER BY RowID asc";
            $preallquery = odbc_prepare($conn, $allquery);
            $exeallquery = odbc_execute($preallquery, array($UserID));

            while ($rows = odbc_fetch_array($preallquery)) {

                $RowID = $rows['RowID'];
                $Title = $rows['Title'];
                $Text = $rows['Text'];
                $Status = $rows['Status'];
                $Date = $rows['Date'];

                switch ($Status) {
                    case '0':
                        $answer = '<td style="color: #ffb100;">WAITING</td>';
                        break;
                    case '2':
                        $answer = '<td style="color: #ff0000;">DELETED</td>';
                        break;                   
                    default:
                        $answer = '<td style="color: #1bff00;"><a style="color: #1bff00;" href="../page/SOPORTEs.php">RESPONDIDO</a></td>';
                        break;
                }

                echo "
                <tr>
                    <td title='$Text'>$Title</td>
                    <td>$Date</td>
                    $answer
                </tr>";
            }
        ?>
       
    </table>
  

    
 
      
                </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>