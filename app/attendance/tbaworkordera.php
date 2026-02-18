<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbalistworkordera.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Work Order Letter";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$empid=$_POST["empid"];	
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if($_POST["save"]){	
		$noletter=$_POST['noletter'];	
		$noletter2=$_POST['noletter2'];	
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];	
		$descr=$_POST['descr'];
		$approved=$_POST['approved'];
		
		save();
	}else{
		
		$noletter2=$_GET['nomorsurat'];
		$query="select * from `tbaworkordera` where `noletter` = '$noletter2'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$noletter=$r['noletter'];
			$empid=$r['empid'];	
			$datepicker=$r['datet'];
			$descr=$r['descr'];
			
			$approved=$r['approved'];
			$msgs="";
			if ($approved=='c'){
				$msgs="Approved by ".$r['username']." on ".$datepicker;
			}else if ($approved=='u'){
				$msgs="Rejected by ".$r['username']." on ".$datepicker;
			}
		}
		
	}
	
		
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
			$name=$row['firstname'];
			$name.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
	}

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $username;
		global $descr;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username; global $approved;global $noletter2;
		
		if(!empty($noletter2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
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
			$Rquery="SELECT * FROM `tbaworkordera` WHERE `empid`='$empid' AND `datet`='$datepicker'";
			$mysql=sql_query($Rquery);
			$num=sql_num_rows($mysql);
			if($num > 0){
				sql_query("delete from `tbaworkordera` where `noletter`='$noletter'");
				$query="insert into `tbaworkordera` (`noletter`, `empid`, `datet`,`descr`,`approved`,
				`updated`,`username`) values ('$noletter','$empid','$datepicker','$descr','$approved','$now',
				'$keico_username')";
				
			}else {
				$query="insert into `tbaworkordera` (`noletter`, `empid`, `datet`,`descr`,`approved`,
				`updated`,`username`) values ('$noletter','$empid','$datepicker','$descr','$approved','$now',
				'$keico_username')";
				
			}
			
		}
		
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
				
				echo "<script language='javascript'>alert('Save process success..');window.location='tbalistworkordera.php'</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	if(empty($noletter))$noletter=date("YmdHis");
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
<head>
<title>Attendance -> Work Order Letter</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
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
		var id=document.getElementById("empid").value.replace(" ","");
		
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}
		}else{
			alert('Require is empty..');	
			return false;
		}
	}
	
function cekValue(){
	var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
	var hour1=document.getElementById("hour_in").value;
	var hour2= document.getElementById("hour_out").value;
	HH1="";MM1="";HH2="";MM2="";
	
	if(hour1.replace(" ","") == "") hour1="00:00";
	if(hour2.replace(" ","") == "") hour2="00:00";
	
	var search1=hour1.search(":");
	var search2=hour2.search(":");
	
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
	
	if(search2 != -1){
		var times2=hour2.split(":");
		HH2=times2[0];
		MM2=times2[1];
		
		if(HH2.length==0) HH2="00";
		if(HH2.length==1) HH2="0"+HH2;
		if(MM2.length==0) MM2="00";
		if(MM2.length==1) MM2="0"+MM2;
		
		if(parseInt(HH2) > 23) HH2="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM2) > 59) MM2="59";
		if(parseInt(MM2) < 1) MM2="00";
	}else{
		HH2="00";
		if(parseFloat(hour2) > 59){MM2="59";}
		else if(parseFloat(hour2) < 1) {MM2="00";}
		else{MM2=parseFloat(hour2);}
		
		var minute2=parseFloat(MM2)+'';
		if(minute2.length == 1) MM2="0"+parseInt(MM2);
	}
	
	document.getElementById("hour_in").value=HH1+":"+MM1;
	document.getElementById("hour_out").value=HH2+":"+MM2;
}
</script>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Work Order Letter</span> </p>
<form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>?menu=tbaworkordera.php" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Work Order  Information</strong></td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><input type="hidden" name="noletter" id="noletter" value="<?php echo $noletter;?>">
    <input type="hidden" name="noletter2" id="noletter2" value="<?php echo $noletter2;?>">
	<?php
        if(strtolower($keico_username) != "everyone"){
    ?>
    <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
	<?php
        if(empty($noletter2)){
    ?>
    <input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
    <?php
        }
    ?>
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
    <td>
    <input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    </td>
  </tr>
  <!--<tr>
    <td height="25">&nbsp;</td>
    <td>
    Hour overtime From
    &nbsp;&nbsp;&nbsp;
    <input  name="hour_in" type="text" id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    TO 
    &nbsp;&nbsp;&nbsp;
    <input name="hour_out" type="text" id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    Format "HH:MM"
    </td>
  </tr>
  <tr>
    <td height="25">&nbsp;</td>
    <td>
    Cut Break 
    <input type="checkbox" name="cutbreak" id="cutbreak" <?php if(strtolower($cutbreak) == "c") echo "checked";?>></td>
  </tr>!-->
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
    <td style="padding-top:5px;padding-bottom:5px;vertical-align:top">
    <textarea name="descr" cols="40" rows="3" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
    </td>
  </tr>
 <!-- <tr>
    <td height="25" style="visibility:hidden"><strong>Use This Time</strong></td>
    <td style="visibility:hidden" ><input name="usethistime" type="checkbox" id="usethistime" <?php if(strtolower($usethistime) == "c") echo "checked";?> /></td>
  </tr>!-->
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
        <td width="310"><span style="padding-top:5px;padding-bottom:5px;vertical-align:top">
          <?php
	echo $msgs;
?>
        </span></td> <?php } ?>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="5"></td>
    <td></td>
  </tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
	<td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
    <td>
    <input type="submit" name="save" value="Save" onClick="return tanyasave()">
    <input type="submit" name="reload" value="  reload  ">
    <input type="button" name="cancel" value="Cancel" onClick="window.location='tbalistworkordera.php'">
    <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
    <span style="color:#F00000;font-weight:bold"><br /><br />
    &nbsp;&nbsp;&nbsp;* = Require
    </span>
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