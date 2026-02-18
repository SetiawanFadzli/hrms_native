<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprcoreanswa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Core Performance";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
	if($_POST["search"]){
		$from_years=$_POST["from_years"];$from_month=$_POST["from_month"];$opt1=$_POST["opt1"];
		
		setMyCookies("periodeapr", $from_years."-".$from_month);
		clearMyCookies("coreapr");
		setMyCookies("optapr", $opt1);
		
		header("location:tblstempinfa.php?callphp=tbaprcoreanswa.php");
	}else if($_POST["search2"]){
		$empid=$_POST["empid"];$titleid=$_POST["titleid"];$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];$positionid=$_POST["positionid"];$from_years=$_POST["from_years"];
		$from_month=$_POST["from_month"];$core=$_POST["core"];$opt1=$_POST["opt1"];
		
		setMyCookies("empidapr", $empid);
		setMyCookies("divapr", $divisionid);
		setMyCookies("deptapr", $deptid);
		setMyCookies("titleapr", $titleid);
		setMyCookies("posapr", $positionid);
		setMyCookies("periodeapr", $from_years."-".$from_month);
		setMyCookies("coreapr", $core);
		setMyCookies("optapr", $opt1);
		
		header("location:tblstempinfa2.php?callphp=tbaprcoreanswa.php");
	}else if(strtolower($_GET["action"]) == "selectuser"){
		$empid=$_GET["empid"];
		$from_years=substr(getMyCookies("periodeapr"), 0, 4);
		$from_month=substr(getMyCookies("periodeapr"), 5, 2);
		$core=getMyCookies("coreapr");
		$opt1=getMyCookies("optapr");
		
		getDataCore();
	}else if(strtolower($_GET["action"]) == "selectuser2"){
		$empid=getMyCookies("empidapr");
		$from_years=substr(getMyCookies("periodeapr"), 0, 4);
		$from_month=substr(getMyCookies("periodeapr"), 5, 2);
		$core=getMyCookies("coreapr");
		$empid2=$_GET["empid"];
		$opt1=getMyCookies("optapr");
		
		getDataCore();
	}else if($_POST["save"]){
		$empid=$_POST["empid"];
		$empid2=$_POST["empid2"];
		$titleid2=$_POST["titleid2"];
		$positionid2=$_POST["positionid2"];
		$from_years=$_POST["from_years"];
		$from_month=$_POST["from_month"];
		$datefr=$from_years."-".$from_month;
		$core=$_POST["core"];
		$opt1=$_POST["opt1"];
		$n=intval($_POST["n"]);
		
		$value1=0;
		$value2=0;
		
		for($i=1;$i<=$n;$i++){			
			if($_POST["answ1".$i]!=""){
				$answer1.=(intval($_POST["answ1".$i]) < 1)?1:intval($_POST["answ1".$i]);
			}
			
			if($_POST["answ2".$i]!=""){
				$answer2.=(intval($_POST["answ2".$i]) > 4)?4:intval($_POST["answ2".$i]);
			}
			
			$conclusionansw1.=$_POST["comment1".$i];
			$conclusionansw2.=$_POST["comment2".$i];
			
			if($_POST["answ1".$i]!=""){
				$answ1[$i]=(intval($_POST["answ1".$i]) < 1)?1:intval($_POST["answ1".$i]);
			}
			
			if($_POST["answ2".$i]!=""){
				$answ2[$i]=(intval($_POST["answ2".$i]) < 1)?1:intval($_POST["answ2".$i]);
			}
			
			$conclusion1[$i]=$_POST["comment1".$i];
			$conclusion2[$i]=$_POST["comment2".$i];
			$value1+=$answ1[$i];
			$value2+=$answ2[$i];
			
			$answer1.=",";
			$answer2.=",";
			$conclusionansw1.="^";
			$conclusionansw2.="^";
		}
		
		if($n!=0){ $answer1 = substr($answer1, 0, strlen($answer1) - 1);}
		if($n!=0){ $answer2 = substr($answer2, 0, strlen($answer2) - 1);}
		if($n!=0){ $conclusionansw1 = substr($conclusionansw1, 0, strlen($conclusionansw1) - 1);}
		if($n!=0){ $conclusionansw2 = substr($conclusionansw2, 0, strlen($conclusionansw2) - 1);}
		
		if(empty($core)){
			$msg="Save process fail.. Assessment empty...";
		}else if(strtolower($core) == "sub ordinates" && empty($empid2)){
			$msg="Save process fail.. Appraiser ID empty...";
		}else{
			if (strtolower($core) == "self"){	
				$query="select * from `tbaprcoreanswa` where `appraiserid` = '$empid' and `yearfr` = '$datefr' ";
				$query.="and `type_status` = '$opt1'";
			}else if(strtolower($core) == "sub ordinates"){
				$query="select * from `tbaprcoreanswa` where `empid` = '$empid' and `appraiserid` = '$empid2' and ";
				$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
				$WHERE=" where `empid` = '$empid' and `appraiserid` = '$empid2' and `yearfr` = '$datefr' and ";
				$WHERE.="`type_status` = '$opt1'";
				$exe=@mysql_query($query);
				$row=@mysql_fetch_array($exe);
				if(!$row){
					$query="select * from `tbaprcoreanswa` where `appraiserid` = '$empid2' and ";
					$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
					$WHERE=" where `appraiserid` = '$empid2' and `yearfr` = '$datefr' and ";
					$WHERE.="`type_status` = '$opt1'";
				}
			}
				
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			if(!$r){			
				if (strtolower($core) == "self"){
					$query="insert into `tbaprcoreanswa` (`appraiserid`, `titleid`, `positionid`, `yearfr`, ";
					$query.="`type_status`, `answer1_level`, `answer2_level`, `answer1_value`, `answer2_value`, ";
					$query.="`conclusion1`, `conclusion2`, `updated`) values ('$empid', '$titleid2', '$positionid2', ";
					$query.="'$datefr', '$opt1', '$answer1', '$answer2', '$value1', '$value2', '$conclusionansw1', ";
					$query.="'$conclusionansw2', '$now')";
				}else{
					$query="insert into `tbaprcoreanswa` (`empid`, `appraiserid`, `titleid`, `positionid`, ";
					$query.="`yearfr`, `type_status`, `answer1_level`, `answer2_level`, `answer1_value`, `answer2_value`, ";
					$query.="`conclusion1`, `conclusion2`, `updated`) values ('$empid', '$empid2', '$titleid2', '$positionid2', ";
					$query.="'$datefr', '$opt1', '$answer1', '$answer2', '$value1', '$value2', '$conclusionansw1', ";
					$query.="'$conclusionansw2', '$now')";
				}
			}else{
				if (strtolower($core) == "self"){
					$query="update `tbaprcoreanswa` set `appraiserid`='$empid', `titleid`='$titleid2', ";
					$query.="`positionid`='$positionid2', `yearfr`='$from_years', `type_status`='$opt1', ";
					$query.="`answer1_level`='$answer1', `answer2_level`='$answer2', `answer1_value`='$value1', ";
					$query.="`answer2_value`='$value2', `conclusion1`='$conclusionansw1', `conclusion2`='$conclusionansw2', ";
					$query.="`updated`='$now'  where `appraiserid` = '$empid' and `yearfr` = '$datefr' and `type_status` = ";
					$query.="'$opt1'";
				}else{
					$query="update `tbaprcoreanswa` set `empid`='$empid', `appraiserid`='$empid2', ";
					$query.="`titleid`='$titleid2', `positionid`='$positionid2', `yearfr`='$datefr', ";
					$query.="`type_status`='$opt1', `answer1_level`='$answer1', `answer2_level`='$answer2', ";
					$query.="`answer1_value`='$value1', `answer2_value`='$value2', `conclusion1`='$conclusionansw1', ";
					$query.="`conclusion2`='$conclusionansw2', `updated`='$now'".$WHERE;
				}
			}
			
			$hasil=@mysql_query($query);
			if($hasil){
				$msg="Save process success...";
			}else{
				$msg="Save process fail...";
			}
		}
	}else{
		$empid=$_POST["empid"];
		if (strtolower($core) == "self" || empty($core)){
			$empid2="";
		}else{
			$empid2=$_POST["empid2"];
		}
		$from_years=$_POST["from_years"];
		$from_month=$_POST["from_month"];
		$core=$_POST["core"];
		$opt1=$_POST["opt1"];
		
		getDataCore();
	}
	
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$divisionid=$r['divisionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$positions=@explode(",", $r['positionid']);
	$positionid=$positions[1];
	$statuses=@explode(",", $r['empstsid']);
	$status=$statuses[1];
	
	$query="select * from `tbaprcoreanswa`  where `empid` = '$empid' and `appraiserid` = '$empid2' and ";
	$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	if(!$r){
		$query="select * from `tbaprcoreanswa` where `appraiserid` = '$empid2' and ";
		$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
	}
	
	$titleid2=$r['titleid'];
	$positionid2=$r['positionid'];
	
	$query="select * from `tbempinfa` where `empid` = '$empid2'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name2=$r['firstname'];
	$name2.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name2.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($titleid2)){
		$titles=@explode(",", $r['titleid']);
		$titleid2=$titles[1];
	}
	
	if(empty($positionid2)){
		$positions=@explode(",", $r['positionid']);
		$positionid2=$positions[1];
	}
	
	if(empty($from_years)) $from_years=date("Y");
	if(empty($from_month)) $from_month=date("m");
	
	function getDataCore(){
		global $empid;global $empid2;global $from_years;global $from_month;global $datefr;global $opt1;
		global $core;global $answ1;global $answ2;global $conclusion1;global $conclusion2;
		
		$answ1=array();$answ2=array();$conclusion1=array();$conclusion2=array();
		
		$datefr=$from_years."-".$from_month;
		
		if (strtolower($core) == "self"){			
			$query="select * from `tbaprcoreanswa` where `appraiserid` = '$empid' and `yearfr` = '$datefr' ";
			$query.="and `type_status` = '$opt1'";
		}else if(strtolower($core) == "sub ordinates"){
			$query="select * from `tbaprcoreanswa` where `empid` = '$empid' and `appraiserid` = '$empid2' and ";
			$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";			
			$exe=@mysql_query($query);
			$row=@mysql_fetch_array($exe);
			if(!$row){
				$query="select * from `tbaprcoreanswa` where `appraiserid` = '$empid2' and ";
				$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
			}
		}
		
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
			
		$answ1s=@explode(",", $r['answer1_level']);
		$answ2s=@explode(",", $r['answer2_level']);
		$conclusion1s=@explode("^", $r['conclusion1']);
		$conclusion2s=@explode("^", $r['conclusion2']);
			
		if (!empty($r['answer1_level'])){
			for($i=1;$i<=count($answ1s);$i++){
				$answ1[$i]=$answ1s[$i-1];
			}
		}
			
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		
		if (!empty($r['conclusion1'])){
			for($i=1;$i<=count($conclusion1s);$i++){
				$conclusion1[$i]=$conclusion1s[$i-1];
			}
		}
		
		if (!empty($r['conclusion2'])){
			for($i=1;$i<=count($conclusion2s);$i++){
				$conclusion2[$i]=$conclusion2s[$i-1];
			}
		}	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Core Performance</title>
<link media="screen" href="style/style.css" type="text/css" rel="stylesheet" />
<script language="javascript" type="text/javascript" src="js/event_keypress.js"></script>
<script language="javascript">
	function tanyaSave(){
		var empid=document.getElementById("empid").value.replace(" ", "");
		var empid2=document.getElementById("empid2").value.replace(" ", "");
		var core=document.getElementById("core").value.replace(" ", "");
		
		if(empid=="" || core==""){
			alert("Can not proceed.. Require is empty..");
			
			return false;
		}else{
			if(core=="SubOrdinates" && empid2==""){
				alert("Can not proceed.. Require is empty (Appraiser ID)..");
				
				return false;
			}else{
				if(confirm("Do yo want to save data ?!")){
					return true;
				}else{
					return false;
				}
			}
		}
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization" style="font-size:11px">Core Performance</span></p>
<form name="frmAPR" method="post" action="tbaprcoreanswa.php">
<div style="border:1px solid #CCC; width:855px; overflow:auto">
<table width="855" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Core Performance Information</strong></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td height="27" scope="row" style="padding:0"><table width="843" border="0" cellspacing="2" cellpadding="2">
<tr>
<td width="145"><strong>Employee ID</strong></td>
<td width="295">
<input name="empid" type="text" id="empid" size="18" readonly style="background:#FFF" value="<?php echo $empid;?>"/>
<input type="submit" name="search" id="search" value=" search " />
<span style="color:#F00; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
</td>
<td width="134"><strong>Assessment</strong></td>
<td width="243">
<?php
if(!empty($positionid)){
	if(strtolower($positionid) != "staff"){
		if(strtolower($positionid) != "supervisor"){
?>
<select name="core" id="core" onChange="frmAPR.submit();">
<option value=""></option>
<?php 
$cores=array(1=>"Self", "Sub Ordinates");
for($i=1;$i<=count($cores);$i++){
	$ya=(strtolower($cores[$i])==strtolower($core))?"selected":"";
	echo "<option value='".$cores[$i]."' $ya> ".$cores[$i]."</option>";
}
?>
</select>
<span style="color:#F00; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
<?php 
		}else{
			echo "<input name='core' id='core' type='text' value='Self' size='13' readonly style='background:#FFF'>";
		}
	}else{
		echo "<input name='core' id='core' type='text' value='Self' size='13' readonly style='background:#FFF'>";
	}
}else{
	echo "<input name='core' id='core' type='text' value='Self' size='13' readonly style='background:#FFF'>";
}
?>
</td>
</tr>
<tr>
<td><strong>Name</strong></td>
<td>
<input name="name" type="text" id="name" size="30" readonly  style="background:#FFF" value="<?php echo $name;?>"/>
</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>
<tr>
<td><strong>Division</strong></td>
<td>
<input name="divisionid" type="text" id="divisionid" size="40" readonly  style="background:#FFF" value="<?php echo $divisionid;?>"/>
</td>
<td><strong>Appraiser</strong></td>
<td>&nbsp;</td>
</tr>
<tr>
<td><strong>Department</strong></td>
<td>
<input name="deptid" type="text" id="deptid" size="40" readonly  style="background:#FFF" value="<?php echo $deptid;?>"/>
</td>
<td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Employee ID</strong></td>
<td>
<input name="empid2" type="text" id="empid2" size="18" readonly style="background:#FFF" value="<?php echo $empid2;?>"/>
<?php
if(strtolower($core) == "sub ordinates"){
?>
<input type="submit" name="search2" id="search2" value=" search " />
<span style='color:#F00; vertical-align:top'>&nbsp;&nbsp;&nbsp;*</span>
<?php
}
?>
</td>
</tr>
<tr>
<td><strong>Title</strong></td>
<td>
<input name="titleid" type="text" id="titleid" size="40" readonly  style="background:#FFF" value="<?php echo $titleid;?>"/>
</td>
<td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong></td>
<td>
<input name="name2" type="text" id="name2" size="30" readonly  style="background:#FFF" value="<?php echo $name2;?>"/>
</td>
</tr>
<tr>
<td><strong>Position</strong></td>
<td>
<input name="positionid" type="text" id="positionid" size="40" readonly  style="background:#FFF" value="<?php echo $positionid;?>"/>
</td>
<td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Title</strong></td>
<td>
<input name="titleid2" type="text" id="titleid2" size="40" readonly  style="background:#FFF" value="<?php echo $titleid2;?>"/>
</td>
</tr>
<tr>
<td><strong>Status</strong></td>
<td>
<input name="status" type="text" id="status" size="40" readonly  style="background:#FFF" value="<?php echo $status;?>"/>
</td>
<td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Position</strong></td>
<td>
<input name="positionid2" type="text" id="positionid2" size="40" readonly  style="background:#FFF" value="<?php echo $positionid2;?>"/>
</td>
</tr>
<tr>
<td height="35" valign="top" style="padding-top:5px"><strong>Periode</strong></td>
<td valign="top" style="padding-top:5px"><select name="from_month" id="from_month" onChange="frmAPR.submit()">
<?php
for($i=1;$i<=12;$i++){
	$ya=($i==$from_month+0)?"selected":"";
	$month=(strlen($i)==1)?"0".$i:$i;
	$nmmonth=date("F", mktime(0, 0, 0, $i, 1, $from_years));
	echo "<option value='$month' $ya> $nmmonth</option>";
}
?>
</select>
<select name="from_years" id="from_years" onChange="frmAPR.submit()">
<?php
for($i=1990;$i<=date("Y");$i++){
	$ya=($i==$from_years)?"selected":"";
	echo "<option value='$i' $ya> $i</option>";
}
?>
</select>
</td>
<td colspan="2" valign="bottom">
<?php
if(strtolower($opt1)=="probationary passed" || empty($opt1)) $ya1="checked";
if(strtolower($opt1)=="annual") $ya2="checked";
if(strtolower($opt1)=="special") $ya3="checked";
?>
<input name="opt1" type="radio" id="opt1" onClick="frmAPR.submit();" value="Probationary Passed" <?php  echo $ya1;?>>
&nbsp;&nbsp;
Probationary Passed 
&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="opt1" id="opt1" value="Annual" <?php echo $ya2;?> onClick="frmAPR.submit();">
&nbsp;&nbsp;
Annual 
&nbsp;&nbsp;&nbsp;&nbsp;
<input type="radio" name="opt1" id="opt1" value="Special" <?php $ya3?> onClick="frmAPR.submit();">
&nbsp;&nbsp;
Special
</td>
</tr>
<tr>
<td height="35">&nbsp;</td>
<td colspan="3" valign="bottom">
  <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
<input type="submit" name="next" id="next2" value="   save   " onClick="return tanyaSave();" <?php echo $dis;?>>
<?php if(!empty($msg)){ echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style='color:#F00;'>$msg</span>";}?>
</td>
</tr>
</table>
</td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<table width="843" border="1" cellspacing="0" cellpadding="0">
  <?php
		$n=0;
				
		if (strtolower($core)=="sub ordinates"){
			$enabled1="readonly";
			$enabled2="";
			$color1="#F0F0F0;";
			$color2="#FFFFFF";
		}else if (strtolower($core)=="self" || empty($core)){
			$enabled1="";
			$enabled2="readonly";
			$color1="#FFFFFF;";
			$color2="#F0F0F0";
		}
		
		if(empty($positionid)){
			$enabled1="readonly";
			$enabled2="readonly";
			$color1="#F0F0F0;";
			$color2="#F0F0F0";
		}
	
		$query="select * from `tbaprcorea` order by `number_id` asc";
		$mysql=@mysql_query($query);
		$num=mysql_num_rows($mysql);
		if($num>0){
	?>
  <tr bgcolor="#F3F3F3">
    <td width="172" height="30" align="center"><strong>Description</strong></td>
    <td width="428" align="center"><strong>Performance Level</strong></td>
    <td width="86" align="center"><strong>Rate</strong></td>
    <td width="75" align="center"><strong>Appraiser</strong></td>
    <td width="70" align="center"><strong>Superior</strong></td>
  </tr>
  <?php
	  		while($r=@mysql_fetch_array($mysql)){
				$n++;
	  ?>
  <tr>
    <td rowspan="4" valign="top" style="font-size:9px;padding-top:5px;""><div style="text-align:center; line-height:8px; width:150px; font-weight:bold"><?php echo $n;?></div>
      <br />
      <div style="width:150px; font-weight:bold; text-align:center"><?php echo $r['descr'];?></div></td>
    <td height="25" style="padding-top:5px;padding-bottom:5px;"><?php echo $r['level1'];?></td>
    <td align="center" valign="top"><input name="rate1" type="text" id="rate1" size="4" readonly value="1" style="background:#FFF; text-align:center"></td>
    <td rowspan="4" align="center"><input name="answ1<?php echo $n;?>" type="text" id="answ1<?php echo $n;?>" style="font-size:36px; height:50px; text-align:center; background:<?php echo $color1;?>" size="1" maxlength="1" <?php echo $enabled1;?> value="<?php echo $answ1[$n];?>" onKeyPress="return NumberOnly(event)"></td>
    <td rowspan="4" align="center"><input name="answ2<?php echo $n;?>" type="text" id="answ2<?php echo $n;?>" style="font-size:36px; height:50px; text-align:center; background:<?php echo $color2;?>" size="1" maxlength="1" <?php echo $enabled2;?> value="<?php echo $answ2[$n];?>" onKeyPress="return NumberOnly(event)"></td>
  </tr>
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;"><?php echo $r['level2'];?></td>
    <td align="center" valign="top"><input name="rate2" type="text" id="rate2" size="4" readonly value="2" style="background:#FFF; text-align:center"></td>
  </tr>
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;"><?php echo $r['level3'];?></td>
    <td align="center" valign="top"><input name="rate3" type="text" id="rate3" size="4" readonly value="3" style="background:#FFF; text-align:center"></td>
  </tr>
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;"><?php echo $r['level4'];?></td>
    <td align="center" valign="top"><input name="rate4" type="text" id="rate4" size="4" readonly value="4" style="background:#FFF; text-align:center"></td>
  </tr>
  <tr>
    <td height="25" valign="top" style="padding-top:5px;padding-left:35px;">Appraiser Comment</td>
    <td colspan="4" valign="top" style="padding:0;padding-top:5px;padding-bottom:5px;"><textarea name="comment1<?php echo $n;?>" id="comment1<?php echo $n;?>" cols="162" rows="2" style="font-size:9px; font-family:'Lucida Sans Unicode', 'Lucida Grande', sans-serif; background:<?php echo $color1;?>" <?php echo $enabled1;?> onKeyPress="return NotCharSpecial(event)"><?php echo $conclusion1[$n];?></textarea></td>
  </tr>
  <tr>
    <td height="25" valign="top" style="padding-top:5px;padding-left:35px;">Superior Comment</td>
    <td colspan="4" valign="top" style="padding:0;padding-top:5px;padding-bottom:5px;"><textarea name="comment2<?php echo $n;?>" id="comment2<?php echo $n;?>" cols="162" rows="2" style="font-size:9px; font-family:'Lucida Sans Unicode', 'Lucida Grande', sans-serif; background:<?php echo $color2;?>" <?php echo $enabled2;?> onKeyPress="return NotCharSpecial(event)"><?php echo $conclusion2[$n];?></textarea></td>
  </tr>
  <?php
			}
		}
	?>
</table>
<br /><br />
 <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
 <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
<input type="submit" name="save" id="next" value="     save     " <?php echo $dis;?>><br /><br /><input name="n" type="hidden" value="<?php echo $n;?>">
</form>
</body>
</html>