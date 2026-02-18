<?php
	function cek_history($tablenew,$parameter,$content,$date1,$date2){		
		global $tblhist; global $fieldhist;
		
		$tblhist=0;
		$str="SELECT * FROM ".$tablenew." WHERE ".$parameter."='$content' and (`updated` between '$date1' and '$date2')
		order by `updated` desc";
		
		$strcek=sql_query($str);
		$cekhist=sql_fetch_array($strcek);
		if($cekhist){
			$tblhist=1;		
			$strcek=sql_query($str);
			$fieldhist=sql_fetch_array($strcek);
		}
	}
	
	function cek_history2($tablenew,$parameter,$content,$date1,$date2){		
		global $tblhist2; global $fieldhist2;
		
		$tblhist=0;
		$str="SELECT * FROM ".$tablenew." WHERE ".$parameter."='$content' and (`updated` between '$date1' and '$date2')
		order by updated desc limit 1";		
		
		//echo $str;
		$strcek=sql_query($str);
		$cekhist=sql_fetch_array($strcek);
		if($cekhist){
			$tblhist2=1;		
			$strcek=sql_query($str);
			$fieldhist2=sql_fetch_array($strcek);
		}
	}

	function GetLock_Payroll($datepicker,$datepicker2,$process,$company){
		global $field_lock_pay;
		
		$field_lock_pay=0;
		if (!empty($company)){
			$getlock="SELECT * FROM `hr_pay`.`tbpaylockprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2' and 
			`process`='$process' and `companyid`='$company'";
		}else{
			$getlock="SELECT * FROM `hr_pay`.`tbpaylockprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2' and 
			`process`='$process'";
		}
			
		$mys=sql_query($getlock);
		$field_lock_pay=sql_num_rows($mys);
	}
	
	function GetLock_Payroll_Form($tablename,$field1,$text1,$field2,$text2,$parameter){
		if (strtolower($parameter)=="list"){			
			$str="select * from ".$tablename." where ".$field1."='".$text1."'";
			if ($field2<>'' && $text2<>'')$str.=" and ".$field2."='".$text2."'";
			$dt=sql_query($str);
			$rdData=sql_fetch_array($dt);
			$tgl=$rdData['datet'];
		}
	
		$str="select * from `hr_emp`.`tbempinfa` where empid='".($rdData['empid']==""?$field1:$rdData['empid'])."'";//baca status karyawan		
		$dt=sql_query($str);
		$rdData=sql_fetch_array($dt);
		$category=$rdData['empcatid'];
		//baca lock payroll
		$str="SELECT * FROM `hr_pay`.`tbpaylockprocessa` WHERE '".($tgl==""?$text1:$tgl)."' BETWEEN datefr AND datetl 
		and category='$category'";
		$dt=sql_query($str);
		$rdData=sql_fetch_array($dt);
		
		GetLock_Payroll($rdData['datefr'],$rdData['datetl'],'1',$company);//baca lock payroll
	}
	
	function checking_history($empid){
		global $now;
		
		$query="SELECT COUNT(*) as `ttl` FROM `hr_hist`.`tbempinfa` WHERE `empid`='{$empid}' AND `updated`='".date("Y-m-d")."'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		if($row["ttl"] == 0):
			$query="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='{$empid}'";
			$mysql=sql_query($query);
			$row=sql_fetch_array($mysql);
			if($row):
				$sqlquery="INSERT INTO `hr_hist`.`tbempinfa` (`empid`, `firstname`, `midname`, `lastname`, `cardid`, `userid`, 
						`passid`, `companyid`, `divisionid`, `subdivid`, `deptid`, `subdeptid`, `positionid`, `titleid`, `jobdesc`, 
						`hiredate`,  `empstsid`, `taxid`, `taxmethodid`, `shiftid`, `groupid`, `insurance`, `intphone`, `extphone`, 
						`intfax`, `bankid`, `accnumber`, `dayvacright`, `insurance2`, `insurance3`, `insuranceid`, `insurance2id`, 
						`insurance3id`, `bank2id`, `accnumber2`, `bank3id`, `accnumber3`, `updated`, `username`, `accname`, `salrypertrans`, 
						`accname2`, `salrypertrans2`, `accname3`, `salrypertrans3`, `supervisor`, `imagedir`, `salary`, `resign_aktif`, 
						`empcatid`, `dayhospright`, `daymedicalright`, `annualleave`, `leavecredits`, `maxcredits`, `ovrautoid`, `jamsostek`, 
						`registerdate`, `email`, `code`, `bolattendance`, `registerdatejamsostek`, `grpreport`, `paymedicalid`, `otid`, 
						`lunchid`, `transid`, `shift_allw`, `training_allw`, `payhostpitalid`, `typepayment`, `attendance_allw`, `paygrpid`, 
						`point_hire`, `glassesid`, `cutoffgrp`) VALUES ('$row[empid]', '$row[firstname]', '$row[midname]', '$row[lastname]', 
						'$row[cardid]', 'userid]', 'passid]', 'companyid]', 'divisionid]', 'subdivid]', '$row[deptid]', '$row[subdeptid]', 
						'$row[positionid]', '$row[titleid]', '$row[jobdesc]', '$row[hiredate]', '$row[empstsid]', '$row[taxid]', 
						'$row[taxmethodid]', '$row[shiftid]', '$row[groupid]', '$row[insurance]', '$row[intphone]', '$row[extphone]', 
						'$row[intfax]', '$row[bankid]', '$row[accnumber]', '$row[dayvacright]', '$row[insurance2]', '$row[insurance3]', 
						'$row[insuranceid]', '$row[insurance2id]', '$row[insurance3id]', '$row[bank2id]', '$row[accnumber2]', 
						'$row[bank3id]', '$row[accnumber3]', '$now', '$row[username]', '$row[accname]', '$row[salrypertrans]', 
						'$row[accname2]', '$row[salrypertrans2]', '$row[accname3]', '$row[salrypertrans3]', '$row[supervisor]', 
						'$row[imagedir]', '$row[salary]', '$row[resign_aktif]', '$row[empcatid]', '$row[dayhospright]', 
						'$row[daymedicalright]', '$row[annualleave]', '$row[leavecredits]', '$row[maxcredits]', '$row[ovrautoid]', 
						'$row[jamsostek]', '$row[registerdate]', '$row[email]', '$row[code]', '$row[bolattendance]', 
						'$row[registerdatejamsostek]', '$row[grpreport]', '$row[paymedicalid]', '$row[otid]', '$row[lunchid]', 
						'$row[transid]', '$row[shift_allw]', '$row[training_allw]', '$row[payhostpitalid]', '$row[typepayment]', 
						'$row[attendance_allw]', '$row[paygrpid]','$row[point_hire]', '$row[glassesid]', '$row[cutoffgrp]')";
				
				sql_query($sqlquery);
			endif;	
		endif;
	}
?>