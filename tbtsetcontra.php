<?php
  	include "function_file/function_getsys.php";
  	getSystem();
	
	$valuemenu="tbtsetcontra.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Setting IP";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$mytext="setting/setcontrollerreco.dat";
	
	if(!is_dir("setting")){
		@mkdir("setting", 0700);
	}
	
	if ($_POST["save"]){
		$thisData="";
		$max=$_POST["max"];
		for ($i=1; $i <= $max; $i++){
			if(!empty($_POST["no".$i]) && !empty($_POST["name".$i]) && !empty($_POST["ip".$i]) && !empty($_POST["port".$i])){
				if(!empty($thisData)) $thisData.="\n";				
				$thisData.=$_POST["no".$i].",";
				$thisData.=$_POST["ip".$i].",";
				$thisData.=$_POST["port".$i].",";
				$thisData.=$_POST["type".$i].",";
				$thisData.=$_POST["name".$i];
			}
		}
		
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
		
		getRow();
	}else{
		getRow();
	}
		
	function getRow(){
		global $lines;global $myrows;global $mytext;global $theData;global $max;		
		if (file_exists($mytext)){
			$lines=array();
			$myrows=array();
			
			$fh = @fopen($mytext, 'r');
			$theData = @fread($fh, @filesize($mytext));
			@fclose($fh);
			$max=0;
			
			if(!empty($theData)){
				$lines=@explode("\n", $theData);
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[0])){
						$max++;
						$myrows[$i]=@explode(",", $lines[$i]);
						$myrows[$i][5]="Offline";
					}
				}
			}		
		}
	}
	
	if($_GET["action"]=="changemax") $max=intval($_POST["max"]);
	if($max <= 5) $max=5;
	
	$mytext="status/Status.dat";
	
	if (file_exists($mytext)){
		$lines=array();
			
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					for ($j=0; $j <= count($myrows); $j++){
						$fnd=@strstr($lines[$i], $myrows[$j][0].",".$myrows[$j][1]);
						if(!empty($fnd)){
							$thisstatus=@explode(",", str_replace($myrows[$j][0].",".$myrows[$j][1].",", "", $lines[$i]));
							$thisyyyy=substr($thisstatus[1], 0, 4);
							$thismm=substr($thisstatus[1], 5, 2);
							$thisdd=substr($thisstatus[1], 8, 2);
							$thishh=substr($thisstatus[1], 11, 2);
							$thisii=substr($thisstatus[1], 14, 2);
							$thisss=substr($thisstatus[1], 17, 2);
							$thisdtmcn=date("Y-m-d H:i:s", mktime($thishh, $thisii + 3, $thisss, $thismm, $thisdd, $thisyyyy));
							if($thisdtmcn < date("Y-m-d H:i:s")){
								$myrows[$j][5]="Offline";
								$myrows[$j][6]=$thisstatus[1];
							}else{
								$myrows[$j][5]=(!empty($thisstatus[0]))?$thisstatus[0]:"Offline";
								$myrows[$j][6]=$thisstatus[1];
							}
							
							break;
						}
					}
				}
			}
		}		
	}
	
	// Type Status yaitu 1=>New, 2=>All
	for($i=0; $i < $max; $i++){
		if ($myrows[$i][3] == 1)
			$myrows[$i][3] = "Server Controller";
		else if ($myrows[$i][3] == 2)
			$myrows[$i][3] = "Client Controller";
		else
			$myrows[$i][3] = "";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script language="javascript" src="js/time_refresh_text.js"></script>
<title>Setting IP</title>
<link media="screen" href="style/style.css" rel="stylesheet" type="text/css" />
<style type="text/css">
	body{
		font-family:Tahoma, Geneva, sans-serif;
		font-size:11px;
	}
	
	td{
		padding:0;
		font-family:Tahoma, Geneva, sans-serif;
		font-size:10px;
	}
	
	td input, td select{
		font-family:Verdana, Geneva, sans-serif;
		font-size:9px;
	}
	
	input, select{
		font-family:Tahoma, Arial, "Trebuchet MS";
		font-size:11px;
	}
	
	.title{
		font-family:Georgia, "Times New Roman", Times, serif;
		font-size:11px;
		font-weight:bold;
		color:#930;
		text-decoration:underline;
		line-height:25px;
	}
</style>
</head>

<body>
<form action="tbtsetcontra.php" method="post" name="frmSet">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Controller Machine</span></p>
<p><span class="title">Setting IP Machine</span></p>
<table width="554" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F2F9FF">
    <td width="117" height="25" align="center"><strong>No. Machine</strong></td>
    <td width="206" align="center"><strong>Machine Name</strong></td>
    <td width="303" align="center"><strong>IP Converter</strong></td>
  </tr>
  <?php
  	for ($i=1; $i <= $max; $i++){
  ?>
  <tr>
    <td height="25"><input type="text" name="no<?php echo $i;?>" id="no<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][0];?>" /></td>
    <td><input type="text" name="name<?php echo $i;?>" id="name<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][4];?>" /></td>
    <td>
    <select name="type<?php echo $i;?>" id="type<?php echo $i;?>" style="width:100%;">
   		<?php
			if(strtolower($myrows[$i-1][1])){
				echo "<option value='".$myrows[$i-1][1]."'>".$myrows[$i-1][1]."</option>";
			}
		?>
    <!--<option value="2"> Client Controller</option>
    <option value="1" <?php if(strtolower($myrows[$i-1][1]) == "Server Controller") echo "selected";?>> Server Controller</option>-->
    </select>
    </td>
  </tr>
  <?php
  	}
  ?>
</table>
<br />
<div style="width:600px; height:30px;">
<div style="width:400px; float:left">
&nbsp;&nbsp;
<strong>Show</strong>&nbsp;&nbsp;&nbsp;&nbsp;
<select name="max" onChange="frmSet.action='tbtsetcontra.php?action=changemax'; frmSet.submit();" style="width:50px">
<?php
	for ($i=1; $i <= 20; $i++){
		if($i==$max) $ya="selected"; else $ya="";
		if($i>=5){
?>
<option value="<?php echo $i;?>" <?php echo $ya;?>>&nbsp;&nbsp;<?php echo $i;?></option>
<?php
		}
	}
?>
</select>
&nbsp;&nbsp;Rows
</div>
<div style="width:200px; float:left; text-align:right">
<input type="submit" name="save" value="    Save    ">
<input type="submit" name="refresh" value="  Refresh  ">
</div>
</div>
<div style="clear:both"></div>
<hr width="600px" color="#666666" align="left" />
<span style='color:#F00; line-height:25px;'>
&nbsp;&nbsp;
* (No. Machine, Machine Name, IP, and Port) => Can't empty if you want to process
</span>
<br /><br /><br /><br />
<hr width="100%" color="#CCCCCC" align="left" />
<p><span class="title">Machine Status</span></p>
<div id="statusmachine">
  <table width="850" border="1" cellspacing="2" cellpadding="2">
    <tr bgcolor="#F2F9FF">
      <td width="100" height="25" align="center"><strong>No. Machine</strong></td>
      <td width="200" align="center"><strong>Machine Name</strong></td>
      <td width="150" align="center"><strong>IP</strong></td>
      <td width="75" align="center"><strong>Port</strong></td>
      <td width="75" align="center"><strong>Collect Type</strong></td>
      <td width="100" align="center"><strong>Status Remote</strong></td>
      <td width="150" align="center"><strong>Date Status</strong></td>
    </tr>
    <?php
  	for ($i=1; $i <= $max; $i++){
		if (trim(strtolower($myrows[$i-1][5])) == "offline"){
			$background="background:#FFE8EB"; 
		}else if (trim(strtolower($myrows[$i-1][5])) == "online"){
			$background="background:#E8ECFF"; 
		}else{
			$background="background:#FFFFFF";
		}
  ?>
    <tr>
      <td height="25"><input name="no<?php echo $i;?>2" type="text" id="no<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][0];?>" readonly="readonly" /></td>
      <td><input name="name2<?php echo $i;?>" type="text" id="name2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly="readonly" /></td>
      <td><input name="ip2<?php echo $i;?>" type="text" id="ip2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][1];?>" readonly="readonly" /></td>
      <td><input name="port2<?php echo $i;?>" type="text" id="port2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][2];?>" readonly="readonly" /></td>
      <td><input name="type2<?php echo $i;?>" type="text" id="type2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][3];?>" readonly="readonly" /></td>
      <td><input name="status2<?php echo $i;?>" type="text" id="status2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][5];?>" readonly="readonly" /></td>
      <td><input name="update<?php echo $i;?>" type="text" id="update<?php echo $i;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $myrows[$i-1][6];?>" readonly="readonly" /></td>
    </tr>
    <?php
  	}
  ?>
  </table>
</div>
</form>
</body>
</html>