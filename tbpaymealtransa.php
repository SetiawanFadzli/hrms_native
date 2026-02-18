<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaymealtransa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Meal And Transport";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}	
	
	if ($_GET['action']=="changelist"){
		$grpmenuaccessa=$_POST['grpmenulista'];
		$mysql=@mysql_query("select * from `hr_pay`.`tbpaymeala` where `mealgrp`='$grpmenuaccessa' limit 1");
		$r=@mysql_fetch_array($mysql);
		if($r){
			// memasukan semua data yang ada dalam tabel kedalam variable
			$strdesc=$r['strdesc'];
			$start_date=$r['datefr'];
			$end_date=$r['datetl'];
			$startdate_month=substr($start_date,5,2);
			$startdate_years=substr($start_date,0,4);
			$enddate_month==substr($end_date,5,2);
			$enddate_years=substr($end_date,0,4);
			$based=$r['based'];
			$bsdamount=number_format(floatval(decrypt($r['basedamount'])), 0, ".", ",");
			$fixmonth=$r['fixmonth'];
			$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
			$ottrans=$r['ottrans'];
			$otday=number_format(floatval(decrypt($r['otamountday'])), 0, ".", ",");
			$othours=$r['minothour'];
		}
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
		$bsdamount=$_POST['basedamount'];
		$fixmonth=($_POST['fixmonth']=="on")?"c":"u";
		$fixamount=$_POST['fixamount'];
		$ottrans=($_POST['ottrans']=="on")?"c":"u";
		$otday=$_POST['otamountday'];
		$othours=intval($_POST['minothour']);
	}
	
	if ($_POST["save"]=="save"){save();}
	if ($_POST["delete"]=="delete"){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	if ($_POST["clear"]=="clear"){clear();}

	// Membuat sebuah fungsi yang berguna untuk menyimpan data kedalam database
	function save(){
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $based;global $bsdamount;
		global $fixmonth;global $fixamount;global $ottrans;global $otday;global $othours;global $msg;global $now;
		global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	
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
		
		$sqlquery="SELECT * FROM `hr_pay`.`tbpaymeala` WHERE `mealgrp` ='$grpmenuaccessa'";
		$mysql=@mysql_query($sqlquery);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `hr_pay`.`tbpaymeala` values ('$grpmenuaccessa', '$start_date', '$end_date'";
				$sqlquery.=", '$strdesc', '$based', '$bsdamount', '$fixmonth', '$fixamount', '$ottrans', '$otday', $othours";
				$sqlquery.=", '$now', '$keico_username')";	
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
				$sqlquery="update `hr_pay`.`tbpaymeala` set `mealgrp`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date', ";
				$sqlquery.="`strdesc`='$strdesc', `based`='$based', `basedamount`='$bsdamount', `fixmonth`='$fixmonth', `fixamount`='$fixamount', ";
				$sqlquery.="`ottrans`='$ottrans', `otamountday`='$otday', `minothour`=$othours, `updated`='$now', `username`='$keico_username' ";
				$sqlquery.="where `mealgrp` = '$grpmenuaccessa'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}
		
		$bsdamount=number_format(floatval($bsdamounts), 0, ".", ",");
		$fixamount=number_format(floatval($fixamounts), 0, ".", ",");
		$otday=number_format(floatval($otdays), 0, ".", ",");		
		$hasil=@mysql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $grpmenuaccessa);
				}else{
					Log_User("Update", $hal, $grpmenuaccessa);
				}
				$msg="Save process success";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail";}
		  }
	}
	
	// Membuat sebuah fungsi yang berguna untuk menghapus data yang ada dalam database
	function delete(){
		global $grpmenuaccessa;
		global $msg;
		global $hal;
		
		$sqlquery="DELETE FROM `hr_pay`.`tbpaymeala` WHERE `mealgrp` ='$grpmenuaccessa' LIMIT 1";
    	$hasil=@mysql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Data deleted";}else{$msg="Delete fail";}	
	}
	
	// Membuat sebuah fungsi yang berguna untuk mengkosongkan semua isi text di halaman
	function clear(){
		global $grpmenuaccessa;
		global $strdesc;
		global $startdate;
		global $enddate;
		global $based;
		global $bsdamount;
		global $fixmonth;
		global $fixamount;
		global $ottrans;
		global $otday;
		global $othours;
		global $msg;
		global $now;
		global $keico_username;
		global $startdate_month;
		global $startdate_years;
		global $enddate_month;
		global $enddate_years;// Pendifinisan variable
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		$event_clear="clearDocument()";
		$grpmenuaccessa="";
		$strdesc="";
		$based="u";
		$fixmonth="u";
		$ottrans="u";
		$bsdamount="";
		$fixamount="";
		$otday="";
		$othours="";
		$msg="";
		$startdate_month="";
		$startdate_years="";
		$enddate_month="";
		$enddate_years="";
	}	
