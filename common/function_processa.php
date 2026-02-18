<?php
include "function_file/function_setsearch.php";
include "function_file/function_history.php";

set_time_limit(0);

function ExecuteData($strreport,$action=""){			
		global $empid;	global $firstname;	global $companyid;	global $divisionid;	global $deptid;	global $titleid;
		global $shiftid;global $groupid;global $chkpresent;	global $chkabsent;	global $chknotworking;global $data;	
		global $chkleave;global $keico_username;global $arrholiday;	global $arrleave;global $intholiday;
		global $intleave;global $intshiftchange;global $arrshiftchange;	global $intshift;global $arrshift;
		global $intrawdata;	global $arrrawdata;	global $intovertime;global $arrovertime;global $intschedule;
		global $arrschedule;global $shiftgroup;	global $intmonthlysheet;global $arrmonthlysheet;global $fieldhist;
		global $datepicker;	global $datepicker2; global $from_years; global $from_month;global $datenow;global $p;
		global $from_date;	global $to_years; global $to_month;	global $to_date; global $otid;global $arrot;global $arrfk;
		global $arrotr;global $strreport_param;global $datatitle; global $titleid; global $leaveemp; global $empstsid;
		global $dataempstsid;global $overtimeemp;global $rawdataemp; global $arrrawdataemp; global $titleid;global $intcnt;
		global $arrrawdataemptgl; global $tblhist; global $fieldhist; global $dataempresign; global $emp_resign; global $shiftarr;
		global $scheduleemp;  global $bolschgroup; global $dataarrshift; global $dataarrshift1; global $dataarrshift2; global $countshift;
		global $groupid; global $arrschedule1;global $arrlatepermita; global $arremplatepermita; global $arroutpermita; global $arrempoutpermita;
		global $arrrepermita; global $arrreempoutpermita; global $datareadot; global $emp_read_ot; global $companyids;
		global $arrrawdata;global $arrrawdataemptgl;global $arrrawdataemp;global $rawdataemp;global $histdaily;global $histmonthly;	 
		global $arrgroupsch;global $bolapusreport; global $posting;

		$strreport_param= $strreport;//definisi nama eksekusi data
		$from_years =substr($datepicker, 0, 4);
		$from_month =substr($datepicker, 5, 2);
		$from_date  =substr($datepicker, 8, 2);		
		
		
		if(empty($from_years)){$from_years=$_POST['from_years'];}
		if(empty($from_month)){$from_month=$_POST['from_month'];}
		
		$to_years=substr($datepicker2, 0, 4);
		$to_month =substr($datepicker2, 5, 2);
		$to_date =substr($datepicker2, 8, 2);
		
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
			$sqlR="delete FROM `hr_rpt`.`cutoff` WHERE `cutoff`.`username`='$keico_username'";	
			$sqlR2="delete FROM [hr_rpt].[dbo].[cutoff] WHERE [username]='$keico_username'";
			
			$hasil=sql_query($sqlR, $sqlR2);	
			sql_free_result($hasil);		
			if(sql_error($hasil)) echo sql_error($hasil)."<br />";
			
			$y =substr($datepicker, 0, 4);
			$m =substr($datepicker, 5, 2);
			$d =substr($datepicker, 8, 2);
					
			//$d = $d + 1;	
			$datefrom = mktime(0,0,0,$m,$d,$y); //Gets Unix timestamp START DATE
			$dateend = mktime(0,0,0,$m,$d+6,$y); //Gets Unix timestamp END DATE		
			$difference = $dateend-$datefrom; //Calcuates Difference			
			$daysago = floor($difference /60/60/24); //Calculates Days Old		
			$datefrom = $datefrom - 86400;
			
			$datepicker2 = date("Y-m-d", $dateend);
			
			$sql="insert into `hr_rpt`.`cutoff` (";
			$sql2="insert into [hr_rpt].[dbo].[cutoff] (";
			for ($p=1;$p <=31;$p++){
				$sql.= "`day_".$p."`, ";
				$sql2.= "[day_".$p."], ";
			}//end for
			
			$sql.= "`username`) values(";
			$sql2.= "[username]) values(";
			for ($p=0;$p <=30;$p++){
				$today = date('d',$datefrom);	
				$arrindex[$p]=$today;		//disimpan sebagai index
				if ($p != 0) { $datefrom = $datefrom + 86400; }
				$today = date('d',$datefrom);			
				$sql.= "'$today', ";			
				$sql2.= "'$today', ";
			}//end for
			
			$sql.= "'$keico_username')";
			$sql2.= "'$keico_username')";
			
			$RqueryR=sql_query($sql, $sql2);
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
			$from_date = "01";
			$startdate=$from_years."-".$from_month."-".$from_date;	
			$countday=cal_days_in_month(CAL_GREGORIAN, $from_month+0, $from_years+0);	
			$to_years = (strlen($_REQUEST['from_years'])==1)?"0".$_REQUEST['from_years']:$_REQUEST['from_years'];
			$to_month = (strlen($_REQUEST['from_month'])==1)?"0".$_REQUEST['from_month']:$_REQUEST['from_month'];
			$to_date = intval($countday);	
			$enddate=$to_years."-".$to_month."-".$to_date;	
			$fromdate=$from_date;
			$datepicker=$startdate;
		}		
		
		//createTempTable(intval($from_years));
		
		//hapus dulu rptdaily_tsa sesuai yang login
		if($action != 1){
			//hapus dulu rptdaily_tsa sesuai yang login
			if ($bolapusreport==0){
				$sqlR="DELETE from `hr_rpt`.`rpt_dailytsa` where username='$keico_username'";
				$sqlR2="DELETE from [hr_rpt].[dbo].[rpt_dailytsa] where [username]='$keico_username'";
			}
			$sqlR="DELETE from `hr_rpt`.`rpt_dailytsa` where `username`='$keico_username'";		
			$data=sql_query($sqlR, $sqlR2);
			sql_free_result($data);
			if(sql_error($data)) echo sql_error($data)."<br />";
			
			//if ($strreport_param=='payroll' || $strreport_param=='graphic'){
				$str="DELETE FROM `hr_tas`.`tbamonthlytsa` where `username`='$keico_username'";
				$str2="DELETE FROM [hr_tas].[dbo].[tbamonthlytsa] where [username]='$keico_username'";
				
				$data=sql_query($str, $str2);
				sql_free_result($data);
				if(sql_error($data)) echo sql_error($data)."<br />";
			//}
			
			$str="DELETE FROM `hr_rpt`.`rep_sum_daily` where `username`='$keico_username'";
			$str2="DELETE FROM [hr_rpt].[dbo].[rep_sum_daily] where [username]='$keico_username'";
			$data=sql_query($str, $str2);
			sql_free_result($data);
			if(sql_error($data)) echo sql_error($data)."<br />";	
		//-------------------------------------------------------------------------
		}
		
