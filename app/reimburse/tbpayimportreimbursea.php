<?php
	set_time_limit(3600);
	include "function_file/function_getsys.php";	
	require("function_file/function_crypt.php");
	include "function_file/function_importexcell.php";
	getSystem();
	
	$valuemenu="tbpayimportreimbursea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Import Reimburse";
	
	$username=getMyCookies('keico_username');
	$companyid=getMyCookies("companyselect_" . $username);
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST["process"]){		
		$criteria=$_POST["criteria"];
		$tipe_file=$_FILES['myfile']['type'];
		$path=$_FILES['myfile']['tmp_name'];
		$namafile=$_FILES['myfile']['name'];
		$fexst=file_exists ($path);
		$namafiles=str_replace(".txt","", strtolower($namafile));
		$namafiles=str_replace(".xls","", $namafiles);
		$nodeids=explode("_",$namafiles);		
		
		if (empty($criteria)){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Criteria empty.</span>";
		}else if(!$fexst){
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
			$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File not exists or empty.</span>";	
		}else{		
			require 'common/function/PHPExcel.php';
			require_once 'common/function/PHPExcel/IOFactory.php';
			
			if($tipe_file == "application/vnd.ms-excel" || $tipe_file == "application/xls"){
				$objPHPExcel = PHPExcel_IOFactory::load($path);
				$objWorksheet = $objPHPExcel->getActiveSheet();
				$worksheetTitle     = $objWorksheet->getTitle();
				$highestRow         = $objWorksheet->getHighestRow();
				$highestColumn      = $objWorksheet->getHighestColumn();
				$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
				$nrColumns = ord($highestColumn) - 64;
				
				$fail=0; $success=0;
				
				for ($i=2; $i <= $highestRow; $i++){
					if(strtolower($criteria) == "reimburse"){	
						$value=array();
						
						$n=1;
						for ($col = 0; $col < $highestColumnIndex; $col++) {
						   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
						   $value[$n] = $cell->getValue();
						   $n++;
						}	
						
						$letternum=date('YmdHis').$i;
						$empid=$value[1];
						$name=$value[2];
						$date=formatDate($value[3]);
						$component=$value[4];
						$descr=$value[5];
						$days=intval($value[6]);
						$amount=floatval(str_replace(",", "", $value[7]));
						
						$query="SELECT * FROM `tbpayreimbursea` WHERE `empid`='$empid' AND `date_treat`='$date'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						if($r){
							if($amount > 0 && $r["processed"] != "c"){
								$query="UPDATE `tbpayreimbursea` SET `approved`='', `acc`='', `stmnt`='$component', `desc1`=
										'$descr', `count_day1`='$days', `amount1`='$amount' WHERE `empid`='$empid' AND 
										`date_treat`='$date'";
							}
						} else {
							if($amount > 0){
								$query="INSERT INTO `tbpayreimbursea` (`no`, `empid`, `name`, `date_treat`, `stmnt`, 
										`desc1`, `count_day1`, `amount1`, `username`, `updated`) VALUES ('$letternum', 
										'$empid', '$name', '$date', '$component', '$descr', '$days', '$amount', 
										'$username', NOW())";
							}
						}
						
						$mysql=sql_query($query);
						if(sql_error($mysql))
							$fail++;
						else
							$success++;
					}
					
					$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
					$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;File has been process. Details Process:<br />";
					$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Success : {$success}.<br />";
					$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Fail : {$fail}.</span>";
				}
			}else{
				$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Note :</b><br />";
				$msg.="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;File Type not support.</span>";
			}
		}
	} // end action post=process
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Import Data</title>
<?php echo $grabber;?>
<script language="javascript">
function validData(){
	var a=document.getElementById("criteria").value.replace(" ", "");
	
	if (a == ""){
		alert ('Criteria is empty..');
		return false;
	}
	return showWait();
}

function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}

</script>
</head>

<body id="content">
<p class="title_top_content">Import Data Reimburse From MS. Excel</p>
<form action="benefit.php?menu=tbpayimportreimbursea.php" method="post" name="frmRead" enctype="multipart/form-data">
<div id="container">  
	<div style="border:1px solid #CCC; width:850px; overflow:hidden">
    	<table width="850" border="0" cellspacing="2" cellpadding="2">
            <tr>
                <td height="30" class="title_in_box2">Import Information</td>
            </tr>
            <tr>
                <td height="5"></td>
            </tr>
            <tr>
                <td class="asADS">
                    <table width="800" border="0" cellspacing="2" cellpadding="2">
                        <tr>
                            <td width="110" height="30"><strong>File Import</strong></td>
                            <td width="676" valign="top">
                                <input type="file" name="myfile" id="myfile" size="40" />
                            </td>
                        </tr>
                        <tr>
                            <td height="30"><strong>Import To</strong></td>
                            <td>
                                <select name="criteria" style="width:150px;">
                                    <option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
                                    <?php
                                    $arr=array(1 => "Reimburse");
                                    for ($i=1; $i <= count($arr); $i++){
                                        $ya=(strtolower($criteria) == strtolower($arr[$i]))?"selected":"";
                                        echo "<option value=\"$arr[$i]\" $ya> $arr[$i]</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                </td>
          </tr>
          <tr>
                <td height="5"></td>
          </tr>
    	</table>
  	</div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  	<table width="850" border="0" cellspacing="2" cellpadding="2">
    	<tr>
        	<td height="30" class="title_in_box2">Control And Information Form</td>
      	</tr>
      	<tr>
        	<td height="10"></td>
      	</tr>
      	<tr>
        	<td class="asADS">
        		<input type="submit" name="process" value="Process" class="button_add" />&nbsp;
                <input type="button" name="download" class="button_import" value="Download Example Format">
        		<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
      		</td>
      	</tr>
      	<tr>
        	<td height="10"></td>
      	</tr>
    </table>
  </div>
</div>
</form>
<script>
	$(document).ready(function(e) {
        $("input[name='download']").click(function(){
			var target=$("select[name='criteria']").val();
			
			if(target != ""){
				window.open('settings.php?menu=tbtexporta.php&target=' + target, '_blank');
			} else {
				alert('Please select criteria first.');	
			}
		});
    });
</script>
	<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px">
	<img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>