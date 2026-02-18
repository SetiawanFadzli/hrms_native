<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Questionnaire Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php"); exit;}
	
	$idquis=$_GET["idquis"];
	
	// echo $idquis;
	if(empty($idquis)) header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php");
	
	$action=strtolower($_GET["action"]);
	
	$idquis=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	
	if(($_GET['datefratts']=="") || ($_GET['datetlatts']=="")){
		$dt1=getMyCookies("dt1appraisal");
		$dt2=getMyCookies("dt2appraisal");
	}else{
		$dt1=$_GET['datefratts'];
		$dt2=$_GET['datetlatts'];
	}
	
	$dt1Ym = substr($dt1,0,7);
	$dt2Ym = substr($dt2,0,7);
	$query="select count(*) as ttl from `tbaprquisa` where `idquis`='$idquis' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym'";
	// echo $query;
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$countquest=intval($r['ttl']);
	
	$s="select * from `tbaprquisa` where `idquis`='$idquis' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym'";
	
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	
	$quest_name=$d['quest_name'];
	$quest_type=$d['quest_type'];
	
	if($countquest>100) $countquest=100;
	
	if ($_POST["btncancel"]){		
		emptyCookies();
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php");
		
		exit;
	}
	
	if ($_POST["btnnext"]){
		$countquest=$_POST["countquest"];
		$no=array("");$a=array("");$b=array("");$c=array("");$d=array("");$e=array("");$f=array("");$g=array("");$weighta=array("");$weightb=array("");
		$weightc=array("");$weightd=array("");$weighte=array("");$weightf=array("");$weightg=array("");$terr=0;
		$quest_type="";$quest_name="";
		
		for($i=1;$i<=$countquest;$i++){	
			$no[$i]=$_POST["no".$i];$a[$i]=$_POST["a".$i];$b[$i]=$_POST["b".$i];$c[$i]=$_POST["c".$i];$d[$i]=$_POST["d".$i];
			$e[$i]=$_POST["e".$i];$f[$i]=$_POST["f".$i];$g[$i]=$_POST["g".$i];$weighta[$i]=intval($_POST["weighta".$i]);$weightb[$i]=intval($_POST["weightb".$i]);
			$weightc[$i]=intval($_POST["weightc".$i]);$weightd[$i]=intval($_POST["weightd".$i]);$weighte[$i]=intval($_POST["weighte".$i]);$weightf[$i]=intval($_POST["weightf".$i]);$weightg[$i]=intval($_POST["weightg".$i]);
			$quest_type=$_POST['quest_type'];$quest_name=$_POST['quest_name'];
			
			
			
			$weighta[$i]=($weighta[$i]>=10)?10:$weighta[$i];
			$weightb[$i]=($weightb[$i]>9)?9:$weightb[$i];
			$weightc[$i]=($weightc[$i]>8)?8:$weightc[$i];
			$weightd[$i]=($weightd[$i]>7)?7:$weightd[$i];
			$weighte[$i]=($weighte[$i]>6)?6:$weighte[$i];
			$weightf[$i]=($weightf[$i]>=5)?5:$weightf[$i];
			$weightg[$i]=($weightg[$i]<5)?5:$weightg[$i];
			
			$noquest.=$no[$i]."^%";
			$aquest.=$a[$i]."^%";
			$bquest.=$b[$i]."^%";
			$cquest.=$c[$i]."^%";
			$dquest.=$d[$i]."^%";
			$equest.=$e[$i]."^%";
			$fquest.=$f[$i]."^%";
			$gquest.=$g[$i]."^%";
			$weightaquest.=$weighta[$i]."^%";
			$weightbquest.=$weightb[$i]."^%";
			$weightcquest.=$weightc[$i]."^%";
			$weightdquest.=$weightd[$i]."^%";
			$weightequest.=$weighte[$i]."^%";
			$weightfquest.=$weightf[$i]."^%";
			$weightgquest.=$weightg[$i]."^%";
			
			if (empty($no[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($a[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($b[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($c[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($d[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($e[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($f[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
			
			if (empty($g[$i])){
				if($non!=$i){
					$msg.="   No. $i quest threat...\\n";$non=$i;$terr++;
				}
			}
		}
		
		if (!empty($msg)){			
			if($terr>5){
				echo "
<script language='javascript'>
alert ('Save Error :\\n   Require is empty..\\n   $terr No. Quest threat..');
</script>
";
			}else{
				echo "
<script language='javascript'>
var msg='Save Error :\\n';
msg=msg + '".$msg."';
alert (msg);
</script>
";
			}
		}else{			
			$success=1;
						
			$noquest=substr($noquest, 0, strlen($noquest) - 2);
			$aquest=substr($aquest, 0, strlen($aquest) - 2);
			$bquest=substr($bquest, 0, strlen($bquest) - 2);
			$cquest=substr($cquest, 0, strlen($cquest) - 2);
			$dquest=substr($dquest, 0, strlen($dquest) - 2);
			$equest=substr($equest, 0, strlen($equest) - 2);
			$fquest=substr($fquest, 0, strlen($fquest) - 2);
			$gquest=substr($gquest, 0, strlen($gquest) - 2);
			$weightaquest=substr($weightaquest, 0, strlen($weightaquest) - 2);
			$weightbquest=substr($weightbquest, 0, strlen($weightbquest) - 2);
			$weightcquest=substr($weightcquest, 0, strlen($weightcquest) - 2);
			$weightdquest=substr($weightdquest, 0, strlen($weightdquest) - 2);
			$weightequest=substr($weightequest, 0, strlen($weightequest) - 2);
			$weightfquest=substr($weightfquest, 0, strlen($weightfquest) - 2);
			$weightgquest=substr($weightgquest, 0, strlen($weightgquest) - 2);
						
			setMyCookies("questnoappraisal", $noquest);
			setMyCookies("questaappraisal", $aquest);
			setMyCookies("questbappraisal", $bquest);
			setMyCookies("questcappraisal", $cquest);
			setMyCookies("questdappraisal", $dquest);
			setMyCookies("questeappraisal", $equest);
			setMyCookies("questfappraisal", $fquest);
			setMyCookies("questgappraisal", $gquest);
			setMyCookies("weightaappraisal", $weightaquest);
			setMyCookies("weightbappraisal", $weightbquest);
			setMyCookies("weightcappraisal", $weightcquest);
			setMyCookies("weightdappraisal", $weightdquest);
			setMyCookies("weighteappraisal", $weightequest);
			setMyCookies("weightfappraisal", $weightfquest);
			setMyCookies("weightgappraisal", $weightgquest);
			setMyCookies("quest_type",$quest_type);
			setMyCookies("quest_name",$quest_name);
			
			echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquiseditstep3a.php&idquis=$idquis&action=edit';
</script>
";
		}
	}
	
	if($_GET["actionprocess"]=="back"){
		$numarr=explode("^%", getMyCookies("questnoappraisal"));
		$noarr=explode("^%", getMyCookies("questnoappraisal"));
		$aarr=explode("^%", getMyCookies("questaappraisal"));
		$barr=explode("^%", getMyCookies("questbappraisal"));
		$carr=explode("^%", getMyCookies("questcappraisal"));
		$darr=explode("^%", getMyCookies("questdappraisal"));
		$earr=explode("^%", getMyCookies("questeappraisal"));
		$farr=explode("^%", getMyCookies("questfappraisal"));
		$garr=explode("^%", getMyCookies("questgappraisal"));
		$weightaarr=explode("^%", getMyCookies("weightaappraisal"));
		$weightbarr=explode("^%", getMyCookies("weightbappraisal"));
		$weightcarr=explode("^%", getMyCookies("weightcappraisal"));
		$weightdarr=explode("^%", getMyCookies("weightdappraisal"));
		$weightearr=explode("^%", getMyCookies("weighteappraisal"));
		$weightfarr=explode("^%", getMyCookies("weightfappraisal"));
		$weightgarr=explode("^%", getMyCookies("weightgappraisal"));
		
		for($i=1;$i<=count($numarr);$i++){
			$no[$i]=$noarr[$i - 1];
			$a[$i]=$aarr[$i - 1];
			$b[$i]=$barr[$i - 1];
			$c[$i]=$carr[$i - 1];
			$d[$i]=$darr[$i - 1];
			$e[$i]=$earr[$i - 1];
			$f[$i]=$farr[$i - 1];
			$g[$i]=$garr[$i - 1];
			
			$weighta[$i]=intval($weightaarr[$i - 1]);
			$weightb[$i]=intval($weightbarr[$i - 1]);
			$weightc[$i]=intval($weightcarr[$i - 1]);
			$weightd[$i]=intval($weightdarr[$i - 1]);
			$weighte[$i]=intval($weightearr[$i - 1]);
			$weightf[$i]=intval($weightfarr[$i - 1]);
			$weightg[$i]=intval($weightgarr[$i - 1]);
			
			$weighta[$i]=($weighta[$i]>=10)?10:$weighta[$i];
			$weightb[$i]=($weightb[$i]>9)?9:$weightb[$i];
			$weightc[$i]=($weightc[$i]>8)?8:$weightc[$i];
			$weightd[$i]=($weightd[$i]>7)?7:$weightd[$i];
			$weighte[$i]=($weighte[$i]>6)?6:$weighte[$i];
			$weightf[$i]=($weightf[$i]>=5)?5:$weightf[$i];
			$weightg[$i]=($weightg[$i]<5)?5:$weightg[$i];
		}
		
		$countquest=count($numarr);
		
		clearMyCookies("questnoappraisal");
		clearMyCookies("questaappraisal");
		clearMyCookies("questbappraisal");
		clearMyCookies("questcappraisal");
		clearMyCookies("questdappraisal");
		clearMyCookies("questeappraisal");
		clearMyCookies("questfappraisal");
		clearMyCookies("questgappraisal");
		clearMyCookies("weightaappraisal");
		clearMyCookies("weightbappraisal");
		clearMyCookies("weightcappraisal");
		clearMyCookies("weightdappraisal");
		clearMyCookies("weighteappraisal");
		clearMyCookies("weightfappraisal");
		clearMyCookies("weightgappraisal");
		clearMyCookies("quest_type");
		clearMyCookies("quest_name");
	}
	
	function emptyCookies(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");	
		clearMyCookies("quest_type");	
		clearMyCookies("quest_name");	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Questionnaire Editor -> Step 2</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
var XMLHttpRequestObject = false;
if (window.XMLHttpRequest) {
	XMLHttpRequestObject = new XMLHttpRequest();
} else if (window.ActiveXObject) {
	XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
}

function getquest()
{
	var obj = document.getElementById("quest");
	var oForm= document.forms['frmAprsl'];
	var sBody = getRequestBody(oForm);
	XMLHttpRequestObject.open("POST", "function_file/function_quis.php?idquis=<?php echo $idquis;?>&action=edit&processquest=1", true);
	XMLHttpRequestObject.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	XMLHttpRequestObject.onreadystatechange = function(){
		if (XMLHttpRequestObject.readyState == 4 &&	XMLHttpRequestObject.status == 200) {
			obj.innerHTML = XMLHttpRequestObject.responseText;	
		}
	}		
	XMLHttpRequestObject.send(sBody);
}

function encodeNameAndValue(sName, sValue) {
	var sParam = encodeURIComponent(sName);
	sParam += "=";
	sParam += encodeURIComponent(sValue);
	return sParam;
}

function getRequestBody(oForm) {
	//array to hold the params
	var aParams = new Array();
	
	//get your reference to the form
	var oForm = oForm;
	//iterate over each element in the form
	for (var i=0 ; i < oForm.elements.length; i++) {
	//get reference to the field
	var oField = oForm.elements[i];
	//different behavior based on the type of field
	switch (oField.type) {
	//buttons - we don’t care
		case "button":
		case "submit":
		case "reset":
			break;
		//checkboxes/radio buttons - only return the value if the control is checked.
		case "checkbox":
		case "radio":
			if (!oField.checked) {
				break;
			}
		//text/hidden/password all return the value
		case "text":
		case "hidden":
		case "password":
			aParams.push(encodeNameAndValue(oField.name, oField.value));
			break;
		//everything else
			default:
			switch(oField.tagName.toLowerCase()) {
			case "select":
				aParams.push(encodeNameAndValue(oField.name, oField.options[oField.selectedIndex].value));
				break;
				default:
				aParams.push(encodeNameAndValue(oField.name, oField.value));
			}
		}
	}
	return aParams.join("&");
}
</script>
</head>

<body onLoad="document.getElementById('countquest').focus();">
<?php	
	if ($success!=1){
?>
<p class="title_top_content">
Edit Questionnaire &nbsp;(Step 2 / 3)</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquiseditstep2a.php&idquis=<?php echo $idquis;?>&action=edit&processquest=1" name="frmAprsl">
  <table width="580" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
    <tr>
      <td height="30" class="title_in_box1">Configuration Questionnaire</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
	<tr>
		<td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellpadding="2" cellspacing="2">
      <tr>
        <td width="130" height="25"><strong>ID</strong></td>
		<?php
			$qid=date("Ymdhis");
		?>
        <td width=""><input name="countquest" type="text" id="countquest" onChange="getquest();" onKeyUp="getquest();" value="<?php echo $qid;?>" size="7" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)" readonly>
          <span style="color:#F00">&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
      </table></td>
	</tr>
	<tr>
		<td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellpadding="2" cellspacing="2">
      <tr>
        <td width="130" height="25"><strong>Questionnaire Type</strong></td>
        <td width=""><?php //echo "Quest Type =>". $quest_type;?>
			<select name="quest_type">
				<option></option>
				<?php 
					$s="SELECT * FROM `tbaprtypea`";
					$q=sql_query($s);
					while($d=sql_fetch_array($q)){
						if($d['type_id']==$quest_type){
							$selected="selected='selected'";
						}else{
							$selected="";
						}
						echo "<option value=".$d['type_id']." ". $selected.">".$d['type_name']."</option>";
					}
				?>
			</select>
          <span style="color:#F00">&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
      </table></td>
	</tr>
	<tr>
		<td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellpadding="2" cellspacing="2">
      <tr>
        <td width="130" height="25"><strong>Questionnaire Name</strong></td>
        <td width="">
			<input name="quest_name" type="text" id="quest_name" onChange="" onKeyUp="" value="<?php echo $quest_name;?>" size="38" onKeyPress="">
          <span style="color:#F00">&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
      </table></td>
	</tr>
    <tr>
      <td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellpadding="2" cellspacing="2">
        <tr>
          <td width="130" height="25"><strong>Count Questionnaire</strong></td>
          <td width=""><input name="countquest" type="text" id="countquest" onChange="getquest();" onKeyUp="getquest();" value="<?php echo $countquest;?>" size="7" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)">
            <span style="color:#F00">&nbsp;&nbsp;&nbsp;* Max Value 100</span></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  <br />
  <div id="quest">
<?php include "function_file/function_quis.php";?>
</div>
</form>
<?php
	}else{
		echo "<div style='line-height:18px;'>The Questionnaire for ID Questionnaire <strong>$idquis</strong> has been save... <br />
		klik <strong><a href='settings.php?menu=tbaprquislista.php'>FINISH</a></strong> for back to list...</div>";
	}
?>
</body>
</html>