<?php
	//include "../function_file/function_getsys.php";
	require ("../function_file/function_crypt.php");
	require ("../function_file/function_terbilang.php");	
	require "../function_file/function_cookies.php";
	require_once "../PHPExcel/Classes/PHPExcel/IOFactory.php";
	//getSystem();
//	echo "masuk";
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_tas", $koneksi);
	
	
	
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=@mysql_query($query);
	$row=@mysql_fetch_array($exe);
	if(!$row){
		$query="select * from `hr_atts`.`tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
	}
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,Top Level'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	
	$g=0;
	$int=0;
	$company=$r['companyname'];
	$datefr=getMyCookies("datefrday");
	$datetl=getMyCookies("datetlday");
	$username=getMyCookies("keico_username");
	$QRY=getMyCookies("query");
	
	//echo $QRY;
			
			set_time_limit(3600);
			//include PHPExcel library
			
							
			$fileType = 'Excel5';
			$fileName = '../example/custody form.xls';
			 
			//load Excel template file
			$objReader = PHPExcel_IOFactory::createReader($fileType);
			$objPHPExcel = $objReader->load($fileName);
			
	$bottom = array(
      'font' => array(
        'name' => 'Arial',
        'size' => '8',
      ),
      'borders' => array(
        'left' => array(
          'style' => PHPExcel_Style_Border::BORDER_NONE,
        ),
        'right' => array(
          'style' => PHPExcel_Style_Border::BORDER_NONE,
        ),
        'bottom' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN,
        ), 
      ),
      'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
          'argb' => 'FFFFFFFF',
        ),
      ),
    );
	$font = array(
		  'font' => array(
			'name' => 'Times',
			'size' => '12',
		  ),
	  );

	$fontaddress = array(
		  'font' => array(
			'name' => 'Times',
			'size' => '10',
		  ),
	  );
			$styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => 'FF000000'),),),);
									
			$styleArray1 =  array( 'diagonal' => array('style' => PHPExcel_Style_Border::BORDER_THICK,'color' => array('argb' => 'FF000000'),),'diagonaldirection'=>
			PHPExcel_Style_Borders::DIAGONAL_BOTH);
									
			$styleArray2 = array('borders' => array('outline' => array('style' => PHPExcel_Style_Border::BORDER_THICK,'color' => array('argb' => 'FF000000'),),),);
			$styleArray4 = array('borders' => array('outline' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => 'FF000000'),),),);
			$styleArray5 = array('borders' => array('outline' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => 'FFFFFFFFF'),),),);
									
			$styleArray3 =  array( 'diagonal' => array('style' => PHPExcel_Style_Border::BORDER_THICK,'color' => array('argb' => 'FF000000'),),'diagonaldirection'=>
			PHPExcel_Style_Borders::DIAGONAL_UP);			
		
			$int=0;
			$Query="select * from `hr_equip`.`tbeqneedemp` inner join `hr_emp`.`tbempinfa` on `hr_emp`.`tbempinfa`.`empid` = `hr_equip`.`tbeqneedemp`.`empid` where ".$QRY." 
			order by tbempinfa.divisionid asc,tbempinfa.deptid asc ";
			//echo $Query;exit;
			$mysql=@mysql_query($Query);
			$num=@mysql_num_rows($mysql);
			if(intval($num) <= 0){
				echo "<b>No Record's found !!</b>";
			}else{

			$mulai=15;
			$count=0;
			while($r=@mysql_fetch_array($mysql)){
				
				$int++;
				$empid[$int]=$r['empid'];
				$Arr_NO[$int]= "No : ".$r['no'];
				$Arr_OUT[$int]=$r['out'];
				$cust = explode(",", $r['custodyid']);
				$Arr_CUSTODY[$int]=$cust[1];
				
				$NEED=array();
				$find=strstr($r['needemp'],"/");
				
				if($find){
					$NEED = explode("/", $r['needemp']);
					$Arr_NEED[$int]=$NEED;
				}else {
					$TXT=$r['needemp'];
					if(strtolower($Arr_CUSTODY[$int])=="advance"){
						$TXT.=" ".$Arr_OUT[$int];
					}
					$NEED[0]=$TXT;
					$Arr_NEED[$int]=$NEED;
					//echo $Arr_OUT[$int];
					
				}
				
				
				//$Arr_DESCR[$int]=$r['needemp'];
				
	
				$dept[$int] = explode(",", $r['deptid']);
				$Arr_DEPT[$int]=$dept[$int][1];
				
				$Arr_TAHUN[$int]=substr($r['date'], 0,4);
/*				if(strtolower($Arr_CUSTODY[$int])=="advance"){
					for($int2=0;$int2<count($Arr_NEED[$int]);$int2++){
						$Arr_NEED[$int][$int2]=$Arr_NEED[$int][$int2]." ".$Arr_OUT[$int];
					}
				}
*/				
				$TYPE_CUSTODY[$int] = "Custody"." ".$Arr_CUSTODY[$int]."/".$Arr_DEPT[$int]."/".$Arr_TAHUN[$int];
				
				$Arr_NAME[$int]=$r['firstname'];	
				$Arr_NAME[$int].=(!empty($r['midname']))?" ".$r['midname']:"";
				$Arr_NAME[$int].=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
				
				$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `titleid` LIKE '%President Director%'";
				$pro=@mysql_query($Qry_Infa);
				while($DAPAT=@mysql_fetch_array($pro)){
					
						$Arr_APPROVED[$int]=$DAPAT['firstname'];	
						$Arr_APPROVED[$int].=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
						$Arr_APPROVED[$int].=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
						$TITLEID = explode(",", $DAPAT['titleid']);
						$Arr_APPROVED_TITTLE[$int]=$TITLEID[1];
				}
	
				$Qry_Mengetahui="select * from `hr_emp`.`tbempinfa` where `divisionid` LIKE '%Financial%' and `titleid` LIKE '%Director%'";
				$pro_Mengetahui=@mysql_query($Qry_Mengetahui);
				while($DAPAT_Mengetahui=@mysql_fetch_array($pro_Mengetahui)){
					
						$Arr_Mengetahui[$int]=$DAPAT_Mengetahui['firstname'];	
						$Arr_Mengetahui[$int].=(!empty($DAPAT_Mengetahui['midname']))?" ".$DAPAT_Mengetahui['midname']:"";
						$Arr_Mengetahui[$int].=(!empty($DAPAT_Mengetahui['lastname']))?" ".$DAPAT_Mengetahui['lastname']:"";
				}
	
				$Qry_DESCR="select * from `hr_equip`.`tbeqformat`";
				$pro_DESCR=@mysql_query($Qry_DESCR);
				while($DAPAT_DESCR=@mysql_fetch_array($pro_DESCR)){
					$DESCR1[$int] = $DAPAT_DESCR['descr1'];
					$DESCR2[$int] = $DAPAT_DESCR['descr2'];
					$DESCR3[$int] = $DAPAT_DESCR['descr3'];
					$DESCR4[$int] = $DAPAT_DESCR['descr4'];
				}
	
	
				$Qry_cust = "SELECT * FROM `hr_equip`.`tbeqcustodytype` where `id` = '$cust[0]'";
				$pro_cust = @mysql_query($Qry_cust);
				while($DAPAT_cust=@mysql_fetch_array($pro_cust)){
					$DESCR_cust[$int] = $DAPAT_cust['Desc'];
					
				}
				
			}
			//var_dump($Arr_NEED);
			for($x=1;$x<=count($empid);$x++){							
				$sheet = $objPHPExcel->getSheet($count);
				$sheet->setTitle($empid[$x]."_".$count);
				
				$underline = array( 'font' => array( 'bold' => true, 'underline' => true),);
				$underlineno = array( 'font' => array( 'bold' => false, 'underline' => false),);

				
				$Kolom=$sheet->getHighestColumn();
				$Baris=$sheet->getHighestRow(); 
				for($Row=10;$Row<=100;$Row++){
					for($Col=0;$Col<=15;$Col++){
						$new=$Col+1;
						/*$KolomName=PHPExcel_Cell::stringFromColumnIndex($Col);
						$KolomName2=PHPExcel_Cell::stringFromColumnIndex($new);*/
						$sheet->getStyleByColumnAndRow($Col, $Row)->applyFromArray($styleArray5);
						$sheet->getRowDimension($Row)->setRowHeight(false);
						$sheet->setCellValueByColumnAndRow($Col, $Row,'');
						$sheet->getStyle($Col, $Row)->applyFromArray($underlineno);
						/*$sheet->unmergeCells($KolomName.$Row.":".$KolomName2.$Row);*/
						
					}
				}

				$sheet->mergeCells('C10:H10');
				$objPHPExcel->getActiveSheet()->getStyle('B10')->getAlignment()->setWrapText(true);
				$sheet->getStyle('C10:H10')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$sheet->setCellValue('C10', "COMPANY ASSETS CUSTODY FORM");
				$objPHPExcel->getActiveSheet()->getStyle('C10')->applyFromArray($underline);


				$sheet->setCellValue('G6', "  ".$TYPE_CUSTODY[$x]);
				$sheet->setCellValue('G7', "  ".$Arr_NO[$x]);
				$sheet->getStyle('G6'.':J7')->applyFromArray($styleArray4);	
				$sheet->mergeCells('B12:J12');
				$objPHPExcel->setActiveSheetIndex($count)->getRowDimension(12)->setRowHeight(50);
				$objPHPExcel->getActiveSheet()->getStyle('B12')->getAlignment()->setWrapText(true);
				$sheet->setCellValue('B12', $DESCR1[$x]);
				
				$sheet->mergeCells('B14:J14');
				$objPHPExcel->setActiveSheetIndex($count)->getRowDimension(14)->setRowHeight(15);
				$objPHPExcel->getActiveSheet()->getStyle('B14')->getAlignment()->setWrapText(true);
				$sheet->setCellValue('B14', $DESCR2[$x]);


				$sheet->mergeCells('B16:J16');
				$objPHPExcel->getActiveSheet()->getStyle('B16')->getAlignment()->setWrapText(true);
				$objPHPExcel->getActiveSheet()->getStyle('B16')->applyFromArray($underline);
				$sheet->setCellValue('B16', $DESCR3[$x]);
				$mulai=17;
				for($n=0;$n<count($Arr_NEED[$x]);$n++){
					$mulai++;
					$sheet->setCellValue('B'.$mulai, '         -');
					$sheet->setCellValue('C'.$mulai, $Arr_NEED[$x][$n]);
					
	//				echo $Arr_CUSTODY[$x]."<br>";
//					var_dump($Arr_NEED[$x]);
					
				}
//				echo $Arr_CUSTODY[$x];
//				echo $Arr_NEED[$x];
				//var_dump($Arr_NEED[$x]);

				$nn=$mulai + 2;
				//$sheet->mergeCells('B'.$nn.':J'.$nn);
				//$objPHPExcel->getActiveSheet()->getStyle('B'.$nn)->getAlignment()->setWrapText(true);
				$sheet->setCellValue('B'.$nn, "-  ".$DESCR4[$x]);

				$nn2 = $nn + 3;
				//$sheet->mergeCells('B'.$nn2.':C'.$nn2);
				$sheet->setCellValue('B'.$nn2, "Approved by :");
				//$sheet->mergeCells('H'.$nn2.':I'.$nn2);
				$sheet->setCellValue('H'.$nn2, "Received by ,");
				
				$nn3 = $nn2 + 3;
				$sheet->mergeCells('B'.$nn3.':C'.$nn3);
				$sheet->setCellValue('B'.$nn3, $Arr_APPROVED[$x]);
				//$sheet->mergeCells('E'.$nn3.':G'.$nn3);
				$sheet->setCellValue('E'.$nn3, $Arr_Mengetahui[$x]);
				//$sheet->mergeCells('H'.$nn3.':I'.$nn3);
				$sheet->setCellValue('H'.$nn3, $Arr_NAME[$x]);

				$nn4 = $nn3 + 1;
				//$sheet->mergeCells('B'.$nn4.':C'.$nn4);
				$sheet->setCellValue('B'.$nn4, $Arr_APPROVED_TITTLE[$x]);
				//$sheet->mergeCells('E'.$nn4.':G'.$nn4);
				$sheet->setCellValue('E'.$nn4, "Financial Controler");

				
				$nn5 = $nn4 + 1;
				//$sheet->mergeCells('B'.$nn5.':C'.$nn5);
				$sheet->setCellValue('B'.$nn5, "Dated : ");
				//$sheet->mergeCells('E'.$nn5.':G'.$nn5);
				$sheet->setCellValue('E'.$nn5, "Dated : ");
				//$sheet->mergeCells('H'.$nn5.':I'.$nn5);
				$sheet->setCellValue('H'.$nn5, "Dated : ");

				$nn6 = $nn4 + 2;
				$sheet->mergeCells('B'.$nn6.':J'.$nn6);
				$sheet->setCellValue('B'.$nn6, $DESCR_cust[$x]);
				$sheet->getStyle('B'.$nn6.':J'.$nn6)->applyFromArray($styleArray4);	
				$objPHPExcel->getActiveSheet()->getStyle('B'.$nn6)->getAlignment()->setWrapText(true);
				$a=0;
				$panjangteks = strlen($DESCR_cust[$x]);
				$bagi = round($panjangteks/70)+1;
				if(strlen($DESCR_cust[$x]) >=70){					
					//echo $bagi."<br>";
					//echo "masuk";exit;
					for($b=1;$b<=$bagi;$b++){
						$objPHPExcel->setActiveSheetIndex($count)->getRowDimension($nn6)->setRowHeight($a);
						$a = $a + 16;
					}
				}
//				exit;
				$nn7 = $nn6 + 1;
				//$sheet->mergeCells('B'.$nn7.':J'.$nn7);
				$sheet->getStyle('B'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('C'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('D'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('E'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('F'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('G'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('H'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('I'.$nn7)->applyFromArray($bottom);
				$sheet->getStyle('J'.$nn7)->applyFromArray($bottom);

				$nn8 = $nn7 + 1;
				$sheet->mergeCells('B'.$nn8.':J'.$nn8);
				$sheet->setCellValue('B'.$nn8, "ASSETS RETURNED TO THE COMPANY");
				$sheet->getStyle('B'.$nn8.':J'.$nn8)->applyFromArray($underline);	

				$nn9 = $nn8 + 1;
				$sheet->setCellValue('B'.$nn9, "Signed :");
				$sheet->setCellValue('H'.$nn9, "Dated :");

				$nn10 = $nn9 + 1;
				$sheet->mergeCells('C'.$nn10.':E'.$nn10);
				$sheet->setCellValue('B'.$nn10, "c.c    :");
				$sheet->setCellValue('C'.$nn10, "Original to HRD Department");
				$nn11 = $nn10 + 1;
				$sheet->setCellValue('C'.$nn11, "Copy to Accounting");

				$nn12 = $nn11 + 4;
				$sheet->setCellValue('B'.$nn12, "PPLi Address : Jl. Raya Narogong - Desa Nambo PO Box 18-Cileungsi, Bogor 16820 - Indonesia Tel : (62-21) 867-4042 (Hunting) 867-3333 (Customer Services) Fax : (62-21) 867-4043 Website : /www.wmi-indonesia.com E-mail:info@wmi-indonesia.com");
				$objPHPExcel->getActiveSheet()->getStyle('B'.$nn12)->getAlignment()->setWrapText(true);
				$objPHPExcel->setActiveSheetIndex($count)->getRowDimension($nn12)->setRowHeight(50);

				$sheet->getStyle('B'.$nn12.':J'.$nn12)->applyFromArray($fontaddress);	
				$objPHPExcel->getActiveSheet()->mergeCells('B'.$nn12.':J'.$nn12);
				$sheet->getStyle('B'.$nn12.':J'.$nn12)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				
				$sheet->getStyle('A1:J'.$nn11)->applyFromArray($font);	
				$sheet= clone $sheet;
				$sheet->setTitle("");
				$count++;
				$objPHPExcel->addSheet($sheet,$count);
				$sheet->unmergeCells('B'.$nn6.':J'.$nn6);
				$sheet->unmergeCells('B'.$nn12.':J'.$nn12);
				$sheet->unmergeCells('C'.$nn10.':E'.$nn10);
				$sheet->getStyle('B'.$nn8.':J'.$nn8)->applyFromArray($underlineno);
				$sheet->unmergeCells('B'.$nn8.':J'.$nn8);
				$sheet->unmergeCells('B'.$nn3.':C'.$nn3);
				
			}//exit while			
				$objPHPExcel->removeSheetByIndex($count);
		}


			//prepare download\
			$filename='Custody Form.xls'; //just some random filename
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="'.$filename.'"');
			header('Cache-Control: max-age=0');
			
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
			$objWriter->save('php://output');  //send it to user, of course you can save it to disk also!

	
	if(empty($norequest)){$norequest="*";$topic="*";} 
	if(empty($empid)){$empid="*";$name="*";} 
?>
<html>
<head>
<title>Training -> Request Report</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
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
			alert('Cek date....'); 
			return false;
		}
		
		
	}

	
</script>

</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Training Request Report</span></p>
<form method="POST" action="rpttratna.php?action=change" runat="server" name="frmTRA">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Report</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" valign="top"><strong>Company</strong></td>
        <td width="713">
        <select name="companyid" id="companyid" onChange="submit()">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				
				$companys=$data['companyid'].','.$data['companyname'];
				$ya = $companyid==$companys?"selected":"";
				echo "<option value='$companys' $ya> $companys</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="submit()">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdivisiona` where branchfrid = '$_POST[companyid]'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya = $divisionid==$divs?"selected":"";
//				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> $divs</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid">
        <option value="">*</option>
        <?php 
		$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where branchfrid = '$_POST[divisionid]'";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$depts=$data['deptid'].','.$data['deptname'];
			$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
			echo "<option value='$depts' $ya> $depts</option>";
		} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">&nbsp;&nbsp;&nbsp; <strong>To</strong> &nbsp;&nbsp;&nbsp;
            <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
            <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"><span style="color:#F00000;font-weight:bold">&nbsp;</span></td>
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" value="  View Report  " />
        <input type="button" name="clear" id="clear" value="   clear   " onClick="frmTRA.action='rpttratna.php';frmTRA.submit();">
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Require
        </span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>