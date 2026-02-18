<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipneedlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Needed By Employees";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbequipneedlista.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbequipneedlista.php';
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
	
	if($_GET["action"]=="addequipment"){
		$form=strtolower($_GET["form"]);
		
		if($form=="equipment"){
			$a=$_GET["toolid"]; $b=$_GET["toolname"]; $c=$_GET["category"]; $d=$_GET["ownership"];

			$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid' AND `toolid`='$a'";
			$Rquery=sql_query($query);
			$counttable=sql_num_rows($Rquery);

			if ($counttable<=0) {
			  $query="INSERT INTO `tbequipempneed` (`toolid`, `toolname`, `quantity`, `ownership`, `category`, `condition`";
			  $query.=", `title`, `empid`, `username`, `dated`) VALUES ('$a', '$b', '1', '$d'";
			  $query.=", '$c', '', '$titleid', '$empid', '', '')";
			  $mysql=sql_query($query);
			}
		}
	}

	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		
		if($form=="equipment"){
			$a=$_GET["toolid"]; $b=$_GET["toolname"]; $c=$_GET["category"]; $d=$_GET["ownership"];
			$query="delete from `tbequipempneed` where `empid`='$empid' and `toolid`='$a'";
			sql_query($query);
		}
	}

	if($_POST["reset"]){
		$query="delete from `tbequipempneed` where `empid`='$empid'";
		sql_query($query);
	}


	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
	
	$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid'";
	$Rquery=sql_query($query);
	$counttable=sql_num_rows($Rquery);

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
				margin-top:20px;
			}
			
			#divTitle{
				width:100%; 
				line-height:30px; 
				color:#116B8D; 
				border-bottom:2px double #CCCCCC; 
				font-weight:bold; 
				text-align:center; 
				margin-left:-10px;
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
			
			#tdTitle{
				color:#FFF;
				background:#116B8D;
				border:1px solid #CCC;
			}
			
			#tableListEquip{
				border:1px solid #CCC;
			}
			
			#trListEquip{
				background:url(images/field.png); 
				text-align:center;
			}
			
			.textEquip{
				border:none; 
				font-size:11px; 
				width:100%; 
				font-family:Verdana, Geneva, sans-serif; 
				width:100%;
			}
		</style>
		<script type="text/javascript">
			function gotoLink(varParam, varPage){
				var linkPage='';
				var empid = document.getElementById('empid').value;
				
				if(varPage == 'equipment'){linkPage='equipment.php?menu=tbequipadda.php&id='+empid;}
				window.location=linkPage + "&" + varParam;
			}
		</script>
	</head>
	<body>
		<div id="divTitle">
			EQUIPMENT NEEDED BY EMPLOYEES
		</div>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempequipneeda.php">
			<div id="divForm">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td id="tdTitle" height="30" colspan="4">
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
						<td height="22">
							<strong>Department</strong>
						</td>
						<td width="270">
							<input name="deptid" type="text" id="deptid" value="<?php echo $deptid; ?>" size="40" <?php echo $property;?>/>
						</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td scope="row">
							<strong>Title</strong>
						</td>
						<td width="270">
							<input name="titleid" type="text" id="titleid" value="<?php echo $titleid; ?>" size="40" <?php echo $property;?>/>
						</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
				</table>
			</div>
			<div id="divListEquip">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td id="tdListEquip" height="30">
							<strong>List of Submited Equipment</strong>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<a href="javascript:void();" onClick="gotoLink('', 'equipment')">
								<img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;
								<span style="vertical-align:middle; line-height:18px">ADD EQUIPMENT</span>
							</a>
							<br />
							<br />
							<table id="tableListEquip" width="100%" cellspacing="1" cellpadding="1" border="0" bordercolor="#CCCCCC">
								<tr id="trListEquip">
									<td width="18%" height="25">
										<strong>Tool ID</strong>
									</td>
									<td width="21%">
										<strong>Tool Name</strong>
									</td>
									<td width="26%">
										<strong>Category</strong>
									</td>
									<td width="27%">
										<strong>Ownership</strong>
									</td>
									<td width="8%">
										<strong>Setting</strong>
									</td>
								</tr>
								<?php
									$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid'"; 
									$mysql=sql_query($query);
									
									while($r=sql_fetch_array($mysql)){
								?>
										<tr>
											<td height="25" style="padding:0">
												<input name="t1" type="text" class="textEquip" id="t1"  value="<?php echo $r['toolid'];?>" size="15" readonly>
											</td>
											<td style="padding:0">
												<input name="t2" type="text" class="textEquip" id="t2"  value="<?php echo $r['toolname'];?>" size="25" readonly>
											</td>
											<td style="padding:0">
												<input name="t3" type="text" class="textEquip" id="t3"   value="<?php echo $r['category'];?>" size="45" readonly>
											</td>
											<td style="padding:0">
												<input name="t4" type="text" class="textEquip" id="t4"  value="<?php echo $r['ownership'];?>" size="45" readonly>
											</td>
											<td align="center" style="padding:0">
												<a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&toolid=<?php echo $r['toolid'];?>&toolname=<?php echo $r['toolname'];?>&category=<?php echo $r['category'];?>&ownership=<?php echo $r['ownership'];?>', 'equipment')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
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
							<input type="submit" name="reload" value="Reload" class="button_add">
							<input type="button" name="back" value="Back to list" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogequipment.php&empid=<?php echo $empid;?>'" class="button_delete">
							<input type="reset" name="reset" value="Reset" id="reset" class="button_other">
						</td>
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