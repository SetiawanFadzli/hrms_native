<?php
	include "function_file/function_getsys.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaymedicala.php";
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
	
	if ($_GET['action']=="changelist" || !empty($grpmenuaccessa) || isset($_GET['id'])){

		if(isset($_GET['id'])){
			$grpmenuaccessa=$_GET['id'];
		}else{
			if (empty($grpmenuaccessa)) {
				$grpmenuaccessa= $_POST['grpmenulista'];
				$datemenuaccessa=explode("&",$_POST['datemenulista']);
				$start_date=$datemenuaccessa[0];
				$end_date=$datemenuaccessa[1];
			}
		}
		
		if(isset($_GET['id'])){
			$mysql=sql_query("select * from `tbpaymedicala` where `medicalgrp`='$grpmenuaccessa'");
		}else{
			$mysql=sql_query("select * from `tbpaymedicala` where `medicalgrp`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'");
		}
		$r=sql_fetch_array($mysql);
		$strdesc=$r['strdesc'];
		$start_date=$r['datefr'];
		$end_date=$r['datetl'];
		$datemenuaccessa=$start_date."&".$end_date;
		$startdate_month=substr($start_date,5,2);
		$startdate_years=substr($start_date,0,4);
		$enddate_month=substr($end_date,5,2);
		$enddate_years=substr($end_date,0,4);
		$maxday=$r['maxday'];
		$dayamount=$r['dayamount'];
		$yearamount=$r['yearamount'];
	}else{
		$datemenuaccessa=$_POST['datemenulista'];
		
		$grpmenuaccessa=$_POST['grpmenuaccessa'];
		$strdesc=$_POST['strdesc'];
		$startdate_month=$_POST['startdate_month'];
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
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $maxday;global $dayamount;
		global $yearamount;global $now;global $msg;global $keico_username;global $fndmenu;global $arrmenuupd;
	  	global $arrmenuwrt;global $hal;
		
		$sqlquery="SELECT * FROM `tbpaymedicala` WHERE `medicalgrp` ='$grpmenuaccessa'  and `datefr`='$start_date' and `datetl`='$end_date'";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `tbpaymedicala` (`medicalgrp`,`datefr`,`datetl`,`strdesc`,`maxday`,`dayamount`,`yearamount`,`updated`, `username`)values 
				('$grpmenuaccessa', '$start_date', '$end_date'";
				$sqlquery.=", '$strdesc', '$maxday', '$dayamount', '$yearamount', '$now', '$keico_username')";	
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
				$sqlquery="update `tbpaymedicala` set `medicalgrp`='$grpmenuaccessa', `datefr`='$start_date', ";
				$sqlquery.="`datetl`='$end_date', `strdesc`='$strdesc', `maxday`='$maxday', `dayamount`='$dayamount', ";
				$sqlquery.="`yearamount`='$yearamount', `updated`='$now', `username`='$keico_username' where ";
				$sqlquery.="`medicalgrp`='$grpmenuaccessa'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
			$sqlquery = convert_query($sqlquery, 1);
		}
		$mysql=sql_query($sqlquery);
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
		global $grpmenuaccessa;global $msg;global $hal;
		
		$sqlquery="DELETE FROM `tbpaymedicala` WHERE `medicalgrp`='$grpmenuaccessa'";
    	$hasil=sql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $maxday;global $msg;
		global $dayamount;global $yearamount;global $startdate_month;global $startdate_years;global $enddate_month;
		global $enddate_years;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";	
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$strdesc="";$maxday="";$dayamount="";$yearamount="";$msg="";
		$startdate_month="";$startdate_years="";$enddate_month="";$enddate_years="";
	}	
	
	$y=date("Y");
	$m=date("m");
	$d=date("d");
	
	if(empty($startdate_month)) $startdate_month=$m;
	if(empty($startdate_years)) $startdate_years=$y;
	if(empty($enddate_month)) $enddate_month=date("m", mktime(0, 0, 0, $m + 1, $d, $y));
	if(empty($enddate_years)) $enddate_years=date("Y", mktime(0, 0, 0, $m + 1, $d, $y));
