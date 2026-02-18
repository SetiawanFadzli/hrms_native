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
	$keico_username = getMyCookies("keico_username");
	$datepicker = date('Y-m-d');
		
	if($_POST["btnsave"] || $_GET["action"] == "change"){
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$evaluator=getMyCookies("keico_username");
		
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
	global $dfr; global $dtl; global $optionA; global $optionB; global $optionC; global $optionD; global $optionE;
	global $weightA; global $weightB; global $weightC; global $weightD; global $weightE;
	
	$aprperiodeid=$_POST['aprPeriode'];
	$Rfound=0;
	$sqlquery1="SELECT * FROM `tbaprcompa` WHERE `idcomp`='$aprperiodeid'";
	$sqlquery2="  AND `divisionid`='$divisionid'"; 
	$sqlquery22="  AND `divisionid`=''";
	$sqlquery3=" AND `deptid`='$deptid'"; 
	$sqlquery33=" AND `deptid`=''";
	$sqlquery4=" AND `titleid`='$titleid'"; 
	$sqlquery44=" AND `titleid`=''";
	
	$Rquery=sql_query($sqlquery1);
	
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

	$sqlquery="SELECT * FROM `tbaprcompa` INNER JOIN `tbaprcomplista` ON `tbaprcompa`.`idcomp`=`tbaprcomplista`.`idcomp` WHERE `tbaprcompa`.`idcomp`='$aprperiodeid'";
	$Rquery=sql_query($sqlquery);
	$counttable=sql_num_rows($Rquery);
	$n=0;
	
	while($data=sql_fetch_array($Rquery)){
		$n++;
		$nameComp=$data['namecomp'];
		$numberapr[$n]=$data['numberapr'];
		$subweightapr[$n]=$data['subweightapr'];
		$indicatorapr[$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idquis[$n]=$arrindicatorapr[0];
		$namequis[$n]=$data['askdesc'];
		
		$optionA[$n]=$data['choicea'];
		$optionB[$n]=$data['choiceb'];
		$optionC[$n]=$data['choicec'];
		$optionD[$n]=$data['choiced'];
		$optionE[$n]=$data['choicee'];
		
		$weightA[$n]=$data['weighta'];
		$weightB[$n]=$data['weightb'];
		$weightC[$n]=$data['weightc'];
		$weightD[$n]=$data['weightd'];
		$weightE[$n]=$data['weighte'];

		$i=0;
		$sqlquery="SELECT * FROM `tbaprcompa` INNER JOIN `tbaprcomplista` ON `tbaprcompa`.`idcomp`=`tbaprcomplista`.`idcomp` WHERE `tbaprcompa`.`idcomp`='$aprperiodeid'";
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
	$nox=0;
	$aprid=$aprperiodeid;
	$aprname=$nameComp;
	
} //getPOST()

function Save(){
	global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr; global $uri; global $tQuest; 
	
	$evaluator=getMyCookies("keico_empid");
	$aprid=$_POST['aprPeriode'];
	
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
	}
	
	if(strtolower($keico_username)<>"admin"){
		$evaluator=getMyCookies("keico_empid");
	}else{
		$evaluator=$keico_username;
	}
	
	for($n=1;$n<=$tQuest;$n++){
		$tQuestName=$_POST['tQuestName'.$n];
		$tSubQuestName=$_POST['tSubQuestName'.$n];
		$answer=$_POST['opt'.$n];
		$ansewerIndexA=$_POST['indA'.$n];
		$ansewerIndexB=$_POST['indB'.$n];
		$ansewerIndexC=$_POST['indC'.$n];
		$ansewerIndexD=$_POST['indD'.$n];
		$ansewerIndexE=$_POST['indE'.$n];
		
		$datepickerYYYY = substr($datepicker,0,4);
		$query="SELECT * FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' and `evaluator`='$evaluator'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		
		if ($num>0) {
			 $query="DELETE FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' and `evaluator`='$evaluator'";
			sql_query($query);
		}
		
		if($ansewerIndexA<>""){
			$indc="A";
		}
		
		if($ansewerIndexB<>""){
			$indc="B";
		}
		
		if($ansewerIndexC<>""){
			$indc="C";
		}
		
		if($ansewerIndexD<>""){
			$indc="D";
		}
		
		if($ansewerIndexE<>""){
			$indc="E";
		}
		
		if(strtolower($keico_username)<>"admin"){
			$evaluator=getMyCookies("keico_empid");
		}else{
			$evaluator=getMyCookies("keico_username");
		}
		
		$query="INSERT INTO `tbapr_quisacomp` (`empid`,`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `score`";
		$query.=", `updated`, `username`, `evaluator`, `assessmentdate`) VALUES ";
		$query.="('$empid', '$aprid', '$n', '$tSubQuestName', '$indc', '$answer', '$now', '$keico_username'";
		$query.=", '$evaluator', '$datepicker')";
		$hasil = sql_query($query);
	}
	
	$ndate=date("Y-m-d");
	$s="UPDATE `tbempinfa` set `statcompa`='$ndate' where `empid`='$empid'";
	$q=sql_query($s);
	
	if(strtolower($keico_username)<>"admin"){
		$evaluator=getMyCookies("keico_empid");
	}else{
		$evaluator=getMyCookies("keico_username");
	}
	
	if($hasil){
		echo "<script>;alert('Save process success..');document.location.href='?menu=tbapr_complista.php'</script>";
	}else{
		echo "<script>;alert('Save process Fail..');document.location.href='?menu=tbapr_complista.php'</script>";
	}
} 

function LoadScore(){
	global $empid; global $counttable; global $countquest; global $quisscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idquis; global $namequis; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr;
	
	$n=0;
	$aprperiodeid=$_POST['aprPeriode'];
	$datepickerYYYY = substr($datepicker,0,4);
	$query="SELECT * FROM `tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$datepickerYYYY' order by `numberapr` asc";
	$mysql=sql_query($sqlquery);
	
	while($r=sql_fetch_array($mysql)){
		$n++;
		$quisscore[$n]=explode(",",$r['score']);
		array_unshift($quisscore[$n], "0");
		$datepicker=$r['assessmentdate'];
		$evaluator=$r['evaluator'];
  	}
}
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
	
		function filledA(J){
			document.getElementById('indA'+J).value="A";
			document.getElementById('indB'+J).value="";
			document.getElementById('indC'+J).value="";
			document.getElementById('indD'+J).value="";
			document.getElementById('indE'+J).value="";
		}
	
		function filledB(J){
			document.getElementById('indA'+J).value="";
			document.getElementById('indB'+J).value="B";
			document.getElementById('indC'+J).value="";
			document.getElementById('indD'+J).value="";
			document.getElementById('indE'+J).value="";
		}
	
		function filledC(J){
			document.getElementById('indA'+J).value="";
			document.getElementById('indB'+J).value="";
			document.getElementById('indC'+J).value="C";
			document.getElementById('indD'+J).value="";
			document.getElementById('indE'+J).value="";
		}
	
		function filledD(J){
			document.getElementById('indA'+J).value="";
			document.getElementById('indB'+J).value="";
			document.getElementById('indC'+J).value="";
			document.getElementById('indD'+J).value="D";
			document.getElementById('indE'+J).value="";
		}
	
		function filledE(J){
			document.getElementById('indA'+J).value="";
			document.getElementById('indB'+J).value="";
			document.getElementById('indC'+J).value="";
			document.getElementById('indD'+J).value="";
			document.getElementById('indE'+J).value="E";
		}
	</script>
</head>
<!--FORM==============================================================================================================================================-->
<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Attendance Performance</div>
	<br>
	<form method="POST" action="<?php echo $uri; ?>?menu=tbapr_compa.php&&action=change" name="frmAprsl">
		<table width="954" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
			<tr>
				<td width="499" height="23" valign="top">
					<table width="100%" height="286" border="0" cellpadding="2" cellspacing="2">
						<tr bgcolor="#116B8D" style="color:#FFF;">
							<td height="25" colspan="2" valign="top">
								<strong>Employee Information :</strong>
							</td>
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
									<input name="aprname" type="text" id="aprname" style="background:#FFF" value="<?php echo $aprname; ?>" size="50" readonly>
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
							<td style="display:none;">
								<strong>Duration</strong>
							</td>
							<td style="display:none;">
								<strong>
									<input name="durationid" type="text" id="durationid"/ style="background:#FFF" value="<?php echo $durationid; ?>" size="50" readonly>
								</strong>
							</td>
						</tr>
						<tr>
							<td height="23">
								<strong>Division</strong>
							</td>
							<td>
								<strong>
									<input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
								</strong>
							</td>
							<td style="display:none;">
								<strong>Description</strong>
							</td>
							<td style="display:none;" rowspan="4" valign="top">
								<strong>
									<textarea name="aprdescr" cols="50" readonly id="aprdescr" style="background:#FFF"><?php echo $aprdescr; ?></textarea>
								</strong>
							</td>
						</tr>
						<tr>
							<td>
								<strong>Department</strong>
							</td>
							<td>
								<strong>
									<input type="text" name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
								</strong>
							</td>
						  <td>&nbsp;</td>
						</tr>
						<tr>
							<td>
								<strong>Position</strong>
							</td>
							<td>
								<strong>
									<input type="text" name="positionid" value="<?php echo $positionid; ?>" readonly size="37" style="background:#FFF"/>
								</strong>
							</td>
						  <td>&nbsp;</td>
						</tr>
						<tr>
							<td>
								<strong>Evaluator</strong>
							</td>
							<td>
								<strong>
									<input type="text" name="evaluator" value="<?php echo $evaluator; ?>" readonly size="37" style="background:#FFF"/>
								</strong>
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>
								<strong>Assessment date </strong>
							</td>
							<td bgcolor="#FFFFFF">
								<?php
									if(strtolower($keico_username)!="everyone"){
								?>
										<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
										<!--<img src="image/iconCalendar.gif" width="20" height="20" align="top">-->
								<?php
									}else{
										echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
									}
								?>
							</td>
							<td style="display:none;" bgcolor="#FFFFFF">
								<strong>Direction</strong>
							</td>
							<td style="display:none;" bgcolor="#FFFFFF">
								<strong>
									<input name="direction" type="text" id="direction"/ style="background:#FFF" value="<?php echo $direction; ?>" size="75" readonly>
								</strong>
							</td>
						</tr>
						<tr>
							<td>
								<strong>Appraisal Periode Name</strong>
							</td>
							<td>
								<select name="aprPeriode" onchange="frmAprsl.submit();">
									<option></option>
									<?php
									$datetnow=strtotime(date("Y-m"));
									$s="select * FROM `tbaprcomplista`";
									
									$q=sql_query($s);
									
									while($d=sql_fetch_array($q)){
										$daprid=$d['idcomp'];
										$s2="SELECT * FROM `tbaprcompa` where `idcomp`='$daprid'";
										$q2=sql_query($s2);
										$d2=sql_fetch_array($q2);
									
										$startdate_years = substr($d2['datefr'],0,4);
										$startdate_month = substr($d2['datefr'],5,2);
										$enddate_years = substr($d2['datetl'],0,4);
										$enddate_month = substr($d2['datetl'],5,2);
										$datetfrom = strtotime($startdate_years."-".$startdate_month);
										$datetto= strtotime($enddate_years."-".$enddate_month);
										
										if($aprperiodeid==$d2['idcomp']){
											$selected="selected='selected'";
										}else{
											$selected="";
										}
										
										 if($datetnow >= $datetfrom && $datetnow <= $datetto){
											?>	
												<option value="<?php echo $d2['idcomp'];?>" <?php echo $selected;?>><?php echo $d['namecomp'];?></option>
											<?php
										 }
									}
									?>
								</select>
							</td>
							<td>
								<strong>Date Periode</strong>
							</td>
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
					</table>
				</td>
			</tr>
		</table>
		<p><strong>Answer Questionnaire</strong></p>
		<?php
			$tQuest=0;
			
			if(strtolower($evaluator)<>"admin"){
				$evaluator = getMyCookies("keico_empid");
			}
			
			for ($n=1;$n<=$counttable;$n++){
				$s="SELECT * FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' and `evaluator`='$evaluator'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
						
				$indc=$d['indicatorapr'];	
		?>
				<span style="width:100%; text-align:right; height:25px; padding-top:10px;">
					<input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
				</span>

				<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
					<tr style="display:none;">
						<td width="60" height="30" bgcolor="#F9F9F9">ID</td>
						<td colspan="2" bgcolor="#F9F9F9">
							<strong>
								<input name="idquis<?php echo $n;?>" type="text" id="idquis<?php echo $n;?>" style="background:#FFF" value="<?php echo $idquis[$n];?>" size="35" readonly/>
							</strong>
						</td>
					</tr>
					<tr>
						<td height="30" bgcolor="#F9F9F9">Question <?php echo $n;?></td>
						<td colspan="2" bgcolor="#F9F9F9">
							<strong>
								<input name="namequis<?php echo $n;?>" type="text" id="namequis<?php echo $n;?>" style="background:#FFF" value="<?php echo $namequis[$n];?>" size="35" readonly/>
							</strong>
						</td>
					</tr>
					<tr>
						<table>
							<tr>
								<td width="165"></td>
								<td>
									<input type="radio" name="opt<?php echo $n;?>" value="<?php echo $weightA[$n];?>" onClick="filledA('<?php echo $n;?>');" <?php if($indc=="A"){echo "checked='checked'";}?>/>
									<input type="hidden" id="indA<?php echo $n;?>" name="indA<?php echo $n;?>"/>
								</td>
								<td>
									<input type="text" value="<?php echo $optionA[$n];?>" readonly="readonly"/>
								</td>
							</tr>
							
							<tr>
								<td width="165"></td>
								<td>
									<input type="radio" name="opt<?php echo $n;?>" value="<?php echo $weightB[$n];?>" onClick="filledB('<?php echo $n;?>');" <?php if($indc=="B"){echo "checked='checked'";}?>/>
									<input type="hidden" id="indB<?php echo $n;?>" name="indB<?php echo $n;?>"/>
								</td>
								<td>
									<input type="text" value="<?php echo $optionB[$n];?>" readonly="readonly"/>
								</td>
							</tr>
							
							<tr>
								<td width="165"></td>
								<td>
									<input type="radio" name="opt<?php echo $n;?>" value="<?php echo $weightC[$n];?>" onClick="filledC('<?php echo $n;?>');" <?php if($indc=="C"){echo "checked='checked'";}?>/>
									<input type="hidden" id="indC<?php echo $n;?>" name="indC<?php echo $n;?>"/>
								</td>
								<td>
									<input type="text" value="<?php echo $optionC[$n];?>" readonly="readonly"/>
								</td>
							</tr>
							
							<tr>
								<td width="165"></td>	
								<td>
									<input type="radio" name="opt<?php echo $n;?>" value="<?php echo $weightD[$n];?>" onClick="filledD('<?php echo $n;?>');" <?php if($indc=="D"){echo "checked='checked'";}?>/>
									<input type="hidden" id="indD<?php echo $n;?>" name="indD<?php echo $n;?>"/>
								</td>	
								<td>
									<input type="text" value="<?php echo $optionD[$n];?>" readonly="readonly"/>
								</td>
							</tr>
							
							<tr>
								<td width="165"></td>		
								<td>
									<input type="radio" name="opt<?php echo $n;?>" value="<?php echo $weightE[$n];?>" onClick="filledE('<?php echo $n;?>');" <?php if($indc=="E"){echo "checked='checked'";}?>/>
									<input type="hidden" id="indE<?php echo $n;?>" name="indE<?php echo $n;?>"/>
								</td>
								<td>
									<input type="text" value="<?php echo $optionE[$n];?>" readonly="readonly"/>
								</td>
							</tr>
						</table>
					</tr>
				</table>
				<input type="hidden" value="<?php echo $n;?>" name="tQuest"/>
				<p>
	  <?php  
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
<?php
//LAST EDITED 2015 MAY 27
//By Shiroi Qiliq
//Custom EMI
?>