<?php
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	$norequest=str_replace("*", "", $_POST["norequest"]);
	$empid=str_replace("*", "", $_POST["empid"]);
	$companyid=$_POST["companyid"];
	$divisionid=$_POST["divisionid"];
	$deptid=$_POST["deptid"];
	$titleid=$_POST["titleid"];
	
	$id=getMyCookies("requestId");
	$empid=getMyCookies("empidpay");
	$divisionid=getMyCookies("divisionidpay");
	$deptid=getMyCookies("deptidpay");
	$titleid=getMyCookies("titleidpay");
	$startdate=getMyCookies("datepickerpay");
	$enddate=getMyCookies("datepickerpay2");
	$companyid=getMyCookies("companyidpay");
	
	$ttl=0;
	
	$s="select * from `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arempid[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"positionid"=>$d['positionid'],"divisionid"=>$d['divisionid']);
	}
	
	
	 $query="SELECT * FROM `tbrctrequesta`";
	
	$WHERE="";
	
	if(getMyCookies("requestidrct")<>'' or $_GET['view']<>""){
		if($_GET['view']<>""){
			$reqid=$_GET['view'];
		}else{
			$reqid=getMyCookies('requestidrct');
		}
		
		$WHERE.=" WHERE `tbrctrequesta`.`requestid` = '$reqid'";
	}else{
		$WHERE.="";
	}
	
	$query.=$WHERE;
	
	$sql=sql_query($query);
	$ttl=intval(sql_num_rows($sql));
	$ttl=1;
	if ($ttl==0){
		echo "<strong>No Record's Found !!</strong>";exit;
	}else{
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$r['companyid']."' ORDER BY `branchfr` LIMIT 1";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
		}
		$temp="";
		
		$n=0;
		$now=date("Y-m-d");
		$pritid=$r['aprid'];
		
		if($n != 0) echo "<div style=\"page-break-after: always;\"></div> <!-- Akhir page -->";
		
		$n++;
			
		$s="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$id'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
			
		$firstname=$d['firstname'];
		$midname=$d['midname'];
		$lastname=$d['lastname'];
			
		$empid=$d['empid'];
		$name=trim(trim($firstname." ".$midname)." ".$lastname);
		$panggilan=$d['panggilan'];
		$firstTitle=$d['firstTitle'];
		$lastTitle=$d['lastTitle'];
		$gender=$d['genderid'];
		list($relid,$relname)=explode(",",$d['relid']);
		$city1=$d['city1'];
		$birthday=$d['birthday'];
		$citizenid =$d['citizenid'];
		$npwp =$d['npwp'];
		$hometelp=$d['hometelp'];
		$homefax = $d['homefax'];
		$address1=$d['address1'];
		$homehp=$d['homehp'];
		$homehp2=$d['homeHp2'];
		$email=$d['email'];
		$alternateEmail = $d['alternateEmail'];
		$citizenAddress = $d['citizenAddress'];
		$citizenHomeHp = $d['citizenHomeHp'];
		$citizenFax = $d['citizenFax'];
		$education_Q1=$d['education_Q1'];
		$education_Q2=$d['education_Q2'];
		$maritalid=$d['maritalid'];
		$add_Q1 = $d['add_Q1'];
		$add_Q2 = $d['add_Q2'];
		$add_Q3 = $d['add_Q3'];
		$add_Q4 = $d['add_Q4'];
		$add_Q5 = $d['add_Q5'];
		$add_Q6 = $d['add_Q6'];
		$add_Q7 = $d['add_Q7'];
		$add_Q8 = $d['add_Q8'];
		$add_Q9 = $d['add_Q9'];
		$add_Q10 = $d['add_Q10'];
		$add_Q11 = $d['add_Q11'];
		$salary = $d['salary'];
		$allowance = $d['allowance'];
		$maritalDate = $d['maritalDate'];
		$foto_app=$d['imagedir'];
			
		if(strlen($n)==1){
			$noUrut="00".$n;
		}elseif(strlen($n==2)){
			$noUrut="0".$n;
		}else{
			$noUrut=$n;
		}
