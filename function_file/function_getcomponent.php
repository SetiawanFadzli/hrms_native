<?php	
	function Akumulasi_GrossUp($allwTax = 0, $notacum = 0){
		global $r; global $datefr; global $calc_periode; global $from_years; global $bln; 
		global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2; 
		global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
		global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx; 
		global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;  
		global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph; 
		global $month_now; global $calc_periode; global $pph21monthly; global $pkpnormal;
		global $pph21monthly; global $datepicker2; global $datepicker; global $dependent; 
		global $brutonml; global $ptkptunjangan; global $Tpph21monthly; 
		global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr; 
		global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3; 
		global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc; 
		global $brutopph; global $to_years; global $decun; global $bonus; global $cut1; 
		global $year_process; global $monthminus; global $month_process; global $marital;
		global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
		global $display; global $ptdarr; global $loop; global $incpph; global $binc; 
		global $btax; global $FINPROC; global $bpphpaid; global $pphdiff; global $bjabatan2; 
		global $ypph2; global $pph21bonus;
		
		
		
		// $bdeduct=$bjabatan + $dectx + $decun; 	
		
		if($FINPROC == 1 && $notacum == 0){	
		
			// Ambil data-data bulan sebelumnya pada tahun yang berjalan
			list($y, $m, $d)=explode("-", $datepicker2);
			
			$m+=0;
			
			$btax=0; $binc=0; $bdecun=0; $bdectx=0; $pajak=0;
			
			if($m > 1){
				$bloop=3;
				
				for ($n=($m - 1); $n >= 1; $n--){
					$dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
					$dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));	
					
					$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
							  AND `datefr`='$dt1' AND `datetl`='$dt2' AND `processpay`='sly'";
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					
					// Apabila Income bulan lalu 0
					if($bloop != 0 && $binc == 0){
						$binc	=	floatval(decrypt($row['incometxth']));
					}
					
					if($bloop != 0 && $btax == 0){
						$btax	=	floatval(decrypt($row['incometxnth']));
					}
					
					$pajak+=floatval(decrypt($row['pph21paid']));
				}
			}
			
			$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' AND `datefr`='$datepicker' 
					  AND `datetl`='$datepicker2' AND `processpay`='thr'";
			// echo "59 ".$query."<br>";
			$exec=sql_query($query);
			$row=sql_fetch_array($exec);
			
			if($row){
				$binc=floatval(decrypt($row['incometxth']));
				$btax=floatval(decrypt($row['incometxnth']));
				$pajak+=floatval(decrypt($row['pph21paid']));
				// echo "66 pjak ".floatval(decrypt($row['pph21paid']))."<br>";
			}
			
			$inctx+=$btax;
			$inctxth+=$binc;
			// ======================================================================================
		} else {			
			/*if(substr($datepicker2, 5, 2) == 12 && $notacum == 0){
				$btax=0; $binc=0; $bpphpaid=0; $bpph21monthly=0;
				
				list($y, $m, $d)=explode("-", $datepicker2);
				$m+=0;
				
				for ($n=($m - 1); $n >= 1; $n--){
					$dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
					$dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));	
					
					$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
							  AND `datefr`='$dt1' AND `datetl`='$dt2' AND `processpay`='sly'";
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					
					$binc+=floatval(decrypt($row['incometxth']));
					$btax+=floatval(decrypt($row['incometxnth']));
					$bpph21monthly+=floatval(decrypt($row['pph21monthly']));
					$bpphpaid+=floatval(decrypt($row['pph21paid']));
					$decun+=floatval(decrypt($row['deducatx']));
				}
				
				$inctx+=$btax;
				$inctxth+=$binc - $bpph21monthly;
			}
			*/
		}
		
		$incpph		=	$allwTax;
		$status_tax = 	substr($r['taxmethodid'],0,1);
		$s			=	"SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
		$q			=	sql_query($s);
		$d			=	sql_fetch_array($q);
		$taxarea	=	$r['astekcalc'];
		$marital	=	$d['maritalcid'];
		
		if (strlen($marital) == 4){
			$janak	=	strtolower(substr($marital, 3, 1)) + 0;
		}elseif(strlen($marital) > 4){
			$janak	=	strtolower(substr($marital, 4, 1)) + 0;
		}
		
		$jistri			=	strtolower(substr($marital, 2, 1));
		$jistri 		=	($jistri == "s" || $jistri == "t")? 0: 1;
		$dependent		=	(int)$janak;
		$year_hire		=	substr($r['hiredate'], 0, 4);
		$year_process	=	substr($datepicker2, 0, 4);
		$month_hire		=	substr($r['hiredate'], 5, 2) + 0; 
	
		if ($year_hire == $year_process){
			$scalemonth = ($month_process - $month_hire)+1;
		}else{
			$scalemonth = $month_process;
		}
		
		$query			=	"SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$query2			=	"SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
		$mysql			=	sql_query($query, $query2);	
		$r3				=	sql_fetch_array($mysql);
		
		// Maksimal jumlah tanggungan
		$maxa			=	intval($r3['maxnumdep']); 
		
		if($dependent > $maxa){ 
			$tdependent	=	$maxa; 
		}else{ 
			$tdependent	=	$dependent;
		}
		
		// Menghitung PTKP WP Sendiri
		if($marital != ""){
			$ptkpwp		=	$r3['yptkp']; 
		
			// Menghitung Tunjangan anak
			$tanak		=	$r3['ymaxamodep'] * $tdependent;
			 
			// Menghitung Tunjangan istri
			$tistri		=	$r3['ymaxamodep'] * $jistri; 
		}
		
		$ptkptunjangan	=	encrypt($tanak + $tistri);	
		$str_pph		=	strtolower($bjabpph21) == "1,yes"? 5: 0;
		$posalw			=	$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
		
		if(substr($r["hiredate"], 0, 7) == substr($datepicker2, 0, 7)){
			$hiremonth=substr($r["hiredate"], 5, 2) - 1;
			
			if(substr($datepicker2, 8, 2) + 0 >= 16){
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth + 1;
				} else {
					$periode=12 - $hiremonth;
				}
			} else {
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth - 1;
				} else {
					$periode=12 - $hiremonth;
				}
			}
			$calc_pembagi	=	$periode;
		} else {			
			//cek tahun masuk dan bulan masuk
			
			$periode=12;	
			$calc_pembagi=intval(substr($datepicker2, 5, 2));		
			if(substr($r["hiredate"], 8, 2) < 16){
				$calc_pembagi=$calc_pembagi +1;
			}	
		}
		
		//add 5 sept 2016
		//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
		if ($year_hire == $year_process) $D_Hire=13 - intval($month_hire);
		else if ($year_process > $year_hire) $D_Hire=12;

		list($vY, $vM, $vD)=explode("-", $r["hiredate"]);
		
		if($year_process == $vY){
			$calc_periode=(12 - ($vM - 1));
			$calc_pembagi=intval(substr($datepicker2, 5, 2)) - ($vM - 1);		
		} else {
			$calc_periode=12;
			$calc_pembagi=intval(substr($datepicker2, 5, 2));		
		}
		
		$year_resign	=	substr($resigndate, 0, 4);
		$year_process	=	substr($datepicker, 0, 4);
		$month_resign	=	substr($resigndate, 5, 2);

		if ($year_resign == $year_process){
			$D_Resign=12 - intval($month_resign);
		}elseif($year_process != $year_resign){
			$D_Resign=0;
		}

		if($resigndate >= $datepicker && $resigndate <= $datepicker2){
			list($vY, $vM, $vD)=explode("-", $resigndate);

			if(intval(substr($resigndate, 8, 2)) <= 15){
				$xminperiode=0;
			}else{
				$xminperiode=1;
			}
		} else{
			$xminperiode=0;
		}

		$inc=0;

		if(($calc_pembagi - $xminperiode) == 0){
			$x_periode=(30 * $calc_periode) / (30 * 1);
		}else{
			$x_periode=(30 * $calc_periode) / (30 * ($calc_pembagi - $xminperiode));
		}
		
		$periode=$calc_pembagi - $xminperiode;
		
		
		//end 5 sept 16
		
		// Bulan berjalan
		$MP=substr($datepicker2, 5, 2) + 0;
		if($MP == 0) $MP = 1;
		if($FINPROC == 0) $MP = 1;
		if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1; else $periode2=0;
		
		//untuk hitung THR
		$income=$inctxth - $inctx + $allwTax;
		// $income=46180000; 
		
		$bruto=((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;
		//$income_yearly=($income * ($periode - $periode2)) / $MP;	tadinya ini sblm dirubah tgl 5 sept 16
		$income_yearly=($income) * $calc_periode; //PERKALIAN
		$bjabatan=$income * ($posalw / 100);	//$income_yearly * ($posalw / 100);	
		
		// $bjabatan=$income * ($posalw / 100);	
		//$bjabatan=$income * ($posalw / 100);//$salary * ($posalw / 100);	
		
		$bjabatan2=$inctx * ($posalw / 100);
		
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima 
		if ($bjabatan > floatval($r3['yposalwamo'])){
			$bjabatan	=	floatval($r3['yposalwamo']);}
		
			// Penghitungan Gross Up
			// Income saat ini + pph 21 bulanan => Total income month		
			$incmonth		=	$income - $bjabatan - $decun;//$income_yearly - $bjabatan - $decun;
			$brutopph		=	$incmonth;	
		
			//$annual_income=($incmonth * ($periode - $periode2)) / $MP;	;//$income_yearly;
			$annual_income	=	($incmonth) * $calc_periode;
		
			$annual_income2=$income_yearly + $inctx;
			$ptkp=$ptkpwp + $tanak + $tistri;// Menghitung PTKP	
		
			$pkp=$annual_income - $ptkp; //tadinya memakai yang ini sebelum diupdate tgl 4 nov 2016
			//$pkp=($annual_income + $inctx) - $ptkp;//$incmonth - $ptkp; // Menghitung PKP update 4 nov 16
		
			$pkp2=$income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP
		
			if($pkp > 0){
				// /*if($pkp>=500000000){
				// Perhitungan PT EMI
				if($pkp <= $r3["rate1limit"]){
					$ypph=$pkp * ($r3["percrate1"] / 100);
				} else if($pkp <= $r3["rate2limit"]){ 
					$ypph=($pkp * ($r3["percrate2"] / 100)) - 5000000;
				} else if($pkp <= $r3["rate3limit"]){ 
					$ypph=($pkp * ($r3["percrate3"] / 100)) - 30000000;
				} else if($pkp <= $r3["rate4limit"]){ 
					$ypph=($pkp * ($r3["percrate4"] / 100)) - 55000000;
				}
				
				if($pkp2 <= $r3["rate1limit"]){
					$ypph2=$pkp2 * ($r3["percrate1"] / 100);
				} else if($pkp2 <= $r3["rate2limit"]){ 
					$ypph2=($pkp2 * ($r3["percrate2"] / 100)) - 5000000;
				} else if($pkp2 <= $r3["rate3limit"]){ 
					$ypph2=($pkp2 * ($r3["percrate3"] / 100)) - 30000000;
				} else if($pkp2 <= $r3["rate4limit"]){ 
					$ypph2=($pkp2 * ($r3["percrate4"] / 100)) - 55000000;
				}
				
				// ========================================================
			// }else{*/
			
				// Perhitungan asli/normal
				/*$ypph=0;
				$pkp_mirror=$pkp;
				
				for($t=1;$t<=5;$t++){
					if ($pkp_mirror<=0){
						break;
					}else if ($r3['rate'.$t.'limit'] >= $pkp){
						$ypph=($pkp_mirror * ($r3['percrate'.$t] / 100)) + $ypph;
					}else{
						$ypph=($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100)) + $ypph;				
										
					}
					
					$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
					
				}*/
				// ========================================================
			// }	
			//untuk yang NON NPWP maka perkaliannya beda
			
			if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){			
				$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
				$rnpwp=sql_fetch_array($query);
				$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
				$ypph2=round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
			}//endif npwp
			
			if(substr($datepicker2, 5, 2) != 13){//tadinya 12
				//$pph21monthly=($ypph * $MP) / $periode;
				//$pph21monthly2=($ypph2 * $MP) / $periode;
				
				$pph21monthly=($ypph * $MP) / $calc_periode; //PEMBAGIAN
				$pph21monthly2=($ypph2 * $MP) / $calc_periode;
				$pph21monthly=$pph21monthly - $pajak;
				
				//$pph21bonus=$ypph2 - $ypph;
				$pphpaid=$pph21monthly + $pph21bonus;
			} else {
			
				$pph21monthly=$ypph2;
				//$pph21bonus=$ypph2 - $ypph; 
				$pphpaid=$pph21monthly + $pph21bonus;
			}
			
			/*echo "Pajak ".$pphpaid."<br><br>";
			echo "Total Income = " . $income ."<br />";
			echo "B. Jabatan = " . $bjabatan ."<br />";
			echo "Iuran THT = " . $decun ."<br />";
			echo "Net Income = " . $incmonth . "<br />";	
			echo "Annual Income = " . $annual_income . "<br />";	
			echo "PTKP = " . $ptkp . "<br />";		
			echo "PKP = " . $pkp . "<br />";		
			echo "Pph Monthly = " . $ypph . "<br />";	
			echo "Pph Paid = " . $pph21monthly . "<br />";	
			echo "<br /><br />"; */
			// echo "PPH21 =>".$pph21monthly."<br/>";
			if($allwTax != $pph21monthly){	
				Akumulasi_GrossUp($pph21monthly, 1);
			} else {
				
				$h++;
				$desc[$h]="Tunjangan PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="+";
				$display.="c";
				$ptdarr.="u";
				
				$h++;
				$desc[$h]="PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="-";
				$display.="c";
				$ptdarr.="u";
				//sesduah didapatkan pajaknya, maka jika ada bonus tahunan(bersifat sekali dalam setahun)maka diproses
				//ditambhankan 7 nop 2016
				
				if ($inctx<>""){
					$income1=($income * 12)+$inctx; 
					// $income1=($income * 11)+$inctx;
					$pphsetahun	=	$income1-6000000; //pendapatan setahun - biaya jabatan dalam setahun (500000*12)
					$pkpinctx	=	$pphsetahun-$ptkp;
					
					if ($pkpinctx>0){
						if($pkpinctx <= $r3["rate1limit"]){
							$ypph2	=	$pkpinctx * ($r3["percrate1"] / 100);							
						} else if($pkpinctx <= $r3["rate2limit"]){ 
							$ypph2	=	($pkpinctx * ($r3["percrate2"] / 100)) - 5000000;							
						} else if($pkpinctx <= $r3["rate3limit"]){ 
							$ypph2	=	($pkpinctx * ($r3["percrate3"] / 100)) - 30000000;							
						} else if($pkpinctx <= $r3["rate4limit"]){ 
							$ypph2	=	($pkpinctx * ($r3["percrate4"] / 100)) - 55000000;							
						}
					}
					$pph21bonus	=	$ypph2-$ypph;//ini pajaknya jika sudah diakumulasi dengan yang pendapatannya setahun
					
					//sehingga utang pajak dibulan ini adalah
					//pph21monthly+$pphinctx 
					$pphpaid	=	$pph21monthly+$pph21bonus;
					
					$h++;
					$desc[$h]="Tunjangan PPH21 Bonus";
					$amount[$h]=$pph21bonus;
					$descP.="+";
					$display.="c";
					$ptdarr.="u";
					
					$h++;
					$desc[$h]="PPH21Bonus";
					$amount[$h]=$pph21bonus;
					$descP.="-";
					$display.="c";
					$ptdarr.="u";
				}
				
				
				if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12){
					$pphdiff=$bpphpaid;
					$pphpaid=$apph21monthly - $bpphpaid;
				}
			}
		} else {
			$ypph=0;
			$pph21monthly=0;
			
			$h++;
			$desc[$h]="Tunjangan PPH21";
			$amount[$h]=0;
			$descP.="+";
			$display.="c";
			$ptdarr.="u";
			
			$h++;
			$desc[$h]="PPH21";
			$amount[$h]=0;
			$descP.="-";
			$display.="c";
			$ptdarr.="u";
		}
	}
	
