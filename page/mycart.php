<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Mi Carrito';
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
    }else{
        $value = '<strong>ERROR |</strong> Tienes que iniciar sesion para acceder a esta pagina.';
        setcookie("errors", $value, time()+1,"/");
        header("location: ../");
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
<table style="margin:auto;">
   <tr style="text-align:center;">
      <td><a style="margin: 5px;width: 200px;" class="nice_button nice_active"><strong style="color:grey;">PUNTOS | </strong><?= $DPoint ?> <img src="../assets/images/ap_32x32.png"></a></td>
       <td style="margin: 5px;width: 200px;"><a></a></td>
       <td style="margin: 5px;width: 200px;"><a></a></td>
       <td><a style="margin: 5px;width: 200px;" class="nice_button" href="../page/webmall.php"><i class="fas fa-angle-double-left"></i> CONTINUAR COMPRANDO</a></td>
     </tr>
 </table>
<table class="nice_table" style="text-align: center;margin: 50px;">       
     <tr>
       <td>ICONO</td>  
       <td>ITEM</td> 
       <td>PUNTOS</td>  
       <td>CONTADOR</td>
     </tr>
  <?php
   $path = $_SERVER["REQUEST_URI"];

   $sql  = 'SELECT A.RowID,A.ItemRowID,A.BasketCount,B.Icon,B.ItemID,B.Count,B.Price FROM WebResource.dbo.Cart A
            FULL OUTER JOIN WebResource.dbo.Itemmall B 
            ON A.ItemRowID = B.RowID
            WHERE A.UserID = ?';
   $stmt = odbc_prepare($conn, $sql);
   $success = odbc_execute($stmt, array($UserID));

     $CartPriceSql  = 'SELECT SUM(Price) AS Price FROM WebResource.dbo.Cart WHERE UserID = ?';
     $CartPricePre = odbc_prepare($conn, $CartPriceSql);
     $CartPriceExe = odbc_execute($CartPricePre, array($UserID));
     $CartPrice = odbc_result($CartPricePre, "Price");
     if ($CartPrice > 0) {
         $CartPrice = odbc_result($CartPricePre, "Price");
     }else{$CartPrice = 0;}

   while ($rows = odbc_fetch_array($stmt)) {
     $RowID = $rows['RowID'];
     $BasketCount = $rows['BasketCount'];
     $Icon = $rows['Icon'];  
     $ItemID = $rows['ItemID'];  
     $Count = $rows['Count'];  
     $Price = $rows['Price'];

    $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($ItemID));
    $ItemName = odbc_result($pre, "ItemName");
    $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");


     echo "
    <form method='POST' action='../action/cart.php'>
     <tr> 
         <td><img  class='product-icon' src='../assets/images/webmall/$Icon.jpg'></td>
         <td><input style='width:150px;' class='nice_button' name='ItemName' value='$ItemName' readonly></td>  
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Price' value='$Price' readonly></td>   
         <td><input style='width:50px;text-align:center;' class='nice_button' name='Count' value='$BasketCount' readonly></td>   
         <td style='width:300px;'>
         <input type='hidden' name='ItemID' value='$ItemID'>
         <input type='hidden' name='RowID' value='$RowID'>
         <input type='hidden' name='path' value='$path'>
         <button type='submit' style='cursor: DPointer;width:140px;' class='nice_button' name='delete'><i class='fas fa-trash-alt'></i> ELIMINAR</button></form> </td>     
     </tr>";
   }
     $sql = 'SELECT COUNT(*) AS Count FROM WebResource.dbo.Cart WHERE UserID = ?';
     $pre = odbc_prepare($conn, $sql);
     $exe = odbc_execute($pre, array($UserID));
     $CartStatus = odbc_result($pre, "Count");

     if ($CartStatus == 0) {
              echo "
        <form method='POST' action='../action/buy.php'>
         </table>
         <table style='margin:auto;'>
           <tr style='text-align:center;'>
               <input type='hidden' name='CartPrice' value='$CartPrice'>
               <input type='hidden' name='path' value='$path'>
               <td><a style='margin: 5px;width: 200px;' class='nice_button nice_active'><strong style='color:grey;'>TOTAL |</strong> $CartPrice <img src='../assets/images/ap_32x32.png'></a></td>
               <td><a style='margin: 5px;width: 200px;' class='nice_button' href='../page/history.php'><i class='fas fa-history'></i>&nbsp;&nbsp; HISTORIAL DE COMPRAS</a></td>
               <td><button type='submit' style='cursor: DPointer;margin: 5px;width: 200px;' class='nice_button' name='empty' disabled><i class='far fa-trash-alt'></i> VACIAR CARRITO</button></td>     
               <td><button type='submit' style='cursor: DPointer;margin: 5px;width: 200px;' class='nice_button' name='purchase' disabled><i class='far fa-credit-card'></i> ADQUIRIR</button></td>
             </tr>
         </table>
        </form>";
        }else {
               echo "
        <form method='POST' action='../action/buy.php'>
         </table>
         <table style='margin:auto;'>
           <tr style='text-align:center;'>
               <input type='hidden' name='CartPrice' value='$CartPrice'>
               <input type='hidden' name='path' value='$path'>
               <td><a style='margin: 5px;width: 200px;' class='nice_button nice_active'><strong style='color:grey;'>TOTAL |</strong> $CartPrice <img src='../assets/images/ap_32x32.png'></a></td>
               <td><a style='margin: 5px;width: 200px;' class='nice_button' href='../page/history.php'><i class='fas fa-history'></i>&nbsp;&nbsp; HISTORIAL DE COMPRAS</a></td>
               <td><button type='submit' style='cursor: DPointer;margin: 5px;width: 200px;' class='nice_button' name='empty'><i class='far fa-trash-alt'></i> VACIAR CARRITO</button></td>     
               <td><button type='submit' style='cursor: DPointer;margin: 5px;width: 200px;' class='nice_button' name='purchase'><i class='far fa-credit-card'></i> ADQUIRIR</button></td>
             </tr>
         </table>
        </form>";
        }  


      
 ?>
</div></div>

 
 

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