<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'DESCARGAR';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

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
    <div style="width: 50%;margin-top:25px;">
        <table class="nice_table">
            <tr>
                <td style="width:500px;"><?= $servername ?> | <strong style="color: #e8a71b;"> GOOGLE DRIVE </strong><p><?= $publicationdate ?> - <?= $clientsize ?></p></td>
                <td> <input style="cursor: DPointer;" type="submit" name="login_submit" value="DESCARGAR" onclick="location.href='<?= $googledrive ?>';"></td>               
            </tr>   
        </table>
        <table class="nice_table">
           <tr>
                <td style="width:500px;"><?= $servername ?> | <strong style="color: #e8a71b;"> MEGA </strong><p><?= $publicationdate ?> - <?= $clientsize ?></p></td>
                <td> <input style="cursor: DPointer;" type="submit" name="login_submit" value="DESCARGAR" onclick="location.href='<?= $mega ?>';"></td>

            </tr>   
        </table>
        <table class="nice_table">
           <tr>
                <td style="width:500px;"><?= $servername ?> | <strong style="color: #e8a71b;"> MEDIAFIRE </strong><p><?= $publicationdate ?> - <?= $clientsize ?></p></td>
                <td> <input style="cursor: DPointer;" type="submit" name="login_submit" value="DESCARGAR" onclick="location.href='<?= $mediafire ?>';"></td>

            </tr>   
        </table>
    </div>
</center>
                             
      
                </aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>