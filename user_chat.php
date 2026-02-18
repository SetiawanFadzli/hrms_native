<?php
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
	
	$S					=	"SELECT * FROM `tbseclogusera` WHERE `username` <> '$user_login'";
	$Q					=	@mysql_query($S);
	$C					=	@mysql_num_rows($Q);
	$USER				=	"-,";
	$t					=	0;
	
	WHILE($D=@mysql_fetch_array($Q)){
		if($t>0){
			$USER.=",";
		}
		$USER.=$D['username'];
		$t++;
	}
	
	if($C<>0){
		echo $USER;
	}

?>