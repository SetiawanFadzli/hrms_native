<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbpayovertma.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Overtime";
	$payotid=$_GET['id'];
	//echo $payotid;
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_GET['action']=='selectuser' || !empty($payotid) || isset($_GET['id'])){	
		if(isset($_GET['id'])){
			$payotid=$_GET['id'];
		}else{
			if(empty($payotid)){
				$payotid = $_GET['payotid'];
			}
		}
		
		$ok_payotid = $_GET['ok_payotid'];
		$grpday = $_GET['otday'];
	
		if(isset($_GET['id'])){
			$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid'";
		}else{
			$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid' and `otday`='".$grpday."'";
		}
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 	
			$otday=$data['otday'];
			$grpday=$data['otday'];
			$otdate=$data['otdate'];
			$maxot=$data['maxot'];
	
			$x1=$data['x1'];
			$x2=$data['x2'];
			$x3=$data['x3'];
			$x4=$data['x4'];
			$x5=$data['x5'];
	
			$h1=$data['h1'];
			$h2=$data['h2'];
			$h3=$data['h3'];
			$h4=$data['h4'];
			$h5=$data['h5'];
	
			$fixot=$data["fixot"];
			$typeot=$data["typeot"];
			$dailyrate=number_format(floatval(decrypt($data["dailyrate"])), 0, ".", ",");
			$minot=$data["minot"];
			$rateot=$data["rateot"];
			$otcal=$data["otcalculation"];
			$add_amount=number_format(floatval(decrypt($data["add_amount"])), 0, ".", ",");
			$add_minot=$data["add_minot"];
		}
	}else if($_GET['action']=="accesslist"){
		
		$payotid = $_POST['grppayotid'];
		$ok_payotid = $_POST['ok_payotid'];
	
		$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 	
			$otday=$data['otday'];
			$grpday=$data['otday'];
			$otdate=$data['otdate'];
			$maxot=$data['maxot'];
	
			$x1=$data['x1'];
			$x2=$data['x2'];
			$x3=$data['x3'];
			$x4=$data['x4'];
			$x5=$data['x5'];
	
			$h1=$data['h1'];
			$h2=$data['h2'];
			$h3=$data['h3'];
			$h4=$data['h4'];
			$h5=$data['h5'];
	
			$fixot=$data["fixot"];
			$typeot=$data["typeot"];
			$dailyrate=number_format(floatval(decrypt($data["dailyrate"])), 0, ".", ",");
			$minot=$data["minot"];
			$rateot=$data["rateot"];
			$otcal=$data["otcalculation"];
			$add_amount=number_format(floatval(decrypt($data["add_amount"])), 0, ".", ",");
			$add_minot=$data["add_minot"];
		} 
	}else if($_GET['action']=="accesslist2"){
		
		$payotid = $_POST['grppayotid'];
		$ok_payotid = $_POST['ok_payotid'];
		$grpday=$_POST['grpday'];
		
		if(!empty($grpday)){$SQL=" and `otday`='".$grpday."' ";}else{$SQL=" ";}
	
		$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid'".$SQL."LIMIT 1";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 	
			$otday=$data['otday'];
			$grpday=$data['otday'];
			$otdate=$data['otdate'];
			$maxot=$data['maxot'];
	
			$x1=$data['x1'];
			$x2=$data['x2'];
			$x3=$data['x3'];
			$x4=$data['x4'];
			$x5=$data['x5'];
	
			$h1=$data['h1'];
			$h2=$data['h2'];
			$h3=$data['h3'];
			$h4=$data['h4'];
			$h5=$data['h5'];
	
			$fixot=$data["fixot"];
			$typeot=$data["typeot"];
			$dailyrate=number_format(floatval(decrypt($data["dailyrate"])), 0, ".", ",");
			$minot=$data["minot"];
			$rateot=$data["rateot"];
			$otcal=$data["otcalculation"];
			$add_amount=number_format(floatval(decrypt($data["add_amount"])), 0, ".", ",");
			$add_minot=$data["add_minot"];
		} 
	}else{
		
		$payotid = $_POST['payotid'];
		$otday=$_POST['otday'];
		$otdate=$_POST['otdate'];
		$maxot=$_POST['maxot'];		
		$grpday=$_POST['grpday'];
	
		$x1=$_POST['x1'];
		$x2=$_POST['x2'];
		$x3=$_POST['x3'];
		$x4=$_POST['x4'];
		$x5=$_POST['x5'];
	
		$h1=$_POST['h1'];
		$h2=$_POST['h2'];
		$h3=$_POST['h3'];
		$h4=$_POST['h4'];
		$h5=$_POST['h5'];
	
		$fixot=($_POST["fixot"]=="on")?"c":"u";
		$typeot=$_POST["typeot"];
		$dailyrate=$_POST["dailyrate"];
		$minot=intval($_POST["minot"]);
		$rateot=floatval($_POST["rateot"]);
		$otcal=floatval($_POST["otcal"]);
		$add_amount=$_POST["add_amount"];
		$add_minot=intval($_POST["add_minot"]);
	}

    if ($_POST['clear']) clear();
	if ($_POST['save']) save();
	if ($_POST['delete']) {		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}

	function save() {
		global $payotid;global $otday;global $otdate;global $maxot;global $x1;global $x2;global $x3;global $x4;global $x5;
		global $h1;global $h2;global $h3;global $h4;global $h5;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $fixot;global $typeot;global $dailyrate;global $minot;global $rateot;global $otcal;global $hal;
		global $add_amount;global $add_minot; global $msg;
	
		$a="";
		$as=explode(",", $dailyrate);
		for($i=0;$i<count($as);$i++){
			$a.=$as[$i];
		}
		$dailyrate=encrypt($a);
			
		$b="";
		$bs=explode(",", $add_amount);
		for($i=0;$i<count($bs);$i++){
			$b.=$bs[$i];
		}
		$add_amount=encrypt($b);
	
		$sqlquery="SELECT * FROM `tbpayovertma` WHERE `payotid`='$payotid' AND `otday`='$otday' AND `otdate`='$otdate'"; 
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		if ($Rfetch) { 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="UPDATE `tbpayovertma` SET `otday` = '$otday',`otdate` = '$otdate',`x1` = '$x1',`x2` = '$x2',`x3` = '$x3',`x4` = '$x4',`x5` = '$x5',`h1` = '$h1',`h2` = '$h2',`h3` = '$h3',`h4` = '$h4',`h5` = '$h5',`maxot` = '$maxot', `fixot`='$fixot', `typeot`='$typeot', `dailyrate`='$dailyrate', `minot`=$minot, `rateot`=$rateot, `otcalculation`=$otcal, `add_minot`=$add_minot, `add_amount`='$add_amount' WHERE `payotid` = '$payotid' AND `otday`='$otday' AND `otdate`='$otdate'";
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
				$sqlquery="INSERT INTO `tbpayovertma` (`payotid`, `otday`, `otdate`, `x1`, `x2`, `x3`, `x4`, `x5`, `h1`, `h2`, `h3`, `h4`, `h5`, `maxot`, `fixot`, `typeot`, `dailyrate`, `minot`, `rateot`, `otcalculation`, `add_minot`, `add_amount`) VALUES ('$payotid', '$otday', '$otdate', '$x1', '$x2', '$x3', '$x4', '$x5', '$h1', '$h2', '$h3', '$h4', '$h5', '$maxot', '$fixot', '$typeot', '$dailyrate', $minot, $rateot, $otcal, $add_minot, '$add_amount')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}
		$dailyrate=number_format(floatval($a), 0, ".", ",");
		$add_amount=number_format(floatval($b), 0, ".", ",");
		$hasil=sql_query($sqlquery);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $payotid);
				}else{
					Log_User("Update", $hal, $payotid." | ".$otday." | ".$otdate);
				}
				$msg="Save process success";
			}
		}else{
			if(empty($msg)){$msg="Save process fail";}
		}
		
		echo "<script>alert('$msg');</script>";
	} 
	
	function delete() {
		global $msg;global $payotid;global $hal;global $otday;
	
		$sqlquery="DELETE FROM `tbpayovertma` WHERE `payotid` = '$payotid' AND `otday`='$otday' AND `otdate`='$otdate'";
		
		$hasil=sql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $payotid." | ".$otday." | ".$otdate); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}
	} 
	
	function clear(){
		global $payotid;global $otday;global $otdate;global $maxot;global $x1;global $x2;global $x3;global $x4;global $x5;
		global $h1;global $h2;global $h3;global $h4;global $h5;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $fixot;global $typeot;global $dailyrate;global $minot;global $rateot;
	
		$payotid="";$otday="";$otdate="";$maxot="";$x1="";$x2="";$x3="";$x4="";$x5="";$h1="";$h2="";$h3="";$h4="";$h5="";	
		$fixot="";$typeot="";$dailyrate="";$minot="";$rateot="";
	}
