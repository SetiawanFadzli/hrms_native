<?php
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(convert(totalworking, time)))) as ttlwork from ";
	$squery.="`hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and `username`='$keico_username'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlwork=$row['ttlwork'];
	$ttlworks=explode(":", $row['ttlwork']);
	if(empty($ttlwork)){$ttlwork="00:00";}
	$vwork1=($ttlworks[1] + 0) * 60;
	$vwork2=($ttlworks[0] + 0) * 3600;
	$vwork=$vwork1 + $vwork2;
	$ttlworks[0]=(empty($ttlworks[0]))?"00":$ttlworks[0];
	$ttlworks[1]=(empty($ttlworks[1]))?"00":$ttlworks[1];
	$ttlwork=$ttlworks[0].":".$ttlworks[1];
	
	// Menjumlahkan total normal bekerja
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(normalhour, time)))) as ttlnrml from ";
	$squery.="`hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and `username`='$keico_username'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlnrml=$row['ttlnrml'];
	$ttlnrmls=explode(":", $row['ttlnrml']);
	if(empty($ttlnrml)){$ttlnrml="00:00";}
	$vnrml1=($ttlnrmls[1] + 0) * 60;
	$vnrml2=($ttlnrmls[0] + 0) * 3600;
	$vnrml=$vnrml1 + $vnrml2;
	$ttlnrmls[0]=(empty($ttlnrmls[0]))?"00":$ttlnrmls[0];
	$ttlnrmls[1]=(empty($ttlnrmls[1]))?"00":$ttlnrmls[1];
	$ttlnrml=$ttlnrmls[0].":".$ttlnrmls[1];
	
	// Menjumlahkan total terlambat (Time)
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(late, time)))) as ttllate from `hr_rpt`.`rpt_dailytsa` ";
	$squery.="where `empid`='$empid' and `username`='$keico_username'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttllate=$row['ttllate'];
	$ttllates=explode(":", $row['ttllate']);
	if(empty($ttllate)){$ttllate="00:00";}
	$vlate1=($ttllates[1] + 0) * 60;
	$vlate2=($ttllates[0] + 0) * 3600;
	$vlate=$vlate1 + $vlate2;
	$ttllates[0]=(empty($ttllates[0]))?"00":$ttllates[0];
	$ttllates[1]=(empty($ttllates[1]))?"00":$ttllates[1];
	$ttllate=$ttllates[0].":".$ttllates[1];
	
	// Menjumlahkan total overtime
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(overtime, time)))) as ttlot from `hr_rpt`.`rpt_dailytsa` ";
	$squery.="where `empid`='$empid' and `username`='$keico_username'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlot=$row['ttlot'];
	$ttlots=explode(":", $row['ttlot']);
	if(empty($ttlot)){$ttlot="00:00";}
	$vot1=($ttlots[1] + 0) * 60;
	$vot2=($ttlots[0] + 0) * 3600;
	$vot=$vot1 + $vot2;
	$ttlots[0]=(empty($ttlots[0]))?"00":$ttlots[0];
	$ttlots[1]=(empty($ttlots[1]))?"00":$ttlots[1];
	$ttlot=$ttlots[0].":".$ttlots[1];
	
	// Menjumlahkan total spl
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(spl_ot, time)))) as ttlspl from `hr_rpt`.`rpt_dailytsa` ";
	$squery.="where `empid`='$empid' and `username`='$keico_username'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlspl=$row['ttlspl'];
	$ttlspls=explode(":", $row['ttlspl']);
	if(empty($ttlspl)){$ttlspl="00:00";}
	$vspl1=($ttlspls[1] + 0) * 60;
	$vspl2=($ttlspls[0] + 0) * 3600;
	$vspl=$vspl1 + $vspl2;
	$ttlspls[0]=(empty($ttlspls[0]))?"00":$ttlspls[0];
	$ttlspls[1]=(empty($ttlspls[1]))?"00":$ttlspls[1];
	$ttlspl=$ttlspls[0].":".$ttlspls[1];
	
	// Menjumlahkan total masuk
	$squery="select count(*) as ttlabsent from `hr_rpt`.`rpt_dailytsa` where ";
	$squery.="`empid`='$empid' and `username`='$keico_username' and ((`timein`<>";
	$squery.="'-----' and `timeout`<>'-----') and (`timein`<>'' and `timeout`<>''))";
	
	//echo $squery."<br>";
	
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlabsent=$row['ttlabsent'];
	//echo "$empid--->$dept-->$ttlabsent<br>";
	
	// Menjumlahkan total masuk pada hari libur
	$squery="select count(*) as ttlabshol from `hr_rpt`.`rpt_dailytsa` where ";
	$squery.="`empid`='$empid' and `username`='$keico_username' and ((`day`='1' ";
	$squery.="or `day`='2') and (`timein`<>'' and `timeout`<>''))";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlabshol=$row['ttlabshol'];	
	
	//echo "$empid--->$dept-->$ttlabshol<br>";
	// Menjumlahkan total libur kerja
	$squery="select count(*) as ttllibur from `hr_rpt`.`rpt_dailytsa` where ";
	$squery.="`empid`='$empid' and `username`='$keico_username' and `day`='1'";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttllibur=$row['ttllibur'];
	
	// Menjumlahkan total libur holiday
	$squery="select count(*) as ttlholiday from `hr_rpt`.`rpt_dailytsa` where ";
	$squery.="`empid`='$empid' and `username`='$keico_username' and `day`='2' ";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlholiday=$row['ttlholiday'];
	
	// Menjumlahkan total tidak masuk
	$squery="select count(*) as ttlalpha from `hr_rpt`.`rpt_dailytsa` where ";
	$squery.="`empid`='$empid' and `username`='$keico_username' and `descr`='Record Not Found'";
	//$squery.="`hr_rpt`.`rpt_dailytsa`.`timein`='' and `hr_rpt`.`rpt_dailytsa`.`timeout`='' and 
	//`hr_rpt`.`rpt_dailytsa`.`day`='0' or `hr_rpt`.`rpt_dailytsa`.`leaveid`<>''";

	/*$squery="select count(*) as ttlalpha from `hr_rpt`.`rpt_dailytsa` where 
	`hr_rpt`.`rpt_dailytsa`.`empid`='$empid' and ";
	$squery.="`hr_rpt`.`rpt_dailytsa`.`username`='$keico_username' and 
	((`hr_rpt`.`rpt_dailytsa`.`descr`='Record Not Found' or `hr_rpt`.`rpt_dailytsa`.`leaveid`<>''))"; */
	 //or (`hr_rpt`.`rpt_dailytsa`.`descr`='OFF')) "; 
	//`hr_rpt`.`rpt_dailytsa`.`day`='0'";
	
	//echo "$squery<br>";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlalpha=$row['ttlalpha'];
	//echo "$empid--->$dept-->$ttlalpha<br>";
	// Menjumlahkan total data tidak lengkap
	$squery="select count(*) as ttlnotvalid from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' ";
	$squery.="and `username`='$keico_username' and ((`timein`<>'-----' and `timeout`='-----') or ";
	$squery.="(`timein`='-----' and `timeout`<>'-----') or (`timein`=`timeout` ))";	
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlnotvalid=$row['ttlnotvalid'];
	
	// Menjumlahkan total terlambat (Int)
	$squery="select count(*) as ttlintlate from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and ";
	$squery.="`username`='$keico_username' and `timein`<>'' and `timeout`<>'' and (`late`<>'' and ";
	$squery.="`late`<>'00:00')";
	$execute=sql_query($squery);
	$row=sql_fetch_array($execute);
	$ttlintlate=$row['ttlintlate'];
	
	// Menghitung Jumlah Leave Permit
	$ncount=0;
	$qquery="select * from `hr_atts`.`tbtleavea` order by `hr_atts`.`tbtleavea`.`leaveid` asc";
	$qmysql=sql_query($qquery);
	$ttlleave=array();
	while($qr=sql_fetch_array($qmysql)){
		$ncount++;
		$squery="select count(*) as ttl from `hr_rpt`.`rpt_dailytsa` where `leaveid`='".$qr['leaveid'].", ";
		$squery.=$qr['leavename']."' and `empid`='$empid' and `username`='$keico_username'";		
		$smysql=sql_query($squery);
		$sr=sql_fetch_array($smysql);
		$ttlleave[$ncount]=$sr['ttl'];
	}
	$numleave=$ncount;
	
	$squery="insert into `hr_rpt`.`rep_sum_daily` (username, empid, name, companyid, titleid, deptid, vt_normal, ";
	$squery.="tot_normal, vt_jam_kerja, tot_jam_kerja, vt_terlambat, tot_terlambat, vt_overtime, real_overtime, ";
	$squery.="vt_srtlbr,tot_srtlbr, masuk, masuklibur, tdk_masuk, lbr_kerja, hari_libur, tdk_lengkap, late, ";
	for ($i=1;$i<=62;$i++){
		$squery.="day_".$i.", ";
	}
	
	for($i=1;$i<=$numleave;$i++){
		$squery.="leave".$i.", ";
	}
	
	$squery=substr($squery,0,strlen($squery)-2);
	$squery.=") Values ('$keico_username', '$empid', '$name', '$companyid', '$title', '$dept', $vnrml, ";
	$squery.="'$ttlnrml', $vwork, '$ttlwork', $vlate, '$ttllate', $vot, '$ttlot', $vspl, '$ttlspl', ";
	$squery.="'$ttlabsent', '$ttlabshol', '$ttlalpha','$ttllibur', '$ttlholiday', $ttlnotvalid, $ttlintlate, ";
	
	$n=0;
	$squery2="select * from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and ";
	$squery2.="`username`='$keico_username' order by `datem` ASC";
	$execute=sql_query($squery2);
	while($row=sql_fetch_array($execute)){
		if ($datembfr!=$row['datem']){
			$n++;
			if (empty($row['timein']) or $row['timein']=="-----"){
				if($row['day']=="2"){
					$timein="|||";
				}else if($row['day']=="1"){
					$timein=":::";
				}else if($row['day']=="0"){
					if (!empty($row['leaveid'])){
						$leaves=explode(',',$row['leaveid']);
						$timein=$leaves[0];
					}else{
						$timein="A";
					}
				}
			}else{
				$timein=$row['timein'];
			}
			$squery.="'$timein', ";
		
			if (empty($row['timeout']) or $row['timeout']=="-----"){
				if($row['day']=="2"){
					$timeout="|||";
				}else if($row['day']=="1"){
					$timeout=":::";
				}else if($row['day']=="0"){
					if (!empty($row['leaveid'])){
						$leaves=explode(',',$row['leaveid']);
						$timeout=$leaves[0];
					}else{
						$timeout="A";
					}
				}
			}else{
				$timeout=$row['timeout'];
			}
			$squery.="'$timeout', ";
		}
		
		$datembfr=$row['datem'];		
		if ($empidbfr!=$row['empid']){$datembfr='';}
		$empidbfr=$row['empid'];
	}
	
	if ($n<31){
		for ($i=($n+1);$i<=31;$i++){
			$squery.="'-----', '-----', ";
		}
	}
	
	for($i=1;$i<=$numleave;$i++){
		$squery.=intval($ttlleave[$i]).", ";
	}
	
	$squery=substr($squery,0,strlen($squery)-2);
	$squery.=")";
	sql_query($squery);	
?>