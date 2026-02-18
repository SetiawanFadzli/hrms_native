<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Applicant Form";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$uri."?menu=tbrctpersinfa.php"); exit;}
	
	list($usec, $sec) = explode(" ",microtime());
	$usec = (string)$usec;
	$usec = substr ($usec, 3, 4);
	$empid=date("YmdHis").$usec;
	$empid=(getMyCookies("recruitidcookies")!="")?getMyCookies("recruitidcookies"):date("YmdHis").$usec;
	setMyCookies("recruitidcookies", $empid);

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

		$status1=$_POST['status1'];
		$status2=$_POST['status2'];
		$salary=$_POST['salary'];

		save();
	}else{
		//$empid=getMyCookies("empidrct");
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
			
			$status1=$r['status1'];
			$status2=$r['status2'];
			$salary=$r['salary'];

		}
	}
	
	if(strtolower($_GET["action"]) == "findreq"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["reqid"];	
	}

	
	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		
		if($form=="certificate"){
			$a=$_GET["certificate"]; $b=$_GET["year"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctcertificatea` where `empid`='$empid' and `certificate`='$a' and 
					`yearfr`='$b' and `descr`='$c'";
			
			sql_query($query);
		}else if($form=="education"){
			$a=$_GET["education"]; $b=$_GET["date1"]; $c=$_GET["date2"]; $d=$_GET["placee"]; $e=$_GET["school"];
			
			$query="delete from `tbrcteducationa` where `empid`='$empid' and `eduid`='$a' and `datefr`='$b' 
					and `datetl`='$c' and `placee`='$d' and `schooln`='$e'";
			
			sql_query($query);
		}else if($form=="experience"){
			$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
			$query="delete from `tbrctexprhista` where `empid`='$empid' and `company`='$a' and `address`='$b' 
					and `datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
			sql_query($query);
		}else if($form=="family"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			$query="delete from `tbrctfamilya` where `empid`='$empid' and `name_family`='$a' and `status_family`=
					'$b' and `address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="emergency"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			$query="delete from `tbrctemergencya` where `empid`='$empid' and `name_family`='$a' and `status_family`=
					'$b' and `address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="language"){
			$a=$_GET["lang"]; $b=$_GET["autorithy"]; $c=$_GET["passive"]; $d=$_GET["active"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctlanguagea` where `empid`='$empid' and `langid`='$a' and `authority`='$b' and 
					`passiveval`='$c' and `activeval`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="other"){
			$a=$_GET["about"]; $b=$_GET["date"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctothera` where `empid`='$empid' and `about`='$a' and `dateo`='$b' and 
					`descr`='$c'";
			
			sql_query($query);
		}else if($form=="sick"){
			$a=$_GET["sick"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctsicksa` where `empid`='$empid' and `sicks`='$a' and `address`='$b' and 
					`startdate`='$c' and `enddate`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="skill"){
			$a=$_GET["skill"]; $b=$_GET["descr"]; 
			
			$query="delete from `tbrctskillsa` where `empid`='$empid' and `skills`='$a' and `descr`='$b'";
			
			sql_query($query);
		}else if($form=="test"){
			$a=$_GET["test"]; $b=$_GET["date"]; $c=$_GET["iq"]; 
			$d=$_GET["technical"]; $e=$_GET["personality"];
			 $f=$_GET["characteristic"];
			
			$query="delete from `tbrctrecrslta` where `empid`='$empid' and `applayfor`='$a' and `daterecr`='$b' and 
					`iqtest`='$c' and `technicaltest`='$d' and `personality`='$e' and `characteristic`='$f'";
			
			sql_query($query);
		}else if($form=="training"){
			$a=$_GET["topic"]; $b=$_GET["provider"]; $c=$_GET["address"]; $d=$_GET["date1"]; $e=$_GET["date2"];
			
			$query="delete from `tbrcttraininga` where `empid`='$empid' and `topic`='$a' and `provider`='$b' and 
					`address`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}
	}
		
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$positions=$r['positionid'];
		$titles=$r['titleid'];
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";


	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2;global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $requestid;global $positionid;
		global $titleid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $num;
		global $status1;global $status2;global $salary;
	
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
	  
		$file_content="";
		$filesave=", ";
	  
		if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				$fp = fopen($tmp_name, 'r');
				$file_content = fread($fp, $file_size);
				$file_content = sql_real_escape_string($file_content);
				$filesave=", `imagedir`='$file_content', ";
			}
		}
		

		$query="select * from `tbrctpersinfa` where `empid` = '$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
				$query="UPDATE `tbrctpersinfa` SET `empid`='$empid', `firstname`='$firstname', `midname`='$midname', 
						`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', 
						`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', 
						`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', 
						`postcode2`='$postcode2', `email`='$email', `maritalid`='$maritalid', `numofchild`='$numofchild', 
						`burdofchild`='$burdofchild', `hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', 
						`weight`='$weight', `height`='$height', `blood`='$blood', `nationality`='$nationality', `ethnic`=
						'$ethnic'".$filesave."`citizenid`='$citizenid', `drvlicenseid`='$drvlicenseid', `blindcolor`=
						'$blindcolor', `requestid`='$requestid', `positionid`='$positionid', `titleid`='$titleid', 
						`status1`='$status1', `status2`='$status2', `salary`='$salary' WHERE `empid`='$empid'";
		}else{
				$query="INSERT INTO `tbrctpersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`, `hometown`, 
						`relid`, `genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, `city2`, `province2`, 
						`postcode2`, `imagedir`, `maritalid`, `numofchild`, `burdofchild`, `email`, `hometelp`, `homehp`, 
						`homefax`, `weight`, `height`, `blood`, `nationality`, `ethnic`, `citizenid`, `drvlicenseid`, 
						`blindcolor`, `requestid`, `positionid`, `titleid`, `status1`, `status2`, `salary`) VALUES ('$empid', 
						'$firstname', '$midname', '$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', 
						'$address2', '$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$file_content', 
						'$maritalid', '$numofchild', '$burdofchild', '$email', '$hometelp', '$homehp', '$homefax', '$weight', 
						'$height', '$blood', '$nationality', '$ethnic', '$citizenid', '$drvlicenseid', '$blindcolor', '$requestid', 
						'$positionid', '$titleid', '$status1', '$status2', '$salary')"; 
		}

		$hasil=sql_query($query);
		//echo $query;
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $keyid." => ".$empid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); </script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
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
<title>Recruitment -> Applicant Information</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});

	function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'family'){linkPage='tbrctfamilya.php';}else if(varPage == 'education'){linkPage='tbrcteducationa.php';}else if(varPage == 'training'){linkPage='tbrcttraininga.php';}else if(varPage == 'certificate'){linkPage='tbrctcertificatea.php';}else if(varPage == 'language'){linkPage='tbrctlanguagea.php';}else if(varPage == 'skill'){linkPage='tbrctskilla.php';}else if(varPage == 'experience'){linkPage='tbrctexprhista.php';}else if(varPage == 'sick'){linkPage='tbrctsicka.php';}else if(varPage == 'test'){linkPage='tbrctrslta.php';}else if(varPage == 'other'){linkPage='tbrctothera.php';}else if(varPage == 'emergency'){linkPage='tbrctemergencya.php';}
		
		window.location="<?php echo $uri; ?>?menu=" + linkPage + "&" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='<?php echo $uri; ?>?menu=tbrctpersinfa.php&action=delete&form=' + varPage + "&" + varParam;
		}
	}
	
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

