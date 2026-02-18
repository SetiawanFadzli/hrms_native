<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$requestid=getMyCookies("reportrecruita");
	$companyid=getMyCookies("reportrecruitb");
	$divisionid=getMyCookies("reportrecruitc");
	$deptid=getMyCookies("reportrecruitd");
	$titleid=getMyCookies("reportrecruite");
	
	if($_POST["view"]){
		$requestid=str_replace("*", "", $_POST["requestid"]);
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		
		if(!empty($requestid)){
			$WHERE="`tbrctpersinfa`.`requestid` = '$requestid'";
		}
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" AND `tbrctplana`.`company` = '$companyid'";
			}else{
				$WHERE.="`tbrctplana`.`company` = '$companyid'";
			}
		}
		
		if(!empty($divisionid)){
			if(!empty($WHERE)){
				$WHERE.=" AND `tbrctplana`.`division` = '$divisionid'";
			}else{
				$WHERE.="`tbrctplana`.`division` = '$divisionid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" AND `tbrctplana`.`department` = '$deptid'";
			}else{
				$WHERE.="`tbrctplana`.`department` = '$deptid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" AND `tbrctplana`.`title_req` like '%$titleid%'";
			}else{
				$WHERE.="`tbrctplana`.`title_req` like '%$titleid%'";
			}
		}
		
		if(!empty($WHERE)){
			$WHERE=" AND ".$WHERE;
		}
		
		$WHERE="(`tbrctpersinfa`.`flags` = '0' or `tbrctpersinfa`.`flags` = '') ".$WHERE;
		
		$sql=$WHERE;
		
		setMyCookies("reportrecruit", $sql);
		setMyCookies("reportrecruita", $requestid);
		setMyCookies("reportrecruitb", $companyid);
		setMyCookies("reportrecruitc", $divisionid);
		setMyCookies("reportrecruitd", $deptid);
		setMyCookies("reportrecruite", $titleid);
		
		echo "
<script language='javascript'>
window.location='".$uri."?menu=rptrctpendingarpt.php';
</script>
";
	}
	
	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
		$page=1;
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
	}else if($_POST["clear"]){
		clear();
	}
	
	function clear(){
		global $requestid;global $companyid;global $divisionid;global $deptid;global $titleid;
		
		$requestid="*";$companyid="*";$divisionid="*";$deptid="*";$titleid="*";
		
		clearMyCookies("reportrecruit");
		clearMyCookies("reportrecruita");
		clearMyCookies("reportrecruitb");
		clearMyCookies("reportrecruitc");
		clearMyCookies("reportrecruitd");
		clearMyCookies("reportrecruite");
	}
	
	if(empty($requestid)) $requestid="*";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Report Applicant Pending</title>
<?php echo $grabber; ?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcREQ").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcREQ").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
	}
</script>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Applicant Pending Report</p>
<form action="<?php echo $uri;?>?menu=rptrctpendinga.php" method="post" name="frmRCT">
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
        <td width="123" height="27"><strong>Request ID</strong></td>
        <td width="713">
        <input type="text" name="requestid" id="requestid" value="<?php echo $requestid;?>" readonly="readonly" style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid">
        <option value=""> *</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtcompanya`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$comp=$data['companyid'].','.$data['companyname'];
				$ya=(strtolower($companyid)== strtolower($comp))?"selected":"";
				echo "<option value='$comp' $ya> $comp</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid">
        <option value=""> *</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divisionid)== strtolower($divs))?"selected":"";
				echo "<option value='$divs' $ya> $divs</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid">
        <option value=""> *</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$dept=$data['deptid'].','.$data['deptname'];
				$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
				echo "<option value='$dept' $ya> $dept</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Title</strong></td>
        <td>
        <select name="titleid" id="titleid">
        <option value=""> *</option>
        <?php 
			$sqlquery="SELECT * FROM `tbttitlea`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$title=$data['titleid'].','.$data['titlename'];
				$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
				echo "<option value='$title' $ya> $title</option>";
			} 
		?>
        </select>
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmRCT.action='<?php echo $uri; ?>?menu=rptrctpendinga.php';frmRCT.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListPlanRCT("frmRCT");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>