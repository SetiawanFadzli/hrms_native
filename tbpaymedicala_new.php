<?php
	include "function_file/function_getsys.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaymedicala_new.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Medical";
	$grpmenuaccessa=$_GET['id'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	if ($_GET['action']=="changelist" || $_GET['action']=="changelist3" || $_GET['action']=="changelist2"){

		$grpmenulista= $_POST['grpmenulista'];
		$grdmenulista = $_POST['grdmenulista'];
		$date = explode("/", $_POST['rdate']);
		$datefr= $date[0]; 
		$datetl = $date[1];
		if($_GET['action']=='changelist'){
			$mysql=@mysql_query("select * from `hr_pay`.`tbpaymedicala` where `medicalgrp`='$grpmenulista' order by datefr desc limit 1");
		}else if($_GET['action']=='changelist2'){
			$mysql=@mysql_query("select * from `hr_pay`.`tbpaymedicala` where `medicalgrp`='$grpmenulista' and `status` = '$grdmenulista' order by datefr 
			desc limit 1");
		}else{
			$mysql=@mysql_query("select * from `hr_pay`.`tbpaymedicala` where `medicalgrp`='$grpmenulista' and `datefr`='$datefr' and `datetl`='$datetl' 
			and `status` = '$grdmenulista' order by datefr desc limit 1");	
		}

		while($r=@mysql_fetch_array($mysql)){
			$strdesc=$r['strdesc'];
	/*		$start_date=$r['datefr'];
			$end_date=$r['datetl'];
			$startdate_month=substr($start_date,5,2);
			$startdate_years=substr($start_date,0,4);
			$enddate_month=substr($end_date,5,2);
			$enddate_years=substr(te$end_date,0,4);
			$maxday=$r['maxday'];
			$dayamount=$r['dayamount'];
			$yearamount=$r['yearamount'];
			$datefr2=$r['yearamount']; 
	*/		$status = $r['status'];
			$datefr2=$r['datefr']; 
			$grade = $r['grade'];
			$payment = $r['yearamount'];
			$datepicker=$r['datefr']; 
			$datepicker2=$r['datetl']; 
			$grpmenuaccessa=$r['medicalgrp'];	
			$grdmenulista = $r['status'];
		}
	}else{
		$datefr2 = $_POST['rdate'];
		$grpmenuaccessa=$_POST['grpmenuaccessa'];	
		$strdesc=$_POST['strdesc'];
		$grdmenulista = $_POST['grdmenulista'];
/*		$startdate_month=$_POST['startdate_month'];
		$startdate_years=$_POST['startdate_years'];
		$enddate_month=$_POST['enddate_month'];
		$enddate_years=$_POST['enddate_years'];
		$countdate_end=getCountDay($enddate_month,$enddate_years);// Mencari jumlah hari
		if (strlen($startdate_month)==1){$startdate_month="0".$startdate_month;}
		if (strlen($enddate_month)==1){$enddate_month="0".$enddate_month;}
		$start_date=$startdate_years."-".$startdate_month."-01";
		$end_date=$enddate_years."-".$enddate_month."-".$countdate_end;
		$maxday=$_POST['maxday'];
		$dayamount=$_POST['dayamount'];
		$yearamount=$_POST['yearamount'];
*/		$status = $_POST['status'];
		$payment = $_POST['payment'];
		$datepicker = $_POST['datepicker'];
		$datepicker2 = $_POST['datepicker2']; 
	}
 
 	if ($_POST["save"]){save();}
	if ($_POST["delete"]){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	if ($_POST["clear"]){clear();}

	// Membuat sebuah fungsi yang berguna untuk menyimpan data kedalam database
	function save(){
		global $grpmenuaccessa;global $strdesc;global $datepicker;global $datepicker2;global $maxday;global $dayamount;
		global $yearamount;global $now;global $msg;global $keico_username;global $fndmenu;global $arrmenuupd;
	  	global $arrmenuwrt;global $hal;global $personal;global $status;global $payment;
		
		$sqlquery="SELECT * FROM `hr_pay`.`tbpaymedicala` WHERE `medicalgrp` ='$grpmenuaccessa' AND `datefr` = '$datepicker' and `datetl` = '$datepicker2' 
		and `status` = '$status'";
		$mysql=@mysql_query($sqlquery);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `hr_pay`.`tbpaymedicala`(`medicalgrp`,`datefr`, `datetl`, `strdesc`, 
				`maxday`, `dayamount`, `yearamount`, `updated`, `username`, `status`) values ('$grpmenuaccessa', 
				'$datepicker', '$datepicker2', '$strdesc', '', '', '$payment', '$now', '$keico_username', '$status')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="update `hr_pay`.`tbpaymedicala` set `medicalgrp`='$grpmenuaccessa', `datefr`='$datepicker', ";
				$sqlquery.="`datetl`='$datepicker2', `strdesc`='$strdesc', `status`='$status', `yearamount` = '$payment'";
//				$sqlquery.="`wife`='$wife', username='$keico_username', `children` = '$children', `max` = '$max' ";
				$sqlquery.="where `medicalgrp`='$grpmenuaccessa' and `datefr` = '$datepicker' and `datetl` = '$datepicker2' and `status` = '$status'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		 
		$mysql=@mysql_query($sqlquery) or die(mysql_error());
		if ($mysql)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $grpmenuaccessa);
				}else{
					Log_User("Update", $hal, $grpmenuaccessa);
				}
				$msg="Save process success..";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
		}
	}
	
	function delete(){
		global $grpmenuaccessa;global $msg;global $hal;global $status;
		
		$sqlquery="DELETE FROM `hr_pay`.`tbpaymedicala` WHERE `medicalgrp`='$grpmenuaccessa' and  `status`= '$status' LIMIT 1";
    	$hasil=@mysql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $maxday;global $msg;
		global $dayamount;global $yearamount;global $startdate_month;global $startdate_years;global $enddate_month;
		global $enddate_years;global $status;global $payment;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";	
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$strdesc="";$maxday="";$dayamount="";$yearamount="";$msg="";
		$startdate_month="";$startdate_years="";$enddate_month="";$enddate_years=""; $status="";$payment="";
	}	
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
?>
<html>
<head>
<title>Reimburse -> Medical Payment</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">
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
	
function URLSubmit(){
	document.frmMedical.action='tbpaymedicala_new.php?action=changelist';
	document.frmMedical.submit();
}
function URLSubmit2(){
	document.frmMedical.action='tbpaymedicala_new.php?action=changelist2';
	document.frmMedical.submit();
}
function URLSubmit3(){
	document.frmMedical.action='tbpaymedicala_new.php?action=changelist3';
	document.frmMedical.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
function keynumbers(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ if (unicode<48||unicode>57) return false }
	}
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Medical Payment</span></p>
<form method="POST" action="tbpaymedicala_new.php" name="frmMedical">
  <div style="border:1px solid #CCC; width:1000px; overflow:auto">
    <table width="1131" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Medical Payment Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="124" height="27"><strong>Medical Group</strong></td>
        <td width="393"><input style="display:none;" name="grpmenuaccessa1" type="text" id="grpmenuaccessa1" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
          <select name="grpmenuaccessa" id="grpmenuaccessa">
            <option value=""></option>
    <?php 
			$sqlquery="SELECT DISTINCT `descr` FROM `hr_atts`.`tbtpositiona`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["descr"]) == strtolower($grpmenuaccessa))?"selected":"";
				echo "<option value=\"$data[descr]\" $ya> $data[descr]</option>";
			} 
		?>
