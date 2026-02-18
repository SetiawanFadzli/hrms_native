<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	getSystem();
	
	//echo "empid ".$_POST['xxx']."<br>";
	
	$valuemenu="tbrctlistassa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Core Performance";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");
	if($arrmenuread[$fndmenu]!="c"){ 
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
	//cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	$empid="";
	if (strtolower($username)!="admin"){
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];		
	}
	
	if($_POST["search"]){
		$opt1=$_POST["opt1"];
		clearMyCookies("coreapr");
		setMyCookies("optapr", $opt1);
		
		header("location:tblstempinfa.php?callphp=".$uri."__menu=tbrctintforma.php");

	}else if((strtolower($_GET["action"]) == "selectuser") || (strtolower($_GET["action"]) == "selected")){
		$empid2=getMyCookies("empidrct");
		getDataCore();
		$empid=$_GET["empid"];
	}else if($_POST["save"]){
		$empid=$_POST["empid"];
		$empid2=$_POST['newempid'];	
		//echo "empid ".$empid2;
		$titleid2=$_POST["titleid2"];
		$positionid2=$_POST["positionid2"];
		$n_table1=$_POST["n_table1"];
		$n_table2=$_POST["n_table2"];
		$n_table3=$_POST["n_table3"];
		$n_table4=$_POST["n_table4"];
		$n_table5=$_POST["n_table5"];

		$answer1=""; $answer2=""; $answer3=""; $answer4=""; $answer5="";
		$value1=0; $value2=0; $value3=0; $value4=0; $value5=0;
		$index1=0; $index2=0; $index3=0; $index4=0; $index5=0;
		$sumvalue=0;
		//daya tahan kerja
		for($i=1;$i<=10;$i++){
			$dtk[$i]=$_POST['textfield'.$i];
			$sumvalue+=$dtk[$i];
			$vdtk.=$dtk[$i];
			$vdtk.=",";
		}
		
		$average=$sumvalue/10;
		
		
		
		for($i=1;$i<=$n_table1;$i++){	
			$index1+=$_POST["opt1".$i];	
			$answer1.=$_POST["opt1".$i];
			$answer1.=",";
		}
		$value1=number_format((double)($index1/$n_table1),2,'.',',');

			
		if($n_table1!=0){ $answer1 = substr($answer1, 0, strlen($answer1) - 1);}

		for($i=1;$i<=$n_table2;$i++){	
			$index2+=$_POST["opt2".$i];			
			$answer2.=$_POST["opt2".$i];
			$answer2.=",";
		}

		$value2=number_format((double)($index2/$n_table2),2,'.',',');
		if($n_table2!=0){ $answer2 = substr($answer2, 0, strlen($answer2) - 1);}

		for($i=1;$i<=$n_table3;$i++){
			$index3+=$_POST["opt3".$i];				
			$answer3.=$_POST["opt3".$i];
			$answer3.=",";
		}
		
		$value3=number_format((double)($index3/$n_table3),2,'.',',');
		if($n_table3!=0){ $answer3 = substr($answer3, 0, strlen($answer3) - 1);}

		for($i=1;$i<=$n_table4;$i++){			
			$index4+=$_POST["opt4".$i];	
			$answer4.=$_POST["opt4".$i];
			$answer4.=",";
		}

		$value4=number_format((double)($index4/$n_table4),2,'.',',');
		if($n_table4!=0){ $answer4 = substr($answer4, 0, strlen($answer4) - 1);}

		for($i=1;$i<=$n_table5;$i++){			
			$index5+=$_POST["opt5".$i];	
			$answer5.=$_POST["opt5".$i];
			$answer5.=",";
		}
		$value5=number_format((double)($index5/$n_table5),2,'.',',');
		if($n_table5!=0){ $answer5 = substr($answer5, 0, strlen($answer5) - 1);}

		
		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2' ";
		
		
		//echo "asdasdasd ".$empid2;exit;
		//echo $query;exit;			
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
	
		
		if(!$r){
				$query="insert into `tbrctphyfacanswa` (`empid`, `appraiserid`, `titleid`, `positionid`, ";
				$query.="`yearfr`, `type_status`, `answer1_level`, `answer2_level`,`answer3_level`,`answer4_level`,`answer5_level`, ";
				$query.="`updated`,`username`,`answer1_value`,`answer2_value`,`answer3_value`,`answer4_value`,`answer5_value`) values ('$empid2', '$empid', '$titleid2', '$positionid2', ";
				$query.="'$datefr', '$opt1', '$answer1', '$answer2','$answer3','$answer4','$answer5','$now','$username','$value1','$value2','$value3','$value4','$value5')  ";
				
		}else{
				$query="update `tbrctphyfacanswa` set `empid`='$empid2', `appraiserid`='$empid', ";
				$query.="`titleid`='$titleid2', `positionid`='$positionid2', `yearfr`='$datefr', ";
				$query.="`type_status`='$opt1', `answer1_level`='$answer1', `answer2_level`='$answer2', ";
				$query.="`answer3_level`='$answer3', `answer4_level`='$answer4',`answer5_level`='$answer5', `answer6_level`='$vdtk', ";
				$query.="`answer1_value`='$value1',`answer2_value`='$value2',`answer3_value`='$value3',`answer4_value`='$value4',";
				$query.="`answer5_value`='$value5',`answer6_value`='$value6',";
				$query.="`updated`='$now' where `empid` = '$empid2' ";
		}
		//convert_query($query);exit;
		$hasil=sql_query($query);
		if($hasil){
			$msg="Save process success...";
		}else{
			$msg="Save process fail...";
		}	
		
		//untuk daya tahan kerja
		$query="select * from `tbrctphyfacanswa_dtka` where `empid` = '$empid2' ";			
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if ($r){
			$query="update `tbrctassfacanswa_dtka` set `empid`='$empid2', `appraiserid`='$empid', ";
			$query.="`titleid`='$titleid2', `positionid`='$positionid2', `yearfr`='$datefr', ";
			$query.="`type_status`='$opt1'";
			for ($i=1;$i<=10;$i++){
				$query.=",`value$i`='".$dtk[$i]."'";
			}
			$query.=",`average`='$average',`updated`='$now' where `empid` = '$empid2' ";
			//echo "1 ".$query;
		}else{
			
			$query="insert into `tbrctphyfacanswa_dtka` (`empid`, `appraiserid`, `titleid`, `positionid`, ";
			$query.="`yearfr`, `type_status`";
			for ($i=1;$i<=10;$i++){
				$query.=",`value$i`";
			}
			$query.=",`average`,`updated`,`username`) values ('$empid2', '$empid', '$titleid2', '$positionid2', ";
			$query.="'$datefr', '$opt1'";
			for ($i=1;$i<=10;$i++){
				$query.=",'".$dtk[$i]."'";
			}
			$query.=",'$average','$now','$username')";
			//echo "2 ".$query;exit;
		}
		$hasil=sql_query($query);
		echo "<script type='text/javascript'>window.location='recruitment.php?menu=tbrctlista.php&action=edit&id=$empid2';</script>";
	}else{	
		$empid2=getMyCookies("empidrct");
		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2' ";
		
		
		//echo "asdasdasd ".$empid2;exit;
		//echo $query;exit;			
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$table1=$r['answer1_level'];
		$table2=$r['answer2_level'];
		$table3=$r['answer3_level'];
		$table4=$r['answer4_level'];
		$table5=$r['answer5_level'];
		$table6=$r['answer6_level'];
		
			
		getDataCore();
			//cek apakah sudah pernah diisi apa belum
		$query="select * from `tbrctphyfacanswa` where empid='$empid2' and `appraiserid`='$empid'";
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		if ($r){$flagthere='1';}else{$flagthere='0';}
	}
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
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
	
	$query="select * from `tbrctphyfacanswa`  where `empid` = '$empid' and `appraiserid` = '$empid2' and ";
	$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	if(!$r){
		$query="select * from `tbrctphyfacanswa` where `appraiserid` = '$empid2' and ";
		$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
	}
	
	$query="select * from `tbrctpersinfa` where `empid` = '$empid2'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name2=$r['firstname'];
	$name2.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name2.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($titleid2)){
		$titleid2=$r['titleid'];
	}
	
	if(empty($positionid2)){
		$positionid2=$r['positionid'];
	}

	if(empty($salary2)){
		$salary2=$r['salary'];
	}

	function getDataCore(){
	global $empid;global $empid2;global $opt1;
	global $core;global $answ1;global $answ2;global $conclusion1;global $conclusion2;
		

	$query="select * from `tbrctpersinfa` where `empid` = '$empid2'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	$name2=$r['firstname'];
	$name2.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name2.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($titleid2)){
		$titleid2=$r['titleid'];
	}
	
	if(empty($positionid2)){
		$positionid2=$r['positionid'];
	}

	if(empty($salary2)){
		$salary2=$r['salary'];
	}

		$answ1=array();$answ2=array();
		$answ3=array();$answ4=array();
		$answ5=array();$answ6=array();
		$conclusion1=array();$conclusion2=array();
		
		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2'";
		//echo $query;
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
			
		
		$empid=($r['appraiserid']==""?$empid:$r['appraiserid']);
		
		$answ1s=@explode(",", $r['answer1_level']);
		$answ2s=@explode(",", $r['answer2_level']);
		$conclusion1s=@explode("^", $r['conclusion1']);
		$conclusion2s=@explode("^", $r['conclusion2']);
			
		if (!empty($r['answer1_level'])){
			for($i=1;$i<=count($answ1s);$i++){
				$answ1[$i]=$answ1s[$i-1];
			}
		}
	//	var_dump($answ1);
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		
		if (!empty($r['answer3_level'])){
			for($i=1;$i<=count($answ3s);$i++){
				$answ3[$i]=$answ3s[$i-1];
			}
		}
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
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
<?php echo $grabber; ?>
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
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
	