//===============================================PROSES PENGOLAHAN DATA=====================================================	
		//load holiday berdasarkan tanggal dan simpan di memory
		$intholiday=0;
		$calc=0;
		
		$sqlR="select `holidaydate`, `reoccurrence`, `calculation`, `descr` from `hr_atts`.`tbtholidaya` where `holidaydate` 
			between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date' order by `holidaydate` asc";	
			
		$sqlR2="select [holidaydate], [reoccurrence], [calculation], [descr] from [hr_atts].[dbo].[tbtholidaya] where 
			[holidaydate] between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date' order by 
			[holidaydate] asc";	
			
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while ($data=sql_fetch_array($RqueryR)){ 			
			if ($data["calculation"]<=1){
				$intholiday++;	
				$arrholiday[$intholiday]=array("holidaydate"=>$data["holidaydate"],"reoccurrence"=>$data[
			   	"reoccurrence"],"calculation"=>$data["calculation"],"descr"=>$data["descr"],"index"=>$intholiday);
				
			}else{				
				$intd=0;
				for ($calc=1;$calc<=$data["calculation"];$calc++){				
					$intholiday++;						
					$tgl = $data["holidaydate"];
					$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
					$newdate = date('Y-m-d', $newdate);	
					$arrholiday[$intholiday]=array("holidaydate"=>$newdate,"reoccurrence"=>$data["reoccurrence"]
						,"calculation"=>$data["calculation"],"descr"=>$data["descr"],"index"=>$intholiday);


					$intd++	;
				}//end for
			}//endif
		}//end while	 
		
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		//load late permit
		$intlate=0;
		
		$query="select `during`, `datet`, `empid`, `passaway`, `descr` from `hr_tas`.`tbalatepermita` where 
				(`datet` between '{$from_years}-{$from_month}-{$from_date}' and '{$to_years}-{$to_month}-{$to_date}') and 
				`approved`='c'";
		$query2="select [during], [datet], [empid], [passaway], [descr] from [hr_tas].[dbo].[tbalatepermita] 
				where ([datet] between '{$from_years}-{$from_month}-{$from_date}' and '{$to_years}-{$to_month}-{$to_date}') 
				and [approved]='c'";
		$mys=sql_query($query, $query2);
		while($rr=sql_fetch_array($mys)){
			$intlate++;
			$arrlatepermita[$intlate]=$rr['datet']."^_^".$rr['empid'];
			$arremplatepermita[$intlate]=$rr['during']."^_^".$rr['passaway']."^_^".$rr['descr'];
		}
		sql_free_result($mys);
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		//load out permit
		$intout=0;
		
		$query="select `datet`, `empid`, `during`, `passaway`, `descr` from `hr_tas`.`tbaoutpermita` where 
				(`datet` between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date') and 
				`approved`='c'";
		$query2="select [datet], [empid], [during], [passaway], [descr] from [hr_tas].[dbo].[tbaoutpermita] 
				where ([datet] between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date') 
				and [approved]='c'";
				
		$mys=sql_query($query, $query2);
		while($rr=sql_fetch_array($mys)){
			$intlate++;
			$arroutpermita[$intout]=$rr['datet']."^_^".$rr['empid'];
			$arrempoutpermita[$intout]=$rr['during']."^_^".$rr['passaway']."^_^".$rr['descr'];
		}			
		sql_free_result($mys);
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		//load re permit
		$inttbareentrypera=0;
		
		$query="select `datet`, `empid`, `during`, `passaway`, `descr` from `hr_tas`.`tbareentrypera` where 
				(`datet` between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date')";
				
		$query2="select [datet], [empid], [during], [passaway], [descr] from [hr_tas].[dbo].[tbareentrypera] 
				where ([datet] between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date')";
		
		$mys=sql_query($query, $query2);
		while($rr=sql_fetch_array($mys)){
			$intlate++;
			$arrrepermita[$inttbareentrypera]=$rr['datet']."^_^".$rr['empid'];
			$arrreempoutpermita[$inttbareentrypera]=$rr['during']."^_^".$rr['passaway']."^_^".$rr['descr'];
		}
		
		sql_free_result($mys);
		
		if(sql_error($mys)) echo sql_error($mys)."<br />";	
		
		//load leave berdasarkan tanggal dan simpan di memory		
		$intleave=0;
	
		$sqlR="select `datet`, `empid`, `during`, `workday`, `leaveid`, `descr` from `hr_tas`.`tbaleavea` where 
				(`datet` between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date') and 
				`approved`='c'";	
				
		$sqlR2="select [datet], [empid], [during], [workday], [leaveid], [descr] from [hr_tas].[dbo].[tbaleavea] 
				where ([datet] between '$from_years-$from_month-$from_date' and '$to_years-$to_month-$to_date') and 
				[approved]='c'";	
				
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while ($data=sql_fetch_array($RqueryR)){ 
			$d=substr($data["datet"], 8, 2);
			$m=substr($data["datet"], 5, 2);
			$y=substr($data["datet"], 0, 4);
			if ($data['during']>=1){
				for($i=1;$i<=$data['during'];$i++){
					$intleave++;
					$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d+($i-1), $y));				
					$arrleave[$intleave]=$data['empid']."^_^".$dt;
					$leaveemp[$intleave]=$data['empid']."^_^".$dt."^_^".$data['workday']."^_^".$data['leaveid']."^_^".$data['descr'];
				}
			}else{
				$intleave++;
				$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));				
				$arrleave[$intleave]=$data['empid']."^_^".$dt;
				$leaveemp[$intleave]=$data['empid']."^_^".$dt."^_^".$data['workday']."^_^".$data['leaveid']."^_^".$data['descr'];
			}
		}//end while'
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		//load schedule berdasarkan tanggal dan simpan di memory	
		$intschedule=0;
		
		$sqlR="select `groupid`, ";
		for ($i=1;$i<=31;$i++){
			$idx= sprintf("%02d", $i);
			 $sqlR.='`d_'.$idx.'`, ';
		}
		
		list($Y, $m, $d)=explode("-", $datepicker);
		$dtpck1=$Y . "-" . $m . "-01";
		
		list($Y, $m, $d)=explode("-", $datepicker2);
		$dtpck2=$Y . "-" . $m . "-01";
			  
		$sqlR.="`datet`, `flagcopy`, `shift1`, `shift2`, `shift3`, `countshift` from 
				`hr_tas`.`tbashfscha` WHERE `datet`='$dtpck1' or `datet`='$dtpck2' order by `datet` desc ";
		$sqlR2="select [groupid], * from 
				[hr_tas].[dbo].[tbashfscha] WHERE `datet`='$dtpck1' or `datet`='$dtpck2' order by [datet] desc ";
		
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while ($data=sql_fetch_array($RqueryR)){ 
			//search_group_schedule($data['groupid'],$data['datet']);				
			if ($bolschgroup==0){		  				
			  $intschedule++;		
			  $arrschedule[$intschedule]=$data['groupid'];	
			  $arrschedule1[$intschedule]=$data['groupid']."^_^".$data['datet']."^_^".$data['flagcopy'];			  
			  $scheduleemp[$intschedule]=$data['groupid']."^_^".$data['datet']."^_^".$data['flagcopy'];
			  for ($i=1;$i<=31;$i++){
				  $idx= sprintf("%02d", $i);
				  $scheduleemp[$intschedule].="^_^".$data['d_'.$idx];
			  }
			 $dataarrshift[$intschedule]=$data['shift1'];			
			 $dataarrshift1[$intschedule]=$data['shift2'];
			 $dataarrshift2[$intschedule]=$data['shift3'];
			 $countshift[$intschedule]=$data['countshift']-1;
			}
		}//end while
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		//load overtime berdasarkan tanggal dan disimpan di memory
		$intovertime=0;
		
		$sqlR="select `startdate`, `empid`, `typeot`, `hour_in`, `hour_out`, `descr`, `cutbreak` from 
				`hr_tas`.`tbaovertimea` where `startdate`>='$from_years-$from_month-$from_date' and 
				`startdate`<='$to_years-$to_month-$to_date'";	
		$sqlR2="select [startdate], [empid], [typeot], [hour_in], [hour_out], [descr], [cutbreak] from 
				[hr_tas].[dbo].[tbaovertimea] where [startdate]>='$from_years-$from_month-$from_date' 
				and [startdate]<='$to_years-$to_month-$to_date'";	
				
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while ($data=sql_fetch_array($RqueryR)){ 
			$intovertime++;			
			$arrovertime[$intovertime]=$data['empid']."^_^".$data['startdate'];			
			$overtimeemp[$intovertime]=$data['empid']."^_^".$data['startdate']."^_^".$data['typeot']."^_^".$data['hour_in']
			."^_^".$data['hour_out']."^_^".$data['descr']."^_^".$data['cutbreak'];
		}//end while			
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		//load shift
		$intshift=0;
		
		$sqlR="select `shiftgroup`, `shiftname`, `shiftday`, `shiftworkname`, `shiftworktype`, `shiftin`, 
				`shiftout`, `shifttoleransi`, `shiftearlyin`, `shiftmaxout`, `shiftfkin`, `shiftfkout`, 
				`shiftcutbreak`, `shiftffwh`, `daylimit` from `hr_atts`.`tbtshifta`";
		$sqlR2="select [shiftgroup], [shiftname], [shiftday], [shiftworkname], [shiftworktype], [shiftin], 
				[shiftout], [shifttoleransi], [shiftearlyin], [shiftmaxout], [shiftfkin], [shiftfkout], 
				[shiftcutbreak], [shiftffwh], [daylimit] from [hr_atts].[dbo].[tbtshifta]";
				
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while($data=sql_fetch_array($RqueryR)){ 
			$intshift++;
			$arrshift[$intshift]=array("shiftgroup"=>$data['shiftgroup'],"shiftname"=>$data['shiftname'],"shiftday"=>
				$data["shiftday"],"shiftworkname"=>$data['shiftworkname'],"shiftworktype"=>$data['shiftworktype'],
				"shiftin"=>$data['shiftin'],"shiftout"=>$data['shiftout'],"shifttoleransi"=>$data['shifttoleransi'],
				"shiftearlyin"=>$data['shiftearlyin'],"shiftmaxout"=>$data['shiftmaxout'],"shiftfkin"=>$data['shiftfkin'],
				"shiftfkout"=>$data['shiftfkout'],"shiftcutbreak"=>$data['shiftcutbreak'],"shiftffwh"=>$data['shiftffwh'],
				"daylimit"=>$data['daylimit']);		
				
			$shiftarr[$data["shiftgroup"]]=$data["shiftworkname"];		
		}//end while			
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		
		//baca function key		
		$sqlR="select * from `hr_atts`.`tbtfka`";
		$sqlR2="select * from [hr_atts].[dbo].[tbtfka]";
		$RqueryR=sql_query($sqlR, $sqlR2);
		$data=sql_fetch_array($RqueryR);
		if ($data){
			for ($intfk=0;$intfk<=39;$intfk++){				
				$arrfk['fk'.$intfk]=$data['fk'.$intfk] ;
			}
		}		
		sql_free_result($RqueryR);
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
		//=====================================================================================================
		//filter user sesuai dengan object2 yang dipilih dan disimpan dalam array ------------------------------------------------
		/*$histdaily=array();
		$histmonthly=array();
		
		$sqlC="select * from `hr_hist`.`dailytsa_".$from_years."` where left(`datem`,7) BETWEEN '{$from_years}-{$from_month}' AND '{$to_years}-{$to_month}'";
		$sqlC2="select * from [hr_hist].[dbo].[dailytsa_".$from_years."] where left(convert(char (7), [datem]),7)>='{$from_years}-{$from_month}' and left(convert(char (7), [datem]),7)<='{$to_years}-{$to_month}'";
		
		$qryC=sql_query($sqlC,$sqlC2);
		$num=sql_num_fields($qryC);
		while($dataC=sql_fetch_array($qryC)){
			for($i=0; $i < $num; $i++):
				$fieldname=sql_field_name($qryC, $i);
				if($fieldname === "flags") $dataC[$fieldname]=($dataC['flags'] === 0)? true: false;
				$histdaily[$dataC['empid']][$dataC['datem']][$fieldname]=$dataC[$fieldname];
			endfor;
		}
		
		sql_free_result($qryC);	
		
		$end=date("H:i:s");
		echo $sqlC . "<br />";
		echo "Start = ". $start . "<br />";
		echo "End = ". $end;		
		exit;
		
		if ($strreport_param=='payroll' || $strreport_param=='graphic'){		
			$sqlC="select * from `hr_hist`.`monthlytsa_".$from_years."` where left(`datem`,7) '{$from_years}-{$from_month}' and '{$to_years}-{$to_month}'";
			$sqlC2="select * from [hr_hist].[dbo].[monthlytsa_".$from_years."] where left(convert(char (7), [datem]),7)>='{$from_years}-{$from_month}' and left(convert(char (7), [datem]),7)<='{$to_years}-{$to_month}'";
			
			$qryC=sql_query($sqlC,$sqlC2);
			$num=sql_num_fields($qryC);
			while($dataC=sql_fetch_array($qryC)){
				for($i=0; $i < $num; $i++){
					$fieldname=sql_field_name($qryC, $i);
					if($fieldname === "flags") $dataC[$fieldname]=($dataC['flags'] === 0)? true: false;
					$histmonthly[$dataC['empid']][$dataC['datem']][$fieldname]=$dataC[$fieldname];
				}
			}	
			
			sql_free_result($qryC);		 
		}*/
		
		$search=searchData($empid, $companyids, $divisionid, $deptid, $titleid);
		$sql_Statement=" (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00' OR `resigndate` IS Null)";
		$sql_Statement2=" (`resigndate` > '$datepicker' OR `resigndate` IS Null)";
		if ($category!=""){$sql_Statement.=" AND `empcatid` ='$category'";}//pembacaan kategory payroll
		if ($category!=""){$sql_Statement2.=" AND `empcatid` ='$category'";}
		if (!empty($search)){
			$sqlR="SELECT * FROM `hr_emp`.`tbempinfa` WHERE ".$search." AND ".$sql_Statement;
			$sqlR2="SELECT * FROM `hr_emp`.`tbempinfa` WHERE ".$search." AND ".$sql_Statement2;
		}else{
			$sqlR="SELECT * FROM `hr_emp`.`tbempinfa` WHERE ".$sql_Statement;
			$sqlR2="SELECT * FROM `hr_emp`.`tbempinfa` WHERE ".$sql_Statement2;
		}		
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server") $sqlR2=convert_query($sqlR2,1); else $sqlR2="";

		$intcnt=0;		
		$RqueryR=sql_query($sqlR, $sqlR2);	
		while($data=sql_fetch_array($RqueryR)){			
			$intcnt++;
			//echo "Empid =>".$data['empid']."<br/>";
			//$start=microtime(true);
			SumMonthly();
			//$end=microtime(true);
			//echo "Sum Monthly ".($end - $start)."<br />";
			
			//$start=microtime(true);
			monthlytimesheet();
			//$end=microtime(true);
			//echo "Timesheet ".($end - $start)."<br />";
			
			//$start=microtime(true);
			getDataDay($strreport, $data["firstname"], $data["midname"], $data["lastname"], $data["titleid"], $data["deptid"]);
			//$end=microtime(true);
			//echo "sum daily ".($end - $start)."<br />";
			//echo "<p></p>";
		}//end while
		sql_free_result($RqueryR);	
		if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";	
}//end function 

