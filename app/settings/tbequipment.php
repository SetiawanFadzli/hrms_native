<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbequipmentlist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Employee";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipmentlist.php"); 
		exit;
	}
	
	$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' AND `activestatus`='active'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);
	$user=$row["grpcompaccessa"];
	$query="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$user' AND `active`='c' ORDER BY `sectionstatus` ASC";
	$mysql=sql_query($query);
	
	while($row=sql_fetch_array($mysql)){
		if(strtolower($row["sectionstatus"]) == strtolower($sectionstatus)){
			$n=0;
			$sectionstatus=$row["sectionstatus"];
		}		
		$n++;
		$ORG=strtolower($row["sectionstatus"]);
		$idORG=$row["sectionid"].",".$row["sectionname"];
		$arrORG[$ORG][$n]=$idORG;
	}

	$toolid=getMyCookies("toolid");
		
	if($_POST["save"] || $_GET["action"] == "change"){
		$toolid=$_POST['toolid'];
		$toolname=$_POST['toolname'];
		$typeofitem=$_POST['typeofitem'];
		$ownership=$_POST['ownership'];
		$location=$_POST['location'];
		$condition=$_POST['condition'];
		$category=$_POST['category'];
		$resources=$_POST['resources'];
		$periodeofuse=$_POST['periodeofuse'];
		$periodeunit=$_POST['periodeunit'];
		$companyid=$_POST['companyid'];
		$positionid=$_POST['positionid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$titleid=$_POST['titleid'];
		$username=$_POST['username'];
		$dated=$_POST['dated'];
		$imagedir=$_POST['imagedir'];
		$descr=$_POST['descr'];
		$storepurc=$_POST['storepurc'];
		$addresspurc=$_POST['addresspurc'];
		$pricepurc=$_POST['pricepurc'];
		$waranty=$_POST['waranty'];
		$colorEquip=$_POST['colorEquip'];
		$model=$_POST['model'];
		$modelnum=$_POST['modelnum'];
		$serialnum=$_POST['serialnum'];
		$barcodenum=$_POST['barcodenum'];
		$returnback=$_POST['returnback'];
	}else{
		$sqlquery="SELECT * FROM `tbequipment` WHERE `toolid`='$toolid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$toolid=$data['toolid'];
			$toolname=$data['toolname'];
			$typeofitem=$data['typeofitem'];
			$ownership=$data['ownership'];
			$location=$data['location'];
			$condition=$data['condition'];
			$category=$data['category'];
			$resources=$data['resources'];
			$periodeofuse=$data['periodeofuse'];
			$periodeunit=$data['periodeunit'];
			$companyid=$data['companyid'];
			$positionid=$data['positionid'];
			$divisionid=$data['divisionid'];
			$deptid=$data['deptid'];
			$titleid=$data['titleid'];
			$empid=$data['empid'];
			$name=$data['name'];
			$username=$data['username'];
			$dated=$data['dated'];
			$imagedir=$data['imagedir'];
			$descr=$data['descr'];
			$storepurc=$data['storepurc'];
			$addresspurc=$data['addresspurc'];
			$pricepurc=$data['pricepurc'];
			$waranty=$data['waranty'];
			$colorEquip=$data['colorEquip'];
			$model=$data['model'];
			$modelnum=$data['modelnum'];
			$serialnum=$data['serialnum'];
			$barcodenum=$data['barcodenum'];
			$returnback=$data['returnback'];
			$img=$data['imagedir'];
			
		}
	}
	
	if ($_POST['save']) {
		save(); 
	}
	
	function save() {
		global $toolid; global $toolname; global $typeofitem; global $ownership; global $location; global $condition;
		global $category; global $resources; global $periodeofuse; global $periodeunit; global $companyid;
		global $positionid; global $divisionid; global $deptid; global $titleid; global $empid; global $name;
		global $username; global $dated; global $imagedir; global $descr;
		global $storepurc; global $addresspurc; global $pricepurc; global $waranty; global $colorEquip; global $model;
		global $modelnum; global $serialnum; global $barcodenum; global $arrmenuupd; global $fndmenu; global $arrmenuwrt;
		global $returnback;

		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
		$destination="image/picture/employee/";
		$file_content="";
		$filesave=", ";
	
		if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				$new=$destination . $toolid . ".jpg";
				$temp=@move_uploaded_file($tmp_name, $new);
				
				if($temp){
					compress_image($new, 80);
				}
			}
		}else{
			$temp=true;	
		}
		
	  	if($temp){
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
			$id=getMyCookies("toolid");
			$access=1;
			
			if($id != $toolid){
				$query="select count(*) as ttl from `tbequipment` where `toolid` = '$toolid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				
				if($r["ttl"] > 0){
					$msg="Employee ID has used by another employee..";
					echo "<script language='javascript'>alert('Employee ID has used by another employee..');</script>";
					$access=0;
				}
			}
			
			if ($access == 1){
				if (getMyCookies("toolid")!=""){ 
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
						
					if ($authorized==1){
						$sqlquery="UPDATE `tbequipment` SET  ";
						$sqlquery.="`toolid`='$toolid', `toolname`='$toolname', `typeofitem`='$typeofitem', `ownership`='$ownership', ";
						$sqlquery.="`location`='$location', `condition`='$condition', `category`='$category', `resources`='$resources', ";
						$sqlquery.="`periodeofuse`='$periodeofuse', `periodeunit`='$periodeunit', ";
						$sqlquery.="`companyid`='$companyid', `positionid`='$positionid', `divisionid`='$divisionid', ";
						$sqlquery.="`deptid`='$deptid', `titleid`='$titleid', `empid`='$empid', `name`='$name', ";
						$sqlquery.="`username`='$username', `dated`='$now'".$filesave."`descr`='$descr', ";
						$sqlquery.="`storepurc`='$storepurc', `addresspurc`='$addresspurc', `pricepurc`='$pricepurc', ";
						$sqlquery.="`waranty`='$waranty', `colorEquip`='$colorEquip', `model`='$model', `returnback`='$returnback', ";
						$sqlquery.="`modelnum`='$modelnum', `serialnum`='$serialnum', `barcodenum`='$barcodenum' WHERE `toolid`='$id'";
						$mysql=sql_query($sqlquery);
						
						if ($mysql){ 			
							echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbequipmentlist.php';</script>";
						}else{
							echo "<script language='javascript'>alert('Save process fail..');</script>";
							
							if(empty($msg)){
								$msg="Save process fail..";
							}
						}
						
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
						$sqlquery="INSERT INTO `tbequipment`(`toolid`, `toolname`, `typeofitem`, `ownership`, ";
						$sqlquery.="`location`, `condition`, `category`, `resources`, `periodeofuse`, `periodeunit`, `companyid`, ";
						$sqlquery.="`positionid`, `divisionid`, `deptid`, `titleid`, `empid`, `name`, `username`, `dated`, ";
						$sqlquery.="`imagedir`, `descr`, `storepurc`, `addresspurc`, `pricepurc`, `waranty`, ";
						$sqlquery.="`colorEquip`, `model`, `modelnum`, `serialnum`, `barcodenum`, `returnback`) ";
						$sqlquery.=" VALUES ('$toolid', '$toolname', '$typeofitem', '$ownership', ";
						$sqlquery.="'$location', '$condition', '$category', '$resources', '$periodeofuse', '$periodeunit', '$companyid', ";
						$sqlquery.="'$positionid', '$divisionid', '$deptid', '$titleid', '$empid', '$name', '$username', '$dated', ";
						$sqlquery.="'$file_content', '$descr', '$storepurc', '$addresspurc', '$pricepurc', '$waranty', ";
						$sqlquery.="'$colorEquip', '$model', '$modelnum', '$serialnum', '$barcodenum', '$returnback')";
						$mysql=sql_query($sqlquery);
						
						if ($mysql){ 			
							echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbequipmentlist.php';</script>";
						}else{
							echo "<script language='javascript'>alert('Save process fail..');</script>";
							if(empty($msg)){$msg="Save process fail..";}
						}
						
						$aktif=0;
					}else{
						$msg="You don't have access to write data..";	
						echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
					}
				}
			}			
		}else{
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		}
	}
	
