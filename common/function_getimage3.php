<?php
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_rct", $koneksi);
  
 	$empid=$_GET["empid"];
  
  	$query = "SELECT * FROM `hr_rct`.`tbrctpersinfa` WHERE `empid`='$empid'";
  	$result = sql_query($query);  
  	$r = sql_fetch_array($result);
  	if (!empty($r['imagedir'])){  
    	header("Content-type: image/jpeg");
    	echo $r['imagedir'];
  	}
?>