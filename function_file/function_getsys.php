<?php
	session_start();
	 // include "common/function/function.php";
	// echo "Tes";
	include "function_file/function_pass.php";
	include "function_file/function_cookies.php";
	include "function_file/function_alllist.php";
	// include "common/function/function.php";
	

	if($Chat==1){//CHAT = 1 hanya untuk di mainfill saja, cek mainfill disitu ada variable $CHAT
		
		$S="SELECT * FROM `tbtchata`";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$flag_chat=$D['FLAG'];
		
		if($flag_chat==1){
			include "function_file/function_chat.php";
		}
	}
	
	include "function_file/function_sys.php";
	include "function_file/function_cutoff.php";
	include "common/function/listview.php";
	
	date_default_timezone_set("Asia/Jakarta");
	
	setSchedule();
	
	function setSchedule(){
		$month 	= (strlen(date("m"))==2)?date("m"):"0".date("m");
		$year 	= date("Y");
		$day 	= cal_days_in_month(CAL_GREGORIAN,$month,$year);
		
		$s="select * from `tbashfscha` where groupid='Staff' and left(datet,7)='{$year}-{$month}'";
		$q=sql_query($s);
		
		if(sql_num_rows($q) == 0){
			$from=$year . "-". $month ."-01";
			$end = $year . "-". $month ."-".$day;
			
			$n=0;
			for($i=strtotime($from); $i<= strtotime($end); $i+=86400){
				$dtanggal = date("D",$i);
				$n++;
				if(strtolower($dtanggal) == "sun" || strtolower($dtanggal)=="sat"){
					$shft[$n] = "Off/}";
				}else{
					$shft[$n] = "Non Shift/}";
				}
				
			}
				
			$s2="insert into `tbashfscha` values ('Staff','$from',''";
			$now=date("Y-m-d");
			for($k=1;$k<=31;$k++){
				$s2.=",'".$shft[$k]."'";
				
			}
			$s2.=",'$now','admin','0','','','','','')";
			
			sql_query($s2);
		}		
	}
	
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
		
		/*$query="insert into `tbsecactivity` values ('$keico_username', '$dateact', '$timet', '$modul', '$activity', '$keyid')";
		sql_query($query);*/
	}
	
	function deletepayroll_user_resign(){
		//delete karyawan yang sudah resign tetapi sebelumnya sudah diproses (payroll)
		/*$str="select `empid`, `resigndate` from `tbempinfa` where `empstsid`='3,Not Active'";
		$data=sql_query($str);
		while($rd=sql_fetch_array($data)){
			//baca ke tabel pr
			$query="SELECT `datefr` FROM `tbpayprocessa` WHERE `empid` = '$rd[empid]'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){				
				if ($rd['resigndate']>$r['datefr']){
					$query="DELETE from `tbpayprocessa` where `empid`='$rd[empid]' and `datefr`>'$rd[resigndate]'";
					sql_query($query);
				}
			}			
		}*/
	}
	
	$keico_username=str_replace(" ", "", trim(getMyCookies("keico_username")));	
	$now=date("Y-m-d");
	
	$thisSesi=cekSesi();
	
	if (!$thisSesi){
		$usr=getMyCookies("keico_username");
		$s="DELETE FROM `tbseclogusera` where `username`='$usr'";
	
		if($usr=="everyone"){
			$id=getMyCookies("keico_empid");
			$s="DELETE FROM `tbseclogin` where `username`='$id'";
		
			sql_query($s);
		}else{
			$s="DELETE FROM `tbseclogin` where `username`='$usr'";
			sql_query($s);
		}
		
		echo "<script type='text/javascript'>alert('Your session has been expired. Please login again!'); parent.document.location.href='index.php?action=logout';</script>";
		exit();
	}
	
	function cekSesi(){	
		global $keico_username;
		
		$myUser=getMyCookies("keico_username");
		
		$mySesiInPC=getMyCookies("sesi_".$myUser);
		
		$now=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 36000);
	
		
		$now_explode=explode(" ",$now);
		$date=$now_explode[0];
		$jam=$now_explode[1];
		
		$s="UPDATE `tbseclogusera` SET `dt_login`='$date', `tm_login`='$jam' where `username`='$keico_username'";
		sql_query($s);
		
		$s="DELETE FROM `tbseclogusera` where `dt_login` < '".date("Y-m-d")."' and `tm_login`<'".date("H:i:s")."'";
		sql_query($s);
		
		$query="select `sesi` from `tbseclogusera` where `username`='$keico_username'";
		$mysql=sql_query($query);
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
	
	$ip=getIP(); // Mendapatkan Alamat IP
	
	if($ip != "127.0.0.1" && $ip != "::1"){	
		$file="setting/ipconf.dat";
		$fo=@fopen($file, "r+");
		$fr=@fread($fo, filesize($file));
		@fclose($fo);
		
		$enabled=substr($fr, 0, 1);
		$query="select * from `tbseckonipa` where `ipaddr` = '$ip' AND `status` = '1'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		
		if($enabled == 1 && $num == 0){
			echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; width: 450px; text-align: center;'><h2>IP FORBIDDEN</h2>Please contact your administrator, if you want to access this page..</div>";
				
			exit();
		}
	}
	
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
	
	function getIP(){
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
		   $ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
			
		return trim($ipaddress);
	}
	
	function setCookies($name, $value){
		global $keico_username;
		
		dropCookies($name);
		
		if($value != ""){
			$value=encrypt($value);
			
			$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
			
			$query="INSERT INTO `tbdumpcookies` (`name`, `value`, `expires`, `username`) VALUES";
			$query.="('$name', '$value', '$date', '$keico_username')";
			sql_query($query);
		}
	}
	
	function dropCookies($name){
		global $keico_username;
		
		$query="DELETE FROM `tbdumpcookies` WHERE `username`='$keico_username' AND `name`='$name'";
		sql_query($query);
	}
	
	function getCookies($name){
		global $keico_username;
		
		$value="";
		
		$query="SELECT * FROM `tbdumpcookies` WHERE `username`='$keico_username' AND `name`='$name'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		if(!empty($row["value"])) $value=decrypt($row["value"]);
		
		return $value;
	}
	
	function cekCookies(){
		global $keico_username;
		
		$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
		
		$query="UPDATE `tbdumpcookies` set`expires`='$date' WHERE `username`='$keico_username'";
		sql_query($query);
		
		$query="DELETE FROM `tbdumpcookies` WHERE `expires` < '".date("Y-m-d")."'";
		sql_query($query);
	}
	
	function getAccess(){
		global $keico_username;
		
		if(strtolower($keico_username) != "everyone" || strtolower($keico_username) != "guest"){
			$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			$fullname=$r["fullname"];
			$useraccess=$r["grpcompaccessa"];
			$empid=$r["empid"];
			
			if(trim($empid) != ""){
				$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				
				$fullname=trim(trim($r["firstname"] . ' ' . $r["midname"]) . ' ' . $r["lastname"]);
			}
			
			$ARRACCESS=array("fullname" => $fullname, "useraccess" => $r["grpmenuaccessa"]);
		} else {
			$ARRACCESS=array("fullname" => getMyCookies("keico_name"), "useraccess" => getMyCookies("keico_username"));
		}
		
		return $ARRACCESS;
	}
	
	function save_History($tablenew, $tableold, $parameter, $content){		
		$logquery="INSERT INTO ".$tablenew." SELECT * FROM ".$tableold." where ".$parameter."='$content'";
		sql_query($logquery);
	}
	
	function save_inbox($empid,$tglpengajuan,$lama,$tglapprove,$userapprove,$reason,$desc,$flag,$update,$username,$status,$noreff){
        global $name;

		$tglpengajuan = date("Y-m-d",strtotime($tglpengajuan));
		$tglapprove = date("Y-m-d",strtotime($tglapprove));
		$update = date("Y-m-d",strtotime($update));	
	
		$logquery="INSERT INTO `tbnotiinboxa` values ('$empid', '$tglpengajuan', '$lama', '$tglapprove', '$userapprove', 
					'$reason', '$desc', '$flag', '$update', '$username', '$status', '$noreff', '$name')";
		sql_query($logquery);
	}
	
	function save_annauncment($announcementno,$announcement,$subject,$company,$datefr,$datetl,$updated,$username){
		$update = date("Y-m-d", strtotime($updated));
		
		//dikurangin 10 hari
		$datestart=date("Y-m-d",mktime(0,0,0,substr($datefr,5,2),substr($datefr,8,2)-10,substr($datefr,0,4))); 
		$qry="Select `subject` from `tbtannouncementa` where subject='$subject' and 
			 datefr='$datestart' and datetl='$datetl'";
		$msql=sql_query($qry);
		$dat=sql_fetch_array($msql);
		if (empty($dat)){
			$query="INSERT INTO `tbtannouncementa` VALUES ('$announcementno', '$announcement', '$subject', '$company', 
					'$datestart', '$datetl', '$updated', '$username')";
			sql_query($query);
		}
	}