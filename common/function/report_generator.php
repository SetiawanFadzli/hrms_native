<?php
class show_report_class {	
	function show_report_class($reportFileName, $paramsx, $border="") {
		require_once("http://localhost:8080/JavaBridge/java/Java.inc");
		$reportsPath =_REPORT_PATH;
		$jasperReportsLib =_REPORT_LIPS;
		$reportsTemp=$reportsPath;
		$handle = @opendir($jasperReportsLib);

		while(($new_item = readdir($handle))!==false) {
				$java_library_path .= 'file:'.$jasperReportsLib.'/'.$new_item .';';
		}
		
		try {
				java_require($java_library_path);

				$Conn = new Java("org.altic.jasperReports.JdbcConnection");
				$Conn->setDriver("com.mysql.jdbc.Driver");
				$Conn->setConnectString("jdbc:mysql://"._SERVER_DB."/"._NAME_DB."?characterEncoding=UTF8");
				$Conn->setUser(_USER_DB);
				$Conn->setPassword(_PASS_DB);
				$sJcm = new JavaClass("net.sf.jasperreports.engine.JasperCompileManager");
				$params = new Java("java.util.HashMap");
				
				foreach ($paramsx as $key => $value) {
				   $params->put($value["name"], convertValue($value["value"],$value["type"]));
				}
				
				$sJfm = new JavaClass("net.sf.jasperreports.engine.JasperFillManager");
				if(!file_exists($reportsPath .$reportFileName.".jasper")) {
					$report = $sJcm->compileReport($reportsPath .$reportFileName.".jrxml");
					$print = $sJfm->fillReport($report,$params,$Conn->getConnection());
				} else {
					$report = $reportsPath .$reportFileName.".jasper";
					$print = $sJfm->fillReport($report,$params,$Conn->getConnection());
				}
				
				$sJem = new JavaClass("net.sf.jasperreports.engine.JasperExportManager");
				
        if(!isset($_REQUEST['type']))
        	$type="html";
        else 
			$type=$_REQUEST['type'];
        
        switch($type) {
				case "html":
			    $exporter = new java("net.sf.jasperreports.engine.export.JRHtmlExporter");
			    $exParm =  java("net.sf.jasperreports.engine.export.JRHtmlExporterParameter");

			    $header="
						<head>
							<meta http-equiv='Content-Type' content='text/html; charset=ISO-8859-1' />
						</head>
						<html>
							
						<script type='text/javascript' src='script/report.js'></script>
						<body>";
						
					$record_count=$print->getPages()->size();
					$record_count_int=(int)"$record_count";
					
					if(!$_REQUEST['page']) $_REQUEST['page']=1;
					
					$record1=($_REQUEST['page']-1)*LIMIT_PAGE_REPORT;
					$record2=$record1+LIMIT_PAGE_REPORT-1;
															 
					for($i=$record_count_int-1;$i>$record2;$i--) {
						$print->removePage(new Java('java.lang.Integer',$record2+1 ));
					}
								 
					for($i=0;$i<$record1;$i++) {
						$print->removePage(new Java('java.lang.Integer',0 ));
					}
                               
			   	$footer="
						// data halaman taruh disini
						</body>
						</html>";		  
			   
			    $javaOutputStream = new Java("java.io.ByteArrayOutputStream");
			    $exporter->setParameter($exParm->JASPER_PRINT, $print);
			    $exporter->setParameter($exParm->OUTPUT_STREAM, $javaOutputStream);
			    $exporter->setParameter($exParm->SIZE_UNIT, "pt");				 
			    $exporter->setParameter($exParm->BETWEEN_PAGES_HTML,"<span class='breakhere'></span>");
			    $exporter->setParameter($exParm->HTML_HEADER, $header);
			    $exporter->setParameter($exParm->HTML_FOOTER, $footer);
			    $exporter->setParameter($exParm->IS_WRAP_BREAK_WORD,new Java('java.lang.Boolean', "true") );				
			   	$exporter->exportReport();	
			   	echo java_cast($javaOutputStream->toByteArray(),"S");
					break;
				case "excel":
					$exporter = new java("net.sf.jasperreports.engine.export.JExcelApiExporter");
					$exParm = java("net.sf.jasperreports.engine.export.JExcelApiExporterParameter");
          $javaOutputStream = new Java("java.io.ByteArrayOutputStream");
          $exporter->setParameter($exParm->JASPER_PRINT, $print);
          $exporter->setParameter($exParm->OUTPUT_STREAM, $javaOutputStream);
          $exporter->setParameter($exParm->IS_ONE_PAGE_PER_SHEET, false);
          $exporter->setParameter($exParm->IS_DETECT_CELL_TYPE, true);
          $exporter->setParameter($exParm->IS_WHITE_PAGE_BACKGROUND, false);
          $exporter->setParameter($exParm->IS_REMOVE_EMPTY_SPACE_BETWEEN_ROWS, false);
          $exporter->setParameter($exParm->IS_IGNORE_GRAPHICS, false);
          $exporter->setParameter($exParm->is_Image_Border_Fix_Enabled, true);
					$exporter->exportReport();
						
					header('Content-Description: File Transfer');
					header('Content-Type: application/octet-stream');
					header('Content-Disposition: attachment; filename=print.xls');
					header('Content-Transfer-Encoding: binary');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Pragma: public');
					
					ob_clean();
					flush();
          
					echo java_cast($javaOutputStream->toByteArray(),"S");
          break;
        case "pdf":
					$exporter = new java("net.sf.jasperreports.engine.export.JRPdfExporter");
					$exParm = java("net.sf.jasperreports.engine.JRExporterParameter");
					$javaOutputStream = new Java("java.io.ByteArrayOutputStream");
					$exporter->setParameter($exParm->JASPER_PRINT, $print);
					$exporter->setParameter($exParm->OUTPUT_STREAM, $javaOutputStream);
					$exporter->exportReport();
					
					header('Content-Type: application/pdf');
					header('Content-Transfer-Encoding: binary');
					header('Content-disposition: attachment; filename="print.pdf"');
					header('Pragma: no-cache');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Expires: 0');

					ob_clean();
					flush();
					echo java_cast($javaOutputStream->toByteArray(),"S");
          break;
				}
			} catch (JavaException $ex) {
				$trace = new Java("java.io.ByteArrayOutputStream");
				$ex->printStackTrace(new Java("java.io.PrintStream", $trace));
				print "java stack trace: $trace\n";
		}
	}
}

