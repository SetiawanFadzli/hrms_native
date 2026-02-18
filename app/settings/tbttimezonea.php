<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbttimezonea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Time Zone";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(!is_dir("um")){
		@mkdir("um", 0700);
	}
	
	if (file_exists("um/finish.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umfinish.php&action=timezone");
		exit;
	}
	
	if (file_exists("setting/um.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umwait.php&action=timezone");
		exit;
	}
	
	$mytext="setting/setip.dat";	
	
	if (file_exists($mytext)){
		$lines=array();
		$myrows=array();
			
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					$myrows[$i]=@explode(",", $lines[$i]);
					$myrows[$i][7]=$myrows[$i][5];
					$myrows[$i][5]="Offline";
				}
			}
				
			$max=intval(count($lines) / 5);
			$max=$max * 5;
		}		
	}
	
	if($max <= 5) $max=5;
	$countlines=intval(count($lines));
	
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
								$myrows[$j][5]=$thisstatus[0];
								$myrows[$j][6]=$thisstatus[1];								
							}
							
							break;
						}
					}
				}
			}
		}		
	}	
	
	for($i=0; $i < $max; $i++){
		if ($myrows[$i][3] == 1)
			$myrows[$i][3] = "New";
		else if ($myrows[$i][3] == 2)
			$myrows[$i][3] = "All";
		else
			$myrows[$i][3] = "";
	}
	
	if($_POST["add"] || $_POST["delete"]){
		$idx=$_POST["idx"];
		$nametm=$_POST["nametm"];		
		$notes=$_POST["notes"];
		
		for($i=1;$i<=8;$i++){
			if(empty($_POST["time_from".$i])){
				$time_from[$i]="00:00";
			}else{
				$timevalues=@explode(":", $_POST["time_from".$i]);
				$timevalue1=(strlen(intval($timevalues[0])) == 1)?"0".intval($timevalues[0]):intval($timevalues[0]);
				$timevalue2=(strlen(intval($timevalues[1])) == 1)?"0".intval($timevalues[1]):intval($timevalues[1]);
				$time_from[$i]=$timevalue1.":".$timevalue2;
			}
			
			if(empty($_POST["time_end".$i])){
				$time_end[$i]="00:00";
			}else{
				$timevalues=@explode(":", $_POST["time_end".$i]);
				$timevalue1=(strlen(intval($timevalues[0])) == 1)?"0".intval($timevalues[0]):intval($timevalues[0]);
				$timevalue2=(strlen(intval($timevalues[1])) == 1)?"0".intval($timevalues[1]):intval($timevalues[1]);
				$time_end[$i]=$timevalue1.":".$timevalue2;
			}
			
			$datetime[$i]=$time_from[$i]."-".$time_end[$i];
		}
		
		$query="delete from `tbttimezonea` where `id` = '$idx' and `name` = '$nametm'";
		$hasil=sql_query($query);
		if($_POST["add"]){
			$query="insert into `tbttimezonea` (`id`, `name`, `mon`, `tue`, `wed`, `thu`, `fri`, `sat`, ";
			$query.="`sun`, `hol`, `notes`, `updated`, `username`) values ('$idx', '$nametm', '".$datetime[1]."', '";
			$query.=$datetime[2]."', '".$datetime[3]."', '".$datetime[4]."', '".$datetime[5]."', '".$datetime[6]."', '";
			$query.=$datetime[7]."', '".$datetime[8]."', '$notes', '".date("Y-m-d")."', '$keico_username')";
		}else if($_POST["delete"]){
			$idx="";
			$nametm="";		
			$notes="";
			
			for($i=1;$i<=8;$i++){
				$time_from[$i]="00:00";
				$time_end[$i]="00:00";
			}
		}
		$hasil=sql_query($query);
		if($hasil){
			if($_POST["add"]){
				echo "<script language='javascript'>alert('Time Zone has been save successfully..');</script>";
			}else if($_POST["delete"]){
				echo "<script language='javascript'>alert('Time Zone has been delete successfully..');</script>";
			}
		}else{
			echo "<script language='javascript'>alert('Time Zone save process fail..');</script>";
		}
	}else if($_POST["send"]){
		$mytext="setting/um.dat";
		
		for($i=1; $i <= $_POST["max"]; $i++){	
			if ($_POST["chk".$i]=="on"){
				$query="select * from `tbttimezonea`";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					if(!empty($thisData)) $thisData.="\n";
					$thisData.="timezone,".$_POST["no".$i].",".$_POST["ip".$i].",".$r['id'].",mon,".$r['mon'].",tue,";
					$thisData.=$r['tue'].",wed,".$r['wed'].",thu,".$r['thu'].",fri,".$r['fri'].",sat,".$r['sat'];
					$thisData.=",sun,".$r['sun'].",hol,".$r['hol'].",".$_POST["ctrl".$i];
				}
			}
		}
		
		if(!empty($thisData)){
			if(file_exists($mytext)){
				@unlink($mytext);
				echo "<script language='javascript'>alert('Management processes that are running will be terminated\\nand will start a new process..');</script>";
			}
			
			$fh = fopen($mytext, 'w');
			fwrite($fh, $thisData);
			fclose($fh);
			
			echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=umwait.php&action=timezone';</script>";
		}else{
			echo "<script language='javascript'>alert('No data or machine not selected..');</script>";
		}
	}else if(strtolower($_GET["action"]) == "select"){
		$idx=$_GET["index"];
		$nametm=$_GET["name"];
		$query="select * from `tbttimezonea` where `id` = '$idx' and `name` = '$nametm'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$mon=@explode("-", $r['mon']);
		$tue=@explode("-", $r['tue']);
		$wed=@explode("-", $r['wed']);
		$thu=@explode("-", $r['thu']);
		$fri=@explode("-", $r['fri']);
		$sat=@explode("-", $r['sat']);
		$sun=@explode("-", $r['sun']);
		$hol=@explode("-", $r['hol']);
		$time_from[1]=$mon[0];$time_from[2]=$tue[0];$time_from[3]=$wed[0];$time_from[4]=$thu[0];
		$time_from[5]=$fri[0];$time_from[6]=$sat[0];$time_from[7]=$sun[0];$time_from[8]=$hol[0];
		$time_end[1]=$mon[1];$time_end[2]=$tue[1];$time_end[3]=$wed[1];$time_end[4]=$thu[1];
		$time_end[5]=$fri[1];$time_end[6]=$sat[1];$time_end[7]=$sun[1];$time_end[8]=$hol[1];
		$notes=$r['notes'];
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> TimeZone</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function check1(){
		N=parseInt(document.getElementById("max").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = true;
		}
	}
	
	function uncheck1(){
		N=parseInt(document.getElementById("max").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = false;
		}
	}
	
	function validForm(){
		var idx=document.getElementById("idx").value.replace(" ","");
		var name=document.getElementById("nametm").value.replace(" ","");
		
		if(idx=="" || name==""){
			alert('Index or Name is empty..');
			return false;
		}
	}
</script>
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

<body id="content">
<p class="title_top_content">Time Zone Controller</p>
<form name="frmATTS" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbttimezonea.php" method="post">
  <table width="935" cellspacing="0" cellpadding="0" border="0">
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="935" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td>
											<div class="listheader">
                                            	Loop Ping : 	
                                            	<input type="text" name="loopping" id="loopping" style="width: 35px;" value="3" />
												<input type="button" name="ping" id="ping" value="PING IP Address" class="button_add" style="font-size: 10px; width: 165px;" />
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<table width="935" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr bgcolor="#F2F9FF">
										<td class="fieldlisth" width="25"><strong>Set</strong></td>
										<td class="fieldlisth" width="75"><strong>No. Machine</strong></td>
										<td class="fieldlisth" width="135"><strong>Controller</strong></td>
										<td class="fieldlisth"><strong>Machine Name</strong>
										<td class="fieldlisth" width="135"><strong>IP</strong></td></td>
										<td class="fieldlisth" width="135"><strong>Last Remote</strong></td></td>
										<td class="fieldlisth" width="55"><strong>Type</strong></td></td>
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
										
										$tp=$myrows[$i-1][7] == "i-Tech2"? "i-Tech (Color)": $myrows[$i-1][7];
									?>
									<tr style="<?php echo $background;?>">
										<td class="fieldvalue" align="center">
											<input type="checkbox" name="chk<?php echo $i;?>" id="chk<?php echo $i;?>" <?php echo $chk[$i]; if($i > $countlines) echo " style='visibility:hidden;'"; ?>>
										</td>
										<td class="fieldvalue" align="center">
											<input name="no<?php echo $i;?>" type="hidden" id="no<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][0];?>" readonly /><?php echo $myrows[$i-1][0];?>&nbsp;
										</td>
										<td class="fieldvalue" align="center">
											<input name="ctrl<?php echo $i;?>" type="hidden" id="ctrl<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][7];?>" readonly /><?php echo $tp;?>&nbsp;
										</td>
										<td class="fieldvalue" align="center">
											<input name="name<?php echo $i;?>" type="hidden" id="name<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly /><?php echo $myrows[$i-1][4];?>&nbsp;
										</td>
										<td class="fieldvalue" align="center">
											<input name="ip<?php echo $i;?>" type="hidden" id="ip<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][1];?>" readonly /><?php echo $myrows[$i-1][1];?>&nbsp;
										</td>
										<td class="fieldvalue" align="center">
											<input name="dt<?php echo $i;?>" type="hidden" id="dt<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][6];?>" readonly /><?php echo $myrows[$i-1][6];?>&nbsp;
										</td>
										<td class="fieldvalue" align="center">
											<input name="tp<?php echo $i;?>" type="hidden" id="tp<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly /><?php echo $myrows[$i-1][3];?>&nbsp;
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
  <input name="max" id="max" type="hidden" value="<?php echo $max;?>">
  <div style="height:40px;line-height:40px">
    <input name="check" type="button" value="    Check All    " onClick="check1();">  
    <input name="uncheck" type="button" value="  UnCheck All  " onClick="uncheck1();">
  </div>
  <div style='clear:both'></div>
  </div>
  <hr width="500px" color="#666666" align="left" />
  <span style="color:#F00;padding-left:10px; line-height:25px;">* Background Color Red is Offline Status, Background Color Blue Is Online Status...</span>
  <br />
  <hr width="500px" color="#666666" align="left" /><p class="title_in_box2" style="padding-left: 10px; margin-right: 10px;">Time Zone Controls</p><table width="800" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="55%" valign="top">
  <table width="300" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td width="35%" height="27"><strong>Index</strong></td>
      <td width="156"><select name="idx" id="idx" style="width:30%">
        <?php
			for($i=1;$i<=99;$i++){
				$no=substr("000", 0, 3 - strlen($i)).$i;
				$ya=($no==$idx)?"selected":"";
				echo "<option value='$no' $ya> $no</option>";	
			}
		?>
      </select></td>
    </tr>
    <tr>
      <td height="27"><strong>Name</strong></td>
      <td><input type="text" name="nametm" id="nametm" value="<?php echo $nametm;?>" style="width:100%" /></td>
    </tr>
  </table>
  <br />
  <table width="300" border="1" cellspacing="2" cellpadding="2">
    <tr bgcolor="#F2F9FF">
      <td height="27" align="center"><strong>Day</strong></td>
      <td width="25%" align="center"><strong>Start Time</strong></td>
      <td width="25%" align="center"><strong>End Time</strong></td>
    </tr>
    <?php
			$nmdays=array(1=>"Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday", "Holiday");
	  		for($i=1;$i<=8;$i++){
				if(empty($time_from[$i])) $time_from[$i]="00:00";
				if(empty($time_end[$i])) $time_end[$i]="00:00";
	  ?>
    <tr>
      <td height="27">&nbsp;&nbsp;&nbsp;<?php echo ucfirst($nmdays[$i]);?></td>
      <td><input name="time_from<?php echo $i;?>" type="text" id="time_from<?php echo $i;?>" style="width:100%; text-align:center" value="<?php echo $time_from[$i];?>" maxlength="5" /></td>
      <td><input name="time_end<?php echo $i;?>" type="text" id="time_end<?php echo $i;?>" style="width:100%; text-align:center" value="<?php echo $time_end[$i];?>" maxlength="5" /></td>
    </tr>
    <?php
			}
	  ?>
  </table>
  <br />
  <table width="300" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td width="35%" height="27" valign="top"><strong>Notes</strong></td>
      <td width="156"><textarea name="notes" rows="3" id="notes" style="width:100%"><?php echo $notes;?></textarea></td>
    </tr>
  </table>
<br />
<p><strong>Management Console :</strong></p>
  <div style="height:40px; vertical-align:top">
    <input name="add" type="submit" class="button_add" value="Add" onClick="return validForm()">
    <input name="delete" type="submit" class="button_other" value="Delete" onClick="return validForm()">
    <input name="clear" type="submit" class="button_delete" value="Clear">
    <input name="send" type="submit" class="button_other" value="Send"></div>
    </td>
    <td width="379" valign="top">
    <?php		
	  	$query="select * from `tbttimezonea` order by `id`, `name` asc";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		if($num > 0){
	?>
    <strong>Time Zone List</strong><br /><br />
    <div style="overflow:auto; max-height:430px;">
    <table width="100%" border="1" cellspacing="2" cellpadding="2">
      <tr bgcolor="#F2F9FF">
        <td width="31%" height="27" align="center"><strong>Index</strong></td>
        <td width="69%" align="center"><strong>Name</strong></td>
      </tr>
      <?php
		while($r=sql_fetch_array($mysql)){
	  ?>
      <tr onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbttimezonea.php&action=select&index=<?php echo $r['id'];?>&name=<?php echo $r['name'];?>'" onMouseOver="this.style.cursor='pointer'">
        <td height="27" style="padding-left:10px;"><?php echo $r['id'];?></td>
        <td style="padding-left:10px;"><?php echo $r['name'];?></td>
      </tr>
      <?php
		}
	  ?>
    </table>
    </div>
    <?php
		}
	?>
    </td>
  </tr>
</table>
</form>

<script>
	$(document).ready(function(e) {     	   
		$("#mark").css("height", $(document).innerHeight());
		
		$("#ping").click(function(){
			$("#mark").fadeIn(1500);
			$(".valMark").fadeIn(1500);
			
			var loop=$("#loopping").val();
			
			$.ajax({
				url: "settings.php?menu=tbtusermanagementa.php&ajax=1&ping=1&loop=" + loop,
				type: "GET",
				success: function(data){			
					$("#mark").fadeOut(1500);
					$(".valMark").fadeOut(1500);
					
					alert(data);	
				}
			});
		});
    });
</script>
<div id="mark"></div>
<div class="valMark"><span class="t1">Process Ping</span><br /><span class="t2">Please Wait!!</span></div>
<style>
	#mark{
		display: none; background: #cccccc; opacity: 0.5; height: 100%; top: 0; left: 0; position: absolute; 
		width: 100%; cursor: progress;
	}
	.valMark{
		display: none; height: 75px; background: #fff; width: 200px; position: absolute; top: 50px; left: 40%; 
		text-align:center; padding-top: 10px; cursor: progress; border: 2px solid #933;
	}
	.t1{font-size: 12px; font-weight: bold; color: #000; line-height: 30px;}
	.t2{font-size: 16px; font-weight: bold; color: #000; line-height: 30px;}
</style>
</body>
</html>