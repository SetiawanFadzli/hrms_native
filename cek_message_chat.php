<?php
	date_default_timezone_set("Asia/Jakarta"); 
	include "function_file/function_cookies.php";

	$myFile 	=	"syshrms.dat";
	$fh 		= 	@fopen($myFile, 'r');
	$data 		= 	@explode("^=^", @fread($fh, @filesize($myFile)));
	
	@fclose($fh);
	
	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];
	$server		=	$data[0];
	$user		=	$data[1];
	$pass		=	$data[2];
	$db			=	$data[4];
	$DBTYPE		=	$data[3];
	
	$koneksi	=	@mysql_connect($server, $user, $pass);
	$pilih_db	=	@mysql_select_db($db, $koneksi);
	$user_login	=	getMyCookies("keico_username");
	$receiver	=	$_POST['receiver'];
	
	$s			=	"select * from `tbchat` where `receiver`='$user_login' and `status`='0'";
	$q			=	@mysql_query($s);
	$d			=	@mysql_fetch_array($q);
	$c			=	@mysql_num_rows($q);
	
	// $s			=	"select * from `tbchat` where `date`<='".date("Y-m-d H:i:s")."' and (`receiver`='$user_login' or `sender`='$user_login') order by `id_chat` asc";
	$s			=	"select * from `tbchat` where LEFT(`date`,10)='".date("Y-m-d")."' and (`receiver`='$user_login' or `sender`='$user_login') order by `id_chat` asc";
	$q			=	@mysql_query($s);
	$n			=	0;
	// $d=@mysql_fetch_array($q);
	while($d=@mysql_fetch_array($q)){
		$n++;
		$arr_user[$n]	=	array("sender"=>$d['sender'],"receiver"=>$d['receiver'],"message"=>$d['message'],"date"=>$d['date'],"status"=>$d['status'],"id_chat"=>$d['id_chat'],"notif"=>$c);
	}
	echo json_encode($arr_user);
	exit;
	
	if($d['id_chat']==""){
		$id_chat	=	"";
	}else{
		$id_chat	=	$d['id_chat'];
	}
	
	$s	=	"select * from `tbchat` where `id_chat`='$id_chat'";
	$q	=	@mysql_query($s);
	
	while($d=@mysql_fetch_array($q)){;
		$sender		=	$d['sender'];
		$message.=		"*^&^%".$d['message'];
	}
	
	echo $message ."^_^+_%%".$sender;
	
	?>