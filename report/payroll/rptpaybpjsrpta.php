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
				  NPB
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  Basic Salary
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Company
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  Personal
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  Total
			  </td>			  
			  <td style=\"$top\" align=\"center\">
				  Description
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
			  <td style=\"$bottom\" align=\"center\">
				  
			  </td>
		  </tr>
		  </thead><tbody>";
	}else{			
		$pdf = new FPDF('P','mm', 'A4');
	}
	
	$FEE=0;
	
	$SQL="SELECT a.*, b.`bpjs` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
		 (a.`datefr`='$datepicker' AND a.`datetl`='$datepicker2')";
		 
	if ($empid != '') $SQL.=" AND b.`empid`='$empid'";
	if ($companyid != '') $SQL.=" AND b.`companyid`='$companyid'";
	if ($division != '') $SQL.=" AND b.`divisionid`='$divisionid'";
	if ($dept != '') $SQL.=" AND b.`deptid`='$deptid'";
	if ($title != '') $SQL.=" AND b.`titleid`='$title'";
	
	$SQL.=" AND a.`processpay`='sly' ORDER BY b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC";
	$MYSQL=sql_query($SQL);
	
	while($ROW=sql_fetch_array($MYSQL)){
		$basic=0;
		$empid=$ROW["empid"];
		
		$c=0;
		for($i=1; $i <= 50; $i++){		
			$DESC=strtolower($ROW["desc" . $i]);
			
			if($DESC == "salary" || $DESC == "gaji" || $DESC == "basic salary" ||
			   $DESC == "base salary" || $DESC == "upah" || $DESC == "fee" || 
			   $DESC == "upah pokok") 
			   	$basic+=floatval(decrypt($ROW["amount" . $i]));
			
			if($DESC == "tunjangan tetap") 
			   	$basic+=floatval(decrypt($ROW["amount" . $i]));
			
			if(stristr($DESC, "bpjs kesehatan") != ""){
				$b=str_replace("bpjs kesehatan ", "", strtolower($DESC));
				
				$prcnt=round(floatval(str_replace(array("%", "[", "]", ","), array("", "", "", "."), $b)));
				
				if($prcnt > 1){
					$EMPID[$empid]["COMP"]=floatval(decrypt($ROW['amount' . $i]));
				}else{
					$EMPID[$empid]["PERS"]=floatval(decrypt($ROW['amount' . $i]));
				}
				
				$c++;
			}
			
			if($c == 2) break;	
		}
		
		$EMPID[$empid]["fee"]=$basic;
		
		$EMPID[$empid]["TOTAL"]=$EMPID[$empid]["COMP"] + $EMPID[$empid]["PERS"];
			
		$bpjs=$ROW["bpjs"];
		$plan=$ROW["bpjs_plan"];
		$name=$ROW["name"];
		
		$ttliuran=$EMPID[$empid]["COMP"] + $EMPID[$empid]["PERS"];
		$grand_total_iuran+=$ttliuran;
		
		$COMP+=$EMPID[$empid]["COMP"];
		$PERS+=$EMPID[$empid]["PERS"];
		$TOTAL+=$EMPID[$empid]["TOTAL"];
		
		if($download=="yes"){
			if($ttliuran > 0):
				$no++;
				$FEE+=$EMPID[$empid]["fee"];
					
				if($no % 2 == 0) $color="background:#F5F5F5;"; else $color="background:#FFF;";
						
				$print.="<tr><td style=\"$color $border\">$no</td>
						 <td style=\"$color $border\">$name</td>
						 <td style=\"$color $border $fn\">$bpjs</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["fee"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["COMP"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["PERS"]."</td>
						 <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$EMPID[$empid]["TOTAL"]."</td>
						 <td style=\"$border\" align=\"left\">".$plan."</td>
						 </tr>";				
			endif;
		}else{		
			if($ttliuran > 0){										
				$rec_count_page++;
				$no++;		
				$FEE+=$EMPID[$empid]["fee"];
				cetak();
			}
		}
	}
	
	if($download!="yes") akhir();
	
	if($download=="yes"){					
			echo $print;
			echo "<tr><td style=\"$color $border\" colspan=\"3\"><strong>TOTAL</strong></td>
				  <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$FEE."</td>
				  <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$COMP."</td>
				  <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$PERS."</td>
				  <td style=\"$color $border\" align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$TOTAL."</td>
				  <td style=\"background: #E0E0E0; $border\"></td>
				  </tr>";
			echo "</tbody></table><br /><table cellpadding=\"0\" cellspacing=\"0\" border=\"0\">
				  <tr>
				  <td align=\"right\" colspan=\"5\">Pembayaran Finance</td>
				  <td align=\"right\" style=\"mso-number-format:\#\,\#\#0;\">".$grand_total_iuran."</td>
				  </tr>
				  <tr>
				  <td colspan=\"6\"></td>
				  </tr>
				  <tr>
				  <td align=\"right\" colspan=\"5\">Hitungan GA</td>
				  <td align=\"right\"></td>
				  </tr>
				  <tr>
				  <td colspan=\"5\"></td>
				  </tr>
				  <tr>
				  <td align=\"right\" colspan=\"5\">Kelebihan Pembayaran</td>
				  <td align=\"right\"></td>
				  </tr>
				  <tr>
				  <td align=\"right\" colspan=\"5\"></td>
				  </tr>
				  <tr>
				  <td align=\"right\" colspan=\"5\">Diakumulasikan</td>
				  <td></td>
				  </tr></table>";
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
		global $bpjs;
		global $namecompany;
		global $datefr;
		global $no;
		global $count_records;
		global $grand_total_iuran;
		global $mth;
		global $plan;
		global $FEE;
		
		//$w=335.3;
		$w=190.9;
		$pdf->SetLineWidth(0.25);
		if (intval($rec_count_page)==1){
			if (intval($rec_count_page)==$max_count){$rec_count_page=0;}
			$periode="";
			$periode=substr($datefr,5,2)+0;
			$periode=date('F', mktime(0,0,0,$periode,1));
			$periode.=" ".substr($datefr,0,4);
			$pdf->AddPage(); 
						
			// Title Page
			$imagedir="images/bpjs_kesehatan.jpg";
			$judul=""; 	
			
			$pdf->SetFont('Arial','B','9');
			$pdf->Image($imagedir, 10, 10, 80, 18);
			/*$pdf->Cell(88, 7, "", 0, 0,'L');
			$pdf->Cell(100, 7, $judul, 0, 0,'R');
			$pdf->Ln();*/
			$pdf->Cell(88, 11, "", 0, 0,'L');
			$pdf->Cell(100, 11, $namecompany, 0, 0,'R');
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
			
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();			
			
			$pdf->SetFont('Times','B','8');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(8, 4, "No", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(47, 4, "Nama", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(33, 4, "NPB", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(22.3, 4, "Basic Salary", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "Company", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "Personal", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "Total", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "Description", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();			
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(8, 4, "", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(47, 4, "", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(33, 4, "", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(22.3, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "(Rp)", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(20, 4, "", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
		}
				
		$salary=number_format($EMPID[$empid]["salary"], 0, '.', ',');
		
		$page= $max_count;
		$endpage=floor($count_records / ($no * $max_count));
		if ($page==0){$page=1;}
		if ($endpage==0){$endpage=1;}
		
		$pdf->SetFont('Times','','8');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(8, 4, $no, 0, 0,'L');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(47, 4, $name, 0, 0,'L');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(33, 4, $bpjs, 0, 0,'L');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(22.3, 4, number_format(round($EMPID[$empid]["fee"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($EMPID[$empid]["COMP"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($EMPID[$empid]["PERS"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($EMPID[$empid]["TOTAL"], 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, $plan, 0, 0, 'C');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		if (intval($rec_count_page)==$max_count || $no==$count_records){			
			$rec_count_page=0;
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0, 5, "", 0, 1,'L');
			$pdf->Cell(5, 5, "[1]", 0, 0,'R');
			$pdf->Cell(25, 5, "Company", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[2]", 0, 0,'R');
			$pdf->Cell(25, 5, "Personal", 0, 0,'L');
			$pdf->Cell(273, 5, "Print Date", 0, 0,'R');
			$pdf->Cell(3, 5, ":", 0, 0,'R');
			$pdf->Cell(15, 5, "$now", 0, 0,'L');
			$pdf->Ln();
		}
	}
	
	function akhir(){
		global $grand_total_iuran;			
		global $FEE;
		global $COMP;
		global $PERS;
		global $TOTAL;
		global $pdf;
		
		$JAMSOSTEK=$COMP + $PERS;

		$w=190.9;
		$pdf->SetLineWidth(0.25);
		$pdf->Ln();
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->SetFont('Times','B','8');
		$pdf->Cell(88.16, 4, "TOTAL", 0, 0,'L');
		$pdf->SetFont('Times','','8');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(22.3, 4, number_format(round($FEE, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($COMP, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($PERS, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(20, 4, number_format(round($TOTAL, 2),0,'.',','), 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		
		$pdf->SetFillColor(255, 0, 0);
		$pdf->Cell(20, 4, "", 0, 0,'R');
		$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w, 0.1,"", 1,0,'L',true);
	}
?>