function monthlytimesheet(){
	global $empid;	global $chkpresent;	global $chkabsent;	global $chknotworking;	global $chkleave;	
	global $keico_username;	global $boladatanggal;	global $bolschedule;	global $datenow;	global $datadatem;
	global $groupid;	global $shiftid;	global $shiftin;	global $shiftout;	global $leaveid;
	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;	global $shiftfkin;	global $shiftfkout;
	global $shiftcutbreak;	global $shiftcutbreak_b;	global $shiftffwh;	global $work_day;	global $descr;
	global $timein;	global $timeout;	global $intholiday;	global $intleave;	global $intshift;	global $arrshift;
	global $intrawdata;	global $arrrawdata;	global $shiftgroup;	global $strlate;	global $strworking;	global $strbreak;
	global $shiftbreakin;	global $shiftbreakout;	global $normalhour;	global $bolmonthlysheet;	global $datarecord;
	global $intmonthlysheet;	global $arrmonthlysheet;	global $strovertimehour;	global $from_years;
	global $from_month;	global $from_date;	global $to_years;	global $to_month;	global $to_date;global $datepicker; 
	global $otid; global $arrgroupsch;
	global $datepicker2;global $arrot;global $hourbreakout;	global $hourbreakin;global $totalbreak;global $bolshiftchange;
	global $bolschedule;global $strreport_param;global $tglout; global $tglin;global $datadatem;global $titleid;
	global $spl_in;global $spl_out; global $intloop; global $daysago; global $arrrawdataemp; global $rawdataemp; global $descr;
	global $strworking; global $emp_resign; global $intcnt;global $histdaily;global $histmonthly; global $posting;

	$datadatem    = array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
	$pdatem=0;	
	//kemudian cari deh tanggal yang tidak ada di rpt_dailytsa berdasarkan tanggal yang di pilih oleh user
	$from_date = $from_date;
	$datefrom = mktime(0,0,0,$from_month,$from_date,$from_years); //Gets Unix timestamp START DATE
	$dateend = mktime(0,0,0,$to_month,$to_date,$to_years); //Gets Unix timestamp END DATE		
	$difference = $dateend-$datefrom; //Calcuates Difference			
	$daysago = floor($difference /60/60/24); //Calculates Days Old	
	for ($p=0;$p <=$daysago;$p++){
		if ($p != 0) $datefrom += 86400; 
		$datenow=date('Y-m-d',$datefrom);
		$datadatem    = array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
		$leaveid='';$timein='';$timeout='';$projectid='';$normalhour='';$remark='';$descr='';$strlate='';$strworking='';
		$work_day='';$normalhour='';$strovertimehour='';
		$pdatem=0;	
		$boladatanggal=0;
		
		//if($histdaily[$empid][$datenow]["flags"] === true) $boladatanggal=1;
		
		if ($boladatanggal==0){
			$bolmonthlysheet=0;	
			//baca holiday
			$groupid=$arrgroupsch[$datenow];
			
			holiday($datenow);	
			rawdata($datenow);	
			leave($datenow);//baca leave
			
			//baca overtime
			list($jam,$menit) = explode(":",($strovertimehour));			
			$menit=(int)(empty($menit))?"00":$menit/60;
			$jam=(int)((empty($jam))?"00":$jam);	
			$totalot=($strovertimehour);
			$timein1='';$timeout1='';
			
			//khusus pas untuk yang cutt off
			if ($p==0){
				if ($timein=="" && $timeout==""){
					
					$fnd=@array_search($empid."^_^".$datenow."^_^"."0", $arrrawdataemp);	//cek ada in gak
					if (empty($fnd)){
						
						$fnd=@array_search($empid."^_^".$datenow."^_^"."30", $arrrawdataemp);	
						if (!empty($fnd)){
							//echo "Tes Masuk";
							//exit;
							$bacaraw=@explode("^_^", $rawdataemp[$fnd]);	
							$timein="00:00";
							$timeout=$bacaraw[2];
							
							$strworkin=mktime(substr($timein,0,2)+0,substr($timein,3,2)+0,0,substr($tglin,5,2),
							substr($tglin,8,2),substr($tglin,0,4));
							$strworkout=mktime(substr($timeout,0,2)+0,substr($timeout,3,2)+0,0,substr($tglin,5,2),
							substr($tglin,8,2),substr($tglin,0,4));
							$strworking=date("H:i",mktime(0,(($strworkout-$strworkin)/60),0,0,0,0));
							$descr=($desc==""?"Present":$descr);
						}
					}
				}
			}
			
			//baca apakah tanggal proses > dari tggl resign			
			if ($emp_resign<=$datenow){
				$timein="";
				$timeout="";
				$normalhour='00:00';
				$strworking='00:00';
				$descr='Resign';
			}
			//============================================
			$timein=($timein == "null")? "": $timein;
			$timeout=($timeout == "null")? "": $timeout;
			
			if ($tglin<>'' and $tglout<>''){
				list($years,$months,$days)=explode("-",$datenow);
				$timein = substr($timein, 0,5);
				$timeout = substr($timeout, 0,5);
				
				//delete_history_daily($empid, $years, $datenow); // Menghapus history daily
				//delete_history_monthly($empid, $years, $datenow); // Menghapus history monthly
					
				$DAILY.="('$keico_username','$empid','$datenow','$shiftid','$leaveid','".trim($timein)."','".trim($timeout)."', 
						'".($strlate=='00:00'?'':$strlate)."', '".($strworking=='00:00'?'':$strworking)."','$projectid',
						'".($normalhour=='00:00'?'':$normalhour)."', '$totalot', '$work_day', '".trim($descr)."', '$arrot[1]', 
						'$arrot[2]', '$arrot[3]', '$arrot[4]', '$hourbreakout', '$hourbreakin', '$totalbreak', '$tglout', 
						'$spl_in', '$spl_out'), ";
				if($posting<>""){
					$DAILY_fix.="('$empid','$datenow','$shiftid','$leaveid','".trim($timein)."','".trim($timeout)."', 
						'".($strlate=='00:00'?'':$strlate)."', '".($strworking=='00:00'?'':$strworking)."','$projectid',
						'".($normalhour=='00:00'?'':$normalhour)."', '$totalot', '$work_day', '".trim($descr)."', '$arrot[1]', 
						'$arrot[2]', '$arrot[3]', '$arrot[4]', '$hourbreakout', '$hourbreakin', '$totalbreak', '$tglout', 
						'$spl_in', '$spl_out'), ";
				}
							
				$DAILYHIST.="('$empid','$datenow','$shiftid','$leaveid','".trim($timein)."','".trim($timeout)."', '".($strlate=='00:00'?'':$strlate)."', 
						'".($strworking=='00:00'?'':$strworking)."','$projectid','".($normalhour=='00:00'?'':$normalhour)."', '$totalot', 
						'$work_day', '".trim($descr)."', '$arrot[1]',		'$arrot[2]', '$arrot[3]', '$arrot[4]', '$hourbreakout', '$hourbreakin', 
						'$totalbreak', '$tglout', '$spl_in', '$spl_out', '0'), ";
						
				if ($strreport_param=='payroll' || $strreport_param=='graphic'){										
					$MONTHLY.="('$keico_username', '$empid', 'c',  
							'$datenow', '$shiftid',	'$leaveid', '".trim($timein)."', '".trim($timeout)."', '$projectid', 
							'$normalhour', '$totalot', '".trim($descr)."', '$work_day', '$tglout', '$totalbreak', '', ''), ";
					
					$MONTHLYHIST.="('$empid', 'c',  
							'$datenow', '$shiftid',	'$leaveid', '".trim($timein)."', '".trim($timeout)."', '$projectid', 
							'$normalhour', '$totalot', '".trim($descr)."', '$work_day', '$tglout', '$totalbreak', '0'), ";
				}					
			}
		} 
	}
	$sqlR="INSERT INTO `hr_rpt`.`rpt_dailytsa` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, 
		  `late`, `totalworking`, `projectid`, `normalhour`, `overtime`, `day`, `descr`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `breakout`, `breakin`, `temp5`, `datem_out`, `splin`, `splout`) VALUES " . 
		  substr($DAILY, 0, strlen($DAILY) - 2);
		
	
	if($posting=="on"){
		$sqlR="DELETE from `hr_rpt`.`rpt_dailytsa_fix` where `rpt_dailytsa_fix`.`datem` ='$datenow' and empid='$empid'";
		sql_query($sqlR);
	
		$sqlR_fix="INSERT INTO `hr_rpt`.`rpt_dailytsa_fix` (`empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, 
		  `late`, `totalworking`, `projectid`, `normalhour`, `overtime`, `day`, `descr`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `breakout`, `breakin`, `temp5`, `datem_out`, `splin`, `splout`) VALUES " . 
		  substr($DAILY_fix, 0, strlen($DAILY_fix) - 2);
		$sqlR_fix2="";
		 $return_fix=sql_query($sqlR_fix,$sqlR_fix2);
		 sql_free_result($return_fix);
	}
				
	$sqlR2="INSERT INTO [hr_rpt].[dbo].[rpt_dailytsa] ([username], [empid], [datem], [shiftid], [leaveid], [timein], [timeout], 
			[late], [totalworking], [projectid], [normalhour], [overtime], [day], [descr], [hour_ot1], [hour_ot2], [hour_ot3], 
			[hour_ot4], [breakout], [breakin], [temp5], [datem_out], [splin], [splout]) VALUES " . 
			substr($DAILY, 0, strlen($DAILY) - 2);
	//echo $sqlR."<br>";
	$start=microtime(true);
	if(strtolower($GLOBALS["DBTYPE"]=="sql server")) sql_select_db("hr_rpt");
	$return=sql_query($sqlR, $sqlR2); //Simpan kedalam table laporan harian
	sql_free_result($return);
	
	if(sql_error($return)) echo sql_error($return)."<br />";
	//$end=microtime(true);
	//echo "insert daily ".($end - $start)."<br />";
	
	/*$sqlR="INSERT INTO `hr_hist`.`dailytsa_" . $years . "` (`empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, 
		  `late`, `totalworking`, `projectid`, `normalhour`, `overtime`, `day`, `descr`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `breakout`, `breakin`, `temp5`, `datem_out`, `splin`, `splout`, `flags`) VALUES " . 
			substr($DAILYHIST, 0, strlen($DAILYHIST) - 2);
				
	$sqlR2="INSERT INTO [hr_hist].[dbo].[dailytsa_" . $years . "] ([empid], [datem], [shiftid], [leaveid], [timein], [timeout], 
			[late], [totalworking], [projectid], [normalhour], [overtime], [day], [descr], [hour_ot1], [hour_ot2], [hour_ot3], 
			[hour_ot4], [breakout], [breakin], [temp5], [datem_out], [splin], [splout], [flags]) VALUES " . 
			substr($DAILYHIST, 0, strlen($DAILYHIST) - 2);
				
	$start=microtime(true);
	sql_select_db("hr_rpt");
	$return=sql_query($sqlR, $sqlR2); // Simpan kedalam table laporan harian
	sql_free_result($return);
	if(sql_error($return)) echo sql_error($return)."<br />";
	$end=microtime(true);
	echo "insert history daily ".($end - $start)."<br />";*/
	
	if ($strreport_param=='payroll' || $strreport_param=='graphic'){					
		$sqlR="INSERT INTO `hr_tas`.`tbamonthlytsa` (`username`,`empid`, `autom`, `datem`, `shiftid`, `leaveid`, 
			  `timein`, `timeout`, `projectid`, `normalhour`, `overtime`, `remark`, `work_day`, `datem_out`, 
			  `latebreak`, `driving`, `late`) VALUES " . substr($MONTHLY, 0, strlen($MONTHLY) - 2);		
								
		/*$sqlR2="INSERT INTO [hr_tas].[dbo].[tbamonthlytsa] ([username], [empid], [autom], [datem], [shiftid], 
				[leaveid], [timein], [timeout], [projectid], [normalhour], [overtime], [remark], [work_day], 
				[datem_out], [latebreak], [driving], [late]) VALUES " . substr($MONTHLY, 0, strlen($MONTHLY) - 2);*/
			
			
		
		//$start=microtime(true);
		//echo $sqlR."<br>";
		if(strtolower($GLOBALS["DBTYPE"]=="sql server"))sql_select_db("hr_tas");
		$return=sql_query($sqlR); // Simpan kedalam table absen bulanan
		sql_free_result($return);
		if(sql_error($return)) echo sql_error($return)."<br/>";
		//$end=microtime(true);
		//echo "insert monthly ".($end - $start)."<br />";
		
		/*$sqlR="INSERT INTO `hr_hist`.`monthlytsa_" . $years . "` (`empid`, `autom`, `datem`, `shiftid`, 
			  `leaveid`, `timein`, `timeout`, `projectid`, `normalhour`, `overtime`, `remark`, `work_day`, 
			  `datem_out`, `latebreak`, `flags`) VALUES " . substr($MONTHLYHIST, 0, strlen($MONTHLYHIST) - 2);
		
		$sqlR2="INSERT INTO [hr_hist].[dbo].[monthlytsa_" . $years . "] ([empid], [autom], [datem], [shiftid], 
				[leaveid], [timein], [timeout], [projectid], [normalhour], [overtime], [remark], [work_day], 
				[datem_out], [latebreak], [flags]) VALUES " . substr($MONTHLYHIST, 0, strlen($MONTHLYHIST) - 2);
				
		$start=microtime(true);
		sql_select_db("hr_rpt");
		$return=sql_query($sqlR, $sqlR2); // Simpan kedalam table laporan harian
		sql_free_result($return);
		if(sql_error($return)) echo sql_error($return)."<br />";
		$end=microtime(true);
		echo "insert history monthly ".($end - $start)."<br />";*/
	}	
}//end function

function searchdatem($datenow){
	global $boladatanggal; global $datadatem ; global $datenow;
	
	for ($datp=1;$datp<=32;$datp++){
		
		if ($datenow==$datadatem[$datp]){ $boladatanggal=0;	break;}
	}//end for
}//end function

