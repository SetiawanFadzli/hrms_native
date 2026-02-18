<?php
	set_time_limit(3600);
	include "function_file/function_getsys.php";	
	require("function_file/function_crypt.php");
	include "function_file/function_importexcell.php";
	include "app/payroll/import_file/salaryslip.php";
	include "app/payroll/import_file/salarytax.php";
	getSystem();
	
	$valuemenu="tbpayimportbenefita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Import Benefit";
	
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
			
			if(strtolower($criteria) == "salary slip"){
				$LVL=array();
				$query="SELECT * FROM `tbpayleveltrka`";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$n=0;
					for($i=1; $i <= 50; $i++){
						if(trim($r["desc" . $i]) != ""){
							$n++;
							$LVL[$r["leveltrk"]]["desc"][$n]=$r["desc" . $i];
							$LVL[$r["leveltrk"]]["ynarr"][$n]=substr($r["ynarr"], $i, 1);
							$LVL[$r["leveltrk"]]["parr"][$n]=substr($r["parr"], $i, 1);
							$LVL[$r["leveltrk"]]["taxarr"][$n]=substr($r["taxarr"], $i, 1);
							$LVL[$r["leveltrk"]]["tharr"][$n]=substr($r["tharr"], $i, 1);
							$LVL[$r["leveltrk"]]["tdarr"][$n]=substr($r["tdarr"], $i, 1);
							$LVL[$r["leveltrk"]]["disparr"][$n]=substr($r["disparr"], $i, 1);
						}
					}
				}
			}
			
			if ($tipe_file=="application/vnd.ms-excel" || $tipe_file=="application/xls"){
				$objPHPExcel = PHPExcel_IOFactory::load($path);
				$objWorksheet = $objPHPExcel->getActiveSheet();
				$worksheetTitle     = $objWorksheet->getTitle();
				$highestRow         = $objWorksheet->getHighestRow();
				$highestColumn      = $objWorksheet->getHighestColumn();
				$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
				$nrColumns = ord($highestColumn) - 64;
				
				$yn=array();
				$descr=array();
				$amounts=array();
				$LVL=array();
				$sqlquery="SELECT * FROM `tbpayleveltrka`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){	
					for ($i=1; $i <= 50; $i++) {
						if(strtolower($data["desc" . $i]) != ""){
							$num++;
							$descr[$data["leveltrk"]][$i]=$data["desc" . $i];
							$yn[$data["leveltrk"]][$i]=strtolower(substr($data["ynarr"], $i, 1));
							$LVL[$data["leveltrk"]]["disparr"][$i]=strtolower(substr($data["disparr"], $i, 1));
							$LVL[$data["leveltrk"]]["parr"][$i]=strtolower(substr($data["parr"], $i, 1));
							$LVL[$data["leveltrk"]]["tdarr"][$i]=strtolower(substr($data["tdarr"], $i, 1));
							$LVL[$data["leveltrk"]]["taxarr"][$i]=strtolower(substr($data["taxarr"], $i, 1));
							$LVL[$data["leveltrk"]]["tharr"][$i]=strtolower(substr($data["tharr"], $i, 1));
							
							if(decrypt($data["amount" . $i]) > 0) 
								$amounts[$data["leveltrk"]][$i]=floatval(decrypt($data["amount" . $i])); 
							else 
								$amounts[$data["leveltrk"]][$i]=0;
						}
					}
					
					$descr[$data["leveltrk"]][$num + 1]="Tunjangan PPH21";
					$yn[$data["leveltrk"]][$num + 1]="c";
					$amounts[$data["leveltrk"]][$num + 1]=0;
					$LVL[$data["leveltrk"]]["disparr"][$num + 1]="c";
					$LVL[$data["leveltrk"]]["parr"][$num + 1]="+";
					$LVL[$data["leveltrk"]]["tdarr"][$num + 1]="u";
					$LVL[$data["leveltrk"]]["taxarr"][$num + 1]="c";
					$LVL[$data["leveltrk"]]["tharr"][$num + 1]="c";
					
					$descr[$data["leveltrk"]][$num + 2]="PPH21";
					$yn[$data["leveltrk"]][$num + 2]="c";
					$amounts[$data["leveltrk"]][$num + 2]=0;
					$LVL[$data["leveltrk"]]["disparr"][$num + 2]="c";
					$LVL[$data["leveltrk"]]["parr"][$num + 2]="-";
					$LVL[$data["leveltrk"]]["tdarr"][$num + 2]="u";
					$LVL[$data["leveltrk"]]["taxarr"][$num + 2]="u";
					$LVL[$data["leveltrk"]]["tharr"][$num + 2]="u";
				}
				
				$n=1;
				for ($col = 3; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, 2);
				   $header[$n] = $cell->getValue();
				   $n++;
				}	
				
				$fail=0; $success=0;
								
				for ($i=3; $i <= $highestRow; $i++){
					$value=array();
						
					$n=1;
					for ($col = 0; $col < $highestColumnIndex; $col++) {
					   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
					   $value[$n] = $cell->getValue();
					   $n++;
					}	
						
					if(strtolower($criteria) == "salary slip"){	
						salary_slip();
					} else if(strtolower($criteria) == "tax salary"){
						tax_salary();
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
<title>Payroll -> Import Data</title>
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
<p class="title_top_content">Import Data Payroll From MS. Excel</p>
<form action="payroll.php?menu=tbpayimportprocessa.php" method="post" name="frmRead" enctype="multipart/form-data">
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
                                <select name="criteria" style="width:200px;">
                                    <option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
                                    <?php
                                    $arr=array(1 => "Salary Slip", "Tax Salary");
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
  
  <div style="color: red; font-weight: bold; font-style: italic; margin-top: 20px;">
  	* Only for periode 1 to 11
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