</select>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
        <td width="238"><strong style="text-align:right; ">Level existing</strong> &nbsp;:&nbsp;&nbsp;
          <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
          <option value=""></option>
          <?php 
			$sqlquery="SELECT DISTINCT `medicalgrp` FROM `hr_pay`.`tbpaymedicala`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["medicalgrp"]) == strtolower($grpmenulista))?"selected":"";
				echo "<option value=\"$data[medicalgrp]\" $ya> $data[medicalgrp]</option>";
			} 
		?>
        </select>  </td>
        <td width="350">Date :  
          <select name="rdate" id="rdate" onChange="URLSubmit3()">
        	<option value=""></option>
            <?php
				$sql="SELECT * FROM `hr_pay`.`tbpaymedicala` where `medicalgrp`='$grpmenulista' and `status` = '$grdmenulista'";
				$qry=@mysql_query($sql);
				while($isi=@mysql_fetch_array($qry)){
					$date = $isi['datefr']."/".$isi['datetl'];
					$ya=(strtolower($isi["datefr"]) == strtolower($datefr2))?"selected":"";
					echo "<option value=\"$date\" $ya> $date</option>";
				}
			?>
        </select></td>
      </tr>
      <tr>
        <td width="124" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="393" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
        <td width="238" style="padding-top:3px"><strong style="text-align:right; ">Status  existing</strong> &nbsp;:&nbsp;&nbsp;
            
        
          <select name="grdmenulista" id="grdmenulista" onChange="URLSubmit2();">
            <option value=""></option>
            <?php 
			$sqlquery="SELECT DISTINCT `status` FROM `hr_pay`.`tbpaymedicala` where `medicalgrp` = '$grpmenulista'";
			$Rquery=@mysql_query($sqlquery);
			$num= @mysql_num_rows($Rquery);
				while($data=@mysql_fetch_array($Rquery)){ 
					$ya=(strtolower($grdmenulista)==strtolower($data["status"]))?"selected":"";
					echo "<option value=\"$data[status]\" $ya> $data[status]</option>";
				} 
		?>
        </select></td>
        <td width="350" style="padding-top:3px">&nbsp;</td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
          <input type="hidden" name="datefr" value="<?php echo $datefr;?>">
          &nbsp;&nbsp;&nbsp;<strong> To </strong>&nbsp;&nbsp;
          <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
          <input type="hidden" name="datetl" value="<?php echo $datetl;?>">
          <select class="textbox" name="startdate_month" style="display:none;">
          <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $startdate_month + 0)?"selected":"";
				$no=(strlen($i) == 2)?"0".$i:$i;
				$monthName=date("F", mktime(0, 0, 0, $i, 1, 1980));
				echo "<option value=\"$no\" $ya> $monthName</option>";
			}
		?>
          </select class="textbox">
          <select class="textbox" name="startdate_years" style="display:none;">
            <?php
			for ($i=2000;$i<=date("Y");$i++)
			{
				$ya=($i == $startdate_years + 0)?"selected":"";
				echo "<option value=\"$i\" $ya> $i</option>";
			}
		?>
          </select class="textbox">
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong style="display:none;">To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <select class="textbox" name="enddate_month" style="display:none;">
    <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $enddate_month + 0)?"selected":"";
				$no=(strlen($i) == 2)?"0".$i:$i;
				$monthName=date("F", mktime(0, 0, 0, $i, 1, 1980));
				echo "<option value=\"$no\" $ya> $monthName</option>";
			}
		?>
  </select class="textbox">
  <select class="textbox" name="enddate_years" style="display:none;">
    <?php
			for ($i=2000;$i<="2050";$i++)
			{
				$ya=($i == $enddate_years + 0)?"selected":"";
				echo "<option value=\"$i\" $ya> $i</option>";
			}
		?>
