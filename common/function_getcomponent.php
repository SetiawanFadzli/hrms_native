<?php
	/* ===============================================================
	NOTE BY RAHIM PULUNGAN
	Jika ingin menampilkan pesan error lakukan hal dibawah ini
	pakai variable GLOBALS $msg dengan diset error yang ingin ditampilkan
	contoh:
	$GLOBALS["msg"].="Error pada baris 10";
	=============================================================== */
	
	function adjustment(){
		
	}
		
	function Akumulasi_Pendapatan(){
		global $r;global $datefr;global $h; global $calc_periode; global $from_years; global $brutopph;
		global $pph21monthly; global $inctxth; global $bjabatan; global $taxarea; 
		
		global $h;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $desc;
		global $amount;global $binctx;global $binctxth;global $bincth;global $bdectx;global $bdecun;
		global $pkp;global $ptkp;global $ptkpwp;global $tanakistri;global $dependent;global $bjabatan;
		global $jstk;global $bruto;global $ypph;global $mpph;global $r;global $r2;global $r3;global $bln;
		global $to_month;global $to_years;global $month_now;global $pph21monthly;global $pphdesc;
		global $joindate;global $resigndate;global $datepicker2;global $datepicker;global $monthminus;
		global $salary;global $bjabatan;global $ptkptunjangan;global $Tpph21monthly; global $intTX; 
		global $taxarea; global $flagthr; global $brutonml; global $pkpnormal; global $tblhist; global $fieldhist;
		global $bjabpph21; global $brutopph; global $jminus; global $ynpph;
		global $hiredate; global $resigndate; global $calc_periode;
		
		$month_now=$to_month+0;
		$binctxth=0; $binctx=0; $bincth=0; $mpph=0; $bdectx=0; $bbjabatan=0; $bTpph21monthly=0;				
		$ptkpwp=0; $tsa=0; $bjabatan=0; $jstk=0;  $ptkp=0; $pkp=0; $ypph=0; $bruto=0; $brutonml=0;
		$janak=0;$jistri=0;$dependent=0; $ptkptunjangan=0; $pkpnormal=0;$ynpph=0;// $jminus=0;
		
		
		$taxarea=($tblhist==1?$fieldhist['astekcalc']:$r['astekcalc']);
		if (strlen(($tblhist==1?$fieldhist['']:$r['']))==4){
			$janak=strtolower(substr(($tblhist==1?$fieldhist['']:$r['']),3,1))+0;
		}elseif(strlen(($tblhist==1?$fieldhist['']:$r['']))>4){
			$janak=strtolower(substr(($tblhist==1?$fieldhist['']:$r['']),4,1))+0;
		}
		$jistri=strtolower(substr(($tblhist==1?$fieldhist['']:$r['']),2,1));//dilihat 
		$jistri = ($jistri=="s" || $jistri=="t")?0:1;
		$dependent=(int)$janak;
		

		$scalemonth=1;
		
		$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".$taxarea."' limit 1";
		$query2="select top 1 * from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".$taxarea."'";
		
		$mysql=sql_query($query, $query2);	
		$r3=sql_fetch_array($mysql);
		$maxa=intval($r3['maxnumdep']); // Maksimal jumlah tanggungan
		
		if($dependent > $maxa) $tdependent=$maxa; else $tdependent=$dependent;			
			
		$ptkpwp=$r3['yptkp']; // Menghitung PTKP WP Sendiri
		$tanak=$r3['ymaxamodep'] * $tdependent; // Menghitung Tunjangan anak
		$tistri=$r3['ymaxamodep'] * $jistri; // Menghitung Tunjangan istri

		$ptkptunjangan=encrypt($tanak + $tistri);		
		

		if ($intTX<=1){	
			$bjabatan=round($inctxth * (($r3['posalwperc']=="0"?(strtolower($bjabpph21)=="1,yes"?5:0):$r3['posalwperc'])/100)); 
		}else{	//digunakan untuk menghitung method gross up	
			$bjabatan=round(($inctxth + floatval($Tpph21monthly)) * (($r3['posalwperc']=="0"?(strtolower($bjabpph21)=="1,yes"?5:
			0):$r3['posalwperc'])/100)); // Menghitung biaya jabatan Edit Toto		
		}	
		
		
		
		$binctx=round($inctx * ($r3['posalwperc']/100)); //untuk hitung THR
	
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
		if ($bjabatan>floatval($r3['yposalwamo'])){$bjabatan=floatval($r3['yposalwamo']);} 
		if ($binctx>floatval($r3['yposalwamo'])){$binctx=floatval($r3['yposalwamo']);} 
		
		//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
		$year_hire=substr($hiredate,0,4);//2012
		$year_process=substr($datepicker,0,4);//2012
		$month_hire=substr($hiredate,5,2);//05		
		
		if ($year_hire == $year_process){
			$D_Hire=13 - intval($month_hire);
		}else if ($year_process > $year_hire){
			$D_Hire=12;
		}		
		
		$year_resign=substr($resigndate,0,4);//2012
		$year_process=substr($datepicker,0,4);//2012
		$month_resign=substr($resigndate,5,2);//05		
		
		if ($year_resign == $year_process){
			$D_Resign=12 - intval($month_resign);
		}else if ($year_process != $year_resign){
			$D_Resign=0;
		}
				
		$calc_periode=$D_Hire-$D_Resign;

		if (substr(($tblhist==1?$fieldhist['taxmethodid']:$r['taxmethodid']),0,1)==1 || substr(($tblhist==1?$fieldhist[
		'taxmethodid']:$r['taxmethodid']),0,1)==3){ // Penghitungan Gross dan Nett			
			$bruto=(((($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan))) / ($scalemonth)) * $calc_periode)
			 + ($inctx - $binctx);
			$brutonml=(((($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan))) / ($scalemonth)) * 
			$calc_periode);
			
			$brutopph=(($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan)));
		}else if (substr(($tblhist==1?$fieldhist['taxmethodid']:$r['taxmethodid']),0,1)==2){ // Penghitungan Gross Up
			$bruto=((((($inctxth + floatval($Tpph21monthly)) - ($bjabatan + $dectx)) + (($binctxth + $bTpph21monthly) - ($bdectx 
			+ $bbjabatan))) / ($scalemonth)) * $calc_periode) + ($inctx + $binctx);
			
			$brutopph=((($inctxth + floatval($Tpph21monthly)) - ($bjabatan + $dectx)) + (($binctxth + $bTpph21monthly) - ($bdectx
			 + $bbjabatan)));
		}
		
		//cek bruto yang sebelumnya	
		$periode2=date("Y-m-d", mktime(0, 0, 0, $intb, $end2_daily, $from_years));				
		$str="SELECT * FROM `hr_pay`.`tbpayprocessa` where `empid`='".$r["empid"]."' and substring(datetl,1,4)='$from_years' and 
		substring(datefr,5,2) < substring('$datepicker',5,2) order by datetl";	
		$str="SELECT * FROM [hr_pay].[dbo].[tbpayprocessa] where [empid]='".$r["empid"]."' and substring(CAST([datetl] AS 
		CHAR(20)),1,4)='$from_years' and substring(CAST([datefr] AS CHAR(20)),5,2) < substring('$datepicker',5,2) order by 
		[datetl]";
	   
		$mys=sql_query($str, $str2);
		while ($ff=sql_fetch_array($mys)){
			//echo "nilai bruto ".$ff['datetl']."-".decrypt($ff['bruto'])."<br>";
			$summary+=round(decrypt($ff['bruto']));
			$pajak+=round(decrypt($ff['pph21monthly']));			
		}//end while
	    //**************************************************************************************************
		
		$ptkp=round($ptkpwp + $tanak + $tistri);// + $bjabatan); // Menghitung PTKP	
		$pkp=round($summary + $bruto - $ptkp); // Menghitung PKP		
		
		for($t=1;$t<=5;$t++){
			if ($pkp<=0){
				break;
			}else if ($r3['rate'.$t.'limit'] >= $pkp){
				$ypph=round(($pkp * ($r3['percrate'.$t] / 100))) + $ypph;
			}else{
				$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;
			}
			$pkp=$pkp - $r3['rate'.$t.'limit'];	
		}
			
		$pph21monthly=($ypph - $pajak) / 12;
	}
	
	function allwPresent(){
		
	}
	
	function attendance(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $countWork;global $hiredate;global $username;global $statement;global $Yes_attendance;/* ambil dari set array 
		Leave()*/global $Arrleave;global $ArrleaveData;global $leave_desc;global $leave_max;global $leave_reduce;global 
		$leave_present;/* global monthlytsa()*/global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; 
		global $monthlytsa_in;global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;global $SPK_Date;
		
		$desc[$h]=$r2['desc'.$i];
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else { 
			$statement[$h]=$r2['stmnt'.$i];
			$amount[$h]=0;
			$Yes_attendance=0;
			
			$Group_Attend=$r['attendance_allw'];
			$Group_pay=$r['paygrpid'];
			if($r['resign_aktif']=='c'){$resigndate=date("Y-m-d",mktime(0,0,0,12,31,substr($datepicker,0,4)+1));}else {$resigndate=$r
			['resigndate'];}
			
			//echo "masuk bro ".$r['resigndate']." ".$Group_Attend."</br>";
			
			$whr="where `empid`='$r[empid]' and (`datet` between '$datepicker' and '$datepicker2') order by `datet` asc";
			$whr2="where [empid]='$r[empid]' and ([datet] between '$datepicker' and '$datepicker2') order by [datet] asc";
			
			SPK($whr, $whr2);
			
			if(strtolower($r['bolattendance']) =='2,no'){
				$myquery="select * from `hr_pay`.`tbpayattendance` where `datefr` <='$datepicker' and `datetl` >='$datepicker2' order
				 by `datefr` asc limit 1";
				$myquery2="select TOP 1 * from [hr_pay].[dbo].[tbpayattendance] where [datefr] <='$datepicker' and [datetl] >
				='$datepicker2' and [positionid]='$r[positionid]' order by [datefr] asc";
				$mysql3=sql_query($myquery, $myquery2);
				$r3=sql_fetch_array($mysql3);
				if ($r3){ 
					if($datepicker >= $r3['datefr'] && $datepicker2 <= $r3['datetl']){
						$where="where `datem` between '$datepicker' and '$datepicker2' and `empid`='".$r['empid']."' 
						 AND `username`='$username'";
						$where2="where [datem] between '$datepicker' and '$datepicker2' and [empid]='".$r['empid']."' 
						 AND [username]='$username'";
						monthlytsa($where, $where2);
						if(!empty($monthlytsa_date)){
							for($j=1;$j<=count($monthlytsa_date);$j++){
								if($monthlytsa_date[$j] <= $resigndate){
									
									if(($monthlytsa_in[$j]!="" ||  $monthlytsa_out[$j]!="") and $monthlytsa_leave[$j]=="" 
									and strtolower($monthlytsa_workday[$j])!="0"){
										if(!empty($SPK_Date)){
											$CEK=array_search($monthlytsa_date[$j],$SPK_Date);
											if($CEK){
												$Yes_attendance++;
											}
										}
									}
								}
								
							}
						}
					  
						if($Yes_attendance >=0){
							if($r3['based']=='c'){
								$bsdamount=floatval(decrypt($r3['basedamount'])) * $Yes_attendance;
							}else if($r3['fixmonth']=='c'){
								$fixamount=floatval(decrypt($r3['fixamount']));
							}
						}
						
						$amount[$h]=$bsdamount + $fixamount;
						$summary=$amount[$h];						
						// Akhir pemrosessan
					}
				}
			//getTxnThnD($summary);
			}
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function attendanceAllw(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc;
		global $attnAllw;
		
		$desc[$h]=$r2['desc'.$i];
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {
			
		}
		
		$attnAllw=$amount[$h];
		
		getTxnThnD($amount[$h]);
	}
	
	function attendanceDeduction(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
		global $attnAllw; global $mealAllw; global $transAllw; global $notwork;
		
		$desc[$h]=$r2['desc'.$i];
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {
			$acumTMA=$attnAllw + $mealAllw + $transAllw; 
			$TMAperDay=round($acumTMA / $countWork);
			$amount[$h]=$TMAperDay * $notwork;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function bonus(){
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $r3;global $ranges;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $process;global $start1_daily;global $from_month;global $from_years; global $tblhist; global $fieldhist;
		
		$desc[$h]=$r2['desc'.$i];		
		$amount[$h]=0;		
		$query="select * from `hr_pay`.`tbpaybonusa` where `thrgrp`='".$r['paybonusid']."' and `datepay` between ";
		$query.="'$datepicker' and '$datepicker2'";
		$query2="select * from [hr_pay].[dbo].[tbpaybonusa] where [thrgrp]='".$r['paybonusid']."' and [datepay] between ";
		$query2.="'$datepicker' and '$datepicker2'";
		$mysql4=sql_query($query, $query2);
		while($r4=sql_fetch_array($mysql4)){
			$query="select * from `hr_pay`.`tbpaymultibonusa` where `thrgrp`='".$r['paybonusid']."' and `datepay`='".$r4['datepay
					']."'";
			$query2="select * from [hr_pay].[dbo].[tbpaymultibonusa] where [thrgrp]='".$r['paybonusid']."' and [datepay]='".$r4[
					'datepay']."'";
			$mysql3=sql_query($query, $query2);
			$r3=sql_fetch_array($mysql3);
			if ($r3){
				if ($r3['fixthr']=="c"){
					$amount[$h]=$r3['fixamount'];
				}else{
					$dumpsalary=array();
					
					$date1=$r['hiredate'];
					$date2=date("Y-m-d");	
					$diff = abs(strtotime($date2) - strtotime($date1));
					
					$years = floor($diff / (365*60*60*24));
					$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
					
					for($bn=1; $bn <= 15; $bn++){
						if($r3['enddate'.$bn] == "") break;
						
						if(($years < floatval($r3['enddate'.$bn])) || ($r3['enddate'.$bn] == "~")){
							$dumpsalary=@explode("x", strtolower($r3['multiply'.$bn]));
							if(strtolower(substr($dumpsalary[0], 0, 1)) == "p"){
								if($years >= 1){
									$bonus=round(($salary / 12) * floatval($dumpsalary[0]));
								}else{
									if($months >= 3){
										$bonus=round(($salary / 12) * floatval($dumpsalary[0]));	
									}else{
										$bonus=0;
									}
								}
							}
							
							break;
						}else{
							$bonus=round(($salary) * floatval($dumpsalary[0]));	
						}	
					}
					
					$amount[$h]=$bonus;
				}
			}
			
			break;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function BPJS1(){//Badan pemeliharaan Jaminan Sosial => karyawan 14 februari 2014
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;		
		global $statement;global $idjamsostek; global $tblhist; global $fieldhist; global $kali;
		
		$Group_Astek= $r['astekcalc'];
		$Gaji_Pokok = $salarys;
		if($datepicker2 > $r['hiredate'] && $datepicker < $r['resigndate']){
			$jabatan_jpk=explode(",",$r['positionid']);
			//if((strtolower($r['empstsid']) =='1,contract'  || strtolower($r['empstsid']) =='4,probation')&& (strtolower($jabatan_jpk[1]) =='asst leader' || strtolower($jabatan_jpk[1]) =='leader' || strtolower($jabatan_jpk[1]) =='operator' || strtolower($jabatan_jpk[1]) =='op senior')){			
				if($idjamsostek <> ''){
					$desc[$h]=$r2['desc'.$i];
					if((strtolower($r['empcatid'])=="1,monthly") || (strtolower($r['empcatid'])=="4,expatriat") || (strtolower($r		
					['empcatid'])=="2,daily" && $periode==2)){
						if(strtolower($desc[$h])=="bpjs 1"){
							$statement[$h]=$r2['stmnt'.$i];
							$prc=floatval($r2['perc'.$i]);	
							$mysql3=sql_query("select * from `hr_pay`.`tbpayparama` where `taxarea`='".$Group_Astek."' and datefr
							 		<= '$datepicker' and datetl >= '$datepicker2' order by datefr desc");		
									
							$r3=sql_fetch_array($mysql3);
							$jamsostekbpjs = $r3['jsostekjpk'];
							//echo $jamsostekbpjs."ada <br>";
							if($r3){
								if($Gaji_Pokok <= $r3['regminpay2']){
									$kali = $r3['regminpay2'];
								}else if($Gaji_Pokok >= $jamsostekbpjs){
									$kali = $jamsostekbpjs;
								}else if($Gaji_Pokok < $jamsostekbpjs && $Gaji_Pokok > $r3['regminpay2']){
									$kali = $Gaji_Pokok;
								}else{
									$kali = $Gaji_Pokok;
								}
							}
							//echo $kali." * ".$prc." / 100";
							$amount[$h] = ($kali * $prc) / 100;	
							getTxnThnD($amount[$h]);
						}
					}
				}		
			//}
		}		
	}

	function BPJS2(){//Badan pemeliharaan Jaminan Sosial tanggungan => perusahaaan 14 februari 2014
		//perhitungan JPK untuk yang single
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;global $statement;
		global $idjamsostek; global $tblhist; global $fieldhist; global $kali;
		
		$Group_Astek= $r['astekcalc'];
		$Gaji_Pokok = $salarys;
		if($datepicker2 > $r['hiredate'] && $datepicker < $r['resigndate']){
			$jabatan_jpk=explode(",",$r['positionid']);
			//if((strtolower($r['empstsid']) =='1,contract'  || strtolower($r['empstsid']) =='4,probation')&& (strtolower($jabatan_jpk[1]) =='asst leader' || strtolower($jabatan_jpk[1]) =='leader' || strtolower($jabatan_jpk[1]) =='operator' || strtolower($jabatan_jpk[1]) =='op senior')){						
				if($idjamsostek <> ''){
					$desc[$h]=$r2['desc'.$i];
					if((strtolower($r['empcatid'])=="1,monthly") || (strtolower($r['empcatid'])=="4,expatriat") || (strtolower($r
							['empcatid'])=="2,daily" && $periode==2)){				
						if(strtolower($desc[$h])=="bpjs 2"){
							$statement[$h]=$r2['stmnt'.$i];
							$prc=floatval($r2['perc'.$i]);	
							$mysql3=sql_query("select * from `hr_pay`.`tbpayparama` where `taxarea`='".$Group_Astek."' and datefr
									<= '$datepicker' and datetl >= '$datepicker2' order by datefr desc");		
							$r3=sql_fetch_array($mysql3);
							$jamsostekbpjs = $r3['jsostekjpk'];
							if($r3){
								if($Gaji_Pokok <= $r3['regminpay2']){
									$kali = $r3['regminpay2'];
								}else if($Gaji_Pokok >= $jamsostekbpjs){
									$kali = $jamsostekbpjs;
								}else if($Gaji_Pokok < $jamsostekbpjs && $Gaji_Pokok > $r3['regminpay2']){
									$kali = $Gaji_Pokok;
								}else{
									$kali = $Gaji_Pokok;
								}
							}
							$amount[$h] = ($kali * $prc) / 100;
							getTxnThnD($amount[$h]);
						}
					}
				}		
			//}
		}	
	}	
	
	function calculationgrossup() {
		global $h;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $desc;global $amount;
		global $binctx;global $binctxth;global $bincth;global $bdectx;global $bdecun;global $pkp;global $ptkp;
		global $ptkpwp;global $tanakistri;global $dependent;global $bjabatan;global $jstk;global $bruto;
		global $ypph;global $mpph;global $r;global $r2;global $r3;global $bln;global $to_month;global $to_years;
		global $month_now;global $pph21monthly;global $pphdesc;global $Tpph21monthly;global $Tpph21yearly;
		global $monthminus;global $salary; global $tblhist; global $fieldhist;global $calc_periode;

		if (($pkp >= 1) && ($pkp <= 47500000)){
			$Tpph21yearly=$pkp*(5/95);
			if ($pphdesc==0) {
				//echo "lapis 1 : $Tpph21yearly = $pkp *(5/95) <br/>";
			}
		} else if (($pkp >= 47500000) && ($pkp <= 217500000)) {
			$Tpph21yearly=($pkp-47500000) * (15/85) + 2500000;
			if ($pphdesc==0) {
				//echo "lapis 2 : $Tpph21yearly =( $pkp -47500000) * (15/85) + 2500000 <br/>";
			}
		} else if (($pkp >= 217500000) && ($pkp <= 405000000)) {
			$Tpph21yearly=($pkp-217500000) * (25/75) + 32500000;
			if ($pphdesc==0) {
				//echo "lapis 3 : $Tpph21yearly =( $pkp -217500000) * (25/75) + 32500000 <br/>";
			}
		} else if ($pkp >= 405000000) {
			$Tpph21yearly=($pkp-405000000) * (30/70) + 95000000;
			if ($pphdesc==0) {
				//echo "lapis 4 : $Tpph21yearly =( $pkp -405000000) * (30/70) + 95000000 <br/>";
			}
		}
		$Tpph21yearly = round($Tpph21yearly);
		$pkp = $pkp+$Tpph21yearly;
		//$Tpph21monthly = round($Tpph21yearly/12);
		
		//$scalemonth=($month_now-$monthminus);
		$scalemonth=1;

		$Tpph21now = round($Tpph21yearly * (($scalemonth) / $calc_periode));
		$Tpph21monthly = round($Tpph21now-$mpph);
	}
	
	function calculationTax(){
		global $h;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $desc;
		global $amount;global $binctx;global $binctxth;global $bincth;global $bdectx;global $bdecun;
		global $pkp;global $ptkp;global $ptkpwp;global $tanakistri;global $dependent;global $bjabatan;
		global $jstk;global $bruto;global $ypph;global $mpph;global $r;global $r2;global $r3;global $bln;
		global $to_month;global $to_years;global $month_now;global $pph21monthly;global $pphdesc;
		global $joindate;global $resigndate;global $datepicker2;global $datepicker;global $monthminus;
		global $salary;global $bjabatan;global $ptkptunjangan;global $Tpph21monthly; global $intTX; 
		global $taxarea; global $flagthr; global $brutonml; global $pkpnormal; global $tblhist; global $fieldhist;
		global $bjabpph21; global $brutopph; global $jminus; global $ynpph;
		global $hiredate; global $resigndate; global $calc_periode;
		
		$month_now=$to_month+0;
		$binctxth=0; $binctx=0; $bincth=0; $mpph=0; $bdectx=0; $bbjabatan=0; $bTpph21monthly=0;				
		$ptkpwp=0; $tsa=0; $bjabatan=0; $jstk=0;  $ptkp=0; $pkp=0; $ypph=0; $bruto=0; $brutonml=0;
		$janak=0;$jistri=0;$dependent=0; $ptkptunjangan=0; $pkpnormal=0;$ynpph=0;// $jminus=0;		
		
		$taxarea=($tblhist==1?$fieldhist['astekcalc']:$r['astekcalc']);
		if (strlen(($tblhist==1?$fieldhist['maritalcid']:$r['maritalcid']))==4){
			$janak=strtolower(substr(($tblhist==1?$fieldhist['maritalcid']:$r['maritalcid']),3,1))+0;
		}elseif(strlen(($tblhist==1?$fieldhist['maritalcid']:$r['maritalcid']))>4){
			$janak=strtolower(substr(($tblhist==1?$fieldhist['maritalcid']:$r['maritalcid']),4,1))+0;
		}
		$jistri=strtolower(substr(($tblhist==1?$fieldhist['maritalcid']:$r['maritalcid']),2,1));//dilihat 
		$jistri = ($jistri=="s" || $jistri=="t")?0:1;
		$dependent=(int)$janak;

		$scalemonth=$to_month;
		
		$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".$taxarea."' limit 1";
		$query2="select TOP 1 * from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".$taxarea."'";//Qiliq select TOP 1 [maxnumdep], [yptkp], [ymaxamodep], [posalwperc], [yposalwamo] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='PPH21-Jakarta'
		
		$mysql=sql_query($query, $query2);	
		$r3=sql_fetch_array($mysql);
		$maxa=intval($r3['maxnumdep']); // Maksimal jumlah tanggungan
		if($dependent > $maxa) $tdependent=$maxa; else $tdependent=$dependent;			
			
		$ptkpwp=$r3['yptkp']; // Menghitung PTKP WP Sendiri
		$ttanggungan=$r3['ymaxamodep'] * $tdependent; // Menghitung Tunjangan anak
		$ttanggungan+=($r3['ymaxamodep'] + $jistri); // Menghitung istri
		$ptkptunjangan=encrypt($ttanggungan);			

		if ($intTX <= 1):	
			$posalwperc=($r3['posalwperc']=="0"?(strtolower($bjabpph21)=="1,yes"?5:0):$r3['posalwperc']) / 100;
			$bjabatan=round($inctxth * $posalwperc); 
		else:	//digunakan untuk menghitung method gross up	
			$posalwperc=($r3['posalwperc']=="0"?(strtolower($bjabpph21)=="1,yes"?5:0):$r3['posalwperc']) / 100;
			$bjabatan=$inctxth + floatval($Tpph21monthly);
			$bjabatan=round($bjabatan * $posalwperc); // Menghitung biaya jabatan Edit Toto	
		endif;
		
		
		$binctx=round($inctx * ($r3['posalwperc']/100)); //untuk hitung THR
	
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
		if ($bjabatan > floatval($r3['yposalwamo'])) $bjabatan=floatval($r3['yposalwamo']);
		if ($binctx > floatval($r3['yposalwamo'])) $binctx=floatval($r3['yposalwamo']);
		//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
		$year_hire=substr($hiredate,0,4);//2012
		$year_process=substr($datepicker,0,4);//2012
		$month_hire=substr($hiredate,5,2);//05		
		
		if ($year_hire == $year_process)
			$D_Hire=13 - intval($month_hire);
		else if ($year_process > $year_hire)
			$D_Hire=12;
		
		$year_resign=substr($resigndate,0,4);//2012
		$year_process=substr($datepicker,0,4);//2012
		$month_resign=substr($resigndate,5,2);//05		
		
		if ($year_resign == $year_process)
			$D_Resign=12 - intval($month_resign);
		else if ($year_process != $year_resign)
			$D_Resign=0;
		
				
		$calc_periode=$D_Hire-$D_Resign;

		if (substr(($tblhist==1?$fieldhist['taxmethodid']:$r['taxmethodid']),0,1)==1 || substr(($tblhist==1?$fieldhist[
		'taxmethodid']:$r['taxmethodid']),0,1)==3){ // Penghitungan Gross dan Nett			
			$bruto=(((($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan))) / ($scalemonth)) * $calc_periode)
			 + ($inctx - $binctx);
			//echo $bruto;
			//echo "BRUTO = ((((".$inctxth." - (".$bjabatan." + ".$dectx.")) + (".$binctxth."- (".$bdectx." + ".$bbjabatan." ))) / (".$scalemonth.")) *".$calc_periode." ) + (".$inctx." - ".$binctx.") ==> HASIL = ".$bruto."<br>";
			$brutonml=(((($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan))) / ($scalemonth)) * 
			$calc_periode);
			
			$brutopph=(($inctxth - ($bjabatan + $dectx)) + ($binctxth - ($bdectx + $bbjabatan)));
		}else if (substr(($tblhist==1?$fieldhist['taxmethodid']:$r['taxmethodid']),0,1)==2){ // Penghitungan Gross Up
			$bruto=((((($inctxth + floatval($Tpph21monthly)) - ($bjabatan + $dectx)) + (($binctxth + $bTpph21monthly) - ($bdectx 
			+ $bbjabatan))) / ($scalemonth)) * $calc_periode) + ($inctx + $binctx);
			
			$brutonml=((((($inctxth + floatval($Tpph21monthly)) - ($bjabatan + $dectx)) + (($binctxth + $bTpph21monthly) - (
			$bdectx + $bbjabatan))) / ($scalemonth)) * $calc_periode) ;
			
			$brutopph=((($inctxth + floatval($Tpph21monthly)) - ($bjabatan + $dectx)) + (($binctxth + $bTpph21monthly) - ($bdectx
			 + $bbjabatan)));
		}
			
			
		$ptkp=round($ptkpwp + $ttanggungan);// Menghitung PTKP
		$pkp=round($bruto - $ptkp); // Menghitung PKP		
		//echo "PKP = BRUTO ".$bruto." - PTKP ".$ptkp." = HASIL ".$pkp."<br>";
		$pkpnormal=round($brutonml-$ptkp);//Menghitung PKP Normal
	}
	
	function deductAdjustment(){
		
	}
	
	function fixallw(){
		
	}
	
	function formslyemployee(){			
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $keico_username;
		global $now;global $salary; global $valother; global $flagh; global $desc; global $leveltrk; global $b;
		global $rot; global $descP; global $tblhist; global $fieldhist; global $periode;global $start1_daily;
		global $category; global $bolperiode;
		
		//jika nilai ammount diisi/ada datanya
		//$h=($h)-1;
		
		$desc[$h]=$r2['desc'.$i];
		$param=strtolower($r2['desc'.$i]);
		$amount[$h]=decrypt($r[$param]);
		
		getTxnThnD($amount[$h]);
	}//end function
	
	function formula(){
		
	}
	
	function getTxnThnD($summary){
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;
		global $desc;global $i;global $r;global $r2;global $salary; global $tblhist; global $fieldhist;
		global $jminus;
		
		if (substr($r2['parr'],$i,1)=="+" || strtoupper(substr($r2['parr'],$i,1))=="T"){
			if (substr($r2['taxarr'],$i,1)=="c" && substr($r2['tharr'],$i,1)=="c"){
				//echo "asli ".$r2['desc'.$i]."=".$inctxth." + ".$summary."<br>";
				$inctxth=round($inctxth + $summary);	
			}else if (substr($r2['taxarr'],$i,1)=="c" && substr($r2['tharr'],$i,1)=="u"){
				$inctx=round($inctx + $summary);
				//echo "inctax ".$r2['desc'.$i]."=".$inctx ."+". $summary."<br>";
			}else if (substr($r2['taxarr'],$i,1)=="u" && substr($r2['tharr'],$i,1)=="c"){
				$incth=round($incth + $summary);
			}
			
			if (substr($r2['taxarr'],$i,1)=="c" && substr($r2['tdarr'],$i,1)=="c"){
				$dectx=round($dectx + $summary);
			}
			
			if (substr($r2['tdarr'],$i,1)=="c"){
				$decun=round($decun + $summary);
			}
		}else if (substr($r2['parr'],$i,1)=="-"){			
			if (substr($r2['taxarr'],$i,1)=="c" && substr($r2['tdarr'],$i,1)=="c"){
				if (strtolower(substr($r2['desc'.$i],0,3))=='jht'){//ambil yang jht mengurangi pendapatan khusus viro
					$jminus=round($jminus + $summary);
				}
				$dectx=round($dectx + $summary);
			}			
			
			if (substr($r2['tdarr'],$i,1)=="c"){
				$decun=round($decun + $amount[$h]);
			}
		}
	}
	
	function getTxnThnDOTH($summary){
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;
		global $desc;global $b;global $r;global $rot;global $salary;global $tblhist; global $fieldhist;	
		
		if (substr($rot['parr'],$b,1)=="+" || strtoupper(substr($rot['parr'],$b,1))=="T"){				
		
			if (substr($rot['taxarr'],$b,1)=="c" && substr($rot['tharr'],$b,1)=="c"){
				//echo "tambah ".$inctxth."=".$inctxth." + ".$summary."<br>";
				$inctxth=round($inctxth + $summary);					
			}else if (substr($rot['taxarr'],$b,1)=="c" && substr($rot['tharr'],$b,1)=="u"){
				$inctx=round($inctx + $summary);
			}else if (substr($rot['taxarr'],$b,1)=="u" && substr($rot['tharr'],$b,1)=="c"){
				$incth=round($incth + $summary);
			}
			
			if (substr($rot['taxarr'],$b,1)=="c" && substr($rot['tdarr'],$b,1)=="c"){
				$dectx=round($dectx + $summary);
			}
			
			if (substr($rot['tdarr'],$b,1)=="c"){
				$decun=round($decun + $summary);
			}
		}else if (substr($rot['parr'],$b,1)=="-"){
			if (substr($rot['taxarr'],$b,1)=="c" && substr($rot['tdarr'],$b,1)=="c"){
				$dectx=round($dectx + $summary);
			}
			
			if (substr($rot['tdarr'],$b,1)=="c"){
				$decun=round($decun + $amount[$h]);
			}			
		}
		
		//echo $rot['desc'.$b]."==".$summary."<br>";
	}
	
	function grade(){
		
	}
	
	function hospital(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $keico_username;
		global $now;global $salary;
		
		$desc[$h]=$r2['desc'.$i];
		$query="select * from `hr_pay`.`tbpayreimbursea` where `stmnt`='hospital' and `approved`='c'";
		$query.=" and `empid`='".$r['empid']."'";
		$query2="select * from [hr_pay].[dbo].[tbpayreimbursea] where [stmnt]='hospital' and [approved]='c'";
		$query2.=" and [empid]='".$r['empid']."'";
		
		$mysql3=sql_query($query, $query2);
		while($r3=sql_fetch_array($mysql3)){
			$amount[$h]+=floatval($r3['amount_treat']);
			$query="update `hr_pay`.`tbpayreimbursea` set `processed`='c', `date_pay`='$now', `username`='$keico_username', ";
			$query.="`updated`='$now' where `stmnt`='".$r3['stmnt']."' and `strdesc`='".$r3['strdesc']."' and `empid`='".$r3[			
					'empid']."' ";
			$query.="and `date_treat`='".$r3['datetreat']."'";
			sql_query($query);
		}
		
		getTxnThnD($amount[$h]);
	}// end function hospital
	
	function jht(){	
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek;global $tblhist; global $fieldhist; global $maritalcid;
		
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){			
			$desc[$h]=$r2['desc'.$i];		
			$amount[$h]=0;	
			//jika tidak punya nomor jamsostek maka jangan dihitung
			if ($idjamsostek<>""){
				$prc=floatval($r2['perc'.$i]);
				$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r[
				'astekcalc'])."'";

				$query2="select [jsostekbase], [regminpay2] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1?
				$fieldhist['astekcalc']:$r['astekcalc'])."'";
				$mysql3=sql_query($query, $query2);
				$r3=sql_fetch_array($mysql3);	
				if ($r3){
					$base=$r3['jsostekbase'];
					if (strtolower($base)=="based salary" || strtolower($base) == "based + alowance"){				
						$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
					}else if (strtolower($base)=="grade/level"){
						$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r[
						'empgrade'])."'";
						$query2="select [gradea] from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist[
						'empgrade']:$r['empgrade'])."'";
						$exec=sql_query($query, $query2);
						$r2=sql_fetch_array($exec);						
						$amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc)/100);
					}else if(strtolower($base)=="reg min payment umr"){		
						$amount[$h]=((floatval($r3['regminpay2']) * $prc)/100);
					}
				}		
				
				getTxnThnD($amount[$h]);
			}
		}else{
			$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
		}
	}
	
	function jht2(){	
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek;global $tblhist; global $fieldhist;
		
		//jht yang dikali berdasarkan salary		

		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){			
			$desc[$h]=$r2['desc'.$i];			
			$amount[$h]=0;
			//jika tidak punya nomor jamsostek maka jangan dihitung
			if ($idjamsostek<>""){
				$prc=floatval($r2['perc'.$i]);
				$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
				getTxnThnD($amount[$h]);
			}
		}else{
			$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
		}
	}
	
	function jkk(){
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek; global $tblhist; global $fieldhist;
		
		if ($idjamsostek<>""){
			if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){
				$desc[$h]=$r2['desc'.$i];
				$prc=floatval($r2['perc'.$i]);
				$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r[
						'astekcalc'])."'";
				$query2="select [jsostekbase], [regminpay2] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1?
						$fieldhist['astekcalc']:$r['astekcalc'])."'";
				$mysql3=sql_query($query, $query2);
				$r3=sql_fetch_array($mysql3);	
				if ($r3){
					$base=$r3['jsostekbase'];
					if (strtolower($base)=="based salary" || strtolower($base) == "based + alowance"){				
						$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
					}else if (strtolower($base)=="grade/level"){
						$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r[
								'empgrade'])."'";
						$query2="select [gradea] from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist[
								'empgrade']:$r['empgrade'])."'";
						$exec=sql_query($query, $query2);
						$r2=sql_fetch_array($exec);
						
						$amount[$h]=round((floatval(decrypt($r2['gradea'])) * $prc)/100);
					}else if(strtolower($base)=="reg min payment umr"){				
						$amount[$h]=((floatval($r3['regminpay2']) * $prc)/100);						
					}
				}	
				
				getTxnThnD($amount[$h]);
			}else{
				$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
			}
		}
	}
	
	function jkm(){
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek; global $tblhist; global $fieldhist;
		
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){
			$desc[$h]=$r2['desc'.$i];
			$amount[$h]=0;
			
			if ($idjamsostek<>""){			
				$prc=floatval($r2['perc'.$i]);	
				$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r[
						'astekcalc'])."'";
				$query2="select [jsostekbase], [regminpay2] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1?
						$fieldhist['astekcalc']:$r['astekcalc'])."'";			
				$mysql3=sql_query($query, $query2);
				//$aa = "select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r['astekcalc'])."'";echo $aa; 
				$r3=sql_fetch_array($mysql3);	
				if ($r3){
					$base=$r3['jsostekbase'];
					if (strtolower($base)=="based salary" || strtolower($base) == "based + alowance"){		
						$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
					}else if (strtolower($base)=="grade/level"){
						$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r[		
								'empgrade'])."'";
						$query2="select [gradea] from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist[	
								'empgrade']:$r['empgrade'])."'";
						$exec=sql_query($query, $query2);
						$r2=sql_fetch_array($exec);
						
						$amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc)/100);
						//echo $amount[$h];
						
					}else if(strtolower($base)=="reg min payment umr"){				
						$amount[$h]=((floatval($r3['regminpay2']) * $prc)/100);
						//echo $base."tes";
						//echo $r3['regminpay2']." x ".$prc."/100";
					}
				}	
				
				getTxnThnD($amount[$h]);
			}else{
				$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
			}
		}
	}
	
	function jpk1(){
		//perhitungan JPK untuk yang single
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek; global $tblhist; global $fieldhist; global $maritalcid;
		//untuk jpk 3% untuk karyawan yang single
		//6% untuk karyawan yang menikah
		//jadi baca status perkawinan dulu ya di tabel tbemppersinfa
		$marital=$maritalcid;
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){
			$desc[$h]=$r2['desc'.$i];
			$amount[$h]=0;
			
			if ($idjamsostek<>""){		
				$prc=floatval($r2['perc'.$i]);		
				
				if(substr($maritalcid, 0, 1) == 2){	
					$amount[$h]=0;
				}else{
					$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r[
							'astekcalc'])."'";
					$query2="select [jsostekbase], [jsostekjpk] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1
							?$fieldhist['astekcalc']:$r['astekcalc'])."'";
					$mysql3=sql_query($query, $query2);
					$r3=sql_fetch_array($mysql3);	
					if ($r3){
						$base=$r3['jsostekbase'];
						$gaji = floatval(decrypt($r['salary']));
						$jkk = floatval($r3['jsostekjpk']);
						
						if (strtolower($base)=="based salary" || strtolower($base) == "based + alowance"){				
							$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
						}else if (strtolower($base)=="grade/level"){
							$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r
									['empgrade'])."'";
							$query2="select [gradea] from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist[	
									'empgrade']:$r['empgrade'])."'";
							//echo $query."---";
							$exec=sql_query($query, $query2);
							$r2=sql_fetch_array($exec);
							
							$amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc) / 100);
						}else if(strtolower($base)=="reg min payment umr"){		
							//peraturan baru
							//untuk jpk jika gajinya > dari 3.080.000 maka % * nilai standarnya
							//tapi kalo < maka dikalikan dengan gaji
							if ($gaji<$jkk){
								$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
							}else{
								$amount[$h]=((floatval($r3['jsostekjpk']) * $prc) / 100);
							}
							$amount[$h]=((floatval($r3['jsostekjpk']) * $prc) / 100);
						}
						if($amount[$h] > floatval($r3['jsostekjpk'])) $amount[$h] =  floatval($r3['jsostekjpk']);
					}	
				}
				
				getTxnThnD($amount[$h]);
			}else{
				$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
			}
		}
	}
	
	function jpk2(){		
		//perhitungan jpk untuk yang married
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salarys;global $category;global $periode;
		global $idjamsostek;global $tblhist; global $fieldhist; global $maritalcid;
		//untuk jpk 3% untuk karyawan yang single
		//6% untuk karyawan yang menikah
		//jadi baca status perkawinan dulu ya di tabel tbemppersinfa
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){
			$desc[$h]=$r2['desc'.$i];
			$amount[$h]=0;
			
			if ($idjamsostek<>""){
				$prc=floatval($r2['perc'.$i]);
				
				if(substr($maritalcid, 0, 1) == 2){		
					$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['atekcalc']:$r[
							'astekcalc'])."'";
					$query2="select [jsostekbase], [jsostekjpk] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1
							?$fieldhist['atekcalc']:$r['astekcalc'])."'";	
					$mysql3=sql_query($query, $query2);
					$r3=sql_fetch_array($mysql3);	
					if ($r3){
						$base=$r3['jsostekbase'];
						$gaji = floatval(decrypt($r['salary']));
						$jkk = floatval($r3['jsostekjpk']);
						
						if (strtolower($base)=="based salary" || strtolower($base) == "based + alowance"){				
							$amount[$h]=((floatval(decrypt($r['salary'])) * $prc) / 100);
						}else if (strtolower($base)=="grade/level"){
							$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r
									['empgrade'])."'";
							$query2="select [gradea] from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist[
									'empgrade']:$r['empgrade'])."'";
							$exec=sql_query($query, $query2);
							$r2=sql_fetch_array($exec);
							
							$amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc)/100);
						}else if(strtolower($base)=="reg min payment umr"){	
							//peraturan baru
							//untuk jpk jika gajinya > dari 3.080.000 maka % * nilai standarnya
							//tapi kalo < maka dikalikan dengan gaji
							if ($gaji<$jkk){
								$amount[$h]=((floatval(decrypt($r['salary'])) * $prc)/100);
							}else{
								$amount[$h]=((floatval($r3['jsostekjpk']) * $prc)/100);
							}
							
							$amount[$h]=((floatval($r3['jsostekjpk']) * $prc)/100);
						}
						
						if($amount[$h] > floatval($r3['jsostekjpk'])) $amount[$h] =  floatval($r3['jsostekjpk']);
					}	
				}else{
					$amount[$h]=0;
				}
				
				getTxnThnD($amount[$h]);
			}else{
				$desc[$h]=$r2['desc'.$i];$amount[$h]=0;
			}
		}
	}
	
	function latefines(){
		global $datepicker; global $datepicker2; global $r; global $amount; global $desc; global $descP; global $display;
		global $h; global $username; global $empid; global $tblhist; global $fieldhist;
		
		$AMOUNT=0;			
		
		//ambil latenya yang dari break aja (istirahat)
		$query="SELECT `datem`, `latebreak` FROM `hr_tas`.`tbamonthlytsa` WHERE `empid`='$empid' AND `datem` BETWEEN 
				'$datepicker' AND '$datepicker2'";
		$query.=" and `username`='$username' and `latebreak`<>''";		
		$query2="SELECT [datem], [latebreak] FROM [hr_tas].[dbo].[tbamonthlytsa] WHERE [empid]='$empid' AND [datem] BETWEEN 
				'$datepicker' AND '$datepicker2'";
		$query2.=" and [username]='$username' and [latebreak]<>''";	
		$exe=sql_query($query, $query2);
		while($rexe=sql_fetch_array($exe)){
			$DT=$rexe["datem"];
			
			list($HOUR, $MINUTE)=@explode(":", $rexe["latebreak"]);
			
			$CONVERTTOMINUTE=($HOUR * 60) + $MINUTE;
			$SUM=($CONVERTTOMINUTE-60);//karena istirahat hanya 1 jam (60 menit)				
			$TOTAL_LATE+=$SUM;
			
			$query="SELECT `during`, `amount` FROM `hr_atts`.`tbtlatefinesa` WHERE `datefr` <= '$DT' AND `datetl` >= '$DT' ORDER 
					BY `datefr` DESC, `datetl` DESC LIMIT 1";			
			
			$query2="SELECT TOP 1[during],[amount] FROM [hr_atts].[dbo].[tbtlatefinesa] WHERE [datefr] <= '$DT' AND [datetl] >= 
					'$DT' ORDER BY [datefr] DESC, [datetl] DESC";
			
			$exe2=sql_query($query, $query2);
			$rexe2=sql_fetch_array($exe2);
			if ($rexe2){
				$RANGE=$rexe2["during"];							
				$SUM=$SUM / $RANGE;
				
				$VALUE=$rexe2["amount"];			
				
				$AMOUNT+=$SUM * $VALUE;
			}
		}
		
		if($SUM > 0){
			$h++;
			$desc[$h]="Potongan Istirahat ".$TOTAL_LATE."/".$RANGE."(menit)";
			$descP.="-";
			$amount[$h]=pembulatan($AMOUNT);
			$display.="c";
		}
	}
	
	function loan(){
		global $desc;global $amount;global $r;global $r2;global $r3;global $h;global $descP;global $inctx;global $incth;
		global $inctxth;global $dectx;global $decun;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $keico_username;global $now;global $salary;
		global $datepicker;global $datepicker2; global $tblhist; global $fieldhist; global $display;
		
		$descloan="";
		$query="select `loantype`, `payamnt`, `letternum` from `hr_pay`.`tbpayloantrka` where `empid`='".$r['empid']."' 
				and `processed`='c' and `dtofpay` between '$datepicker' and '$datepicker2' order by `loantype`, `dtofpay` asc";
		
		$query2="select [loantype], [payamnt], [letternum] from [hr_pay].[dbo].[tbpayloantrka] where [empid]=
				'".$r['empid']."' and [processed]='c' and [dtofpay] between '$datepicker' and '$datepicker2' order by [loantype], 				[dtofpay] asc";	
		
		$mysql3=sql_query($query, $query2);
		while ($r3=sql_fetch_array($mysql3)){
			if ($descloan!=$r3['loantype']){
				$h++;
		
				$desc[$h]=$r3['loantype'];				
				$amount[$h]=floatval(decrypt($r3['payamnt']));
				$descloan=$r3['loantype'];
				$letternum=$r3['letternum'];
				$descP.="-";
				$decun+=floatval($amount[$h]);
				$display.="c";
			}
		}
	}
	
	function longshift(){
		
	}
	
	function meal(){
		global $h; global $r; global $r2; global $leveltrk; global $desc; global $amount; global $i; 
		global $from_date; global $from_month; global $from_years; global $to_date; global $to_month; 
		global $to_years; global $datepicker;global $datepicker2; global $inctx; global $incth; 
		global $inctxth; global $dectx; global $decun;global $salary; global $infw; global $process; 
		global $start1_daily; global $from_month; global $from_years;global $statement; global $agama; 
		global $Arrleave; global $ArrleaveData; global $leave_desc; global $leave_max; global $leave_reduce; 
		global $leave_present; global $monthlytsa_leave; global $monthlytsa_date; global $monthlytsa_shiftid; 
		global $monthlytsa_in; global $monthlytsa_out; global $monthlytsa_overtime; global $monthlytsa_workday;
		global $Ramadhan_awal; global $Ramadhan_akhir; global $Ramadhan_nonmuslim; global $Arr_MealHour; 
		global $Arr_MealDrive; global $fixamount; global $bsdamount; global $mealAllw;
		
		$username=getMyCookies("keico_username");
		$desc[$h]=$r2['desc'.$i];
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {	
			$Group_pay=$r['paygrpid'];
			$Group_Makan=$r['lunchid'];
			
			if($r['resign_aktif']=='c'){$resigndate=date("Y-m-d",mktime(0,0,0,12,31,substr($datepicker,0,4)+1));}else {$resigndate=$r
			['resigndate'];}
			
			if(!empty($Group_Makan)){
				if(strtolower($r['bolattendance'])=='2,no') {
					$statement[$h]=$r2['stmnt'.$i];
					$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, `ottrans` from 
							`hr_pay`.`tbpaymeala` where `mealgrp`='".$Group_Makan."' and `datefr` <='$datepicker' and 
							`datetl` >='$datepicker2'";
					$query2="select [based], [basedamount], [fixmonth], [fixamount], [otamountday], [ottrans] from 
							[hr_pay].[dbo].[tbpaymeala] where [mealgrp]='".$Group_Makan."' and [datefr] <='$datepicker' 
							and [datetl] >='$datepicker2'";
					
					$mysql3=sql_query($query, $query2);
					$r3=sql_fetch_array($mysql3);
					
					if ($r3){	
						$sql="SELECT `masuk`, `tot_overtime`,`empid` FROM `hr_rpt`.`rep_sum_daily` where empid='$r[empid]'";
						
						$qry=sql_query($sql);
						$datar=sql_fetch_array($qry);
						if($r3["fixmonth"] == "c"):
							$fixamount=floatval(decrypt($r3["fixamount"]));
							$bsdamount=0;
						elseif($r3["based"] == "c"):
							$fixamount=0;
							
							$jmasuk=$datar["masuk"];
							$bsdamount=floatval(decrypt($r3['basedamount'])) * $jmasuk;
						endif;
						
						if($r3["ottrans"] == "c"):
							$otamount=0;
						endif;
						
						// tot_overtime di function_processa belom dapet
						// hitung uang makan karena overtime belom dibuat
						
						$amount[$h]=$bsdamount + $otamount + $fixamount;
						   
						$summary=$amount[$h];
					}				
				}
			}
		}		
		
		$mealAllw=$amount[$h];
		
		getTxnThnD($summary);
	}
	
	function mealDeduction(){		
		global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
		global $mealAllw; global $work;
		
		$desc[$h]=$r2['desc'.$i];	
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {	
			$deduct=round($mealAllw / $countWork);
			$amount[$h]=$deduct * $work;
		}		
		
		getTxnThnD($amount[$h]);
	}
	
	function medical(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $keico_username;
		global $now;global $salary;

		$desc[$h]=$r2['desc'.$i];			
		$amount[$h]=0;		
		$query="select * from `hr_pay`.`tbpayreimbursea` where `stmnt`='medical' and `approved`='c'";
		$query.=" and `empid`='".$r['empid']."'";
		$query2="select * from [hr_pay].[dbo].[tbpayreimbursea] where [stmnt]='medical' and [approved]='c'";
		$query2.=" and [empid]='".$r['empid']."'";
		$mysql3=sql_query($query, $query2);
		while($r3=sql_fetch_array($mysql3)){
			$amount[$h]+=floatval($r3['ttl_amount']);
			$query="update `hr_pay`.`tbpayreimbursea` set `processed`='c', `date_pay`='$now', `username`='$keico_username', ";
			$query.="`updated`='$now' where `stmnt`='".$r3['stmnt']."' and `strdesc`='".$r3['strdesc']."' and `empid`='".$r3[	
					'empid']."' ";
			$query.="and `date_treat`='".$r3['datetreat']."'";
			sql_query($query);
		}		
		getTxnThnD($amount[$h]);
	}// end function medical
	
	function milk(){
		
	}
	
	function other(){		
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $keico_username;
		global $now;global $salary; global $valother; global $flagh; global $desc; global $leveltrk; global $b;
		global $rot; global $descP; global $tblhist; global $fieldhist; global $periode;global $start1_daily;
		global $category; global $bolperiode;
				
		$desc[$h]=$r2['desc'.$i];
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
			
		 	getTxnThnDOTH($amount[$h]);
		} else {
			$amount[$h]=0;
			
			//jika nilai ammount diisi/ada datanya
			if (($r2['amount'.$i]<>'0') ){
				$amount[$h]=$r2['amount'.$i];
			} else {	
				//baca juga ke tabel other transaksi
				$bolperiode=0;
				$intother=0;//flag untuk mengecek data apakah dalam periode yang sama ada lebih dari 1 data
				$query="select * from `hr_pay`.`tbpayothertranska` where `empid`='".$r['empid']."' and `dateprocess` ";
				$query.="between '$datepicker' and '$datepicker2' order by `dateprocess` asc";
				$query2="select * from [hr_pay].[dbo].[tbpayothertranska] where [empid]='".$r['empid']."' and [dateprocess] ";
				$query2.="between '$datepicker' and '$datepicker2' order by [dateprocess] asc";
				
				$mysql3=sql_query($query, $query2);
				while ($r3=sql_fetch_array($mysql3)){
						$intother++;					
						for ($inp=1;$inp<=35;$inp++){
							if ($r3['desc'.$inp]==$r2['desc'.$i]){	
								if ($intother>1){							
									//cek dulu apakah sudah ada di array desc
									//soalnya dalam periode yang sama input beberapa kali							
									$fnd=array_search($r3['desc'.$inp],$desc);
									if ($fnd>0){					
										$amount[$h]+=floatval($r3['amount'.$inp]);										
									}							
								}else{
									$amount[$h]=floatval($r3['amount'.$inp]);
								}
								
								if ($r3['amount'.$inp]<>""){	
									$query="select * from `hr_pay`.`tbpayleveltrka` where `leveltrk`='$r3[leveltrk]' AND 
									`companyid`='{$r[companyid]}'";
									$query2="select * from [hr_pay].[dbo].[tbpayleveltrka] where [leveltrk]='$r3[leveltrk]' AND 
									[companyid]='{$r[companyid]}'";
									$mysql2=sql_query($query, $query2);
									$rot=sql_fetch_array($mysql2);
									if ($r3['amount'.$inp]<>"" && $fnd==0){															
										for($b=1;$b<=35;$b++){
											if (substr($rot['ynarr'],$b,1)=="c"){											
												if ($rot['desc'.$b]==$r3['desc'.$inp]){										  	
													if($periode==2){	
														$bolperiode=1;
														//baca yang sebelumnya di tbpayprocessa											 
														$datefr=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, 
																	$start1_daily, $from_years));
														$str="SELECT * FROM `hr_pay`.`tbpayprocessa` where `empid`=
																'".$r["empid"]."' and `datefr`='$datefr'";				
														$str2="SELECT * FROM [hr_pay].[dbo].[tbpayprocessa] where 
																[empid]='".$r["empid"]."' and [datefr]='$datefr'";			
														$mys=sql_query($str, $str2);
														$ff=sql_fetch_array($mys);											 
														$summaryoth=pembulatan(round(decrypt($ff['amount'.$inp]) 
																	+ $amount[$h]));
														 getTxnThnDOTH($summaryoth);											
													}else{
														getTxnThnDOTH($amount[$h]);											
													}
													
													break;
												}//endif
											}//endif
										}//end for
									}//endif
								}	//endif		
							}
						}//end for
					} 
			  
				//untuk yang daily dan periode ke2	 
				if(strtolower($r['empcatid']) == "2,daily" && $bolperiode<>'1'){
					if($periode==2){	
						//baca level
						$query="select * from `hr_pay`.`tbpayleveltrka` where `leveltrk`='$r2[leveltrk]' 
								AND `companyid`='{$r[companyid]}'";
						$query2="select * from [hr_pay].[dbo].[tbpayleveltrka] where [leveltrk]='$r2[leveltrk]' 
								AND [companyid]='{$r[companyid]}'";
						$mysql2=sql_query($query, $query2);
						$rot=sql_fetch_array($mysql2);	
						//baca yang sebelumnya di tbpayprocessa											 
						$datefr=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
						$str="SELECT * FROM `hr_pay`.`tbpayprocessa` where `empid`='".$r["empid"]."' and 
								`datefr`='$datefr'";	
						$str2="SELECT * FROM [hr_pay].[dbo].[tbpayprocessa] where [empid]='".$r["empid"]."' 
								and [datefr]='$datefr'";	
						$mys=sql_query($str, $str2);
						$ff=sql_fetch_array($mys);	
						for ($b=1;$b<=35;$b++){				 		
							if ($ff['desc'.$b]==$r2['desc'.$i]){	
								 $summaryoth=pembulatan(round(decrypt($ff['amount'.$b])));
								 getTxnThnDOTH($summaryoth);	
							}
						}
					}
				}
			}
		}	
	}//end function
	
	function otherAdjusment(){
		
	}
	
	function overtime(){
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $amountot;global $counthour;global $hourin;global $hourout;global $rentangwkt;global $salary;global $countWork;
		global $arrPro;global $arrSite;global $arrOTL;global $gttlot;global $EmpTax;global $m;global $n;global $category;
		global $start1_daily;global $process;global $slyemp;global $username; global $periode; global $processtax; 
		global $tblhist; global $fieldhist; global $fixamount; global $bsdamount;
		
		$amountot=0;
		$counthour=0;
		$gttlot=0;
		$processtax=0;
		$flagh=$h;
		$amount[$h]=0;
		
		$desc[$h]=$r2['desc'.$i];
		
		if (strtolower($r['ovrautoid'])!="1,no"){	
			$query="select `datem`, `projectid`, `overtime`, `timein`, `timeout`, `work_day` from 
					`hr_tas`.`tbamonthlytsa` where `empid`='$r[empid]' and `datem` between '$datepicker' 
					and '$datepicker2' and `username`='$username'";
					//echo $query."<br>";
			$query2="select [datem], [projectid], [overtime], [timein], [timeout], [work_day] from 
					[hr_tas].[dbo].[tbamonthlytsa] where [empid]='$r[empid]' and [datem] between '$datepicker' 
					and '$datepicker2' and [username]='$username'";
			$stmn=sql_query($query, $query2);			
			while($exr=sql_fetch_array($stmn)){
				$processtax=1;
				$dt=$exr['datem'];
				$prj=$exr['projectid'];
				$ot=floatval($exr['overtime']);
				$tin=$exr['timein'];
				$tout=$exr['timeout'];
				$wh=intval($exr['work_day']);
				$empid=$r['empid'];
				
				if ($ot>0){
					if (strtolower(($tblhist==1?$fieldhist['ovrautoid']:$r['ovrautoid']))=="2,spl"){
						$fnd="";
						$fnd=intval(@array_search($empid, $arrOTL[$dt]));
						if ($fnd>0) $cekOTL=1; else $cekOTL=0;
					}else if(strtolower(($tblhist==1?$fieldhist['ovrautoid']:$r['ovrautoid']))=="3,auto"){
						$cekOTL=1;
					}else{
						$cekOTL=0;
					}
					
					if($cekOTL==1){
						$site=0;
						OTView($prj, $ot, $dt, $wh, $empid, $site);
						$amount[$h]=round(floatval($gttlot) + $amount[$h]);
					}
				}				
			}			
						
			if ($periode==2){
				$processtax=1;				
				$datefr=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				//cek data overtime yang sebelumnya
				$str="SELECT * FROM `hr_pay`.`tbpayprocessa` where `empid`='".$r["empid"]."' and `datefr`='$datefr'";	
				$str2="SELECT * FROM [hr_pay].[dbo].[tbpayprocessa] where [empid]='".$r["empid"]."' and [datefr]='$datefr'";	
				$mys=sql_query($str, $str2);
				$ff=sql_fetch_array($mys);
				for ($intl=1;$intl<=35;$intl++){
					if (strtolower($desc[$h])==strtolower($ff['desc'.$intl])){						
						$summary=pembulatan(round(decrypt($ff['amount'.$intl])+$amount[$h]));						
					}
				}
			}
		}// end if 	
		
		$summary=($summary==""?$amount[$h]:$summary);
		if ($processtax==1)	getTxnThnD(pembulatan($summary));
	}
	
	function OTCalculation($prj, $OT, $DT, $ID, $MAXOT, $SITE){
		global $r;global $row;global $gttlot;global $countWork;global $rentangwkt;global $slyemp; 
		global $tblhist; global $fieldhist; global $salarys; global $r3;global $datepicker; global $datepicker2; global $TMA;
		$counthour=0;
		TMA();				
		$rentangwkt=0;	
		$Group_Makan = $r['lunchid'];	
		if ($OT!="" || $OT!="0"){
			if (strtolower(($tblhist==1?$fieldhist['ovrautoid']:$r['ovrautoid']))=="2,spl"){
				$query="select * from `hr_tas`.`tbaovertimea` where `startdate`='".$DT."' and `empid`='".$ID."' ";
				$query.="and `usethistime`='c' limit 1";
				$query2="select TOP 1 * from [hr_tas].[dbo].[tbaovertimea] where [startdate]='".$DT."' and [empid]='".$ID."' ";
				$query2.="and [usethistime]='c'";
				
				$mysql5=sql_query($query, $query2);
				$r5=sql_fetch_array($mysql5);
				if ($r5){					
					if(strtolower($r5["cutbreak"]) == "c") $cut=1; else $cut=0;
						
					$jam1=substr($r5['hour_in'],0,2);
					$men1=substr($r5['hour_in'],3,2);
					$jam2=substr($r5['hour_out'],0,2);
					$men2=substr($r5['hour_out'],3,2);
					
					
					if ($r5['hour_in'] <  $r5['hour_out']){
						$minutes=$men2 - $men1;
						$minhour=0;
						
						if ($minutes < 0){
							$minutes=0;
							$minhour=1;							
						}
						
						$hours=$jam2 - $jam1 - $minhour - $cut;
						
						$minutes=(strlen($minutes) == 1)?"0".$minutes:$minutes;
						$hours=(strlen($hours) == 1)?"0".$hours:$hours;
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
					}else{						
						$minutes=$men1 - $men2;
						$minhour=0;
						
						if ($minutes < 0){
							$minutes=0;
							$minhour=1;							
						}
						
						$hours=24 - $jam1;
						$hours+=$jam2 - $minhour - $cut;
						
						$minutes=(strlen($minutes) == 1)?"0".$minutes:$minutes;
						$hours=(strlen($hours) == 1)?"0".$hours:$hours;
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
					}
					
					$rentangwkt=($times) / 3600;
					$rentangwkt=($OT+0>$rentangwkt)?$rentangwkt:$OT;								
				}
			}else if (strtolower(($tblhist==1?$fieldhist['ovrautoid']:$r['ovrautoid']))=="3,auto"){
				$rentangwkt=$OT;
			}
		}
		
		if ($rentangwkt > $MAXOT) $rentangwkt=$MAXOT;
		$counthour=0; $x1=array(); $x3=array(); $x3=array(); $x4=array(); 
			
		for($g=1;$g<=5;$g++){
			if ($rentangwkt<0){
				break;
			}else if($row['h'.$g] < $rentangwkt){
				if($row['h'.$g]==(-1)){
					$counthour+=floatval($row['x'.$g]) * $rentangwkt;						
					if ($g==1){
						$x1[$i]=$counthour;
					}else if($g==2){
						$x2[$i]=$counthour;
					}else if($g==3){
						$x3[$i]=$counthour;
					}else if($g==4){
						$x4[$i]=$counthour;
					}
					break;
				}else{
					$counthour+=($row['x'.$g] * $row['h'.$g]);						
				}		
			}else{
				$counthour+=($row['x'.$g] * $rentangwkt);
			}			
					
			if ($g==1){
				$x1[$i]=$counthour;
			}else if($g==2){
				$x2[$i]=$counthour;
			}else if($g==3){
				$x3[$i]=$counthour;
			}else if($g==4){
				$x4[$i]=$counthour;
			}
										
			$rentangwkt=$rentangwkt - $row['h'.$g];
		}
	
		$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".($tblhist==1?$fieldhist['astekcalc']:$r['astekcalc'])."'"
				;
		$query2="select * from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".($tblhist==1?$fieldhist['astekcalc']:$r['astekcalc
				'])."'";
		
		$mystm2=sql_query($query, $query2);
		$rstm2=sql_fetch_array($mystm2);
		if($rstm2){
			$otrmonthly=explode("/",$rstm2['otrmonthly']);
			$otrdaily=explode("/",$rstm2['otrdaily']);

			if (strtolower($rstm2['jsostekbase'])=="grade/level"){
				$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='".($tblhist==1?$fieldhist['empgrade']:$r['empgrade'
				])."'";
				$query2="select * from [hr_pay].[dbo].[tbpaygradea] where [gradea]='".($tblhist==1?$fieldhist['empgrade']:$r[
				'empgrade'])."'";
				$exec=sql_query($query, $query2);
				$r2=sql_fetch_array($exec);
				
				if(strtolower(($tblhist==1?$fieldhist['empcatid']:$r["empcatid"])) == "1,monthly"){
					$gttlot=round((($counthour * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval(decrypt($r2[
					'gradea'])));
					
				}else if(strtolower(($tblhist==1?$fieldhist['empcatid']:$r["empcatid"])) == "2,daily"){
					$gttlot=round($counthour * ((floatval(decrypt($r2['gradea'])) / floatval($otrdaily[0])) / floatval($otrdaily[
					1])));
				}
			}else{	

				if(strtolower(($tblhist==1?$fieldhist['empcatid']:$r["empcatid"])) == "1,monthly"){
					$gttlot=round((($salarys + $TMA) / floatval($otrmonthly[1])) * $counthour);
				}else if(strtolower(($tblhist==1?$fieldhist['empcatid']:$r["empcatid"])) == "2,daily"){
					$gttlot=round($counthour * ($slyemp / floatval($otrdaily[1])));
				}
			}
		} else {
			$gttlot=0;
		}
	}
	
	function OTView($prj, $OT, $DT, $KET, $ID, $SITE){
		global $r;global $row;global $gttlot;global $countWork;global $rentangwkt;global $slyemp;global $fixamount; global 
		$bsdamount;
		
		if($KET==0){
			$KET=strtolower(date("l", strtotime($DT)));
			$keth=0;
		}else if($KET==1){
			$KET=strtolower(date("l", strtotime($DT)));
			$keth=1;
		}else if($KET==2){
			$KET="holiday";
			$keth=1;
		}
		
		$query="select * from `hr_pay`.`tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";	
		$query2="select * from [hr_pay].[dbo].[tbpayovertma] where [otday]='$KET' and [payotid]='$r[otid]'";			

		$exec=sql_query($query, $query2);
		$row=sql_fetch_array($exec);
		if($row){
			OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
		}else{	
			if($keth==1){
				$KET="holiday";
				$query="select * from `hr_pay`.`tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$query2="select * from [hr_pay].[dbo].[tbpayovertma] where [otday]='$KET' and [payotid]='$r[otid]'";
				$exec=sql_query($query, $query2);
				$row=sql_fetch_array($exec);
				if($row){
					OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
				}else{
					$KET="everyday";
					$query="select * from `hr_pay`.`tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
					$query2="select * from [hr_pay].[dbo].[tbpayovertma] where [otday]='$KET' and [payotid]='$r[otid]'";
					$exec=sql_query($query, $query2);
					$row=sql_fetch_array($exec);
					if($row){
						OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
					}
				}
			}else if($keth!=1){
				$KET="everyday";
				$query="select * from `hr_pay`.`tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$query2="select * from [hr_pay].[dbo].[tbpayovertma] where [otday]='$KET' and [payotid]='$r[otid]'";
				$exec=sql_query($query, $query2);
				$row=sql_fetch_array($exec);
				if($row){
					OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
				}
			}
		}
	}
	
	function payReimburse(){
		
	}
	
	function Pembulatan1000($angka,$rounding){
		$kelipatan = $rounding;
	   	if ($angka!=0){
		   $sisa = $angka % $kelipatan;
	   	}else{
		   $sisa=0;
	   	}
	   
	   	$hasilBulat = $angka - $sisa;
	  	floor($hasilBulat);
	  
	 	return $hasilBulat;
	} 
	
	function premi(){
		
	}
	
	function rapelSalary(){
		
	}
	
	function reimburse(){
		global $r;global $datepicker;global $datepicker2;global $h;global $desc;global $amount;global $descP;
		global $display;
		
		$WHERE=" where `empid` = '".$r["empid"]."' and `date_treat` between '$datepicker' AND '$datepicker2' AND ";
		$WHERE.="`approved` = 'c' order by `stmnt` ASC";
		$WHERE2=" where [empid] = '".$r["empid"]."' and [date_treat] between '$datepicker' AND '$datepicker2' AND ";
		$WHERE2.="[approved] = 'c' order by [stmnt] ASC";
		
		$statement="";
		$query="SELECT `stmnt`, `ttl_amount`, `empid`,`date_treat`,`approved` FROM `hr_pay`.`tbpayreimbursea`".$WHERE;
		$query2="SELECT [stmnt], [ttl_amount],[empid],[date_treat],[approved] FROM [hr_pay].[dbo].[tbpayreimbursea]".$WHERE2;
		
		$exec=sql_query($query, $query2);
		while($row=sql_fetch_array($exec)){
			if(!empty($row['stmnt'])){
				if(strtolower($statement) != strtolower($row['stmnt'])){
					$h++;
					
					$desc[$h]="Reimburse ".ucfirst($row['stmnt']);
					$amount[$h]+=$row['ttl_amount'];
					$descP.="+";
					$display.="c";
					$statement=$row['stmnt'];
				}
					
				if(strtolower($row["process"])=='u'){
					$query="UPDATE `hr_pay`.`tbpayreimbursea` set `processed` = 'c', `date_pay` = '$datepicker2'".$WHERE;
					sql_query($query);
				}
			}
		}	
	}
	
	function salary(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $inctx;
		global $incth;global $inctxth;global $dectx;global $decun;global $salary;global $datepicker;
		global $datepicker2;global $countWork;global $twork;global $salarys;global $category;global $process;
		global $start1_daily;global $from_month;global $from_years;global $slyemp;global $WHERESQL;global $descP;
		global $display;global $WHERESQL2;  global $workemployee; global $idjamsostek; global $countWork; global $periode;
		global $tblhist; global $fieldhist; global $username;global $fixamount; global $amounttrans; global $TMA;
		
		TMA();
		
		$twork=0;
		$processtax=0;
		$desc[$h]=$r2['desc'.$i];
		$username=getMyCookies("keico_username");
		
		$WHERESQL2=convert_query($WHERESQL, 1);
		
		if(strtolower($category) == "2,daily"){
			if(substr(strtolower(($tblhist==1?$fieldhist["titleid"]:$r["titleid"])), 0, 7) == "dlv-drv" || substr(strtolower((
			$tblhist==1?$fieldhist["titleid"]:$r["titleid"])), 0, 7) == "dlv-hlp"){
				$query="SELECT COUNT(`empid`) AS ttl FROM `hr_tas`.`tythlytsa` WHERE (`timein` <> '' OR `timeout` <> ''".
				$WHERESQL.") ";
				$query.="AND `empid` = '".($tblhist==1?$fieldhist["empid"]:$r["empid"])."' AND (`datem` BETWEEN '$datepicker' AND
						 '$datepicker2')";
				
				$query2="SELECT COUNT([empid]) AS [ttl] FROM [hr_tas].[dbo].[tbamonthlytsa] WHERE ([timein] <> '' OR [timeout] <>
				 		''".$WHERESQL2.") ";
				$query2.="AND [empid] = '".($tblhist==1?$fieldhist["empid"]:$r["empid"])."' AND ([datem] BETWEEN '$datepicker' 
						AND '$datepicker2')";
			}else{
				$query="SELECT COUNT(`empid`) AS ttl FROM `hr_tas`.`tbamonthlytsa` WHERE (`timein` <> '' OR `timeout` <> ''".
				$WHERESQL.") ";
				$query.=" AND `shiftid`<>'nw' AND `empid` = '".($tblhist==1?$fieldhist["empid"]:$r["empid"])."' AND (`datem` 
						BETWEEN '$datepicker' ";//nw tidak dianggap
				$query.="AND '$datepicker2')";
				
				$query2="SELECT COUNT([empid]) AS [ttl] FROM [hr_tas].[dbo].[tbamonthlytsa] WHERE ([timein] <> '' OR [timeout] <>
				 		''".$WHERESQL2.") ";
				$query2.=" AND [shiftid]<>'nw' AND [empid] = '".($tblhist==1?$fieldhist["empid"]:$r["empid"])."' AND ([datem] 
						BETWEEN '$datepicker' ";//nw tidak dianggap
				$query2.="AND '$datepicker2')";
			}
			
			$query.=" AND `username`='$username'";
			$query2.=" AND [username]='$username'";
			$datef = mktime(0,0,0,(int) substr($datepicker,5,2)+0,(int)substr($datepicker,8,2)-1,substr($datepicker,0,4));
			$datee = mktime(0,0,0,(int)substr($datepicker2,5,2)+0,(int)substr($datepicker2,8,2)+0,substr($datepicker2,0,4));
			$difference = $datee-$datef; 	
			$daysago1 = floor($difference /60/60/24); //Calculates Days Old	
			$boldays=15-$daysago1;
			$exec=sql_query($query, $query2);
			$row=sql_fetch_array($exec);
			
			$workemployee=floatval($row["ttl"]);
			//cek ke employee apakah attendance di ignore?
			$str="SELECT `empid`, `bolattendance` from `hr_emp`.`tbempinfa` WHERE `empid`='".$r["empid"]."'";
			$sql=sql_query($str);
			$rc=sql_fetch_array($sql);
			if ($rc){
				if (strtolower(($tblhist==1?$fieldhist["bolattendance"]:$rc['bolattendance']))=="1,yes"){
					$workemployee=15;				
				}else{
					//berlaku untuk supir kenek
					if(substr(strtolower(($tblhist==1?$fieldhist["titleid"]:$r["titleid"])), 0, 7) == "dlv-drv" || substr(
					strtolower(($tblhist==1?$fieldhist["titleid"]:$r["titleid"])), 0, 7) == "dlv-hlp"){
						$workemployee=$workemployee+($boldays);
					}
				}
			}		
			
			if(!empty($countWork)){
				$amount[$h]=pembulatan(round(($salary / $countWork) * $workemployee));
			}else{
				$amount[$h]=0;	
			}		
			
			if($periode==2){
				//untuk periode 2 jumlah dari gaji sebelumnya ditambah dengan gaji yang sekarang berjalan
				$processtax=1;				
				$datefr=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				//cek data gaji yang sebelumnya
				$str="SELECT `empid`, `datefr`, `amount1` FROM `hr_pay`.`tbpayprocessa` where `empid`='".$r["empid"]."' and 
						`datefr`='$datefr'";
				$mys=sql_query($str);
				$ff=sql_fetch_array($mys);
				$summary=pembulatan(round(decrypt($ff['amount1'])+$amount[$h]));
			}
		}else{
			$processtax=1;
			
			$query="select COUNT(`empid`) AS `ttl` FROM `hr_tas`.`tbamonthlytsa` WHERE (`remark`='record not found'".$WHERESQL.")
					";
			$query.="AND (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `empid` = '".$r["empid"]."'";
			$query.=" and `username`='$username'";
			//echo $query;
			$query2="select COUNT([empid]) AS [ttl] FROM [hr_tas].[dbo].[tbamonthlytsa] WHERE ([remark]='record not found'".
					$WHERESQL2.") ";
			$query2.="AND ([datem] BETWEEN '$datepicker' AND '$datepicker2') AND [empid] = '".$r["empid"]."'";
			$query2.=" and [username]='$username'";
			
			
			$exec=sql_query($query, $query2);
			$row=sql_fetch_array($exec);
			$notpresent=floatval($row["ttl"]);
			
			//cek ke employee apakah attendance di ignore?
			if (strtolower(($tblhist==1?$fieldhist["bolattendance"]:$r['bolattendance']))=="1,yes"){					
				$notpresent=0;
				$workemployee=$countWork;				
			}else{				
				$workemployee=$countWork-$notpresent;
			}
			
			
			$amount[$h]=pembulatan($salary);
			$salarys=$amount[$h];
			$summary=$salarys;
			
			//latefines();
			
			if($notpresent > 0){
				$deducsalary=round($TMA * $notpresent);
				if($deducsalary > 0){
					$h++;
					$desc[$h]="Potongan Absen";
					$descP.="-";
					$amount[$h]=pembulatan($deducsalary);
					$summary=$summary - $amount[$h];	
					$display.="c";
				}
			}
		}		
		
		if($processtax==1) getTxnThnD($summary);
	}
	
	
	
	function serviceAllw(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $countWork;global $hiredate;global $statement;global $arrMasakerja;global $arrMasakerjaData;
		global $kerja_datefr;global $kerja_datetl;global $kerja_amount;
		
		$Group_Masa=$r['masakerja_allw'];
		$Group_pay=$r['paygrpid'];
		
		$desc[$h]=$r2['desc'.$i];
		$statement[$h]=$r2['stmnt'.$i];
		$amount[$h]=0;
		$tunjangan_masakerja=0;
		if(!empty($Group_Masa) && $datepicker < $r['resigndate']){
			Kerja_Data($Group_Masa,$datepicker2);
			if(!empty($kerja_datefr)){
					
				// Cek Apakah Sudah bekerja >=1 tahun
				$selisih=abs(strtotime($datepicker2) - strtotime($hiredate));
				$year=floor($selisih / (365 * 60 * 60 * 24));
				$month=floor($selisih /(30 * 60 * 60 * 24));
				
				// variabel untuk menghitung besar perkalian tunjangan jabatan
				$bulan_hire=substr($hiredate,5,2);
				$tgl_hire=substr($hiredate,8,2);
				$tahun_hire=substr($hiredate,0,4);
				$start=date("Y-m-d",mktime(0,0,0,$bulan_hire,$tgl_hire,$tahun_hire + 1));
				$beda=abs(strtotime($datepicker2) - strtotime($start));
				$bulan6ke=round(($beda / (6 * 30 * 60 * 60 * 24)));
				$next_month=($bulan6ke * 6) +$bulan_hire;
				$THN=date("Y-m-d",mktime(0,0,0,$next_month,$tgl_hire,$tahun_hire + 1));
				
				if($THN<=$datepicker2){
					$bulan6ke=$bulan6ke+1;
				}else {
					$bulan6ke=$bulan6ke;
				}
				
				if($datepicker >=$kerja_datefr && $datepicker2 <=$kerja_datetl) {
					if ($year >= 1){
						$tunjangan_masakerja=($year * decrypt($kerja_amount) ) ;//+ $tambah;
					}
					
					$amount[$h]=$tunjangan_masakerja;
					$summary=$amount[$h];
					getTxnThnD($summary);
				}
				
			}
		}
	}		
	
	function shiftAllw(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $countWork;global $hiredate;global $hiredate;global $username;global $statement;
		global $Jadwal_day;global $Jadwal_fixamount;global $Jadwal_month;global $Jadwal_num;global $Jadwal_shift;
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;
		global $Arrleave;global $ArrleaveData;global $leave_desc;global $leave_max;global $leave_reduce;
		global $leave_present;
		
		$Group_Shift=$r['shift_allw'];
		$Group_pay=$r['paygrpid'];
			
		if($r['resign_aktif']=='c'){$resigndate=date("Y-m-d",mktime(0,0,0,12,31,substr($datepicker,0,4)+1));}else {$resigndate=$r
		['resigndate'];}
		
		
		$desc[$h]=$r2['desc'.$i];
		$statement[$h]=$r2['stmnt'.$i];
		if(!empty($Group_Shift)){
			
			$tunjangan_jadwal=0;
			ArrJadwal($Group_Shift,$datepicker2);
			if($Jadwal_num > 0){
				
				$where="where `datem` between '$datepicker' and '$datepicker2' and `empid`='".$r['empid']."' 
						 AND `username`='$username'";
				$where2="where [datem] between '$datepicker' and '$datepicker2' and [empid]='".$r['empid']."' 
						 AND [username]='$username'";
				monthlytsa($where, $where2);
				
				$nominal=0;
				for($j=1;$j<=count($monthlytsa_date);$j++){
					$dump=0;
					if($monthlytsa_workday[$j]==0){
						$find=array_search($monthlytsa_shiftid[$j],$Jadwal_shift);
						
						if($find){							
							if($monthlytsa_date[$j] >= $r['hiredate'] && $monthlytsa_date[$j] <= $resigndate){								
								if($monthlytsa_in[$j] !="" &&  $monthlytsa_out[$j] !=""){									
									$dump=decrypt($Jadwal_fixamount[$find]);									
								}
							}
						}
					}
					
					$tunjangan_jadwal+=$dump;
				}
								
				$amount[$h]=$tunjangan_jadwal;
			
			}else {
				$amount[$h]=0;
			}
				
		}else {
			$amount[$h]=0;
		}
		$summary=$amount[$h];
		getTxnThnD($summary);
		
	}
	
	function spmi(){
		
	}
	
	function rateTax(){
		global $h;global $pkp;global $ypph;global $mpph;global $mpphnow;global $pphpaid;global $pph21monthly;
		global $r3;global $month_now;global $pphdesc;global $monthminus;global $salary; global $npwp; global $taxarea;
		global $pkpnormal; global $ynpph; global $pph21npwp; global $tblhist; global $fieldhist; global $calc_periode;
		$pkp2=$pkp;	
		$pkpn=$pkpnormal;

		$pphpaid=0;
		$pph21monthly=0;
		for($t=1;$t<=5;$t++){
			if ($pkp2<=0){
				break;			
			}else if ($r3['rate'.$t.'limit'] >= $pkp2){			
				$ypph=round(($pkp2 * ($r3['percrate'.$t] / 100))) + $ypph;
			}else{
				$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;
			}
			$pkp2=$pkp2 - $r3['rate'.$t.'limit'];
			
			
			if ($pkpn<=0){
				break;			
			}else if ($r3['rate'.$t.'limit'] >= $pkpn){
				$ynpph=round(($pkpn * ($r3['percrate'.$t] / 100))) + $ynpph;				
			}else{
				
				$ynpph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ynpph;
			}	
			$pkpn=$pkpn - $r3['rate'.$t.'limit'];
		}		
		$scalemonth=$month_now;
		if($calc_periode==0){
			$calc_periode=1;
		}
	
		
		$mpphnow=round($ypph * (($scalemonth) / $calc_periode));
		$pph21monthly=(round($mpphnow-$mpph));
		$pphpaid=$mpph;
		
		$pph21npwp=($pph21monthly);
		
		//edit by toto
		//untuk yang NON NPWP maka perkaliannya beda
		if ($npwp==""){			
			$query="select * from `hr_pay`.`tbpayparama` where `taxarea`='".$taxarea."' limit 1";
			$query2="select TOP 1 [percnonnpwp] from [hr_pay].[dbo].[tbpayparama] where [taxarea]='".$taxarea."'";
			$mysql=sql_query($query, $query2);	
			$rnpwp=sql_fetch_array($mysql);
			$pph21monthly=(($rnpwp['percnonnpwp']/100) * ($pph21monthly));			
		}//endif npwp
	}
	
	function technique(){
		
	}
	
	function thr(){
		global $h;global $leveltrk;global $desc;global $amount;global $i;global $from_date;global $from_month;global $from_years;
		global $to_date;global $to_month;global $to_years;global $datepicker;global $datepicker2;global $r;global $r2;
		global $r3;global $ranges;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $process;global $start1_daily;global $from_month;global $from_years; global $separate_slip; global $flagthr;
		global $tblhist; global $fieldhist;
		
		$desc[$h]=$r2['desc'.$i];		
		$amount[$h]=0;		
		$query="select * from `hr_pay`.`tbpaythra` where `thrgrp`='".$r['paythrid']."' and `datepay` between ";
		$query.="'$datepicker' and '$datepicker2'";
		$query2="select * from [hr_pay].[tbpaythra] where [thrgrp]='".$r['paythrid']."' and [datepay] between ";
		$query2.="'$datepicker' and '$datepicker2'";

		$mysql4=sql_query($query, $query2);
		while($r4=sql_fetch_array($mysql4)){
			$query="select * from `hr_pay`.`tbpaymultithra` where `thrgrp`='".$r['paythrid']."' and 
					`datepay`='".$r4['datepay']."'";	

			$mysql3=sql_query($query);
			$r3=sql_fetch_array($mysql3);
			if ($r3){
				
				if ($r3['fixthr']=="c"){
					$amount[$h]=decrypt($r3['fixamount']);
				}else{
					$dumpsalary=array();
					
					$date1=$r['hiredate'];
					$date2=date("Y-m-d");
					$diff = abs(strtotime($date2) - strtotime($date1));

					$years = floor($diff / (365*60*60*24));
					$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));

					for($th=1; $th<= 15; $th++){						
						if($r3['enddate'.$th] == "") break;
						
						if(($years < floatval($r3['enddate'.$th])) || ($r3['enddate'.$th] == "~")){
							$dumpsalary=@explode("x", strtolower($r3['multiply'.$th]));
							$flagthr=1;
							if(strtolower(substr($dumpsalary[0], 0, 1)) == "p"){
								$thr=round(($months / 12) * $salary);	
							}else{
								$thr=round(($salary) * floatval($dumpsalary[0]));	
							}	
						
							break;
						}
					}
					
					$amount[$h]=$thr;
				}
			}			
			break;
		}
		
		if ($separate_slip=='2,No' && $process==1)getTxnThnD($amount[$h]);
	}
	
	function TMA(){
		global $r; global $TMA; global $datepicker; global $datepicker2;
		
		$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, `ottrans` from 
				`hr_pay`.`tbpaymeala` where `mealgrp`='".$r['lunchid']."' and `datefr` <='$datepicker' and 
				`datetl` >='$datepicker2'";	
		$mys = sql_query($query);
		$r3 = sql_fetch_array($mys);
		$amountmeal = decrypt($r3['fixamount']); 
		
		$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, `ottrans` from 
			`hr_pay`.`tbpaytransa` where `transgrp`='".$r['transid']."' and `datefr` <='$datepicker' and 
			`datetl` >='$datepicker2'";	
		$mys = sql_query($query);
		$r3 = sql_fetch_array($mys);				
		$amounttrans = decrypt($r3['fixamount']); 		
		
		$query="select * from `hr_pay`.`tbpayattendance` where `transgrp` = '".$r['attendance_allw']."' and `datefr` 
			<='$datepicker' and `datetl` >='$datepicker2' order by `datefr`";
		$mys = sql_query($query);
		$r3 = sql_fetch_array($mys);
		$amountattend = decrypt($r3['fixamount']); 
		$TMA = $amountattend + $amountmeal + $amounttrans;	
//		echo $amountattend ."+". $amountmeal." + ".$amounttrans."<br>";	
	}
	
	function training() {
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $countWork;global $hiredate;global $hiredate;global $statement;global $username;global $Training_fixamount;global 
		$Training_num;global $Tra_Emp;/* global monthlytsa()*/global $monthlytsa_leave;global $monthlytsa_date;global 
		$monthlytsa_shiftid; global $monthlytsa_in;global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;
		
		if($r['resign_aktif']=='c'){$resigndate=date("Y-m-d",mktime(0,0,0,12,31,substr($datepicker,0,4)+1));}else {$resigndate=$r
		['resigndate'];}
		
		
		if($datepicker2 > $r['hiredate'] && $datepicker < $resigndate){
			$Group_Jabat=$r['training_allw'];
			
		
			$tunjangan_jabatan=0;
			$desc[$h]=$r2['desc'.$i];
			$statement[$h]=$r2['stmnt'.$i];
			if(!empty($Group_Jabat)){
				ArrTraining($Group_Jabat,$datepicker2);
				TrainingEmp($r['empid'],$datepicker,$datepicker2);
				$nominal=0;
				if($Training_num > 0){
					$where="where `datem` between '$datepicker' and '$datepicker2' and `empid`='".$r['empid']."' 
							AND `username`='$username'";
					$where2="where [datem] between '$datepicker' and '$datepicker2' and [empid]='".$r['empid']."' 
							AND [username]='$username'";
					monthlytsa($where, $where2);
					$yes=0;
					if(!empty($monthlytsa_date)){
						for($j=1;$j<=count($monthlytsa_date);$j++){
							if($monthlytsa_date[$j] <= $r['resigndate']){
								if(($monthlytsa_in[$j]!="" ||  $monthlytsa_out[$j]!="") and $monthlytsa_leave[$j]=="" 
								and strtolower($monthlytsa_workday[$j])!="0"){
									$Cari=@array_search($monthlytsa_date[$j],$Tra_Emp);
									if($Cari){
										$yes++;
									}
									
								}
							}
							
						}
					}
					if($yes >0){
						$amount[$h]=$yes * decrypt($Training_fixamount);	
					}
				}
			}
			$summary=$amount[$h];
			getTxnThnD($summary);
		}
	}
	
	function transDeduction(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc; global $work;
		global $mealAllw; global $notwork;
		
		$desc[$h]=$r2['desc'.$i];	
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {	
			$deduct=round($mealAllw / $countWork);
			$amount[$h]=$deduct * $work;
		}		
		
		getTxnThnD($amount[$h]);
	}
		
	function transport(){
		global $h;global $r;global $r2;global $leveltrk;global $desc;global $amount;global $i;global $from_date;
		global $from_month;global $from_years;global $to_date;global $to_month;global $to_years;global $datepicker;
		global $datepicker2;global $inctx;global $incth;global $inctxth;global $dectx;global $decun;global $salary;
		global $statement;global $hiredate;global $YES_Transport; global $leave_present;
		global $Arrleave;global $ArrleaveData;global $leave_desc;global $leave_max;global $leave_reduce;
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;global $month_drive;
		global $transAllw;
				
		$username=getMyCookies("keico_username");
		$desc[$h]=$r2['desc'.$i];	
		
		if($r2["amount" . $i] > 0){
			$amount[$h]=$r2['amount'.$i];
		} else {		
			$Group_pay=$r['paygrpid'];
			$Group_Transport=$r['transid'];
			$YES_Transport=0;
			
			if($r['resign_aktif'] == 'c'){
				$resigndate=date("Y-m-d",mktime(0, 0, 0, 12, 31, substr($datepicker,0,4) + 1));
			} else {
				$resigndate=$r['resigndate'];
			}
			
			if(!empty($Group_Transport)){			
				if(strtolower($r['bolattendance'])=='2,no') {			 
					$statement[$h]=$r2['stmnt'.$i];
					$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, `ottrans` from 
							`hr_pay`.`tbpaytransa` where `transgrp`='".$Group_Transport."' and `datefr` <='$datepicker' and 
							`datetl` >='$datepicker2'";
					$query2="select [based], [basedamount], [fixmonth], [fixamount], [otamountday], [ottrans] from 
							[hr_pay].[dbo].[tbpaytransa] where [transgrp]='".$Group_Transport."' and [datefr] <='$datepicker' 
							and [datetl] >='$datepicker2'";
					
					$mysql3=sql_query($query, $query2);
					$r3=sql_fetch_array($mysql3);
					
					if ($r3){	
						$sql="SELECT `masuk`, `tot_overtime` FROM `hr_rpt`.`rep_sum_daily` where empid='$r[empid]'";
						
						$qry=sql_query($sql);
						$datar=sql_fetch_array($qry);
						if($r3["fixmonth"] == "c"):
							$fixamount=floatval(decrypt($r3["fixamount"]));
							$bsdamount=0;
						elseif($r3["based"] == "c"):
							$fixamount=0;
							
							$jmasuk=$datar["masuk"];
							$bsdamount=floatval(decrypt($r3['basedamount'])) * $jmasuk;
						endif;
						
						if($r3["ottrans"] == "c"):
							$otamount=0;
						endif;
						
						// tot_overtime di function_processa belom dapet
						// hitung uang makan karena overtime belom dibuat
						
						$amount[$h]=$bsdamount + $otamount + $fixamount;
						   
						$summary=$amount[$h];
					}		
				}else {
					 $desc[$h]=$r2['desc'.$i];
					 $statement[$h]=$r2['stmnt'.$i];
					 $amount[$h]=0;
					 $summary=$amount[$h];
				}			
			} else {
				 $desc[$h]=$r2['desc'.$i];
				 $statement[$h]=$r2['stmnt'.$i];
				 $amount[$h]=0;
				 $summary=$amount[$h];
			}			
		}
		
		$transAllw=$amount[$h];
		
		getTxnThnD($summary);
	}// end function transport
		
	function union(){
		
	}
		
	function unionMarket(){
		
	}
	
	function unpaidLeave(){
		
	}	