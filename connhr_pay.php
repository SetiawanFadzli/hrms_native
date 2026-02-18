<?php
	include "function_file/function_pass.php";
		
	$koneksi=@mysql_connect($server, $user, $pass);
	if(!$koneksi){
		echo "
		<script language='javascript'>
			alert('Connection to the server error..!!');
			window.top.location='mysqlsetting.php';
		</script>"; 
		exit;
	}else{
		$pilih_db=@mysql_select_db("hr_pay", $koneksi);
		if(!$pilih_db){
			echo "
			<script language='javascript'>
				alert('Failed open database or database not found..!!');
				window.top.location='index.php';
			</script>"; 
			exit;
		}
	}
?>