</script>
<style type="text/css">
<!--
.red {
	color: #F00;
}
-->
.form-assessment{
	color:#fff;
}
</style>
</head>

<body>

<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Interview Factors</div>
<br/>
<form name="frmTable" method="post" action="<?php echo $uri; ?>?menu=tbrctintforma.php">
<div id="container">
<div style="border:1px solid #CCC; width:855px; overflow:auto">
<table width="855" border="0" cellspacing="2" cellpadding="2">
<tr>
<td width="841" height="30" class="title_in_box1">Sorting Method</td>
</tr>
<tr>
  <td height="27" style="padding:0" scope="row"><table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td><span class="red">Assessment by</span></td>
    <td>&nbsp;</td>
    <td><span class="red">Applicant</span></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
  <td width="145"><strong>Employee ID</strong></td>
  <td width="295">
  <input name="empid" type="text" id="empid" size="25" readonly style="background:#FFF" value="<?php echo $empid;?>"/>
  <?php if (strtolower($username)<>"admin"){?>
  <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /><?php }?>
  <span style="color:#F00; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
  </td>
  <td width="134"><strong>Recruit ID</strong></td>
  <td width="243"><input name="newempid" type="text" id="empid2" size="30" readonly style="background:#FFF" value="<?php echo $empid2;?>"/></td>
  </tr>
  <tr>
  <td><strong>Name</strong></td>
  <td>
  <input name="name" type="text" id="name" size="40" readonly  style="background:#FFF" value="<?php echo $name;?>"/>
  </td>
  <td><strong>Name</strong></td>
  <td><input name="name2" type="text" id="name2" size="40" readonly  style="background:#FFF" value="<?php echo $name2;?>"/></td>
  </tr>
  <tr>
  <td><strong>Division</strong></td>
  <td>
  <input name="divisionid" type="text" id="divisionid" size="40" readonly  style="background:#FFF" value="<?php echo $divisionid;?>"/>
  </td>
  <td><strong>Proposed Position</strong></td>
  <td><input name="positionid2" type="text" id="positionid2" size="40" readonly  style="background:#FFF" value="<?php echo $positionid2;?>"/></td>
  </tr>
  <tr>
  <td><strong>Department</strong></td>
  <td>
  <input name="deptid" type="text" id="deptid" size="40" readonly  style="background:#FFF" value="<?php echo $deptid;?>"/>
  </td>
  <td><strong>Proposed Title</strong></td>
  <td><input name="titleid2" type="text" id="titleid2" size="40" readonly  style="background:#FFF" value="<?php echo $titleid2;?>"/></td>
  </tr>
  <tr>
  <td><strong>Title</strong></td>
  <td>
  <input name="titleid" type="text" id="titleid" size="40" readonly  style="background:#FFF" value="<?php echo $titleid;?>"/>
  </td>
  <td><strong>Expected Salary</strong></td>
  <td><input name="salary2" type="text" id="salary2" size="40" readonly  style="background:#FFF" value="<?php echo $salary2;?>"/></td>
  </tr>
  <tr>
  <td><strong>Position</strong></td>
  <td>
  <input name="positionid" type="text" id="positionid" size="40" readonly  style="background:#FFF" value="<?php echo $positionid;?>"/>
  </td>
  <td colspan="2"><?php if ($flagthere){?>
	  <font color="#000000"><?php echo "The data has been  insert  please "?><a href="<?php echo "recruitment_report.php?menu=rptrctfhysfac.php"?>&rctempid=<?php echo $empid2;?>&apraiser=<?php echo $empid;?>">check report </a><?php echo "or update with fill in blank text";}?></font>
  </td>
  </tr>
  <tr>
  <td><strong>Status</strong></td>
  <td>
  <input name="status" type="text" id="status" size="40" readonly  style="background:#FFF" value="<?php echo $status;?>"/>
  </td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
  </tr>
  </table>
  </td>
