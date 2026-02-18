<?php
	include "function_file/function_getsys.php";
	require_once('class.upload.php');
	getSystem();
	
	$valuemenu="tbtlistcompanya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Organization Company";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistcompanya.php");exit();}
	$comp_id=$_GET['comp'];
	if(empty($comp_id))$comp_id=getMyCookies("companyidatts");
	$companyid=$comp_id;	
	
	$query_cek="select * from `hr_atts`.`tbtcompanyidsetting` where '$now' between `datefr` and `datetl`  order by datefr desc ";
	
	
	$exec_cek=sql_query($query_cek);
	$ono=sql_fetch_array($exec_cek);
	if($ono){
		if(strtolower($ono['type'])=='manual'){
			$read="";
		}else {
			$read="ReadOnly";
		}
	}else {
		$read="";
	}
	 
	if($_POST["save"] || $_GET['action']=='change') {
		$comp_id=$_POST['comp_id'];
		$npwp=$_POST['npwp'];
		
		$levels=$_POST['levels'];
		
		$branchfr=$_POST['branchfr'];
		$branchfrid=$_POST['branchfrid'];
		$companyname=$_POST['companyname'];
		$address1=$_POST['address1'];
		$address2=$_POST['address2'];
		$city=$_POST['city'];
		$citycode=$_POST['citycode'];
		$postcode=$_POST['postcode'];
		$province=$_POST['province'];
		$fax=$_POST['fax'];
		$telp=$_POST['telp'];
		$homepage=$_POST['homepage'];
		$email=$_POST['email'];
		$country=$_POST['country'];
		$countrycode=$_POST['countrycode'];
		$rpthide=/*$_POST['rpthide']*/"1, No";
		if(empty($comp_id)){
			$query="select * from `hr_atts`.`tbtcompanyidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
			
			$exec_cek=sql_query($query);
			$ketemu=sql_fetch_array($exec_cek);
			if($ketemu){
				if(strtolower($ketemu['type'])=='auto'){
					if(strtolower($ketemu['based'])=='auto increment'){
						$length=strlen(trim($ketemu['desc']));
						$query_select="select count(companyid) as total from `hr_atts`.`tbtcompanya` where length(companyid)='$length'";
						//echo $query_select."</br>";
						$query_cek=sql_query($query_select);
						$find=sql_fetch_array($query_cek);
							if($find['total'] > 0){
								$nomor=$find['total'] + 1;
							}else {
								$nomor=1;
							}
						$id=sprintf("%0".$length."d",$nomor);
					}else {
						$comp_name=explode(",",$companyname);
						$comp=explode(".",$comp_name[1]);
						$arrComp=explode(" ",$comp[1]);
						$id="";
						for($k=0;$k<=count($arrComp);$k++){
							if(!empty($arrComp[$k])){
								$id=strtoupper(substr($arrComp[$k],0,1));
							}
						}
					}
					$companyid=$id;
					
				}else {
					$companyid=$_POST['companyid'];
				}
			}else {
				$companyid=$_POST['companyid'];
			}
		}else {
			$companyid=$_POST['companyid'];
		}
		if($_POST['save']){
			
			save();
		}
	}else if(!empty($comp_id)){		
		
		$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya` WHERE `companyid`='$comp_id'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$companyid=$data['companyid'];
			$npwp=$data['npwp'];
			$levels=$data['levels'];
			$branchfr=$data['branchfr'];
			$branchfrid=$data['branchfrid'];
			$companyname=$data['companyname'];
			$address1=$data['address1'];
			$address2=$data['address2'];
			$city=$data['city'];
			$citycode=$data['citycode'];
			$postcode=$data['postcode'];
			$province=$data['province'];
			$telp=$data['telp'];
			$fax=$data['fax'];
			$homepage=$data['homepage'];
			$email=$data['email'];
			$country=$data['country'];
			$countrycode=$data['countrycode'];
			$rpthide=$data['rpthide'];
		}		
	}	
	
	function save() {
		global $keico_username;global $now;global $msg;global $companyid;global $npwp;global $levels;global $branchfr;
		global $branchfrid;global $companyname;global $address1;global $address2;global $city;global $citycode;
		global $postcode;global $province;global $fax;global $telp;global $homepage;global $email;global $country;
		global $countrycode;global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $file_content;global $num;global $query;global $keyname;global $file_name; global $uri;
	
		$file_name = $_FILES['logo']['name'];
		$tmp_name  = $_FILES['logo']['tmp_name'];
		$file_size = $_FILES['logo']['size'];
		$file_type = $_FILES['logo']['type'];
		  
		$file_content="";
		$filesave=", ";
		$destination="image/logo/";
	  
		if (!empty($file_name)){
			if($file_type=="image/jpeg" || $file_type=="image/gif" || $file_type=="image/png"){
				/*$fp = fopen($tmp_name, 'r');
				$file_content = fread($fp, $file_size);
				$file_content = mysql_real_escape_string($file_content);*/
				if($file_type=="image/jpeg") $typefile=".jpg";
				if($file_type=="image/gif") $typefile=".gif";
				if($file_type=="image/png") $typefile=".png";				
				
				$new=$destination . $companyid . $typefile;
				$temp=@move_uploaded_file($tmp_name, $new);
				if($temp) compress_image($new, 80);
			}
		} else {
			$temp=true;	
			$query="SELECT * FROM `hr_atts`.`tbtcompanya` WHERE `companyid` = '" . getMyCookies("companyidatts") . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$new=$r["imagedir"];
		}
		
		if($temp):
			$file_content=$new;
		
			if (getMyCookies("companyidatts")!=""){ 			
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
			
				if ($authorized==1){
					$keyid=getMyCookies("companyidatts");
					if(strtolower($keyid) != strtolower($companyid)) {
						cekID($companyid);
						if($num > 0) {
							echo "<script language='javascript'>alert('Company ID has used by another company in list..');</script>";
							$msg="Save process fail.. Company ID has used by another company in list..";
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
					cekID($companyid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Company ID has used by another company in list..');</script>";
						$msg="Save process fail.. Company ID has used by another company in list..";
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
			if ($hasil){ 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $companyid);
					}else{
						Log_User("Update", $hal, getMyCookies("companyidatts")." => ".$companyid);
						
						$query="select * from `hr_sec`.`tbseccompaccessa` where `sectionid` = '$keyid' and `sectionname` = '$keyname'";					
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if($r){
							$query="update `hr_sec`.`tbseccompaccessa` set `sectionid` = '$companyid', `sectionname` = '$companyname' ";
							$query.="where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
							sql_query($query);
						}
						
						$query="select * from `hr_emp`.`tbempinfa` where `companyid` = '$keyid,$keyname'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if($r){
							$query="update `hr_emp`.`tbempinfa` set `companyid` = '".$companyid.",".$companyname."' ";
							$query.="where `companyid` = '$keyid,$keyname'";
							sql_query($query);
						}
						
						$query="select * from `hr_atts`.`tbtdivisiona` where `branchfrid` = '$keyid,$keyname'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if($r){
							$query="update `hr_atts`.`tbtdivisiona` set `branchfrid` = '".$companyid.",".$companyname."' ";
							$query.="where `branchfrid` = '$keyid,$keyname'";
							sql_query($query);
						}
						
						$query="select * from `hr_atts`.`tbtvisimisia` where `companyid` = '$keyid,$keyname'";
						
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if($r){
							$query="update `hr_atts`.`tbtvisimisia` set `companyid` = '".$companyid.",".$companyname."' ";
							$query.="where `companyid` = '$keyid,$keyname'";
							
							sql_query($query);
						}
					}				
					
					if($keyid != $companyid){
						Log_User("Update", "Change ID Company", $keyid." To ".$companyid);
						
						$query="SELECT * FROM `hr_atts`.`tbtcompanya` WHERE `companyid` = '{$companyid}'";
						$mysql=sql_query($query);  
						$r=sql_fetch_array($mysql); 
						if(!empty($r["imagedir"])):
							$types=explode(".", $r["imagedir"]);
							$type="." . $types[count($types)];
													
							if(@file_exists($r["imagedir"]))
								@rename($r["imagedir"], $destination . $companyid . $type);
							
							$query="UPDATE `hr_emp`.`tbempinfa` SET `imagedir` = '". $destination . $empid . $type . " WHERE `companyid` = '{$companyid}'";
							sql_query($query);  
						endif;
					}
				
					echo "<script language='javascript'>alert('Save process success..'); window.location='organization.php?menu=tbtlistcompanya.php';</script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		endif;
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $companyid;global $npwp;global $levels;global $branchfr;
		global $branchfrid;global $companyname;global $address1;global $address2;global $city;global $citycode;
		global $postcode;global $province;global $fax;global $telp;global $homepage;global $email;global $country;
		global $countrycode;global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $file_content;
		
		$query="INSERT INTO `hr_atts`.`tbtcompanya` (`companyid`, `npwp`, `levels`, `branchfr`, `branchfrid`, ";
		
		
		$query.="`companyname`, `address1`, `address2`, `city`, `citycode`, `postcode`, `province`, `telp`, `fax`, ";
		
		
		$query.="`homepage`, `email`, `country`, `countrycode`, `imagedir`, `rpthide`, `updated`, `username`) VALUES ";
		
		
		$query.="('$companyid', '$npwp', '$levels', '$branchfr', '$branchfrid', '$companyname', '$address1', '$address2', ";
		
		
		$query.="'$city', '$citycode', '$postcode', '$province', '$telp', '$fax', '$homepage', '$email', '$country', ";
		
		
		$query.="'$countrycode', '$file_content', '$rpthide', '$now', '$keico_username')";
	
		
		
	}
	
	function deleteROW($id){		
		$query="delete from `hr_atts`.`tbtcompanya` where `companyid` = '$id'";
		
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_atts`.`tbtcompanya` where `companyid` = '$id'";
		
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<HEAD>
<title>Tabel -> Company</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">	
	function tanyadel(){
		var frm=document.forms["frmTable"];
		var companyid=frm.companyid.value.replace(" ","");
		if (companyid!=""){
			if(confirm("Do yo want delete data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("companyid").value;	
		var b=document.getElementById("companyname").value;		
		var c=document.getElementById("branchfr").value;
		var d=document.getElementById("levels").value;
		var e=document.getElementById("address1").value;
		var f=document.getElementById("country").value;
		var g=document.getElementById("countrycode").value;
		var h=document.getElementById("city").value;
		var i=document.getElementById("citycode").value;
		var j=document.getElementById("postcode").value;
		var k=document.getElementById("province").value;
		var l=document.getElementById("npwp").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" ||
		   e.replace(" ","")=="" || f.replace(" ","")=="" || g.replace(" ","")=="" || h.replace(" ","")=="" ||
		   i.replace(" ","")=="" || j.replace(" ","")=="" || k.replace(" ","")=="" || l.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
        <link href="uploadify/default.css" rel="stylesheet" type="text/css" />
  		<link href="uploadify/uploadify.css" rel="stylesheet" type="text/css" />
  		<link rel="stylesheet" href="jcrop/jquery.Jcrop.css" type="text/css" />
		<link rel="stylesheet" href="jcrop/demos.css" type="text/css" />
		<script type="text/javascript" language="javascript" src="jquery-1.3.2.js"></script>
  		<script type="text/javascript" src="uploadify/swfobject.js"></script>		
		<style>
			.content{
				background-color:#fff;
				width:80%;
				height:600px;
				margin:20px auto;
				padding:20px;
			}
			.preview_container{
				width:100px;
				height:100px;
				overflow:hidden;
				margin-bottom:5px;
			}
			.left{
				width:250px;
				float:left;
			}
			.right{
			
				float:right;
			}
		</style>

</HEAD>

<body id="content">
<p class="title_top_content">Company</p>
<form id="cropattrform" action="<?php echo $uri; ?>?menu=tbtcompanya.php&action=change" method="POST" enctype="multipart/form-data" name="frmTable" onSubmit="return checkCoords();">
  <div id='container' style="margin-top:20px; margin-top:20px;">
  <table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9;">
  <tr>
  <td>
     <div class="left">
        <div id="preview_container" class="preview_container">
            <img id="preview" src="'photos/picture_temp.jpg'.'?'.time();"></img>
        </div>					
        <input type="file" name="uploadify" id="uploadify" />
        <div style="display:none;">
            <div id="fileQueue">adadadad</div>
        </div>
    </div>	
	<div id="muncul" style="display:none; width:100%; height:500px; background:#FFF;">
            <div id="image_container" style="display:none; background:#666; width:100%;">
            </div>	
                <input type="text" id="x" name="x" />
                <input type="text" id="y" name="y" />
                <input type="text" id="w" name="w" />
                <input type="text" id="h" name="h" />
                <input type="text" id="tempfile" name="tempfile" />
                <input type="hidden" class="jq_step" id="step" name="step" value="process" />
        </div>    
        </div>
	</td>
  </tr>
</table>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Company Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Company ID</strong></td>
        <td width="289"><input name="companyid" type="text" id="companyid" value="<?php echo $companyid; ?>" size="15" <?php echo $read;?>/>
        <input type="hidden" name="comp_id" id="comp_id" value="<?php echo $comp_id;?>">
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        <td width="151"><strong>Company Level</strong></td>
        <td width="258"><select name="levels" id="levels" onChange="frmTable.submit();">
          <option value="">===Select One===</option>
          <option value="1,Group" <?php if ($levels=="1,Group") { echo "selected"; } ?> >1,Group</option>
          <option value="2,Company" <?php if ($levels=="2,Company") { echo "selected"; } ?> >2,Company</option>
          <option value="3,Branch" <?php if ($levels=="3,Branch") { echo "selected"; } ?> >3,Branch</option>
          <option value="4,Outlet" <?php if ($levels=="4,Outlet") { echo "selected"; } ?> >4,Outlet</option>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Company Name</strong></td>
        <td><input name="companyname" id="companyname" type="text" value="<?php echo $companyname; ?>" size="35" />
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        <td><strong>NPWP</strong></td>
        <td><input name="npwp" type="text" id="npwp" value="<?php echo $npwp; ?>" size="35" maxlength="50" />
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Branch From</strong></td>
        <td>
        <select name="branchfr" id="branchfr">
        <option value="1,Top Level">1,Top Level</option>
        </select><input type="hidden" value="<?php echo $branchfrid;?>" />
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        <td><strong>Images</strong></td>
        <td><span style="line-height:25px">
          <input type="file" name="logo" id="logo">
        </span></td>
      </tr>
      <tr>
        <td height="10" colspan="4"></td>
      </tr>
      <tr>
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Address Information</td>
        </tr>
        <tr>
          <td height="10" colspan="4"></td>
        </tr>
        <tr>
          <td width="124" height="27" valign="top"><strong>Address 1</strong></td>
          <td width="293"><textarea name="address1" id="address1" cols="26"><?php echo $address1; ?></textarea>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td valign="top"><strong>Address 2</strong></td>
          <td><textarea name="address2" cols="26"><?php echo $address2; ?></textarea></td>
        </tr>
        <tr>
          <td height="27"><strong>Country</strong></td>
          <td><input type="text" name="country" id="country" value="<?php echo $country; ?>" size="35" onKeyPress="return StringOnly(event)" />
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td><strong>Country Code</strong></td>
          <td width="233"><input type="text" name="countrycode" value="<?php echo $countrycode; ?>" id="countrycode" size="8" />
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>City</strong></td>
          <td><input name="city" type="text" id="city" value="<?php echo $city; ?>" size="35" onKeyPress="return StringOnly(event)" />
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td width="171"><strong>City Code</strong></td>
          <td width="233"><input name="citycode" type="text" id="citycode" value="<?php echo $citycode; ?>" size="8"/>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Province</strong></td>
          <td><input name="province" type="text" id="province" value="<?php echo $province; ?>" size="35" onKeyPress="return StringOnly(event)"/>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td width="171"><strong>Post Code</strong></td>
          <td><input name="postcode" type="text" id="postcode" value="<?php echo $postcode; ?>" size="8"/>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
      </table>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Other Information</td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td width="123" height="27"><strong>Telp</strong></td>
          <td width="293"><input type="text" name="telp" value="<?php echo $telp; ?>"size="25" /></td>
          <td width="164"><strong>Home Pages</strong></td>
          <td width="241"><input type="text" name="homepage" value="<?php echo $homepage; ?>" size="35" /></td>
          </tr>
        <tr>
          <td height="27"><strong>Fax</strong></td>
          <td><input type="text" name="fax" value="<?php echo $fax; ?>"size="25" /></td>
          <td><strong>EMail</strong></td>
          <td><input type="email" name="email" value="<?php echo $email; ?>" size="35" /></td>
          </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
      </table>
        </td>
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
          <td height="30" class="title_in_box2">Control Form</td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="Save" class="button_add" onClick="return tanyasave()">
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistcompanya.php'" class="button_delete">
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
</div>
</form>

<script type="text/javascript" src="uploadify/jquery.uploadify.v2.1.0.min.js"></script>
  		<script src="jcrop/jquery.Jcrop.min.js"></script>
  		<script type="text/javascript">
	  		$(function() {
				$("#uploadify").uploadify({
					'uploader'       : 'uploadify/uploadify.swf',
					'script'         : 'upload.php',
					'cancelImg'      : 'uploadify/cancel.png',
					'folder'         : 'photos',
					'queueID'        : 'fileQueue',
					'auto'           : true,
					'buttonText'     : 'upload',
					'queueSizeLimit' : 1,
					'multi'          : false,
					'fileDesc'		 : 'jpg',
					'fileExt'		 : '*.jpg',
					'sizeLimit'      : '819200',//max size bytes - 800kb
					'onComplete'  	 : function(event,queueID,fileObj,response,data) {
											
											$('#uploadifyUploader').remove();
											var dataresponse = eval('(' + response + ')');
											
											if(dataresponse.result == '1'){
												var filenametmp = (dataresponse.file).substring(0,(dataresponse.file).lastIndexOf("?"));		
												$('#tempfile').val(filenametmp);
												
												var img = new Image();
									        	$(img).load(function () {
										        	$imgpos.width  = dataresponse.imagewidth;
										            $imgpos.height = dataresponse.imageheight;
													$("#cropbox").remove();
										        	$(".jcrop-holder").remove();
										        	$(this).attr('id','cropbox');
										            $(this).hide();
										            document.getElementById('image_container').style.display="inherit";
													$('#image_container').append(this);
										            
										            $(this).fadeIn().Jcrop({
														onChange: showPreview,
														onSelect: showPreview,
														aspectRatio: 2,
														onSelect: updateCoords,
														setSelect: [ 0, 0, 150, 150 ]
													});
	
										            $("#preview").remove();
										            var _imgprev = $(document.createElement('img')).attr('id','preview').attr('src',dataresponse.file);
										            $('#preview_container').append(_imgprev);
													document.getElementById('muncul').style.display="inherit";

													if(!$('#_crop_bttn').length){		
										            	var _crop_bttn = $(document.createElement('input')).attr('id','_crop_bttn').attr('name','proses').attr('type','submit').val('save');
										            	var _crop_cancel_bttn = $(document.createElement('input')).attr('id','_crop_cancel_bttn').attr('type','submit').val('cancel');
										            	_crop_cancel_bttn.click(function(){$('#cropattrform input.jq_step').val('cancel');});	
														_crop_bttn.click(function(){$('#cropattrform input.jq_step').val('process');});	
										            	$('#cropattrform').append(_crop_bttn).append(_crop_cancel_bttn);
													}
									        	}).attr('src', dataresponse.file);
											}	
											else
												alert('error');
										},				
					'onError'		 : function(){
											alert('error');
									   }
				});
	  		});   
			function updateCoords(c)
			{
				$('#x').val(c.x);
				$('#y').val(c.y);
				$('#w').val(c.w);
				$('#h').val(c.h);
			};
			function checkCoords()
			{
				if (parseInt($('#w').val())){
					return true;
				}	
				$('#x').val(0);
				$('#y').val(0);
				$('#w').val(150);
				$('#h').val(150);
				return true;
			};
			function showPreview(coords)
			{
				if (parseInt(coords.w) > 0)
				{
					var rx = 100 / coords.w;
					var ry = 100 / coords.h;
					$('#preview').css({
						width: Math.round(rx * $imgpos.width) + 'px',
						height: Math.round(ry * $imgpos.height) + 'px',
						marginLeft: '-' + Math.round(rx * coords.x) + 'px',
						marginTop: '-' + Math.round(ry * coords.y) + 'px'
					});
				}
			};	
			$imgpos = {
				    width	: '100',
				    height	: '100'
			};
  		</script>    
</body>
</html>