<body>
<p class="title_top_content">Applicant Information</p><form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctpersinfa.php&action=change">
<span style="left:871px; position:absolute; top: 61px;">

<table width="120" border="1" cellspacing="0" cellpadding="0">
  <tr>
  <td height="30" class="title_in_box1">Picture</td>
  </tr>
  <tr>
  <td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=recruitment&id=<?php echo $empid;?>" alt="Images Applicant" title="Images Applicant" width="100" height="125" style="border:#CCC 1px solid" /></td>
  </tr>
</table>
  </span>  
<table width="851" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
  </tr>
  <tr>
    <td height="5" colspan="4"></td>
  </tr>
  <tr>
    <td width="145" height="25"><strong>Recruit ID</strong></td>
    <td width="285" ><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="34"/>
    <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td width="149"><strong>Proposed Position</strong></td>
    <td><select name="positionid" id="positionid">
      <option value=""></option>
      <?php 		
$arrPos=array(1=>"001,Director", "002,General Manager", "002,Manager Representatif", "003,Manager", "004,Head Department", 
				 "005,Supervisor", "006,Staff");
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
    <td width="145" height="25"><strong>First Name</strong></td>
    <td width="285" ><input name="firstname" type="text" id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34"/>
    <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td width="149"><strong>Proposed Title</strong></td>
    <td><select name="titleid" id="titleid">
    <option value=""></option>
        <?php 
		  $query="SELECT * FROM `tbttitlea` ";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$ttl=$r['titleid'].",".$r['titlename'];
			$ya=(strtolower($ttl) == strtolower($titleid))?"selected":"";
		    echo "<option value='$ttl' $ya> $ttl</option>";  
			}
		?>
    </select>
    <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
  </tr>
  <tr>
    <td height="25"><strong>Mid Name</strong></td>
    <td><input name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34"/></td>
    <td><strong>Expected Salary</strong></td>
    <td><input name="salary" type="text" id="salary" value="<?php echo $salary; ?>" size="34"/>
