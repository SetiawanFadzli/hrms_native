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
	
	$csv_output="";		
	
	$filename = "Sosial_Media";
	
	$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Media Sosial`|`ID Media Sosial`\r\n";		
	
	$query="SELECT * FROM `tbtmedsos`";
	
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
	$comma="|";//
	$mys=sql_query($query);	
	//while($rowr=sql_fetch_array($mys)){
	//while($rowr=$sql_fetch_array($mys));	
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
		
		if($rowr['type']<>""){
			$type="`".$rowr['type']."`";
		}else{
			$type="";
		}
		
		if($rowr['nick']<>""){
			$nick="`".$rowr['nick']."`";
		}else{
			$nick="";
		}
		
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$type."|".$nick."\r\n";	
	}
	
	header("Content-type: application/vnd.ms-excel");
	header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	function GET_DATA_MEDSOS($empid,$param){
		$S="SELECT * FROM `tbtmedsos` WHERE `empid`='$empid' ORDER BY `datetl` DESC";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$hasil="";
		
		if(strtolower($param)=="startdate"){
			if($D['datefr']<>"" && $D['datefr']<>"0000-00-00"){
				list($year,$month,$day)=explode("-",$D['datefr']);
				$hasil="`".$day.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="enddate"){
			if($D['datetl']<>"" && $D['datetl']<>"0000-00-00"){
				list($year,$month,$day)=explode("-",$D['datetl']);
				$hasil="`".$day.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="descr"){
			if($D['descr']<>""){
				$hasil="`".$D['descr']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="eduid"){
			if($D['eduid']<>""){
				$hasil="`".$D['eduid']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="major"){
			
			if($D['major']<>""){
				$hasil="`".$D['major']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="schooln"){
			if($D['schooln']<>""){
				$hasil="`".$D['schooln']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="placee"){
			if($D['placee']<>""){
				$hasil="`".$D['placee']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="negara"){
			if($D['negara']<>""){
				$hasil="`".$D['negara']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="beforescore"){
			if($D['beforescore']<>""){
				$hasil="`".$D['beforescore']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="oldunit"){
			if($D['oldunit']<>""){
				$hasil="`".$D['oldunit']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="score"){
			if($D['score']<>""){
				$hasil="`".$D['score']."`";
			}else{
				$hasil="";
			}
		}
		return $hasil;
	}
	