<?php	
	require ("function_file/function_convertmoney.php");	
	include "function_file/function_cookies.php"; 
	require ("function_file/function_terbilang.php");	
	require ("function_file/function_crypt.php");		
	require ("function_file/function_connectdb2.php");	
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
	$nameuser=getMyCookies('keico_name');
	$empid=str_replace("*","",$_GET['empid']);
	//echo "-----".$empid."</br>";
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
		$process="sly";
	}else if($process==2){ // Process = THR
		$process="thr";
	}else if($process==3){ // Process = Bonus
		$process="bns";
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
		$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month-1 , $cut1, $from_years));
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);
	
	//baca holiday
	$sqlR="select * from `hr_atts`.`tbtholidaya` where holidaydate between '$datepicker' 
	and '$datepicker2' order by holidaydate asc";
	
	//convert_query($sqlR);
	//echo "cek ".$sqlR;
	$RqueryR=sql_query($sqlR);	
	while ($data=sql_fetch_array($RqueryR)){ 			
		if ($data["calculation"]<=1){
			$intholiday++;	
			$arrholiday[$intholiday]=array("holidaydate"=>$data["holidaydate"],"reoccurrence"=>$data[
			"reoccurrence"],"calculation"=>$data["calculation"],"descr"=>$data["descr"],"index"=>$intholiday);
		}else{				
			for ($calc=1;$calc<=$data["calculation"];$calc++){				
				$intholiday++;						
				$tgl = $data[holidaydate];
				$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
				$newdate = date('Y-m-d', $newdate);	
				$arrholiday[$intholiday]=array("holidaydate"=>$newdate,"reoccurrence"=>$data[reoccurrence]
					,"calculation"=>$data["calculation"],"descr"=>$data["descr"],"index"=>$intholiday);
				$intd++	;	
			}//end for
		}//endif
	}//end while
	
	$query="select * from `hr_atts`.`tbtstandardworka` where `yearfr` = '".$_POST['from_years']."'";