IDR</td>
  </tr>
  <tr>
    <td width="145" height="25"><strong>Last Name</strong></td>
    <td><input name="lastname" type="text" value="<?php echo $lastname; ?>" size="34"/></td>
    <td><strong>Foto Image</strong></td>
    <td valign="top"><input class="textbox" type="hidden" name="MAX_FILE_SIZE2" value="100000000">
      <input class="textbox" type="file" name="image" size="20"></td>
  </tr>
  <tr>
    <td height="25"><strong>Citizen ID</strong></td>
    <td><input name="citizenid" type="text" id="citizenid" value="<?php echo $citizenid; ?>" size="34"/>
    <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td>Document Image</td>
    <td width="270">&nbsp;</td>
  </tr>
  <tr>
    <td height="15" colspan="4"></td>
  </tr>
</table>
<table width="851" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 1</td>
  </tr>
  <tr>
    <td height="5" colspan="4"></td>
  </tr>
  <tr>
    <td width="146" height="27"><strong>Home Town</strong></td>
    <td width="283"><input name="hometown" type="text" value="<?php echo $hometown; ?>" size="34"/></td>
    <td width="151" height="27"><strong>Drive License</strong></td>
    <td width="269"><select name="drvlicenseid">
      <option value=""> -</option>
      <?php