function rawdata($datenow){
	global $datenow;	global $groupid;	global $shiftgroup;	global $empid;	global $timein;	global $timeout;
	global $datarecord;	global $adadatarecord;	global $intshift;	global $arrshift;	global $intrawdata;	global $arrrawdata;
	global $descr;	global $shiftid;	global $shiftin;	global $shiftout;	global $shifttoleransi;	global $shiftearlyin;
	global $shiftmaxout;	global $shiftfkin;	global $shiftfkout;	global $shiftcutbreak;	global $shiftffwh;		global $intr;
	global $strlate;	global $shiftbreakin;	global $shiftbreakout;	global $shiftcutbreak_b;	global $strworking;
	global $strbreak;	global $normalhour;	global $strovertimehour;	global $overtimein;	global $overtimeout;
	global $overtimecutbreak;	global $overtimeffwh;	global $normalhour;	global $work_day;	global $hourbreakout;
	global $hourbreakin;	global $totalbreak;	global $bolshiftchange;	global $bolschedule; global $arrovertime; global $descr;
	global $daymaxlimit; global $tglout; global $tglin;global $datadatem; global $empstsid;global $spl_in;global $spl_out;
	global $overtimeemp;global $rawdataemp; global $arrrawdataemp; global $datatitle; global $titleid; global $arrrawdataemptgl;
	global $bolschedule;global $arrlatepermita; global $arremplatepermita; global $arroutpermita; global $arrempoutpermita; 
	global $arrrepermita; global $arrreempoutpermita; global $arrgroupsch;
	
	$adadatarecord=0; $hourbreakout=""; $hourbreakin=""; $totalbreak=""; $timein=""; $timeout=""; $shiftid=""; 
	$jam_isti=""; $spl_in=''; $spl_out='';
	//cek ada tggl nya gak	
	//antisipasi jika tanggalnya > 1
	$fnd=0;
	$fnd=@array_search($empid."^_^".$datenow,$arrrawdataemptgl);
	$bacaraw=@explode("^_^", $rawdataemp[$fnd]);
	if ($bacaraw[3]=='30'){
		
		$fnd++;	
		$bacaraw=@explode("^_^", $rawdataemp[$fnd]);
		for ($xx=1;$xx=10;$xx++){
			if($bacaraw[3]=='30'){
				$fnd++;	
				$bacaraw=@explode("^_^", $rawdataemp[$fnd]);
			}
			if ($bacaraw[3]<>'30')break;
		}
		
		if ($bacaraw[1]<>$datenow)$fnd--;
	}
	if (!empty($fnd)){	
		if (strtolower($shiftgroup)<>'driver'){$fnd=@array_search($empid."^_^".$datenow."^_^"."0", $arrrawdataemp);}	
		if(!empty($fnd) || (strtolower($shiftgroup)=='driver')){				
		  $bacaraw=@explode("^_^", $rawdataemp[$fnd]);	
		  if ($bacaraw[3]<>"30" || strtolower($shiftgroup)=='driver'){	
		  	  $adadatarecord++;	
		  	  schedule($datenow);				
			  $datarecord=$bacaraw[2];		  
			  shift($datenow);//cari shift code berdasarkan grup shift			  
			  
			  if ($daymaxlimit==0){$daymaxlimit=1;}
			  $tglses=dateadd(0,0,0,substr($bacaraw[1],5,2),substr($bacaraw[1],8,2),substr($bacaraw[1],0,4),
					  $daymaxlimit,"hari","short","-");			  
			  $timein='';$timeout='';
			  		
			  //jika kenek dan driver pake flag aja		
			  if (strtolower($shiftgroup)=='driver'){			 
				  def_inout_flag_Driver($empid,$bacaraw[1],$bacaraw[1],$datarecord);
			  }else{		  
					def_inout($empid,$bacaraw[1],$tglses,$datarecord);
			  }
				//echo $tglout."->".$timeout."<br>";

			  if ($timein!='' and $timeout!=''){ //jika in dan outnya sudah didefinisikan		
				  //hitung late				
				  $mkin=mktime(substr($timein,0,2),substr($timein,3,2),0,0,0,0);
				  $mksin=mktime(substr($shiftin,0,2),substr($shiftin,3,2),0,0,0,0);	
				  if ($work_day=='0'){
					  if ($mkin>$mksin){ 
						  $strlate=selisih($shiftin,$timein);							  
						  //perbandingan late toleransi	
						  $arr = explode(":", $strlate);						  
						  if (substr($arr[0] * 60 + $arr[1],-2,2)<=$shifttoleransi)$strlate="00:00";	
						  
						  
						  if ($strlate<>'00:00' || $strlate<>''){
							  //baca late permit
							  if ($arrlatepermita<>''){
								  $fnd=array_search($datenow."^_^".$empid,$arrlatepermita);								  									
								  if ($fnd){									  
									  $latepermit=@explode("^_^", $arremplatepermita[$fnd]);
									  if ($latepermit[1]=='c'){
										$strlate="00:00";
										$descr="LP :".$latepermit[2]."->";
									  }else{										
										$strlate=selisih($strlate,$latepermit[0]);	
										$descr="LP ".$latepermit[2]."->";
									  }
								  }							
							  }
						  }
					  }else{
						  $strlate="00:00";
					  }
				  }else{
					  $strlate="00:00";
				  }
			  
				  //baca early out untuk ganti timeout
				  if ($arroutpermita<>''){
					  $fnd=array_search($datenow.'^_^'.$empid,$arroutpermita);
					  if ($fnd){
						  $outpermit=@explode("^_^", $arrempoutpermita[$fnd]);
						  if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :".$outpermit[2]."->";						  	  
					  }
				  }
					
				  $strworkin=strtotime($tglin." ".$timein);
				  $strworkout=strtotime($tglout." ".$timeout);
				  $diff = intval($strworkout) - intval($strworkin);                 
				  $diffday = intval(floor($diff/86400));
				  $modday = ($diff%86400);
				  $diffhour = intval(floor($modday/3600));
				  $diffminute = intval(floor(($modday%3600)/60));
				  $diffsecond = ($modday%60);
				  
				  if ($diffday>=1){$diffday=3; $diff_day=24*($diffday);}						
				  $strworking=sprintf("%02d",($diff_day+$diffhour)).":".sprintf("%02d",$diffminute);
					
				  //baca reeentry permit yg berpengaruh terhadap jumlah work		
				  if ($arrreempoutpermita<>''){		  					
					  $fnd=array_search($datenow.'^_^'.$empid,$arrrepermita);
					  if ($fnd){
						  $repermit=@explode("^_^", $arrreempoutpermita[$fnd]);
						  if ($repermit[1]=='c'){
							$strworking="00:00"; 
							$descr="RP :".$repermit[2]."->";		
						  }else{
							$strworking=selisih($strworking,$repermit[0]);	
							$descr="RP :".$repermit[2]."->";		
						  }
					  }						  
				  }
				  //hitung break				
				  if ($shiftcutbreak_b=='c'){	
					  $shiftbreakout=$shiftbreakout;
					  $shiftbreakin=$shiftbreakin;
					  $strbreak=selisih($shiftbreakout,$shiftbreakin);						
					  $strworking=selisih($strworking,$strbreak);
				  }else{
					  $shiftbreakout='';
					  $shiftbreakin='';
				  }//endif
											  
				  //hitung break function
				  $hourbreakout=date("H:i",mktime(substr($hourbreakout,0,2),substr($hourbreakout,3,2),0,0,0,0));
				  $hourbreakin=date("H:i",mktime(substr($hourbreakin,0,2),substr($hourbreakin,3,2),0,0,0,0));
				  $totalbreak=selisih($hourbreakin,$hourbreakout);
		
				  //hitung overtime	
				  list($jamwork,$menitwork)=explode(':',$strworking);	
				  if (mktime($jamwork,$menitwork,0,0,0,0)>mktime(substr($normalhour,0,2),substr($normalhour,3,2),0,0,0,0)){		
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
			  
			  if (($timein !='' and $timeout=='')||($timein=='' and $timeout!='' && $work_day<>'2')){
				  $tglout=$datenow;
				  $descr.=" Data Not Complete";		  
			  }elseif ($timein!='' and $timeout!=''){
				  if ($work_day=='0'){
					  $descr.=" Present";		
				  }else if ($work_day=='1'){
					  if (strtolower($shiftgroup)=='driver'){// || substr($empstsid,0,1)=='1'){
						  if ($timein==''){$timein="08:00";}
						  if ($timeout==''){$timeout="17:00";}
					  }				
					  $descr.=" Current Holiday : Present";			
				  }else if ($work_day=='2' and $work_day <> '1'){	
					  if (strtolower($shiftgroup)=='driver'){// || substr($empstsid,0,1)=='1'){	
						  if ($timein==''){$timein="08:00";}
						  if ($timeout==''){$timeout="17:00";}}
					  $descr.=" : Present";			
				  }
			 }//endif		
		   }
		}
    }

	if (($adadatarecord==0) || (strtolower($shiftid)=='nw' && $timein=='' && $timeout=='')){
		
		$tglin=$datenow;
		$tglout=$datenow;
		$timein="";
		$timeout="";		
		$datarecord="00:00";	
		schedule($datenow);					 
		shift($datenow);		
		
		if ($work_day=='0'){
			$descr="Record Not Found";
		}else if($work_day=='1'){
			if (strtolower($shiftgroup)=='driver'){// || substr($empstsid,0,1)=='1'){
				$timein="08:00";
				$timeout="17:00";			}
			$descr="Current Holiday";
		}else if($work_day=='2'){//kalau hari libur dianggap masuk semua	kecuali PHL		
			if (strtolower($shiftgroup)=='driver'){
				$timein="08:00";
				$timeout="17:00";			}
			$descr=$descr;
		}	
		$strworking="00:00";	
		//baca spl
		readovertime();		
	}	
	
	if (strtolower($shiftgroup)=='driver'){
		if($work_day=='2'){
			$timein="08:00";
				$timeout="17:00";			
			$descr=$descr;
		}
	}
}//function rawdata

function readovertime(){
	global $datenow;
	global $overtimeemp; 
	global $arrovertime; 
	global $strovertimehour; 
	global $empid;
	global $spl_in;
	global $spl_out;		
	global $emp_read_ot;
	global $timein;
	global $timeout;
	global $shiftin;
	global $shiftout;
	global $tglout;
	
	if (strtolower($emp_read_ot)=="3,auto"){
		if(! ($shiftout=="" or $timeout=="")){  
			$overtime=selisihnormal($shiftout,$timeout);
			list($Hour,$Menit)=@explode(":",$overtime);
			
			if(intval($Menit)>0) $Menit=round($Menit/60,1);
			
			$overtime=$Hour + $Menit;
			$strovertimehour+=$overtime;
		}
	}elseif(strtolower($emp_read_ot)=="2,spl"){
			$fnd=@array_search($empid."^_^".$datenow, $arrovertime);	
			if(!empty($fnd)){		
				$str="select `hour_in`, `hour_out`, `startdate`, `cutbreak` from `hr_tas`.`tbaovertimea` 
					  where `empid`='$empid' and `startdate`='$datenow' and `approved`='c' and `approved2`='c'";
				$str2="select [hour_in], [hour_out], [startdate], [cutbreak] from [hr_tas].[dbo].[tbaovertimea] 
					  where [empid]='$empid' and [startdate]='$datenow' and [approved]='c' and [approved2]='c'";
				$dr=sql_query($str, $str2);
				while ($rd=sql_fetch_array($dr)){				
					$spl_in=$rd['hour_in'];//$bacaot[3];
					$spl_out=$rd['hour_out'];//$bacaot[4];
					
					$vartimein=mktime(substr($timein,0,2),substr($timein,3,2),0,substr($datenow,5,2),substr($datenow,8,2),
							substr($datenow,0,4));							
					$vartimeout=mktime(substr($timeout,0,2),substr($timeout,3,2),0,substr($tglout,5,2),substr($tglout,8,2),
							substr($tglout,0,4));
					$tmpspl_in=mktime(substr($spl_in,0,2),substr($spl_in,3,2),0,substr($rd['startdate'],5,2),substr($rd['startdate'],8,2),
							substr($rd['startdate'],0,4));			
							
					if (($tmpspl_in<$vartimeout)&& ($tmpspl_in>$vartimein)){
						//cek tanggal date out yang diliha dari splout
						if (strtotime($spl_in)>strtotime($spl_out)){
							$dateoutsplout=date('Y-m-d',mktime(0,0,0,substr($rd['startdate'],5,2),substr($rd['startdate'],8,2)+1,
								substr($rd['startdate'],0,4)));	
						}else{
							$dateoutsplout=$rd['startdate'];
						}
						
						$varspl_out=mktime(substr($spl_out,0,2),substr($spl_out,3,2),0,substr($dateoutsplout,5,2),substr($dateoutsplout,8,2),
								substr($dateoutsplout,0,4));	
						
						if ($varspl_out<$vartimeout){
							$overtime=selisihnormal($spl_in,$spl_out);
						}elseif ($varspl_out>$vartimeout){
							$overtime=selisihnormal($spl_in,$timeout);
						}					
					}elseif ($tmpspl_in>$vartimeout){
						$overtime=0;
					}
					
					if($rd['cutbreak']=='c'){
						$overtime=selisih($overtime,"01:00");//dipotong 1 jam istirahat
					}
									
					list($Hour,$Menit)=@explode(":",$overtime);
					
					if(intval($Menit)>0) $Menit=round($Menit/60,1);
					
					$overtime=$Hour + $Menit;
					$strovertimehour+=$overtime;				
				}		
				sql_free_result($dr);
				if(sql_error($dr)) echo sql_error($dr)."<br />";
			}//endif spl jika ada
		}//endif status ot
		
}
function jumlahjam($jam_mulai,$jam_selesai){	
	$times = array($jam_mulai,$jam_selesai); 
	$seconds = 0; 
	
	foreach ( $times as $time ){ 
		list( $g, $i, $s ) = explode( ':', $time ); 
		$seconds += $g * 3600; 
		$seconds += $i * 60; 
		$seconds += $s;
	} 
	
	$hours = floor( $seconds / 3600 ); 
	$seconds -= $hours * 3600; 
	$minutes = floor( $seconds / 60 ); 
	$seconds -= $minutes * 60; 
	
	return $hours.":".$minutes;
}
function def_inout($uid,$tglawal,$tglahir,$record){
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
	
	

	if ($shiftearlyin=='' || (strtolower($shiftid)=='nw' || strtolower($shiftid)=='off' || strtolower($shiftid)=='ls1_libur')){$shiftearlyin="05:00";}
	if(strtolower($shiftid)=='shift2_libur' ||  strtolower($shiftid)=='ls2_libur' ||  strtolower($shiftid)=='ov2_libur'){$shiftearlyin="10:00";}
	if ($shiftmaxout=='' || (strtolower($shiftid)=='nw' || strtolower($shiftid)=='off' ||  strtolower($shiftid)=='ls1_libur')){$shiftmaxout="23:59";}
	
	if (strtolower($shiftid)=='shift2_libur' ||  strtolower($shiftid)=='ls2_libur' ||   strtolower($shiftid)=='ov2_libur'){$shiftmaxout="08:00";}	
	if($daymaxlimit==0 || empty($daymaxlimit))$daymaxlimit=1;
	
	//if (mktime(substr($shiftmaxout,0,2),substr($shiftmaxout,3,2),0,0,0,0)>mktime(substr($shiftearlyin,0,2),substr($shiftearlyin,3,2),0,0,0,0)){$tglahir=$tglawal;} //jika jam shift early lebih pagi maka dianggap pulangnya dalam 1 hari
	 
	
	for ($intrd=1;$intrd<=count($arrrawdata);$intrd++){
		$a=$arrrawdata[$intrd]['datet'];
		$b=$arrrawdata[$intrd]['empid'];	
		$flag=$arrrawdata[$intrd]['flag'];	
		$time=mktime(substr($arrrawdata[$intrd]['time'],0,2),substr($arrrawdata[$intrd]['time'],3,2),0,0,0,0);		
     	$time_maxout=$shiftmaxout.":00";
	  	$time_minin=$shiftearlyin.":00";
	//echo "2 empid => ".$empid." empid array => ".$b." tgl awal ".$tglawal." tgl a ".$a." tgl lahir ".$tglahir." jam in ".$timein." Jam Out  ".$timeout." jam Temp ".$data_temp." jam  array ".$arrrawdata[$intrd]['time']." tgl out ".$arrrawdata[$intrd]['datet']." day maxlimit ".$daymaxlimit." shiftid ".$shiftid."<br>";
			
		if($a==$tglahir){
			//echo "In".$timein." Out".$timeout." Temp".$data_temp."<br>";
			if ($timein<>'' && $timeout==''){
				if(substr($timein,0,2)==substr($data_temp,0,2)){
					
					$timeout=$arrrawdata[$intrd]['time'];
					$nodeout=$arrrawdata[$intrd]['nodeid'];
					$tglout=$arrrawdata[$intrd]['datet'];
				}else {
					
					if(!empty($data_temp)){
						if($daymaxlimit==1){
							//echo $tglout."</br>";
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
						//echo "2 empid => ".$empid." empid array => ".$b." tgl awal ".$tglawal." tgl a ".$a." tgl lahir ".$tglahir." jam in ".$timein." Jam Out  ".$timeout." jam Temp ".$data_temp." jam  array ".$arrrawdata[$intrd]['time']." tgl out ".$arrrawdata[$intrd]['datet']." day maxlimit ".$daymaxlimit." shiftid ".$shiftid."<br>";		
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
			
			if ($lngvalue==''){//jika sudah mencapai batasan max out gak ada out juga maka data in yang di temporary dipake out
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
						
						$earlylng=mktime(substr($shiftearlyin,0,2),substr($shiftearlyin,3,2),0,substr($datenow,5,2),substr($datenow,8,2),substr(
						$datenow,0,4));
						
						$sumearly_in=($lngshift1 - $earlylng) / 60;
						
						//bandingkan jamnya dengan jam in masuk shift
						// modified 15-04-2013
						//echo $sumlng." ".$sumearly_in." tgl awal ".$tglawal."</br>";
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
			       //echo "2 empid => ".$empid." empid array => ".$b." tgl awal ".$tglawal." tgl a ".$a." tgl lahir ".$tglahir." jam in ".$timein." Jam Out  ".$timeout." jam Temp ".$data_temp." jam  array ".$arrrawdata[$intrd]['time']." tgl out ".$arrrawdata[$intrd]['datet']." day maxlimit ".$daymaxlimit." shiftid ".$shiftid."<br>";
				}elseif(($timein<>'') && (strtolower($datafk)=='in' || $datafk=='') && ($a >= $tglawal or $a<=$tglahir)){	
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
	//echo "</br>Hasilnya adalah empid ".$b." tgl ".$datenow." tgl in ".$tglin." ==> ".$timein." tgl out ".$tglout." ==>".$timeout." shift ".$shiftid."<br>";
}//end function


function schedule($datenow){
	global $groupid;	global $shiftid;	global $bolschedule;	global $intshift;	global $arrshift;global $arrgroupsch;
	global $intschedule;	global $arrschedule;	global $shiftgroup;	global $bolshiftchange;	global $bolschedule; global $scheduleemp;
	global $dataarrshift; global $dataarrshift1; global $dataarrshift2; global $countshift; global $datepicker;	global $datepicker2; global $arrschedule1;
	
	$bolschedule=1;
	$date=date('d',mktime(0,0,0,substr($datenow,5,2),substr($datenow,8,2),substr($datenow,0,4)));
	$d= sprintf("%02d", $date); //selalu 2 digit 	
	
	if ($arrschedule<>''){
		$fnd=array_search($groupid, $arrschedule);
		if ($fnd){
			//schedule biasa
			$schdata=@explode("^_^", $scheduleemp[$fnd]);
			
			$fnd2=array_search($groupid."^_^".substr($datenow,0,7)."-01^_^0",$arrschedule1);
			if ($fnd2){
				$schdata=@explode("^_^", $scheduleemp[$fnd2]);
				if ($schdata[2]<>'1'){
					for ($i=1;$i<=31;$i++){
						$intg= sprintf("%02d", $i); //selalu 2 digit 
						if (sprintf("%02d", $i)==$d){
							$schshift=$schdata[$i+2];
							
							if ($schshift !="-/-}-"){
								$posisi=strpos($schshift ,'/');
								$shiftid=substr($schshift ,0,$posisi);							
								$bolschedule=1;
							}else{
								$bolschedule=0;
							}//endif						
							break;
						}
					}
				}
			}else if ($schdata[1]<=$datenow){
				$t=0;
				$idx=$countshift[$fnd];			
				$expshift=explode("^_^",$dataarrshift[$fnd]);
				$expshift1=explode("^_^",$dataarrshift1[$fnd]);
				$expshift2=explode("^_^",$dataarrshift2[$fnd]);
				for ($i=0; $i<=$idx;$i++){	
					$t++;
					$shift_x[$i+1]=$expshift[$i];
					$shiftsatu_x[$i+1]=$expshift1[$i];
					$shiftdua_x[$i+1]=$expshift2[$i];
				}			
				$idx++;				
	
				
				$dt1 = strtotime($schdata[1]);
				$dt2 = strtotime($datenow);
				$diff = abs($dt2-$dt1);
				$days = $diff/86400; // 86400 detik sehari
				list($thn,$bln,$tgl)=explode("-",$schdata[1]);
				
				$bolschedule=1;
				$new=0;	
				$awal=0;
				$selesai=0;	
				
				for ($intd=0;$intd<=$days;$intd++){
					$tglt=$tgl+$intd;				
					$ftgl=mktime(0,0,0,$bln,$tglt,$thn);
					$hasil=date("Y-m-d",$ftgl);	
					list($y,$m,$d)=explode("-",$hasil);					
					$num_of_days = date("t", mktime(0,0,0,$m,$d,$y)); 
	
					if ($new=='1')$awal=0;
					$awal++;
					if ($awal==$t)$awal=1;
					
					for($int=$awal;$int<=$t;$int++){
						$new=0;
						$shift[$intd]=$shift_x[$int];
						$shiftsatu[$intd]=$shiftsatu_x[$int];
						$shiftdua[$intd]=$shiftdua_x[$int];						
						$shiftid=$shift[$intd];//yang dipakai hanya 1 shift dulu ya
						if ($hasil==$datenow) $selesai=1;					
						break;
					}	
					
					if ($num_of_days==$intd){
						$new=1;	
						$awal=$int;	
					}
					
					if ($selesai==1)
						break;
				}
			}
		}
	}	
	
	shiftchange($datenow);		
}//function schedule

function shiftchange($datenow){
	global $datenow;	global $groupid;	global $shiftid;	global $empid;	global $intshiftchange;	global $arrshiftchange;
	global $bolshiftchange;	global $bolschedule;

	for ($ints=1;$ints<=$intshiftchange;$ints++){
		if ($arrshiftchange[$ints]['empid']='$empid'){
			if ($arrshiftchange[$ints]['datet']='$datenow'){				
				$shiftid=$arrshiftchange[$ints]['newshift'];		
				$bolshiftchange=1;
				break;
			}//endif
		}//endif
	}//end for
}//function schedule

function shift($datenow){
	global $datenow;	global $groupid;	global $shiftid;	global $empid;	global $shiftin;	global $shiftout;
	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;	global $shiftfkin;	global $shiftfkout;
	global $shiftcutbreak;	global $shiftbreakin;	global $shiftbreakout;	global $shiftcutbreak_b;	global $shiftffwh;
	global $work_day;	global $intshift;	global $arrshift;		global $datarecord;	global $hour_diff;	global $descr;
	global $shiftid;	global $bolschedule;	global $shiftgroup;	global $bolmonthlysheet;	global $overtimein;
	global $overtimeout;    global $overtimecutbreak;	global $overtimeffwh;	global $normalhour;	global $bolshiftchange;
	global $bolschedule; global $daymaxlimit; global $shiftarr;
	
	
	if ($shiftid=='' or strtolower($shiftid)=='nw'){
		$shiftid=$shiftarr[$shiftgroup];
		if(!empty($shiftid)) $bolschedule=($bolschedule === 1)? 0: 1;
	}//endif		
	
	$datahari=getdatadate($datenow);//mendapatkan shiftday	
	if($work_day==''){$work_day=0;} 
	
	$intst=0;	
	$intshift=count($arrshift);			
	if ($bolschedule==1 && $shiftid<>''){//yang ada schedule (shift sudah fix)	
		for ($ints=1;$ints<=$intshift;$ints++){				  
			if((strtolower($arrshift[$ints]['shiftworkname'])==strtolower($shiftid))) {	
				$daymaxlimit=$arrshift[$ints]['daylimit'];//batasan hari untuk outnya
				if (strtolower($arrshift[$ints]['shiftworktype'])=='work'){
					$shiftid=$arrshift[$ints]["shiftworkname"];					
					$shiftin=$arrshift[$ints]["shiftin"];
					$shiftout=$arrshift[$ints]["shiftout"];
					$shifttoleransi=$arrshift[$ints]["shifttoleransi"];
					$shiftearlyin=$arrshift[$ints]["shiftearlyin"];
					$shiftmaxout=$arrshift[$ints]["shiftmaxout"];
					$shiftfkin=$arrshift[$ints]["shiftfkin"];
					$shiftcutbreak=$arrshift[$ints]["shiftcutbreak"];
					$shiftfkout=$arrshift[$ints]["shiftfkout"];
					$shiftffwh=$arrshift[$ints]["shiftffwh"];	
					$normalhour=selisihnormal($shiftin,$shiftout);					
					$work_day=0;						
				}//end work	
				
				if ($shiftcutbreak=="c"){
					if (strtolower($arrshift[$ints]["shiftworktype"])=='break'){
						$shiftbreakin=$arrshift[$ints]["shiftin"];
						$shiftbreakout=$arrshift[$ints]["shiftout"];
						$shiftcutbreak_b=$arrshift[$ints]["shiftcutbreak"];		
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				
				if (strtolower($arrshift[$ints]["shiftworktype"])=='overtime'){
						$overtimein=$arrshift[$ints]["shiftin"];
						$overtimeout=$arrshift[$ints]["shiftout"];
						$overtimecutbreak=$arrshift[$ints]["shiftcutbreak"];					
						$overtimeffwh=$arrshift[$ints]["shiftffwh"];	
				}//end ot
			}
 			 if (strtolower($shiftid)=='off'){$work_day=1; break; }//end off
		}				
	}else{	
		if ($bolmonthlysheet==0){if ($datarecord<>0){findingshift($datarecord);}}//tentukan shiftnya lebih dekat ke mana sesuai record
		
		for ($ints=1;$ints<=$intshift;$ints++){	
			if(((strtolower($arrshift[$ints]['shiftgroup'])==strtolower($shiftgroup)) &&  (strtolower($arrshift[$ints]['shiftday'])==strtolower($datahari)))&&(strtolower($arrshift[$ints]['shiftworkname'])==strtolower($shiftid))) {
				$daymaxlimit=$arrshift[$ints]['daylimit'];//batasan hari untuk outnya
				if (strtolower($arrshift[$ints]['shiftworktype'])=='work'){
					$shiftid=$arrshift[$ints]["shiftworkname"];					
					$shiftin=$arrshift[$ints]["shiftin"];
					$shiftout=$arrshift[$ints]["shiftout"];
					$shifttoleransi=$arrshift[$ints]["shifttoleransi"];
					$shiftearlyin=$arrshift[$ints]["shiftearlyin"];
					$shiftmaxout=$arrshift[$ints]["shiftmaxout"];
					$shiftfkin=$arrshift[$ints]["shiftfkin"];
					$shiftcutbreak=$arrshift[$ints]["shiftcutbreak"];
					$shiftfkout=$arrshift[$ints]["shiftfkout"];
					$shiftffwh=$arrshift[$ints]["shiftffwh"];	
					$normalhour=selisihnormal($shiftin,$shiftout);					
					$work_day=0;						
				}//end work	
	
				if ($shiftcutbreak=="c"){
					if (strtolower($arrshift[$ints]["shiftworktype"])=='break'){
						$shiftbreakin=$arrshift[$ints]["shiftin"];
						$shiftbreakout=$arrshift[$ints]["shiftout"];
						$shiftcutbreak_b=$arrshift[$ints]["shiftcutbreak"];		
					}//end break
				}else{
					$shiftcutbreak_b="u";
				}//end break
				if (strtolower($arrshift[$ints]["shiftworktype"])=='overtime'){
					$overtimein=$arrshift[$ints]["shiftin"];
					$overtimeout=$arrshift[$ints]["shiftout"];
					$overtimecutbreak=$arrshift[$ints]["shiftcutbreak"];					
					$overtimeffwh=$arrshift[$ints]["shiftffwh"];	
				}//end ot
			
			  if (strtolower($arrshift[$ints]["shiftworktype"])=='off' && strtolower($arrshift[$ints]['shiftday'])==strtolower($datahari)) 
			  	$work_day=1; //end off
			}
		}
	}		

	if ($shiftcutbreak=='c'){			
		if ($work_day==0){	
			$jam_isti=selisih($shiftbreakout,$shiftbreakin);
			$jamnormal=selisih($normalhour,$jam_isti);
			$normalhour=$jamnormal;		
			
		}	
	}	
	
	if ($bolschedule==0){
		if ($work_day==1 or $work_day==2){
			$normalhour="00:00";
			$shiftid="NW";
		}	
	}	
}//function schedule

function def_inout_flag($uid,$tglawal,$tglahir,$record){
	global $shiftin;	global $shiftout;	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;
	global $shiftfkin;
	global $shiftfkout;	global $shiftcutbreak;	global $shiftffwh;		global $intrawdata;	global $arrrawdata;	global $datenow;
	global $empid;	global $timein;	global $timeout;	global $tglin;	global $intr;	global $hourbreakout;	
	global $hourbreakin;
	global $arrfk; global $bolout; global $tglout;global $data_temp;
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";

	for ($intrd=1;$intrd<=count($arrrawdata);$intrd++){				
		$a=date($arrrawdata[$intrd][datet]);
		$b=$arrrawdata[$intrd][empid];	
		$flag=$arrrawdata[$intrd]["flag"];	
		$time=mktime(substr($arrrawdata[$intrd]['time'],0,2),substr($arrrawdata[$intrd]['time'],3,2),0,0,0,0);		
		if($flag==0){	
			  $datafk= $arrfk["fk".$arrrawdata[$intrd]['fk']];//baca function key					  
			  
			  if (strtolower($datafk)=='in'){	if ($timein<>'' && $timeout<>'' && $a<>$tglawal){break;}}				
  
			  //-----------------------------------
			  if ((strtolower($datafk)=='in' || $datafk=='') && ($timein=='') && ($a==$tglawal)){	
				  $tglin=$arrrawdata[$intrd][datet];		
				  $timein=$arrrawdata[$intrd]['time'];		
				  if (($tglin<>$a)){break;}//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				  $arrrawdata[$intrd]["flag"]='1';					
				  $intr=$intrd;	
				  $bolout=1;		
			  }elseif ((strtolower($datafk)=='in' || $datafk=='') && ($bolout=='1')){	
				  if ($arrrawdata[$intrd][datet]<>"" && $arrrawdata[$intrd]['time']<>""){
					  $tglout=$arrrawdata[$intrd][datet];
					  $arrrawdata[$intrd]["flag"]='1';
					  $data_temp=$arrrawdata[$intrd][time];	
					  $intr=$intrd;											  
				  }
			  }
			  if ((strtolower($datafk)=="out" || $datafk=='') && ($bolout==1)){
				  if ($arrrawdata[$intrd][datet]<>"" && $arrrawdata[$intrd]['time']<>""){
					  $tglout=$arrrawdata[$intrd][datet];						
					  $timeout=$arrrawdata[$intrd][time];	
					  $arrrawdata[$intrd]["flag"]='1';			
					  $intr=$intrd;	
				  }										
			  }else if((strtolower($datafk)=='break out') && ($hourbreakout=='')){										
				  $hourbreakout=$arrrawdata[$intrd]['time'];
				  $arrrawdata[$intrd]["flag"]='1';
				  $intr=$intrd;					
			  }else if((strtolower($datafk)=='break in') && ($hourbreakin=='')){	
				  $hourbreakin=$arrrawdata[$intrd]['time'];
				  $arrrawdata[$intrd]["flag"]='1';
				  $intr=$intrd;								
			  }				
		}
		
	}//end for
}//end function

function def_inout_flag_Driver($uid,$tglawal,$tglahir,$record){
	global $shiftin;	global $shiftout;	global $shifttoleransi;	global $shiftearlyin;	global $shiftmaxout;
	global $shiftfkin;
	global $shiftfkout;	global $shiftcutbreak;	global $shiftffwh;		global $intrawdata;	global $arrrawdata;	global $datenow;
	global $empid;	global $timein;	global $timeout;	global $tglin;	global $intr;	global $hourbreakout;	
	global $hourbreakin;
	global $arrfk; global $bolout; global $tglout;global $data_temp;
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";


	for ($intrd=1;$intrd<=count($arrrawdata);$intrd++){				
		$a=date($arrrawdata[$intrd][datet]);
		$b=$arrrawdata[$intrd][empid];	
		$flag=$arrrawdata[$intrd]["flag"];	
		$time=mktime(substr($arrrawdata[$intrd]['time'],0,2),substr($arrrawdata[$intrd]['time'],3,2),0,0,0,0);		
		if($flag==0){	
			  $datafk= $arrfk["fk".$arrrawdata[$intrd]['fk']];//baca function key		
			  if ($a>$datenow){
				  $timein=($timein==""?"00:00":$timein);
				  $timeout=($timeout==""?"00:00":$timeout);
				  
				  $tglin=($tglin==""?$tglawal:$tglin);
				  $tglout=($tglout==""?$tglawal:$tglout);
				  break;
			  }					
			  //if (strtolower($datafk)=='in'){	if ($timein<>'' && $timeout<>'' && $a<>$tglawal){break;}}				
  
			  //-----------------------------------
			  if ((strtolower($datafk)=='in' || $datafk=='') && ($timein=='') && ($a==$datenow)){	
				  $tglin=$arrrawdata[$intrd][datet];		
				  $timein=$arrrawdata[$intrd]['time'];		
				  if (($tglin<>$a)){break;}//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				  $arrrawdata[$intrd]["flag"]='1';					
				  $intr=$intrd;	
				  $bolout=1;	
				  //echo "masuk 1 ".$a."==>".$timein."==>".$datafk."<br>";						
			  }elseif ((strtolower($datafk)=='in' || $datafk=='') && ($bolout=='1')){	
				  if ($arrrawdata[$intrd][datet]<>"" && $arrrawdata[$intrd]['time']<>""){
					  $tglout=$arrrawdata[$intrd][datet];
					  $arrrawdata[$intrd]["flag"]='1';
					  $timeout=$arrrawdata[$intrd][time];	
					  $intr=$intrd;
										  //	echo "masuk 3 ".$a."==>".$timeout."==>".$datafk."<br>";
			  
				  }
			  }elseif ((strtolower($datafk)=="out" || $datafk=='') && ($bolout==1)){
				  if ($arrrawdata[$intrd][datet]<>"" && $arrrawdata[$intrd]['time']<>""){
					  $tglout=$arrrawdata[$intrd][datet];						
					  $timeout=$arrrawdata[$intrd][time];	
					  $arrrawdata[$intrd]["flag"]='1';			
					  $intr=$intrd;	
										  //	echo "masuk 5 ".$a."==>".$timeout."==>".$datafk."<br>";
				  }		
			  }elseif ((strtolower($datafk)=="out" || $datafk=='') && ($bolout==0)){
				  if ($arrrawdata[$intrd][datet]<>"" && $arrrawdata[$intrd]['time']<>""){
					  $tglout=$arrrawdata[$intrd][datet];						
					  $timeout=$arrrawdata[$intrd][time];	
					  $arrrawdata[$intrd]["flag"]='1';			
					  $intr=$intrd;	
										  //	echo "masuk 6 ".$a."==>".$timeout."==>".$datafk."<br>";
				  }			
			  }else if((strtolower($datafk)=='break out') && ($hourbreakout=='')){										
				  $hourbreakout=$arrrawdata[$intrd]['time'];
				  $arrrawdata[$intrd]["flag"]='1';
				  $intr=$intrd;					
			  }else if((strtolower($datafk)=='break in') && ($hourbreakin=='')){	
				  $hourbreakin=$arrrawdata[$intrd]['time'];
				  $arrrawdata[$intrd]["flag"]='1';
				  $intr=$intrd;								
			  }				
		}		
	}//end for
}//end function

function FindingShift($datarecord){
	global $intshift;	global $arrshift;		global $datarecor;	global $defaultdiff;	global $shiftid;
	global $shiftgroup;	global $deff_hour;	global $datenow;
	
	$datahari=getdatadate($datenow);//mendapatkan shiftday
	$defaultdiff="400";//pendekatan 1 jam tadinya 200
	for ($intst=1;$intst<=$intshift;$intst++){	
		if (($arrshift[$intst]["shiftworkname"]==$shiftid) || ($arrshift[$intst]["shiftgroup"]==$shiftgroup)){	
	
			if (($arrshift[$intst]["shiftworktype"]=='work' && $arrshift[$intst]["shiftday"]==$datahari) or $datahari=='sun'){	
				$hdr= mktime(substr($datarecord,0,2)+0,substr($datarecord,3,2)+0,0,0,0,0);				
				$hdf=mktime(substr($arrshift[$intst]["shiftin"],0,2)+0,substr($arrshift[$intst]["shiftin"],3,2)+0,0,0,0,0); 
				$hour_diff1=($hdr-$hdf)/60;	
				$hour_diff=abs($hour_diff1);				
				
				if ($datarecord=="00:00"){
					$shiftid=$arrshift[$intst]["shiftworkname"];		
					break;
				}
				if ($hour_diff<=$defaultdiff){	
					$defaultdiff=$hour_diff;
					$shiftid=$arrshift[$intst]["shiftworkname"];	
				}//endif				
			}//endif work		
		}//endif
	}//end for	
}//end function

function getdatadate($tgl){
	global $work_day;
	global $shiftid;
	global $shiftgroup;
	global $intshift;
	global $arrshift;	
	global $bolschedule;	
	
	$data=date("D",strtotime($tgl));
	if ($work_day=='2') $data="hol";
	
	//pastikan di shift ada	
	$ketemu=0;
	foreach ($arrshift as $key => $val) {
	  if(($val['shiftgroup'] == $shiftgroup) && (strtolower($val['shiftday']) == strtolower($data))){		
		  $ketemu=1;		 		  	  		
		  return strtolower($data);
	  }
	}
	
	if ($ketemu==0 && $work_day<>'2') $data="eve";
	
	return strtolower($data);	
}

function holiday($datenow){
	global $datenow;	global $work_day;	global $descr;	global $timein;	global $timeout;	global $intholiday;
	global $arrholiday;	global $normalhour;	global $strlate;	global $shiftid;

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
	global $datenow;	global $empid;	global $work_day;	global $descr;	global $get_date_add;	global $work_day;
	global $leaveid;	global $intleave;	global $arrleave;	global $during;	global $duringw;	global $normalhour;
	global $leaveemp;
						
	$fnd=@array_search($empid."^_^".$datenow, $arrleave);	
	if(!empty($fnd)){
		$normalhour="00:00";
		
		$leaves=@explode("^_^", $leaveemp[$fnd]);
		if ($leaves[2]!=2 && $leaves[2]!=1){
			$leaveid=$leaves[3];
			
			if(empty($leaves[4])){
				$descr=$leaves[3]." (Leave)";
			}else{				
				$descr=$leaves[4];
			}			
		}else{
			$leaveid="------";
			$descr="";
		}
	}
}//function holiday

function dateadd( $jam, $menit, $detik, $bulan, $tanggal, $tahun, $interval, $param, $format, $separator ){
	global $get_date_add;	
	
	$t = mktime($jam,$menit,$detik,$bulan,$tanggal,$tahun);
	$get_date = date('d M Y H:i:s', $t);
	
	switch($param){
		case "detik": $param="second";break;
		case "menit": $param="minute";break;
		case "jam": $param="hour";break;
		case "hari": $param="day";break;
		case "bulan": $param="month";break;
		case "tahun": $param="year";// H:i:s
	}//end switch
	
	$add_time = strtotime($get_date . ' +'.$interval.' '.$param);
	switch($format){		
		case "short":$get_date_add = date('Y'.$separator.'m'.$separator.'d', $add_time);break;
		case "long":$get_date_add = date('Y'.$separator.'m'.$separator.'Y H;i:s', $add_time);break;
	}//end switch
	
	return $get_date_add;
}

function selisih($jam_masuk,$jam_keluar) {  
	list($h,$m,$s) = explode(":",$jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1,$m1,$s1,date("m"),date("d"),date("Y"));
		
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
}

function selisihnormal($jam_masuk,$jam_keluar) {
	global $datenow;
	
	list($h,$m,$s) = explode(":",$jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	
	$dtAwal = mktime($h1,$m1,$s1,date("m"),date("d"),date("Y"));
		
	list($H,$m,$s) = explode(":",$jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$H;
	$dtAkhir = mktime($h2,$m2,$s2,date("m"),date("d"),date("Y"));
	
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

function selisih1($timeAwal,$timeAkhir){	
   list($h,$m,$s) = explode(":",$timeAwal);  
   $dAwal = mktime($h,$m,$s,"0","0","0");  
   list($h,$m,$s) = explode(":",$timeAkhir);  
   $dAkhir = mktime($h,$m,$s,"0","0","0");  
   $dSelisih = $dAkhir - $dAwal;  
   $dJum = ($dSelisih/60) / 60;  
   if ($dJum < 0) {  
      $dJum = 24 - abs($dJum);  
   }
  
   return sprintf("%02d",$dJum);
}

function getDataDay($strreport, $firstname, $midname, $lastname, $titleid, $deptid){
	global $keico_username;
	global $empid;
	global $histsumdaily;
	global $companyid;
	$name=$firstname;
	$name.=(!empty($midname))?" " . $midname: "";
	$name.=(!empty($lastname))?" " . $lastname: "";
	
	$titles=explode(",", $titleid);
	$title=$titles[1];
	$depts=explode(",", $deptid);
	$dept=$depts[1];
	
	// Menjumlahkan total bekerja
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(convert(`totalworking`, time)))) as `ttl` from 
			`hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and `username`='$keico_username'";
	
	$squery2="select SUM(DATEPART(second,[totalworking]) + 60 * datepart(minute,[totalworking]) + 3600 * datepart(hour,[totalworking])) as [ttl]
			  from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and [username]='$keico_username'";
			  
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlwork=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlwork=gmdate("H:i",$row['ttl']);
	}
	$ttlworks=explode(":", $row['ttl']);
	if(empty($ttlwork)){$ttlwork="00:00";}
	$vwork1=($ttlworks[1] + 0) * 60;
	$vwork2=($ttlworks[0] + 0) * 3600;
	$vwork=$vwork1 + $vwork2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total normal bekerja
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttl` from 
			`hr_rpt`.`rpt_dailytsa` where `rpt_dailytsa`.`empid`='$empid' and `username`='$keico_username'";

	$squery2="select SUM(DATEPART(second,[totalworking]) + 60 * datepart(minute,[totalworking]) + 3600 * datepart(hour,[totalworking])) as [ttl]
			 from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and [username]='$keico_username'";
	
	

	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlnrml=$row['ttl'];
	$ttlnrmls=explode(":", $row['ttl']);
	if(empty($ttlnrml)){$ttlnrml="00:00";}
	$vnrml1=($ttlnrmls[1] + 0) * 60;
	$vnrml2=($ttlnrmls[0] + 0) * 3600;
	$vnrml=$vnrml1 + $vnrml2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total terlambat (Time)
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttl` from `hr_rpt`.`rpt_dailytsa` 
			 where `empid`='$empid' and `username`='$keico_username'";
			 
	$squery2="select CONVERT(TIME, CAST(DATEADD(SS, SUM(DATEDIFF(SECOND, 0, CAST([late] AS TIME))), 0) AS CHAR(20))) 
			  AS [ttllate] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			  [username]='$keico_username'";
			  
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttllate=$row['ttl'];
	$ttllates=explode(":", $row['ttl']);
	if(empty($ttllate)){$ttllate="00:00";}
	$vlate1=($ttllates[1] + 0) * 60;
	$vlate2=($ttllates[0] + 0) * 3600;
	$vlate=$vlate1 + $vlate2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total overtime
	$squery="select SEC_TO_TIME(SUM((`overtime` * 3600))) as `ttl` from `hr_rpt`.`rpt_dailytsa` where 
			`empid`='$empid' and `username`='$keico_username'";
			
	$squery2="select CONVERT(TIME, DATEADD(SS, SUM(CONVERT(FLOAT,[overtime]) * 3600), 0)) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] 
			  where [empid]='$empid' and [username]='$keico_username'";	
			  
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlot=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlot=gmdate("H:i",$row['ttl']);
	}
	$ttlots=explode(":", $row['ttl']);
	if(empty($ttlot)){$ttlot="00:00";}
	$vot1=($ttlots[1] + 0) * 60;
	$vot2=($ttlots[0] + 0) * 3600;
	$vot=$vot1 + $vot2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total spl
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`spl_ot`, time)))) as `ttl` from `hr_rpt`.`rpt_dailytsa` 
			where `empid`='$empid' and `username`='$keico_username'";

	$squery2="select SUM(DATEPART(second,[spl_ot]) + 60 * datepart(minute,[spl_ot]) + 3600 * datepart(hour,[spl_ot])) as [ttl] from 
			  [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and [username]='$keico_username'";
			  
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlspl=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlspl=gmdate("H:i",$row['ttl']);
	}
	$ttlspls=explode(":", $row['ttl']);
	if(empty($ttlspl)){$ttlspl="00:00";}
	$vspl1=($ttlspls[1] + 0) * 60;
	$vspl2=($ttlspls[0] + 0) * 3600;
	$vspl=$vspl1 + $vspl2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total masuk
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and ((`timein`<>'' and `timeout`<>'') and 
			(`timein`<>'' and `timeout`<>''))";
			
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and (([timein]<>'' and [timeout]<>'') and 
			([timein]<>'' and [timeout]<>''))";
			
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlabsent=intval($row['ttl']);
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total masuk pada hari libur
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and ((`day`='1' or `day`='2') and (`timein`<>'' and 
			`timeout`<>''))";
			
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and (([day]='1' or [day]='2') and ([timein]<>'' and 
			[timeout]<>''))";
			
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlabshol=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and `day`='1'";
	
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and [day]='1'";
			
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttllibur=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total libur holiday
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and `day`='2' ";
			
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and [day]='2' ";
		

	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlholiday=$row['ttlholiday'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total tidak masuk
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and `descr`='Record Not Found'";
			
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and [descr]='Record Not Found'";
			
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlalpha=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total tidak valid
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and ((`timein`<>'' and `timeout`='' and 
			`timein` <> null) or (`timein`='' and `timeout`<>'' and 
			`timeout` <> null) or (`timein`=`timeout` and `timein`<>'' and `timeout`<>''))";		
	
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and (([timein]<>'' and [timeout]='' and 
			[timein] <> null) or ([timein]='' and [timeout]<>'' and 
			[timeout] <> null) or ([timein]=[timeout] and [timein]<>'' and [timeout]<>''))";

	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlnotvalid=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total terlambat (Int)
	$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `empid`='$empid' and 
			`username`='$keico_username' and (`timein`<>'' and `timeout`<>'' and `timein` <> null 
			and `timeout` <> null) and (`late`<>'' and `late`<>'00:00')";						
			
	$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [empid]='$empid' and 
			[username]='$keico_username' and ([timein]<>'' and [timeout]<>'' and [timein] <> null 
			and [timeout] <> null) and ([late]<>'' and [late]<>'00:00')";
			
	
	
	$execute=sql_query($squery, $squery2);
	$row=sql_fetch_array($execute);
	$ttlintlate=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menghitung Jumlah Leave Permit
	$ncount=0;
	$qquery="select `leaveid`, `leavename` from `hr_atts`.`tbtleavea` order by `leaveid` asc";
	$qquery2="select [leaveid], [leavename] from [hr_atts].[dbo].[tbtleavea] order by [leaveid] asc";	
	
	$qmysql=sql_query($qquery, $qquery2);
	$ttlleave=array();
	while($qr=sql_fetch_array($qmysql)){
		$ncount++;
		$squery="select count(`empid`) as ttl from `hr_rpt`.`rpt_dailytsa` where `leaveid`='" . $qr['leaveid'] . 
				"," . $qr['leavename'] . "' and `empid`='$empid' and `username`='$keico_username'";
				
		$squery2="select count([empid]) as [ttl] from [hr_rpt].[dbo].[rpt_dailytsa] where [leaveid]='" . $qr['leaveid'] . 
				"," . $qr['leavename'] . "' and [empid]='$empid' and [username]='$keico_username'";
			
		
		$smysql=sql_query($squery);
		$sr=sql_fetch_array($smysql);
		$ttlleave[$ncount]=$sr['ttl'];
		sql_free_result($smysql);
	}
	sql_free_result($qmysql);
	if(sql_error($qmysql)) echo sql_error($qmysql)."<br />";
	
	$numleave=$ncount;
	
	$squery="insert into `hr_rpt`.`rep_sum_daily` (`username`, `empid`, `name`, `companyid`, `titleid`, `deptid`, `vt_normal`, `tot_normal`, `vt_jam_kerja`,	
	`tot_jam_kerja`, `vt_terlambat`, `tot_terlambat`, `vt_overtime`, `real_overtime`, `vt_srtlbr`,`tot_srtlbr`, `masuk`, `masuklibur`, `tdk_masuk`, 
	`lbr_kerja`, `hari_libur`, `tdk_lengkap`, `late`, ";
	
	for ($i=1;$i<=62;$i++){
		$output.="`day_".$i."`, ";
	}
	
	for($i=1;$i<=$numleave;$i++){
		$output.="`leave".$i."`, ";
	}
	
	$output.="`Non_Shift`, `Shift_1`, `Shift_2`, `Shift_3`, ";
	$ttlot=substr($ttlot, 0, 5);	
	
	$squery.=$output;
	$squery=substr($squery,0,strlen($squery)-2);	
	
	$squery.=") Values ('$keico_username', '$empid', '$name', '$companyid', '$title', '$dept', '$vnrml', 
	'$ttlnrml', '$vwork', '$ttlwork', '$vlate', '$ttllate', '$vot', '$ttlot', '$vspl', '$ttlspl', '$ttlabsent', 
	'$ttlabshol', '$ttlalpha','$ttllibur', '$ttlholiday', '$ttlnotvalid', '$ttlintlate', ";
	
	for ($i=1;$i<=62;$i++){
		$output.="'', ";
	}
	
	for($i=1;$i<=$numleave;$i++){
		$output.="'', ";
	}
	
	$n=0;
	$output="";
	$squery2="select `timein`, `day`, `leaveid`, `timeout`, `datem`, `empid` from `hr_rpt`.`rpt_dailytsa` where 
			`empid`='$empid' and `username`='$keico_username' order by `datem`";	
	$squery22="select [timein], [day], [leaveid], [timeout], [datem], [empid] from [hr_rpt].[dbo].[rpt_dailytsa] where 
			[empid]='$empid' and [username]='$keico_username' order by [datem]";	
			
	$execute=sql_query($squery2, $squery22);
	while($row=sql_fetch_array($execute)){
		if ($datembfr!=$row['datem']){
			$n++;
			if (trim($row['timein'])=="" || $row['timein']=="-----"){
				if($row['day']=="2"){
					$timein="|||";
				}else if($row['day']=="1"){
					$timein=":::";
				}else if($row['day']=="0"){
					if (intval($row['leaveid']) <> '0'){
						$leaves=explode(',',$row['leaveid']);
						$timein=$leaves[0];
					}else{
						$timein="A";
					}
				}
			}else{
				$timein=$row['timein'];
			}

			$output.="'$timein', ";
			if (trim($row['timeout'])=="" || $row['timeout']=="-----"){
				if($row['day']=="2"){
					$timeout="|||";
				}else if($row['day']=="1"){
					$timeout=":::";
				}else if($row['day']=="0"){
					if(intval($row['leaveid']) <> '0'){
						$leaves=explode(',',$row['leaveid']);
						$timeout=$leaves[0];
					}else{
						$timeout="A";
					}
				}
			}else{
				$timeout=$row['timeout'];
			}
			$output.="'$timeout', ";
		}
		$datembfr=$row['datem'];		
		if ($empidbfr!=$row['empid']){$datembfr='';}
		$empidbfr=$row['empid'];
	}
	
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	if ($n<31){
		for ($i=($n+1);$i<=31;$i++){
			$output.="'-----', '-----', ";
		}
	}

	for($i=1;$i<=$numleave;$i++){
		$output.="'" . intval($ttlleave[$i])."', ";
	}
	
	
	$output.="' ', ' ', ' ', ' ', ";
	$squery.=$output;	
	$squery=substr($squery,0,strlen($squery)-2);
	$squery.=")";
	//echo $squery;
	//convert_query($squery);
	//convert_query($squery);
	$return=sql_query($squery);
	sql_free_result($return);
	if(sql_error($return)) echo sql_error($return)."<br />";
}

function convertdectotime($data){
	$hours = floor($data);
	$mins = round(($data - $hours) * 60);
	return $hours.":".$mins;
}

function date1_diff($start, $end){
        $sdate = strtotime($start);
        $edate = strtotime($end);

        $time = $edate - $sdate;
		

        if($time>=0 && $time<=59) {
    	       // Seconds
	           $timeshift = $time.' seconds ';
        } elseif($time>=60 && $time<=3599) {
                // Minutes + Seconds
                $pmin = ($edate - $sdate) / 60;
                $premin = explode('.', $pmin);               
                $presec = $pmin-$premin[0];
                $sec = $presec*60;
               
                $timeshift = $premin[0].' min '.round($sec,0).' sec ';

        } elseif($time>=3600 && $time<=86399) {
                // Hours + Minutes
                $phour = ($edate - $sdate) / 3600;
                $prehour = explode('.',$phour);
               
                $premin = $phour-$prehour[0];
                $min = explode('.',$premin*60);
               
                $presec = '0.'.$min[1];
                $sec = $presec*60;

                $timeshift = $prehour[0].' hrs '.$min[0].' min '.round($sec,0).' sec ';

        } elseif($time>=86400) {
                // Days + Hours + Minutes
                $pday = ($edate - $sdate) / 86400;
                $preday = explode('.',$pday);

                $phour = $pday-$preday[0];
                $prehour = explode('.',$phour*24);

                $premin = ($phour*24)-$prehour[0];
                $min = explode('.',$premin*60);
               
                $presec = '0.'.$min[1];
                $sec = $presec*60;
               
                $timeshift = $preday[0].' days '.$prehour[0].' hrs '.$min[0].' min '.round($sec,0).' sec ';
        }

        return $timeshift;

}

function search_group_schedule($groupid,$datet){
	global $arrschedule; global $bolschgroup;
	
	$bolschgroup=0;	
	if ($arrschedule<>''){
		$fnd=array_search($groupid,$arrschedule);
		if ($fnd){
			$bolschgroup=1;			
		}
	}
}
	
function calc_overtime($otid,$realot,$day,$kode_hari){
	global $arrot;		global $arrotr;
	
	$arrot=array();
	
	//dipisahkan antara jam dan menitnya
	list($jam,$menit) = explode(":",round($realot));
	$menit=(int)(empty($menit))?"00":$menit;
	$jam=(int)((empty($jam))?"00":$jam)*60;	
	$totalot=$jam+$menit;
	
	$day=strtolower($day);
	if ($kode_hari=='0'){			
		$strsql="select `payotid` from `hr_pay`.`tbpayovertma` where payotid='$otid' and (otday='$day') limit 1";
		$strsql_sql="select TOP 1 [payotid] from [hr_pay].[dbo].[tbpayovertma] where [payotid]='$otid' and ([otday]='$day')";
			
		$ex=sql_query($strsql, $strsql_sql);
		$adadata=sql_fetch_array($ex);
		sql_free_result($adadata);
		if(sql_error($adadata)) echo sql_error($adadata)."<br />";
		if ($adadata){
			$strsql="select * from `hr_pay`.`tbpayovertma` where payotid='$otid' and (otday='$day') limit 1";
			$strsql_sql="select TOP 1 * from [hr_pay].[dbo].[tbpayovertma] where [payotid]='$otid' and ([otday]='$day')";
		}else{
			$strsql="select * from `hr_pay`.`tbpayovertma` where payotid='$otid' and otday='everyday' limit 1";			
			$strsql_sql="select TOP 1 * from [hr_pay].[dbo].[tbpayovertma] where [payotid]='$otid' and [otday]='everyday'";			
		}
	}else {
		$strsql="select * from `hr_pay`.`tbpayovertma` where payotid='$otid' and otday='holiday' limit 1";	
		$strsql_sql="select TOP 1 * from [hr_pay].[dbo].[tbpayovertma] where [payotid]='$otid' and [otday]='holiday'";	
	}
	
	$ex=sql_query($strsql, $strsql_sql);
	while ($data=sql_fetch_array($ex)){		
		for ($i=1;$i<=5;$i++){					
			if (($data['h'.$i])>0) {
				for ($t=1;$t<=$data['h'.$i];$t++){
					if(($totalot/60)>=1){						
						$arrot[$i]=$arrot[$i]+60;						
						$totalot=$totalot-60;							
					}else{						
						$arrot[$i]=$arrot[$i]+$totalot;
						$totalot=0;																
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
				$arrot[$i]=round(($arrot[$i]/60)*($data['x'.$i]),1);			
			}
		}			
	}//end while	
	sql_free_result($ex);	
	if(sql_error($ex)) echo sql_error($ex)."<br />";
}//end function

//Function SumMonthly

function SumMonthly(){
	global $data;global $dataemp;global $tblhist;global $fieldhist;global $datagroup;global $datashift;
	global $dataot;global $datareadot; global $datatitle;global $dataempstsid; global $dataempresign;
	global $fromdate; global $from_date2;global $groupid;global $datepicker;global $mk;global $dttglrecord;
	global $arrrawdata;global $arrrawdataemptgl;global $arrrawdataemp;global $rawdataemp;global $empid;
	global $shiftgroup;global $groupid;global $otid;global $titleid;global $empstsid;global $emp_resign;
	global $emp_read_ot; global $strreport; global $intcnt; global $from_years; global $from_month; global $from_date;
	global $to_years; global $to_month; global $to_date; global $arrgroupsch; global $shiftid;
		
	cek_history('`hr_hist`.`tbempinfa`','empid', $data['empid'], $from_years."-".$from_month."-".$from_date, 
				$to_years."-".$to_month."-".$to_date);//cek ke tabel history dulu ya		
	
	$dataemp[$intcnt] = ($tblhist==1?$fieldhist['empid']:$data['empid']);	
	$datagroup[$intcnt] = ($tblhist==1?$fieldhist['groupid']:$data['groupid']);	//schedule
	$datashift[$intcnt] = ($tblhist==1?$fieldhist['shiftid']:$data['shiftid']);	//shift	
	$dataot[$intcnt]=($tblhist==1?$fieldhist['otid']:$data['otid']);//overtime ID
	$datareadot[$intcnt]=($tblhist==1?$fieldhist['otid']:$data['ovrautoid']);//baca status overtime(no,spl,auto)
	$datatitle[$intcnt]=($tblhist==1?$fieldhist['titleid']:$data['titleid']);//baca titleid
	$dataempstsid[$intcnt]=($tblhist==1?$fieldhist['empstsid']:$data['empstsid']);//employee status (kontrak,permanen,daily)
	$dataempresign[$intcnt]=($tblhist==1?$fieldhist['resigndate']:$data['resigndate']);//resign status (kontrak,permanen,daily)
	$dataempresign[$intcnt]=(is_null($dataempresign[$intcnt]) || $dataempresign[$intcnt]=="0000-00-00")? "9999-99-99": $dataempresign[$intcnt]; 
	
	$from_date2= $fromdate;	
	
	$datestart=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, 1, $from_years));
	$dateuntil=date("Y-m-d", mktime(0, 0, 0, $from_month + 1, 1, $from_years));
	
	$datestart2=date("Y-m-d", mktime(0, 0, 0, $to_month - 1, 1, $to_years));
	$dateuntil2=date("Y-m-d", mktime(0, 0, 0, $to_month + 1, 1, $to_years));
	
	$arrgroupsch=array();
	$query="SELECT `groupid`, `datefr`, `datetl` FROM `hr_tas`.`tbatimescha` WHERE `empid` = '{$dataemp[$intcnt]}' AND 
			(`datefr` >= '{$datestart}' AND `datefr` <= '{$dateuntil}') ORDER BY `noletter` ASC";	
	$query2="SELECT [groupid], [datefr], [datetl] FROM [hr_tas].[dbo].[tbatimescha] WHERE [empid] = '{$dataemp[$intcnt]}' AND 
			((CONVERT(CHAR(7), [datefr]) >= '{$datestart}' AND CONVERT(CHAR(7), [datefr]) <= '{$dateuntil}') OR (CONVERT(CHAR(7), [datetl]) >= '{$datestart2}' AND CONVERT(CHAR(7), [datetl]) <= '{$dateuntil2}')) ORDER 
			BY [noletter] ASC";	
	$exe=sql_query($query, $query2);
	while($row=sql_fetch_array($exe)):
		$groupid=$row["groupid"];
		$datefr=strtotime($row["datefr"]);
		$datetl=strtotime($row["datetl"]) + 86400;
		$duration=$datetl - $datefr;
		for($i = $datefr; $i <= $datetl; $i++):
			$arrgroupsch[date("Y-m-d", $i)]=$groupid;
			$i+=86400;
		endfor;
	endwhile;	
	
	//cari shiftchange berdasarkan data yang diambil dari user tsb
	$intshiftchange=0;
	
	$sqlR="select `empid`, `datet`, `newshift`, `descr` from `hr_tas`.`tbashfchga` where empid=
			'$dataemp[$intcnt]' and (datet between '$from_years-$from_month-$from_date' and 
			'$to_years-$to_month-$to_date') LIMIT 1 ";		
	$sqlR2="select TOP 1 [empid], [datet], [newshift], [descr] from [hr_tas].[dbo].[tbashfchga] where 
			[empid]='$dataemp[$intcnt]' and ([datet] between '$from_years-$from_month-$from_date' 
			and '$to_years-$to_month-$to_date')";	
			
	$RqueryR=sql_query($sqlR, $sqlR2);
	sql_free_result($RqueryR);
	if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
	
	$intshiftchange++;
	$arrshiftchange[$intshiftchange]=array("empid"=>$r['empid'],"datet"=>$r['datet'],"newshift"=>$r['newshift'],"descr"=>$r['descr']);
			
	//load raw data	
	//cek dulu schedule yang hari kemarin ada yang pulang lewat hari			
	$mk=date('Y-m-d',mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,-2,2)-1,substr($datepicker,0,4)));
	
	//schedule ($mk);			//cek schedulenya dulu (antisipasi kalau data yang pulang pagi)			
	if ($shiftid<>''){
		$dttglrecord=$mk;		
		shift($dttglrecord);
	}		

	$titleid=strtolower($datatitle[$intcnt]);//di set jabatannya
						
	$intdatarow=0;
	$intrawdata=0;
	
	$sqlR="select `empid`, `datet`, `time`, `fk`, `nodeid` from `hr_tas`.`tbarawdata` where 
			empid='$dataemp[$intcnt]' and datet between date_sub('$from_years-$from_month-$from_date', 
			INTERVAL 1 DAY) and date_add('$to_years-$to_month-$to_date', INTERVAL 1 DAY) AND (
			`tbarawdata`.`nodeid`<>'0000000' or (`hr_tas`.`tbarawdata`.`nodeid`='0000000' and 
			`tbarawdata`.`approved`='c')) order by datet asc,time asc";		
	$sqlR2="select [empid], [datet], [time], [fk], [nodeid] from [hr_tas].[dbo].[tbarawdata] where 
			[empid]='$dataemp[$intcnt]' and [datet] between dateadd(dd, -1, '$from_years-$from_month-$from_date') 
			and dateadd(dd, 1, '$to_years-$to_month-$to_date') AND ([tbarawdata].[nodeid]<>'0000000' or 
			([tbarawdata].[nodeid]='0000000' and [tbarawdata].[approved]='c')) order by [datet], [time] asc";
	//echo $sqlR;
	$RqueryR=sql_query($sqlR, $sqlR2);
	while($r=sql_fetch_array($RqueryR)){ 
		$intdatarow++;
		if (strtolower($datatitle[$intcnt])=="dlv-drv,delivery driver" or strtolower($datatitle[$intcnt])=="dlv-hlp,delivery helper"){
			if ($r['fk']<>"-1"){
				$intrawdata++;	//qiliq2
				$arrrawdata[$intrawdata]=array("empid"=>$r['empid'],"datet"=>$r['datet'],"time"=>$r["time"],"fk"
				=>$r['fk'],"nodeid"=>$r['nodeid'],"flag"=>'0');
				
				$arrrawdataemptgl[$intrawdata]=$r['empid']."^_^".$r['datet'];		
				$arrrawdataemp[$intrawdata]=$r['empid']."^_^".$r['datet']."^_^".$r['fk'];			
				$rawdataemp[$intrawdata]=$r['empid']."^_^".$r['datet']."^_^".$r['time']."^_^".$r['fk']
				."^_^".$r['nodeid']."^_^".$r['flag'];
				
			}
		}else{				
			if (($data['fk']=='30') && ($intrawdata=='0')){//antisipasi jika data yang pertama adalah out maka gak diambil
			}else{					
				$intrawdata++;	
				$arrrawdata[$intrawdata]=array("empid"=>$r['empid'], "datet"=>$r['datet'], "time"=>$r["time"], 
											   "fk"=>$r['fk'], "nodeid"=>$r['nodeid'], "flag"=>'0');
				$arrrawdataemptgl[$intrawdata]=$r['empid']."^_^".$r['datet'];
					
				$arrrawdataemp[$intrawdata]=$r['empid']."^_^".$r['datet']."^_^".($r['fk']=="-1"?"0":$r['fk']);			
				$rawdataemp[$intrawdata]=$r['empid']."^_^".$r['datet']."^_^".$r['time']."^_^".($r['fk']=="-1"?"0":$r['fk'])."^_^".$r['nodeid']."^_^".$r['flag'];		
			}					
		}
	}
	sql_free_result($RqueryR);
	if(sql_error($RqueryR)) echo sql_error($RqueryR)."<br />";
				
	//================================END Raw Data==========================================================			
	//baru lakukan pemprosesan									
	$empid=$dataemp[$intcnt]; //nomor empid
	$shiftgroup=$datashift[$intcnt];		//nama grup shift	
	$groupid=$datagroup[$intcnt];	//nama grup id schedule
	$otid=$dataot[$intcnt]; //nama group overtime
	$titleid=$datatitle[$intcnt];
	$empstsid=$dataempstsid[$intcnt];//employee status
	$emp_resign=$dataempresign[$intcnt];//tanggal resign
	$emp_read_ot=$datareadot[$intcnt];//baca status overtimenya
}

function createTempTable($year){	
	// History monthlytsa
	$query="CREATE TABLE `hr_hist`.`monthlytsa_".$year."`(
	`empid` varchar(20) NOT NULL, `autom` varchar(1) DEFAULT NULL, `datem` date DEFAULT NULL,
  	`shiftid` varchar(15) DEFAULT NULL, `leaveid` varchar(50) NOT NULL, `timein` varchar(5) DEFAULT NULL,
  	`timeout` varchar(5) DEFAULT NULL, `projectid` varchar(25) DEFAULT NULL, `normalhour` varchar(10) DEFAULT NULL,
  	`overtime` varchar(10) DEFAULT NULL, `remark` varchar(255) DEFAULT NULL, `work_day` int(2) DEFAULT NULL,
  	`late` varchar(10) DEFAULT NULL, `latebreak` varchar(10) DEFAULT NULL,
  	`datem_out` date DEFAULT NULL, `driving` varchar(10) DEFAULT NULL, `flags` int(2) DEFAULT NULL)";	
	
	$query2="IF NOT EXISTS (SELECT TABLE_NAME FROM [hr_hist].INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'dbo' AND TABLE_NAME = 'monthlytsa_".$year."')
	BEGIN
	CREATE TABLE [hr_hist].[dbo].[monthlytsa_".$year."](
	[empid] [varchar](20) NOT NULL, [autom] [varchar](1) NULL, [datem] [date] NULL,
	[shiftid] [varchar](15) NULL, [leaveid] [varchar](50) NULL, [timein] [varchar](5) NULL,
	[timeout] [varchar](5) NULL, [projectid] [varchar](25) NULL, [normalhour] [varchar](10) NULL,
	[overtime] [varchar](10) NULL, [remark] [varchar](255) NULL, [work_day] [int] NULL,
	[late] [varchar](10) NULL, [latebreak] [varchar](10) NULL,
	[datem_out] [date] NULL, [driving] [varchar](10) NULL, [flags] [int] NULL);
	END";

	$return=sql_query($query, $query2);
	sql_free_result($return);
	if(sql_error($return)) echo sql_error($return)."<br />";
	//=====================================================================================
	
	// History dailytsa
	$query="CREATE TABLE `hr_hist`.`dailytsa_".$year."`(
  	`empid` varchar(20) DEFAULT NULL, `datem` date DEFAULT NULL, `shiftid` varchar(20) DEFAULT NULL,
  	`leaveid` varchar(50) NOT NULL, `timein` varchar(5) DEFAULT NULL, `timeout` varchar(5) DEFAULT NULL,
  	`breakout` varchar(20) DEFAULT NULL, `breakin` varchar(20) DEFAULT NULL, `late` varchar(12) DEFAULT NULL,
  	`totalworking` varchar(15) DEFAULT NULL, `projectid` varchar(15) DEFAULT NULL, `normalhour` varchar(10) DEFAULT NULL,
  	`hour_ot1` varchar(15) DEFAULT NULL, `hour_ot2` varchar(15) DEFAULT NULL, `hour_ot3` varchar(15) DEFAULT NULL,
  	`hour_ot4` varchar(15) DEFAULT NULL, `overtime` varchar(10) DEFAULT NULL, `day` varchar(15) DEFAULT NULL,
  	`spl_ot` varchar(15) DEFAULT NULL, `descr` varchar(50) DEFAULT NULL, `temp1` varchar(15) DEFAULT NULL,
  	`temp2` varchar(15) DEFAULT NULL, `temp3` varchar(15) DEFAULT NULL, `temp4` varchar(15) DEFAULT NULL,
  	`temp5` varchar(15) DEFAULT NULL, `remark` varchar(15) DEFAULT NULL, `splin` varchar(10) DEFAULT NULL,
  	`splout` varchar(10) DEFAULT NULL, `datem_out` date DEFAULT NULL, `earlyout` varchar(5) DEFAULT NULL,
  	`nodein` varchar(100) DEFAULT NULL, `nodeout` varchar(100) DEFAULT NULL, `OV1` varchar(50) DEFAULT NULL,
  	`OV2` varchar(50) DEFAULT NULL, `OV3` varchar(50) DEFAULT NULL, `OV4` varchar(50) DEFAULT NULL, 
  	`flags` int(2) DEFAULT NULL)";	
	
	$query2="IF NOT EXISTS (SELECT TABLE_NAME FROM [hr_hist].INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'dbo' AND TABLE_NAME = 'dailytsa_".$year."')
	BEGIN
	CREATE TABLE [hr_hist].[dbo].[dailytsa_".$year."](
	[empid] [varchar](20) NULL,[datem] [date] NULL,
	[shiftid] [varchar](20) NULL,[leaveid] [varchar](50) NULL,[timein] [varchar](5) NULL,
	[timeout] [varchar](5) NULL,[breakout] [varchar](20) NULL,[breakin] [varchar](20) NULL,
	[late] [varchar](12) NULL,[totalworking] [varchar](15) NULL,[projectid] [varchar](15) NULL,
	[normalhour] [varchar](10) NULL,[hour_ot1] [varchar](15) NULL,[hour_ot2] [varchar](15) NULL,
	[hour_ot3] [varchar](15) NULL,[hour_ot4] [varchar](15) NULL,[overtime] [varchar](10) NULL,
	[day] [varchar](15) NULL,[spl_ot] [varchar](15) NULL,[descr] [varchar](50) NULL,
	[temp1] [varchar](15) NULL,[temp2] [varchar](15) NULL,[temp3] [varchar](15) NULL,
	[temp4] [varchar](15) NULL,[temp5] [varchar](15) NULL,[remark] [varchar](15) NULL,
	[splin] [varchar](10) NULL,[splout] [varchar](10) NULL,[datem_out] [date] NULL,
	[earlyout] [varchar](10) NULL,[nodein] [varchar](100) NULL,[nodeout] [varchar](100) NULL,
	[OV1] [varchar](50) NULL,[OV2] [varchar](50) NULL,[OV3] [varchar](50) NULL,
	[OV4] [varchar](50) NULL, [flags] [int] NULL);
	END";

	$return=sql_query($query, $query2);
	sql_free_result($return);
	if(sql_error($return)) echo sql_error($return)."<br />";
	//=====================================================================================
}
?>