<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbapr_quislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Performance Assessment";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbapr_quislista.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
	$evaluator = getMyCookies("keico_username");
	
	if(strtolower($evaluator)=="everyone"){
		$evaluator=getMyCookies("keico_empid");
		$S_evaluator="SELECT * FROM `tbempinfa` WHERE `empid`='$evaluator'";
		$Q_evaluator=sql_query($S_evaluator);
		$D_evaluator=sql_fetch_array($Q_evaluator);
		$name_evaluator=$D_evaluator['firstname']." ".$D_evaluator['midname']." ".$D_evaluator['lastname'];
	}
	// echo "Evaluator =>".$evaluator."<br/>";
	
	$keico_username = getMyCookies("keico_username");
	$datepicker = date('Y-m-d');
		
	if($_POST["btnsave"] || $_GET["action"] == "change"){
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		// echo "Evaluator Before =>".$evaluator."<br/>";
		$evaluator=$_POST['evaluator'];
		// echo "Evaluator After =>".$evaluator."<br/>";
		
		while($data=sql_fetch_array($Rquery)){
			$firstname=$data['firstname'];
			$midname=$data['midname'];
			$lastname=$data['lastname'];
			$name=$firstname." ".$midname." ".$lastname;
			$companyid=$data['companyid'];
			$positionid=$data['positionid']; 
			$divisionid=$data['divisionid']; 
			$deptid=$data['deptid']; 
			$titleid=$data['titleid']; 
		}
		getPOST();
	} else {
		LoadScore();
	}
	
	$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery)){
		$firstname=$data['firstname'];
		$midname=$data['midname'];
		$lastname=$data['lastname'];
		$name=$firstname." ".$midname." ".$lastname;
		$companyid=$data['companyid'];
		$positionid=$data['positionid']; 
		$divisionid=$data['divisionid']; 
		$deptid=$data['deptid']; 
		$titleid=$data['titleid']; 
	}

	if($_POST["btnsave"]){
		$tQuest=$_POST['tQuest'];
		Save();
	}

function getPOST(){
	global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
	global $aprperiodeid; global $aprid; global $n; global $numberapr; global $subweightapr; global $indicatorapr;
	global $arrindicatorapr; global $idquis; global $namequis; global $askdesc; global $choicea; global $choiceb;
	global $choicec; global $choiced; global $choicee; global $Rfound; global $companyid; global $divisionid;
	global $deptid; global $titleid; global $aprname; global $aprdescr; global $durationid; global $direction; global $ans;
	global $dfr; global $dtl;
	
	$aprperiodeid=$_POST['aprPeriode'];
	$Rfound=0;
	$sqlquery1="SELECT * FROM `tbapredita` WHERE `aprid`='$aprperiodeid' and `companyid`='$companyid'";
	$sqlquery2="  AND `divisionid`='$divisionid'"; $sqlquery22="  AND `divisionid`=''";
	$sqlquery3=" AND `deptid`='$deptid'"; $sqlquery33=" AND `deptid`=''";
	$sqlquery4=" AND `titleid`='$titleid'"; $sqlquery44=" AND `titleid`=''";
	$Rquery=sql_query($sqlquery1);//.$sqlquery2.$sqlquery3.$sqlquery4);
	
	while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		$dfr=$data['datefr'];
		$dtl=$data['datetl'];
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
			$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
			$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery22.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
			$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) {
		echo "Data appraisal not found in data, please ask administrator !!";
	}

	if ($Rfound==1) { 
		$sqlquery="SELECT * FROM `tbapredita` WHERE `aprid`='$aprid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$aprname=$data['aprname'];
			$aprdescr=$data['aprdescr'];
			$durationid=$data['durationid'];
			$direction=$data['companyid']." -> ".$data['divisionid']." -> ".$data['deptid']." -> ".$data['titleid'];
		}
	}

	$sqlquery="SELECT * FROM `tbapredita_quis` WHERE `aprid`='$aprid' order by `numberapr` asc";
	
	$Rquery=sql_query($sqlquery);
	$counttable=sql_num_rows($Rquery);
	$n=0;
	
	while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$n]=$data['numberapr'];
		$subweightapr[$n]=$data['subweightapr'];
		$indicatorapr[$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idquis[$n]=$arrindicatorapr[0];
		$namequis[$n]=$arrindicatorapr[1];
		
		// $evaluator=getMyCookies("keico_empid");

		$i=0;
		$query="select * from `tbaprquisa` where `idquis`='$idquis[$n]' AND `datefr` <= '$datepicker'  AND `datetl` >= '$datepicker' order by `numberquest` asc";
		$mysql=sql_query($query);
		$countquest[$n]=sql_num_rows($mysql);
		
		while($r=sql_fetch_array($mysql)){
			$i++;
			$askdesc[$n][$i]=$r["askdesc"];
			$choicea[$n][$i]=$r["choicea"];
			$choiceb[$n][$i]=$r["choiceb"];
			$choicec[$n][$i]=$r["choicec"];
			$choiced[$n][$i]=$r["choiced"];
			$choicee[$n][$i]=$r["choicee"];
		}
	}
	
	$datepickerYYYY = substr($datepicker,0,4);
	$s="select * from `tbapr_quisa` where `empid` ='$empid'  AND `aprid`='$aprid' AND `evaluator`='$evaluator'";
	$q=sql_query($s);
	$nox=0;
	
	while($d=sql_fetch_array($q)){
		$nox++;
		$ans[$nox]=$d['score'];
	}
	
	// echo $aprid;	
	
	/*$empid=$_POST['empid'];
	$evaluator=$_POST['evaluator'];
	$datepicker=$_POST['datepicker'];
	$counttable=$_POST['counttable'];

	for($n=1;$n<=$counttable;$n++){
		$countquest[$n]=$_POST["countquest".$n];
		for($i=1;$i<=$countquest[$n];$i++){
			$quisscore[$n][$i]=$_POST["quisscore".$n.$i];
		}
	}*/
	
} //getPOST()

