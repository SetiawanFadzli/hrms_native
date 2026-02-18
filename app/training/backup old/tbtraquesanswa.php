<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtraquesanswa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Answer Questioner";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	$active=0;
	$java="";
	$assessmenthide=0;
	$hal="Training Answer Questioner";
	
	if ($_GET['action']=="finduser1"){	
		setCookies();
		setMyCookies("find","1");
		echo "
			<script language='javascript'>
				window.location='tblstempinfa.php?action=finduser&callphp=tbtraquesanswa.php'	
			</script>";
	}else if($_GET['action']=="finduser2"){
		setCookies();
		setMyCookies("find","2");
		echo  "
			<script language='javascript'>
				window.location='tblstempinfa.php?action=finduser&callphp=tbtraquesanswa.php';	
			</script>";
	}else if($_GET['action']=="view"){		
		setPost();
		$query="select * from `hr_tra`.`tbtraquesta` where `hr_tra`.`tbtraquesta`.assessment='$assessment' order by ";
		$query.="`hr_tra`.`tbtraquesta`.numberquest asc";
		$mysql=@mysql_query($query);
		$rcek=@mysql_fetch_array($mysql);
		if ($rcek){			
			$active=1;
			$java= "
					<script language='javascript'>
						function loadProcess(){
							assessmentClick();
						}
					</script>
					";
			$assessmenthide=1;
			
			if ((empty($empidselected) || $empidselected=="*")){
				$active=0;
				$java=0;
				$assessmenthide=0;	
			}
			
			if ((empty($empidselected) || $empidselected=="*")){
				$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Emp ID used empty.<br />";
			}
		}		
	}else{
		setPost();
	}

	if (!empty($_GET['empid'])){
		if (getMyCookies('find')==2){
			$empidselected=(empty(getMyCookies("empidselected")))?"*":getMyCookies("empidselected");
		}else if(getMyCookies('find')==1){
			$empidselected=(empty($_GET['empid']))?"*":$_GET['empid'];
		}
		
		setMyCookies("empidselected",$empidselected);	
	}else{
		$empidselected=getMyCookies('empidselected');
		$empidselected=(empty($empidselected))?"*":$empidselected;
	}
	
	if($_GET['action']=="refresh"){
		setMyCookies("empidselected","*");	
		clearMyCookies("assessment");	
		$empidselected="*";
		$assessment="";
	}
	
	function setCookies(){		
		setMyCookies("empidselected",$_POST['empidselected']);	
		setMyCookies("assessment",$_POST['assessment']);	
	}
	
	function setPost(){
		global $assessment;
		global $empidselected;
		
		$empidselected=$_POST["empidselected"];
		$assessment=$_POST["assessment"];	
		
		$empidselected=(empty($empidselected))?getMyCookies('empidselected'):$empidselected;
		$assessment=(empty($assessment))?getMyCookies('assessment'):$assessment;
	}
	
	$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`empid`='$empidselected'");
	$r=@mysql_fetch_array($mysql);
	if ($r){
		if($r['firstname']!=""){$nameselected=$r['firstname'];}
		if($r['midname']!=""){$nameselected.=" ".$r['midname'];}
		if($r['lastname']!=""){$nameselected.=" ".$r['lastname'];}
		$nameselected=(empty($nameselected))?"*":$nameselected;
		$deptselected=(empty($r['deptid']))?"*":$r['deptid'];
		$titleselected=(empty($r['titleid']))?"*":$r['titleid'];
		$companyselected=(empty($r['companyid']))?"*":$r['companyid'];
		$divisionselected=(empty($r['divisionid']))?"*":$r['divisionid'];
	}else{
		$nameselected="*";
		$deptselected="*";
		$titleselected="*";
		$companyselected="*";
		$divisionselected="*";
	}
	
	if ($_GET['action']=="savequest"){
		$emp=str_replace("*","",$empidselected);
		$names=str_replace("*","",$nameselected);
		$dept=str_replace("*","",$deptselected);
		$title=str_replace("*","",$titleselected);
		$company=str_replace("*","",$companyselected);
		$division=str_replace("*","",$divisionselected);
			
		$Rquery="select * from `hr_tra`.`tbtraquesanswa` where `hr_tra`.`tbtraquesanswa`.assessment='$assessment' and ";
		$Rquery.="`hr_tra`.`tbtraquesanswa`.empid='$emp'";
		$mysql=@mysql_query($Rquery);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			$query="insert into `hr_tra`.`tbtraquesanswa` (dateanswer, empid, name, assessment, companyid, divisionid, ";
			$query.="deptid, titleid, arranswer, arrvalue, arrweight, totalvalue, updated, username) values (";
			$query.="'".$now."', '".$emp."' , '".$names."', '".$assessment."', '".$company."', '".$division."', '";
			$query.=$dept."' ,'".$title."'";
			$answer="";
			$weight="";
			$maxweight="";
			$ttlvalue=0;
			$Rquery="select * from `hr_tra`.`tbtraquesta` where `hr_tra`.`tbtraquesta`.assessment='$assessment' order by ";
			$Rquery.="`hr_tra`.`tbtraquesta`.numberquest desc";
			$mysql=@mysql_query($Rquery);
			$rcek=@mysql_fetch_array($mysql);
			for ($i=1;$i<=$rcek['numberquest'];$i++){			
				$answers=explode(",",$_POST["quest".$i]);
				$answer.=(empty($answers[0]))?"0,":$answers[0].",";
				$weight.=(empty($answers[1]))?"0,":$answers[1].",";
				$Rquery="select * from `hr_tra`.`tbtraquesta` where `hr_tra`.`tbtraquesta`.assessment='$assessment' and ";
				$Rquery.="`hr_tra`.`tbtraquesta`.numberquest=$i";
				$mysql2=@mysql_query($Rquery);
				$rcek2=@mysql_fetch_array($mysql2);
				if ($rcek2){
					$weightval=intval($rcek2['weighta']);					
					if (intval($rcek2['weightb']) > $weightval){ $weightval=intval($rcek2['weightb']);}					
					if (intval($rcek2['weightc']) > $weightval){ $weightval=intval($rcek2['weightc']);}					
					if (intval($rcek2['weightd']) > $weightval){ $weightval=intval($rcek2['weightd']);}					
					if (intval($rcek2['weighte']) > $weightval){ $weightval=intval($rcek2['weighte']);}					
					if (intval($rcek2['weightf']) > $weightval){ $weightval=intval($rcek2['weightf']);}
					
					$maxweight.=$weightval.",";
				}else{
					$maxweight.="0,";
				}
				$ttlvalue=(empty($answers[1]))?$ttlvalue + 0:$ttlvalue + floatval($answers[1]);
			}
			$answer=substr($answer,0,strlen($answer)-1);
			$weight=substr($weight,0,strlen($weight)-1);
			$maxweight=substr($maxweight,0,strlen($maxweight)-1);
			$query.=", '".$answer."', '".$weight."', '".$maxweight."', ".$ttlvalue.", '".$now."', '".$keico_username."')";
		}else{
			$answer="";
			$weight="";
			$maxweight="";
			$ttlvalue=0;
			$Rquery="select * from `hr_tra`.`tbtraquesta` where `hr_tra`.`tbtraquesta`.assessment='$assessment' order by ";
			$Rquery.="`hr_tra`.`tbtraquesta`.numberquest desc";
			$mysql=@mysql_query($Rquery);
			$rcek=@mysql_fetch_array($mysql);
			for ($i=1;$i<=$rcek['numberquest'];$i++){			
				$answers=explode(",",$_POST["quest".$i]);
				$answer.=(empty($answers[0]))?"0,":$answers[0].",";
				$weight.=(empty($answers[1]))?"0,":$answers[1].",";
				$Rquery="select * from `hr_tra`.`tbtraquesta` where `hr_tra`.`tbtraquesta`.assessment='$assessment' and ";
				$Rquery.="`hr_tra`.`tbtraquesta`.numberquest=$i";
				$mysql2=@mysql_query($Rquery);
				$rcek2=@mysql_fetch_array($mysql2);
				if ($rcek2){
					$weightval=intval($rcek2['weighta']);					
					if (intval($rcek2['weightb']) > $weightval){ $weightval=intval($rcek2['weightb']);}					
					if (intval($rcek2['weightc']) > $weightval){ $weightval=intval($rcek2['weightc']);}					
					if (intval($rcek2['weightd']) > $weightval){ $weightval=intval($rcek2['weightd']);}					
					if (intval($rcek2['weighte']) > $weightval){ $weightval=intval($rcek2['weighte']);}					
					if (intval($rcek2['weightf']) > $weightval){ $weightval=intval($rcek2['weightf']);}
					
					$maxweight.=$weightval.",";
				}else{
					$maxweight.="0,";
				}
				$ttlvalue=(empty($answers[1]))?$ttlvalue + 0:$ttlvalue + floatval($answers[1]);
			}
			$answer=substr($answer,0,strlen($answer)-1);
			$weight=substr($weight,0,strlen($weight)-1);
			$maxweight=substr($maxweight,0,strlen($maxweight)-1);
			$query="update `hr_tra`.`tbtraquesanswa` set dateanswer='$now', empid='$emp', name='$names', ";
			$query.="assessment='$assessment', companyid='$company', divisionid='$division', deptid='$dept', titleid='$title', ";
			$query.="arranswer='$answer', arrvalue='$weight', arrweight='$maxweight', ";
			$query.="totalvalue=$ttlvalue, updated='$now', username='$keico_username' where ";
			$query.="`hr_tra`.`tbtraquesanswa`.assessment='$assessment' and `hr_tra`.`tbtraquesanswa`.empid='$emp'";
		}
		
		$hasil=@mysql_query($query);
		Log_User("Add/Update", $hal, "-----");
		echo "<script language='javascript'>window.location='tbtraquesanswa.php'</script>";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Answer Questioner</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
