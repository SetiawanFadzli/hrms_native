<?php
ob_start();
session_start();
		
date_default_timezone_set("Asia/Jakarta"); 

include "common/function/function.php";
include "function_file/function_pass.php";
include "function_file/function_crypt.php";
include "function_file/function_cookies.php";
include "function_file/function_processa.php";
require ("common/function/phpmailer/class.phpmailer.php");
require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	echo decrypt("3NrT0Mzd3s7NzA==");
$ua=getBrowser();

if(strtolower($ua["name"]) == "internet explorer" && intval($ua["version"]) < 9){
	$msg="Sorry, our browser not compatible for this application.\\nThis Application";
	$msg.=" support for Browser Internet Explorer 9 \\nand above.";
	echo "<script>alert('$msg');</script>";
	echo "<center><h1 style=\"font-size: 150px;\">403</h1><h4>".
		 str_replace("\\n", "<br />", $msg).
		 "</h4></center>";
	exit;
}


// Late for realtime
$dirFile="status/latesystem";
$nameFile=date("Ymd") . ".json";
$datenow=date("Y-m-d");

if(!file_exists($dirFile . $nameFile)){	
	$datepicker = date("Y-m-d", mktime(0, 0, 0, substr($datenow, 5, 2), 1, substr($datenow, 0, 4)));
	$datepicker2 = date("Y-m-d", strtotime($datenow) - 86400);
	$keico_username="system";
	
	ExecuteData("daily");
	
	$n=0;
	$empid="";
	$DATA="";
	
	$query="SELECT * FROM `rpt_dailytsa` WHERE (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND (`late` <> '00:00' AND `late` <> '') AND `username`='system' ORDER BY `empid` ASC, `datem` ASC";
			
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){		
		if($empid <> $r["empid"]){
			$empid						=	$r["empid"];
			$DATA["late1"][$r["empid"]]	=	0;
			$DATA["late2"][$r["empid"]]	=	0;
			$months						=	0;
			$dtnm						=	"";
			$datename					=	strtolower(date("D", strtotime($r["datem"])));
		
			if($datename != "sun" || $datename != "sat"){
				$DATA["late1"][$r["empid"]]	=	1;
				$DATA["late2"][$r["empid"]]	=	1;
				$dtnm						=	$r["datem"];
			}
			
			$DATA["datem"][$r["empid"]][]	=	$dtnm;
		} else {
			list($hour, $minute)	=	explode(":", $r["late"]);
			$late					=	($hour * 60) + $minute;
			$datename				=	strtolower(date("D", strtotime($r["datem"])));
			
			if($datename == "mon"){
				if(date("Y-m-d", strtotime($r["datem"]) - (86400 * 3)) == $dtnm)
					$DATA["late1"][$r["empid"]]++;
				else
					$DATA["late1"][$r["empid"]]=1;
				
				$DATA["late2"][$r["empid"]]++;
			} else {				
				if($datename != "sun" || $datename != "sat"){
					if(date("Y-m-d", strtotime($r["datem"]) - 86400) == $dtnm) 
						$DATA["late1"][$r["empid"]]++;
					else
						$DATA["late1"][$r["empid"]]=1;
					
					$DATA["late2"][$r["empid"]]++;
				}
			}
			
			$dtnm	=	$r["datem"];
			$DATA["datem"][$r["empid"]][]=$dtnm;
		}
	}
	
	if(is_array($DATA)){
		$OUTPUT=json_encode($DATA);
	} else {
		$OUTPUT=json_encode(array("empid" => "", "late1" => "", "late2" => ""));
	}
	
	$fo	=	@fopen($dirFile . $nameFile, "w+");
	$fw	=	@fwrite($fo, $OUTPUT);
	@fclose($fo);
	
	for($i=1; $i <= 30; $i++){
		$nameFile	=	date("Ymd", strtotime(date("Y-m-d")) - (86400 * $i)) . ".json";
		if(file_exists($dirFile . $nameFile)){
			@unlink($dirFile . $nameFile);
		}
	}
}

// Record Not Found
$dirFile="status/alphasystem";
$nameFile=date("Ymd") . ".json";
$datenow=date("Y-m-d");

