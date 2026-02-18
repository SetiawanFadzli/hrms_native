<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["view"] || $_GET['action']=='change'){
		$empid=str_replace("*", "", $_POST["empid"]);
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];

		setMyCookies("empidemp", $empid);
		setMyCookies("companyidemp", $companyid);
		setMyCookies("divisionidemp", $divisionid);
		setMyCookies("deptidemp", $deptid);
		setMyCookies("titleidemp", $titleid);
		setMyCookies("positionidemp", $positionid);
		
		if(!empty($empid)){
			$WHERE=" `tbempcareera`.`empid` = '$empid'";
		}
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and `companyid` = '$companyid'";
			}else{
				$WHERE.=" `companyid` = '$companyid'";
			}
		}
		if(!empty($divisionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `divisionid` = '$divisionid'";
			}else{
				$WHERE.=" `divisionid` = '$divisionid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `deptid` = '$deptid'";
			}else{
				$WHERE.=" `deptid` = '$deptid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `titleid` = '$titleid'";
			}else{
				$WHERE.=" `titleid` = '$titleid'";
			}
		}
		
		if(!empty($positionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `positionid` = '$positionid'";
			}else{
				$WHERE.=" `positionid` = '$positionid'";
			}
		}
	
		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
			header("location:".$uri."?menu=rptempmutationarpt.php");
			exit;
		}
	}else{
		$empid=getMyCookies("empidemp");
		$companyid=getMyCookies("companyidemp");
		$divisionid=getMyCookies("divisionidemp");
		$deptid=getMyCookies("deptidemp");
		$titleid=getMyCookies("titleidemp");
		$positionid=getMyCookies("positionidemp");
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$empid=$_POST["empid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
		$page=1;
	}
	
	clearMyCookies("queryemp");
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
	<head>
		<title>Employee -> Mutation Report</title>
		<?php echo $grabber;?>
		<script language="javascript">
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="block";
				wait.top="75px";
				content.display="none";
				container.display="none";
			}
	
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="none";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
		</script>
	</head>
	<!--FORM==================================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Mutation Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rptempmutationa.php&action=change" runat="server" name="frmEMP">
			<div id='container'>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="123" height="27"><strong>Employee ID</strong></td>
							<td width="713">
								<?php
									if(strtolower($keico_username) != "everyone"){
								?>
										<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
										<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
								<?php
									}else{
								?>
										<input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="27">
								<strong>Name</strong>
							</td>
							<td>
								<input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
							<td height="27" valign="middle"><strong>Company</strong></td>
							<td>
								<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
										list($compsid,$compsname)=explode(",",$companyids);
								?>
										<input type="text" name="companyid" id="companyid" value="<?php echo $compsname;?>" readonly="readonly" size="34"/>
								<?php
									}else{
								?>
										<select name="companyid" id="companyid" onChange="frmEMP.submit();">
											<?php 
												$comp= explode(",",$companyids);
												$i=0;
											
												if (!empty($companyids)){
													$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
												}else{
													$sqlquery="SELECT * FROM `tbtcompanya`";
													?><option value="" >*</option><?php
												}
												$Rquery=sql_query($sqlquery);
											
												while($data=sql_fetch_array($Rquery)){ 
													$compName=$data['companyname'];
													$companys=$data['companyid'].','.$data['companyname'];
													$find=array_search($compName,$ArrComp);
													if($find){
														$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
														echo "<option value='$companys' $ya> $compName</option>";
													}
												}
											?>
										</select>
								<?php
									}
								?>
							</td>
						</tr>
						<?php
							if(getMyCookies("keico_username")<>"everyone"){
						?>
						<tr>
							<td height="27"><strong>Division</strong></td>
							<td>
								<select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
									<option value="">*</option>
									<?php 
										$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){ 
											$divName=$data['divisionname'];
											$divs=$data['divisionid'].','.$data['divisionname'];
											$ketemu=array_search($divName,$ArrDiv);
											if($ketemu){
												$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
												echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
											}
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Department</strong></td>
							<td>
								<select name="deptid" id="deptid" onChange="frmEMP.submit();">
									<option value="">*</option>
									<?php 
										$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){ 
											$deptName=$data['deptname'];
											$depts=$data['deptid'].','.$data['deptname'];
											$ono=array_search($deptName,$ArrDept);
											if($ono){
												$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
												echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
											}
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="27">
								<strong>Position</strong>
							</td>
							<td>
								<select name="titleid" id="titleid">
									<option value="">*</option>
									<?php 
										$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
										$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){ 
											$titleName=$data['titlename'];
											$titles=$data['titleid'].','.$data['titlename'];
											$iso=array_search($titleName,$ArrTitle);
											
											if($iso){
												$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
												echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
											}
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
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td class="asADS"><input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
							<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri;?>?menu=rptempmutationa.php';frmEMP.submit();"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmEMP");?>
		</form>
		<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
	</body>
	<!--END FORM====================================================================================================================-->
</html>