?>	
				
		<table cellpadding="0" cellspacing="0" style="font-size:12px; margin-left:60px;">
			<tr>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-top:solid 1px #000; font-size:12px; width:53px;">
					<img style="width:53; height:53;" src="image/logo/EMI.file" />
				</td>
				<td style="padding-left:131px; padding-right:130px; border:solid 1px #000; font-size:12px; text-align:center;">
					<h5 style="font-style:bold">FORMULIR DATA ISIAN PELAMAR</h5>
					<h5>PT ENERGY MANAGEMENT INDONESIA (PERSERO)</h5>
				</td>
			</tr>
		</table>
		<table cellpadding="0" cellspacing="0" style="font-size:12px; margin-left:60px;">
			<tr>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:30; padding-right:39;">No. Dok : SDM/FOR/PSM/01-04</td>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:50; padding-right:50;">
					No. Revisi : 00
				</td>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; padding-left:30; padding-right:32;">
					<?php
						$arr_month=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
						$now_month=ceil(date("m"));
						$now_date=date("d");
						$now_year=date("Y");
	
					?>
					Tgl.Berlaku : <?php echo $now_date;?> <?php echo $arr_month[$now_month];?> <?php echo $now_year;?>
				</td>
			</tr>
		</table>
					
		<table style="font-size:10px; margin-left:60px;">
			<tr>
				<td width="550" style="font-weight:bold; text-align:right;">ISILAH DENGAN MENGGUNAKAN HURUF CETAK DAN TINTA HITAM</td>
				<td  style="font-weight:bold; vertical-align:top; border:solid 1px #000;">
					<?php
						if($foto_app==""){
							$foto_app="image/logo/EMI.file";
						}
					?>
					<img style="width:53; height:53;" src="<?php echo $foto_app;?>" />
				</td>
			</tr>
		</table>
					
		<br/>
					
		<table style="font-size:8px; margin-left:60px;">
			<tr>
				<td style="font-weight:bold">Data Pribadi</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>NAMA LENGKAP</td>
				<td>:</td>
				<td style="text-align:left;" width="200"><?php echo $name;?></td>
				<td>PANGGILAN</td>
				<td>:</td>
				<td  style="text-align:left;"><?php echo $panggilan;?></td>
			</tr>	
			<tr>
				<td>GELAR DIDEPAN NAMA</td>
				<td>:</td>
				<td><?php echo $firstTitle;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>GELAR DIBELAKANG NAMA</td>
				<td>:</td>
				<td><?php echo $lastTitle;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>JENIS KELAMIN * </td>
				<td>:</td>
				<td>
					<?php 
						if($gender=="1,Male"){
							echo "LAKI-LAKI *";
						}else{
							echo "PEREMPUAN *";
						}
					?>
				</td>
				<td>AGAMA</td>
				<td>:</td>
				<td><?php echo $relname;?></td>
			</tr>
			<tr>
				<td>TEMPAT LAHIR</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $city1;?></td>
				<td>TANGGAL LAHIR</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $birthday;?></td>
			</tr>
			<tr>
				<td>NO. KTP</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $citizenid;?></td>
				<td>NO. NPWP</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $npwp;?></td>
			</tr>
			<tr>
				<td style="vertical-align:top;">ALAMAT SESUAI KTP<br/> ( Wajib diisi )</td>
				<td style="vertical-align:top;">:</td>
				<td height="30" style="vertical-align:top;"><?php echo $citizenAddress;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>NO. TELP RUMAH</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $citizenHomeHp;?></td>
				<td>FAX RUMAH</td>
				<td>:</td>
				<td style="text-align:left; vertical-align:top;"><?php echo $citizenFax;?></td>
			</tr>
			<tr>
				<td style="vertical-align:top;">ALAMAT SAAT INI</td>
				<td style="vertical-align:top;">:</td>
				<td height="30" style="text-align:left; vertical-align:top;"><?php echo $address1;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>NO. TELP RUMAH</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $hometelp;?></td>
				<td>FAX RUMAH</td>
				<td>:</td>
				<td><?php echo $homefax;?></td>
			</tr>
			<tr>
				<td>NO. HP1</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $homehp;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>NO. HP2</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $homehp2;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>ALAMAT EMAIL</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $email;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>ALTERNATE EMAIL</td>
				<td>:</td>
				<td style="text-align:left;"><?php echo $alternateEmail;?></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
		</table>				
		<br/>		
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold;">DATA PENDIDIKAN</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td bgcolor="orange" style="border:solid 1px #000;"></td>
				<td width="100" bgcolor="orange" style="font-weight:bold; text-align:center; border:solid 1px #000;">NAMA<br/>LEMBAGA</td>
				<td width="80" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">TEMPAT</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">FAKULTAS</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JURUSAN</td>
				<td width="30" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">THN<br/>MASUK</td>
				<td width="50" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">IPK</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;border:solid 1px #000; text-align:center;">KELULUSAN</td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrcteducationa` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c==0){
				?>
					<tr>
						<td style="border:solid 1px #000;" height="5"> </td>
						<td style="font-weight:bold; text-align:center; border:solid 1px #000;"> </td>
						<td style="font-weight:bold; border:solid 1px #000;"> </td>
						<td style="font-weight:bold; border:solid 1px #000;"> </td>
						<td style="font-weight:bold; border:solid 1px #000;"> </td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td style="font-weight:bold; border:solid 1px #000;border:solid 1px #000; text-align:center;"> </td>
					</tr>
				<?php
				}else{
					while($d=sql_fetch_array($q)){
						list($eduId,$eduName)=explode(",",$d['eduid']);
						$schoolName=$d['schooln'];
						$schoolPlace=$d['placee'];
						$fakultas=$d['fakultas'];
						$jurusan=$d['jurusan'];
						$datefr=$d['datefr'];
						$thnMasuk=substr($datefr,0,4);
						$ipk=$d['weighting'];
						$datetl=$d['datetl'];
						
				?>
						<tr>
							<td style="border:solid 1px #000;"><?php echo $eduId;?></td>
							<td style="font-weight:bold; text-align:center; border:solid 1px #000;"><?php echo $schoolName;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $schoolPlace;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $fakultas;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $jurusan;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $thnMasuk;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $ipk;?></td>
							<td style="font-weight:bold; border:solid 1px #000;border:solid 1px #000; text-align:center;">
								<?php
									if($datetl=="0000-00-00"){
										echo "TIDAK";
									}else{
										echo "YA";
									}
								?>
							</td>
						</tr>
				<?php
					}
				}
			?>
		</table>	
		<table style="font-size:8px; margin-left:60px;">
			<tr>
				<td>Jelaskan alasan mengapa Anda memilih jurusan tersebut sebagai pilihan kuliah Anda?</td>
			</tr>
			<tr>
				<td><?php echo $education_Q1;?></td>
			</tr>
		</table>
		<table style="font-size:8px; margin-left:60px;">
			<tr>
				<td>Sebutkan karya ilmiah yang pernah Anda buat? (Skripsi/tugas akhir/tulisan ilmiah)</td>
			</tr>
			<tr>
				<td><?php echo $education_Q2;?></td>
			</tr>
		</table>
					
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold">DATA PENGALAMAN BERORGANISASI</td>
				<td></tD>
				<td></td>
				<td></td>
			</tr>
			
			<tr>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">TAHUN</td>
				<td width="90" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">NAMA LEMBAGA</tD>
				<td  width="110" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JABATAN</td>
				<td width="130" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JENIS ORGANISASI</td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrctorganizna` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c==0){
			?>
					<tr>
						<td height="5" style="font-weight:bold; border:solid 1px #000; "></td>
						<td height="5" style="font-weight:bold; border:solid 1px #000;"></td>
						<td height="5" style="font-weight:bold; border:solid 1px #000;"></td>
						<td height="5" style="font-weight:bold; border:solid 1px #000;"></td>
					</tr>
			<?php
				}else{
					while($d=sql_fetch_array($q)){
						$year=$d['year'];
						$organizationName=$d['organizationName'];
						$position=$d['position'];
						$organizationType=$d['organizationType'];
				?>
						<tr>
							<td height="5" style="font-weight:bold; border:solid 1px #000; "><?php echo $year;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $organizationName;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $position;?></td>
							<td style="font-weight:bold; border:solid 1px #000;"><?php echo $organizationType;?></td>
						</tr>
				<?php
					}
				}
			?>
		</table>
					
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold">DATA PELATIHAN</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td width="105" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JENIS <br/> / JUDUL PELATIHAN</td>
				<td bgcolor="orange" width="70" style="font-weight:bold; border:solid 1px #000; text-align:center;">NAMA <br/> LEMBAGA</td>
				<td width="50" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">WAKTU</td>
				<td width="50" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">DURASI</td>
				<td width="30" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">LEVEL</td>
				<td width="50" bgcolor="orange" width="50" style="font-weight:bold; border:solid 1px #000; text-align:center;">DIBIAYAI <br/> OLEH</td>
				<td bgcolor="orange" width="10" style="font-weight:bold; border:solid 1px #000;"></td>
				<td width="80" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">SERTIFIKAT</td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrcttraininga` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				if($c==0){
			?>
					<tr>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
						<td height="5" style="font-weight:bold; border:solid 1px #000;border:solid 1px #000; text-align:center;"> </td>
					</tr>
			<?php
				}else{
					while($d=sql_fetch_array($q)){
							$topic=$d['topic'];
							$namaLembaga=$d['namaLembaga'];
							$datefr=$d['datefr'];
							$datetl=$d['datetl'];
							
							$waktu=$datefr ." S/D ". $datetl;
							$durasi=$d['durasi'];
							$level=$d['level'];
							$dibiayaiOleh=$d['dibiayaiOleh'];
							
							$certificate=$d['certificate'];
					?>
					<tr>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $topic;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $namaLembaga;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $waktu;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $durasi;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $level;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $dibiayaiOleh;?></td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
						<td style="font-weight:bold; border:solid 1px #000;border:solid 1px #000; text-align:center;">
						<?php
							if($certificate==1){
								echo "YA";
							}else{
								echo "TIDAK";
							}
						?>
						</td>
					</tr>
			<?php
					}
				}
			?>
		</table>
					
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold">DATA SERTIFIKASI</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td width="110" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">NAMA SERTIFIKASI</td>
				<td width="138" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">LEMBAGA SERTIFIKASI</td>
				<td width="100" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">BIDANG</td>
				<td width="20" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
				<td width="100" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">MASA <br/> BERLAKU </td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrctcertificatea` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c==0){
			?>
					<tr>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
					</tr>
			<?php
				}else{
					while($d=sql_fetch_array($q)){
						$certificate=$d['certificate'];
						$lembagaSertifikasi=$d['lembagaSertifikasi'];
						$bidang=$d['bidang'];
						$yearfr=$d['yearfr'];
			?>
						<tr>
							<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $certificate;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $lembagaSertifikasi;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $bidang;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $yearfr;?></td>
						</tr>
		<?php
					}
				}
			?>
		</table>			
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold">DATA KETERAMPILAN</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td width="205" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JENIS BAHASA ASING YANG DIKUASAI</td>
				<td width="90" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">LISAN </td>
				<td width="90" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">TULISAN </td>
				<td width="90" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">BACA</td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrctlanguagea` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c==0){
			?>
					<tr>
						<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
						<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> </td>
					</tr>
			<?php
				}else{
					while($d=sql_fetch_array($q)){
						list($langid,$langname)=explode(",",$d['langid']);
						$speaking=$d['speaking'];
						$writing=$d['writing'];
						$reading=$d['reading'];
				?>
						<tr>
							<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $langname;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $speaking;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $writing;?></td>
							<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $reading;?></td>
						</tr>
			<?php
					}
				}
			?>
			<tr>
				<td colspan="2" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JENIS KETERAMPILAN LAIN YANG DIMILIKI</td>
				<td colspan="3" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">LEVEL</td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrctskillsa` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c==0){
			?>
					<tr>
						<td height="5" colspan="2" style="border:solid 1px #000;"> </td>
						<td height="5" colspan="3" style="border:solid 1px #000;"> </td>
					</tr>
			<?php
				}else{
					while($d=sql_fetch_array($q)){
						list($skillId,$skillName)=explode(",",$d['skills']);
						$level=$d['level'];
				?>
						<tr>
							<td colspan="2" style="border:solid 1px #000;"><?php echo $skillName;?></td>
							<td colspan="3" style="border:solid 1px #000;"><?php echo $level;?></td>
						</tr>
				<?php
					}
				}
			?>
		</table>
		<br/>
		<page></page>
		<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="font-weight:bold">DATA KELUARGA</td>
				<td></tD>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<?php
				$s="SELECT * FROM `tbrctfamilya` WHERE `empid`='$empid'";
				$q=sql_query($s);
				$x=0;
				$y=0;
				$siblings=array();
				$siblings_address=array();
				$siblings_born=array();
				$siblings_edu=array();
				$siblings_profession=array();
				$siblings_position=array();
				$siblings_statusInfo=array();
				$children=array();
				$children_address=array();
				$children_born=array();
				$children_edu=array();
				$children_profession=array();
				$children_position=array();
				$children_statusInfo=array();
				while($d=sql_fetch_array($q)){
					if($d['status_family']=="Father"){
						$father=$d['name_family'];
						$father_address=$d['address'];
						$father_born=$d['born'];
						$father_edu=$d['lastedu'];
						$father_profession=$d['lastactivity'];
						$father_position=$d['position'];
						$father_statusInfo=$d['statusInfo'];
					}
					if($d['status_family']=="Mother"){
						$mother=$d['name_family'];
						$mother_address=$d['address'];
						$mother_born=$d['born'];
						$mother_edu=$d['lastedu'];
						$mother_profession=$d['lastactivity'];
						$mother_position=$d['position'];
						$mother_statusInfo=$d['statusInfo'];
					}
					if($d['status_family']=="Siblings"){
						$x++;
						$siblings[$x]=$d['name_family'];
						$siblings_address[$x]=$d['address'];
						$siblings_born[$x]=$d['born'];
						$siblings_edu[$x]=$d['lastedu'];
						$siblings_profession[$x]=$d['lastactivity'];
						$siblings_position[$x]=$d['position'];
						$siblings_statusInfo[$x]=$d['statusInfo'];
					}
					if($d['status_family']=="Husband" || $d['status_family']=="Wife"){
						$marr_status=$d['status_family'];
						$marr=$d['name_family'];
						$marr_address=$d['address'];
						$marr_born=$d['born'];
						$marr_edu=$d['lastedu'];
						$marr_profession=$d['lastactivity'];
						$marr_position=$d['position'];
						$marr_statusInfo=$d['statusInfo'];
					}
					if($d['status_family']=="Children"){
						$y++;
						$children[$y]=$d['name_family'];
						$children_address[$x]=$d['address'];
						$children_born[$x]=$d['born'];
						$children_edu[$x]=$d['lastedu'];
						$children_profession[$x]=$d['lastactivity'];
						$children_position[$x]=$d['position'];
						$children_statusInfo[$x]=$d['statusInfo'];
					}
				}
			?>
			<tr>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">STATUS</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;" width="50">NAMA</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">TEMPAT/ TANGGAL LAHIR</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">PENDIDIKAN TERAKHIR</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">PEKERJAAN </td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">JABATAN </td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">KETERANGAN  </td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">AYAH</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $father;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $father_address;?> / <?php echo $father_born;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $father_edu;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $father_profession;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $father_position;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php
					if($father_statusInfo=="live"){
						echo "Hidup";
					}else{
						if($father_position==""){
							echo "";
						}else{
							echo "Almarhum";
						}
					}
				?></td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">IBU</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $mother;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $mother_address;?> / <?php echo $mother_born;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $mother_edu;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $mother_profession;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $mother_position;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($mother_statusInfo=="live"){
							echo "Hidup";
						}else{
							if($mother_statusInfo==""){
								echo "";
							}else{
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 1</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[1];?> / <?php echo $siblings_born[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[1]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[1]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 2</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[2];?> / <?php echo $siblings_born[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[2]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[2]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 3</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[3];?> / <?php echo $siblings_born[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[3]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[3]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 4</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[4];?> / <?php echo $siblings_born[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[4]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[4]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 5</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[5];?> / <?php echo $siblings_born[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[5]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[5]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 6</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[6];?> / <?php echo $siblings_born[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[6]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[6]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">SAUDARA 7</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_address[7];?> / <?php echo $siblings_born[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_edu[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_profession[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $siblings_position[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($siblings_statusInfo[7]=="live"){
							echo "Hidup";
						}else{
							if($siblings_statusInfo[7]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="border-left:solid 1px #000; border-top:solid 1px #000;">STATUS PERNIKAHAN </td>
				<td style="border-top:solid 1px #000;">:</td>
				<td style="border-right:solid 1px #000; border-top:solid 1px #000;" colspan="5">
					<?php
						if($maritalid=="1,Single"){
							echo "LAJANG";
						}elseif($maritalid=="2,Married"){
							echo "MENIKAH";
							$tglPernikahan=$maritalDate;
						}elseif($maritalid=="3,Fiance"){
							echo "TUNANGAN";
							$tglPertunangan=$maritalDate;
						}else{
							$tglPerceraian=$maritalDate;
							echo "CERAI";
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="border-left:solid 1px #000; border-top:solid 1px #000;">TANGGAL PERTUNANGAN</td>
				<td style="border-top:solid 1px #000;">:</td>
				<td style="border-right:solid 1px #000; border-top:solid 1px #000;" colspan="5"><?php echo $tglPertunangan;?></td>
			</tr>
			<tr>
				<td style="border-left:solid 1px #000; border-top:solid 1px #000;">TANGGAL PERNIKAHAN</td>
				<td style="border-top:solid 1px #000;">:</td>
				<td style="border-right:solid 1px #000; border-top:solid 1px #000;" colspan="5"><?php echo $tglPernikahan;?></td>
			</tr>
			<tr>
				<td style="border-left:solid 1px #000; border-top:solid 1px #000;">TANGGAL PERCERAIAN</td>
				<td style="border-top:solid 1px #000;">:</td>
				<td style="border-right:solid 1px #000; border-top:solid 1px #000;" colspan="5"><?php echo $tglPerceraian;?></td>
			</tr>
			<tr>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">STATUS</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">NAMA</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">TEMPAT/ TANGGAL LAHIR</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">PENDIDIKAN TERAKHIR</td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">PEKERJAAN </td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">JABATAN </td>
				<td bgcolor="orange" style="font-weight:bold; border:solid 1px #000;">KETERANGAN  </td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr_status;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr_address;?> / <?php echo $marr_born;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr_edu;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr_profession;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $marr_position;?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> 
					<?php
						if($marr_statusInfo=="live"){
							echo "Hidup";
						}else{
							if($marr_statusInfo<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 1</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[1];?> / <?php echo $children_born[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[1];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($children_statusInfo[1]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[1]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 2</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[2];?> / <?php echo $children_born[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[2];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> 
					<?php
						if($children_statusInfo[2]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[2]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 3</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[3];?> / <?php echo $children_born[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[3];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> 
					<?php
						if($children_statusInfo[3]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[3]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 4</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[4];?> / <?php echo $children_born[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[4];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($children_statusInfo[4]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[4]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 5</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[5];?> / <?php echo $children_born[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[5];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> 
					<?php
						if($children_statusInfo[5]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[5]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 6</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[6];?> / <?php echo $children_born[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[6];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">
					<?php
						if($children_statusInfo[6]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[6]<>""){
								echo "Almarhum";
							}
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;">ANAK 7</td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_address[7];?> / <?php echo $children_born[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_edu[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_profession[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"><?php echo $children_position[7];?></td>
				<td style="font-weight:bold; border:solid 1px #000; text-align:center;"> 
					<?php
						if($children_statusInfo[7]=="live"){
							echo "Hidup";
						}else{
							if($children_statusInfo[7]<>""){
								echo "Almarhum";
							}
						}
					?> 
				</td>
			</tr>
		</table>
		<?php
			$s="SELECT * FROM `tbrctexprhista` WHERE `empid`='$empid'";
			$q=sql_query($s);
			
			while($d=sql_fetch_array($q)){
				$year=substr($d['datefr'],0,4);
				$company=$d['company'];
				$firstPosition=$d['firstposition'];
				$lastposition=$d['lastposition'];
				$uraianPekerjaan=$d['uraianPekerjaan'];
				$namaAtasan=$d['namaAtasan'];
				$jabatan=$d['jabatan'];
				$jumlahBawahan=$d['jumlahBawahan'];
				$firstSalary=$d['gajiMasuk'];
				$lastSalary=$d['lastsalary'];
				$reason=$d['reason'];
		?>
				<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
					<tr>
						<td style="font-weight:bold">DATA PENGALAMAN KERJA</td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000; border-top:solid 1px #000;">TAHUN</td>
						<td style="border-top:solid 1px #000;">:</td>
						<td style="border-top:solid 1px #000;"><?php echo $year;?></td>
						<td style="border-top:solid 1px #000;"></td>
						<td style="border-top:solid 1px #000;"></td>
						<td width="230" style="border-top:solid 1px #000; border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td  style="border-left:solid 1px #000;">NAMA PERUSAHAAN</td>
						<td>:</td>
						<td><?php echo $company;?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">JABATAN MASUK</td>
						<td>:</td>
						<td><?php echo $firstPosition;?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">JABATAN TERAKHIR</td>
						<td>:</td>
						<td><?php echo $lastposition;?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">URAIAN PEKERJAAN</td>
						<td>:</td>
						<td><?php echo $uraianPekerjaan;?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;"></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">NAMA ATASAN</td>
						<td>:</td>
						<td width="120"><?php echo $namaAtasan;?></td>
						<td>JABATAN</td>
						<td>:</td>
						<td width="120" style="border-right:solid 1px #000;"><?php echo $jabatan;?></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">JUMLAH BAWAHAN</td>
						<td>:</td>
						<td><?php echo $jumlahBawahan;?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">GAJI AWAL</td>
						<td>:</td>
						<td><?php echo decrypt($firstSalary);?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000;">GAJI MASUK</td>
						<td>:</td>
						<td><?php echo decrypt($lastSalary);?></td>
						<td></td>
						<td></td>
						<td style="border-right:solid 1px #000;"></td>
					</tr>
					<tr>
						<td style="border-left:solid 1px #000; border-bottom:solid 1px #000;">ALASAN RESIGN</td>
						<td style="border-bottom:solid 1px #000;">:</td>
						<td style="border-bottom:solid 1px #000;"><?php echo $reason;?></td>
						<td style="border-bottom:solid 1px #000;"></td>
						<td style="border-bottom:solid 1px #000;"></td>
						<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
					</tr>
				</table>
		<?php
			}
		?>
			<table style="font-size:8px; margin-left:60px;" cellspacing="0" cellpadding="0">
				<tr>
					<td style="font-weight:bold">REFERENSI</td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				</tr>
				<tr>
					<td width="100" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">NAMA REFERENSI</td>
					<td width="75" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">JABATAN</td>
					<td width="140" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">HUBUNGAN DENGAN ANDA</td>
					<td width="70" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">ALAMAT</td>
					<td width="5" bgcolor="orange" style="font-weight:bold; border:solid 1px #000;"></td>
					<td width="80" bgcolor="orange" style="font-weight:bold; border:solid 1px #000; text-align:center;">NO TELP</td>
				</tr>
				<tr>
					<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
				</tr>
				<tr>
					<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
				</tr>
				<tr>
					<td height="5" style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
					<td style="font-weight:bold; border:solid 1px #000; text-align:center;"></td>
				</tr>
			</table>
					
			<br/>
					
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Lingkungan kerja mana yang Anda sukai : </td>
				</tr>
				<tr>
					<td><?php echo $add_Q1;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Lingkungan kerja mana yang kurang Anda sukai : </td>
				</tr>
				<tr>
					<td><?php echo $add_Q2;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Apakah Anda pernah mendapatkan panggilan dari instasi yang berwenang? </td>
				</tr>
				<tr>
					<td><?php echo $add_Q3;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Apakah Anda pernah terlibat kasus kejahatan?</td>
				</tr>
				<tr>
					<td><?php echo $add_Q4;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Apakah Anda bersedia melakukan dinas keluar kota?</td>
				</tr>
				<tr>
					<td><?php echo $add_Q5;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Apakah Anda bersedia ditempatkan di luar kota?</td>
				</tr>
				<tr>
					<td><?php echo $add_Q6;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Sebutkan hal yang paling membahagiakan dalam hidup Anda!</td>
				</tr>
				<tr>
					<td><?php echo $add_Q7;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Sebutkan hal yang paling mengecewakan dalam hidup Anda!</td>
				</tr>
				<tr>
					<td><?php echo $add_Q8;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Sebutkan 3 hal yang menjadi kelebihan diri Anda!</td>
				</tr>
				<tr>
					<td><?php echo $add_Q9;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Sebutkan 3 hal yang menjadi kelemahan diri Anda!</td>
				</tr>
				<tr>
					<td><?php echo $add_Q10;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Catatan lain yang perlu dikemukakan :</td>
				</tr>
				<tr>
					<td><?php echo $add_Q11;?></td>
				</tr>
			</table>	
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Besarnya gaji yang diharapkan : </td>
				</tr>
				<tr>
					<td><?php echo $salary;?></td>
				</tr>
			</table>
			<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td>Tunjangan yang diharapkan : </td>
				</tr>
				<tr>
					<td><?php echo $allowance;?></td>
				</tr>
			</table>
			<br/>
			<table cellpadding="0" cellspacing="0" style="font-size:8px; margin-left:60px;">
				<tr>
					<td colspan="3" width="600" height="100" style="text-align:center; vertical-align:top;">Dengan ini Saya menyatakan bahwa data yang Saya berikan adalah benar, dan apabila dikemudian hari ditemukan ketidakbenaran pada data yang diberikan Saya bersedia untuk mundur dari proses rekrutmen. </td>
				</tr>
				<tr>
					<td></td>
					<td></td>
					<td></td>
				</tr>
				<tr>
					<td width="100" style="text-align:center; border-bottom:solid 1px #000;">Jakarta, </td>
					<td width="200"></td>
					<td style="text-align:center; border-top:solid 1px #000;">(nama lengkap & tanda tangan)</td>
				</tr>
			</table>
<?php
	}
?>