if(!file_exists($dirFile . $nameFile)){	
	$n=0;	
	$empid="";
	$DATA="";
	
	$query="SELECT * FROM `rpt_dailytsa` WHERE (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `descr` 
			like '%Record Not Found%' AND `username`='system' ORDER BY `empid` ASC, `datem` ASC";			
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){		
		if($empid <> $r["empid"]){
			$empid=$r["empid"];
			$DATA["alpha"][$r["empid"]]=0;
			
			$months=0;
			$dtnm="";
			$datename=strtolower(date("D", strtotime($r["datem"])));
			
			if($datename != "sun" || $datename != "sat"){
				$DATA["alpha"][$r["empid"]]=1;
				
				$dtnm=$r["datem"];
			}
			
			$DATA["datem"][$r["empid"]][]=$dtnm;
		} else {
			list($hour, $minute)=explode(":", $r["late"]);
			$late=($hour * 60) + $minute;
			
			$datename=strtolower(date("D", strtotime($r["datem"])));
			
			if($datename == "mon"){
				if(date("Y-m-d", strtotime($r["datem"]) - (86400 * 3)) == $dtnm)
					$DATA["alpha"][$r["empid"]]++;
				else
					$DATA["alpha"][$r["empid"]]=1;
			} else {
				if($datename != "sun" || $datename != "sat"){
					if(date("Y-m-d", strtotime($r["datem"]) - 86400) == $dtnm)
						$DATA["alpha"][$r["empid"]]++;
					else 
						$DATA["alpha"][$r["empid"]]=1;
				}
			}
			
			$dtnm=$r["datem"];
			
			$DATA["datem"][$r["empid"]][]=$dtnm;
		}	
	}
	
	if(is_array($DATA)){
		$OUTPUT=json_encode($DATA);
	} else {
		$OUTPUT=json_encode(array("empid" => "", "alpha" => ""));
	}
	
	$fo=@fopen($dirFile . $nameFile, "w+");
	$fw=@fwrite($fo, $OUTPUT);
	@fclose($fo);
	
	for($i=1; $i <= 30; $i++){
		$nameFile=date("Ymd", strtotime(date("Y-m-d")) - (86400 * $i)) . ".json";
		if(file_exists($dirFile . $nameFile)){
			@unlink($dirFile . $nameFile);
		}
	}
}

$username=$_COOKIE["keico_username"];
	
session_destroy();

$msg=getMyCookies("keico_message");

if(isset($_SERVER['HTTP_COOKIE'])) {
	$cookies = explode(';', $_SERVER['HTTP_COOKIE']);
	
	foreach($cookies as $cookie) {
		$parts = explode('=', $cookie);
		$name = trim($parts[0]);
		setcookie($name, '', time()-1000);
		setcookie($name, '', time()-1000, '/');
	}
}

$query="SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE' AND 
			TABLE_SCHEMA='hr_hrms'";
$mysql=sql_query($query);

while($r=sql_fetch_array($mysql)){
	$_SESSION["DB"][]=" `" . $r["TABLE_NAME"] . "` ";	
	$_SESSION["DB2"][]=" [dbo].[" . $r["TABLE_NAME"] . "] ";	
}



if($_GET['action']=="logout" || strtolower(getMyCookies("keico_username"))=="author"){
	$usr=getMyCookies("keico_username");
	$s="DELETE FROM `tbseclogusera` WHERE `username`='$usr'";
	
	if($usr=="everyone"){
		$id=getMyCookies("keico_empid");
		$s="DELETE FROM `tbseclogin` WHERE `username`='$id'";
	}
	
	sql_query($s);
	
	setMyCookies("keico_username","");
	echo "<script type='text/javascript'>parent.document.location.href='index.php';</script>";
}

