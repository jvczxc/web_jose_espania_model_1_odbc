<!DOCTYPE html>

<html lang="tr" class="tr">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'ESCALAS';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];
    $path = $_SERVER["REQUEST_URI"];
    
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
        <span><?= $servername ?> | <i><?= $pageName ?></i></span>
<br><br>

<?php 
			$SQLUser = 'JoseSh2022';
			$SQLPass = '55bf09fa19f10be97b8c68ea8632aa27A';
			if(($dbConn = @odbc_connect("Driver={SQL Server};Server=127.0.0.1;",$SQLUser,$SQLPass)) == false)
			die('Error no conecto a la base de datos en roulette.php!');

    $deaas = odbc_prepare ($dbConn, 'SELECT * FROM WebResource.dbo.Tiered WHERE UserID = ?');
    odbc_execute($deaas, array($UserID));
    $punte = odbc_fetch_array($deaas);
	$SpentPoint = $punte['Point'];
	
    $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array('1'));
    $Tier1 = odbc_result($pre, "Point");    

    $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array('2'));
    $Tier2 = odbc_result($pre, "Point");  

    $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array('3'));
    $Tier3 = odbc_result($pre, "Point");     

    $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array('4'));
    $Tier4 = odbc_result($pre, "Point");   

    $full = odbc_prepare($dbConn, 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?');
    odbc_execute($full, array('5'));
    $Tier5 = odbc_fetch_array($full);
	$SpentPoint = $Tier5['Point'];

    $Progress = (100*$SpentPoint)/5;//$Tier5;

    $sql = 'SELECT COUNT(*) AS Count FROM WebResource.dbo.TieredRewardLog WHERE UserID = ?';
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($UserID));
    $Count = odbc_result($pre, "Count");    

    switch ($Count) {         
        case '1':
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;
        case '2':
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;
        case '3':
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;  
        case '4':
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;
        case '5':
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:green;' class='fas fa-check-circle fa-2x'></i> REDEEMED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;
        default:
            if ($SpentPoint >= $Tier1) { $Lock1 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock1 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier2) { $Lock2 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock2 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier3) { $Lock3 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock3 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier4) { $Lock4 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock4 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            if ($SpentPoint >= $Tier5) { $Lock5 ="<i style='color:orange;' class='fas fa-lock-open fa-2x'></i> UNLOCKED"; }
            else { $Lock5 ="<i style='color:orange;' class='fas fa-lock fa-2x'></i> LOCKED"; }
            break;
    }

?>


<table>
        <td>
            <img src="../assets/images/en_logo.png">          
        </td>
        <tr>
            <td><a>
                <strong style="color:grey;">TUS PUNTOS GASTADOS | </strong><?= $SpentPoint ?> 
                <img src="../assets/images/ap_32x32.png"></a>
            </td>      
        </tr>      
  </table>

  <div class="progress" style="width:100%;position:relative;right: 12px;">
    <div class="progress-bar progress-bar-success" role="progressbar" style="width:<?= $Progress ?>%"></div>
  </div>
  <table style="margin: 10px;"> 
            <form method="POST" action="../action/spender.php">
            <td>        
                <input type='hidden' name='path' value='<?= $path ?>'>
                <button type="submit" style="cursor: DPointer;width:150px;position: relative;left: 470px;" class="nice_button" name="redeem"><i class="fas fa-registered"></i> RECLAMAR</button>
            </td>           
            </form>     
        </tr>
    </table>
    <img src="../assets/images/spender.gif"></a>
  
<div style="text-align: center;position: relative;right: 12px;top: 25px;">
  <button style="text-align: left;margin: 5px;width: 130px;height: 42px;padding: 0px;" class="nice_button" onclick="openContent(event, '0')" id="defaultOpen">
  <img src="../assets/images/question.jpg"><strong> <?= $Tier1 ?> <img style="width: 28px;" src="../assets/images/ap_32x32.png"> </strong></button>
  <button style="text-align: left;margin: 5px;width: 130px;height: 42px;padding: 0px;" class="nice_button" onclick="openContent(event, '1')">
  <img src="../assets/images/question.jpg"><strong> <?= $Tier2 ?> <img style="width: 28px;" src="../assets/images/ap_32x32.png"> </strong></button>
  <button style="text-align: left;margin: 5px;width: 130px;height: 42px;padding: 0px;" class="nice_button" onclick="openContent(event, '2')">
  <img src="../assets/images/question.jpg"><strong> <?= $Tier3 ?> <img style="width: 28px;" src="../assets/images/ap_32x32.png"> </strong></button>
  <button style="text-align: left;margin: 5px;width: 130px;height: 42px;padding: 0px;" class="nice_button" onclick="openContent(event, '3')">
  <img src="../assets/images/question.jpg"><strong> <?= $Tier4 ?> <img style="width: 28px;" src="../assets/images/ap_32x32.png"> </strong></button>
  <button style="text-align: left;margin: 5px;width: 130px;height: 42px;padding: 0px;" class="nice_button" onclick="openContent(event, '4')">
  <img src="../assets/images/question.jpg"><strong> <?= $Tier5 ?> <img style="width: 28px;" src="../assets/images/ap_32x32.png"> </strong></button>
</div>

<div id="0" class="tabcontent" style="text-align: center;position: relative;right: 12px;top: 50px;">
     <table class="nice_table nice_button nice_active" style="padding: 30px;">     
        <tr>
            <td><a style="position:relative;left:75px;">ICONO</a></td>
            <td><a style="position: relative;left: 175px;">ITEM</a></td>
            <td><a style="position: relative;left: 275px;">STACK</a></td>
            <td><a style="position: relative;left: 300px;top: -20px;"><?= $Lock1 ?></a></td>
        </tr>
        <?php 

           $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
           $stmt = odbc_prepare($conn, $sql);
           $success = odbc_execute($stmt, array('1'));

           while ($rows = odbc_fetch_array($stmt)) {

             $Icon = $rows['Icon'];
             $ItemID = $rows['ItemID'];             
             $Stack = $rows['Count'];             

            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            echo "
            <tr>
             <td><img style='position:relative;left:75px;' class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
             <td><input style='width:150px;position:relative;left:175px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>
             <td><input style='width:50px;position:relative;left:275px;' class='nice_button' name='ItemName' value='$Stack' readonly></td>
            <tr>"; }

        ?>      
    </table>
</div>

<div id="1" class="tabcontent" style="text-align: center;position: relative;right: 12px;top: 50px;">
     <table class="nice_table nice_button nice_active" style="padding: 30px;">  
        <tr>
            <td><a style="position:relative;left:75px;">ICONO</a></td>
            <td><a style="position: relative;left: 175px;">ITEM</a></td>
            <td><a style="position: relative;left: 275px;">STACK</a></td>
            <td><a style="position: relative;left: 300px;top: -20px;"><?= $Lock2 ?></a></td>
        </tr>
        <?php 

           $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
           $stmt = odbc_prepare($conn, $sql);
           $success = odbc_execute($stmt, array('2'));

           while ($rows = odbc_fetch_array($stmt)) {

             $Icon = $rows['Icon'];
             $ItemID = $rows['ItemID'];             
             $Stack = $rows['Count'];             

            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            echo "
            <tr>
             <td><img style='position:relative;left:75px;' class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
             <td><input style='width:150px;position:relative;left:175px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>
             <td><input style='width:50px;position:relative;left:275px;' class='nice_button' name='ItemName' value='$Stack' readonly></td>
            <tr>"; }

        ?>      
    </table>
</div>

<div id="2" class="tabcontent" style="text-align: center;position: relative;right: 12px;top: 50px;">
     <table class="nice_table nice_button nice_active" style="padding: 30px;">  
        <tr>
            <td><a style="position:relative;left:75px;">ICONO</a></td>
            <td><a style="position: relative;left: 175px;">ITEM</a></td>
            <td><a style="position: relative;left: 275px;">STACK</a></td>
            <td><a style="position: relative;left: 300px;top: -20px;"><?= $Lock3 ?></a></td>
        </tr>
        <?php 

           $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
           $stmt = odbc_prepare($conn, $sql);
           $success = odbc_execute($stmt, array('3'));

           while ($rows = odbc_fetch_array($stmt)) {

             $Icon = $rows['Icon'];
             $ItemID = $rows['ItemID'];             
             $Stack = $rows['Count'];             

            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            echo "
            <tr>
             <td><img style='position:relative;left:75px;' class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
             <td><input style='width:150px;position:relative;left:175px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>
             <td><input style='width:50px;position:relative;left:275px;' class='nice_button' name='ItemName' value='$Stack' readonly></td>
            <tr>"; }

        ?>      
    </table>
</div>


<div id="3" class="tabcontent" style="text-align: center;position: relative;right: 12px;top: 50px;">
     <table class="nice_table nice_button nice_active" style="padding: 30px;">  
        <tr>
            <td><a style="position:relative;left:75px;">ICONO</a></td>
            <td><a style="position: relative;left: 175px;">ITEM</a></td>
            <td><a style="position: relative;left: 275px;">STACK</a></td>
            <td><a style="position: relative;left: 300px;top: -20px;"><?= $Lock4 ?></a></td>
        </tr>
        <?php 

           $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
           $stmt = odbc_prepare($conn, $sql);
           $success = odbc_execute($stmt, array('4'));

           while ($rows = odbc_fetch_array($stmt)) {

             $Icon = $rows['Icon'];
             $ItemID = $rows['ItemID'];             
             $Stack = $rows['Count'];             

            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            echo "
            <tr>
             <td><img style='position:relative;left:75px;' class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
             <td><input style='width:150px;position:relative;left:175px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>
             <td><input style='width:50px;position:relative;left:275px;' class='nice_button' name='ItemName' value='$Stack' readonly></td>
            <tr>"; }

        ?>      
    </table>
</div>

<div id="4" class="tabcontent" style="text-align: center;position: relative;right: 12px;top: 50px;">
     <table class="nice_table nice_button nice_active" style="padding: 30px;">  
        <tr>
            <td><a style="position:relative;left:75px;">ICONO</a></td>
            <td><a style="position: relative;left: 175px;">ITEM</a></td>
            <td><a style="position: relative;left: 275px;">STACK</a></td>
            <td><a style="position: relative;left: 300px;top: -20px;"><?= $Lock5 ?></a></td>
        </tr>
        <?php 

           $sql = 'SELECT * FROM WebResource.dbo.TieredReward WHERE Tier = ?';
           $stmt = odbc_prepare($conn, $sql);
           $success = odbc_execute($stmt, array('5'));

           while ($rows = odbc_fetch_array($stmt)) {

             $Icon = $rows['Icon'];
             $ItemID = $rows['ItemID'];             
             $Stack = $rows['Count'];             

            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            echo "
            <tr>
             <td><img style='position:relative;left:75px;' class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
             <td><input style='width:150px;position:relative;left:175px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>
             <td><input style='width:50px;position:relative;left:275px;' class='nice_button' name='ItemName' value='$Stack' readonly></td>
            <tr>"; }

        ?>      
    </table>
</div>
  
<script>
function openContent(evt, contentName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(contentName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();

var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.display === "block") {
      content.style.display = "none";
    } else {
      content.style.display = "block";
    }
  });
}

</script>    
                </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>
   