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

                        <a class="nice_button" href="https://discord.gg/rR2Kfc4RTs"><i class="fab fa-discord"></i>&nbsp; Discord</a>                     
                        <a class="nice_button" href="https://www.facebook.com/"><i class="fab fa-facebook-square"></i>&nbsp; Facebook</a>                                        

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
                        <span>INFO<i>INFO</i></span>
                    </a>
                    <div id="menutrim3" class="dropdown-holder">
                        <ul class="dropdown-nav">
                            <li><a href="../page/rules.php" class="nav_item type-submenu">REGLAS</a></li>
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
                    <div id="menutrim3" class="dropdown-holder"> <ul class="dropdown-nav">
                           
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
                    <a href="../page/download.php" class="nav_item type-menu nav_active">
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
                <div class="mainside-bg border_box"></div>
                <div class="sidebar-bg border_box"></div>
            </div>
            <div id="membershipbar" class="membershipbar">
                <div class="membershipbar-inner self_clear">
                    <div class="membershipbar-left border_box self_clear">
                        
                         <div class="membershipbar-socials">   
                        <?php
                            if (!isset($_SESSION["session_id"])) {
                                    echo "<span><i>Inicia Sesion</i> para ver todo el contenido.</span> "; 
                             } else
                              { $UserID = $_SESSION["UserID"];
                                echo "<span><i>Welcome, </i>$UserID </span>";      

                                }
                            ?>                                                     
                        </div>

                    </div>  
                </div>
            </div>