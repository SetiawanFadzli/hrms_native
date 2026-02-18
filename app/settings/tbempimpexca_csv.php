<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();
	
	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data CSV</title>
		<?php echo $grabber; ?>
	</head>
<?php
	$toprocess=$_POST["toprocess"];

	// echo "28 =>".$toprocess."<br/>";
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==3){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}
	
	if($_POST["download1"]){
		if($_POST['toprocess']=="Personal Data"){
			$myfile="common/bin/emi_export_csv/PERSONALDATA_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Photo"){
			$myfile="common/bin/emi_export_csv/FOTO_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Pendidikan"){
			$myfile="common/bin/emi_export_csv/PENDIDIKAN_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Sosial Media"){
			$myfile="common/bin/emi_export_csv/MEDIASOSIAL_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Alamat"){
			$myfile="common/bin/emi_export_csv/ALAMAT_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Identitas Lainnya"){
			$myfile="common/bin/emi_export_csv/IDENTITASLAINNYA_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Sertifikat"){
			$myfile="common/bin/emi_export_csv/SERTIFIKASIKOMPETENSI_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Diklat Instansi"){
			$myfile="common/bin/emi_export_csv/DIKLAT_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']=="Diklat Penjenjangan"){
			$myfile="common/bin/emi_export_csv/DIKLATPENJENJANGAN_INSTANSI_TGL.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==10){
			// $myfile="common/bin/skill.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==11){
			// $myfile="common/bin/test result.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==12){
			// $myfile="common/bin/contract.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==13){
			// $myfile="common/bin/Equipment.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==14){
			// $myfile="common/bin/other.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==15){
			
			header("location:app/settings/expbenefitbik.php");
		}
	} 
	
	if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		$yes=0;
		$no=0;
		$now=date("Y-m-d");
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			$arr=array();
			$n=0;
			
			if($toprocess != 3){
				$arr=array();
				$arr1=array();
				$arr2=array();
				$arr3=array();
				$arr4=array();
				$arr5=array();
				$arr6=array();
				$arr7=array();
				$arr8=array();
				$arr9=array();
				$arr10=array();
				$arr11=array();
				$arr12=array();
				$arr13=array();
				$arr14=array();
				$arr15=array();
				$arr16=array();
				$query="select * from `tbtcompanya`";
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr1["id"][$n]=strtolower($r["companyid"]);
					$arr1["name"][$n]=strtolower($r["companyname"]);
					$arr1["full"][$n]=$r["companyid"] . "," . $r["companyname"];
					$arr1["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
				}// End Company List
			
				$query="select * from `tbtdivisiona`"; // Division List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr2["id"][$n]=strtolower($r["divisionid"]);
					$arr2["name"][$n]=strtolower($r["divisionname"]);
					$arr2["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
					$arr2["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);	
				}// End Division List
			
				$query="select * from `tbtdepta`";// Dept List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr3["id"][$n]=strtolower($r["deptid"]);
					$arr3["name"][$n]=strtolower($r["deptname"]);
					$arr3["full"][$n]=$r["deptid"] . "," . $r["deptname"];
					$arr3["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
				}// End Department List
			
				
				$query="select * from `tbtpositiona`";
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr4["id"][$n]=strtolower($r["positionid"]);
					$arr4["name"][$n]=strtolower($r["descr"]);
					$arr4["full"][$n]=$r["positionid"] . "," . $r["descr"];
					$arr4["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
				}// End Position List
			
				$query="select * from `tbttitlea`";// Title List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr5["id"][$n]=strtolower($r["titleid"]);
					$arr5["name"][$n]=strtolower($r["titlename"]);
					$arr5["full"][$n]=$r["titleid"] . "," . $r["titlename"];
					$arr5["str"][$n]=strtolower($r["titleid"] . "," . $r["titlename"]);
				}// End Title List
			
				// Employee Status List
				$stids=array(1=>"1","2","3");
				$stnames=array(1=>"Contract","Permanent","Not Active");
				
				for ($i=1;$i<=3;$i++){
					$arr6["id"][$i]=strtolower($stids[$i]);
					$arr6["name"][$i]=strtolower($stnames[$i]);
					$arr6["full"][$i]=$stids[$i] . "," . $stnames[$i];
					$arr6["str"][$i]=strtolower($stids[$i] . "," . $stnames[$i]);
				}// End Employee Status List
			
				$catids=array(1=>"1","2","3","4");// Employee Category List
				$catnames=array(1=>"Monthly","Daily","Honorer","Expatriat");
				
				for ($i=1;$i<=4;$i++){
					$arr7["id"][$i]=strtolower($catids[$i]);
					$arr7["name"][$i]=strtolower($catnames[$i]);
					$arr7["full"][$i]=$catids[$i] . "," . $catnames[$i];
					$arr7["str"][$i]=strtolower($catids[$i] . "," . $catnames[$i]);
				}// End Employee Category List
				
				$relid=array(1 => "1", "2", "3", "4", "5");//religion list
				$relnm=array(1 => "Islam", "Kristen", "Khatolik", "Hindu", "Budha");
				for($i=1;$i<=5;$i++){
					$arr8["id"][$i]=strtolower($relid[$i]);
					$arr8["name"][$i]=strtolower($relnm[$i]);
					$arr8["full"][$i]=$relid[$i] . "," . $relnm[$i];
					$arr8["str"][$i]=strtolower($relid[$i] . "," . $relnm[$i]);
				}// End religion list
				
				//Genre List
				$genid=array(1 => "1", "2");
				$gennm=array(1 => "Male", "Female");
				for($i=1;$i<=2;$i++){
					$arr9["id"][$i]=strtolower($genid[$i]);
					$arr9["name"][$i]=strtolower($gennm[$i]);
					$arr9["full"][$i]=$genid[$i] . "," . $gennm[$i];
					$arr9["str"][$i]=strtolower($genid[$i] . "," . $gennm[$i]);
				}// end genre list
			
				$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
				$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
				for($i=1;$i<=10;$i++){
					$arr10["id"][$i]=strtolower($eduid[$i]);
					$arr10["name"][$i]=strtolower($eduname[$i]);
					$arr10["full"][$i]=$eduid[$i] . "," . $eduname[$i];
					$arr10["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
				} // end education list
			
				$taxmethodid=array(1 => "1", "2", "3");//tax method List
				$taxmethodnm=array(1 => "Gross", "Gross Up", "Nett");
				for($i=1;$i<=3;$i++){
					$arr11["id"][$i]=strtolower($taxmethodid[$i]);
					$arr11["name"][$i]=strtolower($taxmethodnm[$i]);
					$arr11["full"][$i]=$taxmethodid[$i] . "," . $taxmethodnm[$i];
					$arr11["str"][$i]=strtolower($taxmethodid[$i] . "," . $taxmethodnm[$i]);
				}// end tax method list
				
				$taxstsid=array(1 => "1", "2", "3", "4", "5", "6", "7", "8");//tax status list
				$taxstsnm=array(1 => "S0", "K0", "K1", "K2", "K3", "TK1", "TK2", "TK3");
				for($i=1;$i<=8;$i++){
					$arr12["id"][$i]=strtolower($taxstsid[$i]);
					$arr12["name"][$i]=strtolower($taxstsnm[$i]);
					$arr12["full"][$i]=$taxstsid[$i] . "," . $taxstsnm[$i];
					$arr12["str"][$i]=strtolower($taxstsid[$i] . "," . $taxstsnm[$i]);
				}//end tax status list
				
				$query="select * from `tbtbanka`";//bank name list
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr13["id"][$n]=strtolower($r["bankid"]);
					$arr13["name"][$n]=strtolower($r["bankname"]);
					$arr13["full"][$n]=$r["bankid"] . "," . $r["bankname"];
					$arr13["str"][$n]=strtolower($r["bankid"] . "," . $r["bankname"]);
				}//bank name list
				
				$query="select * from `tbtlanga`";//language list
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr14["id"][$n]=strtolower($r["langid"]);
					$arr14["name"][$n]=strtolower($r["descr"]);
					$arr14["full"][$n]=$r["langid"] . "," . $r["descr"];
					$arr14["str"][$n]=strtolower($r["langid"] . "," . $r["descr"]);
				}//end language list
				
				
				$skilllngid=array(1 => "1", "2", "3"); //skill language List
				$skilllngnm=array(1 => "Passive", "Active", "Both");
				
				for($i=1;$i<=3;$i++){
					$arr15["id"][$i]=strtolower($skilllngid[$i]);
					$arr15["name"][$i]=strtolower($skilllngnm[$i]);
					$arr15["full"][$i]=$skilllngid[$i] . "," . $skilllngnm[$i];
					$arr15["str"][$i]=strtolower($skilllngid[$i] . "," . $skilllngnm[$i]);
				}// end skill language list
				
				$query="select * from `tbtskilla`";//skill List
				$sql=@sql_query($query);
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr16["id"][$n]=strtolower($r['skillid']);
					$arr16["name"][$n]=strtolower($r['descr']);
					$arr16["full"][$n]=$r['skillid'] . "," . $r['descr'];
					$arr16["str"][$n]=strtolower($r['skillid'] . "," . $r['descr']);
				}// end skill language list
				
			}elseif($toprocess == 3){
				$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
				$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
				
				for($i=1;$i<=10;$i++){
					$arr["id"][$i]=strtolower($eduid[$i]);
					$arr["name"][$i]=strtolower($eduname[$i]);
					$arr["full"][$i]=$eduid[$i] . "," . $eduname[$i];
					$arr["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
				} // end education list
			}
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);// Reader excell 
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			// exit;
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="Personal Data"){
					// echo "319";
					$query="";
					$hal="Import Data Master Employee";
					
					$s="select * from tbempinfa where companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$num=sql_num_rows($q);
					$msg="";
						
					if(!empty($value[0])){
						$query="select * from `tbempinfa` where `tbempinfa`.`empid`='".trim($value[0])."'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						for ($j=0;$j<=37;$j++){
							if($j==0){
								$empid=$value[$j];
							}
							if ($j==1){ // Pecah Nama Jika Ada
								$pecah_birthday=explode(".",$value[$j]);
								$birthday=$pecah_birthday[2]."-".$pecah_birthday[1]."-".$pecah_birthday[0];
								// echo "343 =>".$birthday."<br/>";
							}
							
							if ($j==2){ // find company
								$pecah_resigndate=explode(".",$value[$j]);
								$resigndate=$pecah_resigndate[2]."-".$pecah_resigndate[1]."-".$pecah_resigndate[0];
								// echo "348 =>".$resigndate."<br/>";
							} // end find
							
							if ($j==3){ // find company
								$pecah_hiredate=explode(".",$value[$j]);
								$hiredate=$pecah_hiredate[2]."-".$pecah_hiredate[1]."-".$pecah_hiredate[0];
								// echo "355 =>".$hiredate."<br/>";
							} // end find
							
							if($j==5){
								$pecah_permanentdate=explode(".",$value[$j]);
								$permanentdate=$pecah_permanentdate[2]."-".$pecah_permanentdate[1]."-".$pecah_permanentdate[0];
								// echo "361 =>".$permanentdate."<br/>";
							}
							
							if($j==6){
								$firsttitle=$value[$j];
								if(strtolower($firsttitle)=="bpk"){
									$firsttitle="T1";
								}
								if(strtolower($firsttitle)=="ibu"){
									$firsttitle="T2";
								}
							}
							
							if($j==7){
								$pecah_fullname=explode(" ",$value[$j]);
								$firstname=$pecah_fullname[0];
								$midname=$pecah_fullname[1];
								$lastname=$pecah_fullname[2];
								// echo "373 =>".$firstname."-".$midname."-".$lastname."<br/>";
							}
							
							if($j==8){
								$edutitlefirst=$value[$j];
								$ARR_FET_CODE=array("Drs."=>"GD2","Drs. Ak."=>"GD3","Drs. Ir."=>"GD4","DR."=>"GD5","dr."=>"GD6","DR. Ir."=>"GD7","Ir."=>"GD8","Ir. Drs."=>"GD9","Ir. DR."=>"GD10","Prof."=>"GD11","Prof. Ir."=>"GD12","H."=>"GD13","Dra."=>"GD1");
								$edutitlefirst=$ARR_FET_CODE[$edutitlefirst];
								// echo "373 =>".$firstname."-".$midname."-".$lastname."<br/>";
							}
							
							if($j==9){
								$edutitle=$value[$j];
								
								
								
								$ARR_LET_CODE=array("Ak.MM"=>"GB2","AT"=>"GB3","A.Ma."=>"GB4","A.Md."=>"GB5","A.P."=>"GB6","BA"=>"GB7",
								"BBA"=>"GB8","Bc.Ak"=>"GB9","BC.Ec"=>"GB10","BC.Hk"=>"GB11","BE"=>"GB12","BEE"=>"GB13","BSc."=>"GB14","B.Ac"=>"GB15","CPMA"=>"GB16","Dipl. Ec,"=>"GB17",
								"DIPL.H"=>"GB18","DIPL.ING"=>"GB19","DIPL.P"=>"GB20","DIPL.PH"=>"GB21","DIPL.PM"=>"GB22","D.E.S.S"=>"GB23",
								"MA"=>"GB24","MAP"=>"GB25","MAppCom"=>"GB26","MBA."=>"GB27","MBI"=>"GB28","Meng.Sc."=>"GB29","MH"=>"GB30","MIM"=>"GB31",
								"MIT"=>"GB32","MM."=>"GB33","MPM"=>"GB34","MS"=>"GB35","MSBA"=>"GB36","MSc."=>"GB37","MSc.EE"=>"GB38","MSE"=>"GB39","MSM"=>"GB40",
								"M. Com"=>"GB41","M.Ag"=>"GB42","M.ENG"=>"GB43","M.ENG.Sc"=>"GB44","M.E.M."=>"GB45","M.Hum"=>"GB46","M.H."=>"GB467",
								"M.K3"=>"GB48","M.Kes"=>"GB49","M.Kn"=>"GB50","M.Kom"=>"GB51","M.MT"=>"GB52","M.M."=>"GB53","M.P"=>"GB54","M.Pd"=>"GB55",
								"M.PHIL"=>"GB56","M.Psi."=>"GB57","M.Psi.,Psikolog"=>"GB58","M.Si"=>"GB59","M.Sn"=>"GB60","M.T."=>"GB61",
								"PhD"=>"GB62","QIA."=>"GB63","SAB"=>"GB64","SE"=>"GB65","SE. Ak."=>"GB66","SH"=>"GB67","SH.CN."=>"GB68","Sm.Ak"=>"GB69",
								"Sm.Ek"=>"GB70","Sm.Hk"=>"GB71","Sp.Notaria"=>"GB72","SST"=>"GB73","S. Ked"=>"GB74","S. Pd"=>"GB75",
								"S.AB."=>"GB76","S.ADM"=>"GB77","S.Ag"=>"GB78","S.Ak."=>"GB79","S.Hut"=>"GB80","S.H.Int"=>"GB81","S.IP"=>"GB82",
								"S.I.A"=>"GB83","S.I.Kom."=>"GB84","S.KM"=>"GB85","S.Kom."=>"GB86","S.Mb"=>"GB87","S.Mn"=>"GB88","S.M."=>"GB89",
								"S.Pd"=>"GB90","S.Pi"=>"GB91","S.Pn"=>"GB92","S.Psi"=>"GB93","S.Pt"=>"GB94","S.S"=>"GB95","S.Si"=>"GB96","S.Sn"=>"GB97",
								"S.Sos"=>"GB98","S.ST"=>"GB99","S.TP"=>"GB100","S.Tr"=>"GB101","S.Tr.AB"=>"GB102","S.T."=>"GB103","P.Eng."=>"GB104","Ph.D."=>"GB105",
								"PhD"=>"GB106","RA"=>"GB107","RI"=>"GB108","S. Ked"=>"GB109","AhT"=>"1");
								$edutitle=$ARR_LET_CODE[$edutitle];
							}
							
							if($j==11){
								$hometown=$value[$j];
							}
							
							if($j==13){
								$negara=$value[$j];
								$S_negara="SELECT * FROM `tbtnegara` WHERE `namanegara` LIKE '%$negara%'";
								// echo $S_negara;
								$Q_negara=sql_query($S_negara);
								$D_negara=sql_fetch_array($Q_negara);
								$negara=$D_negara['kodenegara'];
							}
							
							if($j==14){
								$gender=$value[$j];
								if(strtolower($gender)=="jk1"){
									$gender="1,male";
								}
								if(strtolower($gender)=="jk2"){
									$gender="2,female";
								}
							}
							
							if($j==15){
								$agama=$value[$j];
								if(strtolower($agama)=="isl"){
									$agama="1,islam";
								}
								if(strtolower($agama)=="prt"){
									$agama="2,protestan";
								}
								if(strtolower($agama)=="khc"){
									$agama="3,khonghucu";
								}
								if(strtolower($agama)=="hnd"){
									$agama="4,hindu";
								}
								if(strtolower($agama)=="bdh"){
									$agama="5,budha";
								}
							}
							
							if($j==16){
								$status_nikah=$value[$j];
								if(strtolower($status_nikah)=="s0"){
									$status_nikah="1,S0";
								}
								if(strtolower($status_nikah)=="k0"){
									$status_nikah="2,K0";
								}
								if(strtolower($status_nikah)=="k1"){
									$status_nikah="3,K1";
								}
								if(strtolower($status_nikah)=="k2"){
									$status_nikah="4,K2";
								}
								if(strtolower($status_nikah)=="k3"){
									$status_nikah="5,K3";
								}
								if(strtolower($status_nikah)=="tk1"){
									$status_nikah="6,TK1";
								}
								if(strtolower($status_nikah)=="tk2"){
									$status_nikah="7,TK2";
								}
								if(strtolower($status_nikah)=="tk3"){
									$status_nikah="8,TK3";
								}
							}
							
							if($j==17){
								$pecah_marrieddate=explode(".",$value[$j]);
								$marrieddate=$pecah_marrieddate[2]."-".$pecah_marrieddate[1]."-".$pecah_marrieddate[0];
								// $marrieddate=$value[$j];
							}
							
							if($j==18){
								$citistatus=$value[$j];
								if(strtolower($citistatus)=="wni"){
										$citistatus="SK1";
								}
								if(strtolower($citistatus)=="wna"){
										$citistatus="SK2";
								}
								// echo "472=>".$citistatus."<br/>";
							}
							
							if($j==19){
								$goldar=$value[$j];
							}
							
							if($j==20){
								$ethnic=$value[$j];
							}
							
							if($j==21){
								$notelputama=$value[$j];
							}
							
							if($j==29){
								$nobpjskes=$value[$j];
								// echo "427=>".$nobpjskes."<br/>";
							}
							
							if($j==30){
								$nobojstk=$value[$j];
								// echo "427=>".$nobpjskes."<br/>";
							}
							
							if($j==31){
								$bankpayroll=$value[$j];
								
								$S_bankpayroll="SELECT * FROM `tbtbanka` where `bankname` LIKE '%$bankpayroll%'";
								$Q_bankpayroll=sql_query($S_bankpayroll);
								$D_bankpayroll=sql_fetch_array($Q_bankpayroll);
								$bankpayroll=$D_bankpayroll['bankid'].",".$D_bankpayroll['bankname'];
								
								// echo "427=>".$nobpjskes."<br/>";
							}
							
							if($j==32){
								$accname=$value[$j];
								// echo "427=>".$nobpjskes."<br/>";
							}
							
							if($j==33){
								$accnumber=$value[$j];
								// echo "427=>".$nobpjskes."<br/>";
							}
						}
						
						$query="UPDATE `tbempinfa` SET `resigndate`='$resigndate',`hiredate`='$hiredate',`firstname`='$firstname',`midname`='$midname',`lastname`='$lastname',`permanentdate`='$permanentdate',`bpjs`='$nobpjskes',`jamsostek`='$nobojstk',`bankid`='$bankpayroll',`accname`='$accname',`accnumber`='$accnumber' WHERE `empid`='$empid'";
						$hasil = @sql_query($query);
						
						$query2="UPDATE `tbemppersinfa` SET `birthday`='$birthday',`hometown`='$hometown',`negara`='$negara',`genderid`='$gender',`relid`='$agama', `marrieddate`='$marrieddate',`blood`='$goldar',`ethnic`='$ethnic',`hometelp`='$notelputama',`edutitlefirst`='$edutitlefirst',`edutitle`='$edutitle',`firsttitle`='$firsttitle',`citistatus`='$citistatus' WHERE `empid`='$empid'";
						$hasil2=sql_query($query2);
						
						$query3="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='15001' ORDER BY `datet` DESC";
						$hasil3=sql_query($query3);
						$dhasil3=sql_fetch_array($hasil3);
						if($dhasil3['empid']==""){
							$query3="INSERT INTO `tbemptaxstatusa`(`empid`,`maritalcid`,`datet`,`updated`,`username`) VALUES('$empid','$status_nikah','".date("Y")."-01-01','".date("Y-m-d")."','".$keico_username."')";
						}else{
							$query3="UPDATE `tbemptaxstatusa` SET `maritalcid`='$status_nikah' WHERE `empid`='$empid' AND `datet`='".$dhasil3['datet']."'";
						}
						$hasil3=sql_query($query3);
						
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}	
					}
				}else if($toprocess=="Photo"){
					// echo "563";
					$query="";
					$hal="Import Data Salary Employee";
					
					$msg="";
					if(!empty($value[0])){
						
						for ($j=0;$j<=2;$j++){
							if ($j==0){ // Pecah Nama Jika Ada
								$empid=$value[$j];
							}
								
							if ($j==2){ // find tax status
								$namefile="image/picture/employee/".$value[$j];
							} // end find
						}
						
						$query="update `tbempinfa` set `imagedir`='".$namefile."' WHERE `empid`='$empid'";
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}	
					}
				}elseif($toprocess=="Pendidikan"){
					// echo "590";
					$query="";
					$hal="Import Data Education";
					
					if(!empty($value[0])){
						for ($j=0;$j<=12;$j++){
							if($j==0){
								$empid=$value[$j];
							}
							if ($j==1){ // cari level education
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							}
							
							if ($j==2){ // find datefr
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if ($j==3){ // find datetl
								$descr=$value[$j];
								if(strtolower($descr)=="penyesuaian golongan"){
									$descr="KP2";
								}
								if(strtolower($descr)=="dasar pengangkatan"){
									$descr="KP1";
								}
								if(strtolower($descr)=="diakui"){
									$descr="KP3";
								}
								if(strtolower($descr)=="dicatat"){
									$descr="KP4";
								}
								if(strtolower($descr)=="pendidikan pengangkatan"){
									$descr="KP5";
								}
								if(strtolower($descr)=="dasar pengangkatan d1"){
									$descr="KP6";
								}
								if(strtolower($descr)=="dasar pengangkatan d2"){
									$descr="KP7";
								}
							} // end find
							
							if ($j==4){ // school name
								$eduid=$value[$j];
								$S_EDU="SELECT * FROM `tbteducationa` WHERE `eduid` LIKE '%$eduid%'";
								$Q_EDU=sql_query($S_EDU);
								$D_EDU=sql_fetch_array($Q_EDU);
								$eduid=$D_EDU['eduid'].",".$D_EDU['descr'];
							} // end find
							
							if ($j==5){ // School Address
								$major=$value[$j];
							} // end find
							
							if ($j==6){ // Certificate
								$schooln=$value[$j];
							} // end find
							
							if ($j==7){ // Descr
								$placee=$value[$j];
								$S_placee="SELECT * FROM `tbtkotakab` WHERE `namakabupaten` LIKE '%%'";
								$Q_placee=sql_query($S_placee);
								$D_placee=sql_fetch_array($Q_placee);
								$placee=$D_placee['kodekabupaten'];
							} // end find
							
							if ($j==9){ // Descr
								$negara=$value[$j];
								$S_negara="SELECT * FROM `tbtnegara` where `namanegara` LIKE '%$negara%'";
								$Q_negara=sql_query($S_negara);
								$D_negara=sql_fetch_array($Q_negara);
								$negara=$D_negara['kodenegara'];
							} // end find
							
							if ($j==10){ // Descr
								$beforescore=$value[$j];
							} // end find
							
							if ($j==11){ // Descr
								$oldunit=$value[$j];
								$ARR_OLDUNIT_NAME=array("Weeks","Months","Years","Semester","Classes","Days");
								$ARR_OLDUNIT_CODE=array("SL2","SL3","SL4","SL5","SL6","SL1");
								if(strtolower($oldunit)=="weeks"){
									$oldunit="SL2";
								}
								if(strtolower($oldunit)=="months"){
									$oldunit="SL3";
								}
								if(strtolower($oldunit)=="years"){
									$oldunit="SL4";
								}
								if(strtolower($oldunit)=="semester"){
									$oldunit="SL5";
								}
								if(strtolower($oldunit)=="classes"){
									$oldunit="SL6";
								}
								if(strtolower($oldunit)=="days"){
									$oldunit="SL1";
								}
							} // end find
							
							if ($j==12){ // Descr
								$score=$value[$j];
							} // end find
							
						}
						$S_pendidikan="SELECT * FROM `tbempeducationa` WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";
						$Q_pendidikan=sql_query($S_pendidikan);
						$D_pendidikan=sql_fetch_array($Q_pendidikan);
						
						if($D_pendidikan){
							$query="UPDATE `tbempeducationa` SET `descr`='$descr',`eduid`='$eduid',`major`='$major',`schooln`='$schooln',`placee`='$placee',`negara`='$negara',`beforescore`='$beforescore',`oldunit`='$oldunit',`score`='$score' WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";//Update
						}else{
							$query="INSERT INTO `tbempeducationa` (`empid`,`eduid`,`datefr`,`datetl`,`placee`,`schooln`,`descr`,`score`,`major`,`negara`,`beforescore`,`oldunit`) VALUES ('$empid','$eduid','$startdate','$enddate','$placee','$schooln','$descr','$score','$major','$negara','$beforescore','$oldunit')";//Insert
						}
						
						$hasil = @sql_query($query);
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
					
				}elseif($toprocess=="Sosial Media"){
					// echo "720";
					$query="";
					$hal="Import Data Family";
					
					if(!empty($value[0])){
						for ($j=0;$j<=4;$j++){
							if ($j==0){ // find borndate
								$empid=$value[$j];
							} // end find
							
							if ($j==1){ // find gender
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							
							if ($j==2){ // find gender
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if ($j==3){ // find gender
								$type=strtolower($value[$j]);
								
								
								$ARR_MEDSOS_NAME=array("email korporat"=>"JMS2","email lainnya"=>"JMS1","facebook"=>"JMS3","linkedln"=>"JMS4","pinterest"=>"JMS8","line"=>"JMS9","blog"=>"JMS10","youtube"=>"JMS11","tiktok"=>"JMS12",
												"instagram"=>"JMS5","whatsapp"=>"JMS6","telegram"=>"JMS7","netpass"=>"JMS13","tsol"=>"JMS14","fax"=>"JMS15","voice mail"=>"JMS16","credit card number(s)"=>"JMS17","first telephone number at work"=>"JMS18",
												"private e-mail address"=>"JMS19","blackberry"=>"JMS20","cell phone"=>"JMS21","health insurance organization"=>"JMS22","e-mail for dematerialized communication"=>"JMS23","car phone/other mobile phone"=>"JMS24","pager"=>"JMS25","twitter"=>"JMS26");
				
								$type=$ARR_MEDSOS_NAME[$type];
							} // end find
							
							if ($j==4){ // find gender
								$nick=$value[$j];
							} // end find
						}
						
						$query="INSERT INTO `tbtmedsos` (`empid`,`type`,`nick`,`datefr`,`datetl`) VALUES ('$empid','$type','$nick','$startdate','$enddate')";
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Alamat"){
					// echo "769";
					$query="";
					$hal="Import Data Emergency";
					
					if(!empty($value[0])){
						for ($j=0;$j<=10;$j++){
							if ($j==0){ // find borndate
								$empid=$value[$j];
							} // end find
							
							if ($j==1){ // find borndate
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							
							if ($j==2){ // find borndate
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if ($j==3){ // find borndate
								$type=$value[$j];
								if(strtolower($type)=="alamat domisili"){
									$type="JA1";
								}
								if(strtolower($type)=="alamat ktp"){
									$type="JA2";
								}
							} // end find
							
							if ($j==4){ // find gender
								$atasnama=$value[$j];
							} // end find
							
							if ($j==5){ // find gender
								$alamat=$value[$j];
							} // end find
							
							if ($j==6){ // find gender
								$provinsi=$value[$j];
								$S_provinsi="SELECT * FROM `tbtprovinsi` WHERE `namaprovinsi` LIKE '%$provinsi%'";
								$Q_provinsi=sql_query($S_provinsi);
								$D_provinsi=sql_fetch_array($Q_provinsi);
								$provinsi=$D_provinsi['kodeprovinsi'];
							} // end find
							
							if ($j==7){ // find gender
								$kotakab=$value[$j];
								$S_kotakab="SELECT * FROM `tbtkotakab` WHERE `namakabupaten` LIKE '%$kotakab%'";
								$Q_kotakab=sql_query($S_kotakab);
								$D_kotakab=sql_fetch_array($Q_kotakab);
								$kotakab=$D_kotakab['kodekabupaten'];
							} // end find
							
							if ($j==8){ // find gender
								$kodepos=$value[$j];
							} // end find
							
							if ($j==9){ // find gender
								$negara=$value[$j];
								$S_negara="SELECT * FROM `tbtnegara` WHERE `namanegara` LIKE '%$negara%'";
								$Q_negara=sql_query($S_negara);
								$D_negara=sql_fetch_array($Q_negara);
								$negara=$D_negara['kodenegara'];
							} // end find
							
							if ($j==10){ // find gender
								$jarak=$value[$j];
							} // end find	
						}
						
						$query="UPDATE `tbemppersinfa` SET `addressdatefr`='$startdate',`addressdatetl`='$enddate',`addresstype`='$type',`addresshousename`='$atasnama',`address1`='$alamat',`provinsi`='$provinsi',`kotakab`='$kotakab',`postcode1`='$kodepos',`negara`='$negara',`distance`='$jarak' WHERE `empid`='$empid'";
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Identitas Lainnya"){
					// echo "853";
					$query="";
					$hal="Import Data Experience";
					
					if(!empty($value[0])){
						for ($j=0;$j<=4;$j++){
							if ($j==0){
								$empid=$value[$j];
							}
							if ($j==1){ // find borndate
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							
							if ($j==2){ // find borndate
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if ($j==3){//Input
								$type=$value[$j];
								if(strtolower($type)=="passport"){
									$type="2";
								}
								if(strtolower($type)=="drivers license - type a"){
									$type="3";
								}
								if(strtolower($type)=="drivers license - type a umum"){
									$type="4";
								}
								if(strtolower($type)=="drivers license - type b1"){
									$type="5";
								}
								if(strtolower($type)=="drivers license - type b1 umum"){
									$type="6";
								}
								if(strtolower($type)=="drivers license - type b2"){
									$type="7";
								}
								if(strtolower($type)=="drivers license - type c"){
									$type="8";
								}
								if(strtolower($type)=="drivers license - type c umum"){
									$type="9";
								}
								if(strtolower($type)=="no kk"){
									$type="10";
								}
								if(strtolower($type)=="no npwp"){
									$type="11";
								}
								if((strtolower($type)=="identity card (ktp)") || (strtolower($type)=="ktp")){
									$type="1";
								}
							}
							
							if ($j==4){//Input
								$idnumber=$value[$j];
							}
						}
						
						
						
						$S_other="SELECT * FROM `tbempothera` WHERE `empid`='$empid' AND (`dateo`='$startdate' and `datetl`='$enddate') AND (`type`='$type')";
						$Q_other=sql_query($S_other);
						$D_other=sql_fetch_array($Q_other);
						
						if($D_pendidikan){
							$query="UPDATE `tbempothera` SET `otherid`='$idnumber' WHERE `empid`='$empid' AND (`dateo`='$startdate' and `datetl`='$enddate') AND (`type`='$type')";//Update
						}else{
							$query="INSERT INTO `tbempothera` (`empid`,`dateo`,`datetl`,`type`,`otherid`) VALUES ('$empid','$startdate','$enddate','$type','$idnumber')";//Insert
						}
						
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Sertifikat"){
					// echo "938";
					$query="";
					$hal="Import Data Sertifikat";
					
					if(!empty($value[0])){
						for ($j=0;$j<=19;$j++){
							if ($j==0){//Input
								$empid=$value[$j];
							}
							if ($j==1){ // find borndate
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							
							if ($j==2){ // find borndate
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if ($j==3){
								$incertype=$value[$j];
								if(strtolower($incertype)=="external pln group"){
									$incertype="JLS2";
								}
								if(strtolower($incertype)=="Internal pln group"){
									$incertype="JLS1";
								}
							}
							
							if ($j==4){ // find borndate
								$certitle=$value[$j];
							} // end find
							
							if ($j==5){ // find borndate
								$cernumber=$value[$j];
							} // end find
							
							if ($j==6){ // find borndate
								$certitleprocode=$value[$j];
							} // end find
							
							if ($j==7){ // find borndate
								$certitlepro=$value[$j];
							} // end find
							
							if ($j==8){ // find borndate
								$prolevel=$value[$j];
								if(strtolower($prolevel)=="concept"){
									$prolevel="LP2";
								}
								if(strtolower($prolevel)=="applying"){
									$prolevel="LP3";
								}
								if(strtolower($prolevel)=="analizing"){
									$prolevel="LP4";
								}
								if(strtolower($prolevel)=="evaluating"){
									$prolevel="LP5";
								}
								if(strtolower($prolevel)=="creating"){
									$prolevel="LP6";
								}
								if(strtolower($prolevel)=="beginner"){
									$prolevel="LP7";
								}
								if(strtolower($prolevel)=="intermediate"){
									$prolevel="LP8";
								}
								if(strtolower($prolevel)=="advanced"){
									$prolevel="LP9";
								}
								if(strtolower($prolevel)=="expert"){
									$prolevel="LP10";
								}
								if(strtolower($prolevel)=="purna bakti"){
									$prolevel="LP11";
								}
							} // end find
							
							if ($j==9){ // find borndate
								$cerinsname=$value[$j];
							} // end find
							
							if ($j==10){ // find borndate
								$cerinscity=$value[$j];
								$S_CITY="SELECT * FROM `tbtkotakab` WHERE `namakabupaten` LIKE '%$cerinscity%'";
								$Q_CITY=sql_query($S_CITY);
								$D_CITY=sql_fetch_array($Q_CITY);
								$cerinscity=$D_CITY['kodekabupaten'];
							} // end find
							
							if ($j==11){ // find borndate
								$othercerinscity=$value[$j];
							} // end find
							
							if ($j==12){ // find borndate
								$eduinsnat=$value[$j];
								$S_NEGARA="SELECT * FROM `tbtnegara` WHERE `namanegara` LIKE '%$eduinsnat%'";
								$Q_NEGARA=sql_query($S_NEGARA);
								$D_NEGARA=sql_fetch_array($Q_NEGARA);
								$eduinsnat=$D_NEGARA['kodenegara'];
							} // end find
							
							if ($j==13){
								$pecah_datepicker3=explode(".",$value[$j]);
								$datepicker3=$pecah_datepicker3[2]."-".$pecah_datepicker3[1]."-".$pecah_datepicker3[0];
							} 
							
							if ($j==14){
								$pecah_datepicker4=explode(".",$value[$j]);
								$datepicker4=$pecah_datepicker4[2]."-".$pecah_datepicker4[1]."-".$pecah_datepicker4[0];
							} 
							
							if ($j==15){ // find borndate
								$cerpoint=$value[$j];
							} // end find
							
							if ($j==16){ // find borndate
								$cerlevel=$value[$j];
								if($cerlevel=="1"){
									$cerlevel="LS1";
								}
								if($cerlevel=="2"){
									$cerlevel="LS2";
								}
								if($cerlevel=="3"){
									$cerlevel="LS3";
								}
								if($cerlevel=="4"){
									$cerlevel="LS4";
								}
								if($cerlevel=="5"){
									$cerlevel="LS5";
								}
								if($cerlevel=="6"){
									$cerlevel="LS6";
								}
								if($cerlevel=="7"){
									$cerlevel="LS7";
								}
								if($cerlevel=="8"){
									$cerlevel="LS8";
								}
								if($cerlevel=="9"){
									$cerlevel="LS9";
								}
							} // end find
							
							if ($j==17){ // find borndate
								$ceroldnumber=$value[$j];
							} // end find
							
							if ($j==18){ // find borndate
								$ceroldunit=$value[$j];
								if(strtolower($ceroldunit)=="weeks"){
									$ceroldunit="SL2";
								}
								if(strtolower($ceroldunit)=="months"){
									$ceroldunit="SL3";
								}
								if(strtolower($ceroldunit)=="years"){
									$ceroldunit="SL4";
								}
								if(strtolower($ceroldunit)=="semester"){
									$ceroldunit="SL5";
								}
								if(strtolower($ceroldunit)=="classes"){
									$ceroldunit="SL6";
								}
								if(strtolower($ceroldunit)=="days"){
									$ceroldunit="SL1";
								}
							} // end find
							
							if ($j==19){
								$pecah_datepicker5=explode(".",$value[$j]);
								$datepicker5=$pecah_datepicker5[2]."-".$pecah_datepicker5[1]."-".$pecah_datepicker5[0];
							} 
						}
						
						$S_certificate="SELECT * FROM `tbempcertificatea` WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";
						$Q_certificate=sql_query($S_certificate);
						$D_certificate=sql_fetch_array($Q_certificate);
						
						if($D_certificate){
							$query="UPDATE `tbempcertificatea` SET `incertype`='$incertype',`certitle`='$certitle',`cernumber`='$cernumber',`certitleprocode`='$certitleprocode',`certitlepro`='$certitlepro',`prolevel`='$prolevel',`cerinsname`='$cerinsname',`cerinscity`='$cerinscity',`othercerinscity`='$othercerinscity',`eduinsnat`='$eduinsnat',`datepicker3`='$datepicker3',`datepicker4`='$datepicker4',`cerpoint`='$cerpoint',`cerlevel`='$cerlevel',`ceroldnumber`='$ceroldnumber',`ceroldunit`='$ceroldunit',`datepicker5`='$datepicker5' WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";//Update
						}else{
							$query="INSERT INTO `tbempcertificatea` (`empid`,`datefr`,`datetl`,`incertype`,`certitle`,`cernumber`,`certitleprocode`,`certitlepro`,`prolevel`,`cerinsname`,`cerinscity`,`othercerinscity`,`eduinsnat`,`datepicker3`,`datepicker4`,`cerpoint`,`cerlevel`,`ceroldnumber`,`ceroldunit`,`datepicker5`) VALUES ('$empid','$startdate','$enddate','$incertype','$certitle','$cernumber','$certitleprocode','$certitlepro','$prolevel','$cerinsname','$cerinscity','$othercerinscity','$eduinsnat','$datepicker3','$datepicker4','$cerpoint','$cerlevel','$ceroldnumber','$ceroldunit','$datepicker5')";//Insert
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Diklat Instansi"){
					// echo "1138";
					$query="";
					$hal="Import Data Language";
					
					if(!empty($value[0])){
						for ($j=0;$j<=29;$j++){
							if ($j==0){
								$empid=$value[$j];
							}
							if ($j==1){ // find borndate
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							
							if ($j==2){ // find borndate
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							
							if($j==3){
								$diklattype=$value[$j];
								if(strtolower($diklattype)=="kursus eksternal pln group"){
									$diklattype="JD2";
								}
								if(strtolower($diklattype)=="pembelajaran seleksi pegawai baru"){
									$diklattype="A";
								}
								if(strtolower($diklattype)=="pembelajaran profesi"){
									$diklattype="B";
								}
								if(strtolower($diklattype)=="pembelajaran penjenjangan"){
									$diklattype="C";
								}
								if(strtolower($diklattype)=="pembelajaran penunjang"){
									$diklattype="D";
								}
								if(strtolower($diklattype)=="pembelajaran pembekalan masa purna bakti"){
									$diklattype="E";
								}
								if(strtolower($diklattype)=="pembelajaran inisiatif stratejik korporat"){
									$diklattype="F";
								}
								if(strtolower($diklattype)=="kursus internal pln group"){
									$diklattype="JD1";
								}
							}
							
							if($j==4){
								$diklatcode=$value[$j];
							}
							
							if($j==5){
								$diklattitle=$value[$j];
							}
							
							if($j==6){
								$management=$value[$j];
								if(strtolower($management)=="in house training (iht)"){
									$management="IHT";
								}
								if(strtolower($management)=="in class training (ict)"){
									$management="ICT";
								}
								if(strtolower($management)=="e learning"){
									$management="EL";
								}
								if(strtolower($management)=="web binar"){
									$management="EW";
								}
								if(strtolower($management)=="mobile learning"){
									$management="EM";
								}
								if(strtolower($management)=="blended learning"){
									$management="BL";
								}
								if((strtolower($management)=="eksternal") || (strtolower($management)=="tambahan")){
									$management="XT";
								}
								if(strtolower($management)=="digital learning"){
									$management="DL";
								}
							}
							
							if($j==7){
								$proffesscode=$value[$j];
							}
							
							if($j==8){
								$proffesslevel=$value[$j];
								if(strtolower($proffesslevel)=="concept"){
									$proffesslevel="LP2";
								}
								if(strtolower($proffesslevel)=="applying"){
									$proffesslevel="LP3";
								}
								if(strtolower($proffesslevel)=="analizing"){
									$proffesslevel="LP4";
								}
								if(strtolower($proffesslevel)=="evaluating"){
									$proffesslevel="LP5";
								}
								if(strtolower($proffesslevel)=="creating"){
									$proffesslevel="LP6";
								}
								if(strtolower($proffesslevel)=="beginner"){
									$proffesslevel="LP7";
								}
								if(strtolower($proffesslevel)=="intermediate"){
									$proffesslevel="LP8";
								}
								if(strtolower($proffesslevel)=="advanced"){
									$proffesslevel="LP9";
								}
								if(strtolower($proffesslevel)=="expert"){
									$proffesslevel="LP10";
								}
								if(strtolower($proffesslevel)=="purna bakti"){
									$proffesslevel="LP11";
								}
							}
							
							if($j==9){
								$diklatinstname=$value[$j];
							}
							
							if($j==10){
								$diklatinstcity=$value[$j];
								$S_CITY="SELECT * FROM `tbtkotakab` WHERE `namakabupaten` LIKE '%$diklatinstcity%'";
								$Q_CITY=sql_query($S_CITY);
								$D_CITY=sql_fetch_array($Q_CITY);
								$diklatinstcity=$D_CITY['kodekabupaten'];
							}
							
							if($j==11){
								$diklatinstcityother=$value[$j];
							}
							
							if($j==12){
								$diklatinstcitynation=$value[$j];
								$S_NEGARA="SELECT * FROM `tbtnegara` WHERE `namanegara` LIKE '%$diklatinstcitynation%'";
								$Q_NEGARA=sql_query($S_NEGARA);
								$D_NEGARA=sql_fetch_array($Q_NEGARA);
								$diklatinstcitynation=$D_NEGARA['kodenegara'];
							}
							
							if($j==13){
								$diklatoldpoint=$value[$j];
							}
							
							if($j==14){
								$diklatoldunit=$value[$j];
								if(strtolower($diklatoldunit)=="weeks"){
									$diklatoldunit="SL2";
								}
								if(strtolower($diklatoldunit)=="months"){
									$diklatoldunit="SL3";
								}
								if(strtolower($diklatoldunit)=="years"){
									$diklatoldunit="SL4";
								}
								if(strtolower($diklatoldunit)=="semester"){
									$diklatoldunit="SL5";
								}
								if(strtolower($diklatoldunit)=="classes"){
									$diklatoldunit="SL6";
								}
								if(strtolower($diklatoldunit)=="days"){
									$diklatoldunit="SL1";
								}
							}
							
							if($j==15){
								$point=$value[$j];
							}
							
							if($j==16){
								$gradepoint=$value[$j];
							}
							
							if($j==17){
								$implementtype=$value[$j];
								if(strtolower($implementtype)=="s1 teknik"){
									$implementtype="ZI";
								}
								if(strtolower($implementtype)=="otodidak / sd tidak"){
									$implementtype="Z1";
								}
								if(strtolower($implementtype)=="penugasan"){
									$implementtype="jplk01";
								}
								if(strtolower($implementtype)=="itn"){
									$implementtype="jplk02";
								}
								if(strtolower($implementtype)=="lna"){
									$implementtype="jplk03";
								}
								if(strtolower($implementtype)=="eksternal"){
									$implementtype="jplk04";
								}
							}
							
							if($j==18){
								$sertifictype=$value[$j];
								if(strtolower($sertifictype)=="workshop"){
									$sertifictype="2";
								}
								if(strtolower($sertifictype)=="diklat"){
									$sertifictype="1";
								}
							}
							
							if($j==19){
								$diklatchar=$value[$j];
								if(strtolower($diklatchar)=="special"){
									$diklatchar="sdk01";
								}
								if(strtolower($diklatchar)=="common"){
									$diklatchar="sdk02";
								}
								if((strtolower($diklatchar)=="external")||(strtolower($combined))){
									$diklatchar="sdk03";
								}
							}
							
							if($j==20){
								$absconfirm=$value[$j];
							}
							
							if($j==21){
								$passdesc=$value[$j];
							}
							
							if($j==22){
								$certicode=$value[$j];
							}
							
							if($j==23){
								// $certidatestart=$value[$j];
								$pecah_certidatestart=explode(".",$value[$j]);
								$certidatestart=$pecah_certidatestart[2]."-".$pecah_certidatestart[1]."-".$pecah_certidatestart[0];
							}
							
							if($j==24){
								$pecah_certidateend=explode(".",$value[$j]);
								$certidateend=$pecah_certidateend[2]."-".$pecah_certidateend[1]."-".$pecah_certidateend[0];
							}
							
							if($j==25){
								$udiklat=$value[$j];
							}
							
							if($j==26){
								$realdesc=$value[$j];
							}
							
							if($j==27){
								$solutiondesc=$value[$j];
							}
							
							if($j==28){
								$proffessbranchcode=$value[$j];
							}
							
							if($j==29){
								$proffessbranch=$value[$j];
							}
						}
						$S_diklatinst="SELECT * FROM `tbtdiklatinst` WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";
						$Q_diklatinst=sql_query($S_diklatinst);
						$D_diklatinst=sql_fetch_array($Q_diklatinst);
						
						if($D_diklatinst){
							$query="UPDATE `tbtdiklatinst` SET `diklattype`='$diklattype',`diklatcode`='$diklatcode',`diklattitle`='$diklattitle',`management`='$management',`proffesscode`='$proffesscode',`proffesslevel`='$proffesslevel',`diklatinstname`='$diklatinstname',`diklatinstcity`='$diklatinstcity',`diklatinstcityother`='$diklatinstcityother',`diklatinstcitynation`='$diklatinstcitynation',`diklatoldpoint`='$diklatoldpoint',`diklatoldunit`='$diklatoldunit',`point`='$point',`gradepoint`='$gradepoint',`implementtype`='$implementtype',`sertifictype`='$sertifictype',`diklatchar`='$diklatchar',`absconfirm`='$absconfirm',`passdesc`='$passdesc',`certicode`='$certicode',`certidatestart`='$certidatestart',`certidateend`='$certidateend',`udiklat`='$udiklat',`realdesc`='$realdesc',`solutiondesc`='$solutiondesc',`proffessbranchcode`='$proffessbranchcode',`proffessbranch`='$proffessbranch' WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";//Update
						}else{
							$query="INSERT INTO `tbtdiklatinst` (`empid`,`datefr`,`datetl`,`diklattype`,`diklatcode`,`diklattitle`,`management`,`proffesscode`,`proffesslevel`,`diklatinstname`,`diklatinstcity`,`diklatinstcityother`,`diklatinstcitynation`,`diklatoldpoint`,`diklatoldunit`,`point`,`gradepoint`,`implementtype`,`sertifictype`,`diklatchar`,`absconfirm`,`passdesc`,`certicode`,`certidatestart`,`certidateend`,`udiklat`,`realdesc`,`solutiondesc`,`proffessbranchcode`,`proffessbranch`) VALUES ('$empid','$startdate','$enddate','$diklattype','$diklatcode','$diklattitle','$management','$proffesscode','$proffesslevel','$diklatinstname','$diklatinstcity','$diklatinstcityother','$diklatinstcitynation','$diklatoldpoint','$diklatoldunit','$point','$gradepoint','$implementtype','$sertifictype','$diklatchar','$absconfirm','$passdesc','$certicode','$certidatestart','$certidateend','$udiklat','$realdesc','$solutiondesc','$proffessbranchcode','$proffessbranch')";//Insert
						}
						
						
						$hasil = @sql_query($query);
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Diklat Penjenjangan"){
					
					$query="";
					$hal="Import Data Training";
					
					if(!empty($value[0])){
						for ($j=0;$j<=15;$j++){
							if($j==0){
								$empid=$value[$j];
							}
							if ($j==1){ // find borndate
								$pecah_startdate=explode(".",$value[$j]);
								$startdate=$pecah_startdate[2]."-".$pecah_startdate[1]."-".$pecah_startdate[0];
							} // end find
							if ($j==2){ // find borndate
								$pecah_enddate=explode(".",$value[$j]);
								$enddate=$pecah_enddate[2]."-".$pecah_enddate[1]."-".$pecah_enddate[0];
							} // end find
							if ($j==3){ // find borndate
								$diklattype=$value[$j];
								if(strtolower($diklattype)=="kursus eksternal pln group"){
									$diklattype="JD2";
								}
								if(strtolower($diklattype)=="pembelajaran seleksi pegawai baru"){
									$diklattype="A";
								}
								if(strtolower($diklattype)=="pembelajaran profesi"){
									$diklattype="B";
								}
								if(strtolower($diklattype)=="pembelajaran penjenjangan"){
									$diklattype="C";
								}
								if(strtolower($diklattype)=="pembelajaran penunjang"){
									$diklattype="D";
								}
								if(strtolower($diklattype)=="pembelajaran pembekalan masa purna bakti"){
									$diklattype="E";
								}
								if(strtolower($diklattype)=="pembelajaran inisiatif stratejik korporat"){
									$diklattype="F";
								}
								if(strtolower($diklattype)=="kursus internal pln group"){
									$diklattype="JD1";
								}
							} // end find
							if ($j==4){ // find borndate
								$diklatcode=$value[$j];
							} // end find
							if($j==5){
								$diklattitle=$value[$j];
							}
							if($j==6){
								$udiklat=$value[$j];
								if(strtolower($udiklat)=="bogor"){
									$udiklat="8211";
								}
								if(strtolower($udiklat)=="jakarta"){
									$udiklat="8212";
								}
								if(strtolower($udiklat)=="semarang"){
									$udiklat="8213";
								}
								if(strtolower($udiklat)=="pandaan"){
									$udiklat="8214";
								}
								if(strtolower($udiklat)=="tuntungan"){
									$udiklat="8215";
								}
								if(strtolower($udiklat)=="makassar"){
									$udiklat="8216";
								}
								if(strtolower($udiklat)=="suralaya"){
									$udiklat="8217";
								}
								if(strtolower($udiklat)=="padang"){
									$udiklat="8218";
								}
								if(strtolower($udiklat)=="banjarbaru"){
									$udiklat="8219";
								}
								if(strtolower($udiklat)=="palembang"){
									$udiklat="8220";
								}
							}
							if($j==7){
								$proffesscode=$value[$j];
							}
							if($j==8){
								$proffesslevel=$value[$j];
								if(strtolower($proffesslevel)=="concept"){
									$proffesslevel="LP2";
								}
								if(strtolower($proffesslevel)=="applying"){
									$proffesslevel="LP3";
								}
								if(strtolower($proffesslevel)=="analizing"){
									$proffesslevel="LP4";
								}
								if(strtolower($proffesslevel)=="evaluating"){
									$proffesslevel="LP5";
								}
								if(strtolower($proffesslevel)=="creating"){
									$proffesslevel="LP6";
								}
								if(strtolower($proffesslevel)=="beginner"){
									$proffesslevel="LP7";
								}
								if(strtolower($proffesslevel)=="intermediate"){
									$proffesslevel="LP8";
								}
								if(strtolower($proffesslevel)=="advanced"){
									$proffesslevel="LP9";
								}
								if(strtolower($proffesslevel)=="expert"){
									$proffesslevel="LP10";
								}
								if(strtolower($proffesslevel)=="purna bakti"){
									$proffesslevel="LP11";
								}
							}
							if($j==9){
								$gradepoint=$value[$j];
							}
							if($j==10){
								$point=$value[$j];
							}
							if($j==11){
								$passdesc=$value[$j];
							}
							if($j==12){
								$solutiondesc=$value[$j];
							}
							if($j==13){
								$certicode=$value[$j];
							}
							if($j==14){
								$pecah_certidatestart=explode(".",$value[$j]);
								$certidatestart=$pecah_certidatestart[2]."-".$pecah_certidatestart[1]."-".$pecah_certidatestart[0];
							}
							if($j==15){
								$pecah_certidateend=explode(".",$value[$j]);
								$certidateend=$pecah_certidateend[2]."-".$pecah_certidateend[1]."-".$pecah_certidateend[0];
							}
						}
						$S_diklatinst="SELECT * FROM `tbtdiklatpnjj` WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";
						$Q_diklatinst=sql_query($S_diklatinst);
						$D_diklatinst=sql_fetch_array($Q_diklatinst);
						
						if($D_diklatinst){
							$query="UPDATE `tbtdiklatpnjj` SET `diklattype`='$diklattype',`diklatcode`='$diklatcode',`diklattitle`='$diklattitle',`udiklat`='$udiklat',`proffesscode`='$proffesscode',`proffesslevel`='$proffesslevel',`pointgrade`='$gradepoint',`point`='$point',`passdescr`='$passdesc',`finishdescr`='$solutiondesc',`certicode`='$certicode',`publishdate`='$certidatestart',`certidateend`='$certidateend' WHERE `empid`='$empid' AND (`datefr`='$startdate' and `datetl`='$enddate')";//Update
						}else{
							$query="INSERT INTO `tbtdiklatpnjj` (`empid`,`datefr`,`datetl`,`diklattype`,`diklatcode`,`diklattitle`,`udiklat`,`proffesscode`,`proffesslevel`,`pointgrade`,`point`,`passdescr`,`finishdescr`,`certicode`,`publishdate`,`certidateend`) VALUES ('$empid','$startdate','$enddate','$diklattype','$diklatcode','$diklattitle','$udiklat','$proffesscode','$proffesslevel','$gradepoint','$point','$passdesc','$solutiondesc','$certicode','$certidatestart','$certidateend')";//Insert
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}
			}
			$prc=1; 
		}
	}
	//function
	function findArray($value, $arr){
		$str=strtolower($value);
		$find=array_search($str, $arr["id"]);
		
		if($find > 0){
			if($find > 0) $str=$arr["full"][$find];
		} else {
			$find=array_search($str, $arr["name"]);
			
			if($find > 0){
				if($find > 0) $str=$arr["full"][$find];
			} else {
				$find=array_search($str, $arr["str"]);	
				if($find > 0) $str=$arr["full"][$find]; else $str=$value;
			}
		}
		return $str;
	}
	//
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		
		return $value;
	}
	
	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data CSV From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempimpexca_csv.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="125" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										$arr=array(1 => "Personal Data","Photo","Pendidikan","Sosial Media", "Alamat", 
													"Identitas Lainnya", "Sertifikat", "Diklat Instansi", "Diklat Penjenjangan");
										for ($i=1; $i <= count($arr); $i++){
											$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
												echo "<option value=\"$arr[$i]\" $ya> $arr[$i]</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input type="submit" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
			<script>
				/*$(document).ready(function(e) {
					$("input[name='download1']").click(function(){
						var target=$("select[name='toprocess']").val();
						// alert(target);
						if(target=="Negara/Provinsi/Kota/Kabupaten"){
							window.open('settings.php?menu=expbenefitbik.php', '_blank');
						}else{
							if(target != ""){
								window.open('settings.php?menu=tbtexporta.php&target=' + target, '_blank');
							} else {
								alert('Please select criteria first.');	
							}
						}
					});
				});*/
			</script>
		</body>
		<!--END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>