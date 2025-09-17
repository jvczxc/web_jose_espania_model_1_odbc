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
                                    <ul  class="mm-show">
                                        <li>
                                            <a class="mm-active" href="gamelog.php"><i class="metismenu-icon"></i> GAME LOG</a>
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
                        <div class="card-body"><h5 class="card-title">SEARCH CHARACTER'S GAME LOG</h5>
                        <form method="POST">
                        <div class="position-relative row form-group">                       
                        <div class="col-sm-10"><input name="CharName" placeholder="CHARACTER" type="text" class="form-control"></div>
                        </div>
                        <div class="position-relative row form-group">
                        <div class="col-sm-10">
                        <select name="Action" class="form-control"> 
                        <option value="0" selected disabled hidden>CATEGORY</option>
                        <option value="103">KILL OR WIN BATTLE</option>
                        <option value="104">DEATH OR LOSE BATTLE</option>
                        <option value="111">ACQUIRED ITEM</option>
                        <option value="112">ITEM USED OR ITEM LOST</option>
                        <option value="113">ITEM BUY FROM NPC OR ITEM MALL</option>
                        <option value="114">ITEM SELL TO NPC</option>
                        <option value="116">TRADE BETWEEN PLAYERS</option>
                        <option value="119">LINK LAPIS</option>
                        <option value="120">LAPIS EXTRACTION</option>
                        <option value="180">USED GM COMMAND</option>
                        </select>
                        </div>
                        </div>
                        <button class="btn btn-secondary" name="search"><i class="metismenu-icon pe-7s-search"></i> SEARCH</button>
                        </form>
                        </div>
                        </div>
                        </div>
                        <div  class="col-lg-8">                        
                        <div class="main-card mb-3 card">                      
                        <div class="card-body"><h5 class="card-title">GAME LOG</h5>
                        <table class="mb-0 table table-hover"> 
                        <?php 

                        if (isset($_POST['search'])) {
                         $CharName = filter_input(INPUT_POST, 'CharName', FILTER_SANITIZE_STRING);
                         $Action = filter_input(INPUT_POST, 'Action', FILTER_SANITIZE_STRING);
                         $sql = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars WHERE CharName = ?';
                         $pre = odbc_prepare($conn, $sql);
                         $values = array($CharName);
                         $success = odbc_execute($pre,$values);
                         $count = odbc_result($pre,"Count");

                         $sql = 'SELECT * FROM PS_GameData.dbo.Chars WHERE CharName = ?';
                         $pre = odbc_prepare($conn, $sql);
                         $values = array($CharName);
                         $success = odbc_execute($pre,$values);
                         $CharID = odbc_result($pre,"CharID");
                         $Row = 0;

                         switch ($count) {
                             case '0':
                                 $value = '<strong>ERROR |</strong> Character could not found.';
                                 setcookie("errors", $value, time()+1,"/");
                                 header("location: ../admin/gamelog.php");
                                 break;     
                             default:                                 
                                 break;
                         }

                         switch ($Action) {
                             case '103':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>KILLER</th>
                                <th>KILLED</th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Text1 = $rows['Text1'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);                     
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                  
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;
                             case '104':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>KILLER</th>
                                <th>KILLED</th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Text1 = $rows['Text1'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);                     
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$Text1</td>                  
                                    <td>$CharName</td>                  
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;
                             case '111':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th>STACK</th>
                                <th></th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value3 = $rows['Value3'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);                     
                                 $Row++;
                                 switch ($Text2) {
                                 case 'ItemCreate':
                                 $Text2 = "<div class='mb-2 mr-2 badge badge-danger'>CREATED ITEM</div>";
                                    break;
                                 default:
                                 $Text2 = "";
                                  break;
                                 }                                       
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                
                                    <td>$Value3</td>                
                                    <td>$Text2</td>                
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;

                             case '112':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th></th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value3 = $rows['Value3'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);
                                 switch ($Text2) {
                                 case 'use_item':
                                 $Text2 = "<div class='mb-2 mr-2 badge badge-success'>USE ITEM</div>";
                                    break;
                                 default:
                                 $Text2 = "<div class='mb-2 mr-2 badge badge-danger'>ITEM LOST</div>";
                                  break;
                                 }                 
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                             
                                    <td>$Text2</td>                
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;

                             case '113':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th>STACK</th>
                                <th></th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value4 = $rows['Value4'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);
                                 switch ($Text2) {
                                 case 'DPointItem':
                                 $Text2 = "<div class='mb-2 mr-2 badge badge-info'>ITEM MALL</div>";
                                    break;
                                 default:
                                 $Text2 = "<div class='mb-2 mr-2 badge badge-warning'>NPC</div>";
                                  break;
                                 }                 
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                             
                                    <td>$Value4</td>                             
                                    <td>$Text2</td>                
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;
                            case '114':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th>STACK</th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value4 = $rows['Value4'];
                                 $Text1 = $rows['Text1'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);                                
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                             
                                    <td>$Value4</td>                                           
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;
                            case '116':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>SELLER</th>
                                <th>BUYER</th>
                                <th>ITEM</th>
                                <th>STACK</th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value4 = $rows['Value4'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);                     
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text2</td>                  
                                    <td>$Text1</td>                  
                                    <td>$Value4</td>                  
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;

                            case '119':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th>LAPIS</th>
                                <th></th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value7 = $rows['Value7'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);
                                 switch ($Value7) {
                                 case '0':
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-danger'>FAILED</div>";
                                    break;
                                 default:
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-success'>SUCCESS</div>";
                                  break;
                                 }                 
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                             
                                    <td>$Text2</td>                             
                                    <td>$Value7</td>                
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;

                            case '120':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>ITEM</th>
                                <th>LAPIS</th>
                                <th></th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value7 = $rows['Value7'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);
                                 switch ($Value7) {
                                 case '0':
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-danger'>FAILED</div>";
                                    break;
                                 default:
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-success'>SUCCESS</div>";
                                  break;
                                 }                 
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text1</td>                             
                                    <td>$Text2</td>                             
                                    <td>$Value7</td>                
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;

                                 case '180':
                             $sql = "SELECT * FROM PS_GameLog.dbo.ActionLog WHERE CharID = ? AND ActionType = ? ORDER BY ActionTime DESC";
                                 $pre = odbc_prepare($conn, $sql);
                                 $values = array($CharID,$Action);
                                 $success = odbc_execute($pre,$values);
                                 echo "
                                <thead>
                                <tr>
                                <th>#</th>
                                <th>CHARACTER</th>
                                <th>TARGET</th>
                                <th>COMMAND</th>
                                <th>MAP</th>
                                <th>DATE</th>
                                </tr>
                                </thead>
                                <tbody>";
                                 while ($rows = odbc_fetch_array($pre)) {
                                 $Value7 = $rows['Value7'];
                                 $Text1 = $rows['Text1'];
                                 $Text2 = $rows['Text2'];
                                 $Map = $rows['MapID'];
                                 $Date = $rows['ActionTime'];
                                 $Date = substr($Date, 0, 16);
                                 switch ($Value7) {
                                 case '0':
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-danger'>FAILED</div>";
                                    break;
                                 default:
                                 $Value7 = "<div class='mb-2 mr-2 badge badge-success'>SUCCESS</div>";
                                  break;
                                 }                 
                                 $Row++;                              
                                 echo "
                                  <tr>
                                    <th scope='row'>$Row</th>
                                    <td>$CharName</td>                  
                                    <td>$Text2</td>                             
                                    <td>$Text1</td>                                           
                                    <td>$Map</td>                  
                                    <td>$Date</td>                                   
                                   </tr>";
                                  }
                                 break;
                             
                             default:
                                 break;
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
