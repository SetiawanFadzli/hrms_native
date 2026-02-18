<?php
  	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
  	getSystem();
  
  	$keico_username=getMyCookies("keico_username");
  
  	$valuemenu="tbrctlistplana.php";
  	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
  	$hal="Log Employee Planning For Job Applicant";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
  
  	$n=0;
  	$query="select * from `tbttitlea`";
  	$mysql=sql_query($query);
  	while($r=sql_fetch_array($mysql)){
	  	$n++;
	  	$ttlid[$n]=$r['titleid'];
	  	$ttlnm[$n]=$r['titlename'];
	  	$ttlfull[$n]=$r['titleid'].",".$r['titlename'];
  	}  
	
	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
	}
  
  	if($_POST["addrow1"] || $_POST["addrow2"] || $_POST["addrow3"] || $_POST["addrow4"] || $_POST["addrow5"]){
   		if($_POST["addrow1"]){ getPOST(); $row1++;}
  		if($_POST["addrow2"]){ getPOST(); $row2++;}
  		if($_POST["addrow3"]){ getPOST(); $row3++;}
		if($_POST["addrow4"]){ getPOST(); $row4++;}
		if($_POST["addrow5"]){ getPOST(); $row5++;}
  	}else if($_POST["save"]){
    	getPOST();
	
		if(getMyCookies("requestidrct")==""){
	   		if ($fndmenu>0){
		 		if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	   		}else{
	     		$authorized=0;
	   		}
	
	  		if ($authorized==1){
	    		$query="insert into `tbrctplana` (`requestid`, `close_date`, `empid`, `name`, `companyid`, `divisionid`, ";
				$query.="`deptid`, `titleid`, `positionid`, `projectid`, `lokasi`, `reportto`, `prmry_func`, `qualify`, `company`, ";
				$query.="`division`, `department`, `title_req`, `updated`, `username`) values ('$requestid', '$datepicker', '$empid', ";
				$query.="'$name', '$companyid', '$divisionid', '$deptid', '$titleid', '$positionid', '$projectid', '$lokasi', '$report', ";
				$query.="'$prifunc', '$qualifies', '$company', '$division', '$department', '$listttl', '$now', '$keico_username')";
				$aktif=0;
	  		}else{
				$msg="You don't have access to write data..";
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
	  		}
		}else{
	  		if ($fndmenu>0){
		 		if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	   		}else{
	     		$authorized=0;
	   		}
	
	 		if ($authorized==1){
	    		$query="update `tbrctplana` set `qualify`='$qualifies', `reportto`='$report', `prmry_func`='$prifunc', ";
	    		$query.="`updated`='$now',`username`='$keico_username', `projectid`='$projectid', `lokasi`= '$lokasi', `positionid` ";
				$query.="= '$positionid', `department`='$department', `title_req`='$listttl', `company`='$company', `division` ";
				$query.="='$division', `close_date`='$datepicker' where `requestid` = '$requestid'";
				$aktif=1;
	  		}else{
				$msg="You don't have access to update data..";
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
	  		}
		}
	
		$hasil=sql_query($query);
		if ($hasil){
	  		if ($authorized==1){
		    	if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $requestid);
					}else{
						Log_User("Update", $hal, $requestid);
					}
				}
	  
		  		$query="delete from `tbrctplandutiesa` where `requestid`='$requestid'";
		  		sql_query($query);
		
		  		$query="delete from `tbrctplanothera` where `requestid`='$requestid'";
		  		sql_query($query);
		
		  		$query="delete from `tbrctplanqualifya` where `requestid`='$requestid'";
		  		sql_query($query);
		
		  		$query="delete from `tbrctplanrequirea` where `requestid`='$requestid'";
		  		sql_query($query);
		
		  		$query="delete from `tbrctplanphysicala` where `requestid`='$requestid'";
		 		sql_query($query);
		
		  		for ($i=1;$i<=$row1;$i++){
					if (!empty($duties[$i])){
			  			$query="insert into `tbrctplandutiesa` values ('$requestid', '$empid', '$name', '$companyid', ";
			  			$query.="'$divisionid', '$deptid', '$titleid', '".$duties[$i]."', '$now', '$keico_username')";
			
			  			sql_query($query);
					}
		  		}
		
		  		for ($i=1;$i<=$row2;$i++){
					if (!empty($other[$i])){
			  			$query="insert into `tbrctplanothera` values ('$requestid', '$empid', '$name', '$companyid', ";
			  			$query.="'$divisionid', '$deptid', '$titleid', '".$other[$i]."', '$now', '$keico_username')";
			
			  			sql_query($query);
					}	
		  		}
		
		  		for ($i=1;$i<=$row3;$i++){
					if (!empty($qualify[$i])){
			  			$query="insert into `tbrctplanqualifya` values ('$requestid', '$empid', '$name', '$companyid', ";
			  			$query.="'$divisionid', '$deptid', '$titleid', '".$qualify[$i]."', '$now', '$keico_username')";
			
			  			sql_query($query);
					}	
		  		}
		
		 		for ($i=1;$i<=$row4;$i++){
					if (!empty($require[$i])){
			  			$query="insert into `tbrctplanrequirea` values( '$requestid', '$empid', '$name', '$companyid', ";
			  			$query.="'$divisionid', '$deptid', '$titleid', '".$require[$i]."', '$now', '$keico_username')";
			
			  			sql_query($query);
					}	
		  		}
		
		  		for ($i=1;$i<=$row5;$i++){
					if (!empty($physical[$i])){
			  			$query="insert into `tbrctplanphysicala` values ('$requestid', '$empid', '$name', '$companyid', ";
			  			$query.="'$divisionid', '$deptid', '$titleid', '".$physical[$i]."', '$now', '$keico_username')";
			
			  			sql_query($query);
					}	
		  		}
		  
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbrctlistplana.php';</script>";
	 		}
		}else{
	  		if(empty($msg)){ $msg="Save process fail."; echo "<script language='javascript'>alert('Save process fail..');</script>";}	
		}
  	}else if ($_POST["clear"]){
  		clear();
  	}else{	
		$requestid=getMyCookies("requestidrct");
		if(strtolower($_GET["action"]) == "selected" && !empty($_GET["reqid"])){
			$requestid=$_GET["reqid"];
			$query="select * from `tbrctrequesta` where `requestid`='$requestid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") + 3, date("d"), date("Y")));
		}else{
			$query="select * from `tbrctplana` where `requestid`='$requestid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$datepicker=$r['close_date'];
		}
		
		if ($r){		
	  		$empid=$r['empid'];
	  		$name=$r['name'];
	  		$companyid=$r['companyid'];
	  		$positionid=$r['positionid'];
			if(strtolower($positionid) == "001,director"){
				$divisionid="===All Branch===";
				$deptid="===All Branch===";
				$titleid="===All Branch===";
			}else if(strtolower($positionid) == "002,head division"){
				$divisionid=$r['divisionid'];
				$deptid="===All Branch===";
				$titleid="===All Branch===";
			}else if(strtolower($positionid) == "003,head department"){
				$divisionid=$r['divisionid'];
				$deptid=$r['deptid'];
				$titleid="===All Branch===";
			}else{
				$divisionid=$r['divisionid'];
				$deptid=$r['deptid'];
				$titleid=$r['titleid'];
			}
	  		$projectid=$r['projectid'];
	  		$lokasi=$r['lokasi'];
	  		$qualifies=$r['qualify'];
	  		$report=$r['reportto'];
	  		$prifunc=$r['prmry_func'];
	  		$company=$r['company'];
	  		$division=$r['division'];
	  		$department=$r['department'];
	  		$lists=explode("^", $r['title_req']);
		
	  		$n=0;
		
	  		$ttlchk=array();
	  		for($i=0;$i<count($lists);$i++){
		  		$fnd=intval(@array_search($lists[$i], $ttlfull));
		  		if($fnd != 0) $ttlchk[$fnd]="checked";
	  		}
	  
	    	$query="select * from `tbrctplandutiesa` where `requestid`='$requestid'";
			$query.=" order by `duties` asc";
			$mysql=sql_query($query);
			$row1=0;
			while($r=sql_fetch_array($mysql)){
		  		$row1++;
		  		$duties[$row1]=$r['duties'];
			}
		
			$query="select * from `tbrctplanothera` where `requestid`='$requestid'";
			$query.=" order by `other` asc";
			$mysql=sql_query($query);
			$row2=0;
			while($r=sql_fetch_array($mysql)){
		  		$row2++;
		  		$other[$row2]=$r['other'];
			}
		
			$query="select * from `tbrctplanqualifya` where `requestid`='$requestid'";
			$query.=" order by `qualify` asc";
			$mysql=sql_query($query);
			$row3=0;
			while($r=sql_fetch_array($mysql)){
		  		$row3++;
		  		$qualify[$row3]=$r['qualify'];
			}
		
			$query="select * from `tbrctplanrequirea` where `requestid`='$requestid'";
			$query.=" order by `requires` asc";
			$mysql=sql_query($query);
			$row4=0;
			while($r=sql_fetch_array($mysql)){
		  		$row4++;
		  		$require[$row4]=$r['requires'];
			}
		
			$query="select * from `tbrctplanphysicala` where `requestid`='$requestid'";
			$query.=" order by `physical` asc";
			$mysql=sql_query($query);
			$row5=0;
			while($r=sql_fetch_array($mysql)){
		  		$row5++;
		  		$physical[$row5]=$r['physical'];
			}
		}
  	}
  
  	function getPOST(){
		global $requestid;global $empid;global $name;global $companyid;global $divisionid;global $company;global $division;
		global $deptid;global $titleid;global $projectid;global $positionid;global $lokasi;global $qualifies;global $report;
		global $prifunc;global $row1;global $row2;global $row3;global $row4;global $row5;global $duties;global $other;
		global $physical;global $require;global $qualify;global $department;global $ttlfull;global $ttlid;global $ttlnm;
		global $ttlchk;global $listttl;global $datepicker;
	
		$requestid=$_POST["requestid"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["company"];
		$deptid=$_POST["dept"];
		$positionid=$_POST["positionid"];
		$divisionid=$_POST["division"];
		$titleid=$_POST["title"];
		$company=$_POST["companyid"];
		$division=$_POST["divisionid"];
		$projectid=$_POST["projectid"];
		$department=$_POST["department"];
		$lokasi=$_POST["lokasi"];
		$qualifies=$_POST["qualify"];
		$report=$_POST["report"];
		$prifunc=$_POST["prifunc"];
		$datepicker=$_POST["datepicker"];
		$ttlchk=array();
		$listttl="";
	
		for ($i=1;$i<=count($ttlid);$i++){
	  		if($_POST["chkttl".$i] == "on") {
		  		$ttlchk[$i]="checked"; 
		  		$listttl.=$ttlid[$i].",".$ttlnm[$i]."^"; 
	  		}else{
		  		$ttlchk[$i]="";
	  		}
		}
	
		$listttl=(substr($listttl, strlen($listttl) - 1, 1) == "^")?substr($listttl, 0, strlen($listttl) - 1):$listttl;
	
		$row1=$_POST["row1"];
		$row2=$_POST["row2"];
		$row3=$_POST["row3"];
		$row4=$_POST["row4"];
		$row5=$_POST["row5"];
	
		for ($i=1;$i<=$row1;$i++){
	  		$duties[$i]=$_POST["duties".$i];
		}
	
		for ($i=1;$i<=$row2;$i++){
	 		 $other[$i]=$_POST["other".$i];
		}
	
		for ($i=1;$i<=$row3;$i++){
	  		$qualify[$i]=$_POST["qualify".$i];
		}
	
		for ($i=1;$i<=$row4;$i++){
	  		$require[$i]=$_POST["require".$i];
		}
	
		for ($i=1;$i<=$row5;$i++){
	  		$physical[$i]=$_POST["physical".$i];
		}
 	}
  
	$property="readonly='readonly'; style='background:#FFFFFF;'";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -&gt; Planning</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		if (document.getElementById("requestid").value!=""){
			if (confirm("Do you want to save this data ?!")){
				return cekDate('datepicker');
			}else{
				return false;
			}
		}else{
			alert('Request ID can`t empty...');
			return false;
		}
	}

	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function selectChange(varID){
		var company=document.getElementById("companyid").value;
		var division=document.getElementById("divisionid").value
		var department=document.getElementById("department").value;
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_getorganization.php?company="+company+"&division="+division+"&department="+department;
			dataSource+="&iddiv="+varID;
		
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					varIDS.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			
			XMLHttpRequestObject.send(null);
		}
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcREQ").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcREQ").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Employee Planning For Job Applicant</p>
<form action="<?php echo $uri; ?>?menu=tbrctplana.php" method="post" name="frmRCT">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
  <td height="30" colspan="4" class="title_in_box1">Request By</td>
  </tr>
  <tr>
  <td height="5" colspan="4"></td>
  </tr>
  <tr>
  <td width="136" height="25"><strong>Request ID</strong></td>
  <td width="299" >
  <?php
  	if (getMyCookies("requestidrct")==""){
  ?>
  <input name="requestid" type="text" id="requestid" value="<?php echo $requestid; ?>" size="22" <?php echo $property;?>/>
  <input type="button" name="searchreq" id="searchreq" value=" search " onClick="showFind()">
  <?php
	}else{
  ?>
  <input name="requestid" type="text" id="requestid" value="<?php echo $requestid; ?>" size="34" <?php echo $property;?>/>
  <?php
	}
  ?>
  </td>
  <td width="163"><strong>Position</strong></td>
  <td><input name="positionid" type="text" id="positionid" size="34" value="<?php echo $positionid;?>" <?php echo $property;?>/></td>
  </tr>
  <tr>
  <td width="136" height="25"><strong>Close Date</strong></td>
  <td width="299" >
  <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
  <td width="163"><strong>Division</strong></td>
  <td><input name="division" type="text" id="division" size="34" value="<?php echo $divisionid;?>" <?php echo $property;?>/></td>
  </tr>
  <tr>
  <td height="25"><strong>Employee ID</strong></td>
  <td><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="34" <?php echo $property;?>/></td>
  <td><strong>Department</strong></td>
  <td><input name="dept" type="text" id="dept" size="34" value="<?php echo $deptid;?>" <?php echo $property;?>/></td>
  </tr>
  <tr>
  <td width="136" height="25"><strong>Name</strong></td>
  <td><input name="name" type="text" id="name" value="<?php echo $name; ?>" size="34"/ <?php echo $property;?>></td>
  <td><strong>Title</strong></td>
  <td valign="top"><input name="title" type="text" id="title" size="34" value="<?php echo $titleid;?>" <?php echo $property;?>></td>
  </tr>
  <tr>
  <td height="25"><strong>Company</strong></td>
  <td><input name="company" type="text" id="company" size="34" value="<?php echo $companyid;?>" <?php echo $property;?>></td>
  <td>&nbsp;</td>
  <td width="226">&nbsp;</td>
  </tr>
  </table>
  </td>
  </tr>
  <tr>
  <td height="5" colspan="4"></td>
  </tr>
  </table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" class="title_in_box2">Job Applicant Requires</td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="123" height="25"><strong>Project</strong></td>
