<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_history.php";
	
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Contracts Employee";
	$empid=$_GET['empid'];
	
	valSecurity();
	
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
		$titleemp=$r['titleid'];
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
		
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$name=($_POST['name']=="")?"":$_POST['name'];
		$nocontract=$_POST['nocontract'];
		$titleid=($_POST['titleid']=="")?$titleemp:$_POST['titleid'];
		$empstsid=$_POST['empstsid'];
		$empcatid=$_POST['empcatid'];
		$projectid=$_POST['projectid'];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$datepicker3=$_POST["datepicker3"];
		$descr=$_POST['descr'];
		$prjctallwnce=$_POST['prjctallwnce'];
		$persallwnce=$_POST['persallwnce'];
		$siteallwnce=$_POST['siteallwnce'];
		$mealallwnce=$_POST['mealallwnce'];
		$transallwnce=$_POST['transallwnce'];
		$otherallwnce=$_POST['otherallwnce'];
		$mdclplan=$_POST['mdclplan'];
		$facilities=$_POST['facilities'];
	  	$nocontract2=$_POST['nocontract2'];
	  	$projectid2=$_POST['projectid2'];
	  	$dt1=$_POST["dt1"];
	  	$dt2=$_POST["dt2"];
	  	$dt3=$_POST["dt3"];
		
		save();
	}elseif ($_GET['action']=='addcontract?'){
		$nocontract="";
		$nocontract2="";
	  	$dt1="";
	  	$dt2="";
	  	$dt3="";
	}else{		
	  	$nocontract2=$_GET['nocontract'];
	  	$dt1=$_GET["date1"];
	  	$dt2=$_GET["date2"];
	  	$dt3=$_GET["date3"];
		
		if(!empty($nocontract2) || !empty($projectid2) || !empty($dt1) || !empty($dt2)) {			
			$sqlquery="SELECT * FROM `tbempappointltra` WHERE `empid`='$empid' AND `nocontract`='$nocontract2'";
			$sqlquery.=" AND `datefr`='$dt2' AND `datetl`='$dt3'";
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$projectid=$data['projectid'];
				$titleid=$data['titleid'];
				$nocontract=$data['nocontract'];
				$datepicker=$data['datet'];
				$empstsid=$data['empstsid'];
				$empcatid=$data['empcatid'];
				$datepicker2=$data['datefr'];
				$datepicker3=$data['datetl'];
				$descr=$data['descr'];
				$prjctallwnce=number_format(floatval(decrypt($data['prjctallwnce'])), 0, ".", ",");
				$persallwnce=number_format(floatval(decrypt($data['persallwnce'])), 0, ".", ",");
				$siteallwnce=number_format(floatval(decrypt($data['siteallwnce'])), 0, ".", ",");
				$mealallwnce=number_format(floatval(decrypt($data['mealallwnce'])), 0, ".", ",");
				$transallwnce=number_format(floatval(decrypt($data['transallwnce'])), 0, ".", ",");
				$otherallwnce=number_format(floatval(decrypt($data['otherallwnce'])), 0, ".", ",");
				$mdclplan=number_format(floatval(decrypt($data['mdclplan'])), 0, ".", ",");
				$facilities=number_format(floatval(decrypt($data['facilities'])), 0, ".", ",");
			}
		}
	}
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
		
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $name;global $nocontract;global $projectid;
		global $datepicker;global $datepicker2;global $datepicker3;global $descr;global $empstsid;global $titleid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $prjctallwnce;global $link;
		global $persallwnce;global $siteallwnce;global $mealallwnce;global $transallwnce;global $otherallwnce;
		global $mdclplan;global $facilities;global $nocontract2;global $projectid2;global $dt1;global $dt2;
		global $dt3;global $empcatid;
	  
	  	
		$prjcts=explode(",", $prjctallwnce);
		$perss=explode(",", $persallwnce);
		$sites=explode(",", $siteallwnce);
		$meals=explode(",", $mealallwnce);
		$transs=explode(",", $transallwnce);
		$others=explode(",", $otherallwnce);
		$mdcls=explode(",", $mdclplan);
		$fclts=explode(",", $facilities);
	  
		$prjct="";
		for($i=0;$i<count($prjcts);$i++){
			$prjct.=$prjcts[$i];
		}
		$prjcts=number_format(floatval($prjct), 0, ".", ",");
		$prjctallwnce=encrypt($prjct);
	  
		$pers="";
		for($i=0;$i<count($perss);$i++){
			$pers.=$perss[$i];
		}
		$perss=number_format(floatval($pers), 0, ".", ",");
		$persallwnce=encrypt($pers);
	  
		$site="";
		for($i=0;$i<count($sites);$i++){
			$site.=$sites[$i];
		}
		$sites=number_format(floatval($site), 0, ".", ",");
		$siteallwnce=encrypt($site);
	  
		$meal="";
		for($i=0;$i<count($meals);$i++){
			$meal.=$meals[$i];
		}
		$meals=number_format(floatval($meal), 0, ".", ",");
		$mealallwnce=encrypt($meal);
	  
		$trans="";
		for($i=0;$i<count($transs);$i++){
			$trans.=$transs[$i];
		 }
		$transs=number_format(floatval($trans), 0, ".", ",");
		$transallwnce=encrypt($trans);
	  
		$other="";
		for($i=0;$i<count($others);$i++){
			$other.=$others[$i];
		}
		$others=number_format(floatval($other), 0, ".", ",");
		$otherallwnce=encrypt($other);
	  
		$mdcl="";
		for($i=0;$i<count($mdcls);$i++){
			$mdcl.=$mdcls[$i];
		}
		$mdcls=number_format(floatval($mdcl), 0, ".", ",");
		$mdclplan=encrypt($mdcl);
	  
		$fclt="";
		for($i=0;$i<count($fclts);$i++){
			$fclt.=$fclts[$i];
		}
		$fclts=number_format(floatval($fclt), 0, ".", ",");
		$facilities=encrypt($fclt);
	
		if(!empty($nocontract2) || !empty($projectid2) || !empty($dt1) || !empty($dt2) || !empty($dt3)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="UPDATE `tbempappointltra` SET ";
				$sqlquery.="`empid`='$empid', `nocontract`='$nocontract', `titleid`='$titleid', `datet`='$datepicker', ";
				$sqlquery.="`datefr`='$datepicker2', `datetl`='$datepicker3', `empstsid`='$empstsid', `empcatid`='$empcatid', `";
				$sqlquery.="descr`='$descr', `prjctallwnce`='$prjctallwnce', `persallwnce`='$persallwnce', `siteallwnce`=";
				$sqlquery.="'$siteallwnce', `mealallwnce`='$mealallwnce', `transallwnce`='$transallwnce', `otherallwnce`=";
				$sqlquery.="'$otherallwnce', `mdclplan`='$mdclplan', `facilities`='$facilities', `updated`='$now', `username`=";
				$sqlquery.="'$keico_username' WHERE `empid`='$empid' AND `nocontract`='$nocontract2'";
				$sqlquery.=" AND `datefr`='$dt2' AND `datetl`='$dt3'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
			
			$hasil=sql_query($sqlquery);
			//convert_query($sqlquery);exit;
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
					}else{
						Log_User("Update", $hal, $empid);
					}
					
					//update ke tbempinfa
					$sqlquery="update `tbempinfa` set `empstsid`='$empstsid',`resigndate`='$datepicker3',
					`empcatid`='$empcatid',`updated`='$now', `username`='$keico_username',`positionid`='$titleid' 
					where `empid`='$empid'";												
					sql_query($sqlquery);				
					
					//update flags yang sebe;umnya
					$sqlquery="update `tbempappointltra` set flags='1' where `empid`='$empid' 
					and `nocontract`<>'$nocontract'";
					sql_query($sqlquery);
		
					$msg="Save process success..";
					/*echo "<script language='javascript'>alert('Save process success..'); window.location='tbemplogcontainera2.php?empid=$empid';</script>";*/
					echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbemplogcontract.php&empid=$empid';</script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";}
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
			
			$sqlquery="update `tbempinfa` set `empstsid`='$empstsid', `empcatid`='$empcatid', `updated`='$now', ";
			$sqlquery.="`username`='$keico_username' where `empid`='$empid'";
			sql_query($sqlquery);
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbempappointltra` (`empid`, `name`,`nocontract`, `titleid`, `projectid`, `datet`, ";
				$sqlquery.="`empstsid`, `datefr`, `datetl`, `descr`, `prjctallwnce`, `persallwnce`, `siteallwnce`, `mealallwnce`, ";
				$sqlquery.="`transallwnce`, `otherallwnce`, `mdclplan`, `facilities`, `updated`, `username`,`empcatid`,`flags`) ";
				$sqlquery.=" VALUES ('$empid', '$name', '$nocontract', '$titleid', '$projectid', '$datepicker', '$empstsid', '$datepicker2',";
				$sqlquery.=" '$datepicker3', '$descr','$prjctallwnce', '$persallwnce', '$siteallwnce', '$mealallwnce',";
				$sqlquery.=" '$transallwnce', '$otherallwnce','$mdclplan', '$facilities', '$now', '$keico_username','$empcatid','0')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
			//convert_query($sqlquery);exit;
			$hasil=sql_query($sqlquery);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
					}else{
						Log_User("Update", $hal, $empid." | ".$nocontract." | ".$projectid." | ".$datepicker2);
					}
					
					$sqlquery="update `tbempinfa` set `empstsid`='$empstsid',`resigndate`='$datepicker3',
					`empcatid`='$empcatid',`updated`='$now', `username`='$keico_username',`positionid`='$titleid' 
					where `empid`='$empid'";												
					sql_query($sqlquery);
		
					//update flags yang sebe;umnya
					$sqlquery="update `tbempappointltra` set flags='1' where `empid`='$empid' 
					and `nocontract`<>'$nocontract'";
					sql_query($sqlquery);
		
					$msg="Save process success..";
					echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbemplogcontract.php?empid=$empid';</script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";}
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}
		
		// Insert or update history employee
		checking_history($empid);		
		
		$sqlquery="update `tbempinfa` set `empstsid`='$empstsid', `resigndate`='$datepicker3',
					`empcatid`='$empcatid', `updated`='$now', `username`='$keico_username', `positionid`='$titleid' 
					where `empid`='$empid' AND `updated`='".date("Y-m-d")."'";	
		
		sql_query($sqlquery);
		//===============================================================================
			
		$prjctallwnce=$prjcts;
		$persallwnce=$perss;
		$siteallwnce=$sites;
		$mealallwnce=$meals;
		$transallwnce=$transs;
		$otherallwnce=$others;
		$mdclplan=$mdcls;
		$facilities=$fclts;
	}
  
  	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($empid)){$name="";}
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d");}
  	if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") + 1));}
	if(empty($nocontract)){$nocontract=date("YmdHis");}
	
	//buat informasi
	if ($_GET['action']=='addcontract?'){		
		$inf="ADD ";
	}else if($_GET['action']=='selectuser2?'){
		$inf="Edit ";
	}
	
	if ($_GET['action']<>'addcontract?'){//edit
		$property2="style='background:#FFF' readonly='readonly'"; 
	}
	
?>
<html>
<head>
<title>Employee -> Contracts</title>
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
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2, varID3){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var el3= document.getElementById(varID3);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		var M3= el3.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		if(!M3){alert('Date not valid..'); return false;}
		return compareDate("datepicker2", "datepicker3");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value >= document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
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
		var a=document.getElementById("empid").value;
		var b=document.getElementById("nocontract").value;
		var c=document.getElementById("empstsid").value;
		var d=document.getElementById("projectid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2", "datepicker3");
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Contracts Log</div>
<form name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempappointltra.php" method="POST">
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
        <td height="30" colspan="3" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong><?php echo $inf;?>  Contract Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
      </tr>
      <tr>
        <td width="141"><strong>Contract Number</strong></td>
        <td width="695"><input type="text" name="nocontract" id="nocontract" value="<?php echo $nocontract; ?>" <?php echo $property2;?> onKeyPress="return NotCharSpecial(event)"/>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
          <input type="hidden" name="nocontract2" id="nocontract2" value="<?php echo $nocontract2; ?>"/>
        &nbsp;&nbsp;&nbsp;<?php if($_GET['action']=='addcontract?'){?><blink><font size ="-2" class="bold">   <font color="#000">Last Contract ==></font><?php 
			$query="Select * From `tbempappointltra` where `empid` = '$empid' order by datetl desc limit 1"; 
			
			$mysql=sql_query($query);
			
			if ($zz=sql_fetch_array($mysql)){
				echo "<font color=#000> Position: </font>".$zz['titleid']."<font color=#000> Start </font>".$zz['datefr']."<font color=#000> Until </font>".$zz['datetl'];}else{echo "NULL";}?><?php }?></blink></font></td>
        <!--<td width="438" rowspan="8" style="padding:0">
        <table width="400" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td><strong>REMUNERATION :</strong></td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:25px"><strong>Project Allowance</strong></td>
            <td width="312"><input type="text" name="prjctallwnce" id="prjctallwnce" value="<?php echo $prjctallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Month</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:25px"><strong>Performance Allowance</strong></td>
            <td width="312"><input type="text" name="persallwnce" id="persallwnce" value="<?php echo $persallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Month</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:25px"><strong>Daily Allowance :</strong></td>
            <td width="312"></td>
          </tr>
          <tr>
            <td width="174" style="padding-left:50px"><strong>Site Allowance</strong></td>
            <td width="312"><input type="text" name="siteallwnce" id="siteallwnce" value="<?php echo $siteallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Days</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:50px"><strong>Meal &amp; Accomodation</strong></td>
            <td width="312"><input type="text" name="mealallwnce" id="mealallwnce" value="<?php echo $mealallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Days</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:50px"><strong>Transport Allowance</strong></td>
            <td width="312"><input type="text" name="transallwnce" id="transallwnce" value="<?php echo $transallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Days</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:50px"><strong>Others Allowance</strong></td>
            <td width="312"><input type="text" name="otherallwnce" id="otherallwnce" value="<?php echo $otherallwnce;?>" onKeyPress="return CurrencyValue(event)"/>
              &nbsp;
              Days</td>
          </tr>
          <tr>
            <td width="174" style="padding-left:25px"><strong>Medical Plan</strong></td>
            <td width="312"><input type="text" name="mdclplan" id="mdclplan" value="<?php echo $mdclplan;?>" onKeyPress="return CurrencyValue(event)"/></td>
          </tr>
          <tr>
            <td width="174" style="padding-left:25px"><strong>Other Facilities</strong></td>
            <td width="312"><input type="text" name="facilities" id="facilities" value="<?php echo $facilities;?>" onKeyPress="return CurrencyValue(event)"/></td>
          </tr>
        </table>
        </td>-->
      </tr>
      <!--<tr>
        <td><strong>Project</strong></td>
        <td><select name="projectid" id="projectid">
          <option value=""></option>
          <?php 
		$query="select * from `tbtprocntrcta` WHERE `statusid` <> '2,Not Active' order by `projectid` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$projct=$r['projectid'];
			$ya=($projct==$projectid)?"selected":"";
			echo "<option value='$projct' $ya> $projct</option>";
		}
	?>
          </select>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
          <input type="hidden" name="projectid2" id="projectid2" value="<?php echo $projectid2; ?>"/>
        </td>-->
      </tr>
      <tr>
        <td valign="middle"><strong>Position</strong></td>
        <td>
        <select name="titleid" id="titleid" >
         <option value="">==Select One==</option>
        <?php
			$s="select * from `tbtpositiona`";
			$q=sql_query($s);
			while($d=sql_fetch_array($q)){
			$arrposition=$d['positionid'] .",".$d['descr'];
		?>
				<option value="<?php echo $arrposition;?>"<?php if(strtolower($titleid)==strtolower($arrposition)) echo "selected='selected'";?>>
					<?php echo $arrposition?>
				</option>
		<?php
			}	
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td valign="middle">
			<strong>Contract Date</strong>
		</td>
        <td>
<!--        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>"  onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
-->
		<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />
        <input type="hidden" name="dt" id="dt" value="<?php echo $dt; ?>"/>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td valign="middle"><strong>Employee Status</strong></td>
        <td>
        <select name="empstsid" id="empstsid">
        <option value="">==Select One==</option>
        <?php 
			$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Not Active");
			for($i=1; $i <= count($arrStatus); $i++){
				$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
				echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
			}                
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td valign="middle"><strong>Employee Category</strong></td>
        <td>
        <select class="textbox" name="empcatid" id="empcatid">
        <option value="">==Select One==</option>
        <?php 
            $arrCategory=array(1 => "1,Monthly", "2,Daily", "3,Honorer", "4,Expatriat");
            for($i=1; $i <= count($arrCategory); $i++){
                $ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
                echo "<option value=\"".$arrCategory[$i]."\" $ya> ".$arrCategory[$i]."</option>";
            }
        ?>
        </select>
        </td>
      </tr>
      <tr>
        <td valign="middle"><strong>Starting Date</strong></td>
        <td><input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
       <!-- <input id="datepicker2" name="datepicker2" type="text" class="slimpicker" value="<?php echo $datepicker2;?>" />-->
        <input type="hidden" name="dt2" id="dt2" value="<?php echo $dt2; ?>"/></td>
      </tr>
      <tr>
        <td valign="middle"><strong>End Date</strong></td>
        <td><input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
        <!--<input id="datepicker3" name="datepicker3" type="text" class="slimpicker" value="<?php echo $datepicker3;?>" />-->
        <input type="hidden" name="dt3" id="dt3" value="<?php echo $dt3; ?>"/></td>
      </tr>
      <tr>
        <td valign="top"><strong>Description</strong></td>
        <td>
		
          <textarea name="descr" cols="30" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
          <input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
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
      <!--<input type="button" name="cancel" value="Cancel" onClick="window.location='tbemplogcontainera2.php?empid=<?php echo $empid;?>'">!-->
      <input type="button" name="cancel" value="Cancel" onClick="history.go(-1);" class="button_delete">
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