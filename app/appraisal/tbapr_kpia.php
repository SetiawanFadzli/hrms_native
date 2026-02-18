<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbapr_kpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Performance Assessment";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbapr_kpilista.php");exit;}
	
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

	// Ambil dari tabel tbapredita_kpi
	$sqlquery="SELECT * FROM `tbapredita_kpi` WHERE `aprid`='$aprid' order by `numberapr` asc";
	//convert_query($sqlquery);
	$Rquery=sql_query($sqlquery);
	$counttable=sql_num_rows($Rquery);
	$n=0;
	while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$n]=$data['numberapr'];
		$subweightapr[$n]=$data['subweightapr'];
		$indicatorapr[$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idkpi[$n]=$arrindicatorapr[0];
		$namekpi[$n]=$arrindicatorapr[1];

		$i=0;
		$ttl_kpisubweight[$n]=0;
		$query="select * from `tbaprkpia` where `idkpi`='$idkpi[$n]' AND `datefr` <= '$datepicker'  AND `datetl` >= '$datepicker' order by `numberquest` asc";
		$mysql=sql_query($query);
		$countquest[$n]=sql_num_rows($mysql);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$kpiindicator[$n][$i]=$r["kpiindicator"];
			$kpimainarea[$n][$i]=$r["kpimainarea"];
			$kpiweight[$n][$i]=$r["kpiweight"];
			$kpitarget[$n][$i]=$r["kpitarget"];
			$kpiunit[$n][$i]=$r["kpiunit"];
			$ttl_kpisubweight[$n]+=$kpiweight[$n][$i];
		}
	}

	if($_POST["btnsave"] || $_GET["action"] == "change"){  
		Save();
	}

function getPOST(){
	global $empid; global $counttable; global $countquest; global $kpiscore; global $datepicker; global $evaluator;
	
	$empid=$_POST['empid'];
	$evaluator=$_POST['evaluator'];
	$datepicker=$_POST['datepicker'];
	$counttable=$_POST['counttable'];

	for($n=1;$n<=$counttable;$n++){
		$countquest[$n]=$_POST["countquest".$n];
		for($i=1;$i<=$countquest[$n];$i++){
			$kpiscore[$n][$i]=$_POST["kpiscore".$n.$i];
		}
	}
	
} //getPOST()

function Save(){
	global $empid; global $counttable; global $countquest; global $kpiscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idkpi; global $namekpi; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr; global $uri;
	
	for($n=1;$n<=$counttable;$n++){
		$score="";
		for($i=1;$i<=$countquest[$n];$i++){
			if ($i>1) {$score .=",";}
			$score .= $kpiscore[$n][$i];
		}
		$datepickerYYYY = substr($datepicker,0,4);
		$query="SELECT * FROM `tbapr_kpia` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' AND assessmentdate Like '%$datepickerYYYY%'";
		//convert_query($query);exit;
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if ($num>0) {
			$query="DELETE FROM `tbapr_kpia` WHERE `empid`='$empid' AND `aprid`='$aprid' AND `numberapr`='$n' AND assessmentdate,1,4 like '%$datepickerYYYY%'";
			sql_query($query);
		}

		$query="INSERT INTO `tbapr_kpia` (`empid`,`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `score`";
		$query.=", `updated`, `username`, `evaluator`, `assessmentdate`) VALUES ";
		$query.="('$empid', '$aprid', '$n', '".$subweightapr[$n]."', '".$indicatorapr[$n]."', '$score', '$now', '$keico_username'";
		$query.=", '$evaluator', '$datepicker')";
		//convert_query($query);exit;
		sql_query($query);
  	}
	
} //Save()

