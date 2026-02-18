<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Language Employee";
	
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
		$langid=$_POST['langid'];
		$authority=$_POST['authority'];
		$passiveval=$_POST['passiveval'];
		$activeval=$_POST['activeval'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$langid2=$_POST['langid2'];
		$authority2=$_POST['authority2'];
		$passiveval2=$_POST['passiveval2'];
		$activeval2=$_POST['activeval2'];
		$descr2=$_POST['descr2'];
		
		save();
	}else{
		$langid2=$_GET['lang'];
		$authority2=$_GET['autorithy'];
		$passiveval2=$_GET['passive'];
		$activeval2=$_GET['active'];
		$descr2=$_GET['descr'];
		if(!empty($authority2) || !empty($passiveval2) || !empty($activeval2) || !empty($langid2) || !empty($descr2)){
			$query="SELECT * FROM `tbemplanguagea` WHERE `empid`='$empid' AND `langid`='$langid2' AND ";
			$query.="`authority`='$authority2' AND `passiveval`='$passiveval2' AND `activeval`='$activeval2' AND ";
			$query.="`descr`='$descr2'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$langid=$r['langid'];
				$authority=$r['authority'];
				$passiveval=$r['passiveval'];
				$activeval=$r['activeval'];
				$descr=$r['descr'];
				$weight=intval($r['weighting']);
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $langid;global $authority;global $passiveval;
		global $activeval;global $descr;global $langid2;global $authority2;global $passiveval2;global $activeval2;
		global $descr2;global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	  
		if(!empty($authority2) || !empty($passiveval2) || !empty($activeval2) || !empty($langid2) || !empty($descr2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$query="UPDATE `tbemplanguagea` SET `updated`='$now', `username`='$keico_username', ";
				$query.="`empid`='$empid', `langid`='$langid', `authority`='$authority', `passiveval`='$passiveval', ";
				$query.="`activeval`='$activeval', `descr`='$descr', `weighting`='$weight' WHERE `empid`='$empid' AND ";
				$query.="`langid`='$langid2' AND `authority`='$authority2' AND `passiveval`='$passiveval2' AND ";
				$query.="`activeval`='$activeval2' AND `descr`='$descr2'";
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
				$query="INSERT INTO `tbemplanguagea` (`empid`, `langid`, `authority`, ";
				$query.="`passiveval`, `activeval`, `descr`, `weighting`, `updated`, `username`) VALUES ('$empid', ";
				$query.="'$langid', '$authority', '$passiveval', '$activeval', '$descr', $weight, '$now', ";
				$query.="'$keico_username')";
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
					Log_User("Update", $hal, $empid." | ".$langid);
				}
					
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemploglanguage.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
?>
<html>
<head>
<title>Employee -> Log Language Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">	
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
		var a=document.getElementById("langid").value;
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Languange Log</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplanguagea.php">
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
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Language Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123"><strong>Language</strong></td>
        <td width="713">
        <?php 
			lookup("langid", "SELECT `langid`, `descr` FROM `tbtlanga`", "langid", "descr");
		?>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="langid2" id="langid2" value="<?php echo $langid2; ?>"/>
        </td>
      </tr>
      <tr>
        <td><strong>Skill</strong></td>
        <td>
        <?php 
			lookup("authority", array(1 => "Passive", "Active", "Both")); 
		?>
        <input type="hidden" name="authority2" id="authority2" value="<?php echo $authority2; ?>"/>
        </td>
      </tr>
      <tr>
        <td valign="middle"><strong>Passive Value</strong></td>
        <td>
        <input name="passiveval" type="text" value="<?php echo $passiveval; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        <input type="hidden" name="passiveval2" id="passiveval2" value="<?php echo $passiveval2; ?>"/>
        </td>
      </tr>
      <tr>
        <td valign="middle"><strong>Active Value</strong></td>
        <td>
        <input name="activeval" type="text" value="<?php echo $activeval; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        <input type="hidden" name="activeval2" id="activeval2" value="<?php echo $activeval2; ?>"/>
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
        <td style="display:none;"><strong>Weighting</strong></td>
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
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemploglanguage.php&empid=<?php echo $empid;?>'" class="button_delete">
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
</body>
</html>
