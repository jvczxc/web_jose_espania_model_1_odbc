<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Promo Code';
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
  <span><?= $servername ?> | <i><?= $pageName ?></i></span> <br><br>
<center>
 <div class="page-content">

<div style="width:300px;text-align: center;">
  <form class="register-form" role="form" method="POST" action="../action/promoDPoint.php">
  <input style="width: 100%;" type="text" name="promocode" placeholder="XXXX-XXXX-XXXX-XXXX" maxlength="30" required/><br><br>
  <div class="g-recaptcha" data-theme="dark" data-sitekey="<?= $key ?>"></div><br><br>
  <button class="nice_button" style="cursor: DPointer;" name="promo">USAR</button>
</form>
</div>

</div></div></div></div>
      </center> 

                </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>
   