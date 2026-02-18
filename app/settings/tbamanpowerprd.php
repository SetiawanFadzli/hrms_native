<?php
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbamanpowerprd.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Man Power Periode";
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `hr_sec`.`tbsecusernamea`.`grpcompaccessa` = `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies")!=""){
		$hals="edit";
		$noletter=getMyCookies("nolettercookies");
	}else{
		$hals="new";
		$noletter=date("YmdHis");		   
	} 
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=(getMyCookies("keico_empid")!="")?getMyCookies("keico_empid"):$_POST['empid'];
	}
	
	$ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	$sqlquery="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept]=$data['sectionname'];
			}else if ($data['sectionstatus']=="title") {
				$ititle++; 
				$ArrTitle[$ititle]=$data['sectionname'];
			}
		}
	}
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$s="select * from `tbrctmanpowerplanninga`";
		$q=sql_query($s);
		$c=sql_num_rows($q);
		$mpp_id=date("YMDHis") . $c;
		$mpp_name=$_POST['mpp_name'];
		$mpp_month_fr=$_POST['month_fr'];
		$mpp_month_tl=$_POST['month_tl'];
		$mpp_year_fr=$_POST['year_fr'];
		$mpp_year_tl=$_POST['year_tl'];
		$mpp_companyid=$_POST['companyid'];
		$mpp_divisionid=$_POST['divisionid'];
		$mpp_deptid=$_POST['deptid'];
		$mpp_titleid=$_POST['titleid'];
		$username=getMyCookies("keico_username");
		$updated=date("Y-m-d");
		$id_mpp=$_POST['mpp_id'];
		
		if ($_POST['save']) {save();}   
	}elseif($_GET['action']=="change"){
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$mpp_month_fr=$_POST['month_fr'];
		$mpp_year_fr=$_POST['year_fr'];
		$mpp_month_tl=$_POST['month_tl'];
		$mpp_year_tl=$_POST['year_tl'];
	}else{
		$mpp_id=$_GET['id'];
		
		$s="SELECT * FROM `tbrctmanpowerplanninga` WHERE `mpp_id`='$mpp_id'";
		$q=sql_query($s);
		$r=sql_fetch_array($q);
		
		$mpp_name=$r['mpp_name'];
		$mpp_month_fr=$r['mpp_month_fr'];
		$mpp_month_tl=$r['mpp_month_tl'];
		$mpp_year_fr=$r['mpp_year_fr'];
		$mpp_year_tl=$r['mpp_year_tl'];
		$companyid=$r['mpp_companyid'];
		$divisionid=$r['mpp_divisionid'];
		$deptid=$r['mpp_deptid'];
		$titleid=$r['mpp_titleid'];
		$msgs="";
		
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
		
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	$leavecredit=0;//menampilkan leave credit
	$strsql="select * from `tbempinfa` where `empid`='$empid'";
	$Rquery=sql_query($strsql);
	while($data=sql_fetch_array($Rquery)){
		$leavecredit=$data['leavecredits'];
	}		

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $mpp_id; global $mpp_name; global $mpp_month_fr;
		global $mpp_month_tl; global $mpp_year_fr; global $mpp_year_tl; global $mpp_companyid;
		global $mpp_divisionid; global $mpp_deptid;	global $mpp_titleid; global $username;
		global $updated; global $id_mpp;
	
		if($id_mpp != ""){ //cari leave
			$sqlquery="UPDATE `tbrctmanpowerplanninga` SET `mpp_name`='$mpp_name', `mpp_month_fr`='$mpp_month_fr', `mpp_month_tl`='$mpp_month_tl', `mpp_year_fr`='$mpp_year_fr', `mpp_year_tl`='$mpp_year_tl', `mpp_companyid`='$mpp_companyid', `mpp_divisionid`='$mpp_divisionid', `mpp_deptid`='$mpp_deptid', `mpp_titleid`='$mpp_titleid' where `mpp_id`='$id_mpp'";
			$aktif=1;
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			$sqlquery="INSERT INTO `tbrctmanpowerplanninga` (`mpp_id`, `mpp_name`, `mpp_month_fr`, `mpp_month_tl`, `mpp_year_fr`, `mpp_year_tl`, `mpp_companyid`, `mpp_divisionid`, `mpp_deptid`, `mpp_titleid`, `username`, `updated`, `status`) VALUES('$mpp_id', '$mpp_name', '$mpp_month_fr', '$mpp_month_tl', '$mpp_year_fr', '$mpp_year_tl', '$mpp_companyid', '$mpp_divisionid', '$mpp_deptid', '$mpp_titleid', '$username', '$updated', '')";
			$aktif=0;
			
		}	
		
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbamanpowerprd.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}//end function

	function decrementleave($leaveid,$during,$empid){
		global $bolleave;	

		$leaveid=substr($leaveid,0,strlen($leaveid)-strlen(strstr($leaveid,",")));		
		$strsql="select * from `tbtleavea` where `tbtleavea`.`leaveid`='$leaveid'";
		$Rquery=sql_query($strsql);
		
		while($data=sql_fetch_array($Rquery)){		
			if ($data['reduceleave']==1){
				$bolleave=1;
			}else{ $bolleave=0;}
		}
		
		if ($bolleave==1){ //baru edit deh leave credit di employee
			$strsql="select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'";
			$Rquery=sql_query($strsql);
			
			while($data=sql_fetch_array($Rquery)){
				$hasil=$data["leavecredits"]-$during;
				$strsql="update `tbempinfa` set `tbempinfa`.`leavecredits`='$hasil'
				where `tbempinfa`.`empid`='$empid'";
				$hasil=sql_query($strsql);   				
			}
		}
	}

	function delete(){
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $noletter;global $descr;global $updateid;global $username;global $hal;
	  
		$cari="select * from `tbaleavea` where `noletter`='$noletter'";
		$Rquery=sql_query($cari);
		$data=sql_fetch_array($Rquery);
		
		decrementleave($data['leaveid'],$data['during']*-1,$empid); //Pengurangan cuti
	  
		$sqlquery="DELETE FROM `tbaleavea` WHERE `noletter`='$noletter'";    	  
		$hasil=sql_query($sqlquery);		
		
		if ($hasil){ 
			$msg="Delete process success..";
			Log_User("Delete", $hal, $empid." | ".$datepicker);
		}else{ 
			$msg="Delete process fail..";
		}
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
	<head>
		<title>Recruitment -> Man Power Periode</title>
		<?php echo $grabber; ?>
		<script language="javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			});
	
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
			}
	
			function gotoLocation(varLink){
				window.location=varLink;	
			}
	
			function changeBG(varID, varEvent){
				var IDBG=document.getElementById(varID);
				
				if (parseInt(varEvent)==1){
					IDBG.style.background="#F5F5F5";
				}else{
					IDBG.style.background="#FFFFFF";
				}
			}
	
			function tanyasave(){
				var id=document.getElementById("empid").value.replace(" ", "");
				
				if (id!=""){
					if(confirm("are you sure want save this data ?!")){
						return cekDate("datepicker");
					}else{
						alert('Required is empty..');
						return false;
					}
				}else{
					alert('Required is empty..');
					return false;
				}
			}
	
			function showDefault(){
				document.getElementById("container").style.visibility="visible";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.visibility="hidden";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
	
			function myOpenWindow() {
				myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
			}
		</script>
	</head>
	<!--FORM==============================================================================================================================================-->
	<body <?php echo $load;?>>
		<p class="title_top_content">Man Power Periode</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbamanpowerprd.php&&action=change" name="frmMNPRD">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Man Power Periode Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr style="display:none">
							<td  height="25"><strong>Man Power Id</strong></td>
							<td >
								<span style="color:#F00000">
							</td>
							<input type="hidden" name="mpp_id" value="<?php echo $mpp_id;?>"/>	
						</tr>
						<tr>
							<td height="25"><strong>Periode</strong></td>
							<?php
								$arr_month=array("01","02","03","04","05","06","07","08","09","10","11","12");
								$arr_month_txt=array("Jan","Feb","Mar","Apr","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
							?>
							<td>
								<select name="month_fr">
									<?php
										for($a=0;$a<11;$a++){
											if($mpp_month_fr==$arr_month_txt[$a]){
												$selected="selected='selected'";
											}else{
												$selected="";
											}
									?>
											<option value="<?php echo $arr_month_txt[$a];?>" <?php echo $selected;?>><?php echo $arr_month_txt[$a]?></option>
									<?php
										}
									?>
								</select>
								<select name="year_fr">
									<?php
										for($a=2000;$a<=(date("Y") + 10);$a++){
											if($mpp_year_fr==$a){
												$selected="selected='selected'";
											}else{
												$selected="";
											}
									?>
											<option value="<?php echo $a;?>" <?php echo $selected;?>><?php echo $a;?></option>
									<?php
										}
									?>
								</select>
								<select name="month_tl">
									<?php
										for($a=0;$a<11;$a++){
											if($mpp_month_tl==$arr_month_txt[$a]){
												$selected="selected='selected'";
											}else{
												$selected="";
											}
									?>
											<option value="<?php echo $arr_month_txt[$a];?>" <?php echo $selected;?>><?php echo $arr_month_txt[$a]?></option>
									<?php
										}
									?>
								</select>
								<select name="year_tl">
									<?php
										for($a=2000;$a<=(date("Y") + 10);$a++){
											if($mpp_year_tl==$a){
												$selected="selected='selected'";
											}else{
												$selected="";
											}
									?>
											<option value="<?php echo $a;?>" <?php echo $selected;?>><?php echo $a;?></option>
									<?php
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td width="136" height="25">
								<strong>Company</strong>
							</td>
							<td>
								<select name="companyid" id="companyid" onChange="frmMNPRD.submit();" class="select">
									<option value=""></option>
									<?php
										$pecah_company=explode(",",$companyids);
										$id_company=$pecah_company[0];
										$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$id_company' order by `branchfr`, `branchfrid` asc";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){ 
											$compName=$data['companyname'];
											$company=$data['companyid'].','.$data['companyname'];
											$fnd=@array_search($compName, $ArrComp);
												$ya=(strtolower($company)== strtolower($companyid))?"selected":"";
												echo "<option value=\"$company\" $ya>$compName</option>";
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="25">
								<strong>Division</strong>
							</td>
							<td>
								<select name="divisionid" id="divisionid" onChange="frmMNPRD.submit();" class="select">
									<?php 				
										if($levelpos<=5){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
											$Rquery=sql_query($sqlquery);
				
											while($data=sql_fetch_array($Rquery)){ 
												$divName=$data['divisionname'];
												$div=$data['divisionid'].','.$data['divisionname'];
												$fnd=@array_search($divName,$ArrDiv);
													$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
													echo "<option value=\"$div\" $ya>$divName</option>";
											}
										}else if(trim($posid)==""){
											echo "<option value=\"\"></option>";
										}else{
											$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid' and `divisionname` like '%all branch%'";
											$q=sql_query($sqlquery);
											$d=sql_fetch_array($q);
							
											if(trim($d['divisionid'])==""){
												$allbranch="1,All Branch";
											}else{
												$allbranch=$d['divisionid'].",".$d['divisionname'];
											}
											echo "<option value=\"$allbranch\"> All Branch</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="25">
								<strong>Department</strong>
							</td>
							<td>
								<select name="deptid" id="deptid" onChange="frmMNPRD.submit();" class="select">
									<?php 
										$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$posid'";
										$Rquery=sql_query($sqlquery);
										
										while($data=sql_fetch_array($Rquery)){
											$levelpos=$data['grade'];
										}
										
										if($levelpos<=5){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
											$Rquery=sql_query($sqlquery);
											
											while($data=sql_fetch_array($Rquery)){ 
												$deptName=$data['deptname'];
												$dept=$data['deptid'].','.$data['deptname'];
												$fnd=@array_search($deptName, $ArrDept);
													$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
													echo "<option value=\"$dept\" $ya> $deptName</option>";
											} 
										}else if(trim($posid)==""){
											echo "<option value=\"\"></option>";
										}else{
											$sqlquery="SELECT * FROM `tbtdepta` where (`branchfrid`='$divisionid' and `companyid`='$companyid') and `deptname` like '%all branch%' ";
											$q=sql_query($sqlquery);
											$d=sql_fetch_array($q);
											
											if(trim($d['divisionid']=="")){
												$allbranch="1,All Branch";
											}else{
												$allbranch=$data['deptid'].','.$data['deptname'];
											}
											echo "<option value=\"$allbranch\"> All Branch</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="25">
								<strong>Tittle</strong>
							</td>
							<td>
								<select name="titleid" id="titleid" class="select">
									<?php 	
										if($levelpos>5){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbttitlea` where `positionid` = '$positionid' order by `titleid` asc";
											$Rquery=sql_query($sqlquery);
											
											while($data=sql_fetch_array($Rquery)){ 
												$title=$data['titleid'].','.$data['titlename'];
												$title_name=$data['titlename'];
												$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
												echo "<option value=\"$title\" $ya>$title_name</option>";
												
											} 				
										}else if($levelpos<=5){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' order by `titleid` asc";
											$Rquery=sql_query($sqlquery);
						
											while($data=sql_fetch_array($Rquery)){ 
												$title=$data['titleid'].','.$data['titlename'];
												$title_name=$data['titlename'];
												$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
												echo "<option value=\"$title\" $ya>$title_name</option>";
											} 
										}else if(trim($posid)==""){
											echo "<option value=\"\"></option>";
										}else{
											echo "<option value=\"\"> All Branch</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td><strong>Name</strong></td>
							<td><input type="text" name="mpp_name" value="<?php echo $mpp_name;?>"/></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php 
									$query="SELECT * FROM `tbaleavea` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);	
									
									if($r["approved"] == '' || $r["approved"] == ' '){
								?>
										<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php 
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbamanpowerprd.php'" class="button_delete">
								<?php 
									if ($ttlwait>0){
										$link="frmTRA.action='".$uri."?menu=tbaleaveprocessa.php';frmTRA.submit();"
								?>
										<input type="button" name="show" id="show" value="show leave permit" onClick="<?php echo $link;?>" class="button_add">
								<?php
									}
								?>
								<a class='iframe' style="text-decoration:none;" href="<?php echo $uri; ?>?menu=tbaeventcalendar.php" title=""></a>
								<input name="workday" type="checkbox" id="workday" style="visibility:hidden" checked>
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmTAS");?> <!-- Form List Search emp-->
		</form>
	</body>
	<!--END FORM==============================================================================================================================================-->
</html>
