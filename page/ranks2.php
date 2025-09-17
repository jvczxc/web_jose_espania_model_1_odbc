<!DOCTYPE html>
<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php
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
	<link rel="stylesheet" href="../css/rank.css" type="text/css" media="all" />
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script type="text/javascript" src="ranking/js/jquery.qtip.min.js"></script>
	<script type="text/javascript" src="ranking/js/lib.js"></script>
    <script src="jsc/jquery-1.9.1.min.js"></script>
	<link rel="stylesheet" type="text/css" href="css2/pvp.css">
<style>
iframe{
border:none;
}
</style>
</head>
<body>
<script type="text/javascript" src="css2/wz_tooltip.js"></script>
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
                        <span>ITEM MALL<i>ITEM MALL</i></span>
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
<center>
    <table class="table table-striped table-bordered text-center">
        <thead>
 			<tr class="mvc-grid-headers">
                <th>
                    <span class="mvc-grid-title">Rank</span>
                </th>
                <th data-name="Faction">
                    <span class="mvc-grid-title">faccion</span>
                </th>
                <th data-name="Name">
                    <span class="mvc-grid-title">Name</span>
                </th>
                <th data-name="Job">
                    <span class="mvc-grid-title">Raza</span>
                </th>
                <th class="text-primary" data-name="Kills">
                    <span class="mvc-grid-title">Kills</span>
                </th>

            </tr>
        </thead>
