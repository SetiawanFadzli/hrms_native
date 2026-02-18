<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbtlatea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Late Fines";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$amount=$_POST["amount"];
	$during=$_POST["during"];
	$datepicker=$_POST["datepicker"];
	$datepicker2=$_POST["datepicker2"];
	
	if ($_POST["save"]){
		if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c" || $arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$query="DELETE FROM `hr_atts`.`tbtcutoffa`";
			@mysql_query($query);
			
			$query="INSERT INTO `hr_atts`.`tbtcutoffa` (`start_monthly`, `end_monthly`, `start1_daily`, `end1_daily`, ";
			$query.="`start2_daily`, `end2_daily`, `updated`, `username`) VALUES ('$startcut3', '$endcut3', '$startcut1', ";
			$query.="'$endcut1', '$startcut2', '$endcut2', '$now', '$keico_username')";
			$hasil=@mysql_query($query);
			
			if($hasil){
				$msg="Save process success..";	
				echo "<script language='javascript'>alert('Save process success..');</script>";
			}else{
				$msg="Save process fail..";	
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
	}else{
		$query="SELECT * FROM `hr_atts`.`tbtcutoffa` LIMIT 1";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$start=$r["start_cut"];
		$end=$r["end_cut"];
	}
	
	$startcut1=(empty($startcut1))?"26":$startcut1;
	$endcut1=(empty($endcut1))?"10":$endcut1;
	$startcut2=(empty($startcut2))?"11":$startcut2;
	$endcut2=(empty($endcut2))?"25":$endcut2;
	$startcut3=(empty($startcut3))?"26":$startcut3;
	$endcut3=(empty($endcut3))?"25":$endcut3;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> Access Log</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
</head>

<body id="content">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Cut Off</span></p>
<form name="frmATTS" method="post" action="tbtcutoffa.php?page=1">
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="3" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Information</strong></td>
    </tr>
    <tr>
      <td colspan="3" height="5"></td>
    </tr>
    <tr>
      <td width="329" height="30" valign="top">
      <strong>Daily</strong><br /><br />
      <table width="225" border="0" cellspacing="0" cellpadding="0">
        <tr bgcolor="#F9F9F9">
          <td width="27" height="30" align="center" style="border:1px solid #CCCCCC; border-right:0;">&nbsp;</td>
          <td width="106" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>Start</strong></td>
          <td width="117" align="center" style="border:1px solid #CCCCCC;"><strong>End</strong></td>
        </tr>
        <tr>
          <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>1</strong></td>
          <td align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
          <select name="startcut1">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut1)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
          <td align="center" style="border:1px solid #CCCCCC; border-top:0;">
          <select name="endcut1">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut1)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>2</strong></td>
          <td align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
          <select name="startcut2">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut2)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
          <td align="center" style="border:1px solid #CCCCCC; border-top:0;">
          <select name="endcut2">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut2)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
        </tr>
      </table></td>
      <td width="507" valign="top" style="line-height:25px;color:#F00; font-weight:bold;">
      Default Value :
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td width="4%" height="20" align="right" style="color:#F00; font-weight:bold; padding:0;">1.</td>
          <td width="96%" style="color:#F00; font-weight:bold;">Start -&gt; 26</td>
        </tr>
        <tr>
          <td width="4%" height="20" style="color:#F00; font-weight:bold; padding:0;">&nbsp;</td>
          <td width="96%" style="color:#F00; font-weight:bold;">End -&gt; 10</td>
        </tr>
        <tr>
          <td height="20" align="right" style="color:#F00; font-weight:bold; padding:0;">2.</td>
          <td style="color:#F00; font-weight:bold;">Start -&gt; 11</td>
        </tr>
        <tr>
          <td height="20" style="color:#F00; font-weight:bold; padding:0;">&nbsp;</td>
          <td style="color:#F00; font-weight:bold;">End -&gt; 25</td>
        </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
    <tr>
      <td height="30" valign="top"><strong>Monthly</strong><br />
        <br />
        <table width="225" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="27" height="30" align="center" style="border:1px solid #CCCCCC; border-right:0;">&nbsp;</td>
            <td width="106" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>Start</strong></td>
            <td width="117" align="center" style="border:1px solid #CCCCCC;"><strong>End</strong></td>
          </tr>
          <tr>
            <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>1</strong></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
            <select name="startcut3">
            <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut3)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			?>
            </select>
            </td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;">
            <select name="endcut3">
            <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut3)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			?>
            </select>
            </td>
          </tr>
        </table></td>
      <td valign="top" style="line-height:25px;color:#F00; font-weight:bold;">
      Default Value :
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td width="4%" height="20" align="right" style="color:#F00; font-weight:bold; padding:0;">1.</td>
          <td width="96%" style="color:#F00; font-weight:bold;">Start -&gt; 26</td>
        </tr>
        <tr>
          <td width="4%" height="20" style="color:#F00; font-weight:bold; padding:0;">&nbsp;</td>
          <td width="96%" style="color:#F00; font-weight:bold;">End -&gt; 25</td>
        </tr>
      </table>
      </td>
    </tr>
    <tr>
      <td colspan="3" height="5"></td>
    </tr>
  </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td class="asADS">
      <input name="save" type="submit" value=" Save Setting ">
      <input name="reload" type="submit" value="     Reload     ">
      <?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
</form>
</body>
</html>