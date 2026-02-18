<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistbanka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Bank";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistbanka.php");exit();}
	
	if ($_POST["save"]){
		$bankid=$_POST['bankid'];
		$bankname=$_POST['bankname'];
		$branch=$_POST['branch'];
		$bankaddr=$_POST['bankaddr'];		
		save();
	}else{
		$bankid =getMyCookies("bankidatts");
		$sqlquery="SELECT * FROM `tbtbanka` WHERE `bankid`='$bankid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$bankname=$data['bankname'];
			$branch=$data['branch'];
			$bankaddr=$data['bankaddr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $bankid;global $bankname;global $branch;
		global $bankaddr;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;global $num;
	
		if (getMyCookies("bankidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("bankidatts");
				if(strtolower($keyid) != strtolower($bankid)) {
					cekID($bankid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Bank ID has used by another bank in list..');</script>";
						$msg="Save process fail.. Bank ID has used by another bank in list..";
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
				cekID($bankid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Bank ID has used by another bank in list..');</script>";
					$msg="Save process fail.. Bank ID has used by another bank in list..";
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
					Log_User("Add", $hal, $bankid);
				}else{
					Log_User("Update", $hal, getMyCookies("bankidatts")." => ".$bankid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistbanka.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $bankid;global $bankname;global $branch;
		global $bankaddr;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;
		
		$query="INSERT INTO `tbtbanka` (`bankid`, `bankname`, `branch`, `bankaddr`, `updated`, `username`) ";
		$query.="VALUES ('$bankid', '$bankname', '$branch', '$bankaddr', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtbanka` where `bankid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtbanka` where `bankid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -> Bank</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var bankid=frm.bankid.value.replace(" ","");
		var bankname=frm.bankname.value.replace(" ","");
		if (bankid!="" || bankname!=""){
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
<p class="title_top_content">Bank</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtbanka.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Bank Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Bank ID</strong></td>
        <td width="786"><input type="text" name="bankid" value="<?php echo $bankid; ?>" onKeyPress="return NotSpace(event)"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Bank Name</strong></td>
        <td><input name="bankname" type="text" value="<?php echo $bankname; ?>" maxlength="32" size="32">          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Branch</strong></td>
        <td><input name="branch" type="text" value="<?php echo $branch; ?>" maxlength="32" size="32"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Address</strong></td>
        <td><textarea name="bankaddr" cols="35" style="height: 75px; resize: none;"><?php echo $bankaddr; ?></textarea></td>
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
            <input type="submit" name="save" class="button_add" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="  reload  ">
            <input type="button" name="cancel" class="button_delete" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistbanka.php'">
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

