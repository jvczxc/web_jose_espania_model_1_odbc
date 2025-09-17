<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Lucky Box';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];
    $UserUID = $_SESSION["UserUID"];
    
     if(!isset($_SESSION["session_id"])){
        $value = '<strong>ERROR |</strong> You have to login to access this page.';
        setcookie("errors", $value, time()+1,"/");
        header("location: ../");
    }   

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';

    ?>
    <title><?php $servername ?> Recompensas Diarias <?php $pageName ?></title>

<?php require_once $root . '/template/body.php';    ?>
  <aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">
  <div class='content_header border_box'>
        <span><?php $servername ?> Caja de la Suerte <i><?php $pageName ?></i></span><br><br>

 <center>
 <form class="register-form" role="form" method="POST" action="../action/roulette.php">
    <table class="nice_table" style="position: relative;left: 40px;">
      <div>
                <img style="" src="../assets/images/mystery_box.png">
            </div>
            <?php 
                $sql = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 6, Date)) AS TimeLeft FROM WebResource.dbo.RouletteLog WHERE UserUID = ? ORDER BY RowID DESC";
                $pre = odbc_prepare($conn, $sql);
                $exe = odbc_execute($pre, array($UserUID, 0));
                $result = odbc_result($pre, "TimeLeft");

                if($result < 0){
                    $time = "<button style='cursor: pointer;' class='nice_button' name='twist' style='margin-top: -35px;'>OPEN <?php $twist ?></i> <i style='color: orange;' class='fas fa-donate'></i>";
                }elseif ($result > 0) {
                    $time = "";
                }else{
                    $time = "<button style='cursor: pointer;' class='nice_button' name='twist' style='margin-top: -35px;'>OPEN <?php $twist ?></i> <i style='color: orange;' class='fas fa-donate'></i>";
                }

                echo " <div id='luckybox'></div>
                        <script type='text/javascript'>
                        var display = document.querySelector('#luckybox');
                        vote_time($result, display)
                    </script>

                    $time";              



            ?>
          
          </button>

               
               
            </div><br><br>
        
            <tr>
                <td scope="col">ITEM</td>
                <td scope="col">RATE</td>
            </tr>
       
        <?php            

            $getprices = odbc_exec($conn, "SELECT * FROM WebResource.dbo.Roulette ORDER BY Rate DESC");

            while ($rows = odbc_fetch_array($getprices)) {
                $itemID = $rows['ItemID'];
                $count = $rows['Count'];
                $rate = $rows['Rate'];

                $query = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
                $pre = odbc_prepare($conn, $query);
                $result = odbc_execute($pre, array($itemID));
                $itemName = odbc_result($pre, "ItemName");
                $itemName = mb_convert_encoding($itemName, "UTF-8", "Windows-1251");

                echo "
                <tr>
                    <td style='height: 35px;'>$itemName x$count</td>
                    <td style='position: relative;'><div class='ex'></div>$rate%</td>
                </tr>";
            }

        ?>
        
    </table>

            
      </form>
                           
</center>
    <br><br>
 
      
                </aside> </aside>
<?php require_once $root . '/template/footer.php';    ?>
   