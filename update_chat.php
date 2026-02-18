<?php
	include "function_file/function_cookies.php";
	
	$myFile 		= 	"syshrms.dat";
	$fh 			= 	@fopen($myFile, 'r');
	$data 			=	@explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls			=	explode("/", $_SERVER["PHP_SELF"]);
	$uris			=	explode("?", $myurls[count($myurls) - 1]);
	$uri			=	$uris[0];
	$server			=	$data[0];
	$user			=	$data[1];
	$pass			=	$data[2];
	$db				=	$data[4];
	$DBTYPE			=	$data[3];
	
	$koneksi		=	@mysql_connect($server, $user, $pass);
	$pilih_db		=	@mysql_select_db($db, $koneksi);
	$receiver		=	getMyCookies("keico_username");
	$sender			=	$_POST['sender'];
	$s				=	"SELECT * from `tbchat` where (`sender`='$sender' and `receiver`='$receiver') and `status` ='0'";
	$q				=	@mysql_query($s);
	
	while($d=@mysql_fetch_array($q)){
		$id_chat	=	$d['id_chat'];
		$s2			=	"UPDATE `tbchat` SET `status`='1' where `id_chat`='$id_chat'";
		
		@mysql_query($s2);
	}
?>
	
	