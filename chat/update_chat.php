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
	$receiver=getMyCookies("keico_username");
	$sender=$_POST['sender'];
	$s="SELECT * from `hr_atts`.`tbchat` where (`sender`='$sender' and `receiver`='$receiver') and `status` ='0'";
	
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$id_chat=$d['id_chat'];
		$s2="UPDATE `hr_atts`.`tbchat` SET `status`='1' where `id_chat`='$id_chat'";
	//	convert_query($s2);
		//convert_query($s);
		sql_query($s2);
	}
	

	?>
	
	