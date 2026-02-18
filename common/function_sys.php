<?php
	function getSystem(){		
		date_default_timezone_set('Asia/Jakarta');
		
		$y=date("Y"); $m=date("m"); $d=date("d"); $H=date("H"); $s=date("i");
		
		/*$thisn="070B24D91E5D7169"; 
		//$thisn="001CC0EC309BF080C5EC1280";
		
		/*if (date("Y-m-d")>"2012-05-15") exit;*/
		
		/*for ($j=0; $j < 3; $j++){
			$thisdt=date("ymdHi", mktime($H, $s + ($j - 1), 0, $m, $d, $y));
			
			$value="";
			
			$thiscm=$thisn.$thisdt;
			for($i=0;$i<strlen($thiscm);$i++){
				$value+=ord(substr($thiscm,$i,1)) * ($i+1);
			}
			
			$mytext="ServicesHRMS/HRMS.txt";
			
			if (file_exists($mytext)){
				$fh = fopen($mytext, 'r');
				$theData = fread($fh, filesize($mytext));
				fclose($fh);
				if ($theData==$value) break;
			}
			
			if ($j == 2){ 
				echo "
					  <span style=\"font-size:12px; font-weight:bold; font-family:tahoma; color:#F00;\">
					  You don't have access this page... please contact your administrator, if you want access this page...
					  </span>"; 
				exit();
			}
		}*/
	}
?>