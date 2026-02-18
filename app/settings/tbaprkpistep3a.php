<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprkpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:{$_SERVER['PHP_SELF']}?menu=tbaprkpilista.php"); exit;}
	
	if(empty($_GET["idkpi"])){
		echo "
<script language='javascript'>
window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpilista.php';
</script>
";
	}
	
	$idkpi=getMyCookies("idappraisal");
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

/*	$noquest=getMyCookies("questnoappraisal");
	$aquest=getMyCookies("questaappraisal");
	$bquest=getMyCookies("questbappraisal");
	$cquest=getMyCookies("questcappraisal");
	$dquest=getMyCookies("questdappraisal");
	$equest=getMyCookies("questeappraisal");
*/
	$kpiindicatorquest=getMyCookies("kpiindicatorquest");
	$kpimainareaquest=getMyCookies("kpimainareaquest");
	$kpiweightquest=getMyCookies("kpiweightquest");
	$kpitargetquest=getMyCookies("kpitargetquest");
	$kpiunitquest=getMyCookies("kpiunitquest");
	$kpiadequacyquest=getMyCookies("kpiadequacyquest");
	
	if($_POST["btnsave"]){
		
		$tselected=1;
		
		if($tselected==0){
			$msg="No Employee selected..";
		}else{
			$dt1Ym = substr($dt1,0,7);
			$dt2Ym = substr($dt2,0,7);
			sql_query("delete from `tbaprkpia` where `idkpi`='$idkpi' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym'");
			sql_query("delete from `tbaprkpilista` where `idkpi`='$idkpi'");
			
/*			$numarr=explode("^%", $noquest);
			$no=explode("^%", $noquest);
			$a=explode("^%", $aquest);
			$b=explode("^%", $bquest);
			$c=explode("^%", $cquest);
			$d=explode("^%", $dquest);
			$e=explode("^%", $equest);
*/
			$numarr=array("");
			$kpiindicator=array("");
			$kpimainarea=array("");
			$kpiweight=array("");
			$kpitarget=array("");
			$kpiunit=array("");
			$kpiadequacy=array("");

			$numarr=explode("^%", $kpiindicatorquest);
			$kpiindicator=explode("^%", $kpiindicatorquest);
			$kpimainarea=explode("^%", $kpimainareaquest);
			$kpiweight=explode("^%", $kpiweightquest);
			$kpitarget=explode("^%", $kpitargetquest);
			$kpiunit=explode("^%", $kpiunitquest);
			$kpiadequacy=explode("^%", $kpiadequacyquest);

			for($i=0;$i<count($numarr);$i++){
				$non=$i+1;
				$query="insert into `tbaprkpia` (`idkpi`, `numberquest`, ";
				$query.="`datefr`, `datetl`, `companyid`, `divisionid`, `deptid`, `titleid`, `positionid`, ";
				$query.="`empid`, `assessment`, `kpiindicator`, `kpimainarea`, `kpiweight`, `kpitarget`, ";
				$query.="`kpiunit`, `kpiadequacy`, ";
				$query.="`updated`, `username`, `deptarr`) values ('$idkpi', '$non', '$dt1', ";
				$query.="'$dt2', '$companyid', '$divisionid', '$deptid', '$titleid', '$positionid', '$empid', '$assessment', ";
				$query.="'".$kpiindicator[$i]."', '".$kpimainarea[$i]."', '".$kpiweight[$i]."', '".$kpitarget[$i]."', ";
				$query.="'".$kpiunit[$i]."', '".$kpiadequacy[$i]."', ";
				$query.="'$now', '$keico_username', '$deptarr')";	
				sql_query($query);
			}			
			
				if(!empty($_POST["namekpi"])){
					$query="insert into `tbaprkpilista` (`idkpi`, `namekpi`, `descrkpi`) values ('$idkpi', ";
					$query.="'".$_POST['namekpi']."', '".$_POST['descrkpi']."')";
					sql_query($query);
				}
			emptyCookies1();
			echo "
<script language='javascript'>
window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpilista.php';
</script>
";
		}
	}else if($_POST["btncancel"]){
		emptyCookies1();
		
		echo "
<script language='javascript'>
window.location='".$_SERVER['PHP_SELF']."?menu=tbaprkpilista.php';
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
		clearMyCookies("kpiindicatorquest");
		clearMyCookies("kpimainareaquest");
		clearMyCookies("kpiweightquest");
		clearMyCookies("kpitargetquest");
		clearMyCookies("kpiunitquest");
		clearMyCookies("kpiadequacyquest");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Competency Editor -> Step 3</title>
<?php echo $grabber; ?>

<script language="javascript" type="text/javascript">

	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});

	}

	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});

</script>
</head>

<body>
<p class="title_top_content">
Add KPI &nbsp;(Step 3 / 3)</p>
<form action="<?php echo $_SERVER["PHP_SELF"];?>?menu=tbaprkpistep3a.php&idkpi=<?php echo $idkpi;?>" method="post" name="frmAprsl">
<table width="800" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="25"><strong>KPI Information</strong></td>
    </tr>
  <tr>
    <td valign="top"><table width="583" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="156" valign="top"><strong>KPI ID</strong></td>
        <td width="413" valign="top"><?php echo $idkpi;?></td>
        </tr>
      <tr>
        <td height="26">KPI Name</td>
        <td><strong>
          <input name="namekpi" type="text" id="namekpi" style="background:#FFF" value="<?php echo $namekpi;?>" size="50"/>
        </strong></td>
      </tr>
      <tr>
        <td height="26">Description</td>
        <td><strong>
          <textarea name="descrkpi" cols="60" id="descrkpi" style="background:#FFF"><?php echo $descrkpi;?></textarea>
        </strong></td>
        </tr>
      <tr>
        <td height="26"><strong>Valid date </strong></td>
        <td><?php
				if(strtolower($keico_username)!="everyone"){
			?>
          <input name="datepicker" type="text" id="datepicker" style="background:#FFF" onFocus="this.select();" value="<?php echo $dt1;?>" size="15" readonly/>
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'">
          <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?>
          <?php
				if(strtolower($keico_username)!="everyone"){
			?>
          <input name="datepicker2" type="text" id="datepicker2" style="background:#FFF" onFocus="this.select();" value="<?php echo $dt2;?>" size="15" readonly/>
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'">
          <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?></td>
      </tr>
      <tr>
        <td height="40" colspan="2" valign="bottom"><input type="submit" name="btnsave" id="btnsave" class="button_add" value="Save">
          <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onClick="window.location='<?php echo $_SERVER["PHP_SELF"];?>?menu=tbaprkpistep2a.php&actionprocess=back&idkpi=<?php echo $idkpi;?>'">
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