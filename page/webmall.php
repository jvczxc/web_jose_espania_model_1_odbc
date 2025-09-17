<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Web Mall';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];    

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';   

      if(isset($_SESSION["session_id"])){
         $UserID = $_SESSION['UserID'];

         $profileQuery = "SELECT DPoint FROM PS_UserData.dbo.Users_Master WHERE UserID=?";
         $profilePrepare = odbc_prepare($conn, $profileQuery);
         $profileExecute = odbc_execute($profilePrepare, array($UserID));

         $DPoint = odbc_result($profilePrepare, "DPoint");
    } 

   

    ?>
    <title><?= $servername ?> | <?= $pageName ?></title>

 <?php
    if (isset($_COOKIE['suc'])) {
        $suc = $_COOKIE['suc'];
        echo "<body class='theme_havoc' onload='bootstrapAlertSuccess();'>";
    }
    else if (isset($_COOKIE['errors'])) {
    $errors = $_COOKIE['errors'];
    echo "<body class='theme_havoc' onload='bootstrapAlertError();'>";
    }
    else {
     echo "<body class='theme_havoc'>";
    }

?>
<script>
    function bootstrapAlertSuccess() {
        $.bootstrapGrowl('<?= $suc ?>', {
          ele: 'body', 
          type: 'success', 
          offset: {from: 'bottom', amount: 20}, 
          align: 'right', 
          width: 350,
          delay: 4000,
          allow_dismiss: true,
          stackup_spacing: 10
});
    }

    function bootstrapAlertError() {
        $.bootstrapGrowl('<?= $errors ?>', {
          ele: 'body', 
          type: 'danger', 
          offset: {from: 'bottom', amount: 20}, 
          align: 'right', 
          width: 350,
          delay: 4000,
          allow_dismiss: true,
          stackup_spacing: 10
});
    }
</script>   

   <div style="height: 55px;" id="topbar" class="topbar">

        <div class="topbar-inner border_box anti_blur self_clear">

            <div class="topbar-left">

                <div class="user-header">

                    <div class="user-header--leftside">

<a class="nice_button" href="<?= $discord ?>"><i class="fab fa-discord"></i>&nbsp; Discord</a>                     
<a class="nice_button" href="<?= $facebook ?>"><i class="fab fa-facebook-square"></i>&nbsp; Facebook</a>   

                    </div>

                </div>

            </div>

            <div  class="topbar-right">

                    
                <div class="user-header">

                    <div class="user-header--leftside">
  <?php
    if (!isset($_SESSION["session_id"])) {
            echo "<a class='nice_button' href='../page/register.php'><i class='fas fa-user-plus'></i>&nbsp;&nbsp; CREAR CUENTA</a> "; 
     } else
      {  echo "";      

        }
    ?> 
      
                    </div>

                </div>

            
            </div>

        </div>

    </div>

    <header id="header" class="header">

    <div class="header-inner">

        <div class="logo_holder">

            <h1><a href="../" class="logo" title=""></a></h1>

        </div>
        <div class="navigation border_box self_clear">

            <ul class="nav_menu left_area">

                <li>
                    <a href="../" class="nav_item type-menu">
<span>INICIO<i>INICIO</i></span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)" class="nav_item type-menu  hasSubmenu">
<span>GUIDE<i>GUIDE</i></span>
                    </a>
                    <div id="menutrim3" class="dropdown-holder">
<ul class="dropdown-nav">
    <li><a href="../page/REGLAS.php" class="nav_item type-submenu">REGLAS</a></li>
    <li><a href="../page/drop.php" class="nav_item type-submenu">DROP LIST</a></li>    
    <li><a href="../page/faq.php" class="nav_item type-submenu">FAQ</a></li>
</ul>
                    </div>
                </li>
                <li>
                    <a href="../page/media.php" class="nav_item type-menu">
<span>MEDIA<i>MEDIA</i></span>
                    </a>
                </li>

            </ul>

            <ul class="nav_menu right_area">

    <li>
                    <a href="../page/webmall.php" class="nav_item type-menu  hasSubmenu">
                        <span>WEB MALL<i>WEB MALL</i></span>
                    </a>
                    <div id="menutrim3" class="dropdown-holder">
                        <ul class="dropdown-nav">
                            <li><a href="../page/tiered.php" class="nav_item type-submenu">ESCALAS</a></li>
                        </ul>
                    </div>
                </li>

                 <li>
                    <a href="javascript:void(0)" class="nav_item type-menu  hasSubmenu">
<span>RANKINGS<i>RANKINGS</i></span>
                    </a>
                    <div id="menutrim3" class="dropdown-holder">