if(getMyCookies("keico_username")==""){
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		require_once "Mail.php";
		$email=$_POST["emailadmin"];
		
		$query="SELECT `username` AS username, `password` AS `password` FROM `tbsecusernamea` WHERE `ftemail`='{$email}'";
		$query.=" UNION ALL ";
		$query.="SELECT `userid` AS username, `passid` AS `password` FROM `tbempinfa` WHERE `email`='{$email}'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$num=sql_num_rows($mysql);
		
		if($num > 0){			
			$perihal="Forgot Password HRIS Application";
			$header="From: HRIS Admin";
			$main_content="Thanks you for using the content forgot password. ";
			$main_content.="This is your login data :\r\n\r\n";
			$main_content.="-  Username: ".ucwords($r["username"])."\r\n";
			$main_content.="-  Password: ".ucwords(decrypt($r["password"]))."\r\n\r\n";
			$signature="---------\r\n\r\n";
			$signature.="Don't reply this email, this email is sent automatically from HRIS Applications.\r\n\r\n";
			/*$signature.="PT HASTINGS MITRATAMA<br/>";
			$signature.="Jl. Marina Raya, Perkantoran Exclusive<br />";
			$signature.="Bukit Golf Mediterania, Blok D-5<br />";
			$signature.="Pantai Indah Kapuk, Jakarta 14470<br /><br />";*/
			$mailcontent=$main_content.$signature;
			
			//sql_select_db("hr_noti");
			
			$query="select * from `tbnotihosta` where `name`='hris system'";
			$mysql=sql_query($query, $query2);
			$r=sql_fetch_array($mysql);
			
			if($r){
				$password=decrypt($r["password"]);
				$headers = array (
								'From' => $r["emailfrom"],
								'To' => $email,
								'Subject' => $perihal
							);
				$smtp = Mail::factory('smtp',
								array (
									'host' => $r["host"],
									'port' => $r["port"],
									'auth' => true,
									'username' => $r["emailfrom"],
									'password' => $password
									)
							);	
				$mail = $smtp->send($email, $headers, $email);
				if (PEAR::isError($mail)){
					$resultmsg.="0" . str_replace(array("<b>", "<br />"), array("", "\n"), $mail->getMessage());
				}else{
					$resultmsg.="1Message successfully sent!";
				}
			}else{
				$resultmsg.="0Email host HRIS System not set.";
			}
			//if (PEAR::isError($...
				/*$mail = new PHPMailer();
				$mail->isSMTP();                                
				$mail->Host = $host;                           
				$mail->Port = $port; 
				$mail->SMTPAuth = true;                              
				$mail->Username = $username;                           
				$mail->Password = $password;                          
				$mail->SMTPSecure = 'ssl'; //tls/ssl
				$mail->From = $username;
				$mail->FromName = 'SYSTEM HRIS';
				$mail->addAddress($email, "");  
				$mail->Subject = $perihal;
				$mail->AltBody    = "To view the message, please use an HTML compatible email viewer!";
				$mail->MsgHTML($mailcontent);
				if(!$mail->send()) {
					$resultmsg.="0Message could not be sent. \n";
					$resultmsg.="Mailer Error: \n" . $mail->ErrorInfo;
				}else{
					$resultmsg.="1Sending E-mail success.\n";	
				}*/
		}else{
			$resultmsg.="0Sending E-mail fail. Are you sure this email address in list.";
		}
		
		echo $resultmsg;
		
		exit();
	}
	
	$query="SELECT COUNT(*) AS `TTL` from `tbsecusernamea` WHERE `username` = 'admin'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);//
	
	if($row["TTL"]==0){
		$query="INSERT INTO `tbsecusernamea` (`username`, `fullname`, `password`, `activestatus`, `grpcompaccessa`, `grpmenuaccessa`, ";
		$query.="`datefr`, `datetl`, `descr`, `updated`, `userupdated`, `viewallemployee`, `viewnotcomplete`, `viewsalary`) ";
		$query.="VALUES ('admin', 'Administrator', '".encrypt("123")."', 'active', 'admin', 'admin', '1970-01-01', '2055-12-31', ";
		$query.="'Super Admin Default', '".date("Y-m-d")."', 'admin', 'c', 'c', 'c')";
		
		$query2="INSERT INTO [dbo].[tbsecusernamea] ([username], [fullname], [password], [activestatus], [grpcompaccessa], [grpmenuaccessa], ";
		$query2.="[datefr], [datetl], [descr], [updated], [userupdated], [viewallemployee], [viewnotcomplete], [viewsalary]) ";
		$query2.="VALUES ('admin', 'Administrator', '".encrypt("123")."', 'active', 'admin', 'admin', '1970-01-01', '2055-12-31', ";
		$query2.="'Super Admin Default', '".date("Y-m-d")."', 'admin', 'c', 'c', 'c')";
		
		sql_query($query, $query2);
	}
	
	if(getMyCookies("keico_username")==""){
		$pc_name=gethostname();
		
		$s="DELETE FROM `tbseclogin` where `pc_name`='$pc_name'";
		$s2="DELETE FROM [dbo].[tbseclogin] where [pc_name]='$pc_name'";
		$return=sql_query($s, $s2);
		sql_free_result($return);
		if(sql_error($return)) echo sql_error($return)."<br />";
	}
	/* 
	$ip=$_SERVER['REMOTE_ADDR'];
	if(substr($ip,0 ,3) == "192") $ip="110.138.105.177";
	$details = json_decode(@file_get_contents("http://ipinfo.io/{$ip}/json"));
	list($lat, $lon)=explode(",", $details->loc);*/
	
	function leave_auto_reject(){
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
		$TglSekarang=date("Y-m-d");
		$tglCek=date("Y-m-d", strtotime($TglSekarang) - 345600);
		$gh=0;
		//
		for($y=1;$y<=4;$y++){
			$gh+=86400;
			$tglCek=date("Y-m-d", strtotime($TglSekarang) - $gh);
			$hari=date("l",strtotime($tglCek));
			
			if((strtolower($hari)=="sunday") || (strtolower($hari)=="saturday")){
				$y--;
			}else{
				$SHoliday="SELECT * FROM `tbtholidaya` WHERE `holidaydate`='$tglCek'";
				$QHoliday=sql_query($SHoliday);
				$DHoliday=sql_fetch_array($QHoliday);
				
				if($DHoliday){
					$y--;
				}
			}
		}
		
	
		$S="SELECT * FROM  `tbaleavea` WHERE  ((`tbaleavea`.`approved` =  '' or `tbaleavea`.`approved` is null) and  (`tbaleavea`.`approved2` =  '' or `tbaleavea`.`approved2` is null)) and (`tbaleavea`.`datet`<'$tglCek') and (`tbaleavea`.`datet`>='2018-05-14') and (`tbaleavea`.`leaveid`<>'SPD,Perjalanan Dinas') and (`tbaleavea`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		
		while($D=sql_fetch_array($Q)){
			$dtnw=date("Y-m-d");
			$UPDATE_NOLETTER=$D['noletter'];
			sql_query("UPDATE `tbaleavea` SET `approved`='u',`approved2`='u', `date_acc`='$dtnw', `acc`='system' WHERE `noletter`='$UPDATE_NOLETTER'");
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Leave Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		} 
			
		$S="SELECT * FROM `tbalatepermita` WHERE ((`tbalatepermita`.`approved`='' or `tbalatepermita`.`approved` is null) and (`tbalatepermita`.`approved2`='' or `tbalatepermita`.`approved2` is null)) and (`tbalatepermita`.`datet`<'$tglCek') and (`tbalatepermita`.`datet`>='2018-05-14') and (`tbalatepermita`.`username`<>'admin')";
		$Q=sql_query($S);	
		// echo $S;
		$UPDATE_NOLETTER="";
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			sql_query("UPDATE `tbalatepermita` SET `approved`='u', `approved2`='u', `date_acc`='$dtnw', `acc`='system' WHERE `noletter`='$UPDATE_NOLETTER'");
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
		
		$S="SELECT * FROM `tbaoutpermita` WHERE ((`tbaoutpermita`.`approved`='' or `tbaoutpermita`.`approved` is null) and (`tbaoutpermita`.`approved2`='' or `tbaoutpermita` is null)) and (`tbaoutpermita`.`datet`<'$tglCek') and (`tbaoutpermita`.`datet`>='2018-05-14') and (`tbaoutpermita`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			sql_query("UPDATE `tbaoutpermita` SET `approved`='u', `appproved2`='u', `date_acc`='$dtnw', `acc`='system' WHERE `noletter`='$UPDATE_NOLETTER'");
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
		
	}//REJECT OTOMATIS SETELAH 4 HARI 
	
	
	function cek_remainder_request2(){
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
		$TglSekarang=date("Y-m-d");
		$tglCek=date("Y-m-d", strtotime($TglSekarang) - 172800);
		$gh=0;
		//
		for($y=1;$y<=2;$y++){
			$gh+=86400;
			$tglCek=date("Y-m-d", strtotime($TglSekarang) - $gh);
			$hari=date("l",strtotime($tglCek));
			
			if((strtolower($hari)=="sunday") || (strtolower($hari)=="saturday")){
				$y--;
			}else{
				$SHoliday="SELECT * FROM `tbtholidaya` WHERE `holidaydate`='$tglCek'";
				$QHoliday=sql_query($SHoliday);
				$DHoliday=sql_fetch_array($QHoliday);
				
				if($DHoliday){
					$y--;
				}
			}
		}
		
		
		
		
		$S="SELECT * FROM  `tbaleavea` WHERE  ((`tbaleavea`.`approved` =  '' or `tbaleavea`.`approved` is null) and  (`tbaleavea`.`approved2` =  '' or `tbaleavea`.`approved2` is null)) and (`tbaleavea`.`datet`<='$tglCek') and (`tbaleavea`.`datet`>='2018-05-14') and (`tbaleavea`.`leaveid`<>'SPD,Perjalanan Dinas') and (`tbaleavea`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Leave Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		} 
		
		$S="SELECT * FROM `tbalatepermita` WHERE ((`tbalatepermita`.`approved`='' or `tbalatepermita`.`approved` is null) and (`tbalatepermita`.`approved2`='' or `tbalatepermita`.`approved2` is null)) and (`tbalatepermita`.`datet`<='$tglCek') and (`tbalatepermita`.`datet`>='2018-05-14') and (`tbalatepermita`.`username`<>'admin')";
		$Q=sql_query($S);	
		$UPDATE_NOLETTER="";
			
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
		
		$S="SELECT * FROM `tbaoutpermita` WHERE ((`tbaoutpermita`.`approved`='' or `tbaoutpermita`.`approved` is null) and (`tbaoutpermita`.`approved2`='' or `tbaoutpermita` is null)) and (`tbaoutpermita`.`datet`<='$tglCek') and (`tbaoutpermita`.`datet`>='2018-05-14') and (`tbaoutpermita`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
		
	}
	
	function cek_remainder_request4(){
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
		$TglSekarang=date("Y-m-d");
		$tglCek=date("Y-m-d", strtotime($TglSekarang) - 345600);
		$gh=0;
		//
		for($y=1;$y<=4;$y++){
			$gh+=86400;
			$tglCek=date("Y-m-d", strtotime($TglSekarang) - $gh);
			$hari=date("l",strtotime($tglCek));
			
			if((strtolower($hari)=="sunday") || (strtolower($hari)=="saturday")){
				$y--;
			}else{
				$SHoliday="SELECT * FROM `tbtholidaya` WHERE `holidaydate`='$tglCek'";
				$QHoliday=sql_query($SHoliday);
				$DHoliday=sql_fetch_array($QHoliday);
				
				if($DHoliday){
					$y--;
				}
			}
		}
		
	
		$S="SELECT * FROM  `tbaleavea` WHERE  ((`tbaleavea`.`approved` =  '' or `tbaleavea`.`approved` is null) and  (`tbaleavea`.`approved2` =  '' or `tbaleavea`.`approved2` is null)) and (`tbaleavea`.`datet`<='$tglCek') and (`tbaleavea`.`datet`>='2018-05-14') and (`tbaleavea`.`leaveid`<>'SPD,Perjalanan Dinas') and (`tbaleavea`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Leave Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		} 
			
		$S="SELECT * FROM `tbalatepermita` WHERE ((`tbalatepermita`.`approved`='' or `tbalatepermita`.`approved` is null) and (`tbalatepermita`.`approved2`='' or `tbalatepermita`.`approved2` is null)) and (`tbalatepermita`.`datet`<='$tglCek') and (`tbalatepermita`.`datet`>='2018-05-14') and (`tbalatepermita`.`username`<>'admin')";
		$Q=sql_query($S);	
		$UPDATE_NOLETTER="";
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
		
		$S="SELECT * FROM `tbaoutpermita` WHERE ((`tbaoutpermita`.`approved`='' or `tbaoutpermita`.`approved` is null) and (`tbaoutpermita`.`approved2`='' or `tbaoutpermita` is null)) and (`tbaoutpermita`.`datet`<='$tglCek') and (`tbaoutpermita`.`datet`>='2018-05-14') and (`tbaoutpermita`.`username`<>'admin')";
		$Q=sql_query($S);
		$UPDATE_NOLETTER="";
		while($D=sql_fetch_array($Q)){
			$UPDATE_NOLETTER=$D['noletter'];
			$empid=$D['empid'];
			$datepicker = $D['datet'];
			$during = $D['during'];
			$descr = $D['descr'];
			
			$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$to=$r["email"];
			$subject="[KEICO HRMS] Late Notif - Please Follow Up This Email";
					
			$query="SELECT * FROM `tbnotihosta`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$emailfrom = $r['emailfrom'];
			$host = $r['host'];
			$port = $r['port'];
			$password=decrypt($r['password']);
			$fromhost = $r['name'];
			$companyid = $r['companyid'];
			
			$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$companyname=strtoupper($r["companyname"]);
			$address=str_replace(",", "\r\n", $r["address1"]);
					
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
					
			$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
			$messages .="Notice   : Employee Leave notification <br/>";
			$messages .="Emp id   : ".$r['empid']." <br/>";
			$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
			$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
			$messages .="Leave Date     	: ".$datepicker." <br/>";
			$messages .="Length     	: ".$during." Days<br/>";
			$messages .="Reason     	: ".$descr." <br/><br/>";
			$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
			$messages .="$companyname <br/>";
			$messages .="$address <br/>";
			$messages .="DISCLAIMER <br/>";
			$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
			$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
			$messages .="received this email in error please notify the system manager. <br/> ";  
			
			sendEmail2();
		}
	}
	
	
	function sendEmail2(){//
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
	
		$fromhost='emipersero.hrms';	
		
		// echo  "masuk sini";
		// exit;
	
		$mail = new PHPMailer();
					//
		$mail->IsSMTP();                                // Set mailer to use SMTP
		$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
		$mail->Port = $port;                              // Set the SMTP port
		$mail->SMTPAuth = true;                         // Enable SMTP authentication
		$mail->Username = $fromhost;                   // SMTP username
		$mail->Password = $password;                   // SMTP password
		$mail->SMTPSecure = 'ssl';                      // Enable encryption, 'ssl' also accepted
		$mail->From = $fromhost;
		$mail->FromName = $emailfrom;
		$mail->AddAddress($to, '');  // Add a recipient
		$mail->IsHTML(true);                             // Set email format to HTML

		$mail->Subject = 'KeicoHRMS Leave';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Leave';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		// echo "mesg =>".$messages;
		
		if(!$mail->Send()) {
		   // echo 'Message could not be sent :'.$to.'<br>';
		   // echo 'Mailer Error: ' . $mail->ErrorInfo;
		   // exit;
		}
					
	}
	
	
	
	// leave_auto_reject();
	// cek_remainder_request2();
	// cek_remainder_request4();
