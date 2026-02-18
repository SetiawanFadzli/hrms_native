<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");	
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$keico_username = getMyCookies("keico_username");
	//============================
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Memorandum";
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:$valuemenu");
		exit();
	}	
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$jenis=$_POST['jenis'];
		$isi=$_POST['isi'];
		$nomemo=$_POST['nomemo'];
		$nomemo2=$_POST['nomemo2'];
		
		if ($_POST["save"]) save();
		
		$empid='';
		$time='00:00';
		$time2='00:00';
	}else{
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$jenis=$_POST['jenis'];
		$isi=$_POST['isi'];
		$nomemo=$_POST['nomemo'];
		$nomemo2=$_POST['nomemo2'];
	}

	if($_GET['action']=="edit"){
		$empid = $_GET['empid'];
		$nomemo = $_GET['nomemo'];
		$nomemo2 = $_GET['nomemo'];
		$query="select * from `tbempmemorandum` where `nomemo`='$nomemo'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid = $r['empid'];
		
		$dateList = $r['date'];
		$flag2=$r['flag2'];
		$datet=$r['tgl'];
		$jenis=$r['jenismemo'];
		$isi=$r['isi'];
	}
	
	if($_GET['action']=="edit"){
		$nomemo = $_GET['nomemo'];
	}else{
		if(strtolower($jenis)=="sp1"){
			$nomemo = "SP1";
		}else if(strtolower($jenis)=="sp2"){
			$nomemo = "SP2";
		}else if(strtolower($jenis)=="sp3"){
			$nomemo = "SP3";
		}else{
			$nomemo="";	
		}
		$nomemo.=date("YmdHis");
	}

	if($_POST['reload']){
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$jenis=$_POST['jenis'];
		$nomemo=$_POST['nomemo'];
		$nomemo2=$_POST['nomemo2'];
		$isi=$_POST['isi'];
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind()'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	function save() {
		global $msg; global $empid;global $datet;global $jenis;global $isi;global $updated;global $keico_username;global $nomemo;global $nomemo2;

		$updated = date("Y-m-d");
		$query = "Select * from `tbempmemorandum` where `nomemo` = '$nomemo2'";
		$mysql = sql_query($query);
		$row = sql_num_rows($mysql);
		
		if($row > 0){
			$query = "delete from `tbempmemorandum` where `nomemo` = '$nomemo2'";
			$mysql = sql_query($query);				

			$hasil = sql_query("INSERT INTO `tbempmemorandum`(nomemo, empid, jenismemo, tgl, isi, updated, username, approved, flag2)VALUES(
			'$nomemo','$empid','$jenis','$datet','$isi', '$updated', '$keico_username', '', 'Manual')");
			
			
		
		}else{			
			$hasil = sql_query("INSERT INTO `tbempmemorandum`(nomemo, empid, jenismemo, tgl, isi, updated, username, approved, flag2)VALUES(
			'$nomemo','$empid','$jenis','$datet','$isi', '$updated', '$keico_username', '', 'Manual')");
			
			$s = "INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `letterno`, `datem`, `descr`, `weighting`, `updated`, `username`, `flag2`) VALUES (
			'$empid', '$jenis', '$nomemo', '$datet', '$isi', '', '$updated', '$keico_username', 'Manual')";
			
			sql_query($s);
		}
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}													
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbempmemorandum.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
	if(empty($time)) $time="00:00";
  	if(empty($datet)){$datet=date("Y-m-d");}
	
	if(empty($time2)) $time2="00:00";
  	if(empty($datet2)){$datet2=date("Y-m-d");}
	
	$arrMonth=array("01"=>"Januari","02"=>"Febuari","03"=>"Maret","04"=>"April","05"=>"Mei","06"=>"Juni","07"=>"Juli","08"=>"Agustus","09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember");
