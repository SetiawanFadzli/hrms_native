<?php
	include "function_file/function_getsys.php";
	getSystem();		
	
	$valuemenu="tbpaylistparama.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Setting Parameter";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$taxarea = $_GET['id']; //diambil dari link
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST["save"]) {
		$taxarea = $_POST['taxarea'];
		$desc=$_POST['desc'];
		$city=$_POST['city'];
		$province=$_POST['province'];
		$startdate_month=$_POST['startdate_month'];
		$startdate_years=$_POST['startdate_years'];
		$startdate=date("Y-m-d",mktime(0,0,0,(int)$_POST['startdate_month'],1,(int)$_POST['startdate_years']));
	
		$enddate_month=$_POST['enddate_month'];
		$enddate_years=$_POST['enddate_years'];
		$enddate=date("Y-m-d",mktime(0,0,0,(int)$_POST['enddate_month'],28,(int)$_POST['enddate_years']));
	
		$mptkp=$_POST['mptkp'];
		$yptkp=$_POST['yptkp'];
		$maxnumdep=$_POST['maxnumdep'];
		$mmaxamodep=$_POST['mmaxamodep'];
		$ymaxamodep=$_POST['ymaxamodep'];
			
		$posalwperc=$_POST['posalwperc'];
		$mposalwamo=$_POST['mposalwamo'];
		$yposalwamo=$_POST['mposalwamo'];
		$paymethod=$_POST['paymethod'];
	
		$regminpay=$_POST['regminpay'];
		$regminpay2=$_POST['regminpay2'];
		$jsostekbase=$_POST['jsostekbase'];
		$jsostekjpk=$_POST['jsostekjpk'];
        $pension=$_POST['pension'];
	
		$otrmonthly=$_POST['otrmonthly'];
		$otrdaily=$_POST['otrdaily'];
		$otrround=$_POST['otrround'];
	
		$rate1start=$_POST['rate1start'];
		$rate2start=$_POST['rate2start'];
		$rate3start=$_POST['rate3start'];
		$rate4start=$_POST['rate4start'];
		$rate5start=$_POST['rate5start'];
	
		$rate1limit=$_POST['rate1limit'];
		$rate2limit=$_POST['rate2limit'];
		$rate3limit=$_POST['rate3limit'];
		$rate4limit=$_POST['rate4limit'];
		$rate5limit=$_POST['rate5limit'];
	
		$percrate1=$_POST['percrate1'];
		$percrate2=$_POST['percrate2'];
		$percrate3=$_POST['percrate3'];
		$percrate4=$_POST['percrate4'];
		$percrate5=$_POST['percrate5'];
	
		$percnonnpwp=$_POST['percnonnpwp'];
		$bornebygov=$_POST['bornebygov'];
		
		$status_salary=$_POST['statussalary'];
	} else {		
		$taxarea=getMyCookies("taxid");
		$startdate=getMyCookies("datefr");
		$enddate=getMyCookies("datetl");
	
		$sqlquery="SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`='$startdate' AND `datetl`='$enddate'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 	
			$desc=$data['desc'];
			$city=$data['city'];
			$province=$data['province'];
	
			$startdate=$data["datefr"];
			$startdate_date='1';
			$startdate_month=substr($startdate, 5, 2);
			$startdate_years=substr($startdate, 0, 4);
	
			$enddate=$data["datetl"];
			$enddate_date='28';
			$enddate_month=substr($enddate,5,2);
			$enddate_years=substr($enddate,0,4);
	
			$mptkp=number_format(floatval($data['mptkp']), 0, ".", ",");
			$yptkp=number_format(floatval($data['yptkp']), 0, ".", ",");
			$maxnumdep=$data['maxnumdep'];
			$mmaxamodep=number_format(floatval($data['mmaxamodep']), 0, ".", ",");
			$ymaxamodep=number_format(floatval($data['ymaxamodep']), 0, ".", ",");
			
			$posalwperc=$data['posalwperc'];
			$mposalwamo=number_format(floatval($data['mposalwamo']), 0, ".", ",");
			$yposalwamo=number_format(floatval($data['yposalwamo']), 0, ".", ",");
			$paymethod=$data['paymethod'];
	
			$regminpay=number_format(floatval($data['regminpay']), 0, ".", ",");
			$regminpay2=number_format(floatval($data['regminpay2']), 0, ".", ",");
			$jsostekbase=$data['jsostekbase'];
			$jsostekjpk=number_format(floatval($data['jsostekjpk']), 0, ".", ",");
            $pension=number_format(floatval($data['pension']), 0, ".", ",");
	
			$otrmonthly=$data['otrmonthly'];
			$otrdaily=$data['otrdaily'];
			$otrround=number_format(floatval($data['otrround']), 0, ".", ",");
	
			$rate1start=number_format(floatval($data['rate1start']), 0, ".", ",");
			$rate2start=number_format(floatval($data['rate2start']), 0, ".", ",");
			$rate3start=number_format(floatval($data['rate3start']), 0, ".", ",");
			$rate4start=number_format(floatval($data['rate4start']), 0, ".", ",");
			$rate5start=number_format(floatval($data['rate5start']), 0, ".", ",");
	
			$rate1limit=number_format(floatval($data['rate1limit']), 0, ".", ",");
			$rate2limit=number_format(floatval($data['rate2limit']), 0, ".", ",");
			$rate3limit=number_format(floatval($data['rate3limit']), 0, ".", ",");
			$rate4limit=number_format(floatval($data['rate4limit']), 0, ".", ",");
			$rate5limit=number_format(floatval($data['rate5limit']), 0, ".", ",");
	
			$percrate1=$data['percrate1'];
			$percrate2=$data['percrate2'];
			$percrate3=$data['percrate3'];
			$percrate4=$data['percrate4'];
			$percrate5=$data['percrate5'];
	
			$percnonnpwp=$data['percnonnpwp'];
			$bornebygov=number_format(floatval($data['bornebygov']), 0, ".", ",");
			
			$status_salary=$data['statussalary'];
		}
	}
	
	if ($_POST['save']) {save();}
	
	if ($_POST['delete']) {			
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	
	function save() {
		global $msg;global $taxarea;global $desc;global $city;global $province;global $startdate;global $enddate;
		global $mptkp;global $yptkp;global $maxnumdep;global $mmaxamodep;global $ymaxamodep;global $posalwperc;
		global $mposalwamo;global $yposalwamo;global $paymethod;global $regminpay;global $jsostekbase;
		global $jsostekjpk;global $otrmonthly;global $otrdaily;global $otrround;global $rate1start;global $rate2start;
		global $rate3start;global $rate4start;global $rate5start;global $rate1limit;global $rate2limit;global $rate3limit;
		global $rate4limit;global $rate5limit;global $percrate1;global $percrate2;global $percrate3;global $percrate4;
		global $percrate5;global $percnonnpwp;global $bornebygov;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $regminpay2; global $status_salary; global $module; global $menu; global $pension;	

		$mptkps=explode(",",$mptkp);
		$mptkp="";
		for($i=0;$i<count($mptkps);$i++){
			$mptkp.=$mptkps[$i];
		}
		
		$yptkps=explode(",",$yptkp);
		$yptkp="";
		for($i=0;$i<count($yptkps);$i++){
			$yptkp.=$yptkps[$i];
		}
		
		$mmaxamodeps=explode(",",$mmaxamodep);
		$mmaxamodep="";
		for($i=0;$i<count($mmaxamodeps);$i++){
			$mmaxamodep.=$mmaxamodeps[$i];
		}
		
		$ymaxamodeps=explode(",",$ymaxamodep);
		$ymaxamodep="";
		for($i=0;$i<count($ymaxamodeps);$i++){
			$ymaxamodep.=$ymaxamodeps[$i];
		}
		
		$mposalwamos=explode(",",$mposalwamo);
		$mposalwamo="";
		for($i=0;$i<count($mposalwamos);$i++){
			$mposalwamo.=$mposalwamos[$i];
		}
		
		$yposalwamos=explode(",",$yposalwamo);
		$yposalwamo="";
		for($i=0;$i<count($yposalwamos);$i++){
			$yposalwamo.=$yposalwamos[$i];
		}
		
		$regminpays=explode(",",$regminpay);
		$regminpay="";
		for($i=0;$i<count($regminpays);$i++){
			$regminpay.=$regminpays[$i];
		}
		
		$regminpays2=explode(",",$regminpay2);
		$regminpay2="";
		for($i=0;$i<count($regminpays2);$i++){
			$regminpay2.=$regminpays2[$i];
		}
		
		$jsostekjpks=explode(",",$jsostekjpk);
		$jsostekjpk="";
		for($i=0;$i<count($jsostekjpks);$i++){
			$jsostekjpk.=$jsostekjpks[$i];
		}

        $pensions=explode(",", $pension);
        $pension="";
        for($i=0;$i<count($pensions);$i++){
            $pension.=$pensions[$i];
        }
		
		$otrrounds=explode(",",$otrround);
		$otrround="";
		for($i=0;$i<count($otrrounds);$i++){
			$otrround.=$otrrounds[$i];
		}
		
		$rate1starts=explode(",",$rate1start);
		$rate1start="";
		for($i=0;$i<count($rate1starts);$i++){
			$rate1start.=$rate1starts[$i];
		}
		
		$rate2starts=explode(",",$rate2start);
		$rate2start="";
		for($i=0;$i<count($rate2starts);$i++){
			$rate2start.=$rate2starts[$i];
		}
		
		$rate3starts=explode(",",$rate3start);
		$rate3start="";
		for($i=0;$i<count($rate3starts);$i++){
			$rate3start.=$rate3starts[$i];
		}
		
		$rate4starts=explode(",",$rate4start);
		$rate4start="";
		for($i=0;$i<count($rate4starts);$i++){
			$rate4start.=$rate4starts[$i];
		}
		
		$rate5starts=explode(",",$rate5start);
		$rate5start="";
		for($i=0;$i<count($rate5starts);$i++){
			$rate5start.=$rate5starts[$i];
		}
		
		$rate1limits=explode(",",$rate1limit);
		$rate1limit="";
		for($i=0;$i<count($rate1limits);$i++){
			$rate1limit.=$rate1limits[$i];
		}
		
		$rate2limits=explode(",",$rate2limit);
		$rate2limit="";
		for($i=0;$i<count($rate2limits);$i++){
			$rate2limit.=$rate2limits[$i];
		}
		
		$rate3limits=explode(",",$rate3limit);
		$rate3limit="";
		for($i=0;$i<count($rate3limits);$i++){
			$rate3limit.=$rate3limits[$i];
		}
		
		$rate4limits=explode(",",$rate4limit);
		$rate4limit="";
		for($i=0;$i<count($rate4limits);$i++){
			$rate4limit.=$rate4limits[$i];
		}
		
		$rate5limits=explode(",",$rate5limit);
		$rate5limit="";
		for($i=0;$i<count($rate5limits);$i++){
			$rate5limit.=$rate5limits[$i];
		}
		
		$bornebygovs=explode(",",$bornebygov);
		$bornebygov="";
		for($i=0;$i<count($bornebygovs);$i++){
			$bornebygov.=$bornebygovs[$i];
		}
				
		$key1=getMyCookies("taxid");
		$key2=getMyCookies("datefr");
		$key3=getMyCookies("datetl");
	
		$sqlquery="SELECT * FROM `tbpayparama` WHERE `taxarea`='$key1' AND `datefr`='$key2' AND `datetl`='$key3'"; 
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		//echo var_dump($Rfetch);
		if ($Rfetch) { 
			  if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="UPDATE `tbpayparama` SET `desc` = '$desc', `city` = '$city', `province` = '$province', `datefr` =
                          '$startdate', `datetl` = '$enddate', `mptkp` = '$mptkp', `yptkp` = '$yptkp', `maxnumdep` = '$maxnumdep',
                          `mmaxamodep` = '$mmaxamodep', `ymaxamodep` = '$ymaxamodep', `posalwperc` = '$posalwperc', `mposalwamo` =
                          '$mposalwamo', `yposalwamo` = '$yposalwamo', `paymethod` = '$paymethod', `regminpay` = '$regminpay',
                          `jsostekbase` = '$jsostekbase', `jsostekjpk` = '$jsostekjpk', `pension` = '$pension', `otrmonthly` =
                          '$otrmonthly', `otrdaily` = '$otrdaily', `otrround` = '$otrround', `rate1start` = '$rate1start',
                          `rate1limit` = '$rate1limit', `rate2start` = '$rate2start', `rate2limit` = '$rate2limit', `rate3start` =
                          '$rate3start', `rate3limit` = '$rate3limit', `rate4start` = '$rate4start', `rate4limit` = '$rate4limit',
                          `rate5start` = '$rate5start', `rate5limit` = '$rate5limit', `percrate1` = '$percrate1', `percrate2` =
                          '$percrate2', `percrate3` = '$percrate3', `percrate4` = '$percrate4', `percrate5` = '$percrate5',
                          `percnonnpwp` = '$percnonnpwp', `bornebygov` = '$bornebygov', `regminpay2` = '$regminpay2',
                          `VOT`='$status_salary' WHERE `taxarea`='$key1' AND `datefr`='$key2' AND `datetl`='$key3'";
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
				$sqlquery="INSERT INTO `tbpayparama` (`taxarea`, `desc`, `city`, `province`, `datefr`, `datetl`, `mptkp`, `yptkp`,
                          `maxnumdep`, `mmaxamodep`, `ymaxamodep`, `posalwperc`, `mposalwamo`, `yposalwamo`, `paymethod`, `regminpay`,
                          `jsostekbase`, `jsostekjpk`, `pension`, `otrmonthly`, `otrdaily`, `otrround`, `rate1start`, `rate1limit`,
                          `rate2start`, `rate2limit`, `rate3start`, `rate3limit`, `rate4start`, `rate4limit`, `rate5start`, `rate5limit`,
                          `percrate1`, `percrate2`, `percrate3`, `percrate4`, `percrate5`, `percnonnpwp`, `bornebygov`, `regminpay2`, `VOT`)
                          VALUES ('$taxarea', '$desc', '$city', '$province', '$startdate', '$enddate', '$mptkp', '$yptkp', '$maxnumdep',
                          '$mmaxamodep', '$ymaxamodep', '$posalwperc', '$mposalwamo', '$yposalwamo', '$paymethod', '$regminpay', '$jsostekbase',
                          '$jsostekjpk', '$pension', '$otrmonthly', '$otrdaily', '$otrround', '$rate1start', '$rate1limit', '$rate2start',
                          '$rate2limit', '$rate3start', '$rate3limit', '$rate4start', '$rate4limit', '$rate5start', '$rate5limit', '$percrate1',
                          '$percrate2', '$percrate3', '$percrate4', '$percrate5', '$percnonnpwp', '$bornebygov', '$regminpay2', '$status_salary')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}
		   
		$mptkp=number_format($mptkp, 0, ".", ",");
		$yptkp=number_format($yptkp, 0, ".", ",");
		$mmaxamodep=number_format($mmaxamodep, 0, ".", ",");
		$ymaxamodep=number_format($ymaxamodep, 0, ".", ",");
		$mposalwamo=number_format($mposalwamo, 0, ".", ",");
		$yposalwamo=number_format($yposalwamo, 0, ".", ",");
		$regminpay=number_format($regminpay, 0, ".", ",");
		$regminpay2=number_format($regminpay2, 0, ".", ",");
		$jsostekjpk=number_format($jsostekjpk, 0, ".", ",");
        $pension=number_format($pension, 0, ".", ",");
		$otrround=number_format($otrround, 0, ".", ",");
		$rate1start=number_format($rate1start, 0, ".", ",");
		$rate2start=number_format($rate2start, 0, ".", ",");
		$rate3start=number_format($rate3start, 0, ".", ",");
		$rate4start=number_format($rate4start, 0, ".", ",");
		$rate5start=number_format($rate5start, 0, ".", ",");
		$rate1limit=number_format($rate1limit, 0, ".", ",");
		$rate2limit=number_format($rate2limit, 0, ".", ",");
		$rate3limit=number_format($rate3limit, 0, ".", ",");
		$rate4limit=number_format($rate4limit, 0, ".", ",");
		$rate5limit=number_format($rate5limit, 0, ".", ",");
		$bornebygov=number_format($bornebygov, 0, ".", ",");
		
		$hasil=sql_query($sqlquery);
		 if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $taxarea);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $taxarea);
				}
				
				$msg="Save process success..";
				
				echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=tbpaylistparama.php';</script>";	
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
		}
	} //end function save($data)

	function delete() {
		global $msg;
		global $taxarea;
		global $hal;
		global $module;
		global $menu;

		//cek dulu apakah datanya dipake
		$query="SELECT * FROM `tbempinfa` where astekcalc='$taxarea'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if (!$r){								
			$sqlquery="DELETE FROM `tbpayparama` WHERE `taxarea` = '$taxarea'";
			$hasil=sql_query($sqlquery);
			if ($hasil){Log_User($module, $menu, $keico_username, "Delete", $taxarea); clear(); $msg="Data deleted";}else{$msg="Delete fail";}
		}else{
			echo "<script language=\"javascript\">alert('can not be deleted, because the data is still being used..');</script>";
		}
	} //end function delete()
	
	function clear(){
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpayparama.php");
	}
