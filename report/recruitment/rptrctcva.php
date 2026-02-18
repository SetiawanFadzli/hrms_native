<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_GET["to"]==2){
		$empid=$_GET["a"];
		$requestid=$_GET["requestid"];
	}else{
		$empid=$_GET["empid"];
		$requestid=$_GET["a"];
	}
	
	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		$page=1;
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind2();'";
		$page=1;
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
	
	$empid=str_replace("*", "", $empid);
	$query="select * from `tbrctpersinfa` where `empid` = '$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_POST["clear"]){$empid="*";$companyid="*";$divisionid="*";$deptid="*";$titleid="*";$requestid="*";}
	if(empty($requestid)) $requestid="*";	
	if(empty($empid)){$empid="*";$name="*";}
?>
<html>
<head>
<title>Recruitment -> Curiculum Vitae</title>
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
<p class="title_top_content">Curiculum Vitae</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptrctcvarpt.php" runat="server" name="frmRCT">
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
        <td width="124" height="27"><strong>Request ID</strong></td>
        <td width="712">
        <input type="text" name="requestid" id="requestid" value="<?php echo $requestid;?>" style="background:#FFF"/>
        <input type="button" name="searchreq" id="search" value="search" onClick="showFind();"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Recruit ID</strong></td>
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
        <td height="27" valign="middle"><strong>Position</strong></td>
        <td>
        <select name="positionid" id="positionid" onChange="frmTable.submit();">
        <option value="">*</option>
        <?php 		
			$arrPos=array(1=>"001,Director", "002,Head Division", "003,Head Department", "004,Manager", "005,Project Manager", 
							 "006,Commissioning Site Leader", "007,Superintendent", "008,Supervisor", "009,Technician", "010,Staff", 
							 "011,Driver", "012,Office Boy");
			for($i=1;$i<=count($arrPos);$i++){ 
				$pos=$arrPos[$i];
				$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
				echo "<option value='$pos' $ya> $pos</option>";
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
			$sqlquery="SELECT * FROM `tbttitlea`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titles=$data['titleid'].','.$data['titlename'];
				$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
				echo "<option value='$titles' $ya> $titles</option>";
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmCV.action='<?php echo $uri; ?>?menu=rptrctcva.php';frmCV.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printList("frmRCT", "applicant");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>