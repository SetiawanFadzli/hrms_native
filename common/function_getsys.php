<?php
	session_start();
	include "function_file/function_pass.php";
	include "function_file/function_cookies.php";
	include "function_file/function_alllist.php";
	include "function_file/function_sys.php";
	include "function_file/function_cutoff.php";
	include "common/function/listview.php";
	
	function Log_User($activity, $modul, $keyid){
		global $keico_username;
		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file,"r");
			$fr=fread($fo, filesize($name_file));
			fclose($fo);
			
			$fo=fopen($name_file,"w");
			$wrtline = $fr."\n".$keico_username.", ".$dateact.", ".$timet.", ".$modul.", ".$activity.", ".$keyid;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file,"w");
			$wrtline = $keico_username.", ".$dateact.", ".$timet.", ".$modul.", ".$activity.", ".$keyid;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}		
		
		/*$query="insert into `hr_sec`.`tbsecactivity` values ('$keico_username', '$dateact', '$timet', '$modul', '$activity', '$keyid')";
		sql_query($query);*/
	}
	
	function deletepayroll_user_resign(){
		//delete karyawan yang sudah resign tetapi sebelumnya sudah diproses (payroll)
		$str="select `empid`, `resigndate` from `hr_emp`.`tbempinfa` where `empstsid`='3,Not Active'";
		$str2="select [empid], [resigndate] from [hr_emp].[dbo].[tbempinfa] where [empstsid]='3,Not Active'";
		$data=sql_query($str, $str2);
		while($rd=sql_fetch_array($data)){
			//baca ke tabel pr
			$query="SELECT `datefr` FROM `hr_pay`.`tbpayprocessa` WHERE `empid` = '$rd[empid]'";
			$query2="SELECT [datefr] FROM [hr_pay].[dbo].[tbpayprocessa] WHERE [empid] = '$rd[empid]'";
			$mysql=sql_query($query, $query2);
			while($r=sql_fetch_array($mysql)){				
				if ($rd['resigndate']>$r['datefr']){
					$query="DELETE from `hr_pay`.`tbpayprocessa` where `empid`='$rd[empid]' and `datefr`>'$rd[resigndate]'";
					$query2="DELETE from [hr_pay].[dbo].[tbpayprocessa] where [empid]='$rd[empid]' and [datefr] > '$rd[resigndate]'";
					sql_query($query, $query2);
				}
			}			
		}
	}
	
	$keico_username=str_replace(" ", "", trim(getMyCookies("keico_username")));	
	$now=date("Y-m-d");
	
	$thisSesi=cekSesi();
	
	if (!$thisSesi){
		echo "<script type='text/javascript'>alert('Your session has been expired. Please login again!');parent.document.location.href='index.php?action=logout';</script>";
		exit();
	}
	
	function cekSesi(){	
		global $keico_username;
		
		$myUser=getMyCookies("keico_username");
		
		$mySesiInPC=getMyCookies("sesi_".$myUser);
		
		$query="select `sesi` from `hr_sec`.`tbseclogusera` where `username`='$keico_username'";
		$query2="select [sesi] from [hr_sec].[dbo].[tbseclogusera] where [username]='$keico_username'";
		$mysql=sql_query($query,$query2);
		$r=sql_fetch_array($mysql);
		$mySesiInServer=$r["sesi"];
		
		
		if ($mySesiInServer != $mySesiInPC) return false; else return true;
	}
	
	$now=date("Y-m-d");

	//deletepayroll_user_resign();
	// Mendefinisikan variable berdasarkan SESSION yang sudah dibuat pada awal form
	$arrmenu=$_SESSION['arrmenu_'.$keico_username];	
	$arrmenudel=$_SESSION['arrmenudel_'.$keico_username];
	$arrmenuupd=$_SESSION['arrmenuupd_'.$keico_username];
	$arrmenuread=$_SESSION['arrmenuread_'.$keico_username];
	$arrmenuwrt=$_SESSION['arrmenuwrt_'.$keico_username];
	$arrmenuapp=$_SESSION['arrmenuapp_'.$keico_username];
	$vwsly=$_SESSION['viewsalary_'.$keico_username];
	// Akhir pendefinisian variable
	
	$myfileaccesses=@explode("/", $_SERVER["SCRIPT_NAME"]);
	$myfileaccess=count($myfileaccesses) - 1;
	$valuemenu=$myfileaccesses[$myfileaccess];
	
	$ip=$_SERVER['REMOTE_ADDR']; // Mendapatkan Alamat IP
	
	/*if($ip != "127.0.0.1"){	
		$strPageblok=$_SESSION["menupageblok_".$keico_username];
		$strPageallow=$_SESSION["menupageallow_".$keico_username];
		$strStatusblok=$_SESSION["statusblok_".$keico_username];
		$strStatusallow=$_SESSION["statusallow_".$keico_username];
		
		$listpageblok=@explode(",", $strPageblok);
		$listpageallow=@explode(",", $strPageallow);
		$liststatusblok=@explode(",", $strStatusblok);
		$liststatusallow=@explode(",", $strStatusallow);
		$fnd=@array_search($valuemenu, $listpageblok);	
		if($liststatusblok[$fnd] == "c"){
			$fnd=@array_search($valuemenu, $listpageallow);
			if($liststatusallow[$fnd] != "c"){
				echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>This page, limited access user..<br />Please contact your administrator, if you want to access this page..</div>";	
				exit();
			}
		}
	}*/
	
	// Perbaharui/refresh waktu expire untuk semua cookies yang berhubungan dengan system 
	setMyCookies("valuemenu", $valuemenu);
	setMyCookies("keico_username", $keico_username);
	setMyCookies("sesi_".$keico_username, getMyCookies("sesi_".$keico_username));
	setMyCookies("companyselect_".getMyCookies("keico_username"), getMyCookies("companyselect_".getMyCookies("keico_username")));

	// Akhir pembaharuan
		
	if (empty($keico_username)){
		echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>Session is expired or User not set... Please go to <a href='index.php' target='_parent'>Login</a> page for set user...</div>";
		exit();
	}
	
	/*if (empty($arrmenu)){
		echo "<strong>Session is Expired... Please go to <a href='main.php' target='_parent'>Login</a> page for regist session again...</strong>";
		exit();
	}*/
	
	function setCookies($name, $value){
		global $keico_username;
		
		dropCookies($name);
		
		if($value != ""){
			$value=encrypt($value);
			
			$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
			
			$query="INSERT INTO `hr_dump`.`cookies` (`name`, `value`, `expires`, `username`) VALUES";
			$query.="('$name', '$value', '$date', '$keico_username')";
			sql_query($query);
		}
	}
	
	function dropCookies($name){
		global $keico_username;
		
		$query="DELETE FROM `hr_dump`.`cookies` WHERE `username`='$keico_username' AND `name`='$name'";
		sql_query($query);
	}
	
	function getCookies($name){
		global $keico_username;
		
		$value="";
		
		$query="SELECT * FROM `hr_dump`.`cookies` WHERE `username`='$keico_username' AND `name`='$name'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		if(!empty($row["value"])) $value=decrypt($row["value"]);
		
		return $value;
	}
	
	function cekCookies(){
		global $keico_username;
		
		$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
		
		$query="UPDATE `hr_dump`.`cookies` set`expires`='$date' WHERE `username`='$keico_username'";
		sql_query($query);
		
		$query="DELETE FROM `hr_dump`.`cookies` WHERE `expires` < '".date("Y-m-d")."'";
		sql_query($query);
	}
	
	function save_History($tablenew,$tableold,$parameter,$content){		
		$logquery="INSERT INTO ".$tablenew." SELECT * FROM ".$tableold." where ".$parameter."='$content'";
		sql_query($logquery);
	}
	
	function save_inbox($empid,$tglpengajuan,$lama,$tglapprove,$userapprove,$reason,$desc,$flag,$update,$username,$status,$noreff){	
		$tglpengajuan = date("Y-m-d",strtotime($tglpengajuan));
		$tglapprove = date("Y-m-d",strtotime($tglapprove));
		$update = date("Y-m-d",strtotime($update));	
	
		$logquery="INSERT INTO `hr_noti`.`tbnotiinboxa` values ('$empid','$tglpengajuan','$lama','$tglapprove','$userapprove','$reason','$desc','$flag','$update','$username','$status','$noreff','$name')";
		//echo $logquery;
		sql_query($logquery);
	}
	
	function save_annauncment($announcementno,$announcement,$subject,$company,$datefr,$datetl,$updated,$username){
		$update = date("Y-m-d",strtotime($update));	
		
		$datestart=date("Y-m-d",mktime(0,0,0,substr($datefr,5,2),substr($datefr,8,2)-10,substr($datefr,0,4))); //dikurangin 10 hari
		$qry="Select `subject` from `hr_atts`.`tbtannouncementa` where subject='$subject' and 
			 datefr='$datestart' and datetl='$datetl'";
		$qry2="Select [subject] from [hr_atts].[dbo].[tbtannouncementa] where [subject]='$subject' and 
			 [datef]r='$datestart' and [datetl]='$datetl'";
		$msql=sql_query($qry, $qry2);
		$dat=sql_fetch_array($msql);
		if (empty($dat)){
			$query="INSERT INTO `hr_atts`.`tbtannouncementa` VALUES ('$announcementno', '$announcement', '$subject', '$company', ";
			$query.="'$datestart', '$datetl', '$updated', '$username')";
			sql_query($query);
		}
		
	}		 