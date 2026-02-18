<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbaprparamconca.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Parameter Core Performance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_POST["save"]){
		if (intval($_POST["value21"]) > 0){
			sql_query("delete from `tbaprparamconca`");
		
			for($i=1;$i<=7;$i++){
				$value1=intval($_POST["value1".$i]);
				$value2=intval($_POST["value2".$i]);
				$descr=$_POST["descr".$i];
				
				if ($value2 > 0) {
					$query="insert into `tbaprparamconca` values ('$i', '$value1', '$value2', '$descr')";
					sql_query($query);
				}
			}
		}
		
		$value1=array();
		$value2=array();
		$descr=array();
		for($i=1;$i<=7;$i++){
			$value1[$i]=$_POST["value1".$i];
			$value2[$i]=$_POST["value2".$i];
			$descr[$i]=$_POST["descr".$i];
		}
		
		$msg="Has been saved...";
	}else{
		$i=0;
		
		$query="select * from `tbaprparamconca` order by `id` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$value1[$i]=$r["low_value"];
			$value2[$i]=$r["height_value"];
			$descr[$i]=$r["descr"];
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Parameter Core Performance</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Summary Table</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprparamconca.php" method="post" name="frmAPR">
<table width="550" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td width="33" height="25" align="center"><strong>No.</strong></td>
    <td width="99" align="center"><strong>Low Value</strong></td>
    <td width="99" align="center"><strong>High Value</strong></td>
    <td width="283"><strong>Description</strong></td>
  </tr>
  <?php 
  		for ($i=1;$i<=7;$i++){
  ?>
  <tr>
    <td height="28"><?php echo $i;?></td>
    <td align="center"><input name="value1<?php echo $i;?>" type="text" id="value1<?php echo $i;?>" size="4" maxlength="2" style="text-align:center" value="<?php echo $value1[$i];?>" onKeyPress="return NumberOnly(event)"></td>
    <td align="center"><input name="value2<?php echo $i;?>" type="text" id="value2<?php echo $i;?>" size="4" maxlength="<?php if ($i==1) echo '3'; else echo '2';?>" style="text-align:center" value="<?php echo $value2[$i];?>" onKeyPress="return NumberOnly(event)"></td>
    <td align="center"><input name="descr<?php echo $i;?>" type="text" id="descr<?php echo $i;?>" size="50" value="<?php echo $descr[$i];?>" onKeyPress="return NotCharSpecial(event)"></td>
  </tr>
  <?php
		}
  ?>
</table>
<br />
  <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
<input name="save" type="submit" class="button_add" value="Save" <?php echo $dis;?>>
</form>
</body>
</html>