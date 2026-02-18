<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtimpexca.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Import MS. Excel";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table - Import MS. Excell to Data</title>
<?php echo $grabber; ?>
</head>
<?php	
	$toprocess=$_POST["toprocess"];
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==2){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==3){
		$ya1=""; $ya2=""; $ya3="selected";
		$ya4="";$ya5="";
	}else if($toprocess==4){
		$ya1=""; $ya2=""; $ya3="";
		$ya4="selected";$ya5="";
	}else if($toprocess==5){
		$ya1=""; $ya2=""; $ya3="";
		$ya4="";$ya5="selected";
	}
	
	if($_POST['example']){
		if ($toprocess == 1){
			$url='common/bin/temp_bank.xls';
		}else if($toprocess == 2){
			$url='common/bin/temp_education.xls';
		}else if($toprocess == 3){
			// $url='common/bin/temp_division.xls';
		}else if($toprocess == 4){
			$url='common/bin/temp_department.xls';
		}else if($toprocess == 5){
			$url='common/bin/temp_title.xls';
		}	
		
		echo "<iframe src=\"$url\" style=\"display: none;\"></iframe>";
	}
	
	if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		// ========================================================
		// Diperbaharui oleh bon
		// Agar bisa membaca format excell 2003 ke atas
		// ========================================================
		
		
		$yes=0;
		$no=0;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){			
			$arr=array();
			$n=0;
			
			if($toprocess == 3){
				$query="SELECT * FROM `tbtcompanya`";
				
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$n++;
					$arr["id"][$n]=strtolower($r["companyid"]);
					$arr["name"][$n]=strtolower($r["companyname"]);
					$arr["full"][$n]=$r["companyid"] . "," . $r["companyname"];
					$arr["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
				}
			}else if($toprocess == 4){
				$query="SELECT * FROM `tbtdivisiona`";
			
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$n++;
					$arr["id"][$n]=strtolower($r["divisionid"]);
					$arr["name"][$n]=strtolower($r["divisionname"]);
					$arr["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
					$arr["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);
				}
			}else if($toprocess == 5){
				$query="SELECT * FROM `tbtdepta`";
			
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$n++;
					$arr["id"][$n]=strtolower($r["deptid"]);
					$arr["name"][$n]=strtolower($r["deptname"]);
					$arr["full"][$n]=$r["deptid"] . "," . $r["deptname"];
					$arr["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
				}
			}	
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			// Baca data dimulai dari baris ke-2
			for ($row = 2; $row <= $highestRow; $row++) {
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $row);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess == 1){
					$query="INSERT INTO `tbtbanka` (`bankid`, `bankname`, `branch`, `bankaddr`, `updated`, 
							`username`) VALUES (";
					
					for ($j=0; $j < 4; $j++){
						$query.="'" . $value[$j] . "', ";
					}
					
					$query.="'$date', '$user')";
				} else if ($toprocess == 2) {
					$query="INSERT INTO `tbteducationa` (`eduid`, `grade`, `descr`, `updated`, `username`) 
							VALUES (";
					
					for ($j=0; $j < 3; $j++){
						$query.="'".$value[$j]."', ";
					}
					
					$query.="'$date', '$user')";
				} else if ($toprocess == 3) {
				
					
					$query="INSERT INTO `tbtdivisiona` (`divisionid`, `divisionname`, `branchfrid`, `updated`, 
							`username`) VALUES (";
					
					for ($j=0; $j < 3; $j++){
						if($j == 2)	$value[$j]=findArray($value[$j]);
						
						$query.="'" . $value[$j] . "', ";
					}
					
					$query.="'$date', '$user')";
						
				} else if ($toprocess == 4) {
					$query="INSERT INTO `tbtdepta` (`deptid`, `deptname`, `branchfrid, `companyid`, `updated`, 
							`username``) VALUES (";
					
					for ($j=0; $j < 3; $j++){
						if($j == 2)	$value[$j]=findArray($value[$j]);
						
						$query.="'".$value[$j]."', ";
					}
					
					$query.="'$company', '$date', '$user')";
				} else if ($toprocess == 5) {
					$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `branchfrid`, `companyid`, `updated`, 
							`username`) VALUES (";
					
					for ($j=0; $j < 3; $j++){
						if($j == 2)	$value[$j]=findArray($value[$j]);
						
						$query.="'".$value[$j]."', ";
					}
					
					$query.="'$company', '$date', '$user')";
				}
				
				$sql=sql_query($query);
				if($sql) $yes++; else $no++; 
			}
		}
	}
	
	function findArray($value){
		global $arr;
		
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
	
	$hal="Table Import Data";
	
	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='tbtimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again..";
	}else{
?>
<body>
<p class="title_top_content">Import Data From MS. Excel</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Data Selector</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="125" height="25" valign="top"><strong>Import File</strong></td>
        <td height="25" valign="top"><input type="file" name="files" id="files"></td>
      </tr>
      <tr valign="top">
        <td><strong>Import To</strong></td>
        <td>
          <select name="toprocess" id="toprocess" style="width: 150px;">
            <option value="division" <?php echo $ya3;?>>Division</option>
            <option value="department" <?php echo $ya4;?>>Department</option>
            <option value="title" <?php echo $ya5;?>>Title</option>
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
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Control Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
     		<input type="submit" name="process" class="button_add" id="process" value="Process">
            <input type="button" name="example" class="button_delete" id="example" value="Example Download"/>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
<script>
	$(document).ready(function(e) {
		$("input[name='example']").click(function(){
			var target=$("select[name='toprocess']").val();
			// alert('Tes');
			if(target != ""){
				window.open('settings.php?menu=tbtexporta.php&target=' + target, '_blank');
			} else {
				alert('Please select criteria first.');	
			}
		});
	});
</script>
</body>
<?php }?>
</html>