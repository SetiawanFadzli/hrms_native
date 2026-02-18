<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Mistake Employee";
	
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
	
	if($_POST['save']){
		$warn_descrip=$_POST['warn_descrip'];
		$datepicker=$_POST['datepicker'];
		$letter_no=$_POST['letter_no'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$mistake=$_POST["mistake"];
		$letter=$_POST["letter"];
		$date=$_POST["date"];
		$description=$_POST["description"];
		
		save();
	}else{
		$mistake=$_GET["mistake"];
		$letter=$_GET["letter"];
		$date=$_GET["date"];
		$description=$_GET["descr"];
		
		if(!empty($mistake) || !empty($letter) || !empty($date) || !empty($description)){
			$query="select * from `tbempmistakea` where `empid`='$empid' and `warndescr`='$mistake' and ";
			$query.="`datem`='$date' and `descr`='$description'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$warn_descrip=$r['warndescr'];
			$datepicker=$r['datem'];
			$letter_no=$r['letterno'];
			$descr=$r['descr'];
			$weight=intval($r['weighting']);
			$flag2=$r['flag2'];
		}
	}	
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $datepicker;global $warn_descrip;global $mistake;
		global $letter_no;global $descr;global $weight;global $mistake;global $letter;global $date;global $description;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		
		if(!empty($mistake) || !empty($letter) || !empty($date) || !empty($description)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				save_History('`tbempmistakeh`','`tbempmistakea`','empid',$empid);//pindahkan data lama ke history
				
				$query="UPDATE `tbempmistakea` SET `updated`='$now', `username`='$keico_username', ";
				$query.="`empid`='$empid', `warndescr`='$warn_descrip', `datem`='$datepicker', `letterno`='$letter_no', ";
				$query.="`descr`='$descr', `weighting`='$weight' where `empid`='$empid' and `warndescr`='$mistake' and ";
				$query.="`datem`='$date' and `descr`='$description'";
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
				$s="select * from `tbtwarningletter`";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				$max_point=$d['max_point'];
				
				$query="INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `datem`, `letterno`, `descr`, ";
				$query.="`weighting`, `updated`, `username`) VALUES ('$empid', '$warn_descrip', '$datepicker', ";
				$query.="'$letter_no','$descr', $weight, '$now','$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
	  	}//end else
	  
	  	$hasil=sql_query($query);
		
		$s="select * from `tbempmistakea` where empid='$empid'";
		
		$q=sql_query($s);
		$tot_point=0;
		while($d=sql_fetch_array($q)){
			$weighting=$d['weighting'];
			
			
			if($weighting<>0){
				$point=substr($weighting,1,1);
				$tot_point+=$point;
			}	
		}
		
		$s="select * from `tbtwarningletter` where `max_point` <= '$tot_point' order by `max_point` DESC";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$warningletterid=$d['warningletterid'];
		$warninglettername=$d['name'];
		if($warningletterid<>""){
			$s="DELETE FROM `tbempwarningletter` where `empid`='$empid' and `warningletterid`='$warningletterid'";
			sql_query($s);
			$s="INSERT INTO `tbempwarningletter` (`empid`, `warningletterid`, `updated`, `username`) VALUES ('$empid', '$warningletterid', '$now', '$keico_username')";
			$q=sql_query($s);
			echo "<script>alert('You Get Warning Letter $warninglettername');</script>";
		}
	  	if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}			
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogmistake.php&empid=$empid';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}//end function

	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 7));}
?>
<html>
<head>
<title>Employee -> Log Mistake Employee</title>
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
	
	function tanyadel(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want delete data ?")){
				return true;
			}else{
				return false;
			}
		}else{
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
		var a=document.getElementById("warn_descrip").value;
		var b=document.getElementById("letter_no").value;
		var c=document.getElementById("descr").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
</head>
<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Mistake Log</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempmistakea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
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
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Mistake Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="109"><strong>Mistake</strong></td>
        <td width="727">
			<input name="warn_descrip" type="text" id="warn_descrip" onKeyPress="return StringNSpace(event)" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";} ?> value="<?php echo $warn_descrip; ?>" size="45"/>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			<input type="hidden" name="mistake" id="mistake" value="<?php echo $mistake; ?>"/>
        </td>
      </tr>
      <tr>
        <td scope="row"><strong>Letter Number</strong></td>
        <td>
        <input name="letter_no" type="text" id="letter_no" value="<?php echo $letter_no; ?>" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";} ?> size="25"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="letter" id="letter" value="<?php echo $letter; ?>"/>
        </td>
      </tr>
      <tr>
        <td scope="row"><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker" value="<?php echo $datepicker;?>" <?php if($flag2<>'SYSTEM'){ echo "id='datepicker' onFocus='this.select();'"; }else{ echo "readonly='readonly'";} ?> onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
        <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
        <input type="hidden" name="date" id="date" value="<?php echo $date; ?>"/>
        </td>
      </tr>
      <tr>
        <td valign="top" scope="row"><strong>Description</strong></td>
        <td>
        <textarea name="descr" cols="35" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";} ?>><?php echo $descr; ?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="description" id="description" value="<?php echo $description; ?>"/></td>
      </tr>
	  <?php
		if($flag2<>'SYSTEM'){
	  ?>
		  <tr>
			<td scope="row" style="display:none;"><strong>Weighting</strong></td>
			<td style="display:none;">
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
		<?php
			}
		?>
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
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
	  <?php
		if($flag2<>'SYSTEM'){
	  ?>
			<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
		<?php
			}
		?>
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogmistake.php?empid=<?php echo $empid;?>'" class="button_delete">
      <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
	  <?php
		if($flag2=='SYSTEM'){
	  ?>
			   <span style="color:#F00000;font-weight:bold"><br /><br />
				&nbsp;&nbsp;&nbsp;Created by system !</span>
	  <?php
		}
	  ?>
      </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>