<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Pvp Rewards';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];
	

    if(!isset($_SESSION["session_id"])){
       $value = '<strong>ERROR |</strong> You have to login to access this page.';
       setcookie("errors", $value, time()+1,"/");
       header("location: ../");
    }    

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';
    $UserUID = $_SESSION["UserUID"];
    ?>
    <title><?php $servername ?> Recompensas PvP <?php $pageName ?></title>

<?php require_once $root . '/template/body.php';    ?>
  <aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">
  <div class='content_header border_box'>
        <span><?php $servername ?> Recompensas <i><?php $pageName ?></i></span>
        <br><br>

       <table class="nice_table" style="text-align: center;">
                                    
                                        <tr>
                                            <td scope="col">RANK</td>
                                            
                                            <td scope="col">ITEM</td>
                                            <td scope="col">PREMIO</td>
                                        </tr>
                                 
                                  
                                        <?php
                                            $res = odbc_exec($conn, "SELECT * FROM [WebResource].[dbo].[PvPReward]");

                                            while ($ress = odbc_fetch_array($res)) {
                                                $rank = $ress['Rank'];
                                                $points = $ress['Points'];
                                                $item = $ress['Item'];

                                                $query = "SELECT [ItemName] FROM [PS_GameDefs].[dbo].[Items] where ItemID = ?";
                                                $pre = odbc_prepare($conn, $query);
                                                $result = odbc_execute($pre, array($item));
                                                $itemName = odbc_result($pre, "ItemName");
                                                $itemName = mb_convert_encoding($itemName, "UTF-8", "Windows-1254");

                                                $count = $ress['Count'];

                                                $query2 = "SELECT UserUID,Rank,ReceivedDate FROM WebResource.dbo.PvPRewardLog WHERE UserUID = ? AND Rank = ?";
                                                $pre2 = odbc_prepare($conn, $query2);
                                                $result2 = odbc_execute($pre2, array($UserUID, $rank));
                                                $rank2 = odbc_result($pre2, "Rank");

                                                if($rank2 == NULL){
                                                    $test = "<td><div class='get-daily-reward-done2'></div></td>";
                                                }else{
                                                    $test = "<td><div class='get-daily-reward-done'></div></td>";
                                                }

                                                echo "<tr>
                                                        <td><center><div class='rank$rank rank-center'></div></center></td>
                                                        <td>$points</td>
                                                        <td>$itemName x$count</td>
                                                        $test
                                                    </tr>";
                                            }
                                        ?>

                                  
                                </table><br><br>
						<?php
						
						include_once '../settings/conn.php';
						$statusre = odbc_exec ($conn,"SELECT TOP 1 Rank FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' ORDER BY Rank DESC");
								$Rank = odbc_fetch_array($statusre);
									$find = odbc_exec($conn, "SELECT TOP 1 K1 FROM PS_GameData.dbo.Chars WHERE UserUID ='$UserUID' AND Del = 0 AND K1 >= 1 ORDER BY K1 DESC");
									if(odbc_num_rows($find)>0){
									$fin = odbc_exec($conn, "SELECT TOP 1 * FROM PS_GameData.dbo.Chars WHERE UserUID ='$UserUID' AND Del = 0 AND K1 >= 1 ORDER BY K1 DESC");
									$ka1 = odbc_fetch_array($fin);
									$k = $ka1['K1'];
										if(
										$k >= 1	 	  AND $Rank['Rank']  != 0  or
										$k <= 50	  AND $Rank['Rank']  <= 1  or
										$k <= 300	  AND $Rank['Rank']  <= 2  or
										$k <= 1000	  AND $Rank['Rank']  <= 3  or
										$k <= 5000	  AND $Rank['Rank']  <= 4  or
										$k <= 10000	  AND $Rank['Rank']  <= 5  or
										$k <= 20000	  AND $Rank['Rank']  <= 6  or
										$k <= 30000	  AND $Rank['Rank']  <= 7  or
										$k <= 40000	  AND $Rank['Rank']  <= 8  or
										$k <= 50000	  AND $Rank['Rank']  <= 9  or
										$k <= 70000	  AND $Rank['Rank']  <= 10 or
										$k <= 90000	  AND $Rank['Rank']  <= 11 or
										$k <= 110000  AND $Rank['Rank']  <= 12 or
										$k <= 130000  AND $Rank['Rank']  <= 13 or
										$k <= 150000  AND $Rank['Rank']  <= 14 or
										$k >= 200000  AND $Rank['Rank']  <= 15 or
										$k <= 250000  AND $Rank['Rank']  <= 16 or
										$k <= 300000  AND $Rank['Rank']  <= 17 or
										$k <= 350000  AND $Rank['Rank']  <= 18 or
										$k <= 400000  AND $Rank['Rank']  <= 19 or
										$k <= 450000  AND $Rank['Rank']  <= 20 or
										$k <= 500000  AND $Rank['Rank']  <= 21 or
										$k >= 550000  AND $Rank['Rank']  <= 22 or
										$k <= 600000  AND $Rank['Rank']  <= 23 or
										$k <= 650000  AND $Rank['Rank']  <= 24 or
										$k <= 700000  AND $Rank['Rank']  <= 25 or
										$k <= 750000  AND $Rank['Rank']  <= 26 or
										$k <= 800000  AND $Rank['Rank']  <= 27 or
										$k <= 850000  AND $Rank['Rank']  <= 28 or
										$k <= 900000  AND $Rank['Rank']  <= 29 or
										$k == 1000000 AND $Rank['Rank']  <= 30 
									){
									
									echo'<form id="pvpreward" class="register-form" role="form" method="GET" action="../action/pvpreward.php">
										<center>
											<button style="cursor: pointer;" class="nice_button" name="rank" value="take"><i class="fas fa-gift"></i> RECLAMAR</button>
										</center>
									</form><br><br>';
								}
								
							}
								
							
						?>
    
                             
      
                </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>