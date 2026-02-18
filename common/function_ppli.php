<?php
//tambahan fungsi MEALS PT PPLI======================================================================
function meal($emp,$datepicker,$datepicker2,$group,$username,$resigndate,$hiredate,$nama,$deptid){
	
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		global $Arr_MealHour;global $Arr_MealDrive;
		//tambahan by yanuar
		global $Arr_Emp;
		global $Arr_Dept;
		global $Arr_Name;
		global $Arr_In;
		global $Arr_Out;
		global $Arr_JumlahMeal;
		global $Arr_NilaiMeal;
		global $mulai;
		global $nilaimeal;
		global $Arr_Day;
		
		$Makan=0;
		$Masuk=0;
		$query_meal="select * from `hr_pay`.`tbpaymeala` where `mealgrp`='".$group."' and datefr <='$datepicker' and datetl >='$datepicker2' ";
		
		$mysql3=sql_query($query_meal);
		$r3=sql_fetch_array($mysql3);
		
		if ($r3){	
			$where="where `datem` between '$datepicker' and '$datepicker2' and `empid` = '$emp' 
			 AND `username`='$username' order by `datem`";
			monthlytsa($where);
			if(!empty($monthlytsa_date)){
				$bsdamount=0; $fixamount=0; $otamount=0;
				$nilaimeal=floatval(decrypt($r3['basedamount']));
				for($m=1;$m<=count($monthlytsa_date);$m++){
					$nomor=0;
						 if($monthlytsa_date[$m] <= $resigndate && $monthlytsa_date[$m] >=$hiredate){
							 if($monthlytsa_date[$m] >= $Ramadhan_awal && $monthlytsa_date[$m] <= $Ramadhan_akhir){
								if(strtolower($group)=='driver'){ // kalo untuk driver
									if($r3['based']=='c'){
										 if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
											 if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
												 for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
												 
											 }else {
												  for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
											 } 
										  }
									 }
								}else { // yang bukan driver
									if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
									   if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
										   for($y=1;$y<=count($Arr_MealHour);$y++){
											   if(strtolower($Arr_MealDrive[$y])=='c'){
												   if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
													   $Masuk++;
													  
													   $bsdamount+=floatval(decrypt($r3['basedamount']));
												   }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
													   $Masuk++;
													   $bsdamount+=floatval(decrypt($r3['basedamount']));
												   }
											   }
										   
										   }
										   
									   }else {
										  for($y=1;$y<=count($Arr_MealHour);$y++){
											  if(strtolower($Arr_MealDrive[$y])=='c'){
												 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
													 $Masuk++;
													 $bsdamount+=floatval(decrypt($r3['basedamount']));
												 }
											  }
										 
										  }
									   } 
									}
								}
								 
								 if($r3['fixmonth']=='c'){
									   $fixamount=floatval(decrypt($r3['fixamount']));
								 }
								 if($r3['ottrans']=='c'){
									 if($monthlytsa_overtime[$m] >= $r3['minothour']){
										 $otamount+=floatval(decrypt($r3['otamountday']));
									 }
								 }	
								 
							}else {		
								if(strtolower($group)=='driver'){
									if($r3['based']=='c'){
										 if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
											 if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
											
												 for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
												 
											 }else {
												  
												  for($y=1;$y<=count($Arr_MealHour);$y++){
													  
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
											 } 
										 }
									}
								
								   if($r3['fixmonth']=='c'){
										 $fixamount=floatval(decrypt($r3['fixamount']));
								   }
								   if($r3['ottrans']=='c'){
									   if($monthlytsa_overtime[$m] >= $r3['minothour']){
										   $otamount+=floatval(decrypt($r3['otamountday']));
									   }
								   }
								}	
									$mulai++;
									$Arr_Emp[$mulai]=$emp;
									$Arr_Dept[$mulai]=$deptid;
									$Arr_Name[$mulai]=$nama;
									$Arr_Day[$mulai]=date('d-M-y',strtotime($monthlytsa_date[$m]));								
									$Arr_In[$mulai]=$monthlytsa_in[$m];
									$Arr_Out[$mulai]=$monthlytsa_out[$m];
									$Arr_JumlahMeal{$mulai}=$nomor;
									$Arr_NilaiMeal[$mulai]=$bsdamount;
//echo "start->".$mulai." empid-> ".$emp."  deptid->".$deptid."  nama->".$nama."  tganggal->".$monthlytsa_date[$m]."in-> ".$monthlytsa_in[$m]." out->".$monthlytsa_out[$m]." jumlah ".$nomor."  nominal->".floatval(decrypt($r3['basedamount']))."</br>"; 
							 }
						 }
					 }
				
			   $Makan=$bsdamount + $otamount + $fixamount;
			  
			}
		}
				
		return $Makan."-".$Masuk;
		
	}// end function transport
	function Ramadhan($data){
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		
		$query="select * from `hr_atts`.`tbtramadhan` where year ='$data' Limit 1";
		
		$mysql=sql_query($query);
		while($ada=sql_fetch_array($mysql)){
			$Ramadhan_awal=$ada['datefr'];
			$Ramadhan_akhir=$ada['datetl'];
			$Ramadhan_nonmuslim=$ada['paidnonmuslim'];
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
	
	function monthlytsa($data){
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_project;
		global $monthlytsa_overtime;global $monthlytsa_workday;global $monthlytsa_late;global $monthlytsa_dateout;
		global $month_drive;
		
		$intmonthly=0;
		$query="select * from `hr_tas`.`tbamonthlytsa` ".$data;
		
		$mysql=sql_query($query);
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
function transport($emp,$datepicker,$datepicker2,$group,$username,$resigndate){
	
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;global $month_drive;
		
		
		$Transport=0;
		$nominal=0;
		$mysql3=sql_query("select * from `hr_pay`.`tbpaytransa` where `transgrp`='".$group."' and `datefr` <='$datepicker' and `datetl` >='$datepicker2' ");
		$r3=sql_fetch_array($mysql3);
		if ($r3){
			//echo " masuk bro ";
			$where=" where `datem` between '$datepicker' and '$datepicker2' and 
			`empid` = '$emp' AND `username`='$username'";
			monthlytsa($where);
			 
			if(!empty($monthlytsa_date)){
				$bsdamount=0; $fixamount=0; $otamount=0;$yes=0;
			   for($m=1;$m<=count($monthlytsa_date);$m++){
				   //if($monthlytsa_date[$m] >= $bulan_ke6){
					   if($monthlytsa_date[$m] <=$resigndate){
						   if($r3['based']=='c'){
							   if (($monthlytsa_in[$m] != "" || $monthlytsa_out[$m] !="") && $month_drive[$m]!="c"){
									  $bsdamount+=floatval(decrypt($r3['basedamount']));
									  $Transport++;
								}
						   }
						   if($r3['fixmonth']=='c'){
							   $fixamount=floatval(decrypt($r3['fixamount']));
						   }
						   if($r3['ottrans']=='c'){
							   if($monthlytsa_overtime[$m] >= $r3['minothour']){
								   $otamount+=floatval(decrypt($r3['otamountday']));
							   }
							   
						   }
					   }
				   //}
				//echo "empid->".$emp."  trans->". $Transport."<br>";
			   }//end for
			   $nominal=$bsdamount + $otamount + $fixamount;
			}
		
		}
		return $nominal."-".$Transport;
		
	}// end function transport	
//===================================================================================================		 
?>