</tr>
<tr></tr>
</table>
</div>
<p>1 = Very Bad , 2 = Good, 3 = Excellent </p>
<table width="90%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
	<tbody>
		<tr>
			<td>
				<div id="listluar">
					<table width="100%" border="0" cellpadding="1" cellspacing="0">
						<tbody>
							<tr>
								<td>
									<div class="listheader">
										<table width="100%" border="0" cellpadding="0" cellspacing="0">
											<tbody>
												<tr>
													<td width="5" align="center"><strong class="form-assessment">NON TEKNIS</strong></td>
													<td width="25" align="center"></td>
													<td width="25" align="center"></td>
													<td width="25" align="center"></td>
												</tr>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
					<table width="100%" border="0" cellpadding="1" cellspacing="0">
						<tbody>
							<Tr>
								<td class="fieldlisth">NO</td>
								<td class="fieldlisth">Field</td>
								<td class="fieldlisth">Aspect</td>
								<td class="fieldlisth">1</td>
								<td class="fieldlisth">2</td>
								<td class="fieldlisth">3</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									1
								</td>
								<td class="fieldvalue">
									Penampilan (fisik, komunikatif, energik, smart, antusias, taft)
								</td>
								<td class="fieldvalue">
									Kepribadian
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									2
								</td>
								<td class="fieldvalue">
									Visi (harapan karir, self development)
								</td>
								<td class="fieldvalue">
									Kepribadian
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									3
								</td>
								<td class="fieldvalue">
									Adaptability (kerjasama, leadership)
								</td>
								<td class="fieldvalue">
									Kepribadian
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									4
								</td>
								<td class="fieldvalue">
									Stabilitas pekerjaan dimasa lalu
								</td>
								<td class="fieldvalue">
									Kepribadian
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									5
								</td>
								<td class="fieldvalue">
									Pengalaman
								</td>
								<td class="fieldvalue">
									Pengalaman dan Kemampuan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt15" id="opt15" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt15" id="opt15" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt15" id="opt15" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									6
								</td>
								<td class="fieldvalue">
									Pendidikan / Pelatihan
								</td>
								<td class="fieldvalue">
									Pengalaman dan Kemampuan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt16" id="opt16" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt16" id="opt16" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt16" id="opt16" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									7
								</td>
								<td class="fieldvalue">
									Kemampuan Khusus / Net Working / Prestasi non akademis
								</td>
								<td class="fieldvalue">
									Pengalaman dan Kemampuan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt17" id="opt17" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt17" id="opt17" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt17" id="opt17" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									8
								</td>
								<td class="fieldvalue">
									Beban Kerja / Lembur
								</td>
								<td class="fieldvalue">
									Minat Pekerjaan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt18" id="opt18" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt18" id="opt18" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt18" id="opt18" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									9
								</td>
								<td class="fieldvalue">
									Ketepatan waktu / target
								</td>
								<td class="fieldvalue">
									Minat Pekerjaan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt19" id="opt19" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt19" id="opt19" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt19" id="opt19" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									10
								</td>
								<td class="fieldvalue">
									Bekerja diluar kota
								</td>
								<td class="fieldvalue">
									Minat Pekerjaan
								</td>
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt110" id="opt110" value="1" <?php if($value=="1"){ echo $checked; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt110" id="opt110" value="2" <?php if($value=="2"){ echo $checked; }?>>
								</td>
								<Td class="fieldvalue">
									&nbsp;&nbsp;<input type="radio" name="opt110" id="opt110" value="3" <?php if($value=="3"){ echo $checked; }?>>
								</td>
							</tr>
								
								
							 <?php
							/*$n=0;
							$m=$n;
							$query="select * from `tbrctphytbl1` ORDER BY number";
							$mysql=sql_query($query);
							while($r=sql_fetch_array($mysql)){
								$value=substr($table1,$m,1);
								
								if(($value<>",")||($value<>"")){
									$checked="checked='checked'";
									$m+=2;
								}else{
									$m+=1;
								}
								
								$n++;
								$totalnum1 = $n;
								$field1[$n]=$r['field'];
								$aspect1[$n]=$r['aspect'];
								$r_vallow1[$n]=$r['r_vallow'];
								$k_valless1[$n]=$r['k_valless'];
								$c_valplenty1[$n]=$r['c_valplenty'];
								$b_valgood1[$n]=$r['b_valgood'];
								$bs_valexcelent1[$n]=$r['bs_valexcelent'];*/
								?>
								<!--<tr>
									<Td class="fieldlist" align="center">
										<?php echo $n;?>
									</td>
									<td class="fieldvalue">
										&nbsp;<?php echo $field1[$n];?><?php echo $value?>
									</td>
									<td class="fieldvalue">
										&nbsp;<?php echo $aspect1[$n];?>
									</td>
									<td class="fieldvalue">	
										&nbsp;&nbsp;<input type="radio" name="opt1<?php echo $n;?>" id="opt1<?php echo $n;?>" value="<?php echo $r_vallow1[$n];?>" <?php if($value=="0"){ echo $checked; }?>> 
									</td>
									<td class="fieldvalue">
										 &nbsp;&nbsp;<input type="radio" name="opt1<?php echo $n;?>" id="opt1<?php echo $n;?>" value="<?php echo $k_valless1[$n];?>" <?php if($value=="1"){ echo $checked; }?>>
									</td>
									<Td class="fieldvalue">
										&nbsp;&nbsp;<input type="radio" name="opt1<?php echo $n;?>" id="opt1<?php echo $n;?>" value="<?php echo $c_valplenty1[$n];?>" <?php if($value=="2"){ echo $checked; }?>>
									</td>
								</tr>-->
									<?php
									// }$n_table1=$n;
									?>
								</tbody>
							</table>
						</div>
					</td>
				</tr>
	</tbody>
