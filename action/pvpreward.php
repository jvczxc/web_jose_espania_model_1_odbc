<?php
 ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if(!isset($_SESSION["session_id"])){
    header("location: ../index.php");
}
if(isset($_GET['rank'])){
	$root = $_SERVER['DOCUMENT_ROOT'];
	require_once $root.'/settings/conn.php';
	$ia = 0;
	$UserUID = $_SESSION["UserUID"];
	$query = "SELECT TOP 1 K1 FROM PS_GameData.dbo.Chars WHERE UserUID=? AND Del = 0 ORDER BY K1 DESC";
	$pre = odbc_prepare($conn, $query);
	$result = odbc_execute($pre, array($UserUID));
	$k1 = odbc_result($pre, "K1");
	$premio = odbc_exec($conn, "SELECT TOP 1 Rank FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' ORDER BY Rank DESC ");
	$rew = odbc_fetch_array($premio);	
	
	if($rew['Rank']==1 or isset($rew['Rank'])){
		$rango = $rew['Rank']+1;
	}else{
		$rango	= 1;
	}
	if (1==$rango){
		if ($k1 >= 1){
			// /////////reward(1);
			$reward = 1;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (2==$rango){

		if ($k1 >= 50){
			/////////reward(2);
			$reward = 2;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (3==$rango){
		if ($k1 >= 300){
			/////////reward(3);
			$reward = 3;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (4==$rango){
		if ($k1 >= 1000){
			/////////reward(4);
			$reward = 4;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (5==$rango){
		if ($k1 >= 5000){
			/////////reward(5);
			$reward = 5;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (6==$rango){
		if ($k1 >= 10000){
			/////////reward(6);
			$reward = 6;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (7==$rango){
		if ($k1 >= 20000){
			/////////reward(7);
			$reward = 7;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (8==$rango){
		if ($k1 >= 30000){
			/////////reward(8);
			$reward = 8;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (9==$rango){
		if ($k1 >= 40000){
			/////////reward(9);
			$reward = 9;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (10==$rango){
		if ($k1 >= 50000){
			/////////reward(10);
			$reward = 10;
				$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (11==$rango){
		if ($k1 >= 70000){
			/////////reward(11);
			$reward = 11;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (12==$rango){
		if ($k1 >= 90000){
			/////////reward(12);
			$reward = 12;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}	
		}
	}
	elseif (13==$rango){
		if ($k1 >= 110000){
			/////////reward(13);
			$reward = 13;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (14==$rango){
		if ($k1 >= 130000){
			/////////reward(14);
			$reward = 14;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (15==$rango){
		if ($k1 >= 150000){
			/////////reward(15);
			$reward = 15;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (16==$rango){
		if ($k1 >= 200000){
			/////////reward(16);
			$reward = 16;
			$statusre = "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = ? AND Rank = ? ";
			$estusve = odbc_prepare($conn, $statusre);
			$result = odbc_execute($estusve, array($UserUID,$reward));
			if(odbc_num_rows($result)==0){
			$insdata = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE())";
			$ececu = odbc_prepare($conn, $insdata);
			odbc_execute($ececu, array($UserUID,$reward));
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =? ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '20'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
						$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (17==$rango){
		if ($k1 >= 250000){
			/////////reward(17);
			$reward = 17;
			$statusre = "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = ? AND Rank = ? ";
			$estusve = odbc_prepare($conn, $statusre);
			$result = odbc_execute($estusve, array($UserUID,$reward));
			if(odbc_num_rows($result)==0){
			$insdata = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE())";
			$ececu = odbc_prepare($conn, $insdata);
			odbc_execute($ececu, array($UserUID,$reward));
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =? ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '20'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
						$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (18==$rango){
		if ($k1 >= 300000){
			/////////reward(18);
			$reward = 18;
			$statusre = "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = ? AND Rank = ? ";
			$estusve = odbc_prepare($conn, $statusre);
			$result = odbc_execute($estusve, array($UserUID,$reward));
			if(odbc_num_rows($result)==0){
			$insdata = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE())";
			$ececu = odbc_prepare($conn, $insdata);
			odbc_execute($ececu, array($UserUID,$reward));
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =? ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '20'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
						$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (19==$rango){
		if ($k1 >= 350000){
			/////////reward( 19);
			$reward  = 19;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (20==$rango){
		if ($k1 >= 400000){
			/////////reward(20);
			$reward = 20;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (21==$rango){
		if ($k1 >= 450000){
			/////////reward(21);
			$reward = 21;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (22==$rango){
		if ($k1 >= 500000){
			/////////reward(22);
			$reward = 22;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (23==$rango){
		if ($k1 >= 550000){
			/////////reward(23);
			$reward = 23;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (24==$rango){
		if ($k1 >= 600000){
			/////////reward(24);
			$reward = 24;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (25==$rango){
		if ($k1 >= 650000){
			/////////reward(25);
			$reward = 25;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (26==$rango){
		if ($k1 >= 700000){
			/////////reward(26);
			$reward = 26;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (27==$rango){
		if ($k1 >= 750000){
			/////////reward(27);
			$reward = 27;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (28==$rango){
		if ($k1 >= 800000){
			/////////reward(28);
			$reward = 28;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (29==$rango){
		if ($k1 >= 850000){
			/////////reward(29);
			$reward = 29;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (30==$rango){
		if ($k1 >= 900000){
			/////////reward(30);
			$reward = 30;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
	elseif (31==$rango){
		if ($k1 == 1000000){
			/////////reward(31);
			$reward = 31;
			$statusre = odbc_exec($conn, "SELECT UserUID FROM [WebResource].[dbo].[PvPRewardLog] WHERE UserUID = '$UserUID' AND Rank = '$reward' ");
			if(odbc_num_rows($statusre)==0){
			$insdata = odbc_exec($conn, "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES ('$UserUID','$reward', GETDATE())");
				$ItemID = odbc_exec($conn, "SELECT Top 1 Item, [Count], Points FROM WebResource.dbo.PvPReward WHERE Rank =$reward ORDER BY Rank DESC");
				$out = odbc_fetch_array($ItemID);
				$IT = $out['Item'];
				$Count = $out['Count'];
				$Points = $out['Points'];
				odbc_exec($conn, "UPDATE  PS_UserData.dbo.Users_Master SET Point = Point + '$Points' WHERE UserUID = '$UserUID'");
				$ItemID = odbc_exec($conn, "
				DECLARE 
				@UserUID bigint, 
				@ItemID int, 
				@ItemCount tinyint, 
				@OrderNumber int, 
				@BuyDate datetime, 
				@ProductCode varchar(20), 
				@Slot tinyint, 
				@empty smallint
				SET @ItemID = '$IT'
				SET @ItemCount = '$Count'
				SET @ProductCode = '14'
				SET @OrderNumber = 1
				SET @BuyDate = GETDATE()
				SET @UserUID = '$UserUID'
				SET @Slot = 0
				SET @empty = -1
				WHILE (@Slot <= 239)
				BEGIN 
				SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
				IF (@empty <= 0) BREAK
				ELSE 	
				SET @Slot = @Slot+1
				END
				INSERT INTO PS_Billing.dbo.Users_Product 
				(UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
				VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
				IF @Slot < 239 SELECT ('Used slot: '+CONVERT(varchar(3), @Slot))as slot
				IF @Slot = 239 SELECT ('THERE IS NO FREE SLOT ANYMORE IN BANK (240/240 SLOTS USED)!')as slot
				");
				$cool= odbc_fetch_array($ItemID);
				$Slot = $cool['slot'];
				$upd = "INSERT INTO [WebResource].[dbo].[PvPRewardLog] ([UserUID], [Rank], [ReceivedDate]) VALUES (?, ?, GETDATE()";
				$ext = odbc_prepare($conn,$upd);
				$resultd = odbc_execute($ext, array($UserUID,$reward));
				$value = '<strong>SUCCESS |</strong> You got all the rewards you can get It is Rank: '.$reward.' and save in Bank Number: '.$Slot.' Slot!';
				setcookie("suc", $value, time()+1,"/");
				header('Location: ../page/rankrewards.php');
			}
		}
	}
}