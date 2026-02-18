<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Family Employee";
	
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

	if ($_POST["save"]){
		$empid=$_POST['empid'];
		$namefamily=$_POST['name_family'];
		$status=$_POST['status_family'];
		$address=$_POST['address'];
		$telpnum=$_POST['telpnum'];
		if($_POST['datepicker']<>"" && $_POST['datepicker']<>"0000-00-00"){
			$datepicker=date("Y-m-d",strtotime($_POST["datepicker"]));
		}else{
			$datepicker=$_POST["datepicker"];
		}
		$datepicker2=$_POST["datepicker2"];
		$sex=$_POST['sex'];
		$lastedu=$_POST['lastedu'];
		$lastactivity=$_POST['lastactivity'];
		$descr=$_POST['descr'];
		$namefamily2=$_POST["name_family2"];
		$status2=$_POST["status_family2"];
		$address2=$_POST["address2"];
		$telpnum2=$_POST["telpnum2"];
		
		save();
	}else{
		$namefamily2=$_GET["name"];
		$status2=$_GET["status"];
		$address2=$_GET["address"];
		$telpnum2=$_GET["telp"];
		
		if(!empty($namefamily2) || !empty($status2) || !empty($address2) || !empty($telpnum2)){ 
			$query="SELECT * FROM `tbempfamilya` WHERE `empid`='$empid' AND `name_family`='$namefamily2' and ";
			$query.="`status_family`='$status2'";// and `address`='$address2' and `telpnum`='$telpnum2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$namefamily=$r['name_family'];
				$status=$r['status_family'];
				$address=$r['address'];
				$telpnum=$r['telpnum'];
				$datepicker=$r['born'];
				$sex=$r['sex'];
				$lastedu=$r['lastedu'];
				$lastactivity=$r['lastactivity'];
				$descr=$r['descr'];
				$datepicker2=$r['tgl_input'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $namefamily;global $status;global $address;
		global $telpnum;global $namefamily2;global $status2;global $address2;global $telpnum2;global $bornd;global $sex;
		global $lastedu;global $lastactivity;global $descr;global $datepicker;global $name;global $status;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal; global $datepicker2;		
	
		if(!empty($namefamily2) || !empty($status2) || !empty($address2) || !empty($telpnum2)){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="UPDATE `tbempfamilya` SET `updated`='$now', `username`='$keico_username',  ";
				$query.="`empid` = '$empid', `name_family`='$namefamily', `status_family`='$status', `address`='$address', ";
				$query.="`telpnum`='$telpnum', `born`='$datepicker', `sex`='$sex', `lastedu`='$lastedu', ";
				$query.="`lastactivity`='$lastactivity', `descr`='$descr', `tgl_input`='$datepicker2' WHERE `empid`='$empid' AND ";
				$query.="`name_family`='$namefamily2' and `status_family`='$status2' and `address`='$address2' and ";
				$query.="`telpnum`='$telpnum2'";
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
				$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `address`, `telpnum`, ";
				$query.="`born`,`sex`,`lastedu`,`lastactivity`,`descr`,`updated`,`username`, `tgl_input`) VALUES  ";
				$query.="('$empid', '$namefamily', '$status', '$address', '$telpnum', '$datepicker', '$sex', '$lastedu', ";
				$query.="'$lastactivity','$descr','$now','$keico_username', '$datepicker2')"; 
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  	
		$hasil=sql_query($query);    

		$s="select * from `tbempfamilya` where empid='$empid' and status_family='Wife'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		if($d['empid']<>""){
			$istri=1;
		}

		$s="select * from `tbempfamilya` where empid='$empid' and status_family='Children'";
		$q=sql_query($s);
		$anak=0;
		while($d=sql_fetch_array($q)){
			$anak++;
		}
		
		if($istri<>0){
			if($anak==1){
				$st="3,K1";
			}elseif($anak==2){
				$st="4,K2";
			}elseif($anak>=3){
				$st="5,K3";
			}else{
				$st="2,K0";
			}
		}else{
			if($anak==1){
				$st="6,TK1";
			}elseif($anak==2){
				$st="7,TK2";
			}elseif($anak>=3){
				$st="8,TK3";
			}else{
				$st="1,S0";
			}
		}
		$s="select * from `tbemptaxstatusa` where empid='$empid' order by datet DESC limit 1";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$datet=$d['datet'];
		$s="UPDATE  `tbemptaxstatusa` set maritalcid='$st' where empid='$empid' and datet='$datet'";
		sql_query($s);		
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$name);
				}
				
				if(strtolower($status) == "children"):
					$query="SELECT COUNT(*) AS `ttl` FROM `tbempfamilya` WHERE `empid`='$empid' AND `status_family`='children'"; 
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					$numchild=$r["ttl"];
					
					$query="UPDATE `tbemppersinfa` SET `numofchild`='$numchild'"; 
					sql_query($query);
				endif;
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogfamily.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 20));}
?>
<html>
<head>
<title>Employee -> Log Family Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'dd.mm.yy'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		//if(!M){alert('Date not valid..'); return false;}
	}
	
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
		var a=document.getElementById("name_family").value;
		var b=document.getElementById("status_family").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
