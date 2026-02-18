<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();
	
	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
<?php
	$toprocess=$_POST["toprocess"];

	// echo "28 =>".$toprocess."<br/>";
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==3){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}
	
	if($_POST["download1"]){
		
		if($_POST['toprocess']==1){
		}elseif($_POST['toprocess']==2){
		}elseif($_POST['toprocess']==3){
		}elseif($_POST['toprocess']==4){
		}elseif($_POST['toprocess']==5){
		}elseif($_POST['toprocess']==6){
		}elseif($_POST['toprocess']==7){
		}elseif($_POST['toprocess']==8){
		}elseif($_POST['toprocess']==9){
			// $myfile="common/bin/training.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==10){
			// $myfile="common/bin/skill.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==11){
			// $myfile="common/bin/test result.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==12){
			// $myfile="common/bin/contract.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==13){
			// $myfile="common/bin/Equipment.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==14){
			// $myfile="common/bin/other.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==15){
			
			header("location:app/settings/expbenefitbik.php");
		}
	} 
	
	
	if ($_POST["process"]){	
		$empid=str_replace("*", "", $_POST["empid"]);	
		$from_month=str_replace("*", "", $_POST["from_month"]);
		$from_years=str_replace("*", "", $_POST["from_years"]);
		$deptid=str_replace("*", "", $_POST['deptid']);
		$titleid=str_replace("*", "", $_POST['titleid']);
		$separator=$_POST['separator'];
		$rectification=intval($_POST['rectification']);
		$toprocess=$_POST['toprocess'];
		
		$param="empid=$empid&month=$from_month&years=$from_years&company=$companyid&dept=$deptid&title=$titleid";
		$param.="&separator=$separator&rectification=$rectification";
		
		if(strtolower($toprocess)=="personal_data"){
			echo "<script>window.open('app/employee/export_file/export.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="photo"){
			echo "<script>window.open('app/employee/export_file/export_photo.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="pendidikan"){
			echo "<script>window.open('app/employee/export_file/export_pendidikan.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="sosial_media"){
			echo "<script>window.open('app/employee/export_file/export_medsos.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="alamat"){
			echo "<script>window.open('app/employee/export_file/export_alamat.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="identitas_lainnya"){
			echo "<script>window.open('app/employee/export_file/export_identitas_lainnya.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="certificate"){
			echo "<script>window.open('app/employee/export_file/export_certificate.php?" . $param . "', '_blank')</script>";
		}
		
		if(strtolower($toprocess)=="diklat_instansi"){
			echo "<script>window.open('app/employee/export_file/export_diklatinstansi.php?" . $param . "', '_blank')</script>";
		}
		
		
		if(strtolower($toprocess)=="diklat_penjenjangan"){
			echo "<script>window.open('app/employee/export_file/export_diklatpenjenjangan.php?" . $param . "', '_blank')</script>";
		}
	}
	
	function findArray($value, $arr){
		$str=strtolower($value);
		$find=array_search($str, $arr["id"]);
		
		if($find > 0){
			if($find > 0) $str=$arr["full"][$find];
		} else {
			$find=array_search($str, $arr["name"]);
			
			if($find > 0){
				if($find > 0) $str=$arr["full"][$find];
			} else {
				$find=array_search($str, $arr["str"]);	
				if($find > 0) $str=$arr["full"][$find]; else $str=$value;
			}
		}
		return $str;
	}
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
	if ($prc==1){
	//if($prc==1){
		//echo "success : ".$yes."<br/>";
		//echo "failed :".$failed."<br/>";
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data To CSV</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempexpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr style="display:none">
							<td width="125" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Export</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										/*$arr=array(1 => "Personal_Data","Alamat","Diklat","Photo", "Identitas_Lainnya", 
													"Media_Sosial", "Pendidikan", "Sertifikasi_Kompetisi");*/
										$arr=array(1 => "Personal_Data","Photo","Pendidikan","Sosial_Media","Alamat","Identitas_Lainnya","Certificate","Diklat_Instansi","Diklat_Penjenjangan");
										for ($i=1; $i <= count($arr); $i++){
											$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
												echo "<option value=\"$arr[$i]\" $ya> $arr[$i]</option>";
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
				<!--<div>-->
				
				<!--div style="clear:both; height:10px;"-->
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<!--<table width="850" border="0" cellspacing="2" cellpadding="2">-->
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
							<!--<td height="30" class="title_in_box2">-->
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input style="display:none" type="button" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
			<!--<form>-->
			<!--<script>
			<!--</form>-->
			<script>
			//$(document).ready(function(e){
				$(document).ready(function(e) {
					$("input[name='download1']").click(function(){
						var target=$("select[name='toprocess']").val();
						// alert(target);
						if(target=="Negara/Provinsi/Kota/Kabupaten"){
							window.open('settings.php?menu=expbenefitbik.php', '_blank');
						}else{
							if(target == "Personal_Data"){
								window.open('settings.php?menu=tbtexporta.php&target=' + target, '_blank');
							}else {
								alert('Please select criteria first.');	
							}
						}
					});
				});
			</script>
		</body>
		<!--<body>END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>
<!--html-->