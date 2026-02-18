<?php
	
	include "function_file/function_connectdb2.php"; 
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$username=getMyCookies("keico_username");
	$grpreport=$_POST['grpreport'];
	$empid=str_replace("*", "", getMyCookies('empidpay'));
	$dept=str_replace("*", "", getMyCookies('deptidpay'));
	$title=str_replace("*", "", getMyCookies('titleidpay'));
	$download=$_GET["download"];
	$from_month=(strlen(getMyCookies('monthpay'))==1)?"0".getMyCookies('monthpay'):getMyCookies('monthpay');
	$from_years=getMyCookies('yearspay');
	$datefr=$from_years."-".$from_month;
	
	
	
	setMyCookies("date_astekpay", $datefr);
	
	$sql="";
	if (!empty($empid)) {
		if(!empty($sql)) $sql.=" AND "; 
		$sql.="`tbempinfa`.`empid`='$empid'";
	}
	
	if (!empty($dept)) {
		if(!empty($sql)) $sql.=" AND "; 
		$sql.="`tbempinfa`.`deptid`='$dept'";
	}
	
	if (!empty($title)) {
		if(!empty($sql)) $sql.=" AND "; 
		$sql.="`tbempinfa`.`titleid`='$title'";
	} 
	
	if (!empty($companyids)) {
		if(!empty($sql)) $sql.=" AND "; 
		$sql.="`tbempinfa`.`companyid`='$companyids'";
	} 
	$rec_count_page=0;
	$max_count=20;
	$no=0;
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	$namecompany=$row['companyname'];
	
	if($download=="yes"){
		
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment; filename=jamsostek_'.date("Ymd").'.xls');	
		
		$border="border: 1px solid #000;";
		$font="font-weight:bold;";
		$top="$border border-bottom:0; $font background:#CCCCCC;";
		$bottom="$border border-top:0; $font background:#CCCCCC;";
		
		echo "<link href='report/phprptcss/makerphp.css' type='text/css' media='screen' rel='stylesheet' />";
		echo "<table cellspacing=\"0\"><thead><tr>
			  <td style=\"$top\" align=\"center\">
				  No.
			  </td>
			  <td style=\"$top\" align=\"center\">
				  No. NIK
			  </td>
			  <td style=\"$top\" align=\"center\">
				  No. KPJ
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Name
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Kawin
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Born Date
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Salary
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JKK [0,89%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JKM [0,3%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JPK [3%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JPK [6%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JHT [3,7%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  JHT [2%]
			  </td>
			  <td style=\"$top\" align=\"center\">
				  Total
			  </td>
		  </tr>
		  <tr>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\">
				   
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">	
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
			  <td style=\"$bottom\" align=\"center\">
				  (Rp.)
			  </td>
		  </tr>
		  </thead><tbody>";
	}else{
		
		require_once ("report/fpdf16/fpdf.php");	
		//require_once ("report/fpdf16/fpdf.php");	
		$pdf = new FPDF('L','mm', 'A4');
		//$pdf = new FPDF('L','mm', 'A4');
	}

	if (empty($sql)){
		$SQL="SELECT * FROM `hr_emp`.`tbempinfa`".$sql;	
	}else{
		$SQL="SELECT * FROM `hr_emp`.`tbempinfa` where ".$sql;
	}
	
	$MYSQL=sql_query($SQL);
	while($ROW=sql_fetch_array($MYSQL)){
		$empid=$ROW["empid"];			
		$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
		//convert_query($query);
		$mysql1=sql_query($query);
		$dr=sql_fetch_array($mysql1);
		if($dr){
			$vslry=$dr['viewsalary'];
		}else{
			$vslry="u";
		}		
		
		$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` = `tbsecusernamea`.`grpdenyviewa` WHERE 
		`tbsecdenyviewa`.`empid`='$empid' AND `tbsecusernamea`.`username` = '$username' AND `tbsecusernamea`.`viewsalary`='c'";
		$query_sql="SELECT * FROM [hr_sec].[dbo].[tbsecdenyviewa] INNER JOIN [hr_sec].[dbo].[tbsecusernamea] ON [tbsecdenyviewa].[grpdenyviewa] = 
		[tbsecusernamea].[grpdenyviewa] WHERE [tbsecdenyviewa].[empid]='$empid' AND [tbsecusernamea].[username] = '$username' AND [tbsecusernamea].[viewsalary]='c'";
		
		
		//echo $query_sql;
		$mysql1=sql_query($query);
		$data=sql_fetch_array($mysql1);
		$num1=sql_num_rows($mysql1);
		if(strtolower($vslry) == "c"){ 
		  if($num1 > 0){ 
			  if(($data['empid']==$empid) && strtolower($username)<>"admin"){
				  $vslry="c"; 	
			  }else{
				  $vslry="u"; 
			  }
		  }else{
			  $vslry="c"; 
		  }
		}
		
		//baca groupnya			
		if (strtolower($username)=="admin")$viewgroup="c";
		if ($grpreport<>""){
			$str="select * from `hr_emp`.`tbempinfa` where empid='$r[empid]'";
			$mys=sql_query($str);
			$f=sql_fetch_array($mys);
			if (strtolower($f['grpreport'])==$username){
				$viewgroup="c";
			}else{
				$viewgroup="u";
			}
		}else{
			$viewgroup="c";
		}
		//if (($vslry=='c' || strtolower($username)=="everyone") && $viewgroup=="c"){	
			$query="SELECT * FROM `hr_pay`.`tbpayprocessa` WHERE `datetl` like '$datefr%' AND `empid`='$empid'";	
			//convert_query($query);					
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){	
				$query="SELECT * FROM `hr_pay`.`tbpayparama` WHERE `taxarea`='".$ROW["astekcalc"]."' and ";
				$query.="LEFT(`datefr`,7)<='$datefr' AND LEFT(`datetl`, 7)>='$datefr'";
				//convert_query($query);
				$mysql2=sql_query($query);
				$r2=sql_fetch_array($mysql2);
				if(strtolower($r2["jsostekbase"]) != "grade/level"){
					$EMPID[$empid]["salary"]=$r2["regminpay2"];
				}else{
					$query="SELECT * FROM `hr_atts`.`tbtgradea` WHERE `gradeid`='".$ROW["empgrade"]."'";						
					$mysql2=sql_query($query);
					$r2=sql_fetch_array($mysql2);
					$EMPID[$empid]["salary"]=$r2["gradea"];
				}
				
				$mysql2=sql_query("select * from `hr_emp`.`tbemppersinfa` where `empid`='".$r['empid']."'");
				$r2=sql_fetch_array($mysql2);
				$kawin=($r2)?substr($r2['maritalid'], 0, 1):"";
				$date_born=$r2['birthday'];
					
				if (strtolower(substr($kawin,0,1))==2){
					$EMPID[$empid]["kawin"]="Y";
				}else{
					$EMPID[$empid]["kawin"]="T";
				}
					
				$month=substr($date_born,5,2)+0;
				$month=date('F', mktime(0,0,0,$month,1));
				$day=substr($date_born,8,2);
				$year=substr($date_born,0,4);
				$EMPID[$empid]["dtborn"]=$day." ".$month." ".$year;
				$now=date("d")." ".date('F', mktime(0,0,0,date("m")+0,1))." ".date("Y");


				for ($i=1;$i<=35;$i++){
					if (!empty($r['desc'.$i])){
						if (strtolower("jkk")==strtolower(substr($r['desc'.$i],0,3))){
							$EMPID[$empid]["jkk"]+=floatval(decrypt($r['amount'.$i]));
							
						}
						if (strtolower("jkm")==strtolower(substr($r['desc'.$i],0,3))){
							$EMPID[$empid]["jkm"]+=floatval(decrypt($r['amount'.$i]));
						}
								
						if (strtolower("jpk [3%]")==strtolower(substr($r['desc'.$i],0,9))){
							$EMPID[$empid]["jpk1"]+=floatval(decrypt($r['amount'.$i]));
						}
								
						if (strtolower("jpk [6%]")==strtolower(substr($r['desc'.$i],0,9))){
							$EMPID[$empid]["jpk2"]+=floatval(decrypt($r['amount'.$i]));
						}
								
						if (strtolower("jht [2%]")==strtolower(substr($r['desc'.$i],0,8))){
							$EMPID[$empid]["jhttk"]+=floatval(decrypt($r['amount'.$i]));
						}
								
						if (strtolower("jht [3,7%]")==strtolower(substr($r['desc'.$i],0,10))){
							$EMPID[$empid]["jhtp"]+=floatval(decrypt($r['amount'.$i]));
						}
					}
				}	
			//}
			$name=$ROW["firstname"];
			//echo $name;exit;
			$name.=(!empty($ROW["midname"]))?" ".$ROW["midname"]:$ROW["midname"];
			$name.=(!empty($ROW["lastname"]))?" ".$ROW["lastname"]:$ROW["lastname"];
			
			$ttliuran=round($EMPID[$empid]["jkk"],2)+round($EMPID[$empid]["jkm"],2)+round($EMPID[$empid]["jpk1"],2)+round($EMPID[$empid]["jpk2"],2)+round($EMPID[$empid]["jhttk"],2)+round($EMPID[$empid]["jhtp"],2);
			
		
			if($download=="yes"){
				if($ttliuran > 0){
					$no++;
					
					if($no % 2 == 0) $color="background:#F5F5F5;"; else $color="background:#FFF;";
						
					$print.="<tr><td style=\"$color $border\">$no</td><td style=\"$color $border\">$empid</td>
							 <td style=\"$color $border\">".$ROW["taxid"]."</td><td style=\"$color $border\">$name</td>
							 <td style=\"$color $border\" align=\"center\">".$EMPID[$empid]["kawin"]."</td><td style=\"$color $border\">".
							 $EMPID[$empid]["dtborn"]."</td><td style=\"$color $border\">".$EMPID[$empid]["salary"]."</td>
							 <td style=\"$color $border\">".round($EMPID[$empid]["jkk"],2)."</td><td style=\"$color $border\">".
							 round($EMPID[$empid]["jkm"],2)."</td><td style=\"$color $border\">".round($EMPID[$empid]["jpk1"],2)."</td>
							 <td style=\"$color $border\">".round($EMPID[$empid]["jpk2"],2)."</td><td style=\"$color $border\">".
							 round($EMPID[$empid]["jhttk"],2)."</td><td style=\"$color $border\">".round($EMPID[$empid]["jhtp"],2)."</td>
							 <td style=\"$color $border\">$ttliuran</td></tr>";		
				}
			}else{
				if($ttliuran >= 0){										
					$rec_count_page++;
					$no++;
						
					cetak();
				}
			}
		}
	}
	
	if($download=="yes"){
	
			echo $print;
			echo "</tbody></table>";
	}else{
		
		$pdf->Output();
		$pdf->Close();
	}
	
	function cetak(){
		global $EMPID;
		global $ROW;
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
		$w=335.3;
		$pdf->SetLineWidth(0.25);
		
		if (intval($rec_count_page)==1){
			if (intval($rec_count_page)==$max_count){$rec_count_page=0;}
			$periode="";
			$periode=substr($datefr,5,2)+0;
			$periode=date('F', mktime(0,0,0,$periode,1));
			$periode.=" ".substr($datefr,0,4);
			$pdf->AddPage(); 
			$judul="RINCIAN IURAN TENAGA KERJA"; 	
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(205, 7, "", 0, 0,'L');
			$pdf->Cell(180, 7, $judul, 0, 0,'C');
			$pdf->Ln();
			$pdf->Cell(205, 6, "", 0, 0,'L');
			$pdf->Cell(180, 6, $namecompany, 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell($w,0.2,"",1,0,'L',true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0, 2, "", 0, 1,'L');
			$pdf->Cell(25, 5, "   Nomor NPP", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(173.5, 5, "", 0, 0,'L');
			$pdf->Cell(105.5, 5, "Bulan", 0, 0,'R');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(29, 5, $periode, 0, 0,'L');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();			
			$pdf->SetFont('Times','B','8');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(10, 4, "No", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "Nomor NIK", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(35, 4, "Nomor KPJ", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(42, 4, "Nama", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(10, 4, "Kawin", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(33, 4, "Tgl Lahir", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 4, "Upah Tenaga", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "Iuran JKK", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "Iuran JKM", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
 			$pdf->Cell(21, 4, "Iuran JPK 3%", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "Iuran JPK 6%", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 4, "Iuran JHT TK", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(24, 4, "Iuran JHT", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(29.2, 4, "Total Iuran", 0, 0,'C');
			$pdf->Cell(0.07, 4, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();			
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(10, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(35, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(42, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(10, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(33, 5, "", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(23, 5, "Kerja (Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(21, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(24, 5, "Perusahaan (Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Cell(29.2, 5, "(Rp.)", 0, 0,'C');
			$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
			$pdf->Ln();
			$pdf->Cell($w,0.1,"",1,0,'L',true);
			$pdf->Ln();
		}
				
		$salary=number_format($EMPID[$empid]["salary"], 0, '.', ',');
		/*$jkk=number_format($EMPID[$empid]["jkk"], 0, '.', ',');
		$jkm=number_format($EMPID[$empid]["jkm"], 0, '.', ',');
		$jpk1=number_format($EMPID[$empid]["jpk1"], 0, '.', ',');
		$jpk2=number_format($EMPID[$empid]["jpk2"], 0, '.', ',');
		$jhttk=number_format($EMPID[$empid]["jhttk"], 0, '.', ',');
		$jhtp=number_format($EMPID[$empid]["jhtp"], 0, '.', ',');
		$ttliuran=number_format($ttliuran, 0, '.', ',');*/
		
		$jkk=round($EMPID[$empid]["jkk"], 2);
		$jkm=round($EMPID[$empid]["jkm"], 2);
		$jpk1=round($EMPID[$empid]["jpk1"], 2);
		$jpk2=round($EMPID[$empid]["jpk2"], 2);
		$jhttk=round($EMPID[$empid]["jhttk"], 2);
		$jhtp=round($EMPID[$empid]["jhtp"], 2);
		$ttliuran=round($ttliuran, 2);
		$page= $max_count;
		$endpage=floor($count_records / ($no * $max_count));
		if ($page==0){$page=1;}
		if ($endpage==0){$endpage=1;}
		
		$pdf->SetFont('Times','','8');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(10, 5, $no, 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, $empid, 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(35, 5, $ROW["jamsostek"], 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(42, 5, $name, 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(10, 5, $EMPID[$empid]["kawin"], 0, 0,'C');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(33, 5, $EMPID[$empid]["dtborn"], 0, 0,'L');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(23, 5, $salary, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, $jkk, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, $jkm, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, $jpk1, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, $jpk2, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(21, 5, $jhttk, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(24, 5, $jhtp, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Cell(29.2, 5, $ttliuran, 0, 0,'R');
		$pdf->Cell(0.07, 5, "", 0, 0,'L',true); // Garis Table
		$pdf->Ln();
		$pdf->Cell($w,0.1,"",1,0,'L',true);
		$pdf->Ln();
		if (intval($rec_count_page)==$max_count || $no==$count_records){
			$rec_count_page=0;
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0, 5, "", 0, 1,'L');
			$pdf->Cell(5, 5, "[1]", 0, 0,'R');
			$pdf->Cell(25, 5, "JKM [0.3%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[2]", 0, 0,'R');
			$pdf->Cell(25, 5, "JKK [0.89%]", 0, 0,'L');
			$pdf->Cell(273, 5, "Print Date", 0, 0,'R');
			$pdf->Cell(3, 5, ":", 0, 0,'R');
			$pdf->Cell(15, 5, "$now", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[3]", 0, 0,'R');
			$pdf->Cell(25, 5, "JPK [3%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[4]", 0, 0,'R');
			$pdf->Cell(25, 5, "JPK [6%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[5]", 0, 0,'R');
			$pdf->Cell(25, 5, "JHT [2%]", 0, 0,'L');
			$pdf->Ln();
			$pdf->Cell(5, 5, "[6]", 0, 0,'R');
			$pdf->Cell(25, 5, "JHT [3.7%]", 0, 0,'L');
			$pdf->Ln();
		}
	}
?>