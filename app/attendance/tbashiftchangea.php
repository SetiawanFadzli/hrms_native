<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
  	getSystem();
	
	$valuemenu="tbalistshiftchangea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Shift Change";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbalistshiftchangea.php"); exit;}
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");		    
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=(getMyCookies("keico_empid")!="")?getMyCookies("keico_empid"):$_POST['empid'];
	}
	
	//echo $keico_username." masuk bro ";
	if($_POST["save"] || strtolower($_GET["action"])=="selected"){
		$datepicker=$_POST['datepicker'];
		$oldshift=$_POST['old'];
		$newshift=$_POST['new'];
		$descr=$_POST['descr'];
		if($_POST["save"]) save();
	}else{
		$noletter = getMyCookies("nolettercookies");
		$sqlquery="SELECT * FROM `tbashfchga` WHERE `noletter`='$noletter'";	
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$empid=$data['empid'];
		$datepicker=$data['datet'];		
		$oldshift=$data['oldshift'];
		$newshift=$data['newshift'];
		$descr=$data['descr'];
		$updateid=$data['updateid'];
		//$keico_username=$data['username'];		
	}//endif
		
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$groupid=$r['shiftid'];				
	
	function save() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;global $uri;
	
		if(getMyCookies("nolettercookies")!=""){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="UPDATE `tbashfchga` SET `empid`='$empid', `datet`='$datepicker', `oldshift`=";
				$sqlquery.="'$oldshift', `newshift`='$newshift', `descr`='$descr', `updated`='$now', `username`=";
				$sqlquery.="'$keico_username' WHERE `noletter` = '$noletter'";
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
				$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
				$sqlquery.="`descr`, `updated`, `username`) VALUES ('$noletter', '$empid', '$datepicker', '$oldshift', ";
				$sqlquery.="'$newshift','$descr','$now','$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}//endif
		//echo $sqlquery;exit;
		//convert_query($sqlquery);exit;
		$hasil=sql_query($sqlquery);
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $noletter);
				}else{
					Log_User("Update", $hal, getMyCookies("nolettercookies")." => ".$noletter);
				}
				
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistshiftchangea.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function			
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
<head>
<title>Attendance -> Shift Change</title>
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
	
	function tanyaSave(){
		var id=document.getElementById("empid").replace(" ", "");
		
		if (id!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker");
			}else{
				return false;
			}
		}else{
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
</script>
</head>

<body id="content" <?php echo $load;?>>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Personal Shift Change</div>
<form method="POST" action="<?php echo $uri; ?>?menu=tbashiftchangea.php" name="frmTAS">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Personal Shift Change Information</strong></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="136" height="25"><strong>Employee ID</strong></td>
<td width="700" >
<?php
	if(strtolower($keico_username) != "everyone"){
?>
<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
<?php
	}else{
?>
<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
<?php
	}
?>
</td>
</tr>
<tr>
<td height="25"><strong>Full Name</strong></td>
<td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
</tr>
<tr>
<td height="25"><strong>Group Shift</strong></td>
<td><input name="groupid" type="text" id="groupid" value="<?php echo $groupid; ?>" size="34" style="background:#FFF" readonly></td>
</tr>
<tr>
<td width="136" height="25"><strong>Date</strong></td>
<td>
<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
</tr>
<tr>
  <td height="25"><strong>Old Shift</strong></td>
<td><select name="old" id="old">
  <?php 					
                  	$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
					$Rquery=sql_query($sqlquery);
					echo"<option value=''>Off</option>";
					while($data=sql_fetch_array($Rquery)){ 
						$ya=(strtolower($oldshift)==strtolower($data['shiftworkname']))?"selected":"";
						$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
						echo "<option value'".$data["shiftworkname"]."' $ya> $shift</option>";
					}//end whi
					?>
</select></td>
  </tr>
  <tr>
<td height="25"><strong>New Shift</strong></td>
<td><select name="new" id="new">
  <?php 
                  	$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
					//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
					$Rquery=sql_query($sqlquery);
					echo"<option value=''>Off</option>";
					while($data=sql_fetch_array($Rquery)){ 			
						$ya=(strtolower($newshift)==strtolower($data['shiftworkname']))?"selected":"";
						$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
						echo "<option value'".$data["shiftworkname"]."' $ya> $shift</option>";
					}//end whi
					?>
</select></td>
</tr>
<tr>
<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
<td style="padding-top:5px;padding-bottom:5px;vertical-align:top"><textarea name="descr" cols="40" rows="3" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
</tr>
<tr>
  <td height="5"></td>
  <td></td>
</tr>
</table>
</td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong></strong></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
<input type="submit" name="reload" value="Reload" class="button_other">
<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistshiftchangea.php'" class="button_delete">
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
</div>
<?php printListEmp("frmTAS");?>
</form>
</body>
</html>
