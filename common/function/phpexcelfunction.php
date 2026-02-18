<?php
	function cellAlign($cells, $align="left"){
		global $objPHPExcel;
		
		switch(strtolower($align)){
			case "left":
				$CELLALIGN=PHPExcel_Style_Alignment::HORIZONTAL_LEFT;
				break;
			case "right":
				$CELLALIGN=PHPExcel_Style_Alignment::HORIZONTAL_RIGHT;
				break;
			case "center":
				$CELLALIGN=PHPExcel_Style_Alignment::HORIZONTAL_CENTER;
				break;
			case "justify":
				$CELLALIGN=PHPExcel_Style_Alignment::HORIZONTAL_JUSTIFY;
				break;
			default:
				$CELLALIGN=PHPExcel_Style_Alignment::HORIZONTAL_LEFT;
				break;
		}
	
		$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getAlignment()
											->setHorizontal($CELLALIGN);
	}
	
	function cellBold($cells){
		global $objPHPExcel;
	
		$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getFont()->setBold(true);
	}
	
	function cellBorder($cells, $border="*"){
		global $objPHPExcel; global $styleArray;
		
		for($i=0; $i < strlen($border); $i++){
			setBorderCells($cells, substr($border, $i, 1));
		}
	}
	
	function setBorderCells($cells, $border=""){
		global $objPHPExcel; global $styleArray;	
						
		switch(strtolower($border)){
			case "*":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->applyFromArray($styleArray);	
				break;
			case "b":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getBorders()->getBottom()
       						->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				break;
			case "l":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getBorders()->getLeft()
       						->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				break;
			case "r":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getBorders()->getRight()
       						->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				break;
			case "t":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getBorders()->getTop()
       						->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				break;
		}
	}
	
	function cellColor($cells, $color){
		global $objPHPExcel;
	
		$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getFill()->applyFromArray(
					  array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' => array('rgb' => $color)
		));
	}
	
	function cellFormat($cells, $format){
		global $objPHPExcel;
	
		switch(strtolower($format)){
			case "number":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getNumberFormat()
							->setFormatCode('#,##0.00');
				break;
			case "string":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getNumberFormat()
							->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				break;
			case "date":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getNumberFormat()
							->setFormatCode('yyyy-mm-dd');
				break;
			case "datetime":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getNumberFormat()
							->setFormatCode('yyyy-mm-dd hh:mm:ss');
				break;
			case "shorttime":
				$objPHPExcel->setActiveSheetIndex(0)->getStyle($cells)->getNumberFormat()
							->setFormatCode('dd mmm yyyy');
				break;
		}
	}
	
	function cellWidth($cells, $width=10){
		global $objPHPExcel;
	
		$objPHPExcel->setActiveSheetIndex(0)->getColumnDimension($cells)->setWidth($width);
	}