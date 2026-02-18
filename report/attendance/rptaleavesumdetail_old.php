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
		$findid=$_POST["findid"];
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
			set_time_limit(3600);
			$ARR_Leave=array();
			$int_leave=0;
			$QRY_LVL="select * from `tbtleavea` where `reduceleave`='1' order by leaveid asc";
			$EXEC_LVL=sql_query($QRY_LVL);
			while($Data_LVL=sql_fetch_array($EXEC_LVL)){
				$int_leave++;
				$ARR_Leave[$int_leave]=$Data_LVL['leaveid'].",".$Data_LVL['leavename'];
			}
			
			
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
				$SQL_WHERE.="`tbempinfa`.`resigndate` >'$datepicker2' and `tbempinfa`.`hiredate` < '$datepicker2' ";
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
				
				
				
			$bulan = array(1=>'D','E','F','G','H','I','J','K','L','M','N','O'); //array
			
			$arr_banding = array(1=>'1','2','3','4','5','6','7','8','9','10','11','12');
			$arr_hasil = array(1=>'','','','','','','','','','','','');
			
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
					for($Row=6;$Row<=400;$Row++){
						for($Col=0;$Col<=5;$Col++){
							$sheet->getStyleByColumnAndRow($Col, $Row)->applyFromArray($styleArray3);
							$sheet->setCellValueByColumnAndRow($Col, $Row,'');
						}
					}
					$mulai=6;
					$int_month=0;

					$sheet->getStyle('B2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('B2'," : ".$DPT_Name);
					$sheet->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('B3'," : ".date("d F Y",strtotime($datepicker))." - ".date("d F Y",strtotime($datepicker2)));
					$sheet->getStyle('E2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$sheet->setCellValue('E2'," : ".date("d F Y"));
					
					$Query_Infa="select * from `tbempinfa` where `deptid`='$DEPTID' and ".$SQL_WHERE." order by empid asc";
					$execute=sql_query($Query_Infa);
					while($ada_infa=sql_fetch_array($execute)){
						$mulai++;
						$Employee=$ada_infa['empid'];
						$Employee_Name=$ada_infa['firstname'];
						$Employee_Name.=(!empty($ada_infa['midname']))?" ".$ada_infa['midname']:"";
						$Employee_Name.=(!empty($ada_infa['lastname']))?" ".$ada_infa['lastname']:"";
						
						$hiredate=$ada_infa['hiredate'];
						//Arr Leavecredits
						$Arr_Limit1=array();
						$Arr_Limit2=array();
						$Arr_Value=array();
						$QRY_Leave="select * from `tbtleavecredits` where `grade`='$ada_infa[positionid]' and ('$datepicker' between `datefr` 
						and `datetl`) order by `datefr` limit 1 ";
						$QRY_Leave_sql="select * from `tbtleavecredits` where `grade`='$ada_infa[positionid]' and ('$datepicker' between `datefr` 
						and `datetl`) order by `datefr`";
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
						  if($tgl >=15){
							  $tambah=0;
						  }else {
							  $tambah=1;
						  }
						  $NEW_HIRE=date("Y-m-d",mktime(0,0,0,substr($hiredate,5,2) + $tambah,1,substr($hiredate,0,4)));
						  // Masa kerja 1
						  $Compare=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2)-1,substr($datepicker,0,4)));
						  if($NEW_HIRE > $Compare)$NEW_HIRE=$Compare;
						  $Masa_Kerja=round((strtotime($Compare) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
						  $Tahun_kerja=round($Masa_Kerja / 12,2);
						  
						  // Masa Kerja2
						  $HIRE2=date("Y-m-d",mktime(0,0,0,substr($NEW_HIRE,5,2),1,substr($datepicker,0,4)));
						 
						  $Masa_Kerja2=round((strtotime($datepicker2) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
						  $Tahun_kerja2=round($Masa_Kerja2 / 12,2);
						  
						  $MAX=count($Arr_Value);
						  $annualeave=0;
						  for($y=1;$y<=count($Arr_Value);$y++){
							 if($Tahun_kerja >= $Arr_Limit1[$y] && $Tahun_kerja <=$Arr_Limit2[$y]){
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
								}
								break; 
							 }else {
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
							 }
							  
						  }
						  $annual=$annualeave;
						
						// data sisa cuti tahun lalu
						$Desc="";
						$during = array();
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
						
						// DATA CUTI
						$USE=0;
						for($x=1;$x<=count($ARR_Leave);$x++){
							$qry_leave="select sum(during) as total from `tbaleavea` where `empid`='$Employee' 
							and (`datet` between '$datepicker' and '$datepicker2') and `leaveid`='$ARR_Leave[$x]' and 
							`approved`='c'";
							$proses_use=sql_query($qry_leave);
							while($dt_leave=sql_fetch_array($proses_use)){
								$USE+=$dt_leave['total'];
							}
							
						}
						//KODE CUTI
						$jumlah=array();
						$qry_leave_month="select * from `tbtleavea` where `reduceleave` = '1'";
						$cek_month = sql_query($qry_leave_month);
						$num=sql_num_rows($cek_month);
						echo $ada_month."<br>";
						while($ada_month = sql_fetch_array($cek_month)){
							$idcuti = $ada_month['leaveid'].",".$ada_month['leavename'];
							for($a=1;$a<=count($arr_banding);$a++){
								$pembangding=$tahun."-".sprintf("%02d",$a);
								$qry_cuti = "select SUM(`during`) as lama,datet,leaveid from `tbaleavea` where `leaveid` = '$idcuti' and 
								SUBSTRING(`tbaleavea`.`datet`, 1,7) = '$pembangding' and `empid` = '$Employee'";
//								echo $qry_cuti;
								$cek_cuti = sql_query($qry_cuti);
								$num_cuti = sql_num_rows($cek_cuti);
								$ada_cuti = sql_fetch_array($cek_cuti);
								$jumlah[$a]+=$ada_cuti['lama'];
								
								if($ada_cuti){
									echo "masuk ".$ada_cuti['leaveid']."<br>";exit;
									$x=0;
									for($b=0;$b<$jumlah[$a];$b++){
										$tglstart=$ada_cuti['leaveid']; //tgl mulai cuti
										$tgl=date("D",mktime(0,0,0,substr($tglstart,5,2)+$b,substr($tglstart,8,2),substr($tglstart,0,4)));
										
										//kalo nemuin hari libur maka di tambah
										if(strtolower($tgl)=='saturday' || strtolower($tgl)=='sunday'){
											$x++;
											$b-1;
										}
										
										// berikutnya cek apakah tgl tersebut masuk bulan berjalan
										$tglend=date("M",mktime(0,0,0,substr($tglstart,5,2)+$b+$x,substr($tglstart,8,2),substr($tglstart,0,4)));
										if($tglend<>date("M",$tglstart)){
											$jumlahcutinext++;
										}
									}
								}
								
								$sheet->getStyle($bulan[$a].$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
								$sheet->getStyle($bulan[$a].$mulai)->applyFromArray($styleArray);
								$sheet->setCellValue($bulan[$a].$mulai,$jumlah[$a]);
										
							}
						}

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
						$sheet->setCellValue('C'.$mulai,$Jatah);
						
						$sheet->getStyle('P'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('P'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('P'.$mulai,$Total_use);
						
						$sheet->getStyle('Q'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('Q'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('Q'.$mulai,$Leavecredits);
						
						$sheet->getStyle('R'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
						$sheet->getStyle('R'.$mulai)->applyFromArray($styleArray);
						$sheet->setCellValue('R'.$mulai,$Desc);
					
						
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
<form method="POST" action="<?php echo $uri; ?>?menu=rptaleavesumdetail.php&action=change" name="frmTAS">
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
<?php printListEmp("frmTAS");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>