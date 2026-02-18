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
	
	$filename = "Diklat Instansi";
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
	
	$csv_output="`NIP`|`Start Date`|`End Date`|`Jenis Diklat`|`Kode Diklat`|`Judul Diklat`|`Penyelenggaraan`|`Kode Profesi`|`Level Profesiensi`|`Nama Institusi Diklat`|`Kota Institusi Diklat`|`Kota Lainnya`|`Negara Institusi Diklat`|`Angka Lama Diklat`|`Satuan Lama Diklat`|`Nilai`|`Grade Nilai`|`Jenis Pelaksanaan`|`Jenis Sertifikat`|`Sifat Diklat`|`Konfirmasi Kehadiran`|`Keterangan Lulus`|`Kode Sertifikat`|`Tanggal Terbit Sertifikat`|`Tanggal Selesai Sertifikat`|`Udiklat`|`Keterangan Realisasi`|`Keterangan Penyelesaian`|`Kode Dahan Profesi`|`Dahan Profesi`\r\n";//

	
	// $csv_output="`NIP`|`Start Date`|`End Date`|`Keterangan Pendidikan`|`Jenis Pendidikan`|`Jurusan`|`Nama Institusi Pendidikan`|`Kota Institusi Pendidikan`|`Kota Institusi Pendidikan Lainnya`|`Negara Institusi Pendidikan`|`Angka Lama Pendidikan`|`Satuan Lama Pendidikan`|`Nilai`\r\n";		
	
	$query="SELECT * FROM `tbtdiklatinst`";
	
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
		
		// $enddate=GET_DATA_PENDIDIKAN($rowr['empid'],"datetl");
		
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
		
		if($rowr['management']<>""){
			$management="`".$rowr['management']."`";
		}else{
			$management="";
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
		
		if($rowr['diklatinstcity']<>""){
			$diklatinstcity="`".$rowr['diklatinstcity']."`";
		}else{
			$diklatinstcity="";
		}
		
		if($rowr['diklatinstcityother']<>""){
			$diklatinstcityother="`".$rowr['diklatinstcityother']."`";
		}else{
			$diklatinstcityother="";
		}
		
		if($rowr['diklatinstcitynation']<>""){
			$diklatinstcitynation="`".$rowr['diklatinstcitynation']."`";
		}else{
			$diklatinstcitynation="";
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
		
		if($rowr['implementtype']<>""){
			$implementtype="`".$rowr['implementtype']."`";
		}else{
			$implementtype="";
		}
		
		if($rowr['sertifictype']<>""){
			$sertifictype="`".$rowr['sertifictype']."`";
		}else{
			$sertifictype="";
		}
		
		if($rowr['diklatchar']<>""){
			$diklatchar="`".$rowr['diklatchar']."`";
		}else{
			$diklatchar="";
		}
		
		if($rowr['absconfirm']<>""){
			$absconfirm="`".$rowr['absconfirm']."`";
		}else{
			$absconfirm="";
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
		
		if($rowr['certidatestart']<>"" && $rowr['certidatestart']<>"0000-00-00"){
			list($year,$month,$day)=explode("-",$rowr['certidatestart']);
			$certidatestart="`".$day.".".$month.".".$year."`";
		}else{
			$certidatestart="";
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
		
		if($rowr['realdesc']<>""){
			$realdesc="`".$rowr['realdesc']."`";
		}else{
			$realdesc="";
		}
		
		if($rowr['solutiondesc']<>""){
			$solutiondesc="`".$rowr['solutiondesc']."`";
		}else{
			$solutiondesc="";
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
		
		$csv_output.="`".$rowr['empid']."`|".$startdate."|".$enddate."|".$diklattype."|".$diklatcode."|".$diklattitle."|".$management."|".$proffesscode."|".$proffesslevel."|".$diklatinstname."|".$diklatinstcity."|".$diklatinstcityother."|".$diklatinstcitynation."|".$diklatoldpoint."|".$diklatoldunit."|".$point."|".$gradepoint."|".$implementtype."|".$sertifictype."|".$diklatchar."|".$absconfirm."|".$passdesc."|".$certicode."|".$certidatestart."|".$certidateend."|".$udiklat."|".$realdesc."|".$solutiondesc."|".$proffessbranchcode."|".$proffessbranch."\r\n";		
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
	