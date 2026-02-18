<?php
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	
	$koneksi=sql_connect($server, $user, $pass)
	or die ("Gagal Koneksi ke server.Error".sql_error());
	$pilih_db=sql_select_db("hr_sec",$koneksi)
	or die ("Gagal pilih database.Error".sql_error());
?>
