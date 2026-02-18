<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbapr_attlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Performance Assessment";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbapr_attlista.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
	$evaluator = getMyCookies("keico_username");
	$keico_username = getMyCookies("keico_username");
	$datepicker = date('Y-m-d');
		
	if($_POST["btnsave"] || $_GET["action"] == "change"){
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
	
	if($_POST['btncalculation']){
		$arr_month=array(1=>"jan","feb","mar","apr","may","jun","jul","aug","Sep","oct","nov","dec");
		$c=array_search("Sep",$arr_month);
		$companyids=getMyCookies("companyidatts");
		$yearfr=date("Y");
		$tot_month;
		for($a=1;$a<=$c;$a++){
			$month=$arr_month[$a];
			$s="select * from `hr_atts`.`tbtstandardworka` where `companyid`='$companyids' and `yearfr`='$yearfr'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$month=$d[$arr_month[$a]];
			$tot_month+=$month;
			
		}
		//echo $tot_month;
		//echo $c;
		//echo $index_month;
		
		//echo date("M");
	}	

	$Rfound=0;
	$sqlquery1="SELECT * FROM `tbapredita` WHERE `companyid`='$companyid'";
	$sqlquery2="  AND `divisionid`='$divisionid'"; $sqlquery22="  AND `divisionid`=''";
	$sqlquery3=" AND `deptid`='$deptid'"; $sqlquery33=" AND `deptid`=''";
	$sqlquery4=" AND `titleid`='$titleid'"; $sqlquery44=" AND `titleid`=''";

	$Rquery=sql_query($sqlquery1);//.$sqlquery2.$sqlquery3.$sqlquery4);
	while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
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

	if ($Rfound==0) {echo "Data appraisal not found in data, please ask administrator !!";}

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

	$sqlquery="SELECT * FROM `tbapredita_att` WHERE `aprid`='$aprid' order by `numberapr` asc";
	$Rquery=sql_query($sqlquery);
	$counttable=sql_num_rows($Rquery);
	$n=0;
	while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$n]=$data['numberapr'];
		$subweightapr[$n]=$data['subweightapr'];
		$indicatorapr[$n]=$data['indicatorapr'];
		$attmin[$n]=$data['attmin'];
		$attmax[$n]=$data['attmax'];

	}


	if($_POST["btnsave"] || $_GET["action"] == "change"){
		Save();
	}

function getPOST(){
	global $empid; global $counttable; global $countquest; global $days; global $datepicker; global $evaluator;
	
	$empid=$_POST['empid'];
	$evaluator=$_POST['evaluator'];
	$datepicker=$_POST['datepicker'];
	$counttable=$_POST['counttable'];

	for($n=1;$n<=$counttable;$n++){
		$days[$n]=$_POST["days".$n];
	}
	
} //getPOST()

function Save(){
	global $empid; global $counttable; global $countquest; global $days; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idcomp; global $namecomp; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr;global $uri;
	for($n=1;$n<=$counttable;$n++){
		$score=$days[$n];
		
		$query="SELECT * FROM `tbapr_atta` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if ($num>0) {
			$query="DELETE FROM `tbapr_atta` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n'";
			sql_query($query);
		}

		$query="INSERT INTO `tbapr_atta` (`empid`,`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `score`";
		$query.=", `updated`, `username`, `evaluator`, `assessmentdate`) VALUES ";
		$query.="('$empid', '$aprid', '$n', '".$subweightapr[$n]."', '".$indicatorapr[$n]."', '$score', '$now', '$keico_username'";
		$query.=", '$evaluator', '$datepicker')";
		$hasil = sql_query($query);
		if($hasil){
			echo '<script>;alert("Save process success..");</script>';
		}else{
			echo '<script>;alert("Save process Fail..");</script>';
		}
  	}
	
} //Save()

function LoadScore(){
	global $empid; global $counttable; global $countquest; global $days; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idcomp; global $namecomp; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr;
	
	$n=0;
	$query="SELECT * FROM `tbapr_atta` WHERE `empid`='$empid' order by `numberapr` asc";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$days[$n]=$r['score'];
		$datepicker=$r['assessmentdate'];
		$evaluator=$r['evaluator'];
  	}
	
} //Save()

