 <?php
  ob_start();
if (!empty($_POST)) {

    session_start();
    $root = $_SERVER['DOCUMENT_ROOT'];
    require_once $root.'/settings/conn.php';
    $UserID = $_SESSION['UserID'];
    $path = $_POST['path'];

if (isset($_POST['addtocart'])) {

 $ItemRowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);
 $ItemID = filter_input(INPUT_POST, 'ItemID', FILTER_SANITIZE_STRING);
 $BasketCount = filter_input(INPUT_POST, 'BasketCount', FILTER_SANITIZE_STRING);
 $Price = filter_input(INPUT_POST, 'Price', FILTER_SANITIZE_STRING);
 $BasketPrice = $Price * $BasketCount;

 $sql = 'SELECT COUNT(*) AS Count FROM WebResource.dbo.Cart WHERE ItemRowID = ? AND UserID = ?';
 $pre = odbc_prepare($conn, $sql);
 $exe = odbc_execute($pre, array($ItemRowID, $UserID));
 $Count = odbc_result($pre, "Count");
  if ($Count == 0) {

        $insert = "INSERT INTO WebResource.dbo.Cart (UserID,ItemRowID,Price,BasketCount) VALUES (?,?,?,?)";
        $stmt = odbc_prepare($conn, $insert);
        $values = array($UserID,$ItemRowID,$BasketPrice,$BasketCount);
        $success = odbc_execute($stmt, $values);
        if($success){
            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            $value = "<strong>SUCCESS |</strong> $ItemName has been added to cart.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path);
        }else{
            $value = "<strong>ERROR |</strong> $ItemName could not added to cart.Try again.";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);}
       }
       else {
        $update = "UPDATE WebResource.dbo.Cart SET BasketCount = BasketCount + ?,Price = Price + ? WHERE ItemRowID = ? AND UserID = ?";
        $stmt = odbc_prepare($conn, $update);
        $todo = odbc_execute($stmt, array($BasketCount, $BasketPrice,$ItemRowID,$UserID));  
        if($todo){
            $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
            $pre = odbc_prepare($conn, $sql);
            $exe = odbc_execute($pre, array($ItemID));
            $ItemName = odbc_result($pre, "ItemName");
            $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");

            $value = "<strong>SUCCESS |</strong> $ItemName has been added to cart.";
            setcookie("suc", $value, time()+1,"/");
            header('Location: ..' . $path);
        }else{
            $value = "<strong>ERROR |</strong> $ItemName could not added to cart.Try again.";
            setcookie("errors", $value, time()+1,"/");
            header('Location: ..' . $path);}    
    }

}

 

if (isset($_POST['delete'])) {

    $RowID = filter_input(INPUT_POST, 'RowID', FILTER_SANITIZE_STRING);
    $ItemID = filter_input(INPUT_POST, 'ItemID', FILTER_SANITIZE_STRING);

    $sql = "DELETE FROM WebResource.dbo.Cart WHERE RowID =?;";
    $pre = odbc_prepare($conn, $sql);
    $values = array($RowID);
    $success = odbc_execute($pre, $values);
    
    if($success){

    $sql = "SELECT ItemName FROM PS_GameDefs.dbo.Items where ItemID = ?";
    $pre = odbc_prepare($conn, $sql);
    $exe = odbc_execute($pre, array($ItemID));
    $ItemName = odbc_result($pre, "ItemName");
    $ItemName = mb_convert_encoding($ItemName, "UTF-8", "Windows-1254");


        $value = "<strong>SUCCESS |</strong> $ItemName has been deleted.";
         setcookie("suc", $value, time()+1,"/");
         $value = '';
         setcookie("table", $value, time()+1,"/");
         header('Location: ..' . $path);
    }else{
         $value = "<strong>ERROR |</strong> $ItemName could not deleted.Try again.";
         setcookie("errors", $value, time()+1,"/");
        header('Location: ..' . $path);
          }
    }

 
}else{
   header('Location: ..' . $path);
}
?>