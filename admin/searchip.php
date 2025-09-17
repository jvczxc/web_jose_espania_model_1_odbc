<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <?php
    ob_start();
    session_start();
    $pageName = 'Admin Panel';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];
    $table = $_COOKIE['table'];

    require_once $root . '/settings/conn.php';

     if(!isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> You cannot access this page.';
        setcookie("errors", $value, time()+1,"/");
        header("location: ../");
    }else{
          $UserID = $_SESSION['UserID'];

         $profileQuery = "SELECT TOP 1  Status FROM PS_UserData.dbo.Users_Master WHERE UserID=?";
         $profilePrepare = odbc_prepare($conn, $profileQuery);
         $profileExecute = odbc_execute($profilePrepare, array($UserID));
         $Status = odbc_result($profilePrepare, "Status");

         switch ($Status) {
           case '16':
             break;           
           default:
              $value = '<strong>ERROR |</strong> You cannot access this page.';
              setcookie("errors", $value, time()+1,"/");
              header("location: ../");
             break;
         }
    } 
    $UserUID = $_SESSION["UserUID"];
    ?>

    <title><?= $servername ?> | <?= $pageName ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="This is an example dashboard created using build-in elements and components.">
    <meta name="msapplication-tap-highlight" content="no">

<link href="./main.css" rel="stylesheet"></head>
<body>
</script> 
    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header fixed-footer">
        <div class="app-header header-shadow">
            <div class="app-header__logo">
                <div class="mb-2 mr-2 badge badge-success"><?= $servername ?> | <?= $pageName ?></div>                       
            </div>
            <div class="app-header__content">
            <div class="app-header-left">                   
                </div>
                <div class="app-header-right">
                    <div class="header-btn-lg pr-0">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="btn-group">
                                        <img width="42" class="rounded-circle" src="assets/images/avatars/1.jpg" alt="">                                      
                                        
                                    </div>
                                </div>
                                <div class="widget-content-left  ml-3 header-user-info">
                                    <div class="widget-heading"><?= $UserID ?></div>
                                </div>
                                
                            </div>
                        </div>
                    </div>        </div>
            </div>
        </div>
        <div class="app-main">
                <div class="app-sidebar sidebar-shadow">
                    
                    <div class="scrollbar-sidebar">
                        <div class="app-sidebar__inner">
                            <ul class="vertical-nav-menu">
                                <li class="app-sidebar__heading">MENU</li>
                                <li>
                                    <a href="index.php"><i class="metismenu-icon pe-7s-graph3"></i> STATISTICS</a>
                                </li>                              
                                <li>
                                    <a href="#"><i class="metismenu-icon pe-7s-user"></i> USER MANAGEMENT <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i></a>
                                    <ul class="mm-show">
                                        <li>
                                            <a href="edituser.php"><i class="metismenu-icon"></i> EDIT USER</a>
                                            <a href="editchar.php"><i class="metismenu-icon"></i> EDIT CHARACTER</a>
                                            <a href="bannedusers.php"><i class="metismenu-icon"></i> BANNED USERS</a>
                                            <a href="jailedchars.php"><i class="metismenu-icon"></i> JAILED CHARACTERS</a>
                                            <a href="charinuser.php"><i class="metismenu-icon"></i> CHARACTER IN USER</a>
                                            <a href="charbag.php"><i class="metismenu-icon"></i> CHARACTER BAG</a>
                                            <a href="charwarehouse.php"><i class="metismenu-icon"></i> CHARACTER WAREHOUSE</a>
                                            <a href="factionchange.php"><i class="metismenu-icon"></i> FACTION CHANGE</a>
                                            <a href="senditem.php"><i class="metismenu-icon"></i> SEND ITEM</a>
                                            <a class="mm-active"  href="searchip.php"><i class="metismenu-icon"></i> SEARCH IP</a>
                                        </li>  
                                    </ul>
                                </li>
                                <li>
                                    <a href="#"><i class="metismenu-icon pe-7s-server"></i> WEB MANAGEMENT <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i></a>
                                    <ul>
                                        <li>
                                            <a href="notice.php"><i class="metismenu-icon"></i> NOTICE</a>
                                            <a href="webmall.php"><i class="metismenu-icon"></i> WEB MALL</a>
                                            <a href="tieredspender.php"><i class="metismenu-icon"></i> TIERED SPENDER</a>
                                            <a href="luckybox.php"><i class="metismenu-icon"></i> LUCKY BOX</a>
                                            <a href="killrewards.php"><i class="metismenu-icon"></i> KILL REWARDS</a>
                                            <a href="promocode.php"><i class="metismenu-icon"></i> PROMO CODE</a>
                                        </li>  
                                    </ul> 
                                </li>
                                <li>
                                    <a href="#"><i class="metismenu-icon pe-7s-display1"></i> LOG <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i></a>
                                    <ul>
                                        <li>
                                            <a href="gamelog.php"><i class="metismenu-icon"></i> GAME LOG</a>
                                            <a href="chatlog.php"><i class="metismenu-icon"></i> CHAT LOG</a>
                                            <a href="adminpanellog.php"><i class="metismenu-icon"></i> ADMIN PANEL LOG</a>
                                        </li>  
                                    </ul> 
                                </li>
                                <li>
                                    <a href="supportrequests.php"><i class="metismenu-icon pe-7s-attention"></i> SUPPORT REQUESTS</a>
                                </li>   
                                <li>
                                    <a href="onlineplayers.php"><i class="metismenu-icon pe-7s-signal"></i> ONLINE PLAYERS</a>
                                </li>   
                            </ul>
                        </div>
                    </div>
                </div>    <div class="app-main__outer">
                    <div class="app-main__inner">  

                    <?php
                    if (isset($_COOKIE['suc'])) {

                        echo "<div class='alert alert-success' role='alert'>$suc</div>";
                    }
                    else if (isset($_COOKIE['errors'])) {
                    echo "<div class='alert alert-danger' role='alert'>$errors</div>";
                    }
                    else {
                     echo "<div class='alert alert-warning' role='alert'><strong>WARNING |</strong> If you are not going to make any changes, do not forget to press the cancel button.</div>";
                    }

                   ?>
                                   
                    <div class="row">
                      <div  class="col-lg-4">                        
                        <div class="main-card mb-3 card">
                        <div class="card-body"><h5 class="card-title">SEARCH IP</h5>
                        <form method="POST">
                        <div class="position-relative row form-group">
                        <div class="col-sm-10"><input name="IP" placeholder="IP ADDRESS" type="text" class="form-control"></div>
                        </div>
                        <button class="btn btn-secondary" name="search"><i class="metismenu-icon pe-7s-search"></i> SEARCH</button>
                        </form>
                        </div>
                        </div>
                        </div>
                        <div  class="col-lg-8">                        
                        <div class="main-card mb-3 card">                      
                        <div class="card-body"><h5 class="card-title">THE USERS IN THE SAME IP</h5>
                        <table class="mb-0 table table-hover">
                        <thead>
                        <tr>
                        <th>#</th>
                        <th>USER</th>
                        <th>IP</th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php 

                        if (isset($_POST['search'])) {
                         $UserIP = filter_input(INPUT_POST, 'IP', FILTER_SANITIZE_STRING);
                         $sql = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE UserIp = ?';
                         $pre = odbc_prepare($conn, $sql);
                         $values = array($UserIP);
                         $success = odbc_execute($pre,$values);
                         $count = odbc_result($pre,"Count");
                         $Row = 0;

                         switch ($count) {
                             case '0':
                                 $value = '<strong>ERROR |</strong> IP Address could not found.';
                                 setcookie("errors", $value, time()+1,"/");
                                 header("location: ../admin/searchip.php");
                                 break;     
                             default:
                                 $sql = 'SELECT * FROM PS_UserData.dbo.Users_Master WHERE UserIp = ?';
                                 $stmt = odbc_prepare($conn, $sql);
                                 $values = array($UserIP);
                                 $success = odbc_execute($stmt,$values);
                                 break;
                         }

                         while ($rows = odbc_fetch_array($stmt)) {
                         $UserID = $rows['UserID'];
                         $UserIP = $rows['UserIp']; 
                         $Row++;
                                                  
                         echo "
                          <tr>
                            <th scope='row'>$Row</th>
                            <td>$UserID</td>                  
                            <td>$UserIP</td>                                   
                           </tr>";
                          }

                     }


                        ?>
                        </div>
                        </div>
                        </div>   
                    </div>                    
                    </div>
                    <div class="app-wrapper-footer">
                        <div class="app-footer">
                            <div class="app-footer__inner">
                                <div class="app-footer-left">                                    
                                </div>
                                <div class="app-footer-right">
                                    <ul class="nav">                                       
                                        <li class="nav-item">
                                            <a href="javascript:void(0);" class="nav-link">
                                                <div class="badge badge-success mr-1 ml-0">Created by Lothbrok</div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>    </div>
                <script src="http://maps.google.com/maps/api/js?sensor=true"></script>
        </div>
    </div>
<script type="text/javascript" src="./assets/scripts/jquery.bootstrap-growl.js"></script>
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
