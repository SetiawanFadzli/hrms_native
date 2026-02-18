<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaylistgradea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Grade";
	$gradeid=$_GET['id'];
	//echo $gradeid;
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistgradea.php");exit();}
	
	if($_POST["save"]){
		$gradeid=$_POST['gradeid'];
		$gradea=number_format(floatval($_POST['gradea']), 0, ".", ",");
		$descr=$_POST['descr'];
		$currname=$_POST['currname'];
		save();
		
	}else{
		if (empty($gradeid)){
				$gradeid = getMyCookies("gradedatts");
			}
		$sqlquery="SELECT * FROM `tbpaygradea` WHERE `gradeid`='$gradeid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$gradea=number_format(floatval(decrypt($data['gradea'])), 0, ".", ",");
			$descr=$data['descr'];
			$currname=$data['currname'];
		}
	}
	
	function save() {
		global $keico_username;
		global $now;
		global $msg;
		global $gradeid;
		global $gradea;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;
		global $amount;
		
		$amounts=explode(",", $gradea);
		$amount="";
		for($i=0;$i<count($amounts);$i++){
			$amount.=$amounts[$i];
		}
	
		if (getMyCookies("gradedatts")!=""){ 	
		
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("gradedatts");
				if(strtolower($keyid) != strtolower($gradeid)) {
					cekID($gradeid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Grade ID has used by another Grade in list..');</script>";
						$msg="Save process fail.. Grade ID has used by another Grade in list..";
						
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
				cekID($langid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Grade ID has used by another Grade in list..');</script>";
					$msg="Save process fail.. Grade ID has used by another Grade in list..";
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
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $gradeid);
				}else{
					Log_User("Update", $hal, getMyCookies("gradedatts")." => ".$gradeid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistgradea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;
		global $now;
		global $msg;
		global $gradeid;
		global $gradea;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $amount;
		global $currname;
		
		$query="INSERT INTO `tbpaygradea` (`gradeid`, `gradea`, `descr`, `currname`,`updated`, `username`) ";
		$query.="VALUES ('$gradeid', '".encrypt($amount)."','$descr','$currname', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbpaygradea` where `gradeid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbpaygradea` where `gradeid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Payroll -> Grade</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmPayroll"];
		var gradeid=frm.gradeid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		var gradea=frm.gradea.value.replace(" ","");
		if (gradeid!="" && descr!="" && gradea!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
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
<p class="title_top_content">Grade</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaygradea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong><span class="asADS">Grade ID</span></strong></td>
        <td width="786">
        <input name="gradeid" type="text" id="gradeid" value="<?php echo $gradeid; ?>"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong><span class="asADS">Grade</span> Name</strong></td>
        <td>
        <textarea name="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong><span class="asADS">Grade</span> Currency</strong></td>
        <td>
        <select name="currname">
        	<?php
				$qa = sql_query("select * from `tbtcurrencya`");								
				while ($ra = sql_fetch_array($qa))
				{
					$curr=$ra['currid'].",".$ra['currname'];
					$curr_name=$ra['currname'];
					$ya=(strtolower($curr) == strtolower($currname))?"selected":"";
					echo "<option value=\"$curr\"$ya> ".$curr_name."</option>";
				}
			?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Grade Amount</strong></td>
        <td>
        

        <input name="gradea" type="text" id="gradea" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $gradea; ?>" size="17" maxlength="25">
        
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistgradea.php'">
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

