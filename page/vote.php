<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Votar';
    $root = $_SERVER['DOCUMENT_ROOT'];

    if(!isset($_SESSION["session_id"])){
       $value = '<strong>ERROR |</strong> Tienes que iniciar sesion para acceder a esta pagina.';
        setcookie("errors", $value, time()+1,"/");
        header("location: ../");
    }

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';
    $UserUID = $_SESSION["UserUID"];
    ?>
    <title><?= $servername ?> | <?= $pageName ?></title>

<?php require_once $root . '/template/body.php';    ?>
  <aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">
  <div class='content_header border_box'>
        <span><?= $servername ?> | <i><?= $pageName ?></i></span><br><br>
    <div style="text-align: center;">
    <h6 style="font-weight: bold;">Puedes apoyarnos votando y ganar <a><?= $voteReward ?>&nbsp; <i class='fas fa-donate'></i></a> como recompensa </h6><br><br>


</div>
 <?php

                                if (isset($_COOKIE['suc'])) {
                                   $suc = $_COOKIE['suc'];
                                   echo "<br><div class='alert alert-success' role='alert'>$suc</div>";
                                  }

                                if(isset($_COOKIE['errors'])){
                                  $errors = $_COOKIE['errors'];
                                  echo "<br><div class='alert alert-danger' role='alert'>$errors</div>";
                                }

                            ?>
                             <div style="margin-left: auto; margin-right: auto; width: 75%; text-align: center;">
                                        <div style="display: flex; justify-content: space-between;">
<?php

    $firstCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    $preFirstCheck = odbc_prepare($conn, $firstCheck);
    $exeFirstCheck = odbc_execute($preFirstCheck, array($UserUID, 0));
    $firstCheckResult = odbc_result($preFirstCheck, "TimeLeft");

    $secondCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    $preSecondCheck = odbc_prepare($conn, $secondCheck);
    $exeSecondCheck = odbc_execute($preSecondCheck, array($UserUID, 1));
    $secondCheckResult = odbc_result($preSecondCheck, "TimeLeft");

    $thirdCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    $preThirdCheck = odbc_prepare($conn, $thirdCheck);
    $exeThirdCheck = odbc_execute($preThirdCheck, array($UserUID, 2));
    $thirdCheckResult = odbc_result($preThirdCheck, "TimeLeft");

    $fourthCheck = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, 12, Date)) AS TimeLeft, UserUID, UserIP, Site FROM WebResource.dbo.Vote WHERE UserUID = ? AND Site = ? ORDER BY RowID DESC";
    $preFourthCheck = odbc_prepare($conn, $fourthCheck);
    $exeFourthCheck = odbc_execute($preFourthCheck, array($UserUID, 3));
    $fourthCheckResult = odbc_result($preFourthCheck, "TimeLeft");

    $vote_links = array(
        array("http://topofgames.com/", "../assets/images/vote/gaming.png", "topofgames", $firstCheckResult),
        array("http://www.xtremetop100.com/", "../assets/images/vote/oxigen.png", "xtremetop100", $secondCheckResult),
        array("http://www.gamingtop100.net/", "../assets/images/vote/topofgames.png", "gamingtop100", $thirdCheckResult),
        array("http://www.oxigen-top100.com/", "../assets/images/vote/xtremetop100.png", "oxigen-top100", $fourthCheckResult)
    );

    foreach ($vote_links as $key => $value) {

        if($value[3] < 0){
            $time = "<a href='$value[0]' target='_blank'><button style='cursor:DPointer;' class='nice_button' name='vote' value='$key' form='vote' style='margin-top: 10px;'>Vote!</button></a>";
        }elseif ($value[3] > 0) {
            $time = "";
        }else{
            $time = "<a href='$value[0]' target='_blank'><button style='cursor:DPointer;' class='nice_button' name='vote' value='$key' form='vote' style='margin-top: 10px;'>Vote!</button></a>";
        }

        echo "
        <div>
            <img src='$value[1]' alt='$value[2]' title='$value[2]'>
            <div style='margin-top: 2px;'>
                <form method='POST' action='../action/vote.php' id='vote'>
                    <!--<input type='submit' name='$key' value='Vote!' style='outline: none;' class='get-daily-reward'>-->
                    
                    <div id='vote$key'></div>
                    <script type='text/javascript'>
                        var display = document.querySelector('#vote$key');
                        vote_time($value[3], display)
                    </script>

                    $time

                <form>
            </div>
        </div>
        ";
    }


?>

                                        </div>
                                    </div>
  


    
                             
      
                </aside> </aside>
 
 <?php require_once $root . '/template/footer.php';    ?>
   