<ul class="dropdown-nav">
    <li><a href="../page/ranks.php" class="nav_item type-submenu">PVP RANKING</a></li>
    <li><a href="../page/guilds.php" class="nav_item type-submenu">GUILD RANKING</a></li>
</ul>
                    </div>
                </li>
                <li>
                    <a href="../page/DESCARGAR.php" class="nav_item type-menu nav_active">
                      <span>DESCARGAR<i>DESCARGAR</i></span>
                    </a>
                </li>
            </ul>

        </div>

    </div>

    </header>
    <div id="slider_container" class="slider_container border_box anti_blur">

        <div id="slider">
            <img src="../assets/images/slides/1.png" width="1317" height="308" alt="" title="" />
            <img src="../assets/images/slides/2.png" width="1317" height="308" alt="" title="" style="display:none" />
            <img src="../assets/images/slides/3.png" width="1317" height="308" alt="" title="" style="display:none" />
            <img src="../assets/images/slides/4.png" width="1317" height="308" alt="" title="" style="display:none" />
            <img src="../assets/images/slides/5.png" width="1317" height="308" alt="" title="" style="display:none" />
            <img src="../assets/images/slides/6.png" width="1317" height="308" alt="" title="" style="display:none" />
        </div>

        <div class="slider_pagination"></div>

    </div>
    <div class="main_b_holder">
        <div class="body_content">
            <div class="body_effects">
                <div class="body-border top-left-to-right"></div>
                <div class="body-border left-top-to-bottom"></div>
                <div class="body-border right-top-to-bottom"></div>
                <div class="body-border bottom-left-to-right"></div>
            </div>
            <div id="membershipbar" class="membershipbar">
                <div class="membershipbar-inner self_clear">
                    <div class="membershipbar-left border_box self_clear">

 <div class="membershipbar-socials">   
     
</div>

                    </div>  
                </div>
            </div>
<aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
    <div id="content_ajax">
</div></div></aside>
<div class="page-content" style="margin: 20px;">
 <?php
  if (!isset($_SESSION["session_id"])) {
  echo "
  <center>    
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=1'>ARTEFACTOS</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=2'>CONSUMIBLES</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=3'>CUSTOM</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=4'>MONTURAS</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=5'>RUNAS</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=6'>MASCOTAS</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=7'>ALAS</a>
   <a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=8'>QUEST</a>
  </center>";
        }else {
            echo "
           
<table style='margin:auto;'>
   <tr style='text-align:center;'>
       <td><a style='margin: 5px;width: 200px;' class='nice_button nice_active'><strong style='color:grey;'>DPoint | </strong> $DPoint <img src='../assets/images/ap_32x32.png'></i></a></td>
       <td><a style='margin: 5px;width: 200px;'>&nbsp;&nbsp;</a></td>
       <td><a style='margin: 5px;width: 200px;'>&nbsp;&nbsp;</a></td>
       <td><a style='margin: 5px;width: 200px;' class='nice_button' href='../page/mycart.php'><i class='fas fa-shopping-basket'></i>&nbsp;&nbsp; CARRITO</a></td>
     </tr>
<tr style='text-align:center;'>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=1'>ARTEFACTOS</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=2'>CONSUMIBLES</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=3'>CUSTOM</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=4'>MONTURAS</a></td>
</tr>
<tr style='text-align:center;'>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=5'>RUNAS</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=6'>MASCOTAS</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=7'>ALAS</a></td>
   <td><a style='margin: 5px;width: 200px;' class='nice_button' href='?cat=8'>QUEST</a></td>
</table>";

        }
