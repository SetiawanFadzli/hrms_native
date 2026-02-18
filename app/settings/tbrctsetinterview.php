<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistholidaya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Holiday";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbrctsetinterview.php");exit();}
	
	if ($_GET["id"]==""){
		$idinterview=date("Ymdhis");	
	}else{
		$idinterview=date("Ymdhis");
		$getEdit = $_GET['id'];	
	}
	
	if ($_POST["save"]){
		$step = $_POST['step'];
		$idinterview=$_POST['idinterview'];
		$idinterview2=$_POST['idinterview2'];		
		$descr=$_POST['descr'];
		$name=$_POST['name'];
		$getEdit = $_POST["id"];		
		
		save();
	}else{
		$idinterview= $_GET['id'];
		$getEdit = $_GET['id'];
		$name = $_GET['name'];
		$sqlquery="SELECT * FROM `tbrctsetinterview` WHERE `idinterview`='$idinterview' and `name`='$name'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$descr=$data['descr'];
			$step = $data['step'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $datepicker;global $reoccurrence;global $calculation;
		global $descr;global $updated;global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $name;global $idinterview; global $getEdit; global $step;

		if ($_POST['idinterview2']!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
					$sqlquery="UPDATE `tbrctsetinterview` SET `name`='$name', `descr`='$descr', `step` = '$step'";
					$sqlquery.=" WHERE `idinterview`='".$_POST['idinterview2']."'";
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
				$sqlquery="INSERT INTO `tbrctsetinterview` (`idinterview`, `name`, `descr`, `step`) VALUES ('$idinterview', '$name','$descr', '$step')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $idinterview);
				}else{
					Log_User("Update", $hal, $idinterview." => ".$idinterview);
				}						
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tblistrctsetinterview.php';</script>";
				
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
		clear();
	}
	
	function clear(){
		clearMyCookies("idinterview");
	}
	
?>
<html>
	<head>
		<title>Table -> Set Interview</title>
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
			
			function cekDate(varID, varID2){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
			}
			
			function tanyasave(){
				var a=document.getElementById("idinterview").value.replace(" ","");
				var b=document.getElementById("step").value.replace(" ","");
				var c=document.getElementById("name").value.replace(" ","");
				
				if(a=="" || b=="" || c==""){
					if(a==""){
						document.getElementById("idinterview").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("idinterview").setAttribute("style","1px solid #CCC");
					}
					
					if(b==""){
						document.getElementById("step").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("step").setAttribute("style","1px solid #CCC");
					}
					
					if(c==""){
						document.getElementById("name").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("name").setAttribute("style","1px solid #CCC");
					}
					alert('Required is empty..');
					return false;
				}
			}
		</script>
	</head>
	<!--FORM====================================================================================================================-->
	<body>
		<p class="title_top_content">Interview Setting</p>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbrctsetinterview.php">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="126" height="27">
							<strong>ID Interview</strong>
						</td>
						<td width="786">
							<input name="idinterview" type="text" id="idinterview" value="<?php if($_GET['id'] <> ""){echo $idinterview = $_GET['id'] ;}else{echo $idinterview = date("Ymdhis");}?>" readonly>
							<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
						</td>
						<input type="hidden" name="idinterview2" id="idinterview2" value="<?php echo $getEdit;?>">	
					</tr>
					<tr>
						<td height="27">
							<strong>Step</strong>
						</td>
						<td>
							<select name="step" id="step">
								<option></option>
								<?php 
									for($a=1;$a<=10;$a++){
										if($a==$step){$ya="selected";}else{$ya="";}
											echo "<option value=\"$a\" $ya> $a</option>";			
									}
								?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27" valign="top">
							<strong>Interview Name</strong>
						</td>
						<td>
							<input type="text" name="name" id="name" value="<?php echo $name;?>">
							<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
						</td>
					</tr>
					<tr>
						<td height="27">
							<strong>Description</strong>
						</td>
						<td>
							<textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>
						</td>
					</tr>      
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
				<label for="step"></label>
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
							<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tblistrctsetinterview.php'">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
						</td>
					</tr>
					<tr>
						<th height="5" class="asADS" scope="row"></th>
					</tr>
				</table>
			</div>
		</form>
	</body>
	<!--END FORM====================================================================================================================-->
</html>