?>
<html>
<head>
<title>Benefit -> Overtime Table</title>
<?php echo $grabber; ?>
<script language="javascript">
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function getProperty(){
		var a=document.getElementById("fixot").checked;
		document.getElementById("typeot").disabled=!a;
		document.getElementById("dailyrate").disabled=!a;
		document.getElementById("minot").disabled=!a;
		document.getElementById("rateot").disabled=!a;
		document.getElementById("add_amount").disabled=!a;
		document.getElementById("add_minot").disabled=!a;
		document.getElementById("otcal").disabled=!a;
	}
</script>
</head>

<body onLoad="getProperty();">
<p class="title_top_content">Overtime Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayovertma.php" name="frmOTPar">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Overtime Table Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="142" height="27"><strong>Overtime Group</strong></td>
        <td width="694"><input name="payotid" type="text" id="payotid" onKeyPress="return NotSpace(event)" value="<?php echo $payotid; ?>" size="34"/>          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <strong>Existing Level</strong>&nbsp;&nbsp;&nbsp;<strong>
        <select name="grppayotid" id="grppayotid" onChange="frmOTPar.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayovertma.php&action=accesslist';frmOTPar.submit();">
          <option value=""></option>
          <?php 
					$sqlquery="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
					  	$ya=(strtolower($data["payotid"]) == strtolower($payotid))?"selected":"";
                    	echo "<option value=\"$data[payotid]\" $ya> $data[payotid]</option>";
					} 
					?>
        </select>
        &nbsp;&nbsp;&nbsp;&nbsp;Day&nbsp;&nbsp;&nbsp;&nbsp;
