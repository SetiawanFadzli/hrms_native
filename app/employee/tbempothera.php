<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Others Employee";
	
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
		$empid=$_POST['empid'];
		$about=$_POST['about'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$about2=$_POST["about2"];
		$date=$_POST["date"];
		$description=$_POST["description"];
		
		$datepicker=$_POST['datepicker'];
		$otherid=$_POST['otherid'];
		$datepicker2=$_POST['datepicker2'];
		$type=$_POST['type'];
		$id=$_POST['id'];
		
		save();
	}else{
		
		$query="select * from `tbempothera` where `id`='".$_GET['id']."'";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$type=$r['type'];
		$datepicker=$r['dateo'];
		$datepicker2=$r['datetl'];
		$otherid=$r['otherid'];
		
		
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $datepicker;global $other;global $about;
		global $descr;global $weight;global $about2;global $description;global $date;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal; global $otherid; global $datepicker2; global $type; global $id;
		
		if($id<>""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				save_History('`tbempotherh`','`tbempothera`','empid',$empid);//pindahkan data lama ke history
				
				$query="UPDATE `tbempothera` SET `updated`='$now', `username`='$keico_username', ";
				$query.="`empid`='$empid', `dateo`='$datepicker', `otherid`='$otherid', `datetl`='$datepicker2',`type`='$type' ";
				$query.="where `id`='$id'";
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
				$query="INSERT INTO `tbempothera` (`empid`, `dateo`, `about`, `descr`, `weighting`, ";
				$query.="`updated`, `username`,`otherid`,`datetl`,`type`) VALUES ('$empid', '$datepicker', '$about', '$descr', $weight, ";
				$query.="'$now', '$keico_username','$otherid','$datepicker2','$type')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}	
  		}
		
		// echo $query;
		// exit;
		
  		$hasil=sql_query($query); 
  		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogother.php&empid=$empid';</script>";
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
<title>Employee -> Log Others Employee</title>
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
		var a=document.getElementById("about").value;
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Others Log</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempothera.php">
  <input style="display:none" type="text" name="id" value="<?php echo $_GET['id'];?>"/>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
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
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Other Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Identity Type</strong></td>
        <td width="727">
			<select name="type">
				<option></option>
				<?php
					$ARR_JENIS_CODE=array("2","3","4","5","6","7","8","9","10","11","1");
					$ARR_JENIS_NAME=array("Passport","Drivers License - Type A","Drivers License - Type A Umum","Drivers License - Type B1","Drivers License - Type B1 Umum","Drivers License - Type B2","Drivers License - Type C","Drivers License - Type C Umum","No KK","No NPWP","Identity Card (KTP)");
				
					for($IDX_JENIS=0;$IDX_JENIS<count($ARR_JENIS_CODE);$IDX_JENIS++){
						if($type==$ARR_JENIS_CODE[$IDX_JENIS]){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
						<option <?php echo $ya;?> value="<?php echo $ARR_JENIS_CODE[$IDX_JENIS];?>"><?php echo $ARR_JENIS_NAME[$IDX_JENIS];?></option>
				<?PHP
					}
				?>
			</select>
		
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="about2" id="about2" value="<?php echo $about2; ?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Identity ID</strong></td>
        <td width="727">
        <input name="otherid" type="text" id="otherid" value="<?php echo $otherid; ?>" size="45"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="about2" id="about2" value="<?php echo $about2; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>StartDate</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
        <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
        <input type="hidden" name="date" id="date" value="<?php echo $date; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>EndDate</strong></td>
        <td>
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="position:absolute">
        <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
        <input type="hidden" name="date" id="date" value="<?php echo $date; ?>"/>
        </td>
      </tr>
      <tr style="display:none">
        <td valign="top" scope="row"><strong>Description</strong></td>
        <td>
        <textarea name="descr" cols="35" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="description" id="description" value="<?php echo $description; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row" style="display:none;"><strong>Weighting</strong></td>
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
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogother.php&empid=<?php echo $empid;?>'" class="button_delete">
      <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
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