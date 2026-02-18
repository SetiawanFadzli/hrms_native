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
	
	//buat dapetin company
	//$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$username=getMyCookies('keico_username');
//	$empid=str_replace("*","",$_GET['empid']);
	$empid=getMyCookies("empidsts");
	
	$deptid=str_replace("*","",$_GET['deptid']);
	$titleid=str_replace("*","",$_GET['titleid']);
//	$companyid=$_GET["companyid"];
	$category=$_GET["category"];
	$periode=$_GET["periode"];
	$empstsid=$_GET['empstsid'];
	$process=$_GET['process'];
	$from_month=$_GET["from_month"];
	$from_years=$_GET['from_years'];
	$grpreport=$_GET['grpreport'];
	
//	echo 'comp-'.$companyid."</br>".'dept-'.$deptid."</br>"."title-".$titleid;
	
	if(strtolower($category) == "1,monthly"){
		$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}else if(strtolower($category) == "2,daily"){
		if ($periode=="1"){
			$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
			$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
		}else if ($periode=="2"){
			$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
			$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
		}else{
			$dt1="0000-00-00";
			$dt2="0000-00-00";
		}
	}
		
	
	//echo $empid."tes ";exit;
	if ($username<>"everyone"){
		if(!empty($empid)){$WHERE="  `tbempinfa`.empid = '$empid'";}		
		if(!empty($companyid)){
			if(!empty($WHERE)){$WHERE.=" and  `companyid` = '$companyid'";
			}else{$WHERE.="  `companyid` = '$companyid'";}
		}
			
		if(!empty($deptid)){
			if(!empty($WHERE)){	$WHERE.=" and  `deptid` = '$deptid'";
			}else{$WHERE.=" `deptid` = '$deptid'";}
		}
			
		if(!empty($titleid)){
			if(!empty($WHERE)){$WHERE.=" and  `titleid` = '$titleid'";
			}else{$WHERE.=" `titleid` = '$titleid'";}
		}
			
		if(!empty($WHERE)) $WHERE.=" AND ";{
			$WHERE.="`empstsid` ='$empstsid' and  `empcatid`='$category'";
		}
	}else{
		if(!empty($empid)){$WHERE="  `tbempinfa`.empid = '$empid'";}
	}
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);
	
	$n=0;	
	$n2=0;
	$max_count=30;
	$count_records=0;
	$rec_count_page=0;
	$no=0;
	
	$query="SELECT * FROM `hr_emp`.`tbempinfa` where ". $WHERE ." order by `deptid` asc,`firstname` asc";
	
	
	
