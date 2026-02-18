<?php	
	require ("function_file/function_convertmoney.php");	
	include "function_file/function_cookies.php"; 
	require ("function_file/function_terbilang.php");	
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");	
	require ("function_file/function_CekAccess.php");		
	require ("function_file/function_cutoff.php");
	require ("function_file/function_Pembulatan.php");
	require_once ("report/fpdf16/fpdf.php");	
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	$titleid=str_replace("*","",$_GET['titleid']);
	$companyids=$_GET["companyid"];
	$category=$_GET["category"];
	$periode=$_GET["periode"];
	$process=$_GET['process'];
	$from_month=$_GET["from_month"];
	$from_years=$_GET['from_years'];
	$grpreport=$_GET['grpreport'];
		
	if ($process==1){ // Process = Salary
		$processpay="sly";
	}else if($process==2){ // Process = THR
		$processpay="thr";
	}else if($process==3){ // Process = Bonus
		$processpay="bns";
	}
	
	if (strtolower($category) == "2,daily"){
		if ($periode=="1"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
		}else if ($periode=="2"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
		}else{
			$datepicker="0000-00-00";
			$datepicker2="0000-00-00";
		}
	}else if (strtolower($category) == "1,monthly"){
		$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);
	
	//baca holiday
	$sqlR="SELECT * FROM `tbtholidaya` WHERE `holidaydate` BETWEEN '$datepicker' AND '$datepicker2' ORDER BY `holidaydate` ASC";
	$RqueryR=sql_query($sqlR);	
	while ($data=sql_fetch_array($RqueryR)){ 			
		if ($data["calculation"] <= 1){
			$intholiday++;	
			$arrholiday[$intholiday]=array("holidaydate" => $data["holidaydate"], 
										   "reoccurrence" => $data["reoccurrence"], 
										   "calculation" => $data["calculation"], 
										   "descr" => $data["descr"],
										   "index" => $intholiday);
		}else{				
			for ($calc=1; $calc <= $data["calculation"]; $calc++){				
				$intholiday++;						
				$tgl = $data[holidaydate];
				$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
				$newdate = date('Y-m-d', $newdate);	
				$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $data["reoccurrence"], 
											   "calculation" => $data["calculation"], "descr" => $data["descr"], 
											   "index" => $intholiday);
				$intd++	;	
			}//end for
		}//endif
	}//end while
	
	$query="SELECT * FROM `tbtstandardworka` WHERE `yearfr` = '".$_POST['from_years']."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$ttlwork=$r[$_POST['from_month'] + 0];
	
	$where="";
	
	if ($empid!=""){$where.=" and `tbempinfa`.`empid`='$empid'";}
	// if ($deptid!=""){$where.=" and `tbempinfa`.`deptid`='$deptid'";}
	if ($titleid!=""){$where.=" and `tbempinfa`.`titleid`='$titleid'";}
	
	$cekcompany=0;
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	list($compaid,$companame)=explode(",",$companyids);
	$S="SELECT * FROM `tbtcompanya` WHERE `companyid`='$compaid'";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	$companylogo=$D['imagedir'];
	
	
	$query="SELECT * FROM `tbempinfa` WHERE `companyid`='$companyids' AND `divisionid`='DKA,Divisi Keuangan dan Administrasi' 
			AND `positionid`='MG,Manager'";
	$q=sql_query($query);
	$r=sql_fetch_array($q);
	$advisorName=trim(trim($r["firstname"]." ".$r["midname"])." ".$r["lastname"]);
	$advisorSign=$r["imagesignature"];
	
	$query = "SELECT * FROM `tbpayprocessa` inner join `tbempinfa` ON `tbpayprocessa`.`empid`=`tbempinfa`.`empid` WHERE 
			 `tbpayprocessa`.`datefr`='$datepicker' AND `tbpayprocessa`.`datetl`='$datepicker2' AND `tbpayprocessa`.`processpay`
			 ='$processpay'{$where} AND (`tbempinfa`.`resigndate` >= '$datepicker' or `tbempinfa`.`empstsid`<>'3,Not Active') AND (`tbempinfa`.`Slipnotdisplayed`='') ";//Log -20161107
	
	if (!empty($companyids))$query .= " AND `tbempinfa`.`companyid`='$companyids'";	
	$query.=" ORDER BY `tbempinfa`.`firstname`";
	// echo $query;exit;
	$sql = sql_query ($query);
	$cekR= sql_fetch_array($sql);
	if ($cekR[0]==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		$pdf = new FPDF('P','mm', 'A4');
		$sql = sql_query ($query);
		while($r = sql_fetch_array($sql)){
			$namecompany="";
			$empid=$r['empid'];
			

			if ($cekcompany!=0){
				$companys=(!empty($r['companyid']))?$r['companyid']:"";				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}else{
				$companys=$r['companyid'];				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}

			$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";
			$mysql=sql_query($query);
			$dr=sql_fetch_array($mysql);
			if($r){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}
			
			$query="SELECT * FROM `tbsecdenyviewa` INNER JOIN `tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` = 
					`tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[empid]' AND `tbsecusernamea`.`username` 
					= '$username' AND `tbsecusernamea`.`viewsalary`='c'";
			$mysql=sql_query($query);
			$data=sql_fetch_array($mysql);
			$num=sql_num_rows($mysql);
			if(strtolower($vslry) == "c"){ 
				if($num > 0){ 
					if(($data['empid'] == $r['empid']) && strtolower($username) != "admin")
						$vslry="c"; 	
					else
						$vslry="u"; 
				}else{
					  $vslry="c"; 
				}
			}
			
			//baca groupnya			
			if (strtolower($username) == "admin") $viewgroup="c";
			
			if ($grpreport != ""){
				$str="select * from `tbempinfa` where `empid` = '$r[empid]'";
				$mys=sql_query($str);
				$f=sql_fetch_array($mys);
				if (strtolower($f['grpreport']) == $username)
					$viewgroup="c";
				else
					$viewgroup="u";
			}else{
				$viewgroup="c";
			}

			if(strtolower(getMyCookies("keico_username")) == "everyone" && getMyCookies("keico_empid") == $r["empid"]){
				$viewgroup="c";
				$vslry="c";
			}
			
			$mysql=sql_query("select * from `tbempinfa` where empid='".$r['empid']."'");
			$row=sql_fetch_array($mysql);					
			$paygroup=$row['paygrpid'];
			$otid=$row['otid'];
			$gp =$row['astekcalc'];
			$gaji=decrypt($row['salary']);
			$empcatid=$row['empcatid'];
			$empgrade=$row['empgrade'];
			$idmoneys=explode(",", $row['currid']);
			$idmoney=$idmoneys[0];
			
			$ynarr=$LVL[$row["paygrpid"]]["ynarr"];
			
			$idmoneyter=$idmoneys[1];
			$mysql=sql_query("select * from `tbtcurrencya` where `currid`='$idmoney'");
			$row=sql_fetch_array($mysql);
			if($row){
				$simbol=$row['simbol'];
				if($simbol == "") $simbol="Rp";
			} else {
				$idmoney="";
				$simbol="";
			}
			$rapel=0;
			// Kosongkan Array pada data kolom 
			
			for($i=0; $i < 50; $i++){
				$kolomA1[$i]=""; $kolomA2[$i]=""; 
				$kolomB1[$i]=""; $kolomB2[$i]=""; 
			}
			
			// Isikan Array pada data kolom
			$n1=0; $n2=0; $n3=0;			
			$iurantht=0;
			$ttlA=0; $ttlB=0; $ttlAB=0; 
			for($i=1; $i <= 50; $i++){
				$fix_display=0;
				if ($r['desc'.$i] != "" && $vslry == 'c'){
					$value=floatval(decrypt($r['amount'.$i]));	 
										
					if ($idmoney != ""){
						if(strtolower($idmoney) != "rp") 
							$value=convertOther($idmoney, $value, $r['datetl']); 
					}
					
					// echo "238 =>".$processpay."<br/>";
					if(strtolower($processpay)=="bns"){
						if(strtolower($r['desc'.$i])=="upah 13"){
							$fix_display=1;
						}
					}
					// echo "244 =>".$r['desc'.$i]."<br/>";
					// echo "245 =>".$fix_display."<br/>";
					if ((substr($r['pnarr'], $i, 1)=="+" && (substr($r['disparr'], $i, 1)=="c")) || ($fix_display==1)){
						$kolomA1[$n1]=$r['desc'.$i]; 	
						$val=floatval(round($value));
						if($val < 0){
							$val=str_replace("-", "", $val);
							if($val != 0)
								$kolomA2[$n1]="(" . $simbol . ". " . number_format(round(floatval($val)), 0, '.', ',') . ")";	
							else 
								$kolomA2[$n1]=$simbol . ". " . 0;
						} else {
							if($value != 0)
								$kolomA2[$n1]=$simbol . ". " . number_format(round(floatval($value)), 0, '.', ',');
							else
								$kolomA2[$n1]=$simbol . ". " . 0;
						}
						
						$ttlA=$value+$ttlA;	
								
						$n1++;
					}else if(substr($r['pnarr'], $i, 1)=="-" && (substr($r['disparr'], $i, 1)=="c")){
							
						
						if (substr($r['ptdarr'], $i, 1) == "c"){
							// $kolomC1[$n3]=$r['desc'.$i];
							// $kolomC2[$n3]=round($value);
							if($value != 0){
								$kolomB2[$n2]="(" . $simbol . ". " . number_format(floatval($value), 0, '.', ',').")";
							}else{
								$kolomB2[$n2]=$simbol . ". " . 0;
							}
							$kolomB1[$n2]=$r['desc'.$i];//
							// $kolomB2[$n2]=round($value);//
							// $ttlC=$value+$ttlC;	
							$ttlB=$value+$ttlB;			
							$n2++;//			
							// $n3++;//
						}else if(strtolower($r['desc'.$i])=="rapel jamsostek [3,7%]" || 
								 strtolower($r['desc'.$i]) == "rapel jamsostek [2%]" || 
								 strtolower($r['desc'.$i])=="rapel pph21 paid"){
							$rapel=1;
						}else{		
							if(stristr(strtolower($r['desc'.$i]), "reimburse") != ""){
								$kolomB1[$n2]=$r['desc'.$i]; 
								
								if($value != 0)
									$kolomB2[$n2]=$simbol . ". " . number_format(floatval($value), 0, '.', ',');
								else
									$kolomB2[$n2]=$simbol . ". " . 0;
								
								$ttlB-=round($value);
							}else{
								$kolomB1[$n2]=$r['desc'.$i]; 
								if($value != 0)
									$kolomB2[$n2]="(" . $simbol . ". " . number_format(floatval($value), 0, '.', ',').")";
								else 
									$kolomB2[$n2]=$simbol . ". " . 0;
									
								$ttlB+=round($value);
							}
							$n2++;
						}
					}else if(strtolower(substr($r['pnarr'], $i, 1)) == "t" && 
							 substr($r['disparr'], $i, 1) == "c"){
						$kolomA1[$n1]=$r['desc'.$i]; 	
						$kolomB1[$n2]=$r['desc'.$i]; 
						
						if($value != 0){
							$kolomA2[$n1]=$simbol . ". " . number_format(floatval($value), 0, '.', ',');	
							$kolomB2[$n2]="(" . $simbol . ". " . number_format(floatval($value), 0, '.', ',').")";
						} else {
							$kolomA2[$n1]=$simbol . ". " . 0;
							$kolomB2[$n2]=$simbol . ". " . 0;
						}
						
						$ttlA=$value+$ttlA;
						$ttlB=$value+$ttlB;
						$n1++; $n2++;
						
						if (substr($r['ptdarr'], $i, 1) == "c"){
							$kolomC1[$n3]=$r['desc'.$i];
							$kolomC2[$n3]=round($value);
							$ttlC=$value+$ttlC;			
							$n3++;
						}
					} else if(substr($r['ptdarr'], $i, 1) == "c"){
						  $iurantht+=round($value);
						 // $kolomC1[$n3]=$r['desc'.$i];
						 // $kolomC2[$n3]=round($value);
						  $ttlC=$value + $ttlC;			
						  $n3++;
				  	}
				}
				
				$ttlA=floatval($ttlA); 
				$ttlB=floatval($ttlB);
				$ttlAB_1=number_format(($ttlA - $ttlB), 0,'.',',')."";
				$ttlAB=pembulatan($ttlA - $ttlB);	
			}
			
			$ttlter=$ttlAB;
			$ttlAB=$simbol . ". " . number_format($ttlAB, 0, '.', ',');
			if ($ttlA < $ttlB){
				$ttlAB="(" . $sttlAB . ")"; 
				$ttlAB=str_replace("-","",$ttlAB);
			}
			
			$ttlA=$simbol . ". " . number_format($ttlA, 0, '.', ','); 
			if($ttlB <= 0){
				$ttlB=$ttlB * (-1);
				$ttlB=$simbol . ". " . number_format($ttlB, 0, '.', ',');
			}else{
				$ttlB="(" . $simbol . ". " . number_format($ttlB, 0, '.', ',').")";
			}
			
			if ($vslry == "c" && $viewgroup == "c"){
				$ordpage++;
				cetak();
			}
		}
		
		$pdf->Output();
		$pdf->Close();
	}	
	
	function cetak(){
		global $username;	
		global $pdf;
		global $r;
		global $kolomA1;
		global $kolomB1;
		global $kolomC1;
		global $kolomA2;
		global $kolomB2;
		global $kolomC2;
		global $ttlA;
		global $ttlB;
		global $ttlC;
		global $ttlAB;
		global $namecompany;
		global $ordpage;
		global $idmoney;
		global $idmoneyter;
		global $ttlter;
		global $datepicker;
		global $datepicker2;
		global $empid;
		global $category;
		global $paygroup;
		global $gp;
		global $otid;
		global $vslry;
		global $arrholiday;
		global $work_day;
		global $gaji;
		global $empcatid;
		global $empgrade;
		global $companyids;
		global $ttlAB_1;
		global $simbol;
		global $cut1;
		global $cut2;
		global $from_years;
		global $process;
		global $advisorSign;
		global $advisorName;
		global $rapel;
		global $iurantht;
		global $companylogo;
		GLOBAL $datenow;
		
		$fname="status/config_payroll.dat";
		if(file_exists($fname)){	
			$fo=@fopen($fname, "r");
			$fr=@fread($fo, filesize($fname));
			@fclose($fo);
			
			if($fr){
				$values=explode("\n", $fr);
				$FINPROC=str_replace("Final Process: ", "", $values[2]) == "true"? 1: 0;
			}
		}
		//
		if ($ordpage / 2 != 0) $pdf->AddPage();
		
		$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
		$pdf->SetFont('Times','B','7');//
		if(!empty($companylogo)){$pdf->Image($companylogo,18,11,15,15);}
		$pdf->Cell(150, 5, $namecompany, 0, 0, 'C');
		$pdf->Ln();
		$pdf->Cell(150, 5, $judul, 0, 0, 'C');
		$pdf->Ln();
		$pdf->Ln();
		
		// Garis
		$w=145;	
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
		
		$datenow=$r['datetl'];
		$dtfr=$r['datefr'];
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
		
		$query="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='".$r["empid"]."' ORDER BY `datet` DESC";
		$sql=sql_query($query);
		while($row=sql_fetch_array($sql)){
			if($row["datet"] <= $datepicker2){
				$tax=explode(",", $row['maritalcid']);	
				break;
			}
		}
			
		// Baris 1 Isi 3 Kolom
		$pdf->SetFont('Times','','7');
		$pdf->Ln();
		$pdf->Cell(0, 0, 'Reg No', '0', 1, 'L', false);
		$pdf->Cell(20);
		$pdf->Cell(0, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(23);
		$pdf->Cell(0, 0, $r['empid'], '0', 1, 'L', false);
		$pdf->Cell(95);
		$pdf->Cell(0, 0, 'Name', '0', 1, 'L', false);
		$pdf->Cell(103);
		$pdf->Cell(0, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(106);
		$pdf->Cell(0, 0,  $r['name'], '0', 1, 'L', false);
		
		// Break Baris 1
		$pdf->Cell(0, 5, "", '0', 1, 'L');
		$pdf->Cell(0, 0, 'Working Periode', '0', 1, 'L', false);				
		$pdf->Cell(20);
		$pdf->Cell(0, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(23);		
		$tgl_start="25/".substr($dtfr, 5,2)."/".substr($dtfr, 0,4);
		$tgl_end="25/".substr($datenow, 5,2)."/".substr($datenow, 0,4);
			
		$pdf->Cell(0, 0, $tgl_start." - ".$tgl_end, '0', 1, 'L', false);
			
		$pdf->Cell(95);
		$pdf->Cell(0, 0, 'Status', '0', 1, 'L', false);
		$pdf->Cell(103);
		$pdf->Cell(0, 0, ":", '0', 1, 'L', false);
		$pdf->Cell(106);
		$pdf->Cell(0, 0,  $tax[1], '0', 1, 'L', false);
			
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		
		// Isi data
		$pdf->Cell($w, 0, "",1, 0, 'L');
		$pdf->Cell(0, 3, "", '0', 1, 'L');
		$pdf->SetFont('Times', 'B', '7');
		$pdf->Cell(0, 0, $terima." : ", '0', 1, 'L', false);
		$pdf->Ln();
		
		//salary
		$numA=0; $numB=0;
		$pdf->SetFont('Times','','7');
		for ($u=0;$u<=49;$u++){
			if ($kolomA1[$u]!=""){				
				$pdf->Cell(20);		
				$pdf->Cell(80, 4, $kolomA1[$u], 0, 0, 'L', false);
				$pdf->Cell(2, 4, $kolomA2[$u], 0, 0, 'R', false);
				$pdf->Ln();			
				$numA++;	
			}
		}
		
		//kalkulasi salary		
		$pdf->Cell(82);
		$pdf->Cell(30, 0, "",1, 0, 'L');
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->Cell(115);
		$pdf->Cell(90, 5, $ttlA, 0, 0, 'L', false);		
		
		$pdf->Cell(0, 5, "", '0', 1, 'L');
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(0, 0, $potongan." : ", '0', 1, 'L', false);
		$pdf->Ln();		//
		
		//deduction//
		$pdf->SetFont('Times','','7');
		for ($u=0;$u<=49;$u++){
			if ($kolomB1[$u]!=""){//				
				$pdf->Cell(20);		
				$pdf->Cell(80, 4, $kolomB1[$u], 0, 0, 'L', false);	
				$pdf->Cell(2, 4, $kolomB2[$u], 0, 0, 'R', false);
				$pdf->Ln();			
				$numB++;			
			}
		}
		
		$pdf->Cell(82);
		$pdf->Cell(30, 0, "",1, 0, 'L');
		$pdf->Cell(0, 3, "", '0', 1, 'L');
		$pdf->Cell(115);
		$pdf->Cell(90, 3, $ttlB, 0, 0, 'L', false);		
		$pdf->Cell(0, 3, "", '0', 1, 'L');
		$pdf->Cell(115);
		$pdf->Cell(30, 0, "",1, 0, 'L');
		$pdf->Cell(0, 3, "", '0', 1, 'L');		
		$pdf->Cell(30);
		$pdf->Cell(30, 0, "Net Salary", 0, 0, 'L');
		$pdf->Cell(55);
		$pdf->Cell(56, 0, $simbol . ". " . $ttlAB_1, 0, 0, 'L', false);
		/*$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->Cell(115);
		$pdf->Cell(30, 0, "",1, 0, 'L');
		
		$pdf->Cell(0, 3, "", '0', 1, 'L');		
		$pdf->Cell(30);
		$pdf->Cell(30, 0, "Payment (Rounded 100)", 0, 0, 'L');
		$pdf->Cell(55);
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(56, 0, $ttlAB, 0, 0, 'L', false);*/
				
		$pdf->Cell(0, 5, "", '0', 1, 'L');
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(0, 0, "TAX CALCULATION :", '0', 1, 'L', false);
		//=================================================================	
			
		//TAX
		$gtotalincome=floatval(decrypt($r['incometxth']));
		//$gtotalincome2=floatval(decrypt($r['incometxnth']));

		$pdf->Cell(0, 3, "", '0', 1, 'L');
		$pdf->SetFont('Times','','7');
		
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Income Monthly", 0, 0, 'L', false);
		$pdf->Cell(2, 4, "Rp. ".number_format($gtotalincome - $gtotalincome2, 0, '.', ','), 0, 0, 'R', false);
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->Cell(82);
		$pdf->Cell(20, 0, "",1, 0, 'L');
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		
		$annualincome=floatval(decrypt($r['annual_income']));
		$deducatx=floatval(decrypt($r['deducatx']));
		
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Annual Income", 0, 0, 'L', false);
		$pdf->Cell(2, 4, "Rp. ".number_format($annualincome, 0, '.', ','), 0, 0, 'R', false);
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		
		$gtotal_bjabatan+=floatval(decrypt($r['ptkpbiayajbt']));	
		$iuranTHT=floatval(decrypt($r['iuran_tht']));
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Job Supporting", 0, 0, 'L', false);
		$pdf->Cell(2, 4, $simbol." ".number_format($gtotal_bjabatan, 0, '.', ','), 0, 0, 'R', false);	
		$pdf->Cell(0, 4, "", '0', 1, 'L');	
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Iuran - THT", 0, 0, 'L', false);
		$pdf->Cell(2, 4, $simbol." ".number_format($iuranTHT, 0, '.', ','), 0, 0, 'R', false);	
		$pdf->Cell(0, 4, "", '0', 1, 'L');
				
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->Cell(82);
		$pdf->Cell(20, 0, "",1, 0, 'L');
		$pdf->Cell(0, 2, "", '0', 1, 'L');

		$netincome=floatval(decrypt($r['bruto']));	
		
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Net Income", 0, 0, 'L', false);
		$pdf->Cell(2, 4, "Rp. ".number_format($netincome, 0, '.', ','), 0, 0, 'R', false);
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "PTKP  ".$tax[1], 0, 0, 'L', false);
		$pdf->Cell(2, 4, "Rp. ".number_format(floatval(decrypt($r['ptkptotal'])), 0, '.', ','), 0, 0, 'R', false);
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		$pdf->Cell(0, 2, "", '0', 1, 'L');
		$pdf->Cell(82);
		$pdf->Cell(20, 0, "",1, 0, 'L');
		$pdf->Cell(0, 2, "", '0', 1, 'L');		
			
		$pkp=decrypt($r['pkp']);
		$pdf->Cell(20);		
		$pdf->Cell(80, 4, "Total Taxable", 0, 0, 'L', false);
		$pdf->Cell(2, 4, "Rp. ".number_format(floatval($pkp), 0, '.', ','), 0, 0, 'R', false);
		$pdf->Cell(0, 4, "", '0', 1, 'L');
		
		$annualtax=decrypt($r['pph21annual']);
		$annualtax2=decrypt($r['pph21annual2']);
		$pph21bonus=decrypt($r['pph21bonus']);
		$pph21monthly=decrypt($r['pph21monthly']);
		$pph21paid=decrypt($r['pph21paid']);
		$pph21dec=decrypt($r['pph21dec']);
		
		if(substr($datepicker2, 5, 2) != 12){
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Annual Tax", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($annualtax2), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Annual Tax (Bonus, THR)", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($annualtax), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Tax Monthly", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($pph21monthly), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);	
			$pdf->Cell(20, 0, "Tax Monthly (Bonus, THR)", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($pph21bonus), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "PPh 21 Paid", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($pph21paid), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);	
		} else {//		
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Annual Tax", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($annualtax2), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Annual Tax (Bonus, THR)", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($annualtax), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "Tax Monthly (Bonus, THR)", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($pph21bonus), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);
			$pdf->Cell(20, 0, "PPh 21 Paid", 0, 0, 'L');
			$pdf->Cell(76);		
			$pdf->Cell(76, 0, "Rp. ".number_format(floatval($pph21dec), 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);	
			$pdf->Cell(20, 0, "PPh 21 Last", 0, 0, 'L');
			$pdf->Cell(76);		
			
			
			$pph21last=floatval($annualtax2) - floatval($pph21dec);
			
			if($pph21last <= 0) $pph21last=0;
			$pdf->Cell(76, 0, "Rp. ".number_format($pph21last, 0, '.', ','), 0, 0, 'L', false);
			$pdf->Cell(0, 4, "", '0', 1, 'L');
			$pdf->Cell(20);		
		}
						
		//======================
		$pdf->Cell(0, 5, "", '0', 1, 'L');
		$pdf->SetFont('Times','B','7');
		
				
		// Footer Slip Gaji		
		if($numA == 17 && $numB == 10){ 
			$pdf->Ln(); $pdf->Ln(); $pdf->Ln(); $pdf->Ln(); 
		} else if($numA == 18 && $numB == 10 || $numA == 17 && $numB == 11){ 
			$pdf->Ln(); $pdf->Ln(); $pdf->Ln(); 
		} else if(($numA == 18 && $numB == 11) || ($numA == 19 && $numB == 10)){ 
			$pdf->Ln(); $pdf->Ln(); 
		} else if(($numA == 19 && $numB == 11) || ($numA == 18 && $numB == 12)){ 
			$pdf->Ln(); 
		}
		
		$pdf->SetFont('Times','','7');
		$pdf->Cell(20, 4, "", 0, 0, 'L', false);
		
		$pdf->SetFont('Times','B','6');
		$pdf->Cell(110, 4, "Jakarta, ".date("d-F-Y"), 0, 0, 'R', false);
					 
		$pdf->Ln();	
		
		$pdf->SetFont('Times','','7');
		$pdf->Cell(0, 4, "", '0', 1, 'L');	
		$pdf->Ln();	
		$pdf->Ln();	
		$pdf->Ln();	
		
		if($numA == 14 && $numB == 5){ 
			$height=207;
		} else if($numA == 14 && $numB == 6 || $numA == 15 && $numB == 5){ 
			$height=211;
		} else if($numA == 14 && $numB == 7 || $numA == 15 && $numB == 6 || $numA == 16 && $numB == 5){ 
			$height=215;
		} else if($numA == 14 && $numB == 8 || $numA == 15 && $numB == 7 || $numA == 16 && $numB == 6 || 
		 		  $numA == 17 && $numB == 5){ 
			$height=220;
		} else if($numA == 14 && $numB == 9 || $numA == 15 && $numB == 8 || $numA == 16 && $numB == 7 || 
		 		  $numA == 17 && $numB == 6 || $numA == 18 && $numB == 5){ 
			$height=224;
		} else if($numA == 15 && $numB == 10 || $numA == 10 && $numB == 15){ 
			$height=232;
		} else if($numA == 15 && $numB == 11 || $numA == 11 && $numB == 15 || $numA == 16 && $numB == 10 || 
				  $numA == 10 && $numB == 16){ 
			$height=239;
		} else if($numA == 15 && $numB == 12 || $numA == 12 && $numB == 15 || $numA == 16 && $numB == 11 || 
				  $numA == 11 && $numB == 16 || $numA == 17 && $numB == 10 || $numA == 10 && $numB == 17){ 
			$height=242;
		} else if($numA == 15 && $numB == 13 || $numA == 13 && $numB == 15 || $numA == 16 && $numB == 12 || 
				  $numA == 12 && $numB == 16 || $numA == 17 && $numB == 11 || $numA == 11 && $numB == 17 || 
				  $numA == 18 && $numB == 10 || $numA == 10 && $numB == 18){ 
			$height=245;
		} else if($numA == 15 && $numB == 14 || $numA == 14 && $numB == 15 || $numA == 16 && $numB == 13 || 
				  $numA == 13 && $numB == 16 || $numA == 17 && $numB == 12 || $numA == 12 && $numB == 17 || 
				  $numA == 18 && $numB == 11 || $numA == 11 && $numB == 18 || $numA == 10 && $numB == 19 ||
				  $numA == 19 && $numB == 10){ 
			$height=248;
		}
		
		LIST($dirimage,$dirpicture,$dirsign,$dirfile)=explode("/",$r["imagesignature"]);
		LIST($Fname,$Fextension)=explode(".",$dirfile);
		
		if($Fextension<>""){
			// if(!empty($r["imagesignature"])){$pdf->Image($r["imagesignature"],10,$height,33,16.5);}
		}
		
		// LIST($dirimage,$dirpicture,$dirsign,$dirfile)=explode("/",$advisorSign);
		// LIST($Fname,$Fextension)=explode(".",$dirfile);
		
		// if($Fextension<>""){
			// if(!empty($advisorSign)){$pdf->Image($advisorSign,115,$height,33,16.5);}
		// }
		
		$pdf->Cell(20, 2, "", 0, 0, 'L', false);
		list($DY,$DM,$DD)=explode("-",$datenow);
		
		
		if((ceil($DM)>=6 && $DY>=2018) || ($DY>=2018)){
			$pdf->Cell(110, 2, "( Wahyudi )", 0, 0, 'R', false);	
		}ELSE{
			$pdf->Cell(110, 2, "( Ade Kusuma Nirmala )", 0, 0, 'R', false);	
		}
		
	}
	
function selisihnormal($jam_masuk, $jam_keluar) {  
	global $datenow;

	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($H,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$H;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	//pulang pagi	
	if($dtAkhir < $dtAwal){
		$totaljam=date("H:s",(mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir - $dtAwal;	
	}

	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60)- $jam[0];	
	$sisamenit2=abs($sisamenit*60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);
		
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}


function selisih($jam_masuk, $jam_keluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2)<2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1, $m1, $s1, substr($tglmasuk, 5, 2), substr($tglmasuk, 8, 2), substr($tglmasuk, 0, 4));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, substr($tglkeluar, 5, 2),substr($tglkeluar, 8, 2), substr($tglkeluar, 0, 4));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function setholiday($tgl){
	global $datenow; global $work_day; global $arrholiday;	
	
	for ($inth=1; $inth <= count($arrholiday); $inth++){		
		if ($arrholiday[$inth]["holidaydate"] == $tgl){		
			$work_day=2;
		}//endif
	}//end for 
}//function holiday