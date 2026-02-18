<?php
include "function_file/function_setsearch.php";
include "function_file/function_history.php";
include "function_file/function_cutoff.php";

set_time_limit(0);

// Action = 1 tidak perlu menghapus data history daily
function ExecuteData($strreport, $action=""){			
		global $empid;	global $firstname; global $companyid; global $divisionid; global $deptid; global $p;
		global $shiftid; global $groupid; global $chkpresent; global $chkabsent; global $chknotworking; 
		global $chkleave; global $keico_username; global $arrholiday; global $arrleave; global $intholiday;
		global $intleave; global $intshiftchange; global $arrshiftchange; global $intshift; global $arrshift;
		global $intrawdata;	global $arrrawdata;	global $intovertime; global $intschedule;
		global $arrschedule; global $shiftgroup;	global $intmonthlysheet; global $arrmonthlysheet; 
		global $datepicker; global $datepicker2; global $from_years; global $from_month;global $datenow; 
		global $from_date; global $to_years; global $to_month; global $to_date; global $otid; global $arrot;
		global $arrotr;global $strreport_param;global $datatitle; global $titleid; global $leaveemp; 
		global $dataempstsid;global $overtimeemp;global $rawdataemp; global $arrrawdataemp; global $titleid; 
		global $arrrawdataemptgl; global $tblhist; global $fieldhist; global $dataempresign; global $emp_resign; 
		global $scheduleemp;  global $bolschgroup; global $dataarrshift; global $dataarrshift1; global $dataarrshift2; 
		global $groupid; global $arrschedule1;global $arrlatepermita; global $arremplatepermita; global $arroutpermita; 
		global $arrrepermita; global $arrreempoutpermita; global $datareadot; global $emp_read_ot; global $companyids;
		global $arrrawdata;global $arrrawdataemptgl;global $arrrawdataemp;global $rawdataemp;global $histdaily;
		global $arrgroupsch;global $bolapusreport; global $posting; global $dtLock; global $arrQ; 	 
		global $arrN3; global $QN; global $QN2; global $QN3; global $arrHD; global $arrHM; global $arrN;  
		global $arrempoutpermita; global $countshift; global $shiftarr; global $arrfk; global $empstsid;
		global $data; global $fieldhist; global $titleid; global $arrN2; global $intcnt; global $histmonthly;
		global $ovt; global $reader; global $cut1; global $cut2; global $selEmpid; global $arrgetDataDay; global $hiredate_emp;
		
		// Set penampung query monthly sheet pertama kali 
		$arrN=1; // Variable nilai index sebuah array penampung query
		$arrN2=1; // Variable nilai index sebuah array penampung query history daily
		$arrN3=1; // Variable nilai index sebuah array penampung query history monthly
		$arrQ=array(); // Variable array penampung query
		$arrHD=array(); // Variable array penampung query history daily
		$arrHM=array(); // Variable array penampung query history monthly
		$QN=0; // Variable penjumlah data dalam satuan, Max data 1000
		$QN2=0; // Variable penjumlah data dalam satuan, Max data 1000 (history daily)
		$QN3=0; // Variable penjumlah data dalam satuan, Max data 1000 (history monthly)
		
		
		
		$strreport_param= $strreport;//definisi nama eksekusi data
		list($from_years, $from_month, $from_date) =explode("-", $datepicker);
		
		if(empty($from_years)) $from_years=$_POST['from_years'];
		if(empty($from_month)) $from_month=$_POST['from_month'];
		
		list($to_years, $to_month, $to_date) =explode("-", $datepicker2);		
		if(empty($to_years)) $to_years=$_POST['to_years'];
		if(empty($to_month)) $to_month=$_POST['to_month'];
	
		$dataemp= array();
		$datashift= array();
		$datagroup= array();
		$dataot=array();
		$arrot=array();
		$fromdate=$from_date;
		$todate=$to_date;
		$category=$_POST['category'];//baca kategori dari proses payroll

		//definisi report
		if($strreport == 'weekly'){//weekly
			//hapus dulu di tabel cutoff
			$sqlR="DELETE FROM `cutoff` WHERE `username`='$keico_username'";	
			$hasil=sql_query($sqlR);	
			sql_free_result($hasil);		
			if(sql_error($hasil)) echo sql_error($hasil)."<br />";
			
			$y =substr($datepicker, 0, 4);
			$m =substr($datepicker, 5, 2);
			$d =substr($datepicker, 8, 2);
			$datefrom = mktime(0,0,0,$m,$d,$y); //Gets Unix timestamp START DATE
			$dateend = mktime(0,0,0,$m,$d+6,$y); //Gets Unix timestamp END DATE		
			$difference = $dateend-$datefrom; //Calcuates Difference			
			$daysago = floor($difference /60/60/24); //Calculates Days Old		
			$datefrom = $datefrom - 86400;
			$datepicker2 = date("Y-m-d", $dateend);
			
			$sql="INSERT INTO `cutoff` (";
			
			for ($p=1;$p <=31;$p++){
				$sql.= "`day_".$p."`, ";
				$sql2.= "[day_".$p."], ";
			}//
			
			$sql.= "`username`) VALUES (";//
			
			for ($p=0;$p <=30;$p++){
				$today = date('d',$datefrom);	
				$arrindex[$p]=$today;//disimpan sebagai index
				if ($p != 0) { $datefrom = $datefrom + 86400; }
				$today = date('d',$datefrom);			
				$sql.= "'$today', ";		
			}//
			
			$sql.= "'$keico_username')";
			$RqueryR=sql_query($sql);
			sql_free_result($RqueryR);
			if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
			$from_date=$fromdate;
			$fromdate=$from_date;
			$todate=$to_date;				
			
			$to_years=substr($datepicker2, 0, 4);
			$to_month =substr($datepicker2, 5, 2);
			$to_date =substr($datepicker2, 8, 2);
		}else if($strreport == 'graphic'){//graphic
			$from_years = (strlen($_REQUEST['from_years'])==1)?"0".$_REQUEST['from_years']:$_REQUEST['from_years'];
			$from_month = (strlen($_REQUEST['from_month'])==1)?"0".$_REQUEST['from_month']:$_REQUEST['from_month'];
			$from_date = $cut1;
			
			$to_years = $from_years;
			$to_month = $from_month;
			$to_date = $cut2;
			
			$datepicker=date("Y-m-d",mktime(0,0,0,$from_month - 1,$cut1,$from_years)); 
			$datepicker2=date("Y-m-d",mktime(0,0,0,$from_month,$cut2,$from_years));
			
			$pecah_datepicker=explode("-",$datepicker);
			$pecah_datepicker2=explode("-",$datepicker2);
			
			$from_years=$pecah_datepicker[0];
			$from_month=$pecah_datepicker[1];
			$from_date=$pecah_datepicker[2];
			
			$to_years=$pecah_datepicker2[0];
			$to_month=$pecah_datepicker2[1];
			$to_date=$pecah_datepicker2[2];
		}	
		
		$sqlR="DELETE FROM `rpt_dailytsa` WHERE `username`='$keico_username'";	
		sql_query($sqlR);
			
		$sqlR="DELETE FROM `tbamonthlytsa` WHERE `username`='$keico_username'";
		sql_query($sqlR);
		
		$str="DELETE FROM `rep_sum_daily` WHERE `username`='$keico_username'";
		sql_query($str);
	
		// Buat table history
		createTempTable();
		
		//=========================================================================
		
		//===============================================PROSES PENGOLAHAN DATA=====================================================
		
		$WH="";// Set search filter
		$WH2="";
		if($empid != "")$WH.=" AND b.`empid`='$empid'";
		if($companyid != "")$WH.=" AND b.`companyid`='$companyid'";
		if($divisionid != "")$WH.=" AND b.`divisionid`='$divisionid'";
		if($deptid != "")$WH.=" AND b.`deptid`='$deptid'";
		if($titleid != "")$WH.=" AND b.`titleid`='$titleid'";			
		
		// Hapus data history yang ada didaily apabila rollback process dicentang
		$st=microtime(true);
		delHist($strreport, $WH);		
		$nd=microtime(true);		
		//=========================================================================
		
		$st=microtime(true);// Ambil data history 
		getHist($WH);
		$nd=microtime(true);
				
		$dtfrom=$from_years."-".$from_month."-".$from_date;
		$dtto=$to_years."-".$to_month."-".$to_date;

		$ovt=array();//load SPL overtime
		$query="SELECT a.`empid`, a.`hour_in`, a.`project`, a.`hour_out`, a.`startdate`, a.`cutbreak`, a.`usethistime` FROM 
				`tbaovertimea` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE a.`approved`='c' AND 
				a.`approved2`='c' AND (a.`startdate` BETWEEN '$datepicker' AND '$datepicker2'){$WH}";
		$sql=sql_query($query);		
		
		while($r=sql_fetch_array($sql)){
			$ovt[$r["empid"]][$r["startdate"]]=array("hour_in" => $r["hour_in"], "hour_out" => $r["hour_out"],
													 "cutbreak" => $r["cutbreak"], "project" => $r["project"] , "usethistime" => $r["usethistime"], 
													 "flags" => 1);	
		}
		$intholiday=0;//load holiday berdasarkan tanggal dan simpan di memory
		$arrHol=array();
		$calc=0;
		// $dtfrom=date("Y")."-01-01";
		$dtfrom=$from_years."-01-01";
		list($a, $b, $c)=explode("-", $dtfrom);
		$dateExp1_new=date("Y-m-d", mktime(0, 0, 0, $b, $c - 30, $a));
		$sqlR="SELECT `holidaydate`, `reoccurrence`, `calculation`, `descr` FROM `tbtholidaya` WHERE `holidaydate` 
			  BETWEEN '$dateExp1_new' AND '$dtto' ORDER BY `holidaydate` ASC";
			  
		$RqueryR=sql_query($sqlR);
		
		while ($r=sql_fetch_array($RqueryR)){ 			
			if ($r["calculation"] <= 1){
				$intholiday++;	
				$arrholiday[$intholiday]=array("holidaydate" => $r["holidaydate"], "reoccurrence" => $r["reoccurrence"],
											   "calculation" => $r["calculation"], "descr" => $r["descr"],
											   "index" => $intholiday);
				$arrHol[$intholiday]=$r["holidaydate"];
				
			} else {				
				$intd=0;
				
				for ($calc=1; $calc <= $r["calculation"]; $calc++){				
					$intholiday++;			
								
					$tgl = $r["holidaydate"];
					$newdate = strtotime('+' . $intd . ' day', strtotime($tgl));
					$newdate = date('Y-m-d', $newdate);	
					$arrHol[$intholiday]=$newdate;
					$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $r["reoccurrence"], 
												   "calculation" => $r["calculation"], "descr" => $r["descr"], 
												   "index" => $intholiday);		 
					 
					$intd++	;
				}//end for
			}//endif
		}//end while	 
		
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";			
		
		//load late permit		
		$intlate=0;		
		$query="SELECT `during`, `datet`, `empid`, `passaway`, `descr` FROM `tbalatepermita` WHERE 
				(`datet` BETWEEN '{$dtfrom}' AND '{$dtto}') AND `approved`='c' AND `approved2`='c'";
		$mys=sql_query($query);
		
		while($r=sql_fetch_array($mys)){
			$intlate++;
			$arrlatepermita[$intlate]=$r['datet'] . "^_^" . $r['empid'];
			$arremplatepermita[$intlate]=$r['during'] . "^_^" . $r['passaway'] . "^_^" . $r['descr'];
		}
		
		sql_free_result($mys);
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		$intout=0;//load out permit
		
		$query="SELECT a.`datet`, a.`empid`, a.`during`, a.`passaway`, a.`descr` FROM `tbaoutpermita` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dtfrom' AND 
				'$dtto') AND a.`approved`='c' AND a.`approved2`='c'{$WH}";
		
		$mys=sql_query($query);
		
		while($r=sql_fetch_array($mys)){
			$intout++;
			$arroutpermita[$intout]=$r['datet'] . "^_^" . $r['empid'];
			$arrempoutpermita[$intout]=$r['during'] . "^_^" . $r['passaway'] . "^_^" . $r['descr'];
		}			
		sql_free_result($mys);
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		//load re permit//
		$inttbareentrypera=0;
		
		$query="SELECT a.`datet`, a.`empid`, a.`during`, a.`approved`, a.`descr` FROM `tbareentrypera` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` between '$dtfrom' AND 
				'$dtto') AND a.`approved`='c' AND a.`approved2`='c'{$WH}";
	
		$mys=sql_query($query);
		
		while($r=sql_fetch_array($mys)){
			$intlate++;
			$arrrepermita[$inttbareentrypera]=$r['datet']."^_^".$r['empid'];
			$arrreempoutpermita[$inttbareentrypera]=$r['during']."^_^".$r['approved']."^_^".$r['descr'];
		}		
		sql_free_result($mys);
		
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		$intleave=0;//load leave berdasarkan tanggal dan simpan di memory		
	
		if($strreport == "weekly"){//Perhitungan Cuti untuk Weekly Report
			$sqlRPreleave="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
					INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE a.`approved`='c' AND a.`approved2`='c'{$WH} ORDER BY a.`empid` ASC, a.`datet` DESC";
			$RqueryRX=sql_query($sqlRPreleave);//Mencari cuti yang jumlah cuti nya melebihi 1 minggu.
			
			while($d=sql_fetch_array($RqueryRX)){
				$int2=0;
				$dtpre=$d['datet'];
				$ex_leave=explode(",",$d['leaveid']);
				$lvid=$ex_leave[0];
				$dm=substr($dtpre, 8, 2);
				$m=substr($dtpre, 5, 2);
				$y=substr($dtpre, 0, 4);
				
				$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
				$Q_LV=sql_query($S_LV);
				$D_LV=sql_fetch_array($Q_LV);
				$LV_HOLIDAY=$D_LV['holiday'];
				
				if ($d['during'] >= 1){
					$j=0;
				
					for($i=1; $i <= $d['during']; $i++){
						$j++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $dm + ($j - 1), $y));		
						$day=strtolower(date("D", strtotime($dt)));
						
						// if(($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0 ) && (strtolower($lvid) <> "spd")){ //For SPD Leave Holiday is counted
						if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){
							$i--;
							$int2++;
						} else {
							$int2++;
						}
					}
				}
			
				list($a,$b,$c)=explode("-",$dtpre);
				
				$tmbhdate=date("Y-m-d", mktime(0, 0, 0, $b, $c + $int2, $a));
				
				if($dtfrom <= $tmbhdate){
					$dtf=$dtpre;
				}else{
					$dtf=$dtfrom;
				}
				
				$sqlR="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
						INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dtf' AND '$dtto') 
						AND a.`approved`='c' AND a.`approved2`='c'{$WH} ORDER BY a.`empid` ASC, a.`datet` DESC";
				// echo $sqlR."<br/>";
				$RqueryR=sql_query($sqlR);	
				// $int=0;
				while ($r=sql_fetch_array($RqueryR)){
					// $int=0; 
					$d=substr($r["datet"], 8, 2);
					$m=substr($r["datet"], 5, 2);
					$y=substr($r["datet"], 0, 4);
						
					$value=$r['workday'] . "^_^" . $r['leaveid'] . "^_^" . $r['descr'];
					$ex_leave=explode(",",$r['leaveid']);
					$lvid=$ex_leave[0];
					$lvholiday=$r['holiday'];
					
					$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
					$Q_LV=sql_query($S_LV);
					$D_LV=sql_fetch_array($Q_LV);
					$LV_HOLIDAY=$D_LV['holiday'];
					
					if ($r['during'] >= 1){
						$j=0;
						
						for($i=1; $i <= $r['during']; $i++){
							$j++;
							$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d + ($j - 1), $y));		
							$day=strtolower(date("D", strtotime($dt)));
							
							// if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0) && (strtolower($lvid) <> "spd")) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){ //For SPD Leave Holiday is counted
							if((($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){ //For SPD Leave Holiday is counted
							// if($day =="sun" || $day == "sat" || array_search($dt, $arrHol) > 0){	
								$i--; 
							} else {
								$int++;	
								$arrleave[$int]=$r['empid'] . "^_^" . $dt;
								$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
							}
						}
					}else{
						$int++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));		
						$arrleave[$int]=$r['empid'] . "^_^" . $dt;
						$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
					}
				}//end while'
			}
		}else{
			// $dtfrom="2019-12-01";
			
			list($a, $b, $c)=explode("-", $dtfrom);
			$dateExp1_new=date("Y-m-d", mktime(0, 0, 0, $b, $c - 30, $a));
			// echo "372 =>".$dateExp1_new."<br/>";
			
			$sqlR="SELECT a.`datet`, a.`empid`, a.`during`, a.`workday`, a.`leaveid`, a.`descr` FROM `tbaleavea` a 
				INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (a.`datet` BETWEEN '$dateExp1_new' AND '$dtto') 
				AND a.`approved`='c' AND a.`approved2`='c'{$WH} ORDER BY `datet` ASC";
			// echo $sqlR."<br/>";
			$RqueryR=sql_query($sqlR);
			// echo $sqlR;
			
			// print_r($arrHol)."<br/>";
			
			while ($r=sql_fetch_array($RqueryR)){ 
				$d=substr($r["datet"], 8, 2);
				$m=substr($r["datet"], 5, 2);
				$y=substr($r["datet"], 0, 4);
					
				$value=$r['workday'] . "^_^" . $r['leaveid'] . "^_^" . $r['descr'];
				$ex_leave=explode(",",$r['leaveid']);
				$lvid=$ex_leave[0];
				
				$S_LV="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
				$Q_LV=sql_query($S_LV);
				$D_LV=sql_fetch_array($Q_LV);
				$LV_HOLIDAY=$D_LV['holiday'];
			
				if ($r['during']>=1){
					$j=0;
					
					for($i=1; $i <= $r['during']; $i++){
						$j++;
						$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d + ($j - 1), $y));		
						$day=strtolower(date("D", strtotime($dt)));
						
						// if($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0){
						if((($day ==	"sun" || $day == "sat" || array_search($dt, $arrHol) > 0)) && ($LV_HOLIDAY==0 || $LV_HOLIDAY==NULL || $LV_HOLIDAY=="" )){
							$i--;
						} else {
							$int++;								
							// echo $arrleave[$int] . "^_^" . $value."--".$dt."<br/>";
							$arrleave[$int]=$r['empid'] . "^_^" . $dt;
							$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
						}
					}
				}else{
					$int++;
					
					$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));		
							
					$arrleave[$int]=$r['empid'] . "^_^" . $dt;
					$leaveemp[$int]=$arrleave[$int] . "^_^" . $value;
				}
			}//end while'
		}
		
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		//load schedule berdasarkan tanggal dan simpan di memory	
		$int=0;
				
		list($Y, $m, $d)=explode("-", $datepicker);
		$dtpck1=$Y . "-" . $m . "-01";
		
		list($Y, $m, $d)=explode("-", $datepicker2);
		$dtpck2=$Y . "-" . $m . "-01";
			  
		$sqlR="SELECT DISTINCT(`groupid`) AS `id`, `tbashfscha`.* FROM `tbashfscha` ORDER BY `datet` DESC";
		$RqueryR=sql_query($sqlR);	
		
		while ($r=sql_fetch_array($RqueryR)){//search_group_schedule($data['groupid'],$data['datet']);
			if ($bolschgroup == 0){		  				
				$int++;		
			  
				$arrschedule[$int]=$r['groupid'];	
				$arrschedule1[$int]=$r['groupid']."^_^".$r['datet']."^_^".$r['flagcopy'];			  
				$scheduleemp[$int]=$arrschedule1[$int];
			  
				for ($i=1; $i <= 31; $i++){
					$idx= sprintf("%02d", $i);
					$scheduleemp[$int].="^_^" . $r['d_' . $idx];
				}
			  
				$dataarrshift[$int]=$r['shift1'];			
				$dataarrshift1[$int]=$r['shift2'];
				$dataarrshift2[$int]=$r['shift3'];
				$countshift[$int]=$r['countshift'] - 1;
			}
		}//end while		
		
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		$intshift=0;//load shift	
		$sqlR="SELECT `shiftgroup`, `shiftname`, `shiftday`, `shiftworkname`, `shiftworktype`, `shiftin`, 
				`shiftout`, `shifttoleransi`, `shiftearlyin`, `shiftmaxout`, `shiftfkin`, `shiftfkout`, 
				`shiftcutbreak`, `shiftffwh`, `daylimit` FROM `tbtshifta`";
		$RqueryR=sql_query($sqlR);	
		
		while($r=sql_fetch_array($RqueryR)){ 
			$intshift++;
			$arrshift[$intshift]=array("shiftgroup" => $r['shiftgroup'], "shiftname" => $r['shiftname'], 
									   "shiftday" => $r["shiftday"], "shiftworkname" => $r['shiftworkname'], 
									   "shiftworktype" => $r['shiftworktype'], "shiftin" => $r['shiftin'], 
									   "shiftout" => $r['shiftout'], "shifttoleransi" => $r['shifttoleransi'], 
									   "shiftearlyin" => $r['shiftearlyin'], "shiftmaxout" => $r['shiftmaxout'], 
									   "shiftfkin" => $r['shiftfkin'], "shiftfkout" => $r['shiftfkout'], 
									   "shiftcutbreak" => $r['shiftcutbreak'], "shiftffwh" => $r['shiftffwh'], 
									   "daylimit" => $r['daylimit']);		
				
			$shiftarr[$r["shiftgroup"]]=$r["shiftworkname"];		
		}//end while
		sql_free_result($RqueryR);
		
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		//baca function key		
		$sqlR="SELECT * FROM `tbtfka`";
		$RqueryR=sql_query($sqlR);
		$r=sql_fetch_array($RqueryR);
		
		if ($r){
			for ($int=0; $int <= 39; $int++){				
				$arrfk['fk' . $int]=$r['fk' . $int] ;
			}
		}
		
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		//=====================================================================================================		
		// echo "Dept =>".$deptid."<br/>";
		$deptid=str_replace("-amp-","&",$deptid);
		$search=searchData($empid, $companyids, $divisionid, $deptid, $titleid);//filter user sesuai dengan object2 yang dipilih dan disimpan dalam array
		
		/*$sql_Statement=" (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00') AND 
						(`hiredate` <= '$datepicker' AND `hiredate` <> '') AND (`empstsid` 
						<> '3,Not Active')";*/
		
		$sql_Statement=" (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00')  AND (`empstsid` 
						<> '3,Not Active')";
						
		$sql_Statement2=" (`resigndate` > '$datepicker' OR `resigndate` IS Null) AND 
						(`hiredate` < '$datepicker' AND `hiredate` IS NOT Null) AND (`empstsid` 
						<> '3,Not Active')";
						
		if ($category!=""){$sql_Statement.=" AND `empcatid` ='$category'";}//pembacaan kategory payroll
		if ($category!=""){$sql_Statement2.=" AND `empcatid` ='$category'";}
		
		if (!empty($search)){
			$sqlR="SELECT * FROM `tbempinfa` WHERE ".$search." AND ".$sql_Statement;
			$sqlR2="SELECT * FROM [dbo].[tbempinfa] WHERE ".$search." AND ".$sql_Statement2;
		}else{
			$sqlR="SELECT * FROM `tbempinfa` WHERE ".$sql_Statement;
			$sqlR2="SELECT * FROM [dbo].[tbempinfa] WHERE ".$sql_Statement2;
		}
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server") $sqlR2=convert_query($sqlR2, 1); else $sqlR2="";

		$intcnt=0;		
		$nt=0;	
		$nt2=0;
		$start=microtime(true);
		$RqueryR=sql_query($sqlR, $sqlR2);	
		// echo $sqlR;
		// echo $sqlR;
		while($data=sql_fetch_array($RqueryR)){			
			$int++;
			
			if($selEmpid != "") $selEmpid.=", ";
			$selEmpid.="'".$data['empid']."'";
			
			$reader=$data["readertype"];
			$hiredate_emp=$data['hiredate'];
			$st=microtime(true);
			
			SumMonthly();
			// echo "Masuk";
			$nd=microtime(true);
			$nt+=($nd - $st);
			
			$st=microtime(true);
			$empid=$data["empid"];
			
			monthlytimesheet();		
			
			$nd=microtime(true);
			$nt2+=($nd - $st);
		}//end while
		
		sql_free_result($RqueryR);	
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
		$end=microtime(true);
		
		if($selEmpid == "") $selEmpid="''";
		
		// Insert history daily
		$start=microtime(true);
		insHDaily();
		$end=microtime(true);
	
		// Insert history monthly
		$start=microtime(true);
		insHMonthly();
		$end=microtime(true);
		
		// Insert daily and monthly 
		$start=microtime(true);
		insAttd();
		$end=microtime(true);

		if($strreport == "payroll" || $strreport == "graphic" || $strreport == "weekly" || $strreport== "recap"){
			$start=microtime(true);		
			
			// Kalkulasi data absensi dan insert data kalkulasi
			getDataDay(); 
				
			$end=microtime(true);	
		}
		
		$start=microtime(true);
		delTextBulk();
		$end=microtime(true);
}//end function 