</select class="textbox"></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:10px">Status</td>
        <td>
        <select name="status" id="status">
          <option value=""></option>
			<?php
            $stat = array(1 => "S0", "M0", "M1", "M2", "M3");
			for($x=1;$x<=count($stat);$x++){
				$ya=($stat[$x] == $status)?"selected":"";
				echo "<option value=\"$stat[$x]\" $ya>$stat[$x]</option>";
			}
			?>
        </select></td>
        <td style="padding:0">&nbsp;</td>
        <td style="padding:0">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:10px"><strong>Payment Details : </strong></td>
        <td><input type="text" name="payment" id="payment" value="<?php echo $payment;?>">
          <?php 
			if($based=="c"){$ya1="checked";}else{$ya1="";}
			if($fixmonth=="c"){$ya2="checked";}else{$ya2="";}
			if($othospital=="c"){$ya3="checked";}else{$ya3="";}
		?>
          <table width=99% border=0 style="display:none;">
            <tr>
              <td width=25%>Personal</td>
              <td width=75% height="30"><input type="text" name= "personal" id="personal" value="<?php echo $personal;?>" onKeyPress="return NumberOnly(event)"></td>
            </tr>
            <tr>
              <td>Wife / Husband </td>
              <td height="30"><input type="text" name= "wife" id="wife" value="<?php echo $wife;?>" onKeyPress="return NumberOnly(event)"></td>
            </tr>
            <tr>
              <td>Children</td>
              <td height="30"><input type="text" name= "children" id="children" value="<?php echo $children;?>" onKeyPress="return NumberOnly(event)"></td>
            </tr>
            <tr>
              <td>Max. Children</td>
              <td height="30"><input name= "max" type="text" id="max" value="<?php echo $max;?>" size="3" onKeyPress="return NumberOnly(event)"></td>
            </tr>
          </table></td>
        <td style="padding:0">&nbsp;</td>
        <td style="padding:0">&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:1000px; overflow:hidden">
    <table width="1000" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="61" class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>	

          <input type="submit" name="save" value="    save    " onClick="return saveClick();"<?php echo $dis;?>>
          <input type="submit" name="delete" id="delete" value="   delete   " onClick="return deleteClick();"<?php echo $del;?>>
          <input type="submit" name="clear" value="    clear    " onClick="document.frmMedical.reset();">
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