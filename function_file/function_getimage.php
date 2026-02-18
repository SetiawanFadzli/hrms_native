<?php
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
  
  	$empid=$_GET["id"];
  
  	$query = "SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
  	$result = sql_query($query);  
  	$r = sql_fetch_array($result);
	
  	if (!empty($r['imagedir'])){  
    	header("Content-type: image/jpeg");
    	echo $r['imagedir'];
  	}else{
		$fp = fopen('../images/awal.jpg', 'r');
		$file_content = fread($fp, filesize('../images/awal.jpg'));
		$file_content = sql_real_escape_string($file_content);
		fclose($fp);				
		
		header("Content-type: image/jpeg");
		echo $file_content;
		}
?>