<td width="713" ><select name="projectid" id="projectid">
  <option value=""> ===Select One=== </option>
  <?php
		$query="select * from `tbtprocntrcta` WHERE `statusid` <> '2,Not Active' order by `projectid` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$projct=$r['projectid'];
			$ya=($projct==$projectid)?"selected":"";
			echo "<option value='$projct' $ya> $projct</option>";
		}
	?>
</select></td>
</tr>
<tr>
<td width="123" height="25" style="padding-top:3px; padding-bottom:2px" valign="top"><strong>Location</strong></td>
<td style="padding-top:3px; padding-bottom:2px" valign="top"><textarea name="lokasi" rows="3" id="lokasi" style="width:100%"><?php echo $lokasi;?></textarea></td>
</tr>
<tr>
<td height="25"><strong>Report To</strong></td>
<td><input name="report" type="text" id="report" value="<?php echo $report;?>" size="34" /></td>
</tr>
<tr>
<td height="25"><strong>Company</strong></td>
<td><select name="companyid" id="companyid" onChange="selectChange('divisionlist');">
  <option value=""> ===Select One=== </option>
  <?php 
		$sqlquery="SELECT * FROM `tbtcompanya`";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$comp=$data['companyid'].','.$data['companyname'];
			$ya=(strtolower($company)== strtolower($comp))?"selected":"";
			echo "<option value='$comp' $ya> $comp</option>";
		} 
	?>