function monthlytimesheet(){
	global $chkpresent; global $chkabsent; global $chknotworking; global $keico_username; global $boladatanggal; 
	global $chkleave; global $bolschedule; global $empid; global $datenow; global $datadatem; global $shiftfkin;
	global $shiftid; global $groupid; global $shiftout; global $shiftin; global $shiftearlyin; global $intleave;
	global $shifttoleransi; global $shiftmaxout; global $shiftfkout; global $shiftcutbreak_b; global $shiftffwh; 
	global $shiftcutbreak; global $leaveid; global $work_day; global $descr; global $timein; global $intholiday;
	global $timeout; global $otid; global $arrshift; global $intrawdata; global $arrrawdata; global $shiftgroup;
	global $strlate; global $strworking; global $to_date; global $strbreak; global $shiftbreakin; global $arrot;
	global $shiftbreakout; global $intshift; global $bolmonthlysheet; global $hourbreakout; global $histmonthly;
	global $intmonthlysheet; global $arrmonthlysheet; global $strovertimehour; global $from_years; global $arrQ;
	global $normalhour; global $datarecord; global $from_month; global $from_date; global $to_years; global $QN;
	global $to_month; global $arrHD; global $datepicker; global $arrgroupsch; global $datepicker2; global $arrN;
	global $hourbreakin; global $bolshiftchange;  global $bolschedule; global $strreport_param; global $titleid;
	global $tglout; global $tglin; global $emp_resign; global $arrrawdataemp; global $datadatem; global $spl_in; 
	global $daysago; global $spl_out; global $rawdataemp; global $strworking; global $totalbreak; global $arrN2;
	global $intcnt;	global $histdaily; global $dtLock; global $intloop; global $arrN3; global $QN2; global $QN3; 	
	global $arrHM; global $reader; global $latebreak; global $hiredate_emp; global $projectname;
	
	//============================================================================
	// By Rahim Pulungan
	// Pengertian variable penampung bulk data / multiple insert
	// Data Daily, Monthly, Hist Monthly selalu kosong
	// Apabila pada tanggal diproses terdapat data dalam Hist Daily maka tidak perlu diproses
	// Setiap akhir proses akan dimasukan kedalam variable array untuk dijadikan satu variable
	//     yang dibuat untuk diproses kedalam database. (tidak diproses satu-satu)
	//============================================================================
	
	$cekMonth=0;
	$datadatem=array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
	$pdatem=0;	
	$yr=""; // Variable penampung nilai berupa tahun
	
	$DAILY=""; // Variable Query penampung untuk daily
	$MONTHLY=""; // Variable Query penampung untuk monthly
	$DAILYHIST=""; // Variable Query penampung untuk history daily
	$MONTHLYHIST=""; // Variable Query penampung untuk history monthly
	
	$cdt1=array();
	$cdt2=array();
	$query="SELECT * FROM `tbaotherleavea` WHERE `empid`='$empid' ORDER BY `datefr` DESC";
	$mysql=sql_query($query);
	
	while($rdata=sql_fetch_array($mysql)){
		if($datepicker >= $rdata["datefr"] && $datepicker <= $rdata["datetl"] ||
			$datepicker2 >= $rdata["datefr"] && $datepicker2 <= $rdata["datetl"]){
			$cdt1[]=$rdata["datefr"];
			$cdt2[]= $rdata["datetl"];
		}
	}
	
	$a = $from_date; $b = $from_month; $c = $from_years;// Set variable tanggal yang di pilih oleh user
	$d = $to_date; $e = $to_month; $f = $to_years;
	
	$datefrom = mktime(0, 0, 0, $b, $a, $c); //Gets Unix timestamp START DATE
	
	
	$dateend = mktime(0, 0, 0, $e, $d, $f);//Gets Unix timestamp END DATE	
	
	
	$difference = $dateend-$datefrom;//Calcuates Difference		
	
		
	$daysago = floor($difference / 86400);//Calculates Days Old
	
	$g=0;
	for ($p=0;$p <=$daysago;$p++){
		$QN++; // Merupakan query Number penampung nilai array
		$g++;
		
		if ($p != 0) $datefrom += 86400; 
		
		$datenow=date('Y-m-d', $datefrom);
		
		
		// echo $datenow.">=".$hiredate_emp."<br/>";
		if($datenow>=$hiredate_emp){
			// echo "ss"."<br/>";
		
		// Menset var array tahun untuk pertama kali
		if($yr == ""){
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		
		if($yr != substr($datenow, 0, 4)){// Memasukan query yang sudah di set kedalam memory lalu mengosongkan kembali variable bersangkutan
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		if($histdaily[$empid][$datenow]["date"] != $datenow){			
			$datadatem    = array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
			$leaveid=''; $timein=''; $timeout=''; $projectid=''; $normalhour=''; $remark=''; $descr='';
			$strlate=''; $strworking=''; $work_day=''; $normalhour=''; $strovertimehour=''; $pdatem=0;	
			$boladatanggal=0;
		
			//if($histdaily[$empid][$datenow]["flags"] === true) $boladatanggal=1;
		
			if ($boladatanggal==0){
				$bolmonthlysheet=0;	
				$groupid=$arrgroupsch[$datenow];
				
				//baca holiday
				holiday($datenow);
							
				//baca data raw
				rawdata($datenow);
				if($datenow=="2017-11-25"){
			// echo "Masuk Sini";
			// echo "Datenow =>".$datenow."<br/>";
			// echo "Timein raw =>".$timein."<br/>";
			// echo "Timeout raw =>".$timeout."<br/>";
			}
				//baca leave
				leave($datenow);
				wfo($datenow);
				//baca overtime
				list($jam, $menit) = explode(":", ($strovertimehour));			
				$menit=(int)(empty($menit))? "00": $menit / 60;
				$jam=(int)((empty($jam))? "00": $jam);
				$totalot=($strovertimehour);
				
				$timein1=''; $timeout1='';
			
				if ($p==0){//khusus pas untuk yang cutt off
					if ($timein=="" && $timeout==""){
						$fnd=$arrrawdataemp[$empid][$datenow];//cek ada in apa tidak
						
						if ($fnd != 0){
							$fnd=$arrrawdataemp[$empid][$datenow];	
							
							if ($fnd == 30){
								$bacaraw=@explode("^_^", $rawdataemp[$fnd]);	
								$timein="00:00";
								$timeout=$bacaraw[2];
								
								list($y, $m, $d)=explode("-", $tglin);
								list($h, $i)=explode(":", $timein);
								list($h2, $i2)=explode(":", $timeout);
								
								$strworkin=mktime(intval($h), intval($i), 0, intval($m), intval($d), intval($y));
								$strworkout=mktime(intval($h2), intval($i2), 0, intval($m), intval($d), intval($y));
								$strworking=date("H:i", mktime(0, (($strworkout-$strworkin) / 60), 0, 0, 0, 0));
								$descr.=($descr == "")? " : Present": $descr;
							}
						}
					}
				}
			
				//============================================
				if ($emp_resign <= $datenow){//// Apabila tanggal resign karyawan dari tanggal yang diproses	
					$timein="";
					$timeout="";
					$normalhour='00:00';
					$strworking='00:00';
					$descr.=' : Resign';
				}
				//============================================
				
				if(is_array($cdt1)){
					for($no=0; $no < count($cdt1); $no++){
						if($cdt1[$no] <= $datenow && $cdt2[$no] >= $datenow){
							$descr='Other Leave no in company';
						}
					}	
				}
				
				$timein=(is_null($timein))? "": $timein;
				$timeout=(is_null($timeout))? "": $timeout;
						
				if ($tglin != '' and $tglout != ''){
					list($years, $months, $days)=explode("-", $datenow);
					
					$timein = substr($timein, 0,5);
					$timeout = substr($timeout, 0,5);
					
					// Hitung jumlah overtime perLevel jam
					//============================================
					$arrot=array();
					if(floatval($totalot) > 0 && !is_null($totalot)) 
						calc_overtime($otid, $totalot, $work_day);
					//============================================
					
					$strlate=(is_null($strlate) || trim($strlate) == "")? '00:00': $strlate;
					$strworking=(is_null($strworking) || trim($strworking) == "")? '00:00': $strworking;
					$normalhour=(is_null($normalhour) || trim($normalhour) == "")? '00:00': $normalhour;
					$totalot=floatval($totalot);
					$descr=($descr == "")? "Record Not Found": $descr;
					
					//Penambahan keterangan Project Name overtime 2020 maret 03
					if($projectname<>""){
						$descr.=" (OT Project : ".$projectname.")";
					}
					//
					
					for($h=1; $h <= 4; $h++){
						$arrot[$h]=(is_null($arrot[$h]))? 0: $arrot[$h];
					}
					
					
					$script="'$empid', '$datenow', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$hourbreakout', '".trim($hourbreakin)."', '".trim($strlate)."', '".trim($latebreak)."', '".trim($strworking)."', ";
					$script.="'$projectid', '".$normalhour."', '$spl_in', '$spl_out', '$arrot[1]', '$arrot[2]', '$arrot[3]', ";
					$script.="'$arrot[4]', '$totalot', '$tglout', '".intval($work_day)."', '$totalbreak', '".trim($descr)."'";
					
					$DAILY="('$keico_username', {$script})";
						
					$DAILYHIST="({$script}, '0')";
			
					$script="'$empid', '$datenow', 'c', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$tglout', '$projectid', '$normalhour', '$totalot', '".trim($descr)."', '".intval($work_day)."', ";
					$script.="'$totalbreak', '".trim($strlate)."', ''";							
										
					$MONTHLY="('$keico_username', {$script})";
					
					$MONTHLYHIST="({$script}, '0')";
				}
			}
		}else{
			$DAILY="('$keico_username', ". $histdaily[$empid][$datenow]["query"] . ")";
			
			if($empid <> $GLOBALS['tmpempid']){
				$GLOBALS['tmpempid']=$empid;
				$GLOBALS['countemp']++;
			}
			
			$MONTHLY="('$keico_username', ".$histmonthly[$empid][$datenow]["query"].")";
				
			$MONTHLYHIST="(".$histmonthly[$empid][$datenow]["query"].", '1')";
		}
		
		if($QN == 1001){
			$QN=1; // Mengembalikan nilai Query Number menjadi normal kembali
			$arrN++;
		}
		
		if($DAILYHIST != ""){
			$QN2++;
			
			if($QN2== 1001){
				$QN2=1;
				$arrN2++;
			}
			
			$arrHD[$yr][$arrN2][$QN2]=$DAILYHIST;
		}		
		
		if($MONTHLYHIST != ""){	
			$QN3++;	
				
			if($QN3== 1001){
				$QN3=1;
				$arrN3++;
			}
			$arrHM[$yr][$arrN3][$QN3]=$MONTHLYHIST;
		}	
		$arrQ[$arrN][$QN]["daily"]=$DAILY;
		$arrQ[$arrN][$QN]["monthly"]=$MONTHLY;
		
		}
	}	
}//end function

function searchdatem($datenow){
	global $boladatanggal; global $datadatem ; global $datenow;
	
	for ($i=1; $i <= 32; $i++){
		if ($datenow == $datadatem[$i]){ 
			$boladatanggal=0;	
			break;
		}
	}//end for
}//end function

function rawdata($datenow){
	global $datenow; global $groupid; global $shiftgroup; global $empid; global $timein; global $intrawdata;  
	global $datarecord; global $adadatarecord; global $intshift; global $arrshift; global $arrempoutpermita; 
	global $shiftin; global $shiftout; global $shifttoleransi; global $arrrawdataemptgl; global $arrrawdata;
	global $shiftearlyin; global $shiftmaxout; global $shiftfkin; global $shiftfkout; global $shiftcutbreak; 
	global $titleid; global $descr; global $shiftid; global $strlate; global $shiftbreakin; global $timeout; 
	global $shiftcutbreak_b; global $normalhour; global $bolschedule; global $strovertimehour; global $intr; 
	global $overtimein;	global $overtimeout; global $overtimecutbreak; global $overtimeffwh; global $spl_in; 
	global $work_day; global $hourbreakout; global $hourbreakin; global $totalbreak; global $bolshiftchange; 
	global $bolschedule; global $tglout; global $tglin; global $empstsid; global $strbreak; global $spl_out; 
	global $overtimeemp; global $shiftffwh; global $arrrawdataemp; global $datatitle; global $arroutpermita; 
	global $strworking; global $rawdataemp; global $shiftbreakout; global $normalhour; global $arrrepermita; 
	global $arrlatepermita; global $daymaxlimit; global $arrgroupsch; global $datadatem; 
	global $arremplatepermita; global $arrreempoutpermita; global $reader; global $arrholiday; global $latebreak; 
	//============================================================================
	// By Rahim Pulungan
	// Pengertian variable penampung raw data
	// Semua penampung raw data di buat didalam fungsi sumMonthly
	// $arrrawdata berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	//        time, fk, nodeid, dan flag		
	// $arrrawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai fk
	// $arrrawdataemptgl berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai 1
	// $rawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	//        time, fk, nodeid, dan flag		
	//============================================================================
	// print_r($arrrawdataemp);
	// echo "<br/>";
	// echo "masuk sini";
	
	$adadatarecord=0; $hourbreakout=""; $hourbreakin=""; $totalbreak=""; $timein=""; $timeout=""; $shiftid=""; 
	$jam_isti=""; $spl_in=''; $spl_out=''; $latebreak="";
	
	//cek ada tggl nya gak	
	//antisipasi jika tanggalnya > 1	
	$index=0;
	$rd=$rawdataemp[$empid][$datenow];
	// print_r($rd);
	// echo "<br/>";
	if(is_array($rd)){
		for($i=0; $i < count($rd); $i++){
			$bacaraw=@explode("^_^", $rd[$i]);
			$mode=intval($bacaraw[4]);
			
			
			if($bacaraw[1] == '30' && (($reader==1 && ($mode == 4 || $mode==12))/*FP*/ || 
			  ($reader==2 && $mode == 2)/*CD*/ || ($reader==3 && $mode == 2) /*CD & FP*/|| 
			  ($reader==3 && ($mode == 4 || $mode==12))/*CD & FP*/ || ($mode == 0 || $mode == 1)/*Manual*/)) $index++;
					
			if ($bacaraw[1] != '30' && (($reader==1 && ($mode == 4  || $mode==12))/*FP*/ || 
			  ($reader==2 && $mode == 2)/*CD*/ || ($reader==3 && $mode == 2) /*CD & FP*/|| 
			  ($reader==3 && ($mode == 4 || $mode==12))/*CD & FP*/ || ($mode == 0 || $mode == 1)/*Manual*/)){
				$index--;
				break;
			}
		}
	}	
	
	// echo "926 =>".$index."<br/>";
	
	// Apabila nilai index tidak bernilai kosong
	if ($index != 0){
		// Apabila group shift bukan drvier maka lihat fk data mesin karyawan tersebut
		if (strtolower($shiftgroup) != 'driver'){			
			// Dapatkan nilai fk dari variable array raw data
			$index=$arrrawdataemp[$empid][$datenow][$index];		
		}
		
		// Apabila index bernilai 0 atau group shift bernilai driver
		if($index == 0 || (strtolower($shiftgroup) == 'driver')){
			// Ambil data dari variable array raw data dengan index yang sudah ditentukan
			$bacaraw=@explode("^_^", $rd[$index]); 
			
			// Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver	
			if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){							
				$adadatarecord++;
				
				// Cari schedule code berdasarkan shift dengan tanggal yang ditentukan
				schedule($datenow);	
				  
				// Set variable berisikan data raw berupa waktu
				$timeraw=$bacaraw[0];		
				
				// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
				shift($datenow);
				
				// Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
				// Nilai awal variable daymaxlimit berada dalam fungsi shift
				if ($daymaxlimit == 0) $daymaxlimit=1;
				
				// Pecah tanggal
				list($a, $b, $c)=explode("-", $datenow);
				
				// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
				$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
				
				// Set nilai awal variable timein dan timeout menjadi blank 		  
				$timein=''; $timeout='';
						//echo $empid.",". $datenow.",". $tglses.",". $timeraw."<br>";
				// Proses absence untuk mendapatka waktu masuk dan waktu keluar
				def_inout($empid, $datenow, $tglses, $timeraw);
				 
			 	// Apabila in dan outnya sudah didefinisikan	
				if ($timein != ''){ //Hitung late		
					//=============================================================================
					// Pecah waktu variable timein
					list($a, $b)=explode(":", $timein);
					$mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// Pecah waktu variable shiftin
					list($a, $b)=explode(":", $shiftin);
					$mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);
				  
					if ($work_day == '0'){// Apabila variable waktu timein lebih besar dari waktu shiftin
						if ($mkin > $mksin){ // Hitung selisih waktu dari variable timein dengan shiftin
							$strlate=selisih($shiftin, $timein);
							// Perbandingan late toleransi	
							//==================================================
							// Pecah variable waktu strlate
							list($a, $b) = explode(":", $strlate);		
							// Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
							// maka set variable strlate menjadi '00:00'//
							
							/*if (intval(substr($a * 60 + $b, -2, 2)) <= intval($shifttoleransi)) 
								$strlate="00:00";*/
							
							$lt=intval($a * 60 + $b);
							if (intval(substr($lt, 0, strlen($lt))) <= intval($shifttoleransi)) 
								$strlate="00:00";// Apabila nilai variable strlate tidak sama '00:00' atau '' 
							
							if ($strlate != '00:00' || $strlate != ''){// Baca late permit
								if ($arrlatepermita != ''){// Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
									$index=array_search($datenow . "^_^" . $empid, $arrlatepermita);		
									
									if ($index){// Apabila variable index bernilai
										// Pecah variable array arremplatepermita dengan key index yang sudah
										// ditentukan sebelumnya// 
									
										list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);
										
										if (strtolower($b) == 'c'){// Apabila hasil pemecahan dengan index 1 bernilai c
										  	$strlate="00:00";
										  	$descr="LP :" . $c . "->";
										}else{
											list($hlt,$mlt)=explode(":",$a);
											list($hslt,$mslt)=explode(":",$strlate);
											
											$rslt=($hlt * 60) + $mlt;
											$rslt2=($hslt * 60) + $mslt;
											$rs=$rslt2 - $rslt;
											
											if($rs <= 0){
												$strlate="00:00";
											}else{
												$strlate=gmdate("H:i",intval($rs) * 60) ;
											}
											
											// $strlate=selisih($strlate, $a);	
											
										  	$descr="LP " . $c . "->";
										}
									}							
								}
							}//==================================================
						}else{
							$strlate="00:00";
						}
					}else{
						$strlate="00:00";
					}//=============================================================================
					
					//baca early out untuk ganti timeout
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
						
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";						  	  
						}
					}
					
					$strworkin=strtotime($tglin . " " . $timein);
					$strworkout=strtotime($tglout . " " . $timeout);
					$diff = intval($strworkout) - intval($strworkin);                 
					$diffday = intval(floor($diff / 86400));
					$modday = ($diff % 86400);
					$diffhour = intval(floor($modday / 3600));
					$diffminute = intval(floor(($modday % 3600) / 60));
					$diffsecond = ($modday % 60);
					  
					if ($diffday >= 1) $diff_day=24 * $diffday;
					  
					$strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
					
					//baca reeentry permit yg berpengaruh terhadap jumlah work//		
					if (is_array($arrreempoutpermita)){
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						
						//if ($index != ""){//
						
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							$strworking=selisih($strworking, $repermit[0]);	
							$descr="RP :" . $repermit[2] . "->";		
							
						//}						  
					}
					
					if ($shiftcutbreak_b == 'c'){//hitung break	
						$shiftbreakout=$shiftbreakout;
						$shiftbreakin=$shiftbreakin;
						$strbreak=selisih($shiftbreakout, $shiftbreakin);						
						$strworking=selisih($strworking, $strbreak);
					}else{
						$shiftbreakout='';
						$shiftbreakin='';
					}//endif
												
					list($h, $i)=explode(":", $hourbreakout);//hitung break function
					$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					list($h, $i)=explode(":", $hourbreakin);
					$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					$latebreak=selisih($shiftbreakout, $hourbreakin);
					$totalbreak=selisih($hourbreakin, $hourbreakout);
		 
					list($h ,$i)=explode(':', $strworking);	//hitung overtime	
					$work=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					list($h ,$i)=explode(':', $normalhour);	
					$normal=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					if ($work > $normal){//baca overtime leter /spl	
						readovertime();					
					}else{//baca overtime letter
						readovertime();
					}//endif
					
					
				}else{			
					schedule($datenow);
					readovertime();		
				}//endif
				  
				if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
					$tglout=$datenow;
					$descr.=" Data Not Complete";		  
				}elseif ($timein!='' and $timeout!=''){
					if ($work_day == '0'){
						$descr.=" Present";		
					}else if ($work_day == '1'){
						if (strtolower($shiftgroup)=='driver'){
							if ($timein=='') $timein="08:00";
							if ($timeout=='') $timeout="17:00";
						}				
						
						$descr.=" Current Holiday : Present";			
					}else if ($work_day == '2' && $work_day <> '1'){	
						if (strtolower($shiftgroup) == 'driver'){
							if ($timein == '') $timein="08:00";
							if ($timeout == '') $timeout="17:00";
						}
						$descr.=" : Present";			
					}
					
				}//endif	
		   	}
		}
    }elseif($index == 0){//Jika hanya ada satu data raw data di manual input// Ambil data dari variable array raw data dengan index yang sudah ditentukan
			$bacaraw=@explode("^_^", $rd[$index]); 
			
			// Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver	
			if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){			
				$adadatarecord++;
				
				schedule($datenow);	// Cari schedule code berdasarkan shift dengan tanggal yang ditentukan
				  
				$timeraw=$bacaraw[0];// Set variable berisikan data raw berupa waktu
				
				shift($datenow);// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
				
				// Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
				// Nilai awal variable daymaxlimit berada dalam fungsi shift
				if ($daymaxlimit == 0) $daymaxlimit=1;
				
				// Pecah tanggal
				list($a, $b, $c)=explode("-", $datenow);
				
				// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
				$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
				
				// Set nilai awal variable timein dan timeout menjadi blank 		  
				$timein=''; $timeout='';
						
				def_inout($empid, $datenow, $tglses, $timeraw);// Proses absence untuk mendapatka waktu masuk dan waktu keluar
				
			 	if ($timein != '' and $timeout != ''){ 	// Apabila in dan outnya sudah didefinisikan
					//Hitung late					
					//=============================================================================
					// Pecah waktu variable timein
					list($a, $b)=explode(":", $timein);
					$mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// Pecah waktu variable shiftin
					list($a, $b)=explode(":", $shiftin);
					$mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);
				  
					if ($work_day == '0'){
						// Apabila variable waktu timein lebih besar dari waktu shiftin
						if ($mkin > $mksin){ 
							// Hitung selisih waktu dari variable timein dengan shiftin
							$strlate=selisih($shiftin, $timein);
							
							// Perbandingan late toleransi	
							//==================================================
							// Pecah variable waktu strlate
							list($a, $b) = explode(":", $strlate);		
							
							// Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
							// maka set variable strlate menjadi '00:00'
							if (substr($a * 60 + $b, -2, 2) <= $shifttoleransi) 
								$strlate="00:00";	
							
							// Apabila nilai variable strlate tidak sama '00:00' atau '' 
							if ($strlate != '00:00' || $strlate != ''){
								// Baca late permit
								if ($arrlatepermita != ''){
									// Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
									$index=array_search($datenow . "^_^" . $empid, $arrlatepermita);		
									
									// Apabila variable index bernilai						  									
									if ($index){						
										// Pecah variable array arremplatepermita dengan key index yang sudah
										// ditentukan sebelumnya
										list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);
										
										// Apabila hasil pemecahan dengan index 1 bernilai c
										if (strtolower($b) == 'c'){
										  	$strlate="00:00";
										  	$descr="LP :" . $c . "->";
										}else{										
										  	$strlate=selisih($strlate, $a);	
										  	$descr="LP " . $c . "->";
										}
									}							
								}
							}
							//==================================================
						}else{
							$strlate="00:00";
						}
					}else{
						$strlate="00:00";
					}
					//=============================================================================
				
					//baca early out untuk ganti timeout
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
					   
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";						  	  
						}
					}
					
					$strworkin=strtotime($tglin . " " . $timein);
					$strworkout=strtotime($tglout . " " . $timeout);
					$diff = intval($strworkout) - intval($strworkin);                 
					$diffday = intval(floor($diff / 86400));
					$modday = ($diff % 86400);
					$diffhour = intval(floor($modday / 3600));
					$diffminute = intval(floor(($modday % 3600) / 60));
					$diffsecond = ($modday % 60);
					  
					if ($diffday >= 1) $diff_day=24 * $diffday;
					  
					$strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
				
					//baca reeentry permit yg berpengaruh terhadap jumlah work		
					if (is_array($arrreempoutpermita)){		  					
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						if ($index){
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							if ($repermit[1]=='c'){
							  $strworking="00:00"; 
							  $descr="RP :" . $repermit[2] . "->";		
							}else{
							  $strworking=selisih($strworking, $repermit[0]);	
							  $descr="RP :" . $repermit[2] . "->";		
							}
						}						  
					}
					
					if ($shiftcutbreak_b == 'c'){//hitung break		
						$shiftbreakout=$shiftbreakout;
						$shiftbreakin=$shiftbreakin;
						$strbreak=selisih($shiftbreakout, $shiftbreakin);						
						$strworking=selisih($strworking, $strbreak);
					}else{
						$shiftbreakout='';
						$shiftbreakin='';
					}//endif
					
					list($h, $i)=explode(":", $hourbreakout);//hitung break function
					$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					list($h, $i)=explode(":", $hourbreakin);
					$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					$totalbreak=selisih($hourbreakin, $hourbreakout);
					$latebreak=selisih($shiftbreakout, $hourbreakin);
		
					//hitung overtime		
					list($h ,$i)=explode(':', $strworking);	
					$work=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					list($h ,$i)=explode(':', $normalhour);	
					$normal=mktime(intval($h), intval($i), 0, 0, 0, 0);
					
					if ($work > $normal){		
						  //baca overtime leter /spl	
						  readovertime();					
					}else{
						//baca overtime letter
						  readovertime();
					}//endif
				}else{			
					schedule($datenow);
					readovertime();	
				}//endif
				
				list($h, $i)=explode(":", $hourbreakout);
				$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
				
				list($h, $i)=explode(":", $hourbreakin);
				$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
				
				if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
					if ($arroutpermita != ''){
						$index=array_search($datenow.'^_^'.$empid, $arroutpermita);					  
							
						if ($index != ""){
							$outpermit=@explode("^_^", $arrempoutpermita[$index]);
							if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";	
							$descr.=" Present";
						}else{
							$descr.=" Data Not Complete";	
						}
					}
					
					if (is_array($arrreempoutpermita)){
						$index=array_search($datenow . '^_^' . $empid, $arrrepermita);
						
						if ($index){
							$repermit=@explode("^_^", $arrreempoutpermita[$index]);
							
							if ($repermit[1]=='c'){
							  $strworking="00:00"; 
							  $descr="RP :" . $repermit[2] . "->";		
							}else{
							  $strworking=selisih($strworking, $repermit[0]);	
							  $descr="RP :" . $repermit[2] . "->";		
							}
						}						  
					}
					
					$strworking=selisih($timein,$timeout);
					$tglout=$datenow;
					readovertime();
				}elseif ($timein!='' and $timeout!=''){
					if ($work_day == '0'){
						$descr.=" Present";		
					}else if ($work_day == '1'){
						if (strtolower($shiftgroup)=='driver'){
							if ($timein=='') $timein="08:00";
							if ($timeout=='') $timeout="17:00";
						}				
						
						$descr.=" Current Holiday : Present";			
					}else if ($work_day == '2' && $work_day <> '1'){	
						if (strtolower($shiftgroup) == 'driver'){
							if ($timein == '') $timein="08:00";
							if ($timeout == '') $timeout="17:00";
						}
						
						$descr.=" : Present";			
					}
				}//endif						
		   	}
		}
		
		
	
	// if (($adadatarecord==0) || ((strtolower($shiftid)=='nw' || strtolower($shiftid)=='off') || $timein=='' && $timeout=='')){
	if (($adadatarecord==0) || ((strtolower($shiftid)=='nw') || $timein=='' && $timeout=='')){
		
		$tglin=$datenow;
		$tglout=$datenow;
		$timein="";
		$timeout="";		
		$datarecord="00:00";
		
		schedule($datenow);	
		shift($datenow);				
		
		if ($work_day == '0'){
			$descr="Record Not Found";
		}else if($work_day=='1'){
			
			if (strtolower($shiftgroup) == 'driver'){
				$timein="08:00";
				$timeout="17:00";			
			}
			
			
			$descr="Current Holiday";
		}else if($work_day=='2'){
			//kalau hari libur dianggap masuk semua	kecuali PHL		
			if (strtolower($shiftgroup) == 'driver'){
				$timein="08:00";
				$timeout="17:00";			
			}
			
			$descr=$descr;
		}	
		
		$strworking="00:00";	
		
		//baca spl
		
		readovertime();		
		
	}else{
		if($work_day == '1'){
			$descr="Current Holiday";
		}elseif($work_day == '2'){
			for($intrd=1;$intrd<=count($arrholiday);$intrd++){
				$dtHoliday = $arrholiday[$intrd]['holidaydate'];
				if($dtHoliday==$datenow){
					$descr=$arrholiday[$intrd]['descr'];
					break;
				}
			}
		}
	}	
	
	if (strtolower($shiftgroup) == 'driver'){
		if($work_day=='2'){
			$timein="08:00";
			$timeout="17:00";			
			$descr=$descr;
		}
	}
	
	// echo "1417 =>".$timein."<br/>";
	// echo "1417 =>".$timeout."<br/>";
	
	
}//function rawdata

