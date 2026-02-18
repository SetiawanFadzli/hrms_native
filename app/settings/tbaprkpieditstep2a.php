<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprkpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprkpilista.php"); exit;}
	
	$idkpi=$_GET["idkpi"];
	if(empty($idkpi)) header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprkpilista.php");
	
	$action=strtolower($_GET["action"]);
	
	$idkpi=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	$dt1=getMyCookies("dt1appraisal");
	$dt2=getMyCookies("dt2appraisal");
	
	$dt1Ym = substr($dt1,0,7);
	$dt2Ym = substr($dt2,0,7);
	$query="select count(*) as ttl from `tbaprkpia` where `idkpi`='$idkpi' AND LEFT(`datefr`,7)='$dt1Ym' AND LEFT(`datetl`,7)='$dt2Ym'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	$countquest=intval($r['ttl']);
	if($countquest>100) $countquest=100;

	if ($_POST["btncancel"]){		
		emptyCookies();
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprkpilista.php");
		
		exit;
	}
	
	if ($_POST["btnnext"]){
		$countquest=$_POST["countquest"];
		$kpiindicator=array("");
		$kpimainarea=array("");
		$kpiweight=array("");
		$kpitarget=array("");
		$kpiunit=array("");
		$kpiadequacy=array("");
		$terr=0;
		
		for($i=1;$i<=$countquest;$i++){	
			$kpiindicator[$i]=$_POST["kpiindicator".$i];
			$kpimainarea[$i]=$_POST["kpimainarea".$i];
			$kpiweight[$i]=$_POST["kpiweight".$i];
			$kpitarget[$i]=$_POST["kpitarget".$i];
			$kpiunit[$i]=$_POST["kpiunit".$i];
			$kpiadequacy[$i]=$_POST["kpiadequacy".$i];
			
			$kpiindicatorquest.=$kpiindicator[$i]."^%";
			$kpimainareaquest.=$kpimainarea[$i]."^%";
			$kpiweightquest.=$kpiweight[$i]."^%";
			$kpitargetquest.=$kpitarget[$i]."^%";
			$kpiunitquest.=$kpiunit[$i]."^%";
			$kpiadequacyquest.=$kpiadequacy[$i]."^%";
			
			if (empty($kpiindicator[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Indicator threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpimainarea[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Main Area threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpiweight[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Weight threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpitarget[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Target threat...\\n";
					$non=$i;$terr++;
				}
			}
			
			if (empty($kpiadequacy[$i])){
				if($non!=$i){
					$msg.="   No. $i KPI Adequacy threat...\\n";
					$non=$i;$terr++;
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
						
			$kpiindicatorquest=substr($kpiindicatorquest, 0, strlen($kpiindicatorquest) - 2);
			$kpimainareaquest=substr($kpimainareaquest, 0, strlen($kpimainareaquest) - 2);
			$kpiweightquest=substr($kpiweightquest, 0, strlen($kpiweightquest) - 2);
			$kpitargetquest=substr($kpitargetquest, 0, strlen($kpitargetquest) - 2);
			$kpiunitquest=substr($kpiunitquest, 0, strlen($kpiunitquest) - 2);
			$kpiadequacyquest=substr($kpiadequacyquest, 0, strlen($kpiadequacyquest) - 2);
						
			setMyCookies("kpiindicatorquest", $kpiindicatorquest);
			setMyCookies("kpimainareaquest", $kpimainareaquest);
			setMyCookies("kpiweightquest", $kpiweightquest);
			setMyCookies("kpitargetquest", $kpitargetquest);
			setMyCookies("kpiunitquest", $kpiunitquest);
			setMyCookies("kpiadequacyquest", $kpiadequacyquest);
			
			echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprkpieditstep3a.php&idkpi=$idkpi&action=edit';
</script>
";
		}
	}
	
	if($_GET["actionprocess"]=="back"){
		$numarr=explode("^%", getMyCookies("kpiindicatorquest"));
		$kpiindicatorarr=explode("^%", getMyCookies("kpiindicatorquest"));
		$kpimainareaarr=explode("^%", getMyCookies("kpimainareaquest"));
		$kpiweightarr=explode("^%", getMyCookies("kpiweightquest"));
		$kpitargetarr=explode("^%", getMyCookies("kpitargetquest"));
		$kpiunitarr=explode("^%", getMyCookies("kpiunitquest"));
		$kpiadequacyarr=explode("^%", getMyCookies("kpiadequacyquest"));
		
		for($i=1;$i<=count($numarr);$i++){
			$kpiindicator[$i]=$kpiindicatorarr[$i - 1];
			$kpimainare[$i]=$kpimainareaarr[$i - 1];
			$kpiweight[$i]=$kpiweightarr[$i - 1];
			$kpitarget[$i]=$kpitargetarr[$i - 1];
			$kpiunit[$i]=$kpiunitarr[$i - 1];
			$kpiadequacy[$i]=$kpiadequacyarr[$i - 1];
		}
		
		$countquest=count($numarr);
		
		clearMyCookies("kpiindicatorquest");
		clearMyCookies("kpimainareaquest");
		clearMyCookies("kpiweightquest");
		clearMyCookies("kpitargetquest");
		clearMyCookies("kpiunitquest");
		clearMyCookies("kpiadequacyquest");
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
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Competency Editor -> Step 2</title>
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
	XMLHttpRequestObject.open("POST", "function_file/function_kpi.php?idkpi=<?php echo $idkpi;?>&action=edit&processquest=1", true);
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

	function KPI_autoSUM(){
	  	var kpisubweight=new Array();
		var row1=0;
	  	var ttl_kpisubweight=0;
	  
	  	row1=parseInt(document.getElementById("row1").value);
		
	  	for (i=1;i<=row1;i++){
			kpisubweight[i]=parseInt(document.getElementById("kpiweight"+i).value);
	 	 }
	  
	  	for (i=1;i<=row1;i++){
			ttl_kpisubweight=ttl_kpisubweight + kpisubweight[i];
	  	}
	  
	  	document.getElementById("ttl_kpisubweight").value=ttl_kpisubweight;
	}

</script>
</head>

<body onLoad="document.getElementById('countquest').focus();">
<?php	
	if ($success!=1){
?>
<p class="title_top_content">Edit KPI &nbsp;(Step 2 / 3)</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprkpieditstep2a.php&idkpi=<?php echo $idkpi;?>&action=edit&processquest=1" name="frmAprsl">
  <table width="580" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
    <tr>
      <td height="30" class="title_in_box1">Configuration KPI</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" scope="row" style="padding:0"><table width="100%" border="0" cellpadding="2" cellspacing="2">
        <tr>
          <td width="130" height="25" bgcolor="#FFFFCC"><strong>Count KPI</strong></td>
          <td width="" bgcolor="#FFFFCC"><input name="countquest" type="text" id="countquest" onChange="getquest();" onKeyUp="getquest();" value="<?php echo $countquest;?>" size="7" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)">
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
<?php include "function_file/function_kpi.php";?>
</div>
</form>
<?php
	}else{
		echo "<div style='line-height:18px;'>The Competency for ID Competency <strong>$idkpi</strong> has been save... <br />
		klik <strong><a href='settings.php?menu=tbaprkpilista.php'>FINISH</a></strong> for back to list...</div>";
	}
?>
</body>
</html>