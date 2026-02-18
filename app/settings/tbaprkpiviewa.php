<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprkpilista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="KPI Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprkpilista.php"); exit;}
	
	$idkpi=$_GET["idkpi"];
	$datefr=$_GET['datefr'];
	$datetl=$_GET['datetl'];
	if(empty($idkpi)){
		echo "
<script language='javascript'>
window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprkpilista.php';
</script>
";
	}
	
	$query="select * from `tbaprkpia` where `idkpi`='$idkpi'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$empid=$r['empid'];
	if ($empid=='*' || empty($empid)){
		$name="*";
	}else{
		$exe=sql_query("select * from `tbempinfa` where `empid`='$empid'");
		$row=sql_fetch_array($exe);
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
	}
	$companyid=$r['companyid'];
	$divisionid=$r['divisionid'];
	$positionid=$r['positionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$assessment=$r['assessment'];
	
	$dt1Ym = substr($datefr,0,7);
	$dt2Ym = substr($datetl,0,7);
	$query="select * from `tbaprkpia` where `idkpi`='$idkpi' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym' order by `numberquest` asc";
	$mysql=sql_query($query);
	$countquest=sql_num_rows($mysql);
	$i=0;
	$ttl_kpisubweight=0;
	while($r=sql_fetch_array($mysql)){
		$i++;
		$kpiindicator[$i]=$r["kpiindicator"];
		$kpimainarea[$i]=$r["kpimainarea"];
		$kpiweight[$i]=$r["kpiweight"];
		$kpitarget[$i]=$r["kpitarget"];
		$kpiunit[$i]=$r["kpiunit"];
		$kpiadequacy[$i]=$r["kpiadequacy"];
		$ttl_kpisubweight+=$kpiweight[$i];
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Competency Editor -&gt; View</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Appraisal -&gt; KPI Editor
<br /><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View KPI</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprkpistep1a.php" name="frmAprsl">
<table width="922" border="0" cellspacing="2" cellpadding="2">
<tr>
  <td width="499" rowspan="2" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="25" colspan="2" valign="top" bgcolor="#F9F9F9"><strong>KPI Request :</strong></td>
    </tr>
    <tr>
      <td width="154" height="25"><strong>ID KPI</strong></td>
      <td width="503"><strong>
        <input type="text" name="idkpi" id="idkpi" value="<?php echo $idkpi;?>" readonly style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td width="154" height="25"><strong>Employee ID</strong></td>
      <td><strong>
        <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Name</strong></td>
      <td><strong>
        <input type="text" name="name" value="<?php echo $name; ?>" readonly size="37"/ style="background:#FFF">
      </strong></td>
    </tr>
    <tr>
      <td><strong>Company</strong></td>
      <td><strong>
        <input type="text" name="companyid" value="<?php echo $companyid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td><strong>Division</strong></td>
      <td><strong>
        <input type="text" name="divisionid" value="<?php echo $divisionid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Department</strong></td>
      <td><strong>
        <input type="text" name="deptid" value="<?php echo $deptid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td><strong>Title</strong></td>
      <td><strong>
        <input type="text" name="titleid" value="<?php echo $titleid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>Position</strong></td>
      <td><strong>
        <input type="text" name="positionid" value="<?php echo $positionid; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
      </tr>
    <tr>
      <td><strong>KPI Perspectives</strong></td>
      <td><strong>
        <input type="text" name="assessment" value="<?php echo $assessment; ?>" readonly size="37" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td><strong>Valid date </strong></td>
      <td bgcolor="#FFFFFF"><strong>
        <input type="text" name="datefr" value="<?php echo $datefr; ?>" readonly size="15" style="background:#FFF"/>
      </strong>&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;<strong>
      <input type="text" name="datetl" value="<?php echo $datetl; ?>" readonly size="15" style="background:#FFF"/>
      </strong></td>
    </tr>
    <tr>
      <td bgcolor="#F9F9F9">&nbsp;</td>
      <td bgcolor="#F9F9F9">&nbsp;</td>
    </tr>
  </table>
    <table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="642" height="10"></td>
      </tr>
      <tr>
        <td><strong>Key Performance Indicator :</strong></td>
      </tr>
      </table></td>
  <td width="409" height="23" valign="top" style="padding:0">
    <p><strong>Infromation of  KPI :</strong><br />
    </p></td>
</tr>
<tr>
  <td valign="top" style="padding:0"><table width="416" height="99" border="1" cellpadding="2" cellspacing="2">
    <?php
	  $query="select * from `tbaprkpilista` where `idkpi`='$idkpi'";
	  $mysql=sql_query($query);
	  while($r=sql_fetch_array($mysql)){
		  $namekpi = $r['namekpi'];
		  $descrkpi = $r['descrkpi'];
	  }
	  ?>
    <tr>
      <td height="32" bgcolor="#FFFFCC">KPI Name</td>
      <td bgcolor="#FFFFCC"><strong>
        <input name="namekpi" type="text" id="namekpi" style="background:#FFF" value="<?php echo $namekpi;?>" size="50"/>
      </strong></td>
    </tr>
    <tr>
      <td width="97" height="28" bgcolor="#FFFFCC">Description</td>
      <td width="299" bgcolor="#FFFFCC"><strong>
        <textarea name="descrkpi" cols="45" id="descrkpi" style="background:#FFF"><?php echo $descrkpi;?></textarea>
      </strong></td>
    </tr>
    <?php
		
		$numlist=sql_num_rows($mysql);
	  ?>
  </table></td>
</tr>
</table>
<table width="921" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <td width="45" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
    <td width="195" align="center" valign="top" bgcolor="#FFFFCC"><strong>Main Work Area</strong></td>
    <td width="373" align="center" valign="top" bgcolor="#FFFFCC"><strong>Key Performance Indicator</strong></td>
    <td width="92" align="center" valign="top" bgcolor="#FFFFCC"><strong>KPI Weight</strong></td>
    <td width="66" align="center" valign="top" bgcolor="#FFFFCC"><strong>Target</strong></td>
    <td width="58" align="center" valign="top" bgcolor="#FFFFCC"><strong>Unit</strong></td>
    <td width="76" align="center" valign="top" bgcolor="#FFFFCC"><strong>Threshold</strong></td>
  </tr>
  <?php
		for ($i=1;$i<=$countquest;$i++){
	?>
  <tr>
    <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
    <td width="195" align="left" valign="top"><strong>
      <input name="kpimainarea<?php echo $i;?>" type="text" id="kpimainarea<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpimainarea[$i];?>" size="35"/>
    </strong></td>
    <td valign="top"><textarea name="kpiindicator<?php echo $i;?>" id="kpiindicator<?php echo $i;?>" cols="55" rows="1" onKeyPress="return NotCharSpecial(event)"><?php echo $kpiindicator[$i];?></textarea></td>
    <td valign="top"><strong>
      <input name="kpiweight<?php echo $i;?>" type="text" id="kpiweight<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpiweight[$i];?>" size="3" maxlength="3" readonly/>
    %</strong></td>
    <td valign="top"><strong>
      <input name="kpitarget<?php echo $i;?>" type="text" id="kpitarget<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpitarget[$i];?>" size="4" readonly/>
    </strong></td>
    <td valign="top"><p><strong>
        <input name="kpiunit<?php echo $i;?>" type="text" id="kpiunit<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpiunit[$i];?>" size="5" readonly/>
      </strong></p></td>
    <td valign="top"><strong>
      <input name="kpiadequacy<?php echo $i;?>" type="text" id="kpiadequacy<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpiadequacy[$i];?>" size="4" readonly/>
    </strong></td>
  </tr>
  <?php
		}
	  ?>
  <tr>
    <td height="25" colspan="3" align="center" valign="top" bgcolor="#F9F9F9">&nbsp;</td>
    <td valign="top" bgcolor="#F9F9F9"><span style="border:1px solid #CCCCCC; border-top:0;">
      <input name="ttl_kpisubweight" type="text" id="ttl_kpisubweight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight;?>" size="3" maxlength="3" readonly>
      <strong>%</strong>    </span></td>
    <td colspan="2" valign="top" bgcolor="#F9F9F9">&nbsp;</td>
    <td valign="top" bgcolor="#F9F9F9">&nbsp;</td>
  </tr>
</table>
<p>
  <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprkpilista.php'">
</p>
</form>
</body>
</html>