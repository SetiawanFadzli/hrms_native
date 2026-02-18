<?php
//	include "common/function/function.php";
	//include "function_file/function_CekAccess.php";
	//include "function_file/function_getsys.php";
include "function_file/function_cookies.php";
	include "common/function/function.php";

$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_atts", $koneksi);
	$user_login=getMyCookies("keico_username");
	$s="select * from `hr_atts`.`tbchat`";
	$q=sql_query($s);
	$c=sql_num_rows($q);
	
		$receiver=$_POST['receiver'];
	$message=$_POST['message'];
	$sender=$_POST['sender'];
	
	$s="select * from `hr_atts`.`tbchat` where (`date`='".date("Y-m-d")."') and (`sender`='$sender' and `receiver`='$receiver')";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$id_chat_sender=$d['id_chat'];
	
	
	
	$s="select * from `hr_atts`.`tbchat` where (`date`='".date("Y-m-d")."') and (`sender`='$receiver' and `receiver`='$sender')";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$id_chat_receiver=$d['id_chat'];

	
	
			$id_chat=$c + 1;
	
	

	
	$s="INSERT INTO `hr_atts`.`tbchat` (`id_chat`, `sender`, `receiver`, `message`, `date`, `status`) values ('$id_chat', '$sender', '$receiver', '$message', '".date("Y-m-d H:i:s")."', '0')";
	sql_query($s);
	
	

	?>
	
	