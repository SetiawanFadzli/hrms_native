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
	
	$query="SELECT * FROM `tbrctdocaa`";
	
	$WHERE="";
	
	if(getMyCookies("requestidrect")<>'' or $_GET['view']<>""){
		if($_GET['view']<>""){
			$reqid=$_GET['view'];
		}else{
			$reqid=getMyCookies('requestidrect');
		}
		
		$WHERE.=" WHERE `tbrctdocaa`.`empid` = '$reqid'";
	}else{
		$WHERE.="";
	}
	
	$query.=$WHERE;
	
	$sql=sql_query($query);
	$ttl=intval(sql_num_rows($sql));
	$row=sql_fetch_array($sql);
	$ttl=1;
	
	if ($ttl==0){
		echo "<strong>No Record's Found !!</strong>";exit;
	}else{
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
		$answ1s3=@explode(",", $row['answer3_level']);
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
			
		if (!empty($row['answer3_level'])){
			for($i=1;$i<=count($answ1s3);$i++){
			
				$opt3[$i]=$answ1s3[$i-1];
				
			}
		}
			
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
					$namaHari=date("l",strtotime($row['updated']));
				?>
				<td width="510" style="border-bottom:solid 1px #000;"><?php echo $namaHari;?> / <?php echo $row['updated'];?></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000;">Nama Kandidat :</td>
				<td style="border-bottom:solid 1px #000;"><?php echo $name;?></td>
			</tr>
		</table>
					
		<br/>
		<font style="font-size:8px; margin-left:60px;">Berikan tanda check list  pada kolom yang tersedia untuk verifikasi dokumen.</font>
					
		<table cellpadding="0" cellspacing="0" style="border:solid 1px #000; margin-left:60px;">
			<tr>
				<td width="60" style="border:solid 1px #000; text-align:center; padding:5px; background-color:#999; font-weight:bold;">NO</td>
				<td width="210" style="border:solid 1px #000; text-align:center; padding:5px; background-color:#999; font-weight:bold;">JENIS DOKUMEN</td>
				<td width="125" style="border:solid 1px #000; text-align:center; padding:5px; background-color:#999; font-weight:bold;">SESUAI</td>
				<td width="125" style="border:solid 1px #000; text-align:center; padding:5px; background-color:#999; font-weight:bold;">TIDAK SESUAI</td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">I</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">IJAZAH</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000;"></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">A</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">Diploma 1 / 2 / 3 / 4 *</td>
				<?php
					if($opt1[1]=="1"){
						$sesuai1="V";
					}else{
						if($opt1[1]==""){
							$tsesuai1="";
						}else{
							$tsesuai1="V";
						}
					}
				?>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai1;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai1;?></td>
			</tr>
			<?php
					if($opt1[2]=="1"){
						$sesuai2="V";
					}else{
						if($opt1[2]==""){
							$tsesuai2="";
						}else{
							$tsesuai2="V";
						}
					}
				?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">B</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S1</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai2;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai2;?></td>
			</tr>
			<?php
					if($opt1[3]=="1"){
						$sesuai3="V";
					}else{
						if($opt1[3]==""){
							$tsesuai3="";
						}else{
							$tsesuai3="V";
						}
						
					}
				?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">C</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S2</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai3;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai3;?></td>
			</tr>
			<?php
					if($opt1[4]=="1"){
						$sesuai4="V";
					}else{
						if($opt1[4]==""){
							$tsesuai4="";
						}else{
							$tsesuai4="V";
						}
					}
				?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">D</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S3</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai4;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai4;?></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">II</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">Transkrip Nilai</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000;"></td>
			</tr>
			<?php
				if($opt2[1]=="1"){
						$sesuai21="V";
					}else{
						if($opt2[1]==""){
							$tsesuai21="";
						}else{
							$tsesuai21="V";
						}
					}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">A</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">Diploma 1 / 2 / 3 / 4 *</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai21;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai21;?></td>
			</tr>
			<?php
				if($opt2[2]=="1"){
					$sesuai22="V";
				}else{
					if($opt2[2]==""){
						$tsesuai22="";
					}else{
						$tsesuai22="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">B</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S1</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai22;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai22;?></td>
			</tr>
			<?php
				if($opt2[3]=="1"){
					$sesuai23="V";
				}else{
					if($opt2[3]==""){
						$tsesuai23="";	
					}else{
						$tsesuai23="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">C</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S2</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai23;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai23;?></td>
			</tr>
			<?php
				if($opt2[4]=="1"){
					$sesuai24="V";
				}else{
					if($opt2[4]==""){
						$tsesuai24="";
					}else{
						$tsesuai24="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">D</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">S3</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai24;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai24;?></td>
			</tr>
			<?php
				if($opt3[1]=="1"){
					$sesuai31="V";
				}else{
					if($opt3[1]==""){
						$tsesuai31="";
					}else{
						$tsesuai31="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">III</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">Sertifikat Pelatihan</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai31;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai31;?></td>
			</tr>
			<?php
				if($opt3[2]=="1"){
					$sesuai32="V";
				}else{
					if($opt3[2]==""){
						$tsesuai32="";
					}else{
						$tsesuai32="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">IV</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">Referensi Kerja</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai32;?></td>
				<td style="border-bottom:solid 1px #000;  text-align:center;"><?php echo $tsesuai32;?></td>
			</tr>
			<?php
				if($opt3[3]=="1"){
					$sesuai33="V";
				}else{
					if($opt3[3]==""){
						$tsesuai33="";
					}else{
						$tsesuai33="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">V</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">Dokumen Lain, Sebutkan</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai33;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai33;?></td>
			</tr>
			<?php
				if($opt3[4]=="1"){
					$sesuai34="V";
				}else{
					if($opt3[4]==""){
						$tsesuai34="";
					}else{
						$tsesuai34="V";
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">VI</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; font-weight:bold; padding:5px;">Verifikasi Referensi</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center;"><?php echo $sesuai34;?></td>
				<td style="border-bottom:solid 1px #000; text-align:center;"><?php echo $tsesuai34;?></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">A</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000;"></td>
			</tr>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000; padding:5px;">B</td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;"></td>
				<td style="border-bottom:solid 1px #000;"></td>
			</tr>
			
		</table>
		<table style="margin-left:60px;">
			<tr>
				<td style="padding-top:20px;" width="400">Diketahui oleh,</td>
				<td style="padding-top:20px;">Diperiksa oleh</td>
			</tr>
			<tr>
				<td style="padding-top:100px;">(Kadiv P & U)</td>
				<td style="padding-top:100px; text-align:center;">(Staf P & U)</td>
			</tr>
		</table>
<?php	
	}
?>