function readovertime(){
	global $datenow; global $overtimeemp; global $strovertimehour; global $empid; global $spl_in;
	global $emp_read_ot; global $timein; global $timeout; global $shiftin; global $shiftout;
	global $spl_out; global $tglout; global $work_day; global $projectname;
	
	$ovt=$GLOBALS["ovt"][$empid][$datenow];
	$projectname="";
	if (strtolower($emp_read_ot) == "3,auto"){
		if($datenow == $tglout){
			if($timeout > $shiftout){
				if(!($timein == "" || $timeout == "")){
					if($work_day != 0){						
						$overtime=selisihnormal($timein, $timeout);
					}else{					
						$overtime=selisihnormal($shiftout, $timeout);
					}
					
					if($ovt['cutbreak'] == 'c' && $overtime > 0){
						$overtime=selisih($overtime, "01:00");
					}
					
					$strovertimehour=acumOT($overtime);
				}
			}
		}
	}elseif(strtolower($emp_read_ot) == "2,spl"){	
		if($ovt["flags"] == 1){		
			if($timein != "" && $timeout != ""){
				$spl_in=$ovt['hour_in'];
				$spl_out=$ovt['hour_out'];
				// echo "1441 =>".$spl_in."--".$spl_out."<br/>";
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $timein);		
				$vartimein=mktime(intval($d), intval($e), 0, $b, $c, $a);	
										
				list($a, $b, $c)=explode("-", $tglout);
				list($d, $e)=explode(":", $timeout);		
				$vartimeout=mktime(intval($d), intval($e), 0, $b, $c, $a);							
				
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $spl_in);
				$tmpspl_in=mktime(intval($d), intval($e), 0, $b, $c, $a);	
						
				if(strtolower($ovt["usethistime"]) == "u"){	
					$overtime=selisihnormal($timein, $timeout);
				} else {
					if (($tmpspl_in < $vartimeout)&& ($tmpspl_in > $vartimein)){
						if (strtotime($spl_in) > strtotime($spl_out)){//cek tanggal date out yang diliha dari splout
							list($a, $b, $c)=explode("-", $datenow);
							$dateoutsplout=date('Y-m-d',mktime(0, 0, 0, $b, $c + 1, $a));	
						}else{
							$dateoutsplout=$datenow;
						}
						
						list($a, $b, $c)=explode("-", $dateoutsplout);
						list($d, $e)=explode(":", $spl_out);
						$varspl_out=mktime(intval($d), intval($e), 0, $b, $c, $a);
						
						if ($varspl_out <= $vartimeout){
							$overtime=selisihnormal($spl_in, $spl_out);
							// echo "1472 =>".$overtime."<br/>";
						}elseif ($varspl_out>$vartimeout){
							$overtime=selisihnormal($spl_in, $timeout);
							// echo "1475 =>".$overtime."<br/>";
						}	
					}elseif ($tmpspl_in>$vartimeout){
						$overtime=0;
					}
				}
				
				$projectname=$ovt['project'];
				// echo "1489 ".$projectname."<br/>";
				// exit;
				if($ovt['cutbreak'] == 'c' && $overtime > 0){//dipotong 1 jam istirahat
					$overtime=selisih($overtime, "01:00"); 
				}
				// echo "1483 =>".$datenow ."--".$overtime."<br/>";
				// exit;
				
				$strovertimehour=acumOT($overtime);
			}		
		}//endif spl jika ada
	}//endif status ot
}

function acumOT($hour){
	list($Hour,$Menit)=@explode(":",$hour);
	
	list($h, $m)=@explode(":", $strovertimehour);
	
	if(intval($Menit) > 0){ //Kelipatan 15 Menit
		if($Menit >= 45){
			$Menit = 45;
		}elseif($Menit >= 30){
			$Menit=30;
		}elseif($Menit >= 15){
			$Menit=15;
		}else{
			$Menit = 0;
		}
	}
	
	$Hour_str=$Hour;
	$Minute_str=$Menit;
	
	$intM=$Minute_str / 60;					
	$intHM=$Minute_str % 60;
	
	$strovertimehour=str_pad($Hour_str + $intM, 2, "0", STR_PAD_RIGHT) . ":" . str_pad($intHM, 2, "0", STR_PAD_RIGHT);
	$overtime=$Hour + $intM;
	$strovertimehour=floatval($overtime);	
	
	return $strovertimehour;
}

function jumlahjam($jam_mulai, $jam_selesai){	
	$times = array($jam_mulai, $jam_selesai); 
	$seconds = 0; 
	
	foreach ($times as $time){ 
		list($g, $i, $s) = explode(':', $time); 
		$seconds += $g * 3600; 
		$seconds += $i * 60; 
		$seconds += $s;
	} 
	
	$hours = floor( $seconds / 3600 ); 
	$seconds -= $hours * 3600; 
	$minutes = floor( $seconds / 60 ); 
	$seconds -= $minutes * 60; 
	
	return $hours . " :" . $minutes;
}

