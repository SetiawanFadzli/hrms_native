<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprcomplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Competency Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php"); exit;}
	
	if(empty($_GET["idcomp"])){
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php';
</script>
";
	}
	
	$idcomp=getMyCookies("idappraisal");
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
	$weightaquest=getMyCookies("weightaappraisal");
	$weightbquest=getMyCookies("weightbappraisal");
	$weightcquest=getMyCookies("weightcappraisal");
	$weightdquest=getMyCookies("weightdappraisal");
	$weightequest=getMyCookies("weighteappraisal");	
	
	if($_POST["btnsave"]){
		
		$tselected=1;
		
		if($tselected==0){
			$msg="No Employee selected..";
		}else{
			sql_query("delete from `tbaprcompa` where `idcomp`='$idcomp'");
			
			$numarr=explode("^%", $noquest);
			$no=explode("^%", $noquest);
			$a=explode("^%", $aquest);
			$b=explode("^%", $bquest);
			$c=explode("^%", $cquest);
			$d=explode("^%", $dquest);
			$e=explode("^%", $equest);
			$weighta=explode("^%", $weightaquest);
			$weightb=explode("^%", $weightbquest);
			$weightc=explode("^%", $weightcquest);
			$weightd=explode("^%", $weightdquest);
			$weighte=explode("^%", $weightequest);
			
			for($i=0;$i<count($numarr);$i++){
				$non=$i+1;
				$query="insert into `tbaprcompa` (`idcomp`, `numberquest`, ";
				$query.="`datefr`, `datetl`, `companyid`, `divisionid`, `deptid`, `titleid`, `positionid`, ";
				$query.="`empid`, `assessment`, `askdesc`, `choicea`, `choiceb`, `choicec`, ";
				$query.="`choiced`, `choicee`, `weighta`, `weightb`, `weightc`, `weightd`, ";
				$query.="`weighte`, `updated`, `username`, `deptarr`) values ('$idcomp', '$non', '$dt1', ";
				$query.="'$dt2', '$companyid', '$divisionid', '$deptid', '$titleid', '$positionid', '$empid', '$assessment', ";
				$query.="'".$no[$i]."', '".$a[$i]."', '".$b[$i]."', '".$c[$i]."', '".$d[$i]."',";
				$query.=" '".$e[$i]."', '".$weighta[$i]."', '".$weightb[$i]."', '".$weightc[$i]."', ";
				$query.="'".$weightd[$i]."', '".$weighte[$i]."', '$now', '$keico_username', '$deptarr')";	
				
				sql_query($query);
			}			
			
				if(!empty($_POST["namecomp"])){
					$query="insert into `tbaprcomplista` (`idcomp`, `namecomp`, `descrcomp`) values ('$idcomp', ";
					$query.="'".$_POST['namecomp']."', '".$_POST['descrcomp']."')";
					sql_query($query);
				}
			emptyCookies1();
			echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php';
</script>
";
		}
	}else if($_POST["btncancel"]){
		emptyCookies1();
		
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php';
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
<title>Appraisal -> Competency Editor -> Step 3</title>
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
<p class="title_top_content">Add Competency &nbsp;(Step 3 / 3)</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprcompstep3a.php&idcomp=<?php echo $idcomp;?>" method="post" name="frmAprsl">
<table width="800" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="25" class="title_in_box1">Competency Information</td>
    </tr>
  <tr>
    <td valign="top"><table width="583" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="156" valign="top"><strong>Competency ID</strong></td>
        <td width="413" valign="top"><?php echo $idcomp;?></td>
        </tr>
      <tr>
        <td height="26">Competency Name</td>
        <td><strong>
          <input name="namecomp" type="text" id="namecomp" style="background:#FFF" value="<?php echo $namecomp;?>" size="50"/>
        </strong></td>
      </tr>
      <tr>
        <td height="26">Description</td>
        <td><strong>
          <textarea name="descrcomp" cols="60" id="descrcomp" style="background:#FFF"><?php echo $descrcomp;?></textarea>
        </strong></td>
        </tr>
      <tr>
        <td height="40" colspan="2" valign="bottom"><input type="submit" name="btnsave" id="btnsave" class="button_add" value="Save">
          <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprcompstep2a.php&actionprocess=back&idcomp=<?php echo $idcomp;?>'">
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