<?php
 
$query1 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master';
$result1 = odbc_exec($conn, $query1);
$count1 = odbc_result($result1, "Count");

$query2 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_UserData.dbo.Users_Master WHERE Status in (-1, -2, -3, -4, -5)';
$result2 = odbc_exec($conn, $query2);
$count2 = odbc_result($result2, "Count");

$query3 = 'SELECT TOP 1 COUNT(*) AS Count FROM PS_GameData.dbo.Chars';
$result3 = odbc_exec($conn, $query3);
$count3 = odbc_result($result3, "Count");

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

$TotalO = $countAoLOnl+$countUoFOnl;
                  $AoLs = 0;
                  $UoFs = 0;
             
                  if ($TotalO > 0) {
                        $AoLs = $countAoLOnl*100/$TotalO;
                        $UoFs = $countUoFOnl*100/$TotalO;
                  }
                  
                 
                  $LightO = 0;
                  $DarkO = 0;
                  if ($countAoLOnl > 0 || $countUoFOnl > 0) {
                    $LightO = round($AoLs);
                    $DarkO = round($UoFs);
                    }
                    if ($countAoLOnl == 0 && $countUoFOnl == 0) {
                     $LightO = 50;
                     $DarkO  = 50;
                     $countOnline = 0;
                   }

?>