?>
<html>
<head>
<title>Payroll - Meal & Transport</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">
function URLSubmit(){
	document.frmMeal.action='tbpaymealtransa.php?action=changelist';
	document.frmMeal.submit();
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
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p><span class="organization">Payroll -&gt; Meal &amp; Transport Payment</span></p>
        <form method="POST" action="tbpaymealtransa.php" name="frmMeal">
          <table width="1007" height="84" border="0">
          <tr>
            <td width="225"><table width="1007" height="84" border="0">
              <tr>
                <th width="159" class="asADS" scope="row">Meal &amp; Transport Group</th>
                <td width="201"><input type="text" name="grpmenuaccessa" id="grpmenuaccessa" value="<?php echo $grpmenuaccessa; ?>" onKeyPress="return NotSpace(event)"/></td>
                <td width="298"><label> <strong>Level existing</strong>&nbsp;&nbsp;&nbsp;
                  <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
                  <option value=""></option>
                    <?php 
						$sqlquery="SELECT DISTINCT `mealgrp` FROM `hr_pay`.`tbpaymeala`";
						$Rquery=@mysql_query($sqlquery);
						while($data=@mysql_fetch_array($Rquery)){ 
							$ya=($data['mealgrp'] == $grpmenuaccessa)?"selected":"";
							echo "<option value='".$data['mealgrp']."'  $ya> ".$data['mealgrp']."</option>";
						}
					?>
                  </select>
                </label></td>
                <td width="19"></td>
                <td width="308">&nbsp;</td>
              </tr>
              <tr>
                <th width="159" valign="top" class="asADS" scope="row">Description</th>
                <td width="201"><textarea name="strdesc" cols="25" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
                <td width="298">&nbsp;</td>
                <td width="19">&nbsp;</td>
                <td width="308">&nbsp;</td>
              </tr>
              <tr style="visibility:hidden">
                <th height="26" class="asADS" scope="row">Valid date</th>
                <td bgcolor="#FFFFFF"><select class="textbox" name="startdate_month">
                  <?php 
				  	for($i=1;$i<=12;$i++){
						$ya=($startdate_month+0==$i)?"selected":"";
						$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
						$arrmonth=(strlen($i) == 1)?"0".$i:$i;
						echo "<option value='$arrmonth' $ya> $nmmonth</option>";
					}
				  ?>
                </select class="textbox">
                  <select class="textbox" name="startdate_years">
                    <?php
						for ($i=2000;$i<=date("Y");$i++)
						{
							$ya= ($i == $startdate_years) ?"selected":""; 
							echo "<option value='$i' $ya>$i</option>";
						}
					?>
                  </select class="textbox"></td>
                <td><strong>Valid until</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <select class="textbox" name="enddate_month">
                  <?php 
				  	for($i=1;$i<=12;$i++){
						$ya=($enddate_month+0==$i)?"selected":"";
						$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
						$arrmonth=(strlen($i) == 1)?"0".$i:$i;
						echo "<option value='$arrmonth' $ya> $nmmonth</option>";
					}
				  ?>
                  </select class="textbox">
                  <select class="textbox" name="enddate_years">
                    <?php
						for ($i=2000;$i<=2028;$i++)
						{
							$ya= ($i == $enddate_years) ?"selected":""; 
							echo "<option value='$i' $ya>$i</option>";
						}
					?>
                  </select class="textbox"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <th height="40" colspan="5" class="asADS" scope="row"><span class="asADS">
                  <input type="submit" name="save" value="save" onClick="return saveClick();">
                  <input type="submit" name="delete" id="delete" value="delete" onClick="return deleteClick();">
                  <input type="submit" name="clear" value="clear" onClick="document.frmBonus.reset();"><?php if (!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?></span></th>
              </tr>
            </table></td>
          </tr>
          </table>
          
<?php 
	if($based=="c"){$ya1="checked";}else{$ya1="";}
	if($fixmonth=="c"){$ya2="checked";}else{$ya2="";}
	if($ottrans=="c"){$ya3="checked";}else{$ya3="";}
?> 
          
<table width=50% border=0>
  <tr>
    <td width=4% height=10><div class=style5></div></td>
    <td width=20% ><div class=style5></div></td>
  </tr>
  <tr>
    <td width=5% height=25 valign='bottom' align="right"><div class=style5>
	
      <input name='based' type='checkbox' <?php echo $ya1;?>>&nbsp;&nbsp;&nbsp;
    </div></td>
    <td width=20% ><div class=style5>Based on presence</div></td>
  </tr>
  <tr>
    <td width=4% height="35" valign="top"><div class=style5></div></td>
    <td width=80% valign="top"><div class=style5><input name='basedamount' type='text' onKeyPress="return CurrencyValue(event);" maxlength='11' value="<?php echo $bsdamount;?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span></div></td>
  </tr>
  <tr>
    <td width=5% height=25 valign='bottom' align="right"><div class=style5>
	<input name='fixmonth' type='checkbox' <?php echo $ya2;?>>&nbsp;&nbsp;&nbsp;
    </div></td>
    <td width=20% ><div class=style5>Fix every month</div></td>
  </tr>
  <tr>
    <td width=4% height="35" valign="top"><div class=style5></div></td>
    <td width=80% valign="top"><div class=style5><input name='fixamount' type='text' onKeyPress="return CurrencyValue(event);" maxlength='11' value="<?php echo $fixamount;?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Month (Rp)</span></div></div></td>
  </tr>
  <tr>
    <td width=5% height=25 valign='bottom' align="right"><div class=style5>
	<input name='ottrans' type='checkbox' <?php echo $ya3;?>>&nbsp;&nbsp;&nbsp;
    </div></td>
    <td width=20% ><div class=style5>Overtime meal allowance</div></div></td>
  </tr>
  <tr>
    <td width=4% height="25" valign="top"><div class=style5></div></td>
    <td width=80% valign="top"><div class=style5><input name='otamountday' type='text' onKeyPress="return CurrencyValue(event);" maxlength='11' value="<?php echo $otday;?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span></div></td>
  </tr>
  <tr>
    <td width=4% height="25" valign="top"><div class=style5></div></td>
    <td width=80% valign="top"><div class=style5><input name='minothour' type='text' value="<?php echo $othours;?>" size="3" maxlength='2' onKeyPress="return NumberOnly(event)" style="text-align:right"/>&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Minimum Overtime hours (d)</span></div></td>
  </tr>
</table>
</form>
</body>
</html>
