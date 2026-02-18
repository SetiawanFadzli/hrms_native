<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbtlistbreak.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Break";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:". $_SERVER["PHP_SELF"] ."?menu=tbtlistbreak.php");exit();}
	
		 
	if($_POST["save"]){
		$noletter=$_POST['noletter'];
		//echo $noletter;
		$noletter2=$_POST['noletter2'];
		$hour=$_POST['hour'];
		$hour2=$_POST['hour2'];
		$break=$_POST['break'];
		$descr=$_POST['descr'];
		save();
	}else if ($_GET['action']=='edit'){
		$noletter2 = $_GET['number'];
		$sqlquery="SELECT * FROM `tbtbreakot` WHERE `noletter`='$noletter2'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$noletter=$data['noletter'];
			$hour2=$data['limit_hour2'];
			$hour=$data['limit_hour'];
			$break=$data['break'];
			$descr=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $hour;global $break;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $hour2;global $noletter;global $noletter2;
	
		if (!empty($noletter2)){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				if(strtolower($noletter2) != strtolower($noletter)) {
					cekID($noletter);
					if($num > 0) {
						echo "<script language='javascript'>alert('Hour already exists in list...');</script>";
						$msg="Save process fail.. Hour already exists in list..";
					}else{
						deleteROW($noletter2);
						insertROW();
					}
				}else{					
					deleteROW($noletter2);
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
				cekID($noletter);
				if($num > 0) {
					echo "<script language='javascript'>alert('Hour already exists in list...');</script>";
					$msg="Save process fail.. Hour already exists in list...";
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
					Log_User("Add", $hal, $noletter);
				}else{
					Log_User("Update", $hal, $noletter2." => ".$noletter);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbtlistbreak.php';</script>";
			}
	 	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $hour;global $break;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		global $keyname;global $hour2;global $noletter;
		global $query;
		
		$query="INSERT INTO `tbtbreakot` (`noletter`,`limit_hour`,`limit_hour2`, 
		`break`, `descr`, `updated`, `username`) VALUES ";
		$query.="('$noletter','$hour','$hour2','$break', '$descr', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtbreakot` where `noletter` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtbreakot` where `noletter` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	if(empty($noletter)){$noletter=date("YmdHis");	}
?>
<html>
<head>
<title>Tabel -> Break</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">	
	
	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("hour").value;	
		var b=document.getElementById("break").value;	
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" ){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
</head>
<body>
<p class="title_top_content">Overtime</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtbreak.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Overtime Break Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr style="visibility:hidden">
      <td height="27"><strong>noletter</strong></td>
      <td><input type="text" name="noletter" id="noletter" value="<?php echo $noletter;?>">
      <input type="hidden" name="noletter2" id="noletter2" value="<?php echo $noletter2;?>">
      </td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Limited Hour</strong></td>
        <td width="786"><input type="text" name="hour" id="hour" value="<?php echo $hour; ?>" size="10"/>&nbsp;&nbsp;- &nbsp;<input type="text" name="hour2" id="hour2" value="<?php echo $hour2; ?>" size="10"/>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;* &nbsp;&nbsp;&nbsp;&nbsp;<B>HH:MM</B></span></td>
      </tr>
      <tr>
        <td height="27"><strong>Break (minute)</strong></td>
        <td><input name="break" id="break" type="text" value="<?php echo $break; ?>" size="10">
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Descr</strong></td>
        <td><textarea name="descr" id="descr" cols="25" rows="3"><?php echo $descr;?></textarea>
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
          <td height="30" class="title_in_box2">Control Form</td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="  reload  ">
            <input type="button" name="cancel" class="button_delete" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistbreak.php'">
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
