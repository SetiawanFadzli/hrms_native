<?php
	include "function_file/function_getsys.php";
	include "function_file/function_pass.php";

	$hal="Notification Attendance Abnormal";	
	$keico_username=getMyCookies("keico_username");
	
	$datepicker =$_POST['datepicker'];
	$datepicker2 =$_POST['datepicker2'];
	
	$str="select * from `tbtfka`";
	$db=sql_query($str);
	while ($data=sql_fetch_array($db)){
		for ($j=0; $j <= 40; $j++){
			if(strtolower($data['fk'.$j]) == "in") $status[1]=$j;
			if(strtolower($data['fk'.$j]) == "out") $status[2]=$j;
		}	
	}
	
	if($_POST["process"]){
		$empid=array();$name=array();$deptid=array();$title=array();$datet=array();$shift=array();$timeop=array();
		$operation=array();$adddate=array();$addtime=array();$op=array();
	
		$no=intval($_POST["no"]);
		
		for($i = 1; $i <= $no; $i++){
			$empid[$i]=$_POST["empid".$i];
			$name[$i]=$_POST["empid".$i];
			$deptid[$i]=$_POST["deptid".$i];
			$title[$i]=$_POST["titleid".$i];
			$datet[$i]=$_POST["datet".$i];	
			$shift[$i]=$_POST["shift".$i];
			$timeop[$i]=$_POST["timeop".$i];
			$operation[$i]=$_POST["operation".$i];
			$adddate[$i]=$_POST["adddate".$i];
			$addtime[$i]=$_POST["addtime".$i];
			$op[$i]=$_POST["op".$i];
			
			if(!empty($adddate[$i])){
				if ((($status[1] == $operation[$i]) && ((($datet[$i] < $adddate[$i]) && ($timeop[$i] > $addtime[$i])) ||
				   (($datet[$i] == $adddate[$i]) && ($timeop[$i] < $addtime[$i])))) || (($status[2] == $operation[$i]) && 
				   ((($datet[$i] > $adddate[$i]) && ($timeop[$i] < $addtime[$i])) || (($datet[$i] == $adddate[$i]) && 
				   ($timeop[$i] > $addtime[$i]))))){
					if($status[1] == $operation[$i]){
						$wherestatus="`timein`"; 
						$newop=$status[2];
					}else{
						$wherestatus="`timeout`";
						$newop=$status[1];
					}
					
					$query="UPDATE `rpt_dailytsa` SET `descr`='' WHERE `username`='$keico_username' AND `descr`='Data Not Complete' ";
					$query.="AND `empid`='".$empid[$i]."' AND `datem`='".$datet[$i]."' AND ".$wherestatus."='".$timeop[$i]."'";
					sql_query($query);	
					
					$query="UPDATE `tbarawdata` SET `updateid`='$now', `username`='$keico_username', `fk`='".$operation[$i]."' WHERE ";
					$query.="`empid`='".$empid[$i]."' AND `datet`='".$datet[$i]."' AND `fk`='".$op[$i]."' AND `time`='";
					$query.=$timeop[$i]."'";
					sql_query($query);
					
					$query="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, `mode`, `proc`, ";
					$query.="`updateid`, `username`) VALUES ('".$empid[$i]."', '".$adddate[$i]."', '".$addtime[$i]."', '$newop', '0', '0000000', ";
					$query.="'E104', '1', '0', '$now', '$keico_username')";
					sql_query($query);
				}
			}
		}
		
		echo "<script language=\"javascript\">alert('Has been process..');</script>";
	}
	
	$empid=array();$name=array();$deptid=array();$title=array();$datet=array();$shift=array();$timeop=array();
	$operation=array();$adddate=array();$addtime=array();$op=array();

	$no=0;
	$sql="SELECT * FROM `rpt_dailytsa` WHERE `username`='$keico_username' and ";
	$sql.="`descr`='Data Not Complete' ORDER BY `datem` ASC";
	$exe=sql_query($sql);	
	while($rexe=sql_fetch_array($exe)){
		$no++;
		$empid[$no]=$rexe['empid'];
		$sqlemp="select * from `tbempinfa` where empid='$empid[$no]'";
		$exe1=sql_query($sqlemp);	
		$data=sql_fetch_array($exe1);
		if ($data){
			$name[$no]=$data['firstname']." ".$data['midname']." ".$data['lastname'];
			$deptid[$no]=$data['deptid'];
			$title[$no]=$data['titleid'];
		}
		
		$shift[$no]=$rexe['shiftid'];
		$datet[$no]=$rexe['datem'];
		if(!empty($rexe['timein'])){
			$timeop[$no]=$rexe['timein']; 
			$operation[$no]=$status[1];
		}else{
			$timeop[$no]=$rexe['timeout'];
			$operation[$no]=$status[2];
		}
		
		$addtime[$no]=(empty($addtime[$no]))?"00:00":$addtime[$no];
	}	
		
	$border1="style=\"border:1px solid #CCC; border-right:0; padding:0;\"";	
	$border2="style=\"border:1px solid #CCC; padding:0;\"";
	$border3="style=\"border:1px solid #CCC; border-top:0; border-right:0;\"";
	$border4="style=\"border:1px solid #CCC; border-top:0;\"";
	
	$txtlock="width:100%; border:0;";
