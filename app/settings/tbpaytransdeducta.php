<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaytransdeducta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Transport Deduction";		
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$grpmenuaccessa = $_GET['id'];
	
	if ($_GET['action']=="changelist" || !empty($grpmenuaccessa) || isset($_GET['id'])){
		if(isset($_GET['id'])){
			$grpmenuaccessa=$_GET['id'];
		}else{
			if (empty($grpmenuaccessa)){
				$grpmenuaccessa=$_POST['grpmenulista'];
				$datemenuaccessa=explode("&",$_POST['datemenulista']);
				$start_date=$datemenuaccessa[0];
				$end_date=$datemenuaccessa[1];
			}
		}
		
		if(isset($_GET['id'])){
			$mysql=sql_query("select * from `tbpaytransdeducta` where `transgrp`='$grpmenuaccessa'");		
		}else{
			$mysql=sql_query("select * from `tbpaytransdeducta` where `transgrp`='$grpmenuaccessa' and 
							`datefr`='$start_date' and `datetl`='$end_date'");		
		}
		$r=sql_fetch_array($mysql);
		$strdesc=$r['descr'];
		$start_date=$r['datefr'];
		$end_date=$r['datetl'];
		$datemenuaccessa=$start_date."&".$end_date;
		$startdate_month=substr($start_date,5,2);
		$startdate_years=substr($start_date,0,4);
		$enddate_month=substr($end_date,5,2);
		$enddate_years=substr($end_date,0,4);
		$percentage=$r['percentage'];
		$amount=$r['amount'];
		$type=$r['type'];
	}else{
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
		$percentage=$_POST['percentage'];
		$amount=$_POST['amount'];
		$type=$_POST['type'];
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
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $amount;global $type;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $percentage;
	
		$amount=str_replace(",", "", $amount);		
		$bsdamount=encrypt($amount);
		
		$sqlquery="SELECT * FROM `tbpaytransdeducta` WHERE `transgrp`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `tbpaytransdeducta` (`transgrp`, `datefr`, `datetl`, `descr`, `amount`, 
						  `type`, `percentage`, `updated`, `username`) values ('$grpmenuaccessa', '$start_date', '$end_date', 
						  '$strdesc', '$amount', '$type', '$percentage', '$now', '$keico_username')";	
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else{
			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="update `tbpaytransdeducta` set `transgrp`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date', ";
				$sqlquery.="`descr`='$strdesc', `amount`='$amount', `type`='$type', `percentage`='$percentage', `updated`='$now', ";
				$sqlquery.="`username`='$keico_username' where `transgrp`='$grpmenuaccessa'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		$amount=number_format(floatval($amount), 0, ".", ",");
		$hasil=sql_query($sqlquery);
		  if ($hasil)  { 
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
		global $grpmenuaccessa; global $msg; global $hal; global $startdate_month; global $startdate_years;
		global $enddate_month; global $enddate_years;
		
		$sqlquery="DELETE FROM `tbpaytransdeducta` WHERE `transgrp`='$grpmenuaccessa' AND `datefr`='$datefr' AND `datetl`='$datetl'";
    	$hasil=sql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grpmenuaccessa; global $strdesc; global $startdate; global $enddate; global $amount; global $type;
		global $msg; global $now; global $keico_username; global $startdate_month; global $startdate_years; 
		global $enddate_month;global $enddate_years;global $percentage;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$grpmenuaccessa=""; $strdesc=""; $amount=""; $type=""; $percentage=""; $msg=""; $startdate_month=""; 
		$startdate_years=""; $enddate_month=""; $enddate_years="";
	}	
?>
<html>
<head>
<title>Benefit -> Transport Deduction</title>
<?php echo $grabber; ?>
<script language="javascript">
function URLSubmit(){
	document.frmtrans.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaytransdeducta.php&action=changelist';
	document.frmtrans.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return true;
		}else{
			alert('Required is empty..');
			return false;
		}
	}else{
		alert('Required is empty..');
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	
	if (group.replace(" ","") != ""){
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
<p class="title_top_content">Transport Deduction</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaytransdeducta.php" name="frmtrans">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Transport Deduction Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>Transport Group</strong></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <strong>Existing Level </strong>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT `transgrp` FROM `tbpaytransdeducta`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["transgrp"]) == strtolower($grpmenuaccessa))?"selected":"";
				echo "<option value=\"".$data["transgrp"]."\" $ya> ".$data["transgrp"]."</option>";
          		//echo "<option value=\"".$data["leveltrk"]."\" $ya>  ".$data["leveltrk"]."</option>";
			} 
		?>
        </select>
		&nbsp;
		<strong>Existing Date </strong>&nbsp;
		<select name="datemenulista" id="datemenulista" onChange="URLSubmit();">
		<option value=""></option>
			<?php 
			$sqlquery="SELECT * FROM `tbpaytransdeducta` where `transgrp`='$grpmenuaccessa'";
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
        <td><strong>Date</strong></td>
        <td>
        <select class="textbox" name="startdate_month">
        <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $startdate_month + 0)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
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
				$no=(strlen($i) == 1)?"0".$i:$i;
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
        <td><strong>Amount</strong></td>
        <td><input name='amount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $amount;?>"> 
          &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Month (Rp)</span></td>
      </tr>
      <tr>
        <td><strong>Percentage</strong></td>
        <td><input name='percentage' type='text' onKeyPress="return NumberOnly(event)" maxlength='3' size="3" value="<?php echo $percentage;?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">%</span></td>
      </tr>
      <tr>
        <td><strong>Type</strong></td>
        <td>
        <select name="type">
        <?php
			$arr=array(0 => "Full", "Half");
			for($i=0; $i <= 1; $i++){
				$ya= strtolower($arr[$i]) == strtolower($type)? " selected": "";
				echo "<option value=\"" . $arr[$i] . "\"{$ya}>" . $arr[$i] . "</option>";	
			}
		?>
        </select>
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
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?> onClick="return saveClick();">
          <input type="submit" name="delete" class="button_delete" id="delete" value="Delete" <?php echo $del;?> onClick="return deleteClick();">
          <input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmtrans.reset();">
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