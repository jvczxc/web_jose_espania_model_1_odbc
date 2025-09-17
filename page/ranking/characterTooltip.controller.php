<?php
if(!isset($_POST) || !isset($_POST['CharID'])){return;}
$charID = (int)$_POST['CharID'];
if(!$charID){return;}

	$shaiya_host = '54.39.130.237';
	$shaiya_user = 'JoseSh2022';
	$shaiya_pass = '55bf09fa19f10be97b8c68ea8632aa27A';
	$shaiya_base = 'PS_GameData';
	$conn = @odbc_connect("Driver={SQL Server};Server=$shaiya_host;Database=$shaiya_base;", $shaiya_user, $shaiya_pass);
	if($conn != true){
		throw new Exception('Error connecting to the database.');
	}

require_once('rank_DAO.php');
$rank_DAO = new Rank_DAO();
$characterData['Stats'] = $rank_DAO->getCharacterStatData($charID);
$characterData['LastKilled'] = $rank_DAO->getLastKilled($charID);
$characterData['LastKilledBy'] = $rank_DAO->getLastKilledBy($charID);
$characterData['MostKilled'] = $rank_DAO->getMostKilled($charID);
$characterData['MostKilledBy'] = $rank_DAO->getMostKilledBy($charID);

require_once('characterTooltip.view.php');
?>