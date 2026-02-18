<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Sick Employee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$empid=$_GET['id'];
	
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}
	  
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$sicks=$_POST['sick'];
		$address=$_POST['address'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$sicks2=$_POST['sick2'];
		$address2=$_POST['address'];
		$date1=$_POST['date1'];
		$date2=$_POST['date2'];
		
		save();
	}else{
		$sicks2=$_GET['sick'];
		$length=strlen($sicks2) - 1;
		
		if(!empty($sicks2) || !empty($address2) || !empty($date1) || !empty($date2)){ 
			$query="SELECT * FROM `tbrctsicksa` WHERE `empid`='$empid' AND right(`sicks`, $length)='$sicks2' ";
			$query_sql="SELECT * FROM [hr_rct].[dbo].[tbrctsicksa] WHERE [empid] = '$empid' AND [sicks] like '%$sicks2%' ";
			$mysql=sql_query($query, $query_sql);
			
			while($r=sql_fetch_array($mysql)){
				$sicks=$r['sicks'];
				$address=$r['address'];
				$datepicker=$r['startdate'];
				$datepicker2=$r['enddate'];
				$descr=$r['descr'];
				$descr2=$r['descr'];
				$weight=intval($r['weighting']);
			}
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $sicks;global $address;global $datepicker;
		global $datepicker2;global $descr;global $sicks2;global $address2;global $date1;global $date2;global $descr2;
		global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal; global $empid; global $uri;
		

		if(!empty($sicks2) || !empty($date1) || !empty($date2)){			
				$query="UPDATE `tbrctsicksa` SET updated='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`sicks`='$sicks', `address`='$address', `startdate`='$datepicker', `enddate`='$datepicker2', ";
				$query.="`descr`='$descr', `weighting`='$weight' WHERE `empid`='$empid' AND `sicks`='$sicks' AND ";
				$query.="`startdate`='$datepicker' AND `enddate`='$datepicker2'";
				$aktif=1;			
		}else{			
				$query="INSERT INTO `tbrctsicksa` (`empid`, `sicks`, `address`, `startdate`, `enddate`, `descr`, ";
				$query.="`weighting`, `updated`, `username`) VALUES ('$empid', '$sicks', '$address', '$datepicker', ";
				$query.="'$datepicker2', '$descr', '$weight', '$now', '$keico_username')";
				$aktif=0;			
		}
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$startdate);
				}
				
				echo 	"<script>
							parent.frames.document.getElementById('cboxClose').click();
						</script>";
				
				echo 	"<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
  
  	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 8));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 10, date("Y") - 8));}
?>
<html>
	<head>
		<title>Recruitment -> Log Sick Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
				
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
			
			function cekDate(varID, varID2){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var el2= document.getElementById(varID2);
				var M= el.value.match(re);
				var M2= el2.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				if(!M2){alert('Date not valid..'); return false;}
				return compareDate("datepicker", "datepicker2");
			}
			
			function compareDate(varID, varID2){
				if(document.getElementById(varID).value >= document.getElementById(varID2).value){
					alert('Cek date from and date until..'); 
					return false;
				}
			}
			
			function tanyasave(){
				var empid=document.getElementById("empid").value.replace(" ","");
				var sick = document.getElementById("sick").value;
				var address = $('#address').val();
				var datepicker = document.getElementById("datepicker").value;
				var datepicker2 = document.getElementById("datepicker2").value;
				var date = datepicker + " S/D " + datepicker2;
				var descr = $('#descr').val();
				var edit = "<a href='?menu=tbrctsicka.php&id=" + empid + "&sick=" + sick + "' id='link_edit91'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&sick=" + sick + "&address=" + address + "&date1=" + datepicker + "&date2=" + datepicker2 + "&descr=" + descr + "', 'sick')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && sick!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Sick").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + sick + "</td><td class='fieldvalue'>" + address + "</td><td class='fieldvalue'>" + date + "</td><td class='fieldvalue'>" + descr + "</td></tr>";	
						return cekDate("datepicker", "datepicker2");
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(sick==""){
						document.getElementById("sick").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("sick").setAttribute("style","1px solid #CCC");
					}
					return false;
				}
			}
			
			
		</script>
	</head>
	<!--FORM=============================================================================================================================-->
	<body>
		<p class="title_top_content">Applicant Healhty Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctsicka.php" onsubmit="return tanyasave()">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Emp ID</strong></td>
						<td width="270"><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="30" <?php echo $property;?>/></td>
						<td width="161">&nbsp;</td>
						<td width="270">&nbsp;</td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Full Name</strong></td>
						<td width="270"><input name="fullname" id="fullname" type="text" value="<?php echo $name; ?>" size="45" <?php echo $property;?>/></td>
						<td scope="row">&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box2">Sick Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="113" height="27">
							<strong>Kind of sick</strong>
						</td>
						<td width="723">
							<span style="border:1px solid #CCCCCC; border-top:0;">
								<select name="sick" id="sick">
									<option value=""></option>
										<?php 
											$query="select * from `tbthealtha`";
											$mysql=sql_query($query);
										 
											 while($r=sql_fetch_array($mysql)){
												$comp=$r['healthid'].",".$r['descr'];
												$ya=($comp==$sicks)?"selected":"";
												echo "<option value='$comp' $ya> $comp</option>";  
											}
										?>
								</select>
							</span>        
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="sick2" id="sick2" value="<?php echo $sicks2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="113" valign="top"><strong>Address</strong></td>
						<td width="723"><textarea name="address" id="address" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $address; ?></textarea>
							<input type="hidden" name="address2" id="address2" value="<?php echo $address2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
							<input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
							<input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Description</strong></td>
						<td>
							<textarea id="descr" name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Weighting</strong></td>
						<td>
							<select name="weighting">
								<option value=""></option>
								<?php
									for ($i=1;$i<=4;$i++){
										if($i*(-1)==$weight){$ya="selected";}else{$ya="";}
								?>
										<option value="<?php echo $i*(-1);?>" <?php echo $ya;?>> <?php echo $i*(-1);?></option>
								<?php
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2">Control And Information Form</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Require</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</form>
	</body>
	<!--END FORM=======================================================================================================================-->
</html>
