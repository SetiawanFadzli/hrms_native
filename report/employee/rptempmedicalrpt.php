<?php
	include "function_file/function_getsys.php";
	include "function_file/function_pass.php";
	include "function_file/function_history.php";
	require_once ("report/fpdf16/fpdf.php");
	
	$WHR=getMyCookies("Query_Cek");
	$Tahun=getMyCookies("Tahun_Cek");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$comp=explode(",",$companyids);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$query="select * from `tbtcompanya` where companyname='$comp[1]'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	if(!$row){
		$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$query_sql="select * from [dbo].[tbtcompanya] ORDER BY [branchfr] ASC";
		$exe=sql_query($query, $query_sql);
		$row=sql_fetch_array($exe);
	}
	$company=$row['companyname'];
	if(!empty($row['imagedir'])){
		$image = ImageCreateFromString($row['imagedir']); 
		$temp = 'tra.jpg'; 
		ImageJPEG($image,$temp,75); 
	}
	
	
	if(!empty($WHR))$WHR=" where ".$WHR;
	$Query="SELECT a.* FROM `tbempmedicalcheck` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` 
			".$WHR." order by b.`empid` ASC";
	$Query2="SELECT a.* FROM [dbo].[tbempmedicalcheck] a INNER JOIN [dbo].[tbempinfa] b ON 
			a.[empid]=b.[empid] ".$WHR." ORDER BY b.[empid] ASC";
	$mysql=sql_query($Query, $Query2);
	$num=sql_num_rows($mysql);
	if(intval($num)==0){
		echo "<b>No Record's found !!</b>";
	}else{
		$pdf = new FPDF('P','mm', 'A4');
		$no=0;
		$Arr_Emp=array();
		$Arr_Date=array();
		$Arr_Desc=array();
		$Arr_Name=array();
		$Arr_Department=array();
		$Arr_Base=array();
		while($r=sql_fetch_array($mysql)){
			$no++;
			$Arr_Emp[$no]=$r['empid'];
			$empid=$r['empid'];
			$Arr_Date[$no]=$r['datet'];
			$Arr_Desc[$no]=$r['desc'];
			$Arr_Base[$no]=$r['based'];
			
			//Query_Infa
			$Query_infa="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			$Exec=sql_query($Query_infa);
			while($ADA=sql_fetch_array($Exec)){
				$name=$ADA['firstname'];	
				$name.=(!empty($ADA['midname']))? " " . $ADA['midname']: "";
				$name.=(!empty($ADA['lastname']))? " " . $ADA['lastname']: "";
				$Arr_Name[$no]=$name;	
				$Depart=explode(",", $ADA['deptid']);
				$Department=$Depart[1];
				$Arr_Department[$no]=$Department;
				
			}
			
		}
		Cetak();
		$pdf->Output();
		$pdf->Close();
	}
	
	function Cetak(){
		global $pdf;
		global $temp;
		global $company;
		global $image;
		global $Arr_Emp;
		global $Arr_Date;
		global $Arr_Desc;
		global $Arr_Name;
		global $Arr_Department;
		global $Arr_Base;
		global $Tahun;
		
		$w=189;
		$pdf->SetLineWidth(0.25);
				
		$pdf->AddPage();
			
		if(!empty($temp)){$pdf->Image($temp,96.5,6,18,18);}
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(32,6,"",0,0,"L");	
		$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
		$pdf->Cell(0, 6, $company, 0, 0,'C');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->AddFont('Monotype Corsiva','B','monotype-corsiva.php');
		$pdf->SetFont('Monotype Corsiva','B','16');
		$pdf->Cell(0, 6, "Medical Check Up Report", 0, 0,'C');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Times','','10');
		$pdf->Cell(20, 6, "Year", 0, 0,'L');
		$pdf->Cell(3, 6, ":", 0, 0,'L');
		$pdf->Cell(100, 6, $Tahun, 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(0, 3, "", 0, 1,'L');
			
		$pdf->SetFont('Times','B','7');
		$w2=185;
		
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$pdf->SetFillColor(139,131,134);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Cell(10, 5, "No", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Cell(20, 5, "Employee ID", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Cell(45, 5, "Name", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L');
		$pdf->Cell(25, 5, "Department", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Cell(20, 5, "Date MCU", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		
		$pdf->Cell(20, 5, "Based On", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Cell(42.8, 5, "MCU Description", 0, 0,'C',true);
		$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
		$pdf->Ln();
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$fill=false;
		for($x=1;$x<=count($Arr_Emp);$x++){
			$pdf->SetFont('Times','','7');
			$pdf->SetFillColor(211,211,211);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(10, 5, $x, 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(20, 5,$Arr_Emp[$x], 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(45, 5,ucwords(strtolower($Arr_Name[$x])), 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(25, 5,$Arr_Department[$x], 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(20, 5,date("d F Y",strtotime($Arr_Date[$x])), 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(20, 5, $Arr_Base[$x], 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Cell(42.8, 5, $Arr_Desc[$x], 0, 0,'C',$fill);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',$fill);	
			$pdf->Ln();
			$fill= !$fill;
		}
	
		
	}
?>