<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
//	echo "Apabila total pembayaran terakhir kurang dari nilai default maka data default berisi pembayaran terakhir. Jika ketika proses pembayaran melebihi nilai peminjaman maka data gagal untuk diproses dan tampilkan message proses yang gagal ketika diproses yaitu dengan sebab kegagalan dgn format [letternumber description] (contoh msg. 20140205110925 don't access process to this user)";

	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	

	$valuemenu="tbpayloantrka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan Transaction";	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	function HakAccess($id){  
		global $access; 
		global $keico_username;
	
		$query="select * from `tbsecusernamea` where `username`='".$keico_username."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$secure=$r["grpcompaccessa"];
		if(strtolower($secure) == "admin"){
			$access=1;
		}else{
			$query="select * from `tbempinfa` where `empid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$mycomp=@explode(",", $r['companyid']);
			$mydiv=@explode(",", $r['divisionid']);
			$mytitle=@explode(",", $r['titleid']);
			$mydept=@explode(",", $r['deptid']);
			$positions=@explode(",", $r['positionid']);
			$position=$positions[1];
			
			$ArrComp=Cek_Access_Comp($keico_username);
			$ArrDiv=Cek_Access_Div($keico_username);
			$ArrDept=Cek_Access_Dept($keico_username);
			$ArrTitle=Cek_Access_Title($keico_username);
			
			$fndcompany=intval(array_search($mycomp[1],$ArrComp));
			if(!$fndcompany){
				$access=0;
			}else {
				$fndDiv=array_search($mydiv[1],$ArrDiv);
				if(!$fndDiv){
					$access=0;
				}else {
					$fndDept=array_search($mydept[1],$ArrDept);
					if(!$fndDept){
						$access=0;
					}else {
						$fndTitle=array_search($mytitle[1],$ArrTitle);
						if(!$fndTitle){
							$access=0;
						}else {
							$access=1;
						}
					}
				}
				
			}
		}		
	}
	
	$from_month=(!empty($_POST["from_month"]))?$_POST["from_month"]:date("m");
	$from_years=(!empty($_POST["from_years"]))?$_POST["from_years"]:date("Y");
	$dtend=$from_years."-".$from_month."-$cut2";
	
	if($_POST["view"]){
		$process=array();
		$datepay=array();
		$idemp=array();
		$payment=array();
		$letternum=array();
		$typeloan=array();
		$installment=array();
		$descr=array();
		$noactive=array();
		$readonly=array();
		$principle=array();
		$bunga=array();
		$interest_type=array();
		$HadPaid=array();
					
		$no=0;
		
		$innerjoinA=" inner join `tbempinfa` on `tbpayloanorda`.`empid`= `tbempinfa`.`empid` where 
					`tbpayloanorda`.`empid`=`tbempinfa`.`empid` and `tbpayloanorda`.`approved` = 'c'";
		if (!empty($companyid)){
			$comp=" and `tbempinfa`.`companyid`='$companyid'";
		}
		$sql= "select * from `tbpayloanorda`".$innerjoinA.$comp;
		$exe=sql_query($sql);
		while($rexe=sql_fetch_array($exe)){
			$dt2=$rexe['dtstartpay'];
			$id=$rexe['empid'];
			$loan=$rexe['loantype'];
			$letter=$rexe['letternum'];
			$Itype=$rexe['interest_type'];
			$innerjoin= " inner join `tbempinfa` on `tbpayloanorda`.`empid`= `tbempinfa`.`empid` where 
						`tbpayloanorda`.`empid`=`tbempinfa`.`empid` ";
			$query="select * from `tbpayloanorda`".$innerjoin." ".$comp." and `tbpayloanorda`.`empid`='$id' 
					and `tbpayloanorda`.`loantype`='$loan' and `tbpayloanorda`.`letternum`='$letter' and 
					`tbpayloanorda`.`interest_type`='$Itype' and  `tbpayloanorda`.`dtstartpay` between '$dt2' 
					and '$dtend' order by `tbpayloanorda`.`empid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){	
				$during=intval($r['installment']); 
				$datefr=$r['dtstartpay'];
				$tanggal=substr($datefr,8,2);
				$empid=$r['empid']; 
				$letternum=$r['letternum'];
				$loantype=$r['loantype'];
				$Int_Type=$r['interest_type'];
				$dibayar=decrypt($r['loanpaid']);
				$bulan_bayar=$r['installment_paid'];
				$y=substr($r['dtstartpay'], 0, 4);
				$m=substr($r['dtstartpay'], 5, 2);
				$d=substr($r['dtstartpay'], 8, 2);
				$datetl=date("Y-m-d", mktime(0, 0, 0, $m + $during-1, $cut1, $y));

				$dt=date("Y-m-d", mktime(0, 0, 0, $from_month, $d, $from_years));
				HakAccess($empid);
				
				if($access==1){		
				//echo $dt.">=".$datefr."==".$dt."<=".$datetl."<br>";		
					if($dt >= $datefr && $dt <= $datetl){
						$cekvalid=1;
					}else{					
						$cekvalid=1;						
						$query2="select * from `tbpayloantrka` where `empid` = '$empid' and `letternum` = 
								'$letternum' and `loantype` = '$loantype' and `processed`='c' order by 
								`dtofpay` desc";		
						$mysql2=sql_query($query2);
						while($r2=sql_fetch_array($mysql2)){
							if(($during < intval($r2['payseq']) + 1) && ($r2['dtofpay'] < $dt)){
								$cekvalid=0;	
								break;
							}
						}
					}
				}else{
					$access=0;	
				}
						
				if($cekvalid == 1){
					$no++;

					$query2="select * from `tbpayloantrka` where `empid` = '$empid' and `letternum` = 
							'$letternum' and `loantype` = '$loantype' and `processed` = 'c' and `dtofpay` 
							>= '$dt'";
					$mysql2=sql_query($query2);
					$r2=sql_fetch_array($mysql2);
					if($r2){
						$noactive[$no]=1;
					}else if(/*substr($dt, 0, 7) < date("Y-m") or */decrypt($r['loanpaid'])==decrypt($r['totalloan'])){
						$noactive[$no]=1;
					}else{
						$noactive[$no]=0;
					}			
					$query2="select * from `tbpayloantrka` where `letternum` = '$letternum' and `processed` 
							= 'c' and `loantype` = '$loantype' and `dtofpay` = '$dt'";
					$mysql2=sql_query($query2);
					$r2=sql_fetch_array($mysql2);
					if($r2){
						$installment[$no]=intval($r2['payseq']);
						$Pokok_lama=decrypt($rs2['principle']);
						if($noactive[$no]==1){
							$bunga[$no]=decrypt($r2['bunga']);
							$principle[$n]=decrypt($r2['principle']);
							$payment[$no]=decrypt($r2['payamnt']);							
							$HadPaid[$no]=$dibayar;
						}else {
							if(floatval(decrypt($r['totalloan'])) == 0 || $during == 0){
								$payment[$no]=0;
							}else{
								if(strtolower($Int_Type)=='flat'){
									$beda=0;
									$paid=$dibayar;
									if($installment[$no]==$during){
										$cicil=round(floatval(decrypt($r['totalloan'])) - $paid);
										if(!empty($Pokok_lama)){
											$beda=$Pokok_lama - $cicil;
										}
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
										$beda=0;
									}
									$bunga_cicilan=round((floatval(decrypt($r['totalloan'])) * (intval($r['interest']) / 100)) / 12) + $beda;
									$payment[$no]=$cicil + $bunga_cicilan;
								}else if(strtolower($Int_Type)=='anuitas'){
									$paid=$dibayar;
									if($paid <=0){
										$total_sisa=floatval(decrypt($r['totalloan']));
									}else {
										
										$total_sisa=round(floatval(decrypt($r['totalloan']))  - $paid);
									}
									$bagi=round((intval($r['interest']) / 100) / 12, 7); 
									$hasil_pangkat=round(pow((1 + $bagi), $during),7);
									$hasil_bagi=round($bagi / (1 - (1 / $hasil_pangkat)),7);
									$tahun=round($during/12,2);
									$bunga_cicilan=round(($total_sisa * (intval($r['interest']) / 100) * $tahun) / $during);
									
									if($installment[$no]==$during){
										$cicil=$total_sisa;
										$payment[$no]=$cicil + $bunga_cicilan;
									}else {
										$cicil=($floatval(decrypt($r['totalloan'])) * $hasil_bagi) - $bunga_cicilan;
										$payment[$no]=round(floatval(decrypt($r['totalloan'])) * $hasil_bagi); 
									}
								}else if (strtolower($Int_Type)=='efektif'){
									$paid=$dibayar;
									$bagi=round(((intval($r['interest']) / 100) / 12),9);
									if($installment[$no]==$during){
										$cicil=round(floatval(decrypt($r['totalloan'])) - $paid);
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
									}
									
									
									$bunga_cicilan=(floatval(decrypt($r['totalloan'])) - ( ($installment[$no] - 1 ) * $cicil)) * $bagi;
									
									$payment[$no]=$bunga_cicilan + $cicil;									
								}else {
									$paid=$dibayar;
									$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
									if($installment[$no]==$during){
										$cicil=floatval(decrypt($r['totalloan'])) - $paid;
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
									}
									$bunga_cicilan=round($percent / $during);
									$payment[$no]=$cicil + $bunga_cicilan;
								}
							}
							$bunga[$no]=$bunga_cicilan;
							$principle[$no]=$cicil;
							$HadPaid[$no]=$dibayar + $cicil;
						}
						$payment[$no]=number_format($payment[$no], 0, ".", ",");
						
						
						$process[$no]=(strtolower($r2['processed']) == "c")?"c":"u";
						$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
						$datepay[$no]=$dt;
						$idemp[$no]=$empid;
						$readonly[$no]=1;
								
						$query3="select * from `tbempinfa` where `empid` = '$empid'";
						$mysql3=sql_query($query3);
						$r3=sql_fetch_array($mysql3);
						$name[$no]=$r3['firstname'];
						$name[$no].=(!empty($r3['midname']))?" ".$r3['midname']:"";
						$name[$no].=(!empty($r3['lastname']))?" ".$r3['lastname']:"";
						
						$numletter[$no]=$letternum;
						$typeloan[$no]=$loantype;
						
						$descr[$no]=$r2['descr'];
					}else{	
						$query2="select * from `tbpayloantrka` where `empid` = '$empid' and `letternum` = 
								'$letternum' and `loantype` = '$loantype' and `dtofpay` <= '$dt' order by 
								`dtofpay` desc";
						$mysql2=sql_query($query2);
						$rs2=sql_fetch_array($mysql2);
						if($rs2){
							if(strtolower($rs2['processed']) == 'c'){
								$installment[$no]=intval($rs2['payseq']) + 1;
								$Pokok_lama=decrypt($rs2['principle']);
							}else{ 
								$installment[$no]=intval($rs2['payseq']);
								$Pokok_lama=0;
								
							}
						}else{
							if(!empty($bulan_bayar)){
								$installment[$no]=$bulan_bayar+1;
							}else {
								$installment[$no]=1;
							}
							$Pokok_lama=0;
						}	
						
						$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
						$datepay[$no]=$dt;
						
						$idemp[$no]=$empid;
						$query3="select * from `tbempinfa` where `empid` = '$empid'";
						$mysql3=sql_query($query3);
						$r3=sql_fetch_array($mysql3);
						$name[$no]=$r3['firstname'];
						$name[$no].=(!empty($r3['midname']))?" ".$r3['midname']:"";
						$name[$no].=(!empty($r3['lastname']))?" ".$r3['lastname']:"";
								
						if($noactive[$no]==1){
							
							$bunga[$no]=decrypt($r2['bunga']);
							$principle[$n]=decrypt($r2['principle']);
							
						
							$payment[$no]=decrypt($r2['payamnt']);
							$HadPaid[$no]=$dibayar;
							
						}else {
							
							if(floatval(decrypt($r['totalloan'])) == 0 || $during == 0){
								$payment[$no]=0;
							}else{
								if(strtolower($Int_Type)=='flat'){
									$beda=0;
									$paid=$dibayar;
									if($installment[$no]==$during){
										$cicil=round(floatval(decrypt($r['totalloan'])) - $paid);
										if($Pokok_lama > 0){
											$beda=$Pokok_lama - $cicil;
										}
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
										$beda=0;
									}									
									
									/*if($r['interest'] > 0){
										$bunga_cicilan=round((floatval(decrypt($r['totalloan'])) * (intval($r['interest']) / 100)) / 12) + $beda;
										$payment[$no]=$cicil + $bunga_cicilan;
									}else {
										$bunga_cicilan=round((floatval(decrypt($r['totalloan'])) * (intval($r['interest'])/100))/12);
										$payment[$no]=$cicil+$bunga_cicilan;
									}*/
									
									$bunga_cicilan=round((floatval(decrypt($r['totalloan'])) * (intval($r['interest']) / 100)) / 12) + $beda;
									$payment[$no]=$cicil + $bunga_cicilan;
								}else if(strtolower($Int_Type)=='anuitas'){
									$paid=$dibayar;
									if($paid <=0){
										$total_sisa=floatval(decrypt($r['totalloan']));
									}else {
										
										$total_sisa=round(floatval(decrypt($r['totalloan']))  - $paid);
									}
									$bagi=round((intval($r['interest']) / 100) / 12, 7); 
									$hasil_pangkat=round(pow((1 + $bagi), $during),7);
									$hasil_bagi=round($bagi / (1 - (1 / $hasil_pangkat)),7);
									$tahun=round($during/12,2);
									$bunga_cicilan=round(($total_sisa * (intval($r['interest']) / 100) * $tahun) / $during);
									
									if($installment[$no]==$during){
										$cicil=$total_sisa;
										$payment[$no]=$cicil + $bunga_cicilan;
									}else {
										$cicil=($floatval(decrypt($r['totalloan'])) * $hasil_bagi) - $bunga_cicilan;
										$payment[$no]=round(floatval(decrypt($r['totalloan'])) * $hasil_bagi); 
									}
								}else if (strtolower($Int_Type)=='efektif'){
									$paid=$dibayar;
									$bagi=round(((intval($r['interest']) / 100) / 12),9);
									if($installment[$no]==$during){
										$cicil=round(floatval(decrypt($r['totalloan'])) - $paid);
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
									}
									
									
									$bunga_cicilan=(floatval(decrypt($r['totalloan'])) - ( ($installment[$no] - 1 ) * $cicil)) * $bagi;
									
									$payment[$no]=$bunga_cicilan + $cicil;
									
								}else {
									$paid=$dibayar;
									$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
									if($installment[$no]==$during){
										$cicil=floatval(decrypt($r['totalloan'])) - $paid;
									}else {
										$cicil=round(floatval(decrypt($r['totalloan'])) / $during);
									}
									$bunga_cicilan=round($percent / $during);
									$payment[$no]=$cicil + $bunga_cicilan;
								}
							}
							$bunga[$no]=$bunga_cicilan;
							$principle[$no]=$cicil;
							$HadPaid[$no]=$dibayar + $cicil;
						}

						$select_loan = "select * from `tbpayloanorda` where `letternum` = '$letternum'";
						$cek_loan = sql_query($select_loan);
						$ada_loan = sql_fetch_array($cek_loan);
						$total =  decrypt($ada_loan['totalloan']);
						$loanpaid = decrypt($ada_loan['loanpaid']);
						$data = $total - $loanpaid;
						
						if($payment[$no] > $data){
							$payment[$no] = $data;
						}else{
							$payment[$no] = $payment[$no];
						}
						
						$payment[$no]=number_format((double)$payment[$no], 0, ".", ",");		
						$numletter[$no]=$letternum;
						$typeloan[$no]=$loantype;
										
								
						$query2="select * from `tbpayloantrka` where `empid` = '$empid' and `letternum` = 
								'$letternum' and `loantype` = '$loantype' and `dtofpay` = '$dt' order by 
								`dtofpay` desc";
						$mysql2=sql_query($query2);
						$r2=sql_fetch_array($mysql2);
						$descr[$no]=$r2['descr'];
					}
				}
			}
		}
	}else if($_POST["process"]){
		$no=$_POST["no"];
		for ($i=1;$i<=$no;$i++){
			if($_POST["cekpro".$i]=='c'){
				$processs=$_POST["cekpro".$i];
			}else{
				$processs=($_POST["process".$i] == "on")?"c":"u";
			}
			//echo $processs;
			if(strtolower($processs)=="c") {
				$noactive[$i]=1;
				$readonlys=1; 
			}else{
				$noactive[$i]=0;
				$readonlys=0; 
			}
			
			$datepays=$_POST["datepay".$i];	$empids=$_POST["empid".$i];	$payments=$_POST["payment".$i];
			$letternums=$_POST["numletter".$i];	$loantypes=$_POST["loantype".$i]; $installments=$_POST["installment".$i];
			$descrs=$_POST["descr".$i];	$names=$_POST["name".$i]; $noactives=$_POST["noactive".$i];
			$profit=round($_POST['profit'.$i]);
			
			//untuk cek jika payment melebihi total loan
			$select = "select * from `tbpayloanorda` where `letternum` = '$letternums'";
			$ada_cek = sql_query($select);
			$ada = sql_fetch_array($ada_cek);
			$totalloan = decrypt($ada['totalloan']);
			$telahbayar = decrypt($ada['loanpaid']); 
						
			$paymentss=@explode(",", $payments);
			$pymnt="";
			for($j=0; $j<count($paymentss); $j++){
				$pymnt.=$paymentss[$j];
			}
			$cicilan=round($pymnt - $profit);

			$totalbayar = ($cicilan + $telahbayar);
			
			if($processs=="c"){
				if($totalbayar <= $totalloan){
					$payments=encrypt($pymnt);
					$paymentss=number_format(floatval($pymnt), 0, ".", ",");
	
					$query="select * from `tbpayloantrka` where `empid`='$empids' and `loantype`='$loantypes' and 
							`letternum`='$letternums' and `dtofpay`='$datepays'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if(!$r){
						if((!empty($descrs) && strtolower($processs) != 'c') || strtolower($processs) == 'c'){
							$query="insert into `tbpayloantrka` (`empid`, `name`, `letternum`, `loantype`, `dtofpay`, `payamnt`, 
									`payseq`, `descr`, `processed`, `username`, `updated`,`bunga`,`principle`) values ('$empids', '$names', 
									'$letternums', '$loantypes', '$datepays', '$payments', '$installments', '$descrs', '$processs', 
									'$keico_username', '$now', '".encrypt($profit)."', '".encrypt($cicilan)."')";
									
							sql_query($query);
							
							$query="select * from `tbpayloanorda` where `empid`='$empids' and `loantype`='$loantypes' 
									and `letternum`='$letternums'";
							$find=sql_query($query);
							$ono=sql_fetch_array($find);
							if($ono){
								$Bayar=decrypt($ono['loanpaid']);
								$bayar=$Bayar + $cicilan;
								$query="update `tbpayloanorda` set `loanpaid` ='".encrypt($bayar)."', `flags` = 'c' where 
										`empid`='$empids' and `loantype`='$loantypes' and `letternum`='$letternums'";
								sql_query($query);
							}
						}
					}else{
						$query="update `tbpayloantrka` set `empid`='$empids', `name`='$names', `letternum`='$letternums', ";
						$query.="`loantype`='$loantypes', `dtofpay`='$datepays', `payamnt`='$payments', `payseq`='$installments', ";
						$query.="`descr`='$descrs', `processed`='$processs', `username`='$keico_username', `updated`='$now' where ";
						$query.="`empid`='$empids' and `loantype`='$loantypes' and `letternum`='$letternums' and `dtofpay`='$datepays'";
						
						sql_query($query);
					}
					$msg="Has been process...";
				}else{
					$noactive[$i] = 0;
					$noletternya = $letternums;
					$msg1 = $noletternya." don't access process to this user";
					$payments=encrypt($pymnt);
					$paymentss=number_format(floatval($pymnt), 0, ".", ",");
					
				}
			}
				$payments=encrypt($pymnt);
				$paymentss=number_format(floatval($pymnt), 0, ".", ",");
				$process[$i]=$processs;$datepay[$i]=$datepays;$idemp[$i]=$empids;$payment[$i]=$paymentss;
				$numletter[$i]=$letternums;$typeloan[$i]=$loantypes;$installment[$i]=$installments;
				$descr[$i]=$descrs;$readonly[$i]=$readonlys;$name[$i]=$names;$bunga[$i]=$profit;
					
		}
	}
?>
<?php
	if($_GET['download']=="excel"){
		$mt=microtime(true);
				
			header("Content-Type: application/xls");
			header("Content-Disposition: attachment; filename={$mt}.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			
			$bl="border-left: 1px solid #666;";
			$br="border-right: 1px solid #666;";
			$bt="border-top: 1px solid #666;";
			$bb="border-bottom: 1px solid #666;";
			$bg="background: #CCC;";
			
			$output="<table><tr>";
			
			//for($i=0; $i < $numfields; $i++):
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>No.</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Process</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Date Pay</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Emp Id</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Name</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Letter Number</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Load Type</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Payment</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Installment</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Notice</b></td>";
			//endfor;
			
			$output.="</tr>";
			
			$inccolor=0;
		
			while($r=sql_fetch_array($mysql)):			
				//$inccolor+=1; 
				//if (($inccolor >= $position) && ($inccolor < ($position + $this->limit))):	
					$output.="<tr>";
					
					for($j=0; $j < $numfields; $j++):
						$fieldname=sql_field_name($mysql, $j);
						$fieldtype=sql_field_type($mysql, $j);
						switch(strtolower($fieldtype)):
							case "tinyint, int, double, long, float":
								$style=" style=\"mso-number-format:\#\,\#\#0; $bl $br $bb\"";
								break;
							case "date":
								$style=" style=\"mso-number-format:\dd\ \mmmm\ \yyyy; $bl $br $bb\"";
								break;
							default:
								$style=" style=\"mso-number-format:\@; $bl $br $bb\"";
								break;
						endswitch;
						
						if(preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $value)) $style="style=\" mso-number-format:\dd\ \mmmm\ \yyyy; $bl $br $bb\"";	
						
						$output.="<td{$style}>" . $r[$fieldname] . " </td>";
					endfor;
					
					$output.="</tr>";
				//endif;
			endwhile;
			
			$output.="</table>";
			
			echo $output;
	}
?>
<html>
<head>
<title>Benefit -> Monthly Loan Transaction</title>
<?php echo $grabber; ?>
<script language="javascript">
function checkAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("process"+i);
		if (box != null){
			document.getElementById("process"+i).checked = true;
		}
	}
}

function uncheckAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("process"+i);
		if (box != null){
			document.getElementById("process"+i).checked = false;
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">Loan Transaction List</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbpayloantrka.php" name="frmLoan">
<table width="930" border="0">
	<tr>
		<td><strong>Month</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<select class="textbox" name="from_month">
			<?php
				for($i=1;$i<=12;$i++){
					$ya=($from_month + 0 == $i)?"selected":"";
					$month=(strlen($i) == 1)?"0".$i:$i;
					$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
						echo "<option value='$month' $ya> $nmmonth</option>";
				}
			?>
            </select class="textbox">
            <select class="textbox" name="from_years">
            <?php
				for ($i=1980;$i<=date("Y")+5;$i++){
					$ya=($i == $from_years)?"selected":"";
						echo  "<option value='$i' $ya> $i</option>";
					}
			?>
			</select class="textbox">
			&nbsp;&nbsp;&nbsp;
			<input type="submit" name="view" value="  view  " id="view"/>
		</td>
	</tr>
</table>

<br /><br />

<div onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left;">
	<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;Check All
</div>				
<div onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px;">
	&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />&nbsp;&nbsp;UnCheck All
</div>
<div style="clear:both"></div>
<br />
<div class="" style="width:98%; border:1px solid #CCC; border-radius:15px 15px 0px 0px; box-shadow:2px 1px 2px 2px rgb(204, 204, 204);">
<table width="100%" cellpadding="1" cellspacing="1" bgcolor="#CCCCCC" style="border-radius:13px 13px 0px 0px;
">
	<tr>
    	<td colspan="10" style="background:#116B8D; height:60px;border-radius:13px 13px 0px 0px;"></td>
    </tr>
	<tr style="color:#000; text-align:center; height:25px;" >
		<td style="font-family:Arial, Helvetica, sans-serif; background:url(images/field.png)">NO</td>
		<td style="background:url(images/field.png)">PROCESS</td>
		<td style="background:url(images/field.png)">PAYMENT DATE</td>
		<td style="background:url(images/field.png)">EMP. ID</td>
		<td style="background:url(images/field.png)">NAME</td>
		<td style="background:url(images/field.png)">LETTER NUMBER</td>
		<td style="background:url(images/field.png)">LOAN TYPE</td>
		<td style="background:url(images/field.png)">PAYMENT</td>
		<td style="background:url(images/field.png)">INSTALLMENT</td>
		<td style="background:url(images/field.png)">NOTICE</td>
	</tr>
          <?php
		  	$nomor=0;
		  	for($i=1;$i<=$no;$i++){
				if($payment[$i] <> 0 or $payment[$i] > 0){
					$nomor++;
		  ?>
          <tr style="color:#000;"<?php if($noactive[$i]==1){echo "bgcolor='#FFF'";}else{echo "bgcolor='#FFFFFF'";}?>>
            <td style="text-align:center;"><?php echo $nomor;?><input name="noactive<?php echo $i;?>" type="hidden" value="<?php echo $noactive[$i];?>"><input name="cekpro<?php echo $i;?>" type="hidden" value="<?php echo $process[$i];?>"><input name="readonly<?php echo $i;?>" type="hidden" value="<?php echo $readonly[$i];?>"></td>
            <td style="text-align:center;">
            <?php
				if($noactive[$i]==1){
			?>
            	<input type="checkbox" name="process" id="process" disabled <?php if(strtolower($process[$i]=='c')){echo "";}?>><input name="process<?php echo $i;?>" type="hidden" value="<?php echo $process[$i];?>">
            <?php
				}else{
			?>
            	<input type="checkbox" name="process<?php echo $i;?>" id="process<?php echo $i;?>" <?php if(strtolower($process[$i]=='c')){echo "checked";}?>>
            <?php
				}
			?>      
            </td>
            <td style="padding-left:50px;">
            	<input name="datepay<?php echo $i;?>" type="hidden" id="datepay<?php echo $i;?>" value="<?php echo $datepay[$i];?>"><?php echo date("d F Y", mktime(0,0,0, substr($datepay[$i], 5,2), substr($datepay[$i], 8,2), substr($datepay[$i], 0,4)));?>
            </td>
            <td style="padding-left:5px;">
            	<input name="empid<?php echo $i;?>" type="hidden" id="empid<?php echo $i;?>" value="<?php echo $idemp[$i];?>"><?php echo $idemp[$i];?>
            </td>
            <td style="padding-left:5px;">
            <input name="name<?php echo $i;?>" type="hidden" id="name<?php echo $i;?>" value="<?php echo $name[$i];?>"><?php echo $name[$i];?>
            </td>
            <td style="padding-left:5px;">
            <input name="numletter<?php echo $i;?>" type="hidden" id="numletter<?php echo $i;?>" value="<?php echo $numletter[$i];?>"><?php echo $numletter[$i];?>
            </td>
            <td>
            <input name="loantype<?php echo $i;?>" type="hidden" id="loantype<?php echo $i;?>" value="<?php echo $typeloan[$i];?>"><?php echo $typeloan[$i];?>
            </td>
            <td style="padding-left:5px; text-align:center;">
            <input name="payment<?php echo $i;?>" type="text" id="payment<?php echo $i;?>" size="15" value="<?php echo $payment[$i];?>" style='background:#FFFFFF; text-align:right;' <?php if ($readonly[$i]==1){echo "style='background:#FFFFFF' readonly";}?>>
            </td>
            <td style="text-align:center;">
              <input name="installment<?php echo $i;?>" type="hidden" id="installment<?php echo $i;?>" value="<?php echo $installment[$i];?>"><input type="hidden" name="profit<?php echo $i;?>" id="profit<?php echo $i;?>" value="<?php echo $bunga[$i];?>"><?php echo $installment[$i];?></td>
            <td style="text-align:center;">
            <textarea name="descr<?php echo $i;?>" cols="20" rows="1" id="descr<?php echo $i;?>" <?php if ($readonly[$i]==1){echo "style='background:#FFFFFF' readonly";}?> onKeyPress="return NotCharSpecial(event)"><?php echo $descr[$i];?></textarea>
            </td>
          </tr>
          <?php
		  		}
				//$nomor=$nomor-1;
			}
		  ?>
          <tr height="60" style="background:url(images/bawah.png);">
          	<td colspan="11">
            
        <input name="no" id="no" type="hidden" value="<?php echo $no;?>">
        <div style="height:2px;"></div>
        <div onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left; margin-left:15px; ">
		<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;Check All
		</div>				
		<div onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px;">
		&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />&nbsp;&nbsp;UnCheck All
		</div>
		<div valign="bottom" onMouseOver="this.style.cursor='pointer'">
			<a href="<?php echo $uri; ?>?menu=tbpayloantrka.php&download=excel" style="text-decoration:none">
			<img src="image/excel.gif" width="14" height="14" align="absbottom" title="Uncheck All" />
			<span style="color: #000;">Export List</span>
		</div>
        <div style="clear: both; margin-bottom: 10px;"></div>
        <?php
        	if($no > 0){
		?>
        <input name="process" type="submit" value="Process" id="process" class="button_add">
        <?php 
			}
			
			if(!empty($msg)){
				echo "&nbsp;&nbsp;&nbsp;&nbsp;</strong>$msg</strong>";
			}
		?>
            </td>
          </tr>
        </table>
</div>
        </br>
        <?php echo $msg1."<br>"?>
        </form>
</body>
</html>