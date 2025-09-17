<!DOCTYPE html>

<html lang="tr" class="tr">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Media';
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
        <span><?= $servername ?> | <i>MEDIA</i></span><br><br>

  <center>
<div style="width: 90%;">
  <a href='../assets/images/media/wallpaper.jpg' class='lightview' data-lightview-group='example'>
    <img style="width: 192px;height: 120px;margin-left: 20px" src='../assets/images/media/wallpaper.jpg' alt=''/>
  </a>
  <a href='../assets/images/media/wallpaper.jpg' class='lightview' data-lightview-group='example'>
    <img style="width: 192px;height: 120px;margin-left: 20px" src='../assets/images/media/wallpaper.jpg' alt=''/>
  </a>  <a href='../assets/images/media/wallpaper.jpg' class='lightview' data-lightview-group='example'>
    <img style="width: 192px;height: 120px;margin-left: 20px" src='../assets/images/media/wallpaper.jpg' alt=''/>
  </a>
</div> </center> <br><br>

    <center>
<iframe width="560" height="315" src="https://www.youtube.com/embed/iG6u2sHO-4k" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>


    </center>
                           
      
                </aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>