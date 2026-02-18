<?php	
	require_once ("function_file/function_pass.php");	
	require_once ("function_file/function_crypt.php");	
	require_once ("function_file/function_CekAccess.php");	
	require_once ("function_file/function_cookies.php");	
	require_once ("function_file/function_cutoff.php");	
	require_once ("report/fpdf16/fpdf.php");
	
	$username=getMyCookies("keico_username");
	$empid=getMyCookies('empidpay');
	$divisionid=getMyCookies('divisionid');
	$dept=getMyCookies('deptidpay');
	$title=getMyCookies('titleidpay');
	$from_month=getMyCookies('from_monthpay');
	$from_years=getMyCookies('from_yearspay');
	$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	$SQL_PARAMETER_WHERE="";
	
	if(!empty($empid)){
		$SQL_PARAMETER_WHERE.=" `empid`='$empid'";
	}
	
	if(!empty($divisionid)){
		
		if(!empty($SQL_PARAMETER_WHERE)){
			$SQL_PARAMETER_WHERE.=" and ";
		}
		
		$SQL_PARAMETER_WHERE.=" `divisionid`='$divisionid'";
	}
	
	if(!empty($dept)){
		
		if(!empty($SQL_PARAMETER_WHERE)){
			$SQL_PARAMETER_WHERE.=" and ";
		}
		
		$SQL_PARAMETER_WHERE.=" `deptid`='$dept'";
	}
	
	if(!empty($title)){
		
		if(!empty($SQL_PARAMETER_WHERE)){
			$SQL_PARAMETER_WHERE.=" and "; 
		}
		
		$SQL_PARAMETER_WHERE.=" `titleid`='$title'";
	}
		
	if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE=" where".$SQL_PARAMETER_WHERE;
	$nmmonth=strtolower(date("M", mktime(0, 0, 0, substr($datepicker2,5,2), substr($datepicker2,8,2), substr($datepicker2,0,4))));		
	$query="select {$nmmonth} from `tbtstandardworka` limit 1";
	$query2="select {$nmmonth} from [tbtstandardworka]";
	$exec=sql_query($query, $query2);
	while ($row=sql_fetch_array($exec)){
		$countWork=$row[$nmmonth];
	}
	
	$dt1=strtotime($datepicker);
	$dt2=strtotime($datepicker2);
	$arrPro=array();
	$difference = $dt2-$dt1; //Calcuates Difference
	$daysago = floor($difference /60/60/24); //Calculates Days Old
	$l = 1;		
	$dtselect = $dt1 - 86400;
		
	// Memasukan data kedalam variable array
	while ($l <= $daysago + 1) {
		if ($l != 0) { $dtselect += 86400; }
    	$today = date('Y-m-d', $dtselect);
			
		$e=1;
		$query="select `empid` from `tbaovertimea` where `startdate`='$today' AND `approved`='c' AND `approved2`='c'";
		$exec=sql_query($query);
		while($row=sql_fetch_array($exec)){
			$arrOTL[$today][$e]=$row['empid'];
			$e++;
		}
			
		$l++;
	}
	$pdf = new FPDF('P','mm', 'A4');
	
	$mysql=sql_query("select * from `tbempinfa`".$SQL_PARAMETER_WHERE);
	while($r=sql_fetch_array($mysql)){
		$AF=0;
		$paygrpid=$r['paygrpid'];
		$s="select `starr` from `tbpayleveltrka` where `leveltrk`='$paygrpid'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$starr=$d['starr'];
		for($l=0;$l<=strlen($starr);$l++){
			if(substr($starr,$l,1)=="F"){
				$s="select `amount".$l."` from `tbpayprocessa` where `empid`='$r[empid]'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				$AF+=floatval(decrypt($d['amount'.$l]));
			}
		}
		$pgttl=0;
		$companys=(!empty($r['companyid']))?$r['companyid']:"";
		$company=explode(",",$companys);$namecompany="";
		if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
		$name=$r['firstname'];
		if (!empty($r['midname'])){$name.=" ".$r['midname'];}
		if (!empty($r['lastname'])){$name.=" ".$r['lastname'];}
		
		$jabatans=explode(",",$r['titleid']);
		$jabatan=$jabatans[1];
		
		$depts=explode(",",$r['deptid']);
		$dept=$depts[1];
			
		for ($i=1;$i<=31;$i++){
			$datem[$i]="";$overtime[$i]="";$x1[$i]="0";$x2[$i]="0";$x3[$i]="0";$x4[$i]="0";$ttlx[$i]="0";$amount[$i]="0";
		}
		
		$sumOT=0;		
		
		if (strtolower($r["empcatid"]) == "2,daily"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
		}else if (strtolower($r["empcatid"]) == "1,monthly"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		}
	
		$periode=date("d F Y", strtotime($datepicker));
		$periode.=" s/d ";
		$periode.=date("d F Y", strtotime($datepicker2));
		
		if (strtolower($r['ovrautoid'])!="1,no"){			
			$query="select SUM(`overtime`) as `ttl` from `tbamonthlytsa` where `datem` between '$datepicker' and ";
			$query.="'$datepicker2' and `empid`='".$r['empid']."' and `username`='$username'";
			$query2="select SUM(CONVERT(INT, [overtime])) as [ttl] from [tbamonthlytsa] where [datem] between ";
			$query2.="'$datepicker' and '$datepicker2' and [empid]='".$r['empid']."' and [username]='$username'";
			//echo $query2;
			$mysql2=sql_query($query, $query2);
			$rcek=sql_fetch_array($mysql2);
			$sumOT=$rcek['ttl'];
			
			if ($sumOT > 0){					
				$pdf->AddPage(); 
				$pgttl++;		
							
				$i=0;
				$query="select * from `tbamonthlytsa` where `datem` between '$datepicker' and '$datepicker2' and ";
				$query.="`empid`='".$r['empid']."' and username='$username' order by `datem` asc";		
				
				//convert_query($query);exit;
				$mysql2=sql_query($query);	
				while($r2=sql_fetch_array($mysql2)){
					$i++;
					
					$datem[$i]=$r2['datem'];
					$overtime[$i]=$r2['overtime'];
					
					//echo $overtime[$i];exit;
					$KET=intval($r2['work_day']);
					
					$rentangwkt=0; $amountot=0; $counthour=0;
					
					if (strtolower($r['ovrautoid']) == "2,spl"){
						$fnd="";
						$fnd=@array_search($r['empid'], $arrOTL[$r2['datem']]);
						if ($fnd!="") $cekOTL=1; else $cekOTL=0;
					}else if(strtolower($r['ovrautoid']) == "3,auto"){
						$cekOTL=1;
					}else{
						$cekOTL=0;
					}				
						
					if($cekOTL == 1) OTView($overtime[$i], $datem[$i], $KET, $r['empid']);
				}
			}
		
			
		}
		//print_r($datem);
		if ($sumOT>0){cetak(); $valid=1;}
	}
	
	if ($valid==0){
		echo "<b>No data overtime for cut off selected...</b>";
	}else{
		$pdf->Output();	
		$pdf->Close();
	}
	
	function OTView($OT, $DT, $KET, $ID){
		global $r;global $row;global $gttlot;global $countWork;global $rentangwkt;global $overtime;
		global $i;global $x1;global $x2;global $x3;global $x4;;global $ttlx;global $amount;global $amountot;
		
		if($KET==0){
			$KET=strtolower(date("l", strtotime($DT)));
			$keth=0;
		}else if($KET==1){
			$KET=strtolower(date("l", strtotime($DT)));
			$keth=1;
		}else if($KET==2){
			$KET="holiday";
			$keth=1;
		}
			
		$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";		
		$exec=sql_query($query);
		$row=sql_fetch_array($exec);
		if($row){
			OTCalculation($OT, $DT, $ID, intval($row['maxot']));
		}else{		
			if($keth==1){					
				$KET="holiday";
				$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				if($row){
					OTCalculation($OT, $DT, $ID, intval($row['maxot']));
				}else{
					$KET="everyday";
					$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					if($row) OTCalculation($OT, $DT, $ID, intval($row['maxot']));
				}
			}else if($keth!=1){
				$KET="everyday";
				$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				if($row) OTCalculation($OT, $DT, $ID, intval($row['maxot']));
			}
		}
	}
	
	function OTCalculation($OT, $DT, $ID, $MAXOT){
		global $r;global $row;global $gttlot;global $countWork;global $rentangwkt;global $overtime;
		global $i;global $x1;global $x2;global $x3;global $x4;global $ttlx;global $amount;global $amountot; global $AF;
		
		$counthour=0;		
		$rentangwkt=0;	
		if ($OT!="" || $OT!="0"){
			if (strtolower($r['ovrautoid']) == "2,spl"){
				$query="select * from `tbaovertimea` where `startdate`='".$DT."' and `empid`='".$ID."' ";
				$query.="and `approved`='c' and `approved2`='c'";
				
				$mysql5=sql_query($query);
				$r5=sql_fetch_array($mysql5);
				if ($r5){
					if(strtolower($r5["cutbreak"]) == "c") $cut=1; else $cut=0;
					$jam1=substr($r5['hour_in'],0,2);
					$men1=substr($r5['hour_in'],3,2);
					$jam2=substr($r5['hour_out'],0,2);
					$men2=substr($r5['hour_out'],3,2);
					
					if ($r5['hour_in'] <  $r5['hour_out']){												
						$minutes=$men2 - $men1;
						$minhour=0;
						
						if ($minutes < 0){
							$minutes=0;
							$minhour=1;							
						}
						
						$hours=$jam2 - $jam1 - $minhour - $cut;
						
						$minutes=(strlen($minutes) == 1)?"0".$minutes:$minutes;
						$hours=(strlen($hours) == 1)?"0".$hours:$hours;
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
					}else{						
						$minutes=$men1 - $men2;
						$minhour=0;
						
						if ($minutes < 0){
							$minutes=0;
							$minhour=1;							
						}
						
						$hours=24 - $jam1;
						$hours+=$jam2 - $minhour - $cut;
						
						$minutes=(strlen($minutes) == 1)?"0".$minutes:$minutes;
						$hours=(strlen($hours) == 1)?"0".$hours:$hours;
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
					}
					
					$rentangwkt=($times) / 3600;
					$rentangwkt=($OT+0>$rentangwkt)?$rentangwkt:$OT;
		
		
				}
			}else if (strtolower($r['ovrautoid'])=="3,auto"){
				$rentangwkt=$OT;
			}
		}
			
		if ($rentangwkt > $MAXOT) $rentangwkt=$MAXOT;
		
		$overtime[$i]=$rentangwkt;
									
		for($g=1;$g<=5;$g++){
			if ($rentangwkt<0){
				break;
			}else if($row['h'.$g] < $rentangwkt){
				if($row['h'.$g]==(-1)){
					$counthour=floatval($row['x'.$g]) * $rentangwkt;	
					
					if ($g==1){
						$x1[$i]=$counthour;
					}else if($g==2){
						$x2[$i]=$counthour;
					}else if($g==3){
						$x3[$i]=$counthour;
					}else if($g==4){
						$x4[$i]=$counthour;
					}
					
					break;
				}else{
					$counthour=($row['x'.$g] * $row['h'.$g]);			
				}		
			}else{
				$counthour=($row['x'.$g] * $rentangwkt);
			}
										
			if ($g==1){
				$x1[$i]=$counthour;
			}else if($g==2){
				$x2[$i]=$counthour;
			}else if($g==3){
				$x3[$i]=$counthour;
			}else if($g==4){
				$x4[$i]=$counthour;
			}
										
			$rentangwkt=$rentangwkt - $row['h'.$g];	
		}
		
		$ttlx[$i]=$x1[$i] + $x2[$i] + $x3[$i] + $x4[$i];		
		
		$query="select * from `tbpayparama` where `taxarea`='".$r['astekcalc']."'";		
		$mystm2=sql_query($query);
		$rstm2=sql_fetch_array($mystm2);
		if($rstm2){
			$otrmonthly=explode("/",$rstm2['otrmonthly']);
			$otrdaily=explode("/",$rstm2['otrdaily']);			
			if (strtolower($rstm2['jsostekbase'])=="based salary" || strtolower($rstm2['jsostekbase']) == "based + alowance"){				
				if(strtolower($r["empcatid"]) == "1,monthly"){
					$amount[$i]=round((($ttlx[$i] * $otrmonthly[0]) / $otrmonthly[1]) * floatval(decrypt($r['salary'])));
				}else if(strtolower($r["empcatid"]) == "2,daily"){
					$amount[$i]=round($ttlx[$i] * ((floatval(decrypt($r['salary'])) / floatval($otrmonthly[0])) / floatval($otrmonthly[1])));
					
				}				
			}else if (strtolower($rstm2['jsostekbase'])=="grade/level"){
				$query="select * from `tbpaygradea` where `gradea`='".$r['empgrade']."'";
				$exec=sql_query($query);
				$r2=sql_fetch_array($exec);				
				if(strtolower($r["empcatid"]) == "1,monthly"){
					$amount[$i]=round((($ttlx[$i] * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval(decrypt($r2['gradea'])));
				}else if(strtolower($r["empcatid"]) == "2,daily"){
					$amount[$i]=round($ttlx[$i] * ((floatval(decrypt($r2['gradea'])) / floatval($otrdaily[0])) / floatval($otrdaily[1])));
				}
			}else if(strtolower($rstm2['jsostekbase'])=="reg min payment umr"){				
				if(strtolower($r["empcatid"]) == "1,monthly"){
					if($rstm2['statussalary']==0){
						$amount[$i]=round((($ttlx[$i] * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval($rstm2['regminpay']));
					}elseif($rstm2['statussalary']==1){
						$amount[$i]=round((((75 /100)/floatval($otrmonthly[1])) * (floatval($rstm2['regminpay']) + $AF)) *$ttlx[$i]);
						
					}else{
						$a=round((($ttlx[$i] * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval($rstm2['regminpay']));
						$b=((((75 /100)*$ttlx[$i])/floatval($otrmonthly[1])) * (floatval($rstm2['regminpay']) + $AF));
						if($a >= $b){
							$amount[$i]=$a;
						}else{
							$amount[$i]=$b;
						}
					}
				}else if(strtolower($r["empcatid"]) == "2,daily"){
					$amount[$i]=round($ttlx[$i] * ((floatval(decrypt($r['salary'])) / floatval($otrdaily[0])) / floatval($otrdaily[1])));
				}
			}
		} else {
			$amount[$i]=0;
		}
		
		$amountot+=$amount[$i];
	}	
	
	function cetak(){
		global $gender;
		global $nokpj;
		global $r;
		global $r2;
		global $rec_count_page;
		global $max_count;
		global $pdf;
		global $namecompany;
		global $periode;
		global $date_born;
		global $no;
		global $name;
		global $amountot;
		global $jabatan;
		global $pgttl;
		global $x1;
		global $x2;
		global $x3;
		global $x4;
		global $ttlx;
		global $amount;
		global $datem;
		global $overtime;
		global $dept;
		
		$w=189.8;
		$pdf->SetLineWidth(0.25);
		if ($pgttl==1){
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(0.1,0.1,"",0,0,'L',false);
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Cell(189.4,5,$namecompany,0,0,'L');
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Cell(189.4,5,"OVERTIME SLIP",0,0,'C');
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->SetFont('Times','','9');
			$pdf->Cell(0.3,6,"",0,0,'L',true);
			$pdf->Cell(189.4,6,"Periode : $periode",0,0,'C');
			$pdf->Cell(0.3,6,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.1,0.1,"",0,0,'L',false);
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Cell(11.7,5,"",0,0,'L');
			$pdf->Cell(10,5,"NIK",0,0,'L');
			$pdf->Cell(3,5,":",0,0,'C');
			$pdf->Cell(90,5,$r['empid'],0,0,'L');
			$pdf->Cell(20,5,"Title",0,0,'L');
			$pdf->Cell(3,5,":",0,0,'C');
			$pdf->Cell(51.7,5,$jabatan,0,0,'L');
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Cell(11.7,5,"",0,0,'L');
			$pdf->Cell(10,5,"Nama",0,0,'L');
			$pdf->Cell(3,5,":",0,0,'C');
			$pdf->Cell(90,5,$name,0,0,'L');
			$pdf->Cell(20,5,"Dept.",0,0,'L');
			$pdf->Cell(3,5,":",0,0,'C');
			$pdf->Cell(51.7,5,$dept,0,0,'L');
			$pdf->Cell(0.3,5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,2,"",0,0,'L',true);
			$pdf->Cell(189.4,2,"",0,0,'C');
			$pdf->Cell(0.3,2,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(185.4,0.1,"",1,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(25, 5,"Tanggal",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Hari",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Jam",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(80.9, 5,"Jam Lembur",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(37.9, 5,"Total Lembur",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(1.8,0.1,"",0,0,'L');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(25,0.1,"",0,0,'C');
			$pdf->Cell(0.3,0.1,"",0,0,'L',false);
			$pdf->Cell(20,0.1,"",0,0,'C');
			$pdf->Cell(0.3,0.1,"",0,0,'L',false);
			$pdf->Cell(20.3,0.1,"",0,0,'C');
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Cell(119,0.1,"",1,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(0.3,0.1,"",0,0,'L',false);
			$pdf->Ln();
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(25, 5,"",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Lembur",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Jam 1",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Jam 2",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Jam 3",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(20, 5,"Jam 4",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(18.5, 5,"Jam",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(19, 5,"Amount",0,0,'C');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Cell(1.8,0.1,"",0,0,'L');
			$pdf->Cell(0.3, 5,"",0,0,'L',true);
			$pdf->Ln();
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(185.4,0.1,"",1,0,'L',true);
			$pdf->Cell(2,0.1,"",0,0,'L');
			$pdf->Cell(0.3,0.1,"",0,0,'L',true);
			$pdf->Ln();
		}
		
		$pdf->SetFont('Times','','9');
		
		$ttlx1="0";
		$ttlx2="0";
		$ttlx3="0";
		$ttlx4="0";
		$ttlx5="0";
		$ttlx6="0";
		
		for ($j=1;$j<=31;$j++){
		
			if (trim($overtime[$j])!=""){
				
				$year_date=substr($datem[$j],0,4);
				$month_date=substr($datem[$j],5,2);
				$day_date=substr($datem[$j],8,2);
				$date_print=$day_date."-".$month_date."-".$year_date;
				$list_day=date("N",mktime(0,0,0,$month_date+0,$day_date+0,$year_date));
				$name_days=array(1 => "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu");
				$name_day=$name_days[$list_day];				
				
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(2,0.1,"",0,0,'L');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(25, 5,$date_print,0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$name_day,0,0,'L');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$overtime[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$x1[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$x2[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$x3[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(20, 5,$x4[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(18.5, 5,$ttlx[$j],0,0,'C');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(19, 5,number_format($amount[$j], 0, '.', ','),0,0,'R');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Cell(1.8,0.1,"",0,0,'L');
				$pdf->Cell(0.3, 5,"",0,0,'L',true);
				$pdf->Ln(); 
				$pdf->Cell(0.3,0.1,"",0,0,'L',true);
				$pdf->Cell(2,0.1,"",0,0,'L');
				$pdf->Cell(0.1,0.1,"",0,0,'L',false);
				$pdf->Cell(185.4,0.1,"",1,0,'L',true);
				$pdf->Cell(2,0.1,"",0,0,'L');
				$pdf->Cell(0.3,0.1,"",0,0,'L',true);
				$pdf->Ln();
				$ttlx1=$x1[$j]+$ttlx1;
				$ttlx2=$x2[$j]+$ttlx2;
				$ttlx3=$x3[$j]+$ttlx3;
				$ttlx4=$x4[$j]+$ttlx4;
				$ttlx5=$ttlx[$j]+$ttlx5;
				$ttlx6=$amount[$j]+$ttlx6;
			}
		}
		
		$now="";
		$now=date("F",mktime(0,0,0,date("m")+1,0,0));
		$now=date("d")." ".$now." ".date("Y");
		
		$pdf->SetFont('Times','B','9');		
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(2,0.1,"",0,0,'L');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(65.6, 5,"Total :",0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);		
		$pdf->SetFont('Times','','9');
		$pdf->Cell(20, 5,$ttlx1,0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(20, 5,$ttlx2,0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(20, 5,$ttlx3,0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(20, 5,$ttlx4,0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(18.5, 5,$ttlx5,0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(19, 5,"",0,0,'C');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(1.8,0.1,"",0,0,'L');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,0.1,"",0,0,'L',true);
		$pdf->Cell(2,0.1,"",0,0,'L');
		$pdf->Cell(166,0.1,"",1,0,'L',true);
		$pdf->Cell(21.4,0.1,"",0,0,'L');
		$pdf->Cell(0.3,0.1,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(2,0.1,"",0,0,'L');
		$pdf->Cell(165.9, 5,"Total Uang Lembur",0,0,'R');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(19, 5,number_format($ttlx6, 0, '.', ','),0,0,'R');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Cell(1.8,0.1,"",0,0,'L');
		$pdf->Cell(0.3, 5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,0.1,"",0,0,'L',true);
		$pdf->Cell(2,0.1,"",0,0,'L');
		$pdf->Cell(166,0,"",0,0,'L',false);
		$pdf->Cell(19,0.1,"",1,0,'L',false);
		$pdf->Cell(21.4,0.1,"",0,0,'L');
		$pdf->Cell(0.3,0.1,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Cell(3,5,"",0,0,'L');
		$pdf->Cell(186.3,5,"Jakarta, ".$now,0,0,'L');
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Cell(8,5,"",0,0,'L');
		$pdf->Cell(30.3,5,"Diterima oleh :",0,0,'C');
		$pdf->Cell(151.1,5,"",0,0,'L');
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Cell(8,5,"",0,0,'L');
		$pdf->Cell(181.3,5,"",0,0,'L');
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Cell(8,5,"",0,0,'L');
		$pdf->Cell(30.3,5,"( " . $name . ")",0,0,'C');
		$pdf->SetFont('Times','','7');		
		$pdf->Cell(148.1,5,"Print Date : " . $now, 0, 0, 'R');
		$pdf->Cell(3,5,"",0,0,'L');
		$pdf->Cell(0.3,5,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.3,1,"",0,0,'L',true);
		$pdf->Cell(189.3,1,"",0,0,'L',false);
		$pdf->Cell(0.3,1,"",0,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.1,0.1,"",0,0,'L',false);
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
	}
?>