function show_report($reportFileName,$paramsx,$border="") {
   $r=new show_report_class($reportFileName,$paramsx,$border);
}

function convertValue($value, $type){  
	try {  
		switch($type) {
			case "string":
				$temp = new Java('java.lang.String', $value);  
				break;
			case "integer":
				$temp = new Java('java.lang.Integer', $value);  
				break;
			case "boolean":
				$temp = new Java('java.lang.Boolean', $value); 
				break;
			case "long":
				$temp = new Java('java.lang.Long', $value);
				break;
			case "short":
				$temp = new Java('java.lang.Short', $value);
				break;
			case "double":
				$temp = new Java('java.lang.Double', $value);
				break;
			case "bigdecimal":
				$temp = new Java('java.math.BigDecimal', $value);
				break;
			case "timespamp":                 
				$temp1 = new Java('java.sql.Timestamp');  
				$temp = $temp1->valueOf($value);  
				break;
			case "time":
				$temp1 = new Java('java.sql.Time');  
				$temp = $temp1->valueOf($value);            
				break;
			case "date":
				$temp1 = new Java('java.sql.Timestamp');  
				$temp = $temp1->valueOf($value);  
				break;
			default :
				die("Type  ".$type." tidak ada ...");
				break;  
		}
		
		return $temp;
	} catch (Exception $err) {  
		echo ('unable to convert value, ' . $value . ' could not be converted to ' . $className);  
		return false;  
	}
		
	echo ('unable to convert value, class name '.$className.' not recognised');  
	return false;  
}