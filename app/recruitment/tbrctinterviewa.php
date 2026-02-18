<?php
	include "function_file/function_getsys.php";

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbrctschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Interview Applicant";
	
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
	
	$load="$('#controlFrm').hide('slow'); showDefault();";
	
	if ($_POST["find"]){		
		$idinterview=$_POST["idinterview"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		$minute1=$_POST["minute1"];
		$second1=$_POST["second1"];
		$minute2=$_POST["minute2"];
		$second2=$_POST["second2"];		
		$location=$_POST["location"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];			
		
		if(intval($listn) != 0){
			for($i=0;$i<$listn;$i++){
				if($i!=0) $list.=",";
				$lists[$i]=$_POST['rctid'.$i];	
				$list.=$_POST['rctid'.$i];
				
			}
		}
		
		$load="document.getElementById('controlFrm').style.visibility='visible'";
		
		$_SESSION["rctlist_".$keico_username]=$list;
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="$('#controlFrm').hide('slow'); showFind();";
	}else if(strtolower($_GET["action"])=="selected"){
		$empid=$_GET["empid"];
		$idinterview=date("YmdHis");
		$datepicker=getMyCookies("rctdate");
		$minute1=getMyCookies("rctminute1");
		$second1=getMyCookies("rctsecond1");
		$minute2=getMyCookies("rctminute2");
		$second2=getMyCookies("rctsecond2");		
		$location=getMyCookies("rctlocation");
		$tfind=getMyCookies("rctfind");	

		if(!empty($_COOKIE['rctlistapp'])){
			$lists=@explode(",", getMyCookies('rctlistapp'));
		}
		
		$_SESSION["rctlist_".$keico_username]=getMyCookies('rctlistapp');
	}else if(strtolower($_GET["action"])=="edit"){
		$idinterview=getMyCookies("idschedulerct");
		
		$query="select * from `tbrctinterviewa` where `id_interview`='$idinterview'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$datepicker=$r['date_interview'];
		$empid=$r['empid'];
		$intStep=$r['interview_step'];
		$desc=$r['description'];
		$timefr=$r['timefr'];
		$minute1=substr($timefr, 0, 2);
		$second1=substr($timefr, 3, 2);
		
		$timetl=$r['timetl'];
		$minute2=substr($timetl, 0, 2);
		$second2=substr($timetl, 3, 2);	
		
		$location=$r['location'];
		
		$lists=@explode(",", $r['recruitid']);
		
		$_SESSION["rctlist_".$keico_username]=$r['recruitid'];
	}else if($_POST["save"]){
		$count_list=$_POST['listn'];
		
		for($a=0;$a<=10;$a++){
			$name_hide.=$_POST['rctname'.$a].",";
			if($_POST['rctname'.$a]==""){
				break;
			}
		}
		
		$idinterview=$_POST["idinterview"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		$intStep=$_POST['intStep'];
		$desc=$_POST['desc'];
		$companyids;
		$minute1=intval($_POST["minute1"]);
		$second1=intval($_POST["second1"]);
		if(intval($minute1) > 24){$minute1="24";}
		if(intval($second1) > 59){$second1="59";}
		if(strlen($minute1) == 1){$minute1="0".$minute1;}
		if(strlen($second1) == 1){$second1="0".$second1;}
		$timefr=$minute1.":".$second1;
		
		$minute2=intval($_POST["minute2"]);
		$second2=intval($_POST["second2"]);			
		
		if(intval($minute2) > 24){$minute2="24";}
		if(intval($second2) > 59){$second2="59";}
		if(strlen($minute2) == 1){$minute2="0".$minute2;}
		if(strlen($second2) == 1){$second2="0".$second2;}		
		$timetl=$minute2.":".$second2;
		
		if($timefr >= $timetl){
			$msg="Save process fail, times not valid..";
		}else{
			$location=$_POST["location"];
			$rctid=$_SESSION["rctlist_".$keico_username];
			
			$query="select * from `tbrctinterviewa` where `id_interview`='$idinterview'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r){
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					$query="update `tbrctinterviewa` set `date_interview` = '$datepicker', `timefr` = '$timefr', `timetl` = 
							'$timetl', `location` = '$location', `empid` = '$empid', `updated` = '$now', `username` = 
							'$keico_username', `recruitid` = '$rctid', `company_dest` = '$companyids', `interview_step`=
							'$intStep',`description`='$desc' where `id_interview`='$idinterview'";
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";
				}
			}else{
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					$query="insert into `tbrctinterviewa` (`id_interview`, `date_interview`, `empid`, `timefr`, `timetl`, 
							`location`, `recruitid`, `company_dest`, `interview_step`, `description`, `updated`, `username`, 
							`Status`) values ('$idinterview', '$datepicker', '$empid', '$timefr', '$timetl', '$location', 
							'$rctid', '$companyids', '$intStep', '$desc', '$now', '$keico_username','0')";
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";
				}
			}
			
			$e_rctid=explode(",",$rctid);
			for($a=0;$a<=count($e_rctid);$a++){
				$rct=$e_rctid[$a];
				$s="UPDATE `tbrctpersinfa` SET `Status`='1',`interview_step`='$intStep' where `empid`='$rct'";
				sql_query($s);
			}		
			
			$s="select * from `tbsecusernamea` where empid='$empid'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$y=$d['username'];
			
			
			
			$hasil=sql_query($query);
			$startTime=$datepicker." ".$timefr;
			$endTime=$datepicker." ".$timetl;
			$query="insert into `jqcalendar` (`Id`, `Subject`, `Location`, `Description`, `StartTime`, `EndTime`, 
					`IsAllDayEvent`, `Color`, `RecurringRule`, `empid`, `username`, `updated`) VALUES(null, 
					'Interview Schedule({$name_hide})', '$location', '', '$startTime', '$endTime', '1', 'Null', 
					'Null', '$empid', '$y', '$now')";
			
			
			sql_query($query);			
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $idinterview);
					}else{
						Log_User("Update", $hal, $idinterview);
					}
					$msg="Save process success";
				}
			}else{
				if(empty($msg)){$msg="Save process fail";}
			}
		}		
		
		$lists=@explode(",", $_SESSION["rctlist_".$keico_username]);
	}elseif($_GET['action']=="change"){
		$idinterview=$_POST['idinterview'];
		$intStep=$_POST['intStep'];
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$datepicker=$_POST['datepicker'];
		$minute1=$_POST['minute1'];
		$second1=$_POST['second1'];
		$minute2=$_POST['minute2'];
		$second2=$_POST['second2'];
		$location=$_POST['location'];
		$_SESSION["rctlist_".$keico_username]="";
	}else{
		
		$idinterview=date("YmdHis");
		$_SESSION["rctlist_".$keico_username]="";
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
  
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 3, date("Y")));
	
	$minute1=(!empty($minute1))?$minute1:"08";
	$second1=(!empty($second1))?$second1:"00";
	$minute2=(!empty($minute2))?$minute2:"17";
	$second2=(!empty($second2))?$second2:"00";
	
	if(isset($_GET['intStep2'])){
		echo "<script>alert('Tes');</script>";
	}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Interview Schedule</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">		
	var isdrag=false;
	var x,y;
	var dobj;
	var ie=document.all;
	var nn6=document.getElementById&&!document.all;
	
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
	
	function tanyasave(){
		var empid=document.getElementById("empid").value.replace(" ","");
		var n=document.getElementById("listn").value;
		
		if (empid != ""){
			if(confirm("Do yo want to save data ?!")){			
				return cekDate('datepicker');	
			}else{								
				return false;
			}
		}else{
			return false;
		}
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";
	}

	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}

	function RctList(varID, varValue, varAction){
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_rctinterview.php?empid="+varValue+"&action="+varAction;
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					varIDS.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			
			XMLHttpRequestObject.send(null);
		}
	}
	
	function movemouse(e){
		if (isdrag){
			dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
			dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
			return false;
		}
	}
	
	function selectmouse(e) 
	{
	  var fobj       = nn6 ? e.target : event.srcElement;
	  var topelement = nn6 ? "HTML" : "BODY";
	
	  while (fobj.tagName != topelement && fobj.className != "dragme")
	  {
		fobj = nn6 ? fobj.parentNode : fobj.parentElement;
	  }
	
	  if (fobj.className=="dragme")
	  {
		isdrag = true;
		dobj = document.getElementById("controlFrm");
		tx = parseInt(dobj.style.left+0);
		ty = parseInt(dobj.style.top+0);
		x = nn6 ? e.clientX : event.clientX;
		y = nn6 ? e.clientY : event.clientY;
		document.onmousemove=movemouse;
		return false;
	  }
	}
	
	function hideList(){
		$("#controlFrm").hide("slow");	
	}
	
	function viewList(){
		document.getElementById("controlFrm").style.visibility="visible";
		$("#controlFrm").show("slow");	
	}
	
	document.onmousedown=selectmouse;
	document.onmouseup=new Function("isdrag=false");