$arrdrive=array(1=>"A","B1","B2","C");
for ($i=1;$i<=count($arrdrive);$i++){
$ya=($arrdrive[$i]==$drvlicenseid)?"selected":"";
echo "<option value='".$arrdrive[$i]."' $ya> ".$arrdrive[$i]."</option>";
}
?>
    </select></td>
  </tr>
  <tr>
    <td height="27"><strong>Birthday</strong></td>
    <td width="283"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
      <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'"></td>
    <td height="27"><strong>Marital Status</strong></td>
    <td width="269"><select name="maritalid" id="maritalid">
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
    <td width="283"><select name="genderid" id="genderid">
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
    <td width="283"><select name="relid" id="relid">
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
    <td width="283"><input name="weight" type="text" value="<?php echo $weight; ?>" size="5" style="text-align:right"/>
      kg </td>
    <td height="27"><strong>Color Blindness</strong></td>
    <td height="27"><input type="radio" name="blindcolor" id="blindcolor" value="c" <?php echo $ya1;?>>
      &nbsp;&nbsp;&nbsp;Yes&nbsp;&nbsp;
      <input type="radio" name="blindcolor" id="blindcolor" value="u" <?php echo $ya2;?>>
      &nbsp;&nbsp;&nbsp;No </td>
  </tr>
  <tr>
    <td height="27"><strong>Height</strong></td>
    <td width="283"><input name="height" type="text" value="<?php echo $height; ?>" size="5" style="text-align:right"/>
      cm </td>
    <td height="27"><strong>EMail</strong></td>
    <td width="269" height="27"><input name="email" type="text" id="email" onKeyPress="return EmailValue(event)" value="<?php echo $email; ?>" size="34" maxlength="50"/></td>
  </tr>
  <tr>
    <td height="27"><strong>Blood</strong></td>
    <td width="283"><select name="blood" id="blood">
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
    <td width="283"><span style="vertical-align:top;color:#F00000">
      <select name="nationality" id="nationality">
        <option value=""></option>
        <?php 
		  $query="select * from `tbtnationa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['nationid'].",".$r['descr'];
			$ya=($comp==$nationality)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
      </select>
      </span>      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td height="27"><strong>Home Telp</strong></td>
    <td height="27"><input name="homehp" type="text" value="<?php echo $homehp; ?>" size="34"/></td>
  </tr>
  <tr>
    <td height="27"><strong>Ethnic</strong></td>
    <td width="283"><span style="vertical-align:top;color:#F00000">
      <select name="ethnic" id="ethnic">
        <option value=""></option>
        <?php 
		  $query="select * from `tbtethnica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['ethnicid'].",".$r['descr'];
			$ya=($comp==$ethnic)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
      </select>
    </span></td>
    <td height="27"><strong>Home Fax</strong></td>
    <td height="27"><input name="homefax" type="text" value="<?php echo $homefax; ?>" size="34"/></td>
  </tr>
  <tr>
    <td height="5" colspan="4"></td>
  </tr>
</table>
<table width="851" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
  <tr>
    <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 2</td>
  </tr>
  <tr>
    <td height="10" colspan="4"></td>
  </tr>
  <tr>
    <td width="147" height="27" valign="top"><strong>Permanent Address</strong></td>
    <td height="27" colspan="5"><textarea name="address1" id="address1" cols="25" rows="3" style="width:97%"><?php echo $address1; ?></textarea>
      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
  </tr>
  <tr>
    <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
    <td width="281"><input type="text" name="city1" id="city1" value="<?php echo $city1; ?>"/>
      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td width="152">Status</td>
    <td width="269" height="27"><select name="status1" id="status1">
      <option value=""></option>
      <?php
$arrgen=array(1=>"1,Own","2,Parent","2,Contract","2,Board");
for ($i=1;$i<=count($arrgen);$i++){
$ya=($arrgen[$i]==$status1)?"selected":"";
echo "<option $ya>".$arrgen[$i]."</option>";
}
?>
    </select></td>
  </tr>
  <tr>
    <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
    <td width="281"><input type="text" name="province1" id="province1" value="<?php echo $province1; ?>"/>
      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    <td width="152">&nbsp;</td>
    <td height="27">&nbsp;</td>
  </tr>
  <tr>
    <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
    <td width="281"><input type="text" name="postcode1" id="postcode1" value="<?php echo $postcode1; ?>"/>
      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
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
    <td width="281"><input type="text" name="city2" value="<?php echo $city2; ?>"/></td>
    <td width="152">Status</td>
    <td height="27"><select name="status2" id="status2">
      <option value=""></option>
      <?php
$arrgen=array(1=>"1,Own","2,Parent","2,Contract","2,Board");
for ($i=1;$i<=count($arrgen);$i++){
$ya=($arrgen[$i]==$status2)?"selected":"";
echo "<option $ya>".$arrgen[$i]."</option>";
}
?>
    </select></td>
  </tr>
  <tr>
    <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
    <td width="281"><input type="text" name="province2" value="<?php echo $province2; ?>"/></td>
    <td width="152">&nbsp;</td>
    <td height="27">&nbsp;</td>
  </tr>
  <tr>
    <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
    <td><input type="text" name="postcode2" value="<?php echo $postcode2; ?>"/></td>
    <td width="152">&nbsp;</td>
    <td height="27">&nbsp;</td>
  </tr>
  <tr>
    <td height="27" colspan="4"><span style="color:#F00000;font-weight:bold">* = Require</span></td>
  </tr>
  <tr>
    <td height="5" colspan="4"></td>
  </tr>
