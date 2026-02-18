<?php
	include "function_file/function_getsys.php";
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}elseif(strtolower($_GET["action"]) == "findemp2"){
		$findid=$_POST['tfind2'];
		$load="onLoad='showFind2();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if($_POST['view']){
	
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$startdate_years = $_POST['startdate_years'];
		$startdate_month = $_POST['startdate_month'];
		$enddate_years = $_POST['enddate_years'];
		$enddate_month = $_POST['enddate_month'];
		
		$daycount=cal_days_in_month(CAL_GREGORIAN, $enddate_month, $enddate_years);
		if(strlen($startdate_month==1)){
			$startdate_month="0".$startdate_month;
			
		}
		
		if(strlen($enddate_month==1)){
			$enddate_month="0".$enddate_month;
			
		}
		$dt1=$startdate_years."-".$startdate_month."-01";		
		$dt2=$enddate_years."-".$enddate_month."-".$daycount;
		
		setMyCookies("datepickerpay",$dt1);
		setMyCookies("datepickerpay2",$dt2);

		/*setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);*/
		
		header("location:".$uri."?menu=rptrecapapparpt.php&&empid=$empid&&division=$divisionid&&dt1=$dt1&&dt2=$dt2");
	}
	
	if($_GET['action']=="change"){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		
		

		setMyCookies("empidpay", $empid);
		setMyCookies("companyidpay", $companyid);
		setMyCookies("divisionidpay", $divisionid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
	}
	
	
	
	if ($_GET["action"]=="selected"){
		setMyCookies("empidtra", $_POST["empid"]);
		setMyCookies("nametra", $_POST["name"]);
		setMyCookies("companytra", $_POST["companyid"]);
		setMyCookies("divisiontra", $_POST["divisionid"]);
		setMyCookies("depttra", $_POST["deptid"]);
		setMyCookies("titletra", $_POST["titleid"]);		
	}else if ($_GET["action"]=="selected2"){		
		setMyCookies("norequesttra", $_POST["norequest"]);
		setMyCookies("topictra", $_POST["topic"]);
		setMyCookies("companytra", $_POST["companyid"]);
		setMyCookies("divisiontra", $_POST["divisionid"]);
		setMyCookies("depttra", $_POST["deptid"]);
		setMyCookies("titletra", $_POST["titleid"]);
	}
	
	if (!empty($_GET["norequest"])){
		$norequest=$_GET["norequest"];
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid=$r['empid'];
		$topic=$r['topic'];
		
		setMyCookies("norequesttra",$norequest);
		
	}else if (!empty($_GET["empid"])){
		$empid=$_GET["empid"];
		
		setMyCookies("empidtra",$empid);
		
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$norequest=getMyCookies("norequesttra");
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$topic=$r['topic'];
		$companyid=getMyCookies("companytra");
		$divisionid=getMyCookies("divisiontra");
		$deptid=getMyCookies("depttra");
		$titleid=getMyCookies("titletra");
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
	
	if(empty($norequest)){$norequest="*";$topic="*";} 
	if(empty($empid)){$empid="*";$name="*";} 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
	<head>
		<title>Training -> Request Report</title>
		<?php echo $grabber;?>
		<script type="text/javascript">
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
				document.getElementById("srcEMP2").style.display="none";
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}

			function showFind2(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP2").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
			}
		</script>
	</head>
	<!--FORM=================================================================================================================-->
	<body <?php echo $load;?>>
		<p class="title_top_content">Employee Competency Report</p>
		<form method="POST" action="<?php echo $uri;?>?menu=rptrecapappa.php&action=change" runat="server" name="frmTRA">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<!--<tr>
							<td width="130" height="27"><strong>Request Number</strong></td>
							<td>
								<input name="norequest" id="norequest" type="text" value="<?php echo $norequest; ?>" size="22" readonly style="background:#FFF"/>
								<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
							</td>
						</tr>
						<tr>
							<td height="27" valign="top" style="padding-top:5px;"><strong>Topic</strong></td>
							<td style="padding-top:3px;">
								<textarea name="topic" readonly id="textarea" style="background:#FFF; width: 300px; height: 65px;"><?php echo $topic;?></textarea>
							</td>
						</tr>-->
						<tr>
							<td width="20%"><strong>Employee ID</strong></td>
							<td>
								<input name="empid" type="text" value="<?php echo $empid; ?>" size="22" readonly style="background:#FFF"/>
								<?php
									if(strtolower(getMyCookies("keico_username"))<>"everyone"){
								?>
								<input type="button" name="searchemp" id="search2" value="search" onClick="showFind2()">
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="27" valign="middle"><strong>Name</strong></td>
							<td>
								<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<?php
							if(strtolower(getMyCookies("keico_username"))<>"everyone"){
						?>
						<tr>
							<td height="27" valign="middle"><strong>Company</strong></td>
							<td>
								<select name="companyid" id="companyid" onChange="frmTRA.submit();">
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
							</td>
						</tr>
						<?php
						}
						?>
						<?php
							if(getMyCookies("keico_username")<>"everyone"){
						?>
								<tr>
									<td height="27"><strong>Division</strong></td>
									<td>
										<select name="divisionid" id="divisionid" onChange="frmTRA.submit();">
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
									<td height="27">
										<strong>Department</strong>
									</td>
									<td>
										<select name="deptid" id="deptid" onChange="frmTRA.submit();">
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
								<!--<tr>
									<td height="27"><strong>Title</strong></td>
									<td>
										<select name="titleid" id="titleid">
											<option value="">*</option>
												<?php 
													$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid' and `division`='$divisionid'";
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
									</td>
								</tr>-->
						  <?php
							}
						  ?>
						   <tr>
        <td height="27"><strong>Valid Date</strong></td>
        <td><strong>
          <select class="textbox" name="startdate_month">
            <?php 
			$months=array(1 => "January", "February", "March", "April", "May", 
						  "June", "July", "August", "September", "October", 
						  "November", "December");
						  
			foreach($months as $key => $value):
				$ya=($startdate_month==$key)? " selected": "";
				echo "<option value=\"{$key}\"{$ya}>{$value}</option>";
			endforeach;
		?>
          </select class="textbox">
          <select class="textbox" name="startdate_years">
            <?php
						for ($i=2000;$i<=(date("Y")+2);$i++)
						{
							if ($i == $startdate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
          </select class="textbox">
        </strong>&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;<strong>
        <select class="textbox" name="enddate_month">
          <?php 
			$months=array(1 => "January", "February", "March", "April", "May", 
						  "June", "July", "August", "September", "October", 
						  "November", "December");
			
			foreach($months as $key => $value):
				$enddate_month=date("m");
				$ya=($enddate_month==$key)? " selected": "";
				echo "<option value=\"{$key}\"{$ya}>{$value}</option>";
			endforeach;
		?>
        </select class="textbox">
        <select class="textbox" name="enddate_years">
          <?php
						for ($i=2000;$i<=2028;$i++)
						{
							$enddate_years=date("Y");
							if ($i == $enddate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
        </select class="textbox">
        </strong></td>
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
								<input type="submit" name="view" id="view" value="View" class="button_add" />
								<input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmTRA.action='<?php echo $uri;?>?menu=rptempcomparpt.php';frmTRA.submit();">
								<span style="color:#F00000;font-weight:bold"><br /><br />
									&nbsp;&nbsp;&nbsp;* = Required
								</span>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			<?php printListTra("frmTRA");?>
			<?php printListEmp("frmTRA",1);?>
		</form>
	</body>
	<!--END FORM===========================================================================================================-->
</html>