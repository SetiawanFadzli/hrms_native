<?php	
	set_time_limit(36000);
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");		
	require ("function_file/function_cutoff.php");	
	require_once "common/function/PHPExcel/IOFactory.php";
	require_once "common/function/phpexcelfunction.php";
	
	$action=$_GET["action"];
	$files=$_GET["files"];
	$periode=$_GET["periode"];
	
	if($action != "download" || $files != "excell" || $periode == ""){
		echo "<script>window.location='benefit.php?menu=tbpaylistothertranska.php';</script>";
		exit;	
	}
	
	$periodes=@explode("-", $periode);
	$Y=$periodes[0];
	$M=$periodes[1];
	
	$dateP=$Y . "-" . sprintf("%02d", $M);
	$datepicker=date("Y-m-d", mktime(0, 0, 0, $M - 1, $cut1, $Y));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $M, $cut2, $Y));
	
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
	
	cellAlign('A1:' . $CHAR . "1", 'CENTER');
	cellBold('A1:' . $CHAR . "1");
	cellColor('A1:' . $CHAR . "1", 'CCCCCC');
	
	$QUERY="SELECT TRIM(CONCAT(TRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			AS `fullname`, `tbempinfa`.* FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active' ORDER BY TRIM(CONCAT(TRIM(CONCAT(
			`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ASC";
	$MYSQL=mysql_query($QUERY);
	while($R=mysql_fetch_array($MYSQL)):
		$display=1;
		$resign=$R["resigndate"];
		if($resign == "") $resign="9999-99-99" ;
		$paygrpid=$R["paygrpid"];
		
		if($resign <= $datepicker2) $display=0;
		
		$N0+=0;
		$N1+=0;
		$N2+=0;
		$N3+=0;
		
		if($display == 1){
			$row++;
			$objPHPExcel->setActiveSheetIndex(0)
						->setCellValue('A' . $row, $R["empid"])
						->setCellValue('B' . $row, $R["fullname"])
						->setCellValue('C' . $row, $datepicker2);
						
			cellAlign('A' . $row . ':' . "B" . $row, 'LEFT');
			cellAlign('C' . $row, 'RIGHT');
			cellFormat('A' . $row . ":" . 'B' . $row, 'STRING');
			cellFormat('C' . $row, 'DATETIME');
		
			$descr=array();
			$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
			$Rquery=sql_query($sqlquery);
			$data=sql_fetch_array($Rquery);
			for($i=1; $i <= 50; $i++){
				$descr[$i]=$data["desc" . $i];
				$amnt[$i]=decrypt($data["amount" . $i]);
			}
								
			$columns=0;
			foreach($header as $key => $value){
				$CHAR=substr($ARRSTR, 3 + $columns, 1);
				$find=array_search($value, $descr);
				if($find > 0){
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . $row, $amnt[$find]);			
				} else {
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue($CHAR . $row, "0");
				}
				
				cellAlign($CHAR . $row, 'RIGHT');
				
				cellFormat($CHAR . $row, 'NUMBER');
				
				$columns++;
			}
		}
	endwhile;
	
	$datefile=substr(str_replace("-", "", $datepicker2), 6) . date("His") . substr(str_replace(".", "", microtime(true)), 0, 4);
	$fileName="OtherTransaction" . $datefile . ".xls";
	
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename="'.$fileName.'"');
	header('Cache-Control: max-age=0');
	
	cellBorder('A1:' . $CHAR . $row);
	 
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  
	$objWriter->save('php://output'); 