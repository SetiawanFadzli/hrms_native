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
	
	$id=getMyCookies("requestidrect");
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
	
	
	$query="SELECT * FROM `tbrctassfacanswa`";
	$WHERE="";
	
	if(getMyCookies("requestidrect")<>'' or $_GET['view']<>""){
		if($_GET['view']<>""){
			$reqid=$_GET['view'];
		}else{
			$reqid=getMyCookies('requestidrect');
		}
		
		$WHERE.=" WHERE `tbrctassfacanswa`.`empid` = '$reqid'";
	}
	
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$aprid=getMyCookies("keico_empid");
		
		
		if($WHERE <> ""){
			$WHERE.=" AND ";
		}
		$WHERE.=" `appraiserid` ='$aprid'";
	
	}
	
	$query.=$WHERE;
	
	$sql=sql_query($query);
	$ttl=intval(sql_num_rows($sql));
	
	while($row=sql_fetch_array($sql)){
		$ttl=1;
	if ($ttl==0){
		echo "<strong>No Record's Found !!</strong>";exit;
	}else{
		$v1="";
		$v2="";
		$v3="";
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
			
		$apprslid=$row['appraiserid'];
		$s="SELECT * FROM `tbempinfa` WHERE `empid`='$apprslid'";	
			
		$q=sql_query($s);
		$d_appraisal=sql_fetch_array($q);
		$firstname=$d_appraisal['firstname'];
		$midname=$d_appraisal['midname'];
		$lastname=$d_appraisal['lastname'];
		$name_appraisal=trim(trim($firstname." ".$midname)." ".$lastname);	
			
		$answ1s=@explode(",", $row['answer1_level']);
			
		$answ1s2=@explode(",", $row['answer2_level']);
		$opt1=array();
		$opt2=array();
			
		if (!empty($row['answer1_level'])){
			for($i=1;$i<=count($answ1s);$i++){
				$opt1[$i]=$answ1s[$i-1];	
			}
		}
			
		if (!empty($row['answer2_level'])){
			for($i=1;$i<=count($answ1s2);$i++){
				$opt2[$i]=$answ1s2[$i-1];
			}
		}
			
		$reason1=$row['reason1'];
		$reason2=$row['reason2'];
		$reason3=$row['reason3'];
		$reason4=$row['reason4'];
		$resultstatus=$row['resultstatus'];
		$otherPosition=$row['otherPosition'];
			
		$jumlahNilai1=0;
		$jumlahNilai2=0;
		$jumlahNilai3=0;
			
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
		<br/>			
		<table cellpadding="0" cellspacing="0" style="margin-left:60px;">
			<tr>
				<td style="border-bottom:solid 1px #000;">Hari / Tanggal :</td>
				<?php
					$namahari = date('l', strtotime($row['updated']));
				?>
				<td width="210" style="border-bottom:solid 1px #000;"><?php echo $namahari;?> / <?php echo $row['updated'];?></td>
				<td style="border-bottom:solid 1px #000;">Pewawancara :</td>
				<td width="210" style="border-bottom:solid 1px #000;"><?php echo $name_appraisal;?></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000;">Nama Kandidat :</td>
				<td style="border-bottom:solid 1px #000;"><?php echo $name;?></td>
				<td style="border-bottom:solid 1px #000;">Tandatangan :</td>
				<td style="border-bottom:solid 1px #000;"></td>
			</tr>
		</table>
		<br/>	
		<table cellpadding="0" cellspacing="0" style="font-size:8px; margin-left:60px;">
			<tr>
				<td style="text-align:center; border-top:solid 1px #000; border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000;" colspan="3">Nilai</td>
			</tr>
			<tr>
				<td width="200" style="border-left:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"> 3 = Baik / Melebihi Ekspektasi</td>
				<td width="200" style="border-bottom:solid 1px #000;"> 2 = Sedang / Rata-rata Kualifikasi</td>
				<td width="200" style="border-right:solid 1px #000; border-left:solid 1px #000; border-bottom:solid 1px #000;"> 1 = Kurang / Tidak sesuai harapan</td>
			</tr>
		</table>
		<table cellpadding="0" cellspacing="0" style="border:solid 1px #000; font-size:8px; margin-left:60px;">
			<tr>
				<td width="10" rowspan="2" style="border-right:solid 1px #000; padding:10px; text-align:center;">NO</td>
				<td width="280" rowspan="2" style="border-right:solid 1px #000; padding:10px; text-align:center;">KRITERIA PENILAIAN</td>
				<td width="205" colspan="3" style="border-bottom:solid 1px #000; padding:10px; text-align:center;">NILAI</td>
			</tr>
			<tr>
				<td style="border-right:solid 1px #000; padding:10px; text-align:center;">3</td>
				<td style="border-right:solid 1px #000; padding:10px; text-align:center;">2</td>
				<td style="padding:10px; text-align:center;">1</td>
			</tr>
			<tr>
				<td colspan="5" style="text-align:center; border-top:solid 1px #000;">NON TEKNIS</td>
			</tr>
			<tr>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;">A. Kepribadian</td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
			</tr>
			<?php
				if($opt1[1]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[1]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">1</td>
				<td style="border:solid 1px #000;">Penampilan (fisik, komunikatif, energik, smart, antusias, taft)</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[2]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[2]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">2</td>
				<td style="border:solid 1px #000;">Visi (harapan karir, self development)</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[3]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[3]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">3</td>
				<td style="border:solid 1px #000;">Adaptability (kerjasama, leadership)</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[4]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[4]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">4</td>
				<td style="border:solid 1px #000;">Stabilitas pekerjaan dimasa lalu</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<tr>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;">B. Pengalaman dan Kemampuan</td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
			</tr>
			<?php
				if($opt1[5]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[5]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">1</td>
				<td style="border:solid 1px #000;">Pengalaman</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[6]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[6]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">2</td>
				<td style="border:solid 1px #000;">Pendidikan / Pelatihan</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[7]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[7]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">3</td>
				<td style="border:solid 1px #000;">Kemampuan Khusus / Net Working / Prestasi non akademis</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<tr>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;">C. Minat Pekerjaan</td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
				<td style="border:solid 1px #000;"></td>
			</tr>
			<?php
				if($opt1[8]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[8]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">1</td>
				<td style="border:solid 1px #000;">Beban Kerja / Lembur</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[9]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[9]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">2</td>
				<td style="border:solid 1px #000;">Ketepatan waktu / target</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt1[10]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt1[10]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">3</td>
				<td style="border:solid 1px #000;">Bekerja diluar kota</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<tr>
				<td colspan="5" style="text-align:center; border-top:solid 1px #000;">TEKNIS</td>
			</tr>
			<?php
				if($opt2[1]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[1]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">1</td>
				<td style="border:solid 1px #000;">Pengetahuan tentang energi/bidang terkait .............................. </td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[2]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[2]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">2</td>
				<td style="border:solid 1px #000;">Pengetahuan tentang tugas akhir</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[3]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[3]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">3</td>
				<td width="100" height="10"  style="border:solid 1px #000;">Pengalaman kerja / kerja praktek yang berkaitan dengan penggunaan energi/bidang terkait ......................................</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[4]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[4]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">4</td>
				<td width="100"  style="border:solid 1px #000;">Kemampuan dibidang komputer</td>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td style="border:solid 1px #000; text-align:center;"></td>
			</tr>
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">a. Program Microsoft Word</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[5]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[5]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">b. Program Microsoft Excel</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[6]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[6]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>	
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">c. Program Visual Basic, Microsoft Project, Power Point</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[7]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[7]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">d. Program lain yang relevan</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[8]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[8]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">5</td>
				<td width="100"  style="border:solid 1px #000;">Kemampuan bahasa asing</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<?php
				if($opt2[9]=="1"){
					$v1="V";
					$v2="";
					$v3="";
					$jumlahNilai1+=1;
				}elseif($opt2[9]=="2"){
					$v1="";
					$v2="V";
					$v3="";
					$jumlahNilai2+=2;
				}else{
					$v1="";
					$v2="";
					$v3="V";
					$jumlahNilai3+=3;
				}
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;">6</td>
				<td width="100"  style="border:solid 1px #000;">Kemampuan presentasi (presentation skills)</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $v1;?></td>
			</tr>
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">JUMLAH NILAI</td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $jumlahNilai3;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $jumlahNilai2;?></td>
				<td style="border:solid 1px #000; text-align:center;"><?php echo $jumlahNilai1;?></td>
			</tr>
			<?php
				$totalNilai=0;
				$totalNilai = round(($jumlahNilai1 + $jumlahNilai2 + $jumlahNilai3) / 3,2);
			?>
			<tr>
				<td style="border:solid 1px #000; text-align:center;"></td>
				<td width="100"  style="border:solid 1px #000;">TOTAL NILAI</td>
				<td style="border:solid 1px #000; text-align:center;" colspan="3"><?php echo $totalNilai;?></td>	
			</tr>
		</table>
					
		<page></page>
					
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
		<br/>
					
		<table style="font-size:8px; margin-left:60px;" cellpadding="0" cellspacing="0">
			<tr>
				<td height="15" colspan="2" style="border:solid 1px #000; padding-left:10px;">KOMENTAR TENTANG KEKUATAN DAN KELEMAHAN</td>
			</tr>
			<tr>
				<td height="15" width="10"  style="border:solid 1px #000; text-align:center;">1</td>
				<td height="15" width="585" style="border:solid 1px #000;">Sikap terhadap pekerjaan sebelumnya</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="585" style="border:solid 1px #000;"><?php echo $reason1;?></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="585" style="border:solid 1px #000;"></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000; text-align:center;">2</td>
				<td height="15" width="585" style="border:solid 1px #000;">Harapan mengenai kewajiban kerja</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="585" style="border:solid 1px #000;"><?php echo $reason2;?></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="585" style="border:solid 1px #000;"></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000; text-align:center;">3</td>
				<td height="15" width="585" style="border:solid 1px #000;">Harapan jabatan / karir</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="585" style="border:solid 1px #000;"><?php echo $reason3;?></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="595" style="border:solid 1px #000;"></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000; text-align:center;">4</td>
				<td height="15" width="595" style="border:solid 1px #000;">Komentar khusus tentang pelamar, termasuk kebutuhan pelatihan untuk up-grade skill</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="595" style="border:solid 1px #000;"><?php echo $reason4;?></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="595" style="border:solid 1px #000;"></td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="595" style="border:solid 1px #000;">KEPUTUSAN AKHIR (BERI TANDA v)</td>
			</tr>
			<?php
				if(strtolower($resultstatus)=="pass"){
					$resultStatus1="V";
				}
				
				if(strtolower($resultstatus)=="notpass"){
					$resultStatus2="V";
				}
				
				if(strtolower($resultstatus)=="otherpass"){
					$resultStatus3="V";
				}
			?>
			<tr>
				<td height="15" style="border:solid 1px #000;"><?php echo $resultStatus1;?></td>
				<td height="15" width="595" style="border:solid 1px #000;">Wawancara memuaskan, dapat dilanjutkan ke proses berikutnya</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"><?php echo $resultStatus2;?></td>
				<td height="15" width="595" style="border:solid 1px #000;">Wawancara tidak memuaskan, kandidat tidak diterima</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"><?php echo $resultStatus3;?></td>
				<td height="15" width="595" style="border:solid 1px #000;">Wawancara cukup memuaskan, tapi tidak sesuai dengan permintaan, sehingga dapat dipertimbangkan</td>
			</tr>
			<tr>
				<td height="15" style="border:solid 1px #000;"></td>
				<td height="15" width="595" style="border:solid 1px #000;">untuk posisi lain yaitu : <?php echo $otherPosition;?></td>
			</tr>
		</table>
		<page></page>
			<?php
		 }
	}
?>