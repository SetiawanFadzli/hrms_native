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
	$QRY=getMyCookies("query_training");
	
	$Query="select distinct(tbempinfa.empid) from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbamonthlytsa` on `tbempinfa`.`empid`=`tbamonthlytsa`.`empid` where ".$QRY." order by tbempinfa.divisionid asc,tbempinfa.deptid asc ";
	//echo $query;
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
		$mulai=0;
		while($r=@mysql_fetch_array($mysql)){
			$empid=$r['empid'];
			$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
			$pro=@mysql_query($Qry_Infa);
			while($DAPAT=@mysql_fetch_array($pro)){
				
				if(!empty($DAPAT['training_allw']) && strtolower($DAPAT['bolattendance'])=='2,no'){
					
					$depts=@explode(",", $DAPAT['deptid']);
					$department=$depts[1];
					
					$name=$DAPAT['firstname'];	
					$name.=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
					$name.=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
					
					$resigndate=($DAPAT['resigndate']=="0000-00-00")?date("Y-m-d",mktime(0,0,0,12,31,substr($datefr,0,4)+1)):$DAPAT['resigndate'];
					
					$hiredate=$DAPAT['hiredate'];
					$Tra_Grp=$DAPAT['training_allw'];
					$hasil=training($empid,$datefr,$datetl,$Tra_Grp,$username,$resigndate,$hiredate);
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
			echo "<b>None Get Training Incentive !!</b>";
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
			$pdf->Cell(0, 5, "Training Incentive", 0, 0,'C');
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
			$pdf->Cell(20, 5, "Days", 0, 0,'C',true);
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
					$total=$Arr_Nominal[$i];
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
	
function training($emp,$datepicker,$datepicker2,$group,$username,$resigndate,$hiredate){
	
		global $Training_fixamount;global $Training_num;global $Tra_Emp;
		// global monthlytsa()
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;global $monthlytsa_out;
		global $monthlytsa_overtime;global $monthlytsa_workday;
		
		
		if($datepicker2 > $hiredate && $datepicker < $resigndate){
		
			$tunjangan_training=0;
			$day_training=0;
			if(!empty($group)){
				ArrTraining($group,$datepicker2); // untuk menghitung uang training
				$nominal=0;
				if($Training_num > 0){
					$where="where `datem` between '$datepicker' and '$datepicker2' and `empid`='$emp' 
						 AND `username`='$username'";
					monthlytsa($where);
					$yes=0;
					if(!empty($monthlytsa_date)){
						for($j=1;$j<=count($monthlytsa_date);$j++){
							if($monthlytsa_date[$j] <= $resigndate){
								
								if(($monthlytsa_in[$j]!="" ||  $monthlytsa_out[$j]!="") and $monthlytsa_leave[$j]=="" 
								and strtolower($monthlytsa_workday[$j])!="0"){
									
									TrainingEmp($emp,$monthlytsa_date[$j]);
									if($Tra_Emp>0){
										//echo "day->".$monthlytsa_workday[$j]." tanggal->".$monthlytsa_date[$j]."<br>";
										$day_training++;
									}
									
								}
							}
							
						}
					}
					if($day_training >0){
						$tunjangan_training=$day_training * decrypt($Training_fixamount);	
					}
				}
			}
			
		}
		
		
		return $tunjangan_training."-".$day_training;
		
	}// end function transport
	
	// Data Ramadhan
function ArrTraining($data,$data1){
		global $Training_fixamount;global $Training_num;
		
		$myquery="select * from `hr_pay`.`tbpaytraining` where traininggrp='$data' and ('$data1' between datefr and datetl )
		 Limit 1";
		$execute=@mysql_query($myquery); 
		$Training_num=@mysql_num_rows($execute);
		while($ada=@mysql_fetch_array($execute)){
			$Training_fixamount=$ada['fixamount'];
		}
		
}
function TrainingEmp($data,$data1){
		global $Tra_Emp;
		
		$Int_Q=0;
		$Qry_Emp="select * from `hr_emp`.`tbempcertificatea` where `empid`='$data' and `datefr`<='$data1' and datetl>='$data1' order by datefr asc";
		
		$Pro_Emp=@mysql_query($Qry_Emp);
		$Tra_Emp=@mysql_num_rows($Pro_Emp);
	}
?>