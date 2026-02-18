<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Education Applicant";
	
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
		$eduid=$_POST['eduid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST["datepicker2"];
		$placee=$_POST['placee'];
		$schooln=$_POST['schooln'];
		$descr=$_POST['descr'];
		$certificate=($_POST['certificate']=="No")?"u":"c";

		$weight=intval($_POST['weighting']);
		$eduid2=$_POST['eduid2'];
		$date1=$_POST['date1'];
		$date2=$_POST["date2"];
		$placee2=$_POST['placee2'];
		$schooln2=$_POST['schooln2'];
		$fakultas=$_POST['fakultas'];
		$jurusan=$_POST['jurusan'];
		
		save();
	}else{
		$eduid2=$_GET['education'];		
		$length=strlen($eduid2) - 1;
		$date1=$_GET['date1'];
		$date2=$_GET["date2"];
		
		if(!empty($date1) || !empty($date2) || !empty($eduid2) ){
			$query="SELECT * FROM `tbrcteducationa` WHERE `empid`='$empid' AND `eduid`='$eduid2' 
					AND `datefr`='$date1' AND `datetl`='$date2' ";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$eduid=$r['eduid'];
				$datepicker=$r['datefr'];
				$datepicker2=$r['datetl'];
				$placee=$r['placee'];
				$placee2=$r['placee'];
				$schooln=$r['schooln'];
				$descr=$r['descr'];
				$certificate=$r['certificate'];
				$weight=intval($r['weighting']);
				$fakultas=$r['fakultas'];
				$jurusan=$r['jurusan'];
				$schooln2=$r['schooln'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $eduid;global $datepicker;global $datepicker2;
		global $placee;global $schooln;global $eduid2;global $date1;global $date2;global $placee2;global $schooln2;
		global $descr;global $certificate;global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $empid; global $eduid; global $uri; global $fakultas;global $fakultas2;global $jurusan;global $jurusan2;
		
		if(!empty($date1) || !empty($date2) || !empty($eduid2) || !empty($placee2) || !empty($schooln2)){			
				$query="UPDATE `tbrcteducationa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
						`eduid`='$eduid', `datefr`='$datepicker', `datetl`='$datepicker2', `certificate`='$certificate', 
						`placee`='$placee', `schooln`='$schooln', `descr`='$descr', `weighting`='$weight', `fakultas`='$fakultas', `jurusan`='$jurusan' WHERE `empid`=
						'$empid' AND `eduid`='$eduid2' AND `datefr`='$date1' AND `datetl`='$date2' AND `placee`='$placee2' 
						AND `schooln`='$schooln2'";	
				$aktif=1;			
		}else{			
				$query="INSERT INTO `tbrcteducationa` (`empid`, `eduid`, `certificate`, `datefr`, `datetl`, 
						`placee`, `schooln`, `descr`, `weighting`, `updated`, `username`,`fakultas`,`jurusan`) VALUES ('$empid', 
						'$eduid', '$certificate', '$datepicker', '$datepicker2', '$placee', '$schooln', '$descr', 
						$weight, '$now', '$keico_username','$fakultas','$jurusan')";
				$aktif=0;		
		}
		//echo $query;exit;
		$hasil=sql_query($query)or die(sql_error());
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$eduid);
				}
				echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
				</script>";		
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
	if($certificate=="c"){$ya1="checked";$ya2="";}else{$ya1="";$ya2="checked";}
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 8));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 5));}
?>
<html>
	<head>
		<title>Recruitment -> Log Education Employee</title>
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
				var nameEdu=document.getElementById("eduid").value;
				var dateEdu=document.getElementById("datepicker").value + "S/D" +  document.getElementById("datepicker2").value;
				var dateEdu1=document.getElementById("datepicker").value;
				var dateEdu2=document.getElementById("datepicker2").value;
				var placEdu=$('#placee').val();
				var schoolEdu=document.getElementById("schooln").value;
				var edit="<a href='?menu=tbrcteducationa.php&id=" + empid + "&education=" + nameEdu + "&date1=" + dateEdu1 + "&date2=" + dateEdu2 + "' id='link_edit31'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet="<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&education=" + nameEdu + "&date1=" + dateEdu1 + "&date2=" + dateEdu2 + "&placee=" + placEdu + "&school=" + schoolEdu + "', 'education')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && dateEdu1.replace(" ","")!="" && dateEdu2.replace(" ","")!="" && schoolEdu.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Education").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + nameEdu + "</td><td class='fieldvalue'>" + dateEdu + "</td><td class='fieldvalue'>" + placEdu + "</td><td class='fieldvalue'>" + schoolEdu + "</td></tr>";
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
					
					if(dateEdu1==""){
						document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker").setAttribute("style","1px solid #CCC");
					}
					
					if(dateEdu2==""){
						document.getElementById("datepicker2").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker2").setAttribute("style","1px solid #CCC");
					}
					
					if(schoolEdu==""){
						document.getElementById("schooln").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("schooln").setAttribute("style","1px solid #CCC");
					}
					
					return false;
				}
			}
		</script>
	</head>
	<!--FORM========================================================================================================================================================-->
	<body>
		<p class="title_top_content">Applicant Education Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrcteducationa.php" onsubmit="return tanyasave();">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Employee ID</strong></td>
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
					<tr>
						<td height="5" colspan="4"></td>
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
						<td width="123" height="27"><strong>School Level</strong></td>
						<td width="713">
							<select name="eduid" id="eduid">
								<option value=""></option>
								<?php 
									$sqlquery="SELECT * FROM `tbteducationa` order by `grade` asc";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery)){ 
										$edu=$data['eduid'].','.$data['descr'];
										$ya=(strtolower($edu) == strtolower($eduid))?"selected":"";			
										echo "<option value='$edu' $ya> $edu</option>";
									}
								?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="eduid2" id="eduid2" value="<?php echo $eduid2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
							<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
							<input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" valign="middle"><strong>School Name</strong></td>
						<td>
							<input name="schooln" type="text" id="schooln" size="35" value="<?php echo $schooln;?>" onKeyPress="return NotCharSpecial(event)" />
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="schooln2" id="schooln2" value="<?php echo $schooln2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" valign="middle"><strong>Faculty</strong></td>
						<td>
							<input name="fakultas" type="text" id="fakultas" size="35" value="<?php echo $fakultas;?>" onKeyPress="return NotCharSpecial(event)" />
							<input type="hidden" name="fakultas2" id="fakultas2" value="<?php echo $fakultas2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" valign="middle"><strong>Direction</strong></td>
						<td>
							<input name="jurusan" type="text" id="jurusan" size="35" value="<?php echo $jurusan;?>" onKeyPress="return NotCharSpecial(event)" />
							<input type="hidden" name="jurusan2" id="jurusan2" value="<?php echo $jurusan2; ?>"/>
						</td>
					</tr>
					
					<tr>
						<td valign="top"><strong>Place</strong></td>
						<td>
							<textarea name="placee" cols="35" rows="3" id="placee" onKeyPress="return NotCharSpecial(event)"><?php echo $placee;?></textarea>
							<input type="hidden" name="placee2" id="placee2" value="<?php echo $placee2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Certificate</strong></td>
						<td>
							<input name="certificate" type="radio" id="certificate" value="yes" <?php echo $ya1;?>>&nbsp;&nbsp;Yes
							&nbsp;&nbsp;&nbsp;
							<input type="radio" name="certificate" id="certificate" value="No" <?php echo $ya2;?>>&nbsp;&nbsp;No
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Description</strong></td>
						<td>
							<textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>IPK</strong></td>
						<td><input type="text" name="weighting" id="weighting" value="<?php echo $weight; ?>" style="width:50px;"/></td>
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
								&nbsp;&nbsp;&nbsp;* = Require
							</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</form>
	</body>
	<!--END FORM========================================================================================================================================================-->
</html>
