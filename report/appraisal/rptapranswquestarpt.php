<?php
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	require ("function_file/function_convertmoney.php");	
	require ("function_file/function_terbilang.php");	
	require ("function_file/function_crypt.php");	
	require_once ("report/fpdf16/fpdf.php");
	$username=getMyCookies("keico_username");
	$now=date("Y-m-d");
	$idquest=$_GET["idquest"];
	
	$query="select * from `tbaprquesanswa` where `idquest`='$idquest' LIMIT 1";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$ttl=intval(sql_num_rows($mysql));
	if ($ttl==0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$arranswer=explode(",", $r['arranswer']);
		
		$query="select * from `tbtcompanya` where `branchfr`='1,top level'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$r['companyid']."'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
		}
		
		$companyid=$row['companyid'];
		$company=$row['companyname'];
		$temp="";
		
		if(!empty($row['imagedir'])){
			$image = ImageCreateFromString($row['imagedir']); 
			$temp = 'IMGLOGO_'.$companyid.'.jpg'; 
			ImageJPEG($image,$temp,75); 
		}
		
		$query="select * from `tbempinfa` where `empid`='".$r['empid']."'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		
		$dt1=mktime(0, 0, 0, substr($r['datefr'], 5, 2), substr($r['datefr'], 8, 2), substr($r['datefr'], 0, 4));
		$dt2=mktime(0, 0, 0, substr($r['datetl'], 5, 2), substr($r['datetl'], 8, 2), substr($r['datetl'], 0, 4));
		
		$pdf = new FPDF('P','mm', 'A4');
		$pdf->AddPage();
		$pdf->SetFont('Times','B','12');
		if(!empty($temp)){$pdf->Image($temp,95,5,20,20);unlink($temp); $pdf->Cell(0, 18, "", 0, 1,'C');}
		$pdf->Cell(0, 5, $company, 0, 0,'C');
		$pdf->Ln();
		$pdf->SetFont('Times','B','11');
		$pdf->Cell(0, 5, "Appraisal - Answer Questionnaire", 0, 0,'C');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Times','B','10');
		$pdf->Cell(0, 5, "", 0, 0, 'L');
		$pdf->Ln();
		$pdf->SetFont('Times','','10');
		$pdf->Cell(30, 5, "ID Quest", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0, 'C');
		$pdf->Cell(68, 5, $r['idquest'], 0, 0, 'L');
		$pdf->SetFont('Times','B','11');
		$pdf->Cell(80, 5, "SCORE", 0, 0, 'C');
		$pdf->SetFont('Times','','10');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Employee ID", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['empid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Name", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(68, 5, $name, 0, 0, 'L');
		$pdf->SetFont('Times','B','25');
		$pdf->Cell(80, 5, $r['totalvalue'], 0, 0, 'C');
		$pdf->SetFont('Times','','10');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Company", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['companyid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Division", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(147, 5, $r['divisionid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Department", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['deptid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Title", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['titleid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Position", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['positionid'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Assessment", 0, 0, 'L');
		$pdf->Cell(3, 5, ":", 0, 0,'C');
		$pdf->Cell(148, 5, $r['assessment'], 0, 0, 'L');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Times','B','10');
		$pdf->Cell(0, 5, "Questionnaire :", 0, 0, 'L');
		$pdf->Ln();
		$pdf->SetFont('Times','','10');
		$query="select * from `tbaprquesta` where `idquest`='".$r['idquest']."' order by `numberquest` asc";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$lenchar=strlen($row['askdesc']);
			$lenchar=($lenchar==0)?1:$lenchar + 100;
			$modlen=intval($lenchar / 101);
			$modlen=($modlen<1)?1:$modlen++;
			for($i=1;$i<=$modlen;$i++){
				$pdf->Cell(5, 5, "", 0, 0, 'L');
				
				if($i == 1){
					$pdf->Cell(4, 5, $row['numberquest'].". ", 0, 0, 'R');		
					$pluschar=0;
				}else{
					$pdf->Cell(4, 5, "", 0, 0, 'L');	
					if($i == 2){$pluschar=1;}else{$pluschar=0;}
				}
				
				if ($i == 1){
					$tempchar=0;$dumpchar=0;
				}
				
				$ask=substr($row['askdesc'], (100 * ($i - 1)) + $pluschar - $tempchar + $dumpchar, 100 - $dumpchar);
				
				if ($i != $modlen){
					if(substr($row['askdesc'], (100 * $i) + 1, 1) != " "){
						for($j=1;$j<=10;$j++){
							if (substr($ask, strlen($ask) - $j, 1) == " "){
								$dumpchar=$j;
								$tempchar=$j;
								break;
							}
							
							if ($j == 10){$dumpchar=0; $tempchar=0;}
						}
					}
				}
				
				if ($i == 1){
					$tempchar=0;$dumpchar=0;
				}
				
				$ask=rtrim(substr($row['askdesc'], (100 * ($i - 1)) + $pluschar - $tempchar + $dumpchar, 100 - $dumpchar));
				
				$pdf->Cell(171, 5, $ask, 0, 0, 'J');
				$pdf->Ln();
			}
			
			if(strtolower($arranswer[$row['numberquest'] - 1]) == "a"){
				$acheck="  *";
				$bcheck="";
				$ccheck="";
				$dcheck="";
				$echeck="";
			}else if(strtolower($arranswer[$row['numberquest']- 1]) == "b"){
				$acheck="";
				$bcheck="  *";
				$ccheck="";
				$dcheck="";
				$echeck="";
			}else if(strtolower($arranswer[$row['numberquest']- 1]) == "c"){
				$acheck="";
				$bcheck="";
				$ccheck="  *";
				$dcheck="";
				$echeck="";
			}else if(strtolower($arranswer[$row['numberquest']- 1]) == "d"){
				$acheck="";
				$bcheck="";
				$ccheck="";
				$dcheck="  *";
				$echeck="";
			}else if(strtolower($arranswer[$row['numberquest']- 1]) == "e"){
				$acheck="";
				$bcheck="";
				$ccheck="";
				$dcheck="";
				$echeck="  *";
			}
			
			$pdf->Cell(10, 5, "", 0, 0, 'L');
			$pdf->Cell(0, 5, "a. ".$row['choicea'].$acheck, 0, 0, 'L');
			$pdf->Ln();
			$pdf->Cell(10, 5, "", 0, 0, 'L');
			$pdf->Cell(0, 5, "b. ".$row['choiceb'].$bcheck, 0, 0, 'L');
			$pdf->Ln();
			$pdf->Cell(10, 5, "", 0, 0, 'L');
			$pdf->Cell(0, 5, "c. ".$row['choicec'].$ccheck, 0, 0, 'L');
			$pdf->Ln();
			$pdf->Cell(10, 5, "", 0, 0, 'L');
			$pdf->Cell(0, 5, "d. ".$row['choiced'].$dcheck, 0, 0, 'L');
			$pdf->Ln();
			$pdf->Cell(10, 5, "", 0, 0, 'L');
			$pdf->Cell(0, 5, "e. ".$row['choicee'].$echeck, 0, 0, 'L');
			$pdf->Ln();
			$pdf->Ln();
		}
		$pdf->Output();
		$pdf->Close();
	}
?>