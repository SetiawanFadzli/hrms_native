<?php
  	include "function_file/function_getsys.php";
  	getSystem();
	
	$valuemenu="setcontroller.php";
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
	/*if ($_POST["savek"]){
		$thisData="";
		$max=$_POST["max"];
		for ($i=1; $i <= $max; $i++){
			if(!empty($_POST["no".$i]) && !empty($_POST["name".$i]) && !empty($_POST["ip".$i]) && !empty($_POST["port".$i])){
				if(!empty($thisData)) $thisData.="\n";				
				$thisData.=$_POST["no".$i].",";
				$thisData.=$_POST["ip".$i].",";
				$thisData.=$_POST["port".$i].",";
				$thisData.=$_POST["type".$i].",";
				$thisData.=$_POST["name".$i].",";
				$thisData.="1".",";
				$thisData.="1".",";
				$thisData.=$_POST["sc"];
			}
		}
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
		getRow();
	}*/
	if($_POST["saver"] || $_GET['action']=='change'){
		$sc=$_POST['sc'];
		$dapat=0;
		$time=0;
		if(strtolower($sc)=='keico'){
			$mc=$_POST['mc1'];
			$mname=$_POST['mname1'];
			$ipconv=$_POST['ipconv1'];
			$port=$_POST['port1'];
			$collect=$_POST['collect'];
			$enabled=$_POST['enabled1'];
			$sync=$_POST['synctime1'];
			if($enabled=='c'){
				$dapat=1;
			}
			if($sync=='c'){
				$time=1;
			}
		}else {
			$choice=$_POST['choice'];
			$mc=$_POST['mc'];	
			$mname=$_POST['mname'];
			$enabled=$_POST['enabled'];
			$sync=$_POST['synctime'];
			if($enabled=='c'){
				$dapat=1;
			}
			if($sync=='c'){
				$time=1;
			}
			
			if($choice==1){
				$ipconv=$_POST['ipconv'];
				$port=$_POST['port2'];	
			}else {
				$port=$_POST['port'];
			}
			
			$mode=$_POST['mode'];
		}
			
		if($_POST['saver']){
			if(strtolower($sc)=='reco' && $choice==0){
				$ipconv="com".$port;
				$port="9600";
				$mode=1;
			}
			if(strtolower($sc)=='keico'){
				if(strtolower($collect)=='all'){
					$mode=2;
				}else {
					$mode=1;
				}
			}
			
			if(!empty($mc) && !empty($sc) && !empty($ipconv)){
				//cek data apakah ada 
				$arrData=array();
				$int_data=-1;
				if (file_exists($mytext)){			
					$fh = @fopen($mytext, 'r');
					$thefile = @fread($fh, @filesize($mytext));
					@fclose($fh);
						
					if(!empty($thefile)){
						$thislines=@explode("\n", $thefile);		
						$thisline=count($thislines);
					}
					for($w=0;$w<$thisline;$w++){
						if(!empty($thislines[$w])){
							$data_txt=@explode(",",$thislines[$w]);
							$nomor=$data_txt[0];
							$ipadd=$data_txt[1];
							$prt=$data_txt[2];
							$mod=$data_txt[3];
							$name=$data_txt[4];
							$waktu=$data_txt[5];
							$bis=$data_txt[6];
							$type=$data_txt[7];
							$OK=0;
							if(strtolower($sc)!= strtolower(trim($type))){
								$OK=1;
							}else {
								
								if($mc!=trim($nomor)){
									$OK=1;
									
								}
							}
							
							if($OK==1){
								$int_data++;
								$arrData[$int_data]=$thislines[$w];
								
							}
						}
						
					}//end for
				}//end if
			//var_dump($arrData);exit;
				$jumlah=count($arrData);
				$dtt=$mc.",".$ipconv.",".$port.",".$mode.",".$mname.",".$time.",".$dapat.",".$sc;
				$arrData[$jumlah]=$dtt;
				$DATA_ISI="";
				for($z=0;$z<count($arrData);$z++){
					if(!empty($DATA_ISI))$DATA_ISI.="\r\n";
					$DATA_ISI.=$arrData[$z];
					
				}
				
			   	$fh = fopen($mytext, "w");
			    fwrite($fh, $DATA_ISI);
			    fclose($fh);  
				getRow();
			}
				getRow();
		}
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
			//echo $theData;
			@fclose($fh);
			$max=0;
			
			if(!empty($theData)){
				$lines=@explode("\n", $theData);
				
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[$i])){
						$max++;
						$myrows[$i]=@explode(",", $lines[$i]);
						// "rows ".$myrows[$i][1];
						$myrows[$i][5]="Offline";
					}
				}
			}		
		}
	}
	
	
	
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
							//echo $thishh."  ".$thisii." ".$thisss."  ".$thismm."  ".$thisdd." ".$thisyyyy." ada bor"."</br>";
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
	
	//var_dump($myrows);
	// Type Status yaitu 1=>New, 2=>All
	for($i=0; $i < $max; $i++){
		if(trim($myrows[$i][7]) == "Reco"){	
		//echo "masuk 1";	
			if ($myrows[$i][3] == 1)
				$modee[$i] = "Server Mode";
			else if ($myrows[$i][3] == 2)
				$modee[$i] = "Client Mode";
			else
				$myrows[$i][3] = "";
		}
		if(trim($myrows[$i][7]) == "Keico"){
			//echo "masuk 2";
			if ($myrows[$i][3] == 1)
				$modee[$i] = "New";
			else if ($myrows[$i][3] == 2)
				$modee[$i] = "All";
			else
				$modee[$i] = "";
		}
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
<form action="setcontroller.php?action=change" method="post" name="frmSetc">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Controller Machine</span></p>
<p><span class="title">Setting IP Machine</span> </p>

<table width="600" border="0">
<tr>
<td><strong>Type Controller</strong></td>
<td><select name="sc" id="sc" onChange="frmSetc.submit()">
	<option value="">-------</option>
    <?php
		$arrStatus=array(1 => "Reco", "Keico");
				for($i=1; $i <= count($arrStatus); $i++){
					$ya=($sc==$arrStatus[$i])?"selected":"";
            		echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";				
				} 
	?>
</select></td>

</tr>
<?php
	if(strtolower($sc)=="reco"){
	
?>
  <tr>
  	<td><input type="radio" name="choice" value="0"<?php  if($choice==0){ echo "checked";}?> onChange="frmSetc.submit()"/> Serial &nbsp; <input type="radio" name="choice" value="1"<?php if($choice==1){ echo "checked";}?> onChange="frmSetc.submit()"/> TCP/IP   
    	
    </td>
  </tr>
  <tr>
    <td width="183" height="25"><strong>No. Machine</strong></td>
    <td><select name="mc" id="mc">
    	<option></option>
        <?php 
			for($i=1; $i <= 20; $i++){
				$ya=($i==$mc)?"selected":"";
				echo "<option value=\"$i\" $ya> $i&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			
		?>
        
    </select></td>
  </tr>  
  <tr>
  	<td width="183"><strong>Machine Name</strong></td>
    <td width="407"><input type="text" name="mname" value="<?php echo $mname;?>"/></td>
  </tr>
  <?php
	

   	if($choice==1){ 
   ?>
   <tr>
  	<td width="183"><strong>IP Converter</strong></td>
    <td>  
    <select name="ipconv" id="ipconv" onChange="frmSetc.submit()">
            <option></option>
			<?php 		
				$sql="Select * from `hr_sec`.`tbsecconverter`";
				$query=@mysql_query($sql);
				while($res=@mysql_fetch_array($query)){
					$ip=$res['ip'];
					$ya=($ipconv==$ip)?"selected":"";
					 echo "<option value=\"$ip\" $ya> $ip</option>";
				};
			?>
            </select>
      </td>
  </tr>
  
  	<?php
	} 
	 if($choice==0){
	?>
    <tr>
    <td width="183"><strong>Common Port</strong></td>
    <td><select name="port" id="port">
    	<option></option>
        <?php 
			for($k=1; $k <= 20; $k++){
				$ya=($port==$k)?"selected":"";
				echo "<option value=\"$k\" $ya> $k&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			
		?>
        
    </select></td>
    </tr>
    	<?php
	}
	?>
    <tr>
    <td width="183"><strong>Enabled</strong></td>
    <td>

    <input name='enabled' type='checkbox' value="c"  <?php if($enabled=='c') echo "checked"; ?>></td>
	<tr>
	<td width="183"><strong>Synctime</strong></td>
    <td><input name='synctime' type='checkbox' value="c"  <?php if($sync=='c') echo "checked"; ?>></td>
   
	
     <?php
		$sql1="Select * from `hr_sec`.`tbsecconverter` where `ip`='$ipconv'";
		$query=@mysql_query($sql1);
		$re=@mysql_fetch_array($query);
	?><input type="hidden" name="mode" value="<?php echo $re['mode'] ?>">
    <input type="hidden" name="port2" value="<?php echo $re['port'] ?>">
    </tr>
  	
    
  <?php
	}else if (strtolower($_POST['sc'])=='keico'){
		?>
		 <tr>
    <td width="183" height="25"><strong>No. Machine</strong></td>
    <td><select name="mc1" id="mc1">
    	<option></option>
        <?php 
			for($i=1; $i <= 20; $i++){
				$ya=($mc1==$i)?"selected":"";
				echo "<option value=\"$i\" $ya> $i&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			
		?>
        
    </select></td>
  </tr>  
  <tr>
  	<td width="183"><strong>Machine Name</strong></td>
    <td width="407"><input type="text" name="mname1" value="<?php echo $mname;?>"/></td>
  </tr>
   <tr>
  	<td width="183"><strong>IP Address</strong></td>
    <td width="407"><input type="ipconv1" name="ipconv1" value="<?php echo $ipconv;?>"/></td>
  </tr>
    <tr>
  	<td width="183"><strong>Port</strong></td>
    <td width="407"><input type="port1" name="port1" value="<?php echo $port;?>"/></td>
  </tr>
   <tr>
  	<td width="183"><strong>Collect Type</strong></td>
    <td width="407"><select name="collect" id="collect">
    <?php
	$ArrCol=array(1=>"All","New");
	for($x=1;$x<=count($ArrCol);$x++){
		$ya=($ArrCol[$x]==$collect)?"selected":"";
		echo "<option value=\"$ArrCol[$x]\" $ya>$ArrCol[$x]</option>";
		
	}
	?>
    </select></td>
  </tr>
   <tr>
    <td width="183"><strong>Enabled</strong></td>
    <td>

    <input name='enabled1' type='checkbox' value="c"  <?php if($enabled=='c') echo "checked"; ?>></td>
	</tr>
    <tr>
	<td width="183"><strong>Synctime</strong></td>
    <td><input name='synctime1' value="c" type='checkbox' <?php if($sync=='c') echo "checked"; ?>></td>
    </tr>
 <?php
	}
	
  ?>
</table>
<br />
<div style="width:600px; height:30px;">
<div style="width:400px; float:left">
&nbsp;&nbsp;
</div>
<div style="width:200px; float:left; text-align:right">
<input type="submit" name="saver" value="    Save    ">
<input type="submit" name="refreshr" value="  Refresh  ">
</div>
</div>

</div>

<div style="clear:both"></div>
<hr width="600px" color="#666666" align="left" />
<span style='color:#F00; line-height:25px;'>
&nbsp;&nbsp;
* (No. Machine, Machine Name, IP, and Port) => Can't empty if you want to process
</span>
</br></br>
<hr width="100%" color="#CCCCCC" align="left" />

<p><span class="title">List Controller</span></p>
<div id="controller">
  <table width="850" border="1" cellspacing="2" cellpadding="2">
    <tr bgcolor="#F2F9FF">
      <td width="100" align="center"><strong>Type Controller</strong></td>
      <td width="100" height="25" align="center"><strong>No. Machine</strong></td>
      <td width="200" align="center"><strong>Machine Name</strong></td>
      <td width="150" align="center"><strong>IP</strong></td>
      <td width="75" align="center"><strong>Port</strong></td>
      <td width="75" align="center"><strong>Mode</strong></td>
      <td width="75" align="center"><strong>Enable</strong></td>
      <td width="75" align="center"><strong>Sync Time</strong></td>
    </tr>
    <?php
	$mytext3="setting/setip.dat";
	if (file_exists($mytext3)){			
		$fh = @fopen($mytext3, 'r');
		$thefile = @fread($fh, @filesize($mytext3));
		@fclose($fh);
			
		if(!empty($thefile)){
			$thislines=@explode("\n", $thefile);		
			$thisline=count($thislines);
		}
		for($w=0;$w<$thisline;$w++){
			if(!empty($thislines[$w])){
				$data_txt=@explode(",",$thislines[$w]);
				$nomor=$data_txt[0];
				$ipadd=$data_txt[1];
				$prt=$data_txt[2];
				$mod=$data_txt[3];
				$name=$data_txt[4];
				$jam=$data_txt[5];
				$bis=$data_txt[6];
				$type=$data_txt[7];
				if(strtolower(trim($type))=='reco'){
					if($mod==1){
						$newmod="Server";
					}else if ($mod==2){
						$newmod="Client";
					}
				}else if (strtolower(trim($type))=='keico'){
					if($mod==1){
						$newmod="New";
					}else if ($mod==2){
						$newmod="All";
					}
				}
				if($bis==1){
					$bisa="Enable";
				}else {
					$bisa="Disable";
				}
				
				if($jam==1){
					$syn="Yes";
				}else {
					$syn="No";
				}
		
  	
  ?>
    <tr>
      <td height="25"><input name="tp<?php echo $w;?>" type="text" id="tp<?php echo $w;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $type;?>" readonly="readonly" /></td>
      <td><input name="nomor<?php echo $w;?>" type="text" id="nomor<?php echo $w;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $nomor;?>" readonly="readonly" /></td>
      <td><input name="mcname<?php echo $w;?>" type="text" id="mcname<?php echo $w;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $name;?>" readonly="readonly" /></td>
      <td><input name="ip<?php echo $w;?>" type="text" id="ip<?php echo $w;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $ipadd;?>" readonly="readonly" /></td>
      <td><input name="prt<?php echo $w;?>" type="text" id="prt<?php echo $w;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $prt;?>" readonly="readonly" /></td>
      <td><input name="mode<?php echo $w;?>" type="text" id="mode<?php echo $w;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $newmod;?>" readonly="readonly" /></td>
      <td><input name="bisa<?php echo $w;?>" type="text" id="bisa<?php echo $w;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $bisa;?>" readonly="readonly" /></td>
      <td><input name="syn<?php echo $w;?>" type="text" id="syn<?php echo $w;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $syn;?>" readonly="readonly" /></td>
    </tr>
    <?php
			}
			
		}//end for
	}
  	
  ?>
  </table>
</div>

<br /><br /><br /><br />
<hr width="100%" color="#CCCCCC" align="left" />

<p><span class="title">Machine Status</span></p>
<div id="mesinstatus">
  <table width="850" border="1" cellspacing="2" cellpadding="2">
    <tr bgcolor="#F2F9FF">
       <td width="100" align="center"><strong>Type Controller</strong></td>
      <td width="100" height="25" align="center"><strong>No. Machine</strong></td>
      <td width="200" align="center"><strong>Machine Name</strong></td>
      <td width="150" align="center"><strong>IP</strong></td>
      <td width="75" align="center"><strong>Port</strong></td>
      <td width="75" align="center"><strong>Collect Type</strong></td>
      <td width="100" align="center"><strong>Status Remote</strong></td>
      <td width="150" align="center"><strong>Date Status</strong></td>
    </tr>
    <?php
	//echo $max;
	//var_dump($myrows);
  	for ($i=0; $i < $max; $i++){
		if (trim(strtolower($myrows[$i][5])) == "offline"){
			$background="background:#FFE8EB"; 
		}else if (trim(strtolower($myrows[$i][5])) == "online"){
			$background="background:#E8ECFF"; 
		}else{
			$background="background:#FFFFFF";
		}
	
	
	
  ?>
    <tr>
      <td><input name="type2" type="text" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i][7]?>"></td>
      <td height="25"><input name="no<?php echo $i;?>2" type="text" id="no<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i][0];?>" readonly="readonly" /></td>
      <td><input name="name2<?php echo $i;?>" type="text" id="name2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i][4];?>" readonly="readonly" /></td>
      <td><input name="ip2<?php echo $i;?>" type="text" id="ip2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i][1];?>" readonly="readonly" /></td>
      <td><input name="port2<?php echo $i;?>" type="text" id="port2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i][2];?>" readonly="readonly" /></td>
      <td><input name="type2<?php echo $i;?>" type="text" id="type2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i][3];?>" readonly="readonly" /></td>
      <td><input name="status2<?php echo $i;?>" type="text" id="status2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i][5];?>" readonly="readonly" /></td>
      <td><input name="update<?php echo $i;?>" type="text" id="update<?php echo $i;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $myrows[$i][6];?>" readonly="readonly" /></td>
    </tr>
    <?php
			}
  ?>
  </table>
</div>

</form>
</body>
</html>