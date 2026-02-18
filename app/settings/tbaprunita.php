<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprlistunita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Unit";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprlistunita.php");exit();}
	
	if($_POST["save"]){
		$unit=$_POST['unit'];
		save();
	}else{
		$unit = getMyCookies("unitatts");
		$sqlquery="SELECT * FROM `tbaprunita` WHERE `unit`='$unit'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$unit=$data['unit'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $unit;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("unitatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("unitatts");
				if(strtolower($keyid) != strtolower($unit)) {
					cekID($unit);
					if($num > 0) {
						echo "<script unit='javascript'>alert('Unit ID has used by another unit in list..');</script>";
						$msg="Save process fail.. Unit ID has used by another unit in list..";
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
				echo "<script unit='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($unit);
				if($num > 0) {
					echo "<script unit='javascript'>alert('Unit ID has used by another unit in list..');</script>";
					$msg="Save process fail.. Unit ID has used by another unit in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script unit='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		   
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $unit);
				}else{
					Log_User("Update", $hal, getMyCookies("unitatts")." => ".$unit);
				}
				
				echo "<script unit='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprlistunita.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script unit='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $unit;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		
		$query="INSERT INTO `tbaprunita` (`unit`) ";
		$query.="VALUES ('$unit')";
	}
	
	function deleteROW($id){
		$query="delete from `tbaprunita` where `unit` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbaprunita` where `unit` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -> Unit</title>
<?php echo $grabber; ?>
<script unit="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var unit=frm.unit.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (unit!="" || descr!=""){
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
<p class="title_top_content">Unit Table</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprunita.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Unit Table</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong><span class="asADS">Unit</span></strong></td>
        <td width="786"><input type="text" name="unit" value="<?php echo $unit; ?>"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprlistunita.php'">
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

