<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'CREAR CUENTA';
    $root = $_SERVER['DOCUMENT_ROOT'];    
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

     if(isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> You have to logout to access this page.';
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
                            <div style="width: 500px;">
                      <form class="register-form" role="form" method="POST" action="../action/register.php">
                                    <div class="item-1"style="width: 300px;">
                                        <input  type="text" name="ID" value="" placeholder="USERNAME" maxlength='15' required/><br><br>
                                        <input type="text" name="Email" placeholder="E-MAIL" maxlength='40' required/><br><br>
                                        <input type="password" name="Password" placeholder="PASSWORD" maxlength='12' required/><br><br>
                                        <input type="password" name="Password_confirmation"  placeholder="REPEAT PASSWORD" maxlength='12' required/><br><br>
                                    </div>
                                    <div class="item-2">
                                        <div class="g-recaptcha" data-theme="dark" data-sitekey="<?=$key?>"></div>
                                    </div><br>
                                    <div class="item-3">
                                      <label for="checkboxSec"><input id="checkboxSec" type="checkbox"/>
                                        <b>By ticking the checkbox, you are agree to our <a href="../pages/REGLAS.php" target="_blank">REGLAS</a>.</b></label><br><br>
                                    </div>
                                    <button style="cursor: DPointer;" class="nice_button" name="send" id="benimbuton" disabled><i class='fas fa-user-plus'></i>&nbsp;&nbsp; CREAR CUENTA</button>
                                </form>
                            </div>
                           
</center>
  

    <script type="text/javascript">
      $(document).ready(function () {
  $('#checkboxSec').click(function () {
    $('#benimbuton').prop("disabled", !$("#checkboxSec").prop("checked")); 
  })
});

    </script>
                             
      
                </aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>