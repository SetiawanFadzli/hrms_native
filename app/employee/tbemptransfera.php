<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("positionid"=>$d['positionid'],"divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"supervisor"=>$d['supervisor']);
	}
	
	$valuemenu="tbemplisttransfera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));	
	$hal="Employee Transfer";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplisttransfera.php"); exit;}

	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	
	$arrtptransfer[1]="Promotion";
	$arrtptransfer[2]="Demotion";
	$arrtptransfer[3]="Mutasi";
	$tptransfer=((getMyCookies("tptransfer")=="")?$arrtptransfer[1]:getMyCookies("tptransfer"));
	
	
	$empid=getMyCookies("empidcookies");
	$notransfer=getMyCookies("notransfercookies");
	if($_GET['action']=="edit"){
		$notransfer2=getMyCookies("notransfercookies");	
	}

	if($_GET["action"] == "change" || $_POST["save"]){		
		$empid=$_POST['empid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
		
		$company=$_POST['company'];
		$position=$_POST['position'];
		$division=$_POST['division'];
		$department=$_POST['department'];
		$title=$_POST['title'];	
		
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];		
		$deptid=$_POST['deptid'];		
		$positionid=$_POST['positionid'];
		$titleid=$_POST['titleid'];	
		$placeid=$_POST['placeid'];
		$supervisor=$_POST['supervisor'];
		$place=$_POST['place'];
		$jobdesc=$_POST['jobdesc'];
	
		$tptransfer=$_POST['tptransfer'];
		$notransfer=$_POST['notransfer'];
		$notransfer2=$_POST['notransfer2'];
		$dttransfer=$_POST['datepicker'];
		$approved=$_POST['approved'];
		
		if ( $_POST["save"]){
			save();
		}
	}elseif(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}

	if (!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$name=" ".$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(strtolower($_GET["action"]) == "selected"){
			$company=(!empty($r['companyid']))?" ".$r['companyid']:"";
			$position=(!empty($r['positionid']))?" ".$r['positionid']:"";
			$division=(!empty($r['divisionid']))?" ".$r['divisionid']:"";
			$department=(!empty($r['deptid']))?" ".$r['deptid']:"";
			$title=(!empty($r['titleid']))?" ".$r['titleid']:"";
			$supervisor=(!empty($r['supervisor']))?" ".$r['supervisor']:"";
			$place=(!empty($r['placeofjob']))?" ".$r['placeofjob']:"";
			$jobdesc=(!empty($r['jobdesc']))?" ".$r['jobdesc']:"";
		}else{
			$query="select * from `tbemptransfera` where `empid`='$empid' and notransfer='$notransfer'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);	
			
			if (!empty($r))	{
				$companyid=(!empty($r['new_companyid']))?$r['new_companyid']:"";
				$positionid=(!empty($r['new_positionid']))?$r['new_positionid']:"";
				$divisionid=(!empty($r['new_divisionid']))?$r['new_divisionid']:"";
				$deptid=(!empty($r['new_deptid']))?$r['new_deptid']:"";
				$titleid=(!empty($r['new_titleid']))?$r['new_titleid']:"";
				$supervisorid=(!empty($r['new_svp']))?$r['new_svp']:"";
				$placeid=(!empty($r['new_place']))?$r['new_place']:"";
				$jobdescid=(!empty($r['new_jobdesc']))?$r['new_jobdesc']:"";
				$reason=(!empty($r['reason']))?$r['reason']:"";
				$approved=(!empty($r['approved']))?$r['approved']:"";
				$company=(!empty($r['old_companyid']))?" ".$r['old_companyid']:"";
				$position=(!empty($r['old_positionid']))?" ".$r['old_positionid']:"";
				$division=(!empty($r['old_divisionid']))?" ".$r['old_divisionid']:"";
				$department=(!empty($r['old_deptid']))?" ".$r['old_deptid']:"";
				$title=(!empty($r['old_titleid']))?" ".$r['old_titleid']:"";
				$supervisor=(!empty($r['old_supervisor']))?" ".$r['old_supervisor']:"";
				$place=(!empty($r['old_place']))?" ".$r['old_place']:"";
				$jobdesc=(!empty($r['old_jobdesc']))?" ".$r['old_jobdesc']:"";
			}
		}
	}else{
		$company="";	
	}

	if($_GET["action"] == "change"){		
		$empid=$_POST['empid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
		
		$company=$_POST['company'];
		$position=$_POST['position'];
		$division=$_POST['division'];
		$department=$_POST['department'];
		$title=$_POST['title'];	
		
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];		
		$deptid=$_POST['deptid'];		
		$positionid=$_POST['positionid'];
		$titleid=$_POST['titleid'];	
		
		$supervisor=$_POST['supervisor'];
		$place=$_POST['place'];
		$jobdesc=$_POST['jobdesc'];
	
		$tptransfer=$_POST['tptransfer'];
		$notransfer=$_POST['notransfer'];
		$notransfer2=$_POST['notransfer2'];
		$dttransfer=$_POST['datepicker'];
		$approved=$_POST['approved'];
	}	
	
	clearMyCookies("notransfercookies");
	$property="readonly='readonly'";
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"),date("d"), date("Y")));}

	if (empty($notransfer)){
		switch (strtolower($tptransfer)){
			case "transfer";
				$notransfer="TRA";
				break;
			case "promotion";
				$notransfer="PRO";
				break;
			case "demotion";
				$notransfer="DEM";
				break;
			case "mutasi";
				$notransfer="MUT";
				break;
			case "";
				$notransfer = "";
				break;
		}
		$notransfer.=date('YmdHis');	
	}else{
		switch (strtolower($tptransfer)){
			case "transfer";
				$notransfer="TRA";
				break;
			case "promotion";
				$notransfer="PRO";
				break;
			case "demotion";
				$notransfer="DEM";
				break;
			case "mutasi";
				$notransfer="MUT";
				break;				
			case "";
				$notransfer = "";
				break;
		}
		$notransfer.=date('YmdHis');	
	
	}	
	function save(){
		global $keico_username; global $empid; global $companyid; global $divisionid; global $deptid;global $positionid; 
		global	$titleid; global $tptransfer; global $notransfer;global $dttransfer; global $company; global $position; 
		global $division;global	$deptartment; global $title; global	$supervisor; global $place; global $jobdesc; global $fndmenu;
		global $notransfer;global $arrmenuupd; global $arrmenuwrt; global $msg;global $approved; global $notransfer2;
		
		if ($empid<>'' && $companyid<>'' && $positionid<>'' ){
			if ($fndmenu>0){				
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){				
				$str="select * from `tbemptransfera` where `notransfer`='$notransfer2'";
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$str = convert_query($str, 1);
				}
			
				$cek=sql_query($str);
				$data=sql_fetch_array($cek);
				
				if (!empty($data)){
					$dlt = "delete from `tbemptransfera` where `notransfer` = '$notransfer2'";					
					
					if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
						$dlt = convert_query($dlt, 1);
					}
					
					sql_query($dlt);					
					
					$str="INSERT INTO `tbemptransfera`(empid,notransfer,datet_transfer,type_transfer,old_companyid, 
					old_positionid,old_divisionid,old_deptid,old_titleid,old_spv,old_place,old_jobdesc,new_companyid,new_positionid,
					new_divisionid,new_deptid,new_titleid,new_spv,new_place,new_jobdesc,reason,updated,username,approved) 
					values ('$empid','$notransfer','$dttransfer','$tptransfer','$company','$position','$division',							
					'$deptid','$position','$supervisor','$place','$jobdesc','$companyid','$positionid','$divisionid','$deptid',
					'$positionid','$supervisorid','$placeid','$jobdescid','$reason','".date('Y-m-d')."','$keico_username'";
					
					if (strtolower($approved)=='c'){ 
						$str.=",'c')";
					}else if (strtolower($approved)=='u'){ 
						$str.=",'u')";
					}else{
						$str.=",'')";
					}
					
					sql_query($str);
					
					if (strtolower($approved)=='c'){ 
						$str="SELECT * FROM `tbempmutationa` where empid='$empid' and datec='$dttransfer'";//update ke tbempmutationa
						$mysql=sql_query($str);
						$cek=sql_fetch_array($mysql);
						
						if ($cek){//update
							$str="update `tbempmutationa` set provider='$companyid',oldpositionid='$position',
							newpositionid='$positionid',descr='$reason', updated='".date('Y-m-d')."',username='$keico_username'
							where empid='$empid' and datec='$dttransfer' and notransfer='$notransfer'";
							
							sql_query($str);
						}else{//add
							$str="INSERT INTO `tbempmutationa` (empid,provider,datec,oldpositionid,newpositionid,descr,
							updated,username,notransfer) values('$empid','$companyid','$dttransfer','$position','$positionid','$reason',
							'".date('Y-m-d')."','$keico_username','$notransfer')";
							
							sql_query($str);					
						}//endif
						//====================================================================================================
						
						sql_query("update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
									 positionid='$positionid',titleid='$positionid',supervisor='$supervisorid',jobdesc='$jobdescid' where 
									 empid='$empid'");//update ke tbempinfa
					} //kalo diceklist approve
										
					$msg="Save process success..";
					echo "<script language='javascript'>alert('{$msg}'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplisttransfera.php'</script>";
				
				}else{
					$str="INSERT INTO `tbemptransfera`(empid,notransfer,datet_transfer,type_transfer,old_companyid, 
					old_positionid,old_divisionid,old_deptid,old_titleid,old_spv,old_place,old_jobdesc,new_companyid,new_positionid,
					new_divisionid,new_deptid,new_titleid,new_spv,new_place,new_jobdesc,reason,updated,username,approved) 
					values ('$empid','$notransfer','$dttransfer','$tptransfer','$company','$position','$division',							
					'$deptid','$position','$supervisor','$place','$jobdesc','$companyid','$positionid','$divisionid','$deptid',
					'$positionid','$supervisorid','$placeid','$jobdescid','$reason','".date('Y-m-d')."','$keico_username'";
					
					if (strtolower($approved)=='c'){ 
						$str.=",'c')";
					}else if (strtolower($approved)=='u'){ 
						$str.=",'u')";
					}else{
						$str.=",'')";
					}
					
					sql_query($str);
					
					if (strtolower($approved)=='c'){ //update ke tbempmutationa
						$str="SELECT * FROM `tbempmutationa` where empid='$empid' and datec='$dttransfer'";
						$mysql=sql_query($str);
						$cek=sql_fetch_array($mysql);
													
						if ($cek){//update
							$str="update `tbempmutationa` set provider='$companyid',oldpositionid='$position',
							newpositionid='$positionid',descr='$reason', updated='".date('Y-m-d')."',username='$keico_username'
							where empid='$empid' and datec='$dttransfer' and notransfer='$notransfer'";
							
							sql_query($str);
						}else{//add
							$str="INSERT INTO `tbempmutationa` (empid,provider,datec,oldpositionid,newpositionid,descr,
							updated,username,notransfer) values('$empid','$companyid','$dttransfer','$position','$positionid','$reason',
							'".date('Y-m-d')."','$keico_username','$notransfer')";
							
							sql_query($str);					
						}//endif
						//====================================================================================================
						//update ke tbempinfa
						sql_query("update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
									 positionid='$positionid',titleid='$positionid',supervisor='$supervisorid',jobdesc='$jobdescid' where 
									 empid='$empid'");
					} //kalo diceklist approve
					
					$msg="Save process success..";
					echo "<script language='javascript'>alert('{$msg}'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplisttransfera.php'</script>";
				}
			}else{$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}//endif
		}//endif
	}
