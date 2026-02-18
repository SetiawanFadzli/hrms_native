<?php
$nama_server="localhost";
$nama_user="root";
$pass_user="";
$nama_db="hr_emp";
$koneksi=sql_connect("localhost","root","")
or die ("Gagal Koneksi ke server.Error".sql_error());
$pilih_db=sql_select_db($nama_db,$koneksi)
or die ("Gagal pilih database.Error".sql_error());
?>