</script>
<style>
textarea{
	resize:none;
}
.dragme{
	float:left; 
	width:93.7%; 
	height:30px; 
	text-align:center; 
	color:#F00; 
	line-height:30px; 
	background:#F5F5F5; 
	margin:2px; 
	cursor:move;
}
</style>
</head>

<body onLoad="<?php echo $load;?>">
<p class="title_top_content">Interview Schedule</p>
<form method="POST" id="frmRCT" name="frmRCT" action="<?php echo $uri;?>?menu=tbrctinterviewa.php&action=change">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Interviewer</strong></td>
        <td width="713"><input type="text" name="idinterview" id="idinterview" value="<?php echo $idinterview;?>"></td>
      </tr>
      <tr>
        <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Employee ID</strong></td>
        <td>
        <input name="empid" type="text" id="empid" style="background:#FFFFFF" value="<?php echo $empid; ?>" size="22" readonly/>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
        <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27" valign="middle">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Name</strong></td>
        <td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFFFFF"/></td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input name="datepicker" type="text" id="datepicker" onFocus="this.select();" onKeyPress="return DateValue(event)" value="<?php echo $datepicker;?>" size="34"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
      </tr>
      <tr>
        <td height="27"><strong>Time</strong></td>
        <td><input name="minute1" type="text" id="minute1" size="3" maxlength="2" style="text-align:center" value="<?php echo $minute1;?>"/>
