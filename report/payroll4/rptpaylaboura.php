<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	$empid=str_replace("*","",$_POST["empid"]);

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$page=1;
	}else{	
		$deptid=getMyCookies("deptidpay");
		$empstsid=getMyCookies("empstsidpay");
		$empcatid=getMyCookies("empcatidpay");
		$datepicker=getMyCookies("datefrpay");
		$datepicker2=getMyCookies("datetlpay");
		
		$from_month=substr($datepicker2, 5, 2);
		$from_years=substr($datepicker2, 0, 4);
		
		clearCookies();
	}

	if ($_POST["view"]){	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$empstsid=str_replace("*","",$_POST["empstsid"]);
		$empcatid=str_replace("*","",$_POST["empcatid"]);
		$from_month=$_POST['from_month'];			
		$from_years=$_POST['from_years'];
		
		$y=substr($datepicker, 0, 4);
		$m=substr($datepicker, 5, 2);
		$d=substr($datepicker, 8, 2);
		$datepicker2=date("Y-m-d",mktime(0,0,0,$m+1,$d-1,$y));
		
		$SQL_PARAMETER_WHERE="";
		
				
		if(!empty($deptid)){
			if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
			$SQL_PARAMETER_WHERE.="`deptid`='$deptid'";
		}
		
		if(!empty($empstsid)){
			if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
			$SQL_PARAMETER_WHERE.="`empstsid`='$empstsid'";
		}
			if(!empty($empcatid)){
			if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
			$SQL_PARAMETER_WHERE.="`empcatid`='$empcatid'";
		}
		
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE=" where ".$SQL_PARAMETER_WHERE;
		
		$n=0;		
		
		$query="SELECT * FROM `hr_emp`.`tbempinfa`".$SQL_PARAMETER_WHERE." ORDER BY `empid` ASC";
		
		$exec=@mysql_query($query);
		while($row=@mysql_fetch_array($exec)){
			$emp=$row["empid"];
			
			if(strtolower($row["empcatid"]) == "1,monthly"){
				$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
				
				$processpay="";
				$n++;		
			
				$query="select * from `hr_pay`.`tbpayprocessa` where `datefr`='$dt1' and ";
				$query.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";
				
				$mysql=@mysql_query($query);		
				while($r=@mysql_fetch_array($mysql)){	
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
			
				$sql="select * from `hr_pay`.`tbpayprocessa` where `datefr`='$dt1' and ";
				$sql.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";								
				$mysql=@mysql_query($sql);		
				while($r=@mysql_fetch_array($mysql)){		
					if($r["processpay"] != $processpay){
							
						getComponent();
						getRow();
						
						$processpay=$r["processpay"];
					}
				} // end while r
				
				$dt1=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
				$dt2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
				
				$processpay="";
			
				$sql="select * from `hr_pay`.`tbpayprocessa` where `datefr`='$dt1' and ";
				$sql.="`datetl`='$dt2' and `empid`='$emp' ORDER BY `processpay` ASC, `leveltrk` ASC";								
				$mysql=@mysql_query($sql);		
				while($r=@mysql_fetch_array($mysql)){		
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
		setMyCookies("empstsidpay", $empstsid);
		setMyCookies("empcatidpay", $empcatid);
		setMyCookies("datefrpay", $dt1);		
		setMyCookies("datetlpay", $dt2);
		setMyCookies("periodepay", date("d F Y", strtotime($dt1))." - ".date("d F Y", strtotime($dt2)));
					
		createTable();
		insertRow();
		
		header("location:".$uri."?menu=rptpaylabourarpt.php");
		
		//exit;
	}else if($_POST["clear"]){
		$deptid="";$titleid="";$datepicker="";$datepicker2="";
		
		clearCookies();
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
		global $arrBankAmount2;global $arrBankAmount3;global $arrLevel;global $category;
		global $arrNPWP;global $arrStatusEmp; global $arrCode_labour; global $arrType_Payment;
		
		$arrEmp[$n]=$r['empid'];
		$emp=$r['empid'];
		
		$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `empid` = '".$arrEmp[$n]."'");
		$row=@mysql_fetch_array($mysql);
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
		$arrNPWP[$emp]=$row['taxid'];
		$arrCode_labour[$emp]=$row['code'];
		$arrType_Payment[$emp]=$row['typepayment'];
		if ((strtolower($row['empstsid'])=='2,permanent') && (strtolower($row['empcatid'])=='1,monthly')){
			$arrStatusEmp[$emp]="Pegawai Tetap";
		}elseif((strtolower($row['empstsid'])=='1,contract') && (strtolower($row['empcatid'])=='1,monthly')){
			$arrStatusEmp[$emp]="Karyawan Kontrak";
		}elseif(strtolower($row['empstsid'])=='1,contract' && strtolower($row['empcatid'])=='2,daily'
			&& strtolower(substr($row['titleid'],0,7))=='dlv-hlp'){
			$arrStatusEmp[$emp]="PHL HELPER LOGISTIK";			
		}elseif(strtolower($row['empstsid'])=='1,contract' && strtolower($row['empcatid'])=='2,daily' 
			&& strtolower(substr($row['titleid'],0,7))=='dlv-drv'){
			$arrStatusEmp[$emp]="PHL DRIVER LOGISTIK";			
		}else{
			$arrStatusEmp[$emp]="PHL";			
		}
		
		
		$rmbs1[$emp]=0; $rmbs2[$emp]=0; $rmbs3[$emp]=0; $rmbs4[$emp]=0;$ttlrmbs[$emp]=0;
		
		if (strtolower($category) == "2,daily"){			
			$dt1=$datepicker;
			$dt2=$datepicker2;
		}else if (strtolower($category) == "1,monthly"){
			$dt1=$datepicker;
			$dt2=$datepicker2;
		}
		
				
		$arrDeduc[$emp]+=floatval(decrypt($r['deducatx']));
		$arrNetto[$emp]+=floatval(decrypt($r['netto']));
		$arrBank1[$emp]=$r['bankid'];
		$arrBank2[$emp]=$r['bankid2'];
		$arrBank3[$emp]=$r['bankid3'];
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
		global $keico_username;global $pnket;global $arrLevel;global $arrNPWP;global $arrStatusEmp; global $arrCode_labour;
		global $arrType_Payment;
		
		$query="insert into $db (`username`, `Emp_id`, `Name`, `Department`, `Title`, `Position`, `Shift`, `Marital_Status`,`code_labour`,`type_payment`, `pnarr`";
		
		if(!empty($component)){
			$components=@explode("^_^", $component);
			$count=count($components);
		}else{
			$count=0;	
		}
		
		$pnarr="111111111111".str_replace("1", "", $pnket)."+++++-+1111+1111+1111+";
		
		for($i=1; $i < $count; $i++){
			$thisFields=str_replace("[", "-kr", $components[$i-1]);
			$thisFields=str_replace("]", "kr-", $thisFields);
			$thisFields=str_replace("%", "-pr", $thisFields);
			$thisFields=str_replace(",", "-km", $thisFields);
			$thisFields=str_replace(" ", "_", $thisFields);
			$query.=", `$thisFields`";
		}
		
		$query.=", `Reimburse_Medical`, `Reimburse_Hospital`, `Reimburse_Transport`, `Reimburse_Other`, `Total_Reimburse`, ";
		$query.="`Total_Deduction`, `Net_Salary`, `Bank_1`, `No_Rek`, `Atas_Nama`, `Transfer`, `Amount_Trans`, `Bank_2`, `No_Rek_2`, ";
		$query.="`Atas_Nama_2`, `Transfer_2`, `Amount_Trans2`, `Bank_3`, `No_Rek_3`, `Atas_Nama_3`, `Transfer_3`, `Amount_Trans3`,`NPWP`,`Status`) VALUES ";
		
		for ($i=1; $i <= $n; $i++){
			$emp=$arrEmp[$i];
			$query.="('$keico_username', '".$emp."', '".$arrName[$emp]."', '".$arrDept[$emp]."', '".$arrTitle[$emp]."', ";
			$query.="'".$arrPosition[$emp]."', '".$arrLevel[$emp]."', '".strtoupper($arrMarital[$emp])."','".$arrCode_labour[$emp]."','".$arrType_Payment[$emp]."','$pnarr'";			
		
			for($j=1; $j < $count; $j++){
				$thisFields=str_replace("[", "-kr", $components[$j - 1]);
				$thisFields=str_replace("]", "kr-", $thisFields);
				$thisFields=str_replace("%", "-pr", $thisFields);
				$thisFields=str_replace(",", "-km", $thisFields);
				$thisFields=str_replace(" ", "_", $thisFields);
				$query.=", '".encrypt($arrAmount[$emp][$thisFields])."'";
			}
			
			$query.=", '".$rmbs1[$emp]."', '".$rmbs12[$emp]."', '".$rmbs3[$emp]."', '".$rmbs4[$emp]."', '".$ttlrmbs[$emp]."', '".encrypt($arrDeduc[$emp])."', '";
			$query.=encrypt($arrNetto[$emp])."', '".$arrBank1[$emp]."', '".$arrBankAcc1[$emp]."', '".$arrBankAN1[$emp]."', '".$arrBankTrans1[$emp];
			$query.="%', '".encrypt($arrBankAmount1[$emp])."', '".$arrBank2[$emp]."', '".$arrBankAcc2[$emp]."', '".$arrBankAN2[$emp]."', '".$arrBankTrans2[$emp];
			$query.="%', '".encrypt($arrBankAmount2[$emp])."', '".$arrBank3[$emp]."', '".$arrBankAcc3[$emp]."', '".$arrBankAN3[$emp]."', '".$arrBankTrans3[$emp];
			$query.="%', '".encrypt($arrBankAmount3[$emp])."','".$arrNPWP[$emp]."','".$arrStatusEmp[$emp]."')";
			if($i!=$n) $query.=",";
		}
		
		@mysql_query($query);
	}
	
	function createTable(){
		global $component;global $db;global $keico_username;
		
		$db="`hr_rpt`.`rptlabour_".$keico_username."`";
		
		$query="drop table $db";
		@mysql_query($query);
		
		$query="create table $db (`username` CHAR(255) Not NULL, `Emp_id` CHAR(255) Not NULL, `Name` CHAR(255) Not NULL, `Department` ";
		$query.="CHAR(255) Not NULL, `Title` CHAR(255) Not NULL, `Position` CHAR(255) Not NULL, `Shift` CHAR(255) Not Null, `Marital_Status` "; 
		$query.="CHAR(255) Not NULL,`NPWP` CHAR(30) Not NULL,`Status` CHAR(50) Not NULL,`Code_labour` CHAR(60) Not NULL,`type_payment` CHAR(50) Not NULL, `pnarr` CHAR(50) Not NULL";
		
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
			$query.=", `$thisFields` CHAR(255) Not NULL";
		}
		
		$query.=", `Reimburse_Medical` CHAR(255) Not NULL, `Reimburse_Hospital` CHAR(255) Not NULL, ";
		$query.="`Reimburse_Transport` CHAR(255) Not NULL, `Reimburse_Other` CHAR(255) Not NULL, ";
		$query.="`Total_Reimburse` CHAR(255) Not NULL, `Total_Deduction` CHAR(255) Not NULL, ";
		$query.="`Net_Salary` CHAR(255) Not NULL, `Bank_1` CHAR(255) Not NULL, `No_Rek` CHAR(255) Not NULL, ";
		$query.="`Atas_Nama` CHAR(255) Not NULL, `Transfer` CHAR(255) Not NULL, `Amount_Trans` CHAR(255) Not NULL, ";
		$query.="`Bank_2` CHAR(255) Not NULL, `No_Rek_2` CHAR(255) Not NULL, `Atas_Nama_2` CHAR(255) Not NULL, ";
		$query.="`Transfer_2` CHAR(255) Not NULL, `Amount_Trans2` CHAR(255) Not NULL, `Bank_3` CHAR(255) Not NULL, ";
		$query.="`No_Rek_3` CHAR(255) Not NULL, `Atas_Nama_3` CHAR(255) Not NULL, `Transfer_3` CHAR(255) Not NULL, ";
		$query.="`Amount_Trans3` CHAR(255) Not NULL)";
		
		
		@mysql_query($query);
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
  	// Pendefinisian tgl	
  	if(empty($from_month))$from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	// Akhir Pendefinisian tgl
	
	function clearCookies(){
		clearMyCookies("deptidpay");
		clearMyCookies("empstsid");
		clearMyCookies("empcatid");		
		clearMyCookies("titleidpay");	
		clearMyCookies("datefrpay");		
		clearMyCookies("datetlpay");
		clearMyCookies("periodepay");
		clearMyCookies("categorypay");
	}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Labour Rekap</title>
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
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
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
<p class="title_top_content">Salary Rekap</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaylaboura.php" runat="server" method="post">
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
        <td width="148" height="27" valign="middle"><strong>Department</strong></td>
        <td width="688">
          <select name="deptid" id="deptid">
            <option value="">*</option>
            <?php
			$mysql=@mysql_query("select `hr_atts`.`tbtdepta`.`deptid`, `hr_atts`.`tbtdepta`.`deptname` from `hr_atts`.`tbtdepta`");
			while($r=@mysql_fetch_array($mysql)){
				$vardept=$r['deptid'].",".$r['deptname'];
				if($vardept==$deptid){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vardept\" $ya> $vardept</option>";
			}
		?>
            </select>
          </td>
      </tr>
      <tr>
         <td height="27"><strong>Employee Status</strong></td>
            <td>
            <select class="textbox" name="empstsid" id="empstsid">
            <option value="">*</option>
            <?php 
				$arrStatus=array(1 => "1,Contract", "2,Permanent");
				for($i=1; $i <= count($arrStatus); $i++){
					$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
            		echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
				}
			?>
            </select class="textbox">
          
            
            </td>
      </tr>
      <tr>
      <td height="27"><strong>Employee Category</strong></td>
            <td>
            <select class="textbox" name="empcatid" id="empcatid">
            <option value="">*</option>
            <?php 
				$arrCategory=array(1 => "1,Monthly", "2,Daily");
				for($i=1; $i <= count($arrCategory); $i++){
					$ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
            		echo "<option value=\"".$arrCategory[$i]."\" $ya> ".$arrCategory[$i]."</option>";
				}
			?>
            </select class="textbox">
            
             </td>
            </tr>
      <tr>
        <td height="27" scope="row"><strong>Month</strong></td>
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