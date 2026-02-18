<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbtholsenda.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Send Holiday";
	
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
		header("location:".$_SERVER["PHP_SELF"]."?menu=umfinish.php&action=holidaysend");
		exit;
	}
	
	if (file_exists("setting/um.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umwait.php&action=holidaysend");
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
	
	if($_POST["send"]){
		$mytext="setting/um.dat";
		
		for($i=1; $i <= $_POST["max"]; $i++){	
			for($j=1; $j <= $_POST["num"]; $j++){	
				if ($_POST["chk".$i]=="on"){
					if(!empty($thisData)) $thisData.="\n";
					$thisData.="holiday,".$_POST["no".$i].",".$_POST["ip".$i].",".$_POST["hol".$j].",".$_POST["ctrl".$i];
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
			
			echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=umwait.php&action=holidaysend';</script>";
		}else{
			echo "<script language='javascript'>alert('No data or machine not selected..');</script>";
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> TimeZone</title>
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
  <hr width="500px" color="#666666" align="left" />
  <p><span class="title">Holiday Management</span>
    <?php		
	  	$query="select * from `tbtholidaya` order by `holidaydate` asc";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
	?>
    <br />
    <br />
  </p>
	<?php
		if($num > 0){
	?>
	<table width="935" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="935" border="0" cellpadding="1" cellspacing="0">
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
							<table width="935" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td class="fieldlisth" width="135"><strong>Date</strong></td>
										<td class="fieldlisth"><strong>Description</strong></td>
									</tr>
									<?php
												$n=0;
												
												while($r=sql_fetch_array($mysql)){
													$calculation=(intval($r['calculation']) == 0)?1:intval($r['calculation']);
													
													for ($i=1;$i<=$calculation;$i++){
														$n++;
														$value=strtotime($r['holidaydate']) + (($i - 1) * 86400);
														$date=date("d-m-Y", $value);
											?>
														<tr onMouseOver="this.style.cursor='pointer'">
															<td height="27" style="padding-left:10px;" class="fieldvalue"><?php echo date("d F Y", $value);?><input name="hol<?php echo $n;?>" type="hidden" value="<?php echo $date;?>"></td>
															<td style="padding-left:10px;" class="fieldvalue"><?php echo $r['descr'];?></td>
														</tr>
											<?php
													}
												}
											?>
											
								</tbody>
							</table>
						</div>
					</td>
				</tr>
			</tbody>
		</table>
	<?php
		}
	?><input name="num" type="hidden" value="<?php echo $n;?>">
  <p><strong>Management Console :</strong></p>
  <div style="height:40px; vertical-align:top">
    <input name="send" type="submit" class="button_add" value="Send">
  </div>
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