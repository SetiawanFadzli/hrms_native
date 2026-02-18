<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Master Personal Employee";
	
	sql_query("alter table `tbemppersinfa` add `firsttitle` varchar(10)");
	sql_query("alter table `tbemppersinfa` add `edutitle` varchar(30)");
	sql_query("alter table `tbemppersinfa` add `edutitlefirst` varchar(30)");
	sql_query("alter table `tbemppersinfa` add `marrieddate` DATE");
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}

	if($_POST['save'] || $_GET["action"] == "change") {
		$empid=$_POST['empid'];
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
		$numofchild=floatval($_POST['numofchild']);
		$burdofchild=floatval($_POST['burdofchild']);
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
		$negara=$_POST['negara'];
		$provinsi=$_POST['provinsi'];
		$kotakab=$_POST['kotakab'];
		$provinsi2=$_POST['provinsi2'];
		$kotakab2=$_POST['kotakab2'];
		
		if($_POST['duedate']<>""){
			$duedate=date("Y-m-d",strtotime($_POST['duedate']));
		}else{
			$duedate=$_POST['duedate'];
		}	
		$firsttitle=$_POST['firsttitle'];
		$edutitlefirst=$_POST['edutitlefirst'];
		$edutitle=$_POST['edutitle'];
		$marrieddate=$_POST['marrieddate'];
		$datepicker3=$_POST['datepicker3'];
		$datepicker4=$_POST['datepicker4'];
		$addresstype=$_POST['addresstype'];
		$housename=$_POST['housename'];
		$distance=$_POST['distance'];
		$citistatus=$_POST['citistatus'];
		
		if ($_POST['save']) save();
	}else{
		$empid=getMyCookies("empidcookies");
		$sqlquery="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$firstname=$data['firstname'];
			$midname=$data['midname'];
			$lastname=$data['lastname'];			
			$datepicker=$data['birthday'];
			$hometown=$data['hometown'];
			$relid=$data['relid'];
			$genderid=$data['genderid'];
			$address1=$data['address1'];
			$city1=$data['city1'];
			$province1=$data['province1'];
			$postcode1=$data['postcode1'];
			$address2=$data['address2'];
			$city2=$data['city2'];
			$province2=$data['province2'];
			$postcode2=$data['postcode2'];
			$email=$data['email'];
			$maritalid=$data['maritalid'];
			$numofchild=floatval($data['numofchild']);
			$burdofchild=floatval($data['burdofchild']);
			$hometelp=$data['hometelp'];
			$homehp=$data['homehp'];
			$homefax=$data['homefax'];
			$weight=floatval($data['weight']);
			$height=floatval($data['height']);
			$blood=$data['blood'];
			$nationality=$data['nationality'];
			$ethnic=$data['ethnic'];
			$citizenid=$data['citizenid'];
			$drvlicenseid=$data['drvlicenseid'];
			$blindcolor=$data['blindcolor'];
			$duedate=$data['duedate'];
			$firsttitle=$data['firsttitle'];
			$edutitlefirst=$data['edutitlefirst'];
			$edutitle=$data['edutitle'];
			$marrieddate=$data['marrieddate'];
			$negara=$data['negara'];
			$provinsi=$data['provinsi'];
			$kotakab=$data['kotakab'];
			$provinsi2=$_POST['provinsi2'];
			$kotakab2=$_POST['kotakab2'];
			$datepicker3=$data['addressdatefr'];
			$datepicker4=$data['addressdatetl'];
			$addresstype=$data['addresstype'];
			$housename=$data['addresshousename'];
			$distance=$data['distance'];
			$citistatus=$data['citistatus'];
		}
	
		if (empty($firstname) && empty($midname) && empty($lastname)){
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			if($r){
				$firstname=$r['firstname'];
				$midname=$r['midname'];
				$lastname=$r['lastname'];
			}
		}	
	}
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;
		global $city1;global $province1;global $postcode1;global $city2;global $province2;global $postcode2;
		global $foto;global $maritalid;global $numofchild;global $burdofchild;global $hometelp;global $homehp;
		global $homefax;global $weight;global $height;global $blood;global $nationality;global $ethnic;global $citizenid;
		global $drvlicenseid;global $hobby;global $eduid;global $edudescription;global $guarantee;global $email;
		global $blindcolor;global $fndmenu;global $arrmenuupd;global $hal; global $duedate;
		global $firsttitle; global $edutitlefirst; global $edutitle; global $marrieddate;
		global $negara; global $provinsi; global $kotakab; global $datepicker3; global $datepicker4;
		global $addresstype; global $housename; global $distance; global $citistatus;
		
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		// echo "180 ->".$hometelp."<br/>";
		// exit;
		
		if ($authorized==1){
			$sqlquery="select * from `tbemppersinfa` where `empid` = '$empid'";
			
			$mysql=sql_query($sqlquery);
			$r=sql_fetch_array($mysql);
			if($r){
				save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$empid);//pindahkan data lama ke history
				
				$sqlquery="UPDATE `tbemppersinfa` SET `empid`='$empid', `firstname`='$firstname', `midname`='$midname', ";
				$sqlquery.="`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', ";
				$sqlquery.="`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', ";
				$sqlquery.="`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', ";
				$sqlquery.="`postcode2`='$postcode2', `maritalid`='$maritalid', `burdofchild`='$burdofchild', ";
				$sqlquery.="`hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', `weight`='$weight', `height`='$height', ";
				$sqlquery.="`blood`='$blood', `nationality`='$nationality', `ethnic`='$ethnic', `citizenid`='$citizenid', ";
				$sqlquery.="`drvlicenseid`='$drvlicenseid', `blindcolor`='$blindcolor', `updated`='$now', `username`='$keico_username', `duedate`='$duedate',`firsttitle`='$firsttitle', `edutitle`='$edutitle', `edutitlefirst`='$edutitlefirst', `marrieddate`='$marrieddate'";
				$sqlquery.=",`negara`='$negara',`provinsi`='$provinsi',`kotakab`='$kotakab',`addressdatefr`='$datepicker3',`addressdatetl`='$datepicker4',`addresstype`='$addresstype',`addresshousename`='$housename',`distance`='$distance',`citistatus`='$citistatus'";
				$sqlquery.="WHERE `empid`='$empid'";
				
				// createQuery();
			}else{
				$sqlquery="INSERT INTO `tbemppersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`, ";
				$sqlquery.="`hometown`, `relid`, `genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, ";
				$sqlquery.="`city2`, `province2`, `postcode2`, `maritalid`, `burdofchild`, `hometelp`, ";
				$sqlquery.="`homehp`, `homefax`, `weight`, `height`, `blood`, `nationality`, `ethnic`, `citizenid`, ";
				$sqlquery.="`drvlicenseid`, `blindcolor`, `updated`, `username`, `duedate`,`firsttitle`,`edutitle`,`edutitlefirst`,`marrieddate`, `negara`,`provinsi`,`kotakab`,`addressdatefr`,`addressdatetl`,`addresstype`,`addresshousename`,`distance`,`citistatus`) VALUES ('$empid', '$firstname', '$midname', ";
				$sqlquery.="'$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', '$address2', ";
				$sqlquery.="'$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$maritalid', ";
				$sqlquery.="'$burdofchild', '$hometelp', '$homehp', '$homefax', '$weight', '$height', ";
				$sqlquery.="'$blood', '$nationality', '$ethnic', '$citizenid', '$drvlicenseid', '$blindcolor', '$now', ";
				$sqlquery.="'$keico_username', '$duedate','$firsttitle', '$edutitle','$edutitlefirst','$marrieddate','$negara','$provinsi','$kotakab','$datepicker3','$datepicker4','$addresstype','$housename','$distance','$citistatus')"; 
				
				// createQuery();
			}
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
		
		
		$hasil=sql_query($sqlquery);
		//if($hasil){
		if ($hasil)  { 
			if(empty($msg)){
				Log_User("Update", $hal, $empid);
				
				saveLog();
				
				$msg="Save process success..";
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemppersinfa.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	function createQuery(){
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2; global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2; global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $logquery; global $duedate;
		
		$logquery="INSERT INTO `tbemppersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`,`hometown`, `relid`, ";
		$logquery.="`genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, `city2`, `province2`, `postcode2`, ";
		$logquery.="`maritalid`, `burdofchild`, `hometelp`, `homehp`, `homefax`, `weight`, `height`, `blood`, ";
		$logquery.="`nationality`, `ethnic`, `citizenid`, `drvlicenseid`, `blindcolor`, `updated`, `username`, `duedate`) VALUES ('$empid', ";
		$logquery.="'$firstname', '$midname', '$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', '$address2', ";
		$logquery.="'$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$maritalid', ";
		$logquery.="'$burdofchild', '$hometelp', '$homehp', '$homefax', '$weight', '$height', '$blood', '$nationality', '$ethnic', ";
		$logquery.="'$citizenid', '$drvlicenseid', '$blindcolor', '".date("Y-m-d H:i:s")."', '$keico_username', '$duedate')";
	}
	
	function saveLog(){
		global $logquery;
		
		sql_query($logquery);
	}
	
	if($blindcolor=="c"){$ya1="checked";$ya2="";}else{$ya1="";$ya2="checked";}
	//if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 20));}
?>
<html>
<head>
<title>Employee - Master Personal</title>
<?php echo $grabber; ?>
<script type="text/javascript" language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#duedate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#marrieddate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datepicke4" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#duedate" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#marrieddate" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
		var l=document.getElementById("edutitlefirst").value;
		var m=document.getElementById("edutitle").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ||  
		   d.replace(" ","")=="" || e.replace(" ","")=="" || f.replace(" ","")=="" ||
		   g.replace(" ","")=="" || h.replace(" ","")=="" || i.replace(" ","")=="" ||  
		   j.replace(" ","")=="" || k.replace(" ","")=="" || l.replace(" ","")=="" || m.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
	
	function data_copy(){
		if(document.frmTable.copy[0].checked){
			document.frmTable.address2.value=document.frmTable.address1.value;
			document.frmTable.postcode2.value=document.frmTable.postcode1.value;
		}else{
			document.frmTable.address2.value="";
			document.frmTable.postcode2.value="";
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Personal Information</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemppersinfa.php&action=change" enctype="multipart/form-data">
  <div style="left:870px; position:absolute; margin-left:40px;">
  <table width="120" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC; text-align:center"><strong>Picture</strong></td>
  </tr>
  <tr>
    <td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=employee&id=<?php echo $empid;?>" alt="Images Employee" width="100" height="125" style="border:#CCC 1px solid" /></td>
  </tr>
</table>
  </div>
  <!--<div style="border:1px solid #ccc; width:850px;-->
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:10px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
                <tr>
                  <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
                </tr>
                <tr>
                  <td height="5" colspan="4"></td>
                </tr>
                <tr>
				  <td width="156" height="25"><strong>Employee ID</strong></td>
                  <td width="277" ><input name="empid" type="text" id="empid" onKeyPress="return NotSpace(event)" value="<?php echo $empid; ?>" size="34" readonly style="background:#999"/></td>
                  <td width="155"><strong>Citizen ID</strong>
                  <span style="vertical-align:top;color:#F00000">*</span></td>
                  <td><input name="citizenid" type="text" id="citizenid" onKeyPress="return NotSpace(event)" value="<?php echo $citizenid; ?>" size="34"/></td>
                </tr>
				
                <tr>
                  <td height="25"><strong>Title</strong></td>
                  <td>
					   <select name="firsttitle" id="firsttitle">
						   <option></option>
						   <option value="T1" <?php if($firsttitle=="T1"){echo "selected='selected'";}?>>Bpk</option>
						   <option value="T2" <?php if($firsttitle=="T2"){echo "selected='selected'";}?>>Ibu</option>
					   </select>
				   </td>
				   <td height="25"><strong>Married Date</strong></td>
				   <td>
						<input name="marrieddate" type="text" id="marrieddate" onFocus="this.select();" onKeypress="return DateValue(event)" value="<?php echo $marrieddate;?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('marrieddate').focus();" align="top">
				   </td>
				  <!--<input name="firsttitle" type="text" id="firsttitle" onKeyPress="return StringOnly(event)" value="<?php echo $firsttitle; ?>" size="34" style="background:#FFF"/>-->
                  <!--<td><strong>Due Date</strong></td>
                  <td><input name="duedate" type="text" id="duedate" onFocus="this.select();" onKeypress="return DateValue(event)" value="<?php echo $duedate;?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('duedate').focus();" align="top"></td>-->
                </tr>
				
                <tr>
                  <td height="25"><strong>First Name</strong></td>
                  <td><input name="firstname" type="text" id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34" readonly style="background:#999"/></td>
                  <td><strong>Due Date</strong></td>
                  <td>
					<input name="duedate" type="text" id="duedate" onFocus="this.select();" onKeypress="return DateValue(event)" value="<?php echo $duedate;?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('duedate').focus();" align="top">
				</td>
                </tr>
                <tr>
                  <td width="156" height="25"><strong>Mid Name</strong></td>
                  <td><input name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34" readonly style="background:#999"/></td>
                  <td>&nbsp;</td>
                  <td valign="top">&nbsp;</td>
                </tr>
                <tr>
				   <td height="25"><strong>Last Name</strong></td>
                  <td><input name="lastname" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $lastname; ?>" size="34" readonly style="background:#999"/></td>
                  <td class="asADS">&nbsp;</td>
                  <td width="236">&nbsp;</td>
                </tr>
                <tr>
                  <td height="25"><strong>First Education Title</strong></td>
                  <td>
					<select name="edutitlefirst" id="edutitlefirst">
						<option></option>
						<?php
						$ARR_FET_NAME=array("Drs.","Drs. Ak.","Drs. Ir.","DR.","dr.","DR. Ir.","Ir.","Ir. Drs.","Ir. DR.","Prof.","Prof. Ir.","H.","Dra.");
						$ARR_FET_CODE=array("GD2","GD3","GD4","GD5","GD6","GD7","GD8","GD9","GD10","GD11","GD12","GD13","GD1");
						for($FETIDX=0;$FETIDX<count($ARR_FET_CODE);$FETIDX++){
							if($edutitlefirst==$ARR_FET_CODE[$FETIDX]){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
						?>
							<option <?php echo $ya;?> value="<?php echo $ARR_FET_CODE[$FETIDX];?>"><?php echo $ARR_FET_NAME[$FETIDX];?></option>
						<?PHP
						}
						?>
					</select>
					<!--<input name="edutitlefirst" id="edutitlefirst" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $edutitlefirst; ?>" size="34" style="background:#FFF"/>-->
					<span style="vertical-align:top;color:#F00000">*</span>
				  </td>
                  <td class="asADS">&nbsp;</td>
                  <td width="236">&nbsp;</td>
                </tr>
                <tr>
                  <td height="25"><strong>Last Education Title</strong></td>
                  <td>
				  <?php //echo $edutitle;?>
					<!--<input name="edutitle" id="edutitle" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $edutitle; ?>" size="34" style="background:#FFF"/>-->
					<select name="edutitle" id="edutitle">
						<option></option>
						<?php
						$ARR_LET_NAME=array("Ak.MM","AT","A.Ma.","A.Md.","A.P.","BA",
						"BBA","Bc.Ak","BC.Ec","BC.Hk","BE","BEE","BSc.","B.Ac","CPMA",
						"Dipl. Ec,","DIPL.H","DIPL.ING","DIPL.P","DIPL.PH","DIPL.PM",
						"D.E.S.S","MA","MAP","MAppCom","MBA.","MBI","Meng.Sc.","MH",
						"MIM","MIT","MM.","MPM","MS","MSBA","MSc.","MSc.EE","MSE",
						"MSM","M. Com","M.Ag","M.ENG","M.ENG.Sc","M.E.M.","M.Hum",
						"M.H.","M.K3","M.Kes","M.Kn","M.Kom","M.MT","M.M.","M.P",
						"M.Pd","M.PHIL","M.Psi.","M.Psi.,Psikolog","M.Si","M.Sn",
						"M.T.","PhD","QIA.","SAB","SE","SE. Ak.","SH","SH.CN.",
						"Sm.Ak","Sm.Ek","Sm.Hk","Sp.Notaria","SST","S. Ked",
						"S. Pd","S.AB.","S.ADM","S.Ag","S.Ak.","S.Hut","S.H.Int",
						"S.IP","S.I.A","S.I.Kom.","S.KM","S.Kom.","S.Mb","S.Mn",
						"S.M.","S.Pd","S.Pi","S.Pn","S.Psi","S.Pt","S.S","S.Si",
						"S.Sn","S.Sos","S.ST","S.TP","S.Tr","S.Tr.AB","S.T.","P.Eng.",
						"Ph.D.","PhD","RA","RI","S. Ked","AhT");
						
						$ARR_LET_CODE=array("GB2","GB3","GB4","GB5","GB6","GB7",
						"GB8","GB9","GB10","GB11","GB12","GB13","GB14","GB15","GB16",
						"GB17","GB18","GB19","GB20","GB21","GB22",
						"GB23","GB24","GB25","GB26","GB27","GB28","GB29","GB30",
						"GB31","GB32","GB33","GB34","GB35","GB36","GB37","GB38","GB39",
						"GB40","GB41","GB42","GB43","GB44","GB45","GB46",
						"GB47","GB48","GB49","GB50","GB51","GB52","GB53","GB54",
						"GB55","GB56","GB57","GB58","GB59","GB60",
						"GB61","GB62","GB63","GB64","GB65","GB66","GB67","GB68",
						"GB69","GB70","GB71","GB72","GB73","GB74",
						"GB75","GB76","GB77","GB78","GB79","GB80","GB81",
						"GB82","GB83","GB84","GB85","GB86","GB87","GB88",
						"GB89","GB90","GB91","GB92","GB93","GB94","GB95","GB96",
						"GB97","GB98","GB99","GB100","GB101","GB102","GB103","GB104",
						"GB105","GB106","GB107","GB108","GB109","1");
						
						for($LETIDX=0;$LETIDX<count($ARR_LET_CODE);$LETIDX++){
							if($edutitle==$ARR_LET_CODE[$LETIDX]){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
						?>
							<option <?php echo $ya;?> value="<?php echo $ARR_LET_CODE[$LETIDX];?>"><?php echo $ARR_LET_NAME[$LETIDX];?></option>
						<?php
						}
						?>
					</select>
					<span style="vertical-align:top;color:#F00000">*</span>
				</td>
                  <td class="asADS">&nbsp;</td>
                  <td width="236">&nbsp;</td>
                </tr>
                <tr>
                  <td height="15" colspan="4"></td>
                </tr>
                <tr>
                  <td colspan="4"> <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 1</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                    <tr>
                      <td width="150" height="27" style="padding-left: 5px;"><strong>Home Town</strong></td>
                      <td width="286"><input name="hometown" type="text" onKeyPress="return StringNSpace(event)" value="<?php echo $hometown; ?>" size="34"/></td>
                      <td width="166" style="padding-left: 5px;"><strong>Religion</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="238"><select name="relid" id="relid">
                        <option value=""></option>
                        <?php
				  	$arrrel=array(1=>"1,Islam","2,Protestan","3,Khonghucu","4,Hindu","5,Budha","6,Katolik","7,Lain-lain");
					for ($i=1;$i<=count($arrrel);$i++){
						$ya=(strtolower($arrrel[$i])==strtolower($relid))?"selected":"";
						$arrrel_e=explode(",",$arrrel[$i]);
						$arrrel_name=$arrrel_e[1];
						echo "<option value='".$arrrel[$i]."' $ya> ".$arrrel_name."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
						<td height="27" style="padding-left: 5px;">
							<strong>Birthday</strong>
						</td>
                      <td width="286">
                      <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
                      <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
                      </td>
                      <td width="166" style="padding-left: 5px;"><strong>Gender</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td><select name="genderid" id="genderid">
                        <option value=""></option>
                        <?php
				  	$arrgen=array(1=>"1,Male","2,Female");
					
					for ($i=1;$i<=count($arrgen);$i++){
						$ya=(strtolower($arrgen[$i])==strtolower($genderid))?"selected":"";
						$arrgen_e=explode(",",$arrgen[$i]);
						$arrgen_name=$arrgen_e[1];
						echo "<option value='".$arrgen[$i]."' $ya> ".$arrgen_name."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td height="25" colspan="4"></td>
                    </tr>
					<tr>
						<td height="27" valign="top" style="padding-left: 5px;">
							<strong>Nation</strong>
							<span style="vertical-align:top;color:#F00000">*</span>
						</td>
						<td height="27" >
							<select name="negara">
							<option></option>
							<?php
							$S="SELECT * FROM `tbtnegara`";
							$Q=sql_query($S);
							
							if(strtolower($_GET['action'])=="change"){
								$negara=$_POST['negara'];
							}
							while($D=sql_fetch_array($Q)){
								if(strtolower($negara)==strtolower($D['kodenegara'])){
									$ya="selected='selected'";
								}else{
									$ya="";
								}
							?>
								<option <?php echo $ya;?> value="<?php echo $D['kodenegara'];?>"><?php echo $D['namanegara'];?></option>
							<?php
							}
							?>
						</select>
					   </td>
					  <td width="166" style="padding-left: 5px;"><strong>Citizen Status</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td><select name="citistatus" id="citistatus">
                        <option value=""></option>
                        <?php
						$ARR_CITISTATUS_CODE=array("SK1","SK2");
						$ARR_CITISTATUS_NAME=array("WNI","WNA");
					
						for ($i=0;$i<count($ARR_CITISTATUS_CODE);$i++){
							if($citistatus==$ARR_CITISTATUS_CODE[$i]){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
						?>
							<option value="<?php echo $ARR_CITISTATUS_CODE[$i];?>" <?php echo $ya;?>> <?php echo $ARR_CITISTATUS_NAME[$i];?></option>
						<?php
						}
						?>
                      </select></td>
                    </tr>
					
                    <tr>
                      <td height="27" style="padding-left: 5px;"><strong>Province</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
						
						<select name="provinsi" onChange="frmTable.submit();">
								<option></option>
								<?php
									$S="SELECT * FROM `tbtprovinsi` ORDER BY `namaprovinsi` ASC";
									$Q=sql_query($S);
									if($provinsi==""){
										$provinsi=$_POST['provinsi'];
									}
									while($D=sql_fetch_array($Q)){
										if($D['kodeprovinsi']==$provinsi){
											$ya="selected='selected'";
										}else{
											$ya="";
										}
								?>
									<option <?php echo $ya;?> value="<?php echo $D['kodeprovinsi'];?>"><?php echo $D['namaprovinsi'];?></option>
								<?php
									}
								?>
							</select>
						</td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;"><strong>City/District</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
						<select name="kotakab">
							<option></option>
							<?php
								$S="SELECT * FROM `tbtkotakab` where `kodeprovinsi`='".$provinsi."' ORDER BY `namakabupaten`";
								$Q=sql_query($S);
								while($D=sql_fetch_array($Q)){
									if($kotakab==$D['kodekabupaten']){
										$ya="selected='selected'";
									}else{
										$ya="";
									}
							?>
								<option <?php echo $ya;?> value="<?php echo $D['kodekabupaten'];?>"><?php echo $D['namakabupaten'];?></option>
							<?php
							}
							?>
						</select>
					  </td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
					
					<tr>
						<Td height="10"></td>
					</tr>
					
                    <tr>
                      <td height="27" valign="top" style="padding-left: 5px;"><strong>Permanent Address</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td height="27" colspan="5">
                        <textarea name="address1" id="address1" cols="25" style="width:97%; resize: none; height: 75px;" onKeyPress="return NotCharSpecial(event)"><?php echo $address1; ?></textarea></td>
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286"><input type="text" name="postcode1" id="postcode1" value="<?php echo $postcode1; ?>" maxlength="5" onKeyPress="return NumberOnly(event)"/></td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Date From</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
					   <input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
					  </td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Date To</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
					  
						<input type="text" name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();" align="top">
					
					</td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Address Type</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
					  <select name="addresstype">
						<option></option>
						<?php
						$ARR_JENIS_KODE=array("JA2","JA1");
						$ARR_JENIS_NAME=array("Alamat KTP","Alamat Domisili");
						
						for($IDX_JENIS=0;$IDX_JENIS<count($ARR_JENIS_KODE);$IDX_JENIS++){
							if($addresstype==$ARR_JENIS_KODE[$IDX_JENIS]){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
						?>
							<option <?php echo $ya;?> value="<?php echo $ARR_JENIS_KODE[$IDX_JENIS];?>"><?php echo $ARR_JENIS_NAME[$IDX_JENIS];?></option>
						<?PHP
						}
						?>
					  </select>
					</td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>House in the name of</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
					  
						<input type="text" name="housename" id="housename" value="<?php echo $housename;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
					
					</td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					
					<tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Distance from office</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286">
						<input type="text" name="distance" id="distance" value="<?php echo $distance;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
					
					</td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
					  <!--<Td height="27">&nbsp;</td>-->
                    </tr>
					
                    <tr>
                      <td height="35"></td>		
                      <td height="25" colspan="3">
                      <input type="radio" name="copy" value="yes" onClick="data_copy()";>Same as above
                      &nbsp; &nbsp;
                      <input type="radio" name="copy" value="no" onClick="data_copy()";>Not Same
                      </td>  				
                    </tr>                    
                    <tr>
                      <td height="27" valign="top" style="padding-left: 5px;"><strong>Current Address</strong></td>
                      <td height="27" colspan="3"><textarea name="address2" id="address2" cols="25" rows="5" style="width:97%; resize: none; height: 75px;" onKeyPress="return NotCharSpecial(event)"><?php echo $address2; ?></textarea></td>
                    </tr>
					
					
                    
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
                      <td><input type="text" name="postcode2" value="<?php echo $postcode2; ?>" maxlength="5" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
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
                  <td colspan="4">
				  <!--
				  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #ccc;">
				  -->
				  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 2</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Telp</strong></td>
                      <td width="292"><input type="text" name="hometelp" value="<?php echo $hometelp; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="157" style="padding-left: 5px;"><strong>Ethnic</strong></td>
                      <td width="242"><input type="text" name="ethnic" value="<?php echo $ethnic; ?>" onKeyPress="return StringNSpace(event)"/></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Hp</strong></td>
                      <td><input type="text" name="homehp" value="<?php echo $homehp; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td style="padding-left: 5px;"><strong>Drive License</strong></td>
                      <td><select name="drvlicenseid">
                        <option value=""></option>
                        <?php
				  	$arrdrive=array(1=>"-","A","B1","B2","C");
					//for($i=1;$i<=count($arrdrive);$i++){
					for ($i=1;$i<=count($arrdrive);$i++){
						$ya=(strtolower($arrdrive[$i])==strtolower($drvlicenseid))?"selected":"";
						echo "<option value='".$arrdrive[$i]."' $ya>".$arrdrive[$i]."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Fax</strong></td>
                      <td><input type="text" name="homefax" value="<?php echo $homefax; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="157" style="padding-left: 5px;"><strong>Marital Status</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="242"><select name="maritalid" id="maritalid">
                        <option value=""></option>
                        <?php
							$arrmarit=array(1=>"1,Single","2,Married");
							
							for ($i=1;$i<=count($arrmarit);$i++){
								$ya=(strtolower($arrmarit[$i])==strtolower($maritalid))?"selected":"";
								$arrmarit_e=explode(",",$arrmarit[$i]);
								$arrmarit_name=$arrmarit_e[1];
								echo "<option value='".$arrmarit[$i]."' $ya>".$arrmarit_name."</option>";
							}
						 ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Weight </strong></td>
                      <td><input name="weight" type="text" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $weight; ?>" size="5" maxlength="3"/>
                        kg </td>
                      <td width="157" style="padding-left: 5px;"><strong>Num Of Child </strong></td>
                      <td width="242"><input name="numofchild" type="text" style="text-align:center" value="<?php echo $numofchild; ?>" size="5" maxlength="2" readonly /> &nbsp; (Auto filled from family data)</td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Height</strong></td>
                      <td><input name="height" type="text" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $height; ?>" size="5" maxlength="3"/>
                        cm</td>
                      <td width="157" style="padding-left: 5px;"><strong>Burd Of Child </strong></td>
                      <td width="242"><input name="burdofchild" type="text" style="text-align:center" onKeyPress="return NumberOnly(event)" value="<?php echo $burdofchild; ?>" size="5" maxlength="2"/></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Blood</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td>
					  <select name="blood" id="blood">
                        <option value=""></option>
                        <?php
						$arrblood=array(1=>"-","A","B","AB","O");
						
						for ($i=1;$i<=count($arrblood);$i++){
							$ya=(strtolower($arrblood[$i])==strtolower($blood))?"selected":"";
							echo "<option value='".$arrblood[$i]."' $ya>".$arrblood[$i]."</option>";
						}
						?>
                     </select>
					 </td>
                      <td width="157" style="padding-left: 5px;"><strong>Color Blindness</strong></td>
                      <td width="242">
							<input type="radio" name="blindcolor" id="blindcolor" value="c" <?php echo $ya1;?>>
							&nbsp;&nbsp;&nbsp;Yes&nbsp;&nbsp;
							<input type="radio" name="blindcolor" id="blindcolor" value="u" <?php echo $ya2;?>>
							&nbsp;&nbsp;&nbsp;No
						</td>
                    </tr>
                    <tr>
						<td style="display:none" width="149" height="27" style="padding-left: 5px;">
							<strong>Nationality</strong>
							<span style="vertical-align:top;color:#F00000">*</span>
						</td>
                      <td style="display:none">
					  <input type="text" name="nationality" id="nationality" value="<?php echo $nationality; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      
                    </tr>
					
					 <tr>
                      <td width="149" height="27" style="padding-left: 5px;"></td>
						<td>
							
						</td>
                      <td style="display:none" width="157" style="padding-left: 5px;"><strong>Kota/Kabupaten</strong></td>
                      <td height="27">
						
					  </td>
                    </tr>
					
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                  </table>
                  </td>
                </tr>
				<tr>
                  <td colspan="4">
				  <!--
				  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #ccc;">
				  -->
				  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC; display:none;">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Social Media</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
					<tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Type</strong></td>
                      <td width="292">
						
					  </td>
                     </tr>
					<tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Nick ID</strong></td>
                      <td width="292">
					  </td>
                     </tr>
					<tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Start Date</strong></td>
                      <td width="292"></td>
                     </tr>
					<tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>End Date</strong></td>
                      <td width="292">
					  </td>
                     </tr>
				</table>
				</td>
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
          <td height="5"></td>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="button" name="reload" value="Reload" class="button_other" onClick="window.location='<?php echo $uri; ?>?menu=tbemppersinfa.php'">
            <!--<input type="button" name="cancel" value="Cancel" onClick="window.location='tbemplistloga.php'">!-->
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
    </div>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>				 
</body>
</html>