?>		
<html>
	<head>
		<title>Employee - Employee Transfer</title>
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
			
			function tanyasave(){
				var notransfer=document.getElementById("notransfer").value.replace(" ","");
		  
				if (notransfer!=""){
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
				var a=document.getElementById("empid").value;
				var b=document.getElementById("notransfer").value;
				var c=document.getElementById("companyid").value;
				var d=document.getElementById("positionid").value;
				var e=document.getElementById("divisionid").value;
				var f=document.getElementById("deptid").value;
				var g=document.getElementById("titleid").value;

				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""
				|| f.replace(" ","")==""|| g.replace(" ","")==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2", "datepicker3");
			}
		</script>	
	</head>
	
	<body id="content" <?php echo $load;?>>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Transfer</div>
		<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemptransfera.php&action=change"  name="frmTable" enctype="multipart/form-data">
			<div id='container'>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:950px; overflow:auto">
					<table width="942" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="822" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Whats To do?</strong></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
									<tr>
										<td width="152">
											<strong>Transfer Number</strong> 
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="366">
											<input name="notransfer" type="text" id="notransfer" value="<?php echo $notransfer; ?>" size="30" readonly/>
											<input name="notransfer2" type="hidden" id="notransfer2" value="<?php echo $notransfer2; ?>" size="30" readonly/>
										</td>
										<td width="141">
											<strong><?php echo $tptransfer;?>  Date</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="249">
											<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'>
										</td>
									</tr>
									<tr>
										<td>
											<strong>
												Transfer Type
											</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td colspan="3">
											<select name="tptransfer" id="tptransfer" onChange="frmTable.submit();">
												<?php 
													for ($i=1;$i<=3;$i++){
													  $ya=(strtolower($arrtptransfer[$i])== strtolower($tptransfer))?"selected":"";
													  echo "<option value=\"$arrtptransfer[$i]\" $ya> $arrtptransfer[$i]</option>";
													}
												?>
											</select>
										</td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
				<div style="border:1px solid #CCC; width:950px; overflow:auto">
					<table width="942" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="100%" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
								<strong>Current Employee Position</strong>
							</td>
						</tr>
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td width="140">
											<strong>Emp ID</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="350">
											<?php
												if(strtolower($keico_username) != "everyone"){
											?>
													<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
													<?php 
														if(strtolower($_GET["action"]) == "edit"){
													
														}else{
													?>	 
															<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
													<?php
														}
													?>     
											<?php
												}else{
											?>
													<input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
											<?php
												}
											?>
										</td>
										<td width="135">
											<strong>Immediate Supervisor</strong>
										</td>
										<td>
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$supervisor=$arremp[$empid]["supervisor"];
												}
											?>
											<input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/>
										</td>
									</tr>
									<tr>
										<td scope="row">
											<strong>Full Name</strong>
										</td>
										<td width="350">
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
										<td width="350">
											<input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/>
										</td>
										<td>
											<strong>Job Description</strong>
										</td>
										<td width="211" rowspan="5" valign="top">
											<textarea name="jobdesc" cols="32" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea>
										</td>
									</tr>
									<tr>
										<td scope="row">
											<strong>Position</strong>
										</td>
										<td width="350">
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$position=$arremp[$empid]["positionid"];
												}
											?>
											<input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/>
										</td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td scope="row">
											<strong>Division</strong>
										</td>
										<td>
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$division=$arremp[$empid]["divisionid"];
												}
											?>
											<input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/>
										</td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td height="22">
											<strong>Department</strong>
										</td>
										<td width="350">
											<?php
												if(strtolower(getMyCookies("keico_username"))=="everyone"){
													$department=$arremp[$empid]["deptid"];
												}
											?>
											<input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/>
										</td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td scope="row" style="display:none">
											<strong>Title</strong>
										</td>
										<td width="350" style="display:none">
											<input name="title" type="text" value="<?php echo $title; ?>" size="40" <?php echo $property;?>/>
										</td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
				<div style="border:1px solid #CCC; width:950px; overflow:auto">
					<table width="942" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="822" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
								<strong><?php echo $tptransfer;?> To:</strong>
							</td>
						</tr>
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td width="140">
											<strong>Company</strong>
											<span style="vertical-align:top;color:#F00000">*</span>
										</td>
										<td width="350">
											<span style="padding:0">
												<?php
													if(strtolower($keico_username)!="everyone"){
												?>
													<select name="companyid" id="companyid" onChange="frmTable.submit();">
														<option value=""></option>
															<?php 
															$sqlquery="SELECT * FROM `tbtcompanya` order by `branchfr`, `branchfrid` asc";
															$Rquery=sql_query($sqlquery);
															
															while($data=sql_fetch_array($Rquery)){ 
																$compName=$data['companyname'];
																$comp=$data['companyid'].','.$data['companyname'];
																$fnd=@array_search($compName, $ArrComp);
																if (!empty($fnd)){
																	if (strtolower($comp) == strtolower($companyid)) { $ya="selected";}else{ $ya="";}
																	echo "<option value='$comp' $ya> $comp</option>";
																}
															} 
															?>
													</select>
											  <?php
												}else{
													echo "<input type=\"text\" name=\"companyid\" value=\"$companyid\" size=\"34\" style=\"background:#FFF;\" readonly />";
												}
											?>
											</span>
										</td>
										<td width="135">
											<strong>Immediate Supervisor</strong>
										</td>
										<td>
											<input name="supervisorid" type="text" id="supervisorid" value="<?php echo $supervisor; ?>" size="35" />
										</td>
									</tr>
									<tr>
										<td scope="row"><strong>Position</strong>
											<span style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">*</span>
										</td>
										<td width="350">
											<span style="padding:0">
												<?php								
													if(strtolower($keico_username)!="everyone"){
												?>
														<select name="positionid" id="positionid" onChange="frmTable.submit();">
															<option value=""></option>
															<?php 	
																//***************************************************************************************
																$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
																$Rquery=sql_query($sqlquery);
																$n=0;
													
																while($data=sql_fetch_array($Rquery)){
																	$n++;
																	$arrPos[$n]=$data['positionid'].",".$data['descr'];
																}
																//***************************************************************************************
																global $positionid;
											
																for($i=1;$i<=count($arrPos);$i++){ 
																	$pos=$arrPos[$i];
																	$ya=strtolower($pos) == strtolower($positionid)?"selected":"";
																	echo "<option value=\"$pos\" $ya> $pos</option>";
																} 
															?>
														</select>
												<?php
													}else{
														echo "<input type=\"text\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
													}
												?>
											</span>
										</td>
										<td scope="row">
											<strong>Place Of Job</strong>
										</td>
										<td>
											<input name="placeid" type="text" id="placeid" value="<?php echo $place; ?>" size="35" />
										</td>
									  </tr>
								  <tr>
									<td scope="row"><strong>Division</strong>
									  <span style="vertical-align:top;color:#F00000">*</span></td>
									<td width="350"><span style="padding:0">
									  <?php
										$positions=@explode(",", $positionid);
										$posid=$positions[1];
										
										if(strtolower($keico_username)!="everyone"){
									?>
									  <select name="divisionid" id="divisionid" onChange="frmTable.submit();">
										<?php 
										if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || strtolower($posid) == "komisaris"){
											echo "<option value=\"1,All Branch\"> All Branch</option>";
										}else{
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid' order by divisionid";
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery)){ 
												$divName=$data['divisionname'];
												$div=$data['divisionid'].','.$data['divisionname'];
												$fnd=@array_search($divName, $ArrDiv);
												if (!empty($fnd)){
													$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
													echo "<option value=\"$div\" $ya> $div</option>";
												}
											}
										}
									?>
									  </select>
									  <?php
										}else{
											if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || strtolower($posid) == "komisaris"){
												echo "<input type=\"text\" name=\"divisionid\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}else{
												echo "<input type=\"text\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										}
									?>
									</span></td>
									<td><strong>Job Description</strong></td>
									<td width="211" rowspan="5" valign="top"><textarea name="jobdescid" cols="32" rows="7" id="jobdescid"><?php echo $jobdesc; ?></textarea></td>
								  </tr>
								  <tr>
									<td scope="row"><strong>Department</strong>
									  <span style="vertical-align:top;color:#F00000">*</span></td>
									<td width="350"><span style="padding:0">
									  <?php
										$positions=@explode(",", $positionid);
										$posid=$positions[1];
										
										if(strtolower($keico_username)!="everyone"){
									?>
									  <select name="deptid" id="deptid" onChange="frmTable.submit();">
										<?php 
										if(strtolower($posid) != "director" && strtolower($posid) != "general manager" && 
										   strtolower($posid) != "komisaris" && strtolower($posid) != "manager" &&
										   trim($posid) != ""){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid'";
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery)){
												$deptName= $data['deptname'];
												$dept=$data['deptid'].','.$data['deptname'];
												$fnd=@array_search($deptName, $ArrDept);
												if (!empty($fnd)){
													$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
													echo "<option value=\"$dept\" $ya> $dept</option>";
												}
											} 
										}else if(trim($posid)==""){
											echo "<option value=\"\"></option>";
										}else{
											echo "<option value=\"1,All Branch\"> All Branch</option>";
										}
									?>
									  </select>
									  <?php
										}else{
											if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || strtolower($posid) == "komisaris"
											  || strtolower($posid) == "manager"){
												echo "<input type=\"text\" name=\"deptid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}else{
												echo "<input name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										}
									?>
									</span></td>
									<td>&nbsp;</td>
								  </tr>
						<!--          <tr>
									<td scope="row"><strong>Title</strong>
									  <span style="vertical-align:top;color:#F00000">*</span></td>
									<td><span style="padding:0">
									  <?php
										$positions=@explode(",", $positionid);
										$posid=$positions[1];
										
										if(strtolower($keico_username)!="everyone"){
									?>
									  <select name="titleid" id="titleid">
										<?php 	
											if(strtolower($posid) != "director" && strtolower($posid) != "general manager" ){
											echo "<option value=\"\"></option>";
											$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' order by `titleid` asc";
											$Rquery=sql_query($sqlquery);
											while($data=sql_fetch_array($Rquery)){ 
												$titleName=$data['titlename'];
												$title=$data['titleid'].','.$data['titlename'];
												$fnd=@array_search($titleName, $ArrTitle);
												if (!empty($fnd)){
													$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
													echo "<option value=\"$title\" $ya> $title</option>";
												}
											} 
										}else if(trim($posid)==""){
											echo "<option value=\"\"></option>";
										}else{
											echo "<option value=\"All Branch\"> All Branch</option>";
										}
									?>
									  </select>
									  <?php
										}else{
											if(strtolower($posid) == "director" ||  strtolower($posid) == "general manager"){
												echo "<input type=\"text\" name=\"titleid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
												echo "<input type=\"hidden\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}else{
												echo "<input type=\"text\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
											}
										}
									?>
									</span></td>
									<td>&nbsp;</td>
								  </tr>-->
								  <tr>
									<td height="22"><strong>Reason</strong></td>
									<td width="350" rowspan="2"><textarea name="reason" cols="45" rows="5" id="reason"><?php echo $reason; ?></textarea></td>
									<td>&nbsp;</td>
								  </tr>
								  <tr>
									<td scope="row">&nbsp;</td>
									<td>&nbsp;</td>
								  </tr><?php if ((strtolower($keico_username) == "admin") or ($arrmenuapp[$fndmenu]=='c')){?>
								  <tr style="display:none;">
										<td height="25"><strong>Status</strong></td>
							<td><?php
							$ya1=(strtolower($approved) == "c")?"checked":"";
							$ya2=(strtolower($approved) == "u")?"checked":"";
							$ya3=(strtolower($ya1) != "checked" && strtolower($ya2) != "checked")?"checked":"";
						  ?>
							  <input name="approved" type="radio" value="c" <?php echo $ya1;?>>
						&nbsp;Approved&nbsp;&nbsp;&nbsp;
						<input name="approved" type="radio" value="u" <?php echo $ya2;?>>
						&nbsp;Reject&nbsp;&nbsp;&nbsp;
						<input name="approved" type="radio" value="" <?php echo $ya3;?>>
						&nbsp;Pending&nbsp;&nbsp;&nbsp; </td>
								  </tr><?php } ?>
								  
								</table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="border:1px solid #CCC; width:950px; overflow:hidden">
  <table width="942" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS"><p>
      <?php if($approved != "c"){?>
        <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <?php } ?>
        <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplisttransfera.php'" class="button_delete">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      </p>
        <p><span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;* = Required</span> </p></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
  </div>
  <?php printListEmp("frmTable");?>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>