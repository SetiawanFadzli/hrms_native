<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_gettables.php";
	
	getSystem();
	
	set_time_limit(0);
	
	ini_set('memory_limit', '-1');
	
	//load companys //buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$empid=str_replace("*","",$_POST["empid"]);
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
  	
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
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$yearfr=getMyCookies("yearfr");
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
		
		$_SESSION["arrCom"]=$arrCom;
		$_SESSION["arrComponent"]=$arrComponent;
		
		$LOANNAME=array("");
		$query="SELECT * FROM `tbpayloanlsta`";
		$mysql=sql_query($query);
		$i=0;
		while($r=sql_fetch_array($mysql)){
			$i++;
			$LOANNAME[$i]=$r["loantype"];
		}
		
		$db="`rptrekapdetail_".$keico_username."`";
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){
			$SQL_PARAMETER_WHERE.=" AND b.`empid`='$empid'";
		}
		
		if(!empty($deptid)){
			$SQL_PARAMETER_WHERE.=" AND b.`deptid`='$deptid'";
		}
		
		if(!empty($titleid)){
			$SQL_PARAMETER_WHERE.=" AND b.`titleid`='$titleid'";
		}
		
		$SQL_PARAMETER_WHERE=" AND b.`companyid`='$companyid'";
		
		$query="SELECT a.*, b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE LEFT(a.`datetl`, 4) = '$yearfr'" .
				$SQL_PARAMETER_WHERE . "ORDER BY a.`name` ASC, a.`datefr` ASC, b.`deptid` ASC";
		$sql=sql_query($query);		
		while($r=sql_fetch_array($sql)){
			$position=$r['positionid'];
			list($a, $marital)=@explode(",", $r['maritalsts']);			
			
			$SQL="insert into $db (`Datetl`, `Emp_ID`, `Name`, `Department`, `Position`, `Marital_Status`, `ProcessPay`, ";
				  
			$INSERT="'" . $r['datetl'] . "', '" . $r['empid'] . "', '" . $r['name'] . "', '" . $r['deptid'] . "', '$position', 
					'$marital', '" . $r['processpay'] . "', ";		
						
			$ttlreimburse=0;
			$ttlloan=0;
			$parr="";
			
			for($i=1; $i <= 50; $i++){
				$value[$i]=decrypt(0);
				if(trim($r['desc' . $i]) != ""){
					$parr=substr(strtolower($r["pnarr"]), $i, 1);
					if($parr == "t") $loop=2; else $loop=1;
					
					$desc="";
					for($j=1; $j <= $loop; $j++){ 
						if($loop == 2){
							if($j == 1) $desc=$r['desc' . $i] . " (+)"; else $desc=$r['desc' . $i] . " (-)";
						} else {
							if($parr == "+") $desc=$r['desc' . $i] . " (+)";
							if($parr == "-") $desc=$r['desc' . $i] . " (-)";
						}
						
						if($desc != ""){
							$find=array_search($desc, $arrComponent);
							if($find > 0){
								$SQL.="`" . $arrCom[$find] . "`, ";
								$INSERT.="'" . $r['amount'.$i] . "', ";
								
								if(stristr(strtolower($desc), "reimburse") != ""){
									$ttlreimburse+=floatval(decrypt($r['amount'.$i]));
								}
								
								$find=array_search($desc, $LOANNAME);
								if($find > 0) $ttlloan+=floatval(decrypt($r['amount'.$i]));
							}
						}
					}
				}
			}
			
			$ttlreimburse=encrypt($ttlreimburse);	
			$ttlloan=encrypt($ttlloan);			
			$deduction=floatval(decrypt($r['deducatx']));
			$deduction=encrypt($deduction);
			
			$INSERT.="'". $ttlreimburse ."', '". $ttlloan ."', '" . $deduction . "', '" . $r['netto'] . "', '" . $arrmn . "')";
			$SQL.="`Total_Reimburse`, `Total_Loan`, `Total_Deduction`, `Net_Salary`, `pnarr`) VALUES (" . $INSERT;
			
			sql_query($SQL);
		}
		
		header("location:".$uri."?menu=rptpaydetailsliparpt.php&years_date=$yearfr");
	}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");	
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("yearfr");
	}
	
	function add_Tables(){
		global $keico_username;
		global $arrmn;
		global $arrComponent;
		global $arrCom;
		global $arrRpl;
		global $arrBgt;
		global $arrLoan;
		global $arrLoan2;
		global $yearfr;
		
		$db="`rptrekapdetail_".$keico_username."`";
		
		$query="DROP TABLE $db";
		
		sql_query($query);
		
		$n=0; $x=0; $y=0; $j=0;
		$arrComponent=array();
		$parr=array();
		$pnarr="";
		$query="SELECT * FROM `tbpayprocessa` WHERE LEFT(`datetl`, 4)='$yearfr'";
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			$n++;
			$parr[$n]=$r['pnarr'];
			$arrPlus=array();
			$arrMin=array();
			
			for($i = 1; $i <= 50; $i++){	
				if($r['desc' . $i] != ""){		
					$pn=substr(strtolower($parr[$n]), $i, 1);
					
					if($pn == "+"){
						$x++;
						$arrPlus[$x]= $r['desc'.$i] . " (+)";
					} else if($pn == "-"){
						$y++;
						$arrMin[$y]= $r['desc'.$i] . " (-)";
					} else if($pn == "t"){
						$x++; $y++;
						$arrPlus[$x]= $r['desc'.$i] . " (+)";
						$arrMin[$y]= $r['desc'.$i] . " (-)";
					}
				}
			}	
			
			for($i=1; $i <= count($arrPlus); $i++){		
				if($arrMin[$i] != ""){	
					$find=array_search($arrPlus[$i], $arrComponent);
					if($find == 0){
						$j++;
						$arrComponent[$j]=$arrPlus[$i];
						$pnarr.="+";
					}
				}
			}
			
			for($i=1; $i <= count($arrMin); $i++){	
				if($arrMin[$i] != ""){	
					$find=array_search($arrMin[$i], $arrComponent);
					if($find == 0){
						$j++;
						$arrComponent[$j]=$arrMin[$i];
						$pnarr.="-";
					}
				}
			}	
		}
		
		$arrmn="11111111" . $pnarr;
		$arrCom="";
		$fields="";
		for($i=1; $i <= count($arrComponent); $i++){
			if($arrComponent[$i]){
				$COMPONENT=$arrComponent[$i];
				
				$COMPONENT=str_replace(" ", "_", $COMPONENT);
				$COMPONENT=str_replace("[", "-kr", $COMPONENT);
				$COMPONENT=str_replace("]", "kr-", $COMPONENT);
				$COMPONENT=str_replace("%", "-pr", $COMPONENT);
				$COMPONENT=str_replace("/", "-or", $COMPONENT);
				
				$arrCom[$i]=$COMPONENT;
				
				$fields.="`".$COMPONENT."` VARCHAR(35) NULL, ";
			}
		}
		
		$n=0;		
		
		$query="CREATE TABLE $db(`Datetl` VARCHAR(15), `Emp_ID` VARCHAR(15) NULL, `Name` VARCHAR(75) NULL, 
				`Department` VARCHAR(50) NULL, `Position` VARCHAR(50) NULL, `Marital_Status` VARCHAR(5) NULL, 
				`pnarr` VARCHAR(50) NULL, `ProcessPay` VARCHAR(3) NULL, " . $fields . "`Total_Reimburse` VARCHAR(35) 
				NULL, `Total_Loan` VARCHAR(35) NULL, `Total_Deduction` VARCHAR(35) NULL, `Net_Salary` VARCHAR(35) NULL)";
		sql_query($query);
	}
	
	if(empty($empid)){
		$empid="*";
		$name="*";
	} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){
		$companyid=$companyids;
	}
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
<p class="title_top_content">Detail Employee Salary History Report</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaydetailslipa.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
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
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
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
		<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
				<input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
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
					echo "<option value='$companys' $ya> $compName</option>";
				}
			}
		?>
        </select>
			<?php
				}
			?>
        </td>
		</tr>	  
	   <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
				<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$divName=$data['divisionname'];
						$divs=$data['divisionid'].','.$data['divisionname'];
						$ketemu=array_search($divName,$ArrDiv);
						if($ketemu){
							$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
							echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
						}
					} 
				?>
				</select>
		<?php
			}
		?>
        </td>
      </tr>	
		<tr>
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
		  <?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		  ?>
				<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
			<?php
			}else{
			?>
				  <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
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
		<?php
			}
		?>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Position</strong></td>
          <td>
		  <?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		  ?>
				<input type="text" name="titleid" id="titleid" value="<?php echo $arremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
			<?php
			}else{
			?>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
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
			<?php
				}
			?>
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
          <td height="30" class="title_in_box2"></td>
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