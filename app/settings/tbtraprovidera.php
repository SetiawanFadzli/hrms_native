<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralistprovidera.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Training Provider";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtralistprovidera.php");exit();}
			 
	if($_POST["save"] || $_GET['action']=='change'){	
		$providerid=$_POST['providerid'];
		$providername=$_POST['providername'];
		$pic=$_POST['pic'];		
		$speciality=$_POST['speciality'];
		$address=$_POST['address'];
		$country=$_POST['country'];
		$provincy=$_POST['provincy'];
		$city=$_POST['city'];
		$postalcode=$_POST['postalcode'];
		$hp=$_POST['hp'];
		$phone=$_POST['phone'];
		$fax=$_POST['fax'];
		$website=$_POST['website'];
		$email=$_POST['email'];		
		$descr=$_POST['descr'];
		if ($_POST["save"])	save();
	}else{
		$providerid = getMyCookies('provideridtra');
		$sqlquery="SELECT * FROM `tbtraprovidera` WHERE `providerid`='$providerid'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		if ($data){
			$providername=$data['providername'];
			$descr=$data['descr'];	
			$pic=$data['pic'];		
			$speciality=$data['speciality'];
			$address=$data['address'];
			$country=$data['country'];
			$provincy=$data['propincy'];
			$city=$data['city'];
			$postalcode=$data['postalcode'];
			$hp=$data['hp'];
			$phone=$data['phone'];
			$fax=$data['fax'];
			$website=$data['website'];
			$email=$data['email'];		
			$descr=$data['descr'];	 
		}else{
			$sqlquery="SELECT count(*) as total FROM `tbtraprovidera`";
			$Rquery=sql_query($sqlquery);
			$data=sql_fetch_array($Rquery);
			
			list($usec, $sec) = explode(" ",microtime());
			$usec = (string)$usec;
			$usec = substr ($usec, 3, 4);
			$count=$data['total']+1;
			$providerid="PRO".$count."-".date('YmdHis').$usec;			
		}
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $providerid;global $providername;global $descr; global $pic;
		global $speciality; global $address; global	$country; global $provincy; global $city; global $postalcode;
		global $hp; global $phone; global $fax; global $website; global $email;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;
	
		if (getMyCookies("provideridtra")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("provideridtra");
				if(strtolower($keyid) != strtolower($providerid)) {
					cekID($providerid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Provider ID has used by another provider in list..');</script>";
						$msg="Save process fail.. Provider ID has used by another provider in list..";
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
				cekID($providerid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Provider ID has used by another provider in list..');</script>";
					$msg="Save process fail.. Provider ID has used by another provider in list..";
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
					Log_User("Add", $hal, $providerid);
				}else{
					Log_User("Update", $hal, getMyCookies("provideridtra")." => ".$providerid);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtralistprovidera.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $providerid;global $providername;global $descr; global $pic;
		global $speciality; global $address; global	$country; global $provincy; global $city; global $postalcode;
		global $hp; global $phone; global $fax; global $website; global $email;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		if ($providerid<>"" or $providername<>"" or $descr<>""){
			$query="INSERT INTO `tbtraprovidera` (`providerid`, `providername`,`pic`,`speciality`,`address`,
			`country`,`propincy`,`city`,`postalcode`,`hp`,`phone`,`fax`,`email`,`website`,`descr`, `updated`, `username`) ";
			$query.="VALUES ('$providerid', '$providername', '$pic','$speciality','$address','$country','$provincy','$city',
			'$postalcode','$hp','$phone','$fax','$email','$website','$descr','$now', '$keico_username')";
		}
	}
	
	function deleteROW($id){
		$query="delete from `tbtraprovidera` where `providerid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtraprovidera` where `providerid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Provider</title>
<?php echo $grabber; ?>
<script type='text/javascript' src="js/event_keypress.js"></script>
<script type='text/javascript'>
	function tanyasave(){
  		var a=document.getElementById("providerid").value.replace(" ","");
  		var b=document.getElementById("providername").value.replace(" ","");
  		
		if(a=="" || b==""){
			if(a==""){
				document.getElementById("providerid").setAttribute("style","border-color:#ff0000");
			}
			
			if(b==""){
				document.getElementById("providername").setAttribute("style","border-color:#ff0000");
			}
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2");
	}
</script>
</head>

<body>
<p class="title_top_content">Training Provider</p>
<form method="POST" name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtraprovidera.php&action=change">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="847" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="164" height="27"><strong>Provider ID</strong></td>
        <td colspan="3"><input name="providerid" readonly type="text" id="providerid" size="34" value="<?php echo $providerid;?>">
        <span style="vertical-align:top;color:#F00000">*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Provider Name</strong></td>
        <td width="255"><input name="providername" type="text" id="providername" size="34" value="<?php echo $providername;?>">
        <span style="vertical-align:top;color:#F00000">*</span></td>
        <td width="70" style="padding-top:3px"><strong>HP</strong></td>
        <td width="332" style="padding-top:3px">
          <input name="hp" type="text" id="hp" value="<?php echo $hp;?>" onKeyPress="return NumberOnly(event)">
        </td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Person In Charge</strong></td>
        <td style="padding-top:3px"><input name="pic" type="text" id="pic" size="34" value="<?php echo $pic;?>"></td>
        <td style="padding-top:3px"><strong>Phone</strong></td>
        <td style="padding-top:3px"><input name="phone" type="text" id="phone" value="<?php echo $phone;?>" onKeyPress="return NumberOnly(event)"></td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Speciality</strong></td>
        <td style="padding-top:3px"><input name="speciality" type="text" id="speciality" size="34" value="<?php echo $speciality;?>"></td>
        <td style="padding-top:5px"><strong>Fax</strong></td>
        <td style="padding-top:3px"><input name="fax" type="text" id="fax" value="<?php echo $fax;?>" onKeyPress="return NumberOnly(event)"></td>
      </tr>
      <tr>
        <td valign="top" style="padding-top3px"><strong>Address</strong></td>
        <td style="padding-top:3px"><textarea name="address" cols="21" id="address"><?php echo $address;?></textarea></td>
        <td style="padding-top:3px"><strong>Website</strong></td>
        <td style="padding-top:3px"><input name="website" type="text" id="website" value="<?php echo $website;?>" size="45"></td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:3px"><strong>Country</strong></td>
        <td style="padding-top:3px"><input name="country" type="text" id="country" size="34" value="<?php echo $country;?>"></td>
        <td style="padding-top:3px"><strong>Email</strong></td>
        <td style="padding-top:3px"><input name="email" type="email" id="email" value="<?php echo $email;?>" size="45" ></td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:3px"><strong>Provincy</strong></td>
        <td style="padding-top:3px"><input name="provincy" type="text" id="provincy" size="34" value="<?php echo $provincy;?>"></td>
        <td style="padding-top:3px"><strong>Description</strong></td>
        <td rowspan="3" style="padding-top:3px"><textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:3px"><strong>City</strong></td>
        <td style="padding-top:3px"><input name="city" type="text" id="city" size="34" value="<?php echo $city;?>"></td>
        <td style="padding-top:3px">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Postal Code</strong></td>
        <td style="padding-top:3px"><input name="postalcode" type="text" id="postalcode" size="10" value="<?php echo $postalcode;?>"></td>
        <td style="padding-top:3px">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px">&nbsp;</td>
        <td style="padding-top:3px">&nbsp;</td>
        <td style="padding-top:3px">&nbsp;</td>
        <td style="padding-top:3px">&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistprovidera.php'">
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