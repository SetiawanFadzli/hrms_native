<?php
	include "function_file/function_getsys.php";
	include "function_file/function_getdate.php";
	getSystem();

	/*$valuemenu="tbpayglassesa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));*/
	$hal="Glasses Allowance";
	$grpmenuaccessa=$_GET['id'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/
	
	if ($_GET['action']=="changelist" || $_GET['action']=="changelist2" || !empty($grpmenuaccessa)){
//		$grpmenuaccessa=$_POST['grpmenulista'];
		$datefr2=$_POST['rdate'];
		if (empty($grpmenuaccessa)) {$grpmenuaccessa= $_POST['grpmenulista'];}
		if($_GET['action']=="changelist"){
			$sql="select * from `tbpayglassesa` where `glassesgrp`='$grpmenuaccessa' order by datefr desc";
			$mysql=sql_query($sql);}
		if($_GET['action']=="changelist2"){
			$sql="select * from `tbpayglassesa` where `glassesgrp`='$grpmenuaccessa' and `datefr`='$datefr2'";
			$mysql=sql_query($sql);}
		//echo "select * from `tbpayglassesa` where `glassesgrp`='$grpmenuaccessa' and `datefr`='$datefr2' limit 1";
		$r=sql_fetch_array($mysql);
		$strdesc=$r['strdesc'];
		$start_date=$r['datefr'];
		$end_date=$r['datetl'];
		$startdate_month=substr($start_date,5,2);
		$startdate_years=substr($start_date,0,4);
		$enddate_month=substr($end_date,5,2);
		$enddate_years=substr($end_date,0,4);
		$glasses=$r['glasses'];
		$paragl=$r['glassesyr'];
		$frame=$r['frame'];
		$paraf=$r['frameyr'];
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
		$glasses=$_POST['glasses'];
		$paragl=$_POST['paragl'];
		$frame=$_POST['frame'];
		$paraf=$_POST['paraf'];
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
		global $grpmenuaccessa; global $strdesc; global $start_date; global $end_date; global $glasses;
		global $frame; global $paraf; global $now; global $msg; global $keico_username; global $fndmenu; 
		global $arrmenuupd; global $startdate_years; global $enddate_years; global $uri; global $paragl;
		global $hal; global $arrmenuwrt;
		
		$sqlquery="SELECT * FROM `tbpayglassesa` WHERE `glassesgrp`='$grpmenuaccessa' order by `datetl` desc";
		//echo $sqlquery."</br>";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		$date_akhir=$r['datetl'];
		$date_awal=$r['datefr'];
		$bulan1=explode("-",$date_awal);
		$bulan1=$bulan1[0];
		$bulan2=explode("-",$date_akhir);
		$bulan2=$bulan2[0];
		
			if( $startdate_years == $bulan1 && $enddate_years == $bulan2){
					/*if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}*/
					$authorized=1;
					if ($authorized==1){
							$sqlquery="update `tbpayglassesa` set  `datefr`='$start_date', ";
							$sqlquery.="`datetl`='$end_date', `strdesc`='$strdesc',`glasses`='$glasses', `glassesyr`='$paragl', ";
							$sqlquery.="`frame`='$frame',`frameyr`='$paraf', `updated`='$now', `username`='$keico_username' where ";
							$sqlquery.="`glassesgrp`='$grpmenuaccessa' and `datefr`='$start_date' or `datetl`='$end_date'";
							//echo $sqlquery;exit;
						$aktif=0;
					}else{
						$msg="You don't have access to write data..";	
					}
			}else if($start_date != $date_awal && $end_date != $date_akhir){ 
					//echo $start_date ."!=". $date_awal ."&&". $end_date ."!=". $date_akhir;
					
				if($start_date > $r['datetl']){	
					//echo "ga masuh oopo";
					/*if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}*/
					$authorized=1;
					if ($authorized==1){
						//echo "goal";
						if($start_date < $end_date){
							$sqlquery="insert into `tbpayglassesa` values ('$grpmenuaccessa', '$start_date', '$end_date'";
							$sqlquery.=", '$strdesc','$glasses' , '$paragl', '$frame','$paraf', '$now', '$keico_username')";
						//echo $sqlquery;
						}
						$aktif=1;
					}else{
						$msg="You don't have access to update data..";	
					}
				}else{
					
					echo "<script type='text/javascript'>alert('Data not valid..')</script>";
					$msg="";
				}
			}else{
				echo "<script type='text/javascript'>alert('Data not valid..')</script>";
				$msg="";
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
		global $grpmenuaccessa;global $msg;global $hal;global $start_date;global $end_date;
		
		$sqlquery="DELETE FROM `tbpayglassesa` WHERE `glassesgrp`='$grpmenuaccessa' and `datefr`='$start_date' 
				  and `datetl`='$end_date'";
    	$hasil=sql_query($sqlquery);
		if ($hasil){
			Log_User("Delete", $hal, $grpmenuaccessa); 
			clear();
			 $msg="Delete process success..";
		}else{
			$msg="Delete process fail..";
		}	
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $start_date;global $end_date;global $glasses;global $msg;
		global $paragl;global $frame;global $paraf;global $startdate_month;global $startdate_years;global $enddate_month;
		global $enddate_years;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";	
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$strdesc="";$glasses="";$paragl="";$frame="";$paraf="";$msg="";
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
<title>Reimburse -> Glasses Payment</title>
<?php echo $grabber; ?>
<script language="javascript">
function URLSubmit(){
	document.frmHospital.action='<?php echo $uri; ?>?menu=tbpayglassesa.php&action=changelist';
	document.frmHospital.submit();
}
function URLSubmit2(){
	document.frmHospital.action='<?php echo $uri; ?>?menu=tbpayglassesa.php&action=changelist2';
	document.frmHospital.submit();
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Glasses Allowance</div>
<form method="POST" action="<?php echo $uri; ?>?menu=tbpayglassesa.php" name="frmHospital">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Glasses Allowance Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><span>Glasses Group</span></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <span>Level existing</span>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="URLSubmit();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT(`glassesgrp`) FROM `tbpayglassesa`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["glassesgrp"]) == strtolower($grpmenuaccessa))?"selected":"";
				echo "<option value=\"$data[glassesgrp]\" $ya> $data[glassesgrp]</option>";
			} 
		?>
        </select>
      	&nbsp;&nbsp;<span>Date</span>
		<select name="rdate" id="rdate" onChange="URLSubmit2()">
        	<option value=""></option>
            <?php
				$sql="SELECT * FROM (`tbpayglassesa`) where `glassesgrp`='$grpmenuaccessa' order by `datefr` desc";
				$qry=sql_query($sql);
				while($isi=sql_fetch_array($qry)){
					$ya=(strtolower($isi["datefr"]) == strtolower($datefr2))?"selected":"";
					echo "<option value=\"$isi[datefr]\" $ya> $isi[datefr]/$isi[datetl]</option>";
				}
			?>
        </select></td>
      </tr>
      <tr>
        <td width="113" valign="top" style="padding-top:5px"><span>Description</span></td>
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
      </tr>
      <tr>
        <td height="27"><span>Date</span></td>
        <td>
        <select class="textbox" name="startdate_month">
        <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $startdate_month)?"selected":"";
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
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>To</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <select class="textbox" name="enddate_month">
        <?php
		  	for ($i=1; $i <= 12; $i++){
				$ya=($i == $enddate_month + 0)?"selected":"";
				$no=($i == 2)?"0".$i:$i;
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
         <td height="27"><span>Glasses</span></td>
         <td><input type="text" name="glasses" id="glasses" onKeyPress="return NumberOnly(event)" value="<?php echo $glasses?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">(Rp)</span></td>
      </tr>
      <tr>
      	 <td height="27">Parameter of Glasses</td>
         <td><input size="5" type="text" name="paragl" id="paragl" onKeyPress="return NumberOnly(event)" value="<?php echo $paragl?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Year</span></td>
      </tr>
      <tr>
         <td height="27"><span>Frame</span></td>
         <td><input type="text" name="frame" id="frame" onKeyPress="return NumberOnly(event)" value="<?php echo $frame?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">(Rp)</span></td>
      </tr>
      <tr>
      	 <td height="27">Parameter of Frame</td>
         <td><input size="5" type="text" name="paraf" onKeyPress="return NumberOnly(event)" id="paraf" value="<?php echo $paraf?>">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Year</span></td>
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
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php //if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php //if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>	

          <input type="submit" name="save" value="    save    " onClick="return saveClick();" <?php echo $dis;?> class="button_add">
          <input type="submit" name="delete" id="delete" value="   delete   " onClick="return deleteClick();"<?php echo $del;?> class="button_delete">
          <input type="submit" name="clear" value="    clear    " onClick="document.frmHospital.reset();" class="go">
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