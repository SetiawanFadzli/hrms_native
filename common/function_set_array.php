<?php
function Array_Leave(){
	global $Arrleave;global $ArrleaveData;
	
	$int=0;
	$myquery="select * from `hr_atts`.`tbtleavea`";
	$myquery2="select * from [hr_atts].[dbo].[tbtleavea]";
	$execute=sql_query($myquery, $myquery2);
	while($sql=sql_fetch_array($execute)){
		$int++;
		$kode=$sql['leaveid'].",".$sql['leavename'];
		$Arrleave[$int]=$kode."^_^".$sql['leveltrk'];
		$ArrleaveData[$int]=$sql['maxday']."^_^".$sql['reduceleave']."^_^".$sql['present'];
		for($l=1;$l<=35;$l++){
			$ArrleaveData[$int].="^_^".$sql['desc'.$l];
		}
	}
}

function Leave_Data($data,$data1){
	global $Arrleave;global $ArrleaveData;global $leave_desc;global $leave_max;global $leave_reduce;global $leave_present;
	
	if(count($Arrleave) > 0){
		$find=array_search($data."^_^".$data1,$Arrleave);
		if ($find){
			$value=explode("^_^",$ArrleaveData[$find]);
			$leave_max=$value[0];
			$leave_reduce=$value[1];
			$leave_present=$value[2];
			for($k=1;$k<=35;$k++){
				$leave_desc[$k]=$value[$k+2];
			}
		}
		
	}
}

