<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprcomplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Competency Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php"); exit;}
	
	$idcomp=$_GET["idcomp"];
	if(empty($idcomp)) header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php");
	
	$action=strtolower($_GET["action"]);
	
	$idcomp=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	$dt1=getMyCookies("dt1appraisal");
	$dt2=getMyCookies("dt2appraisal");
	
	$dt1Ym = substr($dt1,0,7);
	$dt2Ym = substr($dt2,0,7);
	$query="select count(*) as ttl from `tbaprcompa` where `idcomp`='$idcomp' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$countquest=intval($r['ttl']);
	
	if($countquest>100) $countquest=100;
	
	if ($_POST["btncancel"]){		
		emptyCookies();
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php");
		
		exit;
	}
	
	if ($_POST["btnnext"]){
		$countquest=$_POST["countquest"];
		$no=array("");$a=array("");$b=array("");$c=array("");$d=array("");$e=array("");$weighta=array("");$weightb=array("");
		$weightc=array("");$weightd=array("");$weighte=array("");$terr=0;
		
		for($i=1;$i<=$countquest;$i++){	
			$no[$i]=$_POST["no".$i];$a[$i]=$_POST["a".$i];$b[$i]=$_POST["b".$i];$c[$i]=$_POST["c".$i];$d[$i]=$_POST["d".$i];
			$e[$i]=$_POST["e".$i];$weighta[$i]=intval($_POST["weighta".$i]);$weightb[$i]=intval($_POST["weightb".$i]);
			$weightc[$i]=intval($_POST["weightc".$i]);$weightd[$i]=intval($_POST["weightd".$i]);$weighte[$i]=intval($_POST["weighte".$i]);
			
			$weighta[$i]=$weighta[$i];
			$weightb[$i]=$weightb[$i];
			$weightc[$i]=$weightc[$i];
			$weightd[$i]=$weightd[$i];
			$weighte[$i]=$weighte[$i];
			
			$noquest.=$no[$i]."^%";
			$aquest.=$a[$i]."^%";
			$bquest.=$b[$i]."^%";
			$cquest.=$c[$i]."^%";
			$dquest.=$d[$i]."^%";
			$equest.=$e[$i]."^%";
			$weightaquest.=$weighta[$i]."^%";
			$weightbquest.=$weightb[$i]."^%";
			$weightcquest.=$weightc[$i]."^%";
			$weightdquest.=$weightd[$i]."^%";
			$weightequest.=$weighte[$i]."^%";
			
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
			$weightaquest=substr($weightaquest, 0, strlen($weightaquest) - 2);
			$weightbquest=substr($weightbquest, 0, strlen($weightbquest) - 2);
			$weightcquest=substr($weightcquest, 0, strlen($weightcquest) - 2);
			$weightdquest=substr($weightdquest, 0, strlen($weightdquest) - 2);
			$weightequest=substr($weightequest, 0, strlen($weightequest) - 2);
						
			setMyCookies("questnoappraisal", $noquest);
			setMyCookies("questaappraisal", $aquest);
			setMyCookies("questbappraisal", $bquest);
			setMyCookies("questcappraisal", $cquest);
			setMyCookies("questdappraisal", $dquest);
			setMyCookies("questeappraisal", $equest);
			setMyCookies("weightaappraisal", $weightaquest);
			setMyCookies("weightbappraisal", $weightbquest);
			setMyCookies("weightcappraisal", $weightcquest);
			setMyCookies("weightdappraisal", $weightdquest);
			setMyCookies("weighteappraisal", $weightequest);
			
			echo "
				<script language='javascript'>
				window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcompeditstep3a.php&idcomp=$idcomp&action=edit';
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
		$weightaarr=explode("^%", getMyCookies("weightaappraisal"));
		$weightbarr=explode("^%", getMyCookies("weightbappraisal"));
		$weightcarr=explode("^%", getMyCookies("weightcappraisal"));
		$weightdarr=explode("^%", getMyCookies("weightdappraisal"));
		$weightearr=explode("^%", getMyCookies("weighteappraisal"));
		
		for($i=1;$i<=count($numarr);$i++){
			$no[$i]=$noarr[$i - 1];
			$a[$i]=$aarr[$i - 1];
			$b[$i]=$barr[$i - 1];
			$c[$i]=$carr[$i - 1];
			$d[$i]=$darr[$i - 1];
			$e[$i]=$earr[$i - 1];
			
			$weighta[$i]=intval($weightaarr[$i - 1]);
			$weightb[$i]=intval($weightbarr[$i - 1]);
			$weightc[$i]=intval($weightcarr[$i - 1]);
			$weightd[$i]=intval($weightdarr[$i - 1]);
			$weighte[$i]=intval($weightearr[$i - 1]);
			
			$weighta[$i]=$weighta[$i];
			$weightb[$i]=$weightb[$i];
			$weightc[$i]=$weightc[$i];
			$weightd[$i]=$weightd[$i];
			$weighte[$i]=$weighte[$i];
		}
		
		$countquest=count($numarr);
		
		clearMyCookies("questnoappraisal");
		clearMyCookies("questaappraisal");
		clearMyCookies("questbappraisal");
		clearMyCookies("questcappraisal");
		clearMyCookies("questdappraisal");
		clearMyCookies("questeappraisal");
		clearMyCookies("weightaappraisal");
		clearMyCookies("weightbappraisal");
		clearMyCookies("weightcappraisal");
		clearMyCookies("weightdappraisal");
		clearMyCookies("weighteappraisal");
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

			function getquest(){
				var obj = document.getElementById("quest");
				var oForm= document.forms['frmAprsl'];
				var sBody = getRequestBody(oForm);
				XMLHttpRequestObject.open("POST", "function_file/function_comp2.php?idcomp=<?php echo $idcomp;?>&action=edit&processquest=1", true);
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
	<!--FORM==============================================================================================================================================-->
	<body onLoad="document.getElementById('countquest').focus();">
	<?php	
		if ($success!=1){
	?>
			<p class="title_top_content">Edit Competency &nbsp;(Step 2 / 3)</p>
			<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprcompeditstep2a.php&idcomp=<?php echo $idcomp;?>&action=edit&processquest=1" name="frmAprsl">
				<table width="580" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
					<tr>
						<td height="30" class="title_in_box1">Configuration Competency</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td height="27" scope="row" style="padding:0">
							<table width="100%" border="0" cellpadding="2" cellspacing="2">
								<tr>
									<td width="130" height="25">
										<strong>Count Competency</strong>
									</td>
									<td width="">
										<input name="countquest" type="text" id="countquest" onChange="getquest();" onKeyUp="getquest();" value="<?php echo $countquest;?>" size="7" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)">
										<span style="color:#F00">&nbsp;&nbsp;&nbsp;* Max Value 100</span>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
				<br />
				<div id="quest">
					<?php include "function_file/function_comp2.php";?>
				</div>
			</form>
	<?php
		}else{
			echo "<div style='line-height:18px;'>The Competency for ID Competency <strong>$idcomp</strong> has been save... <br />
			klik <strong><a href='settings.php?menu=tbaprcomplista.php'>FINISH</a></strong> for back to list...</div>";
		}
	?>
	</body>
</html>
<?php
//LAST EDITED 2017 May 27
//By Shiroi Qiliq
//Custom EMI
?>