</table>
<table width="852" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="844" height="30" class="title_in_box2">Control Form</td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td><p>
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="submit" name="reload" value="Reload">
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbrctpersinfa.php'">
      <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br />
      </p>
      <p><span style="color:#F00000;font-weight:bold">PLEASE CLICK &quot;SAVE&quot; TO CONTINUE NEXT LOG DATA ENTRY</p>
      <p>&nbsp;</p></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctpersinfa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Emergency Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'emergency')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EMERGENCY</span></a><br /><br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="18%" height="25"><strong>Name</strong></td>
              <td width="12%"><strong>Status</strong></td>
              <td width="38%"><strong>Address</strong></td>
              <td width="23%"><strong>No. Telp</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctemergencya` where `empid` = '$empid' order by `name_family` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'emergency')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'emergency')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Family Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><a href="javascript:void();" onClick="gotoLink('', 'family')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD FAMILY</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="18%" height="25"><strong>Name</strong></td>
              <td width="12%"><strong>Status</strong></td>
              <td width="38%"><strong>Address</strong></td>
              <td width="23%"><strong>No. Telp</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctfamilya` where `empid` = '$empid' order by `name_family` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t8" id="t15" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"></td>
              <td style="padding:0"><input type="text" name="t8" id="t16" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"></td>
              <td style="padding:0"><input type="text" name="t8" id="t17" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
              <td style="padding:0"><input type="text" name="t8" id="t18" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"></td>
              <td align="center" style="padding:0"><a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a> &nbsp; <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a></td>
            </tr>
            <?php
			}
		  ?>
          </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Education Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'education')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EDUCATION</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="10%" height="25"><strong>Education</strong></td>
              <td width="22%"><strong>Date</strong></td>
              <td width="28%"><strong>Place</strong></td>
              <td width="30%"><strong>Institute</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrcteducationa` where `empid` = '$empid' order by `eduid` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$edu=@explode(",", $r['eduid']);
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $edu[0];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['placee'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['schooln'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Training Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'training')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRAINING</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="23%" height="25"><strong>Topic</strong></td>
              <td width="21%"><strong>Provider</strong></td>
              <td width="26%"><strong>Address</strong></td>
              <td width="20%"><strong>Date</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrcttraininga` where `empid` = '$empid' order by `topic` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td width="18%" height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['topic'];?>"></td>
              <td width="12%" style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['provider'];?>"></td>
              <td width="38%" style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
              <td width="23%" style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
              <td width="9%" align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Certificate Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'certificate')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD CERTIFICATE</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
            <tr bgcolor="#F3F3F3">
                <td width="28%" height="25"><strong>Certificate</strong></td>
                <td width="6%"><strong>Year</strong></td>
                <td width="56%"><strong>Description</strong></td>
                <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctcertificatea` where `empid` = '$empid' order by `certificate` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td width="18%" height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['certificate'];?>"></td>
              <td width="12%" style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['yearfr'];?>"></td>
              <td width="38%" style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <td width="9%" align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Language Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'language')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD LANGUAGE</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="18%" height="25"><strong>Language</strong></td>
              <td width="12%"><strong>Authority</strong></td>
              <td width="8%"><strong>Passive</strong></td>
              <td width="8%"><strong>Active</strong></td>
              <td width="45%"><strong>Description</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctlanguagea` where `empid` = '$empid' order by `langid` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$langs=@explode(",", $r['langid']);
				$authoritys=@explode(",", $r['authority']);
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $langs[1];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $authoritys[1];?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['passiveval'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['activeval'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Skills Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          
          <a href="javascript:void();" onClick="gotoLink('', 'skill')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD SKILLS</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="21%" height="25"><strong>Skills</strong></td>
              <td width="70%"><strong>Description</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctskillsa` where `empid` = '$empid' order by `skills` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t5" id="t5" <?php echo $property2;?> value="<?php echo $r['skills'];?>"></td>
              <td style="padding:0"><input type="text" name="t5" id="t6" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&skill=<?php echo $r['skills'];?>&descr=<?php echo $r['descr'];?>', 'skill')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a> 
                &nbsp; 
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&skill=<?php echo $r['skills'];?>&descr=<?php echo $r['descr'];?>', 'skill')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a></td>
            </tr>
            <?php
			}
		  ?>
          </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Work Experience Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'experience')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EXPERIENCE</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="23%" height="25"><strong>Company</strong></td>
              <td width="29%"><strong>Address</strong></td>
              <td width="22%"><strong>Date</strong></td>
              <td width="17%"><strong>Last Position</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctexprhista` where `empid` = '$empid' order by `company` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['company'];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['lastposition'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Health &amp; Physical Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><a href="javascript:void();" onClick="gotoLink('', 'sick');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD HEALTH &amp; PHYSICAL</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="18%" height="25"><strong>Sicks</strong></td>
              <td width="30%"><strong>Address</strong></td>
              <td width="23%"><strong>Date</strong></td>
              <td width="20%"><strong>Description</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctsicksa` where `empid` = '$empid' order by `sicks` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t6" id="t7" <?php echo $property2;?> value="<?php echo $r['sicks'];?>"></td>
              <td style="padding:0"><input type="text" name="t6" id="t8" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
              <td style="padding:0"><input type="text" name="t6" id="t9" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['startdate']))." - ".date("d F Y", strtotime($r['enddate']));?>"></td>
              <td style="padding:0"><input type="text" name="t6" id="t10" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <td align="center" style="padding:0"><a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&sick=<?php echo $r['sicks'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['startdate'];?>&date2=<?php echo $r['enddate'];?>&descr=<?php echo $r['descr'];?>', 'sick')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a> &nbsp; <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&sick=<?php echo $r['sicks'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['startdate'];?>&date2=<?php echo $r['enddate'];?>&descr=<?php echo $r['descr'];?>', 'sick')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a></td>
            </tr>
            <?php
			}
		  ?>
          </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Test Result Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'test');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TEST RESULT</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="30%" height="25"><strong>Test</strong></td>
              <td width="21%"><strong>Date</strong></td>
              <td width="10%"><strong>IQ</strong></td>
              <td width="10%"><strong>Technical</strong></td>
              <td width="10%"><strong>Personality</strong></td>
              <td width="10%"><strong>Character</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctrecrslta` where `empid` = '$empid' order by `applayfor` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['applayfor'];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y ", strtotime($r['daterecr']));?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['iqtest'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['technicaltest'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['personality'];?>"></td>
              <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['characteristic'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['characteristic'];?>', 'test')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['characteristic'];?>', 'test')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Others Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
          <a href="javascript:void();" onClick="gotoLink('', 'other');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD OTHERS</span></a><br />
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="30%" height="25"><strong>About</strong></td>
              <td width="21%"><strong>Date</strong></td>
              <td width="40%"><strong>Description</strong></td>
              <td width="9%"><strong>Setting</strong></td>
            </tr>
            <?php
		  	$query="Select * From `tbrctothera` where `empid` = '$empid' order by `about` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['about'];?>"></td>
              <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['dateo']));?>"></td>
              <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <td align="center" style="padding:0">
                <a href="javascript:void(), 'other'" onClick="gotoLink('empid=<?php echo $empid;?>&about=<?php echo $r['about'];?>&date=<?php echo $r['dateo'];?>&descr=<?php echo $r['descr'];?>', 'other')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
                &nbsp;
                <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&about=<?php echo $r['about'];?>&date=<?php echo $r['dateo'];?>&descr=<?php echo $r['descr'];?>', 'other')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
              </td>
            </tr>
            <?php
			}
		  ?>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
<br /><br />
</body>
</html>