?>
<html>
<head>
<title>Payroll -> PPH21 Parameter</title>
<?php echo $grabber; ?>
<script type='text/javascript'>
	function tanyasave(){
  		var a=document.getElementById("taxarea").value.replace(" ","");
		if(a==""){
			alert ("Required data is empty...");
			return false;
		}
	}
</script>
<style>
	td{ padding-left: 5px; }
</style>
</head>
<body>
<p class="title_top_content">PPH-21 Parameters</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayparama.php" name="frmParam">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">PPh-21 Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="166" height="27"><strong>Tax Area</strong></td>
        <td width="670">
        <input name="taxarea" type="text" id="taxarea" value="<?php echo $taxarea; ?>" size="34"/> <span style="vertical-align:top;color:#F00000">*</span>
        </td>
      </tr>
      <tr>
        <td width="166" height="27"><strong>Valid Date</strong></td>
        <td width="670">
        <select class="textbox" name="startdate_month">
        <?php
			for ($i=1;$i<=12;$i++){
				$ya=($i==$startdate_month+0)?"selected":"";
				$namemonth=date("F",mktime(0,0,0,$i+1,0,0));
				$month=(strlen($i==1))?"0".$i:$i;
				echo "<option value='$month' $ya> $namemonth</option>";
			}
		?>
        </select>
        <select class="textbox" name="startdate_years">
        <?php
			for ($i=2000;$i<=date("Y");$i++)
			{
				$ya=($i == $startdate_years)?"selected":"";
				 print "<option value='$i' $ya> $i</option>";
			}
		?>
        </select>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <select class="textbox" name="enddate_month">
        <?php
			for ($i=1;$i<=12;$i++){
				$ya=($i==$enddate_month+0)?"selected":"";
				$namemonth=date("F",mktime(0,0,0,$i+1,0,0));
				$month=(strlen($i==1))?"0".$i:$i;
				echo "<option value='$month' $ya> $namemonth</option>";
			}
		?>
        </select>
        <select class="textbox" name="enddate_years">
        <?php
			for ($i=2000;$i<=2028;$i++)
			{
				$ya=($i == $enddate_years)?"selected":"";
				print "<option value='$i' $ya> $i</option>";
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Tax Method</strong></td>
        <td>

        
        <select name="paymethod" id="paymethod">
          <?php 
		if(strtolower($paymethod)=="gross up"){
			$ya1="selected";$ya2="";
		}else if(strtolower($paymethod)=="gross"){
			$ya1="";$ya2="selected";$ya1="";$ya3="";
		}else if(strtolower($paymethod)=="nett"){
			$ya1="";$ya2="";$ya1="";$ya3="selected";
		} 
	?>
          <option value=""> </option>
          <option value="gross up" <?php echo $ya1;?>>gross up</option>
          <option value="gross" <?php echo $ya2;?>>gross</option>
          <option value="nett" <?php echo $ya3;?>>nett</option>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>City</strong></td>
        <td><input name="city" type="text" id="city" onKeyPress="return NotCharSpecial(event)" value="<?php echo $city; ?>" size="34"/></td>
      </tr>
      <tr>
        <td height="27"><strong>Province</strong></td>
        <td><input name="province" type="text" id="province" onKeyPress="return NotCharSpecial(event)" value="<?php echo $province; ?>" size="34"/></td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:3px"><textarea name="desc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $desc; ?></textarea></td>
      </tr>
      <tr>
        <td height="15" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Dependent</td>
          </tr>
          <tr>
            <th height="5" colspan="4" class="asADS" scope="row"></th>
          </tr>
          <tr>
            <td width="152" height="27"><strong>PTKP</strong></td>
            <td width="750" colspan="3"><input name="yptkp" type="text" id="yptkp" onKeyPress="return CurrencyValue()" value="<?php echo $yptkp; ?>" size="34"/>
Yearly</td>
          </tr>
          <tr>
            <td width="152" height="27">&nbsp;</td>
            <td width="750" colspan="3"><input name="mptkp" type="text" id="mptkp" onKeyPress="return CurrencyValue()" value="<?php echo $mptkp; ?>" size="34"/>
Monthly</td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Max No. of Dependent</strong></td>
            <td width="750" colspan="3"><input name="maxnumdep" type="text" id="maxnumdep" value="<?php echo $maxnumdep; ?>" size="3" maxlength="2" onKeyPress="return NumberOnly(event)" style="text-align:center"/>
Children + Others </td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Dependent Max Amount</strong></td>
            <td width="750" colspan="3"><input name="ymaxamodep" type="text" id="ymaxamodep" onKeyPress="return CurrencyValue()" value="<?php echo $ymaxamodep; ?>" size="34"/>
Yearly </td>
          </tr>
          <tr>
            <td width="152" height="27">&nbsp;</td>
            <td width="750" colspan="3"><input name="mmaxamodep" type="text" id="mmaxamodep" onKeyPress="return CurrencyValue()" value="<?php echo $mmaxamodep; ?>" size="34"/>
Monthly </td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="5" class="title_in_box2">Jamsostek</td>
          </tr>
          <tr>
            <th height="5" colspan="5" class="asADS" scope="row"></th>
          </tr>
          <tr>
            <td width="152" height="27" class="asADS"><strong>Astek Calc. Based On</strong></td>
            <td width="750" colspan="5">
            <select name="jsostekbase" id="jsostekbase">
            <option value="">==Select One==</option>
            <?php
				$arrAstek=array(1 => "based salary", "based + allowance", "grade/level", "reg min payment umr");
				//$arrAstek=array(1 => "grade/level", "reg min payment umr");
				
				for($i=1; $i <= count($arrAstek); $i++){
					$ya=(strtolower($jsostekbase) == strtolower($arrAstek[$i]))?"selected":"";
					echo "<option value=\"".$arrAstek[$i]."\" $ya> ".$arrAstek[$i]."</option>";
				}
			?>
            </select>
            </td>
			<td>
				
			</td>
          </tr>
          <tr>	
            <td width="152" height="27" class="asADS"><strong>UMR Company (OT)</strong></td>
            <td colspan="3">
            <input name="regminpay" type="text" id="regminpay" onKeyPress="return CurrencyValue()" value="<?php echo $regminpay; ?>" size="34"/>
            </td>
          </tr>
          <tr>
            <td width="152" height="27" class="asADS"><strong>UMR Goverment (Jmstk)</strong></td>
            <td colspan="3">
            <input name="regminpay2" type="text" id="regminpay2" onKeyPress="return CurrencyValue()" value="<?php echo $regminpay2; ?>" size="34"/>
            </td>
          </tr>
          <tr>
            <td width="152" height="27" class="asADS"><strong>JPK</strong></td>
            <td colspan="3"><input name="jsostekjpk" type="text" id="jsostekjpk" onKeyPress="return CurrencyValue()" value="<?php echo $jsostekjpk; ?>" size="34"/></td>
          </tr>
          <tr>
            <td width="152" height="27" class="asADS"><strong>Pension</strong></td>
            <td colspan="3"><input name="pension" type="text" id="pension" onKeyPress="return CurrencyValue()" value="<?php echo $pension; ?>" size="34"/></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Overtime</td>
          </tr>
          <tr>
            <th height="5" colspan="4" class="asADS" scope="row"></th>
          </tr>
          <tr>
            <td width="152" height="27"><strong>OT Parameter</strong></td>
            <td width="750" colspan="3">
				<select name="statussalary">
					<?php
						$arrstsalary=array("Salary","Salary + Allowance");
						$arrstsalaryvalue=array(0,1,2);
						for($i=0;$i<count($arrstsalary);$i++){
							$ya=(strtolower($status_salary)==strtolower($arrstsalaryvalue[$i]))?"selected":"";
							echo "<option value=\"".$arrstsalaryvalue[$i]."\" $ya> ".$arrstsalary[$i]."</option>";
						}
					?>
				</select></td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>OTR - Monthly Empl.</strong></td>
            <td width="750" colspan="3"><input name="otrmonthly" type="text" id="otrmonthly" value="<?php echo $otrmonthly; ?>" size="34"/></td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>OTR - Daily Empl</strong></td>
            <td colspan="3"><input name="otrdaily" type="text" id="otrdaily" value="<?php echo $otrdaily; ?>" size="34"/></td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>THP - Rounding</strong></td>
            <td colspan="3"><input name="otrround" type="text" id="otrround" value="<?php echo $otrround; ?>" size="34"/></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Allowance</td>
          </tr>
          <tr>
            <th height="5" colspan="4" class="asADS" scope="row"></th>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Position Allowance</strong></td>
            <td width="750" colspan="3"><input name="posalwperc" type="text" id="posalwperc" value="<?php echo $posalwperc; ?>" size="3" maxlength="3" onKeyPress="return NumberOnly(event)" style="text-align:right"/>
% </td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Position Max Allowance</strong></td>
            <td colspan="3"><input name="yposalwamo" type="text" id="yposalwamo" onKeyPress="return CurrencyValue()" value="<?php echo $yposalwamo; ?>" size="34"/>
Yearly </td>
          </tr>
          <tr>
            <td width="152" height="27">&nbsp;</td>
            <td colspan="3"><input name="mposalwamo" type="text" id="mposalwamo" onKeyPress="return CurrencyValue()" value="<?php echo $mposalwamo; ?>" size="34"/>
Monthly </td>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Position Amount</strong></td>
            <td colspan="3"><input name="bornebygov" type="text" id="bornebygov" onKeyPress="return CurrencyValue()" value="<?php echo $bornebygov; ?>" size="34"/>
Max</td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Tax</td>
          </tr>
          <tr>
            <th height="5" colspan="4" class="asADS" scope="row"></th>
          </tr>
          <tr>
            <td width="152" height="27"><strong>Non NPWP Rates</strong></td>
            <td width="750" colspan="3"><input name="percnonnpwp" type="text" id="percnonnpwp" value="<?php echo $percnonnpwp; ?>" size="3" maxlength="3" onKeyPress="return NumberOnly(event)" style="text-align:right"/>
% </td>
          </tr>
          <tr>
            <td width="152" height="27" valign="top" style="padding-top:5px"><strong>Rates</strong></td>
            <td colspan="3" style="padding:0"><table width="528" border="0" cellspacing="2" cellpadding="2">
              <tr>
                <td width="12%">Rate I</td>
                <td width="60%"><input name="rate1start" type="text" id="rate1start" value="<?php echo $rate1start; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/>
                  -
                  <input name="rate1limit" type="text" id="rate1limit" value="<?php echo $rate1limit; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/></td>
                <td width="28%"><input name="percrate1" type="text" id="percrate1" value="<?php echo $percrate1; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
                  % </td>
              </tr>
              <tr>
                <td>Rate II </td>
                <td><input name="rate2start" type="text" id="rate2start" value="<?php echo $rate2start; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/>
                  -
                  <input name="rate2limit" type="text" id="rate2limit" value="<?php echo $rate2limit; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/></td>
                <td><input name="percrate2" type="text" id="percrate2" value="<?php echo $percrate2; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
                  % </td>
              </tr>
              <tr>
                <td>Rate III</td>
                <td><input name="rate3start" type="text" id="rate3start" value="<?php echo $rate3start; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/>
                  -
                  <input name="rate3limit" type="text" id="rate3limit" value="<?php echo $rate3limit; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/></td>
                <td><input name="percrate3" type="text" id="percrate3" value="<?php echo $percrate3; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
                  % </td>
              </tr>
              <tr>
                <td>Rate IV</td>
                <td><input name="rate4start" type="text" id="rate4start" value="<?php echo $rate4start; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/>
                  -
                  <input name="rate4limit" type="text" id="rate4limit" value="<?php echo $rate4limit; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/></td>
                <td><input name="percrate4" type="text" id="percrate4" value="<?php echo $percrate4; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
                  % </td>
              </tr>
              <tr>
                <td>Rate V</td>
                <td><input name="rate5start" type="text" id="rate5start" value="<?php echo $rate5start; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/>
                  -
                  <input name="rate5limit" type="text" id="rate5limit" value="<?php echo $rate5limit; ?>" size="20" maxlength="20" onKeyPress="return CurrencyValue(event)"/></td>
                <td><input name="percrate5" type="text" id="percrate5" value="<?php echo $percrate5; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
                  % </td>
              </tr>
            </table></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
        </table></td>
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
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          	
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?> onClick="return tanyasave()">
          <input type="submit" name="delete" class="button_delete" id="delete" value="Delete" <?php echo $del;?>>
          <input type="submit" name="clear" class="button_other" value="Clear" >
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
