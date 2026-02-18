<?php 			
	session_start();
	ini_set('memory_limit', '-1');
	error_reporting(0);
	
	ob_start();
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");
	require("function_file/function_processa.php");
	require("function_file/function_Pembulatan.php");
	require("function_file/function_set_array.php");
	getSystem();
	
	//global $workemployee;
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"divisionid"=>$d['divisionid'],"deptid"=>$d['deptid']);
	}
	
	$valuemenu="tbpayprocessa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Process";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$fname="status/config_payroll.dat";
	if(file_exists($fname)){	
		$fo=@fopen($fname, "r");
		$fr=@fread($fo, filesize($fname));
		@fclose($fo);
		
		if($fr){
			$values=explode("\n", $fr);
			
			$bpjs_active=str_replace("Active: ", "", $values[0]) == "true"? 1: 0;
			$bpjs_date=$values[1];
		}
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	// Set variable error message
	$message=$_SESSION["message"];
	$_SESSION["message"]="";
	// -------------------------------
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$load="onLoad='changePeriode();'";
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		
		$page=1;
	}

	$pphdesc=1;
	
	if (isset($_POST['save'])){		
		// Pendefinisian variable dari data yang dikirim melalui form
		$empid=str_replace("*","",($_POST['empid']));
		$name=str_replace("*","",ltrim($_POST['name']));
		// $divisionid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
		$divisionid = str_replace("*", "", $_POST['divisionid']);	
		// $deptid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		$deptid = str_replace("*","", $_POST['deptid']);
		$empstid=str_replace("*","",($_POST['empstid']));
		$rollback=$_POST['rollback'];
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		$allowupdate=($_POST['allowupdate']=='on')?"c":"";
		
		//set cookies
		setMyCookies("empid", $empid);
		setMyCookies("divisionid", $divisionid);
		setMyCookies("deptid", $deptid);
		setMyCookies("empstid", $empstid);
		setMyCookies("category", $category);
		setMyCookies("from_month", $from_month);
		setMyCookies("from_years", $from_years);
		setMyCookies("process", $process);
		setMyCookies("allowupdate", $allowupdate);
		//====================================================================================
		
		$to_month=substr($datepicker2, 5, 2);
		// Akhir pendefinisian		
		if (strtolower($category) == "2,daily"){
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
		}
	
		$fname="status/config_payroll.dat";
		
		if(file_exists($fname)){	
			$fo=@fopen($fname, "r");
			$fr=@fread($fo, filesize($fname));
			@fclose($fo);
			
			if(!$_POST["clear"]){
				if($fr){
					$values=explode("\n", $fr);
					
					$FINPROC=str_replace("Final Process: ", "", $values[2]);
					
					if(str_replace("Active: ", "", $values[0]) == "false"){
						writeDAT($fname, ($_POST["bpjs_active"] == 1? "true": "false"), $FINPROC);
					}
					
					$bpjs_date=str_replace("Process: ", "", $values[1]);
				} else {
					writeDAT($fname, ($_POST["bpjs_active"] == 1? "true": "false"), "true");
					$FINPROC="true";
					$bpjs_date=$datepicker2;
				}
				
				$bpjs_active=$_POST["bpjs_active"];
			} else {
				$values=explode("\n", $fr);
				$FINPROC=str_replace("Final Process: ", "", $values[2]);
				$bpjs_active=(str_replace("Active: ", "", $values[0]) == "true"? "1": "0");
				$bpjs_date=$datepicker2;
			}
		} else {
			writeDAT($fname, "false", "true");
			$bpjs_active=0;
			$bpjs_date=$datepicker2;
			$FINPROC="true";
		}
		
		if($FINPROC == "true") $FINPROC=1; else $FINPROC=0;
		// akhir penempatan
		
		
		GetLock_Payroll($datepicker,$datepicker2,$process,$companyids);//baca lock payroll		
		
		if ($field_lock_pay == 0){			
			// penempatan variable master karyawan
			$SQL_FROM_STATEMENT="SELECT * FROM `tbempinfa` ";
			if(strtolower($DBTYPE)=="sql server")
				$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` IS Null)";
			else 
				$SQL_WHERE_STATEMENT=" WHERE (`resigndate` > '$datepicker' OR `resigndate` ='0000-00-00')";
				
			if ($empid!="") $SQL_WHERE_STATEMENT.=" AND `empid` ='$empid'";
			if ($divisionid!="") $SQL_WHERE_STATEMENT.=" AND `divisionid`='$divisionid'";
			if ($deptid!="") $SQL_WHERE_STATEMENT.=" AND `deptid` ='$deptid'";
			if ($category!="") $SQL_WHERE_STATEMENT.=" AND `empcatid` ='$category'";
			
			$dt1_dump=$datepicker;
			$dt2_dump=$datepicker2;		
			$empid_dump=$empid;		
			$process_dump=$process;	
			
			include_once("tbpayprocessexeca.php");
			
		}else{
			echo "<script language='javascript'>alert('Cant Process because data has been Locked..');</script>";
			$msg="Can't Process because data has been Locked";
		}
	} else {
		if(!$_GET["action"]):			
			$empid=$_GET["empid"];
			$divisionid=$_GET["divisionid"];
			$deptid=$_GET["deptid"];
			$empstid=$_GET["empstid"];
			$category=$_GET["category"];
			$from_month=$_GET["from_month"];
			$from_years=$_GET["from_years"];
			$process=$_GET["process"];
			$category=$_GET["category"];
			$allowupdate=$_GET["allowupdate"];
			$rollback=$_GET["rollback"];
			
			clearCookies();
		elseif(!$_GET['empid']):
			$empid=str_replace("*","",($_POST['empid']));
			$name=str_replace("*","",ltrim($_POST['name']));
			$divisionid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
			$deptid = str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
			$empstid=str_replace("*","",($_POST['empstid']));
			$category=str_replace("*","",($_POST['category']));
			$from_month=$_POST['from_month'];
			$from_years=$_POST['from_years'];
			$month_dump=$from_month;
			$years_dump=$from_years;
			$process=$_POST['process'];
			$rollback=$_POST["rollback"];
			$category=$_POST['category'];
			$periode=$_POST['periode'];
			$allowupdate=($_POST['allowupdate']=='on')?"c":"";
		endif;
	}
	
	
	
	if($_POST["clear"]){
		$empid="*";
		$name="*";
		$divisionid = "";	
		$deptid ="";
		$empstid="";
		$category="1,Monthly";
		$from_month=date("m");
		$from_years=date("Y");
		$process=1;
		$rollback=1;
		
		clearCookies();
	}
	
	if(!empty($empid)){			
		$query="select RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), 
				' ', `tbempinfa`.`lastname`)) as `fullname`, `companyid`, `divisionid`, `deptid` from 
				`tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['fullname'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		sql_free_result($mysql);
		if(sql_error($mysql)) echo sql_error($mysql)."<br />";	
	}//
	
	function clearCookies(){			
		clearMyCookies("empid");
		clearMyCookies("divisionid");
		clearMyCookies("deptid");
		clearMyCookies("empstid");
		clearMyCookies("category");
		clearMyCookies("from_month");
		clearMyCookies("from_years");
		clearMyCookies("process");
		clearMyCookies("category");
		clearMyCookies("allowupdate");
	}
	
	if(trim($empid) == ""){ $name="*"; $empid="*"; }
	
  	// Pendefinisian tgl	
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
	if (empty($category)) $category="1,Monthly";
?>
<html>
<head>
<title>Payroll -> Process Payroll</title>
<?php echo $grabber; ?>
<script language="javascript">
	var outdata="";
	
	function cekstdwork()
	{
		alert("Standard Working not set");
		return false;
	}
	
	function tanya(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a != ""){
			if(confirm("Are you sure want to process records ?!")){				
				<?php 
					if($bpjs_active != "1") {
						echo "return showBPJS();";
					}else{
						echo "$('#save').trigger('click');";
					}
				?>
			}else{
				return false;
			}
		}else{
			alert("Require is empty..");
			return false;
		}
	}
	
	function showWait(){
		if($("#container").css("display") == "block") $("#container").fadeOut("slow");
		
		$("#wait").fadeIn("slow");
	}
	
	function showBPJS(){	
		$("#container").fadeOut("slow");
		$("#bpjs_status").fadeIn("slow");
	}
	
	function hideBPJS(){
		$("#bpjs_status").fadeOut("slow");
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
<p class="title_top_content">Payroll Calculation</p>
<?php
	if($message != ""){
		$messages=explode("<br />", $message);
		echo "<div style=\"width: 98%;  min-height: 35px; background: #F3F3F3; border: 1px solid #CCC; 
				padding: 5px 0 0 5px; margin-bottom: 10px;\">
			<span style=\"font-size: 12px; font-weight: bold; color: #FF0000;\">Error Message:</span>
			<br />
			<div style=\"margin: 5px 15px; color: #CC0033;\">";
		
		foreach($messages as $key => $value):
			if($value != "") echo "&bull; &nbsp " . $value . "<br />"; 
		endforeach;
		
		echo "</div>
		</div>";
	}
?>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayprocessa.php&action=change" method="post">
<div id="container">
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
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$empid=getMyCookies("keico_empid");
				}
			?>
			<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
			<?php
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
			?>
					<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>
			<?php
				}
			?>
			</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Name</strong></td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$firstname=$arremp[$empid]["firstname"];
				$midname=$arremp[$empid]["midname"];
				$lastname=$arremp[$empid]["lastname"];
				
				$name=$firstname ." ".$midname ." ".$lastname;
			}
		?>
        <td><input type="text" name="name" value="<?php echo $name; ?>" readonly size="37" style="background:#FFF"/></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Company</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			?>
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						$comp= explode(",",$companyid);
						$i=0;
						
						if (!empty($companyid)){
							$sqlquery="SELECT `companyid`, `companyname` FROM `tbtcompanya` where `companyid`='$comp[$i]'";
						}else{
							$sqlquery="SELECT `companyid`, `companyname` FROM `tbtcompanya`";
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
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
		
        <option value="" >*</option>
        <?php 
			$sqlquery="SELECT `branchfrid`, `divisionname`, `divisionid` FROM `tbtdivisiona` where `branchfrid`='$companyid' ORDER BY `divisionid` ASC";			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ono=array_search($divName,$ArrDiv);
				if($ono){
					$ya=($divs == $divisionid)?"selected":"";
					echo "<option value='$divs' $ya> $divs</option>";
				}
			} 
		?>
        </select><?php } else {?>
        	<input type="text" id="divisionid" name="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly size="34">
        <?php } ?>
        </td>
      </tr>
	  <tr>
