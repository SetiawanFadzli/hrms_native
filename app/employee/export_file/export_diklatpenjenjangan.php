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
	$csv_output="";		
	$where="";
	
	$filename = "Diklat Penjenjangan";
	
	$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Diklat`|`Kode Diklat`|`Judul Diklat`|`Udiklat`|`Kode Profesi`|`Level Profesiensi`|`Grade Nilai`|`Nilai`|`Keterangan Lulus`|`Keterangan Penyelesaian`|`Kode Sertifikat`|`Tanggal Terbit`|`Tanggal Selesai Sertifikat`\r\n";//

	$query="SELECT * FROM `tbtdiklatpnjj`";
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
		
		if($rowr['publishdate']<>"" && $rowr['publishdate']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['publishdate']);
			$publishdate="`".$day.".".$month.".".$year."`";
		}else{
			$publishdate="";
		}
		
		if($rowr['diklattype']<>""){
			$diklattype="`".$rowr['diklattype']."`";
		}else{
			$diklattype="";
		}
		
		if($rowr['diklatcode']<>""){
			$diklatcode="`".$rowr['diklatcode']."`";
		}else{
			$diklatcode="";
		}
		
		if($rowr['diklattitle']<>""){
			$diklattitle="`".$rowr['diklattitle']."`";
		}else{
			$diklattitle="";
		}
		
		if($rowr['proffesscode']<>""){
			$proffesscode="`".$rowr['proffesscode']."`";
		}else{
			$proffesscode="";
		}
		
		if($rowr['proffesslevel']<>""){
			$proffesslevel="`".$rowr['proffesslevel']."`";
		}else{
			$proffesslevel="";
		}
		
		if($rowr['diklatinstname']<>""){
			$diklatinstname="`".$rowr['diklatinstname']."`";
		}else{
			$diklatinstname="";
		}
		
		if($rowr['diklatoldpoint']<>""){
			$diklatoldpoint="`".$rowr['diklatoldpoint']."`";
		}else{
			$diklatoldpoint="";
		}
		
		if($rowr['diklatoldunit']<>""){
			$diklatoldunit="`".$rowr['diklatoldunit']."`";
		}else{
			$diklatoldunit="";
		}
		
		if($rowr['point']<>""){
			$point="`".$rowr['point']."`";
		}else{
			$point="";
		}
		
		if($rowr['gradepoint']<>""){
			$gradepoint="`".$rowr['gradepoint']."`";
		}else{
			$gradepoint="";
		}
		
		if($rowr['sertifictype']<>""){
			$sertifictype="`".$rowr['sertifictype']."`";
		}else{
			$sertifictype="";
		}
		
		if($rowr['passdesc']<>""){
			$passdesc="`".$rowr['passdesc']."`";
		}else{
			$passdesc="";
		}
		
		if($rowr['certicode']<>""){
			$certicode="`".$rowr['certicode']."`";
		}else{
			$certicode="";
		}
		
		if($rowr['certidateend']<>"" && $rowr['certidateend']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['certidateend']);
			$certidateend="`".$day.".".$month.".".$year."`";
		}else{
			$certidateend="";
		}
		
		if($rowr['udiklat']<>""){
			$udiklat="`".$rowr['udiklat']."`";
		}else{
			$udiklat="";
		}
		
		if($rowr['proffessbranchcode']<>""){
			$proffessbranchcode="`".$rowr['proffessbranchcode']."`";
		}else{
			$proffessbranchcode="";
		}
		
		if($rowr['proffessbranch']<>""){
			$proffessbranch="`".$rowr['proffessbranch']."`";
		}else{
			$proffessbranch="";
		}
		
		if($rowr['pointgrade']<>""){
			$pointgrade="`".$rowr['pointgrade']."`";
		}else{
			$pointgrade="";
		}
		
		if($rowr['passdescr']<>""){
			$passdescr="`".$rowr['passdescr']."`";
		}else{
			$passdescr="";
		}
		
		if($rowr['finishdescr']<>""){
			$finishdescr="`".$rowr['finishdescr']."`";
		}else{
			$finishdescr="";
		}
		
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$diklattype."|".$diklatcode."|".$diklattitle."|".$udiklat."|".$proffesscode."|".$proffesslevel."|".$pointgrade."|".$point."|".$passdescr."|".$finishdescr."|".$certicode."|".$publishdate."|".$certidateend."\r\n";		
	}
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	