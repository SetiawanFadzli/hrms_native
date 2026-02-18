<?php
	include "function_file/function_cookies.php";
	require_once ("report/fpdf16/fpdf.php");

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
	

	$companyids = getMyCookies("companyidrct");
	
//echo "username : ".$username."<br>Request ID : ".$requestid."<BR>empid : ".$empid."<br>Company . ".$companyid."<br> Division.".$divisionid."<br>Department. ".$deptid."<br>Title. ".$titleid;	
	$compn = @explode(",",$companyids);
	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";

	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	if(!$row){
		$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
	}
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	$temp="";
	if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
	
	$empid=(getMyCookies("empidrct")==""?getMyCookies('keico_empid'):getMyCookies("empidrct"));
	$query="select * from `tbrctpersinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	if(empty($num)){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('P','mm','A4');
		
		$w=190;
		
		while($r=sql_fetch_array($mysql)){
			$comps=@explode(",", $r['company']);
			$comp=$comps[1];
			$divs=@explode(",", $r['division']);
			$div=$divs[1];
			$depts=@explode(",", $r['department']);
			$dept=$depts[1];
			$titles=@explode("^", $r['title_req']);
			$ttltitle=intval(count($titles) / 3) + 1;
			
			$title=array();
			
			for($i=0;$i<count($titles);$i++){
				$titlenm=@explode(",", $titles[$i]);
				$title[$i]=$titlenm[1];
			}
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			//if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Recruitment - Jobs Applicant", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Applicant Information", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Recruit ID", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(80, 6, $r['empid'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(80, 6, $r['firstname']." ".$r['midname']." ".$r['lastname'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(23, 6, "Proposed Position", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$position=explode(',',$r['positionid']);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(42.8, 6, $position[1], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Citizen ID", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['citizenid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "Proposed Title", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$title=explode(',',$r['titleid']);
			$pdf->Cell(45.8, 6, $title[1], 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();				
			
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Personal Information1", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Home Town", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['hometown'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Birthday", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['birthday'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Email", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['email'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Home HP", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['homehp'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Home Telp", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['hometelp'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Home Fax", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['homefax'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			
						
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Personal Information2", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Permanent Address", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['address1'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "City", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['city1'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Province", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['province1'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Post Code", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['postcode1'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			//untuk emergency
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Emergency Information", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			
			
			$query="SELECT * FROM `tbrctemergencya` where `empid`='$r[empid]'";
			$mys=sql_query($query);
			while($em=sql_fetch_array($mys)){
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(30, 6, "Name", 0, 0, 'L', false);
				$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
				$pdf->Cell(80, 6, $em['name_family'], 0, 0, 'L', false);
				$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
				$pdf->Cell(3, 6, "", 0, 0, 'C', false);
				$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(30, 6, "Status", 0, 0, 'L', false);
				$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
				$pdf->Cell(80, 6, $em['status_family'], 0, 0, 'L', false);
				$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
				$pdf->Cell(3, 6, "", 0, 0, 'C', false);
				$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(30, 6, "Address", 0, 0, 'L', false);
				$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
				$pdf->Cell(80, 6, $em['address'], 0, 0, 'L', false);
				$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
				$pdf->Cell(3, 6, "", 0, 0, 'C', false);
				$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(30, 6, "Telp.", 0, 0, 'L', false);
				$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
				$pdf->Cell(80, 6, $em['telpnum'], 0, 0, 'L', false);
				$pdf->Cell(23, 6, "", 0, 0, 'L', false);			
				$pdf->Cell(3, 6, "", 0, 0, 'C', false);
				$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
			
			}
						
			
			
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();	
		}
		
		$pdf->Cell(80, 6, "Perhatian : Pada saat dipanggil harap membawa berkas ini", 0, 0, 'L', false);
		@unlink($temp); // Delete temporary image
		
		$pdf->Output();
		$pdf->Close();
	}
?>