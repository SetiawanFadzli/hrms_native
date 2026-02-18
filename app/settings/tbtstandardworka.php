<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtliststandardworka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Standard Working";
	
	$company=Cek_Access_ListComp("`tbtcompanya`.`companyname`",getMyCookies('keico_username')); //get nama company
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtliststandardworka.php");exit();}
	
	if($_POST["save"]){
		$companyid=$_POST['companyid'];
		$from_year=$_POST['from_year'];
		$jan=$_POST['jan'];
		$feb=$_POST['feb'];
		$mar=$_POST['mar'];
		$apr=$_POST['apr'];
		$may=$_POST['may'];
		$jun=$_POST['jun'];
		$jul=$_POST['jul'];
		$aug=$_POST['aug'];
		$sep=$_POST['sep'];
		$oct=$_POST['oct'];
		$nov=$_POST['nov'];
		$dec=$_POST['dec'];
		save();
	}else{		
		$companyid = getMyCookies("companyidatts");
		$from_year = getMyCookies("yearatts");
		$sqlquery="SELECT * FROM `tbtstandardworka` WHERE `companyid`='$companyid' and `yearfr`='$from_year'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$jan=$data['jan'];
			$feb=$data['feb'];
			$mar=$data['mar'];
			$apr=$data['apr'];
			$may=$data['may'];
			$jun=$data['jun'];
			$jul=$data['jul'];
			$aug=$data['aug'];
			$sep=$data['sep'];
			$oct=$data['oct'];
			$nov=$data['nov'];
			$dec=$data['dec'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $companyid;global $from_year;global $jan;global $feb;global $mar;
		global $apr;global $may;global $jun;global $jul;global $aug;global $sep;global $oct;global $nov;global $dec;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	
		if (getMyCookies("companyidatts")!="" || getMyCookies("yearatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$num=0;
				if(strtolower($companyid) != strtolower(getMyCookies("companyidatts")) || $from_year != getMyCookies("yearatts")){
					$query="select * from `tbtstandardworka` where `companyid`='$companyid' and `yearfr`='$from_year'";
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
				}
				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$sqlquery="UPDATE `tbtstandardworka` SET `jan`='$jan', `feb`='$feb', `mar`='$mar', `apr`='$apr', `may`='$may', ";
					$sqlquery.="`jun`='$jun', `jul`='$jul', `aug`='$aug', `sep`='$sep', `oct`='$oct', `nov`='$nov', `dec`='$dec', ";
					$sqlquery.="`updated`='$now', `username`='$keico_username', `yearfr`='$from_year' WHERE `companyid`='";					
					$sqlquery.=getMyCookies("companyidatts")."' and `yearfr`= '".getMyCookies("yearatts")."'";
					
					$aktif=1;
				}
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
				$query="select * from `tbtstandardworka` where `companyid`='$companyid' and `yearfr`='$from_year'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$sqlquery="INSERT INTO `tbtstandardworka` (`companyid`, `yearfr`, `jan`, `feb`, `mar`, `apr`, `may`, `jun`, `jul`, ";
					$sqlquery.="`aug`, `sep`, `oct`, `nov`, `dec`, `updated`, `username`) VALUES ('$companyid', '$from_year', '$jan', '$feb', '$mar', ";
					$sqlquery.="'$apr', '$may', '$jun', '$jul', '$aug', '$sep', '$oct', '$nov', '$dec', '$now', '$keico_username')";		
					$aktif=0;
					$msg="Save process Success...";
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);
		if ($hasil)  { 
			if(!empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $companyid." - ".$from_year);
				}else{
					Log_User("Update", $hal, getMyCookies("companyidatts")." - ".getMyCookies("yearatts")." => ".$companyid." - ".$from_year);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtliststandardworka.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	if(empty($from_year))$from_year=date("Y");
?>
<html>
<head>
<title>Settings -&gt; Standard Working Days</title>
<?php echo $grabber; ?>
<script language="javascript">
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var bankid=frm.companyid.value.replace(" ","");
		if (bankid!=""){
			if(confirm("Do yo want to save data ?")){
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

<body>
<p class="title_top_content">Standard Working Days</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtstandardworka.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box1">Standard Working  Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding:0"><table width="750" border="0">
          <tr>
            <th width="78" class="asADS" scope="row">Company</th>
            <td colspan="5">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$company=getMyCookies("companyselect_".getMyCookies('keico_username'));
					list($cid,$cname)=explode(",",$company);
			?>
					<input type="text" name="companyid" id="companyid" value="<?php echo $cname;?>" size="34" readonly="readonly"/>
			<?php
				}else{
			?>
			<select name="companyid" id="companyid">
              <?php 
			  $sqlquery="SELECT * FROM `tbtcompanya` where $company";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$company=$data['companyid'].','.$data['companyname'];
					$comp_name=$data['companyname'];
					echo "<option value=\"$company\" selected>$comp_name</option>";
				} 
		?>
            </select>
			<?php
				}
			?>
			</td>
          </tr>
          <tr>
            <th width="78" class="asADS" scope="row">Year</th>
            <td colspan="5"><select name="from_year" id="from_year">
              <?php
		for($i=1980;$i<=date("Y") + 1;$i++){
			$ya=($i == $from_year + 0)?"selected":"";	
			echo "<option value='$i' $ya> $i</option>";
		}
	?>
            </select></td>
          </tr>
          <tr>
            <th height="10" colspan="6" class="asADS" scope="row">&nbsp;</th>
          </tr>
          <tr>
            <td width="78" style="padding-left:25px"><strong>January</strong></td>
            <td width="100"><input name="jan" type="text" id="jan" style='text-align:center' value="<?php echo $jan; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td width="75" class="bold" style="padding-left:25px">May</td>
            <td width="100"><input name="may" type="text" id="may" style='text-align:center' value="<?php echo $may; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td width="75" style="padding-left:25px"><strong>September</strong></td>
            <td><input name="sep" type="text" id="sep" style='text-align:center' value="<?php echo $sep; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
          </tr>
          <tr>
            <td style="padding-left:25px"><strong>February</strong></td>
            <td><input name="feb" type="text" id="feb" style='text-align:center' value="<?php echo $feb; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td class="bold" style="padding-left:25px">Juni</td>
            <td><input name="jun" type="text" id="jun" style='text-align:center' value="<?php echo $jun; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td style="padding-left:25px"><strong>October</strong></td>
            <td><input name="oct" type="text" id="oct" style='text-align:center' value="<?php echo $oct; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
          </tr>
          <tr>
            <td style="padding-left:25px"><strong>March</strong></td>
            <td><input name="mar" type="text" id="mar" style='text-align:center' value="<?php echo $mar; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td class="bold" style="padding-left:25px">July</td>
            <td><input name="jul" type="text" id="jul" style='text-align:center' value="<?php echo $jul; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td style="padding-left:25px"><strong>November</strong></td>
            <td><input name="nov" type="text" id="nov" style='text-align:center' value="<?php echo $nov; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
          </tr>
          <tr>
            <td style="padding-left:25px"><strong>April</strong></td>
            <td><input name="apr" type="text" id="apr" style='text-align:center' value="<?php echo $apr; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td style="padding-left:25px"><strong>August</strong></td>
            <td><input name="aug" type="text" id="aug" style='text-align:center' value="<?php echo $aug; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
            <td style="padding-left:25px"><strong>December</strong></td>
            <td><input name="dec" type="text" id="dec" style='text-align:center' value="<?php echo $dec; ?>" size="5" maxlength="2" onKeyPress="return NumberOnly(event)">
              days</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5"></td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtliststandardworka.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>