function Save(){
	global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr; global $uri; global $tQuest; 
	
	// $evaluator=getMyCookies("keico_empid");
	// $evaluator=$_POST['evaluator'];
	
	$s="select * from `tbapr_quisa` where `empid`='$empid' and `evaluator`='$evaluator'";
	
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$c=sql_num_rows($q);
	
	if($c==0){
		$s="select * from `tbempinfa` where `empid` = '$evaluator'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$firstname_evaluator=$d['firstname'];
		$midname_evaluator=$d['midname'];
		$lastname_evaluator=$d['lastname'];
		$names_evaluator=trim(trim($firstname_evaluator ." ".$midname_evaluator) ." ".$lastname_evaluator);
		
		$s="select * from `tbempinfa` where `empid` = '$empid'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$aprName=$d['aprName'].$names_evaluator."-";
		
		$s="UPDATE `tbempinfa` set `aprName`='$aprName' where `empid`='$empid'";
		$q=sql_query($s);
	}
	
	for($n=1;$n<=$tQuest;$n++){
		$tQuestName=$_POST['tQuestName'.$n];
		$tSubQuestName=$_POST['tSubQuestName'.$n];
		$answer=$_POST['t'.$n];
		
		$datepickerYYYY = substr($datepicker,0,4);
		$query="SELECT * FROM `tbapr_quisa` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$tQuestName' and `subweightapr`='$tSubQuestName' and `evaluator`='$evaluator'";
	
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if ($num>0) {
			 $query="DELETE FROM `tbapr_quisa` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$tQuestName' and `subweightapr`='$tSubQuestName' and `evaluator`='$evaluator'";
			sql_query($query);
		}
		
		
		
		$query="INSERT INTO `tbapr_quisa` (`empid`,`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `score`";
		$query.=", `updated`, `username`, `evaluator`, `assessmentdate`) VALUES ";
		$query.="('$empid', '$aprid', '$tQuestName', '$tSubQuestName', '', '$answer', '$now', '$keico_username'";
		$query.=", '$evaluator', '$datepicker')";
		$hasil = sql_query($query);
		
		
		
	}
	
	
	$ndate=date("Y-m-d");
	// $aprName=$evaluator .",";
	// $s="select * from `tbaprempstata` where empid
	$s="UPDATE `tbempinfa` set `statapr`='$ndate' where `empid`='$empid'";
	$q=sql_query($s);
	
	
	
	if($hasil){
			echo "<script>;alert('Save process success..');document.location.href='?menu=tbapr_quislista.php'</script>";
		}else{
			echo "<script>;alert('Save process Fail..');document.location.href='?menu=tbapr_quislista.php'</script>";
		}
	

	/*for($n=1;$n<=$counttable;$n++){
		$score="";
		for($i=1;$i<=$countquest[$n];$i++){
			if ($i>1) {$score .=",";}
			$score .= $quisscore[$n][$i];
		}
		

	
		
  	}*/
	
} //Save()

