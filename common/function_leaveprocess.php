<?php
function leaveprocess($data){
	global $strsql;
	global $datelastyear;
	$strleaveprocess="01-jan";//perhitungan cuti setiap 1 januari setiap tahunnya
	$strdayprocess=substr($strleaveprocess,0,strlen($strleaveprocess)-strlen(strstr($strleaveprocess,"-")));
    $strdayprocess =sprintf("%02d", $strdayprocess);
    $strmonthprocess = substr($strleaveprocess,3,3);
    $datelastyear =date('Y-m-d');
	$datbefyear= date("Y-m-d",mktime(0, 0, 0, date("m")-1 , date("d"), date("Y")));
	
    //Perhitungan lahir cuti tahunan / annual leave birth calculation	
    /*If (((int)$strdayprocess <=(int)sprintf("%02d", date('d'))) and (strtolower($strmonthprocess)==strtolower(date('M')))) {
		$strsql="select datediff('$datelastyear', hiredate) as selisih,empid,hiredate,leavecredits,leaveupdate,maxcredits
		from `hr_emp`.`tbempinfa`";		
		calculationleave();
	}*///endif
	
	//perhitungan dapat cuti setiap bulan
	If ((int)$strdayprocess ==(int)sprintf("%02d", date('d'))) {		
		$strsql="select datediff('$datelastyear', `hiredate`) as `selisih`, `empid`, `hiredate`, 
				`leavecredits`, `leaveupdate`, `maxcredits`	from `hr_emp`.`tbempinfa`";
		$strsql2="select datediff(DD, [hiredate], '$datelastyear') as [selisih], [empid], [hiredate], 
				[leavecredits], [leaveupdate], [maxcredits]	from [hr_emp].[dbo].[tbempinfa]";
				
		calculationleave();
	}
	
}//end function

function calculationleave(){
	global $strsql;
	global $strsql2;
	global $datelastyear;
	
	
	$mysql=sql_query($strsql, $strsql2);		
	while($r=sql_fetch_array($mysql)){	
		  $leavecredit=0;
		  $leaveadd=0;		 
          If (!empty($r["hiredate"])){		
			  if (($r["selisih"]/365) >= 1){		//kalau sudah dapat setahun baru dapat hak cuti			  		
				  if ($r["leaveupdate"]<=$datelastyear){	//update untuk yang bulanan juga ya				
					$empid=$r["empid"];
					
					$leavecredit = $r['leavecredits'];					
					$leaveupdate=$r['leaveupdate']==''?"2003-01-01":$r['leaveupdate'];
					$jd2 = date("Y")."-".date("m")."-".date("d");				
					$monthdiff=floor(dateDiff("-",$leaveupdate,$jd2)/30);
					
					//set default
					$annualeave = $r["annualeave"]==''?"12":$r["annualeave"];
					$maxcredits=$r["maxcredits"]==''?"24":$r["maxcredits"];
					
					If ($monthdiff >= 12) {
						$leaveadd = $annualeave;
						$leavecredit = $leavecredit + $leaveadd;
					}else{				  
						$leavecredit = $leavecredit + $monthdiff;}
					
					If ($leavecredit > $maxcredits) {
						$leavecredit = $maxcredits;}
		
					
					If ($leavecredit != $r["leavecredits"]) {
						//edit
						$strsql="update `hr_emp`.`tbempinfa` set `leavecredits`='$leavecredit',	`leaveupdate`=now(), 
								`annualleave`='$annualeave', `maxcredits`='$maxcredits' where `empid`='$empid'";
						$strsql2="update [hr_emp].[dbo].[tbempinfa] set [leavecredits]='$leavecredit', [leaveupdate]=now(), 
								[annualleave]='$annualeave', [maxcredits]='$maxcredits' where [empid]='$empid'";	
						$hasil=sql_query($strsql, $strsql2);   
					}else{
						$strsql="update `hr_emp`.`tbempinfa` set `hr_emp`.`tbempinfa`.`leaveupdate`=now() where 
								`hr_emp`.`tbempinfa`.`empid`='$empid'";	
						$strsql="update [hr_emp].[dbo].[tbempinfa] set [leaveupdate]='".date("Y-m-d")."' where [empid]='$empid'";	
						$hasil=sql_query($strsql);   
					}//endif		 
				  }//endif
			  }//endif
		   }//endif
	}//end while
}
function dateDiff($dformat,  $beginDate,$endDate){
	$date_parts1=explode($dformat, $beginDate);
	$date_parts2=explode($dformat, $endDate);
	$start_date =gregoriantojd($date_parts1[1],$date_parts1[2], $date_parts1[0]);
	$end_date=gregoriantojd($date_parts2[1],$date_parts2[2], $date_parts2[0]);
	return $end_date - $start_date; 
}
?>