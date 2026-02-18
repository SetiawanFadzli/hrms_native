<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipretrnlsta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Submit Equipment";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbequipretrnlsta.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='tbequipretrnlsta.php';
			  </script>";
		exit;
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=($r['companyid']==""?"All Branch":$r['companyid']);
		$positionid=($r['positionid']==""?"All Branch":$r['positionid']);
		$divisionid=($r['divisionid']==""?"All Branch":$r['divisionid']);
		$deptid=($r['deptid']==""?"All Branch":$r['deptid']);
		$titleid=($r['titleid']==""?"All Branch":$r['titleid']);
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}//while($r=sql_fetch_...
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
	
	$toolnameT=$_POST['toolname'];
	$datepicker=$_POST['datepicker'];
	$submissiondate=$datepicker;
	$quantity=$_POST['quantity'];
	$condition=$_POST['condition'];
	$ownership=$_POST['ownership'];
	$datepicker2=$_POST['datepicker2'];
	$returndatepln=$datepicker2;
	$location=$_POST['location'];
	$whosubmitted=$_POST['whosubmitted'];
	$whopermitted=$_POST['whopermitted'];
	$information=$_POST['information'];
	$datepicker3=$_POST['datepicker3'];
	$returndate=$datepicker3;
	$retcondition=$_POST['retcondition'];
	$descr=$_POST['descr'];
	

	if ($toolnameT!="") {
		$arrtoolname=explode(',',$toolnameT);
		$toolid=$arrtoolname[0];
		$toolname=$arrtoolname[1];
	}//if ($toolnameT!="") {...
		
	$sqlquery="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($typeofitem=="") {$typeofitem=$data['typeofitem'];}
		if ($ownership=="") {$ownership=$data['ownership'];}
		if ($location=="") {$location=$data['location'];}
		if ($condition=="") {$condition=$data['condition'];}
		if ($category=="") {$category=$data['category'];}
		if ($periodeofuse=="") {$periodeofuse=$data['periodeofuse'];}
		if ($periodeunit=="") {$periodeunit=$data['periodeunit'];}
	}//while($data=sql...


	if ($datepicker=="") {$datepicker=$now;}
	
	if ($datepicker2=="" && $periodeofuse!="") {
		if ($periodeunit=="") {$periodeunit="year";}
		switch ($periodeunit) {
		case "days":
			$datepicker2=date("Y-m-d", strtotime($datepicker.'+'.trim($periodeofuse).' day'));
			break;
		case "day":
			$datepicker2=date("Y-m-d", strtotime($datepicker.'+'.trim($periodeofuse).' day'));
			break;
		case "month":
			$datepicker2=date("Y-m-d", strtotime($datepicker.'+'.trim($periodeofuse).' month'));
			break;
		case "year":
			$datepicker2=date("Y-m-d", strtotime($datepicker.'+'.trim($periodeofuse).' year'));
			break;
		}// switch ($i) {...
		$returndatepln=$datepicker2;
		
	}//if ($datepicker2=="" && $periodeun...


	if($_GET["action"]=="edit"){
		$form=strtolower($_GET["form"]);
		
		if($form=="equipment"){
			$a=$_GET["toolid"]; $b=$_GET["toolname"]; $c=$_GET["category"]; $d=$_GET["ownership"];
			$sqlquery="select * FROM `tbequipsubmita` where `toolid`='$a' AND `empid`='$empid'";
			//echo $sqlquery;
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$toolname=$data['toolname'];
				$toolid=$data['toolid'];
				$toolnameT=$toolid.",".$toolname;
				$datepicker=$data['submissiondate'];
				$submissiondate=$datepicker;
				$quantity=$data['quantity'];
				$condition=$data['condition'];
				$ownership=$data['ownership'];
				$datepicker2=$data['returndatepln'];
				$returndatepln=$datepicker2;
				$location=$data['location'];
				$whosubmitted=$data['whosubmitted'];
				$whopermitted=$data['whopermitted'];
				$information=$data['information'];
				$datepicker3=$data['returndate'];
				$returndate=$datepicker3;
				$retcondition=$data['retcondition'];
				$descr=$data['descr'];
			}//while($data=sql_fetch_a...
		}//if($form=="equipment...
	}//if($_GET["action"]=="ed...


	if ($_POST['save']) { 
		$sqlquery="select `toolid` FROM `tbequipsubmita` where `toolid`='$toolid'";
		$Rquery=sql_query($sqlquery);
		$countrec=mysql_num_rows($Rquery);
		if ($countrec<=0) {
		  $sqlquery="INSERT INTO `tbequipsubmita`(`toolid`, `toolname`, `quantity`, `information`, `submissiondate` ";
		  $sqlquery.=" ,`location`, `returndatepln`, `empid`, `name`, `title`, `descr`, `returndate`, `whosubmitted`, `whopermitted`";
		  $sqlquery.=" ,`condition`, `ownership`,`licenseexpdate`, `retcondition`,`dated`, `username`)";
		  $sqlquery.="VALUES ('$toolid', '$toolname', '$quantity', '$information', '$submissiondate' ,'$location'";
		  $sqlquery.=" ,'$returndatepln', '$empid', '$name', '$titleid', '$descr', '$returndate', '$whosubmitted', '$whopermitted'";
		  $sqlquery.=" ,'$condition', '$ownership','$licenseexpdate', '$retcondition','$dated', '$username')";
		  $Rquery=sql_query($sqlquery);
		}else{
		  $sqlquery="UPDATE `tbequipsubmita` SET `toolid` = '$toolid', `toolname` = '$toolname', `quantity` = '$quantity'";
		  $sqlquery.=", `information` = '$information', `submissiondate` = '$submissiondate', `location` = '$location'";
		  $sqlquery.=", `returndatepln` = '$returndatepln', `empid` = '$empid', `name` = '$name', `title` = '$title'";
		  $sqlquery.=", `descr` = '$descr', `returndate` = '$returndate', `whosubmitted` = '$whosubmitted'";
		  $sqlquery.=", `whopermitted` = '$whopermitted', `condition` = '$condition', `ownership` = '$ownership'";
		  $sqlquery.=", `licenseexpdate` = '$licenseexpdate', `username` = '$username', `dated` = '$dated'";
		  $sqlquery.=", `retcondition` = '$retcondition' WHERE `tbequipsubmita`.`toolid` = '$toolid' AND `empid` = '$empid'";
		  $Rquery=sql_query($sqlquery);
		}
		//echo $sqlquery;
		echo "<script descr='javascript'>alert('Save process success..'); window.location='".$_SERVER['PHP_SELF']."?menu=tbequipreturna.php';</script>";

	}// if ($_POST['save'])...
	 
