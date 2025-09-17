<!DOCTYPE html>
<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<?php

    session_start();
    $pageName = 'INICIO';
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
   PRONTO

</aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>