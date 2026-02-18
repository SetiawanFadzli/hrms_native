<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistpointhire.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Bank";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlistpointhire.php");exit();}
	
	if ($_POST["save"]){
		$pointname=$_POST['pointname'];
		$noletter=$_POST['noletter'];
		$noletter2=$_POST['noletter2'];		
		save();
	}else{
		$noletter2 =$_GET['nomer'];
		$sqlquery="SELECT * FROM `hr_atts`.`tbtpointhire` WHERE `noletter`='$noletter2'";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){
			$noletter=$data['noletter'];
			$pointname=$data['name'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $pointid;global $pointname;global $noletter;
		global $noletter2;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;global $num;
	
		if (!empty($noletter2)){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($pointname);
				if($num > 0) {
					echo "<script language='javascript'>alert('Data Already Exists In List.............');</script>";
					$msg="Save process fail.. Data Already Exists In List...............";
				}else{
					deleteROW($noletter);
					insertROW();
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
				cekID($pointname);
				if($num > 0) {
					echo "<script language='javascript'>alert('Data Already Exists In List.............');</script>";
					$msg="Save process fail.. Data Already Exists In List...............";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	
		$hasil=@mysql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $pointname);
				}else{
					Log_User("Update", $hal, $pointname);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbtlistpointhire.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $noletter;global $pointname;global $branch;
		global $bankaddr;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;
		
		$query="INSERT INTO `hr_atts`.`tbtpointhire` (`noletter`, `name`,  `updated`, `username`) ";
		$query.="VALUES ('$noletter', '$pointname',  '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `hr_atts`.`tbtpointhire` where `noletter` = '$id'";
		@mysql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_atts`.`tbtpointhire` where `name` = '$id'";
		$mysql=@mysql_query($Rquery);
		$num=@mysql_num_rows($mysql);
	}
	if(empty($noletter))$noletter=date("YmdHis");
?>
<html>
<head>
<title>Table -> Point Of Hire</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var bankname=frm.pointname.value.replace(" ","");
		if (bankname!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{	
			alert('Require is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Point Of Hire</span></p>
<form method="POST" name="frmTable" action="tbtpointhire.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Point Of Hire Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
        <input type="hidden" id="noletter" name="noletter" value="<?php echo $noletter;?>">
        <input type="hidden" id="noletter2" name="noletter2" value="<?php echo $noletter2;?>">
      </tr>
      
      <tr>
        <td height="27"><strong>Point Of Hire Name</strong></td>
        <td><input name="pointname" type="text" value="<?php echo $pointname; ?>">          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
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
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" value="  reload  ">
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbtlistpointhire.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Require</span>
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

