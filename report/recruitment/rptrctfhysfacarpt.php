<?php	
	require_once ("function_file/function_cookies.php");
	include ("jpgraph/jpgraph.php");
	include ("jpgraph/jpgraph_line.php");
	require_once ("report/fpdf16/fpdf.php");
	require_once("report/fpdf16/draw.php");

	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);	
	$username=getMyCookies("keico_username");

	$empid = getMyCookies("empidrct");
	$requestid = getMyCookies("requestidrct");
	$companyids = getMyCookies("companyidrct");
	$divisionid = getMyCookies("divisionidrct");
	$deptid = getMyCookies("deptidrct");
	$titleid = getMyCookies("titleidrct");
	$QUERY = getMyCookies("queryrct");

	
	
	$compn = @explode(",",$companyids);
	
//	echo "Request ID : ".$requestid."<BR>empid : ".$empid."<br>Company . ".$companyid."<br> Division.".$divisionid."<br>Department. ".$deptid."<br>Title. ".$titleid;
	
	$now=date("Y-m-d");
		
	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	
	if(!$row){
		$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
	}
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	$temp="";
	if(!empty($row['imagedir'])) $temp = $row['imagedir']; 

$select = "SELECT `tbrctphyfacanswa`.* ,
				  `tbrctpersinfa`.*,
				  `tbrctrequesta`.`name_rq` , 
				  `tbrctrequesta`.`company_rq` , 
				  `tbrctrequesta`.`position_rq` , 
				  `tbrctrequesta`.`division_rq` , 
				  `tbrctrequesta`.`dept_rq` , 
				  `tbrctrequesta`.`division`,
				  `tbrctrequesta`.`department`,
				  `tbrctrequesta`.`title`
				   FROM `tbrctphyfacanswa` inner join (`tbrctpersinfa` inner join `tbrctrequesta` on `tbrctpersinfa`.`requestid` = `tbrctrequesta`.`requestid`) on  `tbrctphyfacanswa`.`empid` = `tbrctpersinfa`.`empid`";
$wher = "`tbrctpersinfa`.`company_dest`='$companyids'";
$where="";
	if (!empty($requestid)){
		if(!empty($where))$where.=" AND ";
		$where.=" `tbrctpersinfa`.`requestid` = '$requestid'";
	}
	if(!empty($empid)){
		if(!empty($where))$where.=" AND ";
		$where.="`tbrctpersinfa`.`empid`= '$empid'";
	}
	if(!empty($divisionid)){
		if(!empty($where))$where.=" AND ";
		$where.="`tbrctrequesta`.`division_rq`='$divisionid'";
	}
	if(!empty($titleid)){
		if(!empty($where))$where.=" AND ";
		$where.="`tbrctrequesta`.`title_rq`='$titleid'";
	}	
