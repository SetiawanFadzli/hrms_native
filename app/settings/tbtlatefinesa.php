<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistlatea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Late Fines";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=".$valuemenu);exit();}
	
	if($_POST["save"]){
		$idlate=$_POST['idlate'];
		$amount=floatval($_POST['amount']);
		$during=floatval($_POST['during']);
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		save();
	}else{
		$idlate = getMyCookies("idlateatts");
		$sqlquery="SELECT * FROM `tbtlatefinesa` WHERE `idlate`='$idlate'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$amount=$data['amount'];
			$during=$data['during'];
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $idlate;global $amount;global $during;
		global $datepicker;global $datepicker2;global $username;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("idlateatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("idlateatts");
				if(strtolower($keyid) != strtolower($idlate)) {
					cekID($langid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Date Start and Date Until has used by another late fines in list..');</script>";
						$msg="Save process fail.. Date Start and Date Until has used by another late fines in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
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
				cekID($idlate);
				if($num > 0) {
					echo "<script language='javascript'>alert('Date Start and Date Until has used by another late fines in list..');</script>";
					$msg="Save process fail.. Date Start and Date Until has used by another late fines in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($query);
	  	if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $idlate);
				}else{					
					$dumpid=getMyCookies("idlateatts");
					
					Log_User("Update", $hal, $dumpid." => ".$idlate);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistlatea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $idlate;global $amount;global $during;
		global $datepicker;global $datepicker2;global $username;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $num;
		
		$query="INSERT INTO `tbtlatefinesa` (`idlate`, `amount`, `during`, `datefr`, `datetl`, ";
		$query.="`updated`, `username`) VALUES ('$idlate', '$amount', '$during', '$datepicker', ";
		$query.="'$datepicker2', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtlatefinesa` where `idlate` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtlatefinesa` where `datefr` = '$datepicker' AND `datetl` = '$datepicker2'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	if(empty($idlate)) $idlate=date("Y")."LT".date("m-d H:i:s");
	if(empty($datepicker) || $datepicker=="0000-00-00") $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), 1, date("Y")));
	if(empty($datepicker2) || $datepicker2=="0000-00-00") $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), 1, date("Y") + 1));
?>
<html>
<head>
<title>Table -> Late Fines</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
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
		return compareDate(el.value, el2.value);
	}
	
	function compareDate(varID, varID2){
		if(varID >= varID2){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Leave</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlatefinesa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Late Fines Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Amount</strong></td>
        <td width="786"><input name="idlate" type="hidden" value="<?php echo $idlate; ?>" /><input name="amount" type="text" value="<?php echo $amount; ?>" size="17" onKeyPress="return CurrencyValue(event)"/> (Rp)</td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Every few</strong></td>
        <td width="786">
        <input name="during" type="text" value="<?php echo $during; ?>" maxlength="2" size="3" onKeyPress="return NumberOnly(event)" style="text-align:right;"/> Minutes
        </td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Periode</strong></td>
        <td width="786">
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
          <input type="submit" name="save" class="button_add" value="Save" onClick="return cekDate('datepicker', 'datepicker2')">
          <input type="submit" name="reload" class="button_other" value="Reload">
          <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistlatea.php'">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
          <span style="color:#F00000;font-weight:bold"><br /><br />
          &nbsp;&nbsp;&nbsp;* = Required
          </span>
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