//	echo $query;
	$sq=sql_query($query);
	$cekR= sql_fetch_array($sq);
	$ROWREC=sql_num_rows($sq);
	if ($cekR[0]==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		$pdf = new FPDF('L','mm', 'A4');
		
		$sql = sql_query ($query);		
		while($f=sql_fetch_array($sql)){	
			list($code,$dept)=explode(",",$f['deptid']);
			//selanjutnya baca tbpayprocessa
			$str="select * from `hr_pay`.`tbpayprocessa` where empid='$f[empid]' and datefr='$dt1' and datetl='$dt2'";
			
			$dr=sql_query($str);
			while ($r=sql_fetch_array($dr)){					
				$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
				$mysql=sql_query($query);
				$dr=sql_fetch_array($mysql);
				if($dr){
					$vslry=$dr['viewsalary'];
				}else{
					$vslry="u";
				}
								
				$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
				`tbsecdenyviewa`.`grpdenyviewa` ";
				$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[empid]' 
				AND `tbsecusernamea`.`username` = ";
				$query.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
				$mysql=sql_query($query);
				$data=sql_fetch_array($mysql);
				$num=sql_num_rows($mysql);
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
				
				// Kosongkan Array pada data kolom				
				for($i=0;$i<35;$i++){
					$kolomA1[$i]=""; $kolomA2[$i]=""; 
					$kolomB1[$i]=""; $kolomB2[$i]=""; 
				}
			
				if ($vslry=='c' || strtolower($username=='everyone') && $viewgroup=="c"){
					$name=$r['name'];
					$total_kerja=$r['count_work'];					
					$upah_perday=number_format(decrypt($r['salary_perday']),0,'.',',');
					$ot_reguler=$r['ot_reguler'];
					$ot_holiday=$r['ot_holiday'];
					//cari di master karyawan untuk total upah
					$str="select * from`hr_emp`.`tbempinfa` where empid='$r[empid]'";
					$mys=sql_query($str);
					$de=sql_fetch_array($mys);					
					//$total_upah=number_format(decrypt($de['salary']));//$r['count_work'] * decrypt($r['salary_perday']),0,'.',',');
					$total_upah=number_format(pembulatan($r['count_work'] * decrypt($r['salary_perday']),0,'.',','));
				

					// Isikan Array pada data kolom
					$n1=0; $n2=0; $minus=0;	$jht2=0; $ot=0;	
					$ttlA=0; $ttlB=0; $ttlAB=0; 
					for($i=1;$i<=35;$i++){				
						if ($r['desc'.$i]!="" && $vslry=='c'){					
							$value=floatval(decrypt($r['amount'.$i]));						
							if (($r['desc'.$i])=="JHT [2%]"){ 	
								$jht2=decrypt($r['amount'.$i]);							
							}	
							
							if (strtolower($r['desc'.$i])=="lembur"){ 						
								$ot=decrypt($r['amount'.$i]);							
							}	
							
							$pos = InStr($r['desc'.$i], "potongan",true);
							if ($pos>0){$minus+=decrypt($r['amount'.$i]);}
						}
					}					
				
				
					$jmlupahtotal=number_format(decrypt($r['netto']),0,'.',',');
					$amountJHT=number_format($jht2,0,'.',',');
					$lembur=number_format($ot,0,'.',',');
					$amountdesc=number_format($minus,0,'.',',');
					
					$GRANDOT+=$ot;
					//$GRANDSALARY+=decrypt($de['salary']);//($r['count_work'] * decrypt($r['salary_perday']));
					$GRANDSALARY+=pembulatan(($r['count_work'] * decrypt($r['salary_perday'])));
					$GRANDTOTALUPAH+=decrypt($r['netto']);

					$GRANDTOTALPOT+=$minus;					
					$rec_count_page++;
					$no++;
					
					cetak();
				}
			}
		}//end while		
		akhir();
		$pdf->Output();
		$pdf->Close();
	}
	
	function InStr($String,$Find,$CaseSensitive = false) {
		$i=0;
		while (strlen($String)>=$i) {
			unset($substring);
			if ($CaseSensitive) {
				$Find=strtolower($Find);
				$String=strtolower($String);
			}
			$substring=substr($String,$i,strlen($Find));
			if ($substring==$Find) return true;
			$i++;
		}
		return false;
	}

	function cetak(){
		global $username;	
		global $pdf;
		global $r;
		global $name;
		global $total_kerja;
		global $upah_perday;
		global $ot_reguler;
		global $ot_holiday;
		global $total_upah;
		global $amountJHT;
		global $lembur;
		global $desc;
		global $amountdesc;
		global $namecompany;
		global $count_records;
		global $empid;
		global $category;
		global $dt1;
		global $dt2;
		global $max_count;
		global $no;
		global $rec_count_page;
		global $ROWREC;
		global $jmlupahtotal;
		global $GRANDTOTALUPAH;
		global $GRANDOT;
		global $GRANDSALARY;
		global $dept;
		global $titleid;
		global $GRANDTOTALPOT;

		list($code,$jenis)=explode(",",$category);
		if (strtolower($jenis)=="monthly"){
			$jenis="BULANAN";
		}elseif (strtolower($jenis)=="daily"){
			$jenis="PHL";
		}
		
		
		
		if (strtolower($titleid)=="dlv-hlp,delivery helper"){
			$jenis="HELPER";
		}elseif (strtolower($titleid)=="dlv-drv,delivery driver"){
			$jenis="DRIVER";
		}
		
		$w=283;
		$pdf->SetLineWidth(0.25);
		
		if (intval($rec_count_page)==1){
			
			if (intval($rec_count_page)==$max_count){$rec_count_page=0;}
			$temp="";
			$temp=substr($dt1,5,2)+0;
			$temp=substr($dt1,8,2)." ".date('F', mktime(0,0,0,$temp,1));
			
			$temp1="";
			$temp1=substr($dt2,5,2)+0;
			$temp1=substr($dt2,8,2)." ".date('F', mktime(0,0,0,$temp1,1)). " ".substr($dt2,0,4);
			
			
			$periode="periode " .$temp." - ".$temp1;
			
			$pdf->AddPage(); 
			$judul="DAFTAR UPAH " .$jenis." PERIODE / TANGGAL"; 	
			$pdf->SetFont('Times','B','10');			
			$pdf->Cell(255, 7, $judul, 0, 0,'C');
			$pdf->Ln();			
			$pdf->Cell(255, 6, $periode, 0, 0,'C');
			$pdf->Ln();			
			
			
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();			
			$pdf->SetFont('Times','B','8');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(10, 4, "No", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(35, 4, "NAMA", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(30, 4, "DEPT", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "MASUK", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "UPAH / HARI", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "JML UPAH", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "OT REG", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "OT HOL", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "UPAH OT", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "PTGN JMSSTK", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
 			$pdf->Cell(23, 4, "PTGN LAIN2", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "TOTAL UPAH", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
		}
				
		
		
		$page= $max_count;
		$endpage=floor($count_records / ($no * $max_count));
		if ($page==0){$page=1;}
		if ($endpage==0){$endpage=1;}
		
	
		
		$pdf->SetFont('Times','','8');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(10, 5, $no, 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(35, 5, $name, 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(30, 5, $dept, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, $total_kerja, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$upah_perday, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$total_upah, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, $ot_reguler, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, $ot_holiday, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$lembur, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$amountJHT, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$amountdesc, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".$jmlupahtotal, 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table		
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);		
		$pdf->Ln();
		//total
		
		
		
		/*if (intval($rec_count_page)==$max_count || $no==$count_records){
			$rec_count_page=0;
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0, 5, "", 0, 1,'L');
			$pdf->Cell(5, 5, "[1]", 0, 0,'R');
			$pdf->Cell(25, 5, "JKM [0.3%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[2]", 0, 0,'R');
			$pdf->Cell(25, 5, "JKK [0.89%]", 0, 0,'L');
			$pdf->Cell(273, 5, "Print Date", 0, 0,'R');
			$pdf->Cell(3, 5, ":", 0, 0,'R');
			$pdf->Cell(15, 5, "$now", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[3]", 0, 0,'R');
			$pdf->Cell(25, 5, "JPK [3%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[4]", 0, 0,'R');
			$pdf->Cell(25, 5, "JPK [6%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[5]", 0, 0,'R');
			$pdf->Cell(25, 5, "JHT [2%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[6]", 0, 0,'R');
			$pdf->Cell(25, 5, "JHT [3.7%]", 0, 0,'L');
			$pdf->Ln();
		}*/
	}
	
	function akhir(){
		global $ROWREC;
		global $jmlupahtotal;
		global $GRANDTOTALUPAH;
		global $GRANDOT;
		global $GRANDSALARY;
		global $dept;
		global $titleid;
		global $nomor;
		global $pdf;
		global $GRANDTOTALPOT;
		
		$w=283;
		$pdf->SetFont('Times','','8');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(10, 5, "", 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(35, 5, "TOTAL", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(30, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp ".number_format($GRANDSALARY,0,'.',','), 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5,"Rp ". number_format($GRANDOT,0,'.',','), 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, "Rp (".number_format($GRANDTOTALPOT,0,'.',',').")", 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5,"Rp ". number_format($GRANDTOTALUPAH,0,'.',','), 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table		
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);		
		$pdf->Ln();
		
	}
?>