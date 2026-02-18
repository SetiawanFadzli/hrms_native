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
	//$where="year("");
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
	$filename = "Master Personal";
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
			
	$csv_output="`NIP`|`Start Date (Tgl Lahir)`|`End Date`|`Tgl Masuk`|`Tgl Capeg`|`Tgl Tetap`|`Title`|`Nama Lengkap`|`Gelar Depan`|`Gelar Belakang`|`Know As`|`Tempat Lahir`|`Tanggal Lahir`|`Negara Lahir`|`Jenis Kelamin`|`Agama`|`Status Nikah`|`Tanggal Nikah`|`Status Kewarganegaraan`|`Golongan Darah`|`Suku`|`No Telp Utama`|`No Telp Cadangan 1`|`No Telp Cadangan 2`|`No Telp Cadangan 3`|`No Telp Darurat`|`Jenis Dplk`|`ID Dplk`|`Bank Dplk`|`No BPJS Kesehatan`|`No BPJS TK`|`Bank Payroll`|`Bank Atas Nama Payroll`|`No Rekening Payroll`|`Summary Pribadi`|`Interest`|`Identity PLN Group`\r\n";		
	
	$query="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active'";
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
	$comma="|";//
	$mys=sql_query($query);	
	
	while ($rowr = sql_fetch_array($mys)) {
		$birthday=GET_PERSONAL_DATA($rowr['empid'],"birthday");
		LIST($year,$month,$tgl)=explode("-",$rowr['resigndate']);
		$resigndate=$tgl.".".$month.".".$year;
		LIST($year,$month,$tgl)=explode("-",$rowr['hiredate']);
		$hiredate=$tgl.".".$month.".".$year;
		$namalengkap=$rowr['firstname']." ".$rowr['midname']." ".$rowr['lastname'];
		LIST($year,$month,$tgl)=explode("-",$rowr['permanentdate']);
		
		if($rowr['permanentdate']<>"" && $rowr['permanentdate']<>"0000-00-00"){
			$permanentdate="`".$tgl.".".$month.".".$year."`";
		}else{
			$permanentdate="";
		}
		
		$tempatlahir=GET_PERSONAL_DATA($rowr['empid'],"hometown");
		$negara=GET_PERSONAL_DATA($rowr['empid'],"negara");
		$gender=GET_PERSONAL_DATA($rowr['empid'],"gender");
		$agama=GET_PERSONAL_DATA($rowr['empid'],"agama");
		$status_nikah=GET_TAX_STATUS($rowr['empid']);
		$marrieddate=GET_PERSONAL_DATA($rowr['empid'],"marrieddate");
		$goldar=GET_PERSONAL_DATA($rowr['empid'],"goldar");
		$ethnic=GET_PERSONAL_DATA($rowr['empid'],"ethnic");
		$notelputama=GET_PERSONAL_DATA($rowr['empid'],"notelputama");
		$gelarpertama=GET_PERSONAL_DATA($rowr['empid'],"gelarpertama");
		$gelarbelakang=GET_PERSONAL_DATA($rowr['empid'],"gelarbelakang");
		$firsttitle=GET_PERSONAL_DATA($rowr['empid'],"firsttitle");
		$citistatus=GET_PERSONAL_DATA($rowr['empid'],"citistatus");
		
		if($rowr['bpjs']<>""){
			$nobpjskes="`".$rowr['bpjs']."`";
		}else{
			$nobpjskes="";
		}
		
		if($rowr['jamsostek']<>""){
			$nobojstk="`".$rowr['jamsostek']."`";
		}else{
			$nobojstk="";
		}
		LIST($bankkodeid,$bankpayroll)=explode(",",$rowr['bankid']);
		
		if($rowr['bankid']<>""){
			$bankpayroll="`".$bankpayroll."`";
		}else{
			$bankpayroll="";
		}
		
		if($rowr['accname']<>""){
			$accname="`".$rowr['accname']."`";
		}else{
			$accname="";
		}
		
		if($rowr['accnumber']){
			$accnumber="`".$rowr['accnumber']."`";
		}else{
			$accnumber="";
		}
		
		$csv_output.="`".$rowr['empid']."`|".$birthday."|`".$resigndate."`|`".$hiredate."`||".$permanentdate."|".$firsttitle."|`".$namalengkap."`|".$gelarpertama."|".$gelarbelakang."||".$tempatlahir."|".$birthday."|".$negara."|".$gender."|".$agama."|".$status_nikah."|".$marrieddate."|".$citistatus."|".$goldar."|".$ethnic."|".$notelputama."||||||||".$nobpjskes."|".$nobojstk."|".$bankpayroll."|".$accname."|".$accnumber."|||\r\n";		
	}
	
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;
	
	function GET_PERSONAL_DATA($empid,$param){
		$S="SELECT * FROM `tbemppersinfa` WHERE `empid`='".$empid."'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$hasil="";
		
		if(strtolower($param)=="birthday"){
			LIST($year,$month,$tgl)=explode("-",$D['birthday']);
			if($D['birthday']<>""){
				$hasil="`".$tgl.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="hometown"){
			if($D['hometown']<>""){
				$hasil="`".$D['hometown']."`";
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
		
		if(strtolower($param)=="gender"){
			if(strtolower($D['genderid'])=="1,male"){
				if($D['genderid']<>""){
					$hasil="`JK1`";
				}else{
					$hasil="";
				}
			}
			if(strtolower($D['genderid'])=="2,female"){
				if($D['genderid']<>""){
					$hasil="`JK2`";
				}else{
					$hasil="";
				}
			}
		}
		
		if(strtolower($param)=="marrieddate"){
			LIST($year,$month,$tgl)=explode("-",$D['marrieddate']);
			
			if($D['marrieddate']<>"" && $D['marrieddate']<>"0000-00-00"){
				$hasil="`".$tgl.".".$month.".".$year."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="goldar"){
			if(strtolower($D['blood'])=="a"){
				$hasil="`GOLD9`";
			}
			if(strtolower($D['blood'])=="b"){
				$hasil="`GOLD10`";
			}
			if(strtolower($D['blood'])=="o"){
				$hasil="`GOLD11`";
			}
			if(strtolower($D['blood'])=="ab"){
				$hasil="`GOLD12`";
			}
		}
		
		if(strtolower($param)=="ethnic"){
			if($D['ethnic']<>""){
				$hasil="`".$D['ethnic']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="notelputama"){
			if($D['hometelp']<>""){
				$hasil="`".$D['hometelp']."`";
			}else{
				$hasil="";
			}
		}
		//if(strtolower($param)=="gelarpertama"){
		if(strtolower($param)=="gelarpertama"){
			if($D['edutitlefirst']<>""){
				$hasil="`".$D['edutitlefirst']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="gelarbelakang"){
			if($D['edutitle']<>""){
				$hasil="`".$D['edutitle']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="firsttitle"){
			if($D['firsttitle']<>""){
				$hasil="`".$D['firsttitle']."`";
			}else{
				$hasil="";
			}
		}
		
		if(strtolower($param)=="agama"){
			if(strtolower($D['relid'])=="1,islam"){
				$hasil="`ISL`";
			}
			if(strtolower($D['relid'])=="2,protestan"){
				$hasil="`PRT`";
			}
			if(strtolower($D['relid'])=="3,khonghucu"){
				$hasil="`KHC`";
			}
			if(strtolower($D['relid'])=="4,hindu"){
				$hasil="HND";
			}
			if(strtolower($D['relid'])=="5,budha"){
				$hasil="`BDH`";
			}
			if(strtolower($D['relid'])=="5,budha"){
				$hasil="`BDH`";
			}
		}
		
		if(strtolower($param)=="citistatus"){
			$hasil=$D['citistatus'];
		}
		return $hasil;
	}
	
	function GET_TAX_STATUS($empid){
		$S="select * from `tbemptaxstatusa` WHERE `empid`='$empid' ORDER BY `datet` DESC";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		$hasil="";
		
		if(strtolower($D['maritalcid'])=="1,s0"){
			$hasil="`SN1`";
		}
		
		if(strtolower(substr($D['maritalcid'],2,1))=="k"){
			$hasil="`SN2`";
		}
		
		if(strtolower(substr($D['maritalcid'],2,1))=="t"){
			$hasil="`SN3`";
		}
		return $hasil;
	}