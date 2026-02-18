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
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,Top Level'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	
	$g=0;
	$int=0;
	$company=$r['companyname'];
	$datefr=getMyCookies("datefrday");
	$datetl=getMyCookies("datetlday");
	$username=getMyCookies("keico_username");
	$QRY=getMyCookies("query");
	
	$Query="select * from `hr_equip`.`tbeqneedemp` inner join `hr_emp`.`tbempinfa` on `hr_emp`.`tbempinfa`.`empid` = `hr_equip`.`tbeqneedemp`.`empid` where ".$QRY." order by 
	tbempinfa.divisionid asc,tbempinfa.deptid asc ";
	//echo $Query;exit;
	$mysql=@mysql_query($Query);
	$num=@mysql_num_rows($mysql);
	if(intval($num) <= 0){
		echo "<b>No Record's found !!</b>";
	}else{
		$pdf = new FPDF('P','mm', 'A4');
		$Arr_NO=array();
		$Arr_CUSTODY=array();
		$Arr_NEED=array();
		$Arr_DESCR=array();
		$Arr_DEPT=array();
		$Arr_TAHUN=array();
		$Arr_APPROVED=array();
		$Arr_APPROVED_TITTLE=array();
		$Arr_MENGETAHUI=array();
		$Arr_MENERIMA=array();
		$Arr_NAME=array();
		$Arr_OUT=array();
		
		
		$mulai=0;
		while($r=@mysql_fetch_array($mysql)){
			$int++;
			$empid[$int]=$r['empid'];
			$Arr_NO[$int]= "No : ".$r['no'];
			$cust = explode(",", $r['custodyid']);
			$Arr_CUSTODY[$int]=$cust[1];
			
			$NEED = explode("/", $r['needemp']);
			$Arr_NEED[$int]=$NEED;
			//$Arr_DESCR[$int]=$r['needemp'];
			$Arr_OUT[$int]=$r['out'];

			$dept[$int] = explode(",", $r['deptid']);
			$Arr_DEPT[$int]=$dept[$int][1];
			
			$Arr_TAHUN[$int]=substr($r['date'], 0,4);
			if(strtolower($Arr_CUSTODY[$int])=="advance"){
				for($int2=0;$int2<count($Arr_NEED[$int]);$int2++){
					$Arr_NEED[$int][$int2]=$Arr_NEED[$int][$int2]." ".$Arr_OUT[$int];
				}
			}
			$TYPE_CUSTODY[$int] = "Custody"." ".$Arr_CUSTODY[$int]."/".$Arr_DEPT[$int]."/".$Arr_TAHUN[$int];
			
			$Arr_NAME[$int]=$r['firstname'];	
			$Arr_NAME[$int].=(!empty($r['midname']))?" ".$r['midname']:"";
			$Arr_NAME[$int].=(!empty($r['lastname']))?" ".$r['lastname']:"";

			
			$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `titleid` LIKE '%President Director%'";
			$pro=@mysql_query($Qry_Infa);
			while($DAPAT=@mysql_fetch_array($pro)){
				
					$Arr_APPROVED[$int]=$DAPAT['firstname'];	
					$Arr_APPROVED[$int].=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
					$Arr_APPROVED[$int].=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
					$TITLEID = explode(",", $DAPAT['titleid']);
					$Arr_APPROVED_TITTLE[$int]=$TITLEID[1];
			}

			$Qry_Mengetahui="select * from `hr_emp`.`tbempinfa` where `divisionid` LIKE '%Financial%' and `titleid` LIKE '%Director%'";
			$pro_Mengetahui=@mysql_query($Qry_Mengetahui);
			while($DAPAT_Mengetahui=@mysql_fetch_array($pro_Mengetahui)){
				
					$Arr_Mengetahui[$int]=$DAPAT_Mengetahui['firstname'];	
					$Arr_Mengetahui[$int].=(!empty($DAPAT_Mengetahui['midname']))?" ".$DAPAT_Mengetahui['midname']:"";
					$Arr_Mengetahui[$int].=(!empty($DAPAT_Mengetahui['lastname']))?" ".$DAPAT_Mengetahui['lastname']:"";
			}

			$Qry_DESCR="select * from `hr_equip`.`tbeqformat`";
			$pro_DESCR=@mysql_query($Qry_DESCR);
			while($DAPAT_DESCR=@mysql_fetch_array($pro_DESCR)){
				$DESCR1[$int] = $DAPAT_DESCR['descr1'];
				$DESCR2[$int] = $DAPAT_DESCR['descr2'];
				$DESCR3[$int] = $DAPAT_DESCR['descr3'];
				$DESCR4[$int] = $DAPAT_DESCR['descr4'];
			}


			$Qry_cust = "SELECT * FROM `hr_equip`.`tbeqcustodytype` where `id` = '$cust[0]'";
			$pro_cust = @mysql_query($Qry_cust);
			while($DAPAT_cust=@mysql_fetch_array($pro_cust)){
				$DESCR_cust[$int] = $DAPAT_cust['Desc'];
				
			}
		}
		//var_dump($Arr_NEED);
		if(!empty($Arr_CUSTODY)){
			Cetak();
			$pdf->Output();
			$pdf->Close();
		}else {
			echo "<b>None Get Attendance Incentive !!</b>";
		}
	}
	function Cetak(){
		global $pdf;
		global $Arr_CUSTODY;
		global $Arr_APPROVED;
		global $Arr_NEED;
		global $Arr_DEPT;
		global $Arr_TAHUN;
		global $TYPE_CUSTODY;
		global $Arr_NO;		
		global $num;
		global $DESCR1;
		global $DESCR2;
		global $DESCR3;
		global $DESCR4;
		global $Arr_APPROVED_TITTLE;
		global $Arr_NAME; 
		global $DESCR_cust;
		global $Arr_Mengetahui;
//var_dump($Arr_NEED);
		for($a=1;$a<=$num;$a++){
			$pdf->AddPage();
			$w=190;		
			$pdf->Ln();
//			$pdf->SetFillColor(139,131,134);
			$pdf->SetFont('Times','','11');			
			$pdf->Ln();
			$pdf->Cell(0.3, 15, "", 0, 0,'L');
			$pdf->Cell(0.3, 15, "", 0, 0,'L');
			$pdf->Ln();
			
			$text="".$TYPE_CUSTODY[$a]."
			".$Arr_NO[$a];
			$pdf->Cell(100, 15, "", 0, 0,'L');
			$pdf->MultiCell(60,6,$text,1,'L');
			$pdf->Ln();
			$pdf->SetFont('Times','U','12');	
			$pdf->Cell(190, 5,"COMPANY ASSETS CUSTODY FORM", 0, 0,'C',false);
			$pdf->Cell(0.3, 6, "", 0, 0,'L');
			$pdf->Ln();
			$pdf->Ln();
			
			$pdf->SetFont('Times','','11');	
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->MultiCell(150,5,$DESCR1[$a],0);
			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->MultiCell(150,5,$DESCR2[$a],0);
			$pdf->Ln();
			$pdf->SetFont('Times','U','11');
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->MultiCell(150,5,$DESCR3[$a],0);
//
			for($n=0;$n<count($Arr_NEED[$a]);$n++){
				$pdf->Ln();
				$pdf->SetFont('Times','','11');
				$pdf->Cell(28, 50,"", 0, 0,'C',false);
				$pdf->MultiCell(150,4,"-     ".$Arr_NEED[$a][$n],0);	
			}
//
			
			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->MultiCell(150,5,$DESCR4[$a],0);

			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->Cell(110, 5,"Approved By : ", 0, 0,'L',false);
			$pdf->Cell(50, 5,"Received By : ", 0, 0,'L',false);

			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->SetFont('Times','U','11');
				
			$pdf->Cell(60, 5,$Arr_APPROVED[$a], 0, 0,'L',false);
			$pdf->Cell(50, 5,$Arr_Mengetahui[$a], 0, 0,'L',false);
			$pdf->Cell(50, 5,$Arr_NAME[$a], 0, 0,'L',false);

			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->SetFont('Times','','11');	
			$pdf->Cell(60, 5,$Arr_APPROVED_TITTLE[$a], 0, 0,'L',false);
			$pdf->Cell(50, 5,"Financial Controler", 0, 0,'L',false);
			$pdf->Cell(50, 5,$Arr_DEPT[$a], 0, 0,'L',false);


			$pdf->Ln();
			$pdf->Cell(20, 5,"", 0, 0,'C',false);
			$pdf->SetFont('Times','','11');	
			$pdf->Cell(60, 5,"Dated : ", 0, 0,'L',false);
			$pdf->Cell(50, 5,"Dated : ", 0, 0,'L',false);
			$pdf->Cell(50, 5,"Dated : ", 0, 0,'L',false);
			
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(20, 10,"", 0, 0,'C',false);
			$pdf->SetFont('Times','','11');	
			$pdf->MultiCell(150,5,$DESCR_cust[$a],1);
			
			$pdf->Ln();
			$pdf->Cell(22, 10,"", 0, 0,'C',false);
			$pdf->Cell(146,0.1,"",1,0,'L',true);		
			
			$pdf->Ln();
			$pdf->SetFont('Times','U','11');	
			$pdf->Cell(22, 10,"", 0, 0,'C',false);
			$pdf->Cell(146,5,"ASSETS RETURNED TO THE COMPANY : ",0,0,'L',false);		

			$pdf->Ln();
			$pdf->Cell(22, 10,"", 0, 0,'C',false);
			$pdf->Cell(100,5,"Signed : ",0,0,'L',false);
			$pdf->Cell(20,5,"Dated : ",0,0,'L',false);		

			$pdf->Ln();
			$CC = "
				Original to HRD Department
				Copy to Accounting";
			$pdf->Cell(23, 10,"", 0, 0,'C',false);
			$pdf->SetFont('Times','','11');	
			$pdf->Cell(10, 13,"c.c    : ", 0, 0,'C',false);
			$pdf->MultiCell(80,5,$CC,0);

			$pdf->Ln();
			$Address = "PPLi Address : Jl. Raya Narogong - Desa Nambo PO Box 18-Cileungsi, Bogor 16820 - Indonesia
					Tel : (62-21) 867-4042 (Hunting) 867-3333 (Customer Services) Fax : (62-21) 867-4043
					Website : /www.wmi-indonesia.com E-mail:info@wmi-indonesia.com";
			$pdf->Cell(23, 10,"", 0, 0,'C',false);
			$pdf->SetFont('Times','','10');	
			$pdf->MultiCell(150,5,$Address,0,'C');

			
		}
	}
?>