</table>
			<p>1 = Very Bad , 2 = Good, 3 = Excellent </p>
			<table width="90%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
						<tbody>
							<tr>
								<td>
									<div id="listluar">
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<tr>
													<td>
														<div class="listheader">
															<table width="100%" border="0" cellpadding="0" cellspacing="0">
																<tbody>
																	<tr>
																		<td width="5" align="center"><strong class="form-assessment">TEKNIS</strong></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																	</tr>
																</tbody>
															</table>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<Tr>
													<td class="fieldlisth">NO</td>
													<td class="fieldlisth">Aspect</td>
													<td class="fieldlisth">1</td>
													<td class="fieldlisth">2</td>
													<td class="fieldlisth">3</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														1
													</td>
													<td class="fieldvalue">
														Pengetahuan tentang energi/bidang terkait 
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt21" id="opt21" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt21" id="opt21"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt21" id="opt21"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														2
													</td>
													<td class="fieldvalue">
														Pengetahuan tentang tugas akhir
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt22" id="opt22" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt22" id="opt22"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt22" id="opt22"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														3
													</td>
													<td class="fieldvalue">
														Pengalaman kerja / kerja praktek yang berkaitan dengan penggunaan energi/bidang terkait
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt23" id="opt23" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt23" id="opt23"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt23" id="opt23"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														4
													</td>
													<td class="fieldvalue" colspan="4">
														Kemampuan dibidang komputer
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														4.a
													</td>
													<td class="fieldvalue">
														Program Microsoft Word
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt24" id="opt24" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt24" id="opt24"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt24" id="opt24"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														4.b
													</td>
													<td class="fieldvalue">
														Program Microsoft Excel
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt25" id="opt25" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt25" id="opt25"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt25" id="opt25"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														4.c
													</td>
													<td class="fieldvalue">
														Program Visual Basic, Microsoft Project, Power Point
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt26" id="opt26" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt26" id="opt26"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt26" id="opt26"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														4.d
													</td>
													<td class="fieldvalue">
														Program lain yang relevan
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt27" id="opt27" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt27" id="opt27"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt27" id="opt27"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														5
													</td>
													<td class="fieldvalue">
														Kemampuan bahasa asing
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt28" id="opt28" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt28" id="opt28"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt28" id="opt28"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														6
													</td>
													<td class="fieldvalue">
														Kemampuan presentasi (presentation skills)
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt29" id="opt29" value="1" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt29" id="opt29"  value="2" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt29" id="opt29"  value="3" <?php if($value=="2"){ echo $checked; }?>>
													</td>
												</tr>
											 <?php
											/*$n=0;
											$m=$n;
											$query="select * from `tbrctphytbl2` ORDER BY `number`";
											$mysql=sql_query($query);
											while($r=sql_fetch_array($mysql)){
												$value=substr($table2,$m,1);
												if(($value<>",")||($value<>"")){
													$checked="checked='checked'";
													$m+=2;
												}else{
													$m+=1;
												}
												$n++;
												$totalnum2 = $n;
												$field2[$n]=$r['field'];
												$aspect2[$n]=$r['aspect'];
												$r_vallow2[$n]=$r['r_vallow'];
												$k_valless2[$n]=$r['k_valless'];
												$c_valplenty2[$n]=$r['c_valplenty'];
												$b_valgood2[$n]=$r['b_valgood'];
												$bs_valexcelent2[$n]=$r['bs_valexcelent'];*/
											?>
												<!--<tr>
													<Td class="fieldlist" align="center">
														<?php echo $n;?>
													</td>
													<td class="fieldvalue">
														&nbsp;<?php echo $aspect2[$n];?>
													</td>
													
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt2<?php echo $n;?>" id="opt2<?php echo $n;?>" value="<?php echo $r_vallow2[$n];?>" <?php if($value=="0"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt2<?php echo $n;?>" id="opt2<?php echo $n;?>"  value="<?php echo $k_valless2[$n];?>" <?php if($value=="1"){ echo $checked; }?>>
													</td>
													<Td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt2<?php echo $n;?>" id="opt2<?php echo $n;?>"  value="<?php echo $c_valplenty2[$n];?>" <?php if($value=="2"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														 &nbsp;&nbsp;<input type="radio" name="opt2<?php echo $n;?>" id="opt2<?php echo $n;?>" value="<?php echo $b_valgood2[$n];?>" <?php if($value=="3"){ echo $checked; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt2<?php echo $n;?>" id="opt2<?php echo $n;?>"  value="<?php echo $bs_valexcelent2[$n];?>" <?php if($value=="4"){ echo $checked; }?>>
													</td>
												</tr>-->
												<?php
												// }$n_table2=$n;
												?>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					  </table>
			
		  
		  
			
			
			<table width="863" border="0">
			  <tr>
				<td width="900" style="color:red">
					This Graphic is made based on Kraepelin Result Test. It can describe rate and endurance of working (Specially for job that needs number and administration skill).
					Normal Standard for working rate is ranged between 40 to 60 score. Krapelin Test Result can describe about working endurance.
				  </td>
			  </tr>
			</table>
