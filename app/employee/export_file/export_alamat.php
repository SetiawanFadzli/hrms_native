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
	
	$filename = "Alamat";
	
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
			
	$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Alamat`|`Rumah Atas Nama`|`Alamat Lengkap`|`Provinsi`|`Kota/Kabupaten`|`Kode Pos`|`Negara`|`Jarak dari kantor`\r\n";		
	
	$query="SELECT * FROM `tbempinfa`";
	
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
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
		//$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Alamat`|`Rumah Atas Nama`|`Alamat Lengkap`|`Provinsi`|`Kota/Kabupaten`|`Kode Pos`|`Negara`|`Jarak dari kantor`\r\n";		
		$startdate=GET_DATA_ALAMAT($rowr['empid'],"startdate");
		$enddate=GET_DATA_ALAMAT($rowr['empid'],"enddate");
		$addresstype=GET_DATA_ALAMAT($rowr['empid'],"addresstype");
		$addresshousename=GET_DATA_ALAMAT($rowr['empid'],"addresshousename");
		$address1=GET_DATA_ALAMAT($rowr['empid'],"address1");
		$provinsi=GET_DATA_ALAMAT($rowr['empid'],"provinsi");
		$kotakab=GET_DATA_ALAMAT($rowr['empid'],"kotakab");
		$postcode1=GET_DATA_ALAMAT($rowr['empid'],"postcode1");
		$negara=GET_DATA_ALAMAT($rowr['empid'],"negara");
		$distance=GET_DATA_ALAMAT($rowr['empid'],"distance");
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$addresstype."|".$addresshousename."|".$address1."|".$provinsi."|".$kotakab."|".$postcode1."|".$negara."|".$distance."\r\n";	
	}
	
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	function GET_DATA_ALAMAT($empid,$param){
		$S="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$hasil="";
		
		if(strtolower($param)=="startdate"){
			if($D['addressdatefr']<>"" && $D['addressdatefr']<>"0000-00-00"){
				list($year,$month,$day)=explode("-",$D['addressdatefr']);
				$hasil="`".$day.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="enddate"){
			if($D['addressdatetl']<>"" && $D['addressdatetl']<>"0000-00-00"){
				list($year,$month,$day)=explode("-",$D['addressdatetl']);
				$hasil="`".$day.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="addresstype"){
			if($D['addresstype']<>""){
				$hasil="`".$D['addresstype']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="addresshousename"){
			if($D['addresshousename']<>""){
				$hasil="`".$D['addresshousename']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="address1"){
			if($D['address1']<>""){
				$D['address1']=str_replace(","," ",$D['address1']);
				$hasil="`".$D['address1']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="provinsi"){
			if($D['provinsi']<>""){
				$hasil="`".$D['provinsi']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="kotakab"){
			if($D['kotakab']<>""){
				$hasil="`".$D['kotakab']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="postcode1"){
			if($D['postcode1']<>""){
				$hasil="`".$D['postcode1']."`";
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
		
		if(strtolower($param)=="distance"){
			if($D['distance']<>""){
				$hasil="`".$D['distance']."`";
			}else{
				$hasil="";
			}
		}
		
		
		return $hasil;
	}
	