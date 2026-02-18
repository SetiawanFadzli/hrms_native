<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Test Result Employee";
	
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
	
	if ($_POST["save"]){
		$empid=$_POST['empid'];
		$applayfor=$_POST['applayfor'];
		$datepicker=$_POST['datepicker'];
		$iqtest=intval($_POST['iqtest']);
		$technicaltest=intval($_POST['technicaltest']);
		$personality=intval($_POST['personality']);
		$characteristic=intval($_POST['characteristic']);
		$finalresult=intval($_POST['finalresult']);
		$weight=intval($_POST['weighting']);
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
			$query="SELECT * FROM `tbemprecrslta` WHERE `empid`='$empid' AND `applayfor`='$applayfor2' AND ";
			$query.="`daterecr`='$date1' AND `iqtest`='$iqtest2' AND `technicaltest`='$technicaltest2' AND ";
			$query.="`personality`='$personality2' AND `varcharacteristic`='$characteristic2'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$applayfor=$r['applayfor'];
				$datepicker=$r['datepicker'];
				$iqtest=intval($r['iqtest']);
				$technicaltest=intval($r['technicaltest']);
				$personality=intval($r['personality']);
				$characteristic=intval($r['varcharacteristic']);
				$finalresult=intval($r['finalresult']);
				$weight=intval($r['weighting']);
			}
		}
	}
           
	function save() {
	  	global $keico_username;global $now;global $msg;global $empid;global $applayfor;global $datepicker;global $iqtest;
		global $technicaltest;global $personality;global $characteristic;global $applayfor2;global $date1;global $iqtest2;
		global $technicaltest2;global $personality2;global $characteristic2;global $finalresult;global $weight;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	
	 	if(!empty($applayfor2) || !empty($date1) || !empty($iqtest2) || !empty($technicaltest2) || !empty($personality2) || 
		   !empty($characteristic2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				save_History('`tbemprecrslth`','`tbemprecrslta`','empid',$empid);//pindahkan data lama ke history
				
				$query="UPDATE `tbemprecrslta` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`applayfor`='$applayfor', `daterecr`='$datepicker', `iqtest`='$iqtest', `technicaltest`='$technicaltest', ";
				$query.="`personality`='$personality', `varcharacteristic`='$characteristic', `finalresult`='$finalresult', `weighting` = '$weight' WHERE ";
				$query.="`empid`='$empid' AND `applayfor`='$applayfor2' AND `daterecr`='$date1' AND `iqtest`='$iqtest2' AND ";
				$query.="`technicaltest`='$technicaltest2' AND `personality`='$personality2' AND `varcharacteristic`='$characteristic2'";	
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
				$query="INSERT INTO `tbemprecrslta` (`empid`, `applayfor`, `daterecr`, ";
				$query.="`iqtest`, `technicaltest`, `personality`, `varcharacteristic`, `finalresult`, `weighting`, ";
				$query.="`updated`, `username`) VALUES ('$empid', '$applayfor', '$datepicker', '$iqtest', ";
				$query.="'$technicaltest', '$personality', '$characteristic', '$finalresult', $weight, '$now', ";
				$query.="'$keico_username')";   
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		// convert_query($query);exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
					
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogresult.php&empid=$empid';</script>";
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
<title>Employee -> Log Test Result Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
		var a=document.getElementById("applayfor").value;
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Test Result Log</div>

<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemprslta.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
        <td width="161"><strong>Immediate Supervisor</strong></td>
        <td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Full Name</strong></td>
        <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
        <td scope="row"><strong>Place Of Job</strong></td>
        <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Company</strong></td>
        <td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
        <td><strong>Job Description</strong></td>
        <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Position</strong></td>
        <td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Division</strong></td>
        <td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Title</strong></td>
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
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Test Result Information</strong></td>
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
        <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
        <input type="hidden" name="date1" value="<?php echo $date1; ?>"/>
        </td>
      </tr>
      <tr>
        <td colspan="4" valign="top" height="7"></td>
      </tr>
      <tr>
        <td valign="top"><strong>IQ</strong></td>
        <td>
        <input name="iqtest" type="text" value="<?php echo $iqtest; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        <input type="hidden" name="iqtest2" value="<?php echo $iqtest2; ?>"/>
        </td>
        <td><strong>Characteristic</strong></td>
        <td>
        <input name="characteristic" type="text" value="<?php echo $characteristic; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        <input type="hidden" name="characteristic2" value="<?php echo $characteristic2; ?>"/>
        </td>
      </tr>
      <tr>
        <td valign="top"><strong>Technical</strong></td>
        <td>
        <input name="technicaltest" type="text" value="<?php echo $technicaltest; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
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
        <input name="personality" type="text" value="<?php echo $personality; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        <input type="hidden" name="personality2" value="<?php echo $personality2; ?>"/>
        </td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4" valign="top" height="7"></td>
      </tr>
      <tr>
        <td valign="top" style="display:none;"><strong>Weighting</strong></td>
        <td style="display:none;">
        <select name="weighting">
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
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogresult.php&empid=<?php $empid;?>'">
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