function def_inout($uid, $tglawal, $tglahir, $record){
	global $shiftin; global $shiftfkin; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
	global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata; global $bolschedule; 
	global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $work_day;
	global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $tglout; global $tglin;
	global $arrrawdataemp; global $daymaxlimit; global $nodein; global $nodeout; global $shiftid; 
	global $shiftout; global $reader;
			
	$timein='';
	$timeout='';
	$nodein="";
	$nodeout="";
	$data_temp='';
	$node_temp="";
	
	if($shiftearlyin == '' || (strtolower($shiftid) == 'nw' || strtolower($shiftid) == 'off' || 
	   strtolower($shiftid) == 'ls1_libur')) $shiftearlyin="05:00";
	if(strtolower($shiftid) == 'shift2_libur' ||  strtolower($shiftid) == 'ls2_libur' ||  
	   strtolower($shiftid) == 'ov2_libur') $shiftearlyin="10:00";
	if(strtolower($shiftid) == 'non shift' || strtolower($shiftid) == 'off') $shiftmaxout="23:59"; 
	if($daymaxlimit == 0 || empty($daymaxlimit)) $daymaxlimit=1;
	
	$tawal = strtotime($tglawal);
	$takhir = strtotime($tglahir);
	// print_r($arrrawdata);
	// echo "1588 =>".$uid."<br/>";
	// echo "1589 --".date("Y-m-d", $takhir)."<br/>";
	for ($intrd=$tawal; $intrd < $takhir; $intrd += 86400){
		$dtint=date("Y-m-d", $intrd);
		// echo "1592 =>".$dtint."<br/>";
		$rdata=$arrrawdata[$uid][$dtint];
		// echo 
		$rdataemp=$arrrawdataemp[$uid][$dtint];
		
		for($hcount=0; $hcount < count($rdata); $hcount++){
			//echo "date ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
			$a=$dtint;
			$b=$uid;	
			$flag=$rdata[$hcount]['flag'];	
			// echo "1602=>".$rdata[$hcount]['time']."<br/>";
			list($h, $m)=explode(":", $rdata[$hcount]['time']);
			$time=mktime($h, $m, 0, 0, 0, 0);	
			
			$time_maxout=$shiftmaxout . ":00";
			$time_minin=$shiftearlyin . ":00";
			
			if($a == $tglahir){
				// echo "1604 -".$rdata[$hcount]['time']."-<br/>";
				//echo "masukdong ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
				if ($timein != '' && $timeout == ''){
					// echo "1608 <br/>";
					if(substr($timein, 0, 2) == substr($data_temp, 0, 2)){
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$tglout=$dtint;
					}else {					
						if(!empty($data_temp)){
							if($daymaxlimit == 1){
								if($dtint == $tglout){
									$timeout=$data_temp;
									$nodeout=$node_temp;								
								}else {
									$tglout=$dtint;
									$timeout=$rdata[$hcount]['time'];
									$nodeout=$rdata[$hcount]['nodeid'];
								}							
							}else{							
								$timeout="";
								$nodeout="";
							}
						}else {		
							if($daymaxlimit == 0){
								$timeout="";
								$nodeout="";
							}else {
								if($a != $tglawal){
									
								} else {
									$tglout=$dtint;
									$timeout=$rdata[$hcount]['time'];
									$nodeout=$rdata[$hcount]['nodeid'];
									$fk_flag=$rdata[$hcount]['fk'];
									$awal_1=substr($time_minin, 0, 1);
									$akhir_1=substr($time_maxout, 0, 1);
									
									if($awal_1 == '0' && $akhir_1 >= '1'){
										if ($tglawal==$tglahir){
											if($timeout >= $time_minin && $timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;										
											}else {
												$timeout="";
												$nodeout="";
											}
										}else {
											if($timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;
											}else {
												$timeout="";
												$nodeout="";
											}									
										}								
									}else {
										if($tglahir == $tglout){
											if($timeout <= $time_maxout){
												$timeout=$timeout;
												$nodeout=$nodeout;
											}else {
												$timeout="";
												$nodeout="";
											}
										}else {
											$timeout=$timeout;
											$nodeout=$nodeout;
										}								
									}								
								}									
							}						
						}							
					}//
				}elseif($timein == '' && $timeout != ''){						
					//$timein=$timeout;
					//$nodein=$nodeout;				
				}
				break;				
			}else if ($a > $tglahir){
				// echo "1690 =>".$rdata[$hcount]['time']."<br/>";
				if ($timein != '' && $timeout == ''){	
					if(substr($timein, 0, 2) == substr($data_temp, 0, 2)){
						$timeout="";
						$nodeout="";					
					}else {					
						if(!empty($data_temp)){
							if($tglout == $tglawal){
								$timeout=$data_temp;
								$nodeout=$node_temp;							
							}else {
								$timeout="";
								$nodeout="";
							}					
						}else {		
							$tglout=$dtint;
							$timeout=$rdata[$hcount]['time'];
							$nodeout=$rdata[$hcount]['nodeid'];
							
							if($timeout <= $time_maxout && $tglout <= $tglahir){
								$timeout=$timeout;
								$nodeout=$nodeout;
							}else {
								$timeout="";
								$nodeout="";
							}	
						}							
					}
				}elseif($timein == '' && $timeout != ''){				
					$timein=$timeout;
					$nodein=$nodeout;
				}
	
				break;
			}
			
			if (($a >= $tglawal) && ($a <= $tglahir) && ($flag == 0) && ($b == $uid)) {					
				$tm=$rdata[$hcount]['time'];
				
				$lngv1=date1_diff($a . " " . $tm, $tglawal . " " . $shiftearlyin);	
				$lngvalue= date1_diff($a . " " . $tm, $tglahir . " " . $shiftmaxout);
				
				//jika sudah mencapai batasan max out gak ada out juga maka data in yang di temporary dipake out
				if ($lngvalue == ''){
					if ($timein != '' && $timeout == ''){					
						$timeout=$data_temp;
						$nodeout=$node_temp;
					}
				}
				
				if ($lngvalue<>'' or $lngv1<>''){				
					$datafk= $arrfk["fk".$rdata[$hcount]['fk']];//baca function key		
					// echo "1727dd =>".$tm."--".$datafk."<br/>";
					if ((strtolower($datafk) == 'in' || $datafk == '') && ($timein != '' && $timeout != '')){
						
						$jam1=strtotime($tglout . " " . $timeout);
						$jam2=strtotime($a . " " . $rdata[$hcount]["time"]);
						
						$diff = intval($jam2) - intval($jam1);                 
						$diffday = intval(floor($diff / 86400));
						$modday = ($diff % 86400);
						$diffhour = intval(floor($modday / 3600));
						$diffminute = intval(floor(($modday % 3600) / 60));
						$diffsecond = ($modday % 60);
						
						if ($diffday >= 1) $diff_day=24 * ($diffday);
												
						$strdiff=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
						
						//jika > 5 jam maka selesai			
						// if ($strdiff > '05:00') break;
					}
					//echo "out ".$rdata[$hcount]['date']." jam ".$rdata[$hcount]['time']." node ".$rdata[$hcount]['nodeid']." falg ".$rdata[$hcount]['fk']."<br>";
					if (($timein == '') && (strtolower($datafk) == 'in' || $datafk == '')&& ($a >= $tglawal)){  
						// echo "<br/>";
						// echo "1763=>".$rdata[$hcount]['time']."<br/>";
						// echo "17655=>".$hcount."<br/>";
						// print_r($rdata);
						
						//echo "1<br>";
						if ($bolschedule == 1){
							list($y, $m, $d)=explode("-", $datenow);
							list($h, $i, $s)=explode(":", $shiftin);
							$lngshift1=mktime(intval($h), intval($i), 0, $m, $d, $y);
							
							list($h, $i, $s)=explode(":", $rdata[$hcount]['time']);
							$lngtime1= mktime(intval($h), intval($i), 0, $m, $d, $y);
							$sumlng=($lngshift1 - $lngtime1) / 60;
							
							list($a, $b, $c)=explode("-", $datenow);
							list($d, $e)=explode(":", $shiftearlyin);
							$earlylng=mktime(intval($d), intval($e), 0, $b, $c, $a);
							
							$sumearly_in=($lngshift1 - $earlylng) / 60;
							
							if ($sumlng <= $sumearly_in){
								$tglin=$dtint;							
								$timein=$rdata[$hcount]['time'];	
								$nodein=$rdata[$hcount]['nodeid'];
								$rdata[$hcount]['flag']='1';
								$rdataemp[$hcount]="1";							
								$intr=$dtint;										
							}
						}else{
							$tglin=$dtint;							
							$timein=$rdata[$hcount]['time'];	
							$rdata[$hcount]['flag']='1';
							$nodein=$rdata[$hcount]['nodeid'];
							$rdataemp[$hcount]="1";							
							$intr=$dtint;										
						}
					}elseif(($timein != '') && (strtolower($datafk) == 'in' || $datafk == '') && ($a >= $tglawal || $a <= $tglahir)){						
						//echo "2<br>";
						$cek_in=substr($timein, 0, 2);
						$cek_out=sprintf("%02d", intval($cek_in) + 4);	
						list($h, $i, $s)=explode(":", $rdata[$hcount]['time']);
						// echo "<br/>";
						// echo "1799=>".$rdata[$hcount]['time']."<br/>";
						
						if($h < $cek_in || $h > $cek_out){
							$tglout=$dtint;	
							$timeout=$rdata[$hcount]['time'];
							$nodeout=$rdata[$hcount]['nodeid'];
							$rdata[$hcount]['flag']='1';
							$rdataemp[$hcount]="1";	
						} else {
							$timeout=$rdata[$hcount]['time'];
							$tglout=$dtint;	
							$data_temp=$rdata[$hcount]['time'];
							$node_temp=$rdata[$hcount]['nodeid'];	
							$rdata[$hcount]['flag']='1';		
							$rdataemp[$hcount]="1";	
						}
									
						$intr=$dtint;				
					}elseif ($timein != '' && strtolower($datafk) == 'out' && ($a >= $tglawal || $a <= $tglahir)){
						// echo "3<br>";
						$tglout=$dtint;	
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;						
					}elseif ($timein == '' && strtolower($datafk) == 'out' && ($a >= $tglawal || $a <= $tglahir)){
						// echo "4<br>";
						$tglin=$dtint;							
						$timein="";
						$tglout=$dtint;	
						$timeout=$rdata[$hcount]['time'];
						$nodeout=$rdata[$hcount]['nodeid'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;						
					}
						
					if((strtolower($datafk) == 'break out') && ($hourbreakout == '') && ($a >= $tglawal || $a <= $tglahir)){
						$hourbreakout=$rdata[$hcount]['time'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;					
					}else if((strtolower($datafk) == 'break in') && ($hourbreakin == '') && ($a >= $tglawal || $a <= $tglahir)){	
						$hourbreakin=$rdata[$hcount]['time'];
						$rdata[$hcount]['flag']='1';
						$rdataemp[$hcount]="1";	
						$intr=$dtint;	
					}//endif	
				}//endif							
			}//endif tanggal
		}//end for
	}
	// echo "hasil date ".$datenow." IN ".$timein." out ".$timeout."<br><br>";
}//end function

/*function def_inout($uid, $tglawal, $tglahir, $record){
	global $shiftin;	global $shiftout;	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;	global $shiftfkin;
	global $shiftfkout;	global $shiftcutbreak;	global $shiftffwh;		global $intrawdata;	global $arrrawdata;	global $datenow;
	global $empid;	global $timein;	global $timeout;	global $tglin;	global $intr;	global $hourbreakout;	global $hourbreakin;
	global $arrfk;global $tglout;global $shiftid; global $arrrawdataemp;global $daymaxlimit; global $bolschedule;global $nodein;global $nodeout;
	global $work_day;
	
	$timein='';
	$timeout='';
	$nodein="";
	$nodeout="";
	$data_temp='';
	$node_temp="";

	if($shiftearlyin=='' || (strtolower($shiftid)=='nw' || strtolower($shiftid)=='off' || 
	   strtolower($shiftid)=='ls1_libur')){$shiftearlyin="05:00";}
	if(strtolower($shiftid)=='shift2_libur' ||  strtolower($shiftid)=='ls2_libur' ||  
	   strtolower($shiftid)=='ov2_libur'){$shiftearlyin="10:00";}
	if(strtolower($shiftid)=='non shift' || strtolower($shiftid)=='off'){$shiftmaxout="23:59";}	
	if($daymaxlimit==0 || empty($daymaxlimit))$daymaxlimit=1;
	
	//jika jam shift early lebih pagi maka dianggap pulangnya dalam 1 hari		
	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){
		$a=$arrrawdata[$intrd]['datet'];
		$b=$arrrawdata[$intrd]['empid'];	
		$flag=$arrrawdata[$intrd]['flag'];	
		$time=mktime(substr($arrrawdata[$intrd]['time'], 0, 2), substr($arrrawdata[$intrd]['time'], 3, 2), 0, 0, 0, 0);		
     	$time_maxout=$shiftmaxout.":00";
	  	$time_minin=$shiftearlyin.":00";
			
		if($a==$tglahir){
			if ($timein<>'' && $timeout==''){
				if(substr($timein,0,2)==substr($data_temp,0,2)){
					$timeout=$arrrawdata[$intrd]['time'];
					$nodeout=$arrrawdata[$intrd]['nodeid'];
					$tglout=$arrrawdata[$intrd]['datet'];
				}else {					
					if(!empty($data_temp)){
						if($daymaxlimit==1){
							
							if($arrrawdata[$intrd]['datet']==$tglout){
								$timeout=$data_temp;
								$nodeout=$node_temp;								
							}else {
								$tglout=$arrrawdata[$intrd]['datet'];
								$timeout=$arrrawdata[$intrd]['time'];
								$nodeout=$arrrawdata[$intrd]['nodeid'];
							}							
						}else{							
							$timeout="";
							$nodeout="";
						}
					}else {		
						if($daymaxlimit==0){
							$timeout="";
							$nodeout="";
						}else {
							$timeout=$arrrawdata[$intrd]['time'];
							$tglout=$arrrawdata[$intrd]['datet'];
							$nodeout=$arrrawdata[$intrd]['nodeid'];
							$fk_flag=$arrrawdata[$intrd]['fk'];
							$awal_1=substr($time_minin,0,1);
							$akhir_1=substr($time_maxout,0,1);
							if($awal_1=='0' && $akhir_1 >='1'){
								if ($tglawal==$tglahir){
									if($timeout >= $time_minin && $timeout <= $time_maxout){
										$timeout=$timeout;
										$nodeout=$nodeout;										
									}else {
										$timeout="";
										$nodeout="";
									}
								}else {
									if($timeout <= $time_maxout){
										$timeout=$timeout;
										$nodeout=$nodeout;
									}else {
										$timeout="";
										$nodeout="";
									}									
								}								
							}else {
								if($tglahir==$tglout){
									if($timeout <= $time_maxout){
										$timeout=$timeout;
										$nodeout=$nodeout;
									}else {
										$timeout="";
										$nodeout="";
									}
								}else {
									$timeout=$timeout;
									$nodeout=$nodeout;
								}								
							}								
						}						
					}							
				}
			}elseif($timein=='' && $timeout<>''){					
				$timein=$timeout;
				$nodein=$nodeout;				
			}
			break;				
		}else if ( $a > $tglahir){
			if ($timein<>'' && $timeout==''){	
				if(substr($timein,0,2)==substr($data_temp,0,2)){
					$timeout="";
					$nodeout="";					
				}else {					
					if(!empty($data_temp)){
						if($tglout == $tglawal){
							$timeout=$data_temp;
							$nodeout=$node_temp;							
						}else {
							$timeout="";
							$nodeout="";
						}					
					}else {		
						$timeout=$arrrawdata[$intrd]['time'];
						$tglout=$arrrawdata[$intrd]['datet'];
						$nodeout=$arrrawdata[$intrd]['nodeid'];
						if($timeout <= $time_maxout && $tglout<=$tglahir){
							$timeout=$timeout;
							$nodeout=$nodeout;
						}else {
							$timeout="";
							$nodeout="";
						}	
					}							
				}
			}elseif($timein=='' && $timeout<>''){				
				$timein=$timeout;
				$nodein=$nodeout;
			}
			break;
		}
						
		if (($a>=$tglawal) && ($a<=$tglahir) && ($flag==0) && ($b==$uid)) {	
			$lngv1=date1_diff($a." ".$arrrawdata[$intrd]['time'], $tglawal." ". $shiftearlyin);	
			$lngvalue= date1_diff($a." ".$arrrawdata[$intrd]['time'], $tglahir." ". $shiftmaxout);
			
			//jika sudah mencapai batasan max out gak ada out juga maka data in yang di temporary dipake out
			if ($lngvalue==''){
				if ($timein<>'' && $timeout==''){					
					$timeout=$data_temp;
					$nodeout=$node_temp;
				}
			}
			
			if ($lngvalue<>'' or $lngv1<>''){				
				$datafk= $arrfk["fk".$arrrawdata[$intrd]['fk']];//baca function key		
				if ((strtolower($datafk)=='in' || $datafk=='') && ($timein<>'' && $timeout<>'')){
					//bandingkan data in dan data timeoutnya
					//jika <=5 jam maka dianggap lanjut			
					$jam1=strtotime($tglout." ".$timeout);
					$jam2=strtotime($a." ".$arrrawdata[$intrd][time]);
					
			    	$diff = intval($jam2) - intval($jam1);                 
  					$diffday = intval(floor($diff/86400));
					$modday = ($diff%86400);
				    $diffhour = intval(floor($modday/3600));
					$diffminute = intval(floor(($modday%3600)/60));
					$diffsecond = ($modday%60);
  					
					if ($diffday>=1){$diff_day=24*($diffday);}						
					$strdiff=sprintf("%02d",($diff_day+$diffhour)).":".sprintf("%02d",$diffminute);
					if ($strdiff>'05:00'){break;}
				}
				
				//-----------------------------------
				
				if (($timein=='') && (strtolower($datafk)=='in' || $datafk=='')&& ($a>=$tglawal)){  
					if ($bolschedule==1){
						$lngshift1=mktime(substr($shiftin,0,2),substr($shiftin,3,2),0,substr($datenow,5,2),substr($datenow,8,2),substr($datenow,0,4));
						$lngtime1= mktime(substr($arrrawdata[$intrd][time],0,2),substr($arrrawdata[$intrd][time],3,2),0,substr($datenow,5,2),substr($a
						,8,2),substr($a,0,4));
						$sumlng=($lngshift1-$lngtime1) / 60;
						
						list($a, $b, $c)=explode("-", $datenow);
						list($d, $e)=explode(":", $shiftearlyin);
						
						$earlylng=mktime($d, $e, 0, $b, $c, $a);
						
						$sumearly_in=($lngshift1 - $earlylng) / 60;
						
						//bandingkan jamnya dengan jam in masuk shift
						// modified 15-04-2013
						
						if ($sumlng <= $sumearly_in){
							$tglin=$arrrawdata[$intrd]['datet'];							
							$timein=$arrrawdata[$intrd]['time'];	
							$nodein=$arrrawdata[$intrd]['nodeid'];
							$arrrawdata[$intrd]['flag']='1';
							$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";							
							$intr=$intrd;										
						}
					}else{
						$tglin=$arrrawdata[$intrd]['datet'];							
						$timein=$arrrawdata[$intrd]['time'];	
						$arrrawdata[$intrd]['flag']='1';
						$nodein=$arrrawdata[$intrd]['nodeid'];
						$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";							
						$intr=$intrd;										
					}
				}elseif(($timein<>'') && (strtolower($datafk)=='in' || $datafk=='') && ($a >= $tglawal || $a<=$tglahir)){
					// modified 15-04-2013 jam 14:40
					$cek_in=substr($timein,0,2);
					$cek_out=sprintf("%02d",intval($cek_in) + 4);					
					if(substr($arrrawdata[$intrd]['time'],0,2) < $cek_in || substr($arrrawdata[$intrd]['time'],0,2) > $cek_out){
						$tglout=$arrrawdata[$intrd]['datet'];	
						$timeout=$arrrawdata[$intrd]['time'];
						$nodeout=$arrrawdata[$intrd]['nodeid'];
						$arrrawdata[$intrd]['flag']='1';
						$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";			
						
					}else {
						$tglout=$arrrawdata[$intrd]['datet'];	
						$data_temp=$arrrawdata[$intrd]['time'];
						$node_temp=$arrrawdata[$intrd]['nodeid'];	
						$arrrawdata[$intrd]['flag']='1';		
						$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";						
					}					
					$intr=$intrd;				
				}elseif ($timein<>'' && strtolower($datafk)=='out' && ($a>=$tglawal or $a<=$tglahir)){
					$tglout=$arrrawdata[$intrd]['datet'];	
					$timeout=$arrrawdata[$intrd]['time'];
					$nodeout=$arrrawdata[$intrd]['nodeid'];
					$arrrawdata[$intrd]['flag']='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";	
					$intr=$intrd;						
				}			
					
				if((strtolower($datafk)=='break out') && ($hourbreakout=='')&& ($a>=$tglawal or $a<=$tglahir)){
					$hourbreakout=$arrrawdata[$intrd][time];
					$arrrawdata[$intrd]['flag']='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";	
					$intr=$intrd;					
				}else if((strtolower($datafk)=='break in') && ($hourbreakin=='')&& ($a>=$tglawal or $a<=$tglahir)){	
					$hourbreakin=$arrrawdata[$intrd][time];
					$arrrawdata[$intrd]['flag']='1';
					$arrrawdataemp[$intrd]=$arrrawdata[$intrd]['empid']."^_^".$$arrrawdata[$intrd]['datet']."^_^"."1";	
					$intr=$intrd;	
				}//endif	
			}//endif							
		}//endif tanggal	
	}//end for
}//end function*/

function schedule($datenow){
	global $bolschedule; global $datepicker2; global $dataarrshift2; global $scheduleemp; global $arrgroupsch;
	global $intschedule; global $arrschedule; global $shiftgroup; global $bolshiftchange; global $bolschedule; 
	global $dataarrshift; global $dataarrshift1; global $countshift; global $datepicker; global $arrschedule1; 		
	global $intshift; global $arrshift; global $groupid; global $shiftid; global $reader;
	
	$bolschedule=1;
	
	list($y, $m, $d)=explode("-", $datenow);
	$date=date('d',mktime(0,0,0, $m, $d, $y));
	$d=sprintf("%02d", $date); //selalu 2 digit 	
	
	if ($arrschedule != ''){
		$fnd=array_search($groupid, $arrschedule);
		if ($fnd){
			//schedule biasa
			$schdata=@explode("^_^", $scheduleemp[$fnd]);
			
			$fnd2=array_search($groupid . "^_^" . substr($datenow,0,7) . "-01^_^0", $arrschedule1);
			if ($fnd2){
				$schdata=@explode("^_^", $scheduleemp[$fnd2]);
				
				if ($schdata[2] != '1'){
					for ($i=1; $i <= 31; $i++){
						$intg=sprintf("%02d", $i); //selalu 2 digit 
						if (sprintf("%02d", $i) == $d){
							$schshift=$schdata[$i + 2];
							
							if ($schshift != "-/-}-"){
								$posisi=strpos($schshift, '/');
								$shiftid=substr($schshift, 0, $posisi);	
						
								$bolschedule=1;
							}else{
								$bolschedule=0;
							}//endif						
							break;
						}
					}
				}
			} else if ($schdata[1] <= $datenow){
				$t=0;
				$idx=$countshift[$fnd];			
				$expshift=explode("^_^", $dataarrshift[$fnd]);
				$expshift1=explode("^_^", $dataarrshift1[$fnd]);
				$expshift2=explode("^_^", $dataarrshift2[$fnd]);
				
				for ($i=0; $i<=$idx;$i++){	
					$t++;
					$shift_x[$i+1]=$expshift[$i];
					$shiftsatu_x[$i+1]=$expshift1[$i];
					$shiftdua_x[$i+1]=$expshift2[$i];
				}		
					
				$idx++;		
				
				$dt1 = strtotime($schdata[1]);
				$dt2 = strtotime($datenow);
				$diff = abs($dt2 - $dt1);
				$days = $diff / 86400; // 86400 detik sehari
				list($thn, $bln, $tgl)=explode("-", $schdata[1]);
				
				$bolschedule=1;
				$new=0;	
				$awal=0;
				$selesai=0;	
				
				for ($intd=0; $intd <= $days; $intd++){
					$tglt=$tgl + $intd;				
					$ftgl=mktime(0,0,0, $bln, $tglt, $thn);
					$hasil=date("Y-m-d", $ftgl);	
					
					list($y,$m,$d)=explode("-", $hasil);					
					$num_of_days = date("t", mktime(0,0,0, $m, $d, $y)); 
	
					if ($new=='1')$awal=0;
					
					$awal++;
					
					if ($awal==$t)$awal=1;
					
					for($int=$awal; $int <= $t; $int++){
						$new=0;//
						$shift[$intd]=$shift_x[$int];
						$shiftsatu[$intd]=$shiftsatu_x[$int];
						$shiftdua[$intd]=$shiftdua_x[$int];	
						$shiftid=$shift[$intd];//yang dipakai hanya 1 shift dulu ya	
						if ($hasil == $datenow) $selesai=1;	
										
						break;
					}	
					
					if ($num_of_days == $intd){
						$new=1;	
						$awal=$int;	
					}
					if ($selesai==1) break;
				}
			}
		}
	}
	shiftchange($datenow);		
}//function schedule

function shiftchange($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $intshiftchange; global $bolschedule; 
	global $arrshiftchange; global $bolshiftchange;	

	for ($ints=1; $ints <= $intshiftchange; $ints++){
		if ($arrshiftchange[$ints]['empid'] == '$empid'){
			if ($arrshiftchange[$ints]['datet'] == $datenow){				
				$shiftid=$arrshiftchange[$ints]['newshift'];		
				$bolshiftchange=1;
				break;
			}//endif
		}//endif
	}//end for
}//function schedule

function shift($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $shiftin; global $shiftout;
	global $daymaxlimit; global $shiftarr; global $shiftearlyin; global $shiftfkout; global $overtimein;
	global $descr; global $shiftcutbreak; global $shiftbreakin; global $shiftbreakout; global $intshift;
	global $work_day; global $bolschedule; global $hour_diff; global $shiftid; global $overtimecutbreak; 
	global $shiftfkin; global $bolmonthlysheet; global $shiftffwh; global $datarecord; global $arrshift;
	global $overtimeout; global $bolschedule; global $shiftmaxout; global $normalhour; global $shiftgroup; 
	global $overtimeffwh; global $shifttoleransi; global $bolshiftchange; global $shiftcutbreak_b;  
	global $reader;
	
	if ($shiftid == '' || strtolower($shiftid) == 'nw'){
		$shiftid=$shiftarr[$shiftgroup];
		if(!empty($shiftid)){
			$bolschedule=($bolschedule === 1)? 0: 1;// Apabila nilai variable identic sama dengan 1 
		}
	}//endif		
	
	$datahari=getdatadate($datenow);//mendapatkan shiftday	
	
	if($work_day == '') $work_day=0;
	
	$intst=0;	
	$intshift=count($arrshift);	
	
	//yang ada schedule (shift sudah fix)
	if ($bolschedule == 1 && $shiftid != ''){	
		for ($ints=1; $ints <= $intshift; $ints++){			
			$rshift=$arrshift[$ints];	
			
			if(strtolower($rshift['shiftworkname']) == strtolower($shiftid) && 
			   strtolower($groupid) == strtolower($rshift['shiftgroup'])) {
				//batasan hari untuk outnya
				$daymaxlimit=$rshift['daylimit'];
				
				// Apabila shift type bernilai work
				if (strtolower($rshift['shiftworktype']) == 'work'){
					$shiftday=$rshift["shiftday"];
					$shiftid=$rshift["shiftworkname"];					
					$shiftin=$rshift["shiftin"];					
					$shiftout=$rshift["shiftout"];
					$shifttoleransi=$rshift["shifttoleransi"];
					$shiftearlyin=$rshift["shiftearlyin"];
					
					// Penambahan oleh bon,
					// Ambil terlebih dahulu data hari every day sebagai default
					// Apabila pada hari tertentu tidak ada data maka data default yang dipakai
					if(strtolower($shiftday) == "eve") $GLOBALS["temp_early"]=$shiftearlyin;
					if(trim($shiftearlyin) == "") $shiftearlyin=$GLOBALS["temp_early"];
					
					$shiftmaxout=$rshift["shiftmaxout"];
					$shiftfkin=$rshift["shiftfkin"];
					$shiftcutbreak=$rshift["shiftcutbreak"];
					$shiftfkout=$rshift["shiftfkout"];
					$shiftffwh=$rshift["shiftffwh"];
					$normalhour=selisihnormal($shiftin, $shiftout);
					
					if($shiftcutbreak == "c") $normalhour=selisih($normalhour, "01:00");
					
					$work_day=($work_day == ""? 0: $work_day);					
				}//end work	
				
				// Apabila ada potongan istirahat pada shift yang ditentukan
				if ($shiftcutbreak == "c"){
					if (strtolower($rshift["shiftworktype"]) == 'break'){
						$shiftbreakin=$rshift["shiftin"];
						$shiftbreakout=$rshift["shiftout"];
						$shiftcutbreak_b=$rshift["shiftcutbreak"];		
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				
				// Apabila shift type bernilai overtime
				if (strtolower($rshift["shiftworktype"]) == 'overtime'){
					$overtimein=$rshift["shiftin"];
					$overtimeout=$rshift["shiftout"];
					$overtimecutbreak=$rshift["shiftcutbreak"];					
					$overtimeffwh=$rshift["shiftffwh"];	
				}//end ot
			}
 			
			if (strtolower($shiftid) == 'off'){// Apabila shift id bernilai off
				$work_day=1; 
				
				break; 
			}//end off
		}				
	}else{	
		if ($bolmonthlysheet == 0){
			//tentukan shiftnya lebih dekat ke mana sesuai record
			if ($datarecord != 0) findingshift($datarecord);
		}
		
		for ($ints=1; $ints <= $intshift; $ints++){				
			$rshift=$arrshift[$ints];		
			$shiftworktype=strtolower($rshift['shiftworktype']);
			$arrshiftworkname=$rshift['shiftworkname'];
			$arrshiftday=$rshift['shiftday'];
			$arrshiftgroup=$rshift['shiftgroup'];
			
			if(((strtolower($arrshiftgroup) == strtolower($shiftgroup)) && (strtolower($arrshiftday) == strtolower($datahari))) && (strtolower($arrshiftworkname) == strtolower($shiftid))) {
				//batasan hari untuk outnya
				$daymaxlimit=$rshift['daylimit'];
				
				// Apabila shift type bernilai work
				if ($shiftworktype == 'work'){
					$shiftid=$rshift["shiftworkname"];					
					$shiftin=$rshift["shiftin"];
					$shiftout=$rshift["shiftout"];
					$shifttoleransi=$rshift["shifttoleransi"];
					$shiftearlyin=$rshift["shiftearlyin"];
					$shiftmaxout=$rshift["shiftmaxout"];
					$shiftfkin=$rshift["shiftfkin"];
					$shiftcutbreak=$rshift["shiftcutbreak"];
					$shiftfkout=$rshift["shiftfkout"];
					$shiftffwh=$rshift["shiftffwh"];	
					$normalhour=selisihnormal($shiftin, $shiftout);	
					$work_day=($work_day == ""? 0: $work_day);					
				}//end work	//shiroi
				
				if ($shiftcutbreak == "c"){
					if ($shiftworktype == 'break'){
						$shiftbreakin=$rshift["shiftin"];
						$shiftbreakout=$rshift["shiftout"];
						$shiftcutbreak_b=$rshift["shiftcutbreak"];
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				
				// Apabila shift type bernilai overtime
				if ($shiftworktype == 'overtime'){
					$overtimein=$rshift["shiftin"];
					$overtimeout=$rshift["shiftout"];
					$overtimecutbreak=$rshift["shiftcutbreak"];					
					$overtimeffwh=$rshift["shiftffwh"];	
				}//end ot
				
				$shiftday=strtolower($rshift['shiftday']);
				
				// Apabila shift type bernilai off
				if($shiftworktype == 'off' && $shiftday == strtolower($datahari)) $work_day=1; //end off
			}
		}
	}		

	if ($shiftcutbreak == 'c'){			
		if ($work_day == 0){	
			$jam_isti=selisih($shiftbreakout, $shiftbreakin);
			$jamnormal=selisih($normalhour, $jam_isti);
			$normalhour=$jamnormal;					
		}	
	}
	
	if ($bolschedule == 0){
		if ($work_day == 1 || $work_day == 2){
			$normalhour="00:00";
			$shiftid="NW";
		}	
	}	
}//function schedule

function def_inout_flag($uid,$tglawal,$tglahir,$record){
	global $shiftin; global $shiftout; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
	global $shiftfkin; global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata;
	global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $tglin;
	global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $bolout; global $tglout;
	global $data_temp;	
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";

	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){	
		$rdata=$arrrawdata[$intrd];
		$a=date($rdata['datet']);
		$b=$rdata['empid'];	
		$flag=$rdata["flag"];	
		$time=mktime(substr($rdata['time'],0,2),substr($rdata['time'],3,2),0,0,0,0);		
		
		if($flag==0){	
			  $datafk= $arrfk["fk".$rdata['fk']];//baca function key					  
			  
			if (strtolower($datafk)=='in'){
				if ($timein<>'' && $timeout<>'' && $a<>$tglawal){
					break;
				}
			}				
  
			if ((strtolower($datafk)=='in' || $datafk=='') && ($timein=='') && ($a==$tglawal)){	
				$tglin=$rdata['datet'];		
				$timein=$rdata['time'];		
				
				if (($tglin<>$a)){
					break;
				}//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				  $rdata["flag"]='1';					
				  $intr=$intrd;	
				  $bolout=1;		
			}elseif ((strtolower($datafk)=='in' || $datafk=='') && ($bolout=='1')){	
				  if ($rdata['datet']<>"" && $rdata['time']<>""){
					  $tglout=$rdata['datet'];
					  $rdata["flag"]='1';
					  $data_temp=$rdata[time];	
					  $intr=$intrd;											  
				  }
			}
			 
			if ((strtolower($datafk)=="out" || $datafk=='') && ($bolout==1)){
				if ($rdata['datet']<>"" && $rdata['time']<>""){
					  $tglout=$rdata['datet'];						
					  $timeout=$rdata['time'];	
					  $rdata["flag"]='1';			
					  $intr=$intrd;	
				  }										
			}else if((strtolower($datafk)=='break out') && ($hourbreakout=='')){										
				  $hourbreakout=$rdata['time'];
				  $rdata["flag"]='1';
				  $intr=$intrd;					
			}else if((strtolower($datafk)=='break in') && ($hourbreakin=='')){
				  $hourbreakin=$rdata['time'];
				  $rdata["flag"]='1';
				  $intr=$intrd;								
			}				
		}
	}//end for
}//end function

function def_inout_flag_Driver($uid, $tglawal, $tglahir, $record){
	global $shiftin; global $shiftout; global $shifttoleransi;	global $shiftearlyin; global $shiftmaxout;
	global $shiftfkin; global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata;	
	global $arrrawdata;	global $datenow; global $empid; global $timein;	global $timeout; global $tglin;	
	global $intr; global $hourbreakout;	global $hourbreakin; global $arrfk; global $bolout; global $tglout;
	global $data_temp;
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";

	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){		
		$rdata=$arrrawdata[$intrd];
		
		$a=date($rdata['datet']);
		$b=$arrrawdata[$intrd]['empid'];	
		$flag=$arrrawdata[$intrd]["flag"];	
		
		list($h, $i)=explode(":", $rdata['time']);
		
		$time=mktime($h, $i, 0, 0, 0, 0);		
		
		if($flag == 0){	
			//baca function key
			$datafk= $arrfk["fk" . $rdata['fk']];		
			
			if ($a > $datenow){
				$timein=($timein == ""? "00:00": $timein);
				$timeout=($timeout == ""? "00:00": $timeout);
				
				$tglin=($tglin == ""? $tglawal: $tglin);
				$tglout=($tglout == ""? $tglawal: $tglout);
				break;
			}								

			if ((strtolower($datafk) == 'in' || $datafk == '') && ($timein == '') && ($a == $datenow)){	
				$tglin=$rdata['datet'];		
				$timein=$rdata['time'];		
				
				if(($tglin != $a)) break;//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				
				$rdata["flag"]='1';					
				$intr=$intrd;	
				$bolout=1;					
			}elseif ((strtolower($datafk) == 'in' || $datafk == '') && ($bolout == '1')){	
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];
					$rdata["flag"]='1';
					$timeout=$rdata['time'];	
					$intr=$intrd;
				}
			}elseif ((strtolower($datafk) == "out" || $datafk == '') && ($bolout == 1)){
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];						
					$timeout=$rdata['time'];	
					$rdata["flag"]='1';			
					$intr=$intrd;	
				}		
			}elseif ((strtolower($datafk) == "out" || $datafk == '') && ($bolout == 0)){
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];						
					$timeout=$rdata['time'];	
					$rdata["flag"]='1';			
					$intr=$intrd;	
				}			
			}else if((strtolower($datafk) == 'break out') && ($hourbreakout == '')){										
				$hourbreakout=$rdata['time'];
				$rdata["flag"]='1';
				$intr=$intrd;					
			}else if((strtolower($datafk) == 'break in') && ($hourbreakin == '')){	
				$hourbreakin=$rdata['time'];
				$rdata["flag"]='1';
				$intr=$intrd;								
			}				
		}		
	}//end for
}//end function

