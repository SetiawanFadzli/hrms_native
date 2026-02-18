<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistcurrencya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Currency";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcurrencya.php");exit();}
	
	if ($_POST["save"]){
		$currid=$_POST['currid'];
		$currname=$_POST['currname'];
		$simbol=str_replace("&yen;", "¥", $_POST['simbol']);	
		$conversi=floatval(str_replace(",", "", $_POST['conversi']));	
		$currvalue=floatval(str_replace(",", "", $_POST['currvalue']));
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];		
		$dt1=$_POST['dt1'];
		$dt2=$_POST['dt2'];		
		
		save();
	}else{
		$currid = getMyCookies("curridatts");
		$datepicker = $_GET['dt1'];
		$datepicker2 = $_GET['dt2'];
		$dt1 = $_GET['dt1'];
		$dt2 = $_GET['dt2'];
		$sqlquery="SELECT * FROM `tbtcurrencya` WHERE `currid`='$currid' and `datefr`='$datepicker' and `datetl`='$datepicker2'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$currname=$data['currname'];
			$currvalue=number_format($data['currvalue'], 0, ".", ",");
			$simbol=$data['simbol'];	
			$conversi=number_format($data['conversi'], 0, ".", ",");	
		}
	}
	
	function save(){
		global $keico_username;global $now;global $msg;global $currid;global $currname;global $currvalue;global $updated;
		global $keico_username;global $datepicker;global $datepicker2;global $conversi;global $simbol;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $dt1;global $dt2;
		
		if (getMyCookies("curridatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$num=0;
				if(strtolower($currid) != strtolower(getMyCookies("curridatts")) || $dt1 != $datepicker || $dt2 != $datepicker2){
					$query="select * from `tbtcurrencya` where `currid`='$currid' and `currname`='$currname' and ";
					$query.="`simbol`='$simbol' and `conversi`='$conversi' and `currvalue`='$currvalue' and `datefr`='$datepicker' ";
					$query.="and `datetl`='$datepicker2'";
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
				}
				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$query="UPDATE `tbtcurrencya` SET `currid`='$currid', `currname`='$currname', `simbol`='$simbol', `conversi`='$conversi', ";
					$query.="`currvalue`='$currvalue', `datefr`='$datepicker', `datetl`='$datepicker2', `updated`='$now', `username`='$keico_username' ";
					$query.="WHERE `currid` = '".getMyCookies("curridatts")."' and `datefr`='$dt1' and `datetl`='$dt2'";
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
				$query="select * from `tbtcurrencya` where `currid`='$currid' and `currname`='$currname' and ";
				$query.="`simbol`='$simbol' and `conversi`='$conversi' and `currvalue`='$currvalue' and `datefr`='$datepicker' ";
				$query.="and `datetl`='$datepicker2'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$query="INSERT INTO `tbtcurrencya` (`currid`, `currname`, `simbol`, `conversi`, `currvalue`, `datefr`, `datetl`,";
					$query.=" `updated`, `username`) VALUES ('$currid', '$currname', '$simbol', '$conversi', '$currvalue', '$datepicker', ";
					$query.="'$datepicker2', '$now', '$keico_username')";    
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$conversi=number_format($conversi, 0, ".", ",");
		$currvalue=number_format($currvalue, 0, ".", ",");
	
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $currid."-".$datepicker."-".$datepicker2);
				}else{
					Log_User("Update", $hal, getMyCookies("curridatts")."-".$dt1."-".$dt2." => ".$currid."-".$datepicker."-".$datepicker2);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistcurrencya.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), 01, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, substr($datepicker, 8, 2) - 1, date("Y")));}
?>
<html>
<head>
<title>Table -> Currency</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value >= document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var currid=frm.currid.value.replace(" ","");
		var currname=frm.currname.value.replace(" ","");
		if (currid!="" && currname!=""){
			if(confirm("Do yo want to save data ?")){
				return cekDate('datepicker', 'datepicker2');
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
<p class="title_top_content">Currency</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtcurrencya.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Currency Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Currency ID</strong></td>
        <td width="786"><input type="text" name="currid" value="<?php echo $currid; ?>"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
          
        </span></td>
      </tr>
      <tr>
        <td height="27"><strong>Currency Name</strong></td>
        <td><input name="currname" type="text" value="<?php echo $currname; ?>" maxlength="32" size="32">          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
          
        </span></td>
      </tr>
      <tr>
        <td height="27"><strong>Symbol</strong></td>
        <td><input name="simbol" type="text" value="<?php echo str_replace("&yen;", "&yen;", $simbol); ?>" maxlength="3" size="7"></td>
      </tr>
      <tr>
        <td height="27"><strong>Convertion Value</strong></td>
        <td><input name="conversi" type="text" value="<?php echo $conversi; ?>" maxlength="12" size="17" onKeyPress="return CurrencyValue(event)"></td>
      </tr>
      <tr>
        <td height="27"><strong>Currency Value</strong></td>
        <td><input name="currvalue" type="text" value="<?php echo $currvalue; ?>" maxlength="12" size="17" onKeyPress="return CurrencyValue(event)"></td>
      </tr>
      <tr>
        <td height="27"><strong>Valid Date</strong></td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"><span style="vertical-align:top;color:#F00000">
          <input type="hidden" name="dt1" id="dt1" value="<?php echo $dt1;?>">
          <input type="hidden" name="dt2" id="dt2" value="<?php echo $dt2;?>">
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcurrencya.php'">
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