</select></td>
</tr>
<tr>
<td height="25"><strong>Division</strong></td>
<td>
<div id='divisionlist'>
<select name="divisionid" id="divisionid"  onChange="selectChange('departmentlist');">
<option value=""> ===Select One=== </option>
<?php 
$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$company'";
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){ 
	$divs=$data['divisionid'].','.$data['divisionname'];
	$ya=(strtolower($division)== strtolower($divs))?"selected":"";
	echo "<option value='$divs' $ya> $divs</option>";
} 
?>
</select>
</div>
</td>
</tr>
<tr>
<td height="25"><strong>Department</strong></td>
<td><div id='departmentlist'>
<select name="department" id="department" onChange="selectChange('positionlist');">
<option value=""> ===Select One=== </option>
<?php 
$sqlquery="SELECT * FROM `tbtdepta` where `tbtdepta`.`branchfrid` = '$division'";
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){ 
	$dept=$data['deptid'].','.$data['deptname'];
	$ya=(strtolower($department)== strtolower($dept))?"selected":"";
	echo "<option value='$dept' $ya> $dept</option>";
} 
?>
</select>
</div>
</td>
</tr>
<tr>
<td height="25" style="padding-top:3px; padding-bottom:2px" valign="top"><strong>Title</strong></td>
<td style="padding-top:3px; padding-bottom:2px" valign="top">
<div id="positionlist">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<?php
$numttl=count($ttlid);
		
