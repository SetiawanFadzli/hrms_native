<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbalistearlyouta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Early Out Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");
		
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		
		$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,$from_month,$from_years);
		$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month-1, $cut1, $from_years));
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
			
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$during=($_POST['during']);
		$hour_out=$_POST['hour_out'];
		$descr=$_POST['descr'];
		$passaway=($_POST['passaway']=="on")?"c":"u";			
		$approved=$_POST['approved'];
	}else{
		$query="select * from `tbaoutpermita` where `noletter` = '$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid=$r['empid'];	
		$datepicker=$r['datet'];
		$during=($r['during']);
		$descr=$r['descr'];
		$passaway=$r['passaway'];	
		$approved=$r['approved'];
		$msgs="";
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	if($_POST["save"]){save();}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $now;global $keico_username;global $approved; global $uri;
		
		if(getMyCookies("nolettercookies")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){
					
					$authorized=($r["acc"] == $keico_username)? 1: 0;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$aktif=1;
				$cek=1;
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
				$aktif=0;
				$cek=1;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
	  	if($cek==1){
			
			//convert_query($Rquery);
			if(empty($num) || (strtolower($row["noletter"]) == strtolower($noletter))){
				
					
			}else{
				$msg="Save process fail.. Data earlyout permit with Employee ID and date selected has been used..";	
				echo "<script language='javascript'>alert('Save process fail.. Data earlyout permit with Employee ID and date selected has been used..');</script>";
			}
		}
		//echo $query;exit;
		//convert_query($query);exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}

				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);
								
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbalistearlyouta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
	if(empty($passaway)) $passaway="c";
	if(empty($during)) $during="00:00";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
<head>
<title>Attendance -> Early Out Permit</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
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
		var id=document.getElementById("empid").value.replace(" ","");
		
		/*if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}
		}else{
			alert('Required is empty..');	
			return false;
		}*/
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
		
	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("during").value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
			if(HH1.length==1) HH1="0"+HH1;
			if(MM1.length==0) MM1="00";
			if(MM1.length==1) MM1="0"+MM1;
			
			if(parseFloat(HH1) > 23) HH1="23";
			if(parseFloat(HH1) < 1) HH1="00";
			if(parseFloat(MM1) > 59) MM1="59";
			if(parseFloat(MM1) < 1) MM1="00";
		}else{
			HH1="00";
			if(parseFloat(hour1) > 59){MM1="59";}
			else if(parseFloat(hour1) < 1) {MM1="00";}
			else{MM1=parseFloat(hour1);}
			
			var minute1=parseFloat(MM1)+'';
			if(minute1.length == 1) MM1="0"+parseInt(MM1);
		}
		
		document.getElementById("during").value=HH1+":"+MM1;
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Payroll History</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbpayhistory.php" name="frmTAS">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" class="title_in_box1">Payroll History Information</td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="136" height="25"><strong>Employee ID</strong></td>
<td width="700" ><span style="color:#F00000">
  <?php
	if(strtolower($keico_username) != "everyone"){
?>
  <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
  <?php
	if(getMyCookies("nolettercookies") == ""){
?>
  <input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
  <?php
	}
?>
  <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
  <?php
	}else{
?>
  <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
  <?php
	}
?></td>
</tr>
<tr>
<td height="25"><strong>Full Name</strong></td>
<td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
</td>
</tr>

<tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td><select class="textbox" name="from_month">
          <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
	  ?>
        </select class="textbox">
          <select class="textbox" name="from_years">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
          </select class="textbox"></td>
      </tr>
<tr>
  <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
  <td style="padding-top:5px;padding-bottom:5px;vertical-align:top"><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
</tr>
<!--
<tr>
  <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top; visibility:hidden"><strong>Full Time</strong></td>
  <td style="padding-top:5px;padding-bottom:5px;vertical-align:top; visibility:hidden"><input name="passaway" type="checkbox" id="passaway" <?php if(strtolower($passaway) == "c") echo "checked";?>></td>
</tr>
<tr style="display:none;">
  <?php if ((strtolower($keico_username) == "admin") or ($arrmenuapp[$fndmenu]=='c')){?>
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
  <input name="approved" type="radio" value="" checked <?php echo $ya3;?>>
  &nbsp;Pending&nbsp;&nbsp;&nbsp; </td>
  <td>&nbsp;</td><?php } ?>
</tr>
  <tr>
    <?php if ($arrmenuapp[$fndmenu]=='c'){ ?><td height="25">&nbsp;</td>
        <td width="700"><span style="padding-top:5px;padding-bottom:5px;vertical-align:top">
          <?php
	echo $msgs;
?>
        </span></td> <?php } ?>
    <td>&nbsp;</td>
  </tr>
-->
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
<?php 
	$query="SELECT * FROM `tbaoutpermita` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
	//convert_query($query);
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);	
	if($r["approved"] == '' || $r["approved"] == ' '){
?>
<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
<?php
	}
?>
<input type="submit" name="reload" value="Reload" class="button_other">
<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistearlyouta.php'">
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