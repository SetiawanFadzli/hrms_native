<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Others Employee";
	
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
		$datepicker=$_POST['datepicker'];
		$about=$_POST['about'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$about2=$_POST["about2"];
		$date=$_POST["date"];
		$description=$_POST["description"];
		
		save();
	}else{		
		$date=$_GET["date"];		
		
		if(!empty($date)){
			$query="select * from `tbrctothera` where `empid`='$empid' and `dateo`='$date' ";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$about=$r['about'];
			$datepicker=$r['dateo'];
			$descr=$r['descr'];
			$weight=intval($r['weighting']);
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $datepicker;global $other;global $about;
		global $descr;global $weight;global $about2;global $description;global $date;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal; global $uri;
		 
		if(!empty($about2) || !empty($date) || !empty($description)){ 			
				save_History('`tbempotherh`','`tbrctothera`','empid',$empid);//pindahkan data lama ke history
				
			$query="UPDATE `tbrctothera` SET `updated`='$now', `username`='$keico_username', ";
			$query.="`empid`='$empid', `dateo`='$datepicker', `about`='$about', `descr`='$descr', `weighting`='$weight' ";
			$query.="where `empid`='$empid' and `about`='$about2' and `dateo`='$date' and `descr`='$description'";
			$aktif=1;
		}else{   			
			$query="INSERT INTO `tbrctothera` (`empid`, `dateo`, `about`, `descr`, `weighting`, ";
			$query.="`updated`, `username`) VALUES ('$empid', '$datepicker', '$about', '$descr', $weight, ";
			$query.="'$now', '$keico_username')";
			$aktif=0;
  		}
		
  		$hasil=sql_query($query); 
  		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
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
	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 7));}
?>
<html>
	<head>
		<title>Recruitment -> Log Others Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
			
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
			}
			
			function tanyasave(){
				var empid=document.getElementById("empid").value.replace(" ","");
				var about = document.getElementById("about").value;
				var datepicker = document.getElementById("datepicker").value;
				var descr = document.getElementById("descr").value;
				var edit = "<a href='?menu=tbrctrslta.php&id=" + empid + "&date=" + datepicker + "&date=" + datepicker + "' id='link_edit111'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&about=" + about + "&date=" + datepicker + "&descr=" + descr + "', 'other')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && about.replace(" ","")!="" && descr.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Others").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + about + "</td><td class='fieldvalue'>" + datepicker + "</td><td class='fieldvalue'>" + descr + "</td></tr>";
						return cekDate("datepicker");
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(about==""){
						document.getElementById("about").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("about").setAttribute("style","1px solid #CCC");
					}
					
					if(descr==""){
						document.getElementById("descr").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("descr").setAttribute("style","1px solid #CCC");
					}
					return false;
				}
			}
			
			
		</script>
	</head>
	<!--FORM================================================================================================================-->
	<body>
		<p class="title_top_content">Employee Others Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctothera.php">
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
						<td height="30" colspan="2" class="title_in_box2">Other Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="109" height="27"><strong>About</strong></td>
						<td width="727">
							<input name="about" type="text" id="about" onKeyPress="return StringNSpace(event)" value="<?php echo $about; ?>" size="45"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="about2" id="about2" value="<?php echo $about2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
							<input type="hidden" name="date" id="date" value="<?php echo $date; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top" scope="row"><strong>Description</strong></td>
						<td>
							<textarea name="descr" cols="35" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="description" id="description" value="<?php echo $description; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" scope="row"><strong>Weighting</strong></td>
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
						<th height="5" class="asADS" scope="row"></th>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Require</span>
						</td>
					</tr>
					<tr>
						<th height="5" class="asADS" scope="row"></th>
					</tr>
				</table>
			</div>
		</form>
	</body>
	<!--END FORM=========================================================================================================================-->
</html>