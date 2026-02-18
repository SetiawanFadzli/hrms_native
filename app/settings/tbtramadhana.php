<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistramadhana.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Ramadhan";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php");exit();}

	if ($_POST["save"]){
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$calculation=$_POST['calculation'];
		save();
	}else{
		$datepicker = getMyCookies("ramadhanidatts");
		$enddate=$_GET['enddate'];
		$sqlquery="SELECT * FROM `tbtramadhana` WHERE `fromdate`='$datepicker' and `enddate`='$enddate'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$calculation=$data['calculation'];
		}
	}
	
	function save() {
		global $keico_username; global $now; global $msg; global $datepicker; global $datepicker2; 
		global $reoccurrence; global $calculation; global $enddate; global $updated; global $username; 
		global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $hal;
	
		if (getMyCookies("ramadhanidatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$num=0;
				if($datepicker != getMyCookies("ramadhanidatts") || $datepicker2 != $_GET['enddate']){
					$query="select * from `tbtramadhana` where `fromdate`='$datepicker' and `enddate`='$enddate'";
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
				}
				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$sqlquery="UPDATE `tbtramadhana` SET `fromdate`='$datepicker', `enddate`=
								'$datepicker2', `calculation`='$calculation', `updated`='$now', `username`
								='$keico_username' WHERE `fromdate`='".getMyCookies("ramadhanidatts")."' 
								and `enddate`='".$_GET['enddate']."'";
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
				$sqlquery="INSERT INTO `tbtramadhana` (`fromdate`, `enddate`, `calculation`
						, `updated`, `username`) VALUES ('$datepicker', '$datepicker2', '$calculation', 
						'$now', '$keico_username')";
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
					Log_User("Update", $hal, getMyCookies("ramadhanidatts")." => ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", strtotime($datepicker) + (86400 * 29));
?>
<html>
<head>
<title>Table -> ramadhan</title>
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
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		var el= document.getElementById(varID2);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		var a=document.getElementById("enddate").value.replace(" ","");
		var b=document.getElementById("calculation").value.replace(" ","");
		
		if(a!="" || b!=""){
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
<p class="title_top_content">Ramadhan</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtramadhana.php&enddate=<?php echo $_GET["enddate"]; ?>">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Ramadhan Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Starting Date</strong></td>
        <td width="786"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Ending Date</strong></td>
        <td><input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="position:absolute"></td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php'">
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