<td height="27" scope="row"><strong>Department</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34" />
			<?php
				}else{
			?>
					<select name="deptid" id="deptid" onChange="frmEMP.submit();">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT `companyid`, `deptid`, `deptname` FROM `tbtdepta` where `companyid`='$companyid' and `branchfrid`='$divisionid'";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$deptidName=$data['deptname'];
							$deptids=$data['deptid'].','.$data['deptname'];
							$ono=array_search($deptidName,$ArrDept);
							if($ono){
								$ya=(strtolower($deptids) == strtolower($deptid))?"selected":"";
								echo "<option value='$deptids' $ya> ".$data['deptname']."</option>";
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
        <td height="27" scope="row"><strong>Category</strong></td>
        <td><select name="category" id="category" onChange="changePeriode();">
          <option value="">==Select One==</option>
          <?php
		$arrcat=array(1 => "1,Monthly", "2,Daily");
		for ($i=1; $i <= count($arrcat); $i++){
			$categoryid=$arrcat[$i];
			$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
			$categoryid_e=explode(",",$categoryid);
			$categoryid_name=$categoryid_e[1];
			echo "<option value=\"$categoryid\" $ya>$categoryid_name</option>";	
		}
		?>
        </select>          <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td><select class="textbox" name="from_month">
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
          </select class="textbox"></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Process</strong></td>
        <td><select class="textbox" name="process">
          <?php
	  	$processes=array(1 => "Salary Slip","THR","Fee13");
		for ($i=1;$i<=3;$i++){
			$ya=($process==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
		}
	  ?>
        </select class="textbox">
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input name="allowupdate" type="checkbox" checked>
          &nbsp;&nbsp;&nbsp;Allow Update Record &nbsp; &nbsp; &nbsp;
          <input name="rollback" type="checkbox" value="1" <?php if ($rollback == 1 || $_POST["rollback"] == "on") echo "checked"; ?>>
          &nbsp;&nbsp;&nbsp;Rollback Process Absence </td>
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
      <input type="button" name="save" id="process" class="button_add" value="Process" onClick="return tanya();" />    
      <input type="submit" name="clear" id="clear" class="button_delete" value="Clear" />
	  <strong>
		<?php echo $finish;?>
	  </strong>
	  <span id="msgprocess"><?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?></span>
      <br /><br />
      <span style="color:#F00; font-weight:bold;">* = Require</span>
      </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  
  <?php
  	if($_SESSION["timeprocess"] != ""){
		//echo $_SESSION["timeprocess"];
		$_SESSION["timeprocess"]=0;
	}
  ?>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
<div id="bpjs_status" style="width: 250px; background: #fff; height: 60px; border: 2px solid #CCC; padding: 20px 20px; text-align:center; position: absolute; top: 20%; left: 37%; display: none;">
	<strong>Do you want to enable the calculation BPJS</strong>
    <input type="hidden" name="bpjs_active" id="bpjs_active" value="<?php echo $bpjs_active; ?>" />
    <br /><br />
    <input type="button" name="btn1" value="Yes" style="width: 85px; height: 30px;" onClick="document.getElementById('bpjs_active').value='1';   hideBPJS(); $('#save').trigger('click');" />
    <input type="button" name="btn2" value="No" style="width: 85px; height: 30px;" onClick="document.getElementById('bpjs_active').value='0'; hideBPJS();  $('#save').trigger('click');" />
</div>
<input type="submit" name="save" id="save" value="   save   " onClick="showWait();" style="display: none;" /> 
</form>
<div id="wait" style="position: absolute; display: none; top: 20%; left:42%; color:#F00; text-align:center; line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>