<script language="javascript" src="js/event_keypress.js"></script>
<?php
	if(!empty($java)){echo $java;}
?>
</head>

<body onLoad="loadProcess();">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Answer Questioner</span></p>
<form method="POST" action="tbtraquesanswa.php?action=view" name="frmTraParam">
  <table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="25" colspan="4" valign="top"><strong>This Questioner is used to : </strong></td>
    </tr>
  <tr>
    <td width="116"><strong>Employee ID</strong></td>
    <td width="259"><input type="text" name="empidselected" id="empidselected" value="<?php echo $empidselected;?>" readonly="readonly"/> <input type="button" name="searchempselected" id="searchselected" value="search" onClick="frmTraParam.action='tbtraquesanswa.php?action=finduser1';frmTraParam.submit();"/>
      </td>
    <td width="116"><strong>Training ID</strong></td>
    <td width="383">
      <?php
	  	if ($assessmenthide!=1){
	  ?>
      <select class="textbox" name="assessment" id="assessment">
        <?php
	  	$query="select * from `hr_tra`.`tbtraquesta`";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$ya=($assessment==$r['assessment'])?"selected":"";
	  ?>
        <option value="<?php echo $r['assessment'];?>" <?php echo $ya;?>> <?php echo $r['assessment'];?></option>
        <?php
		}
	  ?>
      </select class="textbox">
      <?php }else{ ?>
      <input type="text" name="assessment" id="assessment" value="<?php echo $assessment;?>" readonly="readonly" style="top:0px;"/>
      <?php }?>
      </td>
  </tr>
  <tr>
    <td><strong>Name</strong></td>
    <td><input type="text" name="nameselected" value="<?php echo $nameselected; ?>" readonly="readonly" size="40"/></td>
     <td>&nbsp;</td>
    <td>
	  <?php
	  	if ($assessmenthide!=1){
	  ?>
      <input type="submit" name="view" id="view" value="view" />
      <input type="button" name="clear" id="clear" value="clear" onClick="frmTraParam.action='tbtraquesanswa.php?action=refresh';frmTraParam.submit();"/>
	  <?php
		}
	  ?>
      </td>
  </tr>
  <tr>
    <td><strong>Department</strong></td>
    <td><input type="text" name="deptselected" id="deptselected" value="<?php echo $deptselected;?>" readonly="readonly" size="40"/></td>
     <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Title</strong></td>
    <td><input type="text" name="titleselected" id="titleselected" value="<?php echo $titleselected;?>" readonly="readonly" size="40"/></td>
     <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" rowspan="2" style="color:#F00;font-weight:bold;" valign="bottom">
	<?php 
		if (!empty($msg)){
			$message="&nbsp;&nbsp;An error occurred :<br />".$msg;
			echo $message;
		}
	?>
    </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td>&nbsp;</td>
    </tr>
