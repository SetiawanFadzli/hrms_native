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
	
	/*$datepicker1=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));*/
	
	
	$csv_output="";		
	$where="";
	
	if ($rectification == "") $rectification=0;//pembetulan
	
	$where=" YEAR(a.`datetl`)='$from_years' AND a.`processpay`='sly'";
	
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
			
	
	// $filename = "Bp1721A1_Yearly_" . $from_years;
	$filename = "1721_bp_A1";
	
	/*$csv_output="Masa Pajak" . $comma . "Tahun Pajak" . $comma . "Pembetulan" . $comma . "NPWP" . $comma . "Nama" . 
				$comma . "Kode Pajak" . $comma . "Jumlah Bruto" . $comma . "Jumlah PPh" . $comma . "Kode Negara\r\n";*/	
	$csv_output="Masa Pajak" . $comma . "Tahun Pajak" . $comma . "Pembetulan" . $comma . "Nomor Bukti Potong" . $comma . "Masa Perolehan Awal" . $comma . "Masa Perolehan Akhir" . $comma . "NPWP" . $comma . "NIK" . $comma . "Nama".$comma."Alamat".$comma."Jenis Kelamin".$comma."Status PTKP".$comma."Jumlah Tanggungan".$comma."Nama Jabatan".$comma."WP Luar Negeri".$comma."Kode Negara".$comma."Kode Pajak";
	
	for ($r=1;$r<=20;$r++){
		$csv_output.=$comma."Jumlah ".$r;
	}
	
	$csv_output.=$comma."Status Pindah" . $comma . "NPWP Pemotong" . $comma . "Nama Pemotong" . $comma . "Tanggal Bukti Potong\r\n";
	
	
	$query="SELECT a.*, b.`firstname`, b.`midname`, b.`lastname`, b.`taxid`,b.`positionid` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` 
			b ON a.`empid`=b.`empid` WHERE " . $where . " ORDER BY  b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC,a.`datefr`";
			// echo $query."<br>"; exit;
	$empidx="";
	$nempid="";
	$intc=0;
	$masuk_thr=0;
	$mys=sql_query($query);	
	while ($rowr = sql_fetch_array($mys)) {		
		 // echo "awal ".$rowr['datefr']."- ".$rowr['datetl']." thr ".$masuk_thr."<br>";
		
		if ($empidx!=$rowr['empid']){					
			$intc++;
			$jumlah1=0;	$jumlah2=0;
			$jumlah3=0;	$jumlah4=0;
			$jumlah5=0;	$jumlah6=0;
			$jumlah7=0;	$jumlah8=0;
			$jumlah9=0;	$jumlah10=0;
			$jumlah11=0;$jumlah12=0;
			$jumlah13=0; $jumlah14=0;
			$jumlah15=0; $jumlah16=0;
			$jumlah17=0; $jumlah18=0;
			$jumlah19=0; $jumlah20=0;
			$masuk_thr=0;
			
			$mon = date("m", strtotime($rowr["datetl"]))." "; 
			$perolehanawal[$intc]=intval($mon);
			
			//get perolehan ahir
			$query2="SELECT max(`datetl`) as datetl2 FROM `tbpayprocessa` a  WHERE YEAR(a.`datetl`)='$from_years' AND a.`processpay`='sly'
				AND a.`empid`='".$rowr['empid']."'";
			$mys2=sql_query($query2);	
			$rowr2 = sql_fetch_array($mys2);
			$perolehanakhir[$intc]=intval(date("m",strtotime($rowr2['datetl2'])));
			
			
			
			$nik[$intc]=$rowr["empid"];
			$nempid=$rowr["empid"];
			$name[$intc]=trim(trim($rowr["firstname"] . " " . $rowr["midname"]) . " " . $rowr["lastname"]);
			$npwp[$intc]=$rowr["taxid"];
			$nomorbp[$intc]="1.1-12.".substr($from_years,2,2)."-".str_pad($intc, 7, "0", STR_PAD_LEFT);
			
			//cari alamat
			$sql="select * from `tbemppersinfa` where `empid`='$nik[$intc]'";
			$mys1=sql_query($sql);	
			$rowr1 = sql_fetch_array($mys1);
			$alamat[$intc]=$rowr1['address1'];
			// echo $rowr1['genderid']."<br/>";
			list($kodejk[$intc], $namajk1[$intc])=explode(",", $rowr1["genderid"]);
			
			if ($kodejk[$intc]==1){
				$namajk[$intc]="M";
			}else{
				$namajk[$intc]="F";
			}
			
			list($kodemsts[$intc], $statusmts1[$intc])=explode(",", $rowr["maritalsts"]);
			if ($kodemsts[$intc]==1){
				$statusmts[$intc]="TK";
			}else{
				$statusmts[$intc]=substr($statusmts1[$intc], 0, -1);				
			}
			$tanggungan[$intc]=substr($statusmts1[$intc],-1,1);	
			
			
			
			list($positionid[$intc], $position[$intc])=explode(",", $rowr["positionid"]);
		}
		
		if ($rowr["ptkpbiayajbt"]) { 
			$jumlah[$rowr['empid']][9]+=floatval(decrypt($rowr["ptkpbiayajbt"]));	
		}
		$jumlah[$rowr['empid']][10]=0;
		$jumlah[$rowr['empid']][11]=floatval($jumlah[$rowr['empid']][9]+$jumlah[$rowr['empid']][10]);//jumlah 11 akumulasi 9-10										
				
		for($i=1; $i <= 50; $i++){
			$desc=strtolower($rowr["desc" . $i]);
			
			if($desc != ""){
				if ($i==1){
					$jumlah[$rowr["empid"]][1]+=floatval(decrypt($rowr['amount1'])) + floatval(decrypt($rowr['amount2'])); //gaji					
				}
				if ($desc=="tunjangan pph21" || $desc=="pph21bonus"){ //tunj pph21
					$jumlah[$rowr['empid']][2]+=floatval(decrypt($rowr["amount" . $i]));
					// echo "nilai pph21 month ".floatval(decrypt($rowr["amount" . $i]))." total ".$jumlah[$rowr['empid']][2]."<br>";
				}

				
				
				if ($desc=="tunjangan jabatan" || $desc=="tunjangan komunikasi" || $desc=="lembur" ||  $desc=="insentif" || $desc=="rapel") { //tunj tetap
					$jumlah[$rowr['empid']][3]+=floatval(decrypt($rowr["amount" . $i]));
					// echo "desc ".$desc." nilai ".floatval(decrypt($rowr["amount" . $i]))." jumlah 3 ".$jumlah[$rowr['empid']][3]."<br>";
				}
				
				
				$jumlah[$rowr['empid']][4]=0;
								
				
				if($desc == "bpjs kesehatan[1%]" || $desc == "bpjs kesehatan[4%]" || $desc == "jkk,jk" || $desc == "jp perusahaan" || $desc == "jp personal" || $desc == "jht perusahaan" || $desc == "jht personal"){
					$jumlah[$rowr['empid']][5]+=floatval(decrypt($rowr["amount" . $i]));}
				
				if ($desc=="tambahan lain-lain"){	
					$jumlah[$rowr['empid']][6]+=floatval(decrypt($rowr["amount" . $i]));				
					// echo "desc ".$desc." nilai ".floatval(decrypt($rowr["amount" . $i]))." jumlah 6 ".$jumlah[$rowr['empid']][6]."<br>";
				}
				if ($desc=="tunjangan cuti tahunan" || $desc=="tunjangan cuti besar" || $desc=="bonus" || $desc=="thr") {
					if ($desc=="thr" && $masuk_thr==0) {
						if(floatval(decrypt($rowr["amount" . $i])=="0")){
							$S="SELECT * FROM `tbpayprocessa` WHERE YEAR(`datetl`)='$from_years' AND `processpay`='thr' AND `empid`='".$rowr['empid']."'";
							// echo "THR ".$S." masuk thr ".$masuk_thr."<br>";
							
							$Q=sql_query($S);
							$D=sql_fetch_array($Q);
							for($i_thr=1; $i_thr <= 50; $i_thr++){
								$desc_thr=strtolower($D["desc" . $i_thr]);
								if($desc_thr=="thr"){									
									$masuk_thr=1;									
									$jumlah[$rowr['empid']][7]+=floatval(decrypt($D["amount" . $i_thr]));
									// echo "indesx ".$i_thr." desc ".$desc_thr." Nilai ".floatval(decrypt($D["amount" . $i_thr]))." jumlah ".$jumlah[$rowr['empid']][7]."<br>";
								}
							}
							
						}
						// echo "desc THR ".$desc." Nilai ".floatval(decrypt($D["amount" . $i_thr]))."<br>";
					}else{
						$jumlah[$rowr['empid']][7]+=floatval(decrypt($rowr["amount" . $i]));
						// echo "desc THR ".$desc." Nilai ".floatval(decrypt($rowr["amount" . $i]))." jumlahnya ".$jumlah[$rowr['empid']][7]."<br>";
					}
				}
				$jumlah[$rowr['empid']][13]+=0; //jumlah netto sebelumnya
			}
		}
		$jumlah[$rowr['empid']][8]=$jumlah[$rowr['empid']][1]+$jumlah[$rowr['empid']][2]+$jumlah[$rowr['empid']][3]+$jumlah[$rowr['empid']][4]+$jumlah[$rowr['empid']][5]+$jumlah[$rowr['empid']][6]+$jumlah[$rowr['empid']][7];//jumlah 8 akumulasi 1-7
		$jumlah[$rowr['empid']][12]=floatval($jumlah[$rowr['empid']][8]-$jumlah[$rowr['empid']][11]);//jumlah 12 adalah jumlah 8 - jumlah 11
		$jumlah[$rowr['empid']][14]=floatval(decrypt($rowr["annual_income"])); //jumlah netto tahun ini
		$jumlah[$rowr['empid']][15]=floatval(decrypt($rowr["ptkptotal"])); //ptkp
		$jumlah[$rowr['empid']][16]=floatval(decrypt($rowr["pkp"])); //pkp
		$jumlah[$rowr['empid']][17]=floatval(decrypt($rowr["pph21annual"])); //pph21 setahun
		$jumlah[$rowr['empid']][18]=0;//pph21 sebelumnya
		$jumlah[$rowr['empid']][19]=floatval(decrypt($rowr["pph21annual"]));//pph21 terutang
		$jumlah[$rowr['empid']][20]=floatval(decrypt($rowr["pph21annual"]));//floatval(decrypt($rowr["pph21monthly"]));//pph21 yang telah dibayar
				
		$empidx=$rowr['empid'];
		// echo "<br>";
	}
	