function Akumulasi_Leave_GrossUp(){
		global $r; global $datefr; global $calc_periode; global $from_years; global $bln; 
		global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2; 
		global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
		global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx; 
		global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;  
		global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph; 
		global $month_now; global $calc_periode; global $pph21monthly; global $pkpnormal;
		global $pph21monthly; global $datepicker2; global $datepicker; global $dependent; 
		global $brutonml; global $ptkptunjangan; global $Tpph21monthly; 
		global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr; 
		global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3; 
		global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc; 
		global $brutopph; global $to_years; global $decun; global $bonus; global $cut1; 
		global $year_process; global $monthminus; global $month_process; global $marital;
		global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
		global $display; global $ptdarr; global $loop; global $incpph; global $binc; 
		global $btax; global $FINPROC; global $bpphpaid; global $pphdiff; global $bjabatan2; 
		global $ypph2; global $pph21bonus;global $tax_leave;global $indexleaveh;global $tax_leave2;
		global $indexleaveh2;global $getleaveindex;
		
		$inctxth_temp=$inctxth;
		
		if ($tax_leave==1 || $tax_leave2==1){
			$taxawal=$pph21monthly;
			//1. Gaji * 12
			//2. tunj tetap * 12
			//3. JKK,JK * 12
			$allwTax=$ypph;
			$sal1=$amount[1] * 12;
			$fixalw2=$amount[2] * 12;
			$jkkjk=$amount[$getleaveindex] * 12;
			$leavealw=0;
			
			if ($tax_leave==1){
				$leavealw=$amount[$indexleaveh];
			}
			if ($tax_leave2==1){
				$leavealw+=$amount[$indexleaveh2];
			}
			
			$inctxth=$sal1+$fixalw2+$jkkjk+$leavealw;
			
			$incpph=$allwTax;
			
			$status_tax = substr($r['taxmethodid'],0,1);
			
			$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$taxarea=$r['astekcalc'];
			$marital=$d['maritalcid'];
			
			if (strlen($marital) == 4){
				$janak=strtolower(substr($marital, 3, 1)) + 0;
			}elseif(strlen($marital) > 4){
				$janak=strtolower(substr($marital, 4, 1)) + 0;
			}
			
			$jistri=strtolower(substr($marital, 2, 1));
			$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
			$dependent=(int)$janak;
			
			$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		
			$query2="SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
			$mysql=sql_query($query, $query2);	
			$r3=sql_fetch_array($mysql);
			
			// Maksimal jumlah tanggungan
			$maxa=intval($r3['maxnumdep']); 
			
			if($dependent > $maxa) 
				$tdependent=$maxa; 
			else 
				$tdependent=$dependent;			
			
			// Menghitung PTKP WP Sendiri
			if($marital != ""){
				$ptkpwp=$r3['yptkp']; 
			
				// Menghitung Tunjangan anak
				$tanak=$r3['ymaxamodep'] * $tdependent;
				 
				// Menghitung Tunjangan istri
				$tistri=$r3['ymaxamodep'] * $jistri; 
			}
			
			$ptkptunjangan=encrypt($tanak + $tistri);		
			$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
			$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
			
			// Bulan berjalan 
			$MP=substr($datepicker2, 5, 2) + 0;
			if($MP == 0) $MP = 1;
			if($FINPROC == 0) $MP = 1;
			if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1; else $periode2=0;
			
			//untuk hitung THR
			$income=$inctxth + $allwTax;
			
			//$bruto=((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;
			//$income_yearly=($income * ($periode - $periode2)) / $MP;	tadinya ini sblm dirubah tgl 5 sept 16
			$income_yearly=($income);// * $calc_periode;
			
			$bjabatan=$income * ($posalw / 100);	//$income_yearly * ($posalw / 100);	
			 
			$bjabatan2=$inctx * ($posalw / 100);
			
			// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
			$maxJab=floatval($r3['yposalwamo']) * 12;
			
			if ($bjabatan >$maxJab){
				$bjabatan=$maxJab;
			}
			
			// Penghitungan Gross Up
			// Income saat ini + pph 21 bulanan => Total income month		
			$incmonth=$income - $bjabatan - $decun;//$income_yearly - $bjabatan - $decun;
			$brutopph=$incmonth;	
			$annual_income=($incmonth);
			
			$annual_income2=$income_yearly + $inctx;
			$ptkp=$ptkpwp + $tanak + $tistri;// Menghitung PTKP	
			
			$pkp=$annual_income - $ptkp;//$incmonth - $ptkp; // Menghitung PKP
			
			//$pkp2=$annual_income - $ptkp;
			//$pkp2=$income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP
			$pkp2=$income_yearly - $bjabatan - $decun - $ptkp; // Menghitung PKP
			
			
			if($pkp2 > 0){
				// /*if($pkp>=500000000){
					// Perhitungan PT EMI
					/*if($pkp <= $r3["rate1limit"]){
						$ypph=$pkp * ($r3["percrate1"] / 100);
						// echo "rate pajak1 ".$ypph."=".$pkp ."* (".$r3["percrate1"]." / 100)<br><br>";
					} else if($pkp <= $r3["rate2limit"]){ 
						$ypph=($pkp * ($r3["percrate2"] / 100)) - 5000000;
						// echo "rate pajak2 ".$ypph."=".$pkp ."* (".$r3["percrate2"]." / 100)<br><br>";
					} else if($pkp <= $r3["rate3limit"]){ 
						$ypph=($pkp * ($r3["percrate3"] / 100)) - 30000000;
						// echo "rate pajak3 ".$ypph."=".$pkp ."* (".$r3["percrate3"]." / 100)<br><br>";
					} else if($pkp <= $r3["rate4limit"]){ 
						$ypph=($pkp * ($r3["percrate4"] / 100)) - 55000000;
						// echo "rate pajak4 ".$ypph."=".$pkp ."* (".$r3["percrate4"]." / 100)<br><br>";
					}*/
					
					if($pkp2 <= $r3["rate1limit"]){
						$ypph2=$pkp2 * ($r3["percrate1"] / 100);
					} else if($pkp2 <= $r3["rate2limit"]){ 
						$ypph2=($pkp2 * ($r3["percrate2"] / 100)) - 5000000;
					} else if($pkp2 <= $r3["rate3limit"]){ 
						$ypph2=($pkp2 * ($r3["percrate3"] / 100)) - 30000000;
					} else if($pkp2 <= $r3["rate4limit"]){ 
						$ypph2=($pkp2 * ($r3["percrate4"] / 100)) - 55000000;
					}
					// ========================================================
				// }else{*/
				
					// Perhitungan asli/normal
					/*$ypph=0;
					$pkp_mirror=$pkp;
					//echo "pkpmiror ".$pkp."<br><br>";
					for($t=1;$t<=5;$t++){
						if ($pkp_mirror<=0){
							break;
						}else if ($r3['rate'.$t.'limit'] >= $pkp){
							$ypph=($pkp_mirror * ($r3['percrate'.$t] / 100)) + $ypph;
							// echo "ratepajak ".$t."==>".$ypph."=(".$pkp_mirror." * (".$r3['percrate'.$t]." / 100)) + ".$ypph."<br>";
						}else{
							echo "ratepajak ".$t."==>".$ypph."=(".$r3['rate'.$t.'limit'] ."* (".$r3['percrate'.$t] ."/ 100)) + ".$ypph."<br>";
							$ypph=($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100)) + $ypph;				
											
						}
						
						$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
						// echo "hasilrate1 ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate'.$t.'limit']."<br>";	
					}*/
					// ========================================================
				// }
				
				//untuk yang NON NPWP maka perkaliannya beda
				if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
					$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
					$rnpwp=sql_fetch_array($query);
					$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
					$ypph2=round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
					
				}//endif npwp 
				
				if(substr($datepicker2, 5, 2) != 12){
					
					//$pph21monthly=($ypph * $MP) / $periode; //
					//$pph21monthly2=($ypph2 * $MP) / $periode;
					
					$pph21monthly=$ypph2-$ypph;
					
					$pph21bonus=$taxawal;
					// $pph21monthly=1350000;
					$pphpaid=$pph21monthly + $pph21bonus;
					
				} else {
					$pph21monthly=$ypph2;
					$pph21bonus=$taxawal;
					//$pph21bonus=$ypph2 - $ypph;
					$pphpaid=$pph21monthly + $pph21bonus;
				}
				
				$h++;
				$desc[$h]="Tunjangan PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="+";
				$display.="c";
				$ptdarr.="u";
				
				$h++;
				$desc[$h]="PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="-";
				$display.="c";
				$ptdarr.="u";
			} else {
				$ypph=0;
				$pph21monthly=0;
				
				$h++;
				$desc[$h]="Tunjangan PPH21";
				$amount[$h]=0;
				$descP.="+";
				$display.="c";
				$ptdarr.="u";
				
				$h++;
				$desc[$h]="PPH21";
				$amount[$h]=0;
				$descP.="-";
				$display.="c";
				$ptdarr.="u";
			}
		}
		$inctxth=$inctxth_temp;
	}	
	
	function Akumulasi_Pendapatan(){
		global $r; global $datefr; global $calc_periode; global $from_years; global $bln; 
		global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2; 
		global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
		global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx; 
		global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;  
		global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph; 
		global $month_now; global $calc_periode; global $pph21monthly; global $pkpnormal;
		global $pph21monthly; global $datepicker2; global $datepicker; global $dependent; 
		global $brutonml; global $bjabatan; global $ptkptunjangan; global $Tpph21monthly; 
		global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr; 
		global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3; 
		global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc; 
		global $brutopph; global $to_years; global $decun; global $bonus; global $cut1; 
		global $year_process; global $monthminus; global $month_process; global $marital;
		global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
		global $display; global $ptdarr;
		
		$status_tax = substr($r['taxmethodid'],0,1);
		
		$month_now=$to_month + 0;
		$binctxth=0;  $bjabatan=0; $bincth=0; $mpph=0; $bdectx=0; $bbjabatan=0; 	
		$ptkpwp=0; $tsa=0; $jstk=0; $ptkptunjangan=0; $pkp=0; $ypph=0; $bruto=0; 
		$brutonml=0; $jistri=0; $dependent=0; $ptkp=0; $pkpnormal=0; $ynpph=0; 		
		$janak=0; $bTpph21monthly=0; $binctx=0;
		
		// Ambil data-data bulan sebelumnya pada tahun yang berjalan
		list($y, $m, $d)=explode("-", $datepicker2);
		
		$m+=0;
		
		$btax=0; $binc=0; $bdecun=0; $bdectx=0;
		
		if($m > 1){
			$bloop=3;
			
			for ($n=($m - 1); $n >= 1; $n--){
				$dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));	
				
				$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
						  AND `tbpayprocessa`.`datefr`='$dt1' AND `tbpayprocessa`.`datetl`='$dt2' 
						  AND `processpay`='sly'";
						  
				
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				
				// Apabila Income bulan lalu 0
				if($bloop != 0 && $binc == 0){
					$binc=floatval(decrypt($row['incometxth']));
				}
				
				// Apabila pajak bulan lalu ke-n lebih besar dari bulan lalu
				if($bloop != 0 && $btax < floatval(decrypt($row['pph21monthly']))){
					$btax=floatval(decrypt($row['pph21monthly']));
				}		
				
				$bdectx+=floatval(decrypt($row['deducbtx']));
				$bdecun+=floatval(decrypt($row['deducatx']));
				
				for ($j=1; $j <= 50; $j++){	
					$value=floatval(decrypt($row['amount'.$j]));
							
					switch (strtolower($row['desc'.$rr])){
						case "bonus":
							$bonus+=$value;
							
							break;
					}	
				}
				
				$bloop--;
				
				$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
						  AND `tbpayprocessa`.`datefr`='$dt1' AND `tbpayprocessa`.`datetl`='$dt2' 
						  AND `periode_bonus`='".substr($dt2, 0, 7)."-01' AND `processpay`='thr'";
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				
				if($row){
					for($c=1; $c <= 50; $c++){
						if(strtolower($row["desc" . $c]) == "thr"){
							$thr+=floatval(decrypt($row["amount" . $c]));
							break;
						}
					}	
				}
			}
		}
		
		// Akumulasi thr pada bulan ini 
		$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
				  AND `tbpayprocessa`.`datefr`='$dt1' AND `tbpayprocessa`.`datetl`='$dt2' 
				  AND `periode_bonus`='".substr($datepicker2, 0, 7)."-01' AND `processpay`='thr'";
		$exec=sql_query($query);
		$row=sql_fetch_array($exec);
		
		for($c=1; $c <= 50; $c++){
			if(strtolower($row["desc" . $c]) == "thr"){
				$thr+=floatval(decrypt($row["amount" . $c]));
				break;
			}
		}
		// ======================================================================================
		
		$inctxth+=$binc + $bonus + $thr;
		
		
		$pajak=$btax;
		
		$addincome=$bonus + $thr;
		
		$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$taxarea=$r['astekcalc'];
		$marital=$d['maritalcid'];
		
		if (strlen($marital) == 4){
			$janak=strtolower(substr($marital, 3, 1)) + 0;
		}elseif(strlen($marital) > 4){
			$janak=strtolower(substr($marital, 4, 1)) + 0;
		}
		
		$jistri=strtolower(substr($marital, 2, 1));
		$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
		$dependent=(int)$janak;
		
		if ($year_hire == $year_process){
			$scalemonth = $month_process - $month_hire;
		}else{
			$scalemonth = $month_process;
		}
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$query2="SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
		$mysql=sql_query($query, $query2);	
		$r3=sql_fetch_array($mysql);
		
		// Maksimal jumlah tanggungan
		$maxa=intval($r3['maxnumdep']); 
		
		if($dependent > $maxa) 
			$tdependent=$maxa; 
		else 
			$tdependent=$dependent;			
		
		// Menghitung PTKP WP Sendiri
		if($marital != ""){
			$ptkpwp=$r3['yptkp']; 
		
			// Menghitung Tunjangan anak
			$tanak=$r3['ymaxamodep'] * $tdependent;
			 
			// Menghitung Tunjangan istri
			$tistri=$r3['ymaxamodep'] * $jistri; 
		}
		
		$ptkptunjangan=encrypt($tanak + $tistri);		
		$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
		$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
		
		if ($intTX<=1){	
			$bjabatan=round($inctxth * ($posalw / 100));
		}else{	
			// digunakan untuk menghitung method gross up	
			// Menghitung biaya jabatan Edit Toto
			$bjabatan=round(($inctxth + floatval($Tpph21monthly)) * ($posalw / 100)); 	
		}	
		
		//untuk hitung THR
		$binctx=round($inctx * ($r3['posalwperc']/100)); 
	
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
		if ($bjabatan > floatval($r3['yposalwamo']))
			$bjabatan=floatval($r3['yposalwamo']);
		
		//untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
		$year_hire=substr($hiredate,0,4);//2012 
		$year_process=substr($datepicker2, 0, 4);//2012
		$month_hire=substr($hiredate,5,2);//05		
		
		if ($year_hire == $year_process){
			$D_Hire=13 - intval($month_hire);
		}else if ($year_process > $year_hire){
			$D_Hire=12;
		}		
		
		list($vY, $vM, $vD)=explode("-", $r["hiredate"]);
		
		if($year_process == $vY){
			$calc_periode=(12 - ($vM - 1));
			$calc_pembagi=intval(substr($datepicker2,5,2)) - ($vM - 1);
		}else{
			$calc_periode=12;
			$calc_pembagi=intval(substr($datepicker2, 5, 2));
		}	
		
		$year_resign=substr($resigndate,0,4);//2012
		$year_process=substr($datepicker,0,4);//2012
		$month_resign=substr($resigndate,5,2);//05		
		
		if ($year_resign == $year_process){
			$D_Resign=12 - intval($month_resign);
		}else if ($year_process != $year_resign){
			$D_Resign=0;
		}
		
		if($r["resigndate"] >= $datepicker && $r["resigndate"] <= $datepicker2){
			list($vY,$vM, $vD)=explode("-", $r["resigndate"]);
			if(intval(substr($r["resigndate"],8,2)) <= 15){
				$xminperiode=0;
			} else {
				$xminperiode=1;
			}
		} else {
			$xminperiode=0;
		}
		
		// Biaya jabatan + deduction => Total deduct
		$bdeduct=$bjabatan + $dectx + $decun; 	
		
		// Before deduction + before biaya jabatan => Total before deduct
		$bbdeduct=$bdecun + $bdectx + $bbjabatan; 
		// Income tax - before income tax yang
		// $inc=$bonus + $thr;
		$inc=0; 
		
		if(($calc_pembagi - $xminperiode) == 0)
			$x_periode=(30 * $calc_periode)/(30 * 1);
		else
			$x_periode=(30 * $calc_periode)/(30 * ($calc_pembagi - $xminperiode));	
		
		if (substr($r['taxmethodid'],0,1)==1 || substr($r['taxmethodid'],0,1)==3){ 
			// Penghitungan Gross dan Nett	
			// Income saat ini - Total deduct
			$ttl_inc=$inctxth - $bdeduct; 
			
			// Before Income - Total before deduct
			$ttl_binc=$binctxth - $bbdeduct; 
			
			$bruto=((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;			
			$brutonml=(($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode;			
			$brutopph=$ttl_inc + $ttl_binc;			
		}else if (substr($r['taxmethodid'], 0, 1) == 2){ 
			// Penghitungan Gross Up
			// Income saat ini + pph 21 bulanan => Total income month
			$incmonth=$inctxth + floatval($Tpph21monthly);	
			
			// Before income + before pph 21 bulanan => Total before income month
			$bincmonth=$binctxth + floatval($$bTpph21monthly);
			
			// Total income month - Total deduct
			$ttl_inc=$incmonth - $bdeduct;
			
			// Total before income month - Total before deduct
			$ttl_binc=$bincmonth - $bbdeduct;
			
			$bruto=((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;			
			$brutopph=$ttl_inc + $ttl_binc;		
		}
		
		$annual_income=((round($brutopph) - $addincome) * ($x_periode) + $addincome);
		
		
		$ptkp=round($ptkpwp + $tanak + $tistri);// Menghitung PTKP	
		
		$pkp=round($annual_income - $ptkp); // Menghitung PKP
		$pkp=intval($pkp / 1000) * 1000;
		
		
		
		
		$pkp_mirror=$pkp;
		
		$status_tax=$status_tax = ""? 1: $status_tax;
		
		if($status_tax==1){
			//Gross
			for($t=1;$t<=5;$t++){
				if ($pkp_mirror<=0){
					break;
				}else if ($r3['rate'.$t.'limit'] >= $pkp){
					$ypph=round(($pkp_mirror * ($r3['percrate'.$t] / 100))) + $ypph;
					
				}else{
					$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;					
				}
				
				$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
			}
		}elseif($status_tax==3){
			//Nett
			for($t=1;$t<=5;$t++){
				if ($pkp_mirror<=0){
					break;
				}else if ($r3['rate'.$t.'limit'] >= $pkp_mirror){
					$ypph=round(($pkp_mirror * ($r3['percrate'.$t] / 100))) + $ypph;
				}else{					
					$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;
				}
				
				$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
			}
		}elseif($status_tax == 2){
			//Gross Up
			$nilai_awal=0;
			$temp_mid=0;
			$temp_limit = 0;
			$rate_awal=0;
			
			for($t=1; $t <= 4; $t++){
				$limit=$r3['rate'.$t.'limit'];
				$perce=$r3['percrate'.$t];
				$mid=($limit -	$temp_limit) * ($perce / 100);
				$nilai_akhir=$limit - $mid;
				$rate_akhir=$nilai_akhir - $temp_mid;
				
				if($t == 4){					
					if ($pkp_mirror > $nilai_awal){
						$ypph=round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
					}
				}else{
					if ($pkp_mirror >= $nilai_awal && $pkp <= $rate_akhir){
						$ypph=round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
					}
				}
					
				$rate_awal = $rate_akhir;
				$temp_limit = $limit;
				$temp_mid += $mid; 
				$nilai_awal=$limit - $mid;
			}
		}
		
		//untuk yang NON NPWP maka perkaliannya beda
		if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
			$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
			$rnpwp=sql_fetch_array($query);
			$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
		}//endif npwp
		
		$pph21monthly=round($ypph  * ((30 * ($calc_pembagi - $xminperiode)) / ($calc_periode * 30)));
		
		$pphpaid=$pph21monthly - $pajak;
		
		if($pphpaid < 0) $pphpaid=0;
			
		if($status_tax==1){
			$h++;
			$desc[$h]="PPH21";
			$amount[$h]=$pphpaid;
			$descP.="-";
			$display.="c";
			$ptdarr.="u";
		}elseif($status_tax==2){
			$h++;
			$desc[$h]="Tunnjangan PPH21";
			$amount[$h]=$pphpaid;
			$descP.="T";
			$display.="u";
			$ptdarr.="u";
		}elseif($status_tax==3){
			$h++;
			$desc[$h]="PPH21";
			$amount[$h]=$pphpaid;
			$descP.="T";
			$display.="u";
			$ptdarr.="u";
		}
	}
	
	function attendanceAllw(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc;
		global $attnAllw;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {
			
		}
		
		$attnAllw=$amount[$h];
		
		getTxnThnD($amount[$h]);		
	}
	
	function attendanceDeduction(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
		global $attnAllw; global $mealAllw; global $transAllw; global $notwork;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i])) * (-1);
		} else {
			$acumTMA=$attnAllw + $mealAllw + $transAllw; 
			$TMAperDay=round($acumTMA / $countWork);
			$amount[$h]=$TMAperDay * $notwork * (-1);
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function bonus(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc;
		
		ECHO "1100 =MASUK SINI";
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {
			$amount[$h]=0;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	//Badan pemeliharaan Jaminan Sosial => karyawan 14 februari 2014
	function BPJS(){
		global $salary; global $leveltrk; global $desc; global $amount; global $i; global $from_date; 
		global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
		global $from_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth; 
		global $from_years; global $salarys; global $category; global $periode; global $idjamsostek;
		global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
		global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date;global $upah;
	
		if((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)){			
			$desc[$h]=$r2['desc'.$i];		
			$amount[$h]=0;	
			$bpjs="";
			
			if($bpjs_active == "1" && $bpjs_date <= $datepicker2){
				if ($upah > 0){
					$prc=floatval($r2['perc'.$i]);
					$query="select * from `tbpayparama` where `taxarea`='".$r['astekcalc']."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
					$query2="select [jsostekbase], [regminpay2] from [dbo].[tbpayparama] 
							where [taxarea]='".$r['astekcalc']."'";				
					$mysql3=sql_query($query, $query2);
					$r3=sql_fetch_array($mysql3);	
					
					if ($r3){
						$taxarea=$r['astekcalc'];
						$query="select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
						
						$q=sql_query($query);
						$d=sql_fetch_array($q);
						
						$ptkp=$d['yptkp'];
						$mptkp=$d['mptkp'];
						$jpk=$d['jsostekjpk'];				
						
						$rangeSalary1= (($ptkp + ($mptkp * 2)) / 12) * 2;
						// $rangeSalary1= (($ptkp + ($mptkp * 2)) / 12) * 4;
						// $rangeSalary2 = (($ptkp +($mptkp * 2)) / 12) * 1.5;
						$rangeSalary2 = (($ptkp +($mptkp * 2)) / 12) * 1;
						
						
						
						$prc=floatval($r2['perc'.$i]);
						
						if($datepicker < '2015-06-16' && $prc == 1){
							$prc="0.5";
							$desc[$h]="BPJS [0,5%]";
						}
						
						// if(getAllowance() >= $rangeSalary1){
						
						if($upah >= $jpk){	
							// $ramount = ($rangeSalary1 * $prc) /100
							$ramount = ($jpk * $prc) /100;//
						}else{
							$ramount = ($upah * $prc) / 100;
						}
						
						if($rangeSalary2 > $upah){
							$bpjs="Plan 2";							
						} else {
							$bpjs="Plan 1";							
						}
						
						$amount[$h]=$ramount;					
					}		
				}
			}
		}else{
			$desc[$h]=$r2['desc'.$i];
			$amount[$h]=0;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function education_allowance(){
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $h; global $r2; global $i; global $r; global $desc; global $amount;
		global $datepicker; global $datepicker2;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			$num=0; $count=0;
			$query="SELECT * FROM `tbempfamilya` WHERE `status_family`='children' AND `empid`='".$r["empid"]."' 
					ORDER BY `born` ASC";
			$exec=sql_query($query);
			while($ROW=sql_fetch_array($exec)){
				// Batas anak yang terdaftar maksimal 3 dengan syarat usia harus diatas 5 tahun
				// dan batas umur anak hanya mencapai 24 tahun
				if(strtolower($ROW["status_family"]) == "children"){ 				
					$num++;
					
					$age=floor((strtotime($datepicker2) - strtotime($ROW["born"])) / (86400 * 365));
					
					if($num2 <= 3 && $ROW["tgl_input"] <= $datepicker2 && $age < 24 && $age >= 5){
						$count++;
					}
				}
			}
			
			$amount[$h]=$count * 20000;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function house_allowance(){
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $h; global $r2; global $i; global $r; global $desc; global $amount;
		global $datepicker; global $datepicker2;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function family_allowance(){
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $h; global $r2; global $i; global $r; global $desc; global $amount;
		global $datepicker; global $datepicker2;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			$num=0; $num2=0; $count=0;
			$query="SELECT * FROM `tbempfamilya` WHERE (`status_family`='wife' OR `status_family`='husband' OR 
					`status_family`='children') AND `empid`='".$r["empid"]."' ORDER BY `status_family` DESC, `born` ASC";
			$exec=sql_query($query);
			while($ROW=sql_fetch_array($exec)){
				// Batas keluarga yang terdaftar maksimal 4 dengan rincian 3 anak 1 suami/istri
				// Dan batas umur anak hanya mencapai 24 tahun
				if(strtolower($ROW["status_family"]) == "children"){ 				
					$num++;
					
					$age=floor((strtotime($datepicker2) - strtotime($ROW["born"])) / (86400 * 365));
					
					if($num <= 3 && $ROW["tgl_input"] <= $datepicker2 && $age < 24){
						$count++;
					}
				}
				
				if(strtolower($ROW["status_family"]) == "husband" || strtolower($ROW["status_family"]) == "wife"){ 				
					$num2++;
					
					if($num2 <= 1 && $ROW["tgl_input"] <= $datepicker2){
						$count++;	
					}
				}
			}
			
			$amount[$h]=$count * 20000;
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function fee13(){
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		global $datepicker; global $datepicker2; global $upah_pokok;
		
		// echo "masuk";//
		
		
		$query="SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='".$r["paybonusid"]."' AND `datepay` 
				BETWEEN '$datepicker' AND '$datepicker2'";
		$exec=@mysql_query($query);	
		
		while($row=@mysql_fetch_array($exec)){
			
			$HR++;
			$arrCHK=strtolower($row["bonusarr"]);
			
			for($k=1; $k <= 50; $k++){
				$arrDesc[$k]=$row["desc" . $k];
			}
			
			$g=0;
			
			for($t=0;$t<strlen($arrCHK);$t++){
				$g++;
				
				if(substr($arrCHK,$t,1)=="c" ){
					$r2['stmnt'.$g]();
					
					// echo $r2['stmnt'.$g]."<br/>";//
					// echo "1312 => <br/>";
				}
			}
			
			$desc[$h]=$r2['desc'.$i];
		
			// $length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));
			$timeStart=strtotime($r["hiredate"]);
			// $timeEnd=strtotime($datepicker2);
			$timeEnd=strtotime($row["dateProcess"]);
			$length=1 + (date("Y",$timeEnd)-date("Y",$timeStart)) * 12;
			$length+=date("m",$timeEnd)-date("m",$timeStart);
			// echo "length =>".$length;
			
			$now=strtotime($datepicker2);
			$hire=strtotime($r["hiredate"]);
			// echo "Now =>".$datepicker2."<br/>";
			// echo "Hire =>".$r["hiredate"]."<br/>";
			$workSrvc=floor(($now - $hire) / (86400 * 365));
			

			if(floatval($r2["amount" . $i]) > 0){
				// if($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12))
				if($length >= 9 && (substr($datepicker2, 5, 2) + 0 == 12)){
					$amount[$h]=floatval(decrypt($r2["amount" . $i]));
				}else{ 
					$amount[$h]=0;
				}
			} else {
				// if($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12))
				// if($length >= 9 && (substr($datepicker2, 5, 2) == 12))
				if($length >= 9){
					// echo "tes=>".getAllowance()."<br/>";
					$amount[$h]=getAllowance();
				}else{
					$amount[$h]=0;
				}
			}
			
			getTxnThnD($amount[$h]);//
				
		}
	}
	
	function fixallw(){
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		global $datepicker; global $datepicker2; global $tunjangan_tetap; global $upah;
		
		$desc[$h]=$r2['desc'.$i];
		$empstatus=$r["empstsid"];
		
		// echo "1360 =>".$r["hiredate"]."<br/>";
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
			// echo "1365= <br/>";
			
			
		} else {
			$length=floor((strtotime($datepicker) - strtotime($r["hiredate"])) / (365 * 86400)); 
			// echo "length =>".$length."<br/>";
			// if($length > 0){//Untuk karyawan yang masa kerjanya lebih dari satu tahun
				
				// echo "1368 =>".$salary."<br/>";
				$amount[$h]=round($salary * ($r2['perc'.$i] /100));
				
			if(($r['resigndate']<$datepicker2) && ($r['empstsid']<>"2,Permanent")){
				// echo "1366 <br/>";
				$TGLAWAL=strtotime($datepicker) + 86400;
				$TGLAHIR=strtotime($r['resigndate']);
				$normal=0;
				for($n=$TGLAWAL;$n<=$TGLAHIR;$n+=86400){
					$day=strtolower(date("D",$n));
					if($day<>"sat" && $day<>"sun"){
						// echo "2344=>".$day." - TGL ->".date("Y-m-d",$n)."<br/>";
						$normal++;
					}
				}//===
				
				// echo "2344=>---".$normal."<br/>";
				
				
				$amount[$h]=round($amount[$h] * ($normal /22));
				
				// echo "2339=>".$amount[$h]."<br/>";
				// echo "2333 ".$r['resigndate']."<br/>";
				// echo "2333 ".$r['empstsid']."<br/>";
				// echo "2333 ".$datepicker2."<br/>";
			}	
				
			/*}else{
				if(strtolower($empstatus)=="2,permanent"){//Untuk karyawan belum satu tahun sudah diangkat menjadi karyawan tetap
					$amount[$h]=round($salary * ($r2['perc'.$i] /100));
				}else{
					$amount[$h]=0;
				}
			}*/
		}
		 $upah+=$amount[$h];
		
		$tunjangan_tetap=$amount[$h];
		
		// echo "1381 =>".$tunjangan_tetap."<br/>";
		
		getTxnThnD($amount[$h]);
	}
	
	function formslyemployee(){			
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $h; global $r2; global $i; global $r; global $desc; global $amount;
		
		$desc[$h]=$r2['desc'.$i];
		$param=str_replace(" ", "_", strtolower($r2['desc'.$i]));
		$amount[$h]=floatval(decrypt($r[$param]));
		
		getTxnThnD($amount[$h]);
	}
	
	function formula(){
		
	}
	
	function getTxnThnD($summary){
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $desc; global $jminus; global $salary; global $fieldhist; global $r2; 
		global $r; global $i; global $tblhist; global $h; global $ptdarr;
		global $thtIuran;
		
		$parr=substr($r2['parr'], $i, 1);
		$taxarr=substr($r2['taxarr'], $i, 1);
		$tdarr=substr($r2['tdarr'], $i, 1);
		$tharr=substr($r2['tharr'], $i, 1);
		$disparr=substr($r2['disparr'], $i, 1);
		
		if ($taxarr == "c" && $tharr == "c"){
			$inctxth+=$summary;
		} else if ($taxarr == "c" && $tharr != "c"){
			$inctxth+=$summary;
			$inctx+=$summary;			
		}
		
		if ($taxarr == "c" && $tdarr == "c"){ 
			$dectx+=$summary;	
		} else if ($taxarr != "c" && $tdarr == "c"){				
			$decun+=$summary;
		}
					
		if($tdarr == "c"){			
			$ptdarr.="c";
			$thtIuran+=$summary;
		} else {
			$ptdarr.="u";
		}
	}
	
	function jobAllowance(){
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
		global $h; global $r2; global $i; global $r; global $desc; global $amount;
		global $datepicker; global $datepicker2; global $countWork; global $keico_username;
		
		$desc[$h]=$r2['desc'.$i];
		$amount[$h]=0;		
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		}else {	
			$tunjangan_jabatan=$r["tunjangan_jabatan"];
			// echo "1395 =>".$tunjangan_jabatan."<br/>";
			$query="SELECT `fixamount` FROM `tbpayjobalwa` WHERE `jobgroup`='$tunjangan_jabatan' AND `datefr`<='$datepicker' AND
						`datetl`>='$datepicker2'";
			// echo "144=>".$r['jobdateprocess'];
			if($r['jobdateprocess']>=$datepicker && $r['jobdateprocess']<=$datepicker2){//INI PERHITUNGAN PROPORSIONAL
				// echo "masuk sini";
				$S="SELECT * FROM `tbamonthlytsa` WHERE `empid`='".$r['empid']."' AND `datem` BETWEEN '".$r['jobdateprocess']."' AND '".$datepicker2."' AND `username`='".$keico_username."' AND `work_day`='0'";
				// echo $S;
				$Q=sql_query($S);
				$C=sql_num_rows($Q);
				$jumlah_hari=$C;
				// echo $C."<br/>";//
				
				$exec=sql_query($query);
				$ROW=sql_fetch_array($exec);
				$fix=floatval(decrypt($ROW["fixamount"]));
				$amount[$h]=$fix;
				$NILAI=($amount[$h]/$countWork) * $jumlah_hari;
				// echo "1458 =>".$NILAI."<BR/>";
				$amount[$h]=$NILAI;
				// ECHO "1452=>".$NILAI;
			}else{
				$exec=sql_query($query);
				$ROW=sql_fetch_array($exec);
				$fix=floatval(decrypt($ROW["fixamount"]));
				$amount[$h]=$fix;	
			}
			/*$now=strtotime($datepicker2);
			$hire=strtotime("2019-03-12");			
			$workSrvc=floor(($now - $hire) / (86400 * 30));//
			echo "1448 =>".$countWork."<br/>";//
			// echo "1448 =>".$workSrvc."<br/>";			
			echo $query."<br/>";*/			
						
			
		}
		
		// echo "1406 =>".$amount[$h]."<br/>";
		
		getTxnThnD($amount[$h]);
	}
	
	function jht(){	
		global $h; global $leveltrk; global $desc; global $amount; global $i; global $from_date; 
		global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
		global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx; 
		global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
		global $tblhist; global $from_month; global $inctxth; global $category; global $from_years;
		global $maritalcid; global $upah_pokok; global $upah;global $getleaveindex;
		
		$getleaveindex=0;
		
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){			
			$desc[$h]=$r2['desc'.$i];		
			$amount[$h]=0;	
			
			$prc=floatval($r2['perc'.$i]);
			$query="select * from `tbpayparama` where `taxarea`='".$r['astekcalc']."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";			
			$mysql3=sql_query($query);
			$r3=sql_fetch_array($mysql3);	
			if ($r3){
				$base=$r3['jsostekbase'];
				
				if (strtolower($base) == "based salary"){
					$amount[$h]=(($upah_pokok * $prc) / 100);
				}else if(strtolower($base)=="based + allowance"){
					//Getallowance untuk mengambil total jumlah allowance 
					//berdasarkan status Fixed atau Not Fixed
					$amount[$h]=(($upah * $prc) / 100);
				}else if (strtolower($base) == "grade/level"){
					$query="select * from `tbpaygradea` where `gradeid`=
							'".$r['empgrade']."'";
					$query2="select [gradea] from [dbo].[tbpaygradea] where 
							[gradeid]='".$r['empgrade']."'";
					$exec=sql_query($query, $query2);
					$r2=sql_fetch_array($exec);						
					$amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc) / 100);
				}else if(strtolower($base)=="reg min payment umr"){		
					$amount[$h]=((floatval($r3['regminpay2']) * $prc) / 100);
				}
			}	
				
			getTxnThnD($amount[$h]);
		}else{
			$desc[$h]=$r2['desc'.$i]; $amount[$h]=0;
		}		
		$getleaveindex=$h;
	}
	
	function leaveAllw(){ //CUTI TAHUNAN
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		global $datepicker; global $datepicker2; global $upah_pokok;global $tax_leave;global $indexleaveh;
		
		
		$tax_leave=0;
		$indexleaveh=0;
		$desc[$h]=$r2['desc'.$i];
		$amount[$h]=0;
		
		$length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));
		
		$now=strtotime($datepicker2);
		$hire=strtotime($r["hiredate"]);
		$workSrvc=floor(($now - $hire) / (86400 * 365));
		
		list($Y, $M, $D)=explode("-", $r["hiredate"]);
		list($Y2, $M2, $D2)=explode("-",$r['leaveDateallw']);
		
		$periode=substr($datepicker2, 0, 4) . "-" . $M . "-" . $D;
		
		$periodenow=substr($datepicker2, 0, 4) ."-".$M2."-".$D2;
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			
			// if($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker){
			if ($r['leaveDateallw']<>"" && $r['leaveDateallw']<>"0000-00-00" ){
				if((strtotime($periodenow) <= strtotime($datepicker2)) && (strtotime($periodenow) >= strtotime($datepicker))){ //Check Leave Date allw (input in master data form)
					$amount[$h]=floatval(decrypt($r2["amount" . $i]));
				}else{
					$amount[$h]=0;
				}
			}	
		} else {
			
			// echo "1494 masuk <br/>";
			// if($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker){ 
			//PERHITUNGAN CUTI TIDAK FIX---------------------------------------------------------------------------------------------------------------------
			// echo "1575 =>".getAllowance()."<br/>";
			if ($r['leaveDateallw']<>"" && $r['leaveDateallw']<>"0000-00-00"){
				
				if((strtotime($periodenow) <= strtotime($datepicker2)) && (strtotime($periodenow) >= strtotime($datepicker))){
					if($workSrvc >= 1){
						// if($workSrvc > 2) $workSrvc=1;
						if($workSrvc >= 2) $workSrvc=1;
						$amount[$h]=getAllowance() * $workSrvc;
					}else{
						$DT=date("Y-m-d", mktime(0, 0, 0, $M2 - 3, $D, $Y));
						$workSrvc=floor(($now - $hire) / (86400 * 30));
						
						if($DT <= $r["hiredate"]){
							$amount[$h]=round(getAllowance()) / $workSrvc;
						}else{
							$amount[$h]=0;
						}
					}
				}else{
					$amount[$h]=0;
				}
			}
			//-----------------------------------------------------------------------------------------------------------------------------------------------
		}
		
		if ($amount[$h]<>'0'){
			$tax_leave=1;
			$indexleaveh=$h;
		}
		
		
		
		
		
		
		// echo "1611 =>".decrypt("pKCamZOfmw==")."<br/>";
		
		// echo "1625 =>".$datepicker."<br/>";
		
		// echo $amount[$h]."<br/>";
		// exit;
		
		getTxnThnD($amount[$h]);
	}
	
	function leaveAllw2(){
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		global $datepicker; global $datepicker2; global $upah_pokok;global $tax_leave2;global $indexleaveh2;
		
		$tax_leave2=0;
		$indexleaveh2=0;
		$desc[$h]=$r2['desc'.$i];
		$TJB=0;
		$FTJB=0;
		// $length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));
		$length=floor((strtotime($datepicker2) - strtotime($r["big_leave_allw"])) / (365 * 86400));
		
		list($Y, $M, $D)=explode("-", $r["hiredate"]);
		$periode=substr($datepicker2, 0, 4) . "-" . $M . "-" . $D;

		// echo "1638 =>".getAllowance()."<br/>";
		// echo "1635 =>".floatval(decrypt($r2["amount" . $i]))."<br/>";
		
		
			if(floatval(decrypt($r2["amount" . $i])) > 0){
				if($length >= 1 && ($periode <= $datepicker2 && $periode >= $datepicker)){
					$amount[$h]=floatval(decrypt($r2["amount" . $i])) * 3; //Setiap tunjangan cuti besar di kali 3 
				}else{
					$amount[$h]=0;
				}
			} else {
				
				// if(($length % 6 == 0) && ($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker)){
					// echo "1646=>".$amount[$h]."=".getAllowance() ."*". $r["big_leave_calc"]."<br/>";
				// echo "if((".$length ."% 3 == 0) && (".$length .">= 1 && ".$periode ."<=". $datepicker2 ."&&". $periode .">=". $datepicker.")){ <br/>";
				
				//INI UNTUK KEJADIAN CUTI BESAR DIPROSES BUKAN DITANGGAL ULTAH HIREDATE, YANG 3 TAHUN DAN INI AKAN DIPROSES BERDASARKAN TANGGAL UPDATE BIG LEAVE ALLOWANCE
				// ECHO "if(".$r['updated']."<=".$datepicker ."&&". $r['updated'].">=".$datepicker2."){ <BR/>";
				if($r['updated']>=$datepicker && $r['updated']<=$datepicker2){
					$S_PROC="select * from `tbpayprocessa` WHERE '".$periode."' between `datefr` AND `datetl` AND `empid`='".$r['empid']."' AND `processpay`='sly'";
					$Q_PROC=sql_query($S_PROC);
					$D_PROC=sql_fetch_array($Q_PROC);
					for($B=1;$B<=50;$B++){
						if(strtolower($D_PROC['desc'.$B])=="tunjangan cuti besar"){
							$TJB=decrypt($D_PROC['amount'.$B]);
							$FTJB=1;
							break;
						}
					}
				}
				// ECHO $S_PROC."<BR/>";
				// ECHO $TJB."<BR/>";
				// ECHO $FTJB."<BR/>";
				
				/*if($TJB==0){
					$S_PROC2="select * from `tbpayprocessa` WHERE '".$r['updated']."' between `datefr` AND `datetl` AND `empid`='".$r['empid']."' AND `processpay`='sly'";
					$Q_PROC2=sql_query($S_PROC2);
					$D_PROC2=sql_fetch_array($Q_PROC2);
					// ECHO $S_PROC2."<BR/>";
			// exit;
					for($B=1;$B<=50;$B++){
						if(strtolower($D_PROC2['desc'.$B])=="tunjangan cuti besar"){
							$TJB=decrypt($D_PROC2['amount'.$B]);
								ECHO $TJB."<BR/>";
							if($TJB<>0){
								// ECHO "RR";
								list($YU,$MU,$DU)=explode("-",$r['updated']);
								list($YL,$ML,$DL)=explode("-",$D_PROC2['datetl']);
								ECHO $MU."--".$ML."<BR/>";
								if($MU==$ML){
									$TJB=0;
								}
							}
							break;
						}
					}
				}*/
				
					// ECHO $TJB."<BR/>";
				//===========================================================================	
				
				
				
				
						
				if(($length % 3 == 0) && ($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker) || ($TJB==0 && $FTJB==1)){
					$amount[$h]=getAllowance() * $r["big_leave_calc"];//Setiap tunjangan cuti besar di kali inputan master salary
					
					if($r['empid']=="14004" && $datepicker=="2020-01-25"){//terpaksa di hardcode tunjangan menggunakan gaji lama sedangkan di salary employee gaji nya sudah berubah 
						$amount[$h]=6492780 * 3;// $amount[$h]="5550000";
					}
					
				}else{ 
					$amount[$h]=0;
				}
			
		}
		
		if ($amount[$h]<>'0'){
			$tax_leave2=1;
			$indexleaveh2=$h;
		}
		
		if($r['empid']=="13008" && $datepicker=="2019-11-25"){//terpaksa di hardcode tunjangan menggunakan gaji lama sedangkan di salary employee gaji nya sudah berubah 
			$amount[$h]=6000000 * 3;// $amount[$h]="5550000";
		}
		
		// echo "1667=>".$amount[$h]."<br/>";

		getTxnThnD($amount[$h]);
	}
	
	function loan(){
		global $desc; global $amount; global $r; global $r2; global $r3; global $h; global $descP; 
		global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $from_date;
		global $from_month; global $from_years; global $to_date; global $to_month; global $to_years;
		global $keico_username; global $now; global $salary; global $datepicker; global $datepicker2; 
		global $tblhist; global $fieldhist; global $display;
		
		$descloan="";
		
		$query="select `loantype`, `payamnt`, `letternum` from `tbpayloantrka` 
				where `empid`='".$r['empid']."' and `processed`='c' and `dtofpay` between 
				'$datepicker' and '$datepicker2' order by `loantype`, `dtofpay` asc";		
		
		$query2="select [loantype], [payamnt], [letternum] from [dbo].[tbpayloantrka] 
				where [empid]='".$r['empid']."' and [processed]='c' and [dtofpay] between 
				'$datepicker' and '$datepicker2' order by [loantype], [dtofpay] asc";			
		
		$mysql3=sql_query($query, $query2);
		
		while ($r3=sql_fetch_array($mysql3)){
			if ($descloan!=$r3['loantype']){
				$h++;
		
				$desc[$h]	=	$r3['loantype'];				
				$amount[$h]	=	floatval(decrypt($r3['payamnt']));
				$descloan	=	$r3['loantype'];
				$letternum	=	$r3['letternum'];
				$descP.="-";
				$display.="c";
			}
		}
	}
	
	function meal(){
		global $h; global $r; global $r2; global $leveltrk; global $amount; global $i; global $incth; 
		global $from_date; global $from_month; global $from_years; global $to_date; global $to_month; 
		global $leave_desc; global $datepicker;global $datepicker2; global $salary; global $mealAllw;
		global $to_years; global $inctxth; global $dectx; global $decun; global $infw; global $inctx;
		global $start1_daily; global $from_month; global $from_years;global $statement; global $desc; 
		global $Arrleave; global $leave_max; global $Arr_MealHour; global $process; global $bsdamount;
		global $monthlytsa_leave; global $monthlytsa_shiftid; global $monthlytsa_date; global $agama;
		global $monthlytsa_in; global $monthlytsa_out; global $Ramadhan_nonmuslim; global $fixamount; 
		global $Arr_MealDrive; global $leave_reduce; global $Ramadhan_akhir; global $monthlytsa_workday; 
		global $Ramadhan_awal; global $ArrleaveData; global $leave_present; global $monthlytsa_overtime; 		
		
		$username=getMyCookies("keico_username");
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {	
			$payid=$r['paygrpid'];
			$meal=$r['mealid'];
			
			if($r['resign_aktif']=='c'){
				$mktime=mktime(0, 0, 0, 12, 31, substr($datepicker, 0, 4) + 1);
				$resigndate=date("Y-m-d", $mktime);
			}else {
				$resigndate=$r['resigndate'];
			}
			
			if(!empty($meal)){
				if(strtolower($r['bolattendance'])=='2,no') {
					$statement[$h]=$r2['stmnt'.$i];
					$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, 
							`ottrans` from `tbpaymeala` where `mealgrp`='".$meal."' 
							and `datefr` <='$datepicker' and `datetl` >='$datepicker2'";
					$mysql3=sql_query($query);
					$r3=sql_fetch_array($mysql3);
					
					if ($r3){	
						$sql="SELECT `masuk`, `tot_overtime`,`empid` FROM `rep_sum_daily` 
							  where empid='$r[empid]'";
						$qry=sql_query($sql);
						$datar=sql_fetch_array($qry);
						
						if($r3["fixmonth"] == "c"):
							$fixamount=floatval(decrypt($r3["fixamount"]));
							$bsdamount=0;
						elseif($r3["based"] == "c"):
							$fixamount=0;
							
							$jmasuk=$datar["masuk"];
							$bsdamount=floatval(decrypt($r3['basedamount'])) * $jmasuk;
						endif;
						
						if($r3["ottrans"] == "c"):
							$otamount=0;
						endif;
						
						// tot_overtime di function_processa belom dapet
						// hitung uang makan karena overtime belom dibuat						
						$amount[$h]=$bsdamount + $otamount + $fixamount;
						
						$summary=$amount[$h];
					}				
				}
			}
		}	
		
		$mealAllw=$amount[$h];
		
		getTxnThnD($mealAllw);
	}
	
	function mealDeduction(){		
		global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
		global $mealAllw; global $work;
		
		$desc[$h]=$r2['desc'.$i];	
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {	
			$meal=$r['lunchid'];
			$query="SELECT * FROM `tbpaymealdeducta` WHERE `mealgrp`='$meal'";
			$sql=sql_query($query);
			$row=sql_fetch_array($sql);
			
			if($row){
				$value=floatval(decrypt($row["amount"]));
				$type=strtolower($row["type"]);
				
				if($value > 0){
					$deduct=round($value / 22);
					$amount[$h]=$deduct * $work;
					if($type == "half") $amount[$h]=$amount[$h] / 2;
				} else {
					$amount[$h]=0;
				}
			}
		}		
		
		getTxnThnD($amount[$h]);
	}
	
	function other(){		
		global $h; global $r; global $r2; global $leveltrk; global $desc; global $amount; global $i;
		global $from_date; global $from_month; global $from_years; global $to_date; global $to_month;
		global $to_years; global $datepicker; global $datepicker2; global $inctx; global $periode;
		global $inctxth; global $dectx; global $decun; global $keico_username; global $start1_daily;
		global $salary; global $valother; global $flagh; global $desc; global $leveltrk; global $b;
		global $rot; global $descP; global $tblhist; global $fieldhist; global $incth; global $now; 
		global $category; global $bolperiode; global $start1_daily;global $upah_pokok;
		global $tunjangan_tetap; global $thtIuran;
		
		// echo "1814 =>".$datepicker."<br/>";
		// echo "1815 =>".$datepicker2."<br/>";
				
		$desc[$h]=$r2['desc'.$i];
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
			
		 	getTxnThnD($amount[$h]);
		} else {
			$amount[$h]=0;
			
			//baca juga ke tabel other transaksi
			$bolperiode=0;
			$intother=0;
			$query="select * from `tbpayothertranska` where `empid`='".$r['empid']."' 
					and `dateprocess` between '$datepicker' and '$datepicker2' order by 
					`dateprocess` asc";
			// echo "1831 =>".$query."<br/>";
			
			$mysql3=sql_query($query);
			
			while ($r3=sql_fetch_array($mysql3)){
				for ($inp=1; $inp <= 50; $inp++){
					if (strtolower($r3['desc' . $inp]) == strtolower($desc[$h])){	
						$amount[$h]+=floatval(decrypt($r3['amount'.$inp]));	
						// echo "1839 =>".$r3['desc' . $inp]."--".floatval(decrypt($r3['amount'.$inp]))."<br/>";
						
					}
				}//end for
			} 
			
			getTxnThnD($amount[$h]);
		}	
	}//end function
	
	function overtime(){
		global $datepicker; global $datepicker2; global $r; global $amountot; global $i;
		global $leveltrk; global $arrSite; global $from_date; global $hourin; global $h;  
		global $from_years;	global $to_years; global $r2; global $m; global $processtax;
		global $rentangwkt; global $fieldhist; global $start1_daily; global $from_month; 
		global $countWork; global $arrOTL; global $gttlot; global $desc; global $amount;
		global $to_date; global $EmpTax; global $n; global $category; global $counthour; 
		global $tblhist; global $salary; global $slyemp; global $process; global $arrPro;
		global $to_month; global $username; global $fixamount; global $bsdamount;
		global $periode; global $hourout; global $upah_pokok;
		global $tunjangan_tetap;
		
		
		
		$amountot=0;
		$counthour=0;
		$gttlot=0;
		$processtax=0;
		$flagh=$h;
		$amount[$h]=0;
		
		$desc[$h]=$r2['desc'.$i];
		
		if (strtolower($r['ovrautoid'])!="1,no"){	
			$query="select `datem`, `projectid`, `overtime`, `timein`, `timeout`, `work_day` from 
					`tbamonthlytsa` where `empid`='$r[empid]' and `datem` between '$datepicker' 
					and '$datepicker2' and `username`='$username'";
			$stmn=sql_query($query);			
			
			while($exr=sql_fetch_array($stmn)){
				$processtax=1;
				$dt=$exr['datem'];
				$prj=$exr['projectid'];
				$ot=$exr['overtime'];
				$tin=$exr['timein'];
				$tout=$exr['timeout'];
				$wh=intval($exr['work_day']);
				$empid=$r['empid'];				
				
				$ot_ex=explode(":",$ot);
				$Hour = $ot_ex[0];
				$Minute =round(($ot_ex[1] / 60)*100,2);
				$ot=$Hour .".". $Minute;
				
				if ($ot>0){
					if (strtolower($r['ovrautoid'])=="2,spl"){
						$fnd="";
						$fnd=intval(@array_search($empid, $arrOTL[$dt]));
						if ($fnd>0) $cekOTL=1; else $cekOTL=0;
					}else if(strtolower($r['ovrautoid'])=="3,auto"){
						
						$cekOTL=1;
					}else{
						$cekOTL=0;
					}
					
					if($cekOTL==1){
						$site=0;
						
						OTView($prj, $ot, $dt, $wh, $empid, $site);
						$amount[$h]=round(floatval($gttlot) + $amount[$h]);
					}
				}				
			}	
						
			if ($periode==2){
				$processtax=1;	
				$mktime=mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years);		
				$datefr=date("Y-m-d", $mktime);
				//cek data overtime yang sebelumnya
				$str="SELECT * FROM `tbpayprocessa` where `empid`='".$r["empid"]."' 
					 and `datefr`='$datefr'";	
				$mys=sql_query($str);
				$ff=sql_fetch_array($mys);
				for ($intl = 1;$intl <= 35; $intl++){
					if (strtolower($desc[$h]) == strtolower($ff['desc'.$intl])){						
						$summary=pembulatan(round(decrypt($ff['amount'.$intl]) + $amount[$h]));						
					}
				}
			}
		}// end if 	
				
		$summary=($summary==""? $amount[$h]: $summary);
		
		// echo $summary;
		
		getTxnThnD($summary);
	}
	
	function OTCalculation($prj, $OT, $DT, $ID, $MAXOT, $SITE){
		global $r; global $row; global $gttlot; global $countWork; global $datepicker2; 
		global $slyemp; global $tblhist; global $fieldhist; global $salarys; global $r3;
		global $TMA; global $rentangwkt; global $datepicker; global $upah_pokok;
		global $tunjangan_tetap;
		
		$counthour=0;		
		$rentangwkt=0;	
		$Group_Makan = $r['lunchid'];	

		if ($OT!="" || $OT!="0"){
			if (strtolower($r['ovrautoid'])=="2,spl"){
				$query="SELECT * FROM `tbaovertimea` WHERE `startdate`='" . $DT . "' AND `empid`='" . $ID . "'";
				$mysql5=sql_query($query);
				$r5=sql_fetch_array($mysql5);//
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
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), 
									  substr($DT, 0, 4));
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
						
						$times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), 
									  substr($DT, 0, 4));
					}
					
					$rentangwkt=($times) / 3600;
					$rentangwkt=($OT+0>$rentangwkt)?$rentangwkt:$OT;								
				}
			}else if (strtolower($r['ovrautoid'])=="3,auto"){
				$rentangwkt=$OT;
			}
		}
		
		if ($rentangwkt > $MAXOT) $rentangwkt=$MAXOT;
		$counthour=0; $x1=array(); $x2=array(); $x3=array(); $x4=array();
	
		for($g=1; $g <= 5; $g++){		
			if ($rentangwkt < 0){
				break;
			}elseif($row['h' . $g] < $rentangwkt){			
				if($row['h' . $g]==(-1)){
					$counthour+=floatval($row['x'.$g]) * $rentangwkt;

					if ($g == 1) $x1[$g]=$counthour;
					elseif($g == 2) $x2[$g]=$counthour;
					elseif($g == 3) $x3[$g]=$counthour;
					elseif($g == 4) $x4[$g]=$counthour;				
					break;
				} else{
					$counthour+=($row['x' . $g] * $row['h' . $g]);								
				}		
			} elseif($row['h' . $g] >= $rentangwkt){
				$counthour+=($row['x' . $g] * $rentangwkt);			
			}//
			
						
			if ($g==1) $x1[$g]=$counthour;
			elseif($g==2) $x2[$g]=$counthour;
			elseif($g==3) $x3[$g]=$counthour;
			elseif($g==4) $x4[$g]=$counthour;
			$rentangwkt=$rentangwkt - $row['h' . $g];		
		}

		$counthour=round($counthour, 2);
		
		
		
		$query="select * from `tbpayparama` where `taxarea`='".$r['astekcalc']."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$mystm2=sql_query($query);
		$rstm2=sql_fetch_array($mystm2);
		if($rstm2){
			$otrmonthly=explode("/",$rstm2['otrmonthly']);
			$otrdaily=explode("/",$rstm2['otrdaily']);
			$vot = $rstm2['VOT'];

			if (strtolower($rstm2['jsostekbase'])=="grade/level"){
				$query="select * from `tbpaygradea` where `gradea`='".$r['empgrade']."'";
				$exec=sql_query($query);
				$r2=sql_fetch_array($exec);
				
				if(strtolower($r["empcatid"]) == "1,monthly"){
					$gttlot=round((($counthour * floatval($otrmonthly[0])) / 
							floatval($otrmonthly[1])) * floatval(decrypt($r2['gradea'])));
					
				}else if(strtolower($r["empcatid"]) == "2,daily"){
					$gttlot=round($counthour * ((floatval(decrypt($r2['gradea'])) / 
							floatval($otrdaily[0])) / floatval($otrdaily[1])));
				}
			}else{	
				if(strtolower($r["empcatid"]) == "1,monthly"){
					$fee=$tunjangan_tetap + $upah_pokok;
					$fee2=$tunjangan_tetap + $upah_pokok;

					$sly = round(($fee / floatval($otrmonthly[1])) * $counthour);
					
		
					$sly2 =round(($fee2 / floatval($otrmonthly[1])) * $counthour * 0.75);
						
					if($sly > $sly2){
						$gttlot=$sly;
					}else{
						$gttlot = $sly2;
					}
				}else if(strtolower($r["empcatid"]) == "2,daily"){
					if($vot==0){
						$gttlot=round($counthour * ($slyemp / floatval($otrdaily[1])));
					}else{
						$fee=getAllowance();
						$sly = round(($fee / floatval($otrdaily[1])) * $counthour);
						
						$gttlot=$sly;
					}
				}
			}
		} else {
			$gttlot=0;
		}
	}
	
	function OTView($prj, $OT, $DT, $KET, $ID, $SITE){
		global $r; global $row; global $gttlot; global $countWork; global $rentangwkt; 
		global $slyemp; global $fixamount; global $bsdamount;
		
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
			OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
		}else{	
			if($keth==1){
				$KET="holiday";
				$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				
				if($row){
					OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
				}else{
					$KET="everyday";
					$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					
					if($row){
						OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
					}
				}
			}else if($keth!=1){
				$KET="everyday";
				$query="select * from `tbpayovertma` where `otday`='$KET' and `payotid`='$r[otid]'";
				$exec=sql_query($query, $query2);
				$row=sql_fetch_array($exec);
				
				if($row){
					OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE);
				}
			}
		}
	}
	
	function Pembulatan1000($angka,$rounding){
		$kelipatan = $rounding;
	   	if ($angka!=0){
		   $sisa = $angka % $kelipatan;
	   	}else{
		   $sisa=0;
	   	}
	   
	   	$hasilBulat = $angka - $sisa;
	  	floor($hasilBulat);
	  
	 	return $hasilBulat;
	} 
	
	function pension(){	
		global $h; global $leveltrk; global $desc; global $amount; global $i; global $from_date; 
		global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
		global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx; 
		global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
		global $tblhist; global $from_month; global $inctxth; global $category; global $from_years;
		global $maritalcid; global $upah_pokok;
		
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){			
			$desc[$h]=$r2['desc'.$i];		
			$amount[$h]=0;	
			
			$prc=floatval($r2['perc'.$i]);
			$query="select * from `tbpayparama` where `taxarea`='".$r['astekcalc']."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";			
			$mysql3=sql_query($query);
			$r3=sql_fetch_array($mysql3);	
			
			if ($r3){
				$base=$r3['jsostekbase'];
				if (strtolower($base) == "based salary"){
					$upah_pokok=$upah_pokok > $r3["pension"]? $r3["pension"]: $upah_pokok;
					$amount[$h]=(($upah_pokok * $prc) / 100);
				}else if(strtolower($base)=="based + allowance"){
					//Getallowance untuk mengambil total jumlah allowance 
					//berdasarkan status Fixed atau Not Fixed
					$based=getAllowance();
					$based=$based > $r3["pension"]? $r3["pension"]: $based;
					$amount[$h]=(($based * $prc) / 100);
					// echo "Desc =>".$desc[$h]." Val =>".$amount[$h]." == ". $based ."*". $prc.") / 100) <br/>";
				}else if (strtolower($base) == "grade/level"){
					$query="select * from `tbpaygradea` where `gradeid`=
							'".$r['empgrade']."'";
					$query2="select [gradea] from [dbo].[tbpaygradea] where 
							[gradeid]='".$r['empgrade']."'";
					$exec=sql_query($query, $query2);
					$r2=sql_fetch_array($exec);			
					$based=floatval(decrypt($r2['gradea']));
					$based=$based > $r3["pension"]? $r3["pension"]: $based;			
					$amount[$h]=(($based * $prc) / 100);
				}else if(strtolower($base)=="reg min payment umr"){		
					$based=floatval($r3['regminpay2']);
					$based=$based > $r3["pension"]? $r3["pension"]: $based;
					$amount[$h]=(($based * $prc) / 100);
				}
			}	
				
			getTxnThnD($amount[$h]);
		}else{
			$desc[$h]=$r2['desc'.$i]; $amount[$h]=0;
		}		
	}
	
	function reimburse(){
		global $r; global $datepicker; global $datepicker2; global $h; global $desc; 
		global $amount; global $descP; global $display; global $ptdarr;
		
		$WHERE="";
		$WHERE2=" ";
		$WHERE2.="";
		
		$statement="";
		$query="SELECT `stmnt`, `ttl_amount`, `empid`,`date_treat`,`approved`, `processed` 
				FROM `tbpayreimbursea` where `empid` = '".$r["empid"]."' and 
				`date_treat` between '$datepicker' AND '$datepicker2' AND `approved` 
				= 'c' order by `stmnt` ASC";
		$exec=sql_query($query);
		
		while($row=sql_fetch_array($exec)){
			if(!empty($row['stmnt'])){
				if(strtolower($statement) != strtolower($row['stmnt'])){
					$h++;
					
					$desc[$h]="Reimburse ".ucfirst($row['stmnt']);
					$amount[$h]+=$row['ttl_amount'];
					$descP.="-";
					$display.="c";
					$ptdarr.="u";
					$statement=$row['stmnt'];
				} else {
					$amount[$h]+=$row['ttl_amount'];
				}
					
				if(strtolower($row["processed"])=='u'){
					$query="UPDATE `tbpayreimbursea` set `processed` = 'c', 
							`date_pay` = '$datepicker2'".$WHERE;
					sql_query($query);
				}
			}
		}	
	}
	
	function salary(){
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		global $upah_pokok; global $datepicker; global $datepicker2; global $countWork; global $work;
		global $upah;
		
		$desc[$h]=$r2['desc'.$i];
		$upah='';
		
		// echo "2313=>".$salary."<br/>";
		
		// echo "2213 =>".$countWork."<br/>";
		// echo "2242 =>".$work."<br/>";
		// echo "2317=>".$r['empstsid'];
		// $work=10;
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			if($r2['perc'.$i]==0){
				
				// echo "2322 <br/>";
				if(($r['resigndate']<$datepicker2) && ($r['empstsid']<>"2,Permanent")){
		
				}else{
					$amount[$h]=round($salary * (100 /100));
					// echo "2258 =>";
				}
				$upah+=$amount[$h];
			}else{
				// echo "2331 <br/>";
				if(($r['resigndate']<$datepicker2) && ($r['empstsid']<>"2,Permanent")){
					
					$TGLAWAL=strtotime($datepicker) + 86400;
					$TGLAHIR=strtotime($r['resigndate']);
					$normal=0;
					for($n=$TGLAWAL;$n<=$TGLAHIR;$n+=86400){
						$day=strtolower(date("D",$n));
						if($day<>"sat" && $day<>"sun"){
							// echo "2344=>".$day." - TGL ->".date("Y-m-d",$n)."<br/>";
							$normal++;
						}
					}//===
					
					// echo "2344=>---".$normal."<br/>";
					
					
					$amount[$h]=round($salary * ($normal /22));
					
					/*echo "2339=>".$amount[$h]."<br/>";
					echo "2333 ".$r['resigndate']."<br/>";
					echo "2333 ".$r['empstsid']."<br/>";
					echo "2333 ".$datepicker2."<br/>";*/
				}else{
					$amount[$h]=round($salary * ($r2['perc'.$i] /100));
					// echo "2339=>".$amount[$h]."=round(".$salary."* (".$r2['perc'.$i]." /100)) <br/>";
					
				}
				$upah+=$amount[$h];
			}
		}
		
		// echo "2271 =>".$upah."<br/>";
		
		// Karyawan Baru mendapatkan upah harian
		// echo "hiredate =>".$r['hiredate']."<br/>";
		// echo "dtp2 =>".$datepicker2."<br/>";
		// echo "dtp =>".$datepicker."<br/>";
		// echo "2186 =>".$work."<br/>";
		// echo "masuk sini".$amount[$h];
		if($datepicker2 >= $r["hiredate"] && $datepicker <= $r["hiredate"]){
			if($r['positionid']<>"DIR,Direktur"){
				if($work>=$countWork){
					$work=$countWork;
				}
				// echo "masuk sini";
				// $countWork=22;
				// echo "2247 ->".$countWork."<br/>";
				$feeDay=$amount[$h] / $countWork;
				$work++;
				
				// $work=9;
				// echo "2289 =>".$work."<br/>";
				$amount[$h]=$feeDay * $work;
				// echo $amount[$h]."=".$feeDay ."*". $work."<br/>";
			}
		}
		
		// echo "2180 ->".$r['resigndate']."<br/>";
		// echo "2181 =>".$datepicker2."<br/>";
		
		
		
		// echo "masuk sini";
		$upah_pokok=$amount[$h];
		
		// echo "2232 =>".$amount[$h]."<br/>";
		getTxnThnD($amount[$h]);
	}
	
	function serviceAllw(){
		global $h; global $r; global $r2; global $leveltrk; global $desc; global $i; global $inctxth; 
		global $from_date; global $from_month; global $from_years; global $to_date; global $to_month;
		global $countWork; global $inctx; global $kerja_datefr; global $kerja_datetl; global $salary; 
		global $arrMasakerjaData; global $decun; global $statement; global $amount; global $to_years; 
		global $kerja_amount; global $datepicker; global $datepicker2; global $incth; global $dectx; 
		global $arrMasakerja; global $hiredate; global $ALLOWANCE;
		
		$Group_Masa=$r['masakerja_allw'];
		$Group_pay=$r['paygrpid'];
		
		$desc[$h]=$r2['desc'.$i];
		$statement[$h]=$r2['stmnt'.$i];
		$amount[$h]=0;
		$tunjangan_masakerja=0;
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			if(!empty($hiredate)){
				// Cek Apakah Sudah bekerja >= 1 tahun
				$selisih=abs(strtotime($datepicker2) - strtotime($hiredate));
				$year=floor($selisih / (365 * 86400));
				
				$summary=0;
				$arr=$ALLOWANCE["service"][$r["masakerja_allw"]];
				if(is_array($arr["datefr"])){
					foreach($arr["datefr"] as $key => $value){
						if($arr["datefr"][$key] <= $datepicker2 && $arr["datetl"][$key] >= $datepicker2){
							$summary=$arr["amount"][$key];
						}
					}
				}
				
				$amount[$h]=$year * $summary;
			}
		}
		
		getTxnThnD($amount[$h]);
	}		
	
	function shiftAllw(){
		global $h; global $r ;global $r2; global $leveltrk; global $desc; global $amount; global $i;
		global $from_date; global $from_month; global $from_years; global $to_date; global $to_month;
		global $to_years; global $datepicker; global $datepicker2; global $inctx; global $incth;
		global $inctxth; global $Jadwal_day; global $hiredate; global $salary; global $countWork; 
		global $hiredate; global $username; global $statement;global $decun; global $Jadwal_num; 
		global $Jadwal_fixamount; global $Jadwal_month; global $dectx; global $Jadwal_shift;
		global $monthlytsa_leave; global $monthlytsa_date; global $monthlytsa_shiftid; 
		global $monthlytsa_out; global $monthlytsa_overtime; global $monthlytsa_workday;
		global $Arrleave; global $ArrleaveData; global $leave_desc; global $leave_max;
		global $leave_present; global $monthlytsa_in; global $leave_reduce; 
		
		$Group_Shift=$r['shift_allw'];
		$Group_pay=$r['paygrpid'];
			
		if($r['resign_aktif']=='c'){
			$resigndate=date("Y-m-d",mktime(0, 0, 0, 12, 31, substr($datepicker,0,4) + 1));
		}else {
			$resigndate=$r['resigndate'];
		}
		
		$desc[$h]=$r2['desc'.$i];
		$statement[$h]=$r2['stmnt'.$i];
		if(!empty($Group_Shift)){
			
			$tunjangan_jadwal=0;
			ArrJadwal($Group_Shift,$datepicker2);
			if($Jadwal_num > 0){				
				$where="where `datem` between '$datepicker' and '$datepicker2' and `empid`='".$r['empid']."' 
						 AND `username`='$username'";
				$where2="where [datem] between '$datepicker' and '$datepicker2' and [empid]='".$r['empid']."' 
						 AND [username]='$username'";
				monthlytsa($where, $where2);
				
				$nominal=0;
				for($j=1;$j<=count($monthlytsa_date);$j++){
					$dump=0;
					if($monthlytsa_workday[$j]==0){
						$find=array_search($monthlytsa_shiftid[$j],$Jadwal_shift);
						
						if($find){							
							if($monthlytsa_date[$j] >= $r['hiredate'] && $monthlytsa_date[$j] <= $resigndate){								
								if($monthlytsa_in[$j] !="" &&  $monthlytsa_out[$j] !=""){									
									$dump=decrypt($Jadwal_fixamount[$find]);									
								}
							}
						}
					}
					
					$tunjangan_jadwal+=$dump;
				}
								
				$amount[$h]=$tunjangan_jadwal;
			
			}else {
				$amount[$h]=0;
			}
				
		}else {
			$amount[$h]=0;
		}
		$summary=$amount[$h];
		
		getTxnThnD($summary);
	}
	
	function spmi(){
		global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
		
		$desc[$h]=$r2['desc'.$i];
		
		if(floatval($r2["amount" . $i]) > 0){
			$amount[$h]=floatval(decrypt($r2["amount" . $i]));
		} else {
			
		}
		
		getTxnThnD($amount[$h]);
	}
	
	function thr(){
		global $inctxth; global $dectx; global $decun; global $salary; global $process;
		global $h; global $desc; global $separate_slip; global $incth; global $tblhist; 
		global $from_date; global $from_month; global $from_years; global $datepicker2; 
		global $start1_daily; global $datepicker; global $fieldhist; global $leveltrk;  
		global $r2; global $i; global $to_month; global $flagthr; global $amount;
		global $ranges; global $inctx; global $r; global $r3; global $to_date; 
		global $to_years;
		
		// echo "2440 <br/>";
		
		$desc[$h]=$r2['desc'.$i];		
		$amount[$h]=0;	
			
		$HR=0;
		$temp="";
		$arrDT=array();
		$arrNUM=array();
		$arrCHK=array();
		$arrDesc=array();
		$arrCk=array();
		$query="SELECT * FROM `tbpaythra` WHERE `thrgrp`='".$r["paythrid"]."' AND `datepay` 
				BETWEEN '$datepicker' AND '$datepicker2' ORDER BY `thrgrp` ASC";
				
		// echo $query;
		$exec=@mysql_query($query);	
		
		while($row=@mysql_fetch_array($exec)){
			if($temp != strtolower($row["thrgrp"])){
				if(strtolower($row["thrgrp"]) == "idul fitri" || strtolower($row["thrgrp"]) == "natal"){
					$HR++;
					
					$arrNUM[$HR]=strtolower($row["thrgrp"]);
					$arrDT[strtolower($row["thrgrp"])]=$row["datepay"];
					$arrCHK[$HR]=strtolower($row["thrarr"]);
					
					for($k=1; $k <= 50; $k++){
						$arrDesc[$k]=$row["desc" . $k];
					}
					
					$g=0;
					
					for($t=0;$t<strlen($arrCHK[$HR]);$t++){
						$g++;
						
						if(substr($arrCHK[$HR],$t,1)=="c" ){
							$r2['stmnt'.$g]();
						}
					}
				}
				$temp = strtolower($row["thrgrp"]);
			}
		}
		
		// echo "HR =>".$HR."<br/>";
		
		if($HR > 0){
			for($k=1; $k <= $HR; $k++){
				$descr=strtolower($arrNUM[$k]);
				$DTPay=$arrDT[$descr];
				
				list($Y, $M, $D)=explode("-", $DTPay);
				$dtraya=date("Y-m-d", mktime(0, 0, 0, $M, $D + 14, $Y)); //tgl hari raya
				$dtlimit=date("Y-m-d", mktime(0, 0, 0, $M, $D - 16, $Y)); //tgl batasan dibayar jika emp resign
				$dtpay=$DTPay; //tgl bayar thr
					
				$year=substr($dtraya, 0, 4);
				$query="SELECT `holidaydate` FROM `tbtholidaya` WHERE `descr` LIKE '%$desc%' and 
						LEFT(`holidaydate`, 4)='".($year - 1)."'";
				$ex=sql_query($query);
				$rex=sql_fetch_array($ex); 
				$dthol=$rex["holidaydate"];
				// echo "2574==>".$r["resigndate"];
				if($r["resigndate"] == "0000-00-00" || $r["resigndate"] == null)
					$resign="9999-99-99";
				else 
					$resign=$r["resigndate"];
				
				if($resign >= $dtlimit){
					$query="select * from `tbpaymultithra` where `thrgrp`='".$r['paythrid']."' and 
							`datepay`='".$DTPay."'";
					// echo $query;
					$exec=sql_query($query);
					$r3=sql_fetch_array($exec);
					
					if ($r3){		
						if ($r3['fixthr']=="c"){
							$thr=decrypt($r3['fixamount']);
						}else{
							
							list($Y, $M, $D)=explode("-", $r["hiredate"]);
							list($Y2, $M2, $D2)=explode("-", $r["hiredate"]);
							// ECHO "2377 =>".$DTPay."<BR/>";
							$now=strtotime($DTPay);
							
							$hire=strtotime($r["hiredate"]);
							// echo "Now =>".$datepicker2."<br/>";
							// echo "Hire =>".$r["hiredate"]."<br/>";
							$workSrvc=floor(($now - $hire) / (86400 * 365));
							// echo "2383 ->".$workSrvc."<br/>";
							if($workSrvc >= 1){
								// Income * masa kerja yang maksimal 2 tahun
								if($workSrvc >= 2) $workSrvc=1;
								$thr=getAllowance() * $workSrvc;
							} else {
								// echo "2519 <br/>";
								// echo "2389 =>".$M2."<BR/>";
								// $now="2019-12-25";
								// echo "2537 =>".$now."<br/>";
								$DT=date("Y-m-d", mktime(0, 0, 0, $M2, $D, $Y));
								$workSrvc=floor(($now - $hire) / (86400 * 30));
								
								// ECHO "2392 =>".$workSrvc."<BR/>";
								$month_thr = ($workSrvc/12);
								// echo "Work servi=>".$month_thr."<br/>";
								// echo "Get =>".getAllowance()."<br/>";
								// Apabila sudah bekerja lebih sama dengan dari 3 bulan maka proporsional
								// ECHO "2397 =>".$month_thr."<br/>";
								// echo "2395 ->".$DT."<br/>";
								// if($DT <= $r["hiredate"]){
								// echo "2530 =>".$month_thr."<br/>";
								// echo "2531 =>".getAllowance()."<br/>";
								
								if($workSrvc >= 1){
									$thr=(getAllowance()) * $month_thr;
								}else{
									$thr=0;
								}
								// echo "THR =>".$thr."<br/>";
							}
						} //$r3["fixthr"]
					} //$r3
				} //$r["resigndate"]
			} //for k
		} //HR
		
		// echo "THR =>".$thr."<br/>";
		
		
		
		$amount[$h]=$thr;
		
		getTxnThnD($thr);//
		
		if($amount[$h] <= 0){
			$h--;
			$desc[$h]="";	
		}
	}
	
	function tugu_mandiri(){
		global $h; global $leveltrk; global $desc; global $amount; global $i; global $from_date; 
		global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
		global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx; 
		global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
		global $tblhist; global $from_month; global $inctxth; global $category; global $from_years;
		global $maritalcid; global $upah_pokok; global $thtIuran;
		
		if((strtolower($category)=="1,monthly") || (strtolower($category)=="2,daily" && $periode==2)){			
			$desc[$h]=$r2['desc'.$i];		
			$amount[$h]=0;	
			//jika tidak punya nomor jamsostek maka jangan dihitung
			//if ($idjamsostek<>""){
				$prc=floatval($r2['perc'.$i]);
				$amount[$h]=((getAllowance() * $prc) / 100);
					
				getTxnThnD($amount[$h]);
			//}
		}else{
			$desc[$h]=$r2['desc'.$i]; $amount[$h]=0;
		}
	}
	
	function transDeduction(){
		global $r; global $r2; global $h; global $i; global $amount; global $desc;
		global $transAllw; global $notwork; global $countWork; global $work;
		
		$desc[$h]=$r2['desc'.$i];	
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {	
			$trans=$r['transid'];
			$query="SELECT * FROM `tbpaytransdeducta` WHERE `transgrp`='$trans'";
			$sql=sql_query($query);
			$r3=sql_fetch_array($sql);
			
			if($r3){
				list($a, $b)=explode(",", $r["positionid"]);
				$value=floatval(decrypt($r3["amount"]));
				$type=strtolower($r3["type"]);
				$percentage=floatval($r3["percentage"]) / 100;
				
				if($value > 0){
					$query="SELECT `grade` FROM `tbtpositiona` WHERE `positionid`='$a' AND `descr`='$b'";
					$sql=sql_query($query);
					$row=sql_fetch_array($sql);
					if(intval($row["grade"]) > 6 /*For Position Manager or Higher */)
						$deduct=round(($value * $percentage) - ($value / 22) * $notwork);
					else
						$deduct=round(($value - $transAllw) * $percentage);
						
					$amount[$h]=$deduct * $work;
					if($type == "half") $amount[$h]=$amount[$h] / 2;
				} else {
					$amount[$h]=0;
				}
			}
		}		
		
		getTxnThnD($amount[$h]);
	}
		
	function transport(){
		global $leveltrk; global $desc; global $amount; global $month_drive; global $hiredate; 
		global $i; global $from_date; global $from_month; global $from_years; global $to_date;
		global $ArrleaveData; global $datepicker; global $datepicker2; global $monthlytsa_out; 
		global $inctx; global $incth; global $inctxth; global $dectx; global $monthlytsa_date;
		global $statement; global $YES_Transport; global $monthlytsa_leave; global $leave_max; 
		global $leave_present; global $salary; global $leave_desc; global $monthlytsa_workday;
		global $leave_reduce; global $to_month; global $to_years; global $monthlytsa_overtime; 
		global $monthlytsa_shiftid; global $monthlytsa_in; global $transAllw; global $decun; 
		global $Arrleave; global $h; global $r; global $r2;
				
		$username=getMyCookies("keico_username");
		$desc[$h]=$r2['desc'.$i];	
		
		if(floatval(decrypt($r2["amount" . $i])) > 0){
			$amount[$h]=floatval(decrypt($r2['amount' . $i]));
		} else {		
			$Group_pay=$r['paygrpid'];
			$grp=$r['transportid'];
			$YES_Transport=0;
			
			if($r['resign_aktif'] == 'c'){
				list($Y, $M, $D)=explode("-", $datepicker);
				$mktime=mktime(0, 0, 0, 12, 31, $Y + 1);
				$resigndate=date("Y-m-d", $mktime);
			} else {
				$resigndate=$r['resigndate'];
			}
			
			if(!empty($Group_Transport)){			
				if(strtolower($r['bolattendance'])=='2,no') {			 
					$statement[$h]=$r2['stmnt'.$i];
					$query="select `based`, `basedamount`, `fixmonth`, `fixamount`, `otamountday`, 
							`ottrans` from `tbpaytransdeducta` where `transgrp`='$grp' and 
							`datefr` <='$datepicker' and `datetl` >='$datepicker2'";
					$mysql3=sql_query($query);
					$r3=sql_fetch_array($mysql3);					
					
					if ($r3){	
						$sql="SELECT `masuk`, `tot_overtime` FROM `rep_sum_daily` 
							 where empid='$r[empid]'";						
						$qry=sql_query($sql);
						$datar=sql_fetch_array($qry);
						if($r3["fixmonth"] == "c"):
							$fixamount=floatval(decrypt($r3["fixamount"]));
							$bsdamount=0;
						elseif($r3["based"] == "c"):
							$fixamount=0;
							
							$jmasuk=$datar["masuk"];
							$bsdamount=floatval(decrypt($r3['basedamount'])) * $jmasuk;
						endif;
						
						if($r3["ottrans"] == "c"):
							$otamount=0;
						endif;
						
						// tot_overtime di function_processa belom dapet
						// hitung uang makan karena overtime belom dibuat						
						$amount[$h]=$bsdamount + $otamount + $fixamount;
						   
						$summary=$amount[$h];
					}		
				}else {
					 $desc[$h]=$r2['desc'.$i];
					 $statement[$h]=$r2['stmnt'.$i];
					 $amount[$h]=0;
					 $summary=$amount[$h];
				}			
			} else {
				 $desc[$h]=$r2['desc'.$i];
				 $statement[$h]=$r2['stmnt'.$i];
				 $amount[$h]=0;
				 $summary=$amount[$h];
			}	
		}
		
		$transAllw=$amount[$h];
		// echo "2786 ".$transAllw."<br/>";
		getTxnThnD($transAllw);
	}
	
	function getAllowance($str=0){
		$upah_pokok=$GLOBALS["upah_pokok"]; 
		// echo "2719 =>".$upah_pokok."<br/>";
		// echo "2716 =>".decrypt("pJyeoJifmw==")."<br/>";
		$tunjangan_tetap=$GLOBALS["tunjangan_tetap"];
		
		$tot_sum=$upah_pokok + $tunjangan_tetap;
		
		// echo "2714 =>".$upah_pokok."<br/>";
		// echo "2715 =>".$tunjangan_tetap."<br/>";
		// echo "2645 => masuk sini";
		return $tot_sum;
	}//
	
	function HitungTaxGross_UP_OfYear($nilai){
		global $r;
	
		$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$taxarea=$r['astekcalc'];
		$marital=$d['maritalcid'];
	
		if (strlen($marital) == 4){
			$janak=strtolower(substr($marital, 3, 1)) + 0;
		}elseif(strlen($marital) > 4){
			$janak=strtolower(substr($marital, 4, 1)) + 0;
		}
	
		$jistri=strtolower(substr($marital, 2, 1));
		$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
		$dependent=(int)$janak;
	
		if ($year_hire == $year_process){
			$scalemonth = $month_process - $month_hire;
		}else{
			$scalemonth = $month_process;
		}
	
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$query2="SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
		$mysql=sql_query($query, $query2);	
		$r3=sql_fetch_array($mysql);
	
		// Maksimal jumlah tanggungan 
		$maxa=intval($r3['maxnumdep']); 
	
		if($dependent > $maxa) 
			$tdependent=$maxa; 
		else 
			$tdependent=$dependent;			
	
		// Menghitung PTKP WP Sendiri
		if($marital != ""){
			$ptkpwp=$r3['yptkp']; 
		
			// Menghitung Tunjangan anak
			$tanak=$r3['ymaxamodep'] * $tdependent;
			 
			// Menghitung Tunjangan istri
			$tistri=$r3['ymaxamodep'] * $jistri; 
		}
	
		$ptkptunjangan=encrypt($tanak + $tistri);		
		$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
		$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
	
		if(substr($r["hiredate"], 0, 7) == substr($datepicker2, 0, 7)){
			$hiremonth=substr($r["hiredate"], 5, 2) - 1;
			if(substr($datepicker2, 8, 2) + 0 >= 16){
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth + 1;
				} else {
					$periode=12 - $hiremonth;
				}
			} else {
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth - 1;
				} else {
					$periode=12 - $hiremonth;
				}
			}
		} else {
			$periode=12;	
		}
	
		// Bulan berjalan
		$MP=substr($datepicker2, 5, 2) + 0;
		if($MP == 0) $MP = 1;
		if($FINPROC == 0) $MP = 1;
		if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1; else $periode2=0;
		
		//untuk hitung THR
		$income=$inctxth - $inctx + $allwTax;
		// $income=46180000;
		$income_yearly=($income * ($periode - $periode2)) / $MP;	
		
	 $bjabatan=$income * ($posalw / 100);	//$income_yearly * ($posalw / 100);	
		
	// $bjabatan=$income * ($posalw / 100);	
	//$bjabatan=$income * ($posalw / 100);//$salary * ($posalw / 100);	
	
	$bjabatan2=$inctx * ($posalw / 100);
	
	// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
	if ($bjabatan > floatval($r3['yposalwamo'])){
		$bjabatan=floatval($r3['yposalwamo']);}
	
	// Penghitungan Gross Up
	// Income saat ini + pph 21 bulanan => Total income month		
	$incmonth=$income - $bjabatan - $decun;//$income_yearly - $bjabatan - $decun;
	
	$brutopph=$incmonth;	
	
	$annual_income=($incmonth * ($periode - $periode2)) / $MP;	;//$income_yearly;
	
	$annual_income2=$income_yearly + $inctx;
	$ptkp=$ptkpwp + $tanak + $tistri;// Menghitung PTKP	
	
	$pkp=$annual_income - $ptkp;//$incmonth - $ptkp; // Menghitung PKP
	
	$pkp2=$income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP
	
	if($pkp > 0){
		// /*if($pkp>=500000000){
			// Perhitungan PT EMI
			if($pkp <= $r3["rate1limit"]){
				$ypph=$pkp * ($r3["percrate1"] / 100);
			} else if($pkp <= $r3["rate2limit"]){ 
				$ypph=($pkp * ($r3["percrate2"] / 100)) - 5000000;
			} else if($pkp <= $r3["rate3limit"]){ 
				$ypph=($pkp * ($r3["percrate3"] / 100)) - 30000000;
			} else if($pkp <= $r3["rate4limit"]){ 
				$ypph=($pkp * ($r3["percrate4"] / 100)) - 55000000;
			}
			
			if($pkp2 <= $r3["rate1limit"]){
				$ypph2=$pkp2 * ($r3["percrate1"] / 100);
			} else if($pkp2 <= $r3["rate2limit"]){ 
				$ypph2=($pkp2 * ($r3["percrate2"] / 100)) - 5000000;
			} else if($pkp2 <= $r3["rate3limit"]){ 
				$ypph2=($pkp2 * ($r3["percrate3"] / 100)) - 30000000;
			} else if($pkp2 <= $r3["rate4limit"]){ 
				$ypph2=($pkp2 * ($r3["percrate4"] / 100)) - 55000000;
			}
			// ========================================================
		// }else{*/
		
			// Perhitungan asli/normal
			/*$ypph=0;
			$pkp_mirror=$pkp;
			
			for($t=1;$t<=5;$t++){
				if ($pkp_mirror<=0){
					break;
				}else if ($r3['rate'.$t.'limit'] >= $pkp){
					$ypph=($pkp_mirror * ($r3['percrate'.$t] / 100)) + $ypph;
					
				}else{
					
					$ypph=($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100)) + $ypph;				
									
				}
				
				$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
				
			}*/
			// ========================================================
		// }	
		
		//untuk yang NON NPWP maka perkaliannya beda
		if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
			$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
			$rnpwp=sql_fetch_array($query);
			$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
			$ypph2=round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
		}//endif npwp
		
		if(substr($datepicker2, 5, 2) != 12){
			$pph21monthly=($ypph * $MP) / $periode;
			$pph21monthly2=($ypph2 * $MP) / $periode;
		
			$pph21monthly=$pph21monthly - $pajak;
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid=$pph21monthly + $pph21bonus;
		} else {
			$pph21monthly=$ypph2;
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid=$pph21monthly + $pph21bonus;
		}
		/*
		echo "Pajak ".$pphpaid."<br><br>";
		echo "Total Income = " . $income ."<br />";
		echo "B. Jabatan = " . $bjabatan ."<br />";
		echo "Iuran THT = " . $decun ."<br />";
		echo "Net Income = " . $incmonth . "<br />";	
		echo "Annual Income = " . $annual_income . "<br />";	
		echo "PTKP = " . $ptkp . "<br />";		
		echo "PKP = " . $pkp . "<br />";		
		echo "Pph Monthly = " . $ypph . "<br />";	
		echo "Pph Paid = " . $pph21monthly . "<br />";	
		echo "<br /><br />";*/
		
		if($allwTax != $pph21monthly){	
			Akumulasi_GrossUp($pph21monthly, 1);
		} else {
			$h++;
			$desc[$h]="Tunjangan PPH21";
			$amount[$h]=$pph21monthly;
			$descP.="+";
			$display.="c";
			$ptdarr.="u";
			
			$h++;
			$desc[$h]="PPH21";
			$amount[$h]=$pph21monthly;
			$descP.="-";
			$display.="c";
			$ptdarr.="u";
			
			if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12){
				$pphdiff=$bpphpaid;
				$pphpaid=$apph21monthly - $bpphpaid;
			}
		}
	} else {
		$ypph=0;
		$pph21monthly=0;
		
		$h++;
		$desc[$h]="Tunjangan PPH21";
		$amount[$h]=0;
		$descP.="+";
		$display.="c";
		$ptdarr.="u";
		
		$h++;
		$desc[$h]="PPH21";
		$amount[$h]=0;
		$descP.="-";
		$display.="c";
		$ptdarr.="u";
	}//dikali 12 
}