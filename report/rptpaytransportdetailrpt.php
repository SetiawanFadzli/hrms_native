<?php
	require ("../function_file/function_crypt.php");
	require ("../function_file/function_terbilang.php");	
	require "../function_file/function_cookies.php";
	require ("../function_file/function_ppli.php");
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
	$QRY=getMyCookies("query_trans");
	
	$Query="select distinct(tbempinfa.empid) from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbamonthlytsa` on `tbempinfa`.`empid`=`tbamonthlytsa`.`empid` where ".$QRY." order 
	by tbempinfa.divisionid asc,tbempinfa.deptid asc,tbamonthlytsa.datem asc ";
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
		$mulai=0;
		$Arr_In=array();
		$Arr_Out=array();
		$Arr_JumlahTran=array();
		$Arr_NilaiTran=array();
		$Arr_Day=array();
		
		//global $Arr_Emp;
		$tahun=substr($datetl,0,4);
		$mulai=0;
		$nilaiTran=0;
		
		while($r=@mysql_fetch_array($mysql)){
			$empid=$r['empid'];
			$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
			$pro=@mysql_query($Qry_Infa);
			while($DAPAT=@mysql_fetch_array($pro)){
				if(!empty($DAPAT['transid']) && strtolower($DAPAT['bolattendance'])=='2,no'){
					$depts=@explode(",", $DAPAT['deptid']);
					$department=$depts[1];
					
					$name=$DAPAT['firstname'];	
					$name.=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
					$name.=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
					
					$resigndate=($DAPAT['resigndate']=="0000-00-00")?date("Y-m-d",mktime(0,0,0,12,31,substr($datefr,0,4)+1)):$DAPAT['resigndate'];
					$Tras_Grp=$DAPAT['transid'];
					
					$hasil=transport($empid,$datefr,$datetl,$Tras_Grp,$username,$resigndate,$name,$department, $trans);
					
					$mulai++;	
					$Nilai=explode("-",$hasil);
					$Arr_Nominal[$mulai]=$Nilai[0];
					$Arr_Hadir[$mulai]=$Nilai[1];
/*					if($Nilai[0] >0){
						$mulai++;
						$Arr_Emp[$mulai]=$empid;
						$Arr_Dept[$mulai]=$department;
						$Arr_Name[$mulai]=$name;
						$Arr_Nominal[$mulai]=$Nilai[0];
						$Arr_Hadir[$mulai]=$Nilai[1];
					}
*/					
				}			
			}

		}
		
		if(!empty($Arr_Emp)){
			Cetak();
			$pdf->Output();
			$pdf->Close();
		}else {
			echo "<b>None Get Transport Allowance !!</b>";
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
		//tambahan by yanuar
		global $Arr_In;
		global $Arr_Out;
		global $Arr_NilaiTran;
		global $mulai;
		global $nilaimeal;
		global $Arr_Day;
		global $trans;
		
		$w=189;
			$pdf->SetLineWidth(0.25);	
			$pdf->AddPage();
			if(!empty($temp)){$pdf->Image($temp,96.5,5,18,18);}
			$pdf->SetFont('Arial','B','12');
			$pdf->Cell(32,5,"",0,0,"L");	
			$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->AddFont('Monotype Corsiva','','monotype-corsiva.php');
			$pdf->SetFont('Monotype Corsiva','','18');
			$pdf->Cell(0, 5, "Meal Allowance", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Arial','','9');
			$pdf->Cell(20, 5, "Date Process", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(100, 5,date("d M Y",strtotime($datefr))." - ".date("d M Y",strtotime($datetl)), 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(0, 3, "", 0, 1,'L');
			$pdf->SetFont('Arial','','9');
			$w2=189;
			
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(25, 5, "Date", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(25, 5, "Employee ID", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(52, 5, "Name", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(25, 5, "Department", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Time In", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Time Out", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);			
			$pdf->Cell(20, 5, "Transport", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFont('Arial','','8');
			$pdf->SetFillColor(211,211,211);
			$fill=false;
			$total=0;
			$x=0;
			
			//echo "total->".count($Arr_In)."<br>";
			for($i=1;$i<=count($Arr_Emp);$i++){
				//if($Arr_Nominal[$i]>0){
					$x++;
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5,$Arr_Day[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5,$Arr_Emp[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(52, 5,$Arr_Name[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5,$Arr_Dept[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,$Arr_In[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,$Arr_Out[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'C',$fill);
					if($Arr_Out[$i]=="" && $Arr_In[$i] == "" ){
						$trans[$i] = "0";
					}else{
						$trans[$i] = $trans[$i];
					}
					$pdf->Cell(20, 5,$trans[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
//					$pdf->Cell(20, 5,($nilaimeal*$Arr_JumlahMeal[$i]), 0, 0,'R',$fill);
//					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					//==============================
					$pdf->Ln();
					$pdf->Cell($w2,0.1,"",1,0,'L',true);	
					$pdf->Ln();
					$total+=$trans[$i];
					$fill= !$fill;
				//}
			}
			
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->SetFont('Arial','B','7');
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(168.6, 5, "Total", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);

			$pdf->Cell(20, 5,$total, 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->Ln();
			
	}


	
?>