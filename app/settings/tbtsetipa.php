<?php
  	include "function_file/function_getsys.php";
  	getSystem();
	
	$valuemenu="tbtsetipa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Setting IP";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$mytext="setting/setip.dat";
	if(!is_dir("setting")){
		@mkdir("setting", 0700);
	}
	
	if ($_POST["save"]){
		$thisData="";
		$max=$_POST["max"];
		
		for ($i=1; $i <= $max; $i++){
			if(!empty($_POST["no".$i]) && !empty($_POST["name".$i]) && !empty($_POST["ip".$i]) && !empty($_POST["port".$i]) && !empty($_POST["ctrl".$i])){
				if(!empty($thisData)) $thisData.="\n";				
				$thisData.=$_POST["no".$i].",";
				$thisData.=$_POST["ip".$i].",";
				$thisData.=$_POST["port".$i].",";
				$thisData.=$_POST["type".$i].",";
				$thisData.=$_POST["name".$i].",";
				$thisData.=$_POST["ctrl".$i];
			}
		}
		
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
		
		getRow();
	}elseif($_POST['refresh']){
		echo "<script type='text/javascript'>document.location.href='settings.php?menu=tbtsetipa.php';</script>";
		exec('Taskkill /IM KeicoHRMS.exe /F');
		
		exec('Taskkill /IM um.exe /F');
		
		/*@unlink("um/finish.dat");
		@unlink("setting/um.dat");
		@unlink("setting/um1.dat");
		@unlink("status/Status.dat");
		$um="um/".$now.".dat";
		@unlink("status/".$um.".dat");*/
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
						$myrows[$i][7]=$myrows[$i][5];
					}
				}
			}		
		}
	}
	
	if($_GET["action"]=="changemax") $max=intval($_POST["max"]);
	if($max <= 5) $max=5;
	
	$mytext="status/status.dat";
	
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
			$myrows[$i][3] = "New";
		else if ($myrows[$i][3] == 2)
			$myrows[$i][3] = "All";
		else
			$myrows[$i][3] = "";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Setting -> IP</title>
