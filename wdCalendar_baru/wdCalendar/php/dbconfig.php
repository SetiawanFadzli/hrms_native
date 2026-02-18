<?php
require_once("../../../common/function/function.php");
//echo "Ada";exit;
$myFile = "../../../syshrms.dat";
$fh = @fopen($myFile, 'r');
$data = @explode("^=^", @fread($fh, @filesize($myFile)));

@fclose($fh);
$nama_server=$data[0];
$nama_user=$data[1];

$passmy=$data[2];
$DBTYPE=$data[3];

class DBConnection{
	function getConnection(){
		global $nama_server; global $nama_user; global $passmy;
	  //change to your database server/user name/password
		$link=sql_connect("localhost",  "root", "123");
      //change to your database name
		$rs=sql_select_db("hr_atts", $link);
	}
}
?>