<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistenvirona.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Environ";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistenvirona.php");exit();}
	
	if ($_POST["save"]){
		$environid=$_POST['environid'];
		$grade=$_POST['grade'];
		$descr=$_POST['descr'];
		save();
	}else{
		$environid = getMyCookies("environidatts");
		$sqlquery="SELECT * FROM `tbtenvirona` WHERE `environid`='$environid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$grade=$data['grade'];
			$descr=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $environid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("environidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("environidatts");
				if(strtolower($keyid) != strtolower($environid)) {
					cekID($environid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Environ ID has used by another environment in list..');</script>";
						$msg="Save process fail.. Environ ID has used by another environment in list..";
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
				cekID($environid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Environ ID has used by another environment in list..');</script>";
					$msg="Save process fail.. Environ ID has used by another environment in list..";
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
					Log_User("Add", $hal, $environid);
				}else{
					Log_User("Update", $hal, getMyCookies("environidatts")." => ".$environid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistenvirona.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $environid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		if(intval($environid) == 0):		
			$query="INSERT INTO `tbtenvirona` (`grade`, `descr`, `updated`, `username`) ";
			$query.="VALUES ('$grade', '$descr', '$now', '$keico_username')";
			
			echo "<script>alert('ID must number.. id has regenerate by system..);</script>";
		else:
			$query="INSERT INTO `tbtenvirona` (`environid`, `grade`, `descr`, `updated`, `username`) ";
			$query.="VALUES ('$environid', '$grade', '$descr', '$now', '$keico_username')";
		endif;
	}
	
	function deleteROW($id){
		$query="delete from `tbtenvirona` where `environid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtenvirona` where `environid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Settings -> Environment</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var environid=frm.environid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (environid!="" || descr!=""){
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
<p class="title_top_content">Working Area</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtenvirona.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Working Area Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Environ ID</strong></td>
        <td width="786"><input name="environid" type="text" value="<?php echo $environid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Description</strong></td>
        <td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Grade</strong></td>
        <td><input name="grade" type="text" value="<?php echo $grade; ?>" maxlength="1" size="3" style="text-align:center" onKeyPress="return NumberOnly(event)"> 
        0-4 point</td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistenvirona.php'">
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

