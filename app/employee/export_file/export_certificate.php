<?php
	include "../../../common/function/function.php";
	include "../../../function_file/function_cookies.php";
	include "../../../function_file/function_crypt.php";
	
	$myFile = "../../../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	include "../../../function_file/function_cutoff.php";
	
	$empid=$_GET["empid"];	
	$companyid=$_GET['company'];
	$deptid=$_GET['dept'];	
	$titleid=$_GET['title'];
	$comma=$_GET['separator'];
	$rectification=$_GET['rectification'];
	$csv_output="";		
	
	$filename = "Certificate";
	$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Lembaga Sertifikasi`|`Judul Sertifikasi`|`Nomor Sertifikasi`|`Kode Profesi Judul Sertifikasi`|`Profesi Judul Sertifikasi`|`Level Profesiensi`|`Nama Institusi Sertifikasi`|`Kota Institusi Pendidikan`|`Kota Institusi Sertifikasi Lainnya`|`Negara Institusi Pendidikan`|`Tgl Mulai Pelaksanaan Sertifikasi`|`Tgl Selesai Pelaksanaan Sertifikasi`|`Nilai Sertifikasi`|`Level Sertifikasi`|`Angka Lama Sertifikasi`|`Satuan Lama Sertifikasi`|`Tanggal Expired Sertifikat`\r\n";		
	$query="SELECT * FROM `tbempcertificatea` ORDER BY `empid`";
	$comma="|";//
	$mys=sql_query($query);	
	
	while ($rowr = sql_fetch_array($mys)) {
		if($rowr['datefr']<>"" && $rowr['datefr']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['datefr']);
			$startdate="`".$day.".".$month.".".$year."`";
		}else{
			$startdate="";
		}
		
		if($rowr['datetl']<>"" && $rowr['datetl']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['datetl']);
			$enddate="`".$day.".".$month.".".$year."`";
		}else{
			$enddate="";
		}
		
		if($rowr['incertype']<>""){
			$incertype="`".$rowr['incertype']."`";
		}else{
			$incertype="";
		}
		
		if($rowr['certitle']<>""){
			$certitle="`".$rowr['certitle']."`";
		}else{
			$certitle="";
		}
		
		if($rowr['cernumber']<>""){
			$cernumber="`".$rowr['cernumber']."`";
		}else{
			$cernumber="";
		}
		
		if($rowr['certitleprocode']<>""){
			$certitleprocode="`".$rowr['certitleprocode']."`";
		}else{
			$certitleprocode="";
		}
		
		if($rowr['certitlepro']<>""){
			$certitlepro="`".$rowr['certitlepro']."`";
		}else{
			$certitlepro="";
		}
		
		if($rowr['prolevel']<>""){
			$prolevel="`".$rowr['prolevel']."`";
		}else{
			$prolevel="";
		}
		
		if($rowr['cerinsname']<>""){
			$cerinsname="`".$rowr['cerinsname']."`";
		}else{
			$cerinsname="";
		}
		
		if($rowr['cerinscity']<>""){
			$cerinscity="`".$rowr['cerinscity']."`";
		}else{
			$cerinscity="";
		}
		
		if($rowr['othercerinscity']<>""){
			$othercerinscity="`".$rowr['othercerinscity']."`";
		}else{
			$othercerinscity="";
		}
		
		if($rowr['eduinsnat']<>""){
			$eduinsnat="`".$rowr['eduinsnat']."`";
		}else{
			$eduinsnat="";
		}
		
		if($rowr['datepicker3']<>"" && $rowr['datepicker3']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['datepicker3']);
			$datepicker3="`".$day.".".$month.".".$year."`";
		}else{
			$datepicker3="";
		}
		
		if($rowr['datepicker4']<>"" && $rowr['datepicker4']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['datepicker4']);
			$datepicker4="`".$day.".".$month.".".$year."`";
		}else{
			$datepicker4="";
		}
		
		if($rowr['cerpoint']<>""){
			$cerpoint="`".$rowr['cerpoint']."`";
		}else{
			$cerpoint="";
		}
		
		if($rowr['cerlevel']<>""){
			$cerlevel="`".$rowr['cerlevel']."`";
		}else{
			$cerlevel="";
		}
		
		if($rowr['ceroldnumber']<>""){
			$ceroldnumber="`".$rowr['ceroldnumber']."`";
		}else{
			$ceroldnumber="";
		}
		
		if($rowr['ceroldunit']<>""){
			$ceroldunit="`".$rowr['ceroldunit']."`";
		}else{
			$ceroldunit="";
		}
		
		if($rowr['datepicker5']<>"" && $rowr['datepicker5']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['datepicker5']);
			$datepicker5="`".$day.".".$month.".".$year."`";
		}else{
			$datepicker5="";
		}
		
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$incertype."|".$certitle."|".$cernumber."|".$certitleprocode."|".$certitlepro."|".$prolevel."|".$cerinsname."|".$cerinscity."|".$othercerinscity."|".$eduinsnat."|".$datepicker3."|".$datepicker4."|".$cerpoint."|".$cerlevel."|".$ceroldnumber."|".$ceroldunit."|".$datepicker5."\r\n";	
	}
	
	header("Content-type: application/vnd.ms-excel");
	header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	
	