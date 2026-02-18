<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Certificate Employee";
	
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
	
	if ($_POST['save']){
		/*$yearfr=(!empty($_POST['yearfr']))?$_POST['yearfr']:date("Y");
		$certificate=$_POST['certificate'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$yearfr2=$_POST['yearfr2'];
		$certificate2=$_POST['certificate2'];
		$descr2=$_POST['descr2'];*/
		$id=$_POST['id'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$incertype=$_POST['incertype'];
		$certitle=$_POST['certitle'];
		$cernumber=$_POST['cernumber'];
		$certitleprocode=$_POST['certitleprocode'];
		$certitlepro=$_POST['certitlepro'];
		$prolevel=$_POST['prolevel'];
		$cerinsname=$_POST['cerinsname'];
		$cerinscity=$_POST['cerinscity'];
		$othercerinscity=$_POST['othercerinscity'];
		$eduinsnat=$_POST['eduinsnat'];
		$datepicker3=$_POST['datepicker3'];
		$datepicker4=$_POST['datepicker4'];
		$cerpoint=$_POST['cerpoint'];
		$cerlevel=$_POST['cerlevel'];
		$ceroldnumber=$_POST['ceroldnumber'];
		$ceroldunit=$_POST['ceroldunit'];
		$datepicker5=$_POST['datepicker5'];
		
		save();
	}else{
		$query="SELECT * FROM `tbempcertificatea` WHERE `id`='".$_GET['id']."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$datepicker=$r['datefr'];
		$datepicker2=$r['datetl'];
		$incertype=$r['incertype'];
		$certitle=$r['certitle'];
		$cernumber=$r['cernumber'];
		$certitleprocode=$r['certitleprocode'];
		$certitlepro=$r['certitlepro'];
		$prolevel=$r['prolevel'];
		$cerinsname=$r['cerinsname'];
		$cerinscity=$r['cerinscity'];
		$othercerinscity=$r['othercerinscity'];
		$eduinsnat=$r['eduinsnat'];
		$datepicker3=$r['datepicker3'];
		$datepicker4=$r['datepicker4'];
		$cerpoint=$r['cerpoint'];
		$cerlevel=$r['cerlevel'];
		$ceroldnumber=$r['ceroldnumber'];
		$ceroldunit=$r['ceroldunit'];
		$datepicker5=$r['datepicker5'];
	}

	function save() {
		global $keico_username;global $now;global $empid;global $yearfr;global $certificate;global $descr;global $yearfr2;
		global $certificate2;global $descr2;global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $weight; global $datepicker; global $datepicker2; global $incertype; global $certitle; global $cernumber;
		global $certitleprocode; global $certitlepro; global $prolevel; global $cerinsname; global $cerinscity;
		global $othercerinscity; global $eduinsnat; global $datepicker3; global $datepicker4; global $cerpoint;
		global $cerlevel; global $ceroldnumber; global $ceroldunit; global $datepicker5; global $id;
		
		if($id<>""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$query="UPDATE `tbempcertificatea` SET `incertype`='$incertype', `certitle`='$certitle', `cernumber`='$cernumber', `certitleprocode`='$certitleprocode',`certitlepro`='$certitlepro', `prolevel`='$prolevel', `cerinsname`='$cerinsname',`cerinscity`='$cerinscity', `othercerinscity`='$othercerinscity', `eduinsnat`='$eduinsnat', `datepicker3`='$datepicker3', `datepicker4`='$datepicker4', `cerpoint`='$cerpoint', `cerlevel`='$cerlevel', `ceroldnumber`='$ceroldnumber', `ceroldunit`='$ceroldunit', `datepicker5`='$datepicker5',`datefr`='$datepicker',`datetl`='$datepicker2'  ";
				$query.="WHERE `id`='$id'";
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
				$query="INSERT INTO `tbempcertificatea` (`empid`, `incertype`, `certitle`, `cernumber`, `certitleprocode`,`certitlepro`, `prolevel`, `cerinsname`,`cerinscity`, `othercerinscity`, `eduinsnat`, `datepicker3`, `datepicker4`, `cerpoint`, `cerlevel`, `ceroldnumber`, `ceroldunit`, `datepicker5`,`datefr`,`datetl`) VALUES  ";
				$query.="('$empid', '$incertype', '$certitle', '$cernumber', '$certitleprocode','$certitlepro', '$prolevel', '$cerinsname','$cerinscity', '$othercerinscity', '$eduinsnat', '$datepicker3', '$datepicker4', '$cerpoint', '$cerlevel', '$ceroldnumber', '$ceroldunit', '$datepicker5','$datepicker','$datepicker2')";  
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		// echo "=>".$query."<br/>";
		// exit;
	  
		$hasil=sql_query($query);    	  
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$certificate);
				}
					
				/*echo "<script language='javascript'>alert('Save process success..');window.location='tbemplogcontainera2.php?empid=$empid';</script>";*/
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogCertificate.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<title>Employee -> Log Certificate Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">	
	$(function() {
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
			
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
			
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker5" ).datepicker( "option", "showAnim", "slideDown" );
			
		$( "#datepicker5" ).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
	});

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
		var a=document.getElementById("certificate").value;
		
		if(a.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
	}
</script>
</head>

<body>

<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Certificate Log</div>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempcertificatea.php" method="post" name="frmTable">
  <input type="text" value="<?php echo $_GET['id'];?>" name="id" style="display:none"/>
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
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
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Certificate Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
	  
	  <tr>
        <td width="123"><strong>Start Date</strong></td>
        <td width="713">
        <input type="text" id="datepicker" name="datepicker" value="<?php echo $datepicker;?>" />
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
        <input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/></td>
      </tr>
      <tr>
        <td width="123"><strong>End Date</strong></td>
        <td width="713">
        <input type="text" id="datepicker2" name="datepicker2" value="<?php echo $datepicker2;?>" />
		<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
        <input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/></td>
      </tr>
      <tr>
        <td width="123"><strong>Institute Certificate Type</strong></td>
        <td width="713">
        <select name="incertype" id="yearfr">
			<option></option>
			<option value="JLS2" <?php if($incertype=="JLS2"){echo "selected='selected'";}?>>External PLN Group</option>
			<option value="JLS1" <?php if($incertype=="JLS1"){echo "selected='selected'";}?>>Internal PLN Group</option>
        </select>
        <input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/></td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Title</strong></td>
        <td width="713">
			<input type="text" name="certitle" value="<?php echo $certitle;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Number</strong></td>
        <td width="713">
			<input type="text" name="cernumber" value="<?php echo $cernumber;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
      <tr>
        <td width="123"><strong>Certificate Title Profession Code</strong></td>
        <td width="713">
			<input type="text" name="certitleprocode" value="<?php echo $certitleprocode;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Tittle Profession</strong></td>
        <td width="713">
			<input type="text" name="certitlepro" value="<?php echo $certitlepro;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Profession Level</strong></td>
        <td width="713">
			<select name="prolevel">
				<option></option>
				<?php
				$ARR_PROLEV_CODE=array("LP2","LP3","LP4","LP5","LP6","LP7","LP8","LP9","LP10","LP11");
				$ARR_PROLEV_NAME=array("Concept","Applying","Analizing","Evaluating","Creating","Beginner","Intermediate","Advanced","Expert","Purna Bakti");
				for($IDX_PROLEV=0;$IDX_PROLEV<count($ARR_PROLEV_CODE);$IDX_PROLEV++){
					if($prolevel==$ARR_PROLEV_CODE[$IDX_PROLEV]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_PROLEV_CODE[$IDX_PROLEV];?>"><?php echo $ARR_PROLEV_NAME[$IDX_PROLEV];?></option>
				<?PHP
				}
				?>
			</select>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Institute Name</strong></td>
        <td width="713">
			<input type="text" name="cerinsname" value="<?php echo $cerinsname;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Institute City</strong></td>
        <td width="713">
			<select name="cerinscity">
				<option></option>
				<?php
				$S="SELECT * FROM `tbtkotakab`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q)){
					if($cerinscity==$D['kodekabupaten']){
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
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Other Certificate Institute City</strong></td>
        <td width="713">
			<input type="text" name="othercerinscity" value="<?php echo $othercerinscity;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
	  
	  <tr>
        <td width="123"><strong>Education Institute Nation</strong></td>
        <td width="713">
			<select name="eduinsnat">
				<option></option>
				<?php
				$S="SELECT * FROM `tbtnegara`";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q)){
					if($eduinsnat==$D['kodenegara']){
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
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Implementation Start Date</strong></td>
        <td width="713">
			<input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>"/>
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
       <input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Implementation End Date</strong></td>
        <td width="713">
			<input type="text" name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>"/>
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();" align="top">
       <input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Point</strong></td>
        <td width="713">
			<input type="text" name="cerpoint" value="<?php echo $cerpoint;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Level</strong></td>
        <td width="713">
			<select name="cerlevel">
				<option></option>
				<?php
				$ARR_CERLEVEL_KODE=array("LS1","LS2","LS3","LS4","LS5","LS6","LS7","LS8","LS9");
				$ARR_CERLEVEL_NAME=array("1","2","3","4","5","6","7","8","9");
				FOR($IDX_CERLEVEL=0;$IDX_CERLEVEL<count($ARR_CERLEVEL_KODE);$IDX_CERLEVEL++){
					if($cerlevel==$ARR_CERLEVEL_KODE[$IDX_CERLEVEL]){
						$ya="selected='selected'";
					}else{
						$ya="";
					}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_CERLEVEL_KODE[$IDX_CERLEVEL];?>"><?php echo $ARR_CERLEVEL_NAME[$IDX_CERLEVEL];?></option>
				<?php
				}
				?>
			</select>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="223"><strong>Certificate Old Number</strong></td>
        <td width="713">
			<input type="text" name="ceroldnumber" value="<?php echo $ceroldnumber;?>"/>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Old Unit</strong></td>
        <td width="713">
			<select name="ceroldunit">
				<option></option>
				<?php
					$ARR_OLDUNIT_KODE=array("SL2","SL3","SL4","SL5","SL6","SL1");
					$ARR_OLDUNIT_NAME=array("Weeks","Months","Years","Semester","Classes","Days");
					for($IDX_OLDUNIT=0;$IDX_OLDUNIT<count($ARR_OLDUNIT_NAME);$IDX_OLDUNIT++){
						if($ARR_OLDUNIT_KODE[$IDX_OLDUNIT]==$ceroldunit){
							$ya="selected='selected'";
						}else{
							$ya="";
						}
				?>
					<option <?php echo $ya;?> value="<?php echo $ARR_OLDUNIT_KODE[$IDX_OLDUNIT];?>"><?php echo $ARR_OLDUNIT_NAME[$IDX_OLDUNIT];?></option>
				<?php
					}
				?>
			</select>
		<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate Expired Date</strong></td>
        <td width="713">
			<input type="text" id="datepicker5" name="datepicker5" value="<?php echo $datepicker5;?>"/>
			<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker5').focus();" align="top">
			<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
		</td>
      </tr>
      
      <tr style="display:none;">
        <td valign="top"><strong>Weighting</strong></td>
        <td>
        <select name="weighting">
        <option value=""></option>
        <?php
			for ($i=1;$i<=4;$i++){
				if($i==$weight){$ya="selected";}else{$ya="";}
		?>
		<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
		<?php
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
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogcertificate.php?empid=<?php echo $empid;?>'">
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
</body>
</html>