if(!empty($where)){
	$para.=" Where ".$where;
}else{
	$para.=" Where ".$wher;
}

	$query=$select.$para;
	//echo $query;
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	
	if($num>0){	
		$pdf = new FPDF('P','mm','A4');
		
		while($r=sql_fetch_array($mysql)){
			$empid=$r['empid'];
			
			$department=$r['department'];
			$dept=explode(",",$department);
								
			$positionid=$r['positionid'];
			$position=explode(",",$positionid);
			
			$titleid=$r['titleid'];
			$title=explode(",",$titleid);
			
			$periode=$r['yearfr'];			
			$query="select * from `tbrctpersinfa` where `empid`='$empid'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
			$name=$row['firstname'];
			$name.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";

			
			$empid2=$r['appraiserid'];
			$query="select * from `tbempinfa` where `empid`='$empid2'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
			$name2=$row['firstname'];
			$name2.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name2.=(!empty($row['lastname']))?" ".$row['lastname']:"";
			$divisionid2=$row['divisionid'];
			$titleid2=$row['titleid'];
			
			$positionid2=$row['positionid'];
			$posisi=explode(",",$positionid2);
			
			//jawaban 1		
			$jawab1=explode(",",$r['answer1_level']);
			$jawab2=explode(",",$r['answer2_level']);
			$jawab3=explode(",",$r['answer3_level']);
			$jawab4=explode(",",$r['answer4_level']);
			$jawab5=explode(",",$r['answer5_level']);
			
			//TOTAL AVERAGE
			$sum_average=0;
			for ($i=1;$i<=5;$i++){
				$sum_average+=(double)$r['answer'.$i.'_value'];
			}
			$ave_sum=number_format((double)($sum_average/5),2,'.',',');
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20);$pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Physiologi Factors", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','9');
			$pdf->Cell(30, 5, "Rec ID", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $empid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Assessment ID", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $empid2, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $name, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $name2, 0, 0, 'L', false);
			$pdf->Ln();
	
			$pdf->Cell(30, 5, "Department", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $dept[1], 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Position", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5,$posisi[1], 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Title", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $title[1], 0, 0, 'L', false);
			
			$pdf->Ln();
			$pdf->Cell(30, 5, "Position", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(80, 5, $position[1], 0, 0, 'L', false);
			$pdf->Cell(30, 5, "", 0, 0, 'L', false);
			$pdf->Cell(3, 5, "", 0, 0, 'L', false);
			$pdf->Cell(80, 5, "", 0, 0, 'L', false);
			$pdf->Ln();			
			
			
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(0, 9, "Scale :", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->SetFont('Times','','9');
			$pdf->Cell(0, 2, "0:Rendah  1:Kurang   2:Cukup   3:Baik   4:Baik Sekali", 0, 0, 'L', false);
			$pdf->Ln();	

			
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(225, 3, "TOTAL AVERAGE", 0, 0, 'C', false);
			$pdf->Ln();
			
			$pdf->Cell(20, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			$pdf->Cell(30, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			$pdf->Cell(30, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			
			$pdf->SetFont('Times','B','16');//<--ukuran font nilai
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell(50, 9, $ave_sum." : ".indexdata(round($ave_sum)), 1, 0, 'C', true);//echo $ave_sum." pertama<br>"; <-- nilai
			$pdf->SetFillColor(255, 255, 255);
			$pdf->Ln();	
			
			
			//mulai baca tabel 1	
			$w=135;			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(67, 7, "Tabel 1  PSIKOGRAM HASIL PEMERIKSAAN PSIKOLOGI  ", 0, 0, 'C', false);
			$pdf->Ln();
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(30, 7, "BIDANG", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(80, 7, "ASPEK - ASPEK", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(16, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			$m=0;
			$query="select * from `tbrctphytbl1` order by `number` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(30, 7, $row['field'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(80, 7, $row['aspect'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					
					//tentukan nilainya
					
					$pdf->Cell(16, 7, indexdata($jawab1[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
			
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer1_value']. " (".indexdata(round($r['answer1_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();		
			
						
			//mulai baca tabel 2		
			$pdf->AddPage();
			$w=135;			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(45, 7, "Tabel 2  HASIL TES MINAT KERJA  ", 0, 0, 'C', false);
			$pdf->Ln();
			
			
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(110, 7, "MINAT KERJA", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(16, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			
			
			$m=0;
			$query="select * from `tbrctphytbl2` order by `number` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(110, 7, $row['aspect'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					
					//tentukan nilainya
					
					$pdf->Cell(16, 7, indexdata($jawab2[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
			
			
			
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer2_value']. " (".indexdata(round($r['answer2_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();	

						
			
			//BACA TABEL 3
			$pdf->Ln();			
			$pdf->Ln();			
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(45, 7, "Tabel 3  	HASIL TES KEPRIBADIAN  ", 0, 0, 'C', false);
			$pdf->Ln();
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(110, 7, "KECENDERUNGAN PRIBADI", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(16, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			
			
			$m=0;
			$query="select * from `tbrctphytbl2` order by `number` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(110, 7, $row['aspect'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					
					//tentukan nilainya
					
					$pdf->Cell(16, 7, indexdata($jawab3[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
			
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer3_value']. " (".indexdata(round($r['answer3_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();		
			
			
			//mulai baca tabel 4		
			$pdf->AddPage();
			$w=135;			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(57, 7, "Tabel 4  	EVALUASI KEMAMPUAN MANAGERIAL  ", 0, 0, 'C', false);
			$pdf->Ln();
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(110, 7, "ASPEK", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(16, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			
			
			$m=0;
			$query="select * from `tbrctphytbl4` order by `number` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(110, 7, $row['aspect'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					
					//tentukan nilainya
					
					$pdf->Cell(16, 7, indexdata($jawab4[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
						
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer4_value']. " (".indexdata(round($r['answer4_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();		
			
			
			
			//BACA TABEL 5
			$pdf->Ln();			
			$pdf->Ln();			
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(83, 7, "Tabel 5  	HASIL PENGAMATAN SELAMA PSIKOTES DAN WAWANCARA  ", 0, 0, 'C', false);
			$pdf->Ln();
			
			
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(110, 7, "ASPEK", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(16, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			$w=135;		
			$query="select * from `tbrctphytbl5` order by `number` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(110, 7, $row['aspect'], 0, 0, 'L', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					
					//tentukan nilainya
					
					$pdf->Cell(16, 7, indexdata($jawab5[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
			
			
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer5_value']. " (".indexdata(round($r['answer5_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();		
						
			//baca kurva			
			//BACA TABEL 6
			$pdf->Ln();			
			$pdf->Ln();			
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
			$pdf->Ln();		
//			echo $empid."<br>";
			//$pdf->Image('image/graphic/image_'.$empid.'.png',8,210);
			$pdf->Ln();		
			//================================================================================== END
		
			//baca assesment 
			//mulai baca tabel
			//$query1="select * from `tbrctassfacanswa` ".getMyCookies("queryrct");
			$select1 = "SELECT `tbrctphyfacanswa`.* ,
				  `tbrctpersinfa`.*,
				  `tbrctrequesta`.`name_rq` , 
				  `tbrctrequesta`.`company_rq` , 
				  `tbrctrequesta`.`position_rq` , 
				  `tbrctrequesta`.`division_rq` , 
				  `tbrctrequesta`.`dept_rq` , 
				  `tbrctrequesta`.`title_rq` 				  
		   FROM `tbrctphyfacanswa` inner join (`tbrctpersinfa` inner join `tbrctrequesta` on `tbrctpersinfa`.`requestid` = `tbrctrequesta`.`requestid`) on  `tbrctphyfacanswa`.`empid` = `tbrctpersinfa`.`empid`";
			$wher1 = "`tbrctpersinfa`.`company_dest`='$companyids'";
			$where1="";
				if (!empty($requestid)){
					if(!empty($where))$where.=" AND ";
					$where1.=" `tbrctpersinfa`.`requestid` = '$requestid'";
				}
				if(!empty($empid)){
					if(!empty($where))$where.=" AND ";
					$where1.="`tbrctpersinfa`.`empid`= '$empid'";
				}
				if(!empty($divisionid)){
					if(!empty($where))$where.=" AND ";
					$where1.="`tbrctrequesta`.`division_rq`='$divisionid'";
				}
				if(!empty($titleid)){
					if(!empty($where))$where.=" AND ";
					$where1.="`tbrctrequesta`.`title_rq`='$titleid'";
				}	
			if(!empty($where)){
				$para1.=" Where ".$where1;
			}else{
				$para1.=" Where ".$wher1;
			}
			
			$query1=$select1.$para1;
			//echo $query1;		
			$mys=sql_query($query1);
			$ass=sql_fetch_array($mys);
			$answer1_level=explode(",",$ass['answer1_level']);
			$answer1_value=$ass['answer1_value'];
			
			$pdf->AddPage();
			$w=160;			
			$pdf->SetFont('Times','B','7');			
			$pdf->Cell(45, 7, "ASSESMENT FACTOR", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(5, 7, "Scale :", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(80, 3, "1: Tidak Terstruktur  2: Campuran  3: Terstruktur  4:Sangat Terstruktur", 0, 0, 'C', true);
			$pdf->Ln();
			$pdf->Ln();
			
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(8, 7, "No", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			//$pdf->MultiCell(120, 5, "Description", 0);
			$pdf->Cell(120, 7, "Description", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			

			$pdf->Cell(30, 7, "Nilai", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->SetFont('Times','','7');
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			
						
			$m=0;
			$query="select * from `tbrctassfaca` order by `number_id` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->Cell(8, 7, $row['number_id'], 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->MultiCell(125, 7, $row['descr'], 10);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					//tentukan nilainya
					
					$pdf->Cell(50, 7, indexdata1($answer1_level[$n]), 0, 0, 'C', true);
					$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
					$pdf->SetFont('Times','','7');
					$pdf->Ln();
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();					
					$n++;
				}
			}
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(135, 7, "Average Value = ".$r['answer1_value']. " (".indexdata1(round($r['answer1_value'])).")", 0, 0, 'C', true);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();		
			
			
					
		}	
		
		
		
		$pdf->Output();
		$pdf->Close();
	}else{
		echo "<strong>No Record's Found...</strong>";	
	}
	
	function indexdata($data){
		switch ($data){
			case "0":return "Rendah";break;
			case "1":return "Kurang";break;
			case "2":return "Cukup";break;
			case "3":return "Baik";break;
			case "4":return "Baik Sekali";break;
		}
	}
	
	function indexdata1($data){
		switch ($data){			
			case "1":return "Tidak Terstruktur";break;
			case "2":return "Campuran";break;
			case "3":return "Terstruktur";break;
			case "4":return "Sangat Terstruktur";break;
		}
	}
	
	
?>