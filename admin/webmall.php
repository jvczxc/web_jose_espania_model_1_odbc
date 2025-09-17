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
    $AdminID = $_SESSION['UserID'];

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
                                    <ul class="mm-show">
                                        <li>
                                            <a href="notice.php"><i class="metismenu-icon"></i> NOTICE</a>
                                            <a class="mm-active" href="webmall.php"><i class="metismenu-icon"></i> WEB MALL</a>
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
                        <div class="card-body"><h5 class="card-title">ADD ITEM</h5>
                        <form method="POST">

                        <div class="position-relative row form-group">
                        <div class="col-sm-10">
                        <select name="Cat" class="form-control"> 
                        <option value="0" selected disabled hidden>CATEGORY</option>
                        <option value="1">FEATURED</option>
                        <option value="2">ARMORS</option>
                        <option value="3">WEAPONS</option>
                        <option value="4">CAPES</option>
                        <option value="5">MOUNTS</option>
                        <option value="6">APPEARANCE</option>
                        <option value="7">ENHANCEMENTS</option>
                        <option value="8">EMPOWERMENTS</option>             
                        </select>
                        </div>
                        </div>

                        <div class="position-relative row form-group">                       
                        <div class="col-sm-10"><input name="ItemID" placeholder="ITEM ID" type="text" class="form-control"></div>
                        </div>

                        <div class="position-relative row form-group">                       
                        <div class="col-sm-10"><input name="Count" placeholder="STACK" type="text" class="form-control"></div>
                        </div>                      

                        <div class="position-relative row form-group">                       
                        <div class="col-sm-10"><input name="Icon" placeholder="ICON" type="text" class="form-control"></div>
                        </div>

                        <div class="position-relative row form-group">                       
                        <div class="col-sm-10"><input name="Price" placeholder="PRICE" type="text" class="form-control"></div>
                        </div>

                        <button class="btn btn-success" name="submit"><i class="metismenu-icon pe-7s-check"></i> SAVE</button>
                        </form>
                        </div>
                        </div>
                        </div>
                        <div  class="col-lg-8">                        
                        <div class="main-card mb-3 card">
                        <div class="card-body"><h5 class="card-title">WEB MALL ITEMS</h5>
                            <table class="mb-0 table table-hover">
                            <thead>
                            <tr>
                            <th>#</th>
                            <th>ITEM</th>
                            <th>STACK</th>
                            <th>CATEGORY</th>
                            <th>PRICE</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $Limit=10;
                            if (isset($_GET["page"])) {
                                $page  = $_GET["page"];
                                } 
                            else{ 
                                $page=1;
                                };
                                
                              $start_from = ($page-1) * $Limit;  
                              $sql  = "SELECT COUNT(*) AS Count FROM WebResource.dbo.Itemmall WHERE Del = 0";
                              $result = odbc_exec($conn, $sql);
                              $total_records = odbc_result($result, "Count");
                              $total_pages = ceil($total_records / $Limit); 
               
                              $sql  = "SELECT * FROM WebResource.dbo.Itemmall WHERE Del = 0 ORDER BY Cat ASC OFFSET  $start_from ROWS  FETCH NEXT $Limit ROWS ONLY";
                              $result = odbc_exec($conn, $sql);
                              $Row = ($page-1) * $Limit; 
                              
                              while ($rows = odbc_fetch_array($result)) {
                               $RowID = $rows['RowID'];                                 
                               $ItemID = $rows['ItemID'];                                 
                               $Cat = $rows['Cat'];                                 
                               $Stack = $rows['Count'];                                 
                               $Price = $rows['Price'];                                 
                               $Row++;

                               switch ($Cat) {
                                   case '1':
                                       $Cat = "<div class='mb-2 mr-2 badge badge-info'>FEATURED</div>";
                                       break;
                                    case '2':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>ARMORS</div>";
                                       break;
                                    case '3':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>WEAPONS</div>";
                                       break;
                                    case '4':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>CAPES</div>";
                                       break;                                  
                                    case '5':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>MOUNTS</div>";
                                       break;
                                    case '6':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>APPEARANCE</div>";
                                       break;
                                    case '7':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>ENHANCEMENTS</div>";
                                       break;
                                    case '8':
                                        $Cat = "<div class='mb-2 mr-2 badge badge-info'>EMPOWERMENTS</div>";
                                       break;  
                                   default:
                                       $Cat = "<div class='mb-2 mr-2 badge badge-info'></div>";
                                       break;
                               }

                               $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
                               $pre = odbc_prepare($conn, $sql);
                               $exe = odbc_execute($pre, array($ItemID));
                               $ItemName = odbc_result($pre, "ItemName");
                               $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

                              
                               echo "
                               <form  method='POST'>
                               <tr>
                                <th scope='row'>$Row</th>
                                <td>$ItemName</td>
                                <td>$Stack</td>
                                <td>$Cat</td>
                                <td>$Price</td>
                                <input type='hidden' name='RowID' value='$RowID'>
                                <td><button class='btn btn-danger' name='delete'><i class='metismenu-icon pe-7s-trash'></i> DELETE</button></td>
                                </tr></form>";
                             }
                             ?>                                     
                            </tbody>
                            </table>
                           <?php

                                $startPage = 1;
                                $endPage = $page + 2;

                                if($page > 2){
                                $startPage =  $page - 2;
                                }
                                else if ($page == 1) {
                                  $endPage = $page + 4; 
                                }
                                else if ($page == 2) {
                                  $endPage = $page + 3; 
                                }
                                 
                                if ($endPage > $total_pages) {
                                  $endPage = $total_pages;
                                }

                                 
                                if ($endPage > $total_pages) {
                                  $endPage = $total_pages;
                                }
                                echo "<ul class='pagination justify-content-center mt-5'>
                            <li class='page-item'><a href='?page=$startPage' class='page-link' aria-label='Previous'><span aria-hidden='true'>«</span><span class='sr-only'>Previous</span></a></li>";                            
                                for ($i=$startPage; $i<=$endPage; $i++) {
                                    if ($i == $page) {
                                    echo "<li class='page-item active'><a href='?page=$i' class='page-link'>$i</a></li>";  
                                    }else{
                                        echo "<li class='page-item'><a href='?page=$i' class='page-link'>$i</a></li>"; 
                                    }                                
                                }
                                echo "<li class='page-item'><a href='?page=$endPage' class='page-link' aria-label='Next'><span aria-hidden='true'>»</span><span class='sr-only'>Next</span></a></li>
                            </ul>";
                            ?> 
                        </div>
                        </div>
                        </div>                          
                    </div>                    
                    </div>

                    <?php 

                       if (isset($_POST['submit'])) {
                         $ItemID = filter_input(INPUT_POST, 'ItemID', FILTER_SANITIZE_STRING);
                         $Cat = filter_input(INPUT_POST, 'Cat', FILTER_SANITIZE_STRING);
                         $Icon = filter_input(INPUT_POST, 'Icon', FILTER_SANITIZE_STRING);
                         $Price = filter_input(INPUT_POST, 'Price', FILTER_SANITIZE_STRING);
                         $Count = filter_input(INPUT_POST, 'Count', FILTER_SANITIZE_STRING);

                         $sql = 'INSERT INTO WebResource.dbo.Itemmall (Cat,ItemID,Count,Price,Icon,Del) VALUES (?, ?, ?, ?, ?, 0)';
                         $pre = odbc_prepare($conn, $sql);
                         $values = array($Cat, $ItemID, $Count, $Price, $Icon);
                         $success = odbc_execute($pre, $values);

                        if($success){

                            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
                            $pre = odbc_prepare($conn, $sql);
                            $exe = odbc_execute($pre, array($ItemID));
                            $ItemName = odbc_result($pre, "ItemName");
                            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

                            $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, '', 'WEBMALL ADD ITEM [$ItemName]',GETDATE())";
                            $pre = odbc_prepare($conn, $sql);
                            $values = array($AdminID);
                            $success = odbc_execute($pre, $values);

                                 $value = '<strong>SUCCESS |</strong> $ItemName has been added.';
                                 setcookie("suc", $value, time()+1,"/");
                                  header("location: ../admin/webmall.php");
                         }else{
                                 $value = '<strong>ERROR |</strong> $ItemName could not added.Try again.';
                                 setcookie("errors", $value, time()+1,"/");
                                  header("location: ../admin/webmall.php");                  
                             }
                         }

                         if (isset($_POST['delete'])) {

                            $RowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);

                            $sql = "DELETE WebResource.dbo.Itemmall WHERE RowID =?;";
                            $pre = odbc_prepare($conn, $sql);
                            $values = array($RowID);
                            $success = odbc_execute($pre, $values);
                            
                            if($success){

                            $sql = "INSERT INTO WebResource.dbo.AdminPanelLog (AdminID,UserID,ScriptID,Date) VALUES (?, '', 'WEB MALL DELETE ITEM [$ItemName]',GETDATE())";
                            $pre = odbc_prepare($conn, $sql);
                            $values = array($AdminID);
                            $success = odbc_execute($pre, $values);

                                $value = "<strong>SUCCESS |</strong> $ItemName has been deleted.";
                                 setcookie("suc", $value, time()+1,"/");
                                 $value = '';
                                 setcookie("table", $value, time()+1,"/");
                                 header("location: ../admin/webmall.php");
                            }else{
                                 $value = '<strong>ERROR |</strong> $ItemName could not deleted.Try again.';
                                 setcookie("errors", $value, time()+1,"/");
                                 header("location: ../admin/webmall.php");
                                  }
                            }

                        ?>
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
