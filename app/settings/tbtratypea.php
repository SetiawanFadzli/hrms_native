<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralisttypea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Training";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtralisttypea.php");exit();}
			 
	if($_POST["save"]) {
		$trainingid=$_POST['trainingid'];
		$trainingname=$_POST['trainingname'];
		$descr=$_POST['descr'];
		
		save();
	}else{
		$trainingid = getMyCookies('trainingidtra');
		$sqlquery="SELECT * FROM `tbtratypea` WHERE `trainingid`='$trainingid'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$trainingname=$data['trainingname'];
		$descr=$data['descr'];		 
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $trainingid;global $trainingname;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;
	
		if (getMyCookies("trainingidtra")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("trainingidtra");
				if(strtolower($keyid) != strtolower($trainingid)) {
					cekID($trainingid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Training ID has used by another training in list..');</script>";
						$msg="Save process fail.. Training ID has used by another training in list..";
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
				cekID($trainingid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Training ID has used by another training in list..');</script>";
					$msg="Save process fail.. Training ID has used by another training in list..";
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
					Log_User("Add", $hal, $trainingid);
				}else{
					Log_User("Update", $hal, getMyCookies("trainingidtra")." => ".$trainingid);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtralisttypea.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $trainingid;global $trainingname;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		if ($trainingid<>"" or $trainingname<>"" or $descr<>""){
			$query="INSERT INTO `tbtratypea` (`trainingid`, `trainingname`, `descr`, `updated`, `username`) ";
			$query.="VALUES ('$trainingid', '$trainingname', '$descr', '$now', '$keico_username')";
		}
	}
	
	function deleteROW($id){
		$query="delete from `tbtratypea` where `trainingid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtratypea` where `trainingid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Type</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	function tanyasave(){
		
  		var trainingid=document.getElementById("trainingid").value.replace(" ","");
		
		if (trainingid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{
			alert ("Required data is empty...");
			document.getElementById("trainingid").setAttribute("style","border-color:#ff0000");
			return false;
		}
	}
	
	function validData(){
		var a = document.getElementById("trainingname").value;
		var b = document.getElementBId("trainingid").value;
		
		if(a.replace(" ","")==""){
			document.getElementById("trainingname").setAttribute("style","border-color:#ff0000");
		}
		
		if(b.replace(" ","")==""){
			document.getElementById("trainingid").setAttribute("style","border-color:#ff0000");
		}
		alert ("Required data is empty...");
		return false;
	}
</script>
</head>

<body>
<p class="title_top_content">Training Type</p>
<form method="POST" name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtratypea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Training ID</strong></td>
        <td width="713"><input name="trainingid" type="text" id="trainingid" size="34" value="<?php echo $trainingid;?>">
		&nbsp;
		<span style="color:#F00000">*</span>
		</td>
      </tr>
      <tr>
        <td height="27"><strong>Training Name</strong></td>
        <td><input name="trainingname" type="text" id="trainingname" size="34" value="<?php echo $trainingname;?>">
		&nbsp;
		<span style="color:#F00000">*</span>
		</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:3px">
        <textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralisttypea.php'">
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