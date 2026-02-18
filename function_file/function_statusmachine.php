<?php
	session_start();
	
	date_default_timezone_set("Asia/Jakarta"); 
	
	$valuemenu="../tbtsetipa.php";
	
	
	$mytext="../setting/setip.dat";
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
						$myrows[$i][5]="Offline";
					}
				}
			}		
		}
	}
	
	if($_GET["action"]=="changemax") $max=intval($_POST["max"]);
	if($max <= 5) $max=5;
	
	$mytext="../status/status.dat";
	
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
      <td height="25"><input name="ctrl<?php echo $i;?>2" type="text" id="ctrl<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][7];?>" readonly="readonly" /></td>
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

