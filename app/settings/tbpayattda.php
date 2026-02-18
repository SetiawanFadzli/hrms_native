<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpayattda.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Meal";		
	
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
			$mysql=sql_query("select * from `tbpayattda` where `attdgrp`='$grpmenuaccessa'");		
		}else{
			$mysql=sql_query("select * from `tbpayattda` where `attdgrp`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'");		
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
		$based=$r['based'];
		$bsdamount=number_format(floatval(decrypt($r['basedamount'])), 0, ".", ",");
		$fixmonth=$r['fixmonth'];
		$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
		$ottrans=$r['ottrans'];
		$otday=number_format(floatval(decrypt($r['otamountday'])), 0, ".", ",");
		$othours=$r['minothour'];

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
		$based=($_POST['based']=="on")?"c":"u";
		$bsdamount=($_POST['basedamount']);
		$fixmonth=($_POST['fixmonth']=="on")?"c":"u";
		$fixamount=($_POST['fixamount']);
		$ottrans=($_POST['ottrans']=="on")?"c":"u";
		$otday=($_POST['otamountday']);
		$othours=($_POST['minothour']);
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
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;
	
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
		
		$sqlquery="SELECT * FROM `tbpayattda` WHERE `attdgrp`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){
			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `tbpayattda` (`attdgrp`, `datefr`, `datetl`, `strdesc`, `based`, 
						  `basedamount`, `fixmonth`, `fixamount`, `ottrans`, `otamountday`, `minothour`, `updated`, 
						  `username`) values ('$grpmenuaccessa', '$start_date', '$end_date', '$strdesc', '$based', 
						  '$bsdamount', '$fixmonth', '$fixamount', '$ottrans', '$otday', '$othours', '$now', 
						  '$keico_username')";	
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
				$sqlquery="update `tbpayattda` set `attdgrp`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date', ";
				$sqlquery.="`strdesc`='$strdesc', `based`='$based', `basedamount`='$bsdamount', `fixmonth`='$fixmonth', `fixamount`='$fixamount', ";
				$sqlquery.="`ottrans`='$ottrans', `otamountday`='$otday', `minothour`='$othours', `updated`='$now', `username`='$keico_username' ";
				$sqlquery.="where `attdgrp`='$grpmenuaccessa'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		$bsdamount=number_format(floatval($bsdamounts), 0, ".", ",");
		$fixamount=number_format(floatval($fixamounts), 0, ".", ",");
		$otday=number_format(floatval($otdays), 0, ".", ",");
		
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
		
		$day=getCountDay($enddate_month ,$enddate_years);
		$datefr=date("Y-m-d", mktime(0, 0, 0, $startdate_month, 1, $startdate_years));
		$datetl=date("Y-m-d", mktime(0, 0, 0, $enddate_month, $day, $enddate_years));
		$sqlquery="DELETE FROM `tbpayattda` WHERE `attdgrp`='$grpmenuaccessa' AND `datefr`='$datefr' AND `datetl`='$datetl'";
    	$hasil=sql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $startdate;global $enddate;global $based;global $bsdamount;global $fixmonth;
		global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;global $keico_username;
		global $startdate_month;global $startdate_years;global $enddate_month;global $enddate_years;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$grpmenuaccessa="";$strdesc="";$based="u";$fixmonth="u";$ottrans="u";$bsdamount="";$fixamount="";$otday="";
		$othours="";$msg="";$startdate_month="";$startdate_years="";$enddate_month="";$enddate_years="";
	}	
?>
<html>
<head>
<title>Benefit -> Attendance Table</title>
<?php echo $grabber; ?>
<script language="javascript">
function URLSubmit(){
	document.frmMeal.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayattda.php&action=changelist';
	document.frmMeal.submit();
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
<p class="title_top_content">Attendance Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayattda.php" name="frmMeal">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Attendance Table Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>Attendance Group</strong></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <strong>Existing Level </strong>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT `attdgrp` FROM `tbpayattda`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["attdgrp"]) == strtolower($grpmenuaccessa))?"selected":"";
				echo "<option value=\"".$data["attdgrp"]."\" $ya> ".$data["attdgrp"]."</option>";
          		//echo "<option value=\"".$data["leveltrk"]."\" $ya>  ".$data["leveltrk"]."</option>";
			} 
		?>
        </select>
		&nbsp;
		<strong>Existing Date </strong>&nbsp;
		<select name="datemenulista" id="datemenulista" onChange="URLSubmit();">
		<option value=""></option>
			<?php 
			$sqlquery="SELECT * FROM `tbpayattda` where `attdgrp`='$grpmenuaccessa'";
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
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" style="padding: 3px 8px;" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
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
      	<td colspan="2">
		<?php 
			if(strtolower($based)=="c"){$ya1="checked";}else{$ya1="";}
			if(strtolower($fixmonth)=="c"){$ya2="checked";}else{$ya2="";}
			if(strtolower($ottrans)=="c"){$ya3="checked";}else{$ya3="";}
		?> 
			<table width=50% border=0>
             <tr>
               <td width=29% height=10></td>
               <td width=71% ></td>
             </tr>
             <tr>
               <td width=29% height=25 valign='bottom' align="right">
               <input name='based' type='checkbox' <?php echo $ya1;?>>
               </td>
               <td width=71% ><div class=style5>Based on presence</div></td>
             </tr>
             <tr>
               <td width=29% height="35" valign="top"></td>
               <td width=71% valign="top">
               <input name='basedamount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $bsdamount;?>">
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span>
               </td>
             </tr>
             <tr>
               <td width=29% height=25 valign='bottom' align="right">
               <input name='fixmonth' type='checkbox' <?php echo $ya2;?>>
               </td>
               <td width=71% >Fixed every month</td>
             </tr>
             <tr>
               <td width=29% height="35" valign="top"></td>
               <td width=71% valign="top">
               <input name='fixamount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $fixamount;?>">
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Month (Rp)</span>
               </td>
             </tr>
             <tr>
               <td width=29% height=25 valign='bottom' align="right">
               <input name='ottrans' type='checkbox' <?php echo $ya3;?>>
               </td>
               <td width=71% >Overtime meal allowance</td>
             </tr>
             <tr>
               <td width=29% height="25" valign="top"></td>
               <td width=71% valign="top">
               <input name='otamountday' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $otday;?>">
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span>
               </td>
             </tr>
             <tr>
               <td width=29% height="25" valign="top"></td>
               <td width=71% valign="top">
               <input name='minothour' type='text' onKeyPress="return NumberOnly(event)" value="<?php echo $othours;?>" size="5" maxlength='2'>
               &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Minimum Overtime hours (d)</span>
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
          <input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmMeal.reset();">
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