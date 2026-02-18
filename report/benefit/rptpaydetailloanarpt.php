<?php
	require ("function_file/function_crypt.php");
	require ("function_file/function_terbilang.php");	
	require "function_file/function_cookies.php";
	require_once ("report/fpdf16/fpdf.php");
	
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
	$DBTYPE=$data[3];
	$DB=$data[4];
	$datepicker = getMyCookies("datepicker");
	$datepicker2 = getMyCookies("datepicker2");
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	$query="select * from `tbsecusernamea` where `username`='".getMyCookies("keico_username")."'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	$username=$row["fullname"];
	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	
	if(!$row){	
		$temp = $row["imagedir"]; 
		$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$query2="select * from [tbtcompanya] ORDER BY [branchfr]";
		$exe=sql_query($query, $query2);
		$row=sql_fetch_array($exe);
	}

	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$g=0;
	$company=$r['companyname'];
	$query=getMyCookies("query_loan");
	// echo $query;
	
	if(strtolower($DBTYPE)=="sql server"){
		$query=convert_query($query, 1);		
	}
	
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	
	if(intval($num)==0){
		echo "<b>No Record's found !!</b>";
	}else{
		$pdf = new FPDF('P','mm', 'A4');
		
		while($r=sql_fetch_array($mysql)){
			$g++;
			$empid=$r['empid'];
			$letternum=$r['letternum'];
			$loantype=$r['loantype'];
			$depts=@explode(",", $r['deptid']);
			$deptid=$depts[1];
			$titles=@explode(",", $r['titleid']);
			$titleid=$titles[1];
			$positions=@explode(",", $r['positionid']);
			$positionid=$positions[1];
			if($company==""){
				$companys=@explode(",", $r['companyid']);
				$company=$companys[1];
			}
			$name=$r['firstname'];	
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";	
			
			$Int_Type=$r['interest_type'];
			$paid=decrypt($r['loanpaid']);
			$dibayar=decrypt($r['loanpaid']);
			$total_Loan=decrypt($r['totalloan']);
			$during=$r['installment'];
			$profit=$r['interest'];
			$tanggal=$r['dtstartpay'];
			$tahun=round($during/12,2);
			$bulan_bayar=$r['installment_paid'];
			$bungan_bayar=decrypt($r['loan_interest']);
			$hadpaid=decrypt($r['total_paid']);
				
			$datepay=array();
			$bungaDibayar=0;
			$payamount=array();
			$installment=array();
			$Pokok=array();
			$bunga=array();
			$pay=array();
			$sisa=array();
			$n=0;
			$sql="select * from `tbpayloantrka` where `empid`='$empid' and `dtofpay` BETWEEN '".$datepicker."' and '".$datepicker2."' and `letternum`='$letternum' and 
			`loantype`='$loantype' and `processed`='c' order by `payseq` asc";
			
			///convert_query($sql);
			//echo "5. ".$sql;exit;
			//echo $sql;
			if($bulan_bayar > 0){
				$awal=$total_Loan - $hadpaid;
				//echo $total_Loan." dibayar ".$hadpaid."  sisa ".$awal."</br>";
			}else {
				$awal=$total_Loan;
			}
			
			$exe=sql_query($sql);
			while($row=sql_fetch_array($exe)){
				$n++;
				$bulan=substr($row['dtofpay'],5,2);
				$year=substr($row['dtofpay'],0,4);
				$tgl=cal_days_in_month(CAL_GREGORIAN,$bulan,$year);
				//echo $year."-".$bulan."-".$tgl."<br>";
				$dino=date("Y-m-d",mktime(0,0,0,$bulan,$tgl,$year));
				//echo $empid."->".$dino."<br>";
				$datepay[$n]=$dino;
				//echo $empid."->".$datepay[$n]."<br>";
				$payamount[$n]=floatval(decrypt($row['payamnt']));
				$installment[$n]=$row['payseq'];
				$Pokok[$n]=floatval(decrypt($row['principle']));
				$bunga[$n]=floatval(decrypt($row['bunga']));
				$bungaDibayar+=floatval(decrypt($row['bunga']));
				$awal=$awal -  floatval(decrypt($row['principle']));
				//echo $beda." awal ".$</br>";
				$sisa[$n]=$awal ;
				$pay[$n]=1;
			}
			
			if($n > 0){
				$tanggal_awal=$datepay[$n];
				$z=$installment[$n]+1;
				
			}else {
				$tanggal_awal=$tanggal;
				if(!empty($bulan_bayar)){
					$z=$bulan_bayar + 1;
					
				}else {
					$z=1;
				}
			}
			$value=0;
			
			if($total_Loan == $paid){
				$k=$n;
				
			}else if ($paid < $total_Loan){
			
				for($k=$z;$k<=$during;$k++){
					$value++;
					$installment[$k]=$k;
					$bulan1=intval(substr($tanggal_awal,5,2)) + $value ;
					$year1=substr($tanggal_awal,0,4);
					if($bulan1 > 12){
						$b2=$bulan1 % 12;
						$b1=round($bulan1 / 12,1);
						$y=explode(".",$b1);
						if($b2==0){
							$b2=12;
							$yy=$year1 + $y[0] - 1;
						}else {
							$b2=$b2;
							$yy=$year1 + $y[0] ;
						}
					}else{
						$b2=$bulan1;
						$yy=$year1;
					}
					
					$hari=cal_days_in_month(CAL_GREGORIAN,$b2,$yy);
					$date=date("Y-m-d",mktime(0,0,0,$bulan1,$hari,$year1));
					$datepay[$k]=$date;
					$pay[$k]=0;
					if(strtolower($Int_Type)=='flat'){
						if($k==$during){
							$Pokok_lama=$Pokok[$k-1];
							$cicil=round($total_Loan - $paid);
							$beda=$Pokok_lama - $cicil;
						}else {
							$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
							$beda=0;
						}
						$bunga_cicilan=round((floatval(decrypt($r['totalloan'])) * (intval($r['interest']) / 100)) / 12) + $beda;
						$payment=$cicil + $bunga_cicilan;
						//echo " cicil ".$cicil." paid ".$payment." sisa ".$paid." bagi ".$bunga_cicilan." ins ".$installment[$no]."</br>";
					}else if(strtolower($Int_Type)=='anuitas'){
						if($paid <=0){
							$total_sisa=$total_Loan;
						}else {
							$total_sisa=round($total_Loan  - $paid);
						}
						$bagi=round((intval($profit) / 100) / 12, 7); 
						$hasil_pangkat=round(pow((1 + $bagi), $during),7);
						$hasil_bagi=round($bagi / (1 - (1 / $hasil_pangkat)),7);
						$bunga_cicilan=round(($total_sisa * (intval($r['interest']) / 100) * $tahun) / $during);
						
						if($k==$during){
							$cicil=$total_sisa;
							$payment=$cicil + $bunga_cicilan;
						}else {
							$cicil=($total_Loan * $hasil_bagi) - $bunga_cicilan;
							$payment=round($total_Loan * $hasil_bagi); 
						}
						
						
						//echo " cicil ".round($cicil)." hasil bagi ".$hasil_bagi." sisa ".$total_sisa." paid ".$paid." bunga ".$bunga_cicilan." ins ".$installment[$k]." nomor ".$k."</br>";
					}else if (strtolower($Int_Type)=='efektif'){
						$bagi=round(((intval($profit) / 100) / 12),9);
						if($k==$during){
							$cicil=round($total_Loan - $paid);
						}else {
							$cicil=round($total_Loan / $during);
						}
						$bunga_cicilan=($total_Loan - ( ($installment[$k] - 1 ) * $cicil)) * $bagi;
						//echo " cicil ".$cicil." inst ".$bagi." bagi ".$bunga_cicilan."</br>";
						$payment=$bunga_cicilan + $cicil;
						
					}else {
						$percent=round(($total_Loan * intval($profit)) / 100);
						if($k==$during){
							$cicil=floatval(decrypt($r['totalloan'])) - $paid;
						}else {
							$cicil=round($total_Loan / $during);
						}
						$bunga_cicilan=round($percent / $during);
						$payment =$cicil + $bunga_cicilan;
					}
					$paid+=round($cicil);
					$Pokok[$k]=round($cicil);
					$bunga[$k]=$bunga_cicilan;
					$sisa[$k]=round($total_Loan  - $paid);
					$payamount[$k]=$payment;
					//echo $k."</br>";
				}
			}
			//echo $value." empid ".$empid."</br>";	
			$w=189;
			$pdf->SetLineWidth(0.25);
				
			$pdf->AddPage();
			
			if(!empty($temp)){$pdf->Image($temp,96.5,5,18,18);}
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(32,5,"",0,0,"L");	
			$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0, 5, "Loan Transaction", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(20, 5, "Letter Number", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(100, 5, $letternum, 0, 0,'L');
			$pdf->Cell(20, 5, "Loan Type", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(0, 5, $loantype, 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(20, 5, "Emp ID", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(100, 5, $empid, 0, 0,'L');
			$pdf->Cell(20, 5, "Name", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(0, 5, $name, 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(20, 5, "Department", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(100, 5, $deptid, 0, 0,'L');
			$pdf->Cell(20, 5, "Title", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(0, 5, $titleid, 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(20, 5, "Position", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(0, 5, $positionid, 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1,'L');
				
			$pdf->Cell(20, 6, "Start Payment", 0, 0,'L');
			$pdf->Cell(3, 6, ":", 0, 0,'L');
			$pdf->Cell(100, 6, date("d F Y", strtotime($r['dtstartpay'])), 0, 0,'L');
			$pdf->Cell(20, 6, "During", 0, 0,'L');
			$pdf->Cell(3, 6, ":", 0, 0,'L');
			$pdf->Cell(50, 6, $r['installment'], 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(0, 3, "", 0, 1,'L');
				
			$pdf->SetFont('Times','B','7');
			$l=$k;					
			$w2=150;
			
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(15, 5, "Installment", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(25, 5, "Date Payment", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(22, 5, "Pay Amount", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(22, 5, "Principle", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(22, 5, "Interest", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(22, 5, "Balance", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Paid", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
				
			$ttl=0;
			$total_bunga=0;
			$total_angsuran=0;
			$total_pokok=0;	
			$pdf->SetFont('Times','','7');
			$pdf->SetFillColor(211,211,211);
			$fill=false;
			for($i=1;$i<=$l;$i++){
				//echo $datepay[$i]." -- ".$installment[$i]." pay ".$payamount[$i]."  sisa ".$sisa[$i]."</br>";
				if(!empty($datepay[$i])){
					
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(15, 5,$installment[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(25, 5, $datepay[$i], 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(22, 5,number_format($payamount[$i], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L');
					$pdf->Cell(22, 5,number_format($Pokok[$i], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L');
					$pdf->Cell(22, 5,number_format($bunga[$i], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L');
					$pdf->Cell(22, 5,number_format($sisa[$i], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "",1 , 0,'L',$fill);
					if($pay[$i]==1){
						$ket="Already Paid";
					}else {
						$ket="Unpaid";
					}
					$pdf->Cell(20, 5,$ket, 0, 0,'C',$fill);
					$pdf->Cell(0.3, 5, "", 1, 0,'L',$fill);
					$pdf->Ln();
					$pdf->Cell($w2,0.1,"",1,0,'L',true);	
					$pdf->Ln();
					$total_angsuran+=$payamount[$i];
					$total_bunga+=$bunga[$i];
					$total_pokok+=$Pokok[$i];
					$fill= !$fill;
				}
				if ($i >= $l) break;
			}
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(40.3, 5, "Total", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(22, 5,number_format($total_angsuran, 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(22, 5,number_format($total_pokok, 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L');
			$pdf->Cell(22, 5,number_format($total_bunga, 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Cell(42.3, 5, "", 0, 0,'C',true);
			$pdf->Cell(0.3, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);
			$pdf->Ln();
			
			$pdf->SetFont('Times','','7');
				
			$pdf->Cell(0, 2, "", 0, 1,'L');
			$pdf->Cell(20, 5, "Loan Amount", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(40, 5, "Rp ".number_format(floatval(decrypt($r['totalloan'])), 0, ".", ","), 0, 0,'L');
			$loans=(floatval(decrypt($r['totalloan']))==0)?"Nol":trim(Terbilang(floatval(decrypt($r['totalloan']))));
			$pdf->Cell(0, 5, "(".$loans." Rupiah)", 0, 0,'L');
			$pdf->Ln();
			$bunga_tambah=0;
			if($bungan_bayar > 0){
				$bunga_tambah=$bungan_bayar - $hadpaid;
			}
			//echo $bungan_bayar." - ".$hadpaid." = ".$bunga_tambah."</br>";	
			$grand_int=$total_bunga + $bunga_tambah;
				
			$pdf->Cell(20, 5, "Interest (".intval($r['interest'])."%)", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(40, 5, "Rp ".number_format($grand_int, 0, ".", ",")."   (+)", 0, 0,'L');
			$interest2=(floatval($grand_int)==0)?"Nol":trim(Terbilang($grand_int));
			$pdf->Cell(0, 5, "(".$interest2." Rupiah)", 0, 0,'L');
			$pdf->Ln();
			$total_pinj=$total_Loan + $grand_int;
			$pdf->Cell(20, 5, "Total Loan", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(40, 5,"Rp ".number_format($total_pinj, 0, ".", ","), 0, 0,'L');
			$ttlloans=(floatval($total_pinj)==0)?"Nol":trim(Terbilang(floatval($total_pinj)));
			$pdf->Cell(0, 5, "(".$ttlloans." Rupiah)", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(20, 5, "Total Payment", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			
				$dibayar=$dibayar + $bunga_tambah + $bungaDibayar;
			
			
			$pdf->Cell(40, 5, "Rp ".number_format((double)$dibayar, 0, ".", ",")."   (-)", 0, 0,'L');
			$ttls=(floatval($dibayar)==0)?"Nol":trim(Terbilang(floatval($dibayar)));
			$pdf->Cell(0, 5, "(".$ttls." Rupiah)", 0, 0,'L');
			$pdf->Ln();
			$available=$total_pinj - $dibayar;
			$pdf->Cell(20, 5, "Available", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(40, 5, "Rp ".number_format($available, 0, ".", ","), 0, 0,'L');
			$availables=(floatval($available)==0)?"Nol":trim(Terbilang(floatval($available)));
			$pdf->Cell(0, 5, "(".$availables." Rupiah)", 0, 0,'L');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			
			$pdf->Cell(135, 1, "", 0, 0,'L');
			$pdf->Cell(40, 1, "                  ".date("d F Y"), 0, 0,'C');
			$pdf->Ln();
			$pdf->Cell(135, 1, "", 0, 0,'L');
			$pdf->Cell(40, 0.2, "......................,........................................", 0, 0,'C');
			$pdf->Cell(3, 3, "", 0, 1,'L');
			$pdf->Cell(135, 1, "", 0, 0,'L');
			$pdf->Cell(40, 3, "Signed,", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(135, 1, "", 0, 0,'L');
			$pdf->Cell(1, 5, "(", 0, 0,'L');
			$pdf->Cell(38, 5, $username, 0, 0,'C');
			$pdf->Cell(1, 5, ")", 0, 0,'R');
			
		}
		
		$pdf->Output();
		$pdf->Close();
	}
?>