function FindingShift($datarecord){
	global $intshift; global $arrshift; global $datarecor; global $defaultdiff;	
	global $shiftgroup; global $deff_hour; global $datenow; global $shiftid;
	
	$arr=$arrshift[$intst];
	$datahari=getdatadate($datenow);//mendapatkan shiftday
	$defaultdiff="400";//pendekatan 1 jam tadinya 200
	
	for ($intst=1;$intst<=$intshift;$intst++){	
		if (($arr["shiftworkname"] == $shiftid) || ($arr["shiftgroup"] == $shiftgroup)){
			if (($arr["shiftworktype"] == 'work' && $arr["shiftday"] == $datahari) or $datahari == 'sun'){	
				$hdr=mktime(substr($datarecord, 0, 2), substr($datarecord, 3, 2), 0, 0, 0, 0);				
				$hdf=mktime(substr($arr["shiftin"], 0, 2), substr($arr["shiftin"], 3, 2), 0, 0, 0, 0); 
				$hour_diff1=($hdr - $hdf) / 60;	
				$hour_diff=abs($hour_diff1);				
				
				if ($datarecord == "00:00"){
					$shiftid=$arr["shiftworkname"];		
					break;
				}
				if ($hour_diff <= $defaultdiff){	
					$defaultdiff=$hour_diff;
					$shiftid=$arr["shiftworkname"];	
				}//endif				
			}//endif work		
		}//endif
	}//end for	
}//end function

function getdatadate($tgl){
	global $work_day; global $shiftid; global $shiftgroup; global $intshift;
	global $arrshift; global $bolschedule;	
	
	$data=date("D", strtotime($tgl));
	if ($work_day=='2') $data="hol";
	
	//pastikan di shift ada	
	$ketemu=0;
	foreach ($arrshift as $key => $val) {
	  if(($val['shiftgroup'] == $shiftgroup) && (strtolower($val['shiftday']) == strtolower($data))){		
		  $ketemu=1;		 		  	  		
		  return strtolower($data);
	  }
	}
	
	if ($ketemu == 0 && $work_day != '2') $data="eve";
	
	return strtolower($data);	
}

function holiday($datenow){
	global $datenow; global $work_day; global $descr; global $timein; global $timeout; 
	global $intholiday; global $arrholiday; global $normalhour; global $strlate; 
	global $shiftid; 
	
	if(count($arrholiday) > 0){
		
		
		foreach ($arrholiday as $key => $val):
			if ($val['holidaydate'] == $datenow):
				$work_day=2;
				
				if ($timein=='' && $timeout=='') {
					$timein="";
					$timeout="";
					$projectid="";
				}			
				
				$normalhour="00:00";
				$strlate="";
				$reoccurrence =$val["reoccurrence"];
				$calculation=$val["calculation"];
				$descr=$val["descr"];
				break;
		   endif;
	   endforeach;
	}
}//function holiday

