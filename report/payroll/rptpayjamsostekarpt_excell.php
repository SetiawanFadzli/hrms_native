<?php
	set_time_limit(3600);
	include "../function_file/function_cookies.php";
	require "../function_file/function_CekAccess.php";
	require ("../function_file/function_crypt.php");	
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_sec", $koneksi);
		
	require ("../function_file/function_cutoff.php");
	//include PHPExcel library
	require_once "../PHPExcel/Classes/PHPExcel/IOFactory.php";

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$dd=explode(",",$companyids);	

	$query="select * from `hr_atts`.`tbtcompanya` where `companyid`='$dd[0]'";
	$exe=mysql_query($query);
	$row=mysql_fetch_array($exe);
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	//sign2
	$sign2="";
	$spv2="";
	if ($r['approved2']=='c'){
		$spv2=$r['acc2'];
		$sql=@mysql_query("select * from `hr_sec`.`tbsecusernamea` inner join `hr_emp`.`tbempinfa` on `hr_sec`.`tbsecusernamea`.`empid`=`hr_emp`.`tbempinfa`.`empid` where `hr_sec`.`tbsecusernamea`.`username`='".$r['acc2']."'");
		$tt=@mysql_fetch_array($sql);
		
		if(!empty($tt['imagesignature'])){
			$image1 = ImageCreateFromString($tt['imagesignature']); 
			$sign2 = 'logocompany2.jpg'; 
			ImageJPEG($image1,$sign2,75); 
		}		
	}
	
	$empid=$_GET['empid'];
	$dept=$_GET['dept'];
	$title=$_GET['title'];
	$from_month=$_GET['from_month'];
	$from_years=$_GET['from_years'];
	
	$arrmonth=array(1 => "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
	$mth=$arrmonth[$from_month - 0];
	
	//cutof
	$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	$bulan=date("M-Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));

	//cek ke tabel tbpayprocessa
	$ind_array_stay=0;
	$ind_array_hire=0;
	$ind_array_resign=0;
	$total_salary_stay=0;
	$total_salary_hire=0;
	$total_salary_resign=0;
	$jml_maried_hire=0;
	$jml_lajang_hire=0;
	$jml_maried_stay=0;
	$jml_lajang_stay=0;
	$jml_maried_resign=0;
	$jml_lajang_resign=0;
	$total_salary_lajang_stay=0;
	$total_salary_lajang_hire=0;
	$total_salary_lajang_resign=0;
	$total_salary_maried_stay=0;
	$total_salary_maried_hire=0;
	$total_salary_maried_resign=0;
	$Z=0;
	$EMPID=array();
	$EMPNAME=array();
	$EMPSALARY=array();
	$EMPSERVICE=array();
	$EMPPOSITION=array();
	$EMPHOUSE=array();
	$EMPFAMILY=array();
	$EMPEDUCATION=array();
	$EMPTOTAL=array();
	
	$src="";
	$str="select *, TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) as `name` from `hr_emp`.`tbempinfa` 
		  order by TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) ASC";	
	$mysql=@mysql_query($str);
	while ($rd=@mysql_fetch_array($mysql)){
		//Cek Kontrak
		$startcontract=""; $endcontract="";	$ymcontract1=""; $ymcontract2=""; $startcontract2=""; $endcontract2="";		
		$ymcontract3=""; $ymcontract4=""; $jeda=0; $jangka=0; $jeda2=0;
		$n=0;
		$str1="select * from `hr_emp`.`tbempappointltra` where `empid`='".$rd['empid']."' ORDER BY `datetl` DESC, `datefr` DESC";
		$my=@mysql_query($str1);
		while($rd1=@mysql_fetch_array($my)){
			$n++;
			if($n == 1){
				$startcontract=$rd1['datefr'];
				$endcontract=$rd1['datetl'];		
				$ymcontract1=substr($startcontract, 0, 7);
				$ymcontract2=substr($endtcontract, 0, 7);				
			} else if($n == 2) {
				$startcontract2=$rd1['datefr'];
				$endcontract2=$rd1['datetl'];		
				$ymcontract3=substr($startcontract2, 0, 7);
				$ymcontract4=substr($endtcontract2, 0, 7);
			}
			
			if($n == 3){
				$jangka=(strtotime($startcontract) - strtotime($endcontract2)) / 86400;
				
				if($jangka > 28){
					list($YI1, $MI1, $DI1)=explode("-", $startcontract);
					list($YI2, $MI2, $DI2)=explode("-", $endcontract2);
					
					if(substr($startcontract, 0, 4) != substr($endcontract2, 0, 4)){
						$month=(12 - ($MI2 + 1)) + $MI1;
					}else{
						$month=$MI1 - ($MI2 + 1);
					}
					
					if(substr($datepicker2, 0, 7) == substr($endcontract2, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					if(substr($datepicker, 0, 7) == substr($endcontract2, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					if(substr($datepicker2, 0, 7) == substr($startcontract, 0, 7)){
						if($month > 0) $jeda=1;
					}
					
					$monthPro=substr($datepicker2, 5, 2) + 0;
					if(substr($startcontract, 0, 4) == substr($endcontract2, 0, 4)){
						if(($MI2 + 1) < $monthPro && ($MI1 + 0) > $monthPro) $jeda=2;
						//echo ($MI2 + 1) ."<". $monthPro ."&&". ($MI1 + 0) .">". $monthPro . "<br />";
					} else {
						$nwDT=date("Y-m", mktime(0, 0, 0, $MI2 + 1, 1, $YI2));
						 if($nwDT < substr($datepicker2, 0, 7) && substr($startcontract, 0, 7) > 
						   substr($datepicker2, 0, 7)) $jeda=2;
					}
				}
			}
		}
		
		//echo $jeda;
		
		if($n == 2){
			$startcontract=""; $endcontract="";	$ymcontract1=""; $ymcontract2=""; $startcontract2=""; $endcontract2="";		
			$ymcontract3=""; $ymcontract4=""; $jeda=0;
		}
		
		$ymcutoff1=substr($datepicker, 0, 7);
		$ymcutoff2=substr($datepicker2, 0, 7);
		$ymhire=substr($rd['hiredate'], 0, 7);
		$ymresign=substr($rd['resigndate'], 0, 7);
		
		//cek tgl lahir
		$str1="select * from `hr_emp`.`tbemppersinfa` where `empid`='".$rd['empid']."'";
		$my=@mysql_query($str1);
		$rd1=@mysql_fetch_array($my);
		$tgllahir=$rd1['birthday'];
		if($tgllahir != "0000-00-00") :
			list($bY, $bM, $bD)=explode("-", $tgllahir);
			$BIRTHDAY=$bD . "-" . $arrmonth[$bM - 0] . "-" . substr($bY, 2, 2);
		else:
			$BIRTHDAY="";
		endif;
		
		$maritalid=$rd1['maritalid'];
		
		$str1="select `citizenid` from `hr_emp`.`tbemppersinfa` where `empid`='".$rd['empid']."'";
		$my=@mysql_query($str1);
		$rd1=@mysql_fetch_array($my);
		$citizenid=$rd1["citizenid"];
		$citizenexp=$rd1["duedate"];
		list($Y1, $M1, $D1)=explode("-", $rd['resigndate']);
		list($Y2, $M2, $D2)=explode("-", $datepicker);
		list($Y3, $M3, $D3)=explode("-", $datepicker2);
		if($D1 >= 28) $D1=28;
		if($dtcon )
		$resign=date("Y-m", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
		$dtresign=date("Y-m", mktime(0, 0, 0, $M1, $D1, $Y1));
		$date=date("Y-m", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
		$dpicker1=date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
		$dpicker2=date("Y-m-d", mktime(0, 0, 0, $M3 - 1, $D3, $Y3));
		if ((substr($rd['hiredate'], 0, 7) == substr($datepicker2, 0, 7)) || (substr($startcontract, 0, 7) == substr($datepicker2, 0, 7) && $jeda == 1)){
			$query="SELECT * FROM `hr_pay`.`tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
			if(floatval(decrypt($r['fee'])) != 0){
				$ind_array_hire++;
				$Z++;
				$kpj_hire[$ind_array_hire]=$rd['jamsostek'];
				$nama_hire[$ind_array_hire]=$rd['name'];
				$ktp_hire[$ind_array_hire]=$citizenid;
				$ktpexp_hire[$ind_array_hire]=$citizenexp;
				$tgllahir_hire[$ind_array_hire]=$tgllahir;
				$bulan_hire[$ind_array_hire]=$bulan;
				$upah_hire[$ind_array_hire]=floatval(decrypt($r['fee']));
				$total_salary_hire+=floatval(decrypt($r['fee']));
				if ($maritalid=='2,Married'){
					$jml_maried_hire++;	
					$total_salary_maried_hire+=floatval(decrypt($r['fee']));				
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_hire++;
					$total_salary_lajang_hire+=floatval(decrypt($r['fee']));
				}
				
				$EMPID[$Z]=$rd["jamsostek"];
				$EMPNAME[$Z]=$rd["name"];
				
				for($i=1; $i <= 50; $i++){
					if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "service allowance") $EMPSERVICE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "position allowance") $EMPPOSITION[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "house allowance") $EMPHOUSE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "pendidikan") $EMPEDUCATION[$Z]=floatval(decrypt($r['amount' . $i]));
				}
				
				$EMPTOTAL[$Z]=floatval(decrypt($r['fee']));
			}
		}else if((substr($rd['resigndate'], 0, 7) == substr($datepicker, 0, 7)) || (substr($endcontract2, 0, 7) == substr($datepicker, 0, 7) && $jeda == 1)){ 
			$query="SELECT * FROM `hr_pay`.`tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$dpicker1' AND `datetl`='$dpicker2'";
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
			//if(floatval(decrypt($r['fee'])) != 0){
				$ind_array_resign++;
				$Z++;
				$kpj_resign[$ind_array_resign]=$rd['jamsostek'];
				$nama_resign[$ind_array_resign]=$rd['name'];
				$ktp_resign[$ind_array_resign]=$citizenid;
				$ktpexp_resign[$ind_array_resign]=$citizenexp;
				$tgllahir_resign[$ind_array_resign]=$tgllahir;
				$bulan_resign[$ind_array_resign]=$bulan;
				$upah_resign[$ind_array_resign]=floatval(decrypt($r['fee']));
				$total_salary_resign+=floatval(decrypt($r['fee']));
				if ($maritalid=='2,Married'){
					$jml_maried_resign++;	
					$total_salary_maried_resign+=floatval(decrypt($r['fee']));
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_resign++;
					$total_salary_lajang_resign+=floatval(decrypt($r['fee']));
				}	
				
				$EMPID[$Z]=$rd["jamsostek"];
				$EMPNAME[$Z]=$rd["name"];
				
				for($i=1; $i <= 50; $i++){
					if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "service allowance") $EMPSERVICE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "position allowance") $EMPPOSITION[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "house allowance") $EMPHOUSE[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
					if(strtolower($r["desc" . $i]) == "pendidikan") $EMPEDUCATION[$Z]=floatval(decrypt($r['amount' . $i]));
				}
				
				$EMPTOTAL[$Z]=floatval(decrypt($r['fee']));
			//}
		}else if(($rd['resigndate'] > $datepicker2 || ($datepicker <= $rd['resigndate'] && $datepicker2 >= $rd['resigndate']))){
			$query="SELECT * FROM `hr_pay`.`tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
					AND `datefr`='$datepicker' AND `datetl`='$datepicker2'";				
			$exec=@mysql_query($query);
			$r=@mysql_fetch_array($exec);
			if((floatval(decrypt($r['fee'])) != 0 || floatval(decrypt($r['amount1'])) != 0) && $jeda != 2){
				$ind_array_stay++;
				$Z++;
				$rapel_stay[$ind_array_stay]=floatval(decrypt($r['rapel_salary']));
				
				/*// Hardcode untuk proses bulan Mei dikarenakan kesalahan gaji
				if($datepicker == "2014-04-16"){
					if($r["empid"] == "1404146") $rapel_stay[$ind_array_stay]=1000;
					if($r["empid"] == "1404145") $rapel_stay[$ind_array_stay]=330;
					if($r["empid"] == "1404144") $rapel_stay[$ind_array_stay]=330;
					if($r["empid"] == "1404143") $rapel_stay[$ind_array_stay]=330;
				}*/
				$total_rapel_stay+=$rapel_stay[$ind_array_stay];
				$kpj_stay[$ind_array_stay]=$rd['jamsostek'];
				$nama_stay[$ind_array_stay]=$rd['name'];
				$ktp_stay[$ind_array_stay]=$citizenid;
				$ktpexp_stay[$ind_array_stay]=$citizenexp;
				$tgllahir_stay[$ind_array_stay]=$tgllahir;
				$bulan_stay[$ind_array_stay]=$bulan;
				
				if(floatval(decrypt($r["amount1"])) == 0){
					list($Y1, $M1, $D1)=explode("-", $datepicker);
					list($Y2, $M2, $D2)=explode("-", $datepicker2);
					
					$dtsal1=date("Y-m-d", mktime(0, 0, 0, $M1 - 1, $D1, $Y1));
					$dtsal2=date("Y-m-d", mktime(0, 0, 0, $M2 - 1, $D2, $Y2));
					
					$query="SELECT * FROM `hr_pay`.`tbpayprocessa` WHERE `empid`='{$rd["empid"]}' AND `processpay`='sly' 
							AND `datefr`='$dtsal1' AND `datetl`='$dtsal2'";
					$exec2=@mysql_query($query);
					$r2=@mysql_fetch_array($exec2);	
					
					$upah_stay[$ind_array_stay]=floatval(decrypt($r['fee'])) + floatval(decrypt($r2["amount1"]));	
				
					$EMPID[$Z]=$rd["jamsostek"];
					$EMPNAME[$Z]=$rd["name"];
					
					for($i=1; $i <= 50; $i++){
						if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r2['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "service allowance") $EMPSERVICE[$Z]=floatval(decrypt($r2['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "position allowance") $EMPPOSITION[$Z]=floatval(decrypt($r2['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "house allowance") $EMPHOUSE[$Z]=floatval(decrypt($r2['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r2['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "pendidikan") $EMPEDUCATION[$Z]=floatval(decrypt($r2['amount' . $i]));
					}
					
					$EMPTOTAL[$Z]=$upah_stay[$ind_array_stay];
				} else {
					$upah_stay[$ind_array_stay]=floatval(decrypt($r['fee']));
				
					$EMPID[$Z]=$rd["jamsostek"];
					$EMPNAME[$Z]=$rd["name"];
					
					for($i=1; $i <= 50; $i++){
						if(strtolower($r["desc" . $i]) == "basic salary") $EMPSALARY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "service allowance") $EMPSERVICE[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "position allowance") $EMPPOSITION[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "house allowance") $EMPHOUSE[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "family allowance") $EMPFAMILY[$Z]=floatval(decrypt($r['amount' . $i]));
						if(strtolower($r["desc" . $i]) == "pendidikan") $EMPEDUCATION[$Z]=floatval(decrypt($r['amount' . $i]));
					}
					
					$EMPTOTAL[$Z]=$upah_stay[$ind_array_stay];
				}
				
				$total_salary_stay+=$upah_stay[$ind_array_stay];
				if ($maritalid=='2,Married'){
					$jml_maried_stay++;	
					$total_salary_maried_stay+=$upah_stay[$ind_array_stay];
				}elseif ($maritalid=='1,Single'){
					$jml_lajang_stay++;
					$total_salary_lajang_stay+=$upah_stay[$ind_array_stay];
				}
			}
		}
	}
	
	$fileType = 'Excel5';
	$fileName = 'HITACHI_jamsostek.xls';
	 
	//load Excel template file
	$objReader = PHPExcel_IOFactory::createReader($fileType);
	$objPHPExcel = $objReader->load($fileName);
	
	$objPHPExcel->getSheetByName('HPSI '.$bulan.' '.$from_years);
	
	$baris=1;
	$styleArray = array('font' => array('bold' => true));
	$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A'.$baris, "KPJ")
				->setCellValue('B'.$baris, "NAMA LENGKAP")
				->setCellValue('C'.$baris, "BASIC SALARY")
				->setCellValue('D'.$baris, "SERVICE")
				->setCellValue('E'.$baris, "POSITION")
				->setCellValue('F'.$baris, "HOUSE")
				->setCellValue('G'.$baris, "FAMILY")								
				->setCellValue('H'.$baris, "EDUCATION")								
				->setCellValue('I'.$baris, "TOTAL");
				
	//Buat tulisan menjadi cetak tebal
	$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("C1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("D1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("E1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("F1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("G1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("H1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("I1")->getFont()->setBold(true);
	//================================================================
	
	//Buat tata letak tulisan menjadi rata tengah
	$objPHPExcel->getActiveSheet()->getStyle('A1:A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('B1:B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('C1:C1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('D1:D1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('E1:E1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('F1:F1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('G1:G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('H1:H1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('I1:I1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	//================================================================
				
	for($i=1; $i <= count($EMPID); $i++){
		$baris++;
		$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A'.$baris, $EMPID[$i])
				->setCellValue('B'.$baris, stripslashes($EMPNAME[$i]))
				->setCellValue('C'.$baris, round($EMPSALARY[$i]))
				->setCellValue('D'.$baris, round($EMPSERVICE[$i]))			
				->setCellValue('E'.$baris, round($EMPPOSITION[$i]))		
				->setCellValue('F'.$baris, round($EMPHOUSE[$i])	)						
				->setCellValue('G'.$baris, round($EMPFAMILY[$i]))
				->setCellValue('H'.$baris, round($EMPEDUCATION[$i]))
				->setCellValue('I'.$baris, round($EMPTOTAL[$i]));			
	}
		
	//Buat tata letak tulisan menjadi rata kanan
	$objPHPExcel->getActiveSheet()->getStyle('A2:A' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
	$objPHPExcel->getActiveSheet()->getStyle('C2:C' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('D2:D' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('E2:E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('F2:F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('G2:G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('H2:H' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('I2:I' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//================================================================

	//ambil yang stay dulu ya...
	$baris=1;
	$styleArray = array('font' => array('bold' => true));
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, "KPJ")
				->setCellValue('B'.$baris, "NAMA LENGKAP")
				->setCellValue('C'.$baris, "KTP")
				->setCellValue('D'.$baris, "MASA BERLAKU KTP")
				->setCellValue('E'.$baris, "TANGGAL LAHIR")
				->setCellValue('F'.$baris, "BULAN")								
				->setCellValue('G'.$baris, "UPAH")								
				->setCellValue('H'.$baris, "RAPEL");
				
	//Buat tulisan menjadi cetak tebal
	$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("C1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("D1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("E1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("F1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("G1")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("H1")->getFont()->setBold(true);
	//================================================================
	
	//Buat tata letak tulisan menjadi rata tengah
	$objPHPExcel->getActiveSheet()->getStyle('A1:A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('B1:B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('C1:C1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('D1:D1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('E1:E1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('F1:F1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('G1:G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('H1:H1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	//================================================================
				
	for($i=1;$i<=$ind_array_stay;$i++){
		$baris++;
		$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, $kpj_stay[$i])
				->setCellValue('B'.$baris, stripslashes($nama_stay[$i]))
				->setCellValue('C'.$baris, $ktp_stay[$i])
				->setCellValue('D'.$baris, $ktpexp_stay[$i])			
				->setCellValue('E'.$baris, $tgllahir_stay[$i])		
				->setCellValue('F'.$baris, $bulan_stay[$i])							
				->setCellValue('G'.$baris, number_format(round($upah_stay[$i],2),0,'.',','))
				->setCellValue('H'.$baris, number_format(round($rapel_stay[$i],2),0,'.',','));
	}
		
	//Buat tata letak tulisan menjadi rata kanan
	$objPHPExcel->getActiveSheet()->getStyle('E' . ($baris - $ind_array_stay) . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('F' . ($baris - $ind_array_stay) . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_stay) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('H' . ($baris - $ind_array_stay) . ':H' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//================================================================

	$baris++;
	$objPHPExcel->setActiveSheetIndex(1)				
				->setCellValue('F'.$baris, "Total")
				->setCellValue('G'.$baris, number_format(round($total_salary_stay,2),0,'.',','))
				->setCellValue('H'.$baris, number_format(round($total_rapel_stay,2),0,'.',','));
	$objPHPExcel->getActiveSheet()->getStyle("F" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_stay) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('H' . ($baris - $ind_array_stay) . ':H' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//--------END STAY
	
	$baris=$baris+3;
	$objPHPExcel->setActiveSheetIndex(1)->setCellValue('A'.$baris, "PESERTA MASUK");
	$objPHPExcel->getActiveSheet()->getStyle("A" . $baris)->getFont()->setBold(true);
	
	$baris=$baris+1;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, "KPJ")
				->setCellValue('B'.$baris, "NAMA LENGKAP")
				->setCellValue('C'.$baris, "KTP")
				->setCellValue('D'.$baris, "MASA BERLAKU KTP")
				->setCellValue('E'.$baris, "TANGGAL LAHIR")
				->setCellValue('F'.$baris, "BULAN")								
				->setCellValue('G'.$baris, "UPAH");
				
	//Buat tulisan menjadi cetak tebal
	$objPHPExcel->getActiveSheet()->getStyle("A" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("C" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("D" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("E" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("F" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("G" . $baris)->getFont()->setBold(true);
	//================================================================
	
	//Buat tata letak tulisan menjadi rata tengah
	$objPHPExcel->getActiveSheet()->getStyle('A' . $baris . ':A' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

	$objPHPExcel->getActiveSheet()->getStyle('B' . $baris . ':B' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('C' . $baris . ':C' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('D' . $baris . ':D' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('E' . $baris . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('F' . $baris . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('G' . $baris . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	//================================================================
	
	//ambil yang hire dulu ya...
	for($i=1;$i<=$ind_array_hire;$i++){
		$baris++;
		$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, $kpj_hire[$i])
				->setCellValue('B'.$baris, stripslashes($nama_hire[$i]))
				->setCellValue('C'.$baris, $ktp_hire[$i])
				->setCellValue('D'.$baris, $ktpexp_hire[$i])
				->setCellValue('E'.$baris, $tgllahir_hire[$i])
				->setCellValue('F'.$baris, $bulan_hire[$i])								
				->setCellValue('G'.$baris, number_format(round($upah_hire[$i],2),0,'.',','));			
	}
		
	//Buat tata letak tulisan menjadi rata kanan
	$objPHPExcel->getActiveSheet()->getStyle('E' . ($baris - $ind_array_hire) . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('F' . ($baris - $ind_array_hire) . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_hire) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//================================================================
	
	$baris++;
	
	$objPHPExcel->setActiveSheetIndex(1)				
				->setCellValue('F'.$baris, "Total")
				->setCellValue('G'.$baris, number_format(round($total_salary_hire,2),0,'.',','));
	$objPHPExcel->getActiveSheet()->getStyle("F" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_hire) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//--------END HIRE
	
	$baris=$baris+3;
	$objPHPExcel->setActiveSheetIndex(1)->setCellValue('A'.$baris, "PESERTA KELUAR");
	$objPHPExcel->getActiveSheet()->getStyle("A" . $baris)->getFont()->setBold(true);
	
	$baris=$baris+1;
	$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, "KPJ")
				->setCellValue('B'.$baris, "NAMA LENGKAP")
				->setCellValue('C'.$baris, "KTP")
				->setCellValue('D'.$baris, "MASA BERLAKU KTP")
				->setCellValue('E'.$baris, "TANGGAL LAHIR")
				->setCellValue('F'.$baris, "BULAN")								
				->setCellValue('G'.$baris, "UPAH");
				
	//Buat tulisan menjadi cetak tebal
	$objPHPExcel->getActiveSheet()->getStyle("A" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("C" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("D" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("E" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("F" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("G" . $baris)->getFont()->setBold(true);
	//================================================================
	
	//Buat tata letak tulisan menjadi rata tengah
	$objPHPExcel->getActiveSheet()->getStyle('A' . $baris . ':A' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('B' . $baris . ':B' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('C' . $baris . ':C' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('D' . $baris . ':D' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('E' . $baris . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('F' . $baris . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('G' . $baris . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	//================================================================
				
	//ambil yang RESIGN dulu ya...
	for($i=1;$i<=$ind_array_resign;$i++){
		$baris++;
		$objPHPExcel->setActiveSheetIndex(1)
				->setCellValue('A'.$baris, $kpj_resign[$i])
				->setCellValue('B'.$baris, stripslashes($nama_resign[$i]))
				->setCellValue('C'.$baris, $ktp_resign[$i])
				->setCellValue('D'.$baris, $ktpexp_resign[$i])
				->setCellValue('E'.$baris, $tgllahir_resign[$i])
				->setCellValue('F'.$baris, $bulan_resign[$i])								
				->setCellValue('G'.$baris, number_format(round($upah_resign[$i],2),0,'.',','));
	}
		
	//Buat tata letak tulisan menjadi rata kanan
	$objPHPExcel->getActiveSheet()->getStyle('E' . ($baris - $ind_array_resign) . ':E' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('F' . ($baris - $ind_array_resign) . ':F' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_resign) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//================================================================
	
	$baris++;
	
	$objPHPExcel->setActiveSheetIndex(1)				
				->setCellValue('F'.$baris, "Total")
				->setCellValue('G'.$baris, number_format(round($total_salary_resign,2),0,'.',','));
	$objPHPExcel->getActiveSheet()->getStyle("F" . $baris)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('G' . ($baris - $ind_array_resign) . ':G' . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
	//--------END RESIGN
		
	//set yang sheet kedua yang F2
	/*if(substr($datepicker,0,7)=='2013-12'){
		$tk_bln_lalu=446;
		$upah_bln_lalu='1868107898';
	}else if(substr($datepicker,0,7)=='2014-03'){
		$tk_bln_lalu=0;
		
		$dtlast1=date("Y-m-d", mktime(0, 0, 0, $from_month - 2, $cut1, $from_years));
		$dtlast2=date("Y-m-d", mktime(0, 0, 0, $from_month -1, $cut2, $from_years));
	
		$str="select `fee`,`rapel_salary` from `hr_pay`.`tbpayprocessa` inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`=
			 `tbempinfa`.`empid` where (`tbpayprocessa`.`datefr`='$dtlast1' and `tbpayprocessa`.`datetl`='$dtlast2') 
			 and `processpay`='sly'";
		$exec=@mysql_query($str);
		while($row=@mysql_fetch_array($exec)){
			$tk_bln_lalu++;
		}
		
		$upah_bln_lalu='2270374895';
	} else {
		$tk_bln_lalu=0;
		
		$dtlast1=date("Y-m-d", mktime(0, 0, 0, $from_month - 2, $cut1, $from_years));
		$dtlast2=date("Y-m-d", mktime(0, 0, 0, $from_month -1, $cut2, $from_years));
	
		$str="select `tbpayprocessa`.`fee`, `tbpayprocessa`.`rapel_salary`, `tbempinfa`.`resigndate` from `hr_pay`.`tbpayprocessa` 
				inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`=`tbempinfa`.`empid` where 
				(`tbpayprocessa`.`datefr`='$dtlast1' and `tbpayprocessa`.`datetl`='$dtlast2') and `processpay`='sly'";
		$exec=@mysql_query($str);
		while($row=@mysql_fetch_array($exec)){
			if(substr($row["resigndate"], 0, 7) != substr($dtlast1, 0, 7)) $tk_bln_lalu++;
			$upah_bln_lalu+=floatval(decrypt($row['fee'])) + floatval(decrypt($row['rapel_salary']));
		}
	}*/
	
	$QUERY="SELECT * FROM `hr_pay`.`tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
			'".substr($datepicker, 0, 7)."'";
	$MYSQL=@mysql_query($QUERY);
	$NUM=@mysql_num_rows($MYSQL);
	if($NUM > 0){
		$R=@mysql_fetch_array($MYSQL);
		$tk_bln_lalu=$R["count_employee"];
		$upah_bln_lalu=floatval(decrypt($R["total_summary"]));
	} else {
		$tk_bln_lalu=0;
		
		$dtlast1=date("Y-m-d", mktime(0, 0, 0, $from_month - 2, $cut1, $from_years));
		$dtlast2=date("Y-m-d", mktime(0, 0, 0, $from_month -1, $cut2, $from_years));
	
		$str="select `tbpayprocessa`.`fee`, `tbpayprocessa`.`rapel_salary`, `tbempinfa`.`resigndate` 
			 from `hr_pay`.`tbpayprocessa` inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`
			 =`tbempinfa`.`empid` where (`tbpayprocessa`.`datefr`='$dtlast1' and `tbpayprocessa`.`datetl`
			 ='$dtlast2') and `processpay`='sly'";
		$exec=@mysql_query($str);
		while($row=@mysql_fetch_array($exec)){
			if(substr($row["resigndate"], 0, 7) != substr($dtlast1, 0, 7)) $tk_bln_lalu++;
			$upah_bln_lalu+=floatval(decrypt($row['fee'])) + floatval(decrypt($row['rapel_salary']));
		}
	}
	
	$total_tk=($tk_bln_lalu + $ind_array_hire) - $ind_array_resign;
	$total_upah=$total_salary_stay + $total_rapel_stay + $total_salary_hire;
	$total_resalary=$total_upah - ($upah_bln_lalu + $total_salary_hire - $total_salary_resign);
	
	$QUERY="SELECT * FROM `hr_pay`.`tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
			'".substr($datepicker2, 0, 7)."'";
	$MYSQL=@mysql_query($QUERY);
	$NUM=@mysql_num_rows($MYSQL);
	if($NUM > 1){
		$QUERY="DELETE FROM `hr_pay`.`tbpayjamsosteka` WHERE LEFT(`periode`, 7)=
				'".substr($datepicker2, 0, 7)."'";
		@mysql_query($QUERY);	
		
		insertJamsostek();	
	} else if($NUM == 0){
		insertJamsostek();
	} else {
		updateJamsostek();
	}
	
	$jkk=(0.89/100) * $total_upah;
	$jht=(5.70/100) * $total_upah;
	$jkm=(0.30/100) * $total_upah;
	
	$d38=$total_upah * 3;
	$g38=$jkk+$jht+$jkm;

	$objPHPExcel->setActiveSheetIndex(2)				
				->setCellValue('C6', $company)
				->setCellValue('C8', $bulan)//bulan setor
				->setCellValue('C16', $tk_bln_lalu)//tenaga kerja bulan lalu
				->setCellValue('C17', $ind_array_hire)//tenaga kerja tambahan
				->setCellValue('C18', $ind_array_resign)//tenaga kerja berkurang
				->setCellValue('C19', '')
				->setCellValue('C20', number_format(round($total_tk,2),0,'.',','))//jumlah tenaga kerja 
				
				->setCellValue('G16', number_format(round($upah_bln_lalu,2),0,'.',','))//UPAH bulan lalu
				->setCellValue('G17', number_format(round($total_salary_hire,2),0,'.',','))//UPAH tambahan
				->setCellValue('G18', number_format(round($total_salary_resign,2),0,'.',','))//UPAH berkurang
				->setCellValue('G19', number_format(round($total_resalary,2),0,'.',','))//PERUBAHAN UPAH
				->setCellValue('G20', number_format(round($total_upah,2),0,'.',','))//jumlah (A+B+D)-C
				
				->setCellValue('D33', number_format(round($total_upah,2),0,'.',','))//JKK
				->setCellValue('D34', number_format(round($total_upah,2),0,'.',','))//JHT
				->setCellValue('D35', number_format(round($total_upah,2),0,'.',','))//JKM
				->setCellValue('D36', "-")//JPK
				->setCellValue('D37', "-")//JPK
				->setCellValue('D38', number_format(round($d38,2),0,'.',','))//JUMLAH TOTAL
				
				->setCellValue('G33', number_format(round($jkk,2),0,'.',','))//JKK 0.89%
				->setCellValue('G34', number_format(round($jht,2),0,'.',','))//JHT 5.70%
				->setCellValue('G35', number_format(round($jkm,2),0,'.',','))//JKM 0.30%
				->setCellValue('G36', "-")//JPK 3%
				->setCellValue('G37', "-")//JPK 6%
				->setCellValue('G38', number_format(round($g38,2),0,'.',','))//JUMLAH TOTAL
				
				->setCellValue('H49', number_format(round($g38,2),0,'.',','))//JUMLAH TOTAL SELURUHNYA
				
				->setCellValue('H54',date('d-M-Y'));//TANGGAL SKR
	
	//end sheet 2
	
	
	//di lock dan di kasih password
/*	$objPHPExcel->getActiveSheet()->getProtection()->setPassword('Hastings123AATo2');
	$objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
	$objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
	$objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
	$objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);*/
	/*if ($sign2<>''){
		$objDrawing = new PHPExcel_Worksheet_Drawing();
		$objDrawing->setName('test_img');
		$objDrawing->setDescription('test_img');
		$objDrawing->setPath($sign2);	
		$objDrawing->setCoordinates('O8');
		$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());	
	}
	if ($sign1<>''){
		$objDrawing = new PHPExcel_Worksheet_Drawing();
		$objDrawing->setName('test_img1');
		$objDrawing->setDescription('test_img1');
		$objDrawing->setPath($sign1);	
		$objDrawing->setCoordinates('R8');
		$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());			
	}*/
	
	

	//prepare download
	if ($ind_array_hire<>0 || $ind_array_resign<>0 || $ind_array_stay<>0){
		$filename="Jamsostek_".$mth."_".$from_years."_".mt_rand(1,100000).'.xls'; //just some random filename
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		 
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
		$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
		 
		//if(!empty($sign1)){unlink($sign1);}
		//if(!empty($sign2)){unlink($sign2);}
		exit; 
	}else{
		echo "No Records Data";
	}
	
	function insertJamsostek(){
		$QUERY="INSERT INTO `hr_pay`.`tbpayjamsosteka` (`periode`, `count_employee`, `total_stay`, 
				`total_rapel`, `total_hire`, `total_resign`, `total_change_fee`, `total_summary`) 
				VALUES ('".$GLOBALS["datepicker2"]."', '".$GLOBALS["total_tk"]."', 
				'".encrypt($GLOBALS["total_salary_stay"])."', '".encrypt($GLOBALS["total_rapel_stay"])."', 
				'".encrypt($GLOBALS["total_salary_hire"])."', '".encrypt($GLOBALS["total_salary_resign"])."', 
				'".encrypt($GLOBALS["total_resalary"])."', '".encrypt($GLOBALS["total_upah"])."')";
		
		@mysql_query($QUERY);
	}
	
	function updateJamsostek(){
		$QUERY="UPDATE `hr_pay`.`tbpayjamsosteka` SET `count_employee`='".$GLOBALS["total_tk"]."', 
				`total_stay`='".encrypt($GLOBALS["total_salary_stay"])."', `total_rapel`=
				'".encrypt($GLOBALS["total_rapel_stay"])."', `total_hire`=
				'".encrypt($GLOBALS["total_salary_hire"])."', `total_resign`=
				'".encrypt($GLOBALS["total_salary_resign"])."', `total_change_fee`=
				'".encrypt($GLOBALS["total_resalary"])."', `total_summary`=
				'".encrypt($GLOBALS["total_upah"])."' WHERE `periode`=
				'".$GLOBALS["datepicker2"]."'";
		
		@mysql_query($QUERY);
	}
?>