<?php
if(date('w')==0){
include_once"../settings/conn.php";
//initialize variables
$page		= 1;
$persite	= 25;
$cssicon	= 0;
$cssjob		= 0;
$where		= '';
$addlink	= '';
$maxlevel	= 80; //just for a html output
$scripturl	= $_SERVER['PHP_SELF'];
$pvp		= 4;
//change to your timezone
date_default_timezone_set('America/Los_Angeles');
//function for showing next pages
function pages($seite, $maxseite, $url = "", $anzahl = 4, $get_name = "page"){ 
	if (preg_match("/\?/", $url))
		$anhang = "&amp;";
	else
		$anhang = "?";
	if (substr($url, -1, 1) == "&")
		$url = substr_replace($url, "", -1, 1);
	else if (substr($url, -1, 1) == "?") {
		$anhang	= "?";
		$url	= substr_replace($url, "" , -1, 1);
	}
	if ($anzahl%2 != 0)
		$anzahl++; //Wenn $anzahl ungeraden, dann $anzahl++ 
	$a			= $seite - ($anzahl/2);
	$b			= 0;
	$blaetter	= array();
	while ($b <= $anzahl){ 
		if ($a > 0 && $a <= $maxseite){ 
			$blaetter[] = $a; 
			$b++; 
		} 
		else if ($a > $maxseite && ($a-$anzahl-2)>=0){ 
			$blaetter = array(); 
			$a -= ($anzahl+2); 
			$b = 0; 
		} 
		else if ($a > $maxseite && ($a-$anzahl-2)<0) { 
			break; 
		} 
		$a++; 
	}
	$return = ""; 
	if (!in_array(1, $blaetter) && count($blaetter) > 1){ 
		if (!in_array(2, $blaetter)) 
			$return .= "&nbsp;<div style=\"display: inline; position: relative; top: 5px;\"><a href=\"{$url}{$anhang}{$get_name}=1\"><img src=\"left.png\" alt=\"\"></a></div>"; 
		else 
			$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=1\">1</a>&nbsp;"; 
	} 
	foreach ($blaetter as $blatt){ 
		if ($blatt == $seite) 
			$return .= "&nbsp;<b>$blatt</b>&nbsp;"; 
		else
			$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=$blatt\">$blatt</a>&nbsp;"; 
	} 
	if (!in_array($maxseite, $blaetter) && count($blaetter) > 1) { 
		if (!in_array(($maxseite-1), $blaetter)) 
			$return .= "&nbsp;<div style=\"display: inline; position: relative; top: 5px;\"><a href=\"{$url}{$anhang}{$get_name}=$maxseite\"><img src=\"next.png\" alt=\"\"></a></div>&nbsp;"; 
		else
			$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=$maxseite\">$maxseite</a>&nbsp;"; 
	} 
	if (empty($return)) 
		return  "&nbsp;<b>1</b>&nbsp;"; 
	else 
		return $return; 
}
//include guild class
// require_once('guild.class.php');
//connect to database
// include_once"./includes/conex.php";
if (isset($_GET['pvp']) && !empty($_GET['pvp']) && preg_match('#^[0-9]*$#', $_GET['pvp'])){
	$pvp = $_GET['pvp'];
	if ($pvp == 1)
		$where = 'AND [c].[Level] BETWEEN 1 AND 15';
	else if ($pvp == 2)
		$where = 'AND [c].[Level] BETWEEN 16 AND 30';
	else if ($pvp == 3)
		$where = 'AND [c].[Level] > 31';
}
if (isset($_GET['page']) && !empty($_GET['page']) && preg_match('#^[0-9]*$#', $_GET['page'])){
	$page		= $_GET['page'];
	$addlink	= '&amp;page='.$page;
}
$begin	= ($page - 1) * $persite;
$max	= $page * $persite;
echo '<a href="'.$scripturl.'?pvp=1'.$addlink.'">1-15</a>';
echo '<div style="padding-left: 30px; display: inline;"></div>';
echo '<a href="'.$scripturl.'?pvp=2'.$addlink.'">16-30</a>';
echo '<div style="padding-left: 30px; display: inline;"></div>';
echo '<a href="'.$scripturl.'?pvp=3'.$addlink.'">31-'.$maxlevel.'</a>';
echo '<div style="padding-left: 30px; display: inline;"></div>';
echo '<a href="'.$scripturl.'?pvp=4'.$addlink.'">All</a>';
echo "\n<br>\n";
echo "<br>\n";
$res = odbc_exec($conn, "SELECT top $max [c].* FROM [PS_GameData].[dbo].[Chars] AS [c]
		INNER JOIN [PS_UserData].[dbo].[Users_Master] AS [u] ON [u].[UserUID] = [c].[UserUID]
		WHERE [c].[Del] = 0 AND [u].[Status] = 0 and [c].[Sunday2] > 0  $where
		ORDER BY [c].[Sunday2] DESC, [c].[K2] ASC, [c].[CharName]  ASC");
if(odbc_num_rows($res)>0){
for ($i = 1; $char = odbc_fetch_array($res); $i++){
	if ($i >= $begin) {
		$cssjob = $char['Job'] + 17;
		//light or dark
		if ($char['Family'] < 2)
			$faction = '<font color="#8a8a8a">Light</font>';
		else
			$faction = '<font color="#212121">Dark</font>';
		//guild
		$gres = odbc_exec($conn, "SELECT [GuildID] FROM [PS_GameData].[dbo].[GuildChars] WHERE [CharID] = '".$char['CharID']."' AND [Del] = 0");
		// $gres = odbc_exec($conn, $gsql);
		if (odbc_num_rows($gres) == 1){
			$gfet	= odbc_fetch_array($gres);
			// $guild	= new guild($gfet[0]);
		}
		else
			$guild = false;
		//online status
		if (isset($char['LoginStatus'])){
			if ($char['LoginStatus'] == 0)
				$online = '<font color="#014b9d">Offline</font>';
			else
				$online = '<font color="#43c3ff">Online</font>';
		}
		else
			$online = '<font color="#014b9d">Unknown</font>';
		//map
		$maps = array('D-Water', 'Erina', 'Reikeuseu', 'D-Water', 'D-Water', "Cornwell's Ruin", "Cornwell's Ruin", 'Argilla Ruin', 'Argilla Ruin', // [8]
					  'D-Water', 'D-Water', 'D-Water', "Cloron's Lair", "Cloron's Lair", "Cloron's Lair", "Fantasma's Lair", "Fantasma's Lair", // [16]
					  "Fantasma's Lair", 'Proelium', 'Willieoseu', 'Keuraijen', 'Maytreyan', 'Maytreyan', 'Aidion Nekria', 'Aidion Nekria', // [24]
					  'Elemental Cave', 'Ruber Chaos', 'Ruber Chaos', 'Adellia', 'Adeurian', 'Cantabilian', 'Paros Temple', 'Rapioru Maze', // [32]
					  'Fedion Temple', 'Khalamus House', 'Apulune', 'Iris', 'Cave of Stigma', 'Aurizen Ruin', 'Secret Battle Arena', // [39]
					  'Underground Stadium', 'Prison', 'Auction House', 'Skulleron', 'Astenes', 'Deep Desert 1', 'Deep Desert 2', 'Stable Erde', // [47]
					  'Cryptic Throne', 'Cryptic Throne', 'GRB', 'Guild House', 'Guild House', 'Guild Management Office', 'Guild Management Office', // [54]
					  'Sky City', 'Sky City', 'Sky City', 'Sky City', 'Fedion Temple', 'Elemental Cave', 'Cave of Stigm', 'Khalamus House', 'Aurizen Ruin', // [63]
					  'Oblivion Insula', 'Caelum Sacra', 'Caelum Sacra', 'Caelum Sacra', 'Valdemar Regnum', 'Palaion Regnum', 'Kanos Illium', 'Queen Servus', 
					  'Queen Caput');
		if ($char['Map'] > (count($maps) - 1))
			$map = 'Unknown';
		else
			$map = $maps[$char['Map']];
		//KDR
		if ($char['K2'] == 0)
			$kdr = $char['Sunday2'];
		else
			$kdr = number_format($char['Sunday2']/$char['K2'], 2, '.', '');
		if ($char['Sunday2'] >= 200000)
			$cssicon = 16;
		else if ($char['Sunday2'] >= 150000)
			$cssicon = 15;
		else if ($char['Sunday2'] >= 130000)
			$cssicon = 14;
		else if ($char['Sunday2'] >= 110000)
			$cssicon = 13;
		else if ($char['Sunday2'] >= 90000)
			$cssicon = 12;
		else if ($char['Sunday2'] >= 70000)
			$cssicon = 11;
		else if ($char['Sunday2'] >= 50000)
			$cssicon = 10;
		else if ($char['Sunday2'] >= 40000)
			$cssicon = 9;
		else if ($char['Sunday2'] >= 30000)
			$cssicon = 8;
		else if ($char['Sunday2'] >= 20000)
			$cssicon = 7;
		else if ($char['Sunday2'] >= 10000)
			$cssicon = 6;
		else if ($char['Sunday2'] >= 5000)
			$cssicon = 5;
		else if ($char['Sunday2'] >= 1000)
			$cssicon = 4;
		else if ($char['Sunday2'] >= 300)
			$cssicon = 3;
		else if ($char['Sunday2'] >= 50)
			$cssicon = 2;
		else if ($char['Sunday2'] >= 1)
			$cssicon = 1;
		else
			$cssicon = 0;
		if ($guild != false){
		print"<tbody>
			<tr>
                <td>'$i'</td>
                <td><div class='margin-auto faction-0 faction-icon'></div></td>
                <td>".$char['CharName']."</td>
                <td><div class='margin-auto job-3 job-icon'></div></td>";
                echo"<td class='text-primary'>".$char['Sunday2']."</td>
           </tr>
			</tbody>";
		}else{
		print"<tbody>
			<tr>
                <td>'$i'</td>
                <td><div class='margin-auto faction-0 faction-icon'></div></td>
                <td>".$char['CharName']."</td>
                <td><div class='margin-auto job-3 job-icon'></div></td>";
                echo"<td class='text-primary'>".$char['Sunday2']."</td>
           </tr>
			</tbody>";
		}
	}
}
echo '
</table>';
//show next pages
$cres = odbc_exec($conn, "SELECT (Count([c].[CharID])) as de FROM [PS_GameData].[dbo].[Chars] AS [c]
		 INNER JOIN [PS_UserData].[dbo].[Users_Master] AS [u] ON [u].[UserUID] = [c].[UserUID]
		 WHERE [c].[Del] = 0 AND [u].[Status] = 0 $where");
// $cres = odbc_exec($conn, $csql);
$cfet = odbc_fetch_array($cres);
$ccount = $cfet['de'];
$cpages = $ccount/$persite;
echo pages($page,  ceil($cpages), $url=$scripturl.'?pvp='.$pvp);
}else{
		print"<tbody>
			<tr>
                <td>NO HAY DATOS</td>
                <td>NO HAY DATOS</td>
                <td>NO HAY DATOS</td>
                <td>NO HAY DATOS</td>
                <td>NO HAY DATOS</td>
            </tr>
			</tbody>
			</table>";
}
}else{
					include_once"../settings/conn.php";
					//initialize variables
					$page		= 1;
					$persite	= 25;
					$cssicon	= 0;
					$cssjob		= 0;
					$where		= '';
					$addlink	= '';
					$maxlevel	= 80; //just for a html output
					$scripturl	= $_SERVER['PHP_SELF'];
					$pvp		= 4;
					//change to your timezone
					date_default_timezone_set('America/Los_Angeles');
					//function for showing next pages
					function pages($seite, $maxseite, $url = "", $anzahl = 4, $get_name = "page"){ 
						if (preg_match("/\?/", $url))
							$anhang = "&amp;";
						else
							$anhang = "?";
						if (substr($url, -1, 1) == "&")
							$url = substr_replace($url, "", -1, 1);
						else if (substr($url, -1, 1) == "?") {
							$anhang	= "?";
							$url	= substr_replace($url, "" , -1, 1);
						}
						if ($anzahl%2 != 0)
							$anzahl++; //Wenn $anzahl ungeraden, dann $anzahl++ 
						$a			= $seite - ($anzahl/2);
						$b			= 0;
						$blaetter	= array();
						while ($b <= $anzahl){ 
							if ($a > 0 && $a <= $maxseite){ 
								$blaetter[] = $a; 
								$b++; 
							} 
							else if ($a > $maxseite && ($a-$anzahl-2)>=0){ 
								$blaetter = array(); 
								$a -= ($anzahl+2); 
								$b = 0; 
							} 
							else if ($a > $maxseite && ($a-$anzahl-2)<0) { 
								break; 
							} 
							$a++; 
						}
						$return = ""; 
						if (!in_array(1, $blaetter) && count($blaetter) > 1){ 
							if (!in_array(2, $blaetter)) 
								$return .= "&nbsp;<div style=\"display: inline; position: relative; top: 5px;\"><a href=\"{$url}{$anhang}{$get_name}=1\"><img src=\"left.png\" alt=\"\"></a></div>"; 
							else 
								$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=1\">1</a>&nbsp;"; 
						} 
						foreach ($blaetter as $blatt){ 
							if ($blatt == $seite) 
								$return .= "&nbsp;<b>$blatt</b>&nbsp;"; 
							else
								$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=$blatt\">$blatt</a>&nbsp;"; 
						} 
						if (!in_array($maxseite, $blaetter) && count($blaetter) > 1) { 
							if (!in_array(($maxseite-1), $blaetter)) 
								$return .= "&nbsp;<div style=\"display: inline; position: relative; top: 5px;\"><a href=\"{$url}{$anhang}{$get_name}=$maxseite\"><img src=\"next.png\" alt=\"\"></a></div>&nbsp;"; 
							else
								$return .= "&nbsp;<a href=\"{$url}{$anhang}{$get_name}=$maxseite\">$maxseite</a>&nbsp;"; 
						} 
						if (empty($return)) 
							return  "&nbsp;<b>1</b>&nbsp;"; 
						else 
							return $return; 
					}
					//include guild class
					// require_once('guild.class.php');
					//connect to database
					// include_once"./includes/conex.php";
					if (isset($_GET['pvp']) && !empty($_GET['pvp']) && preg_match('#^[0-9]*$#', $_GET['pvp'])){
						$pvp = $_GET['pvp'];
						if ($pvp == 1)
							$where = 'AND [c].[Level] BETWEEN 1 AND 15';
						else if ($pvp == 2)
							$where = 'AND [c].[Level] BETWEEN 16 AND 30';
						else if ($pvp == 3)
							$where = 'AND [c].[Level] > 31';
					}
					if (isset($_GET['page']) && !empty($_GET['page']) && preg_match('#^[0-9]*$#', $_GET['page'])){
						$page		= $_GET['page'];
						$addlink	= '&amp;page='.$page;
					}
					$begin	= ($page - 1) * $persite;
					$max	= $page * $persite;
					echo '<a href="'.$scripturl.'?pvp=1'.$addlink.'">1-15</a>';
					echo '<div style="padding-left: 30px; display: inline;"></div>';
					echo '<a href="'.$scripturl.'?pvp=2'.$addlink.'">16-30</a>';
					echo '<div style="padding-left: 30px; display: inline;"></div>';
					echo '<a href="'.$scripturl.'?pvp=3'.$addlink.'">31-'.$maxlevel.'</a>';
					echo '<div style="padding-left: 30px; display: inline;"></div>';
					echo '<a href="'.$scripturl.'?pvp=4'.$addlink.'">All</a>';
					echo "\n<br>\n";
					echo "<br>\n";
					$res = odbc_exec($conn, "SELECT top $max [c].* FROM [PS_GameData].[dbo].[Chars] AS [c]
							INNER JOIN [PS_UserData].[dbo].[Users_Master] AS [u] ON [u].[UserUID] = [c].[UserUID]
							WHERE [c].[Del] = 0 AND [u].[Status] = 0 and [c].[week1] > 0 $where
							ORDER BY [c].[week1] DESC, [c].[K2] ASC, [c].[CharName]  ASC");
					if(odbc_num_rows($res)>0){
					for ($i = 1; $char = odbc_fetch_array($res); $i++){
						if ($i >= $begin) {
							$cssjob = $char['Job'] + 17;
							//light or dark
							if ($char['Family'] < 2)
								$faction = '<font color="#8a8a8a">Light</font>';
							else
								$faction = '<font color="#212121">Dark</font>';
							//guild
							$gres = odbc_exec($conn, "SELECT [GuildID] FROM [PS_GameData].[dbo].[GuildChars] WHERE [CharID] = '".$char['CharID']."' AND [Del] = 0");
							// $gres = odbc_exec($conn, $gsql);
							if (odbc_num_rows($gres) == 1){
								$gfet	= odbc_fetch_array($gres);
								// $guild	= new guild($gfet[0]);
							}
							else
								$guild = false;
							//online status
							if (isset($char['LoginStatus'])){
								if ($char['LoginStatus'] == 0)
									$online = '<font color="#014b9d">Offline</font>';
								else
									$online = '<font color="#43c3ff">Online</font>';
							}
							else
								$online = '<font color="#014b9d">Unknown</font>';
							//map
							$maps = array('D-Water', 'Erina', 'Reikeuseu', 'D-Water', 'D-Water', "Cornwell's Ruin", "Cornwell's Ruin", 'Argilla Ruin', 'Argilla Ruin', // [8]
										  'D-Water', 'D-Water', 'D-Water', "Cloron's Lair", "Cloron's Lair", "Cloron's Lair", "Fantasma's Lair", "Fantasma's Lair", // [16]
										  "Fantasma's Lair", 'Proelium', 'Willieoseu', 'Keuraijen', 'Maytreyan', 'Maytreyan', 'Aidion Nekria', 'Aidion Nekria', // [24]
										  'Elemental Cave', 'Ruber Chaos', 'Ruber Chaos', 'Adellia', 'Adeurian', 'Cantabilian', 'Paros Temple', 'Rapioru Maze', // [32]
										  'Fedion Temple', 'Khalamus House', 'Apulune', 'Iris', 'Cave of Stigma', 'Aurizen Ruin', 'Secret Battle Arena', // [39]
										  'Underground Stadium', 'Prison', 'Auction House', 'Skulleron', 'Astenes', 'Deep Desert 1', 'Deep Desert 2', 'Stable Erde', // [47]
										  'Cryptic Throne', 'Cryptic Throne', 'GRB', 'Guild House', 'Guild House', 'Guild Management Office', 'Guild Management Office', // [54]
										  'Sky City', 'Sky City', 'Sky City', 'Sky City', 'Fedion Temple', 'Elemental Cave', 'Cave of Stigm', 'Khalamus House', 'Aurizen Ruin', // [63]
										  'Oblivion Insula', 'Caelum Sacra', 'Caelum Sacra', 'Caelum Sacra', 'Valdemar Regnum', 'Palaion Regnum', 'Kanos Illium', 'Queen Servus', 
										  'Queen Caput');
							if ($char['Map'] > (count($maps) - 1))
								$map = 'Unknown';
							else
								$map = $maps[$char['Map']];
							//KDR
							if ($char['K2'] == 0)
								$kdr = $char['week1'];
							else
								$kdr = number_format($char['week1']/$char['K2'], 2, '.', '');
							if ($char['week1'] >= 200000)
								$cssicon = 16;
							else if ($char['week1'] >= 150000)
								$cssicon = 15;
							else if ($char['week1'] >= 130000)
								$cssicon = 14;
							else if ($char['week1'] >= 110000)
								$cssicon = 13;
							else if ($char['week1'] >= 90000)
								$cssicon = 12;
							else if ($char['week1'] >= 70000)
								$cssicon = 11;
							else if ($char['week1'] >= 50000)
								$cssicon = 10;
							else if ($char['week1'] >= 40000)
								$cssicon = 9;
							else if ($char['week1'] >= 30000)
								$cssicon = 8;
							else if ($char['week1'] >= 20000)
								$cssicon = 7;
							else if ($char['week1'] >= 10000)
								$cssicon = 6;
							else if ($char['week1'] >= 5000)
								$cssicon = 5;
							else if ($char['week1'] >= 1000)
								$cssicon = 4;
							else if ($char['week1'] >= 300)
								$cssicon = 3;
							else if ($char['week1'] >= 50)
								$cssicon = 2;
							else if ($char['week1'] >= 1)
								$cssicon = 1;
							else
								$cssicon = 0;
							if ($guild != false){
							print"<tbody>
								<tr>
									<td>'$i'</td>
									<td><div class='margin-auto faction-0 faction-icon'></div></td>
									<td>".$char['CharName']."</td>
									<td><div class='margin-auto job-3 job-icon'></div></td>";
									echo"<td class='text-primary'>".$char['week1']."</td>
							   </tr>
								</tbody>";
							}else{
							print"<tbody>
								<tr>
									<td>'$i'</td>
									<td><div class='margin-auto faction-0 faction-icon'></div></td>
									<td>".$char['CharName']."</td>
									<td><div class='margin-auto job-3 job-icon'></div></td>";
									echo"<td class='text-primary'>".$char['week1']."</td>
							   </tr>
								</tbody>";
							}
						}
					}
					echo '
					</table>';
					//show next pages
					$cres = odbc_exec($conn, "SELECT (Count([c].[CharID])) as de FROM [PS_GameData].[dbo].[Chars] AS [c]
							 INNER JOIN [PS_UserData].[dbo].[Users_Master] AS [u] ON [u].[UserUID] = [c].[UserUID]
							 WHERE [c].[Del] = 0 AND [u].[Status] = 0 $where");
					// $cres = odbc_exec($conn, $csql);
					$cfet = odbc_fetch_array($cres);
					$ccount = $cfet['de'];
					$cpages = $ccount/$persite;
					echo pages($page,  ceil($cpages), $url=$scripturl.'?pvp='.$pvp);
					}else{
							print"<tbody>
								<tr>
									<td>NO HAY DATOS</td>
									<td>NO HAY DATOS</td>
									<td>NO HAY DATOS</td>
									<td>NO HAY DATOS</td>
									<td>NO HAY DATOS</td>
								</tr>
								</tbody>
								</table>";
					}
}
?>	
</center>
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
</body>
</html>   