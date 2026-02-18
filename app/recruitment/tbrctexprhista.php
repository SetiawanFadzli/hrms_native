<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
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
		$company2=$_POST['company2'];
		$address=$_POST['address'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$lastposition=$_POST['lastposition'];
		//$firstposition=$_POST['firstpositio'];
		$lastsalary=$_POST['lastsalary'];
		$reason=$_POST['reason'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$company3=$_POST['company3'];
		$address2=$_POST['address2'];
		$date1=$_POST['date1'];
		$date2=$_POST['date2'];
		$lastposition2=$_POST['lastposition2'];
		$firstPosition=$_POST['firstposition'];
		$workDescr=$_POST['workDescr'];
		$namaAtasan=$_POST['namaAtasan'];
		$posAtasan=$_POST['posAtasan'];
		$jumBawah=$_POST['jumBawah'];
		$firstsalary=$_POST['firstsalary'];
		
		save();
	}else{		
		$date1=$_GET['date1'];
		$date2=$_GET['date2'];		
		
		if(!empty($date1) || !empty($date2) ){
			$query="SELECT * FROM `tbrctexprhista` WHERE `empid`='$empid' AND `datefr`='$date1' AND `datetl`='$date2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$company2=$r['company'];
				$company3=$r['company'];
				$address=$r['address'];
				$address2=$r['address'];
				$datepicker=$r['datefr'];
				$datepicker2=$r['datetl'];
				$lastposition=$r['lastposition'];
				$lastposition2=$r['lastposition'];
				$lastsalary=decrypt($r['lastsalary']);
				$reason=$r['reason'];
				$descr=$r['descr'];
				$weight=intval($r['weighting']);
				$firstPosition=$r['jabatanTerakhir'];
				$workDescr=$r['uraianPekerjaan'];
				$namaAtasan=$r['namaAtasan'];
				$posAtasan=$r['jabatan'];
				$jumBawah=$r['jumlahBawahan'];
				$firstsalary=decrypt($r['gajiMasuk']);				
				//echo $firstsalary;
			}
		}
	}
	
	function save() {
	  	global $keico_username;global $now;global $msg;global $empid;global $company2;global $address;
		global $datepicker;global $datepicker2;global $er2;global $lastposition;global $company3;global $address2;
		global $date1;global $date2;global $lastposition2;global $lastsalary;global $reason;global $descr;
		global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal; global $empid;
		global $uri;global $firstPosition; global $workDescr; global $namaAtasan; global $jumBawah; global $firstsalary;global $posAtasan; 
		
		$amount="";
		$amounts=explode(",", $lastsalary);
		
		for($i=0;$i<count($amounts);$i++){
			$amount.=$amounts[$i];
		}
		
		$lastsalary=encrypt($amount);
		
		$firstsalary=encrypt($firstsalary);
		
	  	if(!empty($date1) || !empty($date2) || !empty($company3) || !empty($address2) || !empty($lastposition2)){			
			$query="UPDATE `tbrctexprhista` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
					`company`='$company2', `address`='$address', `datefr`='$datepicker', `datetl`='$datepicker2', 
					`lastposition`='$lastposition', `lastsalary`='$lastsalary', `reason`='$reason', `descr`='$descr', 
					`weighting`='$weight', `firstposition`='$firstPosition', `uraianPekerjaan`='$workDescr', `namaAtasan`='$namaAtasan', `jabatan`='$posAtasan', `jumlahBawahan`='$jumBawah', `gajiMasuk`='$firstsalary'
					WHERE `empid`='$empid' AND `datefr`='$date1' AND `datetl`='$date2' AND 
					`company`='$company3' AND `address`='$address2' AND `lastposition`='$lastposition2'";	
			$aktif=1;		
	  	}else{			
			$query="INSERT INTO `tbrctexprhista` (`empid`, `company`, `address`, `datefr`, `datetl`, `lastposition`, 
					`lastsalary`, `reason`, `descr`, `weighting`, `updated`, `username`,`uraianPekerjaan`,`namaAtasan`,`jabatan`,`jumlahBawahan`,`gajiMasuk`,`firstposition`) VALUES ('$empid', '$company2', 
					'$address', '$datepicker', '$datepicker2', '$lastposition', '$lastsalary', '$reason','$descr', 
					'$weight', '$now','$keico_username','$workDescr','$namaAtasan','$posAtasan','$jumBawah','$firstsalary','$firstPosition')";   
			$aktif=0;			
	  	}
		//echo $query;exit;
		$lastsalary=@number_format(floatval($amount), 0 , ".", ",");
		$hasil=sql_query($query);
	  	
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}
				
				echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
						</script>";
						
				echo "<script language='javascript'>
						alert('Save process success..');
						window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$empid';
					  </script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 8));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 7));}