function leave($datenow){
	global $datenow; global $empid; global $work_day; global $descr; global $get_date_add; global $work_day;
	global $leaveid; global $intleave; global $arrleave; global $during; global $duringw; global $normalhour;
	global $leaveemp;
						
	// print_r($arrleave);
	$fnd=@array_search($empid . "^_^" . $datenow, $arrleave);	
	if(!empty($fnd)){
		$normalhour="00:00";
		
		$leaves=@explode("^_^", $leaveemp[$fnd]);
		if ($leaves[2] != 2 && $leaves[2] != 1){
			$leaveid=$leaves[3];
			
			if(empty($leaves[4])) $descr=$leaves[3]." (Leave)";
			else $descr=$leaves[4];
		}else{
			$leaveid="------";
			$descr="";
		}
	}
	
	// echo "Descr =>".$descr."<br/>";
}//function holiday

function wfo($datenow){
	global $datenow; global $empid; global $work_day; global $descr; global $get_date_add; global $work_day;
	 global $intleave; global $arrleave; global $during; global $duringw; global $normalhour;
	
						
	// print_r($arrleave);
	$fnd=@array_search($empid . "^_^" . $datenow, $arrleave);
	$S="SELECT * FROM `tbawforequesta` WHERE `empid`='$empid' AND `datefr`='$datenow'";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	
	if($D){
		$normalhour="00:00";
		$descr="WFO (".$D['shift'].")";
		
		
	}
	
	// echo "Descr =>".$descr."<br/>";
}//function holiday

function dateadd($jam, $menit, $detik, $bulan, $tanggal, $tahun, $interval, $param, $format, $separator){
	global $get_date_add;	
	
	$t = mktime($jam, $menit, $detik, $bulan, $tanggal, $tahun);
	$get_date = date('d M Y H:i:s', $t);
	
	switch($param){
		case "detik": $param="second"; break;
		case "menit": $param="minute"; break;
		case "jam": $param="hour"; break;
		case "hari": $param="day"; break;
		case "bulan": $param="month"; break;
		case "tahun": $param="year";// H:i:s
	}//end switch
	
	$add_time = strtotime($get_date . ' +' . $interval . ' ' . $param);
	
	switch($format){		
		case "short": $get_date_add = date('Y' . $separator . 'm' . $separator . 'd', $add_time); break;
		case "long": $get_date_add = date('Y' . $separator . 'm' . $separator . 'Y H:i:s', $add_time); break;
	}//end switch
	
	return $get_date_add;
}

