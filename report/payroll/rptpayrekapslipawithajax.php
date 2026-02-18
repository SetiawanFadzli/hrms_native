<?php
	
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	
	getSystem();
	
	if($_GET['ajax']<>1){
		$_SESSION["loop"]=0;
	} else {
	
		if($_GET['ref']==1){
		$_SESSION["loop"]++;
	
			echo $_SESSION["loop"];
			exit;
		}
	}
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys//buat dapetin company
	$myurls=explode("/", $_SERVER["PHP_SELF"]);//============================
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$category=$_POST['category'];
		$empstsid=$_POST['empstsid'];
		$periode=$_POST["periode"];	
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$datepicker=getMyCookies("datefrpay");
		$datepicker2=getMyCookies("datetlpay");
		$from_month=substr($datepicker2, 5, 2);
		$from_years=substr($datepicker2, 0, 4);
		
		clearCookies();
	}
	
	if(strtolower($keico_username)=="everyone"){
		$empid=getMyCookies("keico_empid");
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$keico_username="admin";
	$a=12;
	
	if ($_POST["view"] || $_GET['ajax']==1){
			if( $_GET['ajax']==1){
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
				} 
				
				// end while r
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
		
		
	
	
	
	
			

	
	
				
				
			}else{
				$empid=str_replace("*","",$_POST["empid"]);
				$deptid=str_replace("*","",$_POST["deptid"]);
				$titleid=str_replace("*","",$_POST["titleid"]);
				$from_month=$_POST['from_month'];			
				$from_years=$_POST['from_years'];
				
				$y=substr($datepicker, 0, 4);
				$m=substr($datepicker, 5, 2);
				$d=substr($datepicker, 8, 2);
				$datepicker2=date("Y-m-d",mktime(0,0,0,$m+1,$d-1,$y));
			}
			
			
			
			
			if($deptid== ""){
				$s="select CONCAT(`deptid`,',',`deptname`) as `id` from `tbtdepta` where CONCAT(`deptid`, ',', 
						`deptname`) like `branchfrid`='$companyid'";
				$q=sql_query($s);
				$num=sql_num_rows($q);
				while($d=sql_fetch_array($q)){
					$deptid=$d['id'];
					$exe_script.="process_rekap('{$empid}','{$deptid}','{$titleid}','{$from_month}','{$from_years}','{$companyid}','{$cut1}','{$cut2}','{$keico_username}');\n";
					$count++;
				}			
			} else {
				$exe_script.="process_rekap('{$empid}','{$deptid}','{$titleid}','{$from_month}','{$from_years}','{$companyid}','{$cut1}','{$cut2}','{$keico_username}');\n";
				$count=1;
			}
			
			echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
				<html>
					<head>
						<meta http-equiv=\"Content-type\" content=\"text/html;charset=UTF-8\">
						$grabber
						<script type='text/javascript'>
							var count= '$count';
							var loop=0;
							
							function process_rekap(empid,deptid,titleid,from_month,from_years,companyid,cut1,cut2,keico_username){
								$.ajax({
									url:'payroll_report.php?menu=rptpayrekapslipa.php&empid='+empid+'&deptid='+deptid+'&titleid='+titleid+'&from_month='+from_month+'&from_years='+from_years+'&companyid='+companyid+'&cut1='+cut1+'&cut2='+cut2+'&keico_username='+keico_username+'&ajax=1',
									type:'GET'
								});
							}
							
							{$exe_script}
							
							function getSession(){
								if(loop == count){
									window.location.href='{$uri}?menu=rptpayrekapsliparpt.php';
								} else {
									$.ajax({
										url:'payroll_report.php?menu=rptpayrekapslipa.php&ajax=1&ref=1',
										method:'GET',
										success:function(data){
											
											loop=data;
										}
									});
									
									setTimeout('getSession()',1000);
								}	
							}
							
							getSession();
						</script>
					</head>
				</html>
			";
			
			
			
		
		
		}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$datepicker="";$datepicker2="";
		
		clearCookies();
	}
	
	if(empty($empid)){
		$empid="*";
		$name="*";
	} 
	
  	if(empty($from_month)){// Pendefinisian tgl	
		$from_month=date("m");
	}
  	
	if(empty($from_years)){
		$from_years=date("Y");
	}
	
	function clearCookies(){// Akhir Pendefinisian tgl
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");	
		clearMyCookies("datefrpay");		
		clearMyCookies("datetlpay");
		clearMyCookies("periodepay");
		clearMyCookies("categorypay");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){
		$companyid=$companyids;
	}
	
	
	function getComponent(){		
		global $r;global $component;global $pnket;global $arrAmount;global $emp;
	
		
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

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Salary Recapitulation</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayrekapslipa.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
       <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input id="empid" name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input id="empid" name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
	  <tr>
      	<td height="27" scope="row"><strong>Company</strong></td>
        <td><select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
		?>
        </select></td>      
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Title</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid'  and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$titles=$data['titleid'].','.$data['titlename'];
				$iso=array_search($titleName,$ArrTitle);
				if($iso){
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				}
			} 
		?>
            </select>
          </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Group Report</strong></td>
        <td><select name="grpreport" id="grpreport" style="min-width: 135px;">
          <?php
		if(strtolower($keico_username)=="admin"){
          	echo "<option value=\"\">*</option>";
			$str="SELECT * FROM `tbsecusernamea` order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				$grpreportdata=$dtw['username'];			
				echo "<option value=\"$grpreportdata\" $ya> $grpreportdata</option>";
			}
		}else{
			$str="SELECT * FROM `tbsecusernamea` where username='$keico_username' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				if($keico_username == $dtw["username"]) $ya="selected"; else $ya="";
				echo "<option value=\"$dtw[username]\" $ya> $dtw[username]</option>";
			}
		}
		
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
        </select class="textbox">
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return showWait();" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div><br /><br /><br /><br /><br />
</body>
</html>