?>
<html>
<head>
<title>Employee - All Log Employee</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
	});

	
</script>	
</head>

<body>
<p class="title_top_content">RETURN EQUIPMENT FROM EMPLOYEE</p>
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
      <td width="270"><input name="companyid" type="text" id="companyid" value="<?php echo $companyid; ?>" size="40" <?php echo $property;?>/></td>
      <td><strong>Job Description</strong></td>
      <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
    </tr>
    <tr>
      <td scope="row"><strong>Position</strong></td>
      <td width="270"><input name="positionid" type="text" id="positionid" value="<?php echo $positionid; ?>" size="30" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Division</strong></td>
      <td><input name="divisionid" type="text" id="divisionid" value="<?php echo $divisionid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="22"><strong>Department</strong></td>
      <td width="270"><input name="deptid" type="text" id="deptid" value="<?php echo $deptid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Title</strong></td>
      <td width="270"><input name="titleid" type="text" id="titleid" value="<?php echo $titleid; ?>" size="40" <?php echo $property;?>/></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
  </table>
</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER['PHP_SELF'];?>?menu=tbequipretedta.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Submit of Equipment Information</strong> </td>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Return of Equipment Information</strong></td>
      </tr>
      <tr>
        <td>Tool Name</td>
        <td><input type="text" name="toolname" id="toolname" value="<?php echo $toolnameT;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
        <td colspan="2" rowspan="6"><span style="padding:0"><img src="function_file/function_setimage.php?action=equipment&id=<?php echo $toolid;?>" alt="Images Employee"  title="Images Applicant" width="187" height="138" style="border:#CCC 1px solid" longdesc="image/default.jpg" /></span></td>
      </tr>
      <tr>
        <td>Submit Date</td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
      </tr>
      <tr>
        <td>Quantity</td>
        <td><input type="text" name="quantity" id="quantity" value="<?php echo $quantity;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
      </tr>
      <tr>
        <td>Condition</td>
        <td><input type="text" name="condition" id="condition" value="<?php echo $condition;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
      </tr>
      <tr>
        <td>Ownership</td>
        <td><input type="text" name="ownership" id="ownership" value="<?php echo $ownership;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
      </tr>
      <tr>
        <td>Return Date Planning</td>
        <td><input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
      </tr>
      <tr>
        <td width="142">Placement Location</td>
        <td width="263"><input type="text" name="location" id="location" value="<?php echo $location;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
        <td width="130">Return Date</td>
        <td width="289"><?php
				if(strtolower($keico_username)!="everyone"){
			?>
          <input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
        <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}//if(strtolower($keic...
		    ?></td>
      </tr>
      <tr>
        <td>Submit By</td>
        <td><input type="text" name="whosubmitted" id="whosubmitted" value="<?php echo $whosubmitted;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
        <td>Return Condition</td>
        <td width="289"><select name="retcondition" id="retcondition">
          <option value=""></option>
          <?php 
				$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipcond`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['descr'])==strtolower($retcondition))?"selected":"";
					echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
				} 
			?>
        </select></td>
      </tr>
      <tr>
        <td>Permited By</td>
        <td><input type="text" name="whopermitted" id="whopermitted" value="<?php echo $whopermitted;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" <?php echo $property;?>></td>
        <td>Description</td>
        <td width="289" rowspan="2"><textarea name="descr" cols="35" id="descr" onFocus="this.select();" ><?php echo $descr;?></textarea></td>
      </tr>
      <tr>
        <td>Description</td>
        <td rowspan="2"><textarea name="information" cols="25" id="information" onFocus="this.select();" <?php echo $property;?>   onKeyPress="return DateValue(event)"><?php echo $information;?></textarea></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td width="289">&nbsp;</td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Control Form</strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
        <input type="submit" name="save" value="   save   " class="button_add">
        <input type="submit" name="reload" value="   reload   " class="button_other">
        <input type="button" name="back" value=" back to list" onClick="window.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbequipreturna.php'" class="button_delete"></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
<br /><br />
</body>
</html>