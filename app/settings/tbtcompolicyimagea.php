<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu	=	"tbtcompolicyimagea.php";
	$fndmenu	=	intval(array_search($valuemenu,$arrmenu));
	$hal		=	"Table Company Policy"; 
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtcompolicyimagea.php");exit();}

	if ($_POST["save"]){
		$datepicker		=	$_POST['datepicker'];
		$reoccurrence	=	$_POST['reoccurrence'];
		$calculation	=	$_POST['calculation'];
		$descr			=	$_POST['descr'];
		$year_selected	=	$_POST['year_selected'];
		$name			=	$_POST['name'];
		$id				=	date("YmdHis");
		$count			=	$_POST['count'];
		$type			=	$_POST['type'];
		$nameimg		=	$_POST['nameimg'];
		
		save();
	}else{
		$sqlquery		=	"SELECT * FROM `tbtcompimagepolicya`";
		$Rquery			=	sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$count		=	$data['count'];
			$type		=	$data['type_image'];
			$nameimg	=	$data['name'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $datepicker;global $reoccurrence;global $calculation;
		global $descr;global $updated;global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $name; global $id; global $count; global $type; global $nameimg;
	
		if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){
			$sql		=	"TRUNCATE TABLE `tbtcompimagepolicya`";
			sql_query($sql);
			
			$sqlquery	=	"INSERT INTO `tbtcompimagepolicya` (`ID`, `count`, `type_image`,";
			$sqlquery.=		"`username`, `updated`, `name`) VALUES ('$id', '$count', '$type', '$keico_username', '$now', '$nameimg')";
			$aktif		=	0;
		}else{
			$msg	=	"You don't have access to write data..";	
			echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
		}
		
		$hasil=sql_query($sqlquery);
		
		if ($hasil){ 
			echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtcompolicyimagea.php';</script>";
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
	<head>
		<title>Table -> Holiday</title>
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
				var a=document.getElementById("descr").value.replace(" ","");
				var b=document.getElementById("calculation").value.replace(" ","");
				
				if(a!="" || b!=""){
					if(confirm("Do yo want to save data ?")){
						return cekDate('datepicker');
					}else{
						return false;
					}
				}else{
					alert('Required is empty..');
					return false;
				} 
			}
		</script>
	</head>

	<body>
		<p class="title_top_content">Company Policy</p>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtcompolicyimagea.php">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Company Policy Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<!--<tr>
						<td width="126" height="27"><strong>With front name</strong></td>
						<td width="786"><input type="radio" name="fName" id="fName" value="<?php echo $fName;?>"> Yes <input type="radio" name="fName" id="fName" value="<?php echo $fName;?>"> No</td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Name</strong></td>
						<td width="786"><input type="text" name="name" id="name" value="<?php echo $name;?>"></td>
					</tr>-->
					<tr>
						<td width="126" height="27"><strong>Name Image</strong></td>
						<td width="786"><input type="text" name="nameimg" id="nameimg" value="<?php echo $nameimg;?>"></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Count Image</strong></td>
						<td width="786"><input type="text" name="count" id="count" value="<?php echo $count;?>"></td>
					</tr>
					<tr>
						<td height="27" valign="top"><strong>Type Image</strong></td>
						<td>
							<input type="text" name="type" id="type" value="<?php echo $type;?>"/>
							<input type="hidden" name="name" id="name" value="<?php echo $name;?>"><input name="reoccurrence" type="hidden" value="<?php echo $reoccurrence; ?>" maxlength="32" size="32">
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
				<span style="color:red; margin-left:5px; ">Put images of policy in folder (HRMS/image/companyPolicy) and named with number</span>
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
						<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistholidaya.php'">
						<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
						<span style="color:#F00000;font-weight:bold"><br /><br />
						  &nbsp;&nbsp;&nbsp;* = Required
						</span>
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

