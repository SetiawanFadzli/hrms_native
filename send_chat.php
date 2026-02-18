<?php
	date_default_timezone_set("Asia/Jakarta"); 
	include "function_file/function_cookies.php";
	
	$myFile 			= 	"syshrms.dat";
	$fh 				= 	@fopen($myFile, 'r');
	$data 				= 	@explode("^=^", @fread($fh, @filesize($myFile)));
	
	@fclose($fh);
	
	$myurls				=	explode("/", $_SERVER["PHP_SELF"]);
	$uris				=	explode("?", $myurls[count($myurls) - 1]);
	$uri				=	$uris[0];
	$server				=	$data[0];
	$user				=	$data[1];
	$pass				=	$data[2];
	$db					=	$data[4];
	$DBTYPE				=	"mysql";
	
	$koneksi			=	@mysql_connect($server, $user, $pass);
	$pilih_db			=	@mysql_select_db($db, $koneksi);
	$user_login			=	getMyCookies("keico_username");
	$s					=	"select * from `tbchat`";
	$q					=	@mysql_query($s);
	$c					=	@mysql_num_rows($q);
	
	$receiver			=	$_POST['receiver'];
	$message			=	$_POST['message'];
	$sender				=	$_POST['sender'];
	
	/*$s				=	"select * from `tbchat` where (`sender`='$receiver' and `receiver`='$sender')";
	$q					=	@mysql_query($s);
	$c					=	mysql_num_rows($q);
	
	if($c>=30){
		mysql_query("delete from `tbchat` where (`sender`='$receiver' and `receiver`='$sender') ORDER BY `date` ASC LIMIT 0,30");
	}*/
	
	$s					=	"select * from `tbchat` where (`date`='".date("Y-m-d")."') and (`sender`='$sender' and `receiver`='$receiver')";
	$q					=	@mysql_query($s);
	$d					=	@mysql_fetch_array($q);
	$id_chat_sender		=	$d['id_chat'];
	
	$s					=	"select * from `tbchat` where (`date`='".date("Y-m-d")."') and (`sender`='$receiver' and `receiver`='$sender')";
	$q					=	@mysql_query($s);
	$d					=	@mysql_fetch_array($q);
	$id_chat_receiver	=	$d['id_chat'];

	$id_chat			=	$c + 1;
	
	$s					=	"INSERT INTO `tbchat` (`id_chat`, `sender`, `receiver`, `message`, `date`, `status`) values ('$id_chat', '$sender', '$receiver', '$message', '".date("Y-m-d H:i:s")."', '0')";
	@mysql_query($s);
	
	
	/*$fh = @fopen("chat/tes.txt", 'r');
	$theData = @fread($fh, @filesize("chat/tes.txt"));
	@fclose($fh);
	
	$lines=@explode("\r\n", $theData);// 
	for ($i=0; $i < count($lines); $i++){
		$Tes.="\r\n"; 
		$Tes.=$lines[$i];
	}
	
				
	$Tes.=$message; 
	
	$fh = fopen("chat/tes.txt", 'w');
	fwrite($fh, $Tes);
	fclose($fh);*/
?>
	
	