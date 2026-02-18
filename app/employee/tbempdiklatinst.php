<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Others Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}
	
	$empid=getMyCookies("empidcookies");
	
	

	
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php';
			  </script>";
		exit;
	}
	
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		if(strtolower($position) == "director" || strtolower($position) == "general manager" || strtolower($position) == "manager representatif"){
			$division="===All Branch===";
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "manager"){
			$division=$divisions[1];
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "head department"){
			$division=$divisions[1];
			$department=$departments[1];
			$title="===All Branch===";
		}else{
			$division=$divisions[1];
			$department=$departments[1];
			$title=$titles[1];
		}
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$diklattype=$_POST['diklattype'];
		$diklatcode=$_POST['diklatcode'];
		$diklattitle=$_POST['diklattitle'];
		$management=$_POST['management'];
		$proffesscode=$_POST['proffesscode'];
		$proffesslevel=$_POST['proffesslevel'];
		$diklatinstname=$_POST['diklatinstname'];
		$diklatinstcity=$_POST['diklatinstcity'];
		$diklatinstcityother=$_POST['diklatinstcityother'];
		$diklatinstcitynation=$_POST['diklatinstcitynation'];
		$diklatoldpoint=$_POST['diklatoldpoint'];
		$diklatoldunit=$_POST['diklatoldunit'];
		$point=$_POST['point'];
		$gradepoint=$_POST['gradepoint'];
		$implementtype=$_POST['implementtype'];
		$sertifictype=$_POST['sertifictype'];
		$diklatchar=$_POST['diklatchar'];
		$absconfirm=$_POST['absconfirm'];
		$passdesc=$_POST['passdesc'];
		$certicode=$_POST['certicode'];
		$certidatestart=$_POST['certidatestart'];
		$certidateend=$_POST['certidateend'];
		$udiklat=$_POST['udiklat'];
		$realdesc=$_POST['realdesc'];
		$solutiondesc=$_POST['solutiondesc'];
		$proffessbranchcode=$_POST['proffessbranchcode'];
		$proffessbranch=$_POST['proffessbranch'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		
		
		$id=$_POST['id'];
		
		save();
	}else{
		$S="SELECT * FROM `tbtdiklatinst` where `id`='".$_GET['id']."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$diklattype=$D['diklattype'];
		$diklatcode=$D['diklatcode'];
		$diklattitle=$D['diklattitle'];
		$management=$D['management'];
		$proffesscode=$D['proffesscode'];
		$proffesslevel=$D['proffesslevel'];
		$diklatinstname=$D['diklatinstname'];
		$diklatinstcity=$D['diklatinstcity'];
		$diklatinstcityother=$D['diklatinstcityother'];
		$diklatinstcitynation=$D['diklatinstcitynation'];
		$diklatoldpoint=$D['diklatoldpoint'];
		$diklatoldunit=$D['diklatoldunit'];
		$point=$D['point'];
		$gradepoint=$D['gradepoint'];
		$implementtype=$D['implementtype'];
		$sertifictype=$D['sertifictype'];
		$diklatchar=$D['diklatchar'];
		$absconfirm=$D['absconfirm'];
		$passdesc=$D['passdesc'];
		$certicode=$D['certicode'];
		$certidatestart=$D['certidatestart'];
		$certidateend=$D['certidateend'];
		$datepicker=$D['datefr'];
		$datepicker2=$D['datetl'];
		$udiklat=$D['udiklat'];
		$realdesc=$D['realdesc'];
		$solutiondesc=$D['solutiondesc'];
		$proffessbranchcode=$D['proffessbranchcode'];
		$proffessbranch=$D['proffessbranch'];
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $datepicker;global $other;global $about;
		global $descr;global $weight;global $about2;global $description;global $date;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal; global $datefr; global $datetl; global $type; global $nick; global $id;
		global $diklattype;global $diklatcode; global $diklattitle; global $management; global $proffesscode;
		global $proffesslevel; global $diklatinstname; global $diklatinstcity; global $diklatinstcityother;
		global $diklatinstcitynation; global $diklatoldpoint; global $diklatoldunit; global $point;
		global $gradepoint; global $implementtype; global $sertifictype; global $diklatchar; global $absconfirm;
		global $passdesc; global $certicode; global $certidatestart; global $certidateend; global $udiklat;
		global $realdesc; global $solutiondesc; global $proffessbranchcode;global $proffessbranch;
		global $datepicker2;
		
		if($id<>""){ 
			$query="UPDATE `tbtdiklatinst` SET `datefr`='$datepicker', `datetl`='$datepicker2', ";
			$query.="`diklattype`='$diklattype',`diklatcode`='$diklatcode',`diklattitle`='$diklattitle',";
			$query.="`management`='$management',`proffesscode`='$proffesscode',`proffesslevel`='$proffesslevel',";
			$query.="`diklatinstname`='$diklatinstname',`diklatinstcity`='$diklatinstcity',`diklatinstcityother`='$diklatinstcityother',";
			$query.="`diklatinstcitynation`='$diklatinstcitynation',`diklatoldpoint`='$diklatoldpoint',`diklatoldunit`='$diklatoldunit',";
			$query.="`point`='$point',`gradepoint`='$gradepoint',`implementtype`='$implementtype',`sertifictype`='$sertifictype',`diklatchar`='$diklatchar',";
			$query.="`absconfirm`='$absconfirm',`passdesc`='$passdesc',`certicode`='$certicode',`certidatestart`='$certidatestart',`certidateend`='$certidateend',";
			$query.="`udiklat`='$udiklat',`realdesc`='$realdesc',`solutiondesc`='$solutiondesc',`proffessbranchcode`='$proffessbranchcode',`proffessbranch`='$proffessbranch'";
			$query.="where `id`='$id'";
			$aktif=1;
			
		}else{   
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$query="INSERT INTO `tbtdiklatinst` (`empid`, `datefr`, `datetl`, `diklattype`, `diklatcode`,`diklattitle`,`management`,`proffesscode`,`proffesslevel`,`diklatinstname`,`diklatinstcity`,`diklatinstcityother`,`diklatinstcitynation`,`diklatoldpoint`,`diklatoldunit`,`point`,`gradepoint`,`implementtype`,`sertifictype`,`diklatchar`,`absconfirm`,`passdesc`,`certicode`,`certidatestart`,`certidateend`,`udiklat`,`realdesc`,`solutiondesc`,`proffessbranchcode`,`proffessbranch`";
				$query.=") VALUES ('$empid', '$datepicker', '$datepicker2', '$diklattype', '$diklatcode','$diklattitle','$management','$proffesscode','$proffesslevel','$diklatinstname','$diklatinstcity','$diklatinstcityother','$diklatinstcitynation','$diklatoldpoint','$diklatoldunit','$point','$gradepoint','$implementtype','$sertifictype','$diklatchar','$absconfirm','$passdesc','$certicode','$certidatestart','$certidateend','$udiklat','$realdesc','$solutiondesc','$proffessbranchcode','$proffessbranch')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}	
  		}
		
		
  		$hasil=sql_query($query); 
  		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogdiklatinst.php&empid=$empid';</script>";
			}
 		 }else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	$property="style='background:#FFF' readonly='readonly'";  	
	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 7));}
