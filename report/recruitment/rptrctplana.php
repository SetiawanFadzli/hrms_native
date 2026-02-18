<?php
	include "function_file/function_getsys.php";
	require_once "function_file/function_paging.php";
	getSystem();		
	
	$QUERY="";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_POST["view"]){
		createCOOKIE();
		
		header("location:".$uri."?menu=rptrctplanarpt.php");
		exit;
	}else if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["tfind"];
		$page=1;
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$page=1;
		$load="onLoad='showFind2();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
		$empid=$_GET["empid"];	
		if(empty($empid)) $empid=$_POST["empid"];
		if(empty($requestid)) $requestid=$_POST["requestid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
	}
	
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if (empty($empid) || $empid == "*"){ $empid="*"; $name="*";}
	if (empty($requestid) || $requestid == "*")  $requestid="*"; 
	
	function createCOOKIE(){
		global $empid;global $requestid;global $companyid;global $divisionid;global $deptid;global $titleid;	
		global $QUERY;	
		
		$empid=str_replace("*", "", $_POST["empid"]);
		$requestid=str_replace("*", "", $_POST["requestid"]);
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		
		if(!empty($empid)){
			$QUERY="`empid` = '$empid'";	
		}
		
		if(!empty($requestid)){
			if (!empty($QUERY)){
				$QUERY.=" and `requestid` = '$requestid'";
			}else{
				$QUERY="`requestid` = '$requestid'";	
			}
		}
		
		if(!empty($companyid)){
			if (!empty($QUERY)){
				$QUERY.=" and `companyid` = '$companyid'";
			}else{
				$QUERY="`companyid` = '$companyid'";	
			}
		}
		
		if(!empty($divisionid)){
			if (!empty($QUERY)){
				$QUERY.=" and `divisionid` = '$divisionid'";
			}else{
				$QUERY="`divisionid` = '$divisionid'";	
			}
		}
		
		if(!empty($deptid)){
			if (!empty($QUERY)){
				$QUERY.=" and `deptid` = '$deptid'";
			}else{
				$QUERY="`deptid` = '$deptid'";	
			}
		}
		
		if(!empty($titleid)){
			if (!empty($QUERY)){
				$QUERY.=" and `titleid` = '$titleid'";
			}else{
				$QUERY="`titleid` = '$titleid'";	
			}
		}
		
		if (!empty($QUERY)) $QUERY = " WHERE ".$QUERY;
		
		setMyCookies("empidrct", $empid);
		setMyCookies("requestidrct", $requestid);
		setMyCookies("companyidrct", $companyid);
		setMyCookies("divisionidrct", $divisionid);
		setMyCookies("deptidrct", $deptid);
		setMyCookies("titleidrct", $titleid);
		setMyCookies("queryrct", $QUERY);		
	}
	
	function destroyCOOKIE(){
		clearMyCookies("empidrct");
		clearMyCookies("requestidrct");
		clearMyCookies("companyidrct");
		clearMyCookies("divisionidrct");
		clearMyCookies("deptidrct");
		clearMyCookies("titleidrct");
		clearMyCookies("queryrct");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Planning Applicant Report</title>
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
		document.getElementById("srcREQ").style.display="none";	
		document.getElementById("srcEMP").style.display="none";	
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcREQ").style.display="block";	
		document.getElementById("srcEMP").style.display="none";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcREQ").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Employee Planning For Job Applicant Report</p>
<form name="frmCV" method="post" action="<?php echo $uri;?>?menu=rptrctplana.php">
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
        <input type="text" name="requestid" id="requestid" value="<?php echo $requestid;?>" style="background:#FFF"/>
        <input type="button" name="searchreq" id="search" value="search" onClick="showFind();"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Employee ID</strong></td>
        <td>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind2();"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="35" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmCV.action='<?php echo $uri;?>?menu=rptrctplana.php';frmCV.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printList("frmRCT");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>