<table width="80%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
<?php
	$pecah_table6=explode(",",$table6);
	$value1=$pecah_table6[0];
	$value2=$pecah_table6[1];
	$value3=$pecah_table6[2];
	$value4=$pecah_table6[3];
	$value5=$pecah_table6[4];
	$value6=$pecah_table6[5];
	$value7=$pecah_table6[6];
	$value8=$pecah_table6[7];
	$value9=$pecah_table6[8];
	$value10=$pecah_table6[9];
?>
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td>
											<div class="listheader">
												<table width="100%" border="0" cellpadding="0" cellspacing="0">
													<tbody>
														<tr>
															<td width="5" align="center"><strong class="form-assessment"></strong></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
														</tr>
													</tbody>
												</table>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<Tr>
										<td class="fieldlisth"></td>
										<td class="fieldlisth" colspan="10">Rate and Endurance Working Graphic</td>
										
									</tr>
								   
									<tr height="30px">
										<Td class="fieldlist" align="center">
											Value
										</td>
										<td class="fieldvalue">
											<input name="textfield1" type="text" id="textfield1" value="<?php echo $value1 ?>" size="7" maxlength="3">
										</td>
										
										<td class="fieldvalue">	
											<input name="textfield2" type="text" id="textfield2" value="<?php echo $value2 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield3" type="text" id="textfield3" value="<?php echo $value3 ?>" size="7" maxlength="3">
										</td>
										<Td class="fieldvalue">
											<input name="textfield4" type="text" id="textfield4" value="<?php echo $value4 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield5" type="text" id="textfield5" value="<?php echo $value5 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield6" type="text" id="textfield6" value="<?php echo $value6 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield7" type="text" id="textfield7" value="<?php echo $value7 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield8" type="text" id="textfield8" value="<?php echo $value8 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield9" type="text" id="textfield9" value="<?php echo $value9 ?>" size="7" maxlength="3">
										</td>
										<td class="fieldvalue">
											<input name="textfield10" type="text" id="textfield10" value="<?php echo $value10 ?>" size="7" maxlength="3">
										</td>	
									</tr>
									<tr>
										<td class="fieldvalue">
										
										</td>
										<td class="fieldvalue">
											10
										</td>
										<td class="fieldvalue">
											20
										</td>
										<td class="fieldvalue">
											30
										</td>
										<td class="fieldvalue">
											40
										</td>
										<td class="fieldvalue">
											50
										</td>
										<td class="fieldvalue">
											60
										</td>
										<td class="fieldvalue">
											70
										</td>
										<td class="fieldvalue">
											80
										</td>
										<td class="fieldvalue">
											90
										</td>
										<td class="fieldvalue">
											100
										</td>
									</tr>
									<tr>
										<td colspan="11"></td>
									</tr>
									
								</tbody>
							</table>
						</div>
					</td>
				</tr>
			</tbody>
		  </table>






<input type="submit" name="save" id="next" class="button_add" value="Save" <?php echo $dis;?> onClick="return tanyaSave()">
</div>
<?php printListEmp("frmTable");?><br /><br /><input name="n" type="hidden" value="<?php echo $n;?>">
<input name="n_table1" type="hidden" value="<?php echo $n_table1;?>">
<input name="n_table2" type="hidden" value="<?php echo $n_table2;?>">
<input name="n_table3" type="hidden" value="<?php echo $n_table3;?>">
<input name="n_table4" type="hidden" value="<?php echo $n_table4;?>">
<input name="n_table5" type="hidden" value="<?php echo $n_table5;?>">
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>