?>
	<html>
		<head>
			<meta http-equiv="refresh" content="18000" />
			<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
			<title>HRIS Software</title>
			<style type="text/css">
			<!--
			* {
				margin: 0;
				padding: 0;
				font-family: arial, tahoma, 'times';
				font-size: 11px;
			}

			body {
				width: 100%;
				height: 100%;
				background: url('images/BckMain.jpg') no-repeat;
				background-size: 100%;
			}
			span{
				color:#116B8D;	
			}
			.forgot a:link, .forgot a:visited{
				color: #137193;
				text-decoration: none;
			}

			.forgot a:hover{
				color: #C60;
				text-decoration: none;
			}

			#boxlogin.text{
				color: #137193;
			}

			#boxlogin.forgot{
				font-size: 10px;
				color: #fff;
			}

			#container_table{
				background-color:#116B8D;
				border-radius:10px 10px 10px 10px;
			}

			#container_table #top .globe{
				float: left;
				position: relative;
				width: 80px;
				height: 80px;
				top: -30px;
				left: -10px;
			}

			#container_table #top .text{
				float: left;
				position: relative;
				color: #fff;
				font-family: Tahoma, "Trebuchet MS", Consolas;
				letter-spacing: 5px;
				font-size: 24px;
				font-weight: bold;
				width: 138px;
				height: 80px;
				top: 35px;
				left: 65px;
			}

			#container_table #top .keico{
				float: left;
				position: relative;
				top: 6px;
				left: 108px;
			}

			#container_table hr{
				background: #FFFFFF;
				height: 2px;	
				border: 1px solid #FFFFFF;
			}

			#container_table #center{
				margin: 18px 0 0 22px;
				width:355px; 
				height:180px; 
				background-color:#DBEAF9;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			}

			#container_table #center .text{
				width: 100%;
				padding: 0 0 10px 0;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center .input{
				width: 100%;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center .forgot{
				float: left;
				font-size: 14px;
				padding: 10px 0 0 39px;
			}

			#container_table #center .submit{
				float: left;
				text-align: right;
				width: 188px;
				font-size: 14px;
				padding: 2px 0 0 0;
			}

			#container_table #center2{
				margin: 18px 0 0 22px;
				width:355px; 
				height:120px; 
				background-color:#DBEAF9;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			}

			#container_table #center2 .text{
				width: 100%;
				padding: 0 0 10px 0;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center2 .input{
				width: 100%;
				text-align: center;
				font-size: 12px;
				font-weight: bold;
			}

			#container_table #center2 .submit{
				float: left;
				text-align: right;
				width: 188px;
				font-size: 14px;
				padding: 2px 0 0 0;
			}

			input[type="text"],
			input[type="password"]{
			  background-color: #ffffff;
			  border: 1px solid #cccccc;
			  display: inline-block;
			  height: 28px;
			  width: 280px;
			  padding: 4px 6px;
			  margin-bottom: 10px;
			  font-size: 14px;
			  line-height: 20px;
			  color: #555555;
			  vertical-align: middle;
			  -webkit-border-radius: 4px;
				 -moz-border-radius: 4px;
					  border-radius: 4px;
			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
			  -webkit-transition: border linear 0.2s, box-shadow linear 0.2s;
				 -moz-transition: border linear 0.2s, box-shadow linear 0.2s;
				   -o-transition: border linear 0.2s, box-shadow linear 0.2s;
					  transition: border linear 0.2s, box-shadow linear 0.2s;
			}

			input[type="text"]:focus,
			input[type="password"]:focus{
			  border-color: rgba(82, 168, 236, 0.8);
			  outline: 0;
			  outline: thin dotted \9;
			  /* IE6-9 */

			  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
				 -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
					  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
			}
			-->
			</style>
		</head>
		<body>
		
			<!--<div id="googleMap" style="width:500px;height:380px;"></div>-->
			<?php if(!empty($msg)) echo "<script>alert('{$msg}')</script>"; ?>
			<form name="frmLogin" action="login-admin.php" method="POST" runat="server">
				<table cellpadding="0" cellspacing="0" border="0" width="100%" height="100%">
					<tr>
						<td align="center">
							<table id="container_table" cellpadding="0" cellspacing="0" border="0" width="400" height="305">
								<tr>
									<td valign="top">
										<div id="top">
											<div class="globe"><img src="images/globe.png" width="80" height="80"/></div>
											<div class="text">LOGIN</div>
											<div class="keico"><img src="images/keico.png" width="65" height="31"/></div>
											<div style="clear: both;"></div>
										</div>
										<div><hr style="width:350px; margin-left:25px;" /></div>
										<div id="center">
											<div style="height: 13px;"></div>
											<div class="text">
												<span>USERNAME </span>
											</div>
											<div class="input"><input type="text" name="useradmin" id="useradmin" value="" /></div>
											<div class="text">
												<span>PASSWORD</span>
											</div>
											<div class="input">
												<input type="password" name="passadmin" id="passadmin" value="" autocomplete="off" />
											</div>
											<div class="forgot">
												<a href="javascript: showDialog(this);">Forgot Password?</a>
											</div>
											<div class="submit">
												<input type="submit" name="Submit" id="submit" style="border: none; background: url('images/btn_signin.png') no-repeat; width: 75px; height: 27px;" onMouseOver="this.style.cursor='pointer'" value="" />
											</div>
											<div style="clear: both;"></div>
										</div>
										<div style="text-align: center; color: #FFFFFF; padding: 6px 0 0 0;">Keico HRMS &nbsp; Version 2.1<?php if(strtolower($DBTYPE) == "sql server") echo " &nbsp; SQL Server"; elseif(strtolower($DBTYPE) == "mysql") echo " &nbsp; MySql";?> &nbsp; DB 1.0</div>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</form>
			<div id="eventrefreshtimerows"></div>
			<div id="mask" style="background:#F0F0F0; display:none; position: absolute;"></div>
			<div id="formdialog" style="display:none; position: absolute;">
				<form name="frmForgot" id="frmForgot" method="post" runat="server" onSubmit="return false;">
					<table cellpadding="0" cellspacing="0" border="0" width="400" height="220" id="container_table">
						<tr>
							<td valign="top">
								<div id="top">
									<div style="font-size: 18px; font-weight: bold; margin: 20px 0; text-align: center; color: #FFF;">FORGOT PASSWORD</div>
								</div>
								<div>
									<hr style="width:350px; margin-left:25px;" />
								</div>
								<div id="center2">
									<div style="height: 13px;"></div>
									<div class="text"><span>E-mail</span></div>
									<div class="input">
										<input type="text" name="emailadmin" id="emailadmin" value=""/>
									</div>
									<div style="width: 89px; float: left; padding: 10px 0 0 39px">&nbsp;</div>
									<div class="submit">
										<input type="button" name="send" id="send" style="border: none; background: url('images/btn_sending.png') no-repeat; width: 75px; height: 27px;" onClick="showAnime(); sendEmail()" onMouseOver="this.style.cursor='pointer'" />
									</div>
									<div style="clear: both;"></div>
								</div>
								<div id="imgwait" style="display: none; position: absolute; top: 38%; left: 6%; width: 353px; background: #FFFFFF; text-align: center; padding-top: 27px; height: 91px;"><img src="image/wait.gif" /></div> 
							</td>
						</tr>
					</table>
				</form>
			</div>
            
			<script language="javascript" src="common/script/jquery-1.9.1.min.js"></script>
			<script language="javascript" src="common/script/jquery-migrate-1.1.1.min.js"></script>
			<script language="javascript" src="common/script/script.js"></script>
			<script language="javascript" src="js/time_refresh_text.js"></script>
			<!--<script src="http://maps.googleapis.com/maps/api/js"></script>-->
			<script language="javascript" type="text/javascript">
				/*function initialize() { 
				  	var mapProp = {
						zoom:20,
						mapTypeId:google.maps.MapTypeId.ROADMAP
				  	};
				  
				  	var map=new google.maps.Map(document.getElementById("googleMap"),mapProp);
					
					if(navigator.geolocation) {
						browserSupportFlag = true;
						navigator.geolocation.getCurrentPosition(function(position) {
							initialLocation = new google.maps.LatLng(position.coords.latitude,position.coords.longitude);	
							map.setCenter(initialLocation);	 
						}, function() {
							handleNoGeolocation(browserSupportFlag);
						});
					} else {
						browserSupportFlag = false;
						handleNoGeolocation(browserSupportFlag);
					}
					
					function handleNoGeolocation(errorFlag) {
						initialLocation = new google.maps.LatLng(<?php echo $lat; ?>, <?php echo $lon; ?>);	
						map.setCenter(initialLocation);	 
					}	
					
					map.setCenter(initialLocation);	 
				}
				
				google.maps.event.addDomListener(window, 'load', initialize);*/
				
				function valEmail(){
					var email=document.getElementById("emailadmin").value;
					var regex=/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
					var isvalid = regex.test(email); 
				 
					if (!isvalid){
						return false;
					}else{ 
						return true;
					}
				}

				function showAnime(){
					document.getElementById("imgwait").style.display='block';
				}

				function closeAnime(){
					document.getElementById("imgwait").style.display='none';
				}

				function sendEmail(){
					if(valEmail() == false){
						alert("Email not valid.");
						document.getElementById("emailadmin").focus();
					}else{
						$.ajax({
							url: 'index.php',
							type: "POST",
							data: $("#frmForgot").serialize(),
							async: false,
							success: function(data){
								var str1=data.substr(0, 1);
								var str2=data.substr(1, data.length - 1);
								
								if(str1 == "1"){
									alert(str2);
									closeDialog();
								}else{
									alert(str2);
								}
							}
						});
						
						closeAnime();
					}
				}
				
				$(document).ready(function(){
					$("input[name='useradmin']").keypress(function(e){
						if(e.which == 13) $("input[name='passadmin']").focus();
					});
					
					$("input[type='password']").keypress(function(e){
						if(e.which == 13) $("input[type='submit']").trigger('click');
					});
				});
			</script>
		</body>
	</html>
<?php
}else{
	echo "<script type='text/javascript'>parent.document.location.href='main.php';</script>";
}

?>

