<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$empid=str_replace("*","",$_POST["empid"]);
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$page=1;
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$date_reimburse=getMyCookies("date_reimburse");
		$from_month=substr($date_reimburse,5,2);
		$from_years=substr($date_reimburse,0,4);
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if ($_GET['action']=="change"){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$stmnt=$_POST['stmnt'];
		$titleid=str_replace("*","",$_POST["titleid"]);
		$b=$_POST['from_month'];
		$y=$_POST['from_years'];
		$datefr=$y."-".$b;
		
		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("date_reimburse", $datefr);
	}
	
	if($_POST["view"]){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$stmnt=$_POST['stmnt'];
		$titleid=str_replace("*","",$_POST["titleid"]);
		$b=$_POST['from_month'];
		$y=$_POST['from_years'];
		$datefr=date("Y-m", mktime(0, 0, 0, $b, 1, $y));
		
		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("date_reimburse", $datefr);
		
		$SQL_PARAMETER_WHERE="";
		
		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.`empid`='$empid'";}
		if(!empty($divisionid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.`divisionid`='$divisionid'";}
		if(!empty($deptid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.`deptid`='$deptid'";}
		if(!empty($titleid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.`titleid`='$titleid'";}
		
		$WHERE="`tbpayreimbursea`.`stmnt`='$stmnt' AND `tbpayreimbursea`.`processed`='c' ";
  		$WHERE.="AND `tbpayreimbursea`.`approved`='c' AND `tbpayreimbursea`.`date_treat` like '$datefr%'";
		
		if (!empty($SQL_PARAMETER_WHERE)){
			$JOIN=" Inner Join `tbempinfa` ON `tbpayreimbursea`.`empid`=`tbempinfa`.`empid`";
		}
  
		setMyCookies("joinpay", $JOIN);
		setMyCookies("stmntpay", $stmnt);
		setMyCookies("querypay", $WHERE.$SQL_PARAMETER_WHERE);
		
		header("location:".$uri."?menu=rptpayreimbursearpt.php");
	}
	
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['titleid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
	if(empty($empid)){$empid="*";$name="*";} 	
	if(empty($from_month)) $from_month=date("m");
	if(empty($from_years)) $from_years=date("Y");
?>
<html>
	<head>
		<title>Reimburse -> List Of Transport</title>
		<?php echo $grabber;?>
		<script language="javascript">
			function changeBG(varID, varEvent){
				var IDBG=document.getElementById(varID);
				
				if (parseInt(varEvent)==1){
					IDBG.style.background="#F5F5F5";
				}else{
					IDBG.style.background="#FFFFFF";
				}
			}
	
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
	<!--FORM--===========================================================================================================================================================-->
	<body id="content" <?php echo $load;?>> 
		<p class="title_top_content">List of Transport Report</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=rptreimbursetransa.php&action=change" runat="server" name="frmPayroll">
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
							<td height="27" valign="middle">
								<strong>Company</strong>
							</td>
							<td>
								<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
								?>
										<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
								<?php
									}else{
								?>
										<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
											<?php 
												$comp= explode(",",$companyids);
												$i=0;
												
												if (!empty($companyids)){
												$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
												}else{
												$sqlquery="SELECT * FROM `tbtcompanya";
												}
												
												$Rquery=sql_query($sqlquery);
												while($data=sql_fetch_array($Rquery)){ 
													$compName=$data['companyname'];
													$companys=$data['companyid'].','.$data['companyname'];
													$find=array_search($compName,$ArrComp);
													if($find){
														$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
														echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
													}
												}
											?>
										</select>
								<?php
									}
								?>
							</td>
						</tr> 
						<tr>
							<td height="27">
								<strong>Division</strong>
							</td>
							<td>
								<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
								?>
										<input type="text" name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34"/>
								<?php
									}else{
								?>
										<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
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
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="27">
								<strong>Department</strong>
							</td>
							<td>
								<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
								?>
										<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
								<?php
									}else{
								?>
										<select name="deptid" id="deptid" onChange="frmPayroll.submit();">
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
								<?php
									}
								?>
								<input type="hidden" name="stmnt" id="stmnt" value="transport">
							</td>
						</tr>
						<tr>
							<td height="27">
								<strong>Position</strong>
							</td>
							<td>
								<?php
									if(strtolower(getMyCookies("keico_username"))=="everyone"){
								?>
										<input type="text" name="titleid" id="titleid" value="<?php echo $arremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
								<?php
									}else{
								?>
										<select name="titleid" id="titleid">
											<option value="">*</option>
											<?php 
												$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
												$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
												$Rquery=sql_query($sqlquery);
												
												while($data=sql_fetch_array($Rquery)){ 
													$titleName=$data['titlename'];
													$ada=array_search($titleName,$ArrTitle);
													if($ada){
														$titles=$data['titleid'].','.$data['titlename'];
														$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
														echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
													}
												} 
											?>
										</select>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="27"><strong>Date</strong></td>
							<td>
								<select class="textbox" name="from_month">
									<?php
										for($i=1;$i<=12;$i++){
											if($i==$from_month){$ya="selected";}else{$ya="";}
											$no=(strlen($i)==1)?"0".$i:$i;
											echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
										}
									?>
								</select class="textbox">
								<select class="textbox" name="from_years">
									<?php
										for($i=1995; $i <= date("Y") + 1;$i++){
											if($i==$from_years) $ya="selected"; else $ya=""; 
											echo "<option value=\"$i\" $ya> $i</option>";
										}
								  ?>
								</select class="textbox">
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
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td class="asADS">
								<input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
								<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptreimbursetransa.php';">
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmPayroll");?>
		</form>
		<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
	</body>
</html>