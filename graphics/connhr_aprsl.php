<?php
	include "function_file/function_pass.php";
	$nama_server="localhost";
	$nama_user="root";
	$nama_db="hr_aprsl";
	$koneksi=@mysql_connect("localhost", "root", $passmy);
	if(!$koneksi){
		echo "
		<script language='javascript'>
			alert('Connection to the server error..!!');
			window.top.location='../mysqlsetting.php';
		</script>"; 
		exit;
	}else{
		$pilih_db=@mysql_select_db($nama_db, $koneksi);
		if(!$pilih_db){
			echo "
			<script language='javascript'>
				alert('Failed open database or database not found..!!');
				window.top.location='../index.php';
			</script>"; 
			exit;
		}
	}
?>