?>
<html>
<head>
<title>Reimburse -> Medical Table</title>
<?php echo $grabber; ?>
<script language="javascript">
function URLSubmit(){
	document.frmMedical.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaymedicala.php&action=changelist';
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
		alert ("Required data is empty...");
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


			

</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p class="title_top_content">Medical Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaymedicala.php" name="frmMedical">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Medical Group</strong></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        <span style="vertical-align:top;color:#F00000">*</span>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <strong>Existing Level</strong>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT `medicalgrp` FROM `tbpaymedicala`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["medicalgrp"]) == strtolower($grpmenuaccessa))?"selected":"";
				echo "<option value=\"{$data['medicalgrp']}\" $ya> {$data['medicalgrp']}</option>";
			} 
		?>
        </select>
		&nbsp;
		<strong>Existing Date</strong>&nbsp;
		<select name="datemenulista" id="datemenulista" onChange="URLSubmit();">
		<option value=""></option>
			<?php 
			$sqlquery="SELECT * FROM `tbpaymedicala` where `medicalgrp`='$grpmenuaccessa'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$d=$data["datefr"]."&".$data["datetl"];
				$ya=($d == $datemenuaccessa)?"selected":"";
				echo "<option value=\"".$data["datefr"]."&".$data["datetl"]."\" $ya> ".$data["datefr"]." to ".$data["datetl"]."</option>";
          		//echo "<option value=\"".$data["leveltrk"]."\" $ya>  ".$data["leveltrk"]."</option>";
			} 
		?>
		</select>
        </td>
      </tr>
      <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="startdate_month">
        <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $startdate_month + 0)?"selected":"";
				$no=(strlen($i) == 2)?"0".$i:$i;
				$monthName=date("F", mktime(0, 0, 0, $i, 1, 1980));
				echo "<option value=\"$no\" $ya> $monthName</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="startdate_years">
        <?php
			for ($i=2000;$i<=date("Y");$i++)
			{
				$ya=($i == $startdate_years + 0)?"selected":"";
				echo "<option value=\"$i\" $ya> $i</option>";
			}
		?>
        </select class="textbox">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <select class="textbox" name="enddate_month">
        <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $enddate_month + 0)?"selected":"";
				$no=(strlen($i) == 2)?"0".$i:$i;
				$monthName=date("F", mktime(0, 0, 0, $i, 1, 1980));
				echo "<option value=\"$no\" $ya> $monthName</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="enddate_years">
        <?php
			for ($i=2000;$i<="2050";$i++)
			{
				$ya=($i == $enddate_years + 0)?"selected":"";
				echo "<option value=\"$i\" $ya> $i</option>";
			}
		?>
        </select class="textbox">
        </td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:10px"><strong>Payment Details</strong></td>
      	<td style="padding:0">
		<?php 
			if($based=="c"){$ya1="checked";}else{$ya1="";}
			if($fixmonth=="c"){$ya2="checked";}else{$ya2="";}
			if($othospital=="c"){$ya3="checked";}else{$ya3="";}
		?> 
        <table width=50% border=0>
          <tr>
            <td width=80% height="30"></td>
          </tr>
          <tr>
            <td width=80% height="35" valign="top">
            <input name='maxday' type='text' value="<?php echo $maxday;?>" size="5" maxlength='4' onKeyPress="return NumberOnly(event)">
            &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Max Medical day per year (d)</span></td>
          </tr>
          <tr>
            <td width=80% height="35" valign="top">
            <input name='dayamount' type='text' maxlength='11' value="<?php echo $dayamount;?>" onKeyPress="return CurrencyValue(event)">
            &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span></td>
          </tr>
          <tr>
            <td width=80% height="25" valign="top">
            <input name='yearamount' type='text' maxlength='11' value="<?php echo $yearamount;?>" onKeyPress="return CurrencyValue(event)">
            &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Year (Rp)</span></td>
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>	

          <input type="submit" name="save" class="button_add" value="Save" onClick="return saveClick();"<?php echo $dis;?>>
          <input type="submit" name="delete" class="button_delete" id="delete" value="Delete" onClick="return deleteClick();"<?php echo $del;?>>
          <input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmMedical.reset();">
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
</body>
</html>