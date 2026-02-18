<?php
	
	
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_gettables.php";
	getSystem();
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//============================
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$yearfr=$_POST["from_years"];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$yearfr=getMyCookies("yearfr");
	}
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$from_years=(empty($yearfr))?date("Y"):$yearfr;
	
	if ($_POST["view"]){
		
		$empid=str_replace("*","",$_POST["empid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);	
		$yearfr=$_POST["from_years"];
		
		setMyCookies("empidpay",$empid);		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("yearfr", $yearfr);
		
		add_Tables();
		
		$db="`hr_rpt`.`rptrekapdetail_".$keico_username."`";
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" and `tbpayprocessa`.`empid`='$empid'";}
		if(!empty($deptid)){$SQL_PARAMETER_WHERE.=" and `tbpayprocessa`.`deptid`='$deptid'";}
		if(!empty($titleid)){$SQL_PARAMETER_WHERE.=" and `tbpayprocessa`.`titleid`='$titleid'";}
		
		$desc=array();
		$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%'";
		$query.=$SQL_PARAMETER_WHERE;
		$query.=" order by `deptid`, `datetl` asc";
		//echo $query;
		
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			$arrCom2=array();			
			$sntx="select * from `hr_emp`.`tbempinfa` where `empid`='".$r['empid']."'";
			$exe=sql_query($sntx);
			$row=sql_fetch_array($exe);
			$position=$row['positionid'];
			$maritals=@explode(",", $r['maritalsts']);
			$marital=$maritals[1];
			
			$INSERT="'".$keico_username."', '".$r['datetl']."', '".$r['empid']."', '".$r['name']."', '".$r['deptid']."', ";
			$INSERT.="'".$r['titleid']."', '$position', '$marital', ";			
			
			$j=0;
			for($i=1;$i<=35;$i++){
				if(trim($r['desc'.$i])!=""){
					$j++;
					$arrCom2[$j]=$r['desc'.$i];
					
				}
			}
			
			
			$SQL="insert into $db (`username`, `datetl`, `emp_id`, `name`, `department`, `title`, `position`, ";	
			$SQL.="`marital_status`, ";
			$arrpn="";
			
			for($i=1;$i<=count($arrCom2);$i++){
			
				$fnd="";
				$fnd=@array_search($arrCom2[$i], $arrCom);
				if(!empty($fnd)){
					$SQL.="`".$arrRpl[$fnd]."`, ";
					$INSERT.="'".$r['amount'.$i]."', ";
					
				}				
			}
			
		
		
			
			for($i=1;$i<=count($arrLoan);$i++){
				$query="select sum(`payamnt`) as ttl from `hr_pay`.`tbpayloantrka` where `empid` = '".$r['empid']."' and ";
				$query.="LEFT(`dtofpay`, 4) LIKE '$yearfr%' and `processed`='c' and `loantype`";
				$query.="='".$arrLoan[$i]."'";
				$exe=sql_query($query);		
				$row=sql_fetch_array($exe);
				if($row){
						
					$SQL.="`".$arrLoan2[$i]."`, ";
					
					$INSERT.="'".encrypt($row['ttl'])."', ";
				
					
				}
				
			}
		
			$rmbs1=encrypt(0);
			$rmbs2=encrypt(0);
			$rmbs3=encrypt(0);
			
			$query="select * from `hr_pay`.`tbpayreimbursea` where `approved`='c' and `processed`='u' and `empid`='";
//			$query.=$r['empid']."' and LEFT(`date_pay`, 4) LIKE '%$yearfr%'";
			$query.=$r['empid']."' and LEFT(`date_pay`, 4) LIKE '%%'";
			$exe=sql_query($query);		
			while($row=sql_fetch_array($exe)){
				if(strtolower($r['stmnt'])=="medical"){$rmbs1+=floatval($r['ttl_amount']);}
				if(strtolower($r['stmnt'])=="hospital"){$rmbs2+=floatval($r['ttl_amount']);}
				if(strtolower($r['stmnt'])=="transport"){$rmbs3+=floatval($r['ttl_amount']);}
				
				$ttlrmbs+=floatval($r['ttl_amount']);
			}
			
			$deduction=floatval(decrypt($r['deducatx']));
			$deduction=encrypt($deduction);
			
			
			$INSERT.="'".encrypt($rmbs1)."', '".encrypt($rmbs2)."', '".encrypt($ttlrmbs)."', ";
			$INSERT.="'$deduction', '".$r['netto']."', '$arrmn')";
			
			$SQL.="`Reimburse_Medical`, `Reimburse_Hospital`, `Total_Reimburse`, `Total_Deduction`, ";
			$SQL.="`Net_Salary`, `pnarr`) VALUES (".$INSERT;
			
			
			sql_query($SQL);
			
		} // end while r
		
		
		
		
		header("location:".$uri."?menu=rptpaydetailsliparpt.php&years_date=$yearfr");
		exit;
	}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");	
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("yearfr");
	}
	
	function add_Tables(){
		global $keico_username;
		
		global $arrmn;
		global $arrCom;
		global $arrRpl;
		global $arrBgt;
		global $arrLoan;
		global $arrLoan2;
		
		$db="`hr_rpt`.`rptrekapdetail_".$keico_username."`";
		
		$query="drop table $db";
		sql_query($query);
		
		$n=0;
		$arrComponent=array();
		$parr=array();
		
		$query="select * from `hr_pay`.`tbpayprocessa`";
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			$n++;
			
			$parr[$n]=$r['pnarr'];
			
			$j=0;
			for($i=1;$i<=35;$i++){
				if(trim($r['desc'.$i])!=""){
					$j++;
					$arrComponent[$n][$j]=$r['desc'.$i];		
				}
			}
			
		}
		
		$j=0;
		for($i=1;$i<=$n;$i++){
			if(count($arrComponent[$j]) < count($arrComponent[$i]))	$j=$i;
		}
		
		$arrmn="11111111".$parr[$j];
		
		for($i=1;$i<=count($arrComponent[$j]);$i++){
			$arrCom[$i]=$arrComponent[$j][$i];
			
			$arrComponent[$j][$i]=str_replace(" ", "_", $arrComponent[$j][$i]);
			$arrComponent[$j][$i]=str_replace("[", "-kr", $arrComponent[$j][$i]);
			$arrComponent[$j][$i]=str_replace("]", "kr-", $arrComponent[$j][$i]);
			$arrComponent[$j][$i]=str_replace("%", "-pr", $arrComponent[$j][$i]);
			$arrComponent[$j][$i]=str_replace("/", "-or", $arrComponent[$j][$i]);
			$arrRpl[$i]=$arrComponent[$j][$i];
			
			$components=@explode("_", $arrComponent[$j][$i]);
			$component="";
			for($k=0;$k<count($components);$k++){
				$paycom=str_replace("[", "-kr", $components[$k]);
				$paycom=str_replace("]", "kr-", $paycom);
				$paycom=str_replace("%", "-pr", $paycom);
				$paycom=str_replace(",", "-km", $paycom);
				
				if($k!=0)$tmbh="_"; else $tmbh="";
				
				
				if(count($components)>0){
					$component.=$tmbh.ucfirst($components[$k]);
				}else{
					$component.=$tmbh.$components[$k];
				}
				
				
			}

			
			$fields1.= "`".$component."`"." "."VARCHAR(15) NULL,";
			
		}
		
		
		
		
		$n=0;
	/*	$query="select * from `hr_pay`.`tbpayloanlsta`";
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			$n++;
			$loanComponent=str_replace(" ", "_", $r["loantype"]);
			$arrLoan[$n]=$r["loantype"];
			$arrLoan2[$n]=$loanComponent;
			$fields2="`".$loanComponent."`"." ". "VARCHAR(15) NULL, ";
			$arrmn.="-";
		}*/
		
		
		
		$query="create table $db(`username` VARCHAR(16), `Datetl` VARCHAR(15), `Emp_ID` VARCHAR(15) NULL, `Name` VARCHAR(75) NULL, `Department` VARCHAR(50) NULL, `Title` VARCHAR(50) NULL, `Position` VARCHAR(50) NULL,`Marital_Status` VARCHAR(5) NULL, `pnarr` VARCHAR(50) NULL,";
		$query.=$fields1.$fields2."`Reimburse_Hospital` VARCHAR(15) NULL,`Total_Reimburse` VARCHAR(15) NULL,`Total_Deduction` VARCHAR(15) NULL,`Net_Salary` VARCHAR(15) NULL,`Pinjam_Modal_Usaha` VARCHAR(15) NULL)";
		$arrmn.="++++++";
		
		sql_query($query);
	}
	
	
	
	if(empty($empid)){$empid="*";$name="*";} 
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; VARCHARset=utf-8" />
<title>Payroll -> Process Details Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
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
</script>
</head>
<style>

