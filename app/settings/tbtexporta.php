<?php	
	set_time_limit(36000);
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");		
	require ("function_file/function_cutoff.php");	
	require_once "common/function/PHPExcel/IOFactory.php";
	require_once "common/function/phpexcelfunction.php";
	
	$target=$_GET["target"];
	$files=$_GET["files"];
	$periode=$_GET["periode"];
	
	
	if($target == "") exit;	
	
	$target=str_replace(" ", "_", $target);	
	
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="border: 1px solid #666; $bbs";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #FFF;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
		
	$ARRSTR="ABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$ARRSTR2="AAABACADAEAFAGAHAIAJAKALAMANAOAPAQARASATAUAVAWAXAYAZ";
	
	$fileType = 'Excel5';
	$fileName = 'bin/template/theme.xls';
	 
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$styleArray = array('borders' =>
				  		array('allborders' => 
				  				array('style' => PHPExcel_Style_Border::BORDER_THIN )
     						 )
  						);
	
	if(strtolower($target) == "other_transaction"){	
		$fileName="OtherTransactionTemplate.xls";
			
		$objPHPExcel->getSheetByName("Other Transaction");
		
		$count=0;
		$sqlquery="SELECT * FROM `tbpayleveltrka`";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){	
			$num=0;
			$tempDesc=array();
			$tempAmount=array();
			for ($i=1; $i <= 50; $i++) {
				if(strtolower($data["stmnt" . $i]) == "other"){
					$num++;
					$tempDesc[$i]=$data["desc" . $i];
					$tempAmount[$i]=floatval(decrypt($data["amount" . $i]));
				}
			}
			
			if($num > $count){
				$count=$num;
				$header=$tempDesc;	
				$amount=$tempAmount;	
			}
		}
	
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "NIP")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date");
	
		cellWidth('A', 17);	
		cellWidth('B', 35);	
		cellWidth('C', 20);
					
		$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension('A')->setWidth(17);
		$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension('B')->setWidth(35);
		$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension('C')->setWidth(20);
				
		$columns=0;
		foreach($header as $key => $value){
			
			$CHAR=substr($ARRSTR, 3 + $columns, 1);
			
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . $row, $value);
			
			cellWidth($CHAR, 25);
			
			$columns++;
		}
		
		cellBorder('A1:' . $CHAR . '1');
		cellAlign('A1:' . $CHAR . '1', 'CENTER');
		cellBold('A1:' . $CHAR . '1');
		cellColor('A1:' . $CHAR . '1', 'CCCCCC');
	} else if(strtolower($target) == "reimburse"){	
		$fileName="ReimburseTemplate.xls";
			
		$objPHPExcel->getSheetByName("Reimburse Claim");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "NIP")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date")
					->setCellValue('D' . $row, "Component")
					->setCellValue('E' . $row, "Description")
					->setCellValue('F' . $row, "Days")
					->setCellValue('G' . $row, "Amount");
					
		cellWidth('A', 17);	
		cellWidth('B', 35);	
		cellWidth('C', 20);
		cellWidth('D', 25);
		cellWidth('E', 45);
		cellWidth('F', 10);
		cellWidth('G', 15);		
		cellBorder('A1:G1');
		cellAlign('A1:G1', 'CENTER');
		cellBold('A1:G1');
		cellColor('A1:G1', 'CCCCCC');
	} else if(strtolower($target) == "salary_slip"){	
		$count=0;
		$sqlquery="SELECT * FROM `tbpayleveltrka`";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){	
			$num=0;
			$plsDescTmp=array();
			$minDescTmp=array();
			for ($i=1; $i <= 50; $i++) {
				if($data["desc" . $i] != ""){
					$num++;
					
					if(substr($data["parr"], $i, 1) == "+"){
						$plsDescTmp[$i]=$data["desc" . $i];
					} else if(strtolower(substr($data["parr"], $i, 1)) == "t"){
						$plsDescTmp[$i]=$data["desc" . $i];
						$minDescTmp[$i]=$data["desc" . $i];
					} else if(substr($data["parr"], $i, 1) == "-"){
						$minDescTmp[$i]=$data["desc" . $i];
					} 
				}
			}
			
			if($num > $count){
				$count=$num;
				$plsDesc=$plsDescTmp;	
				$minDesc=$minDescTmp;		
			}
		}
		
		$fileName="SalarySlipTemplate.xls";
			
		$objPHPExcel->getSheetByName("Salary Slip");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "NIP")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date");
					
		$columns=0;
		foreach($plsDesc as $index => $value){	
			if($columns > 25){
				$LEN=$columns - 26;
				$STRING=$ARRSTR2; 
				$LENGTH=2;
			} else {
				$LEN=$columns;
				$STRING=$ARRSTR;
				$LENGTH=1;
			}
					
			$CHAR=substr($STRING, 3 + $LEN, $LENGTH);
			
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . '2', $value);
			
			$columns++;
		}
		
		$CHAR=substr($ARRSTR, $columns, 1);
		
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . '2', "Tunjangan PPH21");		
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue('D' . $row, "INCOME");	
		$objPHPExcel->setActiveSheetIndex(0)->mergeCells('D' . $row . ':' . $CHAR . $row);
					
		$TEMP="";
		
		foreach($minDesc as $index => $value){	
			$columns++;
	
			if($columns > 25){
				$LEN=$columns - 26;
				$STRING=$ARRSTR2; 
				$LENGTH=2;
			} else {
				$LEN=$columns;
				$STRING=$ARRSTR;
				$LENGTH=1;
			}
					
			$CHAR=substr($STRING, $LEN, $LENGTH);
			
			if($TEMP == "") $TEMP=$CHAR;
			
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . '2', $value);
		}
		
		$columns++;
	
		if($columns > 25){
			$LEN=$columns - 26;
			$STRING=$ARRSTR2; 
			$LENGTH=2;
		} else {
			$LEN=$columns;
			$STRING=$ARRSTR;
			$LENGTH=1;
		}
		
		$CHAR=substr($STRING, $LEN, $LENGTH);
			
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . '2', "PPH21");
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue($TEMP . $row, "DEDUCTION");
		$objPHPExcel->setActiveSheetIndex(0)->mergeCells($TEMP . $row . ':' . $CHAR . $row);
					
		cellWidth('A', 17);	
		cellWidth('B', 35);	
		cellWidth('C', 20);
		
		cellBorder('A1', 'LTR');
		cellBorder('A2', 'LBR');
		cellBorder('B1', 'LTR');
		cellBorder('B2', 'LBR');
		cellBorder('C1', 'LTR');
		cellBorder('C2', 'LBR');
		cellBorder('D1:' . $CHAR . '2');
		
		cellAlign('A1:' . $CHAR . '2', 'CENTER');
		cellBold('A1:' . $CHAR . '2');
		cellColor('A1:' . $CHAR . '2', 'CCCCCC');
		
		for($i = "D"; $i <= "Z"; $i++){
			cellWidth($i, 28);
		}
	} else if(strtolower($target) == "tax_salary"){	
		$fileName="TaxSalaryTemplate.xls";
			
		$objPHPExcel->getSheetByName("Tax Salary");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "NIP")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date")
					->setCellValue('D' . $row, "Total")
					->setCellValue('E' . $row, "Annual")
					->setCellValue('F' . $row, "Job")
					->setCellValue('G' . $row, "Iuran")
					->setCellValue('H' . $row, "Net")
					->setCellValue('I' . $row, "Total")
					->setCellValue('J' . $row, "Total")
					->setCellValue('K' . $row, "Annual")
					->setCellValue('L' . $row, "Annual")
					->setCellValue('M' . $row, "Tax")
					->setCellValue('N' . $row, "Tax")
					->setCellValue('O' . $row, "Tax");
		
		$row=2;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "")
					->setCellValue('B' . $row, "")
					->setCellValue('C' . $row, "")
					->setCellValue('D' . $row, "Income")
					->setCellValue('E' . $row, "Income")
					->setCellValue('F' . $row, "Supporting")
					->setCellValue('G' . $row, "THT")
					->setCellValue('H' . $row, "Income")
					->setCellValue('I' . $row, "PTKP")
					->setCellValue('J' . $row, "Taxable")
					->setCellValue('K' . $row, "Tax")
					->setCellValue('L' . $row, "Tax (Bonus, THR")
					->setCellValue('M' . $row, "Monthly")
					->setCellValue('N' . $row, "Monthly (Bonus, THR)")
					->setCellValue('O' . $row, "Paid");
					
		cellWidth('A', 17);	
		cellWidth('B', 35);	
		cellWidth('C', 20);
		
		cellBorder('A1', 'LTR');
		cellBorder('A2', 'LBR');
		cellBorder('B1', 'LTR');
		cellBorder('B2', 'LBR');
		cellBorder('C1', 'LTR');
		cellBorder('C2', 'LBR');
		
		cellAlign('A1:O2', 'CENTER');
		cellBold('A1:O2');
		cellColor('A1:O2', 'CCCCCC');
		
		for($i = "D"; $i <= "O"; $i++){
			cellWidth($i, 28);
			
			cellBorder($i. '1', 'LTR');
			cellBorder($i. '2', 'LBR');
		}
	}else if(strtolower($target) == "master_employee"){
		$fileName="ExampleFormatMasterEmployee.xls";
			
		$objPHPExcel->getSheetByName("Master_Employee");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Emp. ID")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "User ID")
					->setCellValue('D' . $row, "Company Name")
					->setCellValue('E' . $row, "Division Name")
					->setCellValue('F' . $row, "Dept")
					->setCellValue('G' . $row, "Position")
					->setCellValue('H' . $row, "Title")
					->setCellValue('I' . $row, "Hire Date")
					->setCellValue('J' . $row, "Emp. Status")
					->setCellValue('K' . $row, "Emp. Category")
					->setCellValue('L' . $row, "Group Shift")
					->setCellValue('M' . $row, "Schedule ID")
					->setCellValue('N' . $row, "Annuall Leave")
					->setCellValue('O' . $row, "Leave Credit")
					->setCellValue('P' . $row, "Max Credit")
					->setCellValue('Q' . $row, "Jamsostek ID")
					->setCellValue('R' . $row, "NPWP")
					->setCellValue('S' . $row, "Currency")
					->setCellValue('T' . $row, "Tax Method")
					->setCellValue('U' . $row, "Marital Status")
					->setCellValue('V' . $row, "Email")
					->setCellValue('W' . $row, "Nama Bank 1")
					->setCellValue('X' . $row, "No. Rek 1")
					->setCellValue('Y' . $row, "Nama Bank 2")
					->setCellValue('Z' . $row, "No. Rek 2")
					->setCellValue('AA' . $row, "Nama Bank 3")
					->setCellValue('AB' . $row, "No. Rek 3")
					->setCellValue('AC' . $row, "level")
					->setCellValue('AD' . $row, "Agama")
					->setCellValue('AE' . $row, "Tempat Lahir")
					->setCellValue('AF' . $row, "Tanggal Lahir")
					->setCellValue('AG' . $row, "Gender")
					->setCellValue('AH' . $row, "Current Address")
					->setCellValue('AI' . $row, "No. Telp")
					->setCellValue('AJ' . $row, "No. Hp")
					->setCellValue('AK' . $row, "Weight")
					->setCellValue('AL' . $row, "Height")
					->setCellValue('AM' . $row, "Blood")
					->setCellValue('AN' . $row, "Nationality");
		cellWidth('A', 17);	
		cellWidth('B', 17);
		cellWidth('C', 17);
		cellWidth('D', 17);
		cellWidth('E', 17);
		cellWidth('F', 17);
		cellWidth('G', 17);
		cellWidth('H', 17);
		cellWidth('I', 17);
		cellWidth('J', 17);
		cellWidth('K', 17);
		cellWidth('L', 17);
		cellWidth('M', 17);
		cellWidth('N', 17);
		cellWidth('O', 17);
		cellWidth('P', 17);
		cellWidth('Q', 17);
		cellWidth('R', 17);
		cellWidth('S', 17);
		cellWidth('T', 17);
		cellWidth('U', 17);
		cellWidth('V', 17);
		cellWidth('W', 17);
		cellWidth('X', 17);
		cellWidth('Y', 17);
		cellWidth('Z', 17);
		cellWidth('AA', 17);
		cellWidth('AB', 17);
		cellWidth('AC', 17);
		cellWidth('AD', 17);
		cellWidth('AE', 17);
		cellWidth('AF', 17);
		cellWidth('AG', 17);
		cellWidth('AH', 17);
		cellWidth('AI', 17);
		cellWidth('AJ', 17);
		cellWidth('AK', 17);
		cellWidth('AL', 17);
		cellWidth('AM', 17);
		cellWidth('AN', 17);
		cellAlign('A1:AN1', 'CENTER');
		cellColor('A1:AN1', 'CCCCCC');
	}else if(strtolower($target) == "salary_employee"){
		$fileName="ExampleFormatSalary.xls";
		
		$objPHPExcel->getSheetByName("Salary_Employee");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Tax Status")
					->setCellValue('D' . $row, "NPWP")
					->setCellValue('E' . $row, "Register NPWP")
					->setCellValue('F' . $row, "Jamsostek")
					->setCellValue('G' . $row, "Register Jamsostek")
					->setCellValue('H' . $row, "BPJS")
					->setCellValue('I' . $row, "Register BPJS")
					->setCellValue('J' . $row, "Currency")
					->setCellValue('K' . $row, "Salary")
					->setCellValue('L' . $row, "Payroll Component")
					->setCellValue('M' . $row, "PPH21 Parameter")
					->setCellValue('N' . $row, "Tax Method")
					->setCellValue('O' . $row, "Vehicle Allowance")
					->setCellValue('P' . $row, "Communication Allowance")
					->setCellValue('Q' . $row, "THR Payment")
					->setCellValue('R' . $row, "Type Payment")
					->setCellValue('S' . $row, "Bank 1")
					->setCellValue('T' . $row, "Acc Number")
					->setCellValue('U' . $row, "Acc Name");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		cellWidth('I' , 17);
		cellWidth('J' , 17);
		cellWidth('K' , 17);
		cellWidth('L' , 17);
		cellWidth('M' , 17);
		cellWidth('N' , 17);
		cellWidth('O' , 17);
		cellWidth('P' , 17);
		cellWidth('Q' , 17);
		cellWidth('R' , 17);
		cellWidth('S' , 17);
		cellWidth('T' , 17);
		cellWidth('U' , 17);
		
		cellAlign('A1:U1', 'CENTER');
		cellColor('A1:U1', 'CCCCCC');
	}else if(strtolower($target) == "education"){
		$fileName="Education.xls";
		
		$objPHPExcel->getSheetByName("Education");
		
		$row=1;
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "School Level")
					->setCellValue('C' . $row, "From Date")
					->setCellValue('D' . $row, "To Date")
					->setCellValue('E' . $row, "School Name")
					->setCellValue('F' . $row, "Major")
					->setCellValue('G' . $row, "City")
					->setCellValue('H' . $row, "Nation")
					->setCellValue('I' . $row, "Certificate")
					->setCellValue('J' . $row, "Description")
					->setCellValue('K' . $row, "Score")
					->setCellValue('L' . $row, "Before Score")
					->setCellValue('M' . $row, "Old Unit");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		cellWidth('I' , 17);
		cellWidth('J' , 17);
		cellWidth('K' , 17);
		cellWidth('L' , 17);
		cellWidth('M' , 17);
		
		cellAlign('A1:H1', 'CENTER');
		cellColor('A1:H1', 'CCCCCC');
	}else if(strtolower($target) == "family"){
		$fileName="Family.xls";
		
		$objPHPExcel->getSheetByName("Family");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Family Name")
					->setCellValue('C' . $row, "Relationship")
					->setCellValue('D' . $row, "Date Of Birth")
					->setCellValue('E' . $row, "Gender")
					->setCellValue('F' . $row, "Telephone");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		
		cellAlign('A1:F1', 'CENTER');
		cellColor('A1:F1', 'CCCCCC');
	}else if(strtolower($target) == "emergency"){
		$fileName="Emergency.xls";
		
		$objPHPExcel->getSheetByName("Emergency");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Emergency Person")
					->setCellValue('C' . $row, "Relationship")
					->setCellValue('D' . $row, "Address")
					->setCellValue('E' . $row, "Telp. Number")
					->setCellValue('F' . $row, "Born Date")
					->setCellValue('G' . $row, "Gender")
					->setCellValue('H' . $row, "Description");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		
		cellAlign('A1:H1', 'CENTER');
		cellColor('A1:H1', 'CCCCCC');
	}else if(strtolower($target) == "experience"){
		$fileName="experience.xls";
		
		$objPHPExcel->getSheetByName("experience");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Company Name")
					->setCellValue('C' . $row, "Address")
					->setCellValue('D' . $row, "Date Start")
					->setCellValue('E' . $row, "Date Until")
					->setCellValue('F' . $row, "Position")
					->setCellValue('G' . $row, "Resign Reason")
					->setCellValue('H' . $row, "Description");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
	
		cellAlign('A1:H1', 'CENTER');
		cellColor('A1:H1', 'CCCCCC');
	}else if(strtolower($target) == "mistake"){
		$fileName="mistake.xls";
		
		$objPHPExcel->getSheetByName("mistake");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Mistake")
					->setCellValue('C' . $row, "Letter No")
					->setCellValue('D' . $row, "Date")
					->setCellValue('E' . $row, "Description");
					
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		
		cellAlign('A1:E1', 'CENTER');
		cellColor('A1:E1', 'CCCCCC');
	}else if(strtolower($target) == "language"){
		$fileName="Language.xls";
		
		$objPHPExcel->getSheetByName("Language");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Employee Name")
					->setCellValue('C' . $row, "Language")
					->setCellValue('D' . $row, "Skill")
					->setCellValue('E' . $row, "Passive")
					->setCellValue('F' . $row, "Active")
					->setCellValue('G' . $row, "Description")
					->setCellValue('H' . $row, "Weighting");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		
		cellAlign('A1:H1', 'CENTER');
		cellColor('A1:H1', 'CCCCCC');
	}else if(strtolower($target) == "training"){
		$fileName="Training.xls";
		
		$objPHPExcel->getSheetByName("Training");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Employee Name")
					->setCellValue('C' . $row, "Topic")
					->setCellValue('D' . $row, "First Date")
					->setCellValue('E' . $row, "Last Date")
					->setCellValue('F' . $row, "Type Training")
					->setCellValue('G' . $row, "Place")
					->setCellValue('H' . $row, "Organizer")
					->setCellValue('I' . $row, "Description")
					->setCellValue('J' . $row, "Score");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		cellWidth('I' , 17);
		cellWidth('J' , 17);
		
		cellAlign('A1:J1', 'CENTER');
		cellColor('A1:J1', 'CCCCCC');
	}else if(strtolower($target) == "skill"){
		$fileName="skill.xls";
		
		$objPHPExcel->getSheetByName("Skill");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Employee Name")
					->setCellValue('C' . $row, "Skill")
					->setCellValue('D' . $row, "Descr")
					->setCellValue('E' . $row, "Weighting");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		
		cellAlign('A1:E1', 'CENTER');
		cellColor('A1:E1', 'CCCCCC');
	}else if(strtolower($target) == "test_result"){
		$fileName="Test Result.xls";
		
		$objPHPExcel->getSheetByName("Test Result");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Employee Name")
					->setCellValue('C' . $row, "Test Type")
					->setCellValue('D' . $row, "Date Test")
					->setCellValue('E' . $row, "IQ")
					->setCellValue('F' . $row, "Technical")
					->setCellValue('G' . $row, "Personality")
					->setCellValue('H' . $row, "Characteristic")
					->setCellValue('I' . $row, "Final Result");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		cellWidth('H' , 17);
		cellWidth('I' , 17);
		
		cellAlign('A1:I1', 'CENTER');
		cellColor('A1:I1', 'CCCCCC');
	
	}else if(strtolower($target) == "contract"){
		$fileName = "Contract.xls";
		
		$objPHPExcel->getSheetByName("Contract");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date Contract")
					->setCellValue('D' . $row, "Date From")
					->setCellValue('E' . $row, "Date To")
					->setCellValue('F' . $row, "Status")
					->setCellValue('G' . $row, "Description");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		cellWidth('F' , 17);
		cellWidth('G' , 17);
		
		cellAlign('A1:G1', 'CENTER');
		cellColor('A1:G1', 'CCCCCC');
	}else if(strtolower($target) == "equipment"){
		$fileName = "Equipment.xls";
		
		$objPHPExcel->getSheetByName("Equipment");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Equipment")
					->setCellValue('D' . $row, "Quantity");
		
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		
		cellAlign('A1:D1', 'CENTER');
		cellColor('A1:D1', 'CCCCCC');
	}else if(strtolower($target) == "other"){
		$fileName = "Other.xls";
		
		$objPHPExcel->getSheetByName("Other");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Employee ID")
					->setCellValue('B' . $row, "Name")
					->setCellValue('C' . $row, "Date")
					->setCellValue('D' . $row, "Other")
					->setCellValue('E' . $row, "Description");
					
		cellWidth('A' , 17);
		cellWidth('B' , 17);
		cellWidth('C' , 17);
		cellWidth('D' , 17);
		cellWidth('E' , 17);
		
		cellAlign('A1:D1', 'CENTER');
		cellColor('A1:D1', 'CCCCCC');
	}else if(strtolower($target) == "division"){
		$fileName = "division.xls";
		
		$objPHPExcel->getSheetByName("division");
		
		$row=1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Division ID")
					->setCellValue('B' . $row, "Division Name")
					->setCellValue('C' . $row, "Company ID / Company Name");
		
		cellWidth('A' , 30);
		cellWidth('B' , 30);
		cellWidth('C' , 30);
		
		cellAlign('A1:C1', 'CENTER');
		cellColor('A1:C1', 'CCCCCC');
	}else if(strtolower($target)=="department"){
		$fileName = "department.xls";
		
		$objPHPExcel->getSheetByName("department");
		
		$row = 1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Department ID")
					->setCellValue('B' . $row, "Department Name")
					->setCellValue('C' . $row, "Division ID / Division Name");
					
		cellWidth('A' , 30);
		cellWidth('B' , 30);
		cellWidth('C' , 30);
		
		cellAlign('A1:C1', 'CENTER');
		cellColor('A1:C1', 'CCCCCC');
	}else if(strtolower($target)==="title"){
		$fileName = "title.xls";
		
		$objPHPExcel->getSheetByName("title");
		
		$row = 1;
		
		$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $row, "Title ID")
					->setCellValue('B' . $row, "Title Name")
					->setCellValue('C' . $row, "Department ID / Department Name");
					
		cellWidth('A' , 30);
		cellWidth('B' , 30);
		cellWidth('C' , 30);
		
		cellAlign('A1:C1', 'CENTER');
		cellColor('A1:C1', 'CCCCCC');
	}
	
	// contract
	
	// Equipment
	
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename="'.$fileName.'"');
	header('Cache-Control: max-age=0');
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  
	$objWriter->save('php://output'); 