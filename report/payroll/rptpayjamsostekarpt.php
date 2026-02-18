<?php	
	include "function_file/function_getsys.php";
	require ("function_file/function_crypt.php");	
	require_once ("report/fpdf16/fpdf.php");
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	list($idcompany, $companyname)=explode(",", $companyid);
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$username=getMyCookies("keico_username");
	
	$empid=getMyCookies("empidpay");
	$division=getMyCookies("divisionidpay");
	$dept=getMyCookies("deptidpay");
	$title=getMyCookies("titleidpay");
	$download=$_GET["download"];
	$from_month=sprintf("%02d", getMyCookies("monthpay"));
	$from_years=getMyCookies("yearspay");
	
	//cutof
	$datefr=$from_years."-".$from_month;
	$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	$arrmonth=array(1 => "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
	$mth=$arrmonth[$from_month - 0];
	
	setMyCookies("date_astekpay", $datefr);
	
	$rec_count_page=0;
	$max_count=45;
	$no=0;
	$grand_total_iuran=0;
	$query="select * from `tbtcompanya` where `companyid`='$idcompany'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	$namecompany=$row['companyname'];
		
	$LVL=array();
	$query="SELECT * FROM `tbpayleveltrka`";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$LEVEL=strtolower($r["leveltrk"]);
		
		for($i = 1; $i <= 50; $i++){
			if($r["desc" . $i] != ""){
				$LVL[$LEVEL]["component"][$i]=strtolower($r["desc" . $i]);
				$LVL[$LEVEL]["allowance"][$i]=strtolower(substr($r["starr"], $i, 1));
			}
		}
	}
	
	if($download=="yes"){					
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename=jamsostek_'.date("Ymd").'.xls');	
		
		$border="border: 1px solid #000;";
		$font="font-weight:bold;";
		$top="$border border-bottom:0; $font background:#CCCCCC;";
		$bottom="$border border-top:0; $font background:#CCCCCC;";
		
		echo "<link href='phprptcss/makerphp.css' type='text/css' media='screen' rel='stylesheet' />";
		echo "<table cellspacing=\"0\"><thead><tr>
			  <td style=\"$top\" align=\"center\">
				  No.
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Name
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Born Date
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  NPJ
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Basic Salary
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  JKK [0,89%]
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  JHT [3,7%]
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  JHT [2%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JKM [0,30%]
			  </td>
		  </tr>
		  <tr>
			  <td style=\"$bottom\" align=\"center\">
				  
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  
			  </td>			  
			  <td style=\"$bottom\" align=\"center\">
				  
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  {$mth}
			  </td>			  
			  <td style=\"$bottom\" align=\"center\">
				  (Rp)
			  </td>			  
			  <td style=\"$bottom\" align=\"center\">
				  (Rp)
			  </td>			  
			  <td style=\"$bottom\" align=\"center\">
				  (Rp)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp)
			  </td>
		  </tr>
		  </thead>
		  <tbody>";
	}else{			
		$pdf = new FPDF('P','mm', 'A4');
	}
	
	$SQL="SELECT a.*, b.`jamsostek` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
		 (a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2')";
		 
	if ($empid != '') $SQL.=" AND b.`empid`='$empid'";
	if ($companyid != '') $SQL.=" AND b.`companyid`='$companyid'";
	if ($division != '') $SQL.=" AND b.`divisionid`='$divisionid'";
	if ($dept != '') $SQL.=" AND b.`deptid`='$deptid'";
	if ($title != '') $SQL.=" AND b.`titleid`='$title'";
	
	$SQL.=" AND a.`processpay`='sly' ORDER BY b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC";
	$MYSQL=sql_query($SQL);
	while($ROW=sql_fetch_array($MYSQL)){
		$fee=0;
		$LEVEL=strtolower($ROW["leveltrk"]);
		
		for($i=1; $i <= 50; $i++){		
			$com=strtolower($ROW["desc" . $i]);
			if($com == "salary" || $com == "gaji" || $com == "basic salary" ||
			   $com == "base salary" || $com == "upah" || $com == "fee" || 
			   $com == "upah pokok") 
			   	$fee+=floatval(decrypt($ROW["amount" . $i]));
				
			
			if($com == "tunjangan tetap") 
			   	$fee+=floatval(decrypt($ROW["amount" . $i]));
		}
		
		$EMPID[$empid]["rapel_salary"]=floatval(decrypt($ROW['rapel_salary']));	
		$EMPID[$empid]["fee"]=$fee + $EMPID[$empid]["rapel_salary"];	
		$EMPID[$empid]["jkk"]=floatval($fee * (0.89 / 100));
		$EMPID[$empid]["jhtp"]=floatval($fee * (3.7 / 100));
		$EMPID[$empid]["jhttk"]=floatval($fee * (2 / 100));
		$EMPID[$empid]["jkm"]=floatval($fee * (0.3 / 100));
		
		$query="select `birthday` from `tbemppersinfa` where `empid`='".$ROW['empid']."'";
		$mysql2=sql_query($query);
		$r2=sql_fetch_array($mysql2);
		$date_born=$r2['birthday'];
		
		if($r2["birthday"] != "0000-00-00") :
			$BIRTHDAY=date("d M Y" , strtotime($r2["birthday"]));
		else:
			$BIRTHDAY="";
		endif;
	
		$name=$ROW["name"];
		$idjamsostek=$ROW["jamsostek"];
		$jamsostek="";
		for($i=1; $i <= strlen($idjamsostek); $i++){
			$jamsostek.=substr($idjamsostek, $i - 1, 1);	
			if($i % 4 == 0) $jamsostek.=" ";
		}
		
		$ttliuran=$EMPID[$empid]["jkk"] + $EMPID[$empid]["jkm"] + $EMPID[$empid]["jpk1"] + 
				  $EMPID[$empid]["jpk2"] + $EMPID[$empid]["jhttk"] + $EMPID[$empid]["jhtp"];
		$grand_total_iuran+=$ttliuran;
		
		$FEE+=$EMPID[$empid]["fee"];
		$JKK+=$EMPID[$empid]["jkk"];
		$JHT1+=$EMPID[$empid]["jhtp"];
		$JHT2+=$EMPID[$empid]["jhttk"];
		$JKM+=$EMPID[$empid]["jkm"];
		
		if($download=="yes"){
			if($EMPID[$empid]["fee"] > 0):
				$no++;
					
				if($no % 2 == 0) $color="background:#F5F5F5;"; else $color="background:#FFF;";
						
				$print.="<tr><td style=\"$color $border\">$no</td>
						 <td style=\"$color $border\">$name</td>
						 <td style=\"$color $border\"  align=\"right\">".$BIRTHDAY."</td>
						 <td style=\"$color $border\">$jamsostek</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["fee"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["jkk"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["jhtp"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["jhttk"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["jkm"]."</td>
						 </tr>";		
			endif;
		}else{		
			if($ttliuran > 0){										
				$rec_count_page++;
				$no++;		
				cetak();
			}
		}
	}
	
	if($download!="yes") akhir();
	
	if($download=="yes"){					
			echo $print;
			echo "<tr>
					<td style=\"$color $border\" colspan=\"4\"><strong>TOTAL</strong></td>
				  	<td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$FEE."</td>
				  	<td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$JKK."</td>
				  	<td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$JHT1."</td>
				  	<td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$JHT2."</td>
				  	<td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$JKM."</td>
				  </tr>
				  <tr>
					  <td></td>
					  <td></td>
					  <td></td>
					  <td>Pembayaran Finance</td>
					  <td align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$grand_total_iuran."</td>
				  </tr>
				  <tr>
				  	<td colspan=\"5\"></td>
				  </tr>
				  <tr>
					  <td></td>
					  <td></td>
					  <td></td>
					  <td>Hitungan GA</td>
					  <td align=\"right\"></td>
				  </tr>
				  <tr>
				  	<td colspan=\"5\"></td>
				  </tr>
				  <tr>
					  <td></td>
					  <td></td>
					  <td></td>
					  <td>Kelebihan Pembayaran</td>
					  <td align=\"right\"></td>
				  </tr>
				  <tr>
				  	<td colspan=\"5\"></td>
				  </tr>
				  <tr>
					  <td></td>
					  <td></td>
					  <td></td>
					  <td>Diakumulasikan</td>
					  <td align=\"right\"></td>
				  </tr>
				  </tbody>
				</table>";
	}else{
		$pdf->Output();
		$pdf->Close();
	}
	
	
	function cetak(){
		global $EMPID;
		global $ROW;
		global $BIRTHDAY;
		global $rec_count_page;
		global $max_count;
		global $ttliuran;
		global $pdf;
		global $empid;
		global $name;
		global $namecompany;
		global $datefr;
		global $no;
		global $count_records;
		global $grand_total_iuran;
		global $mth;
		global $jamsostek;
		
		//$w=335.3;
		$w=192;
		$pdf->SetLineWidth(0.25);
		if (intval($rec_count_page)==1){
			if (intval($rec_count_page)==$max_count){$rec_count_page=0;}
			$periode="";
			$periode=substr($datefr,5,2)+0;
			$periode=date('F', mktime(0,0,0,$periode,1));
			$periode.=" ".substr($datefr,0,4);
			$pdf->AddPage(); 
						
			// Title Page
			$imagedir="images/bpjs_ketenagakerjaan.jpg";
			$judul="RINCIAN IURAN TENAGA KERJA"; 	
			
			$pdf->SetFont('Arial','B','9');
			$pdf->Image($imagedir, 1, 3, 80, 34);
			/*$pdf->Cell(88, 7, "", 0, 0,'L');
			$pdf->Cell(100, 7, $judul, 0, 0,'R');
			$pdf->Ln();*/
			$pdf->Cell(88, 11, "", 0, 0,'L');
			$pdf->Cell(100, 11, $namecompany, 0, 0,'R');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			
			// Line Header
			$pdf->Cell($w,0.2,"",1,0,'L',true);
			$pdf->Ln();
			
			// Content
			$pdf->SetFont('Arial','','8');
			$pdf->Cell(0, 2, "", 0, 1,'L');
			$pdf->Cell(25, 5, "   Nomor NPP", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(33.5, 5, "", 0, 0,'L');
			$pdf->Cell(104.5, 5, "Bulan", 0, 0,'R');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(29, 5, $periode, 0, 0,'L');
			$pdf->Ln();
			$pdf->Ln();
			
			// List Content Header
			$pdf->Cell($w,0.13,"",1,0,'L',true);
			$pdf->Ln();			
			$pdf->SetFont('Arial','B','7');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(8, 4, "No", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(37, 4, "Nama", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(18.7, 4, "Tgl Lahir", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(22, 4, "NPJ", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "Salary", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "JKK [0,89%]", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "JHT [3,7%]", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "JHT [2%]", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "JKM [0,30%]", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();			
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(8, 4, "", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(37, 4, "", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(18.7, 4, "", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(22, 4, "", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, $mth, 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.13, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();
			$pdf->Cell($w,0.13,"",1,0,'L',true);
			$pdf->Ln();
		}
				
		$salary=number_format($EMPID[$empid]["salary"], 0, '.', ',');		
		$page= $max_count;
		$endpage=floor($count_records / ($no * $max_count));
		if ($page==0){$page=1;}
		if ($endpage==0){$endpage=1;}		
			
		// List Content Body
		$pdf->SetFont('Arial','','7');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(8, 4.5, $no, 0, 0,'L');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(37, 4.5, $name, 0, 0,'L');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(18.7, 4.5, $BIRTHDAY, 0, 0, 'L');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(22, 4.5, $jamsostek, 0, 0,'L');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 4.5, number_format(round($EMPID[$empid]["fee"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 4.5, number_format(round($EMPID[$empid]["jkk"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 4.5, number_format(round($EMPID[$empid]["jhtp"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 4.5, number_format(round($EMPID[$empid]["jhttk"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 4.5, number_format(round($EMPID[$empid]["jkm"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 4.5, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w,0.13,"",1,0,'L',true);
		$pdf->Ln();
		if (intval($rec_count_page)==$max_count || $no==$count_records){			
			$rec_count_page=0;
		}
	}
	
	function akhir(){
		global $grand_total_iuran;			
		global $FEE;
		global $JKK;
		global $JHT1;
		global $JHT2;
		global $JKM;
		global $pdf;
		
		$JAMSOSTEK=$JKK + $JHT1 + $JHT2 + $JKM;

		$w=192;
		$pdf->SetLineWidth(0.25);
		$pdf->Ln();
		$pdf->SetFont('Arial','B','7');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(86.09, 5, "TOTAL", 1, 0,'L');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, number_format(round($FEE, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, number_format(round($JKK, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, number_format(round($JHT1, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, number_format(round($JHT2, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, number_format(round($JKM, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w, 0.13,"", 1,0,'L',true);
		$pdf->Ln();
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->SetFont('Arial','B','7');
		$pdf->Cell(86.09, 5, "TOTAL JAMSOSTEK", 0, 0,'L');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(105.53, 5, number_format(round($JAMSOSTEK, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.13, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w, 0.13,"", 1,0,'L',true);
	}
?>