// exit;
		
	// echo "jumlah intc ".$intc."<br>";
	for ($j=1;$j<=$intc;$j++){
		// $npwp[$j]=str_replace(".",$npwp[$j],".","");
		// $npwp[$j]=str_replace($npwp[$j],"-","");
		if($npwp[$j]==""){
			// $npwp[$j]="0";
			// $npwp[$j]="";
			$npwp[$j]="000000000000000";
		}else{
			$npwp[$j]=str_replace(".","",$npwp[$j]);
			$npwp[$j]=str_replace("-","",$npwp[$j]);
			// echo "npwp =>".$npwp[$j]."<br/>";
		}
		
		if($alamat[$j]==""){
			$alamat[$j]="0";
		}
		
		if($statusmts[$j]==""){
			$statusmts[$j]="TK";
		}
		
		if($tanggungan[$j]==""){
			$tanggungan[$j]="0";
		}
		
		$csv_output.= '12' . $comma . $from_years . $comma . $rectification . $comma . $nomorbp[$j]. $comma . $perolehanawal[$j] . 
		$comma . $perolehanakhir[$j] . $comma .$npwp[$j] . $comma . $nik[$j].$comma.$name[$j] . $comma . $alamat[$j] . $comma.$namajk[$j].$comma. $statusmts[$j].$comma.$tanggungan[$j].$comma.$position[$j].$comma.
					  "N".$comma."".$comma."21-100-01";
					  
		for ($r=1;$r<=20;$r++){
			if($jumlah[$nik[$j]][$r]==""){
				$jumlah[$nik[$j]][$r]="0";
			}else{
				$jumlah[$nik[$j]][$r]=round($jumlah[$nik[$j]][$r]);
			}
			
			$csv_output.=$comma.$jumlah[$nik[$j]][$r];
			// echo "jumlah ".$r."==>".$j."--->".$jumlah[$nik[$j]][$r]."<br>";
		}		
		$csv_output.=$comma."" . $comma . "010610442093000" . $comma . "Neti Supriya Darsani" . $comma . date('d-m-Y').$coma."\r\n";
	}
	
	 header("Content-type: application/vnd.ms-excel");
	 header("Content-disposition: csv" . date("Y-m-d") . ".csv");
	 header( "Content-disposition: filename=".$filename.".csv");
	
	print $csv_output;