?>
<html>
<head>
<title>KEICO HRMS (Attendance -> Report Attendance Abnormal)</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script src="js/event_keypress.js"></script>
<script language="javascript">
	function cekValue(obj){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById(obj).value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
			if(HH1.length==1) HH1="0"+HH1;
			if(MM1.length==0) MM1="00";
			if(MM1.length==1) MM1="0"+MM1;
			
			if(parseFloat(HH1) > 23) HH1="23";
			if(parseFloat(HH1) < 1) HH1="00";
			if(parseFloat(MM1) > 59) MM1="59";
			if(parseFloat(MM1) < 1) MM1="00";
		}else{
			HH1="00";
			if(parseFloat(hour1) > 59){MM1="59";}
			else if(parseFloat(hour1) < 1) {MM1="00";}
			else{MM1=parseFloat(hour1);}
			
			var minute1=parseFloat(MM1)+'';
			if(minute1.length == 1) MM1="0"+parseFloat(MM1);
		}
		
		document.getElementById(obj).value=HH1+":"+MM1;
	}
</script>
</head>

<body>
<p class="title_top_content">Attendance Abnormal Report</p>
<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>?menu=tbalistntfdaily.php" name="frmATTS">
<br />
<div style="max-height:500px;overflow:auto">
<table cellpadding="0" cellspacing="0">
<tr bgcolor="#F3F3F3">
  <td width="53" height="28" align="center" <?php echo $border1;?>><strong>No</strong></td>
  <td width="110" align="center" <?php echo $border1;?>><strong>Employee ID</strong></td>
  <td width="155" align="center" <?php echo $border1;?>><strong>Name</strong></td>
  <td width="190" align="center" <?php echo $border1;?>><strong>Department</strong></td>
  <td width="173" align="center" <?php echo $border1;?>><strong>Title</strong></td>
  <td width="105" align="center" <?php echo $border1;?>><strong>Date</strong></td>
  <td width="70" align="center" <?php echo $border1;?>><strong>Shift</strong></td>
  <td colspan="2" align="center" <?php echo $border1;?>>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td height="25" colspan="2" align="center" style="border-bottom:1px solid #CCC;">
      <strong>Operation</strong>
      </td>
    </tr>
    <tr>
      <td width="72" height="25" align="center" style="border-right:1px solid #CCC;">
      <strong>Data</strong>
      </td>
      <td width="75" align="center">
      <strong>Key</strong>
      </td>
    </tr>
  </table>
  </td>
  <td colspan="2" align="center" <?php echo $border2;?>>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td height="25" colspan="2" align="center" style="border-bottom:1px solid #CCC;">
      <strong>Additional</strong>
      </td>
    </tr>
    <tr>
      <td width="105" height="25" align="center" style="border-right:1px solid #CCC;">
      <strong>Date</strong>
      </td>
      <td width="65" align="center">
      <strong>Time</strong>
      </td>
    </tr>
  </table>
  </td>
