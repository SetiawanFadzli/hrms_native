<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipneedlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Needed By Employees";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipneedlista.php"); exit;}
	
	$empid=$_GET['id'];
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipneedlista.php';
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
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
	
	$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid'";
	$Rquery=sql_query($query);
	$counttable=mysql_num_rows($Rquery);

	$countrec=0;
	$arrtoolid=array();
	$arrtoolname=array();
	$arrownership=array();
	$arrcategory=array();
	$arrcondition=array();
	
	if ($counttable<=0) {
		$query="SELECT * FROM `tbequipment` WHERE `empid`='$empid'"; 
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `positionid`='$positionid'"; 
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `empid`='' and `companyid`='$companyid' and `positionid`=''";
		$query.=" and `divisionid`='$divisionid' and `deptid`='$deptid' and `titleid`='$titleid' ";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `empid`='' and `companyid`='$companyid' and `positionid`=''";
		$query.=" and `divisionid`='$divisionid' and `deptid`='$deptid' and `titleid`='' ";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `empid`='' and `companyid`='$companyid' and `positionid`=''";
		$query.=" and `divisionid`='$divisionid' and `deptid`='' and `titleid`='' ";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `empid`='' and `companyid`='$companyid' and `positionid`=''";
		$query.=" and `divisionid`='' and `deptid`='' and `titleid`='' ";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}

		$query="SELECT * FROM `tbequipment` WHERE `empid`='' and `companyid`='' and `positionid`=''";
		$query.=" and `divisionid`='' and `deptid`='' and `titleid`='' ";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$countrec++;
			$arrtoolid[$countrec]=$r['toolid'];
			$arrtoolname[$countrec]=$r['toolname'];
			$arrownership[$countrec]=$r['ownership'];
			$arrcategory[$countrec]=$r['category'];
			$arrcondition[$countrec]=$r['condition'];
		}
		
		for ($i=1;$i<=$countrec;$i++) {
			$query="INSERT INTO `tbequipempneed` (`toolid`, `toolname`, `quantity`, `ownership`, `category`, `condition`";
			$query.=", `title`, `empid`, `username`, `dated`) VALUES ('$arrtoolid[$i]', '$arrtoolname[$i]', '1', '$arrownership[$i]'";
			$query.=", '$arrcategory[$i]', '$arrcondition[$i]', '$titleid', '$empid', '', '')";
			$mysql=sql_query($query);
		}
	}
?>
<html>
	<head>
		<title>Employee - All Log Employee</title>
		<?php echo $grabber; ?>
		<style type="text/css">
			img{border:0;}
			a:link, a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
			
			#divForm{
				border:1px solid #CCC; 
				width:850px; 
				overflow:auto;
			}
			
			#divListEquip{
				border:1px solid #CCC; 
				width:850px; 
				overflow:auto;
			}
			
			#tdListEquip{
				color:#FFF;
				background:#116B8D;
				border:1px solid #CCC;
			}
			
			#divControlForm{
				border:1px solid #CCC; 
				width:850px; 
				overflow:hidden;
			}
			
			#tdControlForm{
				color:#FFF;
				background:#116B8D;
				border:1px solid #CCC;
			}
		</style>
		<script language="javascript">	
			function gotoLink(varParam, varPage){
				if(varPage == 'equipment'){
					window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneeda.php&id=<?php echo $_GET['id'];?>&action=addequipment&form=' + varPage + "&" + varParam;
				}
			}
		</script>	
	</head>
	<body>
		<p class="title_top_content">EQUIPMENT NEEDED BY EMPLOYEES</p>
		<div id="divForm">
			<table width="850" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
				</tr>
				<tr>
					<td height="5" colspan="4"></td>
				</tr>
				<tr>
					<td width="123"><strong>Emp ID</strong></td>
					<td width="270">
						<input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/>
					</td>
					<td width="161">
						<strong>Immediate Supervisor</strong>
					</td>
					<td>
						<input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/>
					</td>
				</tr>
				<tr>
					<td scope="row">
						<strong>Full Name</strong>
					</td>
					<td width="270">
						<input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/>
					</td>
					<td scope="row">
						<strong>Place Of Job</strong>
					</td>
					<td>
						<input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/>
					</td>
				</tr>
				<tr>
					<td scope="row">
						<strong>Company</strong>
					</td>
					<td width="270">
						<input name="companyid" type="text" id="companyid" value="<?php echo $companyid; ?>" size="40" <?php echo $property;?>/>
					</td>
					<td>
						<strong>Job Description</strong>
					</td>
					<td width="270" rowspan="5" valign="top">
						<textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea>
					</td>
				</tr>
				<tr>
					<td scope="row">
						<strong>Position</strong>
					</td>
					<td width="270">
						<input name="positionid" type="text" id="positionid" value="<?php echo $positionid; ?>" size="30" <?php echo $property;?>/>
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td scope="row">
						<strong>Division</strong>
					</td>
					<td>
						<input name="divisionid" type="text" id="divisionid" value="<?php echo $divisionid; ?>" size="40" <?php echo $property;?>/>
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td height="22"><strong>Department</strong></td>
					<td width="270">
						<input name="deptid" type="text" id="deptid" value="<?php echo $deptid; ?>" size="40" <?php echo $property;?>/>
					</td>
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
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneeda.php">
			<div id="divListEquip">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" id="tdListEquip">
							<strong>List of Given Equipment</strong>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
								<tr style="color:#F00; background:url(images/field.png);">
									<td width="18%" height="25"><strong>Tool ID</strong></td>
									<td width="21%"><strong>Tool Name</strong></td>
									<td width="26%"><strong>Category</strong></td>
									<td width="27%"><strong>Ownership</strong></td>
									<td width="8%"><strong>Setting</strong></td>
								</tr>
								<?php
									$query="SELECT * FROM `tbequipment`"; 
									$mysql=sql_query($query);
									
									while($r=sql_fetch_array($mysql)){
								?>
										<tr>
											<td height="25" style="padding:0">
												<input name="t1" type="text" id="t1"  value="<?php echo $r['toolid'];?>" size="15" readonly>
											</td>
											<td style="padding:0">
												<input name="t2" type="text" id="t2"  value="<?php echo $r['toolname'];?>" size="25" readonly>
											</td>
											<td style="padding:0">
												<input name="t3" type="text" id="t3"  value="<?php echo $r['category'];?>" size="45" readonly>
											</td>
											<td style="padding:0">
												<input name="t4" type="text" id="t4"  value="<?php echo $r['ownership'];?>" size="45" readonly>
											</td>
											<td align="center" style="padding:0;"><a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&toolid=<?php echo $r['toolid'];?>&toolname=<?php echo $r['toolname'];?>&category=<?php echo $r['category'];?>&ownership=<?php echo $r['ownership'];?>', 'equipment')" onMouseOver="this.cursor.style='pointer'"><img src="image/check.jpg" width="19" height="19" title="Add Records" style="vertical-align:middle"></a>
												&nbsp;
											</td>
										</tr>
								  <?php
									}
								  ?>
							</table>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div id="divControlForm">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" id="tdControlForm"><strong>Control Form</strong></td>
					</tr>
					<tr>
						<th height="5" class="asADS" scope="row"></th>
					</tr>
					<tr>
						<td class="asADS"><input type="submit" name="reload" value="   reload   " class="button_other">
							<input type="button" name="back" value=" back to list" onClick="window.history.go(-1)" class="button_add"></td>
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