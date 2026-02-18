<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Job Vacancy";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbrctlista.php");exit;}
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$requestid=$_POST['requestid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
	
		$datepicker=$_POST['datepicker'];
	
		$hometown=$_POST['hometown'];
		$relid=$_POST['relid'];
		$genderid=$_POST['genderid'];
		$address1=$_POST['address1'];
		$city1=$_POST['city1'];
		$email=$_POST['email'];
		$province1=$_POST['province1'];
		$postcode1=$_POST['postcode1'];
		$address2=$_POST['address2'];
		$city2=$_POST['city2'];
		$province2=$_POST['province2'];
		$postcode2=$_POST['postcode2'];
		$maritalid=$_POST['maritalid'];
		$numofchild=intval($_POST['numofchild']);
		$burdofchild=intval($_POST['burdofchild']);
		$hometelp=$_POST['hometelp'];
		$homehp=$_POST['homehp'];
		$homefax=$_POST['homefax'];
		$weight=floatval($_POST['weight']);
		$height=floatval($_POST['height']);
		$blood=$_POST['blood'];
		$nationality=$_POST['nationality'];
		$ethnic=$_POST['ethnic'];
		$citizenid=$_POST['citizenid'];
		$drvlicenseid=$_POST['drvlicenseid'];
		$blindcolor=$_POST['blindcolor'];
		$positionid=$_POST['positionid'];
		$titleid=$_POST['titleid'];
		$qualify=$_POST['qualify'];
		
		save();
	}else{
		$empid=getMyCookies("empidrct");
		$query="select * from `tbrctpersinfa` where `empid` = '$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$requestid=$r['requestid'];
			$firstname=$r['firstname'];
			$midname=$r['midname'];
			$lastname=$r['lastname'];		
			$datepicker=$r['datepicker'];		
			$hometown=$r['hometown'];
			$relid=$r['relid'];
			$genderid=$r['genderid'];
			$address1=$r['address1'];
			$city1=$r['city1'];
			$email=$r['email'];
			$province1=$r['province1'];
			$postcode1=$r['postcode1'];
			$address2=$r['address2'];
			$city2=$r['city2'];
			$province2=$r['province2'];
			$postcode2=$r['postcode2'];
			$maritalid=$r['maritalid'];
			$numofchild=intval($r['numofchild']);
			$burdofchild=intval($r['burdofchild']);
			$hometelp=$r['hometelp'];
			$homehp=$r['homehp'];
			$homefax=$r['homefax'];
			$weight=floatval($r['weight']);
			$height=floatval($r['height']);
			$blood=$r['blood'];
			$nationality=$r['nationality'];
			$ethnic=$r['ethnic'];
			$citizenid=$r['citizenid'];
			$drvlicenseid=$r['drvlicenseid'];
			$blindcolor=$r['blindcolor'];
			$positionid=$r['positionid'];
			$titleid=$r['titleid'];
			$qualify=$r['qualify'];
		}
	}
	
	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
	}

	$sql="select * from `tbrctplana` where `requestid`='".$requestid."'";
	$exe=sql_query($sql);
	$rexe=sql_fetch_array($exe);
	$titles=@explode("^", $rexe['title_req']);

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2;global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $requestid;global $positionid;
		global $titleid;global $qualify;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $num;
		global $uri;
	
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
	  
		$file_content="";
		$filesave=", ";
	  
		if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				/*$fp = fopen($tmp_name, 'r');
				$file_content = fread($fp, $file_size);
				$file_content = sql_real_escape_string($file_content);
				$filesave=", `imagedir`='$file_content', ";
				$destination="image/picture/applicant/";*/
				$new=$destination . $empid . ".jpg";
				$temp=@move_uploaded_file($tmp_name, $new);
				if($temp) compress_image($new, 80);
			}
		}else{
			$temp=true;	
		}
		

		if($temp):	
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
		
			if (getMyCookies("empidrct")!=""){ 
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					$keyid=getMyCookies("empidrct");
					if(strtolower($keyid) != strtolower($empid)) {
						cekID($empid);
						if($num > 0) {
							echo "<script language='javascript'>alert('Recruit ID has used by another applicant in list..');</script>";
							$msg="Save process fail.. Recruit ID has used by another applicant in list..";
						}else{
							$query="UPDATE `tbrctpersinfa` SET `empid`='$empid', `firstname`='$firstname', `midname`='$midname', 
									`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', 
									`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', 
									`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', 
									`postcode2`='$postcode2', `email`='$email', `maritalid`='$maritalid', `numofchild`='$numofchild', 
									`burdofchild`='$burdofchild', `hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', 
									`weight`='$weight', `height`='$height', `blood`='$blood', `nationality`='$nationality', `ethnic`=
									'$ethnic'".$filesave."`citizenid`='$citizenid', `drvlicenseid`='$drvlicenseid', `blindcolor`=
									'$blindcolor', `requestid`='$requestid', `positionid`='$positionid', `titleid`='$titleid', 
									`qualify`='$qualify' WHERE `empid`='$keyid'";
							$aktif=1;
						}
					}else{
						$query="UPDATE `tbrctpersinfa` SET `empid`='$empid', `firstname`='$firstname', `midname`='$midname', 
								`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', 
								`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', 
								`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', 
								`postcode2`='$postcode2', `email`='$email', `maritalid`='$maritalid', `numofchild`='$numofchild', 
								`burdofchild`='$burdofchild', `hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', 
								`weight`='$weight', `height`='$height', `blood`='$blood', `nationality`='$nationality', `ethnic`=
								'$ethnic'".$filesave."`citizenid`='$citizenid', `drvlicenseid`='$drvlicenseid', `blindcolor`=
								'$blindcolor', `requestid`='$requestid', `positionid`='$positionid', `titleid`='$titleid', 
								`qualify`='$qualify' WHERE `empid`='$keyid'";
						$aktif=1;
					}
				}else{
					$msg="You don't have access to update data..";	
				}
			}else{
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					cekID($empid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Recruit ID has used by another applicant in list..');</script>";
						$msg="Save process fail.. Recruit ID has used by another applicant in list..";
					}else{
						$query="SELECT * FROM `tbrctpersinfa` WHERE `citizenid`='$citizenid'";    
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if(!$r){
							$query="INSERT INTO `tbrctpersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`, 
									`hometown`, `relid`, `genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, 
									`city2`, `province2`, `postcode2`, `imagedir`, `maritalid`, `numofchild`, `burdofchild`, `email`, 
									`hometelp`, `homehp`, `homefax`, `weight`, `height`, `blood`, `nationality`, `ethnic`, `citizenid`, 
									`drvlicenseid`, `blindcolor`, `requestid`, `positionid`, `titleid`, `qualify`) VALUES ('$empid', 
									'$firstname', '$midname', '$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', 
									'$address2', '$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$file_content', 
									'$maritalid', '$numofchild', '$burdofchild', '$email', '$hometelp', '$homehp', '$homefax', '$weight', 
									'$height', '$blood', '$nationality', '$ethnic', '$citizenid', '$drvlicenseid', '$blindcolor', '$requestid', 
									'$positionid', '$titleid', '$qualify')"; 
							$aktif=0;
						}else{
							$msg="Save process fail... This applicant has ever applied for a job...";
							echo "<script language='javascript'>alert('$msg');</script>";
						}
					}
				}else{
					$msg="You don't have access to write data..";	
				}
			}
			
			$hasil=sql_query($query);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
					}else{
						Log_User("Update", $hal, $keyid." => ".$empid);
					}
					
					echo "<script language='javascript'>
							alert('Save process success..'); 
							window.location='".$uri."?menu=tbrctlista.php';
						  </script>";
				}
			}else{
				if(empty($msg)){
					$msg="Save process fail.."; 
					echo "<script language='javascript'>alert('Save process fail..');</script>";
				}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		endif;
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtrctpersinfa` where `empid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}

	if($blindcolor=="c"){$ya1="checked";$ya2="";}else{$ya1="";$ya2="checked";}
  
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 20, date("d"), date("Y")));
?>
<html>
<head>
<title>Recruitment -> Job Vacancy</title>
<?php echo $grabber; ?>
<script language="javascript">	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyadel(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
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
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("citizenid").value;
		var c=document.getElementById("relid").value;
		var d=document.getElementById("genderid").value;
		var e=document.getElementById("address1").value;
		var f=document.getElementById("city1").value;
		var g=document.getElementById("province1").value;
		var h=document.getElementById("postcode1").value;
		var i=document.getElementById("blood").value;
		var j=document.getElementById("nationality").value;
		var k=document.getElementById("maritalid").value;
		var l=document.getElementById("firstname").value;
		var m=document.getElementById("requestid").value;
		var n=document.getElementById("positionid").value;
		var o=document.getElementById("titleid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ||  
		   d.replace(" ","")=="" || e.replace(" ","")=="" || f.replace(" ","")=="" ||
		   g.replace(" ","")=="" || h.replace(" ","")=="" || i.replace(" ","")=="" ||  
		   j.replace(" ","")=="" || k.replace(" ","")=="" || l.replace(" ","")=="" ||
		   m.replace(" ","")=="" || n.replace(" ","")=="" || o.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate('datepicker');
	}
	
	function showDefault(){
		document.getElementById("content").style.visibility="visible";	
		document.getElementById("srcREQ").style.visibility="visible";	
		var likeslide=$(function (){$("#content").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("content").style.visibility="hidden";	
		document.getElementById("srcREQ").style.visibility="visible";	
		var likeslide=$(function (){$("#content").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Job Vacancy</p>
<form method="POST" name="frmRCT" action="<?php echo $uri; ?>?menu=tbrctinfa.php" enctype="multipart/form-data">
<div id="content">
<span style="left:870px; position:absolute">
<table width="120" border="1" cellspacing="0" cellpadding="0">
<tr>
<td height="30" class="title_in_box1">Picture</td>
</tr>
<tr>
<td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=recruitment&id=<?php echo $empid;?>" alt="Images Applicant" title="Images Applicant" width="100" height="125" style="border:#CCC 1px solid" /></td>
</tr>
</table>
</span>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
</tr>
<tr>
<td height="5" colspan="4"></td>
</tr>
<tr>
<td width="154" height="25"><strong>Request ID</strong></td>
<td width="281" ><input name="requestid" type="text" id="requestid" style="background:#FFF; width:131px" value="<?php echo $requestid; ?>" readonly/>
<input type="button" name="search1" id="search1" value=" search " onClick="showFind();">
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td width="163"><strong>Citizen ID</strong></td>
<td><input name="citizenid" type="text" id="citizenid" value="<?php echo $citizenid; ?>" size="34"/>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
</tr>
<tr>
<td width="154" height="25"><strong>Recruit ID</strong></td>
<td width="281" ><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="34"/>
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td width="163"><strong>Position</strong></td>
<td><select name="positionid" id="positionid">
<option value=""></option>
<?php 		
$arrPos=array(1=>"001,Director", "002,General Manager", "002,Manager Representatif", 
				 "003,Manager", "004,Head Department", "005,Supervisor", "006,Staff");
for($i=1;$i<=count($arrPos);$i++){ 
$pos=$arrPos[$i];
$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
echo "<option value='$pos' $ya> $pos</option>";
} 
?>
</select>
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
</tr>
<tr>
<td height="25"><strong>First Name</strong></td>
<td><input name="firstname" type="text" id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34"/>
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td><strong>Title</strong></td>
<td>
<select name="titleid" id="titleid">
        <?php 
		  	$positions=@explode(",", $positionid);
			$position=$positions[1];
			
			if(strtolower($position) == "director" || strtolower($position) == "head division" || strtolower($position) == "head department"){
				echo "<option value='' selected> ===All Branch=== </option>";
			}else{
				for ($i=0;$i<count($titles);$i++){
					$ya=(strtolower($titles[$i]) == strtolower($titleid))?"selected":"";
					echo "<option value='".$titles[$i]."' $ya> ".$titles[$i]."</option>";
				}	
			}
	  	?>
</select>
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
</tr>
<tr>
<td width="154" height="25"><strong>Mid Name</strong></td>
<td><input name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34"/></td>
<td><strong>Image</strong></td>
<td valign="top"><input class="textbox" type="hidden" name="MAX_FILE_SIZE2" value="100000000">
<input class="textbox" type="file" name="image" size="20"></td>
</tr>
<tr>
<td height="25"><strong>Last Name</strong></td>
<td><input name="lastname" type="text" value="<?php echo $lastname; ?>" size="34"/></td>
<td>&nbsp;</td>
<td width="226">&nbsp;</td>
</tr>
<tr>
<td height="15" colspan="4"></td>
</tr>
<tr>
<td colspan="4"> 
<table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
<tr>
<td bgcolor="#F3F3F3" height="30" colspan="4" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Personal Information 1</td>
</tr>
<tr>
<td height="5" colspan="4"></td>
</tr>
<tr>
<td width="152" height="27"><strong>Home Town</strong></td>
<td width="282"><input name="hometown" type="text" value="<?php echo $hometown; ?>" size="34"/></td>
<td width="175" height="27"><strong>Drive License</strong></td>
<td width="212"><select name="drvlicenseid">
<option value=""> -</option>
<?php
$arrdrive=array(1=>"A","B1","B2","C");
for ($i=1;$i<=count($arrdrive);$i++){
$ya=($arrdrive[$i]==$drvlicenseid)?"selected":"";
echo "<option value='".$arrdrive[$i]."' $ya> ".$arrdrive[$i]."</option>";
}
?>
</select>
</td>
</tr>
<tr>
<td height="27"><strong>Birthday</strong></td>
<td width="282"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'></td>
<td height="27"><strong>Marital Status</strong></td>
<td width="212"><select name="maritalid" id="maritalid">
<option value=""></option>
<?php
$arrmarit=array(1=>"1,Single","2,Married");
for ($i=1;$i<=count($arrmarit);$i++){
$ya=($arrmarit[$i]==$maritalid)?"selected":"";
echo "<option value='".$arrmarit[$i]."' $ya>".$arrmarit[$i]."</option>";
}
?>
</select>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
</tr>
<tr>
<td height="27"><strong>Gender</strong></td>
<td width="282"><select name="genderid" id="genderid">
<option value=""></option>
<?php
$arrgen=array(1=>"1,Male","2,Female");
for ($i=1;$i<=count($arrgen);$i++){
$ya=($arrgen[$i]==$genderid)?"selected":"";
echo "<option $ya>".$arrgen[$i]."</option>";
}
?>
</select>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td height="27"><strong>Num Of Child</strong></td>
<td height="27"><input name="numofchild" type="text" value="<?php echo $numofchild; ?>" size="5" maxlength="2" style="text-align:right"/></td>
</tr>
<tr>
<td height="27"><strong>Religion</strong></td>
<td width="282"><select name="relid" id="relid">
<option value=""></option>
<?php
$arrrel=array(1=>"1,Islam","2,Kristen","3,Khatolik","4,Hindu","5,Budha");
for ($i=1;$i<=count($arrrel);$i++){
$ya=($arrrel[$i]==$relid)?"selected":"";
echo "<option value='".$arrrel[$i]."' $ya>".$arrrel[$i]."</option>";
}
?>
</select>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td height="27"><strong>Burd Of Child</strong></td>
<td height="27"><input name="burdofchild" type="text" value="<?php echo $burdofchild; ?>" size="5" maxlength="2" style="text-align:right"/></td>
</tr>
<tr>
<td height="27"><strong>Weight</strong></td>
<td width="282"><input name="weight" type="text" value="<?php echo $weight; ?>" size="5" style="text-align:right"/>
kg
</td>
<td height="27"><strong>Color Blindness</strong></td>
<td height="27"><input type="radio" name="blindcolor" id="blindcolor" value="c" <?php echo $ya1;?>>
&nbsp;&nbsp;&nbsp;Yes&nbsp;&nbsp;
<input type="radio" name="blindcolor" id="blindcolor" value="u" <?php echo $ya2;?>>
&nbsp;&nbsp;&nbsp;No
</td>
</tr>
<tr>
<td height="27"><strong>Height</strong></td>
<td width="282"><input name="height" type="text" value="<?php echo $height; ?>" size="5" style="text-align:right"/>
cm
</td>
<td height="27"><strong>EMail</strong></td>
<td width="212" height="27"><input name="email2" type="text" id="email" onKeyPress="return EmailValue(event)" value="<?php echo $email; ?>" size="34" maxlength="50"/></td>
</tr>
<tr>
<td height="27"><strong>Blood</strong></td>
<td width="282">
<select name="blood" id="blood">
<option value=""></option>
<?php
$arrblood=array(1=>"-","A","B","AB","O");
for ($i=1;$i<=count($arrblood);$i++){
$ya=($arrblood[$i]==$blood)?"selected":"";
echo "<option value='".$arrblood[$i]."' $ya>".$arrblood[$i]."</option>";
}
?>
</select>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
<td height="27"><strong>Home HP</strong></td>
<td height="27"><input name="hometelp" type="text" value="<?php echo $hometelp; ?>" size="34"/></td>
</tr>
<tr>
<td height="27"><strong>Nationality</strong></td>
<td width="282"><input name="nationality" type="text" id="nationality" value="<?php echo $nationality; ?>" size="34"/>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
<td height="27"><strong>Home Telp</strong></td>
<td height="27"><input name="homehp" type="text" value="<?php echo $homehp; ?>" size="34"/></td>
</tr>
<tr>
<td height="27"><strong>Ethnic</strong></td>
<td width="282"><input name="ethnic" type="text" value="<?php echo $ethnic; ?>" size="34"/></td>
<td height="27"><strong>Home Fax</strong></td>
<td height="27"><input name="homefax" type="text" value="<?php echo $homefax; ?>" size="34"/></td>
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
<td colspan="4"> 
<table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
<tr>
<td bgcolor="#F3F3F3" height="30" colspan="4" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Personal Information 2</td>
</tr>
<tr>
<td height="10" colspan="4"></td>
</tr>
<tr>
<td width="148" height="27" valign="top"><strong>Permanent Address</strong></td>
<td height="27" colspan="5">
<textarea name="address1" id="address1" cols="25" rows="3" style="width:97%"><?php echo $address1; ?></textarea>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
<td width="444">
<input type="text" name="city1" id="city1" value="<?php echo $city1; ?>"/>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
<td width="182">&nbsp;</td>
<td width="47" height="27">&nbsp;</td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
<td width="444">
<input type="text" name="province1" id="province1" value="<?php echo $province1; ?>"/>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
<td width="182">&nbsp;</td>
<td height="27">&nbsp;</td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
<td width="444">
<input type="text" name="postcode1" id="postcode1" value="<?php echo $postcode1; ?>"/>
<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
</td>
<td>&nbsp;</td>
<td height="27">&nbsp;</td>
</tr>
<tr>
<td height="25" colspan="4"></td>
</tr>
<tr>
<td height="27" valign="top"><strong>Current Address</strong></td>
<td height="27" colspan="3"><textarea name="address2" id="address2" cols="25" rows="3" style="width:97%"><?php echo $address2; ?></textarea></td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
<td width="444"><input type="text" name="city2" value="<?php echo $city2; ?>"/></td>
<td width="182">&nbsp;</td>
<td height="27">&nbsp;</td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
<td width="444"><input type="text" name="province2" value="<?php echo $province2; ?>"/></td>
<td width="182">&nbsp;</td>
<td height="27">&nbsp;</td>
</tr>
<tr>
<td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
<td><input type="text" name="postcode2" value="<?php echo $postcode2; ?>"/></td>
<td width="182">&nbsp;</td>
<td height="27">&nbsp;</td>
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
<td colspan="4"><table width="823" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
<tr>
<td bgcolor="#F3F3F3" height="30" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Qualification</td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td height="27"><textarea name="qualify" id="qualify" cols="76" rows="5" style="width:100%"><?php echo $qualify;?></textarea></td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</td>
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
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" class="title_in_box2">Control Form</td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
<input type="submit" name="reload" class="button_other" value="Reload">
<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbrctlista.php'">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
&nbsp;&nbsp;&nbsp;* = Require</span>
</td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div>
</div>  
<?php printListPlanRCT("frmRCT");?>  
</form>
</body>
</html>