?>
<html>
<head>
<title>Employee -> Master Employee</title>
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

var s5_taf_parent = window.location;
function popup_print() {
window.print('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipment.php','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
	
</script>
<style>
	.component_form{
		border:1px solid #CCC;
		width:850px; 
		overflow:auto;
	}
	
	.separator{
		clear:both;
		height:10px;
	}
	
	.primary_input{
		color:#F00000;
	}
</style>
</head>
    
<body>
<p class="title_top_content">Equipment</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipment.php&action=change" name="frmTable" enctype="multipart/form-data">
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="4" class="title_in_box1">Equipment Information</td>
			</tr>
			<tr>
				<td width="148" height="25">
					<strong>Equipment ID</strong>
				</td>
				<td width="269" >
					<input name="toolid" type="text" id="toolid" onKeyPress="return NotSpace(event)" value="<?php echo $toolid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td colspan="2" rowspan="6" align="right">
					<span style="padding:0">
						<img src="function_file/function_setimage.php?action=equipment&id=<?php echo $toolid;?>" alt="Images Employee"  title="Images Applicant" width="187" height="138" style="border:#CCC 1px solid" longdesc="image/default.jpg" />
					</span>
				</td>
			</tr>
			<tr>
				<td height="25">
					<strong>Equipment Name</strong>
				</td>
				<td>
					<input name="toolname" type="text" id="toolname" value="<?php echo $toolname; ?>" size="34"/>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td width="148" height="25">
					<strong>Type of item</strong>
				</td>
				<td>
					<select name="typeofitem" id="typeofitem">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequiptype`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($typeofitem))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
			</tr>
			<tr>
				<td height="25">
					<strong>Ownership</strong>
				</td>
				<td>
					<select name="ownership" id="ownership">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipownership`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($ownership))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span></td>
			</tr>
			<tr>
				<td height="25">
					<strong>Location</strong>
				</td>
				<td>
					<select name="location" id="location">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequiplocation`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($location))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span></td>
			</tr>
			<tr>
				<td height="25">
					<strong>Condition</strong>
				</td>
				<td>
					<select name="condition" id="condition">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipcond`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($condition))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="25">
					<strong>Category</strong>
				</td>
				<td>
					<select name="category" id="category">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipcategory`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($category))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
				<td align="right">
					<input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
					<input class="textbox" type="file" name="image" size="19">
				</td>
			</tr>
			<tr>
				<td height="25">
					<strong>Resource</strong>
				</td>
				<td>
					<select name="resources" id="resources">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipresource`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($resources))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="25">
					<strong>Periode of Use</strong>
				</td>
				<td>
					<input name="periodeofuse" type="text" id="periodeofuse" onKeyPress="return NotSpace(event)" value="<?php echo $periodeofuse; ?>" size="5" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
					<select name="periodeunit" id="periodeunit">
						<option value=""></option>
						<?php 
							$sqlquery="SELECT DISTINCT(`descr`) FROM `tbequipperiode`";
							$Rquery=sql_query($sqlquery);
							
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['descr'])==strtolower($periodeunit))?"selected":"";
								echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
							} 
						?>
					</select>
					<span class="primary_input">&nbsp;&nbsp;&nbsp;* 
						<input type="checkbox" name="returnback" id="returnback"  <?php if($returnback=='on') echo "checked";?>>
						<label for="return">Be returned</label>
					</span>
				</td>
			</tr>
		</table>
  </div>
  <div class="separator"></div>
  <div class="component_form">
			<table width="850" border="0" cellspacing="2" cellpadding="2" >
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box1">Used to</td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
          <tr>
            <td width="149" height="27"><strong>Company</strong></td>
            <td width="286" style="padding:0"><?php
				if(strtolower($keico_username)!="everyone"){
					$companyids_e=explode(",",$companyids);
					$companyids_name=$companyids_e[1];
			?>
					<input type="text" name="companyid" value="<?php echo $companyids_name;?>" size="34"/>
             
              <?php
				}else{
					echo "<input type=\"text\" name=\"companyid\" value=\"$companyid\" size=\"34\" style=\"background:#FFF;\" readonly />";
				}
			?></td>
            <td width="169" height="27"><strong>Department</strong></td>
            <td width="217" style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				
				if(strtolower($keico_username)!="everyone"){

			?>
              <select name="deptid" id="deptid" onChange="frmTable.submit();">
                <?php 
				
				$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$posid'";
				$Rquery=sql_query($sqlquery);
				$data=sql_fetch_array($Rquery);
				$levelpos=$data['grade'];
				
				if($levelpos<=5){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$dept=$data['deptid'].','.$data['deptname'];
						
							$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
							echo "<option value=\"$dept\" $ya> $dept</option>";
						
					} 
				}else if(trim($posid)==""){
					echo "<option value=\"\"></option>";
				}else{
					echo "<option value=\"\"> All Branch</option>";
				}
			?>
              </select>
              <?php
				}else{
					if($levelpos>5){
						echo "<input type=\"text\" name=\"deptid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
          </tr>
          <tr>
            <td height="27"><strong>Position</strong></td>
            <td style="padding:0"><?php								
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="positionid" id="positionid" onChange="frmTable.submit();">
                <option value=""></option>
                <?php 		


				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}


				for($i=1;$i<=count($arrPos);$i++){ 
					$pos=$arrPos[$i];
					$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos</option>";
				} 
			?>
              </select>
              <?php
				}else{
					echo "<input type=\"text\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
				}
			?></td>
            <td height="27"><strong>Title</strong></td>
            <td style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="titleid" id="titleid">
                <?php 	
				
				if($levelpos>5){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbttitlea` where `positionid` = '$positionid' order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$title=$data['titleid'].','.$data['titlename'];
						$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
						echo "<option value=\"$title\" $ya> $title</option>";
					} 				
				}else if($levelpos<=5){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$title=$data['titleid'].','.$data['titlename'];
						$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
						echo "<option value=\"$title\" $ya> $title</option>";
					} 
				}else if(trim($posid)==""){
					echo "<option value=\"\"></option>";
				}else{
					echo "<option value=\"\"> All Branch</option>";
				}
			?>
              </select>
              <?php
				}else{
					
					if($levelpos>5){
						echo "<input type=\"text\" name=\"titleid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input type=\"text\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
          </tr>
          <tr>
            <td height="27"><strong>Division</strong></td>
            <td style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="divisionid" id="divisionid" onChange="frmTable.submit();">
                <?php 				
			
				if($levelpos>5){
					echo "<option value=\"\"> All Branch</option>";
				}else{
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
					$Rquery=sql_query($sqlquery);

					while($data=sql_fetch_array($Rquery)){ 
						$div=$data['divisionid'].','.$data['divisionname'];
						$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
						echo "<option value=\"$div\" $ya> $div</option>";
					}
				}
			?>
              </select>
              <?php
				}else{
				
				if($levelpos>5){
						echo "<input type=\"text\" name=\"divisionid\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input type=\"text\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
            <td height="27"><strong>Emp ID</strong></td>
            <td height="27"><input name="empid" type="text" id="empid" onKeyPress="return EmailValue(event)" value="<?php echo $empid; ?>" size="34" maxlength="42"/></td>
          </tr>
          <tr>
            <td height="27">&nbsp;</td>
            <td style="padding:0">&nbsp;</td>
            <td height="27"><strong>Name</strong></td>
            <td height="27"><input name="name" type="text" id="name" onKeyPress="return EmailValue(event)" value="<?php echo $name; ?>" size="34" maxlength="42"/></td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
        </table>
	</div>
    <div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2" >
			<tr>
				<td bgcolor="#F3F3F3" height="30" class="title_in_box1">Equipment Description</td>
			</tr>
			<tr>
				<td height="5"></td>
			</tr>
			<tr>
				<td height="27">
					<textarea name="descr" id="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)" style="width:100%; background:#FFF;"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?>>
						<?php echo $descr; ?>
					</textarea>
				</td>
			</tr>
		</table>
	</div>
	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2" >
			<tr>
				<td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box1">Equipment Details Information</td>
			</tr>
			<tr>
				<td width="152" height="27">
					<strong>Store of Purchases</strong>
				</td>
				<td>
					<input name="storepurc" type="text" id="storepurc"  value="<?php echo $storepurc; ?>" size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?> />
				</td>
				<td>
					<strong>Color</strong>
				</td>
				<td width="217">
					<input name="colorEquip" type="text" id="colorEquip"  value="<?php echo $colorEquip; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Address of Purchase</strong>
				</td>
				<td>
					<input name="addresspurc" type="text" id="addresspurc"  value="<?php echo $addresspurc; ?>" size="34" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF;\" readonly";?>/>
				</td>
				<td>
					<strong>Model</strong>
				</td>
				<td width="217">
					<input name="model" type="text" id="model"  value="<?php echo $model; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Purchase Price</strong>
				</td>
				<td width="282">
					<input name="pricepurc" type="text" id="pricepurc"  value="<?php echo $pricepurc; ?>" size="34" maxlength="42"/>
				</td>
				<td width="170">
					<strong>Model Number</strong>
				</td>
				<td width="217">
					<input name="modelnum" type="text" id="modelnum"  value="<?php echo $modelnum; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Waranty</strong>
				</td>
				<td width="282">
					<input name="waranty" type="text" id="waranty"  value="<?php echo $waranty; ?>" size="34" maxlength="42"/>
				</td>
				<td>
					<strong>Serial Number</strong>
				</td>
				<td width="217">
					<input name="serialnum" type="text" id="serialnum"  value="<?php echo $serialnum; ?>" size="34" maxlength="42"/>
				</td>
			</tr>
			<tr>
				<td>
					<strong>Barcode Number</strong>
				</td>
				<td width="217">
					<input name="barcodenum" type="text" id="barcodenum" value="<?php echo $barcodenum; ?>" size="34"/>
				</td>
			</tr>
		</table>
	</div>
	<div class="separator"></div>
	<div class="component_form">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" class="title_in_box2"></td>
			</tr>
			<tr>
				<td>
					<input type="submit" name="save" class="button_add" value="Save">
					<input type="submit" name="reload" class="button_other" value="Reload">
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmentlist.php'">
					<input type="button" class="button_other" value="Print" onClick="popup_print()"/>
					<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					<span class="primary_input"><br /><br />
					&nbsp;&nbsp;&nbsp;* = Required</span>
				</td>
			</tr>
		</table>
	</div>
</form>
</body>
</html>