<?php
	ini_set('memory_limit', '-1'); // Set kisaran besaran isi variable
	ini_set('max_execution_time', 36000); // Set waktu maksimal eksekusi
	
	ob_start();
	
	include "function_file/function_getsys.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");
	require("function_file/function_processa.php");
	require("function_file/function_Pembulatan.php");
	require("function_file/function_set_array.php");
	
	$empid=str_replace("*","",$_GET["empid"]);
	$deptid=str_replace("*","",$_GET["deptid"]);
	$titleid=str_replace("*","",$_GET["titleid"]);
	$from_month=$_GET['from_month'];		
	$from_years=$_GET['from_years'];
	$companyid=$_GET['companyid'];
	$cut1=$_GET['cut1'];
	$cut2=$_GET['cut2'];
	$keico_username=$_GET['keico_username'];
		
		
		$y=substr($datepicker, 0, 4);
		$m=substr($datepicker, 5, 2);
		$d=substr($datepicker, 8, 2);
		$datepicker2=date("Y-m-d",mktime(0,0,0,$m+1,$d-1,$y));
		
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){
			$SQL_PARAMETER_WHERE.="`empid`='$empid'";
		}
		
		if(!empty($deptid)){
			if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
			$SQL_PARAMETER_WHERE.="`deptid`='$deptid'";
		}
		
		if(!empty($titleid)){
			if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
			$SQL_PARAMETER_WHERE.="`titleid`='$titleid'";
		}
		
		if(!empty($SQL_PARAMETER_WHERE)) {
			$SQL_PARAMETER_WHERE=" where ".$SQL_PARAMETER_WHERE." and `tbempinfa`.`companyid` like '%$companyid%'";
		}else{
			$SQL_PARAMETER_WHERE=" where `tbempinfa`.`companyid` like '%$companyid%'";
		}
		
		$n=0;		
		
		$query="SELECT * FROM `tbempinfa`".$SQL_PARAMETER_WHERE." ORDER BY `empid` ASC";
		
		$exec=sql_query($query);
		while($row=sql_fetch_array($exec)){
			$emp=$row["empid"];
			if(strtolower($row["empcatid"]) == "1,monthly"){
				$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
				
				$processpay="";
				$n++;		
				$ep[$n]=$emp;
				
				$query="select * from `tbpayprocessa` where `datefr`='$dt1' and ";
				$query.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";
				
				$sql=sql_query($query);		
				while($r=sql_fetch_array($sql)){	
					if($r["processpay"] != $processpay){							
						getComponent();
						getRow();
						
						$processpay=$r["processpay"];
					}
				} // end while r
			}else if(strtolower($row["empcatid"]) == "2,daily"){
				$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
				
				$processpay="";
				$n++;		
			
				$sql="select * from `tbpayprocessa` where `datefr`='$dt1' and ";
				$sql.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";								
				$sql=sql_query($sql);		
				while($r=sql_fetch_array($sql)){		
					if($r["processpay"] != $processpay){
							
						getComponent();
						getRow();
						
						$processpay=$r["processpay"];
					}
				} // end while r
				
				$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
				
				$processpay="";
			
				$sql="select * from `tbpayprocessa` where `datefr`='$dt1' and ";
				$sql.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";								
				$sql=sql_query($sql);		
				while($r=sql_fetch_array($sql)){		
					if($r["processpay"] != $processpay){							
						getComponent();
						getRow();
						
						$processpay=$r["processpay"];
					}
				} // end while r
			}
		}		
		
		if(empty($dt1)) $dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		if(empty($dt2)) $dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);	
		setMyCookies("datefrpay", $dt1);		
		setMyCookies("datetlpay", $dt2);
		setMyCookies("periodepay", date("d F Y", strtotime($dt1))." - ".date("d F Y", strtotime($dt2)));
			//echo "tes ".$arrBankAmount1[$emp];		
		createTable();
		insertRow();
		
		
	function getComponent(){		
		global $r;global $component;global $pnket;global $arrAmount;global $emp;
		//echo $r." -- ".$component." -- ".$pnket." -- ".$arrAmount." -- ".$emp;
		for ($i=1; $i <= 35; $i++){
			if(!empty($r['desc'.$i])){
				$thisFields=str_replace("[", "-kr", $r['desc'.$i]);
				$thisFields=str_replace("]", "kr-", $thisFields);
				$thisFields=str_replace("%", "-pr", $thisFields);
				$thisFields=str_replace(",", "-km", $thisFields);
				$thisFields=str_replace(" ", "_", $thisFields);
				$arrAmount[$emp][$thisFields]+=floatval(decrypt($r['amount'.$i]));
				//echo $arrAmount[$emp][$thisFields]."<br>";
				$found=@strstr($component, $r['desc'.$i]);
				if(empty($found)){
					$component.=$r['desc'.$i]."^_^";
					$pnket.=substr($r['pnarr'], $i, 1);
				}
			}
		}
	}
	
	function getRow(){
		global $r;global $n;global $component;global $descs;global $datepicker;global $datepicker2;
		global $arrEmp;global $arrName;global $arrDept;global $arrTitle;global $arrPosition;global $arrMarital;
		global $arrAmount;global $rmbs1;global $rmbs2;global $rmbs3;global $rmbs4;global $ttlrmbs;global $arrDeduc;
		global $arrNetto;global $arrBank1;global $arrBank2;global $arrBank3;global $arrBankAcc1;
		global $arrBankAcc2;global $arrBankAcc3;global $arrBankAN1;global $arrBankAN2;global $arrBankAN3;
		global $arrBankTrans1;global $arrBankTrans2;global $arrBankTrans3;global $arrBankAmount1;
		global $arrBankAmount2;global $arrBankAmount3;global $arrLevel;global $category; global $row; global $emp;
		
		//echo $arrBankAmount1."==".$arrBankAmount2."==".$arrBankAmount3;exit;
		//$arrEmp[$n]=$r['empid'];
		//$emp=$r['empid'];
		
		
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$position=$row['positionid'];
		
		if(!empty($component)){
			$components=@explode("^_^", $component);
			$descr=@explode("^_^", $descs);
			$count=count($components);
		}else{
			$count=0;	
		}
		
		$arrName[$emp]=$name;
		$arrDept[$emp]=$r['deptid'];
		$arrTitle[$emp]=$r['titleid'];
		$arrPosition[$emp]=$position;
		$arrLevel[$emp]=$r['leveltrk'];
		$arrMarital[$emp]=$r['maritalsts'];
		
		$rmbs1[$emp]=0; $rmbs2[$emp]=0; $rmbs3[$emp]=0; $rmbs4[$emp]=0;$ttlrmbs[$emp]=0;
		
		if (strtolower($category) == "2,daily"){			
			$dt1=$datepicker;
			$dt2=$datepicker2;
		}else if (strtolower($category) == "1,monthly"){
			$dt1=$datepicker;
			$dt2=$datepicker2;
		}
		
		$query="select * from `tbpayreimbursea` where `approved`='c' and `processed`<>'c' and `empid`='";
		$query.=$r['empid']."' and `date_treat` between '$dt1' and '$dt2'";
		$exe=sql_query($query);		
		while($row=sql_fetch_array($exe)){
			if(strtolower($r['stmnt'])=="medical"){$rmbs1[$emp]+=floatval($row['ttl_amount']);}
			if(strtolower($r['stmnt'])=="hospital"){$rmbs2[$emp]+=floatval($row['ttl_amount']);}
			if(strtolower($r['stmnt'])=="transport"){$rmbs3[$emp]+=floatval($row['ttl_amount']);}
			if(strtolower($r['stmnt'])=="other"){$rmbs4[$emp]+=floatval($row['ttl_amount']);}				
			$ttlrmbs[$emp]+=floatval($row['ttl_amount']);
		}
		
		$rmbs1[$emp]=encrypt(floatval($rmbs1[$emp]));
		$rmbs2[$emp]=encrypt(floatval($rmbs2[$emp]));
		$rmbs3[$emp]=encrypt(floatval($rmbs3[$emp]));
		$rmbs4[$emp]=encrypt(floatval($rmbs4[$emp]));
		$ttlrmbs[$emp]=encrypt(floatval($ttlrmbs[$emp]));
		
		$arrDeduc[$emp]+=floatval(decrypt($r['deducatx']));
		$arrNetto[$emp]+=floatval(decrypt($r['netto']));
		$arrBank1[$emp]=$r['bankid'];
		$arrBank2[$emp]=$r['bankid2'];
		$arrBank3[$emp]=$r['bankid3'];
//		echo $arrDeduc[$emp]." -- ".$arrNetto[$emp]." -- ".$arrBank1[$emp]." -- ".$arrBank2[$emp]." -- ".$arrBank2[$emp];
		$arrBankAcc1[$emp]=$r['accnumber'];
		$arrBankAcc2[$emp]=$r['accnumber2'];
		$arrBankAcc3[$emp]=$r['accnumber3'];
		$arrBankAN1[$emp]=$r['accname'];
		$arrBankAN2[$emp]=$r['accname2'];
		$arrBankAN3[$emp]=$r['accname2'];
		$arrBankTrans1[$emp]=$r['salrypertrans'];
		$arrBankTrans2[$emp]=$r['salrypertrans2'];
		$arrBankTrans3[$emp]=$r['salrypertrans3'];
		$arrBankAmount1[$emp]+=floatval(decrypt($r['bankamount']));
//		$nilaix='oZ6VoZifmw==';$nilaiy=floatval(decrypt($nilaix));echo "nilai = ".$nilaiy;
		$arrBankAmount2[$emp]+=floatval(decrypt($r['bankamount2']));
		$arrBankAmount3[$emp]+=floatval(decrypt($r['bankamount3']));
	}
	
	function insertRow(){
		global $arrEmp;global $arrName;global $arrDept;global $arrTitle;global $arrPosition;global $arrMarital;
		global $arrAmount;global $rmbs1;global $rmbs2;global $rmbs3;global $rmbs4;global $ttlrmbs;global $arrDeduc;
		global $arrNetto;global $arrBank1;global $arrBank2;global $arrBank3;global $arrBankAcc1;
		global $arrBankAcc2;global $arrBankAcc3;global $arrBankAN1;global $arrBankAN2;global $arrBankAN3;
		global $arrBankTrans1;global $arrBankTrans2;global $arrBankTrans3;global $arrBankAmount1;
		global $arrBankAmount2;global $arrBankAmount3;global $db;global $component;global $n;
		global $keico_username;global $pnket;global $arrLevel; global $emp; global $ep;
		
		
		$query="insert into $db (`username`, `Emp_id`, `Name`, `Department`, `Title`, `Position`, `Shift`, `Marital_Status`, `pnarr`";
		
		if(!empty($component)){
			$components=@explode("^_^", $component);
			$count=count($components);
		}else{
			$count=0;	
		}
		
		$pnarr="11111111".str_replace("1", "", $pnket)."+++++-+1111+1111+1111+";
		
		for($i=1; $i < $count; $i++){
			$thisFields=str_replace("[", "-kr", $components[$i-1]);
			$thisFields=str_replace("]", "kr-", $thisFields);
			$thisFields=str_replace("%", "-pr", $thisFields);
			$thisFields=str_replace(",", "-km", $thisFields);
			$thisFields=str_replace(" ", "_", $thisFields);
			$query.=", `$thisFields`";
		}
		
		//$query.=", `Reimburse_Medical`, `Reimburse_Hospital`, `Reimburse_Transport`, `Reimburse_Other`,  ";
		$query.=",`Total_Reimburse`,`Total_Deduction`, `Net_Salary`, `Bank_1`, `No_Rek`, `Atas_Nama`, `Transfer`, `Amount_Trans`, `Bank_2`, `No_Rek_2`, ";
		$query.="`Atas_Nama_2`, `Transfer_2`, `Amount_Trans2`, `Bank_3`, `No_Rek_3`, `Atas_Nama_3`, `Transfer_3`, `Amount_Trans3`) VALUES ";
		
		for ($i=1; $i <= $n; $i++){
			$emp=$ep[$i];
			
			$query.="('$keico_username', '".$emp."', '".$arrName[$emp]."', '".$arrDept[$emp]."', '".$arrTitle[$emp]."', ";
			$query.="'".$arrPosition[$emp]."', '".$arrLevel[$emp]."', '".strtoupper($arrMarital[$emp])."', '$pnarr'";			
		
			for($j=1; $j < $count; $j++){
				$thisFields=str_replace("[", "-kr", $components[$j - 1]);
				$thisFields=str_replace("]", "kr-", $thisFields);
				$thisFields=str_replace("%", "-pr", $thisFields);
				$thisFields=str_replace(",", "-km", $thisFields);
				$thisFields=str_replace(" ", "_", $thisFields);
				$query.=", '".encrypt($arrAmount[$emp][$thisFields])."'";
			}
			
			//$query.=", '".$rmbs1[$emp]."', '".$rmbs12[$emp]."', '".$rmbs3[$emp]."', '".$rmbs4[$emp]."', 
			$query.=",'".$ttlrmbs[$emp]."', '".encrypt($arrDeduc[$emp])."', '";
			$query.=encrypt($arrNetto[$emp])."', '".$arrBank1[$emp]."', '".$arrBankAcc1[$emp]."', '".$arrBankAN1[$emp]."', '".$arrBankTrans1[$emp];
			$query.="%', '".encrypt($arrBankAmount1[$emp])."', '".$arrBank2[$emp]."', '".$arrBankAcc2[$emp]."', '".$arrBankAN2[$emp]."', '".$arrBankTrans2[$emp];
			$query.="%', '".encrypt($arrBankAmount2[$emp])."', '".$arrBank3[$emp]."', '".$arrBankAcc3[$emp]."', '".$arrBankAN3[$emp]."', '".$arrBankTrans3[$emp];
			$query.="%', '".encrypt($arrBankAmount3[$emp])."')";
			if($i!=$n) $query.=",";
		}
		
		
		
		sql_query($query);
	}
	
	function createTable(){
		global $component;global $db;global $keico_username;
		
		$db="`rptrekap_".$keico_username."`";
		
		$query="drop table $db";
		sql_query($query);
		
		$query="create table $db (`username` VARCHAR(255) Not NULL, `Emp_id` VARCHAR(255) Not NULL, `Name` VARCHAR(255) Not NULL, `Department` ";
		$query.="VARCHAR(255) Not NULL, `Title` VARCHAR(255) Not NULL, `Position` VARCHAR(255) Not NULL, `Shift` VARCHAR(255) Not Null, `Marital_Status` "; 
		$query.="VARCHAR(255) Not NULL, `pnarr` VARCHAR(50) Not NULL";
		
		if(!empty($component)){
			$components=@explode("^_^", $component);
			$count=count($components);
		}else{
			$count=0;	
		}
		
		for($i=1; $i < $count; $i++){
			$thisFields=str_replace("[", "-kr", $components[$i-1]);
			$thisFields=str_replace("]", "kr-", $thisFields);
			$thisFields=str_replace("%", "-pr", $thisFields);
			$thisFields=str_replace(",", "-km", $thisFields);
			$thisFields=str_replace(" ", "_", $thisFields);
			$query.=", `$thisFields` VARCHAR(255) Not NULL";
		}
		
		//$query.=", `Reimburse_Medical` CHAR(255) Not NULL, `Reimburse_Hospital` CHAR(255) Not NULL, ";
		//$query.="`Reimburse_Transport` CHAR(255) Not NULL, `Reimburse_Other` CHAR(255) Not NULL, ";
		$query.=",`Total_Reimburse` VARCHAR(255) Not NULL, `Total_Deduction` VARCHAR(255) Not NULL, ";
		$query.="`Net_Salary` VARCHAR(255) Not NULL, `Bank_1` VARCHAR(255) Not NULL, `No_Rek` VARCHAR(255) Not NULL, ";
		$query.="`Atas_Nama` VARCHAR(255) Not NULL, `Transfer` VARCHAR(255) Not NULL, `Amount_Trans` VARCHAR(255) Not NULL, ";
		$query.="`Bank_2` VARCHAR(255) Not NULL, `No_Rek_2` VARCHAR(255) Not NULL, `Atas_Nama_2` VARCHAR(255) Not NULL, ";
		$query.="`Transfer_2` VARCHAR(255) Not NULL, `Amount_Trans2` VARCHAR(255) Not NULL, `Bank_3` VARCHAR(255) Not NULL, ";
		$query.="`No_Rek_3` VARCHAR(255) Not NULL, `Atas_Nama_3` VARCHAR(255) Not NULL, `Transfer_3` VARCHAR(255) Not NULL, ";
		$query.="`Amount_Trans3` VARCHAR(255) Not NULL)";

		sql_query($query);
	}
		
?>