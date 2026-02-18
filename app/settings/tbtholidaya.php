<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistholidaya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Holiday";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistholidaya.php");exit();}

	if ($_POST["save"]){
		$datepicker=$_POST['datepicker'];
		$reoccurrence=$_POST['reoccurrence'];
		$calculation=$_POST['calculation'];
		$descr=$_POST['descr'];
		$year_selected=$_POST['year_selected'];
		$name=$_POST['name'];
		save();
	}else{
		$datepicker = getMyCookies("holidayidatts");
		$name=$_GET['descr'];
		$sqlquery="SELECT * FROM `tbtholidaya` WHERE `holidaydate`='$datepicker' and `descr`='$name'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$reoccurrence=$data['reoccurrence'];
			$calculation=$data['calculation'];
			$descr=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $datepicker;global $reoccurrence;global $calculation;
		global $descr;global $updated;global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $name;
	
		if (getMyCookies("holidayidatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$num=0;
				if(strtolower($datepicker) != strtolower(getMyCookies("holidayidatts")) || $name != $descr){
					$query="select * from `tbtholidaya` where `holidaydate`='$datepicker' and `descr`='$descr'";
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
				}
				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$sqlquery="UPDATE `tbtholidaya` SET `holidaydate`='$datepicker', `reoccurrence`='$reoccurrence', ";
					$sqlquery.="`calculation`='$calculation', `descr`='$descr', `updated`='$now', `username`='$keico_username' ";
					$sqlquery.="WHERE `holidaydate`='".getMyCookies("holidayidatts")."' and `descr`='$name'";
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
				$sqlquery="INSERT INTO `tbtholidaya` (`holidaydate`, `reoccurrence`, `calculation`, `descr`, `updated`, ";
				$sqlquery.="`username`) VALUES ('$datepicker', '$reoccurrence', '$calculation', '$descr', '$now', '$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $datepicker);
				}else{
					Log_User("Update", $hal, getMyCookies("holidayidatts")." => ".$datepicker);
				}
				
				if(intval($calculation) > 1):
					for ($calc=1;$calc<=intval($calculation);$calc++){		
						$newdate = strtotime('+' . ($calc - 1) . ' day', strtotime($datepicker));
						$newdate = date('Y-m-d', $newdate);	
						
						list($year, $month, $day)=explode("-", $newdate);
						update_history_sum_daily("*", $year, $newdate);
					}
				else:
					list($year, $month, $day)=explode("-", $datepicker);
					update_history_sum_daily("*", $year, $datepicker);
				endif;
						
				SaveSession();
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistholidaya.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	function SaveSession(){
		$n=0;
		$query="select * from `tbtholidaya`";
		$mysql=sql_query($query);
		while($row=sql_fetch_array($mysql)){
			if($row['holidaydate']!="0000-00-00"){
				for($i=0;$i<intval($row['calculation']);$i++){
					$n++;
					$y=substr($row['holidaydate'], 0, 4);
					$m=substr($row['holidaydate'], 5, 2);
					$d=substr($row['holidaydate'], 8, 2);
					$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
					$arrdate[$n]=$dtnew;
					$arrholiday[$n]=$row['descr'];
				}
			}
		}
		
		$query="select * from `tbsecusernamea`";
		$mysql=sql_query($query);
		while($row=sql_fetch_array($mysql)){
			$user=$row['username'];
			
			$_SESSION['arrdate_'.$user]=$arrdate;
			$_SESSION['arrholiday_'.$user]=$arrholiday;
		}
	}

	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
<head>
<title>Table -> Holiday</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		var a=document.getElementById("descr").value.replace(" ","");
		var b=document.getElementById("calculation").value.replace(" ","");
		
		if(a!="" || b!=""){
			if(confirm("Do yo want to save data ?")){
				return cekDate('datepicker');
			}else{
				return false;
			}
		}else{
			alert('Required is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Holiday</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtholidaya.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Holiday Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Holiday Date</strong></td>
        <td width="786"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Holiday Name</strong></td>
        <td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span><input type="hidden" name="name" id="name" value="<?php echo $name;?>"><input name="reoccurrence" type="hidden" value="<?php echo $reoccurrence; ?>" maxlength="32" size="32"></td>
      </tr>
      <tr>
        <td height="27"><strong>Calculation</strong></td>
        <td><input name="calculation" id="calculation" type="text" value="<?php echo $calculation; ?>" maxlength="2" size="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
days<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
          
        </span></td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistholidaya.php'">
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

