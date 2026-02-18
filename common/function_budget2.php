<?php
	function cekDateProject($prj){
		global $datepicker;
		global $datepicker2;
		
		$query="select * from `hr_atts`.`tbtprocntrcta` where `hr_atts`.`tbtprocntrcta`.`projectid`='$prj'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$dt1=$r['datefr'];
			$dt2=$r['datetl'];
			
			if (($dt1 <= $datepicker && $dt2 >= $datepicker) && ($dt1 <= $datepicker2 && $dt2 >= $datepicker2)){
				return true;
			}else{
				return false;	
			}
		}else{
			return false;
		}
	}
	
	function processEmp($prj){
		global $datepicker;
		global $datepicker2;
		global $yes;
		global $no;
		global $r;
		global $n;
		global $m;
		global $slryEmp;
		global $Emp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $mnthOT;
		global $EmpOT;
		global $EmpShift;
		global $OTEmp;
		global $OTCount;
		global $OTTtl;
		global $arrn;
		global $to_month;
		global $to_years;
		global $dtCall;
		global $projectid;
		global $TransEmp;
		global $MealEmp;
		global $SiteEmp;
		global $OtherEmp;
		global $ProEmp;
		global $PerEmp;
		global $boolean;
			
		$username=getMyCookies("keico_username");
		$now=date("Y-m-d");
		$y2=substr($datepicker2, 0, 4);
		$m2=substr($datepicker2, 5, 2);
		$dtCall=$y2."-".$m2;
		
		sql_query("delete from `hr_bgt`.`tbbgtprocessa` where `datet` between '$datepicker' and '$datepicker2' and `projectid`='$prj'");
		
		$query="select `hr_emp`.`tbempinfa`.`otid`, `hr_emp`.`tbempinfa`.`companyid`, `hr_emp`.`tbempinfa`.`shiftid`, ";
		$query.="`hr_emp`.`tbempinfa`.`salary`, `hr_emp`.`tbempinfa`.`currid`, `hr_emp`.`tbempinfa`.`ovrautoid`, ";
		$query.="`hr_emp`.`tbempinfa`.`otid`, `hr_emp`.`tbempinfa`.`astekcalc`, `hr_emp`.`tbempinfa`.`transid`, ";
		$query.="`hr_emp`.`tbempinfa`.`lunchid`,`hr_tas`.`tbamonthlytsa`.* from `hr_tas`.`tbamonthlytsa` inner join ";
		$query.="`hr_emp`.`tbempinfa` on `hr_tas`.`tbamonthlytsa`.`empid`=`hr_emp`.`tbempinfa`.`empid` where ";
		$query.="`hr_tas`.`tbamonthlytsa`.`datem` between '$datepicker' and '$datepicker2' and ";
		$query.="`hr_tas`.`tbamonthlytsa`.`projectid`='$prj' order by `hr_tas`.`tbamonthlytsa`.`datem` ASC";
		$mysql=sql_query($query);
		
		$n=0;$m=0;$o=0;
		
		$slryEmp=array(); $Emp=array(); $EmpSPL=array(); $EmpTax=array();
		$EmpOT=array(); $arrDT=array();$TransEmp=array(); $MealEmp=array();
		$emps=array();$arrn=array(); $EmpShift=array(); $OTCount=array();
		$SiteEmp=array(); $OtherEmp=array(); $ProEmp=array(); $PerEmp=array();
		
		while($r=sql_fetch_array($mysql)){
			cekproject($projectid);
			if($boolean==1){
				$fnd=intval(array_search($r['datem'], $arrDT));
				if($fnd==0){
					$m++;				
					$n=0;
					$arrDT[$m]=$r['datem'];	
					$emps=array();
					$o=0;
				}
				
				$fnd=intval(array_search($r['empid'], $emps));
				if($fnd==0){
					$o++;
					$n++;
					$currids=explode(",",$r['currid']);
					$currid=strtolower($currids[0]);
					$query="select * from `hr_atts`.`tbtcurrencya` where `currid`='$currid' and LEFT(`datefr`,7)<='".$dtCall."' and LEFT(`datetl`,7)>='".$dtCall."'";
					$mysql2=sql_query($query);
					$r2=sql_fetch_array($mysql2);
					if($r2){
						$srly=floatval(round(floatval(decrypt($r['salary'])) / $r2['conversi']) * $r2['currvalue']);						
						$mnths=array(1=>"jan", "feb", "mar", "apr", "may", "jun", "jul", "aug", "sep", "oct", "nov", "des");
						$query="select * from `hr_atts`.`tbtstandardworka` where `companyid`='".$r['companyid']."'";
						$mysql3=sql_query($query);
						$r3=sql_fetch_array($mysql3);
						if($r3){
							$rate=intval($r3[$mnths[$m2+0]]);
						}else{
							$rate=0;
						}
						
						if($rate==0){
							$slryEmp[$m][$n]=0;
						}else{
							$slryEmp[$m][$n]=floatval(round($srly / $rate));
						}
						//echo $rate;exit;
					}else{
						$slryEmp[$m][$n]=0;
					}
					
					$Emp[$m][$n]=$r['empid'];
					$EmpSPL[$m][$n]=$r['ovrautoid'];
					$EmpTax[$m][$n]=$r['astekcalc'];
					$EmpTrans[$m][$n]=$r['transid'];
					$EmpMeal[$m][$n]=$r['lunchid'];
					$EmpShift[$m][$n]=$r['shiftid'];
					$EmpOT[$m][$n]=$r['otid'];
					$emps[$n]=$r['empid'];
				}
				
				$arrn[$m]=$o;
				$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$projectid' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
				$mysql2=sql_query($query);
				$r2=sql_fetch_array($mysql2);
				if($r2){
					overtime($projectid);
					transport($projectid);
					meal($projectid);
					siteallowance($projectid);
					otherallowance($projectid);
					projectallowance($projectid);
					performanceallowance($projectid);
				}else{
					$OTEmp[$m][$n]=0;
					$OTCount[$m][$n]=0;
					$TransEmp[$m][$n]=0;
					$MealEmp[$m][$n]=0;
					$SiteEmp[$m][$n]=0;
					$OtherEmp[$m][$n]=0;
					$ProEmp[$m][$n]=0;
					$PerEmp[$m][$n]=0;
				}
			}
		}
		
		$gttl=array();
		$ttlSalary=array();
		$ttlOT=array();
		$ttlTrans=array();
		$ttlMeal=array();
		$ttlEmp=array();
		$ttlSite=array();
		$ttlOther=array();
		$ttlPro=array();
		$ttlPer=array();
		$OTTtl=array();
		for ($i=1;$i<=$m;$i++){
			for($j=1;$j<=$arrn[$i];$j++){
				$ttlSalary[$i] += floatval($slryEmp[$i][$j]);
				$ttlOT[$i] += floatval($OTEmp[$i][$j]);
				$ttlSite[$i] += floatval($SiteEmp[$i][$j]);
				$ttlOther[$i] += floatval($OtherEmp[$i][$j]);
				$OTTtl[$i] += intval($OTCount[$i][$j]);
				$ttlTrans[$i] += floatval($TransEmp[$i][$j]);
				$ttlMeal[$i] += floatval($MealEmp[$i][$j]);
				$ttlPro[$i] += floatval($ProEmp[$i][$j]);
				$ttlPer[$i] += floatval($PerEmp[$i][$j]);
				$gttl[$i]=floatval($gttl[$i]) + floatval($OTEmp[$i][$j]) + floatval($TransEmp[$i][$j]) + floatval($MealEmp[$i][$j]) + floatval($slryEmp[$i][$j]) + floatval($SiteEmp[$i][$j]) + floatval($OtherEmp[$i][$j]) + floatval($ProEmp[$i][$j]) + floatval($PerEmp[$i][$j]);
			}
			
			$ttlEmp[$i]=intval(count($Emp[$i]));
			$ttlSalary[$i] = encrypt($ttlSalary[$i]);
			$ttlOT[$i] = encrypt($ttlOT[$i]);
			$ttlSite[$i] = encrypt($ttlSite[$i]);
			$ttlOther[$i] = encrypt($ttlOther[$i]);
			$ttlTrans[$i] = encrypt($ttlTrans[$i]);
			$ttlMeal[$i] = encrypt($ttlMeal[$i]);
			$ttlPro[$i] = encrypt($ttlPro[$i]);
			$ttlPer[$i] = encrypt($ttlPer[$i]);
			$gttl[$i] = encrypt($gttl[$i]);
			
			$query="select * from `hr_bgt`.`tbbgtprocessa` where `datet`='$arrDT[$i]' and `projectid`='$prj'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if (!$r){
				$query="Insert Into `hr_bgt`.`tbbgtprocessa` (`datet`, `projectid`, `count_emp`, `count_salary`, `time_overtime`, `count_overtime`, `count_site`, `count_other`, ";
				$query.="`count_transport`, `count_meal`, `count_projectallwnc`, `count_perfrmncallwnc`, `grandtotal`, `username`, `updated`) values ('$arrDT[$i]', '$prj', $ttlEmp[$i], '";
				$query.=$ttlSalary[$i]."', '".$OTTtl[$i]."', '".$ttlOT[$i]."', '".$ttlSite[$i]."', '".$ttlOther[$i]."', '".$ttlTrans[$i]."', '".$ttlMeal[$i];
				$query.="', '".$ttlPro[$i]."', '".$ttlPer[$i]."', '".$gttl[$i]."', '$username', '$now')";
			}else{
				$query="Update `hr_bgt`.`tbbgtprocessa` set `datet`='".$arrDT[$i]."', `projectid`='$prj', `count_emp`=".intval($ttlEmp[$i]).", `count_salary`='";
				$query.=$ttlSalary[$i]."', `time_overtime`='".$OTTtl[$i]."', `count_overtime`='".$ttlOT[$i]."', `count_transport`='";
				$query.=$ttlTrans[$i]."', `count_meal`='".$ttlMeal[$i]."', `count_site`='".$ttlSite[$i]."', `count_other`='".$ttlOther[$i]."', `count_projectallwnc` = '".$ttlPro[$i]."', `count_perfrmncallwnc` = '".$ttlPer[$i]."', `grandtotal`='".$gttl[$i]."', `username`='$username', ";
				$query.="`updated`='$now' where `datet`='".$arrDT[$i]."' and `projectid`='$prj'";
			}
			
			$hasil=sql_query($query);
			if($hasil){
				$yes++;
			}else{
				$no++;
			}
		}
	}
	
	function overtime($prj){
		global $r;
		global $row;
		global $n;
		global $m;
		global $slryEmp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $mnthOT;
		global $EmpOT;
		global $EmpShift;
		global $OTEmp;
		global $OTCount;
		global $dtCall;
		global $ket;
		global $gttlot;
		global $rentangwkt;
		
		$amountot=0;
		$counthour=0;
		$gttl=0;
		$ket="";
		if (strtolower($EmpSPL[$m][$n])!="1,no"){
			$rentangwkt=0;
			if ($r['timein']!="" && $r['timeout']!=""){
				if ($r['overtime']!="" || $r['overtime']!="0"){					
					if (strtolower($EmpSPL[$m][$n])=="2,spl"){
						$query="select * from `hr_tas`.`tbaovertimea` where `hr_tas`.`tbaovertimea`.startdate=";
						$query.="'".$r['datem']."' and `hr_tas`.`tbaovertimea`.empid='".$Empid[$m][$n]."' ";
						$query.="and usethistime='c' limit 1";
						$mysql2=sql_query($query);
						$r2=sql_fetch_array($mysql2);
						if ($r2){
							$hourin=mktime(substr($r['timein'],0,2)+0,substr($r['timein'],3,2)+0,0,substr($r['datem'],5,2),substr($r['datem'],8,2),substr($r['datem'],0,4));
							$hourout=mktime(substr($r['overtime'],0,2)+0,substr($r['overtime'],3,2)+0,0,substr($r['datem'],5,2),substr($r['datem'],8,2),substr($r['datem'],0,4));
							$rentangwkt=intval(($hourout - $hourin) / 3600);
							$rentangwkt=($r['overtime']+0>$rentangwkt)?$rentangwkt:intval($r['overtime']);								
						}else{
							$rentangwkt=0;
						}
					}else if(strtolower($EmpSPL[$m][$n])=="3,auto"){
						$rentangwkt=intval($r['overtime']);
					}
											
					$query="select * from `hr_atts`.`tbtholidaya` where LEFT(`holidaydate`, 7) like '$dtCall%' order by `holidaydate` ASC";
					$exe=sql_query($query);
					$cek=0;
					while($row=sql_fetch_array($exe)){
						$dtHoliday=date("Y-m-d", mktime(0,0,0, substr($row['holidaydate'],5,2), substr($row['holidaydate'],8,2) + intval($row['calculation']) - 1, substr($row['holidaydate'],0,4)));
						if ($dtHoliday>=$r['datem'] && $row['holidaydate']<=$r['datem']){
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
						$query="select * from `hr_atts`.`tbtshifta` where `shiftgroup`='".$r['shiftid']."' and 	`shiftworktype`='off'";
						$exe=sql_query($query);
						while($row=sql_fetch_array($exe)){
							if(strtolower(date("w", $r['datem']),0,3)==strtolower($exe['shiftday'])){
								$ket=strtolower(date("w", $r['datem']));
								$cekd=1;
								break;
							}else{
								$cekd=1;
							}
						}
					}
							
					if(empty($ket)){$ket="everyday";$cek=0;}
						
					$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='".$r['otid']."' and `otday`='$ket'";
					$exe=sql_query($query);
					$row=sql_fetch_array($exe);
					if($row){
						if($rentangwkt>intval($row['maxot'])){$rentangwkt=intval($row['maxot']);}
						OTCalculation($prj);
					}else{
						if($ket1!=""){
							if($cek==1 && $cekh!=1){
								$ket="holiday";
								$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='".$r['otid']."' and `otday`='$ket'";
								$exe=sql_query($query);
								$row=sql_fetch_array($exe);
								if($row){
									if($rentangwkt>intval($row['maxot'])){$rentangwkt=intval($row['maxot']);}
									OTCalculation($prj);
								}else{
									$ket="everyday";
									$query="select * from `hr_pay`.`tbpayovertma` where `payotid`='".$r['otid']."' and `otday`='$ket'";
									$exe=sql_query($query);
									$row=sql_fetch_array($exe);
									if($row){
										if($rentangwkt>intval($row['maxot'])){$rentangwkt=intval($row['maxot']);}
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
				
			$OTEmp[$m][$n]=$gttlot;			
		}else{
			$OTEmp[$m][$n]=0;
		}
		
		$OTCount[$m][$n]=$rentangwkt;
	}
	
	function OTCalculation($prj){
		global $row;
		global $r;
		global $n;
		global $m;
		global $slryEmp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $mnthOT;
		global $EmpOT;
		global $EmpShift;
		global $OTEmp;
		global $gttlot;
		global $ket;
		global $rentangwkt;
		
		if (strtolower($row['fixot'])=="c"){
			if(strtolower($row['typeot'])=="field workers"){
				if(floatval($row['rateot'])==0){
					$gttl=0;
				}else{
					if(intval($row['add_minot'])<intval($r['overtime'])){$dailyrate=floatval(decrypt($row['add_amount']));}else{$dailyrate=0;}
					if(intval($r['overtime'])>=intval($row['minot'])){
						$gttlot=round((intval($slryEmp[$m][$n])/floatval($row['rateot'])) * floatval($row['otcalculation']) * intval($r['overtime'])) + $dailyrate;
					}else{
						$gttlot=0;
					}
				}
			}else{
				// Ambil dari tabel mission allowance
				$query="select * from `hr_pay`.`tbpaymissionallwnca` where `projectid`='$prj' and `empid`='".$Empid[$m][$n]."' and `datefr` >= '".$r['datem']."' and `datetl` <= '".$r['datem']."' order by `datefr` desc limit 1";
				$exec=sql_query($query);
				$rexe=sql_fetch_array($exec);
				if($rexe){
					$gttlot=floatval(decrypt($rexe['amount_mission']));
				}else{
					$gttlot=0;
				}
			}
		}else{
			// Perhitungan berdasarkan penetapan dari pemerintah atau tidak fix	
			$counthour=0;
			$arrdate=$_SESSION["arrdate_".$keico_username];
			$fnd="";
			$fnd=@array_search($dtleave, $arrdate);							
			if(!empty($fnd)){		
				$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='".$EmpOT[$m][$n]."'";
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
				$day_date=substr($r['datem'],8,2)+0;
				$month_date=substr($r['datem'],5,2)+0;
				$year_date=substr($r['datem'],0,4)+0;
				$nameday=strtolower(date("w", mktime(0, 0, 0, $month_date, $day_date, $year_date)));
				$namedays=array(1 => "monday", "tuesday", "wednesday", "thursday", "friday" , "saturday", "sunday");
								
				$RCek="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='".$EmpOT[$m][$n]."'";
				$RCek.=" and `hr_pay`.`tbpayovertma`.otday='".$namedays[$nameday]."' limit 1";
				$mysql3=sql_query($RCek);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='".$EmpOT[$m][$n]."'";
					$Rquery.=" and `hr_pay`.`tbpayovertma`.`otday`='".$namedays[$nameday]."' limit 1";
					$cek=1; // Cek = True
				}else{
					$cek=0; // Cek = False
				}
			}
			
			if ($cek==0){
				$RCek="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='".$EmpOT[$m][$n]."'";
				$RCek.=" and `hr_pay`.`tbpayovertma`.otday='everyday' limit 1";
				$mysql3=sql_query($RCek);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$Rquery="select * from `hr_pay`.`tbpayovertma` where `hr_pay`.`tbpayovertma`.`payotid`='".$EmpOT[$m][$n]."'";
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
					if ($rentangwkt<=0){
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
							
				$query="select * from `hr_pay`.`tbpayparama` where `hr_pay`.`tbpayparama`.`taxarea`='".$EmpTax[$m][$n]."'";
				$mysql3=sql_query($query);
				$r3=sql_fetch_array($mysql3);
				if($r3){
					$otrmonthly=explode("/",$r3['otrmonthly']);
					if (strtolower($r3['jsostekbase'])=="based salary" || strtolower($r3['jsostekbase']) == "based + alowance"){
						$gttlot=round(((($counthour * $otrmonthly[0]) / $otrmonthly[1]) * $slryEmp[$m][$n])) + $gttlot;
					}else{
						$gttlot=round(((($counthour * $otrmonthly[0]) / $otrmonthly[1]) * $r3['regminpay'])) + $gttlot;
					}
				} else {
					$gttlot=0;
				}// End If with false r5
			} // End If with cek
		}
	}
	
	function siteallowance($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $slryEmp;
		global $Emp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $EmpTrans;
		global $EmpOT;
		global $EmpShift;
		global $SiteEmp;
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$SiteEmp[$m][$n]=floatval(decrypt($r2['siteallwnce']));
			}else{
				$SiteEmp[$m][$n]=0;
			}
		}else{
			$SiteEmp[$m][$n]=0;
		}
	}
	
	function transport($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $slryEmp;
		global $Emp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $EmpTrans;
		global $EmpOT;
		global $EmpShift;
		global $TransEmp;
		
		/*
		if($EmpShift[$m][$n]=="fw"){
			$mysql2=sql_query("select * from tbpaytransa where transgrp='".$EmpTrans[$m][$n]."'");
			$r2=sql_fetch_array($mysql2);
			if ($r2){
				if ($r2['based']=="c"){
					if ($r['timein']!="" && $r['timeout']!=""){
						$bsdamount=$bsdamount + $r2['basedamount'];
					}
				}// cek employee yang hadir lalu totalkan jumlah based on prence nya
						
				if ($r2['ottrans']=="c"){
					if ($r['normalhour'] >= $r2['minothour']){
						$otamount=$otamount + $r2['otamountday'];
					}// cek employee yang lembur lalu totalkan jumlah overtime meal allowance nya
				}
				if ($r2['fixmonth']=="c"){$fixamount=$r2['fixamount'];}
				$TransEmp[$m][$n]=$TransEmp[$m][$n] + $bsdamount + $otamount + $fixamount;
			}else{
				$TransEmp[$m][$n]=$TransEmp[$m][$n] + 0;
			}
		}else{
			$TransEmp[$m][$n]=0;
		}
		*/
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$TransEmp[$m][$n]=floatval(decrypt($r2['mealallwnce']));
			}else{
				$TransEmp[$m][$n]=0;
			}
		}else{
			$TransEmp[$m][$n]=0;
		}
	}
	
	function meal($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $slryEmp;
		global $Empid;
		global $Emp;
		global $EmpSPL;
		global $EmpTax;
		global $EmpMeal;
		global $EmpOT;
		global $MealEmp;
		
		/*
		$mysql2=sql_query("select * from tbpaymeala where mealgrp='".$EmpMeal[$m][$n]."'");
		$r2=sql_fetch_array($mysql2);
		if ($r2){
			if ($r2['based']=="c"){
				if ($r['timein']!="" && $r['timeout']!=""){
					$bsdamount=$bsdamount + $r2['basedamount'];
				}
			}// cek employee yang hadir lalu totalkan jumlah based on prence nya
					
			if ($r2['ottrans']=="c"){
				if ($r['normalhour'] >= $r2['minothour']){
					$otamount=$otamount + $r2['otamountday'];
				}// cek employee yang lembur lalu totalkan jumlah overtime meal allowance nya
			}
			if ($r2['fixmonth']=="c"){$fixamount=$r2['fixamount'];}
			$MealEmp[$m][$n]=$MealEmp[$m][$n] + $bsdamount + $otamount + $fixamount;
		}else{
			$MealEmp[$m][$n]=$MealEmp[$m][$n] + 0;
		}
		*/
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$MealEmp[$m][$n]=floatval(decrypt($r2['mealallwnce']));
			}else{
				$MealEmp[$m][$n]=0;
			}
		}else{
			$MealEmp[$m][$n]=0;
		}
	}
	
	function otherallowance($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $slryEmp;
		global $Emp;
		global $Empid;
		global $EmpSPL;
		global $EmpTax;
		global $EmpTrans;
		global $EmpOT;
		global $EmpShift;
		global $OtherEmp;
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$OtherEmp[$m][$n]=floatval(decrypt($r2['otherallwnce']));
			}else{
				$OtherEmp[$m][$n]=0;
			}
		}else{
			$OtherEmp[$m][$n]=0;
		}
	}
	
	function projectallowance($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $Emp;
		global $ProEmp;
		global $countwork;
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$ProEmp[$m][$n]=round(floatval(decrypt($r2['prjctallwnce'])) / $countwork);
			}else{
				$ProEmp[$m][$n]=0;
			}
		}else{
			$ProEmp[$m][$n]=0;
		}
	}
	
	function performanceallowance($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $Emp;
		global $PerEmp;
		global $countwork;
		
		$PerEmp[$m][$n]=0;
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$Emp[$m][$n]."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$PerEmp[$m][$n]=round(floatval(decrypt($r2['persallwnce'])) / $countwork);
			}else{
				$PerEmp[$m][$n]=0;
			}
		}else{
			$PerEmp[$m][$n]=0;
		}
	}
	
	function cekproject($prj){
		global $r;
		global $n;
		global $m;
		global $datepicker;
		global $datepicker2;
		global $Emp;
		global $boolean;
		
		$query="select * from `hr_emp`.`tbempappointltra` where `hr_emp`.`tbempappointltra`.`empid`='".$r['empid']."' and `hr_emp`.`tbempappointltra`.`projectid`='$prj' and `hr_emp`.`tbempappointltra`.`empstsid`<>'3,not active' order by `datefr`, `datetl` DESC";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		if($r2){
			if($r2['datefr']<=$r['datem'] && $r2['datetl']>=$r['datem']){
				$boolean=1;
			}else{
				$boolean=0;
			}
		}else{
			$boolean=0;
		}
	}
?>