if($numttl % 3 != 0) $numttl = $numttl  + ($numttl % 3);
		
$rnttl=0;
		
for ($i=1;$i<=$numttl;$i++){
	$rnttl++;
	if($rnttl == 1){ echo "<tr>";}
			
	if(!empty($ttlid[$i])){
		$query="select * from `tbttitlea` where `branchfrid`='$department' and `titleid`='".$ttlid[$i]."' ";
		$query.="order by `titlename` asc";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$a="";
			$color="";
		}else{
			$a="disabled";
			$color="color:#CCCCCC";
		}
				
		echo "<td width='200' style='padding:1px'><input name='chkttl".$i."' type='checkbox' $a ".$ttlchk[$i]."/>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp;<span style='$color'>".$ttlnm[$i]."</span></td>";		
	}else{
		echo "<td width='200'></td>";
	}
			
	if($rnttl == 3){ echo "</tr>"; $rnttl = 0;}
}
?>
</table>
</div>
</td>
</tr>
<tr>
<td height="10" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Qualification</td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27"><textarea name="qualify" id="qualify" cols="76" rows="5" style="width:100%"><?php echo $qualifies;?></textarea></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Primary Function</td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27"><textarea name="prifunc" id="prifunc" cols="76" rows="5" style="width:100%"><?php echo $prifunc;?></textarea></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Duties &amp; Responsibility</td>
  </tr>
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr bgcolor="#F9F9F9">
        <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
        <td width="95%" align="center" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
        </tr>
        <?php
		  $row1=(intval($row1)==0)?1:intval($row1);
		  for ($i=1;$i<=$row1;$i++){
		?>
      <tr>
        <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
        <td style="border:1px solid #CCCCCC; border-top:0;"><input name="duties<?php echo $i;?>" type="text" id="duties<?php echo $i;?>" value="<?php echo $duties[$i];?>" style="width:100%" /></td>
        </tr>
        <?php
		  }
		?>
    </table>
    <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
      <input name="addrow1" type="submit" class="button_add" value="Add Row" />
      <input type="hidden" name="row1" id="row1" value="<?php echo $row1;?>" />
    </div>
    </td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Qualification Need &amp; Skills</td>
  </tr>
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr bgcolor="#F9F9F9">
        <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
        <td width="95%" align="center" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
      </tr>
      <?php
		  $row3=(intval($row3)==0)?1:intval($row3);
		  for ($i=1;$i<=$row3;$i++){
		?>
      <tr>
        <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
        <td style="border:1px solid #CCCCCC; border-top:0;"><input name="qualify<?php echo $i;?>" type="text" id="qualify<?php echo $i;?>" size="36" value="<?php echo $qualify[$i];?>" style="width:100%" /></td>
      </tr>
      <?php
		  }
	  ?>
    </table>
      <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
        <input name="addrow3" type="submit" class="button_add" value="Add Row" />
        <input type="hidden" name="row3" id="row3" value="<?php echo $row3;?>" />
      </div></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Physical Requirement / Work Environment</td>
  </tr>
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr bgcolor="#F9F9F9">
        <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
        <td width="95%" align="center" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
      </tr>
      <?php
		  $row5=(intval($row5)==0)?1:intval($row5);
		  for ($i=1;$i<=$row5;$i++){
		?>
      <tr>
        <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
        <td style="border:1px solid #CCCCCC; border-top:0;"><input name="physical<?php echo $i;?>" type="text" id="physical<?php echo $i;?>" size="36" value="<?php echo $physical[$i];?>" style="width:100%" /></td>
      </tr>
      <?php
		  }
	  ?>
    </table>
      <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
        <input name="addrow5" type="submit" class="button_add" value="Add Row" />
        <input type="hidden" name="row5" id="row5" value="<?php echo $row5;?>" />
      </div></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Other Function &amp; Responsibilities</td>
  </tr>
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr bgcolor="#F9F9F9">
        <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
        <td width="95%" align="center" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
      </tr>
      <?php
		  $row2=(intval($row2)==0)?1:intval($row2);
		  for ($i=1;$i<=$row2;$i++){
		?>
      <tr>
        <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
        <td style="border:1px solid #CCCCCC; border-top:0;"><input name="other<?php echo $i;?>" type="text" id="other<?php echo $i;?>" size="36" value="<?php echo $other[$i];?>" style="width:100%" /></td>
      </tr>
      <?php
		  }
	  ?>
    </table>
      <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
        <input name="addrow2" type="submit" class="button_add" value="Add Row" />
        <input type="hidden" name="row2" id="row2" value="<?php echo $row2;?>" />
      </div></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td height="25" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Require License / Certification</td>
  </tr>
  <tr>
    <td height="10"></td>
  </tr>
  <tr>
    <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr bgcolor="#F9F9F9">
        <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
        <td width="95%" align="center" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
      </tr>
      <?php
		  $row4=(intval($row4)==0)?1:intval($row4);
		  for ($i=1;$i<=$row4;$i++){
		?>
      <tr>
        <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
        <td style="border:1px solid #CCCCCC; border-top:0;"><input name="require<?php echo $i;?>" type="text" id="require<?php echo $i;?>" size="36" value="<?php echo $require[$i];?>" style="width:100%" /></td>
      </tr>
      <?php
		  }
	  ?>
    </table>
      <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
        <input name="addrow4" type="submit" class="button_add" value="Add Row" />
        <input type="hidden" name="row4" id="row4" value="<?php echo $row4;?>" />
      </div></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
</table>
</td>
</tr>
<tr>
<td height="5" colspan="4"></td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" class="title_in_box2">Control Form</td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
<input type="submit" name="reload" class="button_other" value="Reload">
<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbrctlistplana.php'">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?></td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div> 
</div>   
<?php printListReqPlan("frmRCT");?>
</form>
</body>
</html>