<select name="grpday" id="grpday" onChange="frmOTPar.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayovertma.php&action=accesslist2';frmOTPar.submit();">
                    <?php
				  	$query="select * from `tbpayovertma` where `payotid`='$payotid'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$ya=(strtolower($r['otday'])==strtolower($grpday))?"selected":"";
						echo "<option value='".$r['otday']."' $ya> ".$r['otday']."</option>";	
					}
				  ?>
                  </select>
        </strong></td>
      </tr>
      <tr>
        <td width="142" height="27"><strong>Based On Day</strong></td>
        <td width="694"><select name="otday" id="otday">
          <option value=""></option>
          <?php
					 	$arrDay=array(1=>"everyday", "holiday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday");
					 	for($i=1;$i<=9;$i++){
							$ya=(strtolower($otday) == strtolower($arrDay[$i]))?"selected":"";
							echo "<option value='$arrDay[$i]' $ya> $arrDay[$i]</option>";
						}
					 ?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Based On Date</strong></td>
        <td>
        <input name="otdate" type="text" id="otdate" onKeyPress="return DateValue(event)" value="<?php echo $otdate; ?>" size="34"/>
        &nbsp;&nbsp;&nbsp;yyyy-mm-dd (blank if not use)</td>
      </tr>
      <tr>
        <td height="27"><strong>Max Overtime</strong></td>
        <td>
        <input name="maxot" type="text" id="maxot" value="<?php echo $maxot; ?>" size="3" maxlength="2" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
        &nbsp;&nbsp;&nbsp;(real overtime before multiply)</td>
      </tr>
      <tr>
        <td height="15" colspan="2">&nbsp;</td>
      </tr>
      <tr>
        <td height="27" colspan="2"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td bgcolor="#F3F3F3" height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC;padding:3px"><strong>Overtime Formula</strong></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
          <!--
          <tr>
            <td width="134" height="27" class="asADS" ><strong>Fix Payment&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <input type="checkbox" name="fixot" id="fixot" onClick="getProperty();" <?php if (strtolower($fixot)=='c') echo "checked";?> align="absmiddle">
            </strong></td>
            <td width="687" height="27">&nbsp;</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS"><strong>Type
            </strong></td>
            <td height="27"><select name="typeot" id="typeot" <?php echo $disabled;?>>
              <option value=""></option>
              <?php
				  	$ratetype=array(1 => "Driver", "Field Workers", "Staff", "OB");
					for ($i=1;$i<=count($ratetype);$i++){
						$ya=($ratetype[$i]==$typeot)?"selected":"";
						echo "<option value='$ratetype[$i]' $ya> $ratetype[$i]</option>";	
					}
				  ?>
            </select></td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>- Daily Rate
            </strong></td>
            <td height="27"><input name="dailyrate" type="text" id="dailyrate" maxlength="13" value="<?php echo $dailyrate;?>" <?php echo $disabled;?> onKeyPress="return CurrencyValue(event);"/>
&nbsp;&nbsp;&nbsp;(blank or null if you want use daily allowance)</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>- Min OT
            </strong></td>
            <td height="27"><input name="minot" type="text" id="minot" size="3" maxlength="2" value="<?php echo $minot;?>" <?php echo $disabled;?> style="text-align:right" onKeyPress="return NumberOnly(event)"/>
