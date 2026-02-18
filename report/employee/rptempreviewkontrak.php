<?php
	include "function_file/function_getsys.php";
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";
	getSystem();

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	

	if($_POST['view'] || $_GET['action']=='change'){
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$month=$_POST['month'];
		$year=$_POST['year'];
		$report=$_POST['report'];
		$date = $year."-".$month;
		if($_POST['view']){
			set_time_limit(3600);
			if($report==1){
				
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbtdepta`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbtdepta`.`branchfrid` ='".$divisionid."'";	
				   $divisi=explode(",",$divisionid);
					$judul = "Division :  ".$divisi[1];
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $depart=explode(",",$deptid);
				   $where.=" `tbtdepta`.`deptid` ='".$depart[0]."'";	
				   $judul = "Dept :  ".$depart[1];
				}
				
				   $whereCont=" SUBSTRING(`tbempappointltra`.`datetl`, 1,7) = '".$date."'";
				
		
				if(!empty($where))$where=" where ".$where;
				$query_dept="select * from `tbtdepta` ".$where;
				
				
				
				//include PHPExcel library
				
				
				
				$fileType = 'Excel5';
				$fileName = 'common/bin/Review Contract.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THICK,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray3 = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FFFFFFFF'),
													 ),
											   ),
										);
				$styleArray4 = array(
									 'borders' => array(
												'outline' => array(
												'style' => PHPExcel_Style_Border::BORDER_THICK,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
	
				//echo $query_dept;
				$Exec_Dept=@mysql_query($query_dept);
				$Num_dept=@mysql_num_rows($Exec_Dept);
				if($Num_dept > 0){
					$count=0;
					$dd=0;
					while($ADA_Dept=@mysql_fetch_array($Exec_Dept)){
						$dd++;
						$ID_dept=$ADA_Dept['deptid'].",".$ADA_Dept['deptname'];
						$Nama_dept=$ADA_Dept['deptname'];
						$Comp=$ADA_Dept['companyid'];
						$Div=$ADA_Dept['branchfrid'];
						$sheet = $objPHPExcel->getSheet($count);
						$sheet->setTitle(str_replace("/"," Or ",$Nama_dept));
						
						//HEADER ATAS
						$sheet->setCellValue('A22', $judul);
	/*					$sheet->setCellValue('A23', "NO");
						$sheet->setCellValue('B23', "NIK");
						$sheet->setCellValue('C23', "NAME");
						$sheet->setCellValue('D23', "POSITION");
						$sheet->setCellValue('E23', "SECTION");
						$sheet->setCellValue('F23', "START");
						
						//HEADER ATAS
						$sheet->setCellValue('G23', "FINISH - 1");
						$sheet->setCellValue('H23', "FINISH - 2");
						$sheet->setCellValue('I23', "FINISH - 3");
						$sheet->setCellValue('J23', "PROBATION");
						$sheet->setCellValue('K23', "ATTENDANCE");
	//					$sheet->setCellValue('G19', "FINISH - 1");
						$sheet->setCellValue('Q23', "WORKING PERFORMANCE");
						$sheet->setCellValue('R23', "FINAL JUDGE(√)");
						$sheet->setCellValue('T23', "PROMO");
						$sheet->setCellValue('U23', "REMARK");
						
						//HEADER BAWAHNYA
						$sheet->setCellValue('G24', "K1");
						$sheet->setCellValue('H24', "K2");
						$sheet->setCellValue('I24', "K3");
						$sheet->setCellValue('J24', "AWAL");
						$sheet->setCellValue('K24', "SD");
						$sheet->setCellValue('L24', "S");
						$sheet->setCellValue('M24', "I");
						$sheet->setCellValue('N24', "A");
						$sheet->setCellValue('O24', "Lt");
						$sheet->setCellValue('P24', "W");
						$sheet->setCellValue('R24', "EXTEND");
						$sheet->setCellValue('S24', "PHK");
						
						//merge cells
						$sheet->mergeCells('A23'.':A24');
						$sheet->mergeCells('B23'.':B24');
						$sheet->mergeCells('C23'.':C24');
						$sheet->mergeCells('D23'.':D24');
						$sheet->mergeCells('E23'.':E24');
						$sheet->mergeCells('F23'.':F24'); 
						$sheet->mergeCells('k23'.':P24'); 
						$sheet->mergeCells('Q23'.':Q24'); 
						$sheet->mergeCells('R23'.':S24'); 
						$sheet->mergeCells('T23'.':T24'); 
						$sheet->mergeCells('U23'.':V24'); */
						$Kolom=$sheet->getHighestColumn();
						$Baris=$sheet->getHighestRow(); 
						for($Row=25;$Row<=100;$Row++){
							for($Col=0;$Col<=21;$Col++){
								$sheet->getStyleByColumnAndRow($Col, $Row)->applyFromArray($styleArray3);
								$sheet->setCellValueByColumnAndRow($Col, $Row,'');
							}
						}
						
						//$sheet->setCellValue('A21:U100', "");
						//query employee
						$Query_EMP="select `tbempinfa`.* from `tbempinfa` inner join `tbempappointltra` ON `tbempappointltra`.`empid` = 
						`tbempinfa`.`empid` where `tbempinfa`.`deptid`='$ID_dept' and `tbempinfa`.`companyid`='$Comp' and `tbempinfa`.`divisionid`='$Div' and 
						(`tbempinfa`.`empstsid`='1,Contract' or  `tbempinfa`.`empstsid`='4,Probation') and ".$whereCont." and (`tbempappointltra`.`flags`='0' or `tbempappointltra`.`flags`='') ";
						//echo $Query_EMP."<br>";exit;
						
						
						$aksi_emp = @mysql_query($Query_EMP);
						$mulai=24;
						$int = 0;
						while($ada_emp = @mysql_fetch_array($aksi_emp)){
							$mulai++;
							$int++;
							$empid = $ada_emp['empid'];
							$name = $ada_emp['firstname']." ".$ada_emp['midname']." ".$ada_emp['lastname'];
							$posit = explode(",", $ada_emp['positionid']);
							$position = $posit[1];
							$sub= explode("," , $ada_emp['deptid']);
							$subdeptid = $sub[1];
							$start=date("d F Y",strtotime($ada_emp['hiredate']));
													
							// kontrak 1
							$kontrak1="";
							$query_DATA = "select * from `tbempappointltra` where empid = '$empid' and category='I'";
							//echo $query_DATA;
							$aksi_DATA = @mysql_query($query_DATA);
							$ada_data = @mysql_fetch_array($aksi_DATA);
							if($ada_data){
								$kontrak1=date("d F Y",strtotime($ada_data['datetl']));
								
							}
							
							//kontrak 2
							$kontrak2="";
							$query_DATA2 = "select * from `tbempappointltra` where empid = '$empid' and category='II'";
							$aksi_DATA2 = @mysql_query($query_DATA2);
							$ada_data2 = @mysql_fetch_array($aksi_DATA2);
							if($ada_data2){
								$kontrak2=date("d F Y",strtotime($ada_data2['datetl']));
								
							}
							
							//kontrak 3
							$kontrak3="";
							$query_DATA3 = "select * from `tbempappointltra` where empid = '$empid' and category='III'";
							$aksi_DATA3 = @mysql_query($query_DATA3);
							$ada_data3 = @mysql_fetch_array($aksi_DATA3);
							if($ada_data3){
								$kontrak3=date("d F Y",strtotime($ada_data3['datetl']));
								
							}
	
							//Probation
							$probation="";
							$query_probation = "select * from `tbempappointltra` where empid = '$empid' and category='probation'";
							$aksi_probation = @mysql_query($query_probation);
							$ada_probation = @mysql_fetch_array($aksi_probation);
							if($ada_probation){
								$probation=date("d F Y",strtotime($ada_probation['datetl']));
								
							}
	/*						echo "NIK : "." ".$empid."| Nama : ".$name."| Department : ".$Nama_dept."| Position : ".$position."| Section : ".$subdeptid."| START : ".$start."<br>";
							echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"."Finish 1 ".$kontrak1." Finish 2 ".$kontrak2."<br>";
							echo "<br>";		
	*/					
	
	
							$sheet->setCellValue('A'.$mulai, $int);
							$sheet->setCellValue('B'.$mulai, $empid);
							$sheet->setCellValue('C'.$mulai, $name);
							$sheet->setCellValue('D'.$mulai, $position);
							$sheet->setCellValue('E'.$mulai, $subdeptid);
							$sheet->setCellValue('F'.$mulai, $start);
							$sheet->setCellValue('G'.$mulai, $kontrak1);
							$sheet->setCellValue('H'.$mulai, $kontrak2);
							$sheet->setCellValue('I'.$mulai, $kontrak3);
							$sheet->setCellValue('J'.$mulai, $probation);
							$sheet->mergeCells('U'.$mulai.':V'.$mulai);
							
							$sheet->getStyle('A'.$mulai.':V'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$sheet->getStyle('A'.$mulai.':V'.$mulai)->applyFromArray($styleArray);
						}
						
						
						//VALUE DATA
						
						$sheet->getStyle('A23:V24')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A23'.':V24')->applyFromArray($styleArray);
	
						$start_bawah = $mulai + 2;
						$start_bawah2 = $start_bawah + 1;
						$start_bawah3 = $start_bawah + 4;
						//echo $start_bawah."<br>";
						
						$sheet->getStyle('A'.$start_bawah.':V'.$start_bawah)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A'.$start_bawah.':V'.$start_bawah)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	
						//$sheet->mergeCells('A'.$start_bawah.':C'.$start_bawah);
						$sheet->getStyle('C'.$start_bawah.':C'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('C'.$start_bawah, 'Prepare By.');
	
						//$sheet->mergeCells('D'.$start_bawah.':E'.$start_bawah);
						$sheet->getStyle('D'.$start_bawah.':D'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('D'.$start_bawah, 'Checked By.');
	
						//$sheet->mergeCells('G'.$start_bawah.':I'.$start_bawah);
						$sheet->getStyle('F'.$start_bawah.':F'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('F'.$start_bawah, 'Evaluate By.');
	
						//$sheet->mergeCells('J'.$start_bawah.':N'.$start_bawah);
						$sheet->getStyle('G'.$start_bawah.':G'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('G'.$start_bawah, 'Checked By.');
	
						//$sheet->mergeCells('O'.$start_bawah.':Q'.$start_bawah);
						$sheet->getStyle('H'.$start_bawah.':H'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('H'.$start_bawah, 'Approved By.');
	
						//$sheet->mergeCells('S'.$start_bawah.':U'.$start_bawah);
						$sheet->getStyle('J'.$start_bawah.':J'.$start_bawah)->applyFromArray($styleArray2);
						$sheet->setCellValue('J'.$start_bawah, 'Confirm By.');
						
						//$sheet->mergeCells('A'.$start_bawah2.':C'.$start_bawah3);
						$sheet->getStyle('C'.$start_bawah2.':C'.$start_bawah3)->applyFromArray($styleArray4);
						//$sheet->mergeCells('D'.$start_bawah2.':E'.$start_bawah3);
						$sheet->getStyle('D'.$start_bawah2.':D'.$start_bawah3)->applyFromArray($styleArray4);
						//$sheet->mergeCells('G'.$start_bawah2.':I'.$start_bawah3);
						$sheet->getStyle('F'.$start_bawah2.':F'.$start_bawah3)->applyFromArray($styleArray4);
						//$sheet->mergeCells('J'.$start_bawah2.':N'.$start_bawah3);
						$sheet->getStyle('G'.$start_bawah2.':G'.$start_bawah3)->applyFromArray($styleArray4);
						//$sheet->mergeCells('O'.$start_bawah2.':Q'.$start_bawah3);
						$sheet->getStyle('H'.$start_bawah2.':H'.$start_bawah3)->applyFromArray($styleArray4);
						//$sheet->mergeCells('S'.$start_bawah2.':U'.$start_bawah3);
						$sheet->getStyle('J'.$start_bawah2.':J'.$start_bawah3)->applyFromArray($styleArray4);
						//echo "atasnya : ".$start_bawah3." ".$start_bawah3." ".$dd."<br>";
						$start_bawah4 = $start_bawah3 + 1;
						//$sheet->mergeCells('F'.$start_bawah4.':f'.$start_bawah4);
						$sheet->setCellValue('F'.$start_bawah4, 'CATATAN : APPROVAL DILAKUKAN OLEH SECTION TERKAIT');
						$sheet->getStyle('F'.$start_bawah4.':F'.$start_bawah4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
						$sheet->getStyle('I'.$start_bawah4.':Q'.$start_bawah4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('I'.$start_bawah4.':Q'.$start_bawah4)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
						
	
						$sheet=clone $sheet;
						$sheet->setTitle("");
						$count++;
						$objPHPExcel->addSheet($sheet,$count);
						
						
					 }					
						$objPHPExcel->removeSheetByIndex($count);
	
						
					$filename='Review Contract.xls'; //just some random filename
					header('Content-Type: application/vnd.ms-excel');
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0');
					
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
					$objWriter->save('php://output'); //send it to user, of course you can save it to disk also!
					
					
					exit; 
					
				}else {
					echo"<script language=\"javascript\">;alert('No Record Was Found................');</script>";
				}
			}else if($report==2){
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`deptid` ='$deptid";	
				}
				if(!empty($where))$where.=" AND ";
				   $where.=" SUBSTRING(`tbempappointltra`.`datefr`, 1,7) = '".$date."' and `tbempappointltra`.`category`='II' ";
				
		
				
				$fileType = 'Excel5';
				$fileName = 'pkwt.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'outline' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
										
				if(!empty($where))$where=" where ".$where;
				$QRY_EMP="select tbempinfa.* from `tbempinfa`  inner join `tbempappointltra` on `tbempinfa`.`empid`=`tbempappointltra`.`empid` ".$where;
				
				$Exec_Emp=@mysql_query($QRY_EMP);
				$Num_Emp=@mysql_num_rows($Exec_Emp);
				if($Num_Emp > 0){
					$mulai=9;
					$no=0;
					$sheet = $objPHPExcel->getSheet(0);
					$sheet->setTitle("Perpanjangan Kontrak");
					
					$sheet->getStyle('C6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$tgl=date("F Y",mktime(0,0,0,$month,1,$year));
					$sheet->setCellValue('C6', $tgl);
					
					$sheet->getStyle('A1:N9')->applyFromArray($styleArray2);
					
					while($ADA_EMP=@mysql_fetch_array($Exec_Emp)){
						$no++;
						$mulai++;
						$EMP=$ADA_EMP['empid'];
						$NAMA=$ADA_EMP['firstname'];
						$NAMA.=(!empty($ADA_EMP['midname']))?" ".$ADA_EMP['midname']:"";
						$NAMA.=(!empty($ADA_EMP['lastname']))?" ".$ADA_EMP['lastname']:"";
						$HIREDATE=(!empty($ADA_EMP['hiredate']))?date("d F Y",strtotime($ADA_EMP['hiredate'])):"";
						$sub=explode(",",$ADA_EMP['deptid']);
						$BAGIAN=$sub[1];
						
						
						// Personal
						$QRY_INFA="select * from `tbemppersinfa` where `empid`='$EMP'";
						$EXEC_INFA=@mysql_query($QRY_INFA);
						$DPT_INFA=@mysql_fetch_array($EXEC_INFA);
							$BIRTHDAY=(!empty($DPT_INFA['birthday']))?date("d F Y",strtotime($DPT_INFA['birthday'])):"";
							$ALAMAT=(!empty($DPT_INFA['address1']))?$DPT_INFA['address1']:"";
							$ALAMAT.=(!empty($DPT_INFA['city1']))?" ".str_replace("-","",$DPT_INFA['city1']):"";
							$ALAMAT.=(!empty($DPT_INFA['province1']))?" ".str_replace("-","",$DPT_INFA['province1']):"";
							
						// Kontrak 1
						$Kontrak="select * from `tbempappointltra` where `empid`='$EMP' and `category`='I'";
						$Exec_Kontrak=@mysql_query($Kontrak);
						while($Ono1=@mysql_fetch_array($Exec_Kontrak)){
							$AWAL1=date("d F Y",strtotime($Ono1['datefr']));
							$AKHIR1=date("d F Y",strtotime($Ono1['datetl']));
							$LAMA1=round(((strtotime($Ono1['datetl']) - strtotime($Ono1['datefr'])) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						}
						// kontrak 2
						$Kontrak2="select * from `tbempappointltra` where `empid`='$EMP' and `category`='II'";
						$Exec_Kontrak2=@mysql_query($Kontrak2);
						while($Ono2=@mysql_fetch_array($Exec_Kontrak2)){
							$AWAL2=date("d F Y",strtotime($Ono2['datefr']));
							$AKHIR2=date("d F Y",strtotime($Ono2['datetl']));
							$LAMA2=round(((strtotime($Ono2['datetl']) - strtotime($Ono2['datefr'])) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						}
						$TOTAL=$LAMA1+$LAMA2;
						
						// no	
						$sheet->getStyle('A'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('A'.$mulai, $no);
						
						// NIK
						$sheet->getStyle('B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('B'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('B'.$mulai, $EMP);
						
						// NAMA
						$sheet->getStyle('C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('C'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('C'.$mulai, $NAMA);
						
						// BOD
						$sheet->getStyle('D'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('D'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('D'.$mulai, $BIRTHDAY);
						
						// ALAMAT
						$sheet->getStyle('E'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('E'.$mulai)->getAlignment()->setWrapText(true);
						$sheet->getStyle('E'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('E'.$mulai, $ALAMAT);
						
						// BAGIAN
						$sheet->getStyle('F'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('F'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('F'.$mulai, $BAGIAN);
						
						// LAMA KONTRAK 1
						$sheet->getStyle('G'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('G'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('G'.$mulai, $LAMA1);
						
						// AWAL KONTRAK 1
						$sheet->getStyle('H'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('H'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('H'.$mulai, $AWAL1);
						
						// AKHIR KONTRAK 1
						$sheet->getStyle('I'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('I'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('I'.$mulai, $AKHIR1);
						
						// LAMA KONTRAK 2
						$sheet->getStyle('J'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('J'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('J'.$mulai, $LAMA2);
						
						// AWAL KONTRAK 2
						$sheet->getStyle('K'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('K'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('K'.$mulai, $AWAL2);
						
						// AKHIR KONTRAK 2
						$sheet->getStyle('L'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('L'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('L'.$mulai, $AKHIR2);
						
						// TOTAK LAMA KONTRAK
						$sheet->getStyle('M'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('M'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('M'.$mulai, $TOTAL);
						
						// KETERANGAN
						$sheet->getStyle('N'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('N'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('N'.$mulai, "");
						
					 }	
					
					 $xx=$mulai+2;
					 $sheet->getStyle('E'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					 $sheet->setCellValue('E'.$xx,"System Document Control");
					 
					  $sheet->getStyle('H'.$xx.":I".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$xx.":I".$xx);
					  $sheet->getStyle('H'.$xx.":I".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$xx, "PREPARED BY");
					  
					  $sheet->getStyle('J'.$xx.":K".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$xx.":K".$xx);
					  $sheet->getStyle('J'.$xx.":K".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$xx, "CHECKED BY");
					  
					  $sheet->getStyle('L'.$xx.":M".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$xx.":M".$xx);
					  $sheet->getStyle('L'.$xx.":M".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$xx, "APPROVED BY");
					  $y=$xx+1;
					  $yy=$y+3;
					  
					   $sheet->getStyle('H'.$y.":I".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$y.":I".$yy);
					  $sheet->getStyle('H'.$y.":I".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$y, "");
					  
					  $sheet->getStyle('J'.$y.":K".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$y.":K".$yy);
					  $sheet->getStyle('J'.$y.":K".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$y, "");
					  
					  $sheet->getStyle('L'.$y.":M".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$y.":M".$yy);
					  $sheet->getStyle('L'.$y.":M".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$y, "");
					  
					  $z=$yy+1;
					  $sheet->getStyle('H'.$z.":I".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$z.":I".$z);
					  $sheet->getStyle('H'.$z.":I".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$z, "");
					  
					  $sheet->getStyle('J'.$z.":K".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$z.":K".$z);
					  $sheet->getStyle('J'.$z.":K".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$z, "");
					  
					  $sheet->getStyle('L'.$z.":M".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$z.":M".$z);
					  $sheet->getStyle('L'.$z.":M".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$z, "");
					 
					 
					 
					 $Arr_Desc=array(1=>"Input Data ke HRMS System","Input data ke Excel Master Karyawan","Pembuatan perpanjangan kontrak kerja","Permintaan pembelian materai","Penandatanganan kontrak kerja");
					 for($x=1;$x<=5;$x++){
						 $xx++;
						 $sheet->getStyle('E'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
						 $sheet->setCellValue('E'.$xx,$x.". ".$Arr_Desc[$x]);
						 
						 $sheet->getStyle('F'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						 $sheet->getStyle('F'.$xx)->applyFromArray($styleArray);
						 $sheet->setCellValue('F'.$xx, "");
						
					 }
					 
					 
					$filename='pkwt.xls'; //just some random filename
					header('Content-Type: application/vnd.ms-excel');
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0');
					
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
					$objWriter->save('php://output'); //send it to user, of course you can save it to disk also!
					
					
					exit; 
					
				}else {
					echo"<script language=\"javascript\">;alert('No Record Was Found................');</script>";
				}
			}else if($report==3){
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $depart=explode(",",$deptid);
				   $where.=" `tbempinfa`.`deptid` ='".$depart[0]."'";	
				}
				
				   $whereCont=" SUBSTRING(`tbempappointltra`.`datetl`, 1,7) = '".$date."'";
				
		
				if(!empty($where))$where=" where ".$where;
				//echo $query_dept;
				
				set_time_limit(3600);
				//include PHPExcel library
				require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";
				
				
				$fileType = 'Excel5';
				$fileName = 'common/bin/selesai kontrak.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THICK,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
	

					
					//query employee
					$mulai=5;
					$int = 0;
					$Query_EMP="select `tbempinfa`.* from `tbempinfa` inner join `tbempappointltra` ON `tbempappointltra`.`empid` = 
					`tbempinfa`.`empid` $where and ".$whereCont." and 	
					(`tbempappointltra`.`flags`='0' or `tbempappointltra`.`flags`='') and (`tbempappointltra`.`category` ='I' or `tbempappointltra`.`category` ='II') ";
					//echo $Query_EMP."<br>";
					
					
					$aksi_emp = @mysql_query($Query_EMP);
					$num = mysql_num_rows($aksi_emp);
					if($num > 0){
						//echo $num;
						while($ada_emp = @mysql_fetch_array($aksi_emp)){
							$mulai++;
							$int++;
							$empid = $ada_emp['empid'];
							$name = $ada_emp['firstname']." ".$ada_emp['midname']." ".$ada_emp['lastname'];
							$posit = explode(",", $ada_emp['positionid']);
							$position = $posit[1];
							$sub= explode("," , $ada_emp['deptid']);
							$subdeptid = $sub[1];
							$start=date("d F Y",strtotime($ada_emp['hiredate']));
							$sheet = $objPHPExcel->getSheet();
							$sheet->setTitle("Selesai Kontrak");
							// kontrak 1
							$kontrak1="";
							$query_DATA = "select * from `tbempappointltra` where empid = '$empid' and category='I'";
							//echo $query_DATA;
							$aksi_DATA = @mysql_query($query_DATA);
							$ada_data = @mysql_fetch_array($aksi_DATA);
							if($ada_data){
								$kontrak1=date("d F Y",strtotime($ada_data['datetl']));
								
							}
							
							//kontrak 2
							$kontrak2="";
							$query_DATA2 = "select * from `tbempappointltra` where empid = '$empid' and category='II'";
							$aksi_DATA2 = @mysql_query($query_DATA2);
							$ada_data2 = @mysql_fetch_array($aksi_DATA2);
							if($ada_data2){
								$kontrak2=date("d F Y",strtotime($ada_data2['datetl']));
								
							}
							
							//kontrak 3
							$kontrak3="";
							$query_DATA3 = "select * from `tbempappointltra` where empid = '$empid' and category='III'";
							$aksi_DATA3 = @mysql_query($query_DATA3);
							$ada_data3 = @mysql_fetch_array($aksi_DATA3);
							if($ada_data3){
								$kontrak3=date("d F Y",strtotime($ada_data3['datetl']));
								
							}
	
							//Probation
							$probation="";
							$query_probation = "select * from `tbempappointltra` where empid = '$empid' and category='probation'";
							$aksi_probation = @mysql_query($query_probation);
							$ada_probation = @mysql_fetch_array($aksi_probation);
							if($ada_probation){
								$probation=date("d F Y",strtotime($ada_probation['datetl']));
								
							}
							
							$sheet->setCellValue('A'.$mulai, $int);
							$sheet->setCellValue('B'.$mulai, $empid);
							$sheet->setCellValue('C'.$mulai, $name);
							$sheet->setCellValue('D'.$mulai, $position);
							$sheet->setCellValue('E'.$mulai, $subdeptid);
							$sheet->setCellValue('F'.$mulai, $start);
							$sheet->setCellValue('G'.$mulai, $kontrak1);
							$sheet->setCellValue('H'.$mulai, $kontrak2);
							$sheet->setCellValue('I'.$mulai, $kontrak3);
							$sheet->setCellValue('J'.$mulai, $probation);
	
							$sheet->getStyle('A'.$mulai.':B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$sheet->getStyle('D'.$mulai.':J'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$sheet->getStyle('A'.$mulai.':J'.$mulai)->applyFromArray($styleArray);
	
						}
						
						$filename='Selesai Kontrak.xls'; //just some random filename
						header('Content-Type: application/vnd.ms-excel');
						header('Content-Disposition: attachment;filename="'.$filename.'"');
						header('Cache-Control: max-age=0');
						$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType); 
						$objWriter->save('php://output');
						exit;
					}else {
						echo"<script language=\"javascript\">;alert('No Record Was Found................');</script>";
					}
			}else if($report==4){
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`deptid` ='$deptid";	
				}
				if(!empty($where))$where.=" AND ";
				   $where.=" SUBSTRING(`tbempappointltra`.`datet`, 1,7) = '".$date."' and `tbempappointltra`.`category`='CE' ";
				
		
				
				$fileType = 'Excel5';
				$fileName = 'common/bin/paklaring.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'outline' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
										
				if(!empty($where))$where=" where ".$where;
				$QRY_EMP="select tbempinfa.* from `tbempinfa`  inner join `tbempappointltra` on `tbempinfa`.`empid`=`tbempappointltra`.`empid` ".$where;
				
				$Exec_Emp=@mysql_query($QRY_EMP);
				$Num_Emp=@mysql_num_rows($Exec_Emp);
				if($Num_Emp > 0){
					$mulai=7;
					$no=0;
					$sheet = $objPHPExcel->getSheet(0);
					$sheet->setTitle("Putus Kontrak");
					
					$sheet->getStyle('C5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$tgl=date("F Y",mktime(0,0,0,$month,1,$year));
					$sheet->setCellValue('C5', $tgl);
					
					$sheet->getStyle('A1:H7')->applyFromArray($styleArray2);
					
					while($ADA_EMP=@mysql_fetch_array($Exec_Emp)){
						$no++;
						$mulai++;
						$EMP=$ADA_EMP['empid'];
						$NAMA=$ADA_EMP['firstname'];
						$NAMA.=(!empty($ADA_EMP['midname']))?" ".$ADA_EMP['midname']:"";
						$NAMA.=(!empty($ADA_EMP['lastname']))?" ".$ADA_EMP['lastname']:"";
						$jab=explode(",",$ADA_EMP['positionid']);
						$JABATAN=$jab[1];
						$HIREDATE=(!empty($ADA_EMP['hiredate']))?date("d F Y",strtotime($ADA_EMP['hiredate'])):"";
						$sub=explode(",",$ADA_EMP['deptid']);
						$BAGIAN=$sub[1];
						
						
						
							
						// Kontrak 1
						$Kontrak="select * from `tbempappointltra` where `empid`='$EMP' and `category`='CE'";
						$Exec_Kontrak=@mysql_query($Kontrak);
						while($Ono1=@mysql_fetch_array($Exec_Kontrak)){
							$AWAL1=date("d F Y",strtotime($Ono1['datefr']));
							$ALASAN=(!empty($Ono1['descr']))?$Ono1['descr']:$Ono1['reason'];
							
						}
						
						// no	
						$sheet->getStyle('A'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('A'.$mulai, $no);
						
						// NIK
						$sheet->getStyle('B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('B'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('B'.$mulai, $EMP);
						
						// NAMA
						$sheet->getStyle('C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('C'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('C'.$mulai, $NAMA);
						
						// jabatan
						$sheet->getStyle('D'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('D'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('D'.$mulai, $JABATAN);
						
						// bagian
						$sheet->getStyle('E'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('E'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('E'.$mulai, $BAGIAN);
						
						// hiredate
						$sheet->getStyle('F'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('F'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('F'.$mulai,$HIREDATE);
						
						// LAMA KONTRAK 1
						$sheet->getStyle('G'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('G'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('G'.$mulai, $AWAL1);
						
						// KETERANGAN
						$sheet->getStyle('H'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('H'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('H'.$mulai, $ALASAN);
						
						
					 }	
					
					 $xx=$mulai+2;
					 $sheet->getStyle('B'.$xx.":C".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					 $sheet->mergeCells('B'.$xx.":C".$xx);
					 $sheet->setCellValue('B'.$xx,"System Document Control");
					 
					  $sheet->getStyle('F'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  
					  $sheet->getStyle('F'.$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('F'.$xx, "PREPARED BY");
					  
					  $sheet->getStyle('G'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					 
					  $sheet->getStyle('G'.$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('G'.$xx, "CHECKED BY");
					  
					  $sheet->getStyle('H'.$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->getStyle('H'.$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$xx, "APPROVED BY");
					  $y=$xx+1;
					  $yy=$y+3;
					  
					   $sheet->getStyle('F'.$y.":F".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('F'.$y.":F".$yy);
					  $sheet->getStyle('F'.$y.":F".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('F'.$y, "");
					  
					  $sheet->getStyle('G'.$y.":G".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('G'.$y.":G".$yy);
					  $sheet->getStyle('G'.$y.":G".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('G'.$y, "");
					  
					  $sheet->getStyle('H'.$y.":H".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$y.":H".$yy);
					  $sheet->getStyle('H'.$y.":H".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$y, "");
					  
					  $z=$yy+1;
					  $sheet->getStyle('F'.$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->getStyle('F'.$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('F'.$z, "");
					  
					  $sheet->getStyle('G'.$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->getStyle('G'.$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('G'.$z, "");
					  
					  $sheet->getStyle('H'.$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->getStyle('H'.$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$z, "");
					 
					 
					 
					 $Arr_Desc=array(1=>"Input Data ke HRMS System (Data Out)","Input data ke Excel Master Karyawan (Data Out)");
					 for($x=1;$x<=count($Arr_Desc);$x++){
						 $xx++;
						  $sheet->getStyle('B'.$xx.":C".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
						 $sheet->mergeCells('B'.$xx.":C".$xx);
						 $sheet->setCellValue('B'.$xx,$x.". ".$Arr_Desc[$x]);
						 
						 $sheet->getStyle('D'.$xx)->applyFromArray($styleArray);
						 $sheet->setCellValue('D'.$xx, "");
						
					 }
					 
					 
					$filename='paklaring.xls'; //just some random filename
					header('Content-Type: application/vnd.ms-excel');
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0');
					
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
					$objWriter->save('php://output'); //send it to user, of course you can save it to disk also!
					
					
					exit; 
					
				}else {
					echo"<script language=\"javascript\">;alert('No Record Was Found................');</script>";
				}
			}else if ($report==5){
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`deptid` ='".$deptid."'";	
				}
				
				   $whereCont=" SUBSTRING(`tbempappointltra`.`datetl`, 1,7) = '".$date."'";
				
		
				if(!empty($where))$where=" where ".$where;
				//echo $query_dept;
				
				set_time_limit(3600);
				//include PHPExcel library
				require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";
				
				
				$fileType = 'Excel5';
				$fileName = 'common/bin/probation.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THICK,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
	
	
						
						//query employee
					$mulai=9;
					$int = 0;
					$Query_EMP="select `tbempinfa`.* from `tbempinfa` inner join `tbempappointltra` ON `tbempappointltra`.`empid` = 
					`tbempinfa`.`empid` $where and ".$whereCont." and `tbempappointltra`.`category` ='Probation'";
					//echo $Query_EMP."<br>";
					
					
					$aksi_emp = @mysql_query($Query_EMP);
					$num = mysql_num_rows($aksi_emp);
					if($num > 0){
						//echo $num;
						while($ada_emp = @mysql_fetch_array($aksi_emp)){
							$mulai++;
							$int++;
							$empid = $ada_emp['empid'];
							$name = $ada_emp['firstname']." ".$ada_emp['midname']." ".$ada_emp['lastname'];
							$posit = explode(",", $ada_emp['positionid']);
							$position = $posit[1];
							$sub= explode("," , $ada_emp['deptid']);
							$subdeptid = $sub[1];
							$start=date("d F Y",strtotime($ada_emp['hiredate']));
							$sheet = $objPHPExcel->getSheet();
							$sheet->setTitle("Selesai Kontrak");
							// kontrak 1
							$kontrak1="";
							$query_DATA = "select * from `tbempappointltra` where empid = '$empid' and category='I'";
							//echo $query_DATA;
							$aksi_DATA = @mysql_query($query_DATA);
							$ada_data = @mysql_fetch_array($aksi_DATA);
							if($ada_data){
								$kontrak1_awal=date("d F Y",strtotime($ada_data['datefr']));
								$kontrak1_akhir=date("d F Y",strtotime($ada_data['datetl']));
								
								$kontrak1_jarak= round(((strtotime($ada_data['datetl']) - strtotime($ada_data['datefr'])) / (round(60*60*24*365/12,1))),1);
								
								
							}
	
							//kontrak 2
							$kontrak2="";
							$query_DATA2 = "select * from `tbempappointltra` where empid = '$empid' and category='II'";
							$aksi_DATA2 = @mysql_query($query_DATA2);
							$ada_data2 = @mysql_fetch_array($aksi_DATA2);
							if($ada_data2){
								$kontrak2_awal=date("d F Y",strtotime($ada_data2['datefr']));
								$kontrak2_akhir=date("d F Y",strtotime($ada_data2['datetl']));
								$kontrak2_jarak= round(((strtotime($ada_data2['datetl']) - strtotime($ada_data2['datefr'])) / (round(60*60*24*365/12,1))),1);
							}
							
							//kontrak 3
							$kontrak3="";
							$query_DATA3 = "select * from `tbempappointltra` where empid = '$empid' and category='III'";
							$aksi_DATA3 = @mysql_query($query_DATA3);
							$ada_data3 = @mysql_fetch_array($aksi_DATA3);
							if($ada_data3){
								$kontrak3_awal=date("d F Y",strtotime($ada_data3['datefr']));
								$kontrak3_akhir=date("d F Y",strtotime($ada_data3['datetl']));
								$kontrak3_jarak= round(((strtotime($ada_data['datetl']) - strtotime($ada_data['datefr'])) / (round(60*60*24*365/12,1))),1);
								
							}
	
							//Probation
							$probation="";
							$query_probation = "select * from `tbempappointltra` where empid = '$empid' and category='Probation'";
							$aksi_probation = @mysql_query($query_probation);
							$ada_probation = @mysql_fetch_array($aksi_probation);
							if($ada_probation){
								$probation_awal=date("d F Y",strtotime($ada_probation['datefr']));
								$probation_akhir=date("d F Y",strtotime($ada_probation['datetl']));
								$jarak_prob1= round(((strtotime($ada_probation['datetl']) - strtotime($ada_probation['datefr'])) / (round(60*60*24*365/12,1))),1);//JARAK PERBULAN
							}
							
							$alamat="";
							$query_alamat = "select * from `tbemppersinfa` where empid = '$empid'";
							$aksi_alamat = @mysql_query($query_alamat);
							$ada_alamat = @mysql_fetch_array($aksi_alamat);
							if($ada_alamat){
								$alamat=$ada_alamat['address1'];
							}
													
							//echo $jarak_prob1;
							
							$sheet->setCellValue('A'.$mulai, $int);
							$sheet->setCellValue('B'.$mulai, $empid);
							$sheet->setCellValue('C'.$mulai, $name);
							$sheet->setCellValue('D'.$mulai, $alamat);
							$sheet->setCellValue('E'.$mulai, $subdeptid);
							//KONTRAK 1
							$sheet->setCellValue('F'.$mulai, $kontrak1_jarak);
							$sheet->setCellValue('G'.$mulai, $kontrak1_awal);
							$sheet->setCellValue('H'.$mulai, $kontrak1_akhir);
							//KONTRAK 2
							$sheet->setCellValue('I'.$mulai, $kontrak2_jarak);
							$sheet->setCellValue('J'.$mulai, $kontrak2_awal);
							$sheet->setCellValue('K'.$mulai, $kontrak2_akhir);
							//KONTRAK 3
							$sheet->setCellValue('L'.$mulai, $kontrak3_jarak);
							$sheet->setCellValue('M'.$mulai, $kontrak3_awal);
							$sheet->setCellValue('N'.$mulai, $kontrak3_akhir);
							//PROBATION
							$sheet->setCellValue('O'.$mulai, $jarak_prob1);
							$sheet->setCellValue('P'.$mulai, $probation_awal);
							$sheet->setCellValue('Q'.$mulai, $probation_akhir);
	
							$sheet->getStyle('A'.$mulai.':C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$objPHPExcel->getActiveSheet()->getStyle('A'.$mulai.':R'.$mulai)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);	
	
							$sheet->getStyle('E'.$mulai.':R'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	
							$sheet->getStyle('A'.$mulai.':R'.$mulai)->applyFromArray($styleArray);
							$objPHPExcel->setActiveSheetIndex(0)->getRowDimension($mulai)->setRowHeight(45);
							$objPHPExcel->setActiveSheetIndex(0)->getStyle('A'.$mulai.':R'.$mulai)->getAlignment()->setWrapText(true);
							$sheet->getStyle('B'.$mulai)->getNumberFormat()->setFormatCode('00000000');
	
											
						}
						$sheet = $objPHPExcel->getSheet();
						$BULAN = date("F",mktime(0,0,0,$month,date("d"),date("Y")));
						$sheet->setCellValue('B6', ': '.$BULAN);
						
						$filename='Probation.xls'; //just some random filename
						header('Content-Type: application/vnd.ms-excel');
						header('Content-Disposition: attachment;filename="'.$filename.'"');
						header('Cache-Control: max-age=0');
						
						$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
						$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!
		
						
						exit;
				}else {
					echo"<script language=\"javascript\">alert('No Record Was Found....................');</script>";
				}
			}else if ($report==6){
				$where="";
				if(!empty($companyid)){
				   if(!empty($where))$where.=" and ";
				   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
				}
				if(!empty($divisionid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
				}
				if(!empty($deptid)){
				   if(!empty($where))$where.=" and ";
				   $where.=" `tbempinfa`.`deptid` ='$deptid";	
				}
				if(!empty($where))$where.=" AND ";
				   $where.=" SUBSTRING(`tbempappointltra`.`datet`, 1,7) = '".$date."' and `tbempappointltra`.`category`='III' ";
				
		
				
				$fileType = 'Excel5';
				$fileName = 'common/bin/jeda.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				$styleArray = array(
									 'borders' => array(
												'allborders' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				$styleArray2 = array(
									 'borders' => array(
												'outline' => array(
												'style' => PHPExcel_Style_Border::BORDER_THIN,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
										
				if(!empty($where))$where=" where ".$where;
				$QRY_EMP="select tbempinfa.* from `tbempinfa`  inner join `tbempappointltra` on `tbempinfa`.`empid`=`tbempappointltra`.`empid` ".$where;
				
				$Exec_Emp=@mysql_query($QRY_EMP);
				$Num_Emp=@mysql_num_rows($Exec_Emp);
				if($Num_Emp > 0){
					$mulai=9;
					$no=0;
					$sheet = $objPHPExcel->getSheet(0);
					$sheet->setTitle("Masa Jeda");
					
					$sheet->getStyle('C6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$tgl=date("F Y",mktime(0,0,0,$month,1,$year));
					$sheet->setCellValue('C6', $tgl);
					
					$sheet->getStyle('A1:R9')->applyFromArray($styleArray2);
					
					while($ADA_EMP=@mysql_fetch_array($Exec_Emp)){
						$no++;
						$mulai++;
						$EMP=$ADA_EMP['empid'];
						$NAMA=$ADA_EMP['firstname'];
						$NAMA.=(!empty($ADA_EMP['midname']))?" ".$ADA_EMP['midname']:"";
						$NAMA.=(!empty($ADA_EMP['lastname']))?" ".$ADA_EMP['lastname']:"";
						$sub=explode(",",$ADA_EMP['deptid']);
						$BAGIAN=$sub[1];
						
						// Personal
						$QRY_INFA="select * from `tbemppersinfa` where `empid`='$EMP'";
						$EXEC_INFA=@mysql_query($QRY_INFA);
						$DPT_INFA=@mysql_fetch_array($EXEC_INFA);
							$ALAMAT=(!empty($DPT_INFA['address1']))?$DPT_INFA['address1']:"";
							$ALAMAT.=(!empty($DPT_INFA['city1']))?" ".str_replace("-","",$DPT_INFA['city1']):"";
							$ALAMAT.=(!empty($DPT_INFA['province1']))?" ".str_replace("-","",$DPT_INFA['province1']):"";
							
						// Kontrak 1
						$Kontrak="select * from `tbempappointltra` where `empid`='$EMP' and `category`='I'";
						$Exec_Kontrak=@mysql_query($Kontrak);
						while($Ono1=@mysql_fetch_array($Exec_Kontrak)){
							$AWAL1=date("d F Y",strtotime($Ono1['datefr']));
							$AKHIR1=date("d F Y",strtotime($Ono1['datetl']));
							$LAMA1=round(((strtotime($Ono1['datetl']) - strtotime($Ono1['datefr'])) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						}
						// kontrak 2
						$Kontrak2="select * from `tbempappointltra` where `empid`='$EMP' and `category`='II'";
						$Exec_Kontrak2=@mysql_query($Kontrak2);
						while($Ono2=@mysql_fetch_array($Exec_Kontrak2)){
							$AWAL2=date("d F Y",strtotime($Ono2['datefr']));
							$AKHIR2=date("d F Y",strtotime($Ono2['datetl']));
							$LAMA2=round(((strtotime($Ono2['datetl']) - strtotime($Ono2['datefr'])) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						}
						
						// kontrak 3
						$Kontrak3="select * from `tbempappointltra` where `empid`='$EMP' and `category`='III'";
						$Exec_Kontrak3=@mysql_query($Kontrak3);
						while($Ono3=@mysql_fetch_array($Exec_Kontrak3)){
							$AWAL3=date("d F Y",strtotime($Ono3['datefr']));
							$AKHIR3=date("d F Y",strtotime($Ono3['datetl']));
							$LAMA3=round(((strtotime($Ono3['datetl']) - strtotime($Ono3['datefr'])) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						}
						
						$AWAL_J=$AKHIR2;
						$AKHIR_J=$AWAL3;
						$LAMA_J=round(((strtotime($AKHIR_J) - strtotime($AWAL_J)) / (round((60 * 60 * 24 * 365)/12,1))),1); 
						
						// no	
						$sheet->getStyle('A'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('A'.$mulai, $no);
						
						// NIK
						$sheet->getStyle('B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('B'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('B'.$mulai, $EMP);
						
						// NAMA
						$sheet->getStyle('C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('C'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('C'.$mulai, $NAMA);
						
						// ALAMAT
						$sheet->getStyle('D'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('D'.$mulai)->getAlignment()->setWrapText(true);
						$sheet->getStyle('D'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('D'.$mulai, $ALAMAT);
						
						// BAGIAN
						$sheet->getStyle('E'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('E'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('E'.$mulai, $BAGIAN);
						
						// LAMA KONTRAK 1
						$sheet->getStyle('F'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('F'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('F'.$mulai,$LAMA1);
						
						// AWAL KONTRAK 1
						$sheet->getStyle('G'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('G'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('G'.$mulai, $AWAL1);
						
						// AKHIR KONTRAK 1
						$sheet->getStyle('H'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('H'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('H'.$mulai, $AKHIR1);
						
						// LAMA KONTRAK 2
						$sheet->getStyle('I'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('I'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('I'.$mulai,$LAMA2);
						
						// AWAL KONTRAK 2
						$sheet->getStyle('J'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('J'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('J'.$mulai, $AWAL2);
						
						// AKHIR KONTRAK 2
						$sheet->getStyle('K'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('K'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('K'.$mulai, $AKHIR2);
						
						// LAMA KONTRAK 3
						$sheet->getStyle('L'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('L'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('L'.$mulai,$LAMA3);
						
						// AWAL KONTRAK 3
						$sheet->getStyle('M'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('M'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('M'.$mulai, $AWAL3);
						
						// AKHIR KONTRAK 3
						$sheet->getStyle('N'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('N'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('N'.$mulai, $AKHIR3);
						
						// LAMA KONTRAK JEDA
						$sheet->getStyle('O'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('O'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('O'.$mulai,$LAMA_J);
						
						// AWAL KONTRAK JEDA
						$sheet->getStyle('P'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('P'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('P'.$mulai, $AWAL_J);
						
						// AKHIR KONTRAK JEDA
						$sheet->getStyle('Q'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('Q'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('Q'.$mulai, $AKHIR_J);
						
						// KETERANGAN
						$sheet->getStyle('R'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('R'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('R'.$mulai, "");
						
						
						
						
						
					 }	
					
					 $xx=$mulai+2;
					  $sheet->getStyle('H'.$xx.":I".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$xx.":I".$xx);
					  $sheet->getStyle('H'.$xx.":I".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$xx, "PREPARED BY");
					  
					  $sheet->getStyle('J'.$xx.":K".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$xx.":K".$xx);
					  $sheet->getStyle('J'.$xx.":K".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$xx, "CHECKED BY");
					  
					  $sheet->getStyle('L'.$xx.":M".$xx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$xx.":M".$xx);
					  $sheet->getStyle('L'.$xx.":M".$xx)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$xx, "APPROVED BY");
					  $y=$xx+1;
					  $yy=$y+3;
					  
					   $sheet->getStyle('H'.$y.":I".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$y.":I".$yy);
					  $sheet->getStyle('H'.$y.":I".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$y, "");
					  
					  $sheet->getStyle('J'.$y.":K".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$y.":K".$yy);
					  $sheet->getStyle('J'.$y.":K".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$y, "");
					  
					  $sheet->getStyle('L'.$y.":M".$yy)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$y.":M".$yy);
					  $sheet->getStyle('L'.$y.":M".$yy)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$y, "");
					  
					  $z=$yy+1;
					  $sheet->getStyle('H'.$z.":I".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('H'.$z.":I".$z);
					  $sheet->getStyle('H'.$z.":I".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('H'.$z, "");
					  
					  $sheet->getStyle('J'.$z.":K".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('J'.$z.":K".$z);
					  $sheet->getStyle('J'.$z.":K".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('J'.$z, "");
					  
					  $sheet->getStyle('L'.$z.":M".$z)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					  $sheet->mergeCells('L'.$z.":M".$z);
					  $sheet->getStyle('L'.$z.":M".$z)->applyFromArray($styleArray);
					  $sheet->setCellValue('L'.$z, "");
					 
					 
					 
					 
					$filename='jeda.xls'; //just some random filename
					header('Content-Type: application/vnd.ms-excel');
					header('Content-Disposition: attachment;filename="'.$filename.'"');
					header('Cache-Control: max-age=0');
					
					$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
					$objWriter->save('php://output'); //send it to user, of course you can save it to disk also!
					
					
					exit; 
					
				}else {
					echo"<script language=\"javascript\">;alert('No Record Was Found................');</script>";
				}
			}
		}
	}
	
		if(empty($month)){$month=date("m");} 
	if(empty($year)){$year=date("Y");} 
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">

	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});

	}

	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});


</script>


</head>

<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Review Contract Report</span></p>
<form method="POST" name="frmTable" action="<?php echo $uri;?>?menu=rptempreviewkontrak.php&action=change">
<div id="container">
    <div style="border:1px solid #CCC; width:623px; overflow:auto">
      <table width="623" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="4" style="color:#F00;background:#F3F3F3;border:1px solid #CCC">Employee Information</td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td width="149" height="27" valign="middle"><strong>Company</strong></td>
          <td width="460"><select name="companyid" id="companyid" onChange="frmTable.submit();">
            <option value="" >*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbtcompanya`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$companys=$data['companyid'].','.$data['companyname'];
				$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
				echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
			}
		?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Division</strong></td>
          <td><select name="divisionid" id="divisionid" onChange="frmTable.submit();">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT DISTINCT(`divisionid`), `divisionname` FROM `tbtdivisiona` where 
			`branchfrid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
			} 
		?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Department</strong></td>
          <td><select name="deptid" id="deptid" onChange="frmTable.submit();">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT DISTINCT(`deptid`), `deptname` FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$depts=$data['deptid'].','.$data['deptname'];
				$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
				echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
			} 
		?>
          </select></td>
        </tr>
        <tr>
          <td height="31">Date Until</td>
          <td valign="top">
            <select name="month" id="month">
            <?php
            for($bln=1;$bln<=12;$bln++){
				$bulani=sprintf("%02d",$bln);
				$bulan = date("F",mktime(0,0,0,$bulani,date("d"),date("Y")));
				$ya = ($month==$bulani)?"selected":"";
				echo "<option value=\"$bulani\" $ya>$bulan</option>";
			}
			?>
          </select>
          <select name="year" id="year">
            <?php
			$thnplus = date("Y");
            $plus=$thnplus+1;
			for($thn=2000;$thn<=$plus;$thn++){
				$ya=($year==$thn)?"selected":"";
				echo "<option value=\"$thn\" $ya>$thn</option>";
			}
			?>
          </select>
</td>

        </tr>
        <tr>
        <td><strong>Report</strong></td>
        <td><select name="report" id="report">
        <?php
		//$arr_Report=array(1=>"Kontrak Review","Kontrak Perpanjangan","Kontrak Expired","Putus Kontrak","Probation","Kontrak Jeda");
		$arr_Report=array(1=>"Kontrak Review","Kontrak Perpanjangan","Kontrak Expired","Probation",);
		$arr_RPT=array(1=>"1","2","3","5");
		//$arr_RPT=array(1=>"1","2","3","4","5","6");
		for($w=1;$w<=count($arr_Report);$w++){
			$ya=($report=$arr_RPT[$w])?"selected":"";
			echo"<option value=\"$arr_RPT[$w]\" $ya>$arr_Report[$w]</option>";
		}
		?>
        </select></td>
        </tr>
        <tr>
          <td height="5"></td>
          <td>&nbsp;</td>

        </tr>
      </table>
    </div>
    <div style="border:1px solid #CCC; width:623px; overflow:hidden">
    <table width="624" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" value="View Report" id="view">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>

<?php printListEmp("frmTable");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>