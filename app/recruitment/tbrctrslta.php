<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Test Result Employee";
	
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
	
	if ($_POST["save"]){
		$empid=$_POST['empid'];
		$applayfor=$_POST['applayfor'];
		$datepicker=$_POST['datepicker'];
		$iqtest=intval($_POST['iqtest']);
		$technicaltest=intval($_POST['technicaltest']);
		$personality=intval($_POST['personality']);
		$characteristic=intval($_POST['characteristic']);
		$finalresult=intval($_POST['finalresult']);
		$weight=intval($_POST['weighting2']);
		$applayfor2=$_POST['applayfor2'];
		$date1=$_POST['date1'];
		$iqtest2=intval($_POST['iqtest2']);
		$technicaltest2=intval($_POST['technicaltest2']);
		$personality2=intval($_POST['personality2']);
		$characteristic2=intval($_POST['characteristic2']);
		
		save();
	}else{
		$applayfor2=$_GET['test'];
		$date1=$_GET['date'];
		$iqtest2=$_GET['iq'];
		$technicaltest2=$_GET['technical'];
		$personality2=$_GET['personality'];
		$characteristic2=$_GET['characteristic'];
		
		if(!empty($applayfor2) || !empty($date1) || !empty($iqtest2) || !empty($technicaltest2) || !empty($personality2) || 
		   !empty($characteristic2)){
			$query="SELECT * FROM `tbrctrecrslta` WHERE `empid`='$empid' AND `applayfor`='$applayfor2' AND ";
			$query.="`daterecr`='$date1' AND `iqtest`='$iqtest2' AND `technicaltest`='$technicaltest2' AND ";
			$query.="`personality`='$personality2' AND `varcharacteristic`='$characteristic2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$applayfor=$r['applayfor'];
				$datepicker=$r['datepicker'];
				$iqtest=intval($r['iqtest']);
				$technicaltest=intval($r['technicaltest']);
				$personality=intval($r['personality']);
				$characteristic=intval($r['characteristic']);
				$finalresult=intval($r['finalresult']);
				$weight=intval($r['weighting']);
			}
		}
	}
           
	function save() {
	  	global $keico_username;global $now;global $msg;global $empid;global $applayfor;global $datepicker;global $iqtest;
		global $technicaltest;global $personality;global $characteristic;global $applayfor2;global $date1;global $iqtest2;
		global $technicaltest2;global $personality2;global $characteristic2;global $finalresult;global $weight;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $uri;
	
	 	if(!empty($applayfor2) || !empty($date1) || !empty($iqtest2) || !empty($technicaltest2) || !empty($personality2) || 
		   !empty($characteristic2)){			
				save_History('`tbemprecrslth`','`tbrctrecrslta`','empid',$empid);//pindahkan data lama ke history
				
				$query="UPDATE `tbrctrecrslta` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`applayfor`='$applayfor', `daterecr`='$datepicker', `iqtest`='$iqtest', `technicaltest`='$technicaltest', ";
				$query.="`personality`='$personality', `varcharacteristic`='$characteristic', `finalresult`='$finalresult',`weighting`='$weight' WHERE ";
				$query.="`empid`='$empid' AND `applayfor`='$applayfor2' AND `daterecr`='$date1' AND `iqtest`='$iqtest2' AND ";
				$query.="`technicaltest`='$technicaltest2' AND `personality`='$personality2' AND `varcharacteristic`='$characteristic2'";	
				$aktif=1;
		}else{			
				$query="INSERT INTO `tbrctrecrslta` (`empid`, `applayfor`, `daterecr`, ";
				$query.="`iqtest`, `technicaltest`, `personality`, `varcharacteristic`, `finalresult`, `weighting`, ";
				$query.="`updated`, `username`) VALUES ('$empid', '$applayfor', '$datepicker', '$iqtest', ";
				$query.="'$technicaltest', '$personality', '$characteristic', '$finalresult', $weight, '$now', ";
				$query.="'$keico_username')";   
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
		<title>Recruitment -> Log Test Result Employee</title>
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
				var applayfor = document.getElementById("applayfor").value;
				var datepicker = document.getElementById("datepicker").value;
				var iqtest = document.getElementById("iqtest").value;
				var technicaltest = document.getElementById("technicaltest").value;
				var personality = document.getElementById("personality").value;
				var characteristic = document.getElementById("characteristic").value;
				var edit = "<a href='?menu=tbrctrslta.php&id=" + empid + "&test=" + applayfor + "&date=" + datepicker + "&iq=" + iqtest + "&technical=" + technicaltest + "&personality=" + personality + "&characteristic=" + characteristic + "' id='link_edit101'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&test=" + applayfor + "&date=" + datepicker + "&iq=" + iqtest + "&technical=" + technicaltest + "&personality=" + personality + "&characteristic=" + characteristic + "', 'test')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && applayfor.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("testResult").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + applayfor + "</td><td class='fieldvalue'>" + datepicker + "</td><td class='fieldvalue'>" + iqtest + "</td><td class='fieldvalue'>" + technicaltest + "</td><td class='fieldvalue'>" + personality + "</td><td class='fieldvalue'>" + characteristic + "</td></tr>";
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
					
					if(applayfor==""){
						document.getElementById("applayfor").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("applayfor").setAttribute("style","1px solid #CCC");
					}
					
					return false;
				}
			}
		</script>
	</head>
	<!--FORM======================================================================================================-->
	<body>
		<p class="title_top_content">Employee Test Result Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctrslta.php">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Employee Information</td>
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
						<td height="30" colspan="4" class="title_in_box1"><strong>Test Result Information</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Apply For</strong></td>
						<td width="270">
							<input name="applayfor" type="text" id="applayfor" onKeyPress="return NotCharSpecial(event)" value="<?php echo $applayfor; ?>" size="30"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="applayfor2" value="<?php echo $applayfor2; ?>"/>
						</td>
						<td width="161"><strong>Date</strong></td>
						<td width="270">
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							<input type="hidden" name="date1" value="<?php echo $date1; ?>"/>
						</td>
					</tr>
					<tr>
						<td colspan="4" valign="top" height="7"></td>
					</tr>
					<tr>
						<td valign="top"><strong>IQ</strong></td>
						<td>
							<input name="iqtest" id="iqtest" type="text" value="<?php echo $iqtest; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="iqtest2" value="<?php echo $iqtest2; ?>"/>
						</td>
						<td>
							<strong>Characteristic</strong>
						</td>
						<td>
							<input name="characteristic" id='characteristic' type="text" value="<?php echo $characteristic; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="characteristic2" value="<?php echo $characteristic2; ?>"/>
						</td>
					</tr>
				  <tr>
					<td valign="top"><strong>Technical</strong></td>
					<td>
					<input name="technicaltest" id="technicaltest" type="text" value="<?php echo $technicaltest; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
					<input type="hidden" name="technicaltest2" value="<?php echo $technicaltest2; ?>"/>
					</td>
					<td><strong>Final Result</strong></td>
					<td>
					<input name="finalresult" type="text" value="<?php echo $finalresult; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
					</td>
				  </tr>
				  <tr>
					<td valign="top"><strong>Personality</strong></td>
					<td>
					<input name="personality" id="personality" type="text" value="<?php echo $personality; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
					<input type="hidden" name="personality2" value="<?php echo $personality2; ?>"/>
					</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td colspan="4" valign="top" height="7"></td>
				  </tr>
				  <tr>
					<td valign="top"><strong>Weighting</strong></td>
					<td>
					<select name="weighting2">
					<option value=""></option>
					<?php
						for ($i=1;$i<=4;$i++){
							if($i==$weight){$ya="selected";}else{$ya="";}
					?>
					<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
					<?php
						}
					?>
					</select>
					</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td height="5" colspan="4"></td>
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
			  <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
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
</html>
