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
	$receiver=$_POST['receiver'];
	
	$s="select * from `hr_atts`.`tbchat` where `receiver`='$user_login' and `status`='0'";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$c=sql_num_rows($q);
	
	$s="select * from `hr_atts`.`tbchat` where `date`<='".date("Y-m-d H:i:s")."' and (`receiver`='$user_login' or `sender`='$user_login') order by `id_chat` asc";
	$q=sql_query($s);
	//convert_query($s);
	$n=0;
	while($d=sql_fetch_array($q)){
		$n++;
		//echo "Masuk".$d['sender'];
		
		$arr_user[$n]=array("sender"=>$d['sender'],"receiver"=>$d['receiver'],"message"=>$d['message'],"date"=>$d['date'],"status"=>$d['status'],"id_chat"=>$d['id_chat'],"notif"=>$c);
	}
	echo json_encode($arr_user);
//	echo $arr_user;
	exit;
	
	if($d['id_chat']==""){
		$id_chat="";
	}else{
		$id_chat=$d['id_chat'];
	}
	
	$s="select * from `hr_atts`.`tbchat` where `id_chat`='$id_chat'";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){;
		$sender=$d['sender'];
		$message.="*^&^%".$d['message'];
	}
	
	echo $message ."^_^+_%%".$sender;
	
	?>