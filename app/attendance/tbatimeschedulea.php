<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
  	getSystem();
	
	$valuemenu="tbalisttimeschedulea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Time Schedule";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbalistshiftchangea.php"); exit;}
	
	if(getMyCookies("nolettercookies")!=""):
		$noletter=getMyCookies("nolettercookies");
		$empid=getMyCookies("empidcookies");
	else:
		$noletter=date("YmdHis");	
		$empid=getMyCookies("empidcookies");
	endif;	    
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=(getMyCookies("empidcookies")!="")?getMyCookies("empidcookies"):$_POST['empid'];
	}
	
	if($_POST["save"] || strtolower($_GET["action"])=="selected"){
		$groupid=$_POST['groupid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
		if($_POST["save"]) save();
	}else{
		$noletter = getMyCookies("nolettercookies");
		$empid = getMyCookies("empidcookies");
		$sqlquery="SELECT * FROM `tbatimescha` WHERE `noletter`='$noletter'";	
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$groupid=$data['groupid'];		
		$datepicker=$data['datefr'];
		$datepicker2=$data['datetl'];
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
	
	function save() {
		global $msg;global $empid;global $groupid;global $datepicker;global $datepicker2;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;global $uri;
	
		if(getMyCookies("nolettercookies")!=""){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="UPDATE `tbatimescha` SET `empid`='$empid', `groupid`='$groupid', `datefr`=";
				$sqlquery.="'$datepicker', `datetl`='$datepicker2', `descr`='$descr', `updated`='$now', `username`=";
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
				$sqlquery="INSERT INTO `tbatimescha` (`noletter`, `empid`, `groupid`, `datefr`, `datetl`, ";
				$sqlquery.="`descr`, `updated`, `username`) VALUES ('$noletter', '$empid', '$groupid', '$datepicker', ";
				$sqlquery.="'$datepicker2','$descr','$now','$keico_username')";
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
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalisttimeschedulea2.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function			
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 7,  date("Y")));
	if(empty($noletter)) $noletter=date("YmdHis");
?>
<html>
<head>
<title>Attendance -> Time Schedule</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
				
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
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
<p class="title_top_content">Time Schedule</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbatimeschedulea.php" name="frmTAS">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" class="title_in_box1">Time Schedule Information</td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="136" height="25"><strong>Letter Number</strong></td>
<td width="700" >
<input type="text" name="noletter" value="<?php echo $noletter; ?>" size="16" style="background:#FFF" readonly />
</td>
</tr>
<tr>
<td width="136" height="25"><strong>Employee ID</strong></td>
<td width="700" >
<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
</td>
</tr>
<tr>
<td height="25"><strong>Full Name</strong></td>
<td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
</tr>
<tr>
<td height="25"><strong>Schedule Group </strong></td>
<td>
<select name="groupid" id="groupid">
<?php
	$query="SELECT DISTINCT(`groupid`) FROM `tbashfscha`";
	$mysql=sql_query($query);
	if(sql_num_rows($mysql) > 0):
		echo "<option value=\"\">== Select One ==</option>";
	else:
		echo "<option value=\"\"></option>";
	endif;
	
	while($r=sql_fetch_array($mysql)):
		$ya=($groupid == $r["groupid"])? " selected":"";
		echo "<option value=\"".$r["groupid"]."\"{$ya}>".$r["groupid"]."</option>";
	endwhile;
?>
</select>
</td>
</tr>
<tr>
<td width="136" height="25"><strong>Date</strong></td>
<td>
<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> &nbsp To &nbsp <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"></td>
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
<td height="30" class="title_in_box2"></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
<input type="submit" name="reload" value="Reload" class="button_other">
<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalisttimeschedulea2.php'">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
  &nbsp;&nbsp;&nbsp;* = Require</span>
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
