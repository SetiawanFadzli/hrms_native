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
		
		while ($r=sql_fetch_array($sql)){
			$pritid=$r['aprid'];
			
			if($n != 0) echo "<div style=\"page-break-after: always;\"></div> <!-- Akhir page -->";
		
			$n++;
			
			$empid=$r['empid'];
			$name = $r['name_rq'];
			
			$position=$arempid[$empid]['positionid'];
			$position_ex=explode(",",$position);
			$position=$position_ex[1];
			
			list($divisionid,$division)=explode(",",$r['division_rq']);
			
			$countPerson=$r['numperson'];
			$position_app=$r['positionrequired'];
			$jobPlace=$r['jobPlace'];
			$education=$r['education'];
			$gender=$r['gender'];
			$descrp=$r['descr_job'];
			$gender_YearsMin=$r['gender_YearsMin'];
			$sectorExp=$r['sectorExp'];
			$sectorExp_YearsMin =$r['sectorExp_YearsMin'];
			$datefr=$r['datefr'];
			$datetl=$r['datetl'];
			
			if(strlen($n)==1){
				$noUrut="00".$n;
			}elseif(strlen($n==2)){
				$noUrut="0".$n;
			}else{
				$noUrut=$n;
			}
?>	
		<table cellpadding="0" cellspacing="0" style="font-size:12px;">
			<tr>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-top:solid 1px #000; font-size:12px; width:53px;">
					<img style="width:53; height:53;" src="image/logo/EMI.file" />
				</td>
				<td style="padding-left:200px; padding-right:200px; border:solid 1px #000; font-size:12px; text-align:center;">
					<h5>FORMULIR <BR/> PERMINTAAN PENAMBAHAN KARYAWAN (PPK)</h5>
				</td>
			</tr>
		</table>
		<table cellpadding="0" cellspacing="0" style="font-size:12px;">
			<tr>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:60; padding-right:69;">No. Dok : SDM/FOR/PSM/01-04</td>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:50; padding-right:50;">
					No. Revisi : 00
				</td>
				<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; padding-left:71; padding-right:52;">
					Tgl.Berlaku : 08 Mei 2006
				</td>
			</tr>
		</table>
		<br/>
		<table>
			<tr>
				<td>
					<table style="font-size:10px; border:solid 1px #000;">
						<tr>
							<td style="font-weight:bold; vertical-align:top;">No.</td>
							<td  style="font-weight:bold; vertical-align:top;">:</td>
							<td  height="30" style="font-weight:bold; vertical-align:top;"><?php echo $noUrut;?> / PPK / <?php echo date("Y");?> / <?php echo date("m");?></td>
						</tr>
						<tr>
							<td style="font-weight:bold;">
							</td>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
						</tr>
						<tr>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
						</tr>
					</table>
				</td>
				<td width="465"></td>
				<td>
					<table style="font-size:10px; border:solid 1px #000;">
						<tr>
							<td style="font-weight:bold; vertical-align:top;">Tanggal</td>
							<td  style="font-weight:bold; vertical-align:top;">:</td>
							<td width="75" height="30"  style="font-weight:bold; vertical-align:top;"><?php echo date("Y/m/d");?></td>
						</tr>
						<tr>
							<td style="font-weight:bold;">
							</td>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
						</tr>
						<tr>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
							<td style="font-weight:bold;"></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
					
		<table style="border:solid 1px #000;" cellspacing="0" cellpadding="0">
			<tr>
				<td style="padding-left:10px;">Kepada Yth. </td>
				<td   style="text-align:left;" >:</td>
				<td width="240"></td>
				<td style="text-align:left;">Dari</td>
				<td>:</td>
				<td width="240"><?php echo $name;?></td>
			</tr>
			<tr>
				<td height="30" style="padding-left:10px;">Kepala Divisi P & U</td>
				<td></td>
				<td></td>
				<td>Kepala Divisi</td>
				<td>:</td>
				<td><?php echo $division;?></td>
			</tr>
			<tr>
				<td height="30" colspan="6" style="padding-left:10px;">
					Dengan hormat,
				</td>
			</tr>
			<tr>
				<td width="320" height="60" colspan="6" style="padding-left:10px;">Sesuai dengan kebutuhan perusahaan, mohon dicarikan tambahan/ pengganti *) tenaga kerja dengan posisi dan kualifikasi sebagai berikut  :</td>
			</tr>
			<tr>
				<td height="60" colspan="2" style="border-top:solid 1px #000; padding-left:10px;">Jumlah/Posisi/tempat kerja</td>
				<td  style="border-top:solid 1px #000;">:</td>
				<td colspan="3"  style="border-top:solid 1px #000; align-text:left;">
					<?php
						if($countPerson<>""){
							echo $countPerson;
						}
						
						if($position_app<>""){
							echo " / ";
							echo $position_app;
						}
						
						if($jobPlace){
							echo " / ";
							echo $jobPlace;
						}
					?>
				</td>
			</tr>
			<tr>
				<td height="60" colspan="2" style="border-top:solid 1px #000; padding-left:10px;">Tingkat Pendidikan</td>
				<td  style="border-top:solid 1px #000;">:</td>
				<td colspan="3"  style="border-top:solid 1px #000;">
					<?php
						echo $education;
					?>
				</td>
			</tr>
			<tr>
				<td height="20" colspan="2" style="border-top:solid 1px #000; padding-left:10px;">Jenis Kelamin / Umur</td>
				<td  style="border-top:solid 1px #000;">:
				<?php
					if((strtolower($gender)=="male") || (strtolower($gender)=="1,male")){
						echo "Laki-laki";
					}elseif(strtolower($gender)=="2,female"){
						echo "Perempuan";
					}else{
						echo "-";
					}
				?>&nbsp;
				*) &nbsp; / &nbsp; &nbsp; &nbsp; &nbsp;  <?php echo $gender_YearsMin;?>  th</td>
				<td colspan="3"  style="border-top:solid 1px #000; text-align:left;">
					
				</td>
			</tr>
			<tr>
				<td height="20" colspan="2" style="border-top:solid 1px #000; padding-left:10px;">Pengalaman Kerja</td>
				<td  style="border-top:solid 1px #000;">: Bidang  :   &nbsp;       <?php echo $sectorExp;?>    &nbsp;&nbsp;                  Min.  : <?php echo $sectorExp_YearsMin;?>   th</td>
				<td colspan="3"  style="border-top:solid 1px #000; text-align:left;">
					
				</td>
			</tr>
			<tr>
				<td height="20" colspan="2" style="border-top:solid 1px #000; padding-left:10px;">Perkiraan tgl. dibutuhkan</td>
				<td  style="border-top:solid 1px #000;">: <?php echo $datefr . " s/d ". $datetl;?></td>
				<td colspan="3"  style="border-top:solid 1px #000; text-align:left;"></td>
			</tr>
			<tr>
				<td height="20" colspan="6" style="border-top:solid 1px #000; padding-left:10px;">Kualifikasi (sesuai dengan kriteria kualifikasi yang dijelaskan dalam dokumen ‘Uraian Pekerjaan’</td>
			</tr>
			<tr>
				<td height="100" colspan="2" style="border-top:solid 1px #000; vertical-align:top; padding-left:10px;">Syarat-syarat lain</td>
				<td  style="border-top:solid 1px #000;  vertical-align:top;">:</td>
				<td colspan="3"  style="border-top:solid 1px #000;">
					<?php
						echo $descrp;
					?>
				</td>
			</tr>
			<tr>
				<td style="border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000; text-align:center; padding-left:6px;" colspan="2" cellspacing="0" cellpadding="0">
					<table  cellspacing="0" cellpadding="0">
						<tr>
							<td height="100" style="vertical-align:top;">Menyetujui :</td>
						</tr>
						<tr>
							<td>( ________________ )</td>
						</tr>
						<tr>
							<td>Direktur ………………………</td>
						</tr>
					</table>
				</td>
				<td colspan="2" style="border-top:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; text-align:center; padding-left:88px;" colspan="2" cellspacing="0" cellpadding="0">
					<table>
						<tr>
							<td  height="100" style="vertical-align:top;" >Penerima :<br>
								Tgl :
							</td>
						</tr>
						<tr>
							<td>( _________________ )</td>
						</tr>
						<tr>
							<td>Divisi P & U</td>
						</tr>
					</table>
				</td>
				<td colspan="2"  colspan="2" style="border-top:solid 1px #000; border-bottom:solid 1px #000; text-align:center; padding-left:6px;" colspan="2" cellspacing="0" cellpadding="0">
					<table>
						<tr>
							<td  height="100" style="vertical-align:top; text-align:center; padding-left:10px;" >Yang Mengajukan Permintaan :</td>
						</tr>
						<tr>
							<td>(__________________ )</td>
						</tr>
						<tr>
							<td>Kepala Divisi</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td height="40" colspan="2" style="padding-left:10px;">Diisi oleh Staf P & U</td>
				<td></td>
				<td colspan="3"></td>
			</tr>
			<tr>
				<td colspan="2" style="padding-left:10px;">Selesai Tanggal</td>
				<td>:</td>
				<td colspan="3"></td>
			</tr>
			<tr>
				<td colspan="2" style="padding-left:10px;">Nama Calon Karyawan</td>
				<td>:</td>
				<td colspan="3"></td>
			</tr>
			<tr>
				<td colspan="2" style="padding-left:10px;">Pengganti dari</td>
				<td>:</td>
				<td colspan="3"></td>
			</tr>
		</table>
<?php
		}
	}
?>