<?php 
	ob_start();session_start(); 
		
	date_default_timezone_set("Asia/Jakarta"); 
	
	include "common/function/function.php";
	$Chat=1;
	include "function_file/function_getsys.php";
	include "function_file/function_CekAccess.php";
	include "common/function/altertable.php";
	include "common/function/listaltertable.php";
	include "function_file/function_leaveprocess.php";
	include "wdCalendar/wdCalendar/php/functions.php";
	include "function_file/function_crypt.php";
	include "function_file/function_processa.php";
	require_once "swiftmailer-5.x/lib/swift_required.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	require_once "Mail.php";
	
	
	sql_query("alter table `tbempeducationa` add `score` varchar(255)");
	sql_query("alter table `tbempeducationa` add `major` varchar(255)");
	sql_query("alter table `tbempeducationa` add `negara` varchar(255)");
	sql_query("alter table `tbempeducationa` add `beforescore` varchar(255)");
	sql_query("alter table `tbempeducationa` add `oldunit` varchar(255)");
	
	sql_query("alter table `tbemppersinfa` add `negara` varchar(255)");
	sql_query("alter table `tbemppersinfa` add `provinsi` varchar(255)");
	sql_query("alter table `tbemppersinfa` add `kotakab` varchar(255)");
	sql_query("alter table `tbemppersinfa` add `addressdatefr` date");
	sql_query("alter table `tbemppersinfa` add `addressdatetl` date");
	sql_query("alter table `tbemppersinfa` add `addresstype` varchar(255)");
	sql_query("alter table `tbemppersinfa` add `addresshousename` varchar(255)");
	sql_query("alter table `tbemppersinfa` add `distance` varchar(255)");
	
	sql_query("alter table `tbempothera` add `datetl` date");
	sql_query("alter table `tbempothera` add `type` varchar(255)");
	sql_query("alter table `tbempothera` add `otherid` varchar(255)");
	
	sql_query("ALTER TABLE `tbempothera` ADD `id` int NOT NULL AUTO_INCREMENT primary key FIRST");
	
	sql_query("CREATE TABLE `tbtmedsos` (
    `id` int NOT NULL AUTO_INCREMENT,
     `empid` varchar(255),
    `type` varchar(255),
	`nick` varchar(255),
	`datefr` DATE,
	`datetl` DATE,PRIMARY KEY (`id`)
)ENGINE = MYISAM;");
	// exit;
	
	sql_query("ALTER TABLE `tbempcertificatea` ADD `id` int NOT NULL AUTO_INCREMENT primary key FIRST");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `incertype` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `certitle` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `cernumber` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `certitleprocode` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `certitlepro` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `prolevel` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `cerinsname` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `cerinscity` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `othercerinscity` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `eduinsnat` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `datepicker3` DATE");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `datepicker4` DATE");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `cerpoint` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `cerlevel` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `ceroldnumber` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `ceroldunit` varchar(255)");
	sql_query("ALTER TABLE `tbempcertificatea` ADD `datepicker5` DATE");
	sql_query("ALTER TABLE `tbemppersinfa` ADD `citistatus` varchar(255)");
	
	sql_query("CREATE TABLE `tbtdiklatinst` (
    `id` int NOT NULL AUTO_INCREMENT,
     `empid` varchar(255),
	`datefr` DATE,
	`datetl` DATE,
	`diklattype` VARCHAR(255),
	`diklatcode` VARCHAR(255),
	`diklattitle` VARCHAR(255),
	`management` VARCHAR(255),
	`proffesscode` VARCHAR(255),
	`proffesslevel` VARCHAR(255),
	`diklatinstname` VARCHAR(255),
	`diklatinstcity` VARCHAR(255),
	`diklatinstcityother` VARCHAR(255),
	`diklatinstcitynation` VARCHAR(255),
	`diklatoldpoint` VARCHAR(255),
	`diklatoldunit` VARCHAR(255),
	`point` VARCHAR(255),
	`gradepoint` VARCHAR(255),
	`implementtype` VARCHAR(255),
	`sertifictype` VARCHAR(255),
	`diklatchar` VARCHAR(255),
	`absconfirm` VARCHAR(255),
	`passdesc` VARCHAR(255),
	`certicode` VARCHAR(255),
	`certidatestart` DATE,
	`certidateend` DATE,
	`udiklat` VARCHAR(255),
	`realdesc` VARCHAR(255),
	`solutiondesc` VARCHAR(255),
	`proffessbranchcode` VARCHAR(255),
	`proffessbranch` VARCHAR(255),PRIMARY KEY (`id`)
)ENGINE = MYISAM;");

