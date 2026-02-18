<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbtraparamconca.php";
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
			sql_query("delete from `tbtraparamconca`");
		
			for($i=1;$i<=7;$i++){
				$value1=intval($_POST["value1".$i]);
				$value2=intval($_POST["value2".$i]);
				$descr=$_POST["descr".$i];
				
				if ($value2 > 0) {
					$query="insert into `tbtraparamconca` values ('$i', '$value1', '$value2', '$descr')";
					sql_query($query);
				}
			}
		}
			
			$conclu1=$_POST["concluA"];
			$conclu2=$_POST["concluB"];

			$query="Select * from `tbtraparamvalueevala` where `name`='Pra Evaluation'";
			$mysql1=sql_query($query);
			$data1=sql_fetch_array($mysql1);
			if (empty($data1)){
				$query="insert into `tbtraparamvalueevala` values ('Pra Evaluation','$conclu1')";
				$mysql1=sql_query($query);
			}else{
				$query="update `tbtraparamvalueevala` set `value`='$conclu1' where `name`='Pra Evaluation'";
				$mysql1=sql_query($query);
			}
			
			$query="Select * from `tbtraparamvalueevala` where `name`='Evaluation'";
			$mysql2=sql_query($query);
			$data2=sql_fetch_array($mysql2);
			if (empty($data2)){
				$query="insert into `tbtraparamvalueevala` values ('Evaluation','$conclu2')";
				$mysql2=sql_query($query);
			}else{
				$query="update `tbtraparamvalueevala` set `value`='$conclu2' where `name`='Evaluation'";
				$mysql1=sql_query($query);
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
		
		$query="select * from `tbtraparamconca` order by `id` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$value1[$i]=$r["low_value"];
			$value2[$i]=$r["height_value"];
			$descr[$i]=$r["descr"];
		}
		
		$query="select * from `tbtraparamvalueevala`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			if ($r['name']=="Pra Evaluation"){
				$conclu1=$r['value'];
			}else{
				$conclu2=$r['value'];
			}
		}
	}
	
	if ($_GET["action"]=="change"){
		$conclu1=$_POST["concluA"];
		$conclu2=$_POST["concluB"];
		
		$conclu2=(100-$conclu1);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Conclusion</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Training Conclusion</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtraparamconca.php&action=change" method="post" name="frmAPR">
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
<table width="261" border="0" align="left">
  <tr>
    <th scope="col" align="left">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
  <tr>
    <th scope="col" align="left" style="color:#F00">*Max Value &quot;100&quot;</th>
    <th scope="col">&nbsp;</th>
    </tr>
  <tr>
    <th scope="row" align="left">1. Pre-Evaluation Value</th>
    <td><select class="textbox" name="concluA" onChange="frmAPR.submit();">
      <?php
			for ($i=1;$i<=100;$i++)
			{
				$ya=($i == $conclu1)?"selected":"";
				 print "<option value='$i' $ya> $i</option>";
			}
		?>
    </select></td>
    </tr>
  <tr>
    <th scope="row" align="left">2. Evaluation Value</th>
    <td><select class="textbox" name="concluB" onChange="frmAPR.submit();">
      <?php
			for ($i=1;$i<=100;$i++)
			{
				$ya=($i == $conclu2)?"selected":"";
				 print "<option value='$i'  $ya> $i</option>";
			}
		?>
    </select></td>
    </tr>
</table>
<p>&nbsp; </p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p><br />
  <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
  <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
  <input name="save" type="submit" class="button_add" value="Save" <?php echo $dis;?>>
</p>
</form>
</body>
</html>