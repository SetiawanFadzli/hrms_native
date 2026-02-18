<?php
	include "function_file/function_getsys.php";
	include "function_file/function_processa.php";
	include "function_file/function_paging.php";	
	include "function_file/function_getcutoff.php";	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	getSystem();	
	
	set_time_limit(0);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	$empid=str_replace("*","", $_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$subdeptid=str_replace("*","",$_POST["subdeptid"]);
		$poolid=str_replace("*","",$_POST["poolid"]);
		
		$page=1;
	}
	
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
		$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['titleid'];
	}
		
	if ($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*","",$_POST["empid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$subdeptid=str_replace("*","",$_POST["subdeptid"]);
		$poolid=str_replace("*","",$_POST["poolid"]);
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		
		setMyCookies("empidpay", $empid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("from_monthpay", $from_month);
		setMyCookies("from_yearspay", $from_years);
		setMyCookies("companyid", $companyid);
		setMyCookies("divisionid", $divisionid);
		setMyCookies("subdeptid", $subdeptid);
		setMyCookies("poolid", $poolid);
		if($_POST['view']){
			$datepicker=cekCutOffStart($from_month,$from_years);
			if(empty($datepicker)){
				$datepicker=date("Y-m-d",mktime(0,0,0,$from_month-1,$cut1,$from_years));	
			}
			$datepicker2=cekCutOffEnd($from_years,$from_years);
			if(empty($datepicker2)){
				$datepicker2=date("Y-m-d",mktime(0,0,0,$from_month,$cut2,$from_years));	
			}
			
			ExecuteData("payroll");
			
			header("location:". $uri ."?menu=rptpayovrtmsliparpt.php");
			exit;
		}
	}else if ($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$datepicker="";$datepicker2="";$companyid="";$divisionid="";$subdeptid="";
		$poolid="";
		
		clearMyCookies("empidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("from_monthpay");
		clearMyCookies("from_yearspay");
		clearMyCookies("companyid");
		clearMyCookies("divisionid");
		clearMyCookies("subdeptid");
		clearMyCookies("poolid");
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
  	// Pendefinisian tgl
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
	if (!empty($companyids)){$companyid=$companyids;}
	// Akhir Pendefinisian tgl
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Process Overtime</title>
<?php echo $grabber; ?>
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

<body id="conotent" <?php echo $load;?>>
<p class="title_top_content">Overtime Payment</p>
<form name="frmPayroll" runat="server" method="post" action="<?php echo $uri; ?>?menu=rptpayovrtmslipa.php&action=change">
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
        <input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly style="background:#FFF"/>
        <?php if(strtolower($keico_username) !='everyone'){ ?>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /><?php } ?>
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
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
       
        <?php 
			$comp=explode(",",$companyids);
			$i=0;
			
			if(!empty($companyids)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$companys=$data['companyid'].','.$data['companyname'];
				$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
				echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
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
					<input type="text" name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT DISTINCT(`divisionid`), `divisionname` FROM `tbtdivisiona` where 
						`branchfrid`='$companyid'";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$divs=$data['divisionid'].','.$data['divisionname'];
							$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
							echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
						} 
					?>
					</select>
			<?php
				}
			?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]['deptid'];?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="deptid" id="deptid" onChange="frmPayroll.submit();">
					<option value="">*</option>
					<?php 
						$sqlquery="SELECT DISTINCT(`deptid`), `deptname` FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$depts=$data['deptid'].','.$data['deptname'];
							$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
							echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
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
					$titles=$data['titleid'].','.$data['titlename'];
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				} 
			?>
            </select>
			<?php
				}
			?>
          </td>
      </tr>
       <?php 
	        $sqlquery="SELECT * FROM `tbtpoola`";
			$Rquery=sql_query($sqlquery);
			$nums=sql_num_rows($Rquery);
			if($nums > 0){
	  ?>
      <tr>
        <td height="27"><strong>Pool</strong></td>
        <td>
        <select name="poolid" id="poolid">
        <option value="">*</option>
        <?php 
			while($data=sql_fetch_array($Rquery)){ 
				$pool=$data['poolid'].','.$data['poolname'];
				$ya=(strtolower($pool) == strtolower($poolid))?"selected":"";
				echo "<option value='$pool' $ya> ".$data['poolname']."</option>";
			} 
		?>
        </select>
        </td>
      </tr><?php }?>
      <tr>
        <td height="27"><strong>Date</strong></td>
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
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