:
  <input name="second1" type="text" id="second1" size="3" maxlength="2" style="text-align:center" value="<?php echo $second1;?>"/>
&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;
<input name="minute2" type="text" id="minute2" size="3" maxlength="2" style="text-align:center" value="<?php echo $minute2;?>"/>
:
<input name="second2" type="text" id="second2" size="3" maxlength="2" style="text-align:center" value="<?php echo $second2;?>"/></td>
      </tr>
      <tr>
        <td valign="top"><strong>Location</strong></td>
        <td><span style="padding-top:5px">
          <textarea name="location" id="location" rows="10" cols="50"><?php echo $location;?></textarea>
        </span></td>
      </tr>
	  <tr>
		<td valign="top"><strong>Interview Step</strong></td>
		<td>	
			<span>
				<select name="intStep" onChange="frmRCT.submit()" id="intStep">
					<option value=""></option>
					<?php
						$s="SELECT * FROM `tbrctsetinterview`";
						$q=sql_query($s);
						
						while($d=sql_fetch_array($q)){
							$idIntStep=$d['name'];
							
					?>
							<option value="<?php echo $idIntStep;?>"
							<?php
								if($intStep==$idIntStep){
									echo "selected='selected'";
								}
							?>
							><?php echo $d['name']?></option>
					<?php
						}
					?>
				</select>
			</span>
		</td>
	  </tr>
	  <tr>
		<td valign="top"><strong>Description</strong></td>
		<td>
			<span>
				<textarea rows="10" cols="50" name="desc"><?php echo $desc?></textarea>
			</span>
		</td>
	  </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Attendee Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="viewList();" style="text-decoration:none" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Attendee</strong></a>
        <br /><br />
        <div id="listinterview" style="max-height:500px; overflow:auto; padding-left:100px">
        <table width="600" border="0" cellspacing="0" cellpadding="0" style="margin-top:20px">
			<tbody>
				<tr>
					<td>
						<div id="listluar">
							<table width="100%" border="0" cellpadding="1" cellspacing="0">
								<tbody>
									<tr>
										<td>
											<div class="listheader">
												<table width="100%" cellpadding="0" cellspacing="0" border="0">
													<tbody>
														<tr>
															<td width="5" align="center"></td>
															<td width="25" align="center"></td>
															<td width="25" align="center"></td>
														</tr>
													</tbody>
												</table>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
							<table width="100%" cellpadding="0" cellspacing="0" border="0">
								<tbody>
									<tr>
										<td class="fieldlisth"  width="100"><strong>Applicant ID</strong></td>
										<td class="fieldlisth"  width="100"><strong>Name</strong></td>
										<td class="fieldlisth" width="100"><strong>Position</strong></td>
										<Td class="fieldlisth" width="100"><strong>Title</strong></td>
										<td class="fieldlisth" width="100"><strong>Action</strong></td>
									</tr>
									<?php
									for($i=0;$i<count($lists);$i++){
										$rctid2[$i]=$lists[$i];
										$query="select * from `tbrctpersinfa` where `empid` = '".$rctid2[$i]."'";
										$mysql=sql_query($query);
										$r=sql_fetch_array($mysql);
													
										$rctname2[$i]=$r['firstname'];
										$rctname2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
										$rctname2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
													
										$rctposition2[$i]=$r['positionid'];
										$rcttitle2[$i]=$r['titleid'];
									}
									
									if(!empty($_SESSION["rctlist_".$keico_username])){			
										for($i=0;$i<count($lists);$i++){
										$name.=",".$rctname2[$i];
									?>
										<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);" bgcolor="#FFFFFF">
											<td class="fieldvalue"><input name="rctid<?php echo $i;?>" type="text" id="rctid<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="18" readonly value="<?php echo $rctid2[$i];?>"></td>
											<td class="fieldvalue"><input name="rctname<?php echo $i;?>" type="text" id="rctname<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly value="<?php echo $rctname2[$i];?>"></td>
											<td class="fieldvalue"><input name="rctposition<?php echo $i;?>" type="text" id="rctposition<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly value="<?php echo $rctposition2[$i];?>"></td>
											<td class="fieldvalue"><input name="rcttitle<?php echo $i;?>" type="text" id="rcttitle<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="30" readonly value="<?php echo $rcttitle2[$i];?>"> </td>
											<td class="fieldvalue"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="RctList('listinterview', '<?php echo $rctid2[$i];?>', 'remove')"> <input type="hidden" name="name_hide" value="<?php echo $name;?>"/></td>
									  </tr>
									  <?php		
										}
									}
									  ?>
								</tbody>
							</table>
						</div>
					</td>
				</tr>
			</tbody>
        </table>
        </div>
        <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
		
        </td>
      </tr>
      <tr>
        <td height="17"></td>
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
        <td class="asADS"><input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();"/>
          <input type="button" name="back" class="button_delete" value="Back" onClick="window.location='<?php echo $uri; ?>?menu=tbrctschedulea.php';">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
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
  <div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:50px; left:180px; visibility:hidden;">
	<div style="clear:both; height:1px;"></div>
    <div class="dragme" style="">
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Applicant</strong>
    </div><div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
      <strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
    <div style="overflow:auto; height:350px;">
    <br />
    <table width="600" border="1" cellspacing="2" cellpadding="2">
      <tr bgcolor="#F3F3F3" style="visibility:hidden;">
        <td height="35" colspan="5"><strong>Search</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" id="tfind" style="font-size:11px" size="25" value="<?php echo $tfind;?>"><input name="find" type="submit" value="search" style="font-size:11px"></td>
      </tr>
      <tr bgcolor="#F3F3F3">
        <td width="106" height="25"><strong>Recruit ID</strong></td>
        <td width="131"><strong>Name</strong></td>
        <td width="133"><strong>Position</strong></td>
        <td width="157"><strong>Title</strong></td>
        <td width="29">&nbsp;</td>
      </tr>
      <?php
		$n=0;
		
		if($_POST['intStep']==""){
			$intStep2=1;
		}else{
			$intStep2=$_POST['intStep'];
		}
		
		$s="SELECT * FROM `tbrctassfacanswa`";
		$q=sql_query($s);
		while($d=sql_fetch_array($q)){
			$arr_assfacanswa[$d['empid']]=array("Status"=>$d['resultstatus']);
		}
		$query="select * from `tbrctpersinfa` where (`empid` like '%$tfind%' or `firstname` like '%$tfind%' or 
				`midname` like '%$tfind%' or `lastname` like '%$tfind%' or `positionid` like '%$tfind%' or 
				`titleid` like '%$tfind%') and (`company_dest`='$companyids') and (`flags`='0' or `flags`='') 
				and (`interview_step`<>'$intStep2' or `interview_step` is NULL) order by `requestid` asc";
		
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			if(($arr_assfacanswa[$r['empid']]["Status"]=="") || ($arr_assfacanswa[$r['empid']]<>"" && 
				$arr_assfacanswa[$r['empid']]["Status"]=="pass")){
			$n++;
									
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
			$positions=@explode(",", $r['positionid']);
			$positionid=$positions[1];
			$titles=@explode(",", $r['titleid']);
			$titleid=$titles[1];
      ?>
      <tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
        <td height="25" align="center" style="padding:0"><input name="t1" type="text" id="t1" style="font-size:10px; background:#FFF; width:100%; border:none;" size="18" readonly value="<?php echo $r['empid'];?>"></td>
        <td align="center" style="padding:0"><input name="t2" type="text" id="t2" style="font-size:10px; background:#FFF; width:100%; border:none;" size="25" readonly value="<?php echo $name;?>"></td>
        <td align="center" style="padding:0"><input name="t3" type="text" id="t3" style="font-size:10px; background:#FFF; width:100%; border:none;" size="25" readonly value="<?php echo $positionid;?>"></td>
        <td align="center" style="padding:0"><input name="t4" type="text" id="t4" style="font-size:10px; background:#FFF; width:100%; border:none;" size="30" readonly value="<?php echo $titleid;?>"></td>
        <td align="center" style="padding:0"><img src="image/add.gif" width="18" height="18" title="Add" onClick="RctList('listinterview', '<?php echo $r['empid'];?>', 'add')"></td>
      </tr>
      <?php
	  }
		}
      ?>
    </table>
    </div>
    </div>
  </div>
</div>
<?php printListEmp3("frmRCT");?>
</form>
</body>
</html>