function selisih($jam_masuk, $jam_keluar) {  
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$m2=(empty($m))? "00": $m;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($y, $m, $d) = explode(":", $tglmasuk);
	list($h, $i, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$i1=(empty($i))? "00": $i;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $i1, $s1, $m, $d, $y);
		
	list($y, $m, $d) = explode(":", $tglkeluar);
	list($h, $i, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$i2=(empty($i))? "00": $i;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $i2, $s2, $m, $d, $y);
	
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

function selisihnormal($jam_masuk, $jam_keluar) {
	global $datenow;
	
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	if($dtAkhir < $dtAwal){//pulang pagi
		$totaljam=date("H:s", (mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir - $dtAwal;	
	}

	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisih1($timeAwal, $timeAkhir){	
   list($h, $m, $s) = explode(":", $timeAwal);  
   $dAwal = mktime($h, $m, $s, "0", "0", "0");  
   
   list($h, $m, $s) = explode(":",$timeAkhir);  
   $dAkhir = mktime($h, $m, $s, "0", "0", "0");  
   
   $dSelisih = $dAkhir - $dAwal;  
   $dJum = ($dSelisih / 60) / 60;  
   if ($dJum < 0) $dJum = 24 - abs($dJum);  
     
   return sprintf("%02d",$dJum);
}

function getDataDay(){
	global $keico_username; global $empid; global $histsumdaily; global $companyid; global $selEmpid;
	global $arrgetDataDay; global $groupid;
	
	// echo "2717 =>".$groupid."<br/>";
	
	
	$ARR=array("");
	$arr_time=array("");
		
	// Set informasi karyawan =======================================================================================
	$start=microtime(true);
	$query="SELECT 
				`empid`, 
				`firstname`, 
				`midname`, 
				`lastname`, 
				`titleid`, 
				`companyid`, 
				`deptid`, 
				`divisionid` 
			FROM 
				`tbempinfa` 
			WHERE 
				`empid` IN (".$selEmpid.")";
	
	$execute=sql_query($query);
	
	while($row=sql_fetch_array($execute)){			
		$name=$row["firstname"];
		$name.=(!empty($row["midname"]))?" " . $row["midname"]: "";
		$name.=(!empty($row["lastname"]))?" " . $row["lastname"]: "";
		$ARR[$row["empid"]]["name"]=$name;
		
		list($a, $b)=explode(",", $row["companyid"]);
		$ARR[$row["empid"]]["company"]=$b;
		
		list($a, $b)=explode(",", $row["divisionid"]);
		$ARR[$row["empid"]]["division"]=$b;
		
		list($a, $b)=explode(",", $row["deptid"]);
		$ARR[$row["empid"]]["dept"]=$b;
		
		list($a, $b)=explode(",", $row["titleid"]);
		$ARR[$row["empid"]]["title"]=$b;
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	
	//===============================================================================================================
	foreach($ARR as $keys => $values){
		if($keys == 0) continue;		
		
		$R=$ARR[$keys];		
		
		$QUERY="SELECT 
					`timein`, 
					`day`, 
					`leaveid`, 
					`timeout`, 
					`datem`, 
					`empid` 
		   FROM 
			   		`rpt_dailytsa` 
		   WHERE 
					`empid` ='$keys' AND 
					`username`='$keico_username'
			
			ORDER BY 
			  		`datem` ASC	";
		
		$execute=sql_query($QUERY);
		$n=0;
		
		while($row=sql_fetch_array($execute)){
			$n++; // Untuk kolom ke-1
				
			$in=trim($row['timein']);
			$out=trim($row['timeout']);
			$day=intval(trim($row['day']));
			$id=$row['empid'];
			$leaveid=trim($row['leaveid']);
				
			if ($in == "" || $in == "-----"){		
				if($day == 2){
					$timein="|||";
				} else if($day == 1) {
					$timein=":::";
				} else if($day == 0) {
					if ($leaveid != ""){
						list($leave, $descr)=explode(',', $leaveid);
						$timein=$leave;
					} else {
						$timein="A";
					}
				}
			} else {
				$timein=$in;
			}
			
			$arr_time[$id][$n]=$timein;
				
			$n++; // Untuk kolom ke-2
			
			if ($out == "" || $out == "-----"){			
				if($day == 2){
					$timeout="|||";
				} else if($day == 1) {
					$timeout=":::";
				} else if($day == "0") {
					if ($leaveid != ""){
						list($leave, $descr)=explode(',', $leaveid);
						$timeout=$leave;
					}else{
						$timeout="A";
					}
				}
			} else {
				$timeout=$out;
			}
			$arr_time[$id][$n]=$timeout;
		}
	}//================================================================================================================
	
	// Mencari total masuk ==========================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid` IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				`timein`<>'' AND 
				`timeout`<>''
			GROUP BY 
				`empid`";
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){
		$ARR[$row["empid"]]["ttlpresent"]=$row["ttl"];
	}
	
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================
	
	// Mencari total tidak masuk ====================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			FROM 
				`rpt_dailytsa` 
			WHERE 
				`empid` IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				`descr`='Record Not Found'
			GROUP BY 
				`empid`";
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){
		$ARR[$row["empid"]]["ttlalpha"]=$row['ttl'];
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================
		
	// Menjumlahkan total tidak valid================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid` IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				(
					(`timein`<>'' AND `timeout`='' AND `timein` <> null) OR 
					(`timein`='' AND `timeout`<>'' AND `timeout` <> null) OR 
					(`timein`=`timeout` and `timein`<>'' and `timeout`<>'')
				)
			GROUP BY 
				`empid`";	
	$execute=sql_query($squery);
	while($row=sql_fetch_array($execute)){
		$ARR[$row["empid"]]["ttlnotvalid"]=$row['ttl'];
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================
		
	// Menjumlahkan total masuk pada hari libur======================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid`IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				((`timein`<>'' and `timeout`<>'') and (`day`='1' or `day`='2'))
			GROUP BY 
				`empid`";
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){
		$ARR[$row["empid"]]["ttlabshol"]=$row['ttl'];
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================

	// Mencari total libur weekend ==================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			FROM 
				`rpt_dailytsa` 
			WHERE 
				`empid` IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				`day`='1'
			GROUP BY 
				`empid`";
				
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){		
		$ARR[$row["empid"]]["ttllibur"]=$row['ttl'];
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================
		 
	// Mencari total libur holiday===================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`,
				COUNT(`empid`) AS `ttl` 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid` IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				`day`='2'
			GROUP BY 
				`empid`";	
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){		
		$ARR[$row["empid"]]["ttlholiday"]=$row['ttl'];
	}
	
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================	
	
	//Mencari Selisih Dari Early Out=================================================================================
	$squery="SELECT 
				* 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid`IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				(`timein`<>'' AND `timeout`<>'')";
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){
		$selisih_early="";	
		$ear_tot_minute="";
		$ear_tot_hour="";
		$sal_tot_minute="";
		$sal_tot_hour="";
		$jam_masuk="";
		$jam_pulang="";
	
		$jam_masuk=$row['timein'];
		$jam_pulang=$row['timeout'];
		// $S="SELECT * FROM `tbaoutpermita` WHERE `empid`='".$row['empid']."' AND `datet`='".$row['datem']."' and `approved`='c' and `approved2`='c'";
		$S="SELECT * FROM `tbaoutpermita` WHERE `empid`='".$row['empid']."' AND `datet`='".$row['datem']."'";
		// ECHO $S."<br/>";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$jam_early=$D['during'];
		$shift_early=$row['shiftid'];
		
		
		$S="SELECT * FROM `tbtshifta` WHERE `shiftgroup`='$groupid' and `shiftworkname`='$shift_early' AND `shiftworktype`='work'";
		// echo $S."<br/>";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$shiftin_early=$D['shiftin'];
		$shiftout_early=$D['shiftout'];
		// echo "3016 =>".$ear_tot_hour."-empid =>".$row['empid']."-datem =>".$row['datem']."<br/>";
		if($jam_early<>""){
			 // echo "3005 =>".$shiftout_early." - ".$jam_early."  === ".$row['datem']."<br/>";
			$selisih_early= selisihnormal($jam_early,$shiftout_early);
			/*if($row['empid']=="15001"){
				echo "3021=>".$selisih_early." jam early:".$jam_early." Shift out:".$shiftout_early."<br/>";
				echo "3022 tot minute=>".$ear_tot_minute."<br/>";
				echo "3033 tot hour=>".$ear_tot_hour."<br/>";
			}*/
			list($earhour,$earminute)=explode(":",$selisih_early);
			
			$ear_tot_minute = intval($ear_tot_minute) + $earminute;
			
			if($ear_tot_minute>=60){
				$ear_tot_minute-=60;
				$ear_tot_hour++;
			}
			$ear_tot_hour = intval($ear_tot_hour) + $earhour;
			
			// $TOTAL_selisih_early+=$selisih_early;
			$ARR[$row["empid"]]["ttlearly"]=sprintf("%02d",$ear_tot_hour).":".sprintf("%02d",$ear_tot_minute);
			if($row['empid']=="15001"){
				// echo $ARR[$row["empid"]]["ttlearly"]."<br/>";
			}
			// ECHO $TOTAL_selisih_early."<BR/>";
		}
		
		if($jam_masuk<>"" && $shiftin_early<>""){
			if($jam_masuk>$shiftin_early){
			 // echo "3005 =>".$shiftout_early." - ".$jam_early."  === ".$row['datem']."<br/>";
			$selisih_actual_late= selisihnormal($shiftin_early,$jam_masuk);
			// echo "shiftin =>".$shiftin_early." Jam Masuk =>".$jam_masuk. " Selisih =>".$selisih_actual_late." Date=>".$row['datem']."<br/>";
			
			list($salhour,$salminute)=explode(":",$selisih_actual_late);
			list($sal_tot_hour,$sal_tot_minute)=explode(":",$ARR[$row["empid"]]["ttlactuallate"]);
			$sal_tot_minute = intval($sal_tot_minute) + $salminute;
			
			if($sal_tot_minute>=60){
				$sal_tot_minute-=60;
				$sal_tot_hour++;
			}
			$sal_tot_hour = intval($sal_tot_hour) + $salhour;
			
			// $TOTAL_selisih_early+=$selisih_early;
			
			$ARR[$row["empid"]]["ttlactuallate"]=sprintf("%02d",$sal_tot_hour).":".sprintf("%02d",$sal_tot_minute);
			// ECHO $TOTAL_selisih_early."<BR/>";
				// echo "AKHIR =>".$ARR[$row["empid"]]["ttlactuallate"]."<BR/>";
			}
		}
		
		
		// echo "3005 =>".$shiftout_early." - ".$jam_early."  === ".$row['datem']."<br/>";
		// echo "3002 =>".$S."<br/>";
		
	}
	
	// exit;
	
	// Mencari total terlambat ======================================================================================
	$start=microtime(true);
	$squery="SELECT 
				`empid`, 
				COUNT(`empid`) AS `ttl` 
			 FROM 
			 	`rpt_dailytsa` 
			 WHERE 
			 	`empid`IN (".$selEmpid.") AND 
				`username`='$keico_username' AND 
				(`timein`<>'' AND `timeout`<>'' AND `timein` <> null AND `timeout` <> null) AND 
				(`late`<>'' and `late`<>'00:00')
			GROUP BY 
				`empid`";
	$execute=sql_query($squery);
	
	while($row=sql_fetch_array($execute)){		
		$ARR[$row["empid"]]["ttlintlate"]=$row['ttl'];
	}
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	sql_free_result($execute);
	$end=microtime(true);
	//===============================================================================================================
	
	// Mencari total workin, total normal hour, total late, total overtime, total jam 1 OT, total jam 2 OT,
	// total jam 3 OT, total jam 4 OT ===============================================================================
	$start=microtime(true);
	$query="SELECT 
				`empid`, 
				SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`totalworking`, time)))) as `totalworking`, 
				SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `normalhour`, 
				SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttlLate`, 
				SUM(CONVERT(`overtime`, DECIMAL) * 3600) as `ttlOvertime`, 
				SUM(CONVERT(`hour_ot1`, DECIMAL) * 3600) AS `ttl1`, 
				SUM(CONVERT(`hour_ot2`, DECIMAL) * 3600) AS `ttl2`, 
				SUM(CONVERT(`hour_ot3`, DECIMAL) * 3600) AS `ttl3`, 
				SUM(CONVERT(`hour_ot4`, DECIMAL) * 3600) AS `ttl4` 
			FROM 
				`rpt_dailytsa` 
			WHERE 
				`empid` IN (".$selEmpid.") AND `username`='$keico_username' 
			GROUP BY 
				`empid`";
	
	$query2="SELECT 
				`empid`, 
				CONVERT(
					TIME, CAST(
						DATEADD(
							SS, SUM(DATEDIFF(
								SECOND, 0, CAST(
									[totalworking] AS TIME
								)
							)
						), 0
					) AS CHAR(20)
				) AS [totalworking], 
				CONVERT(
					TIME, CAST(
						DATEADD(
							SS, SUM(DATEDIFF(
								SECOND, 0, CAST(
									[normalhour] AS TIME
								)
							)
						), 0
					) AS CHAR(20)
				) AS [normalhour], 
				CONVERT(
					TIME, CAST(
						DATEADD(
							SS, SUM(
								DATEDIFF(SECOND, 0, CAST(
									[late] AS TIME
								)
							)
						), 0
					) AS CHAR(20)
				) AS [ttlLate], 
				SUM(CONVERT(FLOAT, [overtime]) * 3600) AS [ttlOvertime], 
				SUM(CONVERT(FLOAT, [hour_ot1]) * 3600) AS [ttl1], 
				SUM(CONVERT(FLOAT, [hour_ot2]) * 3600) AS [ttl2], 
				SUM(CONVERT(FLOAT, [hour_ot3]) * 3600) AS [ttl3], 
				SUM(CONVERT(FLOAT, [hour_ot4]) * 3600) AS [ttl4], 
			FROM 
				[dbo].[rpt_dailytsa] 
			WHERE 
				[empid] IN (".$selEmpid.") and [username]='$keico_username'
			GROUP BY 
				[empid]";
	
	$sql=sql_query($query, $query2);
	while($row=sql_fetch_array($sql)){
		// Menjumlahkan total bekerja ===============================================================================
		list($a, $b)=explode(":", $row['totalworking']);
		$ARR[$row["empid"]]["vwork"]=(intval($b) * 60) + (intval($a) * 3600);
		$ARR[$row["empid"]]["ttlwork"]=gmdate("H:i", $ARR[$row["empid"]]["vwork"]);
		//===========================================================================================================
		
		// Menjumlahkan total normal bekerja ========================================================================
		list($a, $b)=explode(":", $row['normalhour']);
		$ARR[$row["empid"]]["vnrml"]=(intval($b) * 60) + (intval($a) * 3600);
		$ARR[$row["empid"]]["ttlnrml"]=gmdate("H:i", $ARR[$row["empid"]]["vnrml"]);
		//===========================================================================================================
		
		// Menjumlahkan total terlambat (Time) ======================================================================
		list($a, $b)=explode(":", $row['ttlLate']);
		$ARR[$row["empid"]]["vlate"]=(intval($b) * 60) + (intval($a) * 3600);
		$ARR[$row["empid"]]["ttllate"]=gmdate("H:i", $ARR[$row["empid"]]["vlate"]);
		
		$query="SELECT 
					COUNT(`late`) AS `ttlintlate` 
				FROM 
					`rpt_dailytsa` 
				WHERE 
					`empid` IN (".$row["empid"].") AND `late`> '00:00' AND `username`='$keico_username'";
	
		$exec=sql_query($query, $query2);
		$rs=sql_fetch_array($exec);
		$ARR[$row["empid"]]["ttlintlate"]=$rs["ttlintlate"];
		//===========================================================================================================
		
		// Menjumlahkan total overtime ==============================================================================
		$ARR[$row["empid"]]["vot"]=$row['ttlOvertime'];
		$ARR[$row["empid"]]["ttlot"]=gmdate("H:i", $row['ttlOvertime']);
		//===========================================================================================================
		
		// Menjumlahkan total overtime per jam ======================================================================
		$ARR[$row["empid"]]["hvot1"]=$row['ttl1'];
		$ARR[$row["empid"]]["hot1"]=gmdate("H:i", $row['ttl1']);
		
		$ARR[$row["empid"]]["hvot2"]=$$row['ttl2'];
		$ARR[$row["empid"]]["hot2"]=gmdate("H:i", $row['ttl2']);
		
		$ARR[$row["empid"]]["hvot3"]=$row['ttl3'];
		$ARR[$row["empid"]]["hot3"]=gmdate("H:i", $row['ttl3']);
		
		$ARR[$row["empid"]]["hvot4"]=$row['ttl4'];
		$ARR[$row["empid"]]["hot4"]=gmdate("H:i", $row['ttl4']);
		//===========================================================================================================
	}
	if(sql_error($sql)) echo sql_error($sql)."<br />";
	sql_free_result($sql);
	$end=microtime(true);
	//===============================================================================================================

	// Menghitung Jumlah Leave Permit ===============================================================================
	$start=microtime(true);
	$ncount=0;
	$query="SELECT 
				`leaveid`, 
				`leavename` 
			FROM 
				`tbtleavea` 
			ORDER BY 
				`leaveid` ASC";
	
	$qmysql=sql_query($query);
	while($qr=sql_fetch_array($qmysql)){
		$ncount++;
		
		$squery="SELECT 
					`empid`,
					COUNT(`empid`) AS `ttl` 
				 FROM 
				 	`rpt_dailytsa` 
				 WHERE 
					`empid` IN (".$selEmpid.") AND 
				 	`leaveid`='" . $qr['leaveid'] . "," . $qr['leavename'] . "' AND 
					`username`='$keico_username'
				GROUP BY 
					`empid`";
		$smysql=sql_query($squery);
		while($sr=sql_fetch_array($smysql)){
			$ARR[$sr["empid"]]["ttlleave"][$ncount]=$sr['ttl'];
		}
		if(sql_error($smysql)) echo sql_error($smysql)."<br />";
		sql_free_result($smysql);
	}	
	if(sql_error($qmysql)) echo sql_error($qmysql)."<br />";
	sql_free_result($qmysql);
	$end=microtime(true);
	//===============================================================================================================
	
	// ARR(name, company, division, dept, title, ttlpresent, ttlalpha, ttlnotvalid, ttllibur, ttlholiday, ttlintlate,
	// vwork, ttlwork, vnrml, ttlnrml, vlate, vot, ttlot, hvot1, hot1, hvot2, hot2, hvot3, hot3, hvot4, hot4
	// ttlleave)
	
	$numleave=$ncount;
	$squery1="INSERT INTO `rep_sum_daily` (
				`username`, 
				`empid`, 
				`name`, 
				`companyid`, 
				`titleid`, 
				`deptid`, 
				`vt_normal`, 
				`tot_normal`, 
				`vt_jam_kerja`,	
				`tot_jam_kerja`, 
				`vt_terlambat`, 
				`tot_terlambat`, 
				`vt_ot1`, 
				`tot_ot1`, 
				`vt_ot2`, 
				`tot_ot2`, 
				`vt_ot3`, 
				`tot_ot3`, 
				`vt_ot4`, 
				`tot_ot4`, 
				`vt_overtime`, 
				`real_overtime`,
				`tot_overtime`,
				`vt_srtlbr`, 
				`tot_srtlbr`, 
				`masuk`, 
				`masuklibur`, 
				`tdk_masuk`, 
				`lbr_kerja`, 
				`hari_libur`, 
				`tdk_lengkap`, 
				`late`, ";
	
	$output1="";
	
	for ($i=1;$i<=62;$i++){
		$output1.="`day_".$i."`, ";
	}

	for($i=1;$i<=$numleave;$i++){
		$output1.="`leave".$i."`, ";
	}

	$output1.="	`Non_Shift`, 
				`Shift_1`, 
				`Shift_2`, 
				`Shift_3`,
				`tot_early`,
				`actual_late`
			  ) ";

	$squery1.=$output1;
	
	$squery2="";
	
	foreach($ARR as $keys => $values){
		if($keys == 0) continue;		
		
		$R=$ARR[$keys];		
		
		if ($squery2 != "")	$squery2.=",";
		else $squery2="VALUES ";
				
		$output2="";
			
		$squery2.="(
					'$keico_username'     			/*`username`*/, 
					'$keys'     					/*`empid`*/, 
					'{$R["name"]}'     				/*`name`*/, 
					'{$R["company"]}'     			/*`companyid`*/, 
					'{$R["title"]}'     			/*`titleid`*/, 
					'{$R["dept"]}'     				/*`deotid`*/, 
					'{$R["vnrml"]}'     			/*`vt_nrml`*/, 
					'{$R["ttlnrml"]}'     			/*`tot_normal`*/, 
					'{$R["vwork"]}'     			/*`vt_jam_kerja`*/, 
					'{$R["ttlwork"]}'     			/*`tot_jam_kerja`*/, 
					'{$R["vlate"]}'     			/*`vt_terlambat`*/, 
					'{$R["ttllate"]}'     			/*`tot_terlambat`*/, 
					'{$R["hvot1"]}'    		 		/*`vt_ot1`*/, 
					'{$R["hot1"]}'     				/*`tot_ot1`*/, 
					'{$R["hvot2"]}'     			/*`vt_ot2`*/, 
					'{$R["hot2"]}'     				/*`tot_ot2`*/, 
					'{$R["hvot3"]}'     			/*`vt_ot3`*/, 
					'{$R["hot3"]}'     				/*`tot_ot3`*/, 
					'{$R["hvot4"]}'    		 		/*`vt_ot4`*/, 
					'{$R["hot4"]}'     				/*`tot_ot4`*/, 
					'{$R["vot"]}'     				/*`vt_overtime`*/, 
					'{$R["ttlot"]}'     			/*`real_overtime`*/,
					'{$R["ttlot"]}'     			/*`tot_overtime`*/,
					''     							/*`vt_srtlbr`*/, 
					''     							/*`tot_srtlbr`*/, 
					'".intval($R["ttlpresent"])."'  /*`masuk`*/, 
					'".intval($R["ttlabshol"])."'   /*`masuklibur`*/, 
					'".intval($R["ttlalpha"])."'	/*`tdk_masuk`*/, 
					'".intval($R["ttllibur"])."'    /*`lbr_kerja`*/, 
					'".intval($R["ttlholiday"])."'  /*`hari_libur`*/, 
					'".intval($R["ttlnotvalid"])."' /*`tdk_lengkap`*/, 
					'".intval($R["ttlintlate"])."'  /*`late`*/, ";		

		for ($i=1; $i <= 62; $i++){
			$val=$arr_time[$keys][$i];
			$output2.="'$val', ";
		}

		for($i=1; $i <= $numleave; $i++){
			if(is_array($R["ttlleave"]))
				$output2.="'" . intval($R["ttlleave"][$i]) ."', ";
			else
				$output2.="'0', ";
		}

		$output2.="	' '     						/*`Non_Shift`*/, 
					' '     						/*`Shift_1`*/, 
					' '     						/*`Shift_2`*/, 
					' '     						/*`Shift_3`*/,
					'".$R['ttlearly']."',
					'".$R['ttlactuallate']."')";
		$squery2.=$output2;			
	}
	
	$squery=$squery1 . " ".$squery2;
	
	if($squery2 != ""){
		$return=sql_query($squery);
		if(sql_error($return)) echo sql_error($return)."<br />";
		sql_free_result($return);
	}
	
	$end=microtime(true);
}

function convertdectotime($data){
	$hours = floor($data);
	$mins = round(($data - $hours) * 60);
	return $hours . ":" . $mins;
}

function date1_diff($start, $end){
        $sdate = strtotime($start);
        $edate = strtotime($end);

        $time = $edate - $sdate;
		
        if($time >= 0 && $time <= 59) {
    	    $timeshift = $time.' seconds ';  // Seconds
        } elseif($time >= 60 && $time <= 3599) {
			$pmin = ($edate - $sdate) / 60; // Minutes + Seconds
			$premin = explode('.', $pmin);               
			$presec = $pmin-$premin[0];
			$sec = $presec * 60;
			$timeshift = $premin[0].' min '.round($sec,0).' sec ';
        } elseif($time >= 3600 && $time <= 86399) {
			$phour = ($edate - $sdate) / 3600; // Hours + Minutes
			$prehour = explode('.', $phour);               
			$premin = $phour - $prehour[0];
			$min = explode('.', $premin * 60);               
			$presec = '0.' . $min[1];
			$sec = $presec * 60;
			$timeshift = $prehour[0]. ' hrs ' . $min[0] . ' min ' . round($sec,0) . ' sec ';
        } elseif($time >= 86400) {
			$pday = ($edate - $sdate) / 86400; // Days + Hours + Minutes
			$preday = explode('.', $pday);
			$phour = $pday-$preday[0];
			$prehour = explode('.', $phour * 24);
			$premin = ($phour * 24) - $prehour[0];
			$min = explode('.', $premin * 60);               
			$presec = '0.' . $min[1];
			$sec = $presec * 60;               
			$timeshift = $preday[0] . ' days ' . $prehour[0] . ' hrs ' . $min[0] . ' min ' . round($sec,0) . ' sec ';
        }
        return $timeshift;
}

function search_group_schedule($groupid, $datet){
	global $arrschedule; global $bolschgroup;
	
	$bolschgroup=0;	
	if ($arrschedule != ''){
		$fnd=array_search($groupid, $arrschedule);
		if ($fnd) $bolschgroup=1;
	}
}
	
function calc_overtime($otid, $realot, $kode_hari){
	global $arrot; global $arrotr;
	
	
	
	//dipisahkan antara jam dan menitnya
	list($jam, $menit) = explode(":", $realot);

	//$menit=($menit * 60) / 100;
	$menit=(int)(empty($menit))?"00":$menit;
	
	$jam=(int)((empty($jam))?"00":$jam)*60;	
	$totalot=$jam+$menit;
	
	if ($kode_hari=='0'){					
		$strsql="SELECT `payotid` FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";			
		$ex=sql_query($strsql);
		$adadata=sql_fetch_array($ex);
		
		sql_free_result($adadata);
		
		if(sql_error($adadata)) echo sql_error($adadata)."<br />";
		
		if ($adadata)
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";
		else
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";	
	}else {
		$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='holiday'";	
	}
	
	$ex=sql_query($strsql);
	
	while ($data=sql_fetch_array($ex)){		
		for ($i=1;$i<=5;$i++){					
			if (($data['h'.$i])>0) {
				for ($t=1;$t<=$data['h'.$i];$t++){
					if(($totalot/60)>=1){						
						$arrot[$i]=$arrot[$i]+60;						
						$totalot=$totalot-60;							
					}else{						
						$arrot[$i]=$arrot[$i]+$totalot;
						$totalot=0;	//															
						if ($totalot<=0){ break;}
					}
				}
			}elseif (($data['h'.$i])=="-1") {												
				$arrot[$i]=$totalot;	
				$totalot=0;						
				if ($totalot<=0){ break;}				
			}
		}//end for		

		//lalu kalikan dengan multiple pengalian
		for ($i=1;$i<=5;$i++){			
			if ($data['h'.$i]<>"0"){ 				
				$arrot[$i]=round(($arrot[$i]/60)*($data['x'.$i]),2);			
			}
		}			
	}//end while	
	sql_free_result($ex);	
	if(sql_error($ex)) echo sql_error($ex)."<br />";
}//end function

//Function SumMonthly

function SumMonthly(){
	global $dataemp; global $dataempresign; global $fieldhist; global $datagroup; global $datashift;
	global $tblhist; global $datareadot; global $datatitle; global $dataempstsid; global $from_date;
	global $fromdate; global $dataot; global $data; global $from_date2; global $groupid; global $mk; 	
	global $arrrawdata; global $shiftgroup; global $titleid; global $datepicker; global $emp_resign; 
	global $strreport; global $from_years; global $from_month; global $datepicker2; global $shiftid;
	global $arrrawdataemptgl; global $empstsid; global $to_month; global $otid; global $arrgroupsch; 
	global $to_years; global $rawdataemp; global $dttglrecord; global $groupid; global $emp_read_ot; 
	global $arrrawdataemp; global $int; global $to_date; global $reader;
	
	$dataemp[$int] = $data['empid'];	
	$datagroup[$int] = $data['groupid'];	//schedule
	$datashift[$int] = $data['shiftid'];	//shift	
	$dataot[$int]= $data['otid'];//overtime ID
	$datareadot[$int]= $data['ovrautoid'];//baca status overtime(no,spl,auto)
	$datatitle[$int]= $data['titleid'];//baca titleid
	$dataempstsid[$int]= $data['empstsid'];//employee status (kontrak,permanen,daily)
	$dataempresign[$int]= $data['resigndate'];//resign status (kontrak,permanen,daily)
	
	if(is_null($dataempresign[$int]) || $dataempresign[$int]=="0000-00-00")
		$dataempresign[$int]="9999-99-99"; 
	else 
		$dataempresign[$int]=$dataempresign[$int]; 
	
	$empid=$dataemp[$int];
	
	$from_date2= $fromdate;	
	
	$datestart=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, 1, $from_years));
	$dateuntil=date("Y-m-d", mktime(0, 0, 0, $from_month + 1, 1, $from_years));
	
	$datestart2=date("Y-m-d", mktime(0, 0, 0, $to_month - 1, 1, $to_years));
	$dateuntil2=date("Y-m-d", mktime(0, 0, 0, $to_month + 1, 1, $to_years));
	
	$arrgroupsch=array();
	$num=0;
	/*$query="SELECT `groupid`, `datefr`, `datetl` FROM `tbatimescha` WHERE `empid` = '$empid' AND ((`datefr` 
			>= '{$datestart}' AND `datefr` <= '{$dateuntil}') OR (`datetl` >= '{$datestart2}' AND `datetl` 
			<= '{$dateuntil2}')) ORDER BY `noletter` ASC";	
	$exe=sql_query($query);	
	while($row=sql_fetch_array($exe)):
		$datefr=strtotime($row["datefr"]);
		$datetl=strtotime($row["datetl"]) + 86400;
		$duration=$datetl - $datefr;
		for($i = $datefr; $i <= $datetl; $i++):
			$arrgroupsch[date("Y-m-d", $i)]=$row["groupid"];
			$i+=86400;
		endfor;
		$num=1;
	endwhile;		
	sql_free_result($exe);
	if(sql_error($exe)) echo sql_error($exe)."<br />";	*/
	
	if($num == 0){
		$groupid=$data["groupid"];
		$datefr=strtotime($datepicker);
		$datetl=strtotime($datepicker2) + 86400;
		$duration=$datetl - $datefr;
		for($i = $datefr; $i <= $datetl; $i++):
			$arrgroupsch[date("Y-m-d", $i)]=$groupid;
			$i+=86400;
		endfor;
	}
	
	//cari shiftchange berdasarkan data yang diambil dari user tsb
	$dt1=date("Y-m-d", strtotime($from_years."-".$from_month."-".$from_date));
	$dt2=date("Y-m-d", strtotime($to_years."-".$to_month."-".$to_date));
	
	$intshiftchange=0;	
	$sqlR="SELECT `empid`, `datet`, `newshift`, `descr` FROM `tbashfchga` WHERE `empid`='$empid' 
		  AND (datet BETWEEN '$dt1' AND '$dt2')";	
	$RqueryR=sql_query($sqlR);
	sql_free_result($RqueryR);
	if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
	
	$intshiftchange++;
	$arrshiftchange[$intshiftchange]=array("empid" => $r['empid'], "datet" => $r['datet'], 
										   "newshift" => $r['newshift'], "descr" => $r['descr']);
			
	//load raw data	
	//cek dulu schedule yang hari kemarin ada yang pulang lewat hari	
	list($a, $b, $c)=explode("-", $datepicker);		
	$mk=date('Y-m-d', mktime(0, 0, 0, $b, $a - 1, $c));
	
	//schedule ($mk); //cek schedulenya dulu (antisipasi kalau data yang pulang pagi)			
	if ($shiftid != '')	shift($mk);
	
	$titleid=strtolower($datatitle[$int]);//di set jabatannya
							
	$dt1=date("Y-m-d", strtotime($from_years . "-" . $from_month . "-" . $from_date) - 86400);
	$dt2=date("Y-m-d", strtotime($to_years . "-" . $to_month . "-" . $to_date) + 86400);	
	
	$h=0;
	$j=0;	
	
	$sqlR="SELECT `empid`, `datet`, `time`, `fk`, `nodeid`, `mode` FROM `tbarawdata` WHERE 
			`empid`='$empid' AND (`datet` BETWEEN '$dt1' AND '$dt2') ORDER BY `datet` 
			ASC, `time` ASC";
	// echo "3509 =>".$sqlR."<br/>";
	$RqueryR=sql_query($sqlR);
	// echo $sqlR;
	
	while($r=sql_fetch_array($RqueryR)){ 
		$h++;
		
		$drv1="dlv-drv,delivery driver";
		$drv2="dlv-hlp,delivery helper";
		
		if (strtolower($datatitle[$int])==$drv1 || strtolower($datatitle[$int])==$drv2){
			if ($r['fk']<>"-1"){
				if ((($reader==1 && ($r['mode'] == 4|| $r['mode'] == 12))/*FP*/ || 
				  ($reader==2 && $r['mode'] == 2)/*CD*/ || ($reader==3 && $r['mode'] == 2) /*CD & FP*/|| 
				  ($reader==3 && ($r['mode'] == 4 || $r['mode'] == 12))/*CD & FP*/ || ($r['mode'] == 1 || $r['mode'] == 0/*Manual*/))){
					$j++;	
					
					$value=$r['time']."^_^".$r['fk']."^_^".$r['nodeid']."^_^".$r['flag']."^_^".$r['mode'];
					
					$arrrawdata[$r['empid']][$r['datet']][]=array("time" => $r["time"], "fk" => $r['fk'], 
																  "nodeid" => $r['nodeid'], "flag" => '0', 
																  "mode"=>$r['mode']);				
					$arrrawdataemptgl[$r['empid']][$r['datet']][]=1;		
					$arrrawdataemp[$r['empid']][$r['datet']][]=$r['fk'];			
					$rawdataemp[$r['empid']][$r['datet']][]=$value;	
				}
			}
		}else{				
			//antisipasi jika data yang pertama adalah out maka gak diambil
			if (($data['fk']=='31') && ($j=='0')){
			}else{
				if ((($reader==1 && ($r['mode'] == 4 || $r['mode'] == 12))/*FP*/ || 
				  ($reader==2 && $r['mode'] == 2)/*CD*/ || ($reader==3 && $r['mode'] == 2) /*CD & FP*/|| 
				  ($reader==3 && ($r['mode'] == 4 || $r['mode'] == 12))/*CD & FP*/ || ($r['mode'] == 1 || $r['mode'] == 0/*Manual*/))){
					$j++;	
					
					$combStr=$r['empid']."^_^".$r['datet'];
					$fk=$r['fk'] == "-1"? "0": $r['fk'];
					$value=$r['time']."^_^".$fk."^_^".$r['nodeid']."^_^".$r['flag']."^_^".$r['mode'];
					
					$arrrawdata[$r['empid']][$r['datet']][]=array("time" => $r["time"], "fk" => $r['fk'], 
																  "nodeid" => $r['nodeid'], "flag"=>'0', 
																  "mode" => $r['mode']);
					$arrrawdataemptgl[$r['empid']][$r['datet']][]=1;					
					$arrrawdataemp[$r['empid']][$r['datet']][]=$r['fk'];			
					$rawdataemp[$r['empid']][$r['datet']][]=$value;		
					
				}
			}					
		}
	}	
	sql_free_result($RqueryR);
	if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
	
	//================================END Raw Data==========================================================			
	//baru lakukan pemprosesan									
	$empid=$dataemp[$int]; //nomor empid
	$shiftgroup=$datashift[$int]; //nama grup shift	
	$groupid=$datagroup[$int];	//nama grup id schedule
	$otid=$dataot[$int]; //nama group overtime
	$titleid=$datatitle[$int];
	$empstsid=$dataempstsid[$int];//employee status
	$emp_resign=$dataempresign[$int];//tanggal resign
	$emp_read_ot=$datareadot[$int];//baca status overtimenya
}

function delHist($action="",$WH=""){
	global $datepicker; global $datepicker2; 
	
	$WHERE=$WH;
	
	if($action != 1){
		$empid="";
		$Q="SELECT b.`empid` FROM `tbempinfa` b WHERE 1=1".$WHERE;
		$M=sql_query($Q);
		while($D=sql_fetch_array($M)){
			if($empid<>"") $empid.=", ";
			
			$empid.="'".$D['empid']."'";
		}
	
		$NOW=date("Y-m-d");
		list($Y, $M, $D)=explode("-", $NOW);
		$ACTIVE=date("Y-m-d", mktime(0, 0, 0, $M - 2, $D, $Y));
		list($Y2, $M2, $D2)=explode("-", $ACTIVE);
					
		$valid=0;
		
		$arr=array(1 => "weekly", "recap", "graphic");
		
		if($ACTIVE >= $datepicker && array_search(strtolower($action), $arr) == 0){
			if($ACTIVE <= $datepicker2){
				$st=$ACTIVE;
				$nd=$datepicker2;
				$valid=1;
			} else {
				$st=$datepicker;
				$nd=$datepicker2;
			}
		} else {			
			$st=$datepicker;
			$nd=$datepicker2;
			$valid=1;
		}
		
		if($valid == 1){
			list($Y, $M, $D)=explode("-", $st);
			list($Y2, $M2, $D2)=explode("-", $nd);
			
			if($Y != $Y2) $different=1; else $different=0;
			
			for($i=$Y; $i <= $Y2; $i++){
				if($different == 1){
					if($i == $Y){
						$start=$st;	
						$end=$i . "-12-31";	
					} else if($i == $Y2){
						$start=$i . "-01-01";	
						$end=$nd;	
					} else {
						$start=$i . "-01-01";	
						$end=$i . "-12-31";	
					}
				} else {
					$start=$st;	
					$end=$nd;	
				}
				
				
				$sqlR="DELETE FROM `dailytsa_{$i}` WHERE `empid` IN (".$empid.") 
						AND `datem` BETWEEN '$start' AND '$end'";
				sql_query($sqlR);	
				$J=microtime(true);
				$time=$J -$H ;
				
				sql_free_result($hasil);		
				//if(sql_error($hasil)) echo sql_error($hasil)."<br />";
			}
			
		}
					
		// Hapus data history Monthly	
		$DT1=$GLOBALS["datepicker"];
		list($Y1, $M1, $D1)=explode("-", $DT1);
		$DT2=$GLOBALS["datepicker2"];
		list($Y2, $M2, $D2)=explode("-", $DT2);
		
		if($Y1 != $Y2) $different=1; else $different=0;
			
		for($i=$Y1; $i <= $Y2; $i++){
			if($different == 1){
				if($i == $Y1){
					$start=$st;	
					$end=$i . "-12-31";	
				} else if($i == $Y2){
					$start=$i . "-01-01";	
					$end=$nd;	
				} else {
					$start=$i . "-01-01";	
					$end=$i . "-12-31";	
				}
			} else {
				$start=$st;	
				$end=$nd;	
			}
			
			// Kedepannya nanti dikasih filter empid, company, division, title
			$sql="DELETE FROM `monthlytsa_".$i."` WHERE `datem` BETWEEN '$start' AND '$end'";			
			
			$return=sql_query($sql); 
			sql_free_result($return);
			//if(sql_error($return)) echo sql_error($return)."<br />";
		}
	}	
}

function getHist($WH=""){
	global $histdaily; global $histmonthly; global $datepicker; global $datepicker2; global $keico_username;
	
	$histdaily=array();
	$histmonthly=array();
	
	$dt1=$GLOBALS["datepicker"]; // Tanggal mulai proses
	$dt2=$GLOBALS["datepicker2"]; // Tanggal akhir proses
	$dt3=date("Y-m-d"); // Tanggal saat ini
	
	list($a1, $b1, $c1)=explode("-", $dt1);
	list($a2, $b2, $c2)=explode("-", $dt2);
	list($a3, $b3, $c3)=explode("-", $dt3);
	
	$dt4=date("Y-m-d", mktime(0, 0, 0, $b3 - 2, $c3, $a3)); // Tanggal 2 bulan yang lalu dari saat ini
	list($a4, $b4, $c4)=explode("-", $dt4);
	
	$loop=$a2 - $a1 + 1; // Parameter pengulangan
	$d_start=$c1; // Parameter hari awal proses
	$m_start=$b1; // Parameter bulan awal proses
	$d_end=$c2; // Parameter hari akhir proses
	$m_end=$b2; // Parameter bulan akhir proses

	if($dt2 > $dt4){
		$loop=$a4 - $a1 + 1; // Parameter pengulangan diset kembali
		$d_end==$c4; // Parameter hari akhir proses di jadikan sama dengan hari akhir bulan berlaku
		$m_end=$b4; // Parameter bulan akhir proses di jadikan sama dengan hari akhir bulan berlaku
	}
	
	$query="";
	for($i=1; $i <= $loop; $i++){
		$year=($i - 1) + $a1;
		
		if($i == $loop && $i == 1){
			$date1=$year . "-" . $m_start . "-" . $d_start;
			$date2=$year . "-" . $m_end . "-" . $d_end;
		} else {
			if($i == 1){
				// Penentuan tanggal penyaringan data awal
				$date1=$year . "-" . $m_start . "-" . $d_start;
				$date2=$year . "-12-31";
			} else if($i == $loop){
				// Penentuan tanggal penyaringan data akhir
				$date1=$year . "-01-01";
				$date2=$year . "-" . $m_end . "-" . cal_days_in_month(CAL_GREGORIAN, $m_end, $year);
				
				$i=$loop;
			} else {
				$date1=$year . "-01-01";
				// Penentuan tanggal penyaringan data pertengahan
				$date2=$year . "-12-31";	
			}
		}
		
		// Nama table yang ingin di view
		$tbl="dailytsa_" . $year;
		// Periksa keberadaan table pada database history
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}
		sql_free_result($sql);	
		
		if($num > 0){
			// Memasukan script kedalam memory	
			if($query != "") $query.=" UNION ALL ";
			$query.="SELECT a.* FROM `{$tbl}` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` 
					WHERE a.`datem` BETWEEN '$date1' AND '$date2'".$WH;
			
			// Update flags history daily
			$script="UPDATE `{$tbl}` SET `flags` = '1' WHERE `datem` BETWEEN '$date1' AND '$date2'";
			$sql=sql_query($script);
			//if(sql_error($return)) echo sql_error($return)."<br />";
		}
	}
	
	// Eksekusi query yang sudah dijadikan group
	if($query != ""){
		$sql=sql_query($query);
		$num=sql_num_fields($sql);
		
		while($r=sql_fetch_array($sql)){
			$histdaily[$r['empid']][$r['datem']]['date']=$r['datem'];
			
			// Nilai values daily untuk dimasukan kedalam table
			$script="'".$r["empid"]."', '".$r["datem"]."', '".$r["shiftid"]."', '".$r["leaveid"]."', 
					'".$r["timein"]."', '".$r["timeout"]."', '".$r["breakout"]."', '".$r["breakin"]."', 
					'".$r["late"]."', '".$r["latebreak"]."', '".$r["totalworking"]."', '".$r["projectid"]."', 
					'".$r["normalhour"]."', '".$r["splin"]."', '".$r["splout"]."', '".$r["hour_ot1"]."', 
					'".$r["hour_ot2"]."', '".$r["hour_ot3"]."', '".$r["hour_ot4"]."', '".$r["overtime"]."',
					 '".$r["datem_out"]."', '".intval($r["day"])."', '".$r["temp5"]."', '".$r["descr"]."'";
					
			$histdaily[$r['empid']][$r['datem']]['query']=$script;
			
			$script="'".$r["empid"]."', '".$r["datem"]."', 'c', '".$r["shiftid"]."', '".$r["leaveid"]."', 
					'".$r["timein"]."', '".$r["timeout"]."', '".$r["datem_out"]."', '".$r["projectid"]."', 
					'".$r["normalhour"]."', '".$r["overtime"]."', '".$r["descr"]."', '".intval($r["day"])."', 
					'".$r["latebreak"]."', '".$r["late"]."', ''";
					
			$histmonthly[$r['empid']][$r['datem']]['query']=$script;
		}		
		sql_free_result($sql);		
		//if(sql_error($sql)) echo sql_error($sql)."<br />";
	}
}

