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

    <?php
         
        $query1 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master';
        $result1 = odbc_exec($conn, $query1);
        $count1 = odbc_result($result1, "Count");

        $query2 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE Status in (-1, -2, -3, -4, -5)';
        $result2 = odbc_exec($conn, $query2);
        $count2 = odbc_result($result2, "Count");

        $query3 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE Status in (16,32,48,64,80)';
        $result3 = odbc_exec($conn, $query3);
        $count3 = odbc_result($result3, "Count");

        $query4 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars';
        $result4 = odbc_exec($conn, $query4);
        $count4 = odbc_result($result4, "Count");

        $queryAoL = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE Family IN (0,1)';
        $resultAoL = odbc_exec($conn, $queryAoL);
        $countAoL = odbc_result($resultAoL, "Count");

        $queryUoF = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE Family IN (2,3)';
        $resultUoF = odbc_exec($conn, $queryUoF);
        $countUoF = odbc_result($resultUoF, "Count");


        $queryOnline = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE LoginStatus = 1';
        $resultOnline = odbc_exec($conn, $queryOnline);
        $countOnline = odbc_result($resultOnline, "Count");

        $queryAoLOnl = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE Family IN (0,1) AND LoginStatus = 1';
        $resultAoLOnl = odbc_exec($conn, $queryAoLOnl);
        $countAoLOnl = odbc_result($resultAoLOnl, "Count");

        $queryUoFOnl = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE Family IN (2,3) AND LoginStatus = 1';
        $resultUoFOnl = odbc_exec($conn, $queryUoFOnl);
        $countUoFOnl = odbc_result($resultUoFOnl, "Count");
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
                                    <a href="index.php" class="mm-active"><i class="metismenu-icon pe-7s-graph3"></i> STATISTICS</a>
                                </li>                              
                                <li>
                                    <a href="#"><i class="metismenu-icon pe-7s-user"></i> USER MANAGEMENT <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i></a>
                                    <ul>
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
                                            <a href="searchip.php"><i class="metismenu-icon"></i> SEARCH IP</a>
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
                      <div class="row">  
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL ACCOUNTS</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $count1 ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">BANNED ACCOUNTS</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $count2 ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">ADMIN ACCOUNTS</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $count3 ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL CHARACTERS</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $count4 ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>   
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL LIGHT</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $countAoL ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL DARK</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $countUoF ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL ONLINE</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $countOnline ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL ONLINE LIGHT</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $countAoLOnl ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                            <div class="col-md-6 col-xl-4">
                                <div class="card mb-3 widget-content bg-grow-early">
                                    <div class="widget-content-wrapper text-white">
                                        <div class="widget-content-left">
                                            <div class="widget-heading">TOTAL ONLINE DARK</div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="widget-numbers text-white"><span><?= $countUoFOnl ?></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>                               
                        </div>                       
                    <div class="row">
                    <div class="col-lg-6">
<div class="main-card mb-3 card">
<div class="card-body"><h5 class="card-title">TOP 20 GOLD</h5>
<table class="mb-0 table table-hover">
<thead>
<tr>
<th>#</th>
<th>CHARACTER</th>
<th>GOLD</th>
</tr>
</thead>
<tbody>
<?php
$sql  = "SELECT TOP 20 A.CharName,A.Money,B.Status 
FROM PS_GameData.dbo.Chars A 
FULL OUTER JOIN PS_UserData.dbo.Users_Master B 
ON A.UserUID = B.UserUID 
WHERE CharName is not null AND B.Status = 0 ORDER BY Money DESC";
$result = odbc_exec($conn, $sql);
$Row = 0;

while ($rows = odbc_fetch_array($result)) {
  $CharName = $rows['CharName'];
  $Money = $rows['Money'];
  $Row++;
   echo "
   <tr>
    <th scope='row'>$Row</th>
    <td>$CharName</td>
    <td>$Money</td>
    </tr>";
 }
 ?>                                     
</tbody>
</table>
</div>
</div>
</div><div class="col-lg-6">
<div class="main-card mb-3 card">
<div class="card-body"><h5 class="card-title">TOP 20 DPoint</h5>
<table class="mb-0 table table-hover">
<thead>
<tr>
<th>#</th>
<th>USER</th>
<th>DPoint</th>
</tr>
</thead>
<tbody>
<?php
  $sql  = "SELECT TOP 20 UserID,DPoint FROM PS_UserData.dbo.Users_Master WHERE Status = 0 ORDER BY DPoint DESC";
  $result = odbc_exec($conn, $sql);
  $Row = 0;
  while ($rows = odbc_fetch_array($result)) {
  $UserID = $rows['UserID'];
  $DPoint = $rows['DPoint'];
  $Row++;
   echo "
   <tr>
    <th scope='row'>$Row</th>
    <td>$UserID</td>
    <td>$DPoint</td>
    </tr>";
 }
 ?>                                     
</tbody>
</table>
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
<script type="text/javascript" src="./assets/scripts/main.js"></script>
</body>
</html>
