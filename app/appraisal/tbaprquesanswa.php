<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbaprquesanswa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Answer Questionnaire";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$actionprocess=intval($_GET["actionprocess"]);
	if($actionprocess<=1){
		$actionprocess=1;
	}else if($actionprocess>2){
		$actionprocess=3;
	}else{
		$actionprocess=2;
	}
	
	if(strtolower($_GET["action"])=="selectuser"){
		$empid=$_GET["empid"];
		
		$mysql=@mysql_query("select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'");
		$r=@mysql_fetch_array($mysql);
		if ($r){
			if($r['firstname']!=""){$name=$r['firstname'];}
			if($r['midname']!=""){$name.=" ".$r['midname'];}
			if($r['lastname']!=""){$name.=" ".$r['lastname'];}
			$name=(empty($name))?"*":$name;
			$deptid=(empty($r['deptid']))?"*":$r['deptid'];
			$titleid=(empty($r['titleid']))?"*":$r['titleid'];
			$companyid=(empty($r['companyid']))?"*":$r['companyid'];
			$divisionid=(empty($r['divisionid']))?"*":$r['divisionid'];
			$positionid=(empty($r['positionid']))?"*":$r['positionid'];
			
			if($positionid!="*"){
				$positions=explode(",", $positionid);
				$positionid=$positions[1];
			}
			
			if($companyid!="*"){
				$companys=explode(",", $companyid);
				$companyid=$companys[1];
			}
			
			if($divisionid!="*"){
				$divisions=explode(",", $divisionid);
				$divisionid=$divisions[1];
			}
						
			if($deptid!="*"){
				$depts=explode(",", $deptid);
				$deptid=$depts[1];
			}
			
			if($titleid!="*"){
				$titles=explode(",", $titleid);
				$titleid=$titles[1];
			}
			
			if(strtolower($positionid)=="director"){
				$divisionid="==All Branch==";
				$deptid="==All Branch===";
				$titleid="==All Branch==";
			}else if(strtolower($positionid)=="head division"){
				$deptid="==All Branch==";
				$titleid="==All Branch==";
			}else if(strtolower($positionid)=="head department"){
				$titleid="==All Branch==";
			}
		}else{
			clearText();
		}		
	}else if(strtolower($_GET["action"])=="selectquest"){
		$empid=getMyCookies("empidanswerquest");
		$name=getMyCookies("nameanswerquest");
		$deptid=getMyCookies("deptidanswerquest");
		$titleid=getMyCookies("titleidanswerquest");
		$companyid=getMyCookies("companyidanswerquest");
		$divisionid=getMyCookies("divisionidanswerquest");
		$positionid=getMyCookies("positionidanswerquest");
		
		$idquest=$_GET["idquest"];$assessment=$_GET["assessment"];
		
		$actionprocess=2;
	}else if(strtolower($_GET["action"])=="searchquest"){
		setCookies();
		$empid=$_POST["empid"];
		
		header("location:tblstquesta.php?callphp=tbaprquesanswa.php&empid=$empid");
		exit;	
	}else if(strtolower($_GET["action"])=="savequest"){
		getPost();
			
		@mysql_query("delete from `tbaprquesanswa` where `tbaprquesanswa`.`idquest` = '$idquest'");
		
		$query="insert into `tbaprquesanswa` (`idquest`, `dateanswer`, `empid`, `name`, `assessment`, `companyid`, ";	
		$query.="`divisionid`, deptid, titleid, positionid, arranswer, arrvalue, arrweight, totalvalue, updated, username) values (";
		$query.="'$idquest', '$now', '$empid' , '$name', '$assessment', '$companyid', '$divisionid', '$deptid' ,'$titleid', ";
		$query.="'$positionid'";
		
		$answer="";$weight="";$maxweight="";$ttlvalue=0;
		
		$Rquery="select * from `tbaprquesta` where `tbaprquesta`.`idquest`='$idquest' order by ";
		$Rquery.="`tbaprquesta`.`numberquest` desc";
		$mysql=@mysql_query($Rquery);
		$rcek=@mysql_fetch_array($mysql);
		for ($i=1;$i<=$rcek['numberquest'];$i++){			
			$answers=explode(",",$_POST["quest".$i]);
			$answer.=(empty($answers[0]))?"0,":$answers[0].",";
			$weight.=(empty($answers[1]))?"0,":$answers[1].",";
			$Rquery="select * from `tbaprquesta` where `tbaprquesta`.`idquest`='$idquest' and ";
			$Rquery.="`tbaprquesta`.`numberquest`='$i'";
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
		$query.=", '$answer', '$weight', '$maxweight', '$ttlvalue', '$now', '$keico_username')";
		
		@mysql_query($query);
		
		echo "
<script language='javascript'>
alert('This Questionnaire has been save..');
window.location='tbaprquesanswa.php';
</script>";
	}else{
		getPost();	
		
		if($empid=="*" || empty($empid)) clearText();
	}	
	
	if($_POST["clear"]){
		$empid="*";
		clearText();
		clearMyCookies("empidanswerquest");
		clearMyCookies("nameanswerquest");
		clearMyCookies("companyidanswerquest");
		clearMyCookies("divisionidanswerquest");
		clearMyCookies("deptidanswerquest");
		clearMyCookies("titleidanswerquest");
		clearMyCookies("positionidanswerquest");
	}
	
	function setCookies(){
		setMyCookies("empidanswerquest", $_POST["empid"]);
		setMyCookies("nameanswerquest", $_POST["name"]);
		setMyCookies("companyidanswerquest", $_POST["companyid"]);
		setMyCookies("divisionidanswerquest", $_POST["divisionid"]);
		setMyCookies("deptidanswerquest", $_POST["deptid"]);
		setMyCookies("titleidanswerquest", $_POST["titleid"]);
		setMyCookies("positionidanswerquest", $_POST["positionid"]);
	}
	
	function getPost(){
		global $idquest;global $assessment;global $empid;global $name;global $deptid;global $titleid;
		global $companyid;global $divisionid;global $positionid;
		
		$empid=$_POST["empid"];$name=$_POST["name"];$positionid=$_POST["positionid"];$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];$deptid=$_POST["deptid"];$titleid=$_POST["titleid"];$idquest=$_POST["idquest"];
		$assessment=$_POST["assessment"];	
		
		if(strtolower($divisionid)=="==all branch==") $divisionid="";
		if(strtolower($deptid)=="==all branch==") $deptid="";
		if(strtolower($titleid)=="==all branch==") $titleid="";
	}
	
	function clearText(){
		global $empid;global $name;global $deptid;global $titleid;global $companyid;global $divisionid;global $positionid;
		
		$empid="*";$name="*";$deptid="*";$titleid="*";$companyid="*";$divisionid="*";$positionid="*";	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Answer Questionnaire</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
<script language='javascript'>
function nextstep2(){
	var empid=document.getElementById("empid").value.replace(" ","");
	
	if(empid!="*"){
		document.frmAprsl.action='tbaprquesanswa.php?actionprocess=2';document.frmAprsl.submit();	
	}else{
		alert("Employee ID is empty...");
	}
}

function nextstep3(){
	var idquest=document.getElementById("idquest").value.replace(" ","");
	
	if(idquest!=""){
		document.frmAprsl.action='tbaprquesanswa.php?actionprocess=3';document.frmAprsl.submit();	
	}else{
		alert("Questionnaire ID is empty...");
	}
}

function saveprocess(){
	if(confirm('Are you sure you want to save this questionnaire ?!')){
		frmAprsl.action='tbaprquesanswa.php?action=savequest';frmAprsl.submit();	
	}
}

function cancelprocess(){
	if(confirm('Are you sure you want to cancel this questionnaire ?!')){
		frmAprsl.action='tbaprquesanswa.php?actionprocess=2';frmAprsl.submit();	
	}
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization"><strong>Answer Questionnaire</strong>&nbsp;&nbsp;<strong>(  Step <?php echo $actionprocess;?> / 3 )</strong></span></p>
<form method="POST" action="tbaprquesanswa.php" name="frmAprsl">
  <table width="850" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="402" style="padding:0" valign="top"><table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>This Questionnaire is used : </strong></td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
        <tr>
          <td height="27" scope="row" style="padding:0"><table width="400" border="0" cellspacing="2" cellpadding="2">
            <tr>
              <td width="105" height="27"><strong>Employee ID</strong></td>
              <td><input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
                <?php
          	if ($actionprocess==1 || empty($actionprocess)){
		  ?>
                <input type="button" name="searchemp" id="search" value="search" onClick="frmAprsl.action='tblstempinfa.php?callphp=tbaprquesanswa.php';frmAprsl.submit();"/>
                <?php
			}
		  ?></td>
            </tr>
            <tr>
              <td><strong>Name</strong></td>
              <td><input type="text" name="name" value="<?php echo $name; ?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <tr>
              <td height="27"><strong>Position</strong></td>
              <td><input type="text" name="positionid" id="positionid" value="<?php echo $positionid;?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <tr>
              <td height="27"><strong>Company</strong></td>
              <td><input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <tr>
              <td height="27"><strong>Division</strong></td>
              <td><input type="text" name="divisionid" id="divisionid" value="<?php echo $divisionid;?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <tr>
              <td height="27"><strong>Department</strong></td>
              <td><input type="text" name="deptid" id="deptid" value="<?php echo $deptid;?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <tr>
              <td height="27"><strong>Title</strong></td>
              <td><input type="text" name="titleid" id="titleid" value="<?php echo $titleid;?>" readonly size="40" style="background:#FFF"/></td>
            </tr>
            <?php 
			if ($actionprocess==1 || empty($actionprocess)){
		?>
            <tr>
              <td height="40">&nbsp;</td>
              <td><input type="button" name="next" id="next" value="   next   " onClick="nextstep2();">
                <input type="submit" name="clear" id="clear" value="   clear   "></td>
            </tr>
            <?php
			}
		  ?>
          </table></td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table></td>
      <td width="488" valign="top" style="padding:0;" align="right">
      <?php
	  	if ($actionprocess >= 2){
	  ?>
      <table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en">Determine the </span>Questionnaire : </strong></td>
          </tr>
        <tr>
          <td height="5"></td>
          </tr>
        <tr>
          <td height="27" scope="row" style="padding:0">
            <table width="400" border="0" cellspacing="2" cellpadding="2">
              <tr>
                <td width="105" height="27"><strong>ID Quest</strong></td>
                <td><input type="text" name="idquest" id="idquest" value="<?php echo $idquest;?>" readonly style="background:#FFF"/>
                  <input type="button" name="search" id="search2" value="search" onClick="frmAprsl.action='tbaprquesanswa.php?action=searchquest';frmAprsl.submit();"/></td>
              </tr>
              <tr>
                <td height="27"><strong>Assessment</strong></td>
                <td><input name="assessment" type="text" id="assessment" value="<?php echo $assessment; ?>" size="40" readonly style="background:#FFF"/></td>
              </tr>
              <tr>
                <td height="40">&nbsp;</td>
                <td><?php
				if ($actionprocess == 2){
			?>
                  <input type="button" name="next2" id="next2" value="   next   " onClick="nextstep3();">
                  <input type="submit" name="back" id="back" value="   back   ">
                  <?php
				}
			?></td>
            </tr>
          </table>
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
            <?php
      	}
	  ?>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="padding:0">
      <?php
	  	if($actionprocess > 2){
			if(empty($empid) || $empid=="*"){
				echo "
<script language='javascript'>
window.location='tbaprquesanswa.php';
</script>
				";
			}
			$Rquery="select * from `tbaprquesanswa` where `tbaprquesanswa`.assessment='$assessment' and ";
			$Rquery.="`hr_aprsl`.`tbaprquesanswa`.empid='$empid'";
			$mysql=@mysql_query($Rquery);
			$row=@mysql_fetch_array($mysql);
			if($row){
				$numRs=explode(",",$row['arranswer']);
				$numR=count($numRs);
				for ($i=0;$i<$numR;$i++){
					$ans[$i+1]=$numRs[$i];
				}
			}
			echo "<br />";
	  ?>
      <table width="100%" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Answer the questions below</strong></td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
        <tr>
          <td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellspacing="2" cellpadding="2">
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
	$query="select * from `tbaprquesta` where `tbaprquesta`.`idquest`='$idquest' order by ";
	$query.="`tbaprquesta`.numberquest asc";
	$mysql=@mysql_query($query);
	//$jumrow=mysql_num_rows($mysql);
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
              <td width="10" height="30">&nbsp;</td>
              <td width="10" align="left" valign="top"><input name="quest<?php echo $r['numberquest'];?>" type="radio" value="<?php echo $i.",".$r['weight'.$i];?>" <?php echo $ya;?>/></td>
              <td valign="top"><?php echo $r['choice'.$i];?></td>
            </tr>
            <?php
				}
			}
	}
			
			//if ($numrow==$jumrow){
  ?>
            <?php
			//}
		//}
  ?>
            <tr>
              <td height="10" colspan="3"></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <td height="40">
            <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          <input name="save" type="button" value=" save this questionnaire " onClick="saveprocess();" <?php echo $dis;?> />
          &nbsp;&nbsp;
          <input name="cancel" type="button" value=" cancel this questionnaire " onClick="cancelprocess();" />
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
      <?php
		}
	  ?>
      </td>
    </tr>
  </table>
</form>
</body>
</html>