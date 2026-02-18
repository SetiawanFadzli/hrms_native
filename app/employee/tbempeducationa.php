<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Education Employee";
	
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
		$eduid=$_POST['eduid'];
		if(trim($_POST["datepicker"])<>"" && ($_POST["datepicker"]<>"0000-00-00")){
			$datepicker=$_POST['datepicker'];
		}else{
			$datepicker=$_POST['datepicker'];
		}
		if(trim($_POST["datepicker2"])<>"" && ($_POST["datepicker2"]<>"0000-00-00")){
			$datepicker2=$_POST['datepicker2'];
		}else{
			$datepicker2=$_POST['datepicker2'];
		}
		
		$datepicker2=$_POST["datepicker2"];
		$placee=$_POST['placee'];
		$schooln=$_POST['schooln'];
		$descr=$_POST['descr'];
		$certificate=($_POST['certificate']=="no")?"u":"c";
		$weight=intval($_POST['weighting']);
		$eduid2=$_POST['eduid2'];
		$date1=$_POST['date1'];
		$date2=$_POST["date2"];
		$placee2=$_POST['placee2'];
		$schooln2=$_POST['schooln2'];
		$major=$_POST['major'];
		$score=$_POST['score'];
		$negara=$_POST['negara'];
		$beforescore=$_POST['beforescore'];
		$oldunit=$_POST['oldunit'];
		
		save();
	}else{
		$eduid2=$_GET['education'];
		$date1=$_GET['date1'];
		$date2=$_GET["date2"];
		$placee2=$_GET['placee'];
		$schooln2=$_GET['school'];
		if(!empty($date1) || !empty($date2) || !empty($eduid2) || !empty($placee2) || !empty($schooln2)){
			$query="SELECT * FROM `tbempeducationa` WHERE `empid`='$empid' ";
			$query.="AND `eduid`='$eduid2' AND `datefr`='$date1' AND `datetl`='$date2' ";
			$query.="AND `placee`='$placee2' AND `schooln`='$schooln2'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$eduid=$r['eduid'];
				$datepicker=$r['datefr'];
				$datepicker2=$r['datetl'];
				$placee=$r['placee'];
				$schooln=$r['schooln'];
				$descr=$r['descr'];
				$certificate=$r['certificate'];
				$weight=intval($r['weighting']);
				$major=$r['major'];
				$score=$r['score'];
				$negara=$r['negara'];
				$beforescore=$r['beforescore'];
				$oldunit=$r['oldunit'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $eduid;global $datepicker;global $datepicker2;
		global $placee;global $schooln;global $eduid2;global $date1;global $date2;global $placee2;global $schooln2;
		global $descr;global $certificate;global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $major;global $score; global $negara; global $beforescore; global $oldunit;
	
		if(!empty($date1) || !empty($date2) || !empty($eduid2) || !empty($placee2) || !empty($schooln2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="UPDATE `tbempeducationa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`eduid`='$eduid', `datefr`='$datepicker', `datetl`='$datepicker2', `certificate`='$certificate', ";
				$query.="`placee`='$placee', `schooln`='$schooln', `descr`='$descr', `weighting`='$weight', `major`='$major', `score`='$score', `negara`='$negara',`beforescore`='$beforescore',`oldunit`='$oldunit' WHERE `empid`='$empid' ";
				$query.="AND `eduid`='$eduid2' AND `datefr`='$date1' AND `datetl`='$date2' AND `placee`='$placee2' AND `schooln`='$schooln2'";	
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
				$query="INSERT INTO `tbempeducationa` (`empid`, `eduid`, `certificate`, `datefr`, `datetl`, ";
				$query.="`placee`, `schooln`, `descr`, `weighting`, `updated`, `username`, `major`,`score`,`negara`,`beforescore`,`oldunit`) VALUES ('$empid', ";
				$query.="'$eduid', '$certificate', '$datepicker', '$datepicker2', '$placee', '$schooln', '$descr', $weight, ";
				$query.="'$now', '$keico_username', '$major','$score','$negara','$beforescore','$oldunit')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$eduid);
				}
						
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogeducation.php&empid=$empid';</script>";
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
<title>Employee -> Log Education Employee</title>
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
		//if(!M){alert('Date not valid..'); return false;}
		//if(!M2){alert('Date not valid..'); return false;}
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
		var a=document.getElementById("eduid").value;
		var b=document.getElementById("schooln").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2");
	}
</script>
</head>
<!---->
<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Education Log</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempeducationa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Employee ID</strong></td>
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
  <!--<div style="clear:both; height:10px;">-->
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Education Information</strong></td>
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
		<!--<tr>-->
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
		<?php
		//if(trim($datepicker)<>"" && ($datepicker<>"0000-00-00")){
		/*if(trim($datepicker)<>"" && ($datepicker<>"0000-00-00")){
			$datepicker=date("d.m.Y",strtotime($datepicker));
		}
		
		if(trim($datepicker2)<>"" && ($datepicker2<>"0000-00-00")){
			$datepicker2=date("d.m.Y",strtotime($datepicker2));
		}*/
		// echo "#46 =>".$datepicker2."<br/>";
		?>
		<!---->
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top" >
<!--        <input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />
-->        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
      <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
        <!--<input id="datepicker2" name="datepicker2" type="text" class="slimpicker" value="<?php echo $datepicker2;?>" />-->
        <input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
        <input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
        </td>
      </tr>
     
	 <tr>
	  <!--<td height="27 valign="middle"><strong>SchoolName</strong></td>-->
        <td height="27" valign="middle"><strong>School Name</strong></td>
        <td>
			<input name="schooln" type="text" id="schooln" value="<?php echo $schooln;?>" onKeyPress="return NotCharSpecial(event)" />
			<input type="hidden" name="schooln2" id="schooln2" value="<?php echo $schooln2; ?>"/>
		</td>
		
      </tr>
	  
	  
	 <tr>
	  
        <td height="27" valign="middle"><strong>Major</strong></td>
        <td>
			<input name="major" type="text" id="major" value="<?php echo $major;?>" onKeyPress="return NotCharSpecial(event)" />
			<input type="hidden" name="schooln2" id="schooln2" value="<?php echo $schooln2; ?>"/>
		</td>
		
      </tr>
	  
      <tr>
        <td valign="top"><strong>City</strong></td>
        <td>
			<select name="placee" id="placee">
				<option></option>
				<?php
					$S="SELECT * FROM `tbtkotakab`";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q)){
						if($placee==$D['kodekabupaten']){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option <?php echo $ya;?> value="<?php echo $D['kodekabupaten'];?>"><?php echo $D['namakabupaten'];?></option>
				<?php
					}
				?>
			</select>
		<!--<textarea-->
		<!--input type="hidden" name="placee2"-->
        <!--<textarea name="placee" cols="35" rows="3" id="placee" onKeyPress="return NotCharSpecial(event)"><?php echo $placee;?></textarea>-->
        <input type="hidden" name="placee2" id="placee2" value="<?php echo $placee2; ?>"/>
        </td>
      </tr>
	  
	  <tr>
        <td valign="top"><strong>Nation</strong></td>
        <td>
			<select name="negara" id="negara">
				<option></option>
				<?php
					$S="SELECT * FROM `tbtnegara`";
					$Q=sql_query($S);
					while($D=sql_fetch_array($Q)){
						if($negara==$D['kodenegara']){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option <?php echo $ya;?> value="<?php echo $D['kodenegara'];?>"><?php echo $D['namanegara'];?></option>
				<?php
					}
				?>
			</select>
		<!--<textarea-->
		<!--input type="hidden" name="placee2"-->
        <!--<textarea name="placee" cols="35" rows="3" id="placee" onKeyPress="return NotCharSpecial(event)"><?php echo $placee;?></textarea>-->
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
		<!---->
        <td valign="top"><strong>Description</strong></td>
        <td>
		<?php //echo "392=>".$descr;?>
			<select name="descr" id="descr">
				<option></option>
				<?php
				$ARR_DESC_NAMA=array("Penyesuaian Golongan","Dasar Pengangkatan","Diakui","Dicatat","Pendidikan pengangkatan","Dasar Pengangkatan D1","Dasar Pengangkatan D2");
				$ARR_DESC_CODE=array("KP2","KP1","KP3","KP4","KP5","KP6","KP7");
				//$ARR_DESC_CODE=array("KP2","KP1","KP3"
				for($IDX_DESC=0;$IDX_DESC<count($ARR_DESC_NAMA);$IDX_DESC++){
					if($descr==$ARR_DESC_CODE[$IDX_DESC]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_DESC_CODE[$IDX_DESC];?>"><?php echo $ARR_DESC_NAMA[$IDX_DESC];?></option>
				<?php
				}
				?>
			</select>
       <input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
        </td>
      </tr>
	 
	 <tr>
        <td valign="top"><strong>Score</strong></td>
		<!--<td valign="top"><strong>score</score></td>-->
        <td>
			<input type="text" name="score" value="<?php echo $score;?>"/>
			<!--input type="text"/>-->
		</td>
		</tr>
      <tr>
	 
	  
	  
	 <tr>
        <td valign="top"><strong>Before Score</strong></td>
		<!--<td valign="top"><strong>score</score></td>-->
        <td>
			<input type="text" name="beforescore" value="<?php echo $beforescore;?>"/>
			<!--input type="text"/>-->
		</td>
		</tr>
      <tr>
	  
	 <tr>
        <td valign="top"><strong>Old Unit</strong></td>
		<!--<td valign="top"><strong>score</score></td>-->
        <td>
			<select name="oldunit">
				<option></option>
				<?php
				$ARR_OLDUNIT_NAME=array("Weeks","Months","Years","Semester","Classes","Days");
				$ARR_OLDUNIT_CODE=array("SL2","SL3","SL4","SL5","SL6","SL1");
				for($IDX_OLDUNIT=0;$IDX_OLDUNIT<count($ARR_OLDUNIT_CODE);$IDX_OLDUNIT++){
					if($oldunit==$ARR_OLDUNIT_CODE[$IDX_OLDUNIT]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_OLDUNIT_CODE[$IDX_OLDUNIT];?>"><?php echo $ARR_OLDUNIT_NAME[$IDX_OLDUNIT];?></option>
				<?php
				}
				?>
			</select>
		</td>
		</tr>
      <tr>
		
        <td height="27" style="display:none;"><strong>Weighting</strong></td>
        <td style="display:none;">
		<!---->
        <select name="weighting">
			<option value=""></option>
			<?php
				//$for($i=1;$i<=4'$i++);
				for ($i=1;$i<=4;$i++){
					if($i==$weight){$ya="selected";}else{$ya="";}
					//if($if=$weight){$ya="selected";}else{
			?>
					<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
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
  <!--<div style="clear:both; height:10l">-->
  <!---->
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
	<!--<table width="850" border="0" cellspacing="2" cellpadding="2"-->
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
      </tr>
      <tr>
        <td height="5"></td>
		<!--<td height="5"></td>-->
      </tr>
      <tr>
        <td class="asADS">
      	<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      	<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogeducation.php&empid=<?php echo $empid;?>'">
      	<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      	<span style="color:#F00000;font-weight:bold"><br /><br />
      	&nbsp;&nbsp;&nbsp;* = Required
        </span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
	<!--<table></table>-->
	<!---->
  </div>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>
