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
	
	$datepicker1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	$csv_output="";		
	$where="";
	
	if ($rectification == "") $rectification=0;//pembetulan
	
	$where=" a.`datefr`='$datepicker1' AND a.`datetl`='$datepicker2' AND a.`processpay`='sly'";
	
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
			
	$intc=0;
	$filename = "1721A1_Monthly_" . $from_years . sprintf("%02d", $from_month);
	
	$csv_output="Masa Pajak" . $comma . "Tahun Pajak" . $comma . "Pembetulan" . $comma . "NPWP" . $comma . "Nama" . 
				$comma . "Kode Pajak" . $comma . "Jumlah Bruto" . $comma . "Jumlah PPh" . $comma . "Kode Negara\r\n";
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC";
			// echo $query;exit;
	$mys=sql_query($query);	
	while ($rowr = sql_fetch_array($mys)) {			
		$intc++;
		
		$nik=$rowr["empid"];
		$name=trim(trim($rowr["firstname"] . " " . $rowr["midname"]) . " " . $rowr["midname"]);
		$npwp=$rowr["taxid"];
		list($positionid, $position)=explode(",", $rowfr["positionid"]);
		
		//periode potongan
		if (substr($rowr['hiredate'],0,4) == '$from_years'){
			if(substr($rowr['hiredate'],8,2) >= 16) $min=1; else $min=0;
			
			$masa=substr($rowr['hiredate'],8,2) + 0 - $min;
		} else {
			$masa=$from_month;	
		}
		
		$bpjs=0;		
		$salary=0;	
		for($i=1; $i <= 50; $i++){
			$desc=strtolower($rowr["desc" . $i]);
			if($desc != ""){
				if($desc == "bpjs [4%]" || $desc == "bpjs [0,5%]" || $desc == "bpjs [1%]")
					$bpjs+=floatval(decrypt($rowr["amount" . $i]));
					
				if($desc == "upah pokok" || $desc == "salary" || $desc == "upah")
					$salary=floatval(decrypt($rowr["amount" . $i]));
			}
		}
		
		$income=floatval(decrypt($rowr["incometxth"]));
		$pph=floatval(decrypt($rowr["pph21paid"]));
		if($salary > 0){
			$csv_output.= $masa . $comma . $from_years . $comma . $rectification . $comma . $npwp . $comma . 
						  $name . $comma . "21-100-01" . $comma . $income . $comma . $pph . $comma . "\r\n";
		}
	}
	
	header("Content-type: application/vnd.ms-excel");
	header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;