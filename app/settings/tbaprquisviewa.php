<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Appraisal Questionnaire Editor";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbaprquislista.php"); exit;}
	
	$idquis=$_GET["idquis"];
	$datefr=$_GET['datefr'];
	$datetl=$_GET['datetl'];
	if(empty($idquis)){
		echo "
<script language='javascript'>
window.location='tbaprquislista.php';
</script>
";
	}
	
	$query="select * from `tbaprquisa` where `idquis`='$idquis' LIMIT 1";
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
	$query="select * from `tbaprquisa` where `idquis`='$idquis' AND LEFT(`datefr`, 7)='$dt1Ym' AND LEFT(`datetl`, 7)='$dt2Ym' order by `numberquest` asc";
	$mysql=sql_query($query);
	$countquest=sql_num_rows($mysql);
	$i=0;
	while($r=sql_fetch_array($mysql)){
		$i++;
		$no[$i]=$r["askdesc"];
		$a[$i]=$r["choicea"];
		$b[$i]=$r["choiceb"];
		$c[$i]=$r["choicec"];
		$d[$i]=$r["choiced"];
		$e[$i]=$r["choicee"];
			
		$weighta[$i]=intval($r["weighta"]);
		$weightb[$i]=intval($r["weightb"]);
		$weightc[$i]=intval($r["weightc"]);
		$weightd[$i]=intval($r["weightd"]);
		$weighte[$i]=intval($r["weighte"]);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Questionnaire Editor -&gt; View</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
</head>

<body>
<p class="title_content_top">Appraisal -&gt;Questionnaire Editor
<br /><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Questionnaire</p>
<form method="POST" action="settings.php?menu=tbaprquestastep1.php" name="frmAprsl">
<table width="922" border="0" cellspacing="2" cellpadding="2">
<tr>
  <td width="499" rowspan="2" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="25" colspan="2" valign="top"><strong>Questionnaire Request :</strong></td>
    </tr>
    <tr>
      <td width="154" height="25"><strong>ID Ques</strong></td>
      <td width="503"><strong>
        <input type="text" name="idquis" id="idquis" value="<?php echo $idquis;?>" readonly style="background:#FFF"/>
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
      <td><strong>Assessment to </strong></td>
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
      <td>&nbsp;</td>
      <td bgcolor="#FFFFFF">&nbsp;</td>
    </tr>
  </table>
    <table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td><strong>Questionnaire :</strong></td>
      </tr>
      <tr>
        <td height="20">&nbsp;</td>
      </tr>
      <tr>
        <td width="642" height="25" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
          <?php
				for ($i=1;$i<=$countquest;$i++){
			?>
          <tr>
            <td colspan="3" valign="top"><div style="width:50px; float:left"><strong>No. <?php echo $i;?></strong></div>
              <div style="float:left" width="800px">
                <textarea name="no<?php echo $i;?>" cols="55" rows="1" readonly id="no<?php echo $i;?>" style="background:#FFF"><?php echo $no[$i];?></textarea>
                </div></td>
            </tr>
          <tr>
            <td width="31" height="10" valign="top"></td>
            <td></td>
            <td></td>
            </tr>
          <tr>
            <td height="25" align="right"><strong>a.</strong></td>
            <td width="282"><input name="a<?php echo $i;?>" type="text" id="a<?php echo $i;?>" value="<?php echo $a[$i];?>" size="55" readonly style="background:#FFF"></td>
            <td width="155"><strong>Weight</strong> &nbsp;&nbsp;&nbsp;
              <input name="weighta<?php echo $i;?>" type="text" id="weighta<?php echo $i;?>" value="<?php echo $weighta[$i];?>" size="5" maxlength="1" readonly style="background:#FFF"></td>
            </tr>
          <tr>
            <td height="25" align="right"><strong>b.</strong></td>
            <td><input name="b<?php echo $i;?>" type="text" id="b<?php echo $i;?>" value="<?php echo $b[$i];?>" size="55" readonly style="background:#FFF"></td>
            <td><strong>Weight</strong> &nbsp;&nbsp;&nbsp;
              <input name="weightb<?php echo $i;?>" type="text" id="weightb<?php echo $i;?>" value="<?php echo $weightb[$i];?>" size="5" maxlength="1" readonly style="background:#FFF"></td>
            </tr>
          <tr>
            <td height="25" align="right"><strong>c.</strong></td>
            <td><input name="c<?php echo $i;?>" type="text" id="c<?php echo $i;?>" value="<?php echo $c[$i];?>" size="55" readonly style="background:#FFF"></td>
            <td><strong>Weight</strong> &nbsp;&nbsp;&nbsp;
              <input name="weightc<?php echo $i;?>" type="text" id="weightc<?php echo $i;?>" value="<?php echo $weightc[$i];?>" size="5" maxlength="1" readonly style="background:#FFF"></td>
            </tr>
          <tr>
            <td height="25" align="right"><strong>d.</strong></td>
            <td><input name="d<?php echo $i;?>" type="text" id="d<?php echo $i;?>" value="<?php echo $d[$i];?>" size="55" readonly style="background:#FFF"></td>
            <td><strong>Weight</strong> &nbsp;&nbsp;&nbsp;
              <input name="weightd<?php echo $i;?>" type="text" id="weightd<?php echo $i;?>" value="<?php echo $weightd[$i];?>" size="5" maxlength="1" readonly style="background:#FFF"></td>
            </tr>
          <tr>
            <td height="25" align="right"><strong>e.</strong></td>
            <td><input name="e<?php echo $i;?>" type="text" id="e<?php echo $i;?>" value="<?php echo $e[$i];?>" size="55" readonly style="background:#FFF"></td>
            <td><strong>Weight</strong> &nbsp;&nbsp;&nbsp;
              <input name="weighte<?php echo $i;?>" type="text" id="weighte<?php echo $i;?>" value="<?php echo $weighte[$i];?>" size="5" maxlength="1" readonly style="background:#FFF"></td>
            </tr>
          <tr>
            <td height="25" valign="top">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            </tr>
          <?php
				}
			?>
        </table></td>
      </tr>
      <tr>
        <td><input type="button" name="btnback" id="btnback" class="button_other" value="   back   " onClick="window.location='tbaprquislista.php'"></td>
      </tr>
    </table></td>
  <td width="409" height="23" valign="top" style="padding:0">
    <p><strong>Infromation of  Questionnaire :</strong><br />
    </p></td>
</tr>
<tr>
  <td valign="top" style="padding:0"><table width="416" height="99" border="1" cellpadding="2" cellspacing="2">
    <?php
	  $query="select * from `tbaprquislista` where `idquis`='$idquis'";
	  $mysql=sql_query($query);
	  while($r=sql_fetch_array($mysql)){
		  $namequis = $r['namequis'];
		  $descrquis = $r['descrquis'];
	  }
	  ?>
    <tr>
      <td height="32">Questionnaire Name</td>
      <td><strong>
        <input name="namequis" type="text" id="namequis" style="background:#FFF" value="<?php echo $namequis;?>" size="50"/>
      </strong></td>
    </tr>
    <tr>
      <td width="97" height="28">Description</td>
      <td width="299"><strong>
        <textarea name="descrquis" cols="45" id="descrquis" style="background:#FFF"><?php echo $descrquis;?></textarea>
      </strong></td>
    </tr>
    <?php
		
		$numlist=sql_num_rows($mysql);
	  ?>
  </table></td>
</tr>
</table>
</form>
</body>
</html>