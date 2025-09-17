<!DOCTYPE html>

<html lang="tr" class="tr">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'CAMBIAR CONTRASEÑA';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

    if(!isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> Tienes que iniciar sesion para acceder a esta pagina.';
        setcookie("errors", $value, time()+5,"/");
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
                     <form class="register-form" role="form" method="POST" action="../action/pwchange.php">
                                    <div class="item-1">
                                        <input type="password" name="OldPassword" value="" placeholder="VIEJA CONTRASEÑA" maxlength='12' required/><br><br>
                                        <input type="password" name="NewPassword" placeholder="NUEVA CONTRASEÑA" maxlength='12' required/><br><br>
                                        <input type="password" name="NewConfirmPassword" placeholder="REPITE LA NUEVA CONTRASEÑA" maxlength='12' required/><br><br>
                                    </div>
                                    <div class="item-2">
                                        <div class="g-recaptcha" data-theme="dark" data-sitekey="<?=$key?>"></div>
                                    </div><br>
                                    <button style="cursor: DPointer;" class="nice_button" name="change"><i class="fas fa-exchange-alt"></i> CAMBIAR CONTRASEÑA</button>
                                </form>
                            </div>
                           
</center>
    
                             
      
                </aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>
   