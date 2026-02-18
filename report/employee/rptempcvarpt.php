<?php
	require_once ("function_file/function_pass.php");
	require_once "function_file/function_cookies.php";
	require_once ("report/fpdf16/fpdf.php");	
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$query="select * from `tbtcompanya` where `branchfr`='1,top level'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	if(!$row){
		$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$query_sql="select * from [dbo].[tbtcompanya] ORDER BY [branchfr] ASC";
		$exe=sql_query($query, $query_sql);
		$row=sql_fetch_array($exe);
	}
	
	
	$keico_username = getMyCookies("keico_username");
	$WHERE=getMyCookies("queryemp");
	$n=0;
	$pdf = new FPDF('P','mm', 'A4');
	$pdf->SetFont('Arial', '', 12);
	
	if (empty($WHERE)){
		$query="select * from `tbempinfa`";
	}else{
		$query="select * from `tbempinfa` where ".$WHERE;
	}
	
	$gambar = "images/blank.jpg";
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	while($r=sql_fetch_array($mysql)){
		$n++;		
		
		// Set Data Employee
		$imagedir=(empty($r['imagedir'])? $gambar: $r['imagedir']);
		if(!file_exists($imagedir)) $imagedir=$gambar;
		$name="";
		$firsttitle=CEK_LOG($r['empid'],"firsttitle");
		$edutitle=CEK_LOG($r['empid'],"edutitle");
		$edutitlefirst=CEK_LOG($r['empid'],"edutitlefirst");
		if($firsttitle<>""){
			$name.=$firsttitle.". ";
		}
		if($edutitlefirst<>""){
			$name.=$edutitlefirst.". ";
		}
		
		$name.=$r['firstname'];
		$name.=(empty($r['midname']))?"":" ".$r['midname'];
		$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
		if($edutitle<>""){
			$name.=", ".$edutitle;
		}
		$no_telp=$r['intphone'];
		$email=$r['email'];
		$positions=explode(",",$r['positionid']);
		$position=$positions[1];
		$depts=explode(",",$r['deptid']);
		$dept=$depts[1];
		
		if(strtolower($position)=="director" && !empty($r['companyid'])){
			$companys=explode(",",$r['companyid']);
			$title=$position." of ".$companys[1];
		}else{
			$title=$position." ".$dept;
		}
		
		$now=date("Y-m-d");
		$diff=0;	//get experience working from get tbempexprhista
		$exprnc1=0;
		/*$query="select * from `tbempexprhista` where `empid`='" .$r['empid']."'";
		$exe=sql_query($query);
		
		while($row=sql_fetch_array($exe)){
			$date1=$row['datefr'];
			$date2=$row['datetl'];	
			$diff += abs(strtotime($date2) - strtotime($date1));
		}*/
		
		$rsgn=$r["resigndate"] == "0000-00-00" || $r["resigndate"] == ""? "9999-99-99": $r["resigndate"];
		
		if($rsgn <= $now && strtolower($r["empstsid"]) == "2,permanent" && strtolower($r["empstsid"]) || "3,not active") 
			$yr=floor((strtotime($rsgn) - strtotime($r["hiredate"])) / (86400 * 365));
			
		if($rsgn > $now && strtolower($r["empstsid"]) == "2,permanent" && strtolower($r["empstsid"]) || "3,not active") 
			$yr=floor((strtotime($now) - strtotime($r["hiredate"])) / (86400 * 365));
		
		if(strtolower($r["empstsid"]) == "1,contract"){
			$query="select * from `tbempappointltra` where `empid`='" .$r['empid']."' ORDER BY `datetl` DESC";
			$exe=sql_query($query);		
			$row=sql_fetch_array($exe);
			$rsgn=$row['datetl'];
			
			if($rsgn <= $now) 
				$yr=floor((strtotime($rsgn) - strtotime($r["hiredate"])) / (86400 * 365));
			else
				$yr=floor((strtotime($now) - strtotime($r["hiredate"])) / (86400 * 365));
		}
			
		$exprnc=$years + $yr;
		
		$datefr=$r["hiredate"];
		if($r["resigndate"] > $now){
			$datetl=$now;
		} else {
			$datetl=$r["resigndate"];
		}
		
		$diff += abs(strtotime($datetl) - strtotime($datefr));
		$years = floor($diff / (365*60*60*24));
		$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
		$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
		$exprnc = $years . " Years   " . ($months > 0? $months . " Month": "");
		
		$companyid=substr($r['companyid'],0,strlen($r['companyid'])-strlen(strstr($r['companyid'],",")));//load gambar logo company
		$query="select * from `tbtcompanya` where `companyid`='".$companyid."'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if ($row){
			$temp2=$row['imagedir'];
		}		
		
		$query="select * from `tbemppersinfa` where `empid`='".$r['empid']."'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if ($row){
			$ybirth=substr($row['birthday'],0,4);
			$mbirth=substr($row['birthday'],5,2);
			$dbirth=substr($row['birthday'],8,2);
			$calbirth=mktime(0,0,0,$mbirth,$dbirth,$ybirth);
			$birthday=date("d",$calbirth)." ".date("F",$calbirth)." ".date("Y",$calbirth);
			$ynow=date("Y");
			$yearsold=floor((strtotime(date("Y-m-d")) - strtotime($row['birthday'])) / (86400 * 365));
			$city=$row['city1'];
			$national=$row['nationality'];
			$genders=explode(",",$row['genderid']);
			$gender=$genders[1];
			$maritals=explode(",",$row['maritalid']);
			$marital=$maritals[1];
			$address1=$row['address1'];
			$address2=$row['address2'];
		}else{
			$yearsold=0;
			$birthday="---";
			$national="---";
			$gender="---";
			$marital="---";
		}
		
		$p=0;
		$query="select * from tbemplanguagea` where `empid`='".$r['empid']."'";
		$exe=sql_query($query);
		
		while($row=sql_fetch_array($exe)){
			$p++;
			if ($p>1){$lang.=", ";}
			$langs=explode(",", $row['langid']);
			$lang.=ucfirst($langs[1]);
			if($p==3){break;}
		}
		
		if ($p==0){$lang="";}
		
		$k=0;
		$neduc=0;
		$educ=array();
		$educgr=array();
		$educnm=array();
		$query="select * from `tbempeducationa` where `empid`='".$r['empid']."'";
		$exe=sql_query($query);
		
		while($row=sql_fetch_array($exe)){
			$neduc++;
			$k++;
			$educs=explode(",", $row['eduid']);
			$educ[$k]=$educs[0];
			$educgrd[$k]=$educs[1];
			$educnm[$k]=$row["schooln"];
			$educyr[$k]=substr($row["datetl"], 0, 4);
			$educplc[$k]=$row["placee"];
			$educdescr[$k]=$row["descr"];
			
			$query="select * from `tbteducationa` where `eduid`='".$educ[$k]."'";
			$exe2=sql_query($query);
			$row2=sql_fetch_array($exe2);
			$educgr[$k]=intval($row2["grade"]);
		}
		
		$greduc="";
		
		for ($i=1;$i<=$k;$i++){
			if($i==1){
				//$greduc=$educnm[$i];
				$greduc=$educgrd[$i];
			}else{
				//$greduc=($educgr[$i-1]<=$educgr[$i])?$educnm[$i]:$greduc;
				$greduc=($educgr[$i-1]<=$educgr[$i])?$educgrd[$i]:$greduc;
			}
		}		
		
		$wexp=0;
		$respon=array();
		$responsibility=array();
		$descr=array();
		$dexp1=array();
		$mexp1=array();
		$yexp1=array();
		$dexp2=array();
		$mexp2=array();
		$yexp3=array();
		$comexp=array();
		$periode=array();
		$posexp=array();
		
		$query="select * from `tbempexprhista` where `empid`='".$r['empid']."' Order By `datefr` ASC";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$wexp++;
			$dexp1[$wexp]=substr($row['datefr'],8,2);
			$mexp1[$wexp]=substr($row['datefr'],5,2);
			$yexp1[$wexp]=substr($row['datefr'],0,4);
			$dexp2[$wexp]=substr($row['datetl'],8,2);
			$mexp2[$wexp]=substr($row['datetl'],5,2);
			$yexp2[$wexp]=substr($row['datetl'],0,4);
			
			$diff = abs(strtotime($row['datetl']) - strtotime($row['datefr']));
			$years = floor($diff / (365*60*60*24));
			$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
			$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
			$duration[$wexp]=($years != 0? $years . " Years ": "") . ($months != 0? $months . " Months": "");
			
			$periode[$wexp]=date("M", mktime(0,0,0,$mexp1[$wexp],$dexp1[$wexp],$yexp1[$wexp]))." ".$yexp1[$wexp]." - ";
			$periode[$wexp].=date("M", mktime(0,0,0,$mexp2[$wexp],$dexp2[$wexp],$yexp2[$wexp]))." ".$yexp2[$wexp];
			$comexp[$wexp]=$row['company'];
			$posexp[$wexp]=(stristr($row['lastposition'], " ") == ""? ucfirst($row['lastposition']): $row['lastposition']);
			$place[$wexp]=$row['company'] . " | " . $row['address'];
			$salry[$wexp]="IDR " . number_format(intval($row['lastsalary']), 0, ",", ".");
			$descr[$wexp]=($row['descr'] != ""? $row['descr']: "--------------------------------");
			$respons[$wexp]=explode(";", $row['responsibility']);
			$responsibility[$wexp]=$row['responsibility'];
			
			for ($i=1;$i<=count($respons[$wexp]);$i++){
				$respon[$wexp][$i]=ltrim($respons[$wexp][$i-1]);				
			}
		}		
		
		$wtra=0;
		$addresstra="";
		$tptra="";
		$query="select * from `tbemptraininga` where `empid`='".$r['empid']."' Order By `datefr` ASC";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$wtra++;
			$tratopic[$wtra]=$row['topic'];
			$dtra=substr($row['datefr'],8,2);
			$mtra=substr($row['datefr'],5,2);
			$ytra=substr($row['datefr'],0,4);
			$tptra[$wtra]=$row['descr'];
			$traaddr[$wtra]=$row['address'];
			$traprov[$wtra]=$row['provider'];
			$addresstra[$wtra]=$row['address'];
			if(!empty($row['provider'])){$addresstra[$wtra].=" - ".$row['provider'];}
			$dttra[$wtra]=date("M", mktime(0,0,0,$mtra,$dtra,$ytra))." - ".$ytra;
		}	
		
		$wfam=0;
		$query="select * from `tbempfamilya` where `empid`='".$r['empid']."' Order By `born` ASC";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$wfam++;
			$famname[$wfam]=$row['name_family'];
			$famstatus[$wfam]=$row['status_family'];
			list($id, $famsex[$wfam])=explode(",", $row['sex']);
			$famtelp[$wfam]=$row['telpnum'];
			$famaddr[$wfam]=$row['address'];
		}	
		
		$wemergency=0;
		$query="select * from `tbempemergencya` where `empid`='".$r['empid']."' Order By `born` ASC";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$wemergency++;
			$emername[$wemergency]=$row['name_family'];
			$emerstatus[$wemergency]=$row['status_family'];
			list($id, $emersex[$wemergency])=explode(",", $row['sex']);
			$emertelp[$wemergency]=$row['telpnum'];
			$emeraddr[$wemergency]=$row['address'];
		}	
		
		$ncert=0;
		$query="select * from `tbempcertificatea` where `empid`='".$r['empid']."' Order By `yearfr` ASC";
		$exe=sql_query($query);
		while($row=sql_fetch_array($exe)){
			$ncert++;
			$certyr[$ncert]=$row['yearfr'];
			list($id, $certnm[$ncert])=explode(",", $row['certificate']);
			$certdescr[$ncert]=$row['descr'];
		}	
		// End Set Data Employee
				
		// Untuk Data Personal
		$pdf->AddPage();		
		$w=182;
		$pdf->SetLineWidth(0.25);
		
		//logo pers
		
		// Create Temporary Image'
		if(!empty($imagedir)){$pdf->Image($imagedir, 14, 10, 30, 40);}
		$pdf->Cell(1, 1, "", 0, 0, "L");
		$pdf->Ln();
		
		$pdf->SetFont('arial', 'B', '13');
		$pdf->Cell(38); $pdf->Cell(1, 5, $name, 0, 0, "L");
		$pdf->Ln();
		
		$pdf->SetFont('arial', '', '10');
		$pdf->Cell(38); $pdf->Cell(1, 5, $title, 0, 0, "L");
		$pdf->Ln();
		
		$pdf->SetFont('arial', '', '8');
		$pdf->Cell(38); 
		$pdf->Cell(23, 5, $no_telp, 0, 0, 'L');
		$pdf->Cell(0.1, 5, "|", 0, 0, 'C');
		$pdf->Cell(45, 5, $email, 0, 0, 'C');
		$pdf->Cell(0.1, 5, "|", 0, 0, 'C');
		$pdf->Cell(20, 5, $yearsold . " Years Old", 0, 0, 'C');
		$pdf->Cell(0.1, 5, "|", 0, 0, 'C');
		$pdf->Cell(20, 5, $city, 0, 0, 'L');		
		$pdf->Ln();
		
		$pdf->Cell(38); 
		$pdf->SetFont('arial', '', '8');
		$pdf->SetTextColor(85, 85, 85);
		$pdf->Cell(33, 5, "Experience", 0, 0, "L");
		$pdf->SetFont('arial', '', '9');
		$pdf->SetTextColor(0, 0, 0);
		$pdf->Cell(55, 5, $exprnc , 0, 0, "L");
		$pdf->Ln();
		
		$pdf->Cell(38); 	
		$pdf->SetFont('arial', '', '8');
		$pdf->SetTextColor(85, 85, 85);
		$pdf->Cell(33, 5, "Date & Place of Birth", 0, 0, "L");
		$pdf->SetFont('arial', '', '9');
		$pdf->SetTextColor(0, 0, 0);
		$pdf->Cell(55, 5, $birthday, 0, 0, "L");
		$pdf->Ln();
		
		$pdf->Cell(38); 	
		$pdf->SetFont('arial', '', '8');
		$pdf->SetTextColor(85, 85, 85);
		$pdf->Cell(33, 5, "Sex / Marital Status", 0, 0, "L");
		$pdf->SetFont('arial', '', '9');
		$pdf->SetTextColor(0, 0, 0);
		$pdf->Cell(55,5,$gender." / ".$marital,0,0,"L");
		$pdf->Ln();
		
		$pdf->Cell(38); 	
		$pdf->SetFont('arial', '', '8');
		$pdf->SetTextColor(85, 85, 85);
		$pdf->Cell(33, 5, "Education", 0, 0, "L");
		$pdf->SetFont('arial', '', '9');
		$pdf->SetTextColor(0, 0, 0);
		$pdf->Cell(55,5,(empty($greduc))?"---":$greduc,0,0,"L");
		$pdf->Ln();
		
		$pdf->Cell(38); 	
		$pdf->SetFont('arial', '', '8');
		$pdf->SetTextColor(85, 85, 85);
		$pdf->Cell(33, 5, "Address", 0, 0, "L");
		$pdf->SetFont('arial', '', '9');
		$pdf->SetTextColor(0, 0, 0);
		$pdf->multiCell(105, 5, $address1, 0, "L", 0);		
		$pdf->Ln();
		
		// Untuk Work Experience
		if ($wexp!=0){			
			$pdf->SetFont('arial','B','10');
			$pdf->Cell(100,5,"Experience", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $wexp; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35, 3.5, $periode[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '10');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 3.5, $posexp[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35, 5, $duration[$i], 0, 0, 'L');
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $place[$i], 0, 0, 'L');
				$pdf->Ln();	
				
				$pdf->Cell(178.5, 2, "", 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35);
				$pdf->Cell(18, 3, "Month Salary", 0, 0, 'L');
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 3, $salry[$i], 0, 0, 'L');
				$pdf->Ln();	
				
				$pdf->Cell(178.5, 3, "", 0, 0, 'L');
				$pdf->Ln();		
				
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35);
				$pdf->MultiCell(138.5, 3, $descr[$i], 0, 'L', 0);
				$pdf->Ln();			
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Data Work Experience
		
		// Certificate Data
		if ($ncert!=0){			
			$pdf->SetFont('arial','B','10');
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(100,5,"Certificate", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $ncert; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35, 3.5, $certyr[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '10');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 3.5, $certnm[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->Cell(35);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $certdescr[$i], 0, 0, 'L');
				$pdf->Ln();	
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Data Certificate
		
		// Education Data
		if ($neduc!=0){			
			$pdf->SetFont('arial','B','10');
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(100,5,"Education", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $neduc; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35, 3.5, $educyr[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '10');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 3.5, $educnm[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->Cell(35);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $educgrd[$i] . " | " . $educplc[$i], 0, 0, 'L');
				$pdf->Ln();	
						
				$pdf->Cell(1);
				$pdf->Cell(35);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $educdescr[$i], 0, 0, 'L');
				$pdf->Ln();	
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Data Education
		
		// Training Courses Data 
		if ($wtra!=0){			
			$pdf->SetFont('arial','B','10');
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(100,5,"Trainings / Courses", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $wtra; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(35, 3.5, $dttra[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '10');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 3.5, $tratopic[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->Cell(35);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $traprov[$i] . " | " . $traaddr[$i], 0, 0, 'L');
				$pdf->Ln();	
												
				if($tptra[$i] != ""){
					$pdf->Cell(1);
					$pdf->Cell(35);
					$pdf->SetFont('arial', '', '7');
					$pdf->SetTextColor(85, 85, 85);	
					$pdf->MultiCell(178.5, 5, $tptra[$i], 0, "L", 0);
					$pdf->Ln();	
				}
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Data Training Courses
		
		// Family Data 
		if ($wfam != 0){			
			$pdf->SetFont('arial','B','10');
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(100,5,"Family", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $wfam; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(45, 3.5, $famname[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(45.5, 3.5, $famstatus[$i], 0, 0, 'L');
				$pdf->SetFont('arial', '', '8');
				$pdf->Cell(80, 3.5, $famaddr[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->Cell(45);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $famsex[$i], 0, 0, 'L');
				$pdf->Ln();	
						
				if($famtelp[$i] != ""){
					$pdf->Cell(1);
					$pdf->Cell(45);
					$pdf->SetFont('arial', '', '7');
					$pdf->SetTextColor(85, 85, 85);	
					$pdf->MultiCell(178.5, 5, $famtelp[$i], 0, "L", 0);
					$pdf->Ln();	
				}
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Family Data
		
		// Emergency
		if ($wemergency != 0){			
			$pdf->SetFont('arial','B','10');
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(100,5,"Emergency", 0, 0, "L");
			$pdf->Ln();	
			$pdf->Cell(1.5);
			$pdf->Cell(178.5, 0.2, "", 0, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell(178.5, 2, "", 0, 0, 'L');
			$pdf->Ln();		
				
			for($i=1; $i <= $wemergency; $i++){	
				if($i > 1){
					$pdf->Cell(178.5, 3, "", 0, 0, 'L');
					$pdf->Ln();
				}
						
				$pdf->Cell(1);
				$pdf->SetFont('arial', '', '7');
				$pdf->SetTextColor(85, 85, 85);	
				$pdf->Cell(45, 3.5, $emername[$i], 0, 0, 'L');
				$pdf->SetFont('arial', 'B', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(45.5, 3.5, $emerstatus[$i], 0, 0, 'L');
				$pdf->SetFont('arial', '', '8');
				$pdf->Cell(80, 3.5, $emeraddr[$i], 0, 0, 'L');
				$pdf->Ln();		
						
				$pdf->Cell(1);
				$pdf->Cell(45);
				$pdf->SetFont('arial', '', '8');
				$pdf->SetTextColor(0, 0, 0);
				$pdf->Cell(178.5, 5, $emersex[$i], 0, 0, 'L');
				$pdf->Ln();	
						
				if($emertelp[$i] != ""){
					$pdf->Cell(1);
					$pdf->Cell(45);
					$pdf->SetFont('arial', '', '7');
					$pdf->SetTextColor(85, 85, 85);	
					$pdf->MultiCell(178.5, 5, $emertelp[$i], 0, "L", 0);
					$pdf->Ln();	
				}
			}
		
			$pdf->Cell(178.5, 3, "", 0, 0, 'L');
			$pdf->Ln();
		}
		// End Emergency
		
//		if(!empty($temp2)){unlink($temp2);}
//		if(!empty($temp)){unlink($temp);}
	}
	if ($n>0){$pdf->Output();}//$pdf2->Output();}
	
//	@unlink("logocompany.jpg");
	
	$pdf->Close();
	if ($num==0){ echo "<b>Record's Not Found !!</b>";}
	
	function CEK_LOG($id,$col){
		$S="SELECT * FROM `tbemppersinfa` WHERE `empid`='$id'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q,1);
		$hasil="";
		if(strtolower($col)=="firsttitle"){
			if($D['firsttitle']<>"-" && $D['firsttitle']<>"."){
				$hasil=$D['firsttitle'];
			}else{
				$hasil="";
			}
		}
		if(strtolower($col)=="edutitle"){
			if($D['edutitle']<>"-" && $D['edutitle']<>"."){
				$hasil=$D['edutitle'];
			}else{
				$hasil="";
			}
		}
		if(strtolower($col)=="edutitlefirst"){
			if($D['edutitlefirst']<>"-" && $D['edutitlefirst']<>"."){
				$hasil=$D['edutitlefirst'];
			}else{
				$hasil="";
			}
		}
		
		return $hasil;
	}
?>