?>
<html>
	<head>
		<title>Employee -> Memorandum</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$( "#datet" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datet2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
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
			
			function tanyasave(){
				var id=document.getElementById("empid").value.replace(" ","");
				var jenis=document.getElementById("jenis").value.replace(" ","");
				
				if(id!="" && jenis!=""){
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}else{
						return false;	
					}
				}else{
					alert('Required is empty..');	
					return false;
				}
			}
			
			function showDefault(){
				document.getElementById("container").style.visibility="visible";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.visibility="hidden";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}

			buttonClicked=false;

			function cekValue(){
				var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
				var hour1=document.getElementById("time").value;
				var hour2= document.getElementById("time2").value;
				HH1="";MM1="";HH2="";MM2="";
				
				if(hour1.replace(" ","") == "") hour1="00:00";
				if(hour2.replace(" ","") == "") hour2="00:00";
				
				var search1=hour1.search(":");
				var search2=hour2.search(":");
				
				if(search1 != -1){
					var times1=hour1.split(":");
					HH1=times1[0];
					MM1=times1[1];
					
					if(HH1.length==0) HH1="00";
					if(HH1.length==1) HH1="0"+HH1;
					if(MM1.length==0) MM1="00";
					if(MM1.length==1) MM1="0"+MM1;
					
					if(parseFloat(HH1) > 23) HH1="23";
					if(parseFloat(HH1) < 1) HH1="00";
					if(parseFloat(MM1) > 59) MM1="59";
					if(parseFloat(MM1) < 1) MM1="00";
				}else{
					HH1="00";
					if(parseFloat(hour1) > 59){MM1="59";}
					else if(parseFloat(hour1) < 1) {MM1="00";}
					else{MM1=parseFloat(hour1);}
					
					var minute1=parseFloat(MM1)+'';
					if(minute1.length == 1) MM1="0"+parseInt(MM1);
				}
				
				if(search2 != -1){
					var times2=hour2.split(":");
					HH2=times2[0];
					MM2=times2[1];
					
					if(HH2.length==0) HH2="00";
					if(HH2.length==1) HH2="0"+HH2;
					if(MM2.length==0) MM2="00";
					if(MM2.length==1) MM2="0"+MM2;
					
					if(parseInt(HH2) > 23) HH2="23";
					//if(parseInt(HH2) < 1) HH2="00";		
					if(parseInt(MM2) > 59) MM2="59";
					if(parseInt(MM2) < 1) MM2="00";
				}else{
					HH2="00";
					if(parseFloat(hour2) > 59){MM2="59";}
					else if(parseFloat(hour2) < 1) {MM2="00";}
					else{MM2=parseFloat(hour2);}
					
					var minute2=parseFloat(MM2) + '';
					if(minute2.length == 1) MM2="0" + parseInt(MM2);
				}
				
				document.getElementById("time").value=HH1+":"+MM1;
				document.getElementById("time2").value=HH2+":"+MM2;
			}
		</script>
	</head>
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Memorandum Employee</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbempmemoranduma.php" name="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Memorandum Information</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr>
							<td width="162" height="25"><strong>Employee ID</strong>
								<span style="color:#F00000">*</span>
							</td>
							<td colspan="2" >
								<?php
									if(strtolower($keico_username) != "everyone"){		
								?>
										<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
										<?php 
											$query="select * from `tbarawdata` where `empid`='$empid' and `datet` = '$datet' and `time` = '$time'";
											$mysql=sql_query($query);
											$r=sql_fetch_array($mysql);	
											
											if($r["approved"] == '' || $r["approved"] == ' '){
												if($flag2<>'SYSTEM'){
										?>    
													<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
										<?php
												}
											}
									}else{
										?>
										<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td colspan="3">
								<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Memorandum Type</strong>
								<span style="color:#F00000">*</span>
							</td>
							<td>
								<?php
									if($flag2=='SYSTEM'){
								?>
										<input type="text" value="<?php echo $jenis;?>" readonly='readonly'/>
								<?php
									}else{
								?>
										<select name="jenis" id="jenis" onChange="frmTAS.submit();">
											<option value=""></option>
											<?php 
												$arrJenis=array(1 => "SP1", "SP2", "SP3");
												
												for($i=1; $i <= count($arrJenis); $i++){
													$ya=(strtolower($jenis)==strtolower($arrJenis[$i]))?"selected":"";
													echo "<option value=\"".$arrJenis[$i]."\" $ya> ".$arrJenis[$i]."</option>";
												}                
											?>
										</select>
								<?php
									}
								?>
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td height="25"><strong>Number</strong></td>
							<td>
								<input name="nomemo" type="text" id="nomemo" size="34" value="<?php echo $nomemo;?>" style="background:#FFF" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>>
								<input type="hidden" name="nomemo2" id="nomemo2" value="<?php echo $nomemo2;?>">
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td width="162" height="25">
								<?php
									if($flag2=='SYSTEM'){
								?>
										<strong>Month</strong>
								<?php
									}else{
								?>
										<strong>Date</strong>
								<?php
									}
								?>
							</td>
							<td width="409">
								<input type="text" name="datet" value="<?php if($flag2=='SYSTEM'){ echo $arrMonth[substr($datet,5,2)]; }else{ echo $datet; }?>" <?php if($flag2<>'SYSTEM'){ echo " id='datet' onFocus='this.select();'";}else{ echo "readonly='readonly'";} ?> onKeyPress="return DateValue(event)">
								<?php
									if($flag2<>'SYSTEM'){
								?>
										<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top">
								<?php
									}
								?>
								<input type="hidden" name="datet3" id="datet3" value="<?php echo $datet3;?>">
							</td>
							<td width="1">&nbsp;</td>
							<td width="252">&nbsp;</td>
						</tr>
						<?php
							if($flag2=='SYSTEM'){
						?>
						<tr>
							<td height="25" valign="top" style="padding-top: 8px;"><strong>Date List</strong></td>
							<td>
								<label for="dateList"></label>
								<textarea name="dateList" id="dateList" cols="45" rows="5" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>><?php echo $dateList;?></textarea>
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<?php
							}
						?>
						<tr>
							<td height="25" valign="top" style="padding-top: 8px;"><strong>Description</strong></td>
							<td>
								<label for="isi"></label>
								<textarea name="isi" id="isi" cols="45" rows="5" <?php if($flag2=='SYSTEM'){ echo "readonly='readonly'";}?>><?php echo $isi;?></textarea>
							</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td height="11"></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2"></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<?php 
									$query="select * from `tbempmemorandum` where `nomemo`='".$nomemo2."'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);
							
									if($r["approved"] != 'c'){
										if($flag2<>'SYSTEM'){
								?>
									<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php 
										}
									}

									if($flag2<>'SYSTEM'){
								?>
										<input type="submit" name="reload" value="Reload" class="button_other">
								<?php
									}
								?>
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbempmemorandum.php'" class="button_delete">
								<?php 
									if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}
								?>
								<span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<br /><br />
								&nbsp;&nbsp;&nbsp;* = Required</span>
								<?php
									if($flag2=='SYSTEM'){
								?>
										<span style="color:#F00000;font-weight:bold">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										<br /><br />
										&nbsp;&nbsp;&nbsp;This memorandum is created by system</span>
								<?php
									}
								?>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
		<?php printListEmp("frmTAS");?>
		
	</form>
	<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script> 
	</body>
</html>