<aside id="left" class="sidebar border_box" style="margin-top:-25px;">
<?php
  if (!isset($_SESSION["session_id"])) {
        echo "
    <section id='sidebox_info_login' class='sidebox' style='margin-left: 7px;'><br>
    <h1 class='sidebox_title border_box'><strong>LOGIN</strong></h1><br>
   <form class='form-login' action='../action/login.php' method='POST'>
    <div class='item'>
    <p class='login-in'> <input class='input-validation-error text-box single-line' id='login_input' data-val='true' type='text' name='ID' placeholder='USERNAME' maxlength='15' required/></p><br>
    </div>
    <div class='item'>
    <p class='password-in'>  <input class='input-validation-error text-box single-line password' data-val='true' id='password_input' type='password' name='Password' placeholder='PASSWORD' maxlength='12' required/></p>
    </div><br>
    <div class='text-center'>
    <div style='transform:scale(0.75);-webkit-transform:scale(0.75);' class='g-recaptcha' data-theme='dark' data-sitekey='$key'></div>
    </div>
    <center><button style='cursor: pointer;' class='nice_button' name='login'><span><i class='fas fa-sign-in-alt'></i> LOG IN</span></button><br><br>
    <a href='../page/register.php' class='link'>Don't have an account? Create now!</a><br>
    <a href='../page/resetpass.php' class='link'>Forgotten password?</a></center>
     </form> 
    </section>"; 
    } else {

        $UserID = $_SESSION['UserID'];

         $profileQuery = "SELECT TOP 1  Status,DPoint,UserIp FROM PS_UserData.dbo.Users_Master WHERE UserID=?";
         $profilePrepare = odbc_prepare($conn, $profileQuery);
         $profileExecute = odbc_execute($profilePrepare, array($UserID));

         $Status = odbc_result($profilePrepare, "Status");
         $DPoint = odbc_result($profilePrepare, "DPoint");
         $UserIp = odbc_result($profilePrepare, "UserIp");

         switch ($Status) {
            case '0':
             $userStatus = '<div class="onlinecount" style="color: #1bff00;">NORMAL</div>';
             $Panel = '';
                 break;
            case '16':
             $userStatus = '<div class="onlinecount" style="color: orange;">ADMIN</div>';
             $Panel = '<table class="nice_table">
                        <tr>
                        <td width="175px;">ADMIN PANEL</td>
                        <td><div class="onlinecount"><a href="/admin"><i class="fas fa-mouse-pointer"></i> CLICK</a></div></td>
                      </tr>
                    </table>                                    
                    <br>';
                 break;
            case '32':
             $userStatus = '<div class="onlinecount" style="color: orange;">Lv.4 GM</div>';
             $Panel = '<table class="nice_table">
                        <tr>
                        <td width="175px;">Lv.4 GM PANEL</td>
                        <td><div class="onlinecount"><a href="/admin"><i class="fas fa-mouse-pointer"></i> CLICK</a></div></td>
                      </tr>
                    </table>                                    
                    <br>';
                 break;
            case '48':
             $userStatus = '<div class="onlinecount" style="color: orange;">Lv.3 GM</div>';
             $Panel = '<table class="nice_table">
                        <tr>
                        <td width="175px;">Lv.3 GM PANEL</td>
                        <td><div class="onlinecount"><a href="/admin"><i class="fas fa-mouse-pointer"></i> CLICK</a></div></td>
                      </tr>
                    </table>                                    
                    <br>';
                 break;
            case '64':
             $userStatus = '<div class="onlinecount" style="color: orange;">Lv.2 GM</div>';
             $Panel = '<table class="nice_table">
                        <tr>
                        <td width="175px;">Lv.2 GM PANEL</td>
                        <td><div class="onlinecount"><a href="/admin"><i class="fas fa-mouse-pointer"></i> CLICK</a></div></td>
                      </tr>
                    </table>                                    
                    <br>';
                 break;  
            case '80':
             $userStatus = '<div class="onlinecount" style="color: orange;">Lv.1 GM</div>';
             $Panel = '<table class="nice_table">
                        <tr>
                        <td width="175px;">Lv.1 GM PANEL</td>
                        <td><div class="onlinecount"><a href="/admin"><i class="fas fa-mouse-pointer"></i> CLICK</a></div></td>
                      </tr>
                    </table>                                    
                    <br>';
                 break;             
            default:
             $userStatus = '<div class="onlinecount" style="color: #D32F2F;">BANNED</div>';
             $Panel = '';
                 break;
         }          

        echo " <section id='sidebox_info_login' class='sidebox' style='margin-left: 7px;'><br>
    <h1 class='sidebox_title border_box'><strong>ACCOUNT</strong></h1><br>
    <table class='nice_table'>
        <tr>
          
            <td><div class='onlinecount'><span style='color:#aaa;'><i class='fas fa-user-circle fa-lg'></i> <strong style='color:orange;'> | </strong> $UserID</div></td>
        </tr>
    </table>    
    <table class='nice_table'>
        <tr>
            <td width='175px;'>CUENTA</td>
            <td>$userStatus</td>
        </tr>
    </table>    
    <table class='nice_table'>
        <tr>
            <td width='175px;'>Donation Points</td>
            <td><div class='onlinecount'><span style='color:#aaa;'>$DPoint <img style='width:28px;' src='../assets/images/ap_32x32.png'></span></div></td>
        </tr>
    </table>    
     <table class='nice_table'>
        <tr>
            <td width='175px;'>IP</td>
            <td><div class='onlinecount'><span style='color:#aaa;'>$UserIp</span></div></td>
        </tr>
    </table>
     <table class='nice_table'>
        <tr>
            <td width='175px;'>Cambiar Contraseña</td>
            <td><div class='onlinecount'><a href='../page/changepass.php'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table>
    <table class='nice_table'>
        <tr>
            <td width='175px;'>Recompensas PvP</td>
            <td><div class='onlinecount'><a href='../page/rankrewards.php'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table> 
    <table class='nice_table'>
        <tr>
            <td width='175px;'>Codigo Promocional</td>
            <td><div class='onlinecount'><a href='../page/promocode.php?cat=1'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table>
    <table class='nice_table'>
        <tr>
            <td width='175px;'>Caja de Regalos</td>
            <td><div class='onlinecount'><a href='../page/luckybox.php'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table>  
     <table class='nice_table'>
        <tr>
            <td width='175px;'>Tickets de Soporte</td>
            <td><div class='onlinecount'><a href='../page/supports.php'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table>
     <table class='nice_table'>
        <tr>
            <td width='175px;'>Escalas</td>
            <td><div class='onlinecount'><a href='../page/tiered.php'><i class='fas fa-mouse-pointer'></i> CLICK</a></div></td>
        </tr>
    </table>
    $Panel                                   
    <br>
   <center><a href='../action/logout.php'><div class='nice_button'><i class='fas fa-sign-out-alt'></i> Salir</div></a></center><br>
     </section>"; }
    ?>
    </section><section id="sidebox_info_login" class="sidebox" style="margin-left: 7px;"><br>
    <h1 class="sidebox_title border_box"><strong>INFORMACION</strong></h1><br>
    <table class="nice_table">
    	<tr>
    		<td width="175px;">Fecha de publicacion</td>
    		<td><div class="onlinecount"><span><?= $publicationdate ?></span></div></td>
    	</tr>
    </table>
    <table class="nice_table">
    	<tr>
    		<td width="175px;">Episodio</td>
    		<td><div class="onlinecount"><span><?= $clientversion ?></span></div></td>
    	</tr>
    </table>
      <table class="nice_table">
    	<tr>
    		<td width="175px;">Level</td>
    		<td><div class="onlinecount"><span><?= $instantlevel ?></span></div></td>
    	</tr>
    </table>
    <table class="nice_table">
    	<tr>
    		<td width="175px;">Kills</td>
    		<td><div class="onlinecount"><span><?= $killrate ?></span></div></td>
    	</tr>
    </table> 
    <table class="nice_table">
    	<tr>
    		<td width="175px;">Encanto Maximo</td>
    		<td><div class="onlinecount"><span><?= $maxenchant ?></span></div></td>
    	</tr>
    </table>   
    <table class="nice_table">
    	<tr>
    		<td width="175px;">GRB</td>
    		<td><div class="onlinecount"><span><?= $grbschedule ?></span></div></td>
    	</tr>
    </table>
    <table class="nice_table">
    	<tr>
    		<td width="175px;">Estado</td>
    		<td><div class="onlinecount"><span><?= check_login_port(); ?></span></div></td>
    	</tr>
    </table>

    </section>
    <section id="sidebox_status" class="">
        <div class="sidebox_body border_box">
            <div id="realm_1" class="realm_1 realm_holder">
               <center><div class="onlinecount"><span><?= $countOnline ?></span> Usuarios Online</div></center> 
                <div class="realm_row row-2 border_box">
                    <div class="r_bar border_box">
                        <div class="r_bar-inner">
                            <div class="r_bar-fill bar-h index" style="width:<?= $DarkO ?>%"><span>Dark %<?= $DarkO ?> </span></div>
                            <div class="r_bar-fill bar-a " style="width:<?= $LightO ?>%"><span>%<?= $LightO ?> Light</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br />
    <section id="sidebox_info_login" class="sidebox" style="margin-left: 7px;"><br>
    <h1 class="sidebox_title border_box"><strong>BOSS RECORD</strong></h1><br>
    <table class="nice_table">
            </tr>      
            <td><?php echo get_respawn_data(835);  ?></td>
			</tr>
			<td><?php echo get_respawn_data(1259);  ?></td>	
            </tr>			
			<td><?php echo get_respawn_data(2469);  ?></td>
			</tr>
			<td><?php echo get_respawn_data(2785);  ?></td>
			</tr>
			<td><?php echo get_respawn_data(2803);  ?></td>
			</tr>
			<td><?php echo get_respawn_data(2821);  ?></td>
			</tr>
			<td><?php echo get_respawn_data(2839);  ?></td>
        </tr>
    </table>
    </section>
    <br />
    <section style="margin-left: 7px;">
    <div class="sidebtn sidebtn_1 border_box">
        <a href="../page/support.php" class="border_box overflow_ellipsis" title="">
            <span><i class="fas fa-info-circle"></i> | SOPORTE</i></span>
        </a>
    </div>
    <div class="sidebtn sidebtn_2 border_box">
        <a href="../page/donate.php" class="border_box overflow_ellipsis" title="">
            <span><i class="fas fa-donate"></i> | DONAR</span>
        </a>
    </div>
         
    <a href="../page/vote.php">
   <div id="coupon_box" class="coupon_box border_box ">
            <div class="coupon_text"><span>VOTAR | </span> Vota y gana DP!</div> 
        </div>
    </a>
</section>
 
</aside>
 </aside>
            <div class="clear"></div>
        </div>
    </div>
   </section>   <div id="footer" class="footer">
    <div class="footer-inner inner-1">
        <div class="footer-feedback border_box overflow_ellipsis"><a href=""><?= $servername ?></a></div>
    </div>
    <div class="footer-inner inner-2 border_box self_clear">
        <div class="footer-left">
            <ul class="footer_nav">
                <li><a href="" class="nav_item">Home</a></li>
                <li><a href="../page/rules.php" class="nav_item">Rules</a></li>
                <li><a href="../page/faq.php" class="nav_item">FAQ</a></li>
                <li><a href="../page/support.php" class="nav_item">Support</a></li>
            </ul>
        </div>
        <div class="footer-right">
            <div class="footer_copyright vertical_center overflow_ellipsis">
			                <span title=""><i>&copy;</i> <?= $year ?> <strong><?= $servername ?></strong>,Inc.</span> 
                <span title="">Designed by <a target="_blank" href="https://www.deviantart.com/zafirehd">Ragnarok</a></span>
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