function monthlytsa($data, $data2=""){
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_project;
		global $monthlytsa_overtime;global $monthlytsa_workday;global $monthlytsa_late;global $monthlytsa_dateout;
		global $month_drive;
		
		$intmonthly=0;
		if(empty($data2)):
			$query="select `leaveid`, `datem`, `shiftid`, `timein`, `timeout`, `overtime`, `work_day`, `late`, 
					`projectid`, `datem_out`, `driving` from `hr_tas`.`tbamonthlytsa` ".$data;
			$mysql=sql_query($query);
		else:
			$query="select `leaveid`, `datem`, `shiftid`, `timein`, `timeout`, `overtime`, `work_day`, `late`, 
					`projectid`, `datem_out`, `driving` from [hr_tas].[dbo].[tbamonthlytsa] ".$data2;
			$mysql=sql_query($query, $query2);
		endif;
		
		while($sql=sql_fetch_array($mysql)){
			$intmonthly++;
			$monthlytsa_leave[$intmonthly]=$sql['leaveid'];
			$monthlytsa_date[$intmonthly]=$sql['datem'];
			$monthlytsa_shiftid[$intmonthly]=$sql['shiftid']; 
			$monthlytsa_in[$intmonthly]=$sql['timein']; 
			$monthlytsa_out[$intmonthly]=$sql['timeout']; 
			$monthlytsa_overtime[$intmonthly]=$sql['overtime']; 
			$monthlytsa_workday[$intmonthly]=$sql['work_day'];
			$monthlytsa_late[$intmonthly]=$sql['late']; 
			$monthlytsa_project[$intmonthly]=$sql['projectid'];
			$monthlytsa_dateout[$intmonthly]=$sql['datem_out'];
			$month_drive[$intmonthly]=$sql['driving'];			
		 }		
	}
	
	function Kerja_Data($data,$data1){
		global $arrMasakerja;global $arrMasakerjaData;global $kerja_datefr;global $kerja_datetl;global $kerja_amount;
		
		$query="select `amount`, `datefr`, `datetl` from `hr_pay`.`tbpaymasakerja` where `tenuregrp`='$data' and 
				('$data1' between `datefr` and `datetl`) order by `datefr` desc limit 1";
		$mysql=sql_query($query);
		$any=sql_num_rows($mysql);
		if($any > 0){
			while($ada=sql_fetch_array($mysql)){
				$kerja_amount=$ada['amount'];
				$kerja_datefr=$ada['datefr'];
				$kerja_datetl=$ada['datetl'];
			}
		}
	}
	
	function ArrTehnik($data,$data1){
		global $Tehnik_fixamount;global $Tehnik_desc;global $Tehnik_num;
		
		$myquery="select `fixamount` from `hr_pay`.`tbpaytehnik` where `tehnikgrp`='$data' and ('$data1' between `datefr` 
				  and `datetl`) order by `datefr` desc Limit 1";
		
		$execute=sql_query($myquery);
		$Tehnik_num=sql_num_rows($execute);
		while($ada=sql_fetch_array($execute)){
			$Tehnik_fixamount=$ada['fixamount'];
		}
	}
	
	function ArrTraining($data,$data1){
		global $Training_fixamount;global $Training_num;
		
		$myquery="select `fixamount` from `hr_pay`.`tbpaytraining` where `traininggrp`='$data' and ('$data1' between `datefr` 
				  and `datetl`) Limit 1";
		$execute=sql_query($myquery); 
		$Training_num=sql_num_rows($execute);
		while($ada=sql_fetch_array($execute)){
			$Training_fixamount=$ada['fixamount'];
		}		
	}
	
	function TrainingEmp($data,$data1,$data2){
		global $Tra_Emp;
		
		$Int_Q=0;
		$Qry_Emp="select `attende`, `chkarr`, `datet` from `hr_tra`.`tbtraattsa` where `datet` between '$data1' and 
				 '$data2' order by `datet` asc";
		$Pro_Emp=sql_query($Qry_Emp);
		while($Ada=sql_fetch_array($Pro_Emp)){
			$Dt_Att=strstr($Ada['attendee'],",");
			if($Dt_Att){
				$DT_Attend=explode(",",$Ada['attendee']);
				$CK_Attend=explode(",",$Ada['chkarr']);
			}else {
				$DT_Attend[0]=$Ada['attendee'];
				$CK_Attend[0]=$Ada['chkarr'];
			}
			$Cek=array_search($data,$DT_Attend);
			if($Cek){
				if(strtolower($CK_Attend[$Cek])=='c'){
					$Int_Q++;
					$Tra_Emp[$Int_Q]=$Ada['datet'];
				}
			}
		}
	}
	
	function ArrJadwal($data,$data1){
		global $Jadwal_day;global $Jadwal_fixamount;global $Jadwal_month;global $Jadwal_num;global $Jadwal_shift;
		
		$int=0;
		$myquery="select `baseday`, `fixamount`, `basemonth`, `category` from `hr_pay`.`tbpayshift` where 
				 `shiftpaygrp`='$data' and ('$data1' between `datefr` and `datetl`)";
		
		$execute=sql_query($myquery);
		$Jadwal_num=sql_num_rows($execute);
		while($ada=sql_fetch_array($execute)){
			$int++;
			$Jadwal_day[$int]=$ada['baseday'];
			$Jadwal_fixamount[$int]=$ada['fixamount'];
			$Jadwal_month[$int]=$ada['basemonth'];
			$Jadwal_shift[$int]=$ada['category'];
		}
	}
	
	function ArrSusu($data,$data1){		
		global $susu_amount;global $susu_num;
		
		$myquery="select `amount` from `hr_pay`.`tbpaymilk` where `milkgrp`='$data' and ('$data1' between `datefr` 
				  and `datetl`) limit 1";
		$proses=sql_query($myquery);
		$susu_num=sql_num_rows($proses);
		
		while($ada=sql_fetch_array($proses)){
			$susu_amount=$ada['amount'];
		}
	}
	
	function ArrSPSI($data2){
		global $SPSI_amount;global $SPSI_num;
		
		$query="select `amount` from `hr_pay`.`tbpayspsi` where '$data2' between `datefr` and `datetl` order by `datetl` desc limit 1";
		
		$mysql=sql_query($query);
		$SPSI_num=sql_num_rows($mysql);
		while($ada=sql_fetch_array($mysql)){
			$SPSI_amount=$ada['amount'];
		}
	}
	
	function Arrkoperasi($data){
		global $koperasi_amount;global $koperasi_num;global $Iuran;
		
		$int=0;
		$query="select `amount`, `iuran` from `hr_pay`.`tbpaykoperasi` where '$data' between `datefr` and `datetl` order by `updated`, `datetl`";
		
		$mysql=sql_query($query);
		$koperasi_num=sql_num_rows($mysql);
		while($ada=sql_fetch_array($mysql)){
			$int++;
			$koperasi_amount[$int]=$ada['amount'];
			$Iuran[$int]=$ada['iuran'];
		}
	}
	
	function ArrLongshift($data,$data1){
		global $Long_num;global $Long_amount;global $long_day;global $Long_month;
		
		$query="select `fixamount`, `baseday`, `basemonth` from `hr_pay`.`tbpaylongshift` where `longshiftgrp`='$data' and 
				('$data1' between `datefr` and `datetl`) Limit 1";
		$execute=sql_query($query);
		$Long_num=sql_num_rows($execute);
		while($ada=sql_fetch_array($execute)){
			$Long_amount=$ada['fixamount'];
			$long_day=$ada['baseday'];
			$Long_month=$ada['basemonth'];
		}
	}
	
	function Ramadhan($data){
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		
		$query="select `datefr`, `datetl`, `paidnonmuslim` from `hr_atts`.`tbtramadhan` where `year` ='$data' Limit 1";
		$query2="select TOP 1 [datefr], [datetl], [paidnonmuslim] from [hr_atts].[dbo].[tbtramadhan] where [year] ='$data'";
		
		$mysql=sql_query($query, $query2);
		while($ada=sql_fetch_array($mysql)){
			$Ramadhan_awal=$ada['datefr'];
			$Ramadhan_akhir=$ada['datetl'];
			$Ramadhan_nonmuslim=$ada['paidnonmuslim'];
		}
	}
	
	function selisihOT($data,$data1,$data3){
		$hour=explode(":",$data);
		$jam=$hour[0];
		$menit=$hour[1];
		
		$hour1=explode(":",$data1);
		$jam1=$hour1[0];
		$menit1=$hour1[1];
		
		if($jam <= $jam1){
			$l_jam=$jam1 - $jam;
			if($menit <= $menit1){
				$l_jam=$l_jam;
				$minute=$menit1 - $menit;
			}else {
				$l_jam= $l_jam - 1;
				$minute=60 + $menit - $menit1;
			}
		}else {
			$l_jam=24 + $jam1 - $jam;
			if($menit <= $menit1){
				$l_jam=$l_jam;
				$minute=$menit1 - $menit;
			}else {
				$l_jam= $l_jam - 1;
				$minute=60 + $menit - $menit1;
			}
		}
		if($data3=='c'){
			$min=1;
		}else {
			$min=0;
		}
		$lembur=$l_jam + round(($minute / 60),1) - $min;
		
		return $lembur;
	}
	
	function BreakSHF(){
		global $ArrLimitHour1;global $BreakOvr;global $ArrLimitHour2;
		
		$intBreak=0;
		
		$queryBreak="select `limit_hour`, `limit_hour2`, `break` from `hr_atts`.`tbtbreakot` order by `limit_hour` asc";
		$roses=sql_query($queryBreak);
		$ttl=sql_num_rows($roses);
		if($ttl > 0){
			while($ada=sql_fetch_array($roses)){
				$intBreak++;
				$ArrLimitHour1[$intBreak]=$ada['limit_hour'];
				$ArrLimitHour2[$intBreak]=$ada['limit_hour2'];
				$BreakOvr[$intBreak]=$ada['break'];
			}
		}
	}
	
	function BedaTime($data,$data1) {  
		list($h,$m) = explode(":",$data);
		$s1="00";
		$m1=(empty($m))?"00":$m;
		$h1=(empty($h))?"00":$h;
		$dtAwal = mktime($h1,$m1,$s1,date("m"),date("d"),date("Y"));
			
		list($h,$m,$s) = explode(":",$data1);
		$s2="00";
		$m2=(empty($m))?"00":$m;
		$h2=(empty($h))?"00":$h;
		$dtAkhir = mktime($h2,$m2,$s2,date("m"),date("d"),date("Y"));
		$dtSelisih =$dtAkhir-$dtAwal;
		
		$totalmenit=abs($dtSelisih/60);	
		
		return $totalmenit;	
	}

	function FindChangeSchedule($data, $data1, $data2){		
		$myquery="select `new_schedule` from `hr_emp`.`tbempchangesch` where `empid`='$data' and `startdate`='$data1'";
		
		$proses=sql_query($myquery);
		$any=sql_num_rows($proses);
		if($any > 0){
			while($ada=sql_fetch_array($proses)){
				$group=$ada['new_schedule'];
			}
		}else {
			$myquery1="select `new_schedule` from `hr_emp`.`tbempchangesch` where `empid`='$data' and `startdate` < '$data1' order by `startdate` desc limit 1";
			$proses1=sql_query($myquery1);
			$any1=sql_num_rows($proses1);
			if($any1 > 0){
				while($ada1=sql_fetch_array($proses1)){
					$group=$ada1['new_schedule'];
				}
			}else {
				$myquery2="select `old_schedule` from `hr_emp`.`tbempchangesch` where `empid`='$data' order by `startdate` asc limit 1";
				$proses2=sql_query($myquery2);
				$any2=sql_num_rows($proses2);
				if($any2 > 0){
					while($ada2=sql_fetch_array($proses2)){
						$group=$ada2['old_schedule'];
					}
				}else {
					$group=$data2;
				}
			}
			
		}
		
		return $group;		
	}
	
	function FindSalary($data,$data2,$data3,$data4){			
		$GajiBaru=0;
		if(strtolower($data4)=='4,expatriat'){
			$cek_gaji="select `amount` from `hr_pay`.`tbpayexpatriat` where `empid`='$data2' and (`datet` between '$data' 
					   and '$data3') order by `datet` desc limit 1";
			
			$pros_gaji=sql_query($cek_gaji);
			$dpt_gj=sql_fetch_array($pros_gaji);
			if($dpt_gj){
				$GajiBaru=$dpt_gj['amount'];
			}
		} else {
			$query_salary="select `new_salary` from `hr_emp`.`tbemppayhike` where `empid`='$data2' and `validdate` <='$data' 
						   order by `validdate` desc limit 1 ";
			$proses=sql_query($query_salary);
			$Val=sql_num_rows($proses);
			if($Val > 0){
				while($ada=sql_fetch_array($proses)){
					$GajiBaru=$ada['new_salary'];
				}
			}else {
				$query_cek="select `old_salary` from `hr_emp`.`tbemppayhike` where `empid`='$data2' and `validdate` > '$data' 
							order by validdate asc limit 1 ";
				$nemu=sql_query($query_cek);
				$ketemu=sql_num_rows($nemu);
				if($ketemu > 0){
					while($ono=sql_fetch_array($nemu)){
						$GajiBaru=$ono['old_salary'];
					}
				}else {
					$query_salary2="select `salary` from `hr_emp`.`tbempinfa` where `empid`='$data2'";
					$proses2=sql_query($query_salary2);
					while($ada=sql_fetch_array($proses2)){
						$GajiBaru=$ada['salary'];
					}
				}
			}
		}
		
		return $GajiBaru;		
	}
	
	function FindComponent($table,$field,$emp,$tgl){
		$GroupAllowance="";
		
		$query_Group="select `new` from ".$table." where `empid`='$emp' and `datet` <='$tgl' order by datet desc limit 1 ";
		$proses=sql_query($query_Group);
		$Val=sql_num_rows($proses);
		
		if($Val > 0){
			while($ada=sql_fetch_array($proses)){
				$GroupAllowance=$ada['new'];
			}
		} else {
			$query_cek="select `old` from ".$table." where `empid`='$emp' and `datet` > '$tgl'  order by datet asc limit 1 ";
			$nemu=sql_query($query_cek);
			$ketemu=sql_num_rows($nemu);
			if($ketemu > 0){
				while($ono=sql_fetch_array($nemu)){
					$GroupAllowance=$ono['old'];
				}
			} else {
				$query_cek2="select * from `hr_emp`.`tbempinfa` where `empid`='$emp'";
				$proses2=sql_query($query_cek2);
				while($ada=sql_fetch_array($proses2)){
					$GroupAllowance=$ada[$field];
				}
			}
		}
		
		return $GroupAllowance;		
	}
	
	function T_Jabatan($data,$data1){
		$jabatan=0;
		$query="select `fixamount` from `hr_pay`.`tbpayjabatan` where `gradegrp`='$data' and (`datefr` <= '$data1' 
				and `datetl` >='$data1')  order by `datetl` asc  Limit 1";
		
		$execute=sql_query($query);
		$num=sql_num_rows($execute);
		if($num > 0){
			while($ada=sql_fetch_array($execute)){
				$jabatan=decrypt($ada['fixamount']);
			}
		}else {
			$jabatan=0;
		}
		
		return $jabatan;
	}
	
	function T_MasaKerja($data,$data1,$data2){
		$masakerja=0;
		// Cek Apakah Sudah bekerja >=1 tahun
		$selisih=abs(strtotime($data1) - strtotime($data2));
		$year=floor($selisih / (365 * 60 * 60 * 24));
		$month=floor($selisih /(30 * 60 * 60 * 24));
		  
		// variabel untuk menghitung besar perkalian tunjangan jabatan
		$bulan_hire=substr($data2,5,2);
		$tgl_hire=substr($data2,8,2);
		$tahun_hire=substr($data2,0,4);
		$start=date("Y-m-d",mktime(0,0,0,$bulan_hire,$tgl_hire,$tahun_hire + 1));
		$beda=abs(strtotime($data1) - strtotime($start));
		$bulan6ke=round(($beda / (6 * 30 * 60 * 60 * 24)));
		$NEXT=($bulan6ke*6)+$bulan_hire;
		$NEXT_DATE=date("Y-m-d",mktime(0,0,0,$NEXT,$tgl_hire,$tahun_hire+1));
		if($NEXT_DATE<=$data1){
			$bulan6ke=$bulan6ke+1;
		}else {
			$bulan6ke=$bulan6ke;
		}
		  
		$query="select `amount` from `hr_pay`.`tbpaymasakerja` where `tenuregrp`='$data' and 
		 		(`datefr` <= '$data1' and `datetl` >='$data1') order by `datetl` asc Limit 1";
		$proses=sql_query($query);
		$num=sql_num_rows($proses);
		if($num > 0){
			$k=sql_fetch_array($proses);
			if($year >= 1){
				$multiply=explode(".",$bulan6ke);			  
				$masakerja=(decrypt($k['amount']) * $multiply[0]) ;
			}			
		}else {
			$masakerja=0;
		}
		
		return $masakerja;		 
	}
	
	function T_Tehnik($data,$data1){
		$tehnik=0;
		$query="select `fixamount` from `hr_pay`.`tbpaytehnik` where `tehnikgrp`='$data' and 
				(`datefr` <= '$data1' and `datetl` >='$data1') order by `datetl` asc  Limit 1";
		$execute=sql_query($query);
		$num=sql_num_rows($execute);
		if($num > 0){
			while($ada=sql_fetch_array($execute)){
				$tehnik=decrypt($ada['fixamount']);
			}
		}else {
			$tehnik=0;
		}
		
		return $tehnik;
	}
	
	function SPK($data, $data2=""){
		global $SPK_Date;
		
		$intspk=0;
		if(empty($data2)):
			$query="select `datet` from `hr_tas`.`tbaworkordera` ".$data;
			$mysql=sql_query($query);
		else:
			$query="select `datet` from [hr_tas].[dbo].[tbaworkordera] ".$data2;
			$mysql=sql_query($query, $query2);
		endif;
		
		$mysql=sql_query($query);
		while($sql=sql_fetch_array($mysql)){
			$intspk++;
			$SPK_Date[$intspk]=$sql['datet'];			
		 }
	}
	
	function Array_Makan(){
		global $Arr_MealHour;global $Arr_MealDrive;
		
		$int_M=0;
		$myquery="select * from `hr_atts`.`tbtmealramadhan` order by jam asc";
		$execute=sql_query($myquery);
		while($sql=sql_fetch_array($execute)){
			$int_M++;
			$Arr_MealHour[$int_M]=$sql['jam'];
			$Arr_MealDrive[$int_M]=$sql['nondrive'];
		}
	}
?>