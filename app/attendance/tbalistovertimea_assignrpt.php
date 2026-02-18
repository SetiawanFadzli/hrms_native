<?php

define('_MPDF_PATH','mpdf60/'); //sesuaikan dengan root folder anda
include(_MPDF_PATH . "mpdf.php"); //includekan ke file mpdf
$mpdf=new mPDF('utf-8', 'A4'); // Create new mPDF Document

mysql_connect("localhost","root","123");
mysql_select_db("hr_hrms_emi");

$S="SELECT * FROM `tbaovertimea_assign` WHERE `noletter`='".$_GET['idnoletter']."'";
$Q=mysql_query($S);
$D=mysql_fetch_array($Q);
$arr_immediate=array();
$arr_divisionname=array();
$empid_attendee=array();
$empid_attendee=explode(",",$D['empid']);
$peserta=array();
$name_spv_new="";
$idx_ulang=0;
$i_idx=0;
$list_spv="";



for($i=0;$i<count($empid_attendee);$i++){
	global $empid_attendee;global $hasil_spv;
	
	$emp=$empid_attendee[$i];
	$S="SELECT `tbempinfa`.`supervisor` ,`tbempinfa`.`divisionid` FROM `tbempinfa`  WHERE `tbempinfa`.`empid`='$emp' ";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q);
	
	$S_spv="SELECT * FROM `tbempinfa`  WHERE `tbempinfa`.`empid`='".$D['supervisor']."'";
	$Q_spv=mysql_query($S_spv);
	$D_spv=mysql_fetch_array($Q_spv);
	$name_spv[$i]=$D_spv['firstname']." ".$D_spv['midname']." ".$D_spv['lastname'];
	
	if($name_spv_new<>$name_spv[$i]){
		$idx_ulang++;
		$i_idx=0;
	}
	
	$peserta[$idx_ulang][$i_idx]=array("emp"=>$emp);
	$name_spv_new=$name_spv[$i];
	
	$i_idx++;
}