function LoadScore(){
	global $empid; global $counttable; global $countquest; global $kpiscore; global $datepicker; global $evaluator;
	global $name; global $companyid; global $positionid; global $divisionid; global $deptid; global $titleid;
	global $aprid; global $aprname; global $idkpi; global $namekpi; global $keico_username; global $now;
	global $numberapr; global $subweightapr; global $indicatorapr;
	
	$n=0;
	$datepickerYYYY = substr($datepicker,0,4);
	$query="SELECT * FROM `tbapr_kpia` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$datepickerYYYY' order by `numberapr` asc";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$kpiscore[$n]=explode(",",$r['score']);
		array_unshift($kpiscore[$n], "0");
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
			a=document.getElementById("kpiscore"+n+i).value;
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">KPI - Key Performance</div>
<br>
<form method="POST" action="<?php echo $uri; ?>?menu=tbapr_kpia.php" name="frmAprsl">
<table width="954" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
<tr>
  <td width="499" height="23" valign="top"><table width="100%" height="286" border="0" cellpadding="2" cellspacing="2">
    <tr>
      <td height="25" colspan="2" valign="top" bgcolor="#116B8D" style="color:#FFF;"><strong>Employee Information :</strong></td>
      <td colspan="2" valign="top" bgcolor="#116B8D" style="color:#FFF;"><strong>Appraisal Information :</strong></td>
      </tr>
    <tr>
      <td width="110" height="25"><strong>Employee ID</strong></td>
      <td width="262"><strong>
        <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
        </strong></td>
      <td width="94">Appraisal ID</td>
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

<p><strong>Key Performance Indicator</strong></p>

<?php
	for ($n=1;$n<=$counttable;$n++){
?>
<span style="width:100%; text-align:right; height:25px; padding-top:10px;">
<input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
</span>

<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
  <tr>
    <td width="75">KPI ID</td>
    <td width="369">: <strong>
      <input name="idkpi<?php echo $n;?>" type="text" id="idkpi<?php echo $n;?>" style="background:#FFF" value="<?php echo $idkpi[$n];?>" size="35" readonly/>
    </strong></td>
    <td width="463" align="right" style='color:red'>Complete score with correct results (number only)</td>
  </tr>
  <tr>
    <td>KPI Name</td>
    <td>: <strong>
      <input name="namekpi<?php echo $n;?>" type="text" id="namekpi<?php echo $n;?>" style="background:#FFF" value="<?php echo $namekpi[$n];?>" size="35" readonly/>
    </strong></td>
    <td align="right">&nbsp;</td>
  </tr>
</table>
<table width="956" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
  <tr bgcolor="#116B8D" style="color:#FFF;">
    <td width="45" height="25" align="center" valign="middle"><strong>No.</strong></td>
    <td width="195" align="center" valign="middle"><strong>Main Work Area</strong></td>
    <td width="373" align="center" valign="middle"><strong>Key Performance Indicator</strong></td>
    <td width="92" align="center" valign="middle"><strong>KPI Weight</strong></td>
    <td width="66" align="center" valign="middle"><strong>Target</strong></td>
    <td width="58" align="center" valign="middle"><strong>Unit</strong></td>
    <td width="76" align="center" valign="middle"><strong>Score</strong></td>
  </tr>

    <?php
	for ($i=1;$i<=$countquest[$n];$i++){
	?>
  <tr>
    <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
    <td width="195" align="left" valign="top"><strong>
      <input name="kpimainarea<?php echo $n.$i;?>" type="text" id="kpimainarea<?php echo $n.$i;?>" style="background:#FFF" value="<?php echo $kpimainarea[$n][$i];?>" size="35" readonly/>
    </strong></td>
    <td valign="top"><textarea name="kpiindicator<?php echo $n.$i;?>" cols="55" rows="1" id="kpiindicator<?php echo $n.$i;?>" onKeyPress="return NotCharSpecial(event)"><?php echo $kpiindicator[$n][$i];?></textarea></td>
    <td valign="top"><strong>
      <input name="kpiweight<?php echo $n.$i;?>" type="text" id="kpiweight<?php echo $n.$i;?>" style="background:#FFF" value="<?php echo $kpiweight[$n][$i];?>" size="3" maxlength="3" readonly/>
    %</strong></td>
    <td valign="top"><strong>
      <input name="kpitarget<?php echo $n.$i;?>" type="text" id="kpitarget<?php echo $n.$i;?>" style="background:#FFF" value="<?php echo $kpitarget[$n][$i];?>" size="4" readonly/>
    </strong></td>
    <td valign="top"><p><strong>
        <input name="kpiunit<?php echo $n.$i;?>" type="text" id="kpiunit<?php echo $n.$i;?>" style="background:#FFF" value="<?php echo $kpiunit[$n][$i];?>" size="5" readonly/>
      </strong></p></td>
    <td valign="top" bgcolor="#FFFFCC"><strong>
      <input name="kpiscore<?php echo $n.$i;?>" type="text" onKeyPress="return NumberOnly(event)" id="kpiscore<?php echo $n.$i;?>" style="background:#FFF" value="<?php echo $kpiscore[$n][$i];?>" size="4"/>
    </strong></td>
  </tr>
  <?php
		}
  ?>
  <tr>
    <td height="25" colspan="3" align="center" valign="top" bgcolor="#F9F9F9">&nbsp;</td>
    <td valign="top" bgcolor="#F9F9F9"><span style="border:1px solid #CCCCCC; border-top:0;">
      <input name="ttl_kpisubweight<?php echo $n;?>" type="text" id="ttl_kpisubweight<?php echo $n;?>"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight[$n];?>" size="3" maxlength="3" readonly>
      <strong>%</strong> </span></td>
    <td colspan="3" valign="top" bgcolor="#F9F9F9"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
      <input type="hidden" name="countquest<?php echo $n;?>" id="countquest<?php echo $n;?>" value="<?php echo $countquest[$n];?>" />
    </span></td>
    </tr>
</table> 
  <p>
   <?php  // Ambil dari tabel tbapredita_kpi
		}
  ?>
    
  </p>
  <p>
  <table width="956" height="50" border="0" cellspacing="1" cellpadding="1" style="border:1px solid #CCC;">
  	<tr>
    	<td>
    <input type="button" name="btnback" id="btnback" value="   back   " onClick="window.location='<?php echo $uri; ?>?menu=tbapr_kpilista.php'" class="button_other">
    <input type="submit" name="btnsave" id="btnsave" value="    save   " onClick="return tanyasave()" class="button_add">
  </p>
  		</td>
 	 </tr>
  </table>
</form>
</body>
</html>