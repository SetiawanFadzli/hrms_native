<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprquistypelista.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Skill";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprquistypelista.php");exit();}
	
	if ($_POST["save"]){
		$type_id	=	$_POST['type_id'];
		$type_name	=	$_POST['type_name'];
		$aveValue	=	$_POST['aveValue'];
		
		save();
	}else{
		$type_id	=	getMyCookies("type_id");
		$sqlquery	=	"SELECT * FROM `tbaprtypea` WHERE `type_id`='$type_id'";
		$Rquery		=	sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$type_name=$data['type_name'];
			$aveValue=$data['aveValue'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $type_id;global $grade;global $type_name;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
		global $aveValue;
		
		if (getMyCookies("type_id")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("type_id");
				
				if(strtolower($keyid) != strtolower($type_id)) {
					cekID($type_id);
					
					if($num > 0) {
						echo "<script language='javascript'>alert('Education ID has used by another education in list..');</script>";
						$msg="Save process fail.. Education ID has used by another education in list..";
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
				cekID($type_id);
				if($num > 0) {
					echo "<script language='javascript'>alert('Type ID has used by another type in list..');</script>";
					$msg="Save process fail.. type ID has used by another type in list..";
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
					Log_User("Add", $hal, $skillid);
				}else{
					Log_User("Update", $hal, getMyCookies("type_id")." => ".$skillid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprquistypelista.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $type_id;global $grade;global $type_name;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		global $aveValue;
		
		$query="INSERT INTO `tbaprtypea` (`type_id`, `type_name`, `username`, `updated`, `aveValue`) ";
		$query.="VALUES ('$type_id', '$type_name', '$keico_username', '$now', '$aveValue')";
	}

	function deleteROW($id){
		$query="delete from `tbaprtypea` where `type_id` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbaprtypea` where `type_id` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -&gt; Type Questionnaire</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var skillid=frm.skillid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		
		if (skillid!="" || descr!=""){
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
<p class="title_top_content">Type Questionnaire</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquistypea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Type Questionnaire Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Type ID</strong></td>
        <td width="786"><input name="type_id" type="text" value="<?php echo $type_id; ?>"/>          
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Type Name</strong></td>
        <td><textarea name="type_name" id="type_name" cols="35" rows="3"><?php echo $type_name; ?></textarea><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
	  <tr>
		<td width="126" height="27" valign="top"><strong>Average Value</strong></td>
		 <td width="786"><input type="text" name="aveValue" id="aveValue" cols="35" rows="3" value="<?php echo $aveValue;?>"/></td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprquistypelista.php'">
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