// exit;
for($IDX=1;$IDX<=$idx_ulang;$IDX++){
	$S="SELECT * FROM `tbaovertimea_assign` WHERE `noletter`='".$_GET['idnoletter']."'";
	$Q=mysql_query($S);
	$D=mysql_fetch_array($Q);
?>
	<div style="page-break-after:always">
		<table  width="700px" cellpadding="0" cellspacing="0">
			<tr>
				<td colspan="4" style="border:solid 1px black; text-align:center; font-size:12px; valign-text:top;" height="30px"><strong>SURAT PENUGASAN LEMBUR (SPL)</strong></td>
			</tr>
			<tr>
				<td colspan="2" style="border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" width="50px">&nbsp;Tanggal SPL : <?php echo date("Y M d",strtotime($D['spldate']));?></td>
				<td colspan="2" style="border-right:solid 1px black;border-bottom:solid 1px black;">
					<table>
						<tr>
							<td rowspan="3" width="300px">Lembur pada waktu</td>
						</tr>
						<tr>
							<td>Hari Kerja</td>
							<td>:</td>
							<td style="border:solid 1px black" width="30px"></td>
						</tr>
						<tr>
							<td>Hari Libur</td>
							<td>:</td>
							<td style="border:solid 1px black" width="30px"></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; " >
					<table>
						<tr>
							<td>Proyek</td>
							<td>:</td>
						</tr>
						<tr>
							<td>Corporate</td>
							<td>:</td>
						</tr>
					</table>
				</td>
				<td colspan="2" style="border-right:solid 1px black;border-bottom:solid 1px black;" width="500px">&nbsp;Lembur pada hari/tanggal : <?php echo date("Y M d",strtotime($D['startdate']));?></td>
			</tr>
			<tr>
				<td colspan="4" style="border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:top;" height="130px">
					<table>
						<tr>
							<td>
								&nbsp;Uraian Tugas Lembur : 
							</td>
						</tr>
						<tr>
							<td>
								&nbsp;
								<?php 
									echo $D['descr'];
								?>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="4" style="border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:top;" height="60px;">&nbsp;Memberikan perintah lembur kepada:</td>
			</tr>
			<tr>
				<td colspan="4" style="border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">
					<table cellpadding="0" cellspacing="0" width="700px">
						<tr>
							<td rowspan="2" width="100px;" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">No</td>
							<td rowspan="2" width="250px;" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Nama Karyawan</td>
							<td rowspan="2" width="250px;" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Jabatan</td>
							<td width="250px;" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" colspan="2">Jam Lembur</td>
							<td rowspan="2" width="390px;" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Keterangan</td>
						</tr>
						<tr>
							<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" width="100px">Mulai</td>
							<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" width="100px">Berakhir</td>
						</tr>
				<?php
						$pecah_peserta=explode(",",$D['empid']);
						// $jumlah_peserta=count($pecah_peserta);
						$jumlah_peserta=count($peserta[$IDX]);
						if($jumlah_peserta<10){
							$jumlah_peserta=10;
						}
						$no=0;
						for($i=1;$i<=$jumlah_peserta;$i++){
							$empid_peserta = $peserta[$IDX][$i - 1]["emp"];
							$S2="SELECT * FROM `tbempinfa` WHERE `empid`='".$empid_peserta."'";
							$Q2=mysql_query($S2);
							$D2=mysql_fetch_array($Q2);
							
							if($D2){
								$no++;
								$jamin=$D['hour_in'];
								$jamout=$D['hour_out'];
							}else{
								$no="";
								$jamin="";
								$jamout="";
							}
							
							list($posid,$posname)=explode(",",$D2['positionid']);
				?>
								<tr>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"><?php echo $no;?></td>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"><?php echo $D2['firstname']." ".$D2['midname']." ".$D2['lastname'];?></td>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"><?php echo $posname;?></td>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"><?php echo $jamin;?></td>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"><?php echo $jamout;?></td>
									<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" height="30px"></td>
								</tr>
				<?php
							if($D2['supervisor']<>""){
								$DSPV=$D2['supervisor'];
							}
							// echo "160 =>".$D2['supervisor']."<br/>";
						}
						// echo "161 =>".$DSPV."<br/>";
								?>

				</table>
					</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Diajukan oleh:</td>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Disetujui oleh:</td>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;" colspan="2">Diketahui Oleh</td>
				</tr>
				<tr>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;"></td>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;"></td>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">Kepala Divisi</td>
					<td style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black;">SDM</td>
				</tr>
				<tr>
					<td height="100px" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:bottom; text-align:left;" height="80px">
						&nbsp;Nama : <?php echo $D['username'];?>
					</td>
					<tD height="100px" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:bottom; text-align:left;">
						&nbsp;Nama :
						<?php
							$S_task="SELECT * FROM `tbempinfa` WHERE `empid`='".$DSPV."'";
							$Q_task=mysql_query($S_task);
							$D_task=mysql_fetch_array($Q_task);
							
							echo $D_task['firstname']." ".$D_task['midname']." ".$D_task['lastname']; 
						?>
					</td>
					<td height="100px" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:bottom; text-align:left;">
						&nbsp;Nama :
					</td>
					<td height="100px" style="text-align:center;border-left:solid 1px black;border-right:solid 1px black;border-bottom:solid 1px black; vertical-align:bottom; text-align:left;">
						&nbsp;Nama : 
					</td>
				</tr>
			</table>
			</div>
<?php
}
// exit;
//Batas file sampe sini
$html = ob_get_contents(); //Proses untuk mengambil hasil dari OB..
ob_end_clean();
//$stylesheet = file_get_contents('css/zebra.css');
//Here convert the encode for UTF-8, if you prefer the ISO-8859-1 just change for $mpdf->WriteHTML($html);
$mpdf->WriteHTML($stylesheet,1);
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output($nama_dokumen.".pdf" ,'I');
exit;
?>