<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Courses/Training/Seminar Employee";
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
		$courses=$_POST['courses'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST["datepicker2"];
		$type=$_POST['type'];
		$place=$_POST['place'];
		$organizer=$_POST['organizer'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weight']);
		$score=$_POST['score'];
		$courses2=$_POST['courses2'];
		$date1=$_POST['date1'];
		$date2=$_POST["date2"];
		$place2=$_POST['place2'];
		$organizer2=$_POST['organizer2'];
		
		$namaLembaga=$_POST['namaLembaga'];
		$namaLembaga2=$_POST['namaLembaga2'];
		$durasi=$_POST['durasi'];
		$level=$_POST['level'];
		$biaya=$_POST['biaya'];
		$certificate=$_POST['certificate'];
		
		save();
	}else{
		$courses2 = $_GET['topic'];
		$date1 = $_GET['date1'];
		$date2 = $_GET['date2'];	
		
		if(!empty($courses2) || !empty($date1) || !empty($date2)){
			$query="select * from `tbrcttraininga` where `empid`='$empid' and `datefr`='$date1' and ";
			$query.="`datetl`='$date2' and `topic`='$courses2' ";
			
			//convert_query($query);
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			if($r){
				$courses=$r['topic'];
				$datepicker=$r['datefr'];
				$datepicker2=$r['datetl'];
				$type=$r['typetra'];
				$place=$r['address'];
				$organizer=$r['provider'];
				$descr=$r['descr'];
				$weight=intval($r['weighting']);
				$score=$r['score'];
				$namaLembaga=$r['namaLembaga'];
				$namaLembaga2=$r['namaLembaga'];
				$durasi=$r['durasi'];
				$level=$r['level'];
				$biaya=$r['dibiayaiOleh'];
				$certificate=$r['certificate'];
				
			}
		}
	}

	function save() {
	  	global $keico_username;global $now;global $empid;global $name;global $datepicker;global $datepicker2;global $place;
		global $organizer;global $courses;global $date1;global $date2;global $place2;global $organizer2;global $courses2;
		global $descr;global $msg;global $weight;global $score;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $type; global $empid; global $namaLembaga; global $durasi; global $level; global $biaya;global $namaLembaga2;
		global $certificate;
		
		if(!empty($organizer2) || !empty($courses2) || !empty($place2) || !empty($date1) || !empty($date2)){			
			$query="UPDATE `tbrcttraininga` SET `empid`='$empid',`topic`='$courses',`datefr`='$date1',`datetl`='$date2',`namaLembaga`='$namaLembaga',`durasi`='$durasi',`level`='$level',`dibiayaiOleh`='$biaya', `certificate`='$certificate' where `empid`='$empid' and ";
			$query.="`namaLembaga`='$namaLembaga2' and `topic`='$courses2'";
			$aktif=1;			
		}else{  		
			$query="INSERT INTO `tbrcttraininga` (`empid`,`topic`,`namaLembaga`,`durasi`,`level`,`dibiayaiOleh`,`datefr`,`datetl`, `updated`,`username`, `certificate`) VALUES 
			('$empid','$courses','$namaLembaga','$durasi','$level','$biaya','$datepicker','$datepicker2', '$now','$keico_username', '$certificate')"; 
			$aktif=0; 			
		}
		
	 	$hasil=sql_query($query)or die(sql_error());    
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}
				
				echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
						</script>";
						
				echo "<script language='javascript'>alert('Save process success..');window.location='recruitment.php?menu=tbrctpersinfa.php&id_emp=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
  
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 8));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y") - 8));}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Courses / Training / Seminars</title>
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
				if(document.getElementById(varID).value > document.getElementById(varID2).value){
					alert('Cek date from and date until..'); 
					return false;
				}
			}
			
			function tanyasave(){
				var empid = document.getElementById("empid").value.replace(" ","");
				var topTra = document.getElementById("courses").value;
				var proTra = document.getElementById("organizer").value;
				var descTra = $('#place').val();
				var type = document.getElementById("type").value;
				var dateTra1 = document.getElementById("datepicker").value;
				var dateTra2 = document.getElementById("datepicker2").value;
				var dateTra = dateTra1 + " S/D " + dateTra2;
				var edit = "<a href='?menu=tbrcttraininga.php&id=" + empid + "&topic=" + topTra + "&date1=" + dateTra1 + "&date2=" + dateTra2 + "' id='link_edit41'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet="<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&topic=" + topTra + "&provider=" + proTra + "&address=" + descTra + "&date1=" + dateTra1 + "&date2=" + dateTra2 + "', 'training')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (topTra.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Training").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + topTra + "</td><td class='fieldvalue'>" + proTra + "</td><td class='fieldvalue'>" + descTra + "</td><td class='fieldvalue'>" + dateTra + "</td></tr>";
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
					
					if(topTra==""){
						document.getElementById("courses").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("courses").setAttribute("style","1px solid #CCC");
					}
					
					if(dateTra1==""){
						document.getElementById("datepicker").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker").setAttribute("style","1px solid #CCC");
					}
					
					if(dateTra2==""){
						document.getElementById("datepicker2").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("datepicker2").setAttribute("style","1px solid #CCC");
					}
					
					if(type==""){
						document.getElementById("type").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("type").setAttribute("style","1px solid #CCC");
					}
					
					if(descTra==""){
						document.getElementById("place").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("place").setAttribute("style","1px solid #CCC");
					}
					
					if(proTra==""){
						document.getElementById("organizer").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("organizer").setAttribute("style","1px solid #CCC");
					}
					
					return false;
				}
			}
			
		</script>
	</head>
	<!--FORM============================================================================================================================================-->
	<body>
		<p class="title_top_content">Applicant Courses / Training / Seminars Log</p>
		<form action="recruitment.php?menu=tbrcttraininga.php" method="POST" name="frmTable" onsubmit="return tanyasave();">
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
						<td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
						<td width="161">&nbsp;</td>
						<td width="270">&nbsp;</td>
					</tr>
					<tr>
						<td scope="row"><strong>Full Name</strong></td>
						<td width="270"><input name="fullname" id="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
						<td scope="row">&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box2">Training Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Topic</strong></td>
						<td width="713">
							<input name="courses" type="text" id="courses" size="30" value="<?php echo $courses;?>" onKeyPress="return NotCharSpecial(event)" />
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="courses2" id="courses2" value="<?php echo $courses2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Institution Name</strong></td>
						<td width="713">
							<input name="namaLembaga" type="text" id="namaLembaga" size="30" value="<?php echo $namaLembaga;?>"/>
							<input type="hidden" name="namaLembaga2" id="namaLembaga2" value="<?php echo $namaLembaga2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Duration</strong></td>
						<td width="713">
							<input name="durasi" type="text" id="durasi" size="30" value="<?php echo $durasi;?>"/>
						</td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Level</strong></td>
						<td width="713">
							<input name="level" type="text" id="level" size="2" value="<?php echo $level;?>"/>
						</td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>financed by</strong></td>
						<td width="713">
							<input name="biaya" type="text" id="biaya" size="30" value="<?php echo $biaya;?>"/>
						</td>
					</tr>
					
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
							<input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
							<input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
						</td>
					</tr>
					<tr style="display:none;">
						<td height="27"><strong>Type Training</strong></td>
						<td>
							<span style="padding:0">
								<select name="type" id="type">
									<option value=""> ===Select One=== </option>
									<?php
										$query="select * from `hr_tra`.`tbtratypea`";
										$mysql=sql_query($query);
										
											while($r=sql_fetch_array($mysql)){				
												$ya=(strtolower($r['trainingid'])==strtolower($type))?"selected":"";
												echo "<option value='".$r['trainingid']."' $ya> ".$r['trainingname']."</option>";
											}
									?>
							  </select>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</span>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Certificate</strong></td>
						<td>
							<input type="checkbox" name="certificate" id="certificate" value="1"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr style="display:none;">
						<td valign="top"><strong>Place</strong></td>
						<td>
							<textarea name="place" cols="35" rows="3" id="place" onKeyPress="return NotCharSpecial(event)"><?php echo $place;?></textarea>
							<input type="hidden" name="place2" id="place2" value="<?php echo $place2; ?>"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr style="display:none;">
						<td height="27" valign="middle"><strong>Organizer</strong></td>
						<td>
							<input name="organizer" type="text" id="organizer" size="35" value="<?php echo $organizer;?>" onKeyPress="return NotCharSpecial(event)" />
							<input type="hidden" name="organizer2" id="organizer2" value="<?php echo $organizer2; ?>"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr style="display:none;">
						<td valign="top"><strong>Description</strong></td>
						<td>
							<textarea name="descr" id="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
						</td>
					</tr>
					<tr style="display:none;">
						<td height="27"><strong>Score</strong></td>
						<td><input name="score" type="text" value="<?php echo $score;?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/></td>
					</tr>
					<tr style="display:none;">
						<td height="27"><strong>Weighting</strong></td>
						<td>
							<select name="weight">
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
	<!--END FORM ===================================================================================================================-->
</html>