</tr>
<?php
  for($i=1;$i<=$no;$i++){
	  $bgcolor=($i % 2 == 0)?"bgcolor='#F9F9F9'":"bgcolor='#FFF'";
	  $txtlock=($i % 2 == 0)?$txtlock." background:#F9F9F9;":$txtlock." background:#FFF;";	  
?>
<tr <?php echo $bgcolor;?>>
  <td height="28" <?php echo $border3;?>><strong><?php echo $i;?></strong></td>
  <td <?php echo $border3;?>>
  <input name="empid<?php echo $i;?>" type="text" id="empid<?php echo $i;?>" value="<?php echo $empid[$i];?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td <?php echo $border3;?>>
  <input name="name<?php echo $i;?>" type="text" id="name<?php echo $i;?>" value="<?php echo $name[$i];?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td <?php echo $border3;?>>
  <input name="deptid<?php echo $i;?>" type="text" id="deptid<?php echo $i;?>" value="<?php echo $deptid[$i];?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td <?php echo $border3;?>>
  <input name="title<?php echo $i;?>" type="text" id="title<?php echo $i;?>" value="<?php echo $title[$i];?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td <?php echo $border3;?>>
  <input name="datet<?php echo $i;?>" type="hidden" id="datet<?php echo $i;?>" value="<?php echo $datet[$i];?>">
  <input name="date<?php echo $i;?>" type="text" id="date<?php echo $i;?>" value="<?php echo date("d M Y", strtotime($datet[$i]));?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td <?php echo $border3;?>>
  <input name="shift<?php echo $i;?>" type="text" id="shift<?php echo $i;?>" value="<?php echo $shift[$i];?>" style="<?php echo $txtlock;?>" readonly>
  </td>
  <td width="75" <?php echo $border3;?>>
  <input name="timeop<?php echo $i;?>" type="text" id="timeop<?php echo $i;?>" value="<?php echo $timeop[$i];?>" style="<?php echo $txtlock;?>; text-align:center;" readonly>
  </td>
  <td width="75" align="center" <?php echo $border3;?>>
  <select name="operation<?php echo $i;?>"  id="operation<?php echo $i;?>">
  <?php
  	$arrOP=array(1 => "IN", 2 => "OUT");
	for($j = 1; $j <= count($arrOP); $j++){
		$ya=(strtolower($status[$j]) == strtolower($operation[$i]))?"selected":"";
		echo "<option value=\"".$status[$j]."\" $ya> ".$arrOP[$j]."</option>";	
	}
  ?>
  </select>
  <input name="op<?php echo $i;?>" type="hidden" id="op<?php echo $i;?>" value="<?php echo $operation[$i];?>">
  </td>
  <td width="105" align="center" <?php echo $border3;?>>
  <select name="adddate<?php echo $i;?>"  id="adddate<?php echo $i;?>">
  <option value=""> </option>
  <?php
	for($j = -1; $j <= 1; $j++){
		$y=substr($datet[$i], 0, 4);
		$m=substr($datet[$i], 5, 2);
		$d=substr($datet[$i], 8, 2);
		
		$dtadd=date("Y-m-d", mktime(0, 0, 0, $m, $d + $j, $y));
		
		$ya=($adddate[$i] == $dtadd)?"selected":"";
		
		echo "<option value=\"$dtadd\" $ya> ".date("d M Y", strtotime($dtadd))."</option>";	
	}
  ?>
  </select>
  </td>
  <td width="65" align="center" <?php echo $border4;?>>
  <input name="addtime<?php echo $i;?>" type="text" id="addtime<?php echo $i;?>" value="<?php echo $addtime[$i];?>" style="text-align:center" size="5" onKeyPress="return TimeValue(event)" onFocus="cekValue('addtime<?php echo $i;?>');" onChange="cekValue('addtime<?php echo $i;?>');">
  </td>
</tr>
<?php
  }
?>
</table>
<input name="no" id="no" type="hidden" value="<?php echo $no;?>">
<input name="datepicker" id="datepicker" type="hidden" value="<?php echo $datepicker;?>">
<input name="datepicker2" id="datepicker2" type="hidden" value="<?php echo $datepicker2;?>">
</div>
<br /><br />
<?php
	if($no > 0){
?>
<input name="process" type="submit" value="   process   " id="process">
<?php 
	}
			
	if(!empty($msg)){
		echo "&nbsp;&nbsp;&nbsp;&nbsp;<span style='color:#F00;'>$msg</span>";
	}
?>
</form>
</body>
</html>