</head>
<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Family Log</div>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempfamilya.php">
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
						<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Family Information</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123">
							<strong>Family Name</strong>
						</td>
						<td width="270">
							<input type="text" name="name_family" id="name_family" value="<?php echo $namefamily; ?>" size="35"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="name_family2" id="name_family2" value="<?php echo $namefamily2; ?>"/>
						</td>
						<td width="161">
							<strong>Sex</strong>
						</td>
						<td width="270">
							<select name="sex">
								<option value='1,Male' <?php if ($sex=='1,Male') { print "selected ";}?>>Male</option>
								<option value='2,Female' <?php if ($sex=='2,Female') { print "selected ";}?>>Female</option>
							</select>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Status</strong></td>
						<td width="270">
							<select name="status_family" id="status_family">
							<option value=""></option>
							<?php
								$st=array(1 => "Children", "Father", "Husband", "Mother", "Siblings", "Wife");
								for($i=1;$i<=count($st);$i++){
									$ya=(strtolower($status)==strtolower($st[$i]))?"selected":"";
									echo "<option value='".$st[$i]."' $ya> ".$st[$i]."</option>";
								}
							?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="status_family2" id="status_family2" value="<?php echo $status2; ?>"/>        
						</td>
						<td>
							<strong>Last Education</strong>
						</td>
						<td>
							<select name="lastedu" id="lastedu">
								<option value=""></option>
								<?php 
								$sqlquery="SELECT * FROM `tbteducationa` order by `grade` asc";
								$Rquery=sql_query($sqlquery);
								while($data=sql_fetch_array($Rquery)){ 
									$edu=$data['eduid'].','.$data['descr'];
									$ya=(strtolower($edu) == strtolower($lastedu))?"selected":"";
									echo "<option value='$edu' $ya> $edu</option>";
								}
							?>
							</select>
						</td>
					</tr>
					<tr>
						<td width="123">	
							<strong>Address</strong>
						</td>
						<td width="270" rowspan="2">
							<textarea name="address" cols="25" onKeyPress="return NotCharSpecial(event)"><?php echo $address; ?></textarea>
							<input type="hidden" name="address2" id="address2" value="<?php echo $address2; ?>"/>
						</td>
						<td>
							<strong>Last Activity</strong>
						</td>
						<td>
							<input name="lastactivity" type="text" value="<?php echo $lastactivity; ?>" maxlength="32" size="32" onKeyPress="return NumberNString(event)">
						</td>
					</tr>
					<tr>
						<td width="123">&nbsp;</td>
						<td valign="top">
							<strong>Description</strong>
						</td>
						<td rowspan="2">
							<textarea name="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
					</tr>
					<tr>
						<td width="123">
							<strong>Telp Number </strong>
						</td>
						<td width="270">
							<input type="text" name="telpnum" value="<?php echo $telpnum; ?>" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="telpnum2" id="telpnum2" value="<?php echo $telpnum2; ?>"/>
						</td>
						<td valign="top">&nbsp;</td>
					</tr>
					<tr>
						<td width="123"><strong>Born Date</strong></td>
						<td width="270">
							<?php
							if(trim($datepicker)<>"" && ($datepicker<>"0000-00-00")){
								$datepicker=date("d.m.Y",strtotime($datepicker));
							}
							?>
							<!--<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">-->
							<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />
					</td>
					<td><strong>Input Date</strong></td>
					<td width="270">
					<input id="datepicker2" name="datepicker2" type="text" class="slimpicker" value="<?php echo $datepicker2;?>" />
					</td>
				  </tr>
				  <tr>
					<td height="5" colspan="4"></td>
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
							<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogfamily.php&empid=<?php echo $empid;?>'">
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
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>