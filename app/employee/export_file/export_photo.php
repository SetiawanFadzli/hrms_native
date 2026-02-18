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
	$from_month=$_GET["month"];
	$from_years=$_GET["years"];
	$companyid=$_GET['company'];
	$deptid=$_GET['dept'];	
	$titleid=$_GET['title'];
	$comma=$_GET['separator'];
	$rectification=$_GET['rectification'];
	
	$csv_output="";		
	$where="";
	
	if ($rectification == "") $rectification=0;//pembetulan
	
	$where=" YEAR(a.`datetl`)='$from_years' AND a.`processpay`='sly'";
	
	if ($empid != ""){
		if ($where == ""){
			$where="b.`empid`='$empid'";
		}else{
			$where.=" AND b.`empid`='$empid'";
		}
	}
		
	if ($companyid != ""){
		if ($where == ""){
			$where="b.`companyid`='$companyid'";
		}else{
			$where.=" AND b.`companyid`='$companyid'";
		}
	}
	
	if ($deptid != ""){
		if ($where==""){
			$where="b.`deptid`='$deptid'";
		}else{
			$where.=" AND b.`deptid`='$deptid'";
		}
	}
	
	if ($titleid != ""){
		if ($where==""){
			$where="b.`titleid`='$titleid'";
		}else{
			$where.=" AND b.`titleid`='$titleid'";
		}
	}
	
	$where.=" AND `divisionid`<>'KOPEMI' and (`pph21param`<>'')  and (b.`empid`<>'KOM23')";//KOM23 ATAS NAMA SYARKAWI
	
	$filename = "Photo";
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
			
	$csv_output="`NIP`|`Lokasi Foto`|`Nama File`\r\n";		
	
	$query="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active'";
	
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
	$comma="|";//
	$mys=sql_query($query);	
	
	while ($rowr = sql_fetch_array($mys)) {
		if($rowr['imagedir']<>""){
			$pecah_photo=explode("/",$rowr['imagedir']);
			$lokasiphoto="`".$pecah_photo[0]."/".$pecah_photo[1]."/".$pecah_photo[2]."/`";
			$namaphoto="`".$pecah_photo[3]."`";
		}
		$csv_output.="`".$rowr['empid']."`|".$lokasiphoto."|".$namaphoto."\r\n";		
	}
	
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	