sql_query("CREATE TABLE `tbtdiklatpnjj` (
    `id` int NOT NULL AUTO_INCREMENT,
     `empid` varchar(255),
	`datefr` DATE,
	`datetl` DATE,
	`diklattype` VARCHAR(255),
	`diklatcode` VARCHAR(255),
	`diklattitle` VARCHAR(255),
	`udiklat` VARCHAR(255),
	`proffesscode` VARCHAR(255),
	`proffesslevel` VARCHAR(255),
	`diklatinstname` VARCHAR(255),
	`pointgrade` VARCHAR(255),
	`point` VARCHAR(255),
	`passdescr` VARCHAR(255),
	`finishdescr` VARCHAR(255),
	`certicode` VARCHAR(255),
	`publishdate` VARCHAR(255),
	`certidateend` VARCHAR(255),PRIMARY KEY (`id`)
)ENGINE = MYISAM;");
	
	sql_query("ALTER TABLE `tbemppersinfa` MODIFY COLUMN relid VARCHAR(100);");
	
	// echo decrypt("28zY3dXY");
	
	$myurls	=	explode("/", $_SERVER["PHP_SELF"]);
	$uris	=	explode("?", $myurls[count($myurls) - 1]);
	$uri	=	$uris[0];
	
	getSystem();
	
	
	
								// exit;
	
	exit;
	
	
	$datenow	=	date("Y-m-d");
	sql_query("UPDATE `tbempmemorandum` SET `flag`='1' WHERE `tgl` < '$datenow'");
				
	$s2			=	"DELETE FROM `tbempmemorandum` WHERE `tgl` = '$datenow' AND `isi` IN ('late', 'alpha')";
	sql_query($s2);
	
	$s			=	"select * from `tbempmemorandum`";
	$q			=	sql_query($s);
	//$s		=	sql_query
	//
	while($d=sql_fetch_array($q)){ 
		$datefr	=	$d['tgl'];//Update log memorandum yang sudah lebih dari 3 bulan
		$datetl	=	date("Y-m-d");
		$diff 	= 	abs(strtotime($datetl) - strtotime($datefr));
		$years 	= 	floor($diff / (365*60*60*24));
		$months = 	floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
		$emp	=	$d['empid'];
		$nomemo	=	$d['nomemo'];
		$tgl	=	$d['tgl'];
		
		if($months > 3){
			$sg	="UPDATE `tbempmemorandum` SET `flag`='0' where (`empid`='$emp' and `nomemo`
				='$nomemo') and `tgl`='$tgl' and `jenismemo`!='3'";
			sql_query($sg);//
		}
	}//
	//$datefrom	=	date("Y-m-d",mktime(0,0,0,substr($datenow,5,2),1,substr($datenow,0,4)));
	$datefrom	=	date("Y-m-d",mktime(0,0,0,substr($datenow,5,2),1,substr($datenow,0,4)));
	$tglto		= 	cal_days_in_month(CAL_GREGORIAN,substr($datenow,5,2),substr($datenow,0,4));
	$dateto 	= 	substr($datefrom,0,7)."-".sprintf("%02d",20);
  
	$dateto		=	$datenow;	
	$datem		=	$datenow;
	$dtnow		=	$datenow;
	
	$dtnow		=	$dateto;//temp
	$datename	=	strtolower(date("D",strtotime($dtnow)));
	
	$datepicker	=	$datefrom;//
	$datepicker2=	$dateto;
	$username	=	getMyCookies("keico_username");
	
	// ExecuteData("daily");
	
	// $keico_username="admin";
	$nowMonth	=	substr($datefrom, 0, 7);
	$dirFile	=	"status/latesystem";
	$nameFile	=	date("Ymd") . ".json";
	$datenow	=	date("Y-m-d");
	
	// exit;
	
	$totvcount	=	0;
	//
	$S			=	"SELECT * FROM `tbnotihosta`";
	$Q			=	sql_query($S);
	$D			=	sql_fetch_array($Q);
	$emailfrom	=	$D['emailfrom'];
	$password	=	decrypt($D['password']);
	
	if(file_exists($dirFile . $nameFile)){
		$FCONTENT 	=	file_get_contents($dirFile . $nameFile);
		$DATALATE	=	json_decode($FCONTENT, true);
		
		$s			=	"SELECT DISTINCT(A.`empid`),A.`datem`, A.`late`, B.`firstname`, B.`midname`, B.`lastname`, B.`email` FROM `rpt_dailytsa` A INNER JOIN `tbempinfa` B ON A.`empid`=B.`empid` 
						INNER JOIN `tbtpositiona` C ON B.`positionid` = CONCAT(C.`positionid`,',',C.`descr`) WHERE (A.`datem` = 
						'$dateto') AND (A.`late` <> '00:00' or A.`late` ='')  AND (C.`grade` < '7') 
						order by A.`empid` ASC, A.`datem` ASC";
		
		$q=sql_query($s);
		$count=0;
		$tempEmpid="";//
		$x=0;
		
		while($d=sql_fetch_array($q)){
			$arrtgl	=	$DATALATE['datem'][$d["empid"]];
			
			// echo $arrtgl."<br/>";
			
			$count	=	0;
			$count2	=	0;
			$empid	=	$d['empid'];
			$counter=	0;
			$nomemo	=	"";
			$name	=	$d['firstname']." ".$d['midname']. " ".$d['lastname'];
			$nw		=	date("Y-m-d");
			$S		=	"SELECT * FROM `tbnotisenda` WHERE `empid`='$empid' AND `dateexecuted`='$nw' AND `codeid`='SP'";
			$Q		=	sql_query($S);
			$D2		=	sql_fetch_array($Q);
			
			/*if(!$D2){ 
				$MESSAGES	=	"[KEICO HRMS INFORMATION] 

								Notice   : Employee contracts expire notification \r \n
								Name     : ".$name." \r\n
								Emp id   : ".$empid." \r\n
								Contract : 20131031160926 
								Exp Date : 2014-03-17 
								PT HASTINGS MITRATAMA 
								Jl. Marina Raya, Perkantoran Exclusive 
								Bukit Golf Mediterania, Blok D-5 
								Pantai Indah Kapuk, Jakarta 14470 
						 
								DISCLAIMER 
								This email and any files transmitted with it are confidential and intended solely 
								for the use of the individual or entity to whom they are addressed. If you have 
								received this email in error please notify the system manager.";
				$transport = Swift_SmtpTransport::newInstance("smtp.gmail.com", 465, "ssl") //Kirim Email
				->setUsername($emailfrom)
				->setPassword($password);

				$mailer 	= 	Swift_Mailer::newInstance($transport);
				$to			=	$d['email'];
				
				$receiver	=	array();
				$receiver 	= 	explode(",",$to);
				
				$message 	= 	Swift_Message::newInstance("Test Subject")
				->setFrom(array($emailfrom => 'EMI Persero'))
				->setTo(array($receiver[$a]))
				->setBody($messages);

				$result 	= 	$mailer->send($message);
					
				if($result==1){
					$sendts="Sent ".$nw;
					
					sql_query("INSERT INTO `tbnotisenda` (`sent`,`sendsts`,`empid`, `name`, `identic`, `codeid`, `notification`, `subject`, `messages`, `emailfrom`, `empids`, `dateexecuted`, `hourexecuted`, `username`, `updated`) VALUES ('1','$sendts','$empid', '', '', 'SP', 'Surat Peringatan', 'Surat Peringatan', '$MESSAGES', '$emailfrom', '', '$nw', '', '$keico_username', '$updated')");
				}
			}*/
			
			if(is_array($arrtgl)){
				$st	=	microtime(true);
				
				foreach($arrtgl as $index => $val){
					$lstDate[$index]	=	substr($val, -5);
				}
				
				$tdatearr	=	implode(";", $lstDate);
				$tdatearr.=		";" . date("m-d");
				
				arsort($arrtgl);
				
				$lastDate	=	$arrtgl[count($arrtgl) - 1];
				$s2			=	"select * from `tbempmemorandum` WHERE `empid`='$empid' and `flag` <> '0'";
				$q2			=	sql_query($s2);
				$d2			=	sql_fetch_array($q2);
				$SP			=	$d2['jenismemo'];			
				
				$count		=	intval($DATALATE["late1"][$empid]);// Jika ia tidak memiliki SP sebelumnya
				$counter	=	intval($DATALATE["late2"][$empid]) + 1;	
				
				if($datename == "mon"){
					if(date("Y-m-d", strtotime($d["datem"]) - (86400 * 3)) == $lastDate){
						$count++;
					} else {
						$count=1;
					}
				}else{				
					if($datename != "sun" || $datename != "sat"){
						if(date("Y-m-d", strtotime($d["datem"]) - 86400) == $lastDate) 
							$count++; 
						else
							$count=1;
					}
				}
				
				if($counter > 5 || $count > 3){
					$x++;
						
					if($SP){ 
						$dateSp	=	substr($d2['tgl'], 0, 7);
						$datem	=	$d['datem'];
						$SP		=	"SP" . (intval(substr($d2['jenismemo'], -1)) + 1);
						
						if((intval(substr($d2['jenismemo'], -1)) + 1) < 4){						
							$s4	=	"UPDATE `tbempmemorandum` SET `flag`='0' WHERE (`empid`='$empid' and `flag`<>'0' AND 
									`jenismemo`='SP".(intval(substr($d2['jenismemo'], -1))) . "') AND (`tgl`!='$datem')";
								
							sql_query($s4);
						}
					} else {
						$SP	=	"SP1";	
					}

					
					
					$nomemo	=	date("YmdHis") . str_pad($x, 3, "0", STR_PAD_LEFT);
					// echo "Datem =>".$datem."<br/>";
					$sr_memo		=	"SELECT * FROM `tbempmemorandum` WHERE (`empid`='$empid') AND (`tgl`='$datem')";
					// echo $sr."<br/>";
					$qr_memo		=	sql_query($sr_memo);
					$cr_memo		=sql_num_rows($qr_memo);
					$data	=	sql_fetch_array($qr_memo);
					// echo "Data =>".$data['jenismemo']."<br/>";
					// echo "Cr =>".$cr."<br/>";
					if($cr < 1){		
					    if($SP != "SP4"){			
							$s3="INSERT INTO `tbempmemorandum` (`nomemo`, `empid`, `jenismemo`, `tgl`, `isi`, `approved`, 
								`updated`, `username`, `flag`, `date`, `flag2`) VALUES ('$nomemo', '$empid', '".$SP."', 
								'$datem', 'LATE', 'u', '$dtnow', '$keico_username', '1', '$tdatearr', 'SYSTEM')";
							
							sql_query($s3);
						
							$str="INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `letterno`, `datem`, `descr`, `updated`, 
								`username`, `weighting`, `flag2`) VALUES ('$empid', '".$SP."', '$nomemo', '$dtnow', 'LATE', 
								'$dtnow', '$keico_username', '', 'SYSTEM')";
						
							sql_query($str);
						}
					
						$totvcount++;
					}
				}
			}
		}
	}
	
	if($totvcount > 0){
		$message	=	"<li style='margin-bottom:10px'> Total employees getting SP (LATE): <strong>" . 
						$totvcount . str_repeat("&nbsp;", 4) . "</strong><a class='iframe' 
						href='employee.php?menu=tbempmemorandum.php&descr=late&spdate={$dtnow}'>View</a></li>";
	}
		
	$dirFile		=	"status/alphasystem";
	$nameFile		=	date("Ymd") . ".json";
	
	$totvcount		=	0;

	if(file_exists($dirFile . $nameFile)){	
		$FCONTENT = file_get_contents($dirFile . $nameFile);
		$DATAALPHA=	json_decode($FCONTENT, true);
		
		$s="SELECT DISTINCT(A.`empid`), A.`datem` FROM `rpt_dailytsa` A INNER JOIN `tbempinfa` B ON A.`empid`=B.`empid` 
			INNER JOIN `tbtpositiona` C ON B.`positionid` = CONCAT(C.`positionid`,',',C.`descr`) WHERE (A.`datem` = 
			'$dtnow') AND (A.`descr` LIKE '%Record Not Found%') AND (A.`username`='$username') AND (C.`grade` < '7') 
			ORDER BY A.`empid` ASC, A.`datem` ASC";
		
		$q			=	sql_query($s);
		$count		=	0;
		$tempEmpid	=	"";
		$x			=	0;
					
		while($d=sql_fetch_array($q)){
			$arrtgl	=	$DATAALPHA['datem'][$d["empid"]];
			$empid	=	$d['empid'];
			$count	=	intval($DATAALPHA["alpha"][$empid]);
			$nomemo	=	"";
			
			if(is_array($arrtgl)){
				foreach($arrtgl as $index => $val){
					$lstDate[$index]	=	substr($val, -5);
				}
				
				$tdatearr	=	implode(";", $lstDate);
				$tdatearr.=		";" . date("m-d");
				
				arsort($arrtgl);
				
				$lastDate	=	$arrtgl[count($arrtgl) - 1];
				
				$s2			=	"select * from `tbempmemorandum` WHERE `empid`='$empid' AND `flag` <> '0'";
				$q2			=	sql_query($s2);
				$d2			=	sql_fetch_array($q2);
				$SP			=	$d2['jenismemo'];
				
				// Jika ia tidak memiliki SP sebelumnya		
				if($datename == "mon"){
					if(date("Y-m-d", strtotime($d["datem"]) - (86400 * 3)) == $lastDate){
						$count++;
					} else {
						$count=1;
					}
				}else{				
					if($datename != "sun" || $datename != "sat"){
						if(date("Y-m-d", strtotime($d["datem"]) - 86400) == $lastDate) 
							$count++; 
						else 
							$count=1;					
					} 
				}
					
				if($count > 2){
					if($SP){ 
						$dateSp=substr($d2['tgl'], 0, 7);
						$datem=$d['datem'];
						$SP="SP" . (intval(substr($d2['jenismemo'], -1)) + 1);
						
						if((intval(substr($d2['jenismemo'], -1)) + 1) < 4){		
							$s4="UPDATE `tbempmemorandum` SET `flag`='0' WHERE `empid`='$empid' AND `flag`<>'0' and 
								`jenismemo`='SP".(intval(substr($d2['jenismemo'], -1))) . "'";
							sql_query($s4);
						}
					} else { 
						$SP="SP1";	
					}
					
					if($SP != "SP4"){	
						$x++;
							
						$nomemo=date("YmdHis") . str_pad($x, 3, "0", STR_PAD_LEFT);
									
						$s3="INSERT INTO `tbempmemorandum` (`nomemo`, `empid`, `jenismemo`, `tgl`, `isi`, `approved`, 
							`updated`, `username`, `flag`, `date`, `flag2`) VALUES ('$nomemo', '$empid', '".$SP."', 
							'$datem', 'ALPHA', 'u', '$dtnow', '$keico_username', '1', '$tdatearr', 'SYSTEM')";
							
						sql_query($s3);
						
						$str="INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `letterno`, `datem`, `descr`, `updated`, 
							 `username`, `weighting`, `flag2`) VALUES ('$empid', '" . $SP . "', '$nomemo', '$dtnow', 'ALPHA', 
							 '$dtnow', '$keico_username', '', 'SYSTEM')";
						
						sql_query($str);
						
						$totvcount++;
					}
				}
			}
		}
	}
	
	if($totvcount > 0){
		$message="<li style='margin-bottom:10px'> Total employees getting SP (ALPHA): <strong>" . 
				 $totvcount . str_repeat("&nbsp;", 4) . "</strong><a class='iframe' 
				 href='employee.php?menu=tbempmemorandum.php&descr=alpha&spdate={$dtnow}'>View</a></li>";
	}
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	leaveprocess("lahircutitahunan");//lakukan proses cuti otomatis ya.......by toto
	$now=date('Y-m-d');
	$username=getMyCookies("keico_username");
	$keico_empid=getMyCookies("keico_empid");
	$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
	
	if (empty($comp_select)){
		$ArrComp=Cek_Access_Comp($username);
		$compname=$ArrComp[1];		
		//karena dapatnya nama pt maka cek ke tabel tbtcompanya	
		if (!empty($compname)){
			$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyname`='$compname'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);		
			$comp_select=$r["companyid"].",".$r["companyname"];
		}
	}
	
	//looking for division for filtering notification
	if(getMyCookies("keico_username")=="everyone"){ 
		$id_user=getMyCookies("keico_empid");
		$s="select * from `tbempinfa` where `empid`='$id_user'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$divisionid2=$d['divisionid'];
	}
	
	list($companyid, $companyname)=explode(",", $comp_select);	
	$query="SELECT `imagedir` FROM `tbtcompanya` WHERE `companyid` = '{$companyid}'"; 
	$result=sql_query($query);
	$r=sql_fetch_array($result);
	$compimg=$r["imagedir"];	
	
	// Drop table user created automatic
	$tbl="rpt_leavetsa_".$keico_username;
	if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
		$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
		$sql=sql_query('', $script);
		$r=sql_fetch_array($sql);
		$num=intval($r["num"]);
		if(sql_error($return)) echo sql_error($return)."<br />";
	}else{
		$script="SHOW TABLES LIKE '{$tbl}'";
		$sql=sql_query($script);
		$r=sql_fetch_array($sql);
		$num=sql_num_rows($sql);
		if(sql_error($return)) echo sql_error($return)."<br />";
	}	
	
	if($num > 0){
		$query="DROP TABLE `{$tbl}`";
		sql_query($query);
	}
	// End Drop table user created automatic
	
	//APPRAISAL UPDATE 
	/*$ndate=date("Y-m-d");
	$s="SELECT * FROM `tbapredita` WHERE '$ndate' NOT BETWEEN `datefr` and `datetl`";
	
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$aprid=$d['aprid'];
		$s2="SELECT DISTINCT(`aprid`),`empid`,`evaluator` FROM `tbapr_quisa` WHERE `aprid`='$aprid'";
		// echo $s2."<br/>";
		$q2=sql_query($s2);
		// $d2=sql_fetch_array($q2);
		
		
		while($d2=sql_fetch_array($q2)){
			$empid=$d2['empid'];
			$evaluator1=$d2['evaluator'];
			
			$s_ev="SELECT * FROM `tbempinfa` WHERE `empid`='$evaluator1'";
			$q_ev=sql_query($s_ev);
			$d_ev=sql_fetch_array($q_ev);
			$evaluator1=trim(trim($d_ev['firstname']." ".$d_ev['midname'])." ".$d_ev['lastname']);
			
			$s3="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			// echo $s3."<br/>";
			$q3=sql_query($s3);
			while($d3=sql_fetch_array($q3)){
				$evaluator2=$d3['evaluator'];
				$evaluator_ex=explode("-",$evaluator2);
				// echo $evaluator2."<br/>";
				for($u=0;$u<=count($evaluator_ex);$u++){
					if($evaluator_ex[$u]<>$evaluator1){
						if($evaluator_ex[$u]<>""){
							$rs.=$evaluator_ex[$u]."-";
						}
					}
				}
				
				$sql="UPDATE `tbempinfa` SET `statapr`='0000-00-00', `aprName`='$rs' WHERE `empid`='$empid'";
				sql_query($sql);
			}
			
		}
	}*/
	
	
	
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link rel="stylesheet" type="text/css" href="common/style/jquery.ad-gallery.css">
		<link rel="stylesheet" href="assets/css/jquery.jscrollpane.css"/>
		<link rel="stylesheet" type="text/css" href="common/style/styles.css" />
		<script type="text/javascript" src="common/script/jquery-1.3.2.js"></script>
		<script type="text/javascript" src="common/script/jquery-ui-1.7.2.custom.min.js"></script>
		<script type="text/javascript" src="common/script/jquery.min.js"></script>
		<script type="text/javascript" src="common/script/jquery.js"></script>
		<script type="text/javascript" language="Javascript" src="common/script/jquery.fusioncharts.js"></script>
		<script type="text/javascript" language="Javascript" src="common/script/FusionCharts.js"></script>
		<link href="common/style/demo.css" rel="stylesheet" type="text/css" />
		<link href="common/style/quake.slider.css" rel="stylesheet" type="text/css" />
		<script src="common/script/quake.slider-min.js" type="text/javascript"></script>
		<link rel="stylesheet" href="common/style/colorbox.css" />
		<script src="common/script/jquery.colorbox-min.js"></script>
		<script type="text/javascript">
			$(document).ready(function () {            
				$('.quake-slider').quake({ effects: ['swirlFadeIn', 'swirlFadeOut'],
					thumbnails: true,
					captionOpacity: '0.7'
				});
				
				
				
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
			
			function showcolorbox(){
				$("a#clrbox").trigger("click");
			}
			function tes(){
				alert('Tes');
			}
			
			function zoomimg(){
				$('a#zoomimg').trigger("click");	
			}
		</script>
		<style type="text/css">
			* {
				margin: 0;
				padding: 0;
				font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", Verdana, Arial, sans-serif;
				line-height: 140%;
			}
			
			html{
				max-width: 1366px;	
			}
	
			select, input, textarea {
				font-size: 1em;
			}
	
			body {	  
				font-size: 15px;
				width: 100%;
				height: 100%;
				margin: auto auto;
				background: url('images/BckMain.jpg') no-repeat;
				background-size: 100%;
				background-position: center;
			}
	
			h2 {
				margin-top: 1.2em;
				margin-bottom: 0;
				padding: 0;
				border-bottom: 1px dotted #dedede;
			}
	
			h3 {
				margin-top: 1.2em;
				margin-bottom: 0;
				padding: 0;
			}
	
			.example {
				border: 1px solid #CCC;
				background: #f2f2f2;
				padding: 10px;
			}
	
			ul {
				list-style-image:url('images/list-style.gif');
			}
	
			pre {
				font-family: "Lucida Console", "Courier New", Verdana;
				border: 1px solid #CCC;
				background: #f2f2f2;
				padding: 10px;
			}
			
			code {
				font-family: "Lucida Console", "Courier New", Verdana;
				margin: 0;
				padding: 0;
			}

			#gallery {
				padding: 30px;
				background: #333;
			}
		  
			#descriptions {
				position: relative;
				height: 500px;
				background: #EEE;
				margin-top: 10px;
				width: 640px;
				padding: 10px;
				overflow: hidden;
			}
	
			#descriptions .ad-image-description {
				position: absolute;
			}
			
			#descriptions .ad-image-description .ad-description-title {
				display: block;
			}
			  
			#ukuran{
				height:70px; 
				width:100px;
				-moz-transition:1s;
			}

			.informasi{
				font-size:24px;
			}
			.quake-nav-container{
				margin-left:180px;
				clear:both;
				display:none;
			}
		</style>
	</head>
	<?php
		if (strtolower($keico_username)<>"admin"){// Set information user
			$query="select `empid`, `fullname`, `grpcompaccessa` from `tbsecusernamea` where 
					`username`='$keico_username'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$empid=($r['empid']==""?trim(getMyCookies("keico_empid")):trim($r['empid']));
			$accessgroup=strtolower($r["grpcompaccessa"]);						
			//cari ke tbempinfa			
			if($empid == "" && $accessgroup == "admin"):
				$name=$r["fullname"];
				$companyname="-- All Branch Of Company --";
				$divisionname="-- All Branch Of Division --";
				$deptname="-- All Branch Of Department --";
				$titlename="-- All Branch Of Title --";
			else:
				$query="select `firstname`, `midname`, `lastname`, `companyid`, `divisionid`, `deptid`, `titleid`, 
						`positionid`, `hiredate`, `email` from `tbempinfa` where `empid`='$empid'";
				$mys=sql_query($query);
				$r=sql_fetch_array($mys);
				$name=$r['firstname']." ".$r['midname']." ".$r['lastname'];
				list($companyid, $companyname)=explode(",",$r['companyid']);
				list($divisionid, $divisionname)=explode(",",$r['divisionid']);
				list($deptid, $deptname)=explode(",",$r['deptid']);
				list($titleid, $titlename)=explode(",",$r['titleid']);
				list($positionid, $positionname)=explode(",",$r['positionid']);
				$hiredate = $r['hiredate'];
				$email=$r['email'];
			endif;
		}else{
			$empid="";
			$accessgroup="admin";
			$name="System Administrator";
			$companyname="-- All Branch Of Company --";
			$divisionname="-- All Branch Of Division --";
			$deptname="-- All Branch Of Department --";
			$titlename="-- All Branch Of Title --";
		}		
		
		$applicant_id=explode("guest", getMyCookies('keico_name'));
		$applicant=trim($applicant_id[1]);
		$s="SELECT `empid`, `company_dest`, `firstname`, `midname`, `lastname` from `tbrctpersinfa` WHERE 
			`empid`='$applicant'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		if($d){
			$firstname=$d['firstname'];
			$midname=$d['midname'];
			$lastname=$d['lastname'];
			$applicant_name=$firstname ." ".$midname ." ".$lastname;
			$user="Applicant";
			$name=$applicant_name;
			$companyname=$d['company_dest'];
		}else{
			$user=getMyCookies('keico_username');
		}
		
		$information="
		<br>
		<div style='width: 50px; height: 125px; position: absolute; top: 30px; left: 475px; '>
			<img src='function_file/function_setimage.php?action=employee&id={$empid}' width='140' style='border:1px solid #000; padding:2px;' height='130' longdesc='image/default.jpg' />
		</div>
		<div style='font-size:12px;'> 
			<div style='width: 135px; float: left; '>Username</div>
			<div style='width: 10px; float: left;'>:</div>
			<div style='float: left;'>" . $user . "</div>
			<div style='clear:both'></div>
		</div>
		<div style='font-size:12px; margin-top: 5px;'> 
			<div style='width: 135px; float: left;'>Name</div>
			<div style='width: 10px; float: left;'>:</div>
			<div style='float: left;'>" . $name . "</div>
			<div style='clear:both'></div>
		</div>
		<div style='font-size:12px; margin-top: 5px;'> 
			<div style='width: 135px; float: left;'>Company Name</div>
			<div style='width: 10px; float: left;'>:</div>
			<div style='float: left;'>" . $companyname . "</div>
			<div style='clear:both'></div>
		</div>";
		
		if($user<>"Applicant"){
			$information.="
			<div style='font-size:12px; margin-top: 5px;'> 
				<div style='width: 135px; float: left;'>Division</div>
				<div style='width: 10px; float: left;'>:</div>
				<div style='float: left;'>" . $divisionname . "</div>
				<div style='clear:both'></div>
			</div>
			<div style='font-size:12px; margin-top: 5px;'> 
				<div style='width: 135px; float: left;'>Department</div>
				<div style='width: 10px; float: left;'>:</div>
				<div style='float: left;'>" . $deptname . "</div>
				<div style='clear:both'></div>
			</div>
			<div style='font-size:12px; margin-top: 5px;'> 
				<div style='width: 135px; float: left;'>Title</div>
				<div style='width: 10px; float: left;'>:</div>
				<div style='float: left;'>" . $titlename . "</div>
				<div style='clear:both'></div>
			</div>
			<div style='font-size:12px; margin-top: 5px;'> 
				<div style='width: 135px; float: left;'>Last Login</div>
				<div style='width: 10px; float: left;'>:</div>
				<div style='float: left;'>" . getMyCookies("lastlogin") . "</div>
				<div style='clear:both'></div>
			</div>";
		}
		
		// Set visi & misi
		
		$query="SELECT `visi`, `misi` FROM `tbtvisimisia` WHERE `companyid`='{$comp_select}'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$need=array("<ul>", "</ul>", "<ol>");
		$replace=array("<ol style=\"margin-left: 35px; width: 86%;\">", "</ol>", 
					   "<ol style=\"margin-left: 35px; width: 86%;\">");
		$visi=str_replace($need, $replace, $r["visi"]);
		$misi=str_replace($need, $replace, $r["misi"]);
		?>
	<body>
		<a class="iframe" id="clrbox"  href="notification.php?menu=ntfmain.php&data=request"></a>
    	<div style="position:fixed; background:#116B8D; height:10px; width:100%; box-shadow:2px 1px 1px 2px #116B8D;"></div>
        <div style="margin-bottom: 20px; height: 10px;"></div>
		<div style=" height:400px; margin:0 auto; ">
			<?php
				if(getMyCookies("keico_username")<>"guest"){
					$style="max-width:400px; height:500px; float:left; margin-top:5px; margin-left:20px; overflow:hidden;";
				}else{
					$style="max-width:400px; height:500px; float:left; margin-top:5px; margin-left:10px; overflow:hidden;";
				}
			?>
			<div style="<?php echo $style; ?>">
				<div style=" background-color:#116B8D; font-size:12px; color:#fff; padding:5px; ">
					<?php
					$label_company=explode(",", $companyids);
					
					?>
					<strong>Vision and Mission <?php echo $label_company[1];?></strong>
				</div>
				<div class="quake-slider" style="width:390px;">
					<div class="quake-slider-images">
						<a target="_blank" href="">
							<img src="images/info.jpg"  width="1px"/>
						</a>
						<a target="_blank" href="">
							<img src="images/Info2.jpg"  width="1px"/>
						</a>
                        <a target="_blank" href="">
							<img src="images/Info3.jpg"  width="1px"/>
						</a>
					</div>
					<div class="quake-slider-captions">	
						<div class="quake-slider-caption" style="font-size:12px; color:#666; text-align:justify; ">
							<?php echo $information;?>						
						</div>
						<?php 
						if(!empty($visi)):
						?>
							<div class="quake-slider-caption" style="font-size:20px; color:#666; text-align:justify; ">Vision :<br />
								<?php echo $visi;?>						
							</div>
						<?php
						endif;
						?>
						<div class="quake-slider-caption" style="font-size:20px; color:#666; text-align:justify;">Mission :<br />
							<?php echo $misi;?>						
						</div>
					</div>
				</div>
				
				<?php
					$s="SELECT * FROM `tbempwarningletter` a INNER JOIN `tbtwarningletter` b ON 
						a.`warningletterid`=b.`warningletterid` WHERE 
						a.`empid`='$keico_empid'";
					$q=sql_query($s);
					
					while($d=sql_fetch_array($q)){
						$warning_letter.="<li style='margin-bottom:10px'><span class='aview'>";
						$warning_letter.="<a class='iframe' href='employee.php?menu=tbemplistloga.php'>You get warning letter : ";
						$warning_letter.=$d['name']."</a></span></li>";
					}
					
					if($warning_letter<>""){
				?>
						<div class="column" id="column1" style="margin-left:0px; position:relative; margin-top:10px;">
							<div class="dragbox" id="item2" style="width:395px">
								<h2 style="color:#FFF; text-align:center;">Warning Letters</h2>
								<div class="dragbox-content"  style="text-align:left;">
									<div style=" min-height:100px; ">
										<ol style="margin-left: 20px; width: 100%; list-style-image:url('images/warning.gif');">
												<?php
													echo $warning_letter;
												?>
										</ol>
									</div>
									<div style="clear:both;"></div>
								</div>
							</div>
						</div>
				<?php
					}
				?>
				
				<!-- tambahan baru toto 26 nov 21 -->
				<div class="column" id="column5" style="height:400px;  margin-top:15px;">
					<div class="dragbox" id="item5" style=" width:470px;  ">
							<h2 style="color:#FFF; text-align:center;">
							Joint Declaration
						<div style="float:right; text-align:right; background:#0D5169; width:30px; height:25px; margin-top:-5px; margin-right:-5px;">
							
						</div>
					</h2>
					<div class="dragbox-content">
						<div style="text-align:left; height:70px; width:470; overflow:auto;">
							<img style="cursor:pointer;" id="jointdecl"  src="image/companyPolicy/Peraturan Perusahaan Tahun 2020-61.jpg" onClick="zoomimg()"  width="300"/>	
							<a id="zoomimg" class="iframe" href="employee.php?menu=showimg.php" style="text-align:left; float:left; display:none;" id="showSalary">fff</a>
						</div>
					</div>
					</div>
					
				</div>
				<!-- end tambahan baru toto 26 nov 21 -->
			</div>
			
			


			<div style="height:400px; float:left; margin-top:0px; ">
				<div style="float:left; margin-left:5px;">
					<?php
								$sql_emp = "select `birthday`, `address1`, `hometown`, `hometelp` from `tbemppersinfa` 
											WHERE `empid` = '$empid'";
								$aksi_emp= sql_query($sql_emp);
								$ada_emp = sql_fetch_array($aksi_emp);
								$birthday = $ada_emp['birthday'];
								$address = $ada_emp['address1'];
								$hometown = $ada_emp['hometown'];
								$hometelp = $ada_emp['hometelp']; 
								
								//get nama company //Habis masa kontrak //Set alert
								$company=Cek_Access_ListComp("`companyid`",$username);
								//get nama company //Habis masa kontrak //Set alert
								$company2=Cek_Access_ListComp("[companyid]",$username); 
								
								$alert=0;
								$i=0;
								$query="select `empid`, `firstname`, `midname`, `lastname` from `tbempinfa` where 
										($company) and  `empstsid`<>'3,not active' order by `empid` asc";
								$mysql=sql_query($query);
								$x=0;
								while($r=sql_fetch_array($mysql)){
									
									$query="select `empid`, `flags`, `datetl`, `nocontract`, `empstsid` from `tbempappointltra` 
											where `empid`='".$r['empid']."' and `empstsid`<>'3,Not Active' AND (`flags`='0' 
											or `flags`='') order by `datetl` desc";
									
									$mysql2=sql_query($query);
									$z=sql_fetch_array($mysql2);	
									//ada peringatan -30 hari sebelum tanggal end	
									if($z){
										
										list($a, $b, $c)=explode("-", $z["datetl"]);
										
										$dateExp=date("Y-m-d", mktime(0, 0, 0, $b, $c - 30, $a));
										
										if ($now >= $dateExp){
											$alert=1;
											$i++;
											$query3a="select `empid` from `tbnotisenda` where `codeid`='EC'";
											// echo $query3a;
											$query3a.=" and `empid` ='".$r['empid']."' AND `identic`='".$z['nocontract']."'";
											$mysql3=sql_query($query3a);
											$sql3=sql_fetch_array($mysql3);						
											
											if (!$sql3) {
												// echo $query3a;
												$query4a="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` 
														from `tbnotiseta` where `codeid`='EC'";
												$mysql4=sql_query($query4a);
												$sql4=sql_fetch_array($mysql4); 
												
												$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";  
												$emailm.="Notice   : Employee contracts expired notification \r\n ";
												$emailm.="Name     : ".$r['firstname']." ".$r['lastname']." \r\n ";
												$emailm.="Emp id   : ".$r['empid']." \r\n ";
												$emailm.="Contract : ".$z['nocontract']." \r\n ";
												$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n \r\n \r\n";  
												$emailm.="PT HASTINGS MITRATAMA \r\n ";
												$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
												$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
												$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";  
												$emailm.="DISCLAIMER \r\n ";
												$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
												$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
												$emailm.=" received this email in error please notify the system manager. \r\n ";  
													
												if ($sql4) {
													$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, 
															`notification`, `subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, 
															`username`, `updated`) VALUES ('".$r['empid']."','".$r['firstname']." ".
															$r['lastname']."', '".$z['nocontract']."', '".$sql4['codeid']."', 
															'".$sql4['notification']."','".$sql4['subject']."', '".$sql4['emailfrom']."', 
															'".$emailm."','".$sql4['empids']."', '$now', '$keico_username', '$now')";
													$mysql5=sql_query($query5);  
												}
												
												
												
											}
		
											$query3a="select `empid` from `tbnotisendsmsa` where `codeid`='EC' and `empid`=
													'".$r['empid']."' AND `identic`='".$z['nocontract']."'";
											$mysql3=sql_query($query3a);
											$sql3=sql_fetch_array($mysql3);			
											
											if (!$sql3) {	
												$query4a="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
														`tbnotisetsmsa` where `codeid`='EC'";
												$mysql4=sql_query($query4a);
												$sql4=sql_fetch_array($mysql4);  
												$emailm ="KEICO HRMS INF \r\n";  
												$emailm.="Notice   : Employee contracts expired \r\n";
												$emailm.="Name     : ".$r['firstname']." \r\n";
												$emailm.="Emp id   : ".$r['empid']." \r\n";
												$emailm.="Contract : ".$z['nocontract']." \r\n";
												$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n"; 											
												if ($sql4) {
													$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, 
															`codeid`, `notification`, `subject`, `smsfrom`, `messages`, `empids`, 
															`dateexecuted`, `username`, `updated`) VALUES ('".$r['empid']."', 
															'".$r['firstname']." ".$r['lastname']."', '".$z['nocontract']."', 
															'".$sql4['codeid']."', '".$sql4['notification']."', '".$sql4['subject']."', 
															'".$sql4['smsfrom']."', '".$emailm."', '".$sql4['empids']."', '$now', 
															'$keico_username', '$now')";
													$mysql5=sql_query($query5);  
												}
											} 
										}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
									}//Pencarian data Contract Employee berdasarkan ID Employee
								}//Pencarian data Master Employee berdasarkan status karyawan
								
								if($i>0){
									$announcement=1;
									$message.="<li style='margin-bottom:10px'>The employment contract will be expired <b>$i</b>&nbsp;<a class='iframe' href='notification.php?menu=ntfempappointltra2.php&&contract=contract' title=''>View</a></li>";
								}
								
								//Cek di table setting email
								$S="select * from `tbnotiseta` WHERE `codeid`='EA'";
								$Q=sql_query($S);
								$D=sql_fetch_array($Q);
								list($a, $b, $c)=explode("-", $now);
								// $dateExp=date("Y-m-d", mktime(0, 0, 0, $b, $c + $D['reminder'], $a));
								$dateExp=date("Y-m-d");
								$dt_set=$dateExp;
								//ulang tahun
								$query="select count(`tbempinfa`.`empid`) as `ttl` from `tbempinfa` inner join `tbemppersinfa` 
										on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where MID(`tbemppersinfa`.`birthday`,6,5) = 
										'".substr($dt_set,5,5)."' and ($company) order by `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, 
										`tbempinfa`.`deptid`, `tbempinfa`.`titleid`, `tbempinfa`.`empid` asc";
								
								// echo $query;
										
								$query2="select count([tbempinfa].[empid]) as [ttl] from [dbo].[tbempinfa] inner join 
										[dbo].[tbemppersinfa] on [tbempinfa].[empid]=[tbemppersinfa].[empid] where 
										SUBSTRING(CAST([tbemppersinfa].[birthday] AS CHAR(20)), 6, 5) = '".substr($now, 5, 5).
										"' and ({$company2})";
					
								$mysql=sql_query($query, $query2);
								$r=sql_fetch_array($mysql);								
								
								if ($r['ttl']>0){
									$alert=1;	
									$message.="<li style='margin-bottom:10px'>The employment birthday <b>".$r['ttl']."</b> &nbsp;
											<span class='aview'>
												<a class='iframe' href='notification.php?menu=ntfempbirtha.php&ut=ulangtahun'>View</a>
											</span>
											</li>";
										
									$query="select `empid`, `firstname`, `lastname`, `birthday` from `tbemppersinfa` where 
											SUBSTRING(`tbemppersinfa`.`birthday`, 6, 5)='".substr($dt_set, 5, 5)."'";
									$query2="select [empid], [firstname], [lastname], [birthday] from [dbo].[tbemppersinfa] 
											where SUBSTRING([birthday], 6, 5)='".substr($dt_set, 5, 5)."'";
									// echo $query;
									$mysql2=sql_query($query, $query2);										
									while($sql2=sql_fetch_array($mysql2)){
										$query3="select `empid` from `tbnotisenda` where `codeid`='EA' and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['birthday']."'";//untuk menyimpan dalam tabel notifikasi
										$query32="select `empid` from [tbnotisenda] where [codeid]='EA' and [empid] ='".$sql2['empid']."' AND [identic]='".$sql2['birthday']."'";
										// echo $query3."<br/>";
										$mysql3=sql_query($query3, $query32);
										$sql3=sql_fetch_array($mysql3);

										$S_in="select * from `tbempinfa` where `empid`='".$sql2['empid']."'";
										$Q_in=sql_query($S_in);
										$D_in=sql_fetch_array($Q_in);
										$to=$D_in['email'];
											
										if (!$sql3) {
											$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from `tbnotiseta` where `codeid`='EA'";
											$query42="select [codeid], [notification], [subject], [emailfrom], [empids] from [dbo].[tbnotiseta] where [codeid]='EA'";
											$mysql4=sql_query($query4. $query42);
											$sql4=sql_fetch_array($mysql4);
											$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
											$emailm.="Notice   : \r\n ";
											$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
											$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
											$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n \r\n \r\n";
											$emailm.="PT HASTINGS MITRATAMA \r\n ";
											$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
											$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
											$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
											$emailm.="DISCLAIMER \r\n ";
											$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
											$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
											$emailm.=" received this email in error please notify the system manager. \r\n ";
												
											if ($sql4) {
												$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, `subject`";
												$query5.=", `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) VALUES ";
												$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['birthday']."'";
												$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
												$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
												$query5.=",'$now','$keico_username', '$now')";
												$mysql5=sql_query($query5);
											}
											$messages=$emailm;
											
											$query="SELECT * FROM `tbnotihosta`";
												$mysql=sql_query($query);
												$r=sql_fetch_array($mysql);
												$emailfrom = $r['emailfrom'];
												$host = $r['host'];
												$port = $r['port'];
												$password=decrypt($r['password']);
												$fromhost = $r['name'];
												
												sendEmail2();
										}
										
										//untuk menyimpan dalam tabel notifikasi SMS
										$query3="select `empid` from `tbnotisendsmsa` where `codeid`='EA' and `empid` 
												='".$sql2['empid']."' AND `identic`='".$sql2['birthday']."'";
										//*************************************************** 
										$mysql3=sql_query($query3);
										$sql3=sql_fetch_array($mysql3);	
										if (!$sql3) {	
											$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
													`tbnotisetsmsa` where `codeid`='EA'";
											$mysql4=sql_query($query4);
											$sql4=sql_fetch_array($mysql4);
											$emailm ="KEICO HRMS INF \r\n";
											$emailm.="Notice  : Birthday \r\n";
											$emailm.="Name    : ".$sql2['firstname']." \r\n";
											$emailm.="Emp id  : ".$sql2['empid']." \r\n";
											$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n";
											$emailm.="PT HASTINGS MITRATAMA \r\n";
											$emailm.="PIK, Jakarta 14470 \r\n";												
											if ($sql4) {
												$fullname=trim($sql2['firstname']." ".$sql2['lastname']);
												$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, 
														`notification`, `subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, 
														`username`, `updated`) VALUES ('".$sql2['empid']."', '".$fullname."', 
														'".$sql2['birthday']."', '".$sql4['codeid']."', '".$sql4['notification']."', 
														'".$sql4['subject']."', '".$sql4['smsfrom']."', '".$emailm."', 
														'".$sql4['empids']."', '$now', '$keico_username', '$now')";
												$mysql5=sql_query($query5);
											}
										}
									}
								}
								
								$now=date("Y-m-d");	
								
								//new employee	
								$query="select count(`tbempinfa`.`empid`) as ttl from `tbempinfa` where `hiredate`>='$now' and 
										`hiredate`<='$now' and ($company)";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql);								
								if($r['ttl']>0){
									$alert=1;	
									$message.="<li style='margin-bottom:10px'>The New Employment <b>".$r['ttl']."</b> &nbsp;<span class='aview'><a class='iframe' href='notification.php?menu=ntfnewempa.php&notife=notife'>View</a></span></li>";
									$mysql2=sql_query("select * from `tbempinfa` where `hiredate`='$now'");									
									while($sql2=sql_fetch_array($mysql2)){
										//untuk menyimpan dalam tabel notifikasi EMAIL
										$query3="select `empid`, `firstname`, `lastname`, `hiredate` from `tbnotisenda` where 
												`codeid`='NE' and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['hiredate']."'"; 
										//***************************************************
										$mysql3=sql_query($query3);
										$sql3=sql_fetch_array($mysql3);												
										if (!$sql3) {
											$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from 
													`tbnotiseta` where `codeid`='NE'";
											$mysql4=sql_query($query4, $query42);
											$sql4=sql_fetch_array($mysql4);	
											$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
											$emailm.="Notice   : New Employee Welcome \r\n ";
											$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
											$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
											$emailm.="Date of joining : ".$sql2['hiredate']." \r\n \r\n \r\n \r\n ";
											$emailm.="PT HASTINGS MITRATAMA \r\n ";
											$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
											$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
											$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
											$emailm.="DISCLAIMER \r\n ";
											$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
											$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
											$emailm.=" received this email in error please notify the system manager. \r\n ";
												
											if ($sql4) {
												$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, 
														`subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
														VALUES ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', 
														'".$sql2['hiredate']."','".$sql4['codeid']."','".$sql4['notification']."',
														'".$sql4['subject']."','".$sql4['emailfrom']."','".$emailm."',
														'".$sql4['empids']."','$now','$keico_username', '$now')";
												$mysql5=sql_query($query5);
											}
										}
										
										//untuk menyimpan dalam tabel notifikasi SMS	
										$query3="select `empid` from `tbnotisendsmsa` where `codeid`='NE' and `empid` ='".$sql2['empid']."' 
												AND `identic`='".$sql2['hiredate']."'";  
										//***************************************************
										$mysql3=sql_query($query3);
										$sql3=sql_fetch_array($mysql3);
										
										if (!$sql3) {
											$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from `tbnotisetsmsa` 
													where `codeid`='NE'";
											$mysql4=sql_query($query4, $query42);
											$sql4=sql_fetch_array($mysql4);
											$emailm ="KEICO HRMS INF \r\n";
											$emailm.="Notice  : New Employee \r\n";
											$emailm.="Name    : ".$sql2['firstname']." \r\n";
											$emailm.="Emp id  : ".$sql2['empid']." \r\n ";
											$emailm.="Joining : ".$sql2['hiredate']." \r\n \r\n";
											$emailm.="PT HASTINGS MITRATAMA \r\n ";
											$emailm.="Pantai Indah Kapuk, Jakarta 14470";
											
											if ($sql4) {
												$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, `notification`, 
														`subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
														VALUES ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', 
														'".$sql2['hiredate']."','".$sql4['codeid']."','".$sql4['notification']."',
														'".$sql4['subject']."','".$sql4['smsfrom']."','".$emailm."',
														'".$sql4['empids']."','$now','$keico_username', '$now')";
												$mysql5=sql_query($query5);
											}
										}
									}
								}
								
								
								
								
								
							//Cuti Tahunan remainder untuk id yang depan nya 18	
							$query="select * from `tbempinfa` where  left(`empid`,2)='18'";
							// echo $query;
							$mysql=sql_query($query);
								$jumlah_orang=0;													
							while($sql2=sql_fetch_array($mysql)){
								$EMP_HIRE=$sql2['hiredate'];
								list($ydate,$mdate,$ddate)=explode("-",$EMP_HIRE);
								$tanggal_banding=date("Y")."-".$mdate."-".$ddate;
								for($i=0;$i<=6;$i++){
									$dateExp=date("Y-m-d", mktime(0, 0, 0, $mdate, $ddate + $i, $ydate));
									list($yexp,$mexp,$dexp)=explode("-",$dateExp);
									list($ynow,$mnow,$dnow)=explode("-",$now);
									$sisa_tahun=$ynow - $yexp;
									
									if($sisa_tahun>=1){
										if($mexp==$mnow && $dexp==$dnow){
											if($sql2['updated']<$tanggal_banding){
												
												$jumlah_orang++;
												// if($sql2['empid']=="18007"){
												/*echo "if(".$mexp."==".$mnow ."&&". $dexp."==".$dnow."){<br/>";
												echo "updated =>".$sql2['updated']."<br/>";
												
												echo "muncul".$sql2['empid']." == ".$EMP_HIRE."<br/>";*/
												// }
												break;
											}
										}
									}
								}
							}
							
							if($jumlah_orang>=1){
								$alert=1;	
								$message.="<li style='margin-bottom:10px'>Cuti Tahunan <b><span class='aview'><a class='iframe' href='notification.php?menu=ntfleaveempa.php&notife=notife'>".$jumlah_orang."</b></a></span>&nbsp;Orang</li>";
								
							}
								
								
								
								
								
								
								
								
								
								
								
								
								$before=date("Y-m-d",mktime(0,0,0,date("m"),date("d") - 14,date("Y")));  
								$now=date("Y-m-d");
								$query="select `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, 
											`tbempinfa`.`positionid`, `tbemppersinfa`.`birthday` from `tbempinfa` inner join 
											`tbemppersinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where 
											substring(`tbemppersinfa`.`birthday`, 6, 5) between '".substr($before,5,5)."' and 
											'".substr($now,5,5)."' and `tbempinfa`.`empstsid` !='3,Not Active' and ($company)";
								$query2="select [tbempinfa].[empid], [tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname], 
											[tbempinfa].[positionid], [tbemppersinfa].[birthday] from [dbo].[tbempinfa] inner join 
											[dbo].[tbemppersinfa] on [tbempinfa].[empid]=[tbemppersinfa].[empid] where substring(CAST(
											[tbemppersinfa].[birthday] AS CHAR(20)),6,5) between '".substr($before,5,5)."' and '".substr($now,5,5)."' 
											and [tbempinfa].[empstsid] !='3,Not Active' and ({$company2})";
								
								$mysql=sql_query($query, $query2);
								$retire=0;
								
								while($r=sql_fetch_array($mysql)){
									$lahir=$r['birthday'];
									$abs=abs(strtotime($now) - strtotime($lahir));
									$year=floor($abs / (60 * 60 * 24 * 365));	
									$positions=@explode(",", strtolower($r["positionid"]));
									$position=$positions[1];	
									$query_cek="select `age` from `tbtretiring` where `level`='$r[positionid]' and `datefr` <= '$before' 
												and `datetl` >='$now' order by `datetl` desc";
									
									$ketemu=sql_query($query_cek);
									$ono=sql_fetch_array($ketemu);								
									if($ono){
										$batasan=$ono['age'];
									}else {
										$query_cek="select `age` from `tbtretiring` where level='$r[positionid]' and `datefr` <= '$before' 
													and `datetl` >='$now' order by `datetl` desc";
										
										$ketemu=sql_query($query_cek);
										$ono=sql_fetch_array($ketemu);
										if($ono){
											$batasan=$ono['age'];
										}
									}
									
									if(($year >= $batasan) && ($batasan <>"")){	
										$retire++;
										$name=$r['firstname'];
										
										if($r['midname']!=""){
											$name.=" ".$r['midname'];
										}
										
										if($r['lastname']!=""){
											$name.=" ".$r['lastname'];	
										}
										
										$query3="select `empid` from `tbnotisenda` where `codeid`='ER' and `empid` ='".$r['empid']."' 
												AND `identic`='".$r['birthday']."'";
										$mysql3=sql_query($query3, $query32);
										$sql3=sql_fetch_array($mysql3);											
										if (!$sql3) {
											$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from `tbnotiseta` 
													where `codeid`='ER'";
											$mysql4=sql_query($query4, $query42);
											$sql4=sql_fetch_array($mysql4);
											$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
											$emailm.="Notice   : Employee Will Retire \r\n ";
											$emailm.="Name     : ".$name." \r\n ";
											$emailm.="Emp id   : ".$r['empid']." \r\n ";
											$emailm.="Date of birth : ".$r['birthday']." \r\n ";
											$emailm.="Retirement Age  : ".$year." \r\n \r\n \r\n \r\n";
											$emailm.="PT HASTINGS MITRATAMA \r\n ";
											$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
											$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
											$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
											$emailm.="DISCLAIMER \r\n ";
											$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
											$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
											$emailm.=" received this email in error please notify the system manager. \r\n ";											
											if ($sql4) {
												$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, 
														`subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
														VALUES ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$r['birthday']."',
														'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."',
														'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."','$now',
														'$keico_username', '$now')";						
												$mysql5=sql_query($query5);
											}
										}
										
										//untuk menyimpan dalam tabel notifikasi SMS
										$query3="select `empid` from `tbnotisendsmsa` where `codeid`='ER' and `empid` ='".$r['empid']."' 
												AND `identic`='".$r['birthday']."'"; 
										//***************************************************
										$mysql3=sql_query($query3);
										$sql3=sql_fetch_array($mysql3);	
										if (!$sql3) {
											$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
													`tbnotisetsmsa` where `codeid`='ER'";
											$mysql4=sql_query($query4);
											$sql4=sql_fetch_array($mysql4);
											$emailm ="KEICO HRMS INF \r\n";
											$emailm.="Notice   : Employee Will Retire \r\n ";
											$emailm.="Name     : ".$name." \r\n ";
											$emailm.="Emp id   : ".$r['empid']." \r\n ";
											$emailm.="Date of birth : ".$r['birthday']." \r\n ";
											$emailm.="Retirement Age  : ".$year." \r\n \r\n ";
											$emailm.="PT HASTINGS MITRATAMA \r\n";
											$emailm.="PIK, Jakarta 14470 \r\n";
											if ($sql4) {
												$fullname=trim($r['firstname']." ".$r['lastname']);
												$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, 
														`notification`, `subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, 
														`username`, `updated`) VALUES ('".$r['empid']."', '".$fullname."', 
														'".$r['birthday']."', '".$sql4['codeid']."', '".$sql4['notification']."', 
														'".$sql4['subject']."', '".$sql4['smsfrom']."', '".$emailm."', 
														'".$sql4['empids']."', '$now', '$keico_username', '$now')";
												$mysql5=sql_query($query5);
											}
										}
									}
									$batasan=0;
								}
								
							
								
								if ($retire >0){
									$alert=1;
									$message.="<li style='margin-bottom:10px'>Employee Who Will Be Retiring ";
									$message.="<b>".$retire."</b> &nbsp;<span class='aview'><a class='iframe'";
									$message.=" href='notification.php?menu=ntfempretire.php&retire=retire'>";
									$message.="View</a></span></li>";
								}
								
								//Mencari data notifikasi yang belum di email untuk dikirim
								$query="SELECT `emailfrom`, `empids`, `subject`, `messages`, `sent`, `codeid`, `empid`, 
										`identic` FROM `tbnotisenda` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND 
										`empids`<>''";	
								
								$mysql6=sql_query($query);								
								while($sql6=sql_fetch_array($mysql6)){
									$emailfrom=$sql6['emailfrom'];
									$query="select * from `tbnotihosta` where `emailfrom`='$emailfrom'";
									$mysql7=sql_query($query);
									$sql7=sql_fetch_array($mysql7);
										
									if ($sql7) {
										
										$from = $emailfrom;
										$to = $sql6['empids'];
										$subject = "[KEICO HRMS] ".$sql6['subject'];
										$body = $sql6['messages'];
										$host = $sql7['host'];
										$port = $sql7['port'];
										$username = $emailfrom;  //<> give errors
										$password = decrypt($sql7['password']);
										$headers = array ('From' => $from,
												  'To' => $to,
												  'Subject' => $subject);
										$smtp = Mail::factory('smtp',
												  array ('host' => $host,
													'port' => $port,
													'auth' => true,
													'username' => $username,
													'password' => $password));
										// $mail = $smtp->send($to, $headers, $body);
												
										if (PEAR::isError($mail)) {
											
										} else {
											$sqlquery="UPDATE `tbnotisenda` SET `sent`='".($sql6['sent']+1)."', 
													  `sendsts`='sent ".$now."' WHERE `codeid`='".$sql6['codeid']."' 
													  and `empid` ='".$sql6['empid']."' AND `identic`='".$sql6['identic']."'";
											$mysql=sql_query($sqlquery);
										}
									}
								}
								
								//Mencari data notifikasi yang belum di SMS untuk dikirim
								$query="SELECT `smsfrom`, `messages`, `empids`, `empid`, `identic`, `codeid`, `sent` 
										FROM `tbnotisendsmsa` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND `empids`<>''"; 
								$mysql6=sql_query($query);
								while($sql6=sql_fetch_array($mysql6)){
									$smsfrom=trim($sql6['smsfrom']);
									$messages=$sql6['messages'];
									$empids=$sql6['empids'];
									$homehp = explode(",", $empids);
									$query="select `ID` from `tbsmsphones` where `ID`='$smsfrom'";
									$query2="select CAST([ID] AS TEXT) AS [ID] from [dbo].[tbsmsphones] where [ID]='$smsfrom'";
									$mysql7=sql_query($query, $query2);
									$sql7=sql_fetch_array($mysql7);										
									if ($sql7) {
										while($homehp[$cnti]!="") {
											//Kirim SMS ke DB SMS Gateway
											$cnti++;
											$nullDT="0000-00-00 00:00:00";
											$sqlquery ="INSERT INTO `tbsmsoutbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, 
														`Text`, `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, 
														`ID`, `MultiPart`, `RelativeValidity`, `SenderID`, `SendingTimeOut`, 
														`DeliveryReport`, `CreatorID`) VALUES (CURRENT_TIMESTAMP, '$nullDT', 
														'$nullDT', NULL, '".$homehp[$cnti]."', 'Default_No_Compression', NULL, 
														'-1', '$messages', NULL, 'false', '-1', '$smsfrom', '0000-00-00 00:00:00', 
														'default', '$keico_username')";
											$Rquery=sql_query($sqlquery);
											
											$sqlquery="UPDATE `tbnotisendsmsa` SET `sent`='".($sql6['sent']+1)."', 
													  `sendsts`='sent ".$now."' WHERE `codeid`='".$sql6['codeid']."' 
													  and `empid`='".$sql6['empid']."' AND `identic`='".$sql6['identic']."'";
											$mysql=sql_query($sqlquery);
										}
									}
								}
								
								//inbox Messages employee
								$now=date("Y-m-d");
								$query="select count(`ID`) AS `ttl` from `tbsmsphones` where `ID`='$smsfrom'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql);
									
								if ($r['ttl'] > 0){
									$alert=1;
									$message.="<li style='margin-bottom:10px'>You Have Inbox :<a href=javascript";
									$message.=":Popup('".$uri."?menu=notification.php&menu=ntfmaininbox.php')>";
									$message.=$r['ttl']."</a> &nbsp;<span class='aview'><a  class='iframe' href=";
									$message.="menu=notification.php?menu=ntfmaininbox.php')>";
									$message.="View</a></span></li>";
								}else{
									$alert=0;
								}
								
								if (strtolower($username)=="everyone"){//informasi data yang tidak lengkap bagi semua karyawan
									$sql="SELECT count(`empid`) as `total` FROM `tbemppersinfa` WHERE `empid`='$keico_empid'";
									$dr=sql_query($sql);
									$rc=sql_fetch_array($dr);
									if ($rc['total']==0){
										$alert=1;	
										$message.="<li style='margin-bottom:10px'><span class='aview'>";
										$message.="<a href='employee.php?menu=tbemplistloga.php'>Please ";
										$message.="Complete your Data Personal</a></span></li>";	
									}			
								}
								
								//untuk alert approval
								$query="SELECT count(`empid`) as `ttl` FROM `tbnotiinboxa` WHERE `empid`='$keico_empid' and `flag`='0'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql);
								if ($r['ttl'] > 0){
									$alert=1;
									$message.="<li style='margin-bottom:10px'>You Have Inbox : <span class='aview'><a  class='iframe'";
									$message.=" href='notification.php?menu=ntfmaininbox.php'>";
									$message.="$r[ttl] View</a></span></li>";
								}else{
									$alert=0;
								}
								
								//announcement  
								$announcement=0;   
								$Companyc= getMyCookies("companyselect_".getMyCookies('keico_username'));
								$usernamePublish=getMyCookies("keico_username");										
								if($usernamePublish=="everyone"):										
									$usernamePublish="all_employee";
								elseif($usernamePublish<>"guest" || $usernamePublish!="everyone"):
									$usernamePublish="admin";
								endif;
							
								$query="select `divisionid`,`publish_to`, `announcement`, `subject`, 
										`username` from `tbtannouncementa` where `datefr` 
										<= '$now' and `datetl` >= '$now' and `company`='$Companyc' 
										order by `announcementno` desc";
								$mysql=sql_query($query);
								
								while($r=sql_fetch_array($mysql)){
									if((trim($r['divisionid'])=="")||($r['divisionid']==$divisionid2)){
										$publishTo="^_^".$r['publish_to'];										
										$ex_publishTo=array();
										$ex_publishTo=explode("^_^", $publishTo);		
										$publish=array_search($usernamePublish,$ex_publishTo);
										
										if($publish>0){
											if(strtolower($announcement)!=strtolower($r['announcement'])){
												$messageann.="&nbsp;<input type='image' name='imageField' ";
												$messageann.="id='imageField' src='images/warning.gif' />";
												$messageann.="&nbsp;&nbsp;".$r['announcement']." : <br />";
												$count_message++;
												$announcement=$r['announcement'];
											}											
											
											$messageann.="<div style=\"text-align:left; padding-left:20px;\">";
											$messageann.="<div style=\"float:left; width:20px;\">&loz;</div>";
											$messageann.="<div style=\"float:left; width:270px; \">".$r["subject"];
											$messageann.=" (<span style=\"color:#00F;\">Posted By <u>";
											$messageann.=$r["username"]."</u></span>)</div></div><div ";
											$messageann.="style=\"clear:both; height:10px;\"></div>";
											
											$announcement=1;
											$class_column="column";
										}
									}
								}
								
								//company policy
								$policy=0;    
								$query="select `policyno`, `policyname`, `content`, `about`, `username` from `tbtcomppolicya` where 
										`datefr` <= '$now' and `datetl` >= '$now' and `company` like '%$companyids%' order by `policyno`";
								$mysql=sql_query($query);								
								while($r=sql_fetch_array($mysql)){		
									if(strtolower($policy)!=strtolower($r['policyname'])){
										$messageannpolicy.="&nbsp;";
										$messageannpolicy.="<input type='image' name='imageField' id='imageField' ";
										$messageannpolicy.="src='images/warning.gif' />&nbsp;&nbsp;".$r['content'];
										$messageannpolicy.=" : <br />";
										
										$announcement=1;
									}
									
									$messageannpolicy.="<div style=\"text-align:left; padding-left:20px;\">";
									$messageannpolicy.="<div style=\"float:left; width:20px;\">&loz;</div>";
									$messageannpolicy.="<div style=\"float:left; width:370px\">".$r["about"];
									$messageannpolicy.=" (<span style=\"color:#00F;\">Posted By <u>";
									$messageannpolicy.=$r["username"]."</u></span>)</div></div><div ";
									$messageannpolicy.="style=\"clear:both; height:10px;\"></div>";			
									$policy=1;
									$class_column="column";
								}
								
								if ($policy==1){
									$messageannpolicy.="<br />";
								}
								
								$cekttlTHR=0;	
								$query="select DISTINCT(`thrgrp`), `datepay` from `tbpaythra` ORDER BY `datepay` DESC";
								$mysql=sql_query($query);
								while($r=sql_fetch_array($mysql)){
									$date_periode=$r['datepay'];
									$date_now=date("Y-m-d");
									$dtl=substr($date_periode,8,2);
									$mtl=substr($date_periode,5,2);
									$ytl=substr($date_periode,0,4);
									$dfr=substr($date_now,8,2);
									$mfr=substr($date_now,5,2);
									$yfr=substr($date_now,0,4);
									$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
									$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
									$range_date=floor(($datetl - $datefr) / 86400);
								
									if ($range_date > 0 && $range_date <= 14){
										$announcement=1;
										
										if ($cekttlTHR==0){
											$message.="<li style='margin-bottom:10px'>THR Payment :</li>";
											$cekttlTHR=1;
										}
										
										$messageannpolicy.="&nbsp;<input type='image' name='imageField' ";
										$messageannpolicy.="id='imageField' src='images/warning.gif' />";
										$messageannpolicy.="&nbsp;&nbsp; ".$range_date." more days for group ";
										$messageannpolicy.=$r['thrgrp']."<div style=\"clear:both; height:10px;\">";
										$messageannpolicy.="</div>";
										//$count_message++;
										$class_column="column";
									}else if($range_date==0){
										$announcement=1;
										
										if ($cekttlTHR==0){
											$messageann.="&nbsp;-&nbsp;&nbsp; THR Payment : <br />";
											$cekttlTHR=1;
										}
										
										$messageann.="&nbsp;<input type='image' name='imageField' ";
										$messageann.="id='imageField' src='images/warning.gif' />";
										$messageann.="&nbsp;&nbsp; Now for group ";
										$messageann.=$r['thrgrp']."<div style=\"clear:both; height:10px;\">";
										$messageann.="</div>";
										//$count_message++;
										$class_column="column";
									}
								}//Pemfilteran tanggal THR untuk Notifikasi
								
								if ($cekttlTHR==1){
									$messageann.="<br />";
								}
								
								$cekttlBNS=0;
								$query="select DISTINCT(`bonusgrp`), `datepay` from `tbpaybonusa`";
								$mysql=sql_query($query);									
								while($r=sql_fetch_array($mysql)){
									$date_periode=$r['datepay'];
									$date_now=date("Y-m-d");
									$dtl=substr($date_periode,8,2);
									$mtl=substr($date_periode,5,2);
									$ytl=substr($date_periode,0,4);
									$dfr=substr($date_now,8,2);
									$mfr=substr($date_now,5,2);
									$yfr=substr($date_now,0,4);
									$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
									$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
									$range_date=floor(($datetl - $datefr) / 86400);
								
									if ($range_date > 0 && $range_date <= 14){
										$announcement=1;
										
										if ($cekttlBNS==0){
											$messageann.="&nbsp;<input type='image' name='imageField' ";
											$messageann.="id='imageField' src='images/warning.gif' />";
											$messageann.="&nbsp;&nbsp; Bonus Payment : <br />";
											$cekttlBNS=1;
										
										}
										
										$messageann.="&nbsp;<input type='image' name='imageField' ";
										$messageann.="id='imageField' src='images/warning.gif' />";
										$messageann.="&nbsp;&nbsp; ".$range_date." more days for group ";
										$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\">";
										$messageann.="</div>";
										$count_message++;
										$class_column="column";
									}else if($range_date==0){
										$announcement=1;
										
										if ($cekttlBNS==0){
											$messageann.="&nbsp;-&nbsp;&nbsp; Bonus Payment : <br />";
											$cekttlBNS=1;
										}
										
										$messageann.="&nbsp;<input type='image' name='imageField' ";
										$messageann.="id='imageField' src='images/warning.gif' />";
										$messageann.="&nbsp;&nbsp; Now for group ";
										$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\">";
										$messageann.="</div>";
										$count_message++;
										$class_column="column";
									}
								}//Pemfilteran tanggal Bonus untuk Notifikasi
								
								if ($cekttlBNS==1){
									$messageann.="<br />";
								}//Contract
								
								//Announcement Applicant;
								$date_rc=date("Y-m-d");
								$s="select `empid`,`date_rc` from `tbrctpersinfa` where `date_rc`='$date_rc' and `flags` <> '1'";
								$q=sql_query($s);
								$d=sql_fetch_array($q);
								$applicant_count=sql_num_rows($q);
								$applicant_id=$d['empid'];								
								if($d){		
									$announcement=1;
									$message.="<li style='margin-bottom:10px'>Applicant Count Today ";
									$message.="<b>$applicant_count</b>&nbsp;<a class='iframe' ";
									$message.="href='recruitment.php?menu=tbrctlista.php&id_emp=";
									$message.=$applicant_id."'>View</a></li>";
								}
								
								$gid=getMyCookies("keico_empid");
								$s="select * from `tbtrarequesta` where `empid`='$gid' and `approved`='c' and `approved2`='c'";
								$q=sql_query($s);
								$d=sql_fetch_array($q);
								$training_id=$d['norequest'];
								$training_approved_count=sql_num_rows($q);
								if($d){
									$message.="<li style='margin-bottom:10px'>Your approved training request  ";
									$message.="<b>$training_approved_count</b>&nbsp;<a class='iframe' ";
									$message.="href='training.php?menu=tbtralistrequesta.php'>View</a></li>";
								}
									
						if($user<>"Applicant"){
							if(getMyCookies("keico_username")<>"guest"){
								$user=getMyCookies("keico_empid");
								$datenow=date("Y-m-d");
								$date_exp=date("Y-m-d",mktime(0,0,0,substr($datenow,5,2),substr($datenow,8,2)-30));
								$s_early="select * from `tbaoutpermita` where empid='$user' and ";
								$s_early.="(((datet between '$date_exp' and '$datenow') and (approved='c')) ";
								$s_early.="or ((datet between '$date_exp' and '$datenow') and (notapproved='c'";
								$s_early.=")) or (approved='' and notapproved=''))";
								$q_early=sql_query($s_early);
								$c_early=sql_num_rows($q_early);
														
								if($c_early > 0){
									$c_early=1;
								}else{
									$c_early=0;
								}
											
								$s_late="SELECT * FROM `tbalatepermita` WHERE `empid`='$user' AND (((`datet` BETWEEN 
										'$date_exp' AND '$datenow') AND (approved='c')) OR ((`datet` BETWEEN '$date_exp' 
										AND '$datenow') AND (notapproved='c')) OR ((approved='' AND notapproved='')))";
								$q_late=sql_query($s_late);
								$c_late=sql_num_rows($q_late);
								if($c_late > 0)
									$c_late=1;
								else
									$c_late=0;
																	
								$s_leave="select * from `tbaleavea` where `empid`='$user' AND (((`datet` BETWEEN '$date_exp' 
										AND '$datenow') and (`approved`='c')) OR ((`datet` BETWEEN '$date_exp' and '$datenow') 
										AND (`notapproved`='c')) OR ((`approved`='' AND `notapproved`='')))";
								$q_leave=sql_query($s_leave);
								$c_leave=sql_num_rows($q_leave);									
								
								if($c_leave > 0)
									$c_leave=1;
								else
									$c_leave=0;
								
								$s_reEntry="select * from `tbareentrypera` where empid='$user' and (((`datet` BETWEEN '$date_exp' 
											AND '$datenow') AND (`approved`='c')) OR ((`datet` BETWEEN '$date_exp' and '$datenow') 
											AND (`notapproved`='c')) OR ((approved='' AND `notapproved`='')))";
								$q_reEntry=sql_query($s_reEntry);
								$c_reEntry=sql_num_rows($q_reEntry);
								$dept[0]="Approve";
								if($c_reEntry > 0)
									$c_reEntry=1;
								else
									$c_reEntry=0;
								
								// if((($c_early==1) || ($c_late==1) || ($c_leave==1) || ($c_reEntry==1)) || (getMyCookies("keico_username")<>"everyone")){
								// if((($c_early==1) || ($c_late==1) || ($c_leave==1) || ($c_reEntry==1))){
							?>	
									<div class="column" id="column2" style="height:300px;">
										<div class="dragbox" id="item1" style=" width:470px;  ">
												<h2 style="color:#FFF; text-align:center;">
											Company Policy
											<div style="float:right; text-align:right; background:#0D5169; width:30px; height:25px; margin-top:-5px; margin-right:-5px;">
												
											</div>
										</h2>
										<div class="dragbox-content">
											<?php
												
												$s="select * from `tbsecusernamea` where `username`='$username'";
											
												$q=sql_query($s);
												$d=sql_fetch_array($q);
												$y=getMyCookies("keico_empid");
												
												$x="X";
												$now1=date("m/d/Y H:i");
												$phpTime = js2PhpTime($now1);
												$st = mktime(0, 0, 0, date("m", $phpTime), 1, date("Y", $phpTime));
												$et = mktime(0, 0, -1, date("m", $phpTime)+1, 1, date("Y", $phpTime));
												
												if(strtolower($username)=="admin"){
													$sql = "select `StartTime`, `Subject`, `empid` from `jqcalendar` where 
														   `starttime` between '". php2MySqlTime($st) ."' and '". php2MySqlTime($et)."' 
														   and ((`empid`='')) order by `StartTime` DESC";
												}else{
													$sql = "select `StartTime`, `Subject`, `empid` from `jqcalendar` where 
														   `starttime` between '". php2MySqlTime($st) ."' and '". php2MySqlTime($et)."' 
														   and ((`empid`='".(strtolower($username)=="everyone"? $keico_empid: $username).
														   "') ) order by `StartTime` DESC";
												}
												
												
												// echo $sql;
												$mys=sql_query($sql);
												$r=sql_fetch_array($mys);
												
												if ($r){
												?>
													<div style="text-align:left">
														<img src='images/iconTask.png' width="16px" height="18px"  align="absmiddle"/><br />
													</div>
													<?php
													$mys=sql_query($sql);					
													
													while($r=sql_fetch_array($mys)){
														$ex_starttime=explode(" ",$r['StartTime']);
														if($ex_starttime[0] >= $now){
															$tgl=date("l, j-F-Y",strtotime($r['StartTime']));
															echo " &nbsp; &bull; &nbsp; ".$tgl."	-->".$r["Subject"]."<br />";
														}															
													}
													echo "<br />";
												}else{
												?>
													<div style="text-align:left; height:270px; overflow:auto">
														<?php
														$S="SELECT * FROM `tbtcompimagepolicya`";
														$Q=sql_query($S);
														$D=sql_fetch_array($Q);
														
														for($x=1;$x<=$D['count'];$x++){
														?>
															<img src="<?php echo "image/companyPolicy/".$D['name'].sprintf("%02d",$x).".".$D['type_image'];?>" width="400"/>
														<?php
														}
														?>	
													</div>			
												<?php
												}
												?>            	
										</div>

										
										</div>
										<?php
										// if($messageannpolicy <>""){
										if($message <>""){
										
										
											 if((($c_early==1) || ($c_late==1) || ($c_leave==1) || ($c_reEntry==1)) || (getMyCookies("keico_username")<>"everyone")){
										?>
											<div class="dragbox" id="item2" style="width:470px">
											<h2 style="color:#FFF; text-align:center;">Alert</h2>
											<div class="dragbox-content"  style="text-align:left;">
												<div style=" min-height:100px; ">
													<ol style="margin-left: 20px; width: 100%; list-style-image:url('images/warning.gif');">
														<?php echo $message;?>             
													</ol>
												</div>
												<div style="clear:both;"></div>
											</div>	
										</div>

										
										<!--<div class="dragbox" id="item6" style="  width:470px; margin-top:-7px ">
											<h2 style='color:#fff; text-align:center'>Company Policy </h2>
											<div class='dragbox-content'>
												<div style="min-height:100px; height:100px; overflow:auto">
													<?php
														echo $messageannpolicy;
													?>
												</div>
											</div>
										</div>-->
										<?php
											}
										}
										?>
									</div>

									
							<?php
									//}
								}
							}
							?>
							
				</div>
				
				<div style="float:left; width:350px; height:100px; margin-left:5px;">
						<?php
								if(getMyCookies("keico_username")<>"guest"){
							?>
								<div class="column" id="column1" style="margin-left:0px; position:relative;">
									<div class="dragbox" id="item1" style="width:470px; height:310px; ">
										<h2 style="color:#FFF; text-align:center">Statistic</h2>
											<div class="dragbox-content" style="height:265px; ">
												<?php
													if(getMyCookies("keico_username")<>"everyone"){
												?>
												<span id="myChart1Container">Loading FusionCharts!</span>	
												<script type="text/javascript">
												$('#myChart1Container').insertFusionCharts({
													swfPath: "Charts/",
													id: "chart1",
													width: "390",
													height: "265",		
													type: "Pie3D",	
													data: "graphic/statisticdash.php",
													dataFormat: "URIData"
												});
												</script>
												<?php
												}else{
													?>
														<div style=" width:460px; height:100px;">
															<?php
																if($c_early==1){
															?>
																	<span id="myChart1Container" style="float:left;">Loading FusionCharts!</span>
															<?php
																}
																
																if($c_late==1){
															?>
																	<span id="myChart2Container" style="float:left;">Loading FusionCharts!</span>	
															<?php
																}
															?>
														</div>
														<div style="clear:both"></div>
														<div style=" width:460px; height:100px;">
															<?php
																if($c_leave==1){
															?>
																	<span id="myChart3Container" style="float:left;">Loading FusionCharts!</span>
															<?php
																}
																
																if($c_reEntry==1){
															?>
																	<span id="myChart4Container" style="float:left;">Loading FusionCharts!</span>	
															<?php
																}
															?>
														</div>
														<script type="text/javascript">
															$('#myChart1Container').insertFusionCharts({
																swfPath: "Charts/",
																id: "chart1",
																width: "230",
																height: "130",		
																type: "Pie3D",	
																data: "graphic/statisticdashearlyout.php",
																dataFormat: "URIData"
															});
														</script>
														<script type="text/javascript">
															$('#myChart2Container').insertFusionCharts({
																swfPath: "Charts/",
																id: "chart1",
																width: "230",
																height: "130",		
																type: "Pie3D",	
																data: "graphic/statisticdashlate.php",
																dataFormat: "URIData"
															});
														</script>
														<script type="text/javascript">
															$('#myChart3Container').insertFusionCharts({
																swfPath: "Charts/",
																id: "chart1",
																width: "230",
																height: "130",		
																type: "Pie3D",	
																data: "graphic/statisticdashleave.php",
																dataFormat: "URIData"
															});
														</script>
														<script type="text/javascript">
															$('#myChart4Container').insertFusionCharts({
																swfPath: "Charts/",
																id: "chart1",
																width: "230",
																height: "130",		
																type: "Pie3D",	
																data: "graphic/statisticdashreentry.php",
																dataFormat: "URIData"
															});
														</script>
													<?php
												}
													?>
											</div>	
									</div>
									<?php
									if($message<>""){
									?>
										<!--<div class="dragbox" id="item2" style="width:350px">
											<h2 style="color:#FFF; text-align:center;">Alert</h2>
											<div class="dragbox-content"  style="text-align:left;">
												<div style=" min-height:100px; ">
													<ol style="margin-left: 20px; width: 100%; list-style-image:url('images/warning.gif');">
														<?php echo $message;?>             
													</ol>
												</div>
												<div style="clear:both;"></div>
											</div>
										</div>-->
									<?php
									}
									
									if($messageann<>""){
									?>
										<div class='dragbox' id='item5' style="width:470px">
											<h2 style='color:#FFF; text-align:center'><?php echo $count_message?>&nbsp;Announcements</h2>
											<div class='dragbox-content'>
												<div style="min-height:100px; height:100px; overflow:auto">
													<?php echo $messageann;?>
												</div>
												<div style="clear:both;"></div>
											</div>
										</div>
									<?php
									}
									?>
								</div>	
								<?php
								}
								
								if(getMyCookies("keico_username")=="guest"){
								?>
								<div class="column" id="column1" style="margin-left:0px">
									
								<?php
									$query="select `publish_to`, `announcement`, `subject`, `username` from `tbtannouncementa` 
											where `datefr` <= '$now' and `datetl` >= '$now'  and `publish_to` like '%guest%' 
											order by `announcementno` desc";
									
									$q=sql_query($query);
									while($data=sql_fetch_array($q)){
										$message_guest.= "&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif'></div>";
										$message_guest.="&nbsp;&nbsp".$data['announcement']."<br/>";
										$message_guest.="<div style='text-align:left; padding-left:20px'><div style='float:left; width:20px'>*</div>";
										$message_guest.="<div style='float:left; width:270px'>".$data['subject']."</div>";
										$message_guest.="<span style='color:#00F'>(Posted By <u>".$data['username'].")</u></span>";
									}
									
									if($message_guest <>""){
								?>
                                    <div class='dragbox' id='item5' style="width:350px">
                                        <h2 style='color:#FFF'>Announcement</h2>
                                        <div class='dragbox-content'>
                                            <div>
                                                <?php echo $message_guest;?>
                                            </div>
                                            <div style="clear:both;"></div>
                                        </div>
                                    </div>
								</div>
								<?php
									}
								}
								?>
				</div>
				<div style="clear:both"></div>
			</div>
			
		</div>
		
	</body>
</html>
<?php 
	function sendEmail2(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$fromhost='emipersero.hrms';	
		
		$mail = new PHPMailer();
					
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

		if(!$mail->Send()) {
		   // echo 'Message could not be sent :'.$to.'<br>';
		   // echo 'Mailer Error: ' . $mail->ErrorInfo;
		   // exit;
		}
		// echo 'Message has been sent to :'.$to.'<br>';
	}
	ob_end_flush();
?>