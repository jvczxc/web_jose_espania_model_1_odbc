<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Pvp Ranking';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];    

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';    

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
                              { $UserID = $_SESSION["UserID"];
                                echo "";      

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
    <table style="margin-top: 10px;margin-bottom: 10px;" class="nice_table">
                               
                                  <tr>
                                    <td scope="col"><center>#</center></td>  
                                    <td scope="col"><center>FACCION</center></td> 
                                    <td scope="col">GUILD</td>
                                    <td scope="col">LIDER</td>
                                    <td scope="col"><center>MIEMBROS</center></td>  
                                    <td scope="col"><center>PUNTOS</center></td> 
                                  </tr>
                              
                                <?php

                                $sql  = "select top 10 GuildName, MasterName, Country, TotalCount, GuildDPoint from PS_GameData.dbo.Guilds where del=0 order by GuildDPoint desc";
                                $result = odbc_exec($conn, $sql);
                                $count = 0;

                                $CountryIcon['0'] = 'faction_light';
                                $CountryIcon['1'] = 'faction_dark';

                                while ($rows = odbc_fetch_array($result)) {
                                  $GuildName = $rows['GuildName'];
                                  $GuildName = mb_convert_encoding($GuildName, "UTF-8", "Windows-1254");
                                  $MasterName = $rows['MasterName'];
                                  $MasterName = mb_convert_encoding($MasterName, "UTF-8", "Windows-1254");
                                  $Country = $rows['Country'];
                                  $TotalCount = $rows['TotalCount'];
                                  $GuildDPoint = $rows['GuildDPoint'];
                                  $count++;

                                  echo "

                                  <tr>
                                     <td style='color: #cccccc; '><center>$count</center></td>
                                    <td><center><div class='$CountryIcon[$Country]'></center></td>
                                    <td>$GuildName</td> 
                                    <td>$MasterName</td>
                                    <td><center>$TotalCount</center></td> 
                                    <td><center>$GuildDPoint</center></td>
                                  </tr>

                                  ";
                                }

                                ?>
                               
                              </table>


  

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