&nbsp;&nbsp;&nbsp;Hours</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>- Rate Daily
            </strong></td>
            <td height="27"><input name="rateot" type="text" id="rateot" size="3" maxlength="2" value="<?php echo $rateot;?>" <?php echo $disabled;?> style="text-align:right" onKeyPress="return NumberOnly(event)"/>
&nbsp;&nbsp;&nbsp;Hours</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>- OT Calculation
            </strong></td>
            <td height="27"><input name="otcal" type="text" id="otcal" size="3" maxlength="2" value="<?php echo $otcal;?>" <?php echo $disabled;?> style="text-align:right" onKeyPress="return NumberOnly(event)"/>
&nbsp;&nbsp;&nbsp;Hours</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>- Additional
            </strong></td>
            <td height="27">&nbsp;</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>&bull; Amount</strong></td>
            <td height="27"><input name="add_amount" type="text" id="add_amount" maxlength="13" value="<?php echo $add_amount;?>" <?php echo $disabled;?> onKeyPress="return CurrencyValue(event);"/>
              &nbsp;&nbsp;&nbsp; (blank if not use)</td>
          </tr>
          <tr>
            <td width="134" height="27" class="asADS">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>&bull; Min OT</strong></td>
            <td height="27"><input name="add_minot" type="text" id="add_minot" size="3" maxlength="2" value="<?php echo $add_minot;?>" <?php echo $disabled;?> style="text-align:right" onKeyPress="return NumberOnly(event)"/>
&nbsp;&nbsp;&nbsp;Hours</td>
          </tr>
          <tr>
            <td height="25" colspan="2" class="asADS">&nbsp;</td>
          </tr>
          -->
          <tr>
            <td height="27" colspan="2" class="asADS" style="padding-left:20px"><table width="500" height="84" style='border:1px solid #CCCCCC' cellpadding="0" cellspacing="0">
              <?php
				  if (strtolower($fixot)!='c'){$disabled="disabled";}
				?>
              <tr bgcolor="#F3F3F3">
                <td width="62" height="26" align="center" style="border-bottom:1px solid #CCCCCC;"><strong>Level</strong></td>
                <td width="202" align="center" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC; border-bottom:1px solid #CCCCCC;"><strong>Multiply</strong></td>
                <td width="234" align="center" style="border-bottom:1px solid #CCCCCC;"><strong>Hours</strong></td>
              </tr>
              <tr>
                <td height="26" align="center"><strong>1</strong></td>
                <td bgcolor="#FFFFFF" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC"><input name="x1" type="text" id="x1" value="<?php echo $x1; ?>" onKeyPress="return DecimalValue(event)" style="width:100%"/></td>
                <td><input name="h1" type="text" id="h1" value="<?php echo $h1; ?>"  style="width:100%"/></td>
              </tr>
              <tr>
                <td height="26" align="center"><strong>2</strong></td>
                <td bgcolor="#FFFFFF" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC"><input name="x2" type="text" id="x2" value="<?php echo $x2; ?>" onKeyPress="return DecimalValue(event)" style="width:100%"/></td>
                <td><input name="h2" type="text" id="h2" value="<?php echo $h2; ?>" style="width:100%"/></td>
              </tr>
              <tr>
                <td height="26" align="center"><strong>3</strong></td>
                <td bgcolor="#FFFFFF" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC"><input name="x3" type="text" id="x3" value="<?php echo $x3; ?>" onKeyPress="return DecimalValue(event)" style="width:100%"/></td>
                <td><input name="h3" type="text" id="h3" value="<?php echo $h3; ?>"  style="width:100%"/></td>
              </tr>
              <tr>
                <td height="26" align="center"><strong>4</strong></td>
                <td bgcolor="#FFFFFF" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC"><input name="x4" type="text" id="x4" value="<?php echo $x4; ?>" onKeyPress="return DecimalValue(event)" style="width:100%"/></td>
                <td><input name="h4" type="text" id="h4" value="<?php echo $h4; ?>"  style="width:100%"/></td>
              </tr>
              <tr>
                <td height="26" align="center"><strong>5</strong></td>
                <td bgcolor="#FFFFFF" style="border-right:1px solid #CCCCCC; border-left:1px solid #CCCCCC"><input name="x5" type="text" id="x5" value="<?php echo $x5; ?>" onKeyPress="return DecimalValue(event)" style="width:100%"/></td>
                <td><input name="h5" type="text" id="h5" value="<?php echo $h5; ?>" style="width:100%"/></td>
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
 	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          	
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?>>
          <input type="submit" name="delete" class="button_delete" id="delete" value="Delete" <?php echo $del;?>>
          <input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmOTPar.reset();">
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
