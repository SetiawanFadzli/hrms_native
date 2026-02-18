<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistspecializa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Specialization";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:". $_SERVER["PHP_SELF"] ."?menu=tbtlistspecializa.php");exit();}
	
	if ($_POST["save"]){
		$specializid=$_POST['specializid'];
		$grade=$_POST['grade'];
		$descr=$_POST['descr'];
		$fielddescr=$_POST['fielddescr'];
		save();
	}else{
		$specializid = getMyCookies("specializidatts");
		$sqlquery="SELECT * FROM `tbtspecializa` WHERE `specializid`='$specializid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$grade=$data['grade'];
			$descr=$data['descr'];
			$fielddescr=$data['fielddescr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $specializid;global $grade;global $descr;global $updated;global $fielddescr;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("specializidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("specializidatts");
				if(strtolower($keyid) != strtolower($specializid)) {
					cekID($specializid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Specialize ID has used by another education in list..');</script>";
						$msg="Save process fail.. Specialize ID has used by another education in list..";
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
				cekID($specializid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Specialize ID has used by another Sspecialization in list..');</script>";
					$msg="Save process fail.. Specialize ID has used by another specialization in list..";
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
					Log_User("Add", $hal, $specializid);
				}else{
					Log_User("Update", $hal, getMyCookies("specializidatts")." => ".$specializid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbtlistspecializa.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $specializid;global $grade;global $descr;global $updated;global $fielddescr;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		$query="INSERT INTO `tbtspecializa` (`grade`, `descr`, `updated`, `username`, `fielddescr`) ";
		$query.="VALUES ('$grade', '$descr', '$now', '$keico_username', '$fielddescr')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtspecializa` where `specializid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtspecializa` where `specializid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Settings -&gt; Specialization</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var specializid=frm.specializid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (specializid!="" || descr!=""){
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
<p class="title_top_content">Specialization</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtspecializa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Specialization Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Specialize ID</strong></td>
        <td width="786"><input name="specializid" type="text" value="<?php echo $specializid; ?>" readonly/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Fields</strong></td>
        <td><select class="textbox" name="fielddescr" id="fielddescr">
          <option value=""></option>
          <?php 
				$sqlquery="SELECT DISTINCT(`descr`) FROM `tbtfielda`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['descr'])==strtolower($fielddescr))?"selected":"";
          			echo "<option value='".$data['descr']."'  $ya> ".$data['descr']."</option>";
				}
		  ?>
        </select class="textbox"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Specialization Desc</strong></td>
        <td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Grade</strong></td>
        <td><input name="grade" type="text" value="<?php echo $grade; ?>" maxlength="1" size="3" style="text-align:center" onKeyPress="return NumberOnly(event)"> &nbsp; 0-4</td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='settings.php?menu=tbtlistspecializa.php'">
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

