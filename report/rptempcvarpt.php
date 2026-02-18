<?php
	require_once "../function_file/function_connectdb2.php";
	require_once "../function_file/function_cookies.php";
	require_once ("fpdf16/fpdf.php");
	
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
		$temp = 'logocompany.jpg'; 
		ImageJPEG($image,$temp,75); 
	}
	
	$keico_username = getMyCookies("keico_username");
	$WHERE=getMyCookies("queryemp");
	$n=0;
	$pdf = new FPDF('P','mm', 'A4');
	
	if (empty($WHERE)){
		$query="select * from `hr_emp`.`tbempinfa` ".$WHERE;
	}else{
		$query="select * from `hr_emp`.`tbempinfa` where ".$WHERE;
	}
	//echo $query;
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$n++;		
		
		// Set Data Employee
		$imagedir=(empty($r['imagedir'])?"":$r['imagedir']);
		$name=$r['firstname'];
		$name.=(empty($r['midname']))?"":" ".$r['midname'];
		$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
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
		
		/*
		$hiredt=gregoriantojd(substr($r['hiredate'],5,2),substr($r['hiredate'],8,2),substr($r['hiredate'],0,4));
		$nowdt=gregoriantojd(date("m"),date("d"),date("Y"));	
		if (substr($r['hiredate'],0,4)!="0000"){
			$exprnc=intval(($nowdt-$hiredt)/365);
		}else{
			$exprnc=0;
		}
		*/
		
		$diff=0;
		//get experience working from get tbempexprhista
		$exprnc1=0;
		$query="select * from `hr_emp`.`tbempexprhista` where `empid`='" .$r['empid']."'";
		
		$exe=@mysql_query($query);
		while($row=@mysql_fetch_array($exe)){
			$date1=$row['datefr'];
			$date2=$row['datetl'];	
			$diff += abs(strtotime($date2) - strtotime($date1));
		}
		
		$years = floor($diff / (365*60*60*24));
		$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
		$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));		
		$exprnc=$years;
		
		//load gambar logo company
		$companyid=substr($r['companyid'],0,strlen($r['companyid'])-strlen(strstr($r['companyid'],",")));
		$query="select * from `hr_atts`.`tbtcompanya` where `companyid`='".$companyid."'";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
		if ($row){
			$logopers=$row['imagedir'];
		}		
		
		$query="select * from `hr_emp`.`tbemppersinfa` where `empid`='".$r['empid']."'";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
		if ($row){
			$ybirth=substr($row['birthday'],0,4);
			$mbirth=substr($row['birthday'],5,2);
			$dbirth=substr($row['birthday'],8,2);
			$calbirth=mktime(0,0,0,$mbirth,$dbirth,$ybirth);
			$birthday=date("d",$calbirth)." ".date("F",$calbirth)." ".date("Y",$calbirth);
			$national=$row['nationality'];
			$genders=explode(",",$row['genderid']);
			$gender=$genders[1];
			$maritals=explode(",",$row['maritalid']);
			$marital=$maritals[1];
		}else{
			$birthday="---";
			$national="---";
			$gender="---";
			$marital="---";
		}
		
		$p=0;
		$query="select * from `hr_emp`.tbemplanguagea` where `empid`='".$r['empid']."'";
		$exe=@mysql_query($query);
		while($row=@mysql_fetch_array($exe)){
			$p++;
			if ($p>1){$lang.=", ";}
			$langs=explode(",", $row['langid']);
			$lang.=ucfirst($langs[1]);
			if($p==3){break;}
		}
		
		if ($p==0){$lang="";}
		
		$k=0;
		$educ=array();
		$educgr=array();
		$educnm=array();
		$query="select * from `hr_emp`.`tbempeducationa` where `empid`='".$r['empid']."'";
		$exe=@mysql_query($query);
		while($row=@mysql_fetch_array($exe)){
			$k++;
			$educs=explode(",", $row['eduid']);
			$educ[$k]=$educs[0];
			$educnm[$k]=$row["schooln"];
			$query="select * from `hr_atts`.`tbteducationa` where `eduid`='".$educ[$k]."'";
			$exe2=@mysql_query($query);
			$row2=@mysql_fetch_array($exe2);
			$educgr[$k]=intval($row2["grade"]);
		}
		
		$greduc="";
		for ($i=1;$i<=$k;$i++){
			if($i==1){$greduc=$educnm[$i];}
			else{$greduc=($educgr[$i-1]<=$educgr[$i])?$educnm[$i]:$greduc;}
		}		
		
		$wexp=0;
		//$periode="";
		//$comexp="";
		//$posexp="";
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
		
		$query="select * from `hr_emp`.`tbempexprhista` where `empid`='".$r['empid']."' Order By `datefr` ASC";
		$exe=@mysql_query($query);
		while($row=@mysql_fetch_array($exe)){
			$wexp++;
			$dexp1[$wexp]=substr($row['datefr'],8,2);
			$mexp1[$wexp]=substr($row['datefr'],5,2);
			$yexp1[$wexp]=substr($row['datefr'],0,4);
			$dexp2[$wexp]=substr($row['datetl'],8,2);
			$mexp2[$wexp]=substr($row['datetl'],5,2);
			$yexp2[$wexp]=substr($row['datetl'],0,4);
			$periode[$wexp]=date("M", mktime(0,0,0,$mexp1[$wexp],$dexp1[$wexp],$yexp1[$wexp]))." ".$yexp1[$wexp]." - ";
			$periode[$wexp].=date("M", mktime(0,0,0,$mexp2[$wexp],$dexp2[$wexp],$yexp2[$wexp]))." ".$yexp2[$wexp];
			$comexp[$wexp]=$row['company'];
			$posexp[$wexp]=$row['lastposition'];
			$address[$wexp]=$row['address'];
			$descr[$wexp]=$row['descr'];
			$respons[$wexp]=explode(";", $row['responsibility']);
			$responsibility[$wexp]=$row['responsibility'];
			for ($i=1;$i<=count($respons[$wexp]);$i++){
				$respon[$wexp][$i]=ltrim($respons[$wexp][$i-1]);				
			}
		}		
		
		$wtra=0;
		$addresstra="";
		$tptra="";
		$query="select * from `hr_emp`.`tbemptraininga` where `empid`='".$r['empid']."' Order By `datefr` ASC";
		$exe=@mysql_query($query);
		while($row=@mysql_fetch_array($exe)){
			$wtra++;
			$dtra=substr($row['datefr'],8,2);
			$mtra=substr($row['datefr'],5,2);
			$ytra=substr($row['datefr'],0,4);
			$tptra[$wtra]=$row['descr'];
			$addresstra[$wtra]=$row['address'];
			if(!empty($row['provider'])){$addresstra[$wtra].=" - ".$row['provider'];}
			$dttra[$wtra]=date("M", mktime(0,0,0,$mtra,$dtra,$ytra))." - ".$ytra;
		}	
		// End Set Data Employee
				
		// Untuk Data Personal
		$pdf->AddPage();		
		$w=180;
		$pdf->SetLineWidth(0.25);
		
		//logo pers
		$temp2="";
		if(!empty($logopers)){
			$image = ImageCreateFromString($logopers); 
			$temp2 = 'IMG_'.$r['companyid'].'.jpg'; 
			ImageJPEG($image,$temp2,75); 
		}
		
		// Create Temporary Image'
		$temp="";
		if(!empty($r['imagedir'])){
			$image = ImageCreateFromString($r['imagedir']); 
			$temp = 'IMG_'.$r['empid'].'.jpg'; 
			ImageJPEG($image,$temp,75); 
		}
		
		if(!empty($temp2)){$pdf->Image($temp2,93,5,18,18);}
		if(!empty($temp)){$pdf->Image($temp,145,35,25,30);}
		
		$pdf->SetFont('Times','B','10');
		$pdf->Cell(32,5,"",0,0,"L");	
		$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
		$pdf->Cell(0,5,"Personal Information",0,0,"L");
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Times','','10');
		$pdf->Cell(32,5,"Name",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$name,0,0,"L");
		$pdf->Ln();		
		$pdf->Cell(32,5,"Proposed Position",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$title,0,0,"L");
		$pdf->Ln();
		$pdf->Cell(32,5,"Year of Experience",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$exprnc." years",0,0,"L");
		$pdf->Ln();		
		$pdf->Cell(32,5,"Date & Place of Birth",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$birthday,0,0,"L");
		$pdf->Ln();
		$pdf->Cell(32,5,"Nationality",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$national,0,0,"L");
		$pdf->Ln();
		$pdf->Cell(32,5,"Sex / Marital Status",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,$gender." / ".$marital,0,0,"L");
		$pdf->Ln();
		$pdf->Cell(32,5,"Foreign Languages",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,(empty($lang))?"---":$lang,0,0,"L");
		$pdf->Ln();
		$pdf->Cell(32,5,"Education",0,0,"L");
		$pdf->Cell(3,5,":",0,0,"L");
		$pdf->Cell(55,5,(empty($greduc))?"---":$greduc,0,0,"L");
		$pdf->Ln();	
		$pdf->Ln();	
		if(!empty($r['jobdesc'])){
			$pdf->Cell(3.2,5,"",0,0,"L");
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();	
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(3,6.5,"",0,0,"L");
			$pdf->Cell(0.3,6.5,"",0,0,"L",true);
			$pdf->Cell(180,6.5,"QUALIFICATION",0,0,"C");
			$pdf->Cell(0.3,6.5,"",0,0,"L",true);
			$pdf->Ln();	
			$pdf->Cell(3.2,5,"",0,0,"L");
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();	
			$pdf->Ln();	
			
			/*$lenchar=114;
			if (strlen($r['jobdesc'])!=0){
				$charlen=intval(strlen($r['jobdesc']) / $lenchar)+1;
			}else{
				$charlen=1;
			}
			$pdf->SetFont('Times','','10');
			
			$sprt=0;
			for($i=1;$i<=$charlen;$i++){
				if ($sprt!=0){$frstchr=1;}else{$frstchr=0;}
				$pdf->Cell(3,5.5,"",0,0,"L");
				$pdf->Cell(0.3,5.5,"",0,0,"L",true);
				$pdf->Cell(180,5.5,ltrim(rtrim(substr($r['jobdesc'],($lenchar*$sprt),($lenchar*$i)-(($lenchar*$i)-$lenchar)))),0,0,"J");
				$pdf->Cell(0.3,5.5,"",0,0,"L",true);
				$pdf->Ln();	
				$sprt++;
			}*/
		
			$pdf->SetFont('Times','','10');
			
			$char=$r['jobdesc'];
			$max=114;
			$line=intval(strlen($char) / $max) + 1;
			$tempchar=0;
			$dump=0;
			$length=0;
							
			for ($k=1;$k<=$line;$k++){
				$start=($k>1)?1:0;
				$pdf->Cell(3,5.5,"",0,0,"L");
				$pdf->Cell(0.3,5.5,"",0,0,"L",true);
				
				$dump+=$length;
								
				for($l=0;$l<10;$l++){
					$str=substr($char, $dump, $max);
					if(substr($str, strlen($str) - ($l + 1), 1) == " "){
						$length=$max - $l;
						break;
					}else{
						$length=$max;
					}
				}
								
				$pdf->Cell(180,5.5, trim(substr($char, $dump, $length)), 0, 0, 'L', false);
				$pdf->Cell(0.3,5.5,"",0,0,"L",true);
				$pdf->Ln();
			}
		
			$pdf->Cell(3.2,5,"",0,0,"L");
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();	
		}
		// End Data Personal
		
		// Untuk Work Experience
		if ($wexp!=0){			
			$pdf->SetFont('Times','B','10');
			/*$pdf->AddPage();
			if(!empty($temp2)){$pdf->Image($temp2,93,5,18,18);}
			$pdf->Cell(32,5,"",0,0,"L");	
			$pdf->Ln();$pdf->Ln();$pdf->Ln();*/
			$pdf->Ln();
			$pdf->Cell(100,5,"",0,0,"L");
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(100,5,"WORKING EXPERIENCE",0,0,"L");
			$pdf->Ln();
			$pdf->Ln();
			for($i=1;$i<=$wexp;$i++){
				$pdf->SetFont('Times','B','9');
				$pdf->Cell(35,5.5,$periode[$i],0,0,"L",false);
				$pdf->Cell(0,5.5,$comexp[$i],0,0,"R",false);
				$pdf->Ln();
				$pdf->Cell(0,5.5,$address[$i],0,0,"R");
				$pdf->Ln();
				$pdf->Cell(0,5.5,$posexp[$i],0,0,"R",false);
				$pdf->SetFont('Times','','9');
				$pdf->Ln();
				if(!empty($descr[$i])){
					$char=$descr[$i];
					$max=135;
					$line=intval(strlen($char) / $max) + 1;
					$tempchar=0;
					$dump=0;
					$length=0;
										
					for ($k=1;$k<=$line;$k++){
						$start=($k>1)?1:0;
							
						$dump+=$length;
											
						for($l=0;$l<10;$l++){
							$str=substr($char, $dump, $max);
							if(substr($str, strlen($str) - ($l + 1), 1) == " "){
								$length=$max - $l;
								break;
							}else{
								$length=$max;
							}
						}
						
						$pdf->Cell(0,5,trim(substr($char, $dump, $length)),0,0,"L",false);
						$pdf->Ln();
					}
				}
				
				if(!empty($responsibility[$i])){
					$pdf->Cell(0,5,"Responsibility :",0,0,"L");
					$pdf->Ln();
					for($j=1;$j<=count($respons[$i]);$j++){
						if(!empty($respon[$i][$j])){
							$pdf->Cell(0,5,"     - ".$respon[$i][$j],0,0,"L");
							$pdf->Ln();
						}
					}
				}
				if (count($respons)==0){$pdf->Ln();$pdf->Ln();$pdf->Ln();}else{$pdf->Ln();$pdf->Ln();}
			}
		}
		// End Data Work Experience
		
		// Untuk Training / Courses
		if ($wtra!=0){
			$pdf->SetFont('Times','B','10');
			/*$pdf->AddPage();			
			if(!empty($temp2)){$pdf->Image($temp2,93,5,18,18);}
			$pdf->Cell(32,5,"",0,0,"L");	
			$pdf->Ln();	$pdf->Ln();	$pdf->Ln();*/
			$pdf->Cell(100,5,"TRAININGS / COURSES",0,0,"L");
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','B','9');
			$w=179.7;
			$pdf->Cell(3.3,5,"",0,0,"L");
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(3,5,"",0,0,"L");
			$pdf->Cell(0.3,5,"",0,0,"L",true);
			$pdf->Cell(80,5,"Location & Organizer",0,0,"C");
			$pdf->Cell(0.3,5,"",0,0,"L",true);
			$pdf->Cell(80,5,"Specialized Training",0,0,"C");
			$pdf->Cell(0.3,5,"",0,0,"L",true);
			$pdf->Cell(19,5,"Dates",0,0,"C");
			$pdf->Cell(0.3,5,"",0,0,"L",true);
			$pdf->Ln();
			$pdf->Cell(3.3,5,"",0,0,"L");
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->SetFont('Times','','9');
			
			$sprt=0;
			for($i=1;$i<=$wtra;$i++){
				$char=$addresstra[$i];
				$max=48;
				$line=intval(strlen($char) / $max) + 1;
				$tempchar=0;
				$dump=0;
				$length=0;				
				$strChar=array();
				$strChar2=array();
									
				for ($k=1;$k<=$line;$k++){
					$start=($k>1)?1:0;
						
					$dump+=$length;
										
					for($l=0;$l<10;$l++){
						$str=substr($char, $dump, $max);
						if(substr($str, strlen($str) - ($l + 1), 1) == " "){
							$length=$max - $l;
							break;
						}else{
							$length=$max;
						}
					}
					
					$strChar[$k]=trim(substr($char, $dump, $length));
				}
				
				$char=$tptra[$i];				
				$max=48;
				$line=intval(strlen($char) / $max) + 1;
				$tempchar=0;
				$dump=0;
				$length=0;									
				for ($k=1;$k<=$line;$k++){
					$start=($k>1)?1:0;
						
					$dump+=$length;
										
					for($l=0;$l<10;$l++){
						$str=substr($char, $dump, $max);
						if(substr($str, strlen($str) - ($l + 1), 1) == " "){
							$length=$max - $l;
							break;
						}else{
							$length=$max;
						}
					}
					
					$strChar2[$k]=trim(substr($char, $dump, $length));
				}
				
				$lengthCHR=(count($strChar2) >= count($strChar))?count($strChar2):count($strChar);
				
				for($k=1;$k<=$lengthCHR;$k++){			
					if($k==1){
						$pdf->Cell(3,5.5,"",0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(80,5.5,$strChar[$k],0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(80,5.5,$strChar2[$k],0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(19,5.5,$dttra[$i],0,0,"C");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Ln();
					}else{
						$pdf->Cell(3,5.5,"",0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(80,5.5, $strChar[$k],0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(80,5.5, $strChar2[$k],0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Cell(19,5.5,"",0,0,"L");
						$pdf->Cell(0.3,5.5,"",0,0,"L",true);
						$pdf->Ln();
					}
				}
				
				$pdf->Cell(3.3,5,"",0,0,"L");
				$pdf->Cell($w,0.1,"",1,0,'L',true);
				$pdf->Ln();
			}
		}
		// End Data Training Courses
		
		if(!empty($temp2)){unlink($temp2);}
		if(!empty($temp)){unlink($temp);}
	}
	if ($n>0){$pdf->Output();}//$pdf2->Output();}
	
	@unlink("logocompany.jpg");
	
	$pdf->Close();
	if ($n==0){ echo "<b>Record's Not Found !!</b>";}
?>