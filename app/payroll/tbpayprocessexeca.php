<?php 
	ini_set('memory_limit', '-1'); // Set kisaran besaran isi variable
	ini_set('max_execution_time', 300); // Set waktu maksimal eksekusi
	
	ob_start();
	
	$awal=microtime(true);
	
	function writeDAT($fname, $value, $value2){
		global $datepicker2;
		
		$fo=fopen($fname, "w");
		$fw=fwrite($fo, "Active: " . $value . "\nProcess: " . $datepicker2 . "\nFinal Process: " . $value2);
		fclose($fo);
	}
	
	// Pendefinisian variable dari data yang dikirim melalui form
	$msg="";
	
	function getCountWork($date, $companyid){	
		global $countWork;
		
		$nmmonth=date("M", strtotime($date));
		$year=substr($date,0,4);
		
		$query="select `".strtolower($nmmonth)."` from `tbtstandardworka` where `yearfr` = '$year' and `companyid`='$companyid'";
		$exec=sql_query($query);
		$row=sql_fetch_array($exec);
		$countWork=floatval($row[strtolower($nmmonth)]);
		
		sql_free_result($exec);
		if(sql_error($exec)) $msg.=sql_error($exec)."<br />";	
	}
	
	$query="select TRIM(CONCAT(TRIM(CONCAT(`firstname`,' ', `midname`)), ' ',`lastname`)) as `fullname`, `companyid`, `divisionid`, `deptid` from 
			`tbempinfa` where `empid`='$empid'";
	$query2="select RTRIM(RTRIM([firstname] + ' ' + [midname]) +' '+ [lastname]) AS [fullname], [companyid], [divisionid], [deptid] from 
			[dbo].[tbempinfa] where [empid]='$empid'";
	
	
	
	$mysql=sql_query($query, $query2);
	$r=sql_fetch_array($mysql);
	$name=$r['fullname'];
	
	$to_month=substr($datepicker2, 5, 2);//Proses Bulan
	
	if (strtolower($category) == "2,daily"){// Akhir pendefinisian		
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
		$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,$from_month,$from_years);
		$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}// akhir penempatan
	
	// echo "169 ->".$process."<br/>";
	
	// penempatan variable master karyawan
	// echo "From Years =>".$from_years."<br/>";
	$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` ";
	if(strtolower($DBTYPE)=="sql server"){
		$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` IS Null)";
	}else{
		// if($from_month==12){
			// $SQL_WHERE_STATEMENT=" WHERE (LEFT(`resigndate`,4) >= '$from_years' OR `resigndate` ='0000-00-00' OR `resigndate` IS Null)";
		// }else{
			$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00' OR `resigndate` IS Null)";
		// }
	}
	if ($empid!="")$SQL_WHERE_STATEMENT.=" AND `empid` ='$empid'";
	if ($divisionid!="")$SQL_WHERE_STATEMENT.=" AND `divisionid`='$divisionid'";
	if ($deptid!="")$SQL_WHERE_STATEMENT.=" AND `deptid` ='$deptid'";
	if ($category!="")$SQL_WHERE_STATEMENT.=" AND `empcatid` ='$category'";
	
	
	
	$dt1_dump=$datepicker;
	$dt2_dump=$datepicker2;		
	$empid_dump=$empid;		
	$process_dump=$process;	
			
	if($rollback == 1){
		$st=microtime(true);
		ExecuteData("payroll", 0);
		// exit;
		$nd=microtime(true);	
		//echo "Execute Data Attd " . ($nd - $st) . "<br />";
	}
	
	$empid=$empid_dump;		
	$from_month=$month_dump;
	$from_years=$years_dump;
	$datepicker=$dt1_dump;
	$datepicker2=$dt2_dump;
	$process=$process_dump;
	
	$n=0;
	$query="SELECT `leaveid`, `leavename` FROM `tbtleavea` where `present`='0' or `present` is null or `present`=''";	
	$exec=sql_query($query);
	
	while($row=sql_fetch_array($exec)){
		if(!empty($WHERESQL)) $WHERESQL.=" OR ";
		$WHERESQL.="`leaveid`='".$row["leaveid"].",".$row["leavename"]."'";
	}
	sql_free_result($exec);	
	if(sql_error($exec)) $msg.=sql_error($exec)."<br />";		
	// Akhir pendeklarasian
	
	$n=0;
	$ALLOWANCE=array();
	$query="SELECT * FROM `tbpaymasakerja`";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$n++;
		$ALLOWANCE["service"][$r["tenuregrp"]]["datefr"][$n]=$r["datefr"];
		$ALLOWANCE["service"][$r["tenuregrp"]]["datetl"][$n]=$r["datetl"];
		$ALLOWANCE["service"][$r["tenuregrp"]]["amount"][$n]=floatval(decrypt($r["amount"]));
	}
	
	if(!empty($WHERESQL)) $WHERESQL=" OR ".$WHERESQL;
	
	// Memasukan data SPL berdasarkan tanggal yang ditentukan kedalam variable
	$dt1=strtotime($datepicker);
	$dt2=strtotime($datepicker2);
	$arrPro=array();
	$difference = $dt2-$dt1; //Calcuates Difference
	$daysago = floor($difference /60/60/24); //Calculates Days Old
	
	$l = 1;		
	$dtselect = $dt1 - 86400;
	
	while ($l <= $daysago + 1) {// Memasukan data kedalam variable array
		if ($l != 0) { $dtselect += 86400; }
		$today = date('Y-m-d', $dtselect);
		
		$e=1;
		$query="select `empid` from `tbaovertimea` where `startdate`='$today' AND `approved`='c' AND `approved2`='c'";
		$exec=sql_query($query);
		while($row=sql_fetch_array($exec)){
			$arrOTL[$today][$e]=$row['empid'];
			$e++;
		}		
		sql_free_result($exec);	
		if(sql_error($exec)) $msg.=sql_error($exec)."<br />";	
		$l++;
	}
	// Akhir penentuan
	
	// Pendefinisian tanggal pemrosessan
	$year_process=substr($datepicker2, 0, 4) + 0;
	$month_process=substr($datepicker2, 5, 2) + 0;
	$day_process=substr($datepicker2, 8, 2) + 0;
	
	$yymm_process=$year_process."-".$month_process;	
	// Akhir pendefinisian
	$processaktif = 0;
	$log=0;
	
	$st=microtime(true);
	$query=$SQL_STATEMENT.$SQL_FROM_STATEMENT.$SQL_WHERE_STATEMENT;
	// echo $query;exit;
	// $query="select * from tbempinfa where empid='880050'";
	$sql_p=sql_query($query);	
	$numrows=sql_num_rows($sql_p);		
	
	// echo $query;
	
	while($r=sql_fetch_array($sql_p)){		
		$log++;
		
		
		
		$processaktif = 1;
		
		cek_history('`tbempinfa`', '`empid`', $empid, $datepicker, $datepicker2);//cek ke tabel history dulu ya	
		// echo "sini";
		$hiredate=$r['hiredate'];//tanggal hire
		$resigndate=$r['resigndate'];//tanggal resign
		// echo "183 ->".$resigndate."<br/>";
		if($resigndate==null || $resigndate=='0000-00-00') $resigndate='9999-99-99';
		//echo $r["empid"] . " " . $hiredate . "<br />";
		if($hiredate >= $datepicker2) continue;
		
		// if($resigndate <= $datepicker2) continue;
		
		$bjabpph21=$r['get_allowance'];//dapat biaya jabatan atau tidak	
		$idjamsostek=$r['jamsostek'];//nomor id jamsostek 	
		
		$npwp=$r['taxid'];//nomor NPWP	
		
		$st2=microtime(true);
		getCountWork($datepicker2, $r['companyid']);
		$nd2=microtime(true);
		$tm2+=($nd2 - $st2);
		
		if($r['resign_aktif']=='c') $resigndate=date("Y-m-d", mktime(0,0,0,12,31,substr($datepicker,0,4) + 1));		
		// Akhir pendefinisian
		
		// Pendefinisian tanggal pertama kali bekerja
		$year_join=substr($joindate, 0, 4);
		$month_join=substr($joindate, 5, 2) + 0;
		$day_join=substr($joindate, 8, 2) + 0;
	
		$yymm_join=$year_join."-".$month_join;
		// Akhir pendefinisian
			// echo "225 =>";
		// Pengakumulasian nilai tanggal
		$dt1=mktime(0, 0, 0, $month_join, $day_join, $year_join);
		$dt2=mktime(0, 0, 0, $month_process, $day_process, $year_process);
		
		$ranges=round(floor(($dt2 - $dt1)/86400) / 360, 1);
			
		// Akhir pengakumulasian			
		
		// Process = 1 --> Process Salary Slip 
		// Process = 2 --> Process THR
		// Process = 3 --> Process Bonus
		
		// Pemeriksaan process dari data yang dikirim melalui form
		$separate_slip='2,No'; //Pemisahan slip THR dan Slip Gaji jika 1,Ya=Dipisah dan sebaliknya
		// echo "230 =>";
		if ($process != 1){
			$processaktif = 0;
			
			if($process == 2){
				// echo "masuk sini";
				
				$st2=microtime(true);				
				$sql="select `separate_slip` from `tbpaythra` where (`datepay` BETWEEN '$datepicker' and '$datepicker2') and ";
				$sql.="`thrgrp` = '". $r['paythrid'] ."'";
				
				$exe=sql_query($sql);
				$rexe=sql_fetch_array($exe);
				
				if($rexe){
				
					$processaktif = 1;
					$separate_slip=$rexe['separate_slip'];
				}
				sql_free_result($exe);
				if(sql_error($exe)) $msg.=sql_error($exe)."<br />";
				$nd2=microtime(true);
				$tm3+=($nd2 - $st2);
			}else{
				$st2=microtime(true);	
				$sql="select `bonusgrp`, `datepay` from `tbpaybonusa` where (`datepay` BETWEEN '$datepicker' 
					  and '$datepicker2') and `bonusgrp` = '". $r['paybonusid'] ."'";
				// echo "254 =>".$sql."<br/>";
				$exe=sql_query($sql);
				$rexe=sql_fetch_array($exe);
				
				if($rexe){
					$processaktif = 1;
				}
				sql_free_result($exe);
				if(sql_error($exe)) $msg.=sql_error($exe)."<br />";
				$nd2=microtime(true);
				$tm3+=($nd2 - $st2);
			}
		}
		// Akhir pemeriksaan
		
		$cdt1=array();
		$cdt2=array();
		$query="SELECT * FROM `tbaotherleavea` WHERE `empid`='$empid' ORDER BY `datefr` DESC";
		$mysql=sql_query($query);
		while($rdata=sql_fetch_array($mysql)){
			if($datepicker >= $rdata["datefr"] && $datepicker2 <= $rdata["datetl"]){
				$processaktif=0; 
				break;
			}
		}				
		
		// echo "274 =>".$processaktif."<br/>";
		if($processaktif == 1){
		
			// Pendefinisian Mata Uang
			$idmoneys=explode(",", $r['currid']);
			$idmoney=$idmoneys[0];
			
			$st2=microtime(true);
			// Mendapatkan nilai gaji
			$query="SELECT `date`, `salarynew` FROM `tbempprssalarya` WHERE `empid`='{$r['empid']}' 
					ORDER BY `date` DESC";
			
			// echo $query;
			
			$mysql=sql_query($query);
			while($row=sql_fetch_array($mysql)):
				
				if(($row["date"] >= $datepicker && $row["date"] <= $datepicker2) or ($row["date"] < $datepicker)):
				
					// echo "if((".$row["date"] .">=". $datepicker ."&&". $row["date"] ."<=". $datepicker2.") or (".$row["date"] ."<". $datepicker.")): <br/>";
					$salary=decrypt($row['salarynew']);
					if($salary<>0){
						break;
					}
				endif;
			endwhile;
			
			// echo "297 =>".$salary."<br/>";
			
			$nd2=microtime(true);
			$tm4+=($nd2 - $st2);
			
			if(intval($countWork)>0){
				$slyemp=($salary / $countWork);
			}else{
				$slyemp=0;
			}
			// =========================================================================
			
			// Mendefinisikan jumlah tidak hadir dalam 1 bulan proses
			$st2=microtime(true);
			$arrDTAbs=array();
			/*$sql="SELECT `datefrom`, `dateto` FROM `tbarepairattda` WHERE  
				 `empid`='{$r["empid"]}' ORDER BY `datefrom` ASC";
			$exec=mysql_query($sql);
			while($row=mysql_fetch_array($exec)){
				$start=strtotime($row["datefrom"]);
				$end=strtotime($row["dateto"]);
				for($g=$start; $g <= ($end + 86400); $g+=86400){
					$loop++;
					$arrDTAbs[$loop]=date("Y-m-d", $g);
				}
			}*/
			
			$sql="SELECT * FROM `tbaleavea` WHERE  
				 `empid`='{$r["empid"]}' AND `datet` BETWEEN '$datepicker' and '$datepicker2'";
			//echo $sql;
			$exec=sql_query($sql);
			while($row=sql_fetch_array($exec)){
				//$start=strtotime($row["datefrom"]);
				//$end=strtotime($row["dateto"]);
				// for($g=$start; $g <= ($end + 86400); $g+=86400){
					$loop++;
					$arrDTAbs[$loop]=$row['leaveid'];
				// }
			}
			
			$nd2=microtime(true);
			$tm5+=($nd2 - $st2);
			
			$st2=microtime(true);
			$work=0;
			$notwork=0;
			// echo "354 =>".$datepicker."<br/>";
			// echo "354 =>".$datepicker2."<br/>";
			// echo "354 =>".$keico_username."<br/>";
			if($datepicker2 >= $r["hiredate"] && $datepicker <= $r["hiredate"]){ //Karyawan Baru periode nya sampe tanggal 31 
				list($ym,$mm,$dm)=explode("-",$datepicker2);
				$jhari= cal_days_in_month(CAL_GREGORIAN, $mm, $ym);
				$dtp_kontrak=$ym."-".$mm."-".sprintf("%02d",$jhari);
				
				$qry="select * from `tbamonthlytsa` where `datem` between '".$r["hiredate"]."' and 
				 '$datepicker2' and `empid`='".$r['empid']."' and `work_day`='0' AND `username`='$keico_username'";
			}else{
				$qry="select * from `tbamonthlytsa` where `datem` between '$datepicker' and 
				 '$datepicker2' and `empid`='".$r['empid']."' AND `username`='$keico_username'";
			}
			
			// echo $qry."<br/>";
			$mys=sql_query($qry);
			//print_r($arrDTAbs) ;
			while($rd=sql_fetch_array($mys)){
				$work++;
				if($rd['remark']=='Record Not Found' || $rd['remark']=='Record Not Found/Alpa'){
					$notwork++;
					// $work++;
				}else{
					if(trim($rd["leaveid"] != "")):
						$lvs=explode(";", $rd["leaveid"]);
						foreach($lvs as $rows):
							if(trim($rows) != ""):
								//$query="SELECT * FROM `tbtleavea` WHERE `present`='0' and CONCAT(`leaveid`, ',', `leavename`)='$rows'";
								$query="SELECT * FROM `tbtleavea` WHERE CONCAT(`leaveid`, ',', `leavename`)='$rows'";
								//echo $query."<br/>";
								$mys2=sql_query($query);
								while($rd2=sql_fetch_array($mys2)):
									//print_r($arrDTAbs)."<br/>";
									$lvid=$rd2['leaveid'].",".$rd2['leavename'];
									//echo "dd".array_search($rd2["datem"], $arrDTAbs)."<br/>";
									if(array_search($lvid, $arrDTAbs) == 0){ 
										$notwork++; 
									} else {
										//echo "siini";
										if($rd2['present']==1){
											$work++;	
										}else{

										}
									}
								endwhile;
							endif;
						endforeach;
					elseif($rd['timein'] != "" && $rd['timeout'] != ""):
						// $work++;
						// echo "364 =>".$rd['datem']."<br/>";
					endif;
				}
			}
			
			// echo "406 =>".$work."<br/>";
			
			// if($datepicker2 >= $r["hiredate"] && $datepicker <= $r["hiredate"]){

			// }
			
			$nd2=microtime(true);
			$tm6+=($nd2 - $st2);
			// =========================================================================
			// Mendapatkan status perkawinan dan jumlah anak
			
			$st2=microtime(true);
			$query="SELECT `datet`, `maritalcid` FROM `tbemptaxstatusa` WHERE `empid`='{$r['empid']}' 
					ORDER BY `date` DESC";
			$mysql=sql_query($query);
			while($row=sql_fetch_array($mysql)):
				if(($row["datet"] >= $datepicker && $row["datet"] <= $datepicker2) || ($row["datet"] < $datepicker)):
					$maritalcid=$row['maritalcid'];
					break;
				endif;
			endwhile;
			$nd2=microtime(true);
			$tm7+=($nd2 - $st2);
			//========================================================================================================================
			
			$kursvalue="";		
		
			if (strtolower($idmoney)<>"rp"){					
				$st2=microtime(true);	
				$salary=convertRp($idmoney, $salary, $datepicker2);						
				
				$query="select `datefr`, `datetl`, `currid`, `simbol`, `conversi`, `currvalue` from 
						`tbtcurrencya` where `datefr` <= '$datepicker2' and `datetl` >= 
						'$datepicker2' and `currid`='$idmoney'";
				$exec=sql_query($query);
				$row=sql_fetch_array($exec);
				sql_free_result($exec);
				if(sql_error($exec)) $msg.=sql_error($exec)."<br />";
				$nd2=microtime(true);
				$tm8+=($nd2 - $st2);
				
				if($row)
					$kursvalue=$row['simbol']." ".$row['conversi']." = Rp ".$row['currvalue'];
				else
					$kursvalue="";
			}
			// Akhir pendefinisian
		
			// Pendefinisian variable untuk perhitungan pajak
			$inctxth=0;	$inctx=0;$incth=0;$dectx=0;	$decun=0; $mpphnow=0;
			$leveltrk=($tblhist==1?$fieldhist['paygrpid']:$r['paygrpid']);	
			// Akhir pendefinisian		
			
			// Pemeriksaan melalui pencarian data dalam proses gaji sebelumnya yang ada didalam database
			$monthminus=0;
				
			$st2=microtime(true);	
			$sql="select SUBSTRING(`datetl`, 6, 2) as `monthbefore` from `tbpayprocessa` where 
					`datetl` < '$datepicker2' and SUBSTRING(`datetl`, 9, 2) = '20' and SUBSTRING(`datefr`, 
					9, 2) = '21' and SUBSTRING(`datetl`, 1, 4) = '$year_process' and `empid` = '".
					($tblhist==1?$fieldhist['empid']:$r['empid'])."' order by `datetl` asc";
			$sql2="select SUBSTRING(CAST([datetl] AS CHAR(20)), 6, 2) as [monthbefore] from 
					[dbo].[tbpayprocessa] where [datetl] < '$datepicker2' and SUBSTRING(
					CAST([datetl] AS CHAR(20)), 9, 2) = '20' and SUBSTRING(CAST([datefr] AS CHAR(20))
					, 9, 2) = '21' and SUBSTRING(CAST([datetl] AS CHAR(20)), 1, 4) = '$year_process' 
					and [empid] = '".($tblhist==1?$fieldhist['empid']:$r['empid'])."' order by [datetl] 
					asc";
			
			$exe=sql_query($sql, $sql2);
			$rexe=sql_fetch_array($exe);					
			
			if ($rexe){	// bila data sebelumnya sudah pernah ada		
				if ($month_process >= $rexe['monthbefore']){
					if ($rexe['monthbefore'] + 0  != 1){
						$monthminus=$rexe['monthbefore'] - 1;	
						
						if($process == 2 || $process == 3){
							if ($month_process == 1){
								$monthminus = 0;
							}else{								
								if ($month_process - $rexe['monthbefore'] == 0){
									$monthminus=0;
								}else{
									$monthminus=$rexe['monthbefore'];
								}
							}
						}					
					}else{
						if($process == 2 || $process == 3){
							if ($month_process - 1 == 0){
								$monthminus=0;
							}else{
								$monthminus=1;
							}
						}
					}
				}else{
					$monthminus = $month_process - 1;
				}
			}else{					
				$monthminus = $month_process - 1;
			}
			
		
			
			sql_free_result($exe);
			if(sql_error($exe)) $msg.=sql_error($exe)."<br />";
			$nd2=microtime(true);
			$tm9+=($nd2 - $st2);
			// Akhir pemeriksaana
		
			$descP="1";
			$display="1";
			$ptdarr="1";
			$h=0;
			$desc=array();
			$amount=array();
			$jminus=0;
			
			// echo "proses =>".$process."<br/>";
			
			// echo "sini";
			// Melakukan pemrosessan penggajian dari component-component yang sudah ditetapkan	
			$st2=microtime(true);	
			$query="select * from `tbpayleveltrka` where `leveltrk`='$leveltrk' and 
					`companyid`='{$r["companyid"]}'";		
			$sql2=sql_query($query);
			$num=sql_num_rows($sql2);
			if($num > 0 && $salary > 0):
				// echo "531 =>".$process."<br/>";
				$r2=sql_fetch_array($sql2);
				for($i=1; $i <= 50; $i++){					
					if ($r2['desc'.$i] != "" && substr($r2['ynarr'], $i, 1)=="c"){	
						$h++;				
						
						
						
						$p_arr=(substr($r2['parr'],$i,1) == "")? "+": (substr($r2['parr'],$i,1));
						$descP.=$p_arr;
						$display.=(substr($r2['disparr'],$i,1) == "")? "+": (substr($r2['disparr'],$i,1));
						
						if ($r2['stmnt'.$i] != ""){
							
							if ($process==1){												
								if (strtolower($r2['stmnt'.$i]) == "thr" || strtolower($r2['stmnt'.$i]) == "bonus"){
									$desc[$h]=$r2['desc'.$i];
									$amount[$h]=0;
									getTxnThnD($amount[$h]);	
								}else{
									// echo "disini";									
									$r2['stmnt'.$i]();	
								}
							}else if($process==2){
								// echo "564 => <br/>";
								if (strtolower($r2['stmnt'.$i])=="thr"){
									$r2['stmnt'.$i]();
								}else{
									$desc[$h]=$r2['desc'.$i];
									$amount[$h]=0;
									getTxnThnD($amount[$h]);	
								}
							}else if($process==3){
								// $r2['stmnt'.$i]();
								// fee13();
								// getTxnThnD($amount[$h]);	
								if (strtolower($r2['stmnt'.$i])=="fee13"){
									// echo "569 masuk sini <br/>";
									$r2['stmnt'.$i]();
								}else{
									// echo "567 =>".$r2['desc'.$i]."<br/>";
									$desc[$h]=$r2['desc'.$i];
									$amount[$h]=0;
									getTxnThnD($amount[$h]);	
								}
							}
						}
					} else if ($r2['desc'.$i] != "") {
						$h++;				
						
						$p_arr=(substr($r2['parr'],$i,1) == "")? "+": (substr($r2['parr'],$i,1));
						$descP.=$p_arr;
						$display.=(substr($r2['disparr'],$i,1) == "")? "+": (substr($r2['disparr'],$i,1));
						
						$desc[$h]=$r2['desc'.$i];
						$amount[$h]=0;
						getTxnThnD($amount[$h]);
					}						
				} //end for($i=1;$i<=35; 
				if(sql_error($sql2)) $msg.=sql_error($sql2)."<br />";
				sql_free_result($sql2);
				$nd2=microtime(true);
				$tm10+=($nd2 - $st2);	
				// Akhir pemrosessan					
				
				/*// Melakukan pemrosessan tambahan di luar component-component yang sudah ditetapkan	
				$st11=microtime(true);				
				latefines(); // Mendefinisikan late di jam istirahat
				$nd11=microtime(true);
				$tm11+=($nd11 - $st11);*/
				
				if($process == 1){
					$st12=microtime(true);
					loan(); // Mendefinisikan pinjaman karyawan
					$nd12=microtime(true);
					$tm12+=($nd12 - $st12);
					
					$st13=microtime(true);
					reimburse(); // Mendefinisikan pengembalian terpakai
					$nd13=microtime(true);
					$tm13+=($nd13 - $st13);
				}
			endif;			
			// Akhir pemrosessan
			
			// Melakukan perhitungan pajak dari pemrosessan yang sudah dilakukan
			if(($periode==2 && strtolower($category)=="2,daily") || (strtolower($category)=="1,monthly") && $salary > 0){
				if($process == 2){
					$inctxth=0;	$inctx=0; $incth=0; $dectx=0; $decun=0;		
					for($i=1;$i<=35;$i++){
						if(strtolower($desc[$i]) != "thr") 
							$amount[$i]=0;
						else
							$inctxth=$amount[$i];
					}
				}
				//echo "testaja ".$inctxth."<br>";
				$st14=microtime(true);
				if(substr($r['taxmethodid'],0,1) == 2){
					Akumulasi_GrossUp();

					//echo "awal ".$inctxth."<br>";					
					//Akumulasi_Leave_GrossUp();
					
					//echo "setalah awal ".$inctxth."<br>";
				}else {
					Akumulasi_Pendapatan();	
				}
				$nd14=microtime(true);
				$tm14+=($nd14 - $st14);
			}
			// Akhir perhitungan			
			
			$netto=0;
		
			// Pendefinisian variable total gaji bersih 
			for ($i=1;$i<=$h;$i++){	
				//echo $i."==".$descP."==".$desc[$i]."==".$amount[$i]." ".substr($descP,$i,1)." ".$display[$i]."<br>";
				if (substr($descP,$i,1)=="-"){						
					$netto=round($netto - $amount[$i]);	
				}else if (substr($descP,$i,1)=="+"){
					$netto=round($netto + $amount[$i]);											
				}
			}
			$netto=pembulatan($netto);
			//echo number_format(round($netto, -2 )); 
			
			// Akhir pendefinisian
		
			// Pendefinisian variable pada transfer bank
			$bankid[1]=""; $bankid[2]=""; $bankid[3]="";
			$accnumber[1]=""; $accnumber[2]=""; $accnumber[3]="";
			$accname[1]=""; $accname[2]=""; $accname[3]="";
			$pertrans[1]=0; $pertrans[2]=0; $pertrans[3]=0;

			if ($netto >= 0){
				$bankid[1]=$r['bankid']; 
				$bankid[2]=$r['bank2id']; 
				$bankid[3]=$r['bank3id'];
				
				$accnumber[1]=$r['accnumber']; 
				$accnumber[2]=$r['accnumber2'];
				$accnumber[3]=$r['accnumber3'];
				
				$accname[1]=$r['accname']; 
				$accname[2]=$r['accname2']; 
				$accname[3]=$r['accname3'];
				
				$pertrans[1]=$r['salrypertrans'];
				$pertrans[2]=$r['salrypertrans2']; 
				$pertrans[3]=$r['salrypertrans3'];
				
				if($countWork > 0){
					$salary_perday=round(decrypt($r['salary']) / $countWork);//tambah ali
				}else{
					$salary_perday=0;
				}
			}
			
			for ($i=1;$i<=3;$i++){
				$transbank[$i]=0;
				if ($bankid[$i]!="" && $accnumber[$i]!="" && $accname[$i]!=""){
					$transbank[$i]=encrypt(round($netto * $pertrans[$i] / 100));
				}else{
					$transbank[$i]=encrypt($transbank[$i]);
				}
			}
			// Akhir pendefinisian
			
			$st15=microtime(true);
			$total_kerja=$workemployee;
			$str="select sum(`overtime`) as `total` from `tbamonthlytsa` where (`datem` 
				 between '$datepicker' AND '$datepicker2') and (`username`='$username' and `empid`
				 ='".$r['empid']."' and `work_day`='0')";
			$str2="select sum(CONVERT(FLOAT, [overtime])) as [total] from [dbo].[tbamonthlytsa] 
				 where ([datem] between '$datepicker' AND '$datepicker2') and ([username]='$username' 
				 and [empid]='".$r['empid']."' and [work_day]='0')";
			$data=sql_query($str, $str2);
			$rd=sql_fetch_array($data);
			$lembur_biasa =$rd['total'];
			sql_free_result($data);					
			if(sql_error($data)) $msg.=sql_error($data)."<br />";
			$nd15=microtime(true);
			$tm15+=($nd15 - $st15);
			
			$st16=microtime(true);
			$str="select sum(`overtime`) as `total` from `tbamonthlytsa` where (`datem` 
				   between '$datepicker' AND '$datepicker2') and (`username`='$username' and `empid`
				   ='".$r['empid']."' and `work_day`='1' and `work_day`='2')";
			$str2="select sum(CONVERT(FLOAT, [overtime])) as [total] from [dbo].[tbamonthlytsa] 
				   where ([datem] between '$datepicker' AND '$datepicker2') and ([username]='$username' 
				   and [empid]='".$r['empid']."' and [work_day]='1' and [work_day]='2')";
			$data=sql_query($str, $str2);
			$r2=sql_fetch_array($data); 
			$lembur_libur=$r2['total'];		
			sql_free_result($data);		
			if(sql_error($data)) echo sql_error($data)."<br />";	
			$nd16=microtime(true);
			$tm16+=($nd16 - $st16);
			
			// Pengenkripsian data variable yang sudah didefinisikan sebelum-sebelumnya	
			$netto=encrypt(floatval($netto));
			$inctxth=encrypt(floatval($inctxth + $incpph));
			$inctx=encrypt(floatval($inctx));
			$incth=encrypt(floatval($incth));
			$dectx=encrypt(floatval($dectx));
			$decun=encrypt(floatval($decun));
			$bjabatan=encrypt(floatval($bjabatan));
			$bjabatanbonus=encrypt(floatval($bjabatan2));
			$ptkpwp=encrypt(floatval($ptkpwp));
			$tanakistri=encrypt(floatval($tanakistri));
			$ptkp=encrypt(floatval($ptkp));
			$pkp=encrypt(floatval($pkp));
			$pkpnormal=encrypt(floatval($pkpnormal));
			$ypph=encrypt(floatval($ypph));
			$ypph2=encrypt(floatval($ypph2));
			$annual_income=encrypt(floatval($annual_income));
			$pph21bonus=encrypt(floatval($pph21bonus));
			$pph21monthly=encrypt(floatval($pph21monthly));
			$pph21monthlynormal=encrypt(floatval($ynpph));
			$pph21npwp=encrypt(floatval($pph21npwp));
			$pphdiff=encrypt(floatval($pphdiff));
			$pajak=encrypt(floatval($pajak));
			$pphpaid=encrypt(floatval($pphpaid));
			$salary_day=encrypt(floatval($salary_perday));
			$thtIuran=encrypt(floatval($thtIuran));
			// Akhir pengekripsian
		
			// Pendefinisian variable nama
			$name2=($tblhist==1?$fieldhist['firstname']:$r['firstname']);
			$midname=($tblhist==1?trim($fieldhist['midname']):trim($r['midname']));
			$lastname=($tblhist==1?trim($fieldhist['lastname']):trim($r['lastname']));
			
			if($midname!="") $name2.=" ".$midname;
			if($lastname!="") $name2.=" ".$lastname;
			// Akhir pendefinisian
		
			// Pendefinisian variable nama proses yang dilakukan
			if ($process==1){
				$nmprocess="sly";
			}else if($process==2){
				$nmprocess="thr";
			}else if($process==3){
				$nmprocess="bns";
			}
			// Akhir pendefinisian
			
			// Melakukan manipulasi data pada database
			$insert=0;
			if ($allowupdate=='c'){	
				$st17=microtime(true);							
				$querys="delete from `tbpayprocessa` where `empid`='".$r['empid']."' and 
						`datefr`='$datepicker' and `datetl`='$datepicker2' and `processpay`=
						'$nmprocess'";	
				$return=sql_query($querys);
				sql_free_result($return);
				if(sql_error($return)) $msg.=sql_error($return)."<br />";
				$nd17=microtime(true);
				$tm17+=($nd17 - $st17);
				
				$insert=1;	
			}		
			
			// echo "Tes ==".$salary;
			// echo "802 =>".$r['empid']."==".$insert."==".$salary."<br/>";
			if($insert==1 && $salary > 0){
				$pph21param=$r['astekcalc'];
				$empsts=$r['empstsid'];
				$maritalsts=$marital;
				$incometxth=$inctxth;
				$incometxnth=$inctx;
				$incomentx=$incth;
				$deducbtx=$dectx;
				$deducatx=$decun;
				$ptkpbiayajbt=$bjabatan;
				$ptkpwpsendiri=$ptkpwp;
				$ptkptotal=$ptkp;
				$pph21annual=$ypph;
				$pph21annual2=$ypph2;
				$pph21bonus=$pph21bonus;
				$pph21monthly=$pph21monthly;
				$pph21prev=$pajak;
				$pph21paid=$pphpaid;
				$pph21dec=$pphdiff;
				$work_day=$twork;
				$iuran_tht=$thtIuran;
				
				$st2=microtime(true);
				$querys="INSERT INTO `tbpayprocessa` (`empid`, `name`, `leveltrk`, `pph21param`, 
						`empsts`, `deptid`, `titleid`, `datefr`, `datetl`, `processpay`, `maritalsts`, 
						`annual_income`, `incometxth`, `incometxnth`, `incomentx`, `deducbtx`, `deducatx`, 
						`ptkpbiayajbt`, `ptkpwpsendiri`, `ptkptunjangan`, `ptkptotal`, `pkp`, `pph21annual`, 
						`pph21annual2`, `pph21bonus`, `pph21monthly`, `pph21prev`, `pph21paid`, `pph21dec`, 
						`pnarr`, `netto`, `work_day`, `bankid`, `accnumber`, `accname`, `salrypertrans`, 
						`bankamount`, `bankid2`, `accnumber2`, `accname2`, `salrypertrans2`, `bankamount2`, 
						`bankid3`, `accnumber3`, `accname3`, `salrypertrans3`, `bankamount3`";
													   
				if (strtolower($idmoney)=="rp"){
					$querys.=", `updated`, `username`";
				}else{
					$querys.=", `kursvalue`, `updated`, `username`";
				}
					
				for ($i=1; $i <= 50; $i++){
					if($desc[$i] != "")	$querys.=", `desc".$i."`, `amount".$i."`";
				}
									
				$querys.=", `disparr`, `count_work`,`ot_reguler`,`ot_holiday`, `salary_perday`, 
						`ptkpbiayajbtbonus`, `pkpnormal`, `pph21normalannual`, `pph21npwp`, `bruto`, 
						`jhtdeduc`, `ptdarr`, `bpjs_plan`, `iuran_tht`) VALUES ('".$r['empid']."', '$name2', 
						'$leveltrk', '$pph21param', '$empsts', '".$r['deptid']."', '".$r['titleid']."', 
						'$datepicker', '$datepicker2', '$nmprocess', '$maritalsts', '$annual_income', 
						'$incometxth','$incometxnth', '$incomentx', '$deducbtx', '$decun', '$ptkpbiayajbt', 
						'$ptkpwpsendiri', '$ptkptunjangan', '$ptkptotal', '$pkp', '$pph21annual', '$pph21annual2', 
						'$pph21bonus', '$pph21monthly', '$pph21prev', '$pph21paid', '$pph21dec', '$descP', '$netto', 
						'$twork'";
				for ($i=1;$i<=3;$i++){
					$querys.=", '".$bankid[$i]."', '".$accnumber[$i]."', '".$accname[$i]."', 
							 '".$pertrans[$i]."', '".$transbank[$i]."'";
				}
					
				if (strtolower($idmoney) == "rp"){
					$querys.=", '".date("Y-m-d")."', '$username'";
				}else{
					$querys.=", '$kursvalue', '".date("Y-m-d")."', '$username'";
				}
				$ada_cuti_tahunan="";	
				for ($i=1; $i <= 50; $i++){
					if($desc[$i] != ""){
						
						if((strtolower($desc[$i])==("tunjangan cuti tahunan")) && ($amount[$i]<>0)){//Untuk perhitungan cuti besar jika tahun ini sudah mendapatkan cuti besar maka cuti tahunan tidak dapat
							$S="SELECT * FROM `tbempinfa` WHERE `empid`='".$r['empid']."'";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q);
							
							if(substr($D['leaveDateallw'],0,4)==substr($datepicker,0,4)){
								$amount[$i]=0;
							}else{
								$ada_cuti_tahunan=$i;
							}
						}//end 2018 - 03 -05 by azzli
						
						if(($ada_cuti_tahunan<>"") && (strtolower($desc[$i])==("tunjangan cuti besar")) && ($amount[$i]<>0)){ //jika ada nilai cuti besar yang bersamaan dengan cuti tahunan maka cuti tahunan dikosongkan
							$amount[$ada_cuti_tahunan]=0;
							// echo "masuk sini";
						}
						
						if($datepicker2>="2017-04-01" && $datepicker2<="2017-12-31"){//untuk perhitungan tunjangan jabatan untuk tahun 2017 terpaksa di hardcode, mulai april s/d des 2017 nilai sama sesuai diinput di other transaksi
							if(strtolower($desc[$i])==("tunjangan jabatan")){
								$S="select * FROM `tbpayothertranska` WHERE `dateprocess`='2017-04-23' and `empid`='".$r['empid']."'";
								$Q=sql_query($S);
								$D=sql_fetch_array($Q);
								for ($l=1; $l <= 35; $l++){
									if((strtolower($D["desc".$l])=="tunjangan jabatan") && (decrypt($D["amount".$l])<>0)){
										$amount[$i]=decrypt($D["amount".$l]);
									}
								}
							}
						
						}//end 2018 - 03 -05 by azzli
						
						
						$amount[$i]=(empty($amount[$i]))?0:$amount[$i];		
						$querys.=", '".$desc[$i]."', '".encrypt($amount[$i])."'";
						// $querys.=", '".$desc[$i]."', '".$amount[$i]."'";
					}
				}
				
				$brutopph=encrypt($brutopph);
				$jminus=encrypt($jminus);
				
				$querys.=", '$display', '$total_kerja', '$lembur_biasa', '$lembur_libur', '$salary_day', 
						 '$bjabatanbonus', '$pkpnormal', '$pph21monthlynormal', '$pph21npwp', '$brutopph', 
						 '$jminus', '$ptdarr', '$bpjs', '$thtIuran')";
				
				
				// echo $querys."<br/>";
				
				$return=sql_query($querys);
				if(sql_error($return)) $msg.=sql_error($return)."<br />";
				sql_free_result($return);
				$nd2=microtime(true);
				$tm+=($nd2 - $st2);
			}
			// Akhir manipulasi database	
		}	
	}
	
	sql_free_result($sql_p);
	if(sql_error($sql_p)) $msg.=sql_error($sql_p)."<br />";	
	$nd=microtime(true);
	
	/*echo "Get Count Work " . $tm2 . "<br />";
	echo "Cek Bonus THR " . $tm3 . "<br />";
	echo "Set Salary " . $tm4 . "<br />";
	echo "Set Change Attd " . $tm5 . "<br />";
	echo "Get Change Attd " . $tm6 . "<br />";
	echo "Get Status Tax " . $tm7 . "<br />";
	echo "Convert Currency " . $tm8 . "<br />";
	echo "Get Month Hire " . $tm9 . "<br />";
	echo "Get Compononent Process " . $tm10 . "<br />";
	//echo "Process denda late " . $tm11 . "<br />";
	echo "Process loan " . $tm12 . "<br />";
	echo "Process reimburse " . $tm13 . "<br />";
	echo "Process PPh21 " . $tm14 . "<br />";
	echo "Calculate OT weekday " . $tm15 . "<br />";
	echo "Calculate OT holiday " . $tm16 . "<br />";
	echo "Delete data payroll " . $tm17 . "<br />";
	echo "Proses data payroll " . ($nd - $st) . "<br />";*/	
	
	$akhir=microtime(true);
	$time=($akhir - $awal);
	
	$msg="Waktu proses " . $time . "<br />";