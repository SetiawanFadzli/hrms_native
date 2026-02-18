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
	
	$id=getMyCookies("empidrct");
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
	
	$query="SELECT * FROM `tbrctphyfacanswa`";
	
	$WHERE="";
	
	if(getMyCookies("empidrct")<>'' or $_GET['view']<>""){
		if($_GET['view']<>""){
			$reqid=$_GET['view'];
		}else{
			$reqid=getMyCookies('empidrct');
		}
		
		$WHERE.=" WHERE `tbrctphyfacanswa`.`empid` = '$reqid'";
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
			
		$s="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$reqid'";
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
		
		$introvert=0;
		$ekstrovert=0;
		$sensing=0;
		$intuition=0;
		$thinking=0;
		$feeling=0;
		$judging=0;
		$perceiving=0;
?>	
		<table style="font-size:20px; margin-left:60px;">
			<tr>
				<td>NAMA :</td>
				<td width="300"><?php echo $name;?></td>
				<td>TTD :</td>
				<td></td>
			</tr>
		</table>
		<table style="font-size:8px; margin-left:60px;">
			<tr>
				<td style="text-align:center;" width="560">
					Di bawah ini ada 60 nomor. Masing-masing nomor memiliki dua pernyataan yang bertolak belakang (PERNYATAAN A & B). Pilihlah salah satu pernyataan yang paling sesuai 
				</td>
			</tr>
		</table>
		<table cellpadding="0" cellspacing="0" style="border:solid 1px #000; font-size:8px; margin-left:60px;">
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">NO</td>
				<td width="200" style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;">PERNYATAAN A</td>
				<td colspan="2" style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;">ISIAN</td>
				<td width="200" style="text-align:center; border-bottom:solid 1px #000;">PERNYATAAN B</td>
			</tr>
			<?php
				if($opt1[1]=="1"){
					$anw11="1";
					$perceiving++;
				}else{
					if($opt1[1]==""){
						$anw12="";
					}else{
						$anw12="1";
						$judging++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">1</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Spontan, Fleksibel, tidak diikat waktu</td>
				<td width="20" style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw11;?></td>
				<td width="20" style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw12;?></td>
				<td style="border-bottom:solid 1px #000;">Terencana dan memiliki deadline jelas</td>
			</tr>
			<?php
				if($opt1[2]=="1"){
					$anw21="1";
					$introvert++;
				}else{
					if($opt1[2]==""){
						$anw22="";
					}else{
						$anw22="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">2</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Lebih memilih berkomunikasi dengan menulis</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw21;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw22;?></td>
				<td style="border-bottom:solid 1px #000;">Lebih memilih berkomunikasi dengan bicara</td>
			</tr>
			<?php
				if($opt1[3]=="1"){
					$anw31="1";
					$judging++;
				}else{
					if($opt1[3]==""){
						$anw32="";
					}else{
						$anw32="1";
						$perceiving++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">3</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Tidak menyukai hal-hal yang bersifat mendadak dan di luar perencanaan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw31;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw32;?></td>
				<td style="border-bottom:solid 1px #000;">Perubahan mendadak tidak jadi masalah</td>
			</tr>
			<?php
				if($opt1[4]=="1"){
					$anw41="1";
					$thinking++;
				}else{
					if($opt1[4]==""){
						$anw42="";
					}else{
						$anw42="1";
						$feeling++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">4</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Obyektif</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw41;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw42;?></td>
				<td style="border-bottom:solid 1px #000;">Subyektif</td>
			</tr>
			<?php
				if($opt1[5]=="1"){
					$anw51="1";
					$ekstrovert++;
				}else{
					if($opt1[5]==""){
						$anw52="";
					}else{
						$anw52="1";
						$introvert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">5</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menemukan dan mengembangkan ide dengan mendiskusikannya</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw51;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw52;?></td>
				<td style="border-bottom:solid 1px #000;">Menemukan dan mengembangkan ide dengan merenungkan</td>
			</tr>
			<?php
				if($opt1[6]=="1"){
					$anw61="1";
					$intuition++;
				}else{
					if($opt1[6]==""){
						$anw62="";
					}else{
						$anw62="1";
						$sensing++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">6</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Bergerak dari gambaran umum baru ke detail</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw61;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw62;?></td>
				<td style="border-bottom:solid 1px #000;">Bergerak dari detail ke gambaran umum sebagai kesimpulan akhir</td>
			</tr>
			<?php
				if($opt1[7]=="1"){
					$anw71="1";
					$ekstrovert++;
				}else{
					if($opt1[7]==""){
						$anw72="";
					}else{
						$anw72="1";
						$introvert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">7</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berorientasi pada dunia eksternal (kegiatan, orang)</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw71;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw72;?></td>
				<td style="border-bottom:solid 1px #000;">Berorientasi pada dunia internal (memori, pemikiran, ide)</td>
			</tr>
			<?php
				if($opt1[8]=="1"){
					$anw81="1";
					$sensing++;
				}else{
					if($opt1[8]==""){
						$anw82="";
					}else{
						$anw82="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">8</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berbicara mengenai masalah yang dihadapi hari ini dan langkah-langkah praktis mengatasinya</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw81;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw82;?></td>
				<td style="border-bottom:solid 1px #000;">Berbicara mengenai visi masa depan dan konsep-konsep mengenai visi tersebut</td>
			</tr>
			<?php
				if($opt1[9]=="1"){
					$anw91="1";
					$feeling++;
				}else{
					if($opt1[9]==""){
						$anw92="";
					}else{
						$anw92="1";
						$thinking++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">9</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Diyakinkan dengan penjelasan yang menyentuh perasaan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw91;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw92;?></td>
				<td style="border-bottom:solid 1px #000;">Diyakinkan dengan penjelasan yang masuk akal</td>
			</tr>
			<?php
				if($opt1[10]=="1"){
					$anw101="1";
					$introvert++;
				}else{
					if($opt1[10]==""){
						$anw102="";
					}else{
						$anw102="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">10</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Fokus pada sedikit hobi namun mendalam</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw101;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw102;?></td>
				<td style="border-bottom:solid 1px #000;">Fokus pada banyak hobi secara luas dan umum</td>
			</tr>
			<?php
				if($opt1[11]=="1"){
					$anw111="1";
					$introvert++;
				}else{
					if($opt1[11]==""){
						$anw112="";
					}else{
						$anw112="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">11</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Tertutup dan mandiri</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw111;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw112;?></td>
				<td style="border-bottom:solid 1px #000;">Sosial dan ekspresif</td>
			</tr>
			<?php
				if($opt1[12]=="1"){
					$anw121="1";
					$perceiving++;
				}else{
					if($opt1[12]==""){
						$anw122="";
					}else{
						$anw122="1";
						$judging++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">12</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Aturan, jadwal dan target sangat mengikat dan membebani</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw121;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw122;?></td>
				<td style="border-bottom:solid 1px #000;">Aturan, jadwal dan target akan sangat membantu dan memperjelas tindakan</td>
			</tr>
			<?php
				if($opt1[13]=="1"){
					$anw131="1";
					$sensing++;
				}else{
					if($opt1[13]==""){
						$anw132="";
					}else{
						$anw132="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">13</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menggunakan pengalaman sebagai pedoman</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw131;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw132;?></td>
				<td style="border-bottom:solid 1px #000;">Menggunakan imajinasi dan perenungan sebagai pedoman</td>
			</tr>
			<?php
				if($opt1[14]=="1"){
					$anw141="1";
					$thinking++;
				}else{
					if($opt1[4]==""){
						$anw142="";
					}else{
						$anw142="1";
						$feeling++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">14</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berorientasi tugas dan job description</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw141;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw142;?></td>
				<td style="border-bottom:solid 1px #000;">Berorientasi pada manusia dan hubungan</td>
			</tr>
			<?php
				if($opt1[15]=="1"){
					$anw151="1";
					$introvert++;
				}else{
					if($opt1[15]==""){
						$anw152="";
					}else{
						$anw152="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">15</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Pertemuan dengan orang lain dan aktivitas sosial melelahkan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw151;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw152;?></td>
				<td style="border-bottom:solid 1px #000;">Bertemu orang dan aktivitas sosial membuat bersemangat</td>
			</tr>
			<?php
				if($opt1[16]=="1"){
					$anw161="1";
					$sensing++;
				}else{
					if($opt1[16]==""){
						$anw162="";
					}else{
						$anw162="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">16</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">SOP sangat membantu</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw161;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw162;?></td>
				<td style="border-bottom:solid 1px #000;">SOP sangat membosankan</td>
			</tr>
			<?php
				if($opt1[17]=="1"){
					$anw171="1";
					$thinking++;
				}else{
					if($opt1[17]==""){
						$anw172="";
					}else{
						$anw172="1";
						$feeling++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">17</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mengambil keputusan berdasar logika dan aturan main</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw171;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw172;?></td>
				<td style="border-bottom:solid 1px #000;">Mengambil keputusan berdasar perasaan pribadi dan kondisi orang lain</td>
			</tr>
			<?php
				if($opt1[18]=="1"){
					$anw181="1";
					$intuition++;
				}else{
					if($opt1[18]==""){
						$anw182="";
					}else{
						$anw182="1";
						$sensing++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">18</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Bebas dan dinamis</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw181;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw182;?></td>
				<td style="border-bottom:solid 1px #000;">Prosedural dan tradisional</td>
			</tr>
			<?php
				if($opt1[19]=="1"){
					$anw191="1";
					$judging++;
				}else{
					if($opt1[19]==""){
						$anw192="";
					}else{
						$anw192="1";
						$perceiving++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">19</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berorientasi pada hasil</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw191;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw192;?></td>
				<td style="border-bottom:solid 1px #000;">Berorientasi pada proses</td>
			</tr>
			<?php
				if($opt1[20]=="1"){
					$anw201="1";
					$introvert++;
				}else{
					if($opt1[20]==""){
						$anw202="";
					}else{
						$anw202="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">20</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Beraktifitas sendirian di rumah menyenangkan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw201;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw202;?></td>
				<td style="border-bottom:solid 1px #000;">Beraktifitas sendirian di rumah membosankan</td>
			</tr>
			<?php
				if($opt1[21]=="1"){
					$anw211="1";
					$perceiving++;
				}else{
					if($opt1[21]==""){
						$anw212="";
					}else{
						$anw212="1";
						$judging++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">21</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Membiarkan orang lain bertindak bebas asalkan tujuan tercapai</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw211;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw212;?></td>
				<td style="border-bottom:solid 1px #000;">Mengatur orang lain dengan tata tertib agar tujuan tercapai</td>
			</tr>
			<?php
				if($opt1[22]=="1"){
					$anw221="1";
					$intuition++;
				}else{
					if($opt1[22]==""){
						$anw222="";
					}else{
						$anw222="1";
						$sensing++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">22</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Memilih ide inspiratif lebih penting daripada fakta</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw221;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw222;?></td>
				<td style="border-bottom:solid 1px #000;">Memilih fakta lebih penting daripada ide inspiratif</td>
			</tr>
			<?php
				if($opt1[23]=="1"){
					$anw231="1";
					$thinking++;
				}else{
					if($opt1[23]==""){
						$anw232="";
					}else{
						$anw232="1";
						$feeling++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">23</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mengemukakan tujuan dan sasaran lebih dahulu</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw231;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw232;?></td>
				<td style="border-bottom:solid 1px #000;">Mengemukakan kesepakatan terlebih dahulu</td>
			</tr>
			<?php
				if($opt1[24]=="1"){
					$anw241="1";
					$judging++;
				}else{
					if($opt1[24]==""){
						$anw242="";
					}else{
						$anw242="1";
						$perceiving++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">24</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Fokus pada target dan mengabaikan hal-hal baru</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw241;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw242;?></td>
				<td style="border-bottom:solid 1px #000;">Memperhatikan hal-hal baru dan siap menyesuaikan diri serta mengubah target</td>
			</tr>
			<?php
				if($opt1[25]=="1"){
					$anw251="1";
					$sensing++;
				}else{
					if($opt1[25]==""){
						$anw252="";
					}else{
						$anw252="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">25</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Kontinuitas dan stabilitas lebih diutamakan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw251;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw252;?></td>
				<td style="border-bottom:solid 1px #000;">Perubahan dan variasi lebih diutamakan</td>
			</tr>
			<?php
				if($opt1[26]=="1"){
					$anw261="1";
					$perceiving++;
				}else{
					if($opt1[26]==""){
						$anw262="";
					}else{
						$anw262="1";
						$judging++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">26</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Pendirian masih bisa berubah tergantung situasi nantinya</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw261;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw262;?></td>
				<td style="border-bottom:solid 1px #000;">Berpegang teguh pada pendirian</td>
			</tr>
			<?php
				if($opt1[27]=="1"){
					$anw271="1";
					$sensing++;
				}else{
					if($opt1[27]==""){
						$anw272=="";
					}else{
						$anw272="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">27</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Bertindak step by step dengan timeframe yang jelas</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw271;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw272;?></td>
				<td style="border-bottom:solid 1px #000;">Bertindak dengan semangat tanpa menggunakan timeframe</td>
			</tr>
			<?php
				if($opt1[28]=="1"){
					$anw281="1";
					$ekstrovert++;
				}else{
					if($opt1[28]==""){
						$anw282="";
					}else{
						$anw282="1";
						$introvert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">28</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berinisiatif tinggi hampir dalam berbagai hal meskipun tidak berhubungan dengan dirinya</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw281;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw282;?></td>
				<td style="border-bottom:solid 1px #000;">Berinisiatif bila situasi memaksa atau berhubungan dengan kepentingan sendiri</td>
			</tr>
			<?php
				if($opt1[29]=="1"){
					$anw291="1";
					$introvert++;
				}else{
					if($opt1[29]==""){
						$anw292="";
					}else{
						$anw292="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">29</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Lebih memilih tempat yang tenang dan pribadi untuk berkonsentrasi</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw291;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw292;?></td>
				<td style="border-bottom:solid 1px #000;">Lebih memilih tempat yang ramai dan banyak interaksi / aktifitas</td>
			</tr>
			<?php
				if($opt1[30]=="1"){
					$anw301="1";
					$thinking++;
				}else{
					if($opt1[30]==""){
						$anw302="";
					}else{
						$anw302="1";
						$feeling++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">30</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menganalisa</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw301;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw302;?></td>
				<td style="border-bottom:solid 1px #000;">Berempati</td>
			</tr>
			<?php
				if($opt1[31]=="1"){
					$anw311="1";
					$introvert++;
				}else{
					if($opt1[31]==""){
						$anw312="";
					}else{
						$anw312="1";
						$ekstrovert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">31</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berpikir secara matang sebelum bertindak</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw311;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw312;?></td>
				<td style="border-bottom:solid 1px #000;">Berani bertindak tanpa terlalu lama berfikir</td>
			</tr>
			<?php
				if($opt1[32]=="1"){
					$anw321="1";
					$feeling++;
				}else{
					if($opt[32]==""){
						$anw322="";
					}else{
						$anw322="1";
						$thinking++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">32</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menghargai seseorang karena sifat dan perilakunya</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw321;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw322;?></td>
				<td style="border-bottom:solid 1px #000;">Menghargai seseorang karena skill dan faktor teknis</td>
			</tr>
			<?php
				if($opt1[33]=="1"){
					$anw331="1";
					$perceiving++;
				}else{
					if($opt1[33]==""){
						$anw332="";
					}else{
						$anw332="1";
						$judging++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">33</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Merasa nyaman bila situasi tetap terbuka terhadap pilihan-pilihan lain</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw331;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw332;?></td>
				<td style="border-bottom:solid 1px #000;">Merasa tenang bila semua sudah diputuskan</td>
			</tr>
			<?php
				if($opt1[34]=="1"){
					$anw341="1";
					$sensing++;
				}else{
					if($opt1[34]==""){
						$anw342="";
					}else{
						$anw342="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">34</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menarik kesimpulan dengan lama dan hati-hati</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw341;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw342;?></td>
				<td style="border-bottom:solid 1px #000;">Menarik kesimpulan dengan cepat sesuai naluri</td>
			</tr>
			<?php
				if($opt1[35]=="1"){
					$anw351="1";
					$ekstrovert++;
				}else{
					if($opt1[35]==""){
						$anw352="";
					}else{
						$anw352="1";
						$introvert++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">35</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mengekspresikan semangat</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw351;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw352;?></td>
				<td style="border-bottom:solid 1px #000;">Menyimpan semangat dalam hati</td>
			</tr>
			<?php
				if($opt1[36]=="1"){
					$anw361="1";
					$sensing++;
				}else{
					if($opt1[36]=="1"){
						$anw362="";
					}else{
						$anw362="1";
						$intuition++;
					}
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">36</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mengklarifikasi ide dan teori sebelum dipraktekkan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw361;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw362;?></td>
				<td style="border-bottom:solid 1px #000;">Memahami ide dan teori saat mempraktekkannya langsung</td>
			</tr>
			<?php
				if($opt1[37]=="1"){
					$anw371="1";
					$thinking++;
				}else{
					$anw372="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">37</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Melibatkan perasaan itu tidak profesional</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw371;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw372;?></td>
				<td style="border-bottom:solid 1px #000;">Terlalu kaku pada peraturan dan pekerjaan itu kejam</td>
			</tr>
			<?php
				if($opt1[38]=="1"){
					$anw381="1";
					$introvert++;
				}else{
					$anw382="1";
					$ekstrovert++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">38</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mencari kesempatan untuk berkomunikasi secara perorangan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw381;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw382;?></td>
				<td style="border-bottom:solid 1px #000;">Memilih berkomunikasi pada sekelompok orang</td>
			</tr>
			<?php
				if($opt1[39]=="1"){
					$anw391="1";
					$feeling++;
				}else{
					$anw392="1";
					$thinking++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">39</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Yang penting situasi harmonis terjaga</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw391;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw392;?></td>
				<td style="border-bottom:solid 1px #000;">Yang penting tujuan tercapai</td>
			</tr>
			<?php
				if($opt1[40]=="1"){
					$anw401="1";
					$perceiving++;
				}else{
					$anw402="1";
					$judging++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">40</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Ketidakpastian itu seru, menegangkan dan membuat hati lebih senang</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw401;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw402;?></td>
				<td style="border-bottom:solid 1px #000;">Ketidakpastian membuat bingung dan meresahkan</td>
			</tr>
			<?php
				if($opt1[41]=="1"){
					$anw411="1";
					$sensing++;
				}else{
					$anw412="1";
					$intuition++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">41</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Berfokus pada masa kini (apa yang bisa diperbaiki sekarang)</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw411;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw412;?></td>
				<td style="border-bottom:solid 1px #000;">Berfokus pada masa depan (apa yang mungkin dicapai di masa depan)</td>
			</tr>
			<?php
				if($opt1[42]=="1"){
					$anw421="1";
					$thinking++;
				}else{
					$anw422="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">42</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mempertanyakan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw421;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw422;?></td>
				<td style="border-bottom:solid 1px #000;">Mengakomodasi</td>
			</tr>
			<?php
				if($opt1[43]=="1"){
					$anw431="1";
					$sensing++;
				}else{
					$anw432="1";
					$intuition++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">43</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Secara konsisten mengamati dan mengingat detail</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw431;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw432;?></td>
				<td style="border-bottom:solid 1px #000;">Mengamati dan mengingat detail hanya bila berhubungan dengan pola</td>
			</tr>
			<?php
				if($opt1[44]=="1"){
					$anw441="1";
					$perceiving++;
				}else{
					$anw442="1";
					$judging++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">44</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Situasi last minute membuat bersemangat dan memunculkan potensi</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw441;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw442;?></td>
				<td style="border-bottom:solid 1px #000;">Situasi last minute sangat menyiksa, membuat stress dan merupakan kesalahan</td>
			</tr>
			<?php
				if($opt1[45]=="1"){
					$anw451="1";
					$introvert++;
				}else{
					$anw452="1";
					$ekstrovert++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">45</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Lebih suka komunikasi tidak langsung (telp, surat, e-mail)</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw451;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw452;?></td>
				<td style="border-bottom:solid 1px #000;">Lebih suka komunikasi langsung (tatap muka)</td>
			</tr>
			<?php
				if($opt1[46]=="1"){
					$anw461="1";
					$sensing++;
				}else{
					$anw462="1";
					$intuition++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">46</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Praktis</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw461;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw462;?></td>
				<td style="border-bottom:solid 1px #000;">Konseptual</td>
			</tr>
			<?php
				if($opt1[47]=="1"){
					$anw471="1";
					$judging++;
				}else{
					$anw472="1";
					$perceiving++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">47</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Perubahan adalah musuh</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw471;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw472;?></td>
				<td style="border-bottom:solid 1px #000;">Perubahan adalah semangat hidup</td>
			</tr>
			<?php
				if($opt1[48]=="1"){
					$anw481="1";
					$thinking++;
				}else{
					$anw482="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">48</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Sering dianggap keras kepala</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw481;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw482;?></td>
				<td style="border-bottom:solid 1px #000;">Sering dianggap terlalu memihak</td>
			</tr>
			<?php
				if($opt1[49]=="1"){
					$anw491="1";
					$feeling++;
				}else{
					$anw492="1";
					$thinking++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">49</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Bersemangat saat menolong orang keluar dari kesalahan dan meluruskan</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw491;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw492;?></td>
				<td style="border-bottom:solid 1px #000;">Bersemangat saat mengkritik dan menemukan kesalahan</td>
			</tr>
			<?php
				if($opt1[50]=="1"){
					$anw501="1";
					$perceiving++;
				}else{
					$anw502="1";
					$judging++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">50</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Bertindak sesuai situasi dan kondisi yang terjadi saat itu</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw501;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw502;?></td>
				<td style="border-bottom:solid 1px #000;">Bertindak sesuai apa yang sudah direncanakan</td>
			</tr>
			<?php
				if($opt1[51]=="1"){
					$anw511="1";
					$sensing++;
				}else{
					$anw512="1";
					$intuition++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">51</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menggunakan keterampilan yang sudah dikuasai</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw511;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw512;?></td>
				<td style="border-bottom:solid 1px #000;">Menyukai tantangan untuk menguasai keterampilan baru</td>
			</tr>
			<?php
				if($opt1[52]=="1"){
					$anw521="1";
					$ekstrovert++;
				}else{
					$anw522="1";
					$introvert++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">52</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Membangun ide pada saat berbicara</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw521;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw522;?></td>
				<td style="border-bottom:solid 1px #000;">Membangun ide dengan matang baru membicarakannya</td>
			</tr>
			<?php
				if($opt1[53]=="1"){
					$anw531="1";
					$sensing++;
				}else{
					$anw532="1";
					$intuition++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">53</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Memilih cara yang sudah ada dan sudah terbukti</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw531;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw532;?></td>
				<td style="border-bottom:solid 1px #000;">Memilih cara yang unik dan belum dipraktekkan orang lain</td>
			</tr>
			<?php
				if($opt1[54]=="1"){
					$anw541="1";
					$judging++;
				}else{
					$anw542="1";
					$perceiving++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">54</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Hidup harus sudah diatur dari awal</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw541;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw542;?></td>
				<td style="border-bottom:solid 1px #000;">Hidup seharusnya mengalir sesuai kondisi</td>
			</tr>
			<?php
				if($opt1[55]=="1"){
					$anw551="1";
					$thinking++;
				}else{
					$anw552="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">55</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Standar harus ditegakkan di atas segalanya (itu menunjukkan kehormatan dan harga diri)</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw551;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw552;?></td>
				<td style="border-bottom:solid 1px #000;">Perasaan manusia lebih penting dari sekadar standar (yang adalah benda mati)</td>
			</tr>
			<?php
				if($opt1[56]=="1"){
					$anw561="1";
					$judging++;
				}else{
					$anw562="1";
					$perceiving++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">56</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Daftar dan checklist adalah panduan penting</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw561;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw562;?></td>
				<td style="border-bottom:solid 1px #000;">Daftar dan checklist adalah tugas dan beban</td>
			</tr>
			<?php
				if($opt1[57]=="1"){
					$anw571="1";
					$thinking++;
				}else{
					$anw572="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">57</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Menuntut perlakuan yang adil dan sama pada semua orang</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw571;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw572;?></td>
				<td style="border-bottom:solid 1px #000;">Menuntut perlakuan khusus sesuai karakteristik masing-masing orang</td>
			</tr>
			<?php
				if($opt1[58]=="1"){
					$anw581="1";
					$thinking++;
				}else{
					$anw582="1";
					$feeling++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">58</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Mementingkan sebab-akibat</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw581;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw582;?></td>
				<td style="border-bottom:solid 1px #000;">Mementingkan nilai-nilai personal</td>
			</tr>
			<?php
				if($opt1[59]=="1"){
					$anw591="1";
					$perceiving++;
				}else{
					$anw592="1";
					$judging++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">59</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Puas ketika mampu beradaptasi dengan momentum yang terjadi</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw591;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw592;?></td>
				<td style="border-bottom:solid 1px #000;">Puas ketika mampu menjalankan semuanya sesuai rencana</td>
			</tr>
			<?php
				if($opt1[60]=="1"){
					$anw601="1";
					$ekstrovert++;
				}else{
					$anw602="1";
					$introvert++;
				}
			?>
			<tr>
				<td style="border-bottom:solid 1px #000; border-right:solid 1px #000;">60</td>
				<td width="200" style="border-bottom:solid 1px #000; border-right:solid 1px #000;">Spontan, Easy Going, fleksibel</td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw601;?></td>
				<td style="text-align:center; border-bottom:solid 1px #000; border-right:solid 1px #000;"><?php echo $anw602;?></td>
				<td style="border-bottom:solid 1px #000;">Berhati-hati, penuh pertimbangan, kaku</td>
			</tr>
			<tr>
				<td></td>
				<td colspan="4" style="font-size:15px; padding-top:10px; padding-bottom:10px;">TANDA TANGAN</td>
			</tr>
		</table>
		<page></page>
		<table style="font-size:20px; margin-left:60px;">
			<tr>
				<td>NAMA :</td>
				<td width="300"><?php echo $name;?></td>
				<td>TTD :</td>
				<td></td>
			</tr>
		</table>
		<table style="font-size:8px; margin-left:60px;">
			<tr>
				<td style="text-align:center;" width="560">
					Hasil dari jawaban Anda bisa dilihat di bawah ini. Kombinasi bisa dibuat dengan melihat prosentase dari dimensi yang berlawanan. Misal INFP berarti Prosentase Introvert lebih besar daripada Ekstrovert; Intuition lebih besar daripada Sensing; Feeling lebih besar daripada Thinking; dan Perceiving lebih besar daripada Judging. Begitu juga dengan yang lain. Interpretasi hasil tes dapat dilihat di www.nafismudrika.wordpress.com
				</td>
			</tr>
		</table>
		<table cellspacing="0" cellpadding="0" style="font-size:8px; margin-left:60px;">
			<tr>
				<td style="background-color:#4682B4;">NO</td>
				<td colspan="4" style="text-align:center; background-color:#4682B4;">DIMENSI</td>
				<td style="background-color:#4682B4;">STATUS</td>
			</tr>
			<tr>
				<td style="background-color:#B0C4DE;">1</td>
				<?php
					$introvert=round(($introvert * 100) / 15);
					$ekstrovert=round(($ekstrovert * 100) / 15);
					
					$status1=$introvert + $ekstrovert;
					
					if($status1==100){
						$status1="OK";
					}else{
						$status1="CEK ULANG";
					}
					
				?>
				<td style="background-color:#FF8C00; font-weight:bold;" width="230">INTROVERT (I) </td>
				<td width="20" style="background-color:#ADFF2F;"><?php echo $introvert;?> %</td>
				<td width="20" style="background-color:#ADFF2F;"><?php echo $ekstrovert;?> %</td>
				<td style="background-color:#FFD700; font-weight:bold;" width="230"> (E) EKSTROVERT</td>
				<td style="background-color:#B0C4DE;"><?PHP ECHO $status1;?></td>
			</tr>
			<?php
				$sensing=round(($sensing * 100) / 15);
				$intuition=round(($intuition * 100) / 15);
				
				$status2=$sensing + $intuition;
				
				if($status2==100){
					$status2="OK";
				}else{
					$status2="CEK ULANG";
				}	
			?>
			<tr>
				<td style="background-color:#B0C4DE;">2</td>
				<td style="background-color:#FF8C00; font-weight:bold;" width="200">SENSING (S) </td>
				<td style="background-color:#ADFF2F;"><?php echo $sensing;?> %</td>
				<td style="background-color:#ADFF2F;"><?php echo $intuition;?> %</td>
				<td style="background-color:#FFD700; font-weight:bold;" width="200"> (N) INTUITION</td>
				<td style="background-color:#B0C4DE;"><?php echo $status2;?></td>
			</tr>
			<?php
				$thinking=round(($thinking * 100) / 15);
				$feeling=round(($feeling * 100) / 15);
				
				$status3=$thinking + $feeling;
				
				if($status3==100){
					$status3="OK";
				}else{
					$status3="CEK ULANG";
				}
			?>
			<tr>
				<td style="background-color:#B0C4DE;">3</td>
				<td style="background-color:#FF8C00; font-weight:bold;" width="200">THINKING (T) </td>
				<td style="background-color:#ADFF2F;"><?php echo $thinking;?> %</td>
				<td style="background-color:#ADFF2F;"><?php echo $feeling;?> %</td>
				<td style="background-color:#FFD700; font-weight:bold;" width="200"> (F) FEELING</td>
				<td style="background-color:#B0C4DE;"><?php echo $status3;?></td>
			</tr>
			<?php
				$judging=round(($judging * 100) / 15);
				$perceiving=round(($perceiving * 100) / 15);
				
				$status4=$judging + $perceiving;
				
				if($status4==100){
					$status4="OK";
				}else{
					$status4="CEK ULANG";
				}
			?>
			<tr>
				<td style="background-color:#B0C4DE;">4</td>
				<td style="background-color:#FF8C00; font-weight:bold;" width="200">JUDGING (J)</td>
				<td style="background-color:#ADFF2F;"><?php echo $judging;?> %</td>
				<td style="background-color:#ADFF2F;"><?php echo $perceiving;?> %</td>
				<td style="background-color:#FFD700; font-weight:bold;" width="200"> (P) PERCEIVING</td>
				<td style="background-color:#B0C4DE;"><?php echo $status4;?></td>
			</tr>
		</table>
		<br/>
		<table bgcolor="#ADFF2F" style="font-size:45px; padding-left:210px; padding-right:235px; padding-top:10px; padding-bottom:10px; margin-left:60px;">
			<tr>
				<td>
					<?php
						$kodeid="";
						
						if($introvert > $ekstrovert){
							echo "I";
							$kodeid.="I";
						}else{
							echo "E";
							$kodeid.="E";
						}
					?>
				</td>
				<td>
					<?php
						if($sensing > $intuition){
							echo "S";
							$kodeid.="S";
						}else{
							echo "N";
							$kodeid.="N";
						}
					?>
				</td>
				<td>
					<?php
						if($thinking > $feeling){
							echo "T";
							$kodeid.="T";
						}else{
							echo "F";
							$kodeid.="F";
						}
					?>
				</td>
				<td>
					<?php
						if($judging > $perceiving){
							echo "J";
							$kodeid.="J";
						}else{
							echo "P";
							$kodeid.="P";
						}
					?>
				</td>
			</tr>
		</table>
		<br/>
		<table style="font-size:8px; text-align:center; margin-left:60px;">
			<tr>
				<td style="color:#FF4500;" width="560">
					*Jangan mengganti rumus atau mengubah tata letak karena dapat mengubah hasil skoring. Status "OK" berarti pengisian benar, jika status "CEK ULANG" berarti ada kesalahan pengisian dan hasil tes tidak valid
				</td>
			</tr>
			<tr>
				<td>
					Disusun oleh Nafis Mudrika, S.Psi (www.nafismudrika.wordpress.com) Saran & Kritik: nafismudrika@yahoo.com
				</td>
			</tr>
		</table>
		<br/>
		<?php
			$s="SELECT * FROM `tbrctphychaa` WHERE `idCode`='$kodeid'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
		?>
		<table style="font-size:10px; margin-left:60px;">
			<tr>
				<td style="font-weight:bold; vertical-align:top;" height="60">
					<h4>
						<?php
							echo $d['nameCode'];
						?>
					</h4>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold;">
					<?php
						if($d['descr']==""){
							echo "";
						}else{
					?>
							Keterangan <br/>
						<?php
							echo $d['descr'];
						}
						?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold;">
					<?php
						if($d['saranPengembangan']==""){
							echo "";
						}else{
					?>
							Saran Pengembangan <br/>
						<?php
							echo $d['saranPengembangan'];
						}	
						?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold;" width="650">
					<?php
						if($d['saranProfesi']==""){
							echo "";
						}else{
					?>
							Saran Profesi <br/>
						<?php
							echo $d['saranProfesi'];
						}
						?>
				</td>
			</tr>
			<tr>
				<td style="font-weight:bold;">
					<?php
						if($d['pasanganPartner']==""){
						
						}else{
					?>
							Pasangan Partner :
						<?php
							echo $d['pasanganPartner'];
						}
						?>
				</td>
			</tr>
		</table>
<?php
	}
?>