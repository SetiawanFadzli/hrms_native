<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	 include "function_file/function_Pembulatan.php";
	include "function_file/function_getsys.php";
	
	function base_url(){
		$curl = 'http'.(isset($_SERVER['HTTPS'])?'s':'').'://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		$urls = parse_url($curl);
		
		$scheme = $urls["scheme"];
		$host  =$urls["host"];
		list($blank, $subhost) = explode("/", $urls["path"]);
		$port = $urls["port"];
		$query = $urls["query"];
		
		// true script by Rahim
		// $url = $scheme . "://" . $host . "/" . $subhost . "/";
		
		
		return $url;
	}
	 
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
	$companyid=getMyCookies("companyidpay");
	$empid=getMyCookies("empid");
	$companyid=getMyCookies("companyidpay");
	$companyid_e=explode(",",$companyid);
	$id_company=$companyid_e[0];
	$periode=getMyCookies("periode");
	$month_tl_array=array("1"=>"01","02","03","04","05","06","07","08","09","10","11","12");
	$month_fr_array=array("1"=>"12","01","02","03","04","05","06","07","08","09","10","11");
	
	
	if($month_fr_array[$periode]=="12"){
		$yearfr=date("Y") - 1;
	}else{
		$yearfr=date("Y");
	}
	$datefr=$yearfr."-".$month_fr_array[$periode]."-".$cut1;
	$datetl=date("Y")."-".$month_tl_array[$periode]."-".$cut2;
	
	$s="select * from `tbtcompanya` where `companyid`='$id_company'";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$fullname=$d['companyname'];
	$npwp=$d['npwp'];
	$address1=$d['address1'];
	$notelp=$d['telp'];
	$email=$d['email'];
	$city=$d['city'];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$v_id="";
	$s="select * from `tbemptaxstatusa` order by datet desc ";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		if($v_id != $d['empid'] && $datetl <= $d["datet"]){
			$arr_tax_status[$d['empid']]=array("taxStatus"=>$d['maritalcid']);
			$v_id=$d['empid'];
		}
	}
	
	if($empid<>""){
		$where="and (`tbempinfa`.`empid`='$empid')";
		$where2="and ([tbempinfa].[empid]='$empid')";
	}else{
		$where="";
		$where2="";
	}	
	
	$s="SELECT * FROM `tbpayprocessa` INNER JOIN `tbempinfa` ON `tbpayprocessa`.`empid`=`tbempinfa`.`empid` INNER JOIN `tbemppersinfa` ON `tbpayprocessa`.`empid`=`tbemppersinfa`.`empid` where   (`tbempinfa`.`companyid`='$companyids') and (`tbpayprocessa`.`datefr`='$datefr' and `tbpayprocessa`.`datetl`='$datetl') ".$where;
	$s2="SELECT * FROM [tbpayprocessa] INNER JOIN [tbempinfa] ON [tbpayprocessa].[empid] = [tbempinfa].[empid] INNER JOIN [tbemppersinfa] ON [tbpayprocessa].[empid] = [tbemppersinfa].[empid] where ([tbempinfa].[companyid]='$companyids') and ([tbpayprocessa].[datefr]='$datefr' and [tbpayprocessa].[datetl]='$datetl') ".$where2;
	$q=sql_query($s,$s2);
	
	while($r=sql_fetch_array($q)){
		$n++;
		
		$taxid=$r['taxid'];
		$citizenid=$r['citizenid'];
		$nameid=$r['firstname']." " .$r['midname']." ".$r['lastname'];
		$address=$r['address1'];
		$gender=$r['genderid'];
		$titleid=$r['titleid'];
		$titleid_e=explode(",",$titleid);
		$title_name=$titleid_e[1];
		switch(strlen($n)){
			case 1 : $noTrans = "0000".$n ; break;
			case 2 : $noTrans = "000".$n; break;
			case 3 : $noTrans = "00".$n; break;
			case 4 : $noTrans = $n; break;
		}
		$tax_status=$arr_tax_status[$r['empid']]['taxStatus'];
		
		$joindate=$r['rejoin_date'];
		$year_joindate=substr($joindate,0,4);
		$empstsid=$r['empstsid'];
?>
<style>
td{
	font-family: arial;	
	font-size: 12px;	
}
</style>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td width="773" style="border-bottom:dashed 0.5px #000;" height="14" valign="top"><font style="color:#999; font-size: 14px; font-weight: bold;">a r e a &nbsp; &nbsp;s t a p l e s</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td width="727">
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="top" width="200">
    	<?php
			$logo=base_url() . "report/payroll/logo.jpg";
		?>
    	<img style="margin-bottom: 6px;" height="75" width="75" src="<?php echo $logo; ?>"> 
        <br />
        <strong>KEMENTRIAN KEUANGAN RI<br />
        DIREKTORAT JENDRAL PAJAK</strong>
    </td>
    <td>
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="margin: 0; padding: 0;">
                <table cellpadding="0" cellspacing="0" width="580">
                  <tr>
                    <td style="font-size:14px; font-weight: bold;border-right: solid 1px #000; border-left: solid 1px #000;" align="center" width="330" valign="top">
                        BUKTI PEMOTONGAN PAJAK PENGHASILAN<br />				
                        PASAL 21 BAGI PEGAWAI TETAP ATAU<br/>
                        PENERIMA PENSIUN ATAU TUNJANGAN HARI<br/>
                        TUA/JAMINAN HARI TUA BERKALA
                    </td>
                    <td align="right" width="230" valign="top">
                        <table cellpadding="1" cellspacing="2" align="right">
                          <tr>
                              <td  width="6" height="5" style="border-left: solid 1px #000; border-top: solid 1px #000; border-right: solid 1px #000; border-bottom: solid 1px #000;"></td>
                              <td bgcolor="#000" width="10" height="5"></td>
                              <td width="6" height="5" style="border-left: solid 1px #000; border-top: solid 1px #000; border-right: solid 1px #000; border-bottom: solid 1px #000;"></td>
                              <td bgcolor="#000" width="10" height="5"></td>
                          </tr>
                        </table>
                        <table cellpadding="0" cellspacing="0" align="right">
                          <tr>
                              <td align="right" height="5"></td>
                          </tr>
                          <tr>
                              <td align="right" style="font-size:14px;">
                              <strong>FORMULIR 1721 - A1</strong>
                              <p style="font-size: 9px; text-align: left;">
                                  Lembar ke-1 : Untuk Penerima Penghasilan<br />
                                  Lembar ke-2 : untuk Pemotong
                              </p>
                              </td>
                          </tr>
                        </table>
                    </td>
                  </tr>
                </table>
            </td>
          </tr>
          <tr>
            <td style="margin: 0; padding: 0;">
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="border: 1px solid #000; border-top: none; border-bottom: none;" height="8" width="330">
                    
                    </td>
                    <td width="90"></td>
                    <td rowspan="2" width="135" valign="top">
                        <table cellpadding="0" cellspacing="0" align="center">
                          <tr>
                            <td align="center" style="font-size: 9px; padding-top: 3px;">
                                <strong>MASA PEROLEHAN<br/>PENGHASILAN [mm - mm]</strong>
                            </td>
                          </tr>
                          <?php
                            if (substr($r['hiredate'], 0, 4) != $yearfr){
                                $masa=1;
                            }else{
                                $masa=substr($r['hiredate'], 5, 2);
                            }
							
                            if (substr($r['resigndate'], 0, 4) != $yearfr){
                                $masa2=1;
                            }else{
                                $masa2=substr($r['resigndate'], 5, 2);
                            }
                          ?>
                          <tr>
                            <td style="font-size: 9px;">
                                <font style="font-size: 8px; color:#0CF;">H-02 &nbsp; <?php echo $masa;?>&nbsp; - <?php echo $masa2;?>
                            </td>
                          </tr>
                        </table>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" style="border: 1px solid #000; border-bottom: none;" height="25">
                        <table cellpadding="0" cellspacing="0">
                          <tr>
                            <td style="font-size:12px; padding-left: 8px;"><strong>NOMOR :</strong></td>
                            <td style="font-size: 8px; padding-top: 6px; color:#0CF;">H.01</td>
                            <td style="font-size:13px;" align="center" width="22">
                                1
                             </td>
                            <td style="font-size:16px;">
                                <strong>.</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="22">
                                1
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>-</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="35">
                                
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>.</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="35">
                                
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>-</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="150">
                                
                             </td>
                          </tr>
                          <tr>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                          </tr>
                        </table>
                    </td>
                    <td>
                    </td>
                  </tr>
                </table>
            </td>
          </tr>
        </table>
	</td>
  </tr>
  <tr>
    <td height="20" colspan="2" style="padding: 0; margin: 0;">
    	<table cellpadding="0" cellspacing="0" style="border: solid 1px #000; padding: 5px 10px 0 5px;">
          <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="60" style="font-size:10px; font-weight: bold;">
                        NPWP<br/>PEMOTONG
                    </td>
                    <td width="5" style="font-size:12px; font-weight: bold;">
                        :
                    </td>
                    <td width="20" style="font-size: 8px; color: #0CF; padding-top: 8px;">
                        H.03
                    </td>
                    <td width="200" style="font-size:12px;">
                        
                    </td>
                    <td width="3" style="font-size:14px;">
                        -
                    </td>
                    <td width="50" style="font-size:12px;">
                        
                    </td>
                    <td width="3" style="font-size:14px;">
                        <strong>.</strong>
                    </td>
                    <td width="50" style="font-size:12px;">
                        
                    </td>
                  </tr>
                  <tr style="height:1px; overflow: hidden;">
                    <td colspan="3"></td>
                    <td style="border-top: 1px solid #000;"></td>
                    <td></td>
                    <td style="border-top: 1px solid #000;"></td>
                    <td></td>
                    <td style="border-top: 1px solid #000;"></td>
                  </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="60" style="font-size:10px; font-weight: bold;">
                        NAMA<br/>PEMOTONG
                    </td>
                    <td width="5" style="font-size:12px; font-weight: bold;">
                        :
                    </td>
                    <td width="20" style="font-size: 8px; color: #0CF; padding-top: 8px;">
                        H.04
                    </td>
                    <td width="656" style="font-size:12px;">
                        
                    </td>
                  </tr>
                  <tr>
                    <td colspan="3" style="height:1px;"></td>
                    <td style="border-top: 1px solid #000;"></td>
                  </tr>
                </table>
            </td>
          </tr>
		</table>
    </td>
  </tr>
</table>

<br/>
<font style="font-size:10px"><strong>A. IDENTITAS PENERIMA PENGHASILAN YANG DIPOTONG</strong><br/>
<table style="border:solid 1px #000; margin: 0; padding: 0 0 5px 0;" cellspacing="0" cellpadding="0">	
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 5px 10px;"><strong>1.</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="48"><strong>NPWP</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="7" align="center"><strong>:</strong></td>
    <td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;" width="15">A.01</td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="183">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000;" width="190">
            	<strong></strong>
            </td>
            <td style="font-size: 14px;"><strong>-</strong></td>
            <td style="border-bottom: 1px solid #000;" width="50">
            	<strong></strong>
            </td>
            <td style="font-size: 14px;"><strong>.</strong></td>
            <td style="border-bottom: 1px solid #000;" width="50">
            	<strong></strong>
            </td>
          </tr>
        </table>
    </td>
    <td style="font-size: 9px; padding: 5px 4px 5px 20px;"><strong>6.</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" colspan="5"><strong>STATUS / JUMLAH TANGGUNGAN KELUARGA UNTUK PTKP</strong></td>
  </tr>	
  <tr>
    <td style="font-size: 9px; padding: 0 4px 0 10px;"><strong>2.</strong></td>
    <td style="font-size: 9px;"><strong>NIK/NO<br />PASPOR</strong></td>
    <td style="font-size: 9px;" align="center" valign="bottom"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="15">A.02</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;">
    	<strong></strong>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"> </td>
    <td colspan="5">
    	<table cellpadding="0" cellspacing="0" style="margin: 0; padding: 0;">
          <tr>
            <td style="font-size: 9px;"><strong>K/</strong></td>
            <td width="25"></td>
            <td width="40"></td>
            <td style="font-size: 9px;"><strong>TK/</strong></td>
            <td width="25"></td>
            <td width="40"></td>
            <td style="font-size: 9px;"><strong>HB/</strong></td>
            <td width="25"></td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size: 8px; color:#0CF;">A.07</td>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size: 8px; color:#0CF;">A.08</td>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size: 8px; color:#0CF;">A.09</td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 0 4px 0 10px;"><strong>3.</strong></td>
    <td style="font-size: 9px;"><strong>NAMA</strong></td>
    <td style="font-size: 9px;" align="center"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="15">A.03</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;">
    	<strong></strong>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"><strong>7.</strong></td>
    <td style="font-size: 9px;" width="80"><strong>NAMA JABATAN</strong></td>
    <td width="14" align="center" style="font-size: 9px;"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="17">A.10</td>
    <td width="193" style="font-size: 9px; border-bottom: 1px solid #000;">
    	<strong></strong>
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 8px 4px 0 10px;"><strong>4.</strong></td>
    <td style="font-size: 9px; padding-top: 8px;"><strong>ALAMAT</strong></td>
    <td style="font-size: 9px; padding-top: 8px;" align="center"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding-top: 23px;" width="15">A.04</td>
    <td style="font-size: 9px; padding-top: 8px; border-bottom: 1px solid #000;">
    	<strong></strong>
    </td>
    <td style="font-size: 9px; padding: 8px 4px 0 20px;"><strong>8.</strong></td>
    <td style="font-size: 9px; padding-top: 8px;"><strong>KARYAWAN ASING</strong></td>
    <td width="14" align="center" style="font-size: 9px; padding-top: 8px;"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding: 8px 0 0 30px;" colspan="2">A.11
    <strong><img src="report/payroll/border.png" width="23" height="18" />
    <span style="font-size: 9px; color: #000;">&nbsp; YA</span></strong>
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="padding: 0 4px 0 10px;"></td>
    <td></td>
    <td></td>
    <td style="font-size: 8px;padding-top: 15px;"> </td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;">
    	<strong></strong>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"><strong>9.</strong></td>
    <td colspan="5">
    	<table cellspacing="0" cellspacing="0">
          <tr>
          	<td style="font-size: 9px;">
            	<strong>KODE NEGARA DOMISILI</strong>
            </td>
    		<td style="font-size: 9px;" align="center">
            	<strong>:</strong>
            </td>
    		<td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="17">A.12</td>
    		<td style="font-size: 9px; border-bottom: 1px solid #000;" width="50">
    			<strong></strong>
    		</td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 10px 4px 0 10px;"><strong>5.</strong></td>
    <td colspan="10" style="padding: 10px 0 0 0;">
    	<table cellspacing="0" cellspacing="0">
          <tr>
          	<td style="font-size: 9px;">
            	<strong>JENIS KELAMIN</strong>
            </td>
    		<td style="font-size: 9px;" align="center">
            	<strong>:</strong>
            </td>
    		<td style="font-size: 8px; color:#0CF; " width="15">A.05</td>
    		<td style="font-size: 9px; padding: 0 10px 0 5px;">
    			<strong><img src="report/payroll/border.png" width="23" height="18" /> &nbsp; LAKI-LAKI</strong>
    		</td>
    		<td style="font-size: 8px; color:#0CF; " width="15">A.06</td>
    		<td style="font-size: 9px; padding: 0 10px 0 5px;">
    			<strong><img src="report/payroll/border.png" width="23" height="18" /> &nbsp; PEREMPUAN</strong>
    		</td>
          </tr>
        </table>
    </td>
  </tr>
</table>

<br/>
<font style="font-size:10px"><strong>B. RINCIAN PENGHASILAN DAN PENGHITUNGAN PPh PASAL 21</strong><br/>
<table cellspacing="0" border="0.5">
	<tr>
		<td colspan="2" align="center" width="545" style="font-size: 9px; padding: 5px;"><strong>URAIAN</strong></td>
		<td align="center" width="185" style="font-size: 9px; padding: 5px;"><strong>JUMLAH (Rp)</strong></td>
	</tr>
	<tr>
		<td colspan="2" align="left" style="padding:1px;">
			<table>
				<tr>
					<td style="font-size:9px">
						<strong>KODE OBJEK PAJAK &nbsp;&nbsp;&nbsp; :</strong>
					</td>
					<td width="10" height="10">
                    	<img src="report/payroll/crossed border.png" width="23" height="18" />						
					</td>
					<td style="font-size:9px">
						<strong>21-100-01</strong>
					</td>
					<td width="10" height="10">
                    	<img src="report/payroll/border.png" width="23" height="18" />	
                    </td>
					<td style="font-size:9px">
						<strong>21-100-02</strong>
					</td>
					<td></td>
				</tr>	
			</table>
		</td>
		<td align="center" bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td colspan="2" align="left" style="font-size: 9px; padding: 5px;"><strong>PENGHASILAN BRUTO :</strong></td>
		<td align="center" bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">1.</td>
		<td style="padding:5px; font-size:9px">GAJI/PENSIUN ATAU THT/JHT</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">2.</td>
		<td style="padding:5px; font-size:9px">TUNJANGAN PPh</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">3.</td>
		<td style="padding:5px; font-size:9px">TUNJANGAN LAINNYA, UANG LEMBUR DAN SEBAGAINYA</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">4.</td>
		<td style="padding:5px; font-size:9px">HONORARIUM DAN IMBALAN LAIN SEJENISNYA</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">5.</td>
		<td style="padding:5px; font-size:9px">PREMI ASURANSI YANG DIBAYAR PEMBERI KERJA</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">6.</td>
		<td style="padding:5px; font-size:9px">PENERIMAAN DALAM BENTUK NATURA DAN KENIKMATAN LAINNYA YANG DIKENAKAN PEMOTONGAN PPh PASAL 21</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">7.</td>
		<td style="padding:5px; font-size:9px">TANTIEM, BONUS, GRATIFIKASI, JASA PRODUKSI DAN THR</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">8.</td>
		<td style="padding:5px; font-size:9px">JUMLAH PENGHASILAN BRUTO (1 S.D.7)</td>
		<td></td>
	</tr>
	<tr>
		<td colspan="2" style="padding:5px; font-size:9px"><strong>PENGURANGAN :</strong></td>
		<td bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">9.</td>
		<td style="padding:5px; font-size:9px">BIAYA JABATAN/BIAYA PENSIUN</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">10.</td>
		<td style="padding:5px; font-size:9px">IURAN PENSIUN ATAU IURAN THT/JHT</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">11.</td>
		<td style="padding:5px; font-size:9px">JUMLAH PENGURANGAN (9 S.D 10)</td>
		<td ></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px" colspan="2" ><strong>PENGHITUNGAN PPh PASAL 21 :</strong></td>
		<td bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">12.</td>
		<td style="padding:5px; font-size:9px">JUMLAH PENGHASILAN NETO (8-11)</td>
		<td style="padding:5px;"></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">13.</td>
		<td style="padding:5px; font-size:9px">PENGHASILAN NETO MASA SEBELUMNYA</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">14.</td>
		<td style="padding:5px; font-size:9px">JUMLAH PENGHASILAN NETO UNTUK PENGHITUNGAN PPh PASAL 21 (SETAHUN/DISETAHUNKAN)</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">15.</td>
		<td style="padding:5px; font-size:9px">PENGHASILAN TIDAK KENA PAJAK (PTKP)</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">16.</td>
		<td style="padding:5px; font-size:9px">PENGJASILAN KENA PAJAK SETAHUN/DISETAHUNKAN (14 -15)</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">17.</td>
		<td style="padding:5px; font-size:9px">PPh PASAL 21 ATAS PENGHASILAN KENA PAJAK SETAHUN/DISETAHUNKAN</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">18.</td>
		<td style="padding:5px; font-size:9px">PPh PASAL 21 YANG TELAH DIPOTONG MASA SEBELUMNYA</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">19.</td>
		<td style="padding:5px; font-size:9px">PPh PASAL 21 TERUTANG</td>
		<td></td>
	</tr>
	<tr>
		<td style="padding:5px; font-size:9px">20.</td>
		<td style="padding:5px; font-size:9px">PPh PASAL 21 DAN PPh PASAL 26 YANG TELAH DIPOTONG DAN DILUNASI</td>
		<td></td>
	</tr>
</table>
<br/>
<font style="font-size:10px"><strong>C. IDENTITAS PEMOTONG</strong><br/>
<table style="border-top: solid 1px #000; border-right: solid 1px #000; border-bottom: solid 1px #000; border-left: solid 1px #000;" cellpadding="0" cellspacing="0">
	<tr>
		<td style="font-size: 9px; padding: 8px 3px 5px 8px;"><strong>1.</strong></td>
		<td style="font-size: 9px; padding: 8px 0 5px 0;"><strong>NPWP</strong></td>
		<td style="font-size: 9px;">:</td>
		<td style="font-size: 8px; color:#0CF; padding: 8px 0 5px 0;">C.01</td>
		<td width="345" style="font-size: 9px; padding: 8px 0 5px 0; border-bottom: 1px solid #000;"><?php echo $npwp;?></td>
		<td></td>
		<td width="160" style="font-size: 9px; padding-top: 8px;"><strong>3.TANGGAL & TANDA TANGAN</strong></td>
		<td rowspan="3">
			<table>
				<tr>
					<td style="border-top: solid 1px #000; border-right: solid 1px #000; border-bottom: solid 1px #000; border-left: solid 1px #000;" width="150" height="65"></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td style="font-size: 9px; padding: 8px 3px 0 8px;"><strong>2.</strong></td>
		<td style="font-size: 9px; padding: 8px 0 0 0;"><strong>NAMA</strong></td>
		<td style="font-size: 9px; padding: 0 3px;">:</td>
		<td style="font-size: 8px; color:#0CF; padding: 8px 0 5px 0;">C.02</td>
		<td style="border-bottom: 1px solid #000;"><?php echo $fullname;?></td>
		<td style="font-size: 8px; color:#0CF; padding: 8px 0 0 10px;">C.03</td>
		<td valign="bottom">
        	<table cellpadding="0" cellspacing="0">
              <tr>
                <td style="border-bottom: 1px solid #000;" width="30"></td>
                <td>-</td>
                <td style="border-bottom: 1px solid #000;" width="30"></td>
                <td>-</td>
                <td style="border-bottom: 1px solid #000;" width="75"></td>
              </tr>
            </table>
        </td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td align="left" valign="top" style="font-size: 8px"><strong>[dd - mm - yyyy]</strong></td>
	</tr>
</table>
<br/><br/><br/><br/><br/><br/><br/>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td width="727">
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<?php
}
?>