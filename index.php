<?php
$shaiya_host = '51.161.120.113'; 
$shaiya_user = 'UserDFG2023!';
$shaiya_pass = 'VP6123has';
$shaiya_base = 'PS_UserData';


	$conn = odbc_connect("Driver={SQL Server};Server=$shaiya_host;Database=$shaiya_base;", $shaiya_user, $shaiya_pass);

	if(!$conn){
		die("NO CONECTA");
	}

?>
<!DOCTYPE html>
<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<?php
 
    session_start();
    $pageName = 'Home';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = NULL;//$_COOKIE['suc'];
    $errors = NULL;//$_COOKIE['errors'];

    require_once $root . 'wwwroot2/template/header.php';
    require_once $root . 'wwwroot2/settings/conn.php';

?>
<title><?= $servername ?> | <?= $pageName ?></title>
<?php require_once $root . 'wwwroot2/template/body.php';    ?>

<aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">

    <div class='content_header border_box'>
    <span><?= $servername ?> | <i>Noticias</i></span>
    <br><br>
     <?php
        $Limit=3;
      if (isset($_GET["page"])) {
          $page  = $_GET["page"];
          } 
      else{ 
          $page=1;
          };
          
        $start_from = ($page-1) * $Limit;  
        $sql  = "SELECT COUNT(*) AS Count FROM WebResource.dbo.News WHERE Del = 0";
        $result = @odbc_exec($conn, $sql);
        $total_records = @odbc_result($result, "Count");
        $total_pages = ceil($total_records / $Limit); 
               
        $sql  = "SELECT * FROM WebResource.dbo.News WHERE Del = 0 AND RowID BETWEEN $start_from AND $Limit ORDER BY RowID DESC";// OFFSET  $start_from ROWS  FETCH NEXT $Limit ROWS ONLY";
        $result = @odbc_exec($conn, $sql);
        $Row = ($page-1) * $Limit; 
        
        while($news = @odbc_fetch_array($result)) {
               switch ($news['Cat']) {
                 case '0':
                   $newsCat = '<h4 style="font-weight: bold;color:#ff9900;">COMUNICADOS</h4>';
                   break;
                   case '1':
                   $newsCat = '<h4 style="font-weight: bold;color:#ff9900;">EVENTOS</h4>';
                   break;                 
                 default:
                   $newsCat = '<h4 style="font-weight: bold;color:#ff9900;">PARCHES</h4>';
                   break;
               }
               echo "
                   <div style='position:relative;width:96%;' class='nice_button'>
 <div>
    $newsCat <h5 style='font-weight: bold;color:#ccc;''>$news[Title] " . date('d/m/Y', strtotime($news["Date"])) . "</h5> </p>
 </div><br>
 
     <div class='text'><p markdown='1'>$news[Text]</p>
     </div>                    
                   </div> <br><br>";
           }
           ?>
           </table>
  <table style="margin:20px auto 20px auto;">
     <td><a class="nice_button" href="?p=1"><i class="fas fa-angle-double-left"></i></a></td>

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

    for ($i=$startPage; $i<=$endPage; $i++) {  
     if ($i == $page) {
      echo "<td><a style='margin-left:5px;' class='nice_button nice_active' href='?page='>".$i."</a></td>"; 
     } else {
      echo " <td><a style='margin-left:5px;' class='nice_button' href='?page=".$i."'>".$i."</a></td>";
     }
    };
?>
     
     <td><a  style='margin-left:5px;' class="nice_button" href="?page=<?= $total_pages ?>"><i class="fas fa-angle-double-right"></i></a></td>

 </tr>
 </table> 


</aside> </aside>
<?php require_once $root . '/template/footer.php';    