function LoadScore(){
	global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr;
	
	$evaluator_load = getMyCookies("keico_username");
	
	if(strtolower($evaluator_load)=="everyone"){
		$evaluator_load = getMyCookies("keico_empid");
	}
	
	$n=0;
	$datepickerYYYY = substr($datepicker,0,4);
	$query="SELECT * FROM `tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$datepickerYYYY' AND `evaluator`='$evaluator_load' order by `numberapr` asc";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$n++;
		$quisscore[$n]=explode(",",$r['score']);
		array_unshift($quisscore[$n], "0");
		$datepicker=$r['assessmentdate'];
		$evaluator=$r['evaluator'];
  	}
	
} //Save()
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Competency Editor -&gt; View</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
	});
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
//				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=0; var n=1; var i=1;
		for (n=1;n<=4;n++) {
		  for (i=1;i<=4;i++) {
			a=document.getElementById("quisscore"+n+i).value;
			if(a.replace(" ","")==""){
				alert ("Require data (score) table: "+n+" coloum: "+i+" is empty...");
				n=100; i=100;
				return false;
			}
		  }
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Attendance Performance</div>
<br>
<form method="POST" action="<?php echo $uri; ?>?menu=tbapr_quisa.php&&action=change" name="frmAprsl">
	<table width="954" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
		<tr>
			<td width="499" height="23" valign="top">
				<table width="100%" height="286" border="0" cellpadding="2" cellspacing="2">
					<tr bgcolor="#116B8D" style="color:#FFF;">
						<td height="25" colspan="2" valign="top"><strong>Employee Information :</strong></td>
						<td colspan="2" valign="top">
							<strong> Information :</strong>
						</td>
					</tr>
				<tr>
					<td width="110" height="25">
						<strong>Employee ID</strong>
					</td>
					<td width="264">
						<strong>
							<input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
						</strong>
					</td>
					<td width="92">
						<Strong>Appraisal ID</strong>
					</td>
					<td width="454">
						<strong>
							<input name="aprid" type="text" id="aprid" style="background:#FFF" value="<?php echo $aprid;?>" size="30" readonly/>
						</strong>
					</td>
				</tr>
				<tr>
					<td>
						<strong>Name</strong>
					</td>
					<td>
						<strong>
							<input type="text" name="name" value="<?php echo $name; ?>" readonly size="37"/ style="background:#FFF">
						</strong>
					</td>
					<td>
						<strong>Appraisal Name</strong>
					</td>
					<td>
						<strong>
							<input name="aprname" type="text" id="aprname"/ style="background:#FFF" value="<?php echo $aprname; ?>" size="50" readonly>
						</strong>
					</td>
				</tr>
				<tr>
					<td>
						<strong>Company</strong>
					</td>
					<td>
						<strong>
							<input type="text" name="companyid" value="<?php echo $companyid; ?>" readonly size="37" style="background:#FFF"/>
						</strong>
					</td>
					<td>
						<strong>Duration</strong>
					</td>
					<td>
						<strong>
							<input name="durationid" type="text" id="durationid"/ style="background:#FFF" value="<?php echo $durationid; ?>" size="50" readonly>
						</strong>
					</td>
				</tr>
				<tr>
					<td height="23"><strong>Division</strong></td>
					<td>
						<strong>
							<input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
						</strong></td>
				  <td><strong>Description</strong></td>
				  <td rowspan="4" valign="top"><strong>
					<textarea name="aprdescr" cols="50" readonly id="aprdescr" style="background:#FFF"><?php echo $aprdescr; ?></textarea>
				  </strong></td>
				  </tr>
				<tr>
				  <td><strong>Department</strong></td>
				  <td><strong>
					<input type="text" name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
					</strong></td>
				  <td>&nbsp;</td>
				  </tr>
				<tr>
				  <td><strong>Position</strong></td>
				  <td><strong>
					<input type="text" name="positionid" value="<?php echo $positionid; ?>" readonly size="37" style="background:#FFF"/>
					</strong></td>
				  <td>&nbsp;</td>
				  </tr>
				<tr>
				  <td><strong>Evaluator</strong></td>
				  <td><strong>
				  <?php
					if(strtolower(getMyCookies("keico_username"))=="everyone"){
						$DISPLAYNAME=$name_evaluator;
					}else{
						$DISPLAYNAME=$evaluator;
					}
				  ?>
					<input type="text" name="display_evaluator" value="<?php echo $DISPLAYNAME; ?>" size="37" style="background:#FFF"/>
					<input type="text" name="evaluator" value="<?php echo $evaluator; ?>" size="37" style="background:#FFF"/>
					</strong></td>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  </tr>
				<tr>
				  <td><strong>Assessment date </strong></td>
				  <td bgcolor="#FFFFFF"><?php
							if(strtolower($keico_username)!="everyone"){
						?>
					<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
					<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
					<?php
							}else{
								echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
							}
						?></td>
				  <td bgcolor="#FFFFFF"><strong>Direction</strong></td>
				  <td bgcolor="#FFFFFF"><strong>
					<input name="direction" type="text" id="direction"/ style="background:#FFF" value="<?php echo $direction; ?>" size="75" readonly>
				  </strong></td>
				  </tr>
				 <tr>
					<td><strong>Appraisal Periode Name</strong></td>
					<td>
						<select name="aprPeriode" onchange="frmAprsl.submit();">
							<option></option>
							<?php
								$datetnow=strtotime(date("Y-m"));
								$s="select * from `tbapredita`";
								$q=sql_query($s);
								
								while($d=sql_fetch_array($q)){
									$startdate_years = substr($d['datefr'],0,4);
									$startdate_month = substr($d['datefr'],5,2);
									$enddate_years = substr($d['datetl'],0,4);
									$enddate_month = substr($d['datetl'],5,2);
									$datetfrom = strtotime($startdate_years."-".$startdate_month);
									$datetto= strtotime($enddate_years."-".$enddate_month);
									
									if($aprperiodeid==$d['aprid']){
										$selected="selected='selected'";
									}else{
										$selected="";
									}
									
									if($datetnow >= $datetfrom && $datetnow <= $datetto){
										?>	
											<option value="<?php echo $d['aprid'];?>" <?php echo $selected;?>><?php echo $d['aprname'];?></option>
										<?php
									}
								}
							?>
						</select>
					</td>
					<td><strong>Date Periode</strong></td>
					<td>
						<input type="text" readonly="readonly" value="<?php echo $dfr;?>"/>
						&nbsp;To&nbsp;
						<input type="text" readonly="readonly" value="<?php echo $dtl;?>"/>
					</td>
				</tr>
				  <tr bgcolor="#116B8D" style="color:#FFF;">
				  <td colspan="2">&nbsp;</td>
				  <td colspan="2">&nbsp;</td>
				  </tr>
				</table></td>
	  </tr>
</table>

<p><strong>Answer Questionnaire</strong></p>

<?php
	$tQuest=0;
	for ($n=1;$n<=$counttable;$n++){
?>
<span style="width:100%; text-align:right; height:25px; padding-top:10px;">
<input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
</span>

<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
  <tr>
    <td width="60" height="30" bgcolor="#F9F9F9">ID</td>
    <td colspan="2" bgcolor="#F9F9F9"><strong>
      <input name="idquis<?php echo $n;?>" type="text" id="idquis<?php echo $n;?>" style="background:#FFF" value="<?php echo $idquis[$n];?>" size="35" readonly/>
    </strong></td>
    </tr>
  <tr>
    <td height="30" bgcolor="#F9F9F9">Name</td>
    <td colspan="2" bgcolor="#F9F9F9"><strong>
      <input name="namequis<?php echo $n;?>" type="text" id="namequis<?php echo $n;?>" style="background:#FFF" value="<?php echo $namequis[$n];?>" size="35" readonly/>
    </strong></td>
    </tr>
  <tr>
	<table>
	
	</table>
  </tr>
  <tr>
	<table>
		<?php
			$qtypeid=$idquis[$n];
			$s="SELECT * FROM `tbaprquisa` where `quest_type`='$qtypeid' order by idquis";
			$q=sql_query($s);
			$quest_name="";
			$xno=0;
			
			while($d=sql_fetch_array($q)){
				$startdate_years = substr($d['datefr'],0,4);
				$startdate_month = substr($d['datefr'],5,2);
				$enddate_years = substr($d['datetl'],0,4);
				$enddate_month = substr($d['datetl'],5,2);
				$datetfrom = strtotime($startdate_years."-".$startdate_month);
				$datetto= strtotime($enddate_years."-".$enddate_month);
						
				if($aprperiodeid==$d['aprid']){
					$selected="selected='selected'";
				}else{
					$selected="";
				}
						
				 if($datetnow >= $datetfrom && $datetnow <= $datetto){
			
				$xno++;
				$tQuest++;
				if($quest_name<>$d['quest_name']){
					$qname=$d['quest_name'];
					echo "<tr bgcolor='#FF3300'>
							<td colspan='2'><input type='text' value='$qname' size='58' readonly='readonly'/>
						</tr>";
				}
				
		?>
				
				<tr bgcolor="#CCFFFF" >
					<td><textarea rows='7'  readonly='readonly'><?php echo $d['askdesc'];?></textarea>
						<input type="hidden" name="tQuestName<?php echo $tQuest?>" value="<?php echo $d['idquis'];?>" />
						<input type="hidden" name="tSubQuestName<?php echo $tQuest?>" value="<?php echo $d['numberquest'];?>"/>
					</td>
					<td>
						<table>
							<?php
								
								$weight=array("1"=>$d['weighta'],$d['weightb'],$d['weightc'],$d['weightd'],$d['weighte'],$d['weightf'],"< ".$d['weightg']);
								$answer=array("1"=>$d['weighta'],$d['weightb'],$d['weightc'],$d['weightd'],$d['weighte'],$d['weightf'],3);
								for($fno=1;$fno<=7;$fno++){	
									
									
							?>
									<tr>
										<td>
										<input type="radio" name="t<?php echo $tQuest;?>" value="<?php echo $answer[$fno];?>" <?php
										if($ans[$tQuest]== $answer[$fno]){
											echo "checked='checked'";
									}
										?>/>&nbsp;<?php echo $weight[$fno];?></td>
									</tr>
							<?php
								}
							?>
						</table>
					</td>
				</tr>
				<tr>
					<td colspan="2"></td>
				</tr>
		<?php
				$quest_name=$d['quest_name'];
				}
			}
		?>
	</table>
  </tr>
</table>
<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
	<tr height="20" bgcolor="#116B8D" style="color:#FFF;">
    	<td colspan="4"></td>
    </tr>
  	<?php
		for ($i=1;$i<=$countquest[$n];$i++){
	?>
  <tr>
    <td align="right" valign="top"><span style="width:50px; float:left"><strong><?php echo $i;?>.</strong></span></td>
    <td height="25" colspan="3" align="left"><span style="float:left">
      <textarea name="askdesc<?php echo $n.$i;?>" cols="80" rows="2" readonly id="askdesc<?php echo $n.$i;?>" style="background:#FFF"><?php echo $askdesc[$n][$i];?></textarea>
      </span></td>
  </tr>
  <tr>
    <td width="74" align="right">&nbsp;</td>
    <td width="31" height="25" align="left"><strong>a.</strong></td>
    <td width="40"><span style="padding:0">
    <?php $ya=($quisscore[$n][$i]=="a")?"checked":"";?>
      <input name="quisscore<?php echo $n.$i;?>" type="radio" id="quisscore<?php echo $n.$i;?>" value="a" <?php echo $ya?>>
      </span></td>
    <td width="811"><input name="choicea<?php echo $n.$i;?>" type="text" id="choicea<?php echo $n.$i;?>" value="<?php echo $choicea[$n][$i];?>" size="55" readonly style="background:#FFF"></td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td height="25" align="left"><strong>b.</strong></td>
    <td><span style="padding:0">
        <?php $ya=($quisscore[$n][$i]=="b")?"checked":"";?>
      <input name="quisscore<?php echo $n.$i;?>" type="radio" id="quisscore<?php echo $n.$i;?>" value="b" <?php echo $ya?>>
    </span></td>
    <td><input name="choiceb<?php echo $n.$i;?>" type="text" id="choiceb<?php echo $n.$i;?>" value="<?php echo $choiceb[$n][$i];?>" size="55" readonly style="background:#FFF"></td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td height="25" align="left"><strong>c.</strong></td>
    <td><span style="padding:0">
      <?php $ya=($quisscore[$n][$i]=="c")?"checked":"";?>
      <input name="quisscore<?php echo $n.$i;?>" type="radio" id="quisscore<?php echo $n.$i;?>" value="c" <?php echo $ya?>>
    </span></td>
    <td><input name="choicec<?php echo $n.$i;?>" type="text" id="choicec<?php echo $n.$i;?>" value="<?php echo $choicec[$n][$i];?>" size="55" readonly style="background:#FFF"></td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td height="25" align="left"><strong>d.</strong></td>
    <td><span style="padding:0">
      <?php $ya=($quisscore[$n][$i]=="d")?"checked":"";?>
      <input name="quisscore<?php echo $n.$i;?>" type="radio" id="quisscore<?php echo $n.$i;?>" value="d" <?php echo $ya?>>
    </span></td>
    <td><input name="choiced<?php echo $n.$i;?>" type="text" id="choiced<?php echo $n.$i;?>" value="<?php echo $choiced[$n][$i];?>" size="55" readonly style="background:#FFF"></td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td height="25" align="left"><strong>e.</strong></td>
    <td><span style="padding:0">
      <?php $ya=($quisscore[$n][$i]=="e")?"checked":"";?>
      <input name="quisscore<?php echo $n.$i;?>" type="radio" id="quisscore<?php echo $n.$i;?>" value="e" <?php echo $ya?>>
    </span></td>
    <td><input name="choicee<?php echo $n.$i;?>" type="text" id="choicee<?php echo $n.$i;?>" value="<?php echo $choicee[$n][$i];?>" size="55" readonly style="background:#FFF"></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td height="25" align="left" valign="top">&nbsp;</td>
    <td>&nbsp;</td>
    <td><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
      <input type="hidden" name="countquest<?php echo $n;?>" id="countquest<?php echo $n;?>" value="<?php echo $countquest[$n];?>" />
    </span></td>
  </tr>
  <tr height="20" bgcolor="#116B8D" style="color:#FFF;">
  	<td colspan="4"></td>
  </tr>
  <?php
				}
			?>
			<input type="hidden" value="<?php echo $tQuest;?>" name="tQuest"/>
</table>
<p>
  <?php  // Ambil dari tabel tbapredita_kpi
		
		}
  ?>
</p>
  <p>
  <table width="956" height="50" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
  	<tr>
  		<td>
    <input type="button" name="btnback" id="btnback" value="   back   " onClick="window.location='<?php echo $uri; ?>?menu=tbapr_quislista.php'" class="button_other">
    <input type="submit" name="btnsave" id="btnsave" value="    save   " onClick="return tanyasave()" class="button_add">
  </p>
      </td>
  	</tr>
  </table>
</form>
</body>
</html>