<?php echo $grabber; ?>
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
	<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtsetipa.php" method="post" name="frmSet">
		<p class="title_top_content">Controller Machine</p>
		<p class="title_in_box1" style="padding:0 5px;">IP Machine Setting</p>
		<table width="95%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td>
											<div class="listheader">
												<table width="100%" border="0" cellpadding="0" cellspacing="0">
													<tbody>
														<tr>
															<td width="5" align="center"></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
														</tr>
													</tbody>
												</table>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td class="fieldlisth"><strong>Controller</strong></td>
										<td class="fieldlisth"><strong>No. Machine</strong></td>
										<td class="fieldlisth"><strong>Machine Name</strong></td>
										<td class="fieldlisth"><strong>IP</strong></td>
										<td class="fieldlisth"><strong>Port</strong></td>
										<td class="fieldlisth"><strong>Collect Type</strong></td>
									</tr>
									<?php
									for ($i=1; $i <= $max; $i++){
									?>
									<tr>
										<td class="fieldvalue" style="padding:5px;">
											 <select name="ctrl<?php echo $i;?>" id="ctrl<?php echo $i;?>" style="width:100%" onChange="chngCtrl('<?php echo $i; ?>')">
												<?php
													$arrControll=array(1=>"KeicoSF3000", "i-Tech", "i-Tech (Color)");
													for($j=1;$j<=count($arrControll);$j++){
														$tp=$arrControll[$j] == "i-Tech (Color)"? "i-Tech2": $arrControll[$j];
														
														$ya=(strtolower($tp) == strtolower($myrows[$i-1][7]))?"selected":"";
														echo "<option value='".$tp."' $ya> ".$arrControll[$j]."</option>";	
													}
												?>
                                         	</select>
										</td>
										<td class="fieldvalue" align="center">
											<input type="text" name="no<?php echo $i;?>" id="no<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][0];?>" />
										</td>
										<td class="fieldvalue" align="center">
											<input type="text" name="name<?php echo $i;?>" id="name<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][4];?>" />
										</td>
										<td class="fieldvalue" align="center">
											<input type="text" name="ip<?php echo $i;?>" id="ip<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][1];?>" />
										</td>
										<td class="fieldvalue" align="center">
											<input type="text" name="port<?php echo $i;?>" id="port<?php echo $i;?>" style="width:100%;" value="<?php echo $myrows[$i-1][2];?>" />
										</td>
										<td class="fieldvalue" style="padding:5px;">
											<select name="type<?php echo $i;?>" id="type<?php echo $i;?>" style="width:100%;">
												<option value="2"> All</option>
												<option value="1" <?php if(strtolower($myrows[$i-1][3]) == "new") echo "selected";?>> New</option>
											</select>
                                            <input type="hidden" name="tp<?php echo $i;?>" id="tp<?php echo $i;?>" value="<?php echo $myrows[$i-1][3]; ?>" />
										</td>
									</tr>
								  	<?php
									}
								  	?>
								</tbody>
							</table>
						</div>
					</td>
				</tr>
			</tbody>
		</table>
		<br />
		<div style="width:600px; height:30px;">
			<div style="width:200px; float:left">
				&nbsp;&nbsp;
				<strong>Show</strong>&nbsp;&nbsp;&nbsp;&nbsp;
				<select name="max" onChange="frmSet.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtsetipa.php&action=changemax'; frmSet.submit();" style="width:50px">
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
			<div style="width:400px; float:left; text-align:right">
				<input type="submit" name="save" class="button_add" value="Save">
				<input type="submit" name="refresh" class="button_other" value="Refresh">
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
<p class="title_in_box1" style="padding:0 5px;">Machine Status</p>
<div id="statusmachine">
  <table width="850" border="1" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
    <tr bgcolor="#F2F9FF">
      <td width="120" height="25" align="center"><strong>Controller</strong></td>
      <td width="65" height="25" align="center"><strong>No. Machine</strong></td>
      <td align="center"><strong>Machine Name</strong></td>
      <td width="120" align="center"><strong>IP</strong></td>
      <td width="55" align="center"><strong>Port</strong></td>
      <td width="75" align="center"><strong>Collect Type</strong></td>
      <td width="55" align="center"><strong>Status</strong></td>
      <td width="160" align="center"><strong>Date Status</strong></td>
    </tr>
    <?php
  	for ($i=1; $i <= $max; $i++){//
		if (trim(strtolower($myrows[$i-1][5])) == "offline"){
			$background="background:#FFE8EB"; 
		}else if (trim(strtolower($myrows[$i-1][5])) == "online"){
			$background="background:#E8ECFF"; 
		}else{
			$background="background:#FFFFFF";
		}
		
		$tp=$myrows[$i-1][7] == "i-Tech2"? "i-Tech (Color)": $myrows[$i-1][7];
  ?>
    <tr>
      <td height="25"><input name="ctrl<?php echo $i;?>2" type="text" id="ctrl<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $tp;?>" readonly /></td>
      <td height="25"><input name="no<?php echo $i;?>2" type="text" id="no<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][0];?>" readonly /></td>
      <td><input name="name2<?php echo $i;?>" type="text" id="name2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly /></td>
      <td><input name="ip2<?php echo $i;?>" type="text" id="ip2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][1];?>" readonly /></td>
      <td><input name="port2<?php echo $i;?>" type="text" id="port2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][2];?>" readonly /></td>
      <td><input name="type2<?php echo $i;?>" type="text" id="type2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][3];?>" readonly /></td>
      <td><input name="status2<?php echo $i;?>" type="text" id="status2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][5];?>" readonly /></td>
      <td><input name="update<?php echo $i;?>" type="text" id="update<?php echo $i;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $myrows[$i-1][6];?>" readonly /></td>
    </tr>
    <?php
  	}
  ?>
  </table>
</div>
</form>
<?php
	$a2="";
	$arrType=array(1=>"User", "Master");
	for($i=1; $i <= count($arrType); $i++){
		$a2.="<option value=\"".$arrType[$i]."\"> ".$arrType[$i]."</option>";	
	}
	
	$a3="";
	$arrType=array("3" => "Supervisor", "2" => "Admin", "1" => "Enroller", "4" => "User");
	foreach($arrType as $key => $val){
		$a3.="<option value=\"".$key."\"> ".$val."</option>";	
	}
?>
<script>
	$(document).ready(function(e) {
    	for(i=1; i <= 5; i++){
			chngCtrl(i);
		}
    });
	
	function chngCtrl(idx){
		var val=$("select[name='ctrl" + idx + "']").val().toLowerCase();
			
		if(val == "keicosf3000"){
			var tp=$("#tp" + idx).val().toLowerCase();			
			
			if(tp == "new"){
				var ya1=" selected"; var ya2="";
			} else {
				var ya1=""; var ya2=" selected";
			}
			
	        var selType="<option value=\"2\"" + ya2 + "> All</option><option value=\"1\"" + ya1 + "> New</option>";	
			
			$("select[name='type" + idx + "']").html(selType);
			$("input[name='port" + idx + "']").removeAttr('readonly');
		} else if(val == "i-tech" || val == "i-tech2") {
	        var selType="<option value=\"2\"" + ya2 + "> All</option>";	
			
			$("select[name='type" + idx + "']").html(selType);
			$("input[name='port" + idx + "']").val('4370');
			$("input[name='port" + idx + "']").attr('readonly', 'readonly');
		}
	}
</script>
</body>
</html>