function insHDaily(){
	global $arrHD;		
	
	foreach($arrHD as $idxs => $a){
		$year=$idxs;
		$daily="";
		
		if(is_array($arrHD[$idxs])){
			foreach($arrHD[$idxs] as $idx => $b){
				$histdaily="";
				
				if(is_array($arrHD[$idxs][$idx])){				
					foreach($arrHD[$idxs][$idx] as $index => $c){
						if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
							if($histdaily != "") $histdaily.=":n:";
						}else{
							if($histdaily != "") $histdaily.=", ";
						}
						
						$histdaily.=$c;
					}
					
					if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
						if($histdaily != ""){		
							if($daily != "") $daily.=":n:";				
							$daily.=$histdaily;
						}
					}else {					
						if($histdaily != ""){		
							$query="INSERT INTO `dailytsa_" . $year . "` (`empid`, `datem`, `shiftid`, `leaveid`, 
									`timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, 
									`projectid`, `normalhour`, `splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
									`hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`, `flags`) VALUES " . 
									$histdaily;	
														
							$start=microtime(true);
							$mysql=sql_query($query);	
							sql_free_result($mysql);	
							if(sql_error($mysql)) echo sql_error($mysql)."<br />";
							$end=microtime(true);
						} // $histdaily != ""
					}
				} // is_array($arrHD[$idxs][$idx]
			} // foreach $arrHD[$idxs]
		} // is_array($arrHD[$idxs]
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
			if($daily != ""){
				$daily=setStrBulk($daily);

				$dest=setTextBulk("histdaily_". $GLOBALS["keico_username"] . ".txt", $daily);
				
				$query="exec sp_bulkcopy '$dest', 'dailytsa_". $year ."'";
				
				$sql=sql_query("", $query);
			}
		}
	} // foreach $arrHD[$idxs]
}

function insHMonthly(){
	global $arrHM;	

	foreach($arrHM as $idxs => $a){
		$year=$idxs;
		$monthly="";
		
		if(is_array($arrHM[$idxs])){
			foreach($arrHM[$idxs] as $idx => $b){
				$histmonthly="";
				
				if(is_array($arrHM[$idxs][$idx])){				
					foreach($arrHM[$idxs][$idx] as $index => $c){
						if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
							if($histmonthly != "") $histmonthly.=":n:";
						}else{
							if($histmonthly != "") $histmonthly.=", ";
						}
						$histmonthly.=$c;
					}
					
					if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){		
						if($histmonthly != ""){
							if($monthly != "") $monthly.=":n:";			
							$monthly.=$histmonthly;
						}
					}else {					
						if($histmonthly != ""){
							$query="INSERT INTO `monthlytsa_" . $year . "` (`empid`, `datem`, `autom`, `shiftid`, 
									`leaveid`, `timein`, `timeout`, `datem_out`, `projectid`, `normalhour`, 
									`overtime`, `remark`, `work_day`, `latebreak`, `late`, `driving`, `flags`) 
									VALUES " . $histmonthly;
							$start=microtime(true);
							$mysql=sql_query($query);	
							sql_free_result($mysql);	
							if(sql_error($mysql)) echo sql_error($mysql)."<br />";
							$end=microtime(true);
						} // $histmonthly != ""
					}
				} // is_array($arrHM[$idxs][$idx]
			} // foreach $arrHM[$idxs]
		} // is_array($arrHM[$idxs]
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			if($monthly != ""){
				$monthly=setStrBulk($monthly);

				$dest=setTextBulk("histmonthly_". $GLOBALS["keico_username"] . ".txt", $monthly);
				
				$query="exec sp_bulkcopy '$dest', 'monthlytsa_". $year ."'";
						  
				$sql=sql_query("", $query);
			}
		}
	} // foreach $arrHM
}

function insAttd(){
	global $arrQ;
	
	$tdaily="";
	$tmonthly="";
		
	// Template Query daily and monthly
	$tQD="INSERT INTO `rpt_dailytsa` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, 
		  `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, 
		  `projectid`, `normalhour`, `splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`) VALUES ";
		  
	$tQM="INSERT INTO `tbamonthlytsa` (`username`, `empid`, `datem`, `autom`, `shiftid`, 
		 `leaveid`, `timein`, `timeout`, `datem_out`, `projectid`, `normalhour`, `overtime`, 
		 `remark`, `work_day`,  `latebreak`, `late`, `driving`) VALUES ";
		 
	foreach($arrQ as $idxs => $a){
		$daily="";
		$monthly="";
		
		if(is_array($arrQ[$idxs])){
			foreach($arrQ[$idxs] as $idx => $b){
				$QD=$arrQ[$idxs][$idx]["daily"];
				$QM=$arrQ[$idxs][$idx]["monthly"];
				
				if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
					if($daily != "") $daily.=":n:";
					$daily.=$QD;
					
					if($monthly != "") $monthly.=":n:";
					$monthly.=$QM;
				} else {
					if($daily != "") $daily.=", ";
					$daily.=$QD;
					
					if($monthly != "") $monthly.=", ";
					$monthly.=$QM;
				}
			} // foreach $arrQ[$idxs]
		} // is_array($arrQ[$idxs])
		
		if($daily != ""){
			if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
				if($daily != ""){
					if($tdaily != "") $tdaily.=":n:";			
					$tdaily.=$daily;
				}
			} else {
				$start=microtime(true);
				$query=$tQD . $daily;
				$mysql=sql_query($query);			
				sql_free_result($mysql);	
				if(sql_error($mysql)) echo sql_error($mysql)."<br />";
				$end=microtime(true);
			}
		} // $daily != ""
		
		if($monthly != ""){
			if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
				if($monthly != ""){
					if($tmonthly != "") $tmonthly.=":n:";			
					$tmonthly.=$monthly;
				}				
			} else {
				$start=microtime(true);
				$query=$tQM . $monthly;	
				// echo $query."<br/>";
				$mysql=sql_query($query);			
				sql_free_result($mysql);	
				if(sql_error($mysql)) echo sql_error($mysql)."<br />";
				$end=microtime(true);
			}
		} // $monthly != ""
	} // foreach $arrQ	
		
	if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){
		
		if($tdaily != ""){
			
			$tdaily=setStrBulk($tdaily);
			
			$dest=setTextBulk("daily_". $GLOBALS["keico_username"] . ".txt", $tdaily);
			
			$query="exec sp_bulkcopy '$dest', 'rpt_dailytsa'";
					  
			$sql=sql_query("", $query);
		}
	
		if($tmonthly != ""){			
			$tmonthly=setStrBulk($tmonthly);
			
			$dest=setTextBulk("monthly_". $GLOBALS["keico_username"] . ".txt", $tmonthly);
			
			$query="exec sp_bulkcopy '$dest', 'tbamonthlytsa'";
					  
			$sql=sql_query("", $query);
		}
	}
}

function setStrBulk($str){
	$str=trim(preg_replace('/\t+/', '', $str));
	$str=trim(preg_replace('/\s\s+/', '', $str));
	$str=str_replace(array("('", "')"), "", $str);
	$str=str_replace(array("', '", "','"), "|", $str);
	
	return $str;	
}

function setTextBulk($filename, $str){
	$path="bin/bulksql/" . $filename;
	
	$fn=$path;
	
	@unlink($fn);
	
	$fo=fopen($fn, "w");
	$fr=fwrite($fo, $str);
	fclose($fo);
	
	$host=getcwd();
	$host=str_replace(":", ":\\", $host . "\\");
			
	$dest=$host . str_replace("/", "\\", $fn);
	
	return $dest;
}

function delTextBulk(){	
	$path="bin/bulksql/";
	
	@unlink($path . "daily_". $GLOBALS["keico_username"] . ".txt");
	@unlink($path . "monthly_". $GLOBALS["keico_username"] . ".txt");
	@unlink($path . "histdaily_". $GLOBALS["keico_username"] . ".txt");
	@unlink($path . "histmonthly_". $GLOBALS["keico_username"] . ".txt");
}

function createTempTable(){	
	global $datepicker; global $datepicker2;
	
	$a=substr($datepicker, 0, 4);
	$b=substr($datepicker2, 0, 4);
	
	for($i=$a; $i <= $b; $i++){
		$year=$i;
		$tbl="monthlytsa_".$year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}	
		
		if($num == 0){
			// History monthlytsa
			$query="CREATE TABLE `{$tbl}`(
				`empid` varchar(20) NOT NULL,
				`datem` date DEFAULT NULL,
				`autom` varchar(1) DEFAULT NULL,
				`shiftid` varchar(15) DEFAULT NULL,
				`leaveid` varchar(50) DEFAULT NULL,
				`timein` varchar(5) DEFAULT NULL,
				`timeout` varchar(5) DEFAULT NULL,
				`datem_out` date DEFAULT NULL,
				`projectid` varchar(25) DEFAULT NULL,
				`normalhour` varchar(10) DEFAULT NULL,
				`overtime` varchar(10) DEFAULT NULL,
				`remark` varchar(255) DEFAULT NULL,
				`work_day` int(2) DEFAULT NULL,
				`late` varchar(10) DEFAULT NULL,
				`latebreak` varchar(10) DEFAULT NULL,
				`driving` varchar(10) DEFAULT NULL,
				`flags` varchar(1) DEFAULT NULL)";	
			
			$query2="
			CREATE TABLE [dbo].[{$tbl}](
				[empid] [varchar](20) NOT NULL,
				[datem] [date] NULL,
				[autom] [varchar](1) NULL,
				[shiftid] [varchar](15) NULL,
				[leaveid] [varchar](50) NULL,
				[timein] [varchar](5) NULL,
				[timeout] [varchar](5) NULL,
				[datem_out] [date] NULL,
				[projectid] [varchar](25) NULL,
				[normalhour] [varchar](10) NULL,
				[overtime] [varchar](10) NULL,
				[remark] [varchar](255) NULL,
				[work_day] [int] NULL,
				[late] [varchar](10) NULL,
				[latebreak] [varchar](10) NULL,
				[driving] [varchar](10) NULL,
				[flags] [varchar](1) NULL)";
		
			$return=sql_query($query, $query2);
			sql_free_result($return);
			if(sql_error($return)) echo sql_error($return)."<br />";
			
			$query="CREATE INDEX `PK_monthlytsa_{$year}` ON `{$tbl}` (`empid`, `datem`)";
			$query2="CREATE INDEX [PK_monthlytsa_{$year}] ON [dbo].[{$tbl}] ([empid], [datem])";
			$return=sql_query($query, $query2);
			sql_free_result($return);
			if(sql_error($return)) echo sql_error($return)."<br />";
			//=====================================================================================
		}
				
		$tbl="dailytsa_".$year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}	
		
		if($num == 0){
			// History dailytsa
			$query="CREATE TABLE `{$tbl}`(		
						`empid` varchar(20) NOT NULL,
						`datem` date NOT NULL,
						`shiftid` varchar(20) DEFAULT NULL,
						`leaveid` varchar(500) DEFAULT NULL,
						`timein` varchar(5) DEFAULT NULL,
						`timeout` varchar(5) DEFAULT NULL,
						`breakout` varchar(20) DEFAULT NULL,
						`breakin` varchar(20) DEFAULT NULL,
						`late` varchar(12) DEFAULT NULL,
						`latebreak` varchar(5) DEFAULT NULL,
						`totalworking` varchar(255) DEFAULT NULL,
						`projectid` varchar(15) DEFAULT NULL,
						`normalhour` varchar(10) DEFAULT NULL,
						`splin` varchar(10) DEFAULT NULL,
						`splout` varchar(10) DEFAULT NULL,
						`hour_ot1` varchar(15) DEFAULT NULL,
						`hour_ot2` varchar(15) DEFAULT NULL,
						`hour_ot3` varchar(15) DEFAULT NULL,
						`hour_ot4` varchar(15) DEFAULT NULL,
						`overtime` varchar(10) DEFAULT NULL,
						`datem_out` date DEFAULT NULL,
						`day` varchar(15) DEFAULT NULL,
						`temp5` varchar(15) DEFAULT NULL,
						`descr` varchar(255) DEFAULT NULL,
						`flags` varchar(1) DEFAULT NULL)";	
			
			$query2="CREATE TABLE [dbo].[{$tbl}](
						[empid] [varchar](20) NOT NULL,
						[datem] [date] NOT NULL,
						[shiftid] [varchar](20) NULL,
						[leaveid] [varchar](500) NULL,
						[timein] [varchar](5) NULL,
						[timeout] [varchar](5) NULL,
						[breakout] [varchar](20) NULL,
						[breakin] [varchar](20) NULL,
						[late] [varchar](12) NULL,
						[latebreak] [varchar](5) NULL,
						[totalworking] [varchar](255) NULL,
						[projectid] [varchar](15) NULL,
						[normalhour] [varchar](10) NULL,
						[splin] [varchar](10) NULL,
						[splout] [varchar](10) NULL,
						[hour_ot1] [varchar](15) NULL,
						[hour_ot2] [varchar](15) NULL,
						[hour_ot3] [varchar](15) NULL,
						[hour_ot4] [varchar](15) NULL,
						[overtime] [varchar](10) NULL,
						[datem_out] [date] NULL,
						[day] [varchar](15) NULL,
						[temp5] [varchar](15) NULL,
						[descr] [varchar](255) NULL,
						[flags] [varchar](1) NULL)";
		
			$return=sql_query($query, $query2);
			sql_free_result($return);
			if(sql_error($return)) echo sql_error($return)."<br />";
			
			$query="CREATE INDEX `PK_dailytsa_{$year}` ON `{$tbl}` (`empid`, `datem`)";
			$query2="CREATE INDEX [PK_dailytsa_{$year}] ON [dbo].[{$tbl}] ([empid], [datem])";
			$return=sql_query($query, $query2);
			sql_free_result($return);
			if(sql_error($return)) echo sql_error($return)."<br />";
			//=====================================================================================
		}
	}
}