<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php';
			  </script>";
		exit;
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		
		if(strtolower($position) == "director" || strtolower($position) == "general manager" || strtolower($position) == "manager representatif"){
			$division="===All Branch===";
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "manager"){
			$division=$divisions[1];
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "head department"){
			$division=$divisions[1];
			$department=$departments[1];
			$title="===All Branch===";
		}else{
			$division=$divisions[1];
			$department=$departments[1];
			$title=$titles[1];
		}
		
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}
	
	if($_POST["save"]){
		$company2=$_POST['company2'];
		$address=$_POST['address'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$lastposition=$_POST['lastposition'];
		$lastsalary=$_POST['lastsalary'];
		$reason=$_POST['reason'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$company3=$_POST['company3'];
		$address2=$_POST['address2'];
		$date1=$_POST['date1'];
		$date2=$_POST['date2'];
		$lastposition2=$_POST['lastposition2'];
		
		save();
	}else{
		$company3=$_GET['company'];
		$address2=$_GET['address'];
		$date1=$_GET['date1'];
		$date2=$_GET['date2'];
		$lastposition2=$_GET['lastposition'];
		
		if(!empty($date1) || !empty($date2) || !empty($company3) || !empty($address2) || !empty($lastposition2)){
			$query="SELECT * FROM `tbempexprhista` WHERE `empid`='$empid' AND `datefr`='$date1' AND ";
			$query.="`datetl`='$date2' AND `company`='$company3' AND `address`='$address2' AND `lastposition`='$lastposition2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$company2=$r['company'];
				$address=$r['address'];
				$datepicker=$r['datefr'];
				$datepicker2=$r['datetl'];
				$lastposition=$r['lastposition'];
				$lastsalary=$r['lastsalary'];
				$reason=$r['reason'];
				$descr=$r['descr'];
				$weight=intval($r['weighting']);
			}
		}
	}
	
	function save() {
	  	global $keico_username;global $now;global $msg;global $empid;global $company2;global $address;
		global $datepicker;global $datepicker2;global $lastposition;global $company3;global $address2;
		global $date1;global $date2;global $lastposition2;global $lastsalary;global $reason;global $descr;
		global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	
		$amount="";
		$amounts=explode(",", $lastsalary);
		
		for($i=0;$i<count($amounts);$i++){
			$amount.=$amounts[$i];
		}
		
		$lastsalary=$amount;
	  	
		if(!empty($date1) || !empty($date2) || !empty($company3) || !empty($address2) || !empty($lastposition2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="UPDATE `tbempexprhista` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`company`='$company2', `address`='$address', `datefr`='$datepicker', `datetl`='$datepicker2', ";
				$query.="`lastposition`='$lastposition', `lastsalary`='$lastsalary', `reason`='$reason', `descr`='$descr', ";
				$query.="`weighting`='$weight' WHERE `empid`='$empid' AND `datefr`='$date1' AND `datetl`='$date2' AND ";
				$query.="`company`='$company3' AND `address`='$address2' AND `lastposition`='$lastposition2'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
	  	}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="INSERT INTO `tbempexprhista` (`empid`, `company`, `address`, `datefr`, ";
				$query.="`datetl`, `lastposition`, `lastsalary`, `reason`, `descr`, `weighting`, `updated`, `username`) ";
				$query.="VALUES ('$empid', '$company2', '$address', '$datepicker', '$datepicker2', '$lastposition', ";
				$query.="'$lastsalary', '$reason','$descr', '$weight', '$now','$keico_username')";   
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
	  	}
		
		$lastsalary=@number_format(floatval($amount), 0 , ".", ",");
	  	$hasil=sql_query($query);
	  	
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}
						
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogexperience.php?empid=$empid';</script>";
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
		<title>Employee -> Log Experience Employee</title>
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
		  
				if (empid!=""){
					if(confirm("Do yo want to save data ?")){
						return validData();
					}else{
						return false;
					}
				}else{			
					return false;
				}
			}
			
			function validData(){
				var a=document.getElementById("company2").value;
				var b=document.getElementById("address").value;
				var c=document.getElementById("lastposition").value;
				var d=document.getElementById("lastsalary").value;
				var e=document.getElementById("reason").value;
				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ||  
				   d.replace(" ","")=="" || e.replace(" ","")==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2");
			}
		</script>
		<style>
			#divForm{
				border:1px solid #CCC; 
				width:850px; 
				overflow:auto;
			}
			
			#tdForm{
				color:#FFF;
				background:#116B8D;
				border:1px solid #CCC;
			}
		</style>
	</head>
	<body>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Work Experience Log</div>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempexprhista.php">
			<div id="divForm">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td id="tdForm" height="30" colspan="4">
							<strong>Employee Information</strong>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123">
							<strong>Emp ID</strong>
						</td>
						<td width="270">
							<input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/>
						</td>
						<td width="161"><strong>Immediate Supervisor</strong></td>
						<td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
					</tr>
				  <tr>
					<td scope="row"><strong>Full Name</strong></td>
					<td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
					<td scope="row"><strong>Place Of Job</strong></td>
					<td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
				  </tr>
				  <tr>
					<td scope="row"><strong>Company</strong></td>
					<td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
					<td><strong>Job Description</strong></td>
					<td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
				  </tr>
				  <tr>
					<td scope="row"><strong>Position</strong></td>
					<td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td scope="row"><strong>Division</strong></td>
					<td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td height="22"><strong>Department</strong></td>
					<td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
					<td>&nbsp;</td>
				  </tr>
				  <tr>
					<td scope="row"><strong>Title</strong></td>
					<td width="270"><input name="title" type="text" value="<?php echo $title; ?>" size="40" <?php echo $property;?>/></td>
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
			<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Experience Information</strong></td>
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
			<!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
			&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
			<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">        
			<!--<input id="datepicker2" name="datepicker2" type="text" class="slimpicker" value="<?php echo $datepicker2;?>" />-->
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
			<td><strong>Position</strong></td>
			<td>
			<input name="lastposition" id="lastposition" type="text" value="<?php echo $lastposition; ?>" maxlength="32" size="32" onKeyPress="return NotCharSpecial(event)">
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			<input type="hidden" name="lastposition2" id="lastposition2" value="<?php echo $lastposition2; ?>"/></td>
		  </tr>
		  <tr>
			<td><strong>Salary</strong></td>
			<td>
			<input name="lastsalary" id="lastsalary" type="text" value="<?php echo $lastsalary; ?>" maxlength="32" size="32" onKeyPress="return CurrencyValue(event)">
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			&nbsp;&nbsp;(Rp, Rupiah)
			</td>
		  </tr>
		  <tr>
			<td valign="top"><strong>Resign Reason</strong></td>
			<td>
			<textarea name="reason" id="reason" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $reason; ?></textarea>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
		  </tr>
		  <tr>
			<td valign="top"><strong>Description</strong></td>
			<td>
			<textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
			</td>
		  </tr>
		  <tr>
			<td style="display:none;"><strong>Weighting</strong></td>
			<td style="display:none;">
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
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
		  </tr>
		  <tr>
			<td height="5"></td>
		  </tr>
		  <tr>
			<td class="asADS">
		  <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
		  <input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogexperience.php&empid=<?php echo $empid;?>'">
		  <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
		  <span style="color:#F00000;font-weight:bold"><br /><br />
		  &nbsp;&nbsp;&nbsp;* = Required</span>
		  </td>
		  </tr>
		  <tr>
			<td height="5"></td>
		  </tr>
		</table>
	  </div>
	</form>
	<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
	</body>
</html>