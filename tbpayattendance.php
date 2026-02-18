<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpayattendance.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Attendance Incentive";		
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_GET['action']=="changelist1" || $_GET['action']=="changelist2"){
		$posisi=$_POST['posisi'];
		$tanggal=$_POST['date'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		if($_GET['action']=='changelist1'){
			$mysql="select * from `hr_pay`.`tbpayattendance` where `datefr`='$datefr' and `datetl`='$datetl' limit 1";
		}else if ($_GET['action']=='changelist2'){
			$mysql="select * from `hr_pay`.`tbpayattendance` where positionid='$posisi' order by datefr desc limit 1";
		}
		$QRY=@mysql_query($mysql);
		while($r=@mysql_fetch_array($QRY)){
			$strdesc=$r['strdesc'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$based=$r['based'];
			$bsdamount=number_format(floatval(decrypt($r['basedamount'])), 0, ".", ",");
			$fixmonth=$r['fixmonth'];
			$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
			$jabatan=$r['positionid'];
			
		}
		
	}else if($_POST['save']){
		$tanggal=$_POST['date'];
		$strdesc=$_POST['strdesc'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$based=($_POST['based']=="on")?"c":"u";
		$bsdamount=($_POST['basedamount']);
		$fixmonth=($_POST['fixmonth']=="on")?"c":"u";
		$fixamount=($_POST['fixamount']);
		$jabatan=$_POST['jabatan'];
		$posisi=$_POST['posisi'];
		save();
		
	}
	
	
	if ($_POST["delete"]){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	if ($_POST["clear"]){clear();}

	function save(){
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $grpmenuaccessa1;global $datepicker;
		global $datepicker2;global $tanggal;global $datefr;global $datetl;global $jabatan;global $posisi;
	
		$bsdamounts="";
		$bsdamountss=explode(",", $bsdamount);
		for($i=0;$i<count($bsdamountss);$i++){
			$bsdamounts.=$bsdamountss[$i];
		}
		$bsdamount=encrypt($bsdamounts);
		
		$fixamounts="";
		$fixamountss=explode(",", $fixamount);
		for($i=0;$i<count($fixamountss);$i++){
			$fixamounts.=$fixamountss[$i];
		}
		$fixamount=encrypt($fixamounts);
		
		$otdays="";
		$otdayss=explode(",", $otday);
		for($i=0;$i<count($otdayss);$i++){
			$otdays.=$otdayss[$i];
		}
		$otday=encrypt($otdays);
		
		$sqlquery="SELECT * FROM `hr_pay`.`tbpayattendance` WHERE  `positionid`='$jabatan'";
		$mysql=@mysql_query($sqlquery);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `hr_pay`.`tbpayattendance` (`datefr`,`datetl`,`strdesc`,`based`,
				`basedamount`,`fixmonth`,`fixamount`,`updated`,`username`,`positionid`) values ('$datepicker',
				'$datepicker2'";
				$sqlquery.=", '$strdesc', '$based', '$bsdamount', '$fixmonth', '$fixamount'";
				$sqlquery.=", '$now', '$keico_username','$jabatan')";	
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else{
			if(strtotime($datepicker) > strtotime($r['datetl'])){
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
		
				if ($authorized==1){
					$sqlquery="insert into `hr_pay`.`tbpayattendance` (`datefr`,`datetl`,`strdesc`,`based`,
					`basedamount`,`fixmonth`,`fixamount`,`updated`,`username`,`positionid`) values ( 
					'$datepicker','$datepicker2'";
					$sqlquery.=", '$strdesc', '$based', '$bsdamount', '$fixmonth', '$fixamount'";
					$sqlquery.=", '$now', '$keico_username','$jabatan')";	
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";	
				}
				
			}else {
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
		
				if ($authorized==1){
					$sqlquery="update `hr_pay`.`tbpayattendance` set `datefr`='$datepicker', 
					`datetl`='$datepicker2', ";
					$sqlquery.="`strdesc`='$strdesc', `based`='$based', `basedamount`='$bsdamount', 
					`fixmonth`='$fixmonth',  ";
					$sqlquery.=" `updated`='$now', `username`='$keico_username',`positionid`='$jabatan' ";
					$sqlquery.="where `positionid`='$posisi' and `datefr`='$datefr' and `datetl`='$datetl'";	
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";	
				}
				
			}
			
		}
		
		$bsdamount=number_format(floatval($bsdamounts), 0, ".", ",");
		$fixamount=number_format(floatval($fixamounts), 0, ".", ",");
	     //echo $sqlquery;	
		$hasil=@mysql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $jabatan);
				}else{
					Log_User("Update", $hal, $jabatan);
				}
				$msg="Save process success..";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function delete(){
		global $grpmenuaccessa;global $msg;	global $hal;global $datefr;global $datetl;global $jabatan;
		
		$sqlquery="DELETE FROM `hr_pay`.`tbpayattendance` WHERE  `datefr`='$datefr' and `datetl`='$datetl'and `positionid`='$jabatan' LIMIT 1";
    	$hasil=@mysql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $jabatan); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $startdate;global $enddate;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;
		global $datepicker;global $datepicker2;global $datetl;global $datefr;global $tanggal;global $grpmenuaccessa1;
		global $jabatan;global $posisi;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$grpmenuaccessa="";$strdesc="";$based="u";$fixmonth="u";$ottrans="u";$bsdamount="";$fixamount="";$otday="";
		$othours="";$msg="";$datepicker="";$datepicker2="";$datefr="";$datetl="";$grpmenuaccessa1="";$tanggal="";
		$jabatan="";$posisi="";
	}	
	
?>
<html>
<head>
<title>Benefit -> Attendance Incentive</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">
function URLSubmit(){
	document.frmTrans.action='tbpayattendance.php?action=changelist';
	document.frmTrans.submit();
}
function URLSubmit1(){
	document.frmTrans.action='tbpayattendance.php?action=changelist1';
	document.frmTrans.submit();
}
function URLSubmit2(){
	document.frmTrans.action='tbpayattendance.php?action=changelist2';
	document.frmTrans.submit();
}

$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID,varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M || !M2 || M2 <= M){alert('Date not valid..'); return false;}
	}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var judul=document.getElementById('jabatan').value;
	
	if (group.replace(" ","") != "" && judul.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker','datepicker2');
			
		}else{
			alert('Require is empty..');
			return false;
		}
	}else{
		alert('Require is empty..');
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var judul=document.getElementById('jabatan').value;
	if (group.replace(" ","") != "" && judul.replace(" ","") != ""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Attendance Incentive</span></p>
<form method="POST" action="tbpayattendance.php" name="frmTrans">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Attendance Incentive Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td></td>
        <td><strong>Position existing</strong>&nbsp;&nbsp;&nbsp;
        <select name="posisi" id="posisi" onChange="URLSubmit2();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT `positionid` FROM `hr_pay`.`tbpayattendance`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$pp=explode(",",$data['positionid']);
				$ya=(strtolower($data["positionid"]) == strtolower($posisi))?"selected":"";
				echo "<option value=\"$data[positionid]\" $ya> $pp[1]</option>";
			} 
		?>
        </select> &nbsp;&nbsp;&nbsp;&nbsp;<strong>Date exist</strong><select name="date" id="date" onChange="URLSubmit1();">
        <option value=""></option>
        <?php 
		$query="select * from `hr_pay`.`tbpayattendance`  where  `positionid`='$posisi'";
		$mysql=@mysql_query($query);
		while($sql=@mysql_fetch_array($mysql)){
			$date=$sql['datefr']."/".$sql['datetl'];
			$ya=($date==$tanggal)?"selected":"";
			echo "<option value=\"$date\" $ya>$date</option>";
		}
		?>
        </select></td>
      </tr>
      <tr>
        <td><strong>Position</strong></td>
    <td><select name="jabatan" id="jabatan">
            <option value="">==Select One==</option>
            <?php 
				$query_jab="select * from `hr_atts`.`tbtpositiona` order by positionid asc";
				$exec=@mysql_query($query_jab);
				while($jab=@mysql_fetch_array($exec)){
					$posi=$jab['positionid'].",".$jab['descr'];
					$ya=($posi==$jabatan)?"selected":"";
					echo"<option value=\"$posi\" $ya>$jab[descr]</option>";
				}
			?>
            </select></td>
      </tr>
      <tr>
        <td width="158" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="678" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea>
       
        </td>
      </tr>
      <tr>
        <td><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      <input type="hidden" name="datefr" value="<?php echo $datefr;?>">&nbsp;&nbsp;&nbsp;<strong> To </strong>&nbsp;&nbsp; <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
      <input type="hidden" name="datetl" value="<?php echo $datetl;?>">
        </td>
      </tr>
       
   
    
    
   
      <tr>
      	<td colspan="2">
		<?php 
			if(strtolower($based)=="c"){$ya1="checked";}else{$ya1="";}
			if(strtolower($fixmonth)=="c"){$ya2="checked";}else{$ya2="";}
			
		?> 
			<table width=60% border=0>
             <tr>
               <td width=31% height=10></td>
               <td width=69% ></td>
             </tr>
             <tr>
               <td width=31% height=25 valign='bottom' align="right">
               <input name='based' type='checkbox' <?php echo $ya1;?>>
               </td>
               <td width=69% ><div class=style5>Based on presence</div></td>
             </tr>
             <tr>
               <td width=31% height="35" valign="top"></td>
               <td width=69% valign="top">
               <input name='basedamount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $bsdamount;?>">
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span>
               </td>
             </tr>
             <tr>
               <td width=31% height=25 valign='bottom' align="right">
               <input name='fixmonth' type='checkbox' <?php echo $ya2;?>>
               </td>
               <td width=69% >Fix every month</td>
             </tr>
             <tr>
               <td width=31% height="35" valign="top"></td>
               <td width=69% valign="top">
               <input name='fixamount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $fixamount;?>">
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Month (Rp)</span>
               </td>
             </tr>
            
           </table>
         </td>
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          	
          <input type="submit" name="save" value="    save    " <?php echo $dis; ?> onClick="return saveClick();">
          <input type="submit" name="delete" id="delete" value="   delete   " <?php echo $del; ?> onClick="return deleteClick();">
          <input type="submit" name="clear" value="    clear    " onClick="document.frmTrans.reset();">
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
</form>
</body>
</html>