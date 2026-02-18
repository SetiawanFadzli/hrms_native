<?php
	function export_to_pdf($query){
		global $grabber; 
		
		require_once("common/function/exptopdf/html2fpdf.php");
		
		$header=str_replace("__", "&", @$_GET["header"]);
		
		$mysql=sql_query($query);
		$numrows=sql_num_rows($mysql);
		$numfields=sql_num_fields($mysql);
		
		$output="{$grabber}\n<div id=\"listluar\">\n
					<table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\">\n
						<tr>\n";
							  
		for($i=0; $i < $numfields; $i++):
			$captions[$i]=(trim($captions[$i])=="")?"&nbsp;":strtoupper($captions[$i]);
			$output.="<td class=\"fieldname\" onMouseOver=\"this.style.cursor='pointer'\" onClick=\"window.location='{$uri}?menu={$menu}&order={$fieldname}&limits={$this->limit}';\" nowrap>". $captions[$i] ."</td>\n";
		endfor;
			
		$output.="</tr>\n";
							  
		while($row=sql_fetch_array($mysql)):			
			$n++;		
						
			$link_param="";
									
			if(is_array($this->key)):
				foreach($this->key as $key => $value):
					$link_param.="&" . $key . "=" . $row[$value];
				endforeach;
			else:
				$link_param="&id=" . $row[$this->key];
			endif;
					
			$output.="<tr>\n";
													  
			for($i=0; $i < $numfields; $i++):						
				$fieldname=sql_field_name($mysql, $i);
				$fieldtype=sql_field_type($mysql, $i);
							
				if(strstr($row[$fieldname], ","))
					list($id, $value)=explode(",", $row[$fieldname]);
				else
					$value=$row[$fieldname];
								
				if($fieldtype == "date") $value=date("d M Y", strtotime($value));
				if(trim($value) == "") $value="&nbsp;";
				$output.="<td class=\"fieldvalue\" nowrap>" . $value . "</td>\n";
			endfor;
					
			$output.="</tr>\n";
		endwhile;
			
		$output.="</table>\n</div>\n";
			
		$pdf = new HTML2FPDF('P', 'mm', 'Letter'); 
		$pdf->AddPage(); 
		$pdf->WriteHTML($output); 
		$pdf->Output('test.pdf', 'F'); 		
		
		/*header("Content-Disposition: attachment; filename=$filename");
		header("Content-type: application/download");
		$handle = fopen($filename,'r');
		$content = fread($handle, strlen($sqlvalue));
		fclose($handle);
		echo $content;
		unlink($filename);*/
		exit;
	}