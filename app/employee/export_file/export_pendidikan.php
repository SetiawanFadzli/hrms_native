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
	
	$filename = "Pendidikan";
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
			
	$csv_output="`NIP`|`Start Date`|`End Date`|`Keterangan Pendidikan`|`Jenis Pendidikan`|`Jurusan`|`Nama Institusi Pendidikan`|`Kota Institusi Pendidikan`|`Kota Institusi Pendidikan Lainnya`|`Negara Institusi Pendidikan`|`Angka Lama Pendidikan`|`Satuan Lama Pendidikan`|`Nilai`\r\n";		
	
	$query="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active'";
	
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
	$comma="|";//
	$mys=sql_query($query);	
	
	while ($rowr = sql_fetch_array($mys)) {
		$startdate=GET_DATA_PENDIDIKAN($rowr['empid'],"startdate");
		$enddate=GET_DATA_PENDIDIKAN($rowr['empid'],"enddate");
		$descr=GET_DATA_PENDIDIKAN($rowr['empid'],"descr");
		$eduid=GET_DATA_PENDIDIKAN($rowr['empid'],"eduid");
		$major=GET_DATA_PENDIDIKAN($rowr['empid'],"major");
		$schooln=GET_DATA_PENDIDIKAN($rowr['empid'],"schooln");
		$placee=GET_DATA_PENDIDIKAN($rowr['empid'],"placee");
		$negara=GET_DATA_PENDIDIKAN($rowr['empid'],"negara");
		$beforescore=GET_DATA_PENDIDIKAN($rowr['empid'],"beforescore");
		$oldunit=GET_DATA_PENDIDIKAN($rowr['empid'],"oldunit");
		$score=GET_DATA_PENDIDIKAN($rowr['empid'],"score");
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$descr."|".$eduid."|".$major."|".$schooln."|".$placee."||".$negara."|".$beforescore."|".$oldunit."|".$score."\r\n";		
	}
	
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	function GET_DATA_PENDIDIKAN($empid,$param){
		$S="SELECT * FROM `tbempeducationa` WHERE `empid`='$empid' ORDER BY `datetl` DESC";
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
			if($empid=="10024"){
				// $D['major'];
				// echo "--".$D['datefr']."--".$D['datetl']."--".$D['major']."<br/>";
				// exit;
			}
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
	