</table>
<?php
	if($active==1){
		$Rquery="select * from `hr_tra`.`tbtraquesanswa` where `hr_tra`.`tbtraquesanswa`.assessment='$assessment' and ";
		$Rquery.="`hr_tra`.`tbtraquesanswa`.empid='$empidselected'";
		$mysql=@mysql_query($Rquery);
		$row=@mysql_fetch_array($mysql);
		if($row){
			$numRs=explode(",",$row['arranswer']);
			$numR=count($numRs);
			for ($i=0;$i<$numR;$i++){
				$ans[$i+1]=$numRs[$i];
			}
		}
?>
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td colspan="4" height="35" valign="top"><strong>Answer the questions below</strong></td>
  </tr>
  <?php
  /*
  	$limit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $limit)-$limit+1;
	}*/
	
  	$mysql=@mysql_query($query);
	//$jumrow=@mysql_num_rows($mysql);
	//$numrow=0;
	while($r=@mysql_fetch_array($mysql)){
		//$numrow++; 

		//if (($numrow>=$position) && ($numrow<($position+$limit)))
		//{
			$ask=substr($r['askdesc'],0,100);
			if (strlen($r['askdesc'])>100){
				$ask.="<br />".ltrim(substr($r['askdesc'],100,200));
			}
			if (strlen($r['askdesc'])>200){
				$ask.="<br />".ltrim(substr($r['askdesc'],200,255));
			}
  ?>
  <tr>
    <td width="15">&nbsp;</td>
    <td width="10" height="30" valign="top"><?php echo $r['numberquest'].".";?></td>
    <td colspan="2" valign="top"><?php echo $ask;?></td>
  </tr>
  <?php
  		for ($i="a";$i<="f";$i++){
			if (!empty($r['choice'.$i])){
				$mynum=$r['numberquest'];
				if ($ans[$mynum]==$i){$ya="checked";}else{$ya="";}
  ?>
  <tr>
    <td width="15">&nbsp;</td>
    <td width="10" height="30">&nbsp;</td>
    <td width="10" align="left" valign="top">
    <input name="quest<?php echo $r['numberquest'];?>" type="radio" value="<?php echo $i.",".$r['weight'.$i];?>" <?php echo $ya;?>/></td>
    <td valign="top"><?php echo $r['choice'.$i];?></td>
  </tr>  
  <?php
				}
			}
	}
			
			//if ($numrow==$jumrow){
  ?>
   <tr>
    <td width="15">&nbsp;</td>
    <td width="10" height="30">&nbsp;</td>
    <td width="10" align="left" valign="top">&nbsp;</td>
    <td height="40"><input name="save" type="button" value="save this questioner" onClick="frmTraParam.action='tbtraquesanswa.php?action=savequest';frmTraParam.submit();" />
      <input name="cancel" type="button" value="cancel this questioner" onClick="frmTraParam.action='tbtraquesanswa.php';frmTraParam.submit();" /></td>
  </tr> 
  <?php
			//}
		//}
  ?>
</table>
<?php
	}
?>
<p>
<?php
/*
if($active==1){
$count=@mysql_num_rows($mysql);
$pages = ceil($count/$limit);
echo "Page : $page / ";
echo "Total records : $count <br>";


// link ke halaman sebelumnya Prev
if($page > 1){
	$prev = $page - 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?action=view&page=$prev\"><< Prev </a>";
}
else echo " << Prev ";
// menampilkan halaman 1 2 3 4 5 ...
for ($i = 1; $i <=$pages;$i++){
if($i != $page){
echo "<a href=\"$_SERVER[PHP_SELF]?action=view&page=$i\"> $i </a>";
}
else {echo (" $i ");}
}

// menampilkan halaman berikutnya Next

if($page < $pages){
	$next = $page + 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?action=view&page=$next\"> Next >> </a>";
	}
else echo " Next >>";
}
*/
?>
</p>
</form>
</body>
</html>