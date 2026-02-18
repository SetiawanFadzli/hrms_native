<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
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
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	
	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	
	if(!$row){
		$query="select * from `tbtcompanya` where `companyname`='".$compn[1]."' ORDER BY `branchfr` LIMIT 1";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
	}
	
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	$temp="";
	
	if(!empty($row['imagedir'])) $temp=$row['imagedir'];
	
	$norequesteval=getMyCookies("querytra");
	$query="select * from `tbtraconna`".$norequesteval." order by `trainingid` desc";
	//echo $query;
	$sql=sql_query($query);
	$num=sql_num_rows($sql);
	
	if(empty($num)){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('P','mm','A4');
		
		$w=190;
		
		while($r=sql_fetch_array($sql)){
			$noreff=$r['trainingid'];
			$word=$r['conclusion'];
			$qry="Select * from `tbtrarequesta` where `norequest`='$noreff' and `attendee` like '%$r[attendee]%'";
			
			$msql1=sql_query($qry);
			$d=sql_fetch_array($msql1);
			
			$s="select `firstname`, `midname`, `lastname`, `positionid`, `divisionid`, `deptid` from `tbempinfa` where `empid`='$r[attendee]'";
			$q=sql_query($s);
			$r2=sql_fetch_array($q);
			
			$name=$r2['firstname']." ".$r2['midname']." ".$r2['lastname'];
			$ex_position = explode(",",$r2['positionid']);
			$position = $ex_position[1];
			$ex_division = explode(",",$r2['divisionid']);
			$division = $ex_division[1];
			$ex_department = explode(",",$r2['deptid']);
			$department = $ex_department[1];
			$topic=$d['topic'];
			
			$comps=@explode(",", $r['companyid']);
			$divs=@explode(",", $r['divisionid']);
			$depts=@explode(",", $r['deptid']);
			$titles=@explode(",", $r['titleid']);
			$empid=$r['empid'];
			
			$pdf->AddPage();
			$pdf->SetFont('Arial','B','12');
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Arial','B','11');
			$pdf->Cell(0, 5, "Evaluation Of Training", 0, 0,'C');
			$pdf->SetFont('Arial','','10');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(27, 5, "Subject", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->Cell(160, 5, $topic, 0, 0,'L',false);
			$pdf->Ln();
			$pdf->Cell(27, 5, "Date", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->Cell(160, 5, date("d F Y", strtotime($r['updated'])), 0, 0,'L',false);
			$pdf->Ln();
			$pdf->Cell(27, 5, "Name", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->SetFont('Arial','B','10');
			$pdf->Cell(160, 5, $name, 0, 0,'L',false);
			$pdf->SetFont('Arial','','10');
			$pdf->Ln();
			$pdf->Cell(27, 5, "Position", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->SetFont('Arial','B','10');
			$pdf->Cell(160, 5, $position, 0, 0,'L',false);
			$pdf->SetFont('Arial','','10');
			$pdf->Ln();
			$pdf->Cell(27, 5, "Division", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->SetFont('Arial','B','10');
			$pdf->Cell(160, 5, $division, 0, 0,'L',false);
			$pdf->SetFont('Arial','','10');
			$pdf->Ln();
			$pdf->Cell(27, 5, "Department", 0, 0,'L',false);
			$pdf->Cell(3, 5, ":", 0, 0,'L',false);
			$pdf->SetFont('Arial','B','10');
			$pdf->Cell(160, 5, $department, 0, 0,'L',false);
			$pdf->SetFont('Arial','','10');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(0, 5, "We  would  appreciate  your  honest  evaluation  and  comments  about  the  way  this  training  was  conducted  and how", 0, 1,'L',false);
			$pdf->Cell(0, 5, "effective  it  was  teaching  you  about  the  subject  matter.", 0, 1,'L',false);
			$pdf->Ln();
			$pdf->Cell(0, 5, "The  answer  to  this  conclusion  will  help  us  evaluate  the  training  and,  if  necessary  make  improvements.", 0, 1,'L',false);
			$pdf->Ln();
			
			$query1="select * from `tbtraevalattendeea`".$norequesteval." and `empid`='$empid' order by `norequest` desc";
			$sql1=sql_query($query1);
			$totalpra=0;
			$totalmaxpra=0;
			$totalpasca=0;
			$totalmaxpasca=0;
					
			while($record=sql_fetch_array($sql1)){
				$pra=explode(",",$record['eval_levelpra']);
				$pasca=explode(",",$record['eval_level']);
		
				for($a=0;$a<count($pra);$a++){
					$totalpra=($totalpra + $pra[$a]);
					$totalmaxpra=$totalmaxpra+5;
				}
				
				for($a=0;$a<count($pasca);$a++){
					$totalpasca=($totalpasca + $pasca[$a]);
					$totalmaxpasca=$totalmaxpasca+5;
				}
				
				$qr1="Select * from `tbtraparamconca`";
				$qr2="Select * from `tbtraparamvalueevala`";
				$msql=sql_query($qr2);
				
				$nilaipra=0;
				$nilaipasca=0;
				$totalnilaieval=0;
				
				while ($dat=sql_fetch_array($msql)){
					if ($dat['name']=="Pra Evaluation"){
						$valuepra=$dat['value'];
						$nilaipra=($valuepra / $totalmaxpra) * $totalpra;
					}else{
						$valuepasca=$dat['value'];
						$nilaipasca=($valuepasca / $totalmaxpasca) * $totalpasca;
					}
				}
				
				$totalnilaieval=$nilaipra+$nilaipasca; //untuk dapetin totalnya
				$totalnilaieval=floor($totalnilaieval);
				$msql=sql_query($qr1);
				
				while ($dat=sql_fetch_array($msql)){
					$lowvalue=$dat['low_value'];
					$maxvalue=$dat['height_value'];
					
					if($totalnilaieval>=$lowvalue && $totalnilaieval<=$maxvalue){
						$nilai=$dat['descr'];
					}
				}
			}	
			
			$pdf->SetFont('Arial','B','9');
			$pdf->Cell(0, 5, "Conclusion :", 0, 1,'L',false);
			$pdf->SetFont('Arial','','9');
			
			$count_str=strlen($word);
			$cf=ceil($count_str / 100);
			$u=0;
			
			for($g=1;$g<=$cf;$g++){
				$rword=substr($word,$u,100);
				$pdf->cell(0, 5, $rword, 0, 0, 'L', false);
				$pdf->Ln();	
				$u+=100;
			}
				
		}
		$pdf->Output();
		$pdf->Close();
	}
?>