?>
 <div class="product-list">
    <table class="nice_table" style="text-align: center;margin: 50px;">  
     <tr>
       <td scope="col">ICONO</td>  
       <td scope="col">ITEM</td> 
       <td scope="col">DPoint</td>  
       <td scope="col">STACK</td>  
       <td scope="col">CONTADOR</td>  
     </tr>
   <?php

   $path = $_SERVER["REQUEST_URI"];

   if (!isset($_GET['cat'])) {
       $cat = 1;
   } else {
       $cat = $_GET['cat'];
   }

   $sql = 'SELECT * FROM [WebResource].[dbo].[Itemmall] WHERE Cat = ?';
   $stmt = odbc_prepare($conn, $sql);
   $success = odbc_execute($stmt, array($cat));

   while ($rows = odbc_fetch_array($stmt)) {

     $Icon = $rows['Icon'];
     $ItemID = $rows['ItemID'];
     $Count = $rows['Count'];
     $Price = $rows['Price'];
     $Cat = $rows['Cat']; 
     $RowID = $rows['RowID'];

    $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($ItemID));
    $ItemName = odbc_result($pre, "ItemName");
    $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

    if (!isset($_SESSION["session_id"])) {
       echo "<form method='POST' action='../action/cart.php'>
        <tr>
         <td><img  class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
         <td><input style='width:150px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>  
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Price' value='$Price' readonly></td>   
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Count' value='$Count' readonly></td>        
         <td>
             <input class='nice_button fas fa' type=button onclick='Decrease$RowID()' value='&#xf068'>
             <input style='width:36px; height:25px;margin-top:1px;' class='nice_button' name='BasketCount' type=text id='$RowID' value='1' readonly>
             <input class='nice_button fas fa' type=button onclick='Increase$RowID()' value='&#xf067'>   
         </td> 
         <td>
         <input type='hidden' name='Icon' value='$Icon'>
         <input type='hidden' name='ItemID' value='$ItemID'>
         <input type='hidden' name='RowID' value='$RowID'>
         <input type='hidden' name='path' value='$path'>
         Please login to make purchase.</td>     
        </tr>

        <script>
            function Increase$RowID(){
             
            var sonuc=document.getElementById('$RowID');
            sonuc.value=Number(sonuc.value)+1;
            }
             
            function Decrease$RowID(){
             
            var sonuc=document.getElementById('$RowID');
            if (sonuc.value == 1) {sonuc.value=Number(sonuc.value);}
            else {sonuc.value=Number(sonuc.value)-1;}

            }
         
        </script>"; }
       else {
        echo "<form method='POST' action='../action/cart.php'>
        <tr>  
         <td><img  class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
         <td><input style='width:150px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>  
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Price' value='$Price' readonly></td>   
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Count' value='$Count' readonly></td>        
         <td>
             <input class='nice_button fas fa' type=button onclick='Decrease$RowID()' value='&#xf068'>
             <input style='width:36px; height:25px;margin-top:1px;' class='nice_button' name='BasketCount' type=text id='$RowID' value='1' readonly>
             <input class='nice_button fas fa' type=button onclick='Increase$RowID()' value='&#xf067'>      
         </td> 
         <td>
         <input type='hidden' name='Icon' value='$Icon'>
         <input type='hidden' name='ItemID' value='$ItemID'>
         <input type='hidden' name='RowID' value='$RowID'>
         <input type='hidden' name='path' value='$path'>
         <button type='submit' style='cursor: DPointer;width:140px;' class='nice_button' name='addtocart'><i class='fas fa-shopping-basket'></i> Añadir a la Cuenta</button></form></td>     
        </tr>

        <script>
            function Increase$RowID(){
             
            var sonuc=document.getElementById('$RowID');
            sonuc.value=Number(sonuc.value)+1;
            }
             
            function Decrease$RowID(){
             
            var sonuc=document.getElementById('$RowID');
            if (sonuc.value == 1) {sonuc.value=Number(sonuc.value);}
            else {sonuc.value=Number(sonuc.value)-1;}

            }
         
        </script> 

        ";}
    }

   ?>
       </table></div></div>

 
 

 <div class="clear"></div>
        </div>
    </div>
   </section>   <div id="footer" class="footer">
    <div class="footer-inner inner-1">
        <div class="footer-feedback border_box overflow_ellipsis"><a href="../"><?= $servername ?></a></div>
    </div>
    <div class="footer-inner inner-2 border_box self_clear">
        <div class="footer-left">
            <ul class="footer_nav">
                <li><a href="../" class="nav_item">INICIO</a></li>
                <li><a href="../page/REGLAS.php" class="nav_item">REGLAS</a></li>
                <li><a href="../page/faq.php" class="nav_item">FAQ</a></li>
                <li><a href="../page/SOPORTE.php" class="nav_item">SOPORTE</a></li>
            </ul>
        </div>
        <div class="footer-right">
            <div class="footer_copyright vertical_center overflow_ellipsis">
                      <span title=""><i>&copy;</i> <?= $year ?> <strong><?= $servername ?></strong>,Inc.</span> 
                <span title="">Designed by <a target="_blank" href="https://www.deviantart.com/RAGNAROKhd">RAGNAROK</a></span>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/jquery.validate.js"></script>
<script src="../assets/js/jquery.bootstrap-growl.js"></script>
<script src="../assets/js/tooltip.js"></script>
<script src="../assets/js/bootstrap.js"></script>
<script src="../assets/js/flux.min.js"></script>
<script src="../assets/js/jquery.tinyscrollbar.min.js"></script>
<script src="../assets/js/footer_include.js"></script>
<script src="../assets/js/jquery.dataTables.min.js"></script>
<script src="../assets/js/dataTables.bootstrap.min.js"></script>
<script src="../assets/js/selectbox.js"></script>
<script src="../assets/js/custom.js"></script>
<script src="../assets/js/ajaxRouter.js"></script>
</html>   