$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));
$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));
	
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
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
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
		var a=0; var n=1;
		for (n=1;n<=4;n++) {
			a=document.getElementById("days"+n).value;
			if(a.replace(" ","")==""){
				alert ("Require data (score) row: "+n+" is empty...");
				n=100;
				return false;
			}
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Appraisal -&gt; Performance Assessment</div>
<br>
<form method="POST" action="<?php echo $uri; ?>?menu=tbapr_atta.php" name="frmAprsl">
<table width="954" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
<tr>
  <td width="499" height="23" valign="top"><table width="100%" height="286" border="0" cellpadding="2" cellspacing="2">
    <tr bgcolor="#116B8D" style="color:#FFF;">
      <td height="25" colspan="2" valign="top"><strong>Employee Information :</strong></td>
      <td colspan="2" valign="top">Appraisal Information :</td>
      </tr>
    <tr>
      <td width="110" height="25"><strong>Employee ID</strong></td>
      <td width="258"><strong>
        <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
        </strong></td>
      <td width="98">Appraisal ID</td>
      <td width="454"><strong>
        <input name="aprid" type="text" id="aprid" style="background:#FFF" value="<?php echo $aprid;?>" size="30" readonly/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Name</strong></td>
      <td><strong>
        <input type="text" name="name" value="<?php echo $name; ?>" readonly size="37"/ style="background:#FFF">
        </strong></td>
      <td>Appraisal Name</td>
      <td><strong>
        <input name="aprname" type="text" id="aprname"/ style="background:#FFF" value="<?php echo $aprname; ?>" size="50" readonly>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Company</strong></td>
      <td><strong>
        <input type="text" name="companyid" value="<?php echo $companyid; ?>" readonly size="37" style="background:#FFF"/>
        </strong></td>
      <td>Duration</td>
      <td><strong>
        <input name="durationid" type="text" id="durationid"/ style="background:#FFF" value="<?php echo $durationid; ?>" size="50" readonly>
      </strong></td>
      </tr>
    <tr>
      <td height="23"><strong>Division</strong></td>
      <td><strong>
        <input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
        </strong></td>
      <td>Description</td>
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
      <td><strong>Title</strong></td>
      <td><strong>
        <input type="text" name="titleid" value="<?php echo $titleid; ?>" readonly size="37" style="background:#FFF"/>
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
		&nbsp;
		<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
        <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?></td>
      <td bgcolor="#FFFFFF">Direction</td>
      <td bgcolor="#FFFFFF"><strong>
        <input name="direction" type="text" id="direction"/ style="background:#FFF" value="<?php echo $direction; ?>" size="75" readonly>
      </strong></td>
      </tr>
    <tr bgcolor="#116B8D" style="color:#FFF;">
      <td colspan="2">&nbsp;</td>
      <td colspan="2">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>

<p><strong>Attendance Performance</strong></p>

<?php
	for ($n=1;$n<=$counttable;$n++){
?>
<span style="width:100%; text-align:right; height:25px; padding-top:10px;">
<input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
</span>

<table width="956" border="0" cellpadding="1" cellspacing="1" style="border:1px solid #CCC;">
  <tr>
    <td width="53" height="30" align="center" bgcolor="#F9F9F9"><?php echo $n.".";?></td>
    <td width="211" bgcolor="#F9F9F9"><strong>
      <input name="indicatorapr<?php echo $n;?>" type="text" id="indicatorapr<?php echo $n;?>" style="background:#FFF" value="<?php echo $indicatorapr[$n];?>" size="35" readonly/>
    </strong></td>
    <td width="196" bgcolor="#F9F9F9">Day(s) : <strong>
      <input name="days<?php echo $n;?>" type="text" id="days<?php echo $n;?>" onKeyPress="return NumberOnly(event)" style="background:#FFF" value="<?php echo $days[$n];?>" size="8"/>
    </strong></td>
    <td width="478" bgcolor="#F9F9F9"><?php echo "Min: ".$attmin[$n]." day(s) -  Max: ".$attmax[$n]." day(s)";?></td>
    </tr>
</table>
<p>
  <?php  // Ambil dari tabel tbapredita_kpi
		}
  ?>
</p>
<table height="50" width="956" cellpadding="1" cellspacing="1" style="border:1px solid #CCC;">
  	<tr>
	  <td>
    <input type="button" name="btnback" id="btnback" value="   back   " onClick="window.location='<?php echo $uri; ?>?menu=tbapr_attlista.php'" class="button_other">
    <input type="submit" name="btnsave" id="btnsave" value="    save   " onClick="return tanyasave()" class="button_add">
	<!--<input type="submit" name="btncalculation" id="btncalculation" value="Attendance Calculation" onClick="" class="button_other">-->
  </p>
	  </td>
  	</tr>
  </table>
</form>
</body>
</html>
<?php
	
?>