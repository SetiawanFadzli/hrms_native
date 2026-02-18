<?php	
	function processEmp($prj){
		// Tanggal Proses
		global $datefr;
		global $datetl;
		
		// Variable pendifinisian sukses dan tidak
		global $yes;
		global $no;
		
		// List timesheet
		global $r;
		global $row;
		
		// List Karyawan
		global $arrEMP;
		global $arrTITLE;
		global $arrCOMPANY;
		global $arrSHIFT;
		global $arrSALARY;
		global $arrCURRENCY;
		global $arrOTMETHOD;
		global $arrOTGROUP;
		global $arrPPHPAR;
		global $arrTRANS;
		
		// List hari kerja
		global $arrWORKDAYS;
		
		// List kontrak karyawan
		global $PROJECT;				
		global $arrPROJECT;
		global $arrPERFORMANCE;
		global $arrSITE;
		global $arrMEAL;
		global $arrTRANS;
		global $arrOTHER;
		
		// Variable hasil pemeriksaan project
		global $boolean;
		
		// Variable user yang melakukan pemrosessan data serta waktu dan tanggal hari ini
		global $keico_username;
		global $now;
		
		// Variable lain-lain
		global $dtCall;
		global $to_month;
		global $thismonth;
		global $sly;
		global $date;
		global $empid;
		global $projectid;
		global $rentangwkt;
		global $gttlot;
		global $salary;
		global $date;
		global $ot;
		global $pph;
		global $siteallwnc;
		global $title;
		global $TITLES;
		global $arrTITLE;
					
		$keico_username=getMyCookies("keico_username");
		$now=date("Y-m-d");
		
		$n=0;		
		
		// Mengosongkan isi list karyawan		
		$arrEMP=array();
		$arrTITLE=array();
		$TITLES=array();
		$arrCOMPANY=array();
		$arrSHIFT=array();
		$arrSALARY=array();
		$arrCURRENCY=array();
		$arrOTMETHOD=array();
		$arrOTGROUP=array();
		$arrPPHPAR=array();
		$arrTRANS=array();
		$arrMEAL=array();
		$arrPROJECT=array();
		$arrMISSION=array();
		// Akhir dari pengosongan list karyawan
		
		// Memasukan data-data karyawan kedalam list karyawan
		$query="select * from `hr_emp`.`tbempinfa`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$n++;
			$arrEMP[$n]=$r['empid'];
			$arrCOMPANY[$n]=$r['companyid'];
			$arrSHIFT[$n]=$r['shiftid'];
			$arrSALARY[$n]=floatval(decrypt($r['salary']));
			$arrCURRENCY[$n]=$r['currid'];
			$arrOTMETHOD[$n]=$r['ovrautoid'];
			$arrOTGROUP[$n]=$r['otid'];
			$arrPPHPAR[$n]=$r['astekcalc'];
		}
		// Akhir pemsukan data untuk list karyawan
		
		// Memasukan data kedalam variable bulan yang di proses
		$mnths=array(1=>"jan", "feb", "mar", "apr", "may", "jun", "jul", "aug", "sep", "oct", "nov", "dec");
		// Akhir pengisian variable bulan yang di proses
		
		// Memasukan data-data jumlah hari kerja kedalam list jumlah hari kerja
		$query="select * from `hr_atts`.`tbtstandardworka` order by `companyid` asc";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		for($i=1;$i<=12;$i++){
			$months=$mnths[$i];
			$company=$r['companyid'];
			$arrWORKDAYS[$company][$months]=$r[$months];
		}
		// Akhir penyimpanan data pada	
		$date = strtotime($datefr);
		$date1 = strtotime($datetl); 
		$difference = $date1-$date; 
		$daysago = floor($difference /60/60/24);
		$e = 1;
		$date = $date - 86400;
		while ($e <= $daysago +1) {
			if ($e != 0) { $date = $date + 86400; }
			$today = date('Y-m-d',$date);
			$sql = "select * from `hr_emp`.`tbempappointltra` where `projectid` = '$projectid' and ";
			$sql .="`datefr` <= '$today' and `datetl` >= '$today'  order by `datetl` desc";
			$exec=sql_query($sql);
			while($row=sql_fetch_array($exec)){
				$empid=$row['empid'];
				$titlearr=$row['titleid'];
				$found=@strstr($thistext, $empid."^_^".$titlearr."^_^".$projectid);
				if(empty($found)){
					$thistext.=$empid."^_^".$titlearr."^_^".$projectid;
					$prjamnt[$projectid][$titlearr]+=floatval(decrypt($row['prjctallwnce']));
					$peramnt[$projectid][$titlearr]+=floatval(decrypt($row['persallwnce']));
				}
							
				$found=@strstr($thistext2, $titlearr."^_^".$projectid);
				if(empty($found)){
					$thistext2.=$titlearr."^_^".$projectid;
					$TITLES[]=$titlearr;
				}
			}
			$e++;
		}
		
		// Melakukan pemeriksaan serta menyimpan data kedala list untuk karyawan yang mengikuti sebuah project
		$query="select * from `hr_tas`.`tbamonthlytsa` where `datem` between '$datefr' and '$datetl' ";
		$query.="order by `datem`, `empid` ASC";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){			
			// Medefiniskan data timesheet terhadap list karyawan
			$fnd=@array_search($r['empid'], $arrEMP);
			// Akhir pendifinisian data timesheet
			
			// Pendifinisian data master timesheet
			$date=$r['datem'];
			$dd=substr($date, 8, 2);
			$mm=substr($date, 5, 2);
			$yy=substr($date, 0, 4);
			
			$empid=$r['empid'];	
			// Akhir pendifinisian
			
			$sql="select * from `hr_atts`.`tbtprocntrcta` where `projectid` = '$projectid' and `datefr` <= '$date' and `datetl` >= '$date' ";
			$sql.="and `statusid` = '1,Active'";
			$exec=sql_query($sql);	
			$rexe=sql_fetch_array($exec);
			if($rexe){			
				// Melakukan pemeriksaan terhadap project yang diikuti oleh karyawan yang terdapat di timesheet
				cekproject($projectid);
				// Akhir pemeriksaan project
			}else{
				$boolean=0;
			}
			
			if (strtolower(substr($arrSHIFT[$fnd], 0, 2)) == "fw" && $r['projectid'] == $projectid){		
				// Apabila hasil pemeriksaan karyawan benar adanya
				if($boolean==1){
					$n++;	
					
					$arrPROJECT[$n]=$projectid;
					
					// Memasukan isi kedalam variable yang dibutuhkan
					$company=$arrCOMPANY[$fnd];
					$salary=$arrSALARY[$fnd];
					$currency=$arrCURRENCY[$fnd];
					$shift=$arrSHIFT[$fnd];
					$ot=$arrOTGROUP[$fnd];
					$pph=$arrPPHPAR[$fnd];
					
					$currencys=explode(",", $currency);
					$currency=strtolower($currencys[0]);
					$month=substr($datetl, 5, 2) + 0;
					$thismonth=$mnths[$month];
					$rate=intval($arrWORKDAYS[$company][$thismonth]);
					// Akhir pengisian variable yang dibutuhkan
						
					// Melakukan pemeriksaan serta mengkonversi nilai mata uang
					$query="select * from `hr_atts`.`tbtcurrencya` where `currid`='$currency' and `datefr` <= '$datetl' ";
					$query.="and `datetl` >= '$datetl'";
					$mysql2=sql_query($query);
					$r2=sql_fetch_array($mysql2);
					$curr=floatval($r2['conversi']);
					if($curr>0){
						$value=(floatval($r2['currvalue'])==0)?1:floatval($r2['currvalue']);
						$salary=floatval(round($salary / $r2['conversi']) * $value);
					}else{
						$salary=0;
					}
					// Akhir konversi mata uang
					
					$query="select * from `hr_pay`.`tbpaymissionallwnca` where `datefr` <= '$date' and `datetl` >= '$date' and ";
					$query.="`empid` = '$empid'";
					$sql=sql_query($query);
					$row=sql_fetch_array($sql);
					if($row){
						$mission=1;	
						$missionpro=$row['projectid'];
						$during=abs(strtotime($row['datetl']) - strtotime($row['datefr']));
						$years = floor($diff / (365*60*60*24));
						$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
						$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24)) + 1;
						$missionamount=round(floatval(decrypt($row['amount_mission'])) / $days);
					}else{
						$mission=0;	
						$missionpro="";
					}
							
					$sql = "select * from `hr_emp`.`tbempappointltra` where `projectid` = '$projectid' and `empid` = '$empid' and ";
					$sql .="`datet` <= '$date' and `datetl` >= '$date' order by `datetl` desc";
					$exec=sql_query($sql);
					$row=sql_fetch_array($exec);
					$titlearr=$row['titleid'];
					
					if($salary==0 || $rate==0){
						$sly[$projectid][$titlearr]+=0;
					}else{
						$sly[$projectid][$titlearr]+=floor($salary / $rate);
					}
					
					if($mission == 1){
						if(strtolower($missionpro) == strtolower($projectid)){							
							$arrMISSION[$projectid][$titlearr]+=$missionamount;
						}
					}else{						
						if(strtolower($r['shiftid']) == 'on shore' || strtolower($r['shiftid']) == 'off shore'){
							$sql = "select * from `hr_emp`.`tbempappointltra` where `projectid` = '$projectid' and `empid` = '$empid' and ";
							$sql .="`datefr` <= '$date' and `datetl` >= '$date' order by `datetl` desc";
							$exec=sql_query($sql);
							$row=sql_fetch_array($exec);
							$titlearr=$row['titleid'];
							$siteallwnc=floatval(decrypt($row['siteallwnce']));
							
							$arrSITE[$projectid][$titlearr]+=floatval(decrypt($row['siteallwnce']));
							$arrSITE[$projectid][$titlearr]+=floatval(decrypt($row['mealallwnce']));
							$arrSITE[$projectid][$titlearr]+=floatval(decrypt($row['transallwnce']));
							$arrSITE[$projectid][$titlearr]+=floatval(decrypt($row['otherallwnce']));
							// Akhir pemeriksaan kontrak karyawan
						}else{				
							$sql="select * from `hr_pay`.`tbpaymeala` where `mealgrp`='".$arrSHIFT[$fnd]."'";
							$exec2=sql_query($sql);
							$rexe=sql_fetch_array($exec2);
							if($rexe){
								if(strtolower($rexe['based'])=='c') {
									$arrMEAL[$projectid][$titlearr]+=floatval(decrypt($rexe['basedamount']));
									$EMP[$r['empid']][$projectid][$titlearr]+=floatval(decrypt($rexe['basedamount']));
								}
							}
						}
					}
					
					$amountot=0; $counthour=0; $gttl=0; $ket="";
					if (strtolower($arrOTMETHOD[$fnd])!="1,no"){
						$rentangwkt=0;
						if ($r['timein']!="" && $r['timeout']!=""){
							if (floatval($r['overtime'])>0){
								if (strtolower($arrOTMETHOD[$fnd])=="2,spl"){
									$query="select * from `hr_tas`.`tbaovertimea` where `startdate`='$date' and `empid`='$empid' ";
									$query.="and usethistime='1' limit 1";
									$mysql2=sql_query($query);
									$r2=sql_fetch_array($mysql2);
									if ($r2){
										$hourin=mktime(substr($r2['hour_in'],0,2) + 0, substr($r2['hour_in'],3,2) + 0, 0, $mm, $dd, $yy);
										$hourout=mktime(substr($r2['hour_out'],0,2) + 0, substr($r2['hour_out'],3,2) + 0, 0, $mm, $dd, $yy);
										$rentangwkt=floatval(($hourout - $hourin) / 3600);
										$rentangwkt=($r['overtime']+0>$rentangwkt)?$rentangwkt:floatval($r['overtime']);		
									}else{
										$rentangwkt=0;
									}
								}else if(strtolower($arrOTMETHOD[$fnd])=="3,auto"){
									$rentangwkt=floatval($r['overtime']);
								}								
																						
								$query="select * from `hr_atts`.`tbtholidaya` where LEFT(`holidaydate`, 7) like '".substr($datetl, 0, 7)."%' order by `holidaydate` ASC";
								$exe=sql_query($query);
								$cek=0;
								while($row=sql_fetch_array($exe)){
									$dtHoliday=date("Y-m-d", mktime(0,0,0, substr($row['holidaydate'],5,2), substr($row['holidaydate'],8,2) + floatval($row['calculation']) - 1, substr($row['holidaydate'],0,4)));
									if ($dtHoliday>=$date && $row['holidaydate']<=$date){
										$cek=1;
										break;
									}else{
										$cek=0;
									}
								}
									
								if ($cek==1){
									$ket="holiday";$cekh=1;
								}else{
									$cekh=0;
									$query="select * from `hr_atts`.`tbtshifta` where `shiftgroup`='$shift' and `shiftworktype`='off'";
									$exe=sql_query($query);
									while($row=sql_fetch_array($exe)){
										if(strtolower(substr(date("w", $date),0,3))==strtolower($exe['shiftday'])){
											$ket=strtolower(date("w", $date));
											$cekd=1;
											break;
										}else{
											$cekd=1;
										}
									}
								}
										
								if(empty($ket)){$ket="everyday";$cek=0;}
									
								$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='$ot' and `otday`='$ket'";
								$exe=sql_query($query);
								$row=sql_fetch_array($exe);
								if($row){
									if($rentangwkt>floatval($row['maxot'])){$rentangwkt=floatval($row['maxot']);}
									OTCalculation($prj);	
								}else{
									if($ket1!=""){
										if($cek==1 && $cekh!=1){
											$ket="holiday";
											$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='$ot' and `otday`='$ket'";
											$exe=sql_query($query);
											$row=sql_fetch_array($exe);
											if($row){
												if($rentangwkt>floatval($row['maxot'])){$rentangwkt=floatval($row['maxot']);}
												OTCalculation($prj);
											}else{
												$ket="everyday";
												$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='$ot' and `otday`='$ket'";
												$exe=sql_query($query);
												$row=sql_fetch_array($exe);
												if($row){
													if($rentangwkt>floatval($row['maxot'])){$rentangwkt=floatval($row['maxot']);}
													OTCalculation($prj);
												}else{
													$gttlot=0;
												}
											}
										}
									}else{
										$gttlot=0;
									}
								}
							}else{
								$gttlot=0;
							}
						}else{
							$gttlot=0;
						}
							
						$arrOTAMOUNT[$projectid][$titlearr]+=floatval($gttlot);
					}else{
						$arrOTAMOUNT[$projectid][$titlearr]+=0;
					}
					
					$arrOTHOUR[$projectid][$titlearr]+=$rentangwkt;
				}// Akhir pemeriksaan karyawan yang benar adanya mengikuti project
			}
		}
		
		$query="delete from `hr_bgt`.`tbbgtprocessa` where `datet`='$datetl' and `projectid`='$projectid'";
		sql_query($query);
		
		for ($i=0;$i<count($TITLES);$i++){
			$title=$TITLES[$i];
			$countot=floatval($arrOTHOUR[$projectid][$title]);
			$basesalary=encrypt(floatval($sly[$projectid][$title]));
			$daily=encrypt(floatval($arrSITE[$projectid][$title]));
			$missionallowance=encrypt(floatval($arrMISSION[$projectid][$title]));
			$meal=encrypt(floatval($arrMEAL[$projectid][$title]));
			$other=encrypt(floatval($arrOTHER[$projectid][$title]));
			$pro=encrypt(floatval($prjamnt[$projectid][$title]));
			$perf=encrypt(floatval($peramnt[$projectid][$title]));
			$otamount=encrypt(floatval($arrOTAMOUNT[$projectid][$title]));
			$total=floatval($arrSITE[$projectid][$title]) + floatval($arrMISSION[$projectid][$title]);
			$total+= floatval($arrMEAL[$projectid][$title]) + floatval($arrOTHER[$projectid][$title]);
			$total+= floatval($arrOTAMOUNT[$projectid][$title]) + floatval($prjamnt[$projectid][$title]);
			$total+= floatval($peramnt[$projectid][$title]) + floatval($sly[$projectid][$title]);
			$total=encrypt($total);
			$query="insert into `hr_bgt`.`tbbgtprocessa` (`datet`, `projectid`, `titleid`, `salary`, `time_overtime`, ";
			$query.="`count_overtime`, `daily_allowance`, `mission_allowance`, `meal_transport`, `project_allowance`, ";
			$query.="`performance_allowance`, `grandtotal`, `username`, `updated`) values ('$datetl', '$projectid', '$title', ";
			$query.="'$basesalary', '$countot', '$otamount', '$daily', '$missionallowance', '$meal', '$pro', '$perf', ";
			$query.="'$total', '$keico_username', '$now')";
			sql_query($query);		
		}
	}
	
	function cekproject($prj){
		global $r;
		global $empid;
		global $date;
		global $boolean;
		$query="select * from `hr_emp`.`tbempappointltra` where `empid`='$empid' and `projectid`='$prj' and `empstsid` <> ";
		$query.="'3,not active' and `datet` <= '".$r['datem']."' and `datetl` >='".$r['datem']."' order by `datet` desc limit 1";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			$boolean=1;
		}else{
			$boolean=0;
		}
	}
	
	function OTCalculation($prj){
		global $row;
		global $r;
		global $empid;
		global $gttlot;
		global $rentangwkt;
		global $salary;
		global $date;
		global $ot;
		global $pph;
		global $siteallwnc;
		
		if (strtolower($row['fixot'])=="c"){
			if(strtolower($row['typeot'])=="field workers"){
				if(floatval($row['rateot'])==0){
					$gttl=0;
				}else{
					if(floatval($row['add_minot'])<floatval($r['overtime'])){$dailyrate=floatval(decrypt($row['add_amount']));}else{$dailyrate=0;}
					if(floatval($r['overtime'])>=floatval($row['minot'])){
						if(floatval(decrypt($row['dailyrate'])) == 0){
							$gttlot=round(($siteallwnc/floatval($row['rateot'])) * floatval($row['otcalculation']) * floatval($r['overtime'])) + $dailyrate;
						}else{
							$gttlot=round((floatval(decrypt($row['dailyrate']))/floatval($row['rateot'])) * floatval($row['otcalculation']) * floatval($r['overtime'])) + $dailyrate;
						}
					}else{
						$gttlot=0;
					}
				}
			}else{
				if(floatval($row['add_minot'])<floatval($r['overtime'])){$dailyrate=floatval(decrypt($row['add_amount']));}else{$dailyrate=0;}
				if(floatval($r['overtime'])>=floatval($row['minot'])){
					if(floatval(decrypt($row['dailyrate'])) == 0){
						$gttlot=$siteallwnc + $dailyrate;
					}else{
						$gttlot=floatval(decrypt($row['dailyrate'])) + $dailyrate;
					}
				}
			}
		}else{
			// Perhitungan berdasarkan penetapan dari pemerintah atau tidak fix	
			$counthour=0;
			$arrdate=$_SESSION["arrdate_".$keico_username];
			$fnd="";
			$fnd=@array_search($date, $arrdate);							
			if(!empty($fnd)){		
				$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='$ot'";
				$Rquery.=" and `hr_pay`.`tbpayovertma`.otday='holiday' limit 1";
				$mysql3=sql_query($Rquery);
				$r3=sql_fetch_array($mysql3);
				if($r3){
					$cek=1;
				}else{
					$cek=0;
				}
			}
			
			if ($cek == 0){
				$day_date=substr($date,8,2)+0;
				$month_date=substr($date,5,2)+0;
				$year_date=substr($date,0,4)+0;
				$nameday=strtolower(date("w", mktime(0, 0, 0, $month_date, $day_date, $year_date)));
				$namedays=array(1 => "monday", "tuesday", "wednesday", "thursday", "friday" , "saturday", "sunday");
								
				$RCek="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='$ot'";
				$RCek.=" and `hr_pay`.`tbpayovertma`.otday='".$namedays[$nameday]."' limit 1";
				$mysql3=sql_query($RCek);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='$ot'";
					$Rquery.=" and `hr_pay`.`tbpayovertma`.`otday`='".$namedays[$nameday]."' limit 1";
					$cek=1; // Cek = True
				}else{
					$cek=0; // Cek = False
				}
			}
			
			if ($cek==0){
				$RCek="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='$ot'";
				$RCek.=" and `hr_pay`.`tbpayovertma`.otday='everyday' limit 1";
				$mysql3=sql_query($RCek);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='$ot'";
					$Rquery.=" and `hr_pay`.`tbpayovertma`.otday='everyday' limit 1";
					$cek=1; // Cek = True
				}else{
					$cek=0; // Cek = False
				}
			}
						
			if ($cek==1){
				$mysql3=sql_query($Rquery);
				$r3=sql_fetch_array($mysql3);
				for($g=1;$g<=5;$g++){
					if ($rentangwkt<0){
						break;
					}else if($r3['h'.$g] < $rentangwkt){
						if($r3['h'.$g]==(-1)){
							$counthour=floatval($r3['x'.$g]) * $rentangwkt;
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
							$counthour=($r3['x'.$g] * $r3['h'.$g]) + $counthour;
						}
					}else{
						$counthour=($r3['x'.$g] * $rentangwkt) + $counthour;
					}
										
					$rentangwkt=$rentangwkt - $r3['h'.$g];
				}
							
				$query="select * from `hr_pay`.`tbpayparama` where `hr_pay`.`tbpayparama`.`taxarea`='$pph'";
				$mysql3=sql_query($query);
				$r3=sql_fetch_array($mysql3);
				if($r3){
					$otrmonthly=explode("/",$r3['otrmonthly']);
					if (strtolower($r3['jsostekbase'])=="based salary" || strtolower($r3['jsostekbase']) == "based + alowance"){
						$gttlot=round(((($counthour * $otrmonthly[0]) / $otrmonthly[1]) * $$salary)) + $gttlot;
					}else{
						$gttlot=round(((($counthour * $otrmonthly[0]) / $otrmonthly[1]) * $r3['regminpay'])) + $gttlot;
					}
				} else {
					$gttlot=0;
				}// End If with false r5
			} // End If with cek
		}
	}
?>