?>
<html>
<head>
<title>Employee -> Log Others Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#certidatestart" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		$( "#certidatestart" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#certidateend" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		$( "#certidateend" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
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
		var a=document.getElementById("about").value;
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Others Log</div>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempdiklatinst.php">
	<input type="text" value="<?php echo $_GET['id'];?>" name="id" style="display:none"/>
 <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
        <td width="161"><strong>Immediate Supervisor</strong></td>
        <td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Full Name</strong></td>
        <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
        <td scope="row"><strong>Place Of Job</strong></td>
        <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Company</strong></td>
        <td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
        <td><strong>Job Description</strong></td>
        <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
      </tr>
      <tr>
        <td scope="row"><strong>Position</strong></td>
        <td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Division</strong></td>
        <td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="22"><strong>Department</strong></td>
        <td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Title</strong></td>
        <td width="270"><input name="title" type="text" value="<?php echo $title; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Diklat Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="209" height="27"><strong>Diklat Type</strong></td>
        <td width="727">
			<select name="diklattype" id="diklattype">
				<option></option>
				<?php
				$ARR_MEDSOS_CODE=array("JD2","A","B","C","D","E","F","JD1");
				$ARR_MEDSOS_NAME=array("Kursus Eksternal PLN Group","Pembelajaran Seleksi Pegawai Baru","Pembelajaran Profesi","Pembelajaran Penjenjangan","Pembelajaran Penunjang","Pembelajaran Pembekalan Masa Purna Bakti","Pembelajaran Inisiatif Stratejik Korporat","Kursus Internal PLN Group");
				for($IDX_MEDSOS=0;$IDX_MEDSOS<count($ARR_MEDSOS_CODE);$IDX_MEDSOS++){
					if($diklattype==$ARR_MEDSOS_CODE[$IDX_MEDSOS]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_MEDSOS_CODE[$IDX_MEDSOS];?>"><?php echo $ARR_MEDSOS_NAME[$IDX_MEDSOS];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Code</strong></td>
        <td width="727">
			<input type="text" name="diklatcode" value="<?php echo $diklatcode;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Title</strong></td>
        <td width="727">
			<input type="text" name="diklattitle" value="<?php echo $diklattitle;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Management</strong></td>
        <td width="727">
			<?php
			$ARR_MANAGEMENT_CODE=array("IHT","ICT","EL","EW","EM","BL","XT","DL");
			$ARR_MANAGEMENT_NAME=array("In House Training (IHT)","In Class Training (ICT)","E Learning","Web Binar","Mobile Learning","Blended Learning","EKSTERNAL/TAMBAHAN","DIGITAL LEARNING");
			?>
			<select name="management">
				<option></option>
				<?php
				for($IDX_MANAGEMENT=0;$IDX_MANAGEMENT<count($ARR_MANAGEMENT_CODE);$IDX_MANAGEMENT++){
					if($management==$ARR_MANAGEMENT_CODE[$IDX_MANAGEMENT]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_MANAGEMENT_CODE[$IDX_MANAGEMENT];?>"><?php echo $ARR_MANAGEMENT_NAME[$IDX_MANAGEMENT];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Proffession Code</strong></td>
        <td width="727">
			<input type="text" name="proffesscode" value="<?php echo $proffesscode;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Proffession Level</strong></td>
        <td width="727">
			<?php
			$ARR_PROLEVEL_CODE=array("LP2","LP3","LP4","LP5","LP6","LP7","LP8","LP9","LP10","LP11");
			$ARR_PROLEVEL_NAME=array("Concept","Applying","Analizing","Evaluating","Creating","Beginner","Intermediate","Advanced","Expert","Purna Bakti");
			?>
			<select name="proffesslevel">
				<option></option>
				<?php
				for($IDX_PROLEVEL=0;$IDX_PROLEVEL<count($ARR_PROLEVEL_CODE);$IDX_PROLEVEL++){
					if($proffesslevel==$ARR_PROLEVEL_CODE[$IDX_PROLEVEL]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_PROLEVEL_CODE[$IDX_PROLEVEL];?>"><?php echo $ARR_PROLEVEL_NAME[$IDX_PROLEVEL];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Institute Name</strong></td>
        <td width="727">
			<input type="text" name="diklatinstname" value="<?php echo $diklatinstname;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Institute City</strong></td>
        <td width="727">
			<select name="diklatinstcity">
				<option></option>
				<?php
				$S="SELECT * FROM `tbtkotakab`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q)){
					if($diklatinstcity==$D['kodekabupaten']){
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
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Institute Other City</strong></td>
        <td width="727">
			<input type="text" name="diklatinstcityother" value="<?php echo $diklatinstcityother;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Institute Nation</strong></td>
        <td width="727">
			<select name="diklatinstcitynation">
				<option></option>
				<?php
				$S="SELECT * FROM `tbtnegara`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q)){
					if($D['kodenegara']==$diklatinstcitynation){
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
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Old Point</strong></td>
        <td width="727">
			<input type="text" name="diklatoldpoint" value="<?php echo $diklatoldpoint;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Old Unit</strong></td>
        <td width="727">
			<select name="diklatoldunit">
				<option></option>
				<?php
				$ARR_OLDUNIT_CODE=array("SL2","SL3","SL4","SL5","SL6","SL1");
				$ARR_OLDUNIT_NAME=array("Weeks","Months","Years","Semester","Classes","Days");
				FOR($IDX_OLDUNIT=0;$IDX_OLDUNIT<count($ARR_OLDUNIT_CODE);$IDX_OLDUNIT++){
					if($diklatoldunit==$ARR_OLDUNIT_CODE[$IDX_OLDUNIT]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_OLDUNIT_CODE[$IDX_OLDUNIT];?>"><?php echo $ARR_OLDUNIT_NAME[$IDX_OLDUNIT];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Point</strong></td>
        <td width="727">
			<input type="text" name="point" value="<?php echo $point;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Grade Point</strong></td>
        <td width="727">
			<input type="text" name="gradepoint" value="<?php echo $gradepoint;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Implementation Type</strong></td>
        <td width="727">
			<select name="implementtype">
				<option></option>
				<?php
				$ARR_IMPTYPE_CODE=array("ZI","Z1","jplk01","jplk02","jplk03","jplk04");
				$ARR_IMPTYPE_NAME=array("S1 Teknik","Otodidak / SD Tidak","PENUGASAN","ITN","LNA","EKSTERNAL");
				FOR($IDX_IMPTYPE=0;$IDX_IMPTYPE<count($ARR_IMPTYPE_NAME);$IDX_IMPTYPE++){
					if($implementtype==$ARR_IMPTYPE_CODE[$IDX_IMPTYPE]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_IMPTYPE_CODE[$IDX_IMPTYPE];?>"><?php echo $ARR_IMPTYPE_NAME[$IDX_IMPTYPE];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Sertification Type</strong></td>
        <td width="727">
			<select name="sertifictype">
				<option></option>
				<?php
				$ARR_SERTYPE_CODE=array("2","1");
				$ARR_SERTYPE_NAME=array("WORKSHOP","DIKLAT");
				FOR($IDX_SERTYPE=0;$IDX_SERTYPE<count($ARR_SERTYPE_NAME);$IDX_SERTYPE++){
					if($sertifictype==$ARR_SERTYPE_CODE[$IDX_SERTYPE]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_SERTYPE_CODE[$IDX_SERTYPE];?>"><?php echo $ARR_SERTYPE_NAME[$IDX_SERTYPE];?></option>
				<?php
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Diklat Character</strong></td>
        <td width="727">
			<select name="diklatchar">
				<option></option>
				<?php
				$ARR_DIKLATCHAR_CODE=array("sdk01","sdk02","sdk03");
				$ARR_DIKLATCHAR_NAME=array("KHUSUS","UMUM","EKSTERNAL/GABUNGAN");
				FOR($IDX_DIKLATCHAR=0;$IDX_DIKLATCHAR<COUNT($ARR_DIKLATCHAR_NAME);$IDX_DIKLATCHAR++){
					if($diklatchar==$ARR_DIKLATCHAR_CODE[$IDX_DIKLATCHAR]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
				<option <?php echo $ya;?> value="<?php echo $ARR_DIKLATCHAR_CODE[$IDX_DIKLATCHAR];?>"><?php echo $ARR_DIKLATCHAR_NAME[$IDX_DIKLATCHAR];?></option>
				<?PHP
				}
				?>
			</select>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Absence Confirmation</strong></td>
        <td width="727">
			<input type="text" name="absconfirm" value="<?php echo $absconfirm;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Pass Description</strong></td>
        <td width="727">
			<input type="text" name="passdesc" value="<?php echo $passdesc;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Certificate Code</strong></td>
        <td width="727">
			<input type="text" name="certicode" value="<?php echo $certicode;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Certificate Date Start</strong></td>
        <td width="727">
			<input type="text" name="certidatestart" id="certidatestart" value="<?php echo $certidatestart;?>"/>
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('certidatestart').focus();" style="position:absolute">
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Certificate Date End</strong></td>
        <td width="727">
			<input type="text" name="certidateend" id="certidateend" value="<?php echo $certidateend;?>"/>
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('certidateend').focus();" style="position:absolute">
		</td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Udiklat</strong></td>
        <td width="727">
			<input type="text" name="udiklat" value="<?php echo $udiklat;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Realisation Description</strong></td>
        <td width="727">
			<input type="text" name="realdesc" value="<?php echo $realdesc;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Solution Description</strong></td>
        <td width="727">
			<input type="text" name="solutiondesc" value="<?php echo $solutiondesc;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Profession branch Code</strong></td>
        <td width="727">
			<input type="text" name="proffessbranchcode" value="<?php echo $proffessbranchcode;?>"/>
        </td>
      </tr>
      <tr>
        <td width="109" height="27"><strong>Profession Branch</strong></td>
        <td width="727">
			<input type="text" name="proffessbranch" value="<?php echo $proffessbranch;?>"/>
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Start Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
        <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
        <input type="hidden" name="date" id="date" value="<?php echo $datefr; ?>"/>
        </td>
      </tr>
	  <tr>
        <td height="27" scope="row"><strong>End Date</strong></td>
        <td>
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="position:absolute">
         <input type="hidden" name="date" id="date" value="<?php echo $datetl; ?>"/>
        </td>
      </tr>
      
      <tr>
        <td height="27" scope="row" style="display:none;"><strong>Weighting</strong></td>
        <td style="display:none;">
        <select name="weighting">
        <option value=""></option>
        <?php
			for ($i=-4;$i<=4;$i++){
				if($i!=0){
					if($i==$weight){$ya="selected";}else{$ya="";}
		?>
        <option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
        <?php
				}
			}
		?>
        </select>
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
      <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogother.php&empid=<?php echo $empid;?>'" class="button_delete">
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
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>