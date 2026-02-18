<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Questionnaire Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php"); exit;}
	
	if(empty($_GET["idquis"])){
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";
	}
	
	$idquis=getMyCookies("idappraisal");
	$empid=getMyCookies("empappraisal");
	$name=getMyCookies("nameappraisal");
	$companyid=getMyCookies("companyappraisal");
	$divisionid=getMyCookies("divisionappraisal");
	$positionid=getMyCookies("positionappraisal");
	$deptid=getMyCookies("deptappraisal");
	$titleid=getMyCookies("titleappraisal");
	$assessment=getMyCookies("assessmentappraisal");
	$dt1=getMyCookies("dt1appraisal");
	$dt2=getMyCookies("dt2appraisal");
	$noquest=getMyCookies("questnoappraisal");
	$aquest=getMyCookies("questaappraisal");
	$bquest=getMyCookies("questbappraisal");
	$cquest=getMyCookies("questcappraisal");
	$dquest=getMyCookies("questdappraisal");
	$equest=getMyCookies("questeappraisal");
	$fquest=getMyCookies("questfappraisal");
	$gquest=getMyCookies("questgappraisal");
	$weightaquest=getMyCookies("weightaappraisal");
	$weightbquest=getMyCookies("weightbappraisal");
	$weightcquest=getMyCookies("weightcappraisal");
	$weightdquest=getMyCookies("weightdappraisal");
	$weightequest=getMyCookies("weighteappraisal");	
	$weightfquest=getMyCookies("weightfappraisal");
	$weightgquest=getMyCookies("weightgappraisal");
	$quest_type=getMyCookies("quest_type");
	$quest_name=getMyCookies("quest_name");
	
	if($_POST["btnsave"]){
		
		$tselected=1;
		
		if($tselected==0){
			$msg="No Employee selected..";
		}else{
			sql_query("delete from `tbaprquisa` where `idquis`='$idquis'");
			
			$numarr=explode("^%", $noquest);
			$no=explode("^%", $noquest);
			$a=explode("^%", $aquest);
			$b=explode("^%", $bquest);
			$c=explode("^%", $cquest);
			$d=explode("^%", $dquest);
			$e=explode("^%", $equest);
			$f=explode("^%", $fquest);
			$g=explode("^%", $gquest);
			$weighta=explode("^%", $weightaquest);
			$weightb=explode("^%", $weightbquest);
			$weightc=explode("^%", $weightcquest);
			$weightd=explode("^%", $weightdquest);
			$weighte=explode("^%", $weightequest);
			$weightf=explode("^%", $weightfquest);
			$weightg=explode("^%", $weightgquest);
			
			for($i=0;$i<count($numarr);$i++){
				$non=$i+1;
				$query="insert into `tbaprquisa` (`idquis`, `numberquest`, ";
				$query.="`datefr`, `datetl`, `companyid`, `divisionid`, `deptid`, `titleid`, `positionid`, ";
				$query.="`empid`, `assessment`, `askdesc`, `choicea`, `choiceb`, `choicec`, ";
				$query.="`choiced`, `choicee`, `weighta`, `weightb`, `weightc`, `weightd`, ";
				$query.="`weighte`, `updated`, `username`, `deptarr`, `choicef`, `choiceg`, `weightf`, `weightg`, `quest_type`, `quest_name`) values ('$idquis', '$non', '$dt1', ";
				$query.="'$dt2', '$companyid', '$divisionid', '$deptid', '$titleid', '$positionid', '$empid', '$assessment', ";
				$query.="'".$no[$i]."', '".$a[$i]."', '".$b[$i]."', '".$c[$i]."', '".$d[$i]."',";
				$query.=" '".$e[$i]."', '".$weighta[$i]."', '".$weightb[$i]."', '".$weightc[$i]."', ";
				$query.="'".$weightd[$i]."', '".$weighte[$i]."', '$now', '$keico_username', '$deptarr', '".$f[$i]."', '".$g[$i]."', '".$weightf[$i]."', '".$weightg[$i]."', '".$quest_type."', '".$quest_name."')";	
				
				sql_query($query);
			}			
			
				if(!empty($_POST["namequis"])){
					$query="insert into `tbaprquislista` (`idquis`, `namequis`, `descrquis`) values ('$idquis', ";
					$query.="'".$_POST['namequis']."', '".$_POST['descrquis']."')";
					sql_query($query);
				}
			emptyCookies1();
			echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";
		}
	}else if($_POST["btncancel"]){
		emptyCookies1();
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquislista.php';
</script>
";
	}
	
	function emptyCookies1(){
		clearMyCookies("idappraisal");
		clearMyCookies("empappraisal");
		clearMyCookies("nameappraisal");
		clearMyCookies("deptappraisal");
		clearMyCookies("titleappraisal");
		clearMyCookies("assessmentappraisal");
		clearMyCookies("dt1appraisal");
		clearMyCookies("dt2appraisal");	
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Questionnaire Editor -> Step 3</title>
<?php echo $grabber; ?>
<script language="javascript">
function listchk(checkemp){	
	n=parseInt(document.getElementById("numlist").value);
	
	if(n > 0){
		for (i=1;i<=n;i++){
			var thischk="chk" + i;
			
			if (parseInt(checkemp)==1){
				document.getElementById(thischk).checked=true;
			}else{
				document.getElementById(thischk).checked=false;
			}
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">
Add Questionnaire &nbsp;(Step 3 / 3)</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquisstep3a.php&idquis=<?php echo $idquis;?>" method="post" name="frmAprsl">
<table width="800" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="25"><strong>Questionnaire Information</strong></td>
    </tr>
  <tr>
    <td valign="top"><table width="583" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="156" valign="top"><strong>Questionnaire ID</strong></td>
        <td width="413" valign="top"><?php echo $idquis;?></td>
        </tr>
      <tr>
        <td height="26">Questionnaire Name</td>
        <td><strong>
          <input name="namequis" type="text" id="namequis" style="background:#FFF" value="<?php echo $namequis;?>" size="50"/>
        </strong></td>
      </tr>
      <tr>
        <td height="26">Description</td>
        <td><strong>
          <textarea name="descrquis" cols="60" id="descrquis" style="background:#FFF"><?php echo $descrquis;?></textarea>
        </strong></td>
        </tr>
      <tr>
        <td height="40" colspan="2" valign="bottom"><input type="submit" name="btnsave" id="btnsave" class="button_add" value="Save">
          <input type="button" name="btnback" id="btnback" class="button_other" value="   back   " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquisstep2a.php&actionprocess=back&idquis=<?php echo $idquis;?>'">
          <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel"></td>
        </tr>
      <tr>
        <td colspan="2"><?php if(!empty($msg)){echo "<span style='color:#F00; text-decoration:blink;'> &nbsp;&nbsp;&nbsp;* ".$msg."</span>";}?></td>
        </tr>
      </table>
      <br />      <br /></td>
    </tr>
  </table>
</form>
</body>
</html>