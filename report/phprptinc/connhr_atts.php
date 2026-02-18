<?php
$nama_server="localhost";
$nama_user="root";
$pass_user="";
$nama_db="hr_atts";
$koneksi=mysql_connect("localhost","root","")
or die ("Gagal Koneksi ke server.Error".mysql_error());
$pilih_db=mysql_select_db($nama_db,$koneksi)
or die ("Gagal pilih database.Error".mysql_error());
?>
