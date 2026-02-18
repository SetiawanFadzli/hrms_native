<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Courses/Training/Seminar Employee";
	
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
		$courses=$_POST['courses'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST["datepicker2"];
		$type=$_POST['typetra'];
		$place=$_POST['place'];
		$organizer=$_POST['organizer'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weight']);
		$score=$_POST['score'];
		$courses2=$_POST['courses2'];
		$date1=$_POST['date1'];
		$date2=$_POST["date2"];
		$place2=$_POST['place2'];
		$organizer2=$_POST['organizer2'];
		$n=$_POST['n'];
		$mode=$_POST['mode'];
		
		save();
	}
	
	//if($_GET['topic']){
	if($_GET['topic']){	
		$courses2 = $_GET['topic'];
		$date1 = $_GET['date1'];
		$date2 = $_GET['date2'];
		$organizer2 = $_GET['provider'];
		$place2 = $_GET['address'];
		//$query="select * from `tbemptraininga`";
		$query="select * from `tbemptraininga` where `empid` like '%$empid%' and `topic` like '$courses2%' ";
		$mysql=sql_query($query);
		//mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		//$r=sql_fetch_array($mysql);
			
		if($r){
			$courses=$r['topic'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$type=$r['typetra'];
			$place=$r['address'];
			$organizer=$r['provider'];
			$descr=$r['descr'];
			$weight=intval($r['weighting']);
			$score=$r['score'];
			$mode=$r['mode'];
			//$mode=$r['mode'];
		}
	}

	function save() {
	  	global $keico_username;global $now;global $empid;global $name;global $datepicker;global $datepicker2;global $place;
		global $organizer;global $courses;global $date1;global $date2;global $place2;global $organizer2;global $courses2;
		global $descr;global $msg;global $weight;global $score;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $type; global $n; global $mode;
		
		if(!empty($organizer2) || !empty($courses2) || !empty($place2) || !empty($date1) || !empty($date2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			//if($authorized==1){
			if ($authorized==1){
				$query="UPDATE `tbemptraininga` SET updated='$now', `username`='$keico_username', `topic`='$courses', ";
				$query.="`datefr`='$datepicker', `datetl`='$datepicker2', `typetra`='$type', `descr`='$descr', `address`='$place', ";
				$query.="`provider`='$organizer', `weighting`='$weight', `score`='$score', `mode`='$mode' where `empid`='$empid' and ";
				$query.="`datefr`='$date1' and `datetl`='$date2' and `topic`='$courses2'";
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
				$query="INSERT INTO `tbemptraininga` (`empid`, `topic`, `datefr`, `datetl`, `typetra`, `address`, `provider`, `descr`, ";
				$query.="`weighting`, `score`, `updated`,`username`,`mode`) VALUES ('$empid', '$courses', '$datepicker', '$datepicker2', '$type', '$place', ";
				$query.="'$organizer', '$descr', $weight, '$score', '$now','$keico_username','$mode')"; 
				$aktif=0; 
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
		// echo "147 =>".$query."<br/>";
		// exit;
		
		$hasil=sql_query($query);    
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}
				//for($i=0;$i<=$n=-1;$i++){
				for ($i=0; $i<=$n-1; $i++){ //upload file-nya
					$upload=1;
					$fileNamer = $empid."_".$_FILES['userfile'.$i]['name'];   // membaca nama file yang diupload
					$fileSizer = $_FILES['userfile'.$i]['size'];	// membaca ukuran file yang diupload			  
					$tmpNamer  = $_FILES['userfile'.$i]['tmp_name'];  // nama file temporary yang akan disimpan di server					  
					$file_typer=$_FILES['userfile'.$i]['type'];	
					$tmpNamers=explode(".", $fileNamer);
					
					if(strtolower($tmpNamers[count($tmpNamers) - 1]) == "pdf") { // menggabungkan nama folder dan nama file
						$uploaddir="doc/applicant/";
						$file_typer="application/pdf";
					}else if(strtolower($tmpNamers[count($tmpNamers) - 1]) == "doc" || 
					   strtolower($tmpNamers[count($tmpNamers) - 1]) == "docx"){
						$uploaddir="doc/applicant/";
						$file_typer="application/doc";
					}else if(strtolower($file_typer) == "jpeg" || strtolower($file_typer) == "gif" || strtolower($file_typer) == "png" || strtolower($file_typer) == "jpg") {
						$uploaddir.="picture/";
					}else{
						$upload=0;
					}
					 
					 if($upload == 1){
						$uploadfile = $uploaddir . $fileNamer;	
						
						if ($fileSizer > 0){// proses upload file ke folder 'data'
							if (move_uploaded_file($tmpNamer, $uploadfile)){						  
								$query="INSERT into `tbtraupload` (`USER_CODE`,`FILE_NAME`,`FILE_SIZE`,`FILE_TYPE`,`TRAINING_CODE`)";
								$query.=" VALUES('$empid','$uploadfile','$fileSizer','$file_typer','$courses')";
								
								sql_query($query);
							}else{
								echo "File ".$fileName." Upload Failed<br>";
							}
						}
					}
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplogtraining.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
	//$property="style='background:#FFF' readonly='readonly'";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d");}
	//if(empty($datepicker2)){$datepicker2=date("Y-m-d");}
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<head>
		<title>Employee -> Courses / Training / Seminars</title>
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
			});
	
			function cekDate(varID, varID2){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var el2= document.getElementById(varID2);
				var M= el.value.match(re);
				var M2= el2.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				if(!M2){alert('Date not valid..'); return false;}
				return compareDate("datepicker", "datepicker2");
			}
	
			function compareDate(varID, varID2){
				if(document.getElementById(varID).value > document.getElementById(varID2).value){
					alert('Cek date from and date until..'); 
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
				var a=document.getElementById("courses").value;
				var b=document.getElementById("place").value;
				var c=document.getElementById("organizer").value;
				var d=document.getElementById("descr").value;
				var e=document.getElementById("type").value;
				
				if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2");
			}
	
			function show(){
			   var n = document.frmTable.jumfile.value; //dwdwdw
			   var i;
			   var string = "";
			   
			   for (i=0; i<=n-1; i++){
				  string = string + "Choose File: <input name=\"userfile"+ i + "\" type=\"file\"><br>";
			   }
				
				document.getElementById('selectfile').innerHTML = string;
				document.frmTable.n.value = n;
			}
		</script>
	</head>
	<!--FORM=======================================================================================================================================================================-->
	<body>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Training Log</div>
		<form action="<?php $_SERVER["PHP_SELF"]; ?>?menu=tbemptraininga.php" method="post" name="frmTable" enctype="multipart/form-data">
			<div style="border:1px solid #CCC; width:850px; overflow:auto;margin-top:20px;">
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
						<!--<Td scope="row"><strong>Company</strong></td>-->
						<td scope="row"><strong>Company</strong></td>
						<td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
						<td><strong>Job Description</strong></td>
						<td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
					</tr>
					<tr>
						<!--<td></td>-->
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
						<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Training Information</strong></td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Topic</strong></td>
						<td width="713">
							<input name="courses" type="text" id="courses" size="30" value="<?php echo $courses;?>" onKeyPress="return NotCharSpecial(event)" />
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="courses2" id="courses2" value="<?php echo $courses2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							<!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
							<!--<input id="datepicker2" name="datepicker2" type="text" class="slimpicker" value="<?php echo $datepicker2;?>" />-->
							<input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
							<input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
						</td>
					</tr>
					
					<tr>
						<td height="27"><strong></strong></td>
						<td>
							<input name="mode" value="1" type="radio" <?php if($mode==1){echo "checked='checked'";}?>/>&nbsp;<strong>Internal</strong>
							<input name="mode" value="2" type="radio" <?php if($mode==2){echo "checked='checked'";}?>/>&nbsp;<strong>External</strong>
						</td>
					</tr>
					<!--<tr>-->
					<tr>
						<!---<td height="27"></td>-->
						<td height="27"><strong>Type</strong></td>
						<td>
							<span style="padding:0">
								<select name="typetra" id="type">
									<option value=""> ===Select One=== </option>
									<?php
										$query="select * from `tbtratypea`";
										$mysql=sql_query($query);
										//
										while($r=sql_fetch_array($mysql)){				
											$ya=(strtolower($r['trainingname'])==strtolower($type))?"selected":"";
											echo "<option value=\"".$r['trainingname']."\" $ya> ".$r['trainingname']."</option>";
										}
									?>
								</select>
								<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span> 
								<!--<span style="vertical-align:top;color:#F0000">-->
							</span>
						</td>
					</tr>
					<tr>
						<td valign="top">
							<strong>Place</strong>
						</td>
						<td>
							<textarea name="place" cols="35" rows="3" id="place" onKeyPress="return NotCharSpecial(event)"><?php echo $place;?></textarea>
							<input type="hidden" name="place2" id="place2" value="<?php echo $place2; ?>"/>
						</td>
					</tr>
					<tr>
						<td height="27" valign="middle"><strong>Organizer</strong></td>
						<td>
							<input name="organizer" type="text" id="organizer" size="35" value="<?php echo $organizer;?>" onKeyPress="return NotCharSpecial(event)" />
							<input type="hidden" name="organizer2" id="organizer2" value="<?php echo $organizer2; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Description</strong></td>
						<td>
							<textarea name="descr" id="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Score</strong></td>
						<td><input name="score" type="text" value="<?php echo $score;?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/></td>
					</tr>
					<tr>
						<td>
							<strong>Document Image</strong>
						</td>
						<td>
							<!--<select name="jumfile" onchange="show()">-->
							<select name="jumfile" onChange="show()">
								<option value="1"></option>	
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6">6</option>
								<option value="7">7</option>
								<option value="8">8</option>
								<option value="9">9</option>
								<option value="10">10</option>
							</select> 
							<font style="color:red">Max 2MB (*.doc *.docx *.pdf)</font>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<input type="hidden" name="MAX_FILE_SIZE" value="20000000" />
							<div id="selectfile"></div>
							<input type="hidden" name="n"/>
						</td>
					</tr>
					<tr>
						<td height="27" style="display:none;"><strong>Weighting</strong></td>
						<td style="display:none;">
							<select name="weight">
								<option value=""></option>
								<?php
									//for($i=4;$i<=4;$i++){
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
			<!-- <div style="clear:boty; height:10px;"></div>-->
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
				<!--<table width="850">-->
					<tr>
						<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
							<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php $_SERVER["PHP_SELF"]; ?>?menu=tbemplogtraining.php&empid=<?php $empid;?>'">
							<?php 
								if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}
								//if(!empty($msg)){echo "&nbsp;&nbsp;
							?>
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
	<!--END FORM========================================================================================================================================-->
</html>