?>
<html>
	<head>
		<title>Recruitment -> Log Experience Employee</title>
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
				var company2 = document.getElementById("company2").value;
				var address = $('#address').val();
				var datepicker = document.getElementById("datepicker").value;
				var datepicker2 = document.getElementById("datepicker2").value;
				var date = datepicker + " S/D " + datepicker2;
				var lastposition = document.getElementById("lastposition").value;
				var lastsalary = document.getElementById("lastsalary").value;
				var reason = $('#reason').val();
				var edit = "<a href='?menu=tbrctexprhista.php&id=" + empid + "&date1=" + datepicker + "&date2=" + datepicker2 + "' id='link_edit81'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&company=" + company2 + "&address=" + address + "&date1=" + datepicker + "&date2=" + datepicker2 + "&lastposition=" + lastposition + "', 'experience')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && company2.replace(" ","")!="" && datepicker.replace(" ","")!="" && datepicker2.replace(" ","")!="" && address.replace(" ","")!="" && lastposition.replace(" ","")!="" && lastsalary.replace(" ","")!="" && reason.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Experience").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + company2 + "</td><td class='fieldvalue'>" + address + "</td><td class='fieldvalue'>" + date + "</td><td class='fieldvalue'>" + lastposition + "</td></tr>";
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
					
					if(company2==""){
						document.getElementById("company2").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("company2").setAttribute("style","1px solid #CCC");
					}
					
					if(address==""){
						document.getElementById("address").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("address").setAttribute("style","1px solid #CCC");
					}
					
					if(datepicker==""){
						document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker").setAttribute("style","1px solid #CCC");
					}
					
					if(datepicker2==""){
						document.getElementById("datepicker2").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker2").setAttribute("style","1px solid #CCC");
					}
					
					if(lastposition==""){
						document.getElementById("lastposition").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("lastposition").setAttribute("style","1px solid #CCC");
					}
					
					if(lastsalary==""){
						document.getElementById("lastsalary").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("lastsalary").setAttribute("style","1px solid #CCC");
					}
					
					if(reason==""){
						document.getElementById("reason").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("reason").setAttribute("style","1px solid #CCC");
					}
					
					return false;
				}
			}
		</script>
	</head>
	<!--FORM===================================================================================================================-->
	<body>
		<p class="title_top_content">Employee Work Experience Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctexprhista.php" onsubmit="return tanyasave()">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Employee Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Emp ID</strong></td>
						<td width="270"><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="30" <?php echo $property;?>/></td>
						<td width="161">&nbsp;</td>
						<td width="270">&nbsp;</td>
					</tr>
					<tr>
						<td scope="row"><strong>Full Name</strong></td>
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
						<td height="30" colspan="2" class="title_in_box2">Education Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123"><strong>Company</strong></td>
						<td width="713">
							<input name="company2" type="text" id="company2" onKeyPress="return NotCharSpecial(event)" value="<?php echo $company2; ?>" size="35"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="company3" id="company3" value="<?php echo $company3; ?>"/>
						</td>
					</tr>
					<tr>
						<td><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
							<input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Address</strong></td>
						<td>
							<textarea name="address" id="address" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $address;?></textarea>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="address2" id="address2" value="<?php echo $address2; ?>"/>
						</td>
					</tr>
					<tr>
						<td><strong>First Position</strong></td>
						<td>
							<input name="firstposition" id="firstposition" type="text" value="<?php echo $firstposition; ?>" maxlength="32" size="32" onKeyPress="return NotCharSpecial(event)">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="firstposition" id="firstposition" value="<?php echo $firstposition; ?>"/>
						</td>
					</tr>

					<tr>
						<td><strong>Last Position</strong></td>
						<td>
							<input name="lastposition" id="lastposition" type="text" value="<?php echo $lastposition; ?>" maxlength="32" size="32" onKeyPress="return NotCharSpecial(event)">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="lastposition2" id="lastposition2" value="<?php echo $lastposition2; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top">
							<strong>Work Description</strong>
						</td>
						<td>
							<textarea name="workDescr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $workDescr; ?></textarea>
						</td>
					</tr>					
					<tr>
						<td valign="top">
							<strong>Nama Atasan</strong>
						</td>
						<td>
							<input name="namaAtasan" id="namaAtasan" type="text" value="<?php echo $namaAtasan; ?>" maxlength="100" size="32">
						</td>
					</tr>					
					<tr>
						<td valign="top">
							<strong>Position</strong>
						</td>
						<td>
							<input name="posAtasan" id="posAtasan" type="text" value="<?php echo $posAtasan; ?>" maxlength="100" size="32">
						</td>
					</tr>					
					<tr>
						<td valign="top">
							<strong>Jumlah Bawahan</strong>
						</td>
						<td>
							<input name="jumBawah" id="jumBawah" type="text" value="<?php echo $jumBawah; ?>" maxlength="10" size="5" onKeyPress="return CurrencyValue(event)">
						</td>
					</tr>					
					<tr>
						<td><strong>First Salary</strong></td>
						<td>
							<input name="firstsalary" id="firstsalary" type="text" value="<?php echo $firstsalary; ?>" maxlength="32" size="32" onKeyPress="return CurrencyValue(event)">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							&nbsp;&nbsp;(Rp, Rupiah)
						</td>
					</tr>					
					<tr>
						<td><strong>Last Salary</strong></td>
						<td>
							<input name="lastsalary" id="lastsalary" type="text" value="<?php echo $lastsalary; ?>" maxlength="32" size="32" onKeyPress="return CurrencyValue(event)">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							&nbsp;&nbsp;(Rp, Rupiah)
						</td>
					</tr>
					<tr>
						<td valign="top">
							<strong>Resign Reason</strong>
						</td>
						<td>
							<textarea name="reason" id="reason" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $reason; ?></textarea>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td valign="top">
							<strong>Description</strong>
						</td>
						<td>
							<textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
					</tr>
					<tr>
						<td><strong>Weighting</strong></td>
						<td>
							<select name="weighting">
								<option value=""></option>
								<?php
									for ($i=-4;$i<=4;$i++){
										if($i!=0){
											if($i==$weight){$ya="selected";}else{$ya="";}
								?>
								<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
								<?php
										}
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
							<input type="submit" name="save" class="button_add" value="Save" >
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
	<!--END FORM===================================================================================================================-->
</html>