</style>
<body id="content" <?php echo $load;?>>

<p class="title_top_content">Salary Details</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaydetailslipa.php&action=change" runat="server" method="post">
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
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Group Report</strong></td>
          <td><select name="grpreport" id="grpreport">
            <option value="">*</option>
            <?php
		if(strtolower($keico_username)=="admin"){
			$str="SELECT * FROM `hr_sec`.`tbsecusernamea` where username<>'admin' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				$grpreportdata=$dtw['username'];									
				echo "<option value=\"$grpreportdata\" $ya> $grpreportdata</option>";
			}
		}else{
			$str="SELECT * FROM `hr_sec`.`tbsecusernamea` where username='$keico_username' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				echo "<option value=\"$dtw[username]\" $ya> $dtw[username]</option>";
			}
		}
		
		?>
          </select></td>
        </tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya`";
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
        </select>
        </td>
        <tr>
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `companyid`='$companyid'";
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
			$sqlquery="SELECT * FROM `hr_atts`.`tbttitlea` where `branchfrid`='$deptid'  and `companyid`='$companyid' ";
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
          <td height="27"><strong>Year</strong></td>
          <td>
          <select class="textbox" name="from_years">
          <?php
			  for($i=1995;$i<=date("Y");$i++){
				  if($i==$from_years){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$i\" $ya>$i</option>";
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
          <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
          <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpaydetailslipa.php';">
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
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>