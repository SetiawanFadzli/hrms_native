<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_GET['select']=='selectempid') {
		$empid = $_GET['empid'];
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$deptid = $_POST['deptid'];
		$tahun = $_POST['tahun'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];
	}else if ($_POST['preview'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$tahun=$_POST['tahun'];
		if($_POST['preview']){
			set_time_limit(7200);
			$ARR_Leave=array();
			$ARR_Base=array();
			$int_leave=0;
			$QRY_LVL="select * from `tbtleavea` where `reduceleave`='1' order by leaveid asc";
			$EXEC_LVL=sql_query($QRY_LVL);
			while($Data_LVL=sql_fetch_array($EXEC_LVL)){
				$int_leave++;
				$ARR_Leave[$int_leave]=$Data_LVL['leaveid'].",".$Data_LVL['leavename'];
				$ARR_Base[$int_leave]=$Data_LVL['based'];
			}
			
			$ARR_Libur=array();
			$sqlR="select * from `tbtholidaya` where substring(holidaydate,1,4)='$tahun' order by holidaydate asc";	
			$RqueryR=sql_query($sqlR);	
			while ($data=sql_fetch_array($RqueryR)){ 			
				if ($data["calculation"]<=1){
					$intholiday++;	
					$ARR_Libur[$intholiday]=$data["holidaydate"];
					
				}else{				
					$intd=0;
					for ($calc=1;$calc<=$data["calculation"];$calc++){				
						$intholiday++;						
						$tgl = $data[holidaydate];
						$newdate = strtotime('+' .$intd. ' day',strtotime($tgl));
						$newdate = date('Y-m-d', $newdate);	
						$ARR_Libur[$intholiday]=$newdate;
						
						$intd++	;	
					}//end for
				}//endif
			}//end while

			
			$datepicker=date("Y-m-d",mktime(0,0,0,1,1,$tahun));
			$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,12,$tahun);
			$datepicker2=date("Y-m-d",mktime(0,0,0,12,$tgl_akhir,$tahun));
			$new_date=date("Y-m-d",mktime(0,0,0,4,1,$tahun));
			$SQL_WHERE="";
			if(!empty($empid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`empid`='$empid'";
			}
			
			if(!empty($companyid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`companyid`='$companyid'";
			}
			if(!empty($divisionid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`divisionid`='$divisionid'";
			}
			
			if(!empty($deptid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`deptid`='$deptid'";
			}
			
			if(!empty($datepicker) && !empty($datepicker2)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.=" `tbempinfa`.`hiredate` < '$datepicker2' ";
			}
			
			
				$fileType = 'Excel5';
				$fileName = 'common/bin/Leave Summary.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				
				$styleArray = array(
									 'borders' => array(
												'outline' => array(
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
				
				
				
			
			$QRY_SELECT="select distinct(deptid) as Department from `tbempinfa` where ".$SQL_WHERE." order by 
			deptid asc ";
			//echo $QRY_SELECT;exit;
			$EXEC_QRY=sql_query($QRY_SELECT);
			$NUMS_QRY=sql_num_rows($EXEC_QRY);
			if($NUMS_QRY > 0){
				
				$count=0;
				while($ONO_QRY=sql_fetch_array($EXEC_QRY)){
					$Dept=explode(",",$ONO_QRY['Department']);
					$DPT_Name=$Dept[1];
					$DEPTID=$ONO_QRY['Department'];
					if(empty($DPT_Name))$DPT_Name="Empty Dept";
					$sheet = $objPHPExcel->getSheet($count);
					$sheet->setTitle($DPT_Name);
					$Kolom=$sheet->getHighestColumn();
					$Baris=$sheet->getHighestRow(); 
					for($Row=7;$Row<=1000;$Row++){
						for($Col=0;$Col<=17;$Col++){
							$sheet->getStyleByColumnAndRow($Col, $Row)->applyFromArray($styleArray3);
							$sheet->setCellValueByColumnAndRow($Col, $Row,'');
						}
					}
					$mulai=6;
					$sheet->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('B2'," : ".$DPT_Name);
					$sheet->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('B3'," : ".date("d F Y",strtotime($datepicker))." - ".date("d F Y",strtotime($datepicker2)));
					$sheet->getStyle('Q2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('Q2'," : ".date("d F Y"));
					
					$Query_Infa="select * from `tbempinfa` where `deptid`='$DEPTID' and ".$SQL_WHERE." order by empid asc";
					$execute=sql_query($Query_Infa);
					while($ada_infa=sql_fetch_array($execute)){
						$mulai++;
						$Employee=$ada_infa['empid'];
						$Employee_Name=$ada_infa['firstname'];
						$Employee_Name.=(!empty($ada_infa['midname']))?" ".$ada_infa['midname']:"";
						$Employee_Name.=(!empty($ada_infa['lastname']))?" ".$ada_infa['lastname']:"";
						
						$hiredate=$ada_infa['hiredate'];
						//echo $hiredate." ".$Employee."</br>";
						//Arr Leavecredits
						$Arr_Limit1=array();
						$Arr_Limit2=array();
						$Arr_Value=array();
						$QRY_Leave="select * from `tbtleavecredits` where `grade`='$ada_infa[positionid]' and ('$datepicker' between `datefr` and `datetl`) order by `datefr` limit 1 ";
						$QRY_Leave_sql="select * from `tbtleavecredits` where `grade`='$ada_infa[positionid]' and ('$datepicker' between `datefr` and `datetl`) order by `datefr`";
						$Exec=sql_query($QRY_Leave, $QRY_Leave_sql);
						while($DT_Leave=sql_fetch_array($Exec)){
							for($x=1;$x<=10;$x++){
								if(!empty($DT_Leave['value'.$x])){
									$Arr_Limit1[$x]=$DT_Leave['limit_awal'.$x];
									$Arr_Limit2[$x]=$DT_Leave['limit_akhir'.$x];
									$Arr_Value[$x]=$DT_Leave['value'.$x];
								}
								
							}
						}	
						 $tgl=substr($hiredate,8,2);
						  if(intval($tgl) <=15){
							  $tambah=0;
						  }else {
							  $tambah=1;
						  }
						  $NEW_HIRE=date("Y-m-d",mktime(0,0,0,substr($hiredate,5,2) + $tambah,1,substr($hiredate,0,4)));
						  // Masa kerja 1
						  $Compare=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2)-1,substr($datepicker,0,4)));
						  $New_Comp=date("Y-m-d",mktime(0,0,0,substr($Compare,5,2),substr($Compare,8,2),substr($Compare,0,4)+1));
				
						  if(strtotime($NEW_HIRE) > strtotime($Compare))$Compare=$New_Comp;
						  $Masa_Kerja=round((strtotime($Compare) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
						  $Tahun_kerja=round($Masa_Kerja / 12,2);
						  
						  // Masa Kerja2
						  $HIRE2=date("Y-m-d",mktime(0,0,0,substr($NEW_HIRE,5,2),1,substr($datepicker,0,4)));
						// echo $HIRE2." ".$New_Comp."</br>";
						  $Masa_Kerja2=round((strtotime($datepicker2) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
						  $Tahun_kerja2=round($Masa_Kerja2 / 12,2);
						  
						  $MAX=count($Arr_Value);
						  $annualeave=0;
						  for($y=1;$y<=count($Arr_Value);$y++){
							//echo $Tahun_kerja." masa ".$Masa_Kerja." limit ".$Arr_Limit1[$y]." - ".$Arr_Limit2[$y]." bulan ".$Bulan."</br>";
									
							 if($Tahun_kerja < $Arr_Limit1[1]){
								 if($Tahun_kerja2 <=$Arr_Limit1[1]){
									 $leave=round(($Masa_Kerja * $Arr_Value[1]) / 12,1) ;
									 $cek=strstr($leave,".");
									 if($cek){
										$pecah2=explode(".",$leave);
										if($pecah2[1] < 5){
											$nambah2=0;
										}else if($pecah2[1]==5){
											$nambah2=0.5;
										}else {
											$nambah2=1;
										}
										$leave=$pecah2[0] + $nambah2;
									} 
									$annualeave=$leave;
								 }else {
									 $annualeave=$Arr_Value[1];
								 }
								
								
								break; 
							 }else if($Tahun_kerja <=$Arr_Limit2[$y]){
								if($y < $MAX){
									$z=$y+1;
									if($Tahun_kerja2 > $Arr_Limit2[$y] && $Tahun_kerja2 <=$Arr_Limit2[$z]){
										$Bulan=round((strtotime($New_Comp) - strtotime($HIRE2)) / (60 * 60 * 24 * 30));
										
										$Bulan_Old=12 - $Bulan;
										$Leave1=round(($Bulan_Old * $Arr_Value[$y])/12,1);
										$find=strstr($Leave1,".");
										if($find){
											$pecah=explode(".",$Leave1);
											if($pecah[1] < 5){
												$nambah=0;
											}else if($pecah[1]==5){
												$nambah=0.5;
											}else {
												$nambah=1;
											}
											$Leave1=$pecah[0] + $nambah;
										}
										$Leave2=round(($Bulan * $Arr_Value[$z])/12,1);
										$find2=strstr($Leave2,".");
										if($find2){
											$pecah2=explode(".",$Leave2);
											if($pecah2[1] < 5){
												$nambah2=0;
											}else if($pecah2[1]==5){
												$nambah2=0.5;
											}else {
												$nambah2=1;
											}
											$Leave2=$pecah2[0] + $nambah2;
										}
										$annualeave=$Leave1 + $Leave2;
									}else {
										$annualeave=$Arr_Value[$y];
										
									}
								}else if($y==$MAX) {
									$annualeave=$Arr_Value[$y];
								}
								break; 
							 }
							  
						  }
						  $annual=$annualeave;
						//echo $Tahun_kerja." ".$Tahun_kerja2." empid ".$Employee." masa kerja ".$annualeave." limit 1".$Arr_Limit1[$y]." limit 2 ".$Arr_Limit2[$y]."  xxx </BR>";
						//exit;
						
						// data sisa cuti tahun lalu
						$Desc="";
						$qry_lalu="select * from `tbempleavetemp` where `empid`='$Employee' and 
						`datet`='$datepicker'";
						$pro_Lalu=sql_query($qry_lalu);
						while($dt_lalu=sql_fetch_array($pro_Lalu)){
							$Desc.=" Sisa Cuti Tahun Lalu : ".$dt_lalu['leavecredits'];
						}
						
						// Cek Yang mengalami hangus cuti
						$qry_burn="select * from `tbempleavetemp` where `empid`='$Employee' and 
						`datet`='$new_date'";
						$pro_burn=sql_query($qry_burn);
						while($dt_burn=sql_fetch_array($pro_burn)){
							if(!empty($Desc))$Desc.=",  ";
							$Desc.=" Jumlah Cuti Yang Hangus : ".$dt_burn['leavecredits'];
						}
						
						$Arr_Kolom=array(1=>"E","F","G","H","I","J","K","L","M","N","O","P");
						// DATA CUTI
						$Arr_Banding=array(1=>1,2,3,4,5,6,7,8,9,10,11,12);
						$Arr_Nilai=array(1=>"","","","","","","","","","","","");
						$TGL_CUTI=array();
						$BaruTgl=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2)-1,1,substr($datepicker,0,4)));
						$USE=0;
						$intleave=0;
						
						$qry_leave="select * from `tbaleavea` where `empid`='$Employee' 
						and (`datet` between '$BaruTgl' and '$datepicker2') and 
						`approved`='c' order by datet asc ";
						
						$proses_use=sql_query($qry_leave);
						while($dt_leave=sql_fetch_array($proses_use)){
							$find_leave=array_search($dt_leave['leaveid'],$ARR_Leave);
							if($find_leave){
								$base=$ARR_Base[$find_leave];
								if(strtolower($base)=='month'){
									$tgl_akhir=date("Y-m-d",mktime(0,0,0,substr($dt_leave['datet'],5,2) + $dt_leave['during'],substr($dt_leave['datet'],8,2),substr($dt_leave['datet'],0,4)));
									$beda=round((strtotime($tgl_akhir) - strtotime($dt_leave['datet'])) / ( 24 * 60 * 60) );
									
								}else {
									$beda=$dt_leave['during'];
								}
								
							
							
								$d=substr($dt_leave["datet"], 8, 2);
								$m=substr($dt_leave["datet"], 5, 2);
								$y=substr($dt_leave["datet"], 0, 4);
								if ($beda >0){
									if($beda=='0.5')$beda=1;
									for($i=1;$i<=$beda;$i++){
										$intleave++;
										$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d+($i-1), $y));	
													
										$TGL_CUTI[$intleave]=$dt;
									}
								}else{
									$intleave++;
									$dt=date("Y-m-d", mktime(0, 0, 0, $m, $d, $y));				
									$TGL_CUTI[$intleave]=$dt;
									
								}
							}
							
						}
						
						$leavemin=0;
						for($xx=1;$xx<=count($Arr_Banding);$xx++){
							$TGG=cal_days_in_month(CAL_GREGORIAN,$Arr_Banding[$xx],$tahun);	
							for($w=1;$w<=$TGG;$w++){
								$TGL_Cari=date("Y-m-d",mktime(0,0,0,$Arr_Banding[$xx],$w,$tahun));
								
								$TGL_Beda=date("Y-m-d",mktime(0,0,0,substr($TGL_Cari,5,2),substr($TGL_Cari,8,2)-$leavemin,substr($TGL_Cari,0,4)));
								//echo $TGL_Cari." masuk hari ".$hari." libur ".$ono_libur." leave .".$leavemin." tgl beda ".$TGL_Beda."</br>";
								$Golek=array_search($TGL_Beda,$TGL_CUTI);
								if($Golek){
									$ono_libur=array_search($TGL_Cari,$ARR_Libur);
									$hari=date("l",strtotime($TGL_Cari));
									if(strtolower($hari)=='saturday' || strtolower($hari)=='sunday' || $ono_libur >0){
										$leavemin =$leavemin + 1;
									}else {			
										
										if($TGL_Cari >= $TGL_Beda){
											$look=@array_search($TGL_Beda, $TGL_CUTI);
											if($look){
												$bulan=intval(substr($TGL_Cari,5,2));
												$ada=array_search($bulan,$Arr_Banding);
												if($ada){
													$USE++;
													$Arr_Nilai[$ada]+=1;
												}
											}
										}
								
									}
										
								}else {
									if($TGL_Cari >= $TGL_Beda){
										$look=@array_search($TGL_Beda, $TGL_CUTI);
										if($look){
											$bulan=intval(substr($TGL_Cari,5,2));
											$ada=array_search($bulan,$Arr_Banding);
											if($ada){
												$USE++;
												$Arr_Nilai[$ada]+=1;
											}
										}else {
											$leavemin=0;
										}
									}
								}
								
								
							}
						}
						//var_dump($TGL_CUTI);
						//exit;
						$Total_use=$USE;
						
						// jatah cuti
						$Jatah=$annual;
						
						$Leavecredits=$Jatah - $Total_use;
						
						
						$sheet->getStyle('A'.$mulai)->getNumberFormat()->setFormatCode('0000');
						$sheet->getStyle('A'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('A'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('A'.$mulai,$Employee);
						
						$sheet->getStyle('B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('B'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('B'.$mulai,$Employee_Name);
						
						$sheet->getStyle('C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('C'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('C'.$mulai,date("d F Y",strtotime($hiredate)));
						
						$sheet->getStyle('D'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('D'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('D'.$mulai,$Jatah);
						
						
						for($q=1;$q<=count($Arr_Kolom);$q++){
							$sheet->getStyle($Arr_Kolom[$q].$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
							$sheet->getStyle($Arr_Kolom[$q].$mulai)->applyFromArray($styleArray);
							$sheet->setCellValue($Arr_Kolom[$q].$mulai,$Arr_Nilai[$q]);
						}
						
						$sheet->getStyle('Q'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('Q'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('Q'.$mulai,$Total_use);
						
						$sheet->getStyle('R'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('R'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('R'.$mulai,$Leavecredits);
						
						$sheet->getStyle('S'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('S'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('S'.$mulai,$Desc);
					
						
					}
					$sheet=clone $sheet;
					$sheet->setTitle("tt");
					$count++;
					$objPHPExcel->addSheet($sheet,$count);
					
					
				}
	
				$objPHPExcel->removeSheetByIndex($count);
				$filename="Leave Detail Summary ".$tahun.".xls"; //just some random filename
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment;filename="'.$filename.'"');
				header('Cache-Control: max-age=0');
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType); 
				$objWriter->save('php://output'); 
				exit; 
					
				
			}
			
		}// end post preview
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	if(empty($tahun))$tahun=date("Y");
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Attendance -> Summary Leave Report</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Leave Detail Summary Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptaleavesumdetail.php?action=change" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
		  	echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$query="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$query="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($query);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      
      <tr>
        <td height="27"><strong>Leave Year</strong></td>
        <td><select name="tahun" id="tahun">
        <?php
        	$Sak_iki=date("Y")+1;
			for($y=2000;$y<=$Sak_iki;$y++){
				$ya=($y==$tahun)?"selected":"";
				echo"<option value=\"$y\" $ya>$y</option>";
				
			}
		
		?>
        </select></td>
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
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptaleavesumdetail.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>