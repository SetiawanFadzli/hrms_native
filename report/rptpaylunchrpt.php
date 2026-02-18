<?php
	require ("../function_file/function_crypt.php");
	require ("../function_file/function_terbilang.php");	
	require "../function_file/function_cookies.php";
	require_once ("fpdf16/fpdf.php");
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_tas", $koneksi);
	
	
	
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=@mysql_query($query);
	$row=@mysql_fetch_array($exe);
	if(!$row){
		$query="select * from `hr_atts`.`tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
	}
	
	if(!empty($row['imagedir'])){
		$image = ImageCreateFromString($row['imagedir']); 
		$temp = 'tra.jpg'; 
		ImageJPEG($image,$temp,75); 
	}
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,Top Level'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	
	$g=0;
	$company=$r['companyname'];
	$datefr=getMyCookies("datefrday");
	$datetl=getMyCookies("datetlday");
	$username=getMyCookies("keico_username");
	$QRY=getMyCookies("query_meal");
	
	$Query="select distinct(tbempinfa.empid) from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbamonthlytsa` on `tbempinfa`.`empid`=`tbamonthlytsa`.`empid` where ".$QRY." order by tbempinfa.divisionid asc,tbempinfa.deptid asc ";
	//echo $Query;
	$mysql=@mysql_query($Query);
	$num=@mysql_num_rows($mysql);
	if(intval($num)==0){
		echo "<b>No Record's found !!</b>";
	}else{
		$pdf = new FPDF('P','mm', 'A4');
		$Arr_Emp=array();
		$Arr_Name=array();
		$Arr_Dept=array();
		$Arr_Hadir=array();
		$Arr_Nominal=array();
		Array_Makan();
		$tahun=substr($datetl,0,4);
		Ramadhan($tahun);
		$mulai=0;
		while($r=@mysql_fetch_array($mysql)){
			$empid=$r['empid'];
			$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
			$pro=@mysql_query($Qry_Infa);
			while($DAPAT=@mysql_fetch_array($pro)){
				
				if(!empty($DAPAT['lunchid']) && strtolower($DAPAT['bolattendance'])=='2,no'){
					
					$depts=@explode(",", $DAPAT['deptid']);
					$department=$depts[1];
					
					$name=$DAPAT['firstname'];	
					$name.=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
					$name.=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
					
					$resigndate=($DAPAT['resigndate']=="0000-00-00")?date("Y-m-d",mktime(0,0,0,12,31,substr($datefr,0,4)+1)):$DAPAT['resigndate'];
					
					$hiredate=$DAPAT['hiredate'];
					$Meal_Grp=$DAPAT['lunchid'];
					$hasil=meal($empid,$datefr,$datetl,$Meal_Grp,$username,$resigndate,$hiredate);
					//echo $hasil."<br>";
					$Nilai=explode("-",$hasil);
					if($Nilai[0] >0){
						$mulai++;
						$Arr_Emp[$mulai]=$empid;
						$Arr_Dept[$mulai]=$department;
						$Arr_Name[$mulai]=$name;
						$Arr_Nominal[$mulai]=$Nilai[0];
						$Arr_Hadir[$mulai]=$Nilai[1];
					}
				}			
			}
			
		}
		if(!empty($Arr_Emp)){
			Cetak();
			$pdf->Output();
			$pdf->Close();
		}else {
			echo "<b>None Get Meal Allowance !!</b>";
		}
	}
	function Cetak(){
		global $pdf;
		global $temp;
		global $company;
		global $datefr;
		global $datetl;
		global $Arr_Emp;
		global $Arr_Dept;
		global $Arr_Name;
		global $Arr_Nominal;
		global $Arr_Hadir;
		
		$w=189;
			$pdf->SetLineWidth(0.25);	
			$pdf->AddPage();
			if(!empty($temp)){$pdf->Image($temp,96.5,5,18,18);}
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(32,5,"",0,0,"L");	
			$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->AddFont('Monotype Corsiva','','monotype-corsiva.php');
			$pdf->SetFont('Monotype Corsiva','','18');
			$pdf->Cell(0, 5, "Meal Allowance", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(20, 5, "Date Process", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(100, 5,date("d M Y",strtotime($datefr))." - ".date("d M Y",strtotime($datetl)), 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(0, 3, "", 0, 1,'L');
			$pdf->SetFont('Times','B','7');
			$w2=150;
			
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(15, 5, "No", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(25, 5, "Employee ID", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(40, 5, "Name", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(25, 5, "Department", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Meal Times", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(23.1, 5, "Nominal", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->SetFillColor(211,211,211);
			$fill=false;
			$total=0;
			$x=0;
			for($i=1;$i<=count($Arr_Emp);$i++){
				if($Arr_Nominal[$i]>0){
					$x++;
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(15, 5,$x, 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5,$Arr_Emp[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(40, 5,$Arr_Name[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5,$Arr_Dept[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,$Arr_Hadir[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(23.1, 5,$Arr_Nominal[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Ln();
					$pdf->Cell($w2,0.1,"",1,0,'L',true);	
					$pdf->Ln();
					$total+=$Arr_Nominal[$i];
					$fill= !$fill;
				}
			}
			
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(126.3, 5, "Total", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);

			$pdf->Cell(23, 5,$total, 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->Ln();
			
	}
	
	function monthlytsa($data){
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_project;
		global $monthlytsa_overtime;global $monthlytsa_workday;global $monthlytsa_late;global $monthlytsa_dateout;
		global $month_drive;
		
		$intmonthly=0;
		$query="select * from `hr_tas`.`tbamonthlytsa` ".$data;
		
		$mysql=@mysql_query($query);
		while($sql=@mysql_fetch_array($mysql)){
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
	
function meal($emp,$datepicker,$datepicker2,$group,$username,$resigndate,$hiredate){
	
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		global $Arr_MealHour;global $Arr_MealDrive;
		
		$Makan=0;
		$Masuk=0;
		$query_meal="select * from `hr_pay`.`tbpaymeala` where `mealgrp`='".$group."' and datefr <='$datepicker' and datetl >='$datepicker2' ";
		
		$mysql3=@mysql_query($query_meal);
		$r3=@mysql_fetch_array($mysql3);
		
		if ($r3){	
			$where="where `datem` between '$datepicker' and '$datepicker2' and `empid` = '$emp' 
			 AND `username`='$username'";
			monthlytsa($where);
			if(!empty($monthlytsa_date)){
				$bsdamount=0; $fixamount=0; $otamount=0;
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
								 //echo $monthlytsa_date[$m]." jumlah ".$nomor."</br>"; 
							 }
						 }
					 }
				
			   $Makan=$bsdamount + $otamount + $fixamount;
			  
			}
		
		}
				
		return $Makan."-".$Masuk;
		
	}// end function transport
	
	// Data Ramadhan
	function Ramadhan($data){
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		
		$query="select * from `hr_atts`.`tbtramadhan` where year ='$data' Limit 1";
		
		$mysql=@mysql_query($query);
		while($ada=@mysql_fetch_array($mysql)){
			$Ramadhan_awal=$ada['datefr'];
			$Ramadhan_akhir=$ada['datetl'];
			$Ramadhan_nonmuslim=$ada['paidnonmuslim'];
		}
	}
	
function Array_Makan(){
	global $Arr_MealHour;global $Arr_MealDrive;
	
	$int_M=0;
	$myquery="select * from `hr_atts`.`tbtmealramadhan` order by jam asc";
	$execute=@mysql_query($myquery);
	while($sql=@mysql_fetch_array($execute)){
		$int_M++;
		$Arr_MealHour[$int_M]=$sql['jam'];
		$Arr_MealDrive[$int_M]=$sql['nondrive'];
	}
}
?>