//	echo "cek ".$query;
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$ttlwork=$r[$_POST['from_month']+0];
	
	if ($empid!=""){$myemp=" and `tbempinfa`.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and `tbempinfa`.`deptid`='$deptid'";}
	if ($titleid!=""){$mytitle=" and `tbempinfa`.`titleid`='$titleid'";}
	
	$cekcompany=0;
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
//	echo $query;
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	if(!$row){
		$cekcompany=1;
		$companyid=$row['companyid'];
		//echo $companyid;
	}
	
	$query = "SELECT * FROM `hr_pay`.`tbpayprocessa` inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`=`tbempinfa`.`empid` where `tbpayprocessa`.`empid`=`tbempinfa`.`empid` and `tbpayprocessa`.`datefr`='$datepicker' AND `tbpayprocessa`.`datetl`='$datepicker2' and ";
	$query .= "`tbpayprocessa`.`processpay`='$process'";
	if(!($empid=="")){
		$query.=" and `tbpayprocessa`.`empid`='$empid'";
	}
	
	
	
	
	$sql_New = sql_query($query);
	
	
	$cekR= sql_fetch_array($sql_New);
	if($cekR[0]==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		
	
		$ordpage=0;
		$pdf = new FPDF('L','mm', 'A5');
		//convert_query($query);
		
		$sql_new = sql_query($query);
		while($r = sql_fetch_array($sql_new)){
		$AF=0;
		$s="select `starr` from `hr_pay`.`tbpayleveltrka` where `leveltrk`='$r[leveltrk]'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$starr=$d['starr'];
		for($l=0;$l<=strlen($starr);$l++){
			if(substr($starr,$l,1)=="F"){
				$s="select `amount".$l."` from `hr_pay`.`tbpayprocessa` where `empid`='$r[empid]'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				$AF+=floatval(decrypt($d['amount'.$l]));
			}
		}
		
			$namecompany="";
			$empid=$r['empid'];
			if ($cekcompany!=0){
				$companys=(!empty($row['companyid']))?$row['companyid']:"";				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}else{
				$companys=$companyid;				
				$company=@explode(",",$companys);
				if (!empty($company[1])){$namecompany=strtoupper($company[1]);}
			}

			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$sql=sql_query($query);
			$dr=sql_fetch_array($sql);
			if($r){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}
			
			$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
			`tbsecdenyviewa`.`grpdenyviewa` ";
			$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[empid]' 
			AND `tbsecusernamea`.`username` = ";
			$query.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
			

			$sql=sql_query($query);
			$data=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(strtolower($vslry) == "c"){ 
			  if($num > 0){ 
				  if(($data['empid']==$r['empid']) && strtolower($username)<>"admin"){
					  $vslry="c"; 	
				  }else{
					  $vslry="u"; 
				  }
			  }else{
				  $vslry="c"; 
			  }
			}
			
			//baca groupnya			
			if (strtolower($username)=="admin")$viewgroup="c";
			if ($grpreport<>""){
				$str="select * from `hr_emp`.`tbempinfa` where empid='$r[empid]'";
				$mys=sql_query($str);
				$f=sql_fetch_array($mys);
				if (strtolower($f['grpreport'])==$username){
					$viewgroup="c";
				}else{
					$viewgroup="u";
				}
			}else{
				$viewgroup="c";
			}


			if(strtolower(getMyCookies("keico_username"))=="everyone" and (getMyCookies("keico_empid")==$r["empid"])){$viewgroup="c";$vslry="c";}
			if(strtolower($DBTYPE)=="sql server"){
				$s="select * from `hr_emp`.`tbempinfa` where `tbempinfa`.empid='".$r['empid']."'";
			}else{
				$s="select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.empid='".$r['empid']."'";
			}
			
			$sql=sql_query($s);
			
			$row=sql_fetch_array($sql);					
			$paygroup=$row['paygrpid'];
			$otid=$row['otid'];
			$gp =$row['astekcalc'];
			$gaji=decrypt($row['salary']);
			$empcatid=$row['empcatid'];
			$empgrade=$row['empgrade'];
			$idmoneys=explode(",", $row['currid']);
			
			$idmoney=$idmoneys[0];
			
			$idmoneyter=$idmoneys[1];
			$sql=sql_query("select * from `hr_atts`.`tbtcurrencya` where `hr_atts`.`tbtcurrencya`.currid='$idmoney'");
			$row=sql_fetch_array($sql);
			$simbol=$row['simbol'];
			
			// Kosongkan Array pada data kolom
			
			for($i=0;$i<35;$i++){
				$kolomA1[$i]=""; $kolomA2[$i]=""; 
				$kolomB1[$i]=""; $kolomB2[$i]=""; 
			}
			
			// Isikan Array pada data kolom	
			$n1=0; $n2=0; 			
			$ttlA=0; $ttlB=0; $ttlAB=0; 
			for($i=1;$i<=35;$i++){
			
				//echo "masuk".$r['desc'.$i]."==>".$vslry."<br>";// &&". $vslry=='c';
				if ($r['desc'.$i]!="" && $vslry=='c'){					
					$value=floatval(decrypt($r['amount'.$i])) ;
					
					if (strtolower($r['desc'.$i])=="basic salary" || strtolower($r['desc'.$i])=="upah"){ 					
							$r['desc'.$i]=$r['desc'.$i];
					}
					
					//echo substr($r['disparr'], $i, 1)."==>".$r['desc'.$i]."==>".$value."<br>";
					if (strtolower($idmoney)<>"rp"){$value=convertOther($idmoney, $value, $r['datetl']);}
					
					if (substr($r['pnarr'], $i, 1)=="+" && substr($r['disparr'], $i, 1)=="c"){
						$kolomA1[$n1]=$r['desc'.$i]; 		
						$kolomA2[$n1]=$simbol." ".number_format($value, 0, '.', ',');	
						
						$ttlA=$value+$ttlA;			
						$n1++;
					}else if(substr($r['pnarr'], $i, 1)=="-" && substr($r['disparr'], $i, 1)=="c"){
						
						$kolomB1[$n2]=$r['desc'.$i];
						
						$kolomB2[$n2]="($simbol ".number_format($value, 0, '.', ',').")";
						$ttlB=$value+$ttlB;
						$n2++;
					}else if(strtolower(substr($r['pnarr'], $i, 1))=="t" && substr($r['disparr'], $i, 1)=="c"){
						$kolomA1[$n1]=$r['desc'.$i]; 		
						$kolomA2[$n1]=$simbol." ".number_format($value, 0, '.', ',');	
						$kolomB1[$n2]=$r['desc'.$i]; 
						$kolomB2[$n2]="($simbol ".number_format($value, 0, '.', ',').")";
						$ttlA=$value+$ttlA;
						$ttlB=$value+$ttlB;
						$n1++;$n2++;
					}
				}
				
				$ttlA=floatval($ttlA); 
				$ttlB=floatval($ttlB);
				$ttlAB=pembulatan($ttlA - $ttlB);	
			}
			
			$ttlter=$ttlAB;
			$ttlAB=$simbol." ".number_format($ttlAB, 0, '.', ',');
			if ($ttlA < $ttlB){$ttlAB="(".$sttlAB.")"; $ttlAB=str_replace("-","",$ttlAB);}
			$ttlA=$simbol." ".number_format($ttlA, 0, '.', ','); 
			$ttlB="($simbol ".number_format($ttlB, 0, '.', ',').")";

			
			if ($vslry=='c' && $viewgroup=="c"){$ordpage++;cetak();}
				/*echo $r['empid'];
				echo " ";
				echo "Tes Masuk";
				echo "<br/>";*/
		}
	
		$pdf->Output();
		$pdf->Close();
		
	}
	
	
	function cetak(){
		global $username;	
		global $nameuser;	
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
		global $AF;
		
		//if ($ordpage % 2!=0){$pdf->AddPage();}
		
		$pdf->AddPage();
		$judul="SALARY SLIP"; $terima="PENERIMAAN"; $iuran="IURAN"; $potongan="POTONGAN";	

		$pdf->SetFont('Times','B','7');
		$pdf->Cell(100, 5, $namecompany, 0, 0,'L');
		$pdf->Cell(90, 5, $judul, 0, 0,'R');
		$pdf->Ln();
		
		// Garis
		$w=190;	
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Cell(0, 5, "", 0, 1,'L');
			
		$datenow=date('F', mktime(0,0,0,substr($r['datetl'],5,2),1)+0);
		$datenow.=" ".substr($r['datetl'],0,4);
		$dept=explode(",",$r['deptid']);
		$ttl=explode(",",$r['titleid']);
		$empst=explode(",",$r['empsts']);
		$tax=explode(",",$r['maritalsts']);
			
		// Baris 1 Isi 3 Kolom
		$pdf->SetFont('Times','','7');
		$pdf->Cell(20,4, 'Emp. ID', 0, 0, 'L',false);
		$pdf->Cell(5,4, ":", 0, 0, 'L',false);
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(50,4, $r['empid'], 0, 0, 'L',false);
		$pdf->SetFont('Times','','7');
		$pdf->Cell(20,4, 'Golongan', 0, 0, 'L',false);
		$pdf->Cell(5,4, ":", 0, 0, 'L',false);
		$pdf->Cell(45,4, "", 0, 0, 'L',false);
		$pdf->Cell(20,4, 'Bulan', 0, 0, 'L',false);
		$pdf->Cell(5,4, ":", 0, 0, 'L',false);
		$pdf->Cell(20,4, $datenow, 0, 0, 'L',false);
			
		// Break Baris 0
		//$pdf->Cell(0,5, "", '0', 0, 'L');
		$pdf->Ln();	
		// Baris 2 Isi 3 Kolom
		$pdf->Cell(20,4, 'Name', '0', 0, 'L');
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(50,4, $r['name'], '0', 0, 'L',false);
		$pdf->SetFont('Times','','7');
		$pdf->Cell(20,4, 'Dept.', '0', 0, 'L',false);
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->Cell(45,4, $dept[1], '0', 0, 'L',false);
		$pdf->Cell(20,4, 'Level Trk', '0', 0, 'L',false);
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->Cell(20,4, $r['leveltrk'], '0', 0, 'L',false);
			
		// Break Baris 2
		//$pdf->Cell(0,5, "", '0', 0, 'L');
		$pdf->Ln();
			
		// Baris 3 Isi 3 Kolom
		$pdf->Cell(20,4, 'Title', '0', 0, 'L');
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->Cell(50,4, $ttl[1], '0', 0, 'L',false);
		$pdf->Cell(20,4, 'Emp. Status', '0', 0, 'L',false);
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->Cell(45,4, $empst[1], '0', 0, 'L',false);
		$pdf->Cell(20,4, 'Tax Status', '0', 0, 'L',false);
		$pdf->Cell(5,4, ":", '0', 0, 'L',false);
		$pdf->Cell(20,4, $tax[1], '0', 0, 'L',false);
	
		// Break Baris 3
		$pdf->Ln();			
		$pdf->Ln();			
		// Isi data
		$pdf->SetFont('Times','B','7');
		$pdf->Cell($w,0,"",1,0,'L');
		$pdf->Ln();
		$pdf->Cell((93),4, $terima, 0, 0, 'C',false);
		$pdf->Cell(0.05,5, "", 1, 0, 'L');
		$pdf->Cell((97),4, $potongan, 0, 0, 'C',false);
		$pdf->Ln();
		$pdf->Cell($w,0,"",1,0,'L');
		$pdf->Ln();
			
		$pdf->SetFont('Times','','7');
		for ($u=0;$u<=34;$u++){
			if ($kolomA1[$u]!="" || $kolomB1[$u]!=""){				
				// Kolom ke-1
				$pdf->Cell((85),4, $kolomA1[$u], 0, 0, 'L',false);
				$pdf->Cell(8,4, $kolomA2[$u], 0, 0, 'R',false);
				$pdf->Cell(0.05,4, "", 1, 0, 'L');
					
				// Kolom ke-2
				if(strtolower($kolomB1[$u])=="bpjs 1"){
					$kolomB1[$u] = "BPJS (0.5%)";
				}else{
					$kolomB1[$u] = $kolomB1[$u];	
				}
				$pdf->Cell((90),4, $kolomB1[$u], 0, 0, 'L',false);
				$pdf->Cell(8,4, $kolomB2[$u], 0, 0, 'R',false);
					
				// Break Baris					
				$pdf->Ln();				
			}
		}
			
		$pdf->SetFont('Times','B','7');
		$pdf->Cell($w,0,"",1,0,'L');
		$pdf->Ln();
			
		$pdf->Cell((85),4, "SUB TOTAL (A)", 0, 0, 'L',false);
		$pdf->Cell(8,4, $ttlA, 0, 0, 'R',false);
		$pdf->Cell(0.05,4, "", 1, 0, 'L');
		$pdf->Cell((90),4, "SUB TOTAL (B)", 0, 0, 'L',false);
		$pdf->Cell(8,4, $ttlB, 0, 0, 'R',false);
		$pdf->Ln();
		$pdf->Cell($w,0,"",1,0,'L');
			
		// Akhir Pengambilan Data
		$pdf->Cell(0,0.5, "", '0', 1, 'L');
			
		// Footer Slip Gaji
		$pdf->Ln();
		$pdf->SetFont('Times','','6');
		if (strtolower($idmoney)=="rp"){
			$pdf->Cell(191,4, date("d-F-Y"), 0, 0, 'R', false);
		}else{		
			$pdf->Cell(100,4, "* Kurs Value : ".$r['kursvalue'], 0, 0, 'L', false);
			$pdf->Cell(91,4, date("d-F-Y"), 0, 0, 'R', false);	
		}
	
	 	//update by ali
		// baca methode pay overtime pada everyday
			$q="select * from `hr_pay`.`tbpayovertma` where `payotid` ='$otid' and otday='everyday'";
			$s=sql_query($q);
			$f=sql_fetch_array($s);
			$h1=$f['h1'];
			$x1=$f['x1'];
			$h2=$f['h2'];
			$x2=$f['x2'];
			$h3=$f['h3'];
			$x3=$f['x3'];
			$h4=$f['h4'];
			$x4=$f['x4'];
			$h5=$f['h5'];
			$x5=$f['x5'];
			
			// baca methode pay overtime pada everyday
			$q="select * from `hr_pay`.`tbpayovertma` where `payotid` ='$otid' and `otday`='holiday'";
			$s=sql_query($q);
			$f=sql_fetch_array($s);
			$j1=$f['h1'];
			$y1=$f['x1'];
			$j2=$f['h2'];
			$y2=$f['x2'];
			$j3=$f['h3'];
			$y3=$f['x3'];
			$j4=$f['h4'];
			$y4=$f['x4'];
			$j5=$f['h5'];
			$y5=$f['x5'];
		
			$query ="select * from `hr_pay`.`tbpayparama` where taxarea ='$gp'";
			
			$q=sql_query($query);
			$tbp=sql_fetch_array($q);
			if($tbp){
				$otrmonthly=explode("/",$tbp['otrmonthly']);
				$otrdaily=explode("/",$tbp['otrdaily']);			
				if (strtolower($tbp['jsostekbase'])=="based salary" || strtolower($tbp['jsostekbase']) == "based + alowance"){				
					if(strtolower($empcatid) == "1,monthly"){
						$hasil1=($otrmonthly[0] / $otrmonthly[1]) * floatval($gaji);
					}else if(strtolower($empcatid) == "2,daily"){
						$hasil1=((floatval($gaji) / floatval($otrmonthly[0])) / floatval($otrmonthly[1]));
						
					}				
				}else if (strtolower($tbp['jsostekbase'])=="grade/level"){
					$query="select * from `hr_pay`.`tbpaygradea` where `gradea`='$empgrade'";
					$exec=sql_query($query);
					$r2=sql_fetch_array($exec);				
					if(strtolower($empcatid) == "1,monthly"){
						$hasil1=((floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval(decrypt($r2['gradea']));
					}else if(strtolower($empcatid) == "2,daily"){
						$hasil1=((floatval(decrypt($r2['gradea'])) / floatval($otrdaily[0])) / floatval($otrdaily[1]));
					}
				}else if(strtolower($tbp['jsostekbase'])=="reg min payment umr"){				
					if(strtolower($empcatid) == "1,monthly"){
						if($tbp['statussalary']==0){
							$hasil1=((floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval($tbp['regminpay']);
						}elseif($tbp['statussalary']==1){
							
							$hasil1=(((75 /100) / floatval($otrmonthly[1]))* (floatval($tbp['regminpay'])+ $AF));//Belum Selesai
							//echo $hasil1."=(((". 75 ."/". 100 .") /". floatval($otrmonthly[1]) .")* (".floatval($tbp['regminpay']) ."+". $AF ."))";
						}else{
							$a=((floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval($tbp['regminpay']);
							$b=(((75 /100) / floatval($otrmonthly[1]))* (floatval($tbp['regminpay'])+ $AF));
							if($a>=$b){
								$hasil1=$a;
							}else{
								$hasil1=$b;
							}
						}//echo "Hasil=>".$hasil1."=((".floatval($otrmonthly[0]).") / ".floatval($otrmonthly[1]).") * ".floatval($tbp['regminpay']);
						//exit;
					}else if(strtolower($empcatid) == "2,daily"){
						$hasil1=((floatval($gaji) / floatval($otrdaily[0])) / floatval($otrdaily[1]));
					}
				}
		   }
			
	
			//baca rptdailytsa
			$intot=0;	
			$intdisct=0;
			$str="select distinct(startdate) from `hr_tas`.`tbaovertimea` where empid='$empid' and `startdate` between 
			'$datepicker' AND '$datepicker2' order by `startdate` asc";	
			$sql=sql_query($str);
			while ($rd=sql_fetch_array($sql)){	
				$intdisct++;
				$datadate[$intdisct]=$rd['startdate'];
			}
			
			for ($intot1=1;$intot1<=$intdisct;$intot1++){
				$str="select * from `hr_tas`.`tbaovertimea` where empid='$empid' and `startdate`='$datadate[$intot1]' and `approved`='c' and `approved2`='c'";	
			
				$sql=sql_query($str);
				while ($rd=sql_fetch_array($sql)){							
					$spl_in=$rd['hour_in'];
					$spl_out=$rd['hour_out'];	
					$work_day=0;
					
					//baca nama hari jika minggu maka libur
					if (strtolower(date('l', strtotime($rd['startdate'])))=="sunday"){$work_day="1";}				
					//baca holiday	
					
					setholiday($datadate[$intot1]);
					
					$overtime=0;
					if ($spl_out<$spl_in){	
						$rr=date("Y-m-d",mktime(0,0,0,substr($rd['startdate'],5,2),substr($rd['startdate'],8,2)+1,
							substr($rd['startdate'],0,4)));				
						$overtime=selisihbedahari($spl_in,$rd['startdate'],$spl_out,$rr);
					}else{					
						$overtime=selisihnormal($spl_in,$spl_out);
					}
					
					if($rd['cutbreak']=='c'){
						$overtime=selisih($overtime,"01:00");//dipotong 1 jam istirahat
					}
			
					list($Hour,$Menit)=@explode(":",$overtime);
					if(intval($Menit)>0) $Menit=round($Menit/60,1);
					$overtime=$Hour + $Menit;
					$strovertimehour+=$overtime;	
				}	
				$arrOT[$intot1]=array("startdate"=>$datadate[$intot1],"empid"=>$empid,"ot"=>$strovertimehour,"wd"=>$work_day);
				$strovertimehour=0;
			}
	
			
			$jam1=0; $waktu1=0;
			$jam2=0; $waktu2=0;
			$jam3=0; $waktu3=0;
			$jam4=0; $waktu4=0;
			$jam5=0; $waktu5=0;
			for ($int=1;$int<=count($arrOT);$int++){				
				//hr kerja
				if($arrOT[$int][wd]=='0'){
					if ($arrOT[$int][ot] <= 1){
						$ke1=$arrOT[$int][ot];
						$ke2=0;
						$ke3=0;
						$ke4=0;
						$ke5=0;
						//echo  $datanya['datem']."-atas".$ke1."</br>";
					}else if ($arrOT[$int][ot] > 1){
						if ($h1 =='0'){
							$ke1=0;
							$ke2=$arrOT[$int][ot] ;
							if ($h2 > 0 && $h2 >= $ke2 && $h2 !='-1'){
								$ke2=$ke2;
								$ke3=0;
								$ke4=0;
								$ke5=0;
							}else if ($h2 =='-1'){
								$ke2=$arrOT[$int][ot] ;
								$ke3=0;
								$ke4=0;
								$ke5=0;
							}else if ($h2 > 0 && $h2 < $ke2 && $h2 !='-1'){
								$ke2=$h2;
								$ke3=$arrOT[$int][ot] - $h2;
								if ($h3 =='-1'){
									$ke3=$ke3;
									$ke4=0;
									$ke5=0;
								}else if ($h3 < $ke3 && $h3 !='0' && $h3 !='-1'){
									$ke3=$h3;
									$ke4=$arrOT[$int][ot] - $h2 - $h3;
									if($h4=='-1'){
										$ke4=$ke4;
										$ke5=0;
									}else if ($h4 < $ke4 && $h4 !='0' && $h4 !='-1'){
										$ke4=$h4;
										$ke5 =$arrOT[$int][ot] - $h2 - $h3 - $h4;
										if ($h5 =='-1' || ( $h5 !='0' && $h5 < $ke5)){
											$ke5 =$ke5;
										}else {
											$ke5 = $h5;
										}
											
									}else if ($h4 >= $ke4 && $h4 !='0' && $h4 !='-1'){
										$ke4=$ke4;
										$ke5=0;
									}
								}else if ($h3 >= $ke3 && $h3 !='0' && $h3 !='-1'){
									$ke3=$ke3;
									$ke4=0;
									$ke5=0;
								}
								
							}
							//echo  $datanya['datem']."1".$ke1."2.".$ke2."</br>";
						} else if($h1 !='0' && $h1 >= $arrOT[$int][ot] && $h1 !='-1'){
							$ke1=$arrOT[$int][ot];
							$ke2=0;
							
							//echo  $datanya['datem']."-".$ke1."</br>";
						}else if ($h1 != '0' && $h1 < $arrOT[$int][ot] && $h1 !='-1' ){
							$ke1=$h1;
							$ke2=$arrOT[$int][ot] - $h1 ;
							//echo  $datanya['datem']."-".$ke1."/".$ke2."</br>";
							if($h2 !='0' && $h2 >= $ke2 && $h2 !='-1' ){
								$ke2=$ke2;
							}else if ($h2 =='-1'){
								$ke2=$ke2;
							}else if ($h2 !='0' && $h2 < $ke2 && $h2 !='-1'){
								$ke2=$h2;
								$ke3=$arrOT[$int][ot] - $h2;
								if ($h3 =='-1'){
									$ke3=$ke3;
									$ke4=0;
									$ke5=0;
								}else if ($h3 < $ke3 && $h3 !='0' && $h3 !='-1'){
									$ke3=$h3;
									$ke4=$arrOT[$int][ot] - $h2 - $h3;
									if($h4=='-1'){
										$ke4=$ke4;
										$ke5=0;
									}else if ($h4 < $ke4 && $h4 !='0' && $h4 !='-1'){
										$ke4=$h4;
										$ke5 =$arrOT[$int][ot] - $h2 - $h3 - $h4;
										if ($h5 =='-1' || ( $h5 !='0' && $h5 < $ke5)){
											$ke5 =$ke5;
										}else {
											$ke5 = $h5;
										}
											
									}else if ($h4 >= $ke4 && $h4 !='0' && $h4 !='-1'){
										$ke4=$ke4;
										$ke5=0;
									}
								}else if ($h3 >= $ke3 && $h3 !='0' && $h3 !='-1'){
									$ke3=$ke3;
									$ke4=0;
									$ke5=0;
								}

							}
						}else if ($h1 =='-1'){
							$ke1=$arrOT[$int][ot];
							$ke2=0;
							$ke3=0;
							$ke4=0;
							$ke5=0;
						}
					}
								
					//echo $arrOT[$int][startdate]."-".$ke1."-".$ke2."</br>";								
					$jam1=$jam1 + $ke1;
					$jam2=$jam2 + $ke2;
					$jam3=$jam3 + $ke3;
					$jam4=$jam4 + $ke4;
					$jam5=$jam5 + $ke5;
				}else if ($arrOT[$int][wd]!='0') {				
					if ($arrOT[$int][ot] <= 1){
						if ($h1 !='0'){
						  $kel1=$arrOT[$int][ot];
						  $kel2=0;
						  $kel3=0;
						  $kel4=0;
						  $kel5=0;
						}
						//echo  $datanya['datem']."-atas".$kel1."</br>";
					}else if ($arrOT[$int][ot] > 1){
						if ($j1 =='0'){
							$kel1=0;
							$kel2=$arrOT[$int][ot] ;
							if ($j2 > 0 && $j2 >= $kel2 && $j2 !='-1'){
								$kel2=$kel2;
								$kel3=0;
								$kel4=0;
								$kel5=0;
							}else if ($j2 =='-1'){
								$kel2=$kel2;
								$kel3=0;
								$kel4=0;
								$kel5=0;
							}else if ($j2 !='0' && $j2 < $kel2 && $j2 !='-1'){
								$kel2=$j2;
								$kel3=$arrOT[$int][ot] - $j2;
								if ($j3 =='-1'){
									$kel3=$kel3;
									$kel4=0;
									$kel5=0;
								}else if ($j3 < $kel3 && $j3 !='0' && $j3 !='-1'){
									$kel3=$j3;
									$kel4=$arrOT[$int][ot] - $j2 - $j3;
									if($j4=='-1'){
										$kel4=$kel4;
										$kel5=0;
									}else if ($j4 < $kel4 && $j4 !='0' && $j4 !='-1'){
										$kel4=$j4;
										$kel5 =$arrOT[$int][ot] - $j2 - $j3 - $j4;
										if ($j5 =='-1' || ( $j5 !='0' && $j5 < $kel5)){
											$kel5 =$kel5;
										}else {
											$kel5 = $j5;
										}
											
									}else if ($j4 >= $kel4 && $j4 !='0' && $j4 !='-1'){
										$kel4=$kel4;
										$kel5=0;
									}
								}else if ($j3 >= $kel3 && $j3 !='0' && $j3 !='-1'){
									$kel3=$kel3;
									$kel4=0;
									$kel5=0;
								}
								
							}
							//echo  $datanya['datem']."1".$kel1."2.".$kel2."</br>";
						} else if($j1 !='0' && $j1 >= $arrOT[$int][ot] && $j1 !='-1'){
							$kel1=$arrOT[$int][ot];
							$kel2=0;
							
							//echo  $datanya['datem']."-".$kel1."</br>";
						}else if ($j1 != '0' && $j1 < $arrOT[$int][ot] && $j1 !='-1' ){
							$kel1=$j1;
							$kel2=$arrOT[$int][ot] - $j1 ;
							//echo  $datanya['datem']."-".$kel1."/".$kel2."</br>";
							if($j2 !='0' && $j2 >= $kel2 && $j2 !='-1' ){
								$kel2=$kel2;
							}else if ($j2 =='-1'){
								$kel2=$kel2;
							}else if ($j2 !='0' && $j2 < $kel2 && $j2 !='-1'){
								$kel2=$j2;
								$kel3=$arrOT[$int][ot] - $j2;
								if ($j3 =='-1'){
									$kel3=$kel3;
									$kel4=0;
									$kel5=0;
								}else if ($j3 < $kel3 && $j3 !='0' && $j3 !='-1'){
									$kel3=$j3;
									$kel4=$arrOT[$int][ot] - $j2 - $j3;
									if($j4=='-1'){
										$kel4=$kel4;
										$kel5=0;
									}else if ($j4 < $kel4 && $j4 !='0' && $j4 !='-1'){
										$kel4=$j4;
										$kel5 =$arrOT[$int][ot] - $j2 - $j3 - $j4;
										if ($j5 =='-1' || ( $j5 !='0' && $j5 < $kel5)){
											$kel5 =$kel5;
										}else {
											$kel5 = $j5;
										}
											
									}else if ($j4 >= $kel4 && $j4 !='0' && $j4 !='-1'){
										$kel4=$kel4;
										$kel5=0;
									}
								}else if ($j3 >= $kel3 && $j3 !='0' && $j3 !='-1'){
									$kel3=$kel3;
									$kel4=0;
									$kel5=0;
								}
								
								
							}
						}else if ($j1 =='-1'){
							$kel1=$arrOT[$int][ot];
							$kel2=0;
							$kel3=0;
							$kel4=0;
							$kel5=0;
						}
					}
					
					//echo  $datanya['datem']."libur".$kel1."-".$kel2."</br>";
				  $waktu1=$waktu1 + $kel1;
				  $waktu2=$waktu2 + $kel2;
				  $waktu3=$waktu3 + $kel3;
				  $waktu4=$waktu4 + $kel4;
				  $waktu5=$waktu5 + $kel5;
						  
				}				
			}
			
		
			
			
			$hasil =round($hasil1,1);
			$hasil2 =round($hasil1,2);
			$hasil3 =round($hasil1,4);
			 $total_hari1=round($jam1 * $x1 * $hasil);
			 $total_hari2=round($jam2 * $x2 * $hasil);
			 $total_hari3=round($jam3 * $x3 * $hasil);
			 $total_hari4=round($jam4 * $x4 * $hasil);
			 $total_hari5=round($jam5 * $x5 * $hasil);
			
			 $total_libur1=round($waktu1 * $y1 * $hasil);
			 $total_libur2=round($waktu2 * $y2 * $hasil);
			 $total_libur3=round($waktu3 * $y3 * $hasil);
			 $total_libur4=round($waktu4 * $y4 * $hasil);
			 $total_libur5=round($waktu5 * $y5 * $hasil);
			 
			 $total_lembur1= $total_hari1 +  $total_hari2 + $total_hari3 + $total_hari4 + $total_hari5 + 
			 $total_libur1 + $total_libur3 + $total_libur4 + $total_libur5 + $total_libur2;
			 
			 $total_lembur=number_format((pembulatan($total_lembur1)),0,'.',',');
			 
		$pdf->Ln();
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(35,4, "   TOTAL BAYAR (A-B)", 0, 0, 'L', false);
		$pdf->Cell(20,4, $ttlAB, 1, 0, 'R', false);
		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Cell(0,4, "   TERBILANG :", 0, 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell(0,4, "   ".Terbilang($ttlter)." ".$idmoneyter, 0, 0, 'L', false);
		$pdf->Ln();
		$pdf->Ln();
		
		
		
		//untuk laporan detail overtrime----------------------------------------------------------------------------
		//if (strtolower($category)<>'2,daily'){
			
			/*$pdf->Cell(66,0.1,"",1,0,'L',true);			
			
			$pdf->Ln();
			$pdf->Cell(0.3, 4, "", 1, 0,'L');
			$pdf->Cell(20, 4, "Tanggal", 0, 0,'C');				
			$pdf->Cell(0.3, 4, "", 1, 0,'L');		
			$pdf->Cell(20, 4, "Durasi", 0, 0,'C');		
			$pdf->Cell(0.3, 4, "", 1, 0,'L');		
			$pdf->Cell(15, 4, "Hr. Kerja", 0, 0,'C');		
			$pdf->Cell(0.3, 4, "", 1, 0,'L');		
			$pdf->Cell(10, 4, "Hr. Libur", 0, 0,'C');		
			$pdf->Cell(0.3, 4, "", 1, 0,'L');
			$pdf->Ln();
			$pdf->Cell(66,0.1,"",1,0,'L',true);			
			$pdf->Ln();*/
			
			
			
			/*$str="select sum(overtime) as total from `hr_rpt`.`rpt_dailytsa` where `datem` between '$datepicker' AND 
			'$datepicker2' and username='$username' and empid='$empid' and day='0'";
			$data=sql_query($str);
			$rd=sql_fetch_array($data);*/
			if ($jam1 !='0'|| $jam2 !='0' || $jam3 !='0' || $jam4 !='0' || $jam5 !='0'){
			$pdf->SetFont('Times','B','7');	
			$pdf->Cell(20,4,"UPAH LEMBUR HARI KERJA ",0,0,'L',false);
			
			if ($jam1 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-1  :  ".$jam1."   x  ".$x1."  x   ".$hasil." =  ".number_format(pembulatan($total_hari1),0,'.',','),0,0,'L',false);
			}
			if($jam2 !='0'){
			$pdf->Ln();
			$pdf->Cell(46,4,"Ke-2  :  ".$jam2."   x  ".$x2."  x   ".$hasil." =  ".number_format(pembulatan($total_hari2),0,'.',','),0,0,'L',false);
			}
			if ($jam3 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-3  :  ".$jam3."   x  ".$x3."   x  ".$hasil." =  ".number_format(pembulatan($total_hari3),0,'.',','),0,0,'L',false);
			}
			if ($jam4 !='0'){
			$pdf->Ln();
			$pdf->Cell(46,4,"Ke-4  :  ".$jam4."   x  ".$x4."   x  ".$hasil." =  ".number_format(pembulatan($total_hari4),0,'.',','),0,0,'L',false);
			}
			if ($jam5 !='0'){
			$pdf->Ln();
			$pdf->Cell(46,4,"Ke-5  :  ".$jam5."   x  ".$x5."   x  ".$hasil." =  ".number_format(pembulatan($total_hari5),0,'.',','),0,0,'L',false);
			}
			}
			if ($waktu1 !='0' || $waktu2 !='0'|| $waktu3 !='0' || $waktu4 !='0' || $waktu5 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','B','7');	
			$pdf->Cell(20,4,"UPAH LEMBUR HARI LIBUR / LIBUR NASIONAL",0,0,'L',false);	
			
			if ($waktu1 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-1  :  ".$waktu1."   x  ".$y1."  x   ".$hasil." =  ".number_format(pembulatan($total_libur1),0,'.',','),0,0,'L',false);
			}
			if($waktu2 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-2  :  ".$waktu2."   x  ".$y2."  x   ".$hasil." =  ".number_format(pembulatan($total_libur2),0,'.',','),0,0,'L',false);
			}
			if ($waktu3 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-3  :  ".$waktu3."   x  ".$y3."  x   ".$hasil." =  ".number_format(pembulatan($total_libur3),0,'.',','),0,0,'L',false);
			}
			if ($waktu4 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-4  :  ".$waktu4."   x  ".$y4."  x   ".$hasil." =  ".number_format(pembulatan($total_libur4),0,'.',','),0,0,'L',false);
			}
			if ($waktu5 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(46,4,"Ke-5  :  ".$waktu5."   x  ".$y5."  x   ".$hasil." =  ".number_format(pembulatan($total_libur5),0,'.',','),0,0,'L',false);
			}
			}
			if ($jam1 !='0'|| $jam2 !='0' || $jam3 !='0' || $jam4 !='0' || $jam5 !='0' 	|| $waktu1 !='0' || $waktu2 !='0'|| $waktu3 !='0' || $waktu4 !='0' || $waktu5 !='0'){
			$pdf->Ln();
			$pdf->SetFont('Times','B','7');	
			$pdf->Cell(20,4,"Total : ".count($arrOT)."Jam = Rp.".$total_lembur,0,0,'L',false);	
			}
			
			/*$str="select sum(overtime) as total from `hr_rpt`.`rpt_dailytsa` where `datem` between '$datepicker' AND 
			'$datepicker2' and username='$username' and empid='$empid' and day<>'0'";
			$data=sql_query($str);
			$rd=sql_fetch_array($data);*/
			
			//$pdf->Ln();
			//$pdf->Cell(66,0.1,"",1,0,'L',true);	
			//$pdf->Ln();
		//}
		//--------------------------------------------------------------------------------------------------------------------------
		
		
		$pdf->SetFont('Times','','7');
		$pdf->Cell(150,4, "Dibuat oleh :", 0, 0, 'R', false);
		$pdf->Cell(30,4, "Diterima oleh :", 0, 0, 'R', false);
		$pdf->Ln();
		$pdf->Cell(0,4, "", '0', 1, 'L');	
		$pdf->Ln();		
		$pdf->Cell(150,2, "( ".$nameuser." )", 0, 0, 'R', false);
		$pdf->Cell(30,2, "( ".$r['name']." )", 0, 0, 'R', false);
		
		
		for ($u=1;$u<=3;$u++){$pdf->Ln();}
		//tampilkan command untuk slip 
		$sql1=sql_query("select * from `hr_emp`.`tbempinfa` where empid='$r[empid]'");
		$row1=sql_fetch_array($sql1);
		
		$sql1=sql_query("select * from `hr_pay`.`tbpayleveltrka` where leveltrk='$row1[paygrpid]'");
		$row1=sql_fetch_array($sql1);
		
		$pdf->MultiCell(90,3,$row1['descr_slip'],0);	
		for ($u=1;$u<=85;$u++){$barisakhir.="...";}
		
		//Barisan Akhir
		//$pdf->Cell(145,4, $barisakhir, '0', 1, 'L');
		

		$pdf->Ln();	
		
		
	}
	
function selisihnormal($jam_masuk,$jam_keluar) {  
	global $datenow;
	list($h,$m,$s) = explode(":",$jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	
//	echo $h1.":".$m1.":".$s1."<br>";
	$dtAwal = mktime($h1,$m1,$s1,date("m"),date("d"),date("Y"));

		
	list($H,$m,$s) = explode(":",$jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$H;
	$dtAkhir = mktime($h2,$m2,$s2,date("m"),date("d"),date("Y"));
	
	//echo $datenow."--".$jam_masuk."--"."--".date('H:i',$dtAwal)."--".$dtAkhir."<".$dtAwal."<br>";
	if($dtAkhir<$dtAwal){//pulang pagi	
		$totaljam=date("H:s",(mktime(24,0,0,date("m"),date("d"),date("Y"))- $dtAwal)+$dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir-$dtAwal;	
	}

	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2)<2){$sisamenit2="0".$sisamenit2;}
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	return $jmljam.":". sprintf("%02d",$sisamenit2);
}


function selisih($jam_masuk,$jam_keluar) {  
	list($h,$m,$s) = explode(":",$jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1,$m1,$s1,date("m"),date("d"),date("Y"));
	//echo $jam_masuk."==>".$h1." ".$m1." ".$s1."-->".$dtAwal."<br>";
		
	list($h,$m,$s) = explode(":",$jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$h;
	$dtAkhir = mktime($h2,$m2,$s2,date("m"),date("d"),date("Y"));
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2)<2){$sisamenit2="0".$sisamenit2;}
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	return $jmljam.":". sprintf("%02d",$sisamenit2);
	
}

function selisihbedahari($jam_masuk,$tglmasuk,$jam_keluar,$tglkeluar) {  
	list($h,$m,$s) = explode(":",$jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1,$m1,$s1,substr($tglmasuk,5,2),substr($tglmasuk,8,2),substr($tglmasuk,0,4));
		
	list($h,$m,$s) = explode(":",$jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$h;
	$dtAkhir = mktime($h2,$m2,$s2,substr($tglkeluar,5,2),substr($tglkeluar,8,2),substr($tglkeluar,0,4));
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2)<2){$sisamenit2="0".$sisamenit2;}
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	return $jmljam.":". sprintf("%02d",$sisamenit2);
	
	//echo "masuk ". $jam_masuk."==>".$jam_keluar."<br>";
	
}

function setholiday($tgl){
	global $datenow;	global $work_day;	global $arrholiday;	

	
	for ($inth=1;$inth<=count($arrholiday);$inth++){		
		if ($arrholiday[$inth][holidaydate]==$tgl){		
			$work_day=2;
		}//endif
	}//end for 
	
	
}//function holiday

?>