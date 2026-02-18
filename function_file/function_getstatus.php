<?php
	function getStatus(){
		global $myrows;	global $lines;
		
		$mytext="../status/Status.dat";
		
		if (file_exists($mytext)){
			$lines2=array();
			$myrows=array();
			
			$fh = @fopen($mytext, 'r');
			$theData = @fread($fh, @filesize($mytext));
			@fclose($fh);
			
			if(!empty($theData)){
				$lines2=@explode("\n", $theData);
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines2[0])){
						for ($j=0; $j < count($lines); $j++){
							if(!empty($lines[0])){
								$mystatus[$i]=@strstr($lines2[$i], $myrows[$j]);
							}
						}
					}
				}
			}
		}
	}
?>