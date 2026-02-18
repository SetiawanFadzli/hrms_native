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
		
		$url = $scheme . "://" . $host . "/" . $subhost . "/";
		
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
	$divisionid=$_POST["divisionid"];
	$deptid=$_POST["deptid"];
	$titleid=$_POST["titleid"];
	$empid=getMyCookies("empid");
	$divisionid=getMyCookies("divisionidpay");
	$deptid=getMyCookies("deptidpay");
	$titleid=getMyCookies("titleidpay");
	$startdate=getMyCookies("datepickerpay");
	$enddate=getMyCookies("datepickerpay2");
	$companyid=getMyCookies("companyidpay");
	$companyid_e=explode(",",$companyid);
	$id_company=$companyid_e[0];
	$periode=getMyCookies("periode");
	$month_tl_array=array("1"=>"01","02","03","04","05","06","07","08","09","10","11","12");
	$month_fr_array=array("1"=>"12","01","02","03","04","05","06","07","08","09","10","11");
	$s="select * from `tbtcompanya` where `companyid`='$id_company'";
	
	if($month_fr_array[$periode]=="12"){
		$yearfr=date("Y") - 1;
	}else{
		$yearfr=date("Y");
	}
	$datefr=$yearfr."-".$month_fr_array[$periode]."-".$cut1;
	$datetl=date("Y")."-".$month_tl_array[$periode]."-".$cut2;
	
	
	
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	
	$fullname=$d['companyname'];
	$npwp=$d['npwp'];
	$address1=$d['address1'];
	$notelp=$d['telp'];
	$email=$d['email'];
	$city=$d['city'];
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$s="SELECT * FROM `tbpayprocessa` INNER JOIN `tbempinfa` ON `tbpayprocessa`.`empid`=`tbempinfa`.`empid` where (`tbempinfa`.`empstsid`='2,Permanent') and (`tbempinfa`.`companyid`='$companyids') and (`tbpayprocessa`.`datefr`='$datefr' and `tbpayprocessa`.`datetl`='$datetl')";
	
	$q=sql_query($s);
	while($r=sql_fetch_array($q)){
		for($a=1;$a<=35;$a++){
			if(strtolower($r['desc'.$a])=="pph21"){
				$pph21=decrypt($r['amount'.$a]);
				
			}
			
			if(strtolower($r['desc'.$a])=="upah"){
				$upah=decrypt($r['amount'.$a]);
	
			}
		}
		$total_pph21=$total_pph21 + $pph21;
		$total_upah = $total_upah + $upah;
		$receiver++;
	}
	$total_pph21 = number_format((double)$total_pph21, 2, '.', ',');
	$total_upah =number_format((double)$total_upah, 2, '.', ',');
	
	$s="SELECT * FROM `tbpayprocessa` INNER JOIN `tbempinfa` ON `tbpayprocessa`.`empid`=`tbempinfa`.`empid` where (`tbempinfa`.`empstsid`='1,Contract') and (`tbempinfa`.`companyid`='$companyids') and (`tbpayprocessa`.`datefr`='$datefr' and `tbpayprocessa`.`datetl`='$datetl')";
	
	$q=sql_query($s);
	while($r=sql_fetch_array($q)){
		for($a=1;$a<=35;$a++){
			if(strtolower($r['desc'.$a])=="pph21"){
				$pph21_contract=decrypt($r['amount'.$a]);
				
			}
			
			if(strtolower($r['desc'.$a])=="upah"){
				$upah_contract=decrypt($r['amount'.$a]);
	
			}
		}
		$total_pph21_contract=$total_pph21_contract + $pph21_contract;
		$total_upah_contract = $total_upah_contract + $upah_contract;
		$receiver_contract++;
	}
	$total_pph21_contract = number_format((double)$total_pph21_contract, 2, '.', ',');
	$total_upah_contract =number_format((double)$total_upah_contract, 2, '.', ',');
?>
<style>
td{
	font-family: arial;	
	font-size: 12px;	
}
</style>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td width="756" style="border-bottom:dashed 0.5px #000;" height="14" valign="top"><font style="color:#999; font-size: 14px; font-weight: bold;">a r e a &nbsp; &nbsp;s t a p l e s</font></td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td width="710">
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0" style="margin: 0; padding: 0;">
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
    <td style="border-right:solid 1px #000; border-left: solid 1px #000; margin: 0; padding: 0;">
       <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="font-size:16px; font-weight: bold; border-bottom:solid 1px #000;" align="center" width="320" valign="top">
               SURAT PEMBERITAHUAN (SPT) MASA<br />
               PAJAK PENGHASILAN<br />
               PASAL 21 DAN/ATAU PASAL 26
            </td>
          </tr>
          <tr>
            <td style="font-size:12px; font-weight: bold; padding: 5px 0 10px; line-height: 16px;" align="center" width="320" valign="top">
              Formulir ini digunakan untuk melaporkan<br />
              Pemotongan Pajak Penghasilan Pasal 21 dan/atau<br />
              Pasal 26
            </td>
          </tr>
        </table>
	</td>
    <td valign="top" style="margin: 0; padding: 0;">
       <table cellpadding="0" cellspacing="0" >
         <tr>
            <td align="right" width="213" style="padding-right: -2px;">
                <table cellpadding="1" cellspacing="2" align="right">
                  <tr>
                      <td bgcolor="#000" width="10" height="5"></td>
                      <td  width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                      <td width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                      <td width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                  </tr>
                </table>
                <table cellpadding="0" cellspacing="0" align="right">
                  <tr>
                      <td align="right" height="2"></td>
                  </tr>
                  <tr>
                      <td align="right" style="font-size:14px;">
                      <b>FORMULIR 1721</b>                             
                      </td>
                  </tr>
                </table>
            </td>
         </tr>
         <tr>
            <td align="center" width="213" height="50" style="color:#999; font-size: 14px; font-weight: bold;" valign="middle">
            	a r e a &nbsp; &nbsp;<i>b a r c o d e</i>
            </td>
         </tr>
       </table>    
    </td>
  </tr>
  <tr>
    <td style="border: 1px solid #000; border-right: none; padding: 10px 0 3px;">
    	<table cellpadding="0" cellspacing="0" style="margin: 0; padding: 0">
       	  <tr>
            <td style="font-weight: bold; font-size: 10px; padding-left: 3px;" colspan="2">
            	MASA PAJAK :
            </td>
          </tr>
       	  <tr>
            <td style="margin: 0; padding: 0;">
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="font-weight: bold; font-size: 8px; padding-left: 3px; padding-top: -2px;" width="48">
                        [mm - yyyy] 
                    </td>
                    <td style="color: #0CF; font-size: 8px; font-weight: normal; " valign="top">
                        H.01
                    </td>
                    <td valign="top" style="padding-top: -3px;">
                        <table cellpadding="0" cellspacing="0">
                          <tr>
                            <td style="border-bottom: 1px solid #000; font-size: 10px; font-weight: bold;" width="35" align="right">
                            	
                            </td>
                            <td style="font-weight: bold; font-size: 13px;">-</td>
                            <td style="border-bottom: 1px solid #000; font-size: 10px; font-weight: bold;" width="85" align="left">
                            
                            </td>
                          </tr>
                        </table>
                    </td>
                  </tr>
            	</table>
            </td>
            <td>
            	
            </td>
          </tr>
        </table>
    </td>
    <td style="border: 1px solid #000; margin: 0; padding: 0 0 3px 0;">
        <table cellpadding="0" cellspacing="0">
       	  <tr>
            <td style="font-size: 10px; font-weight: bold; padding: 5px 0; border-bottom: 1px solid #000;" width="324" align="center" colspan="8">
            	Bacalah petunjuk pengisian sebelum mengisi formulir ini
            </td>
          </tr>
       	  <tr>
            <td style="color: #0CF; font-size: 8px; padding: 3px 0 0 3px;" width="15">H.02</td>
            <td style="padding: 3px 2px 0;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="23" height="18" />
            </td>
            <td style="font-size: 8px; font-weight: bold;; padding: 3px 0 0;" width="123">SPT<br />NORMAL</td>
            <td style="color: #0CF; font-size: 8px;; padding: 3px 0 0;" width="17">H.03</td>
            <td style="padding: 3px 2px 0; ">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="23" height="18" />
            </td>
            <td style="font-size: 8px; font-weight: bold;; padding: 3px 0 0;">SPT<br />PEMBETULAN KE-</td>
            <td style="font-size: 8px; padding: 3px 0;" valign="bottom" style="border-bottom: 1px solid #000;" width="12"></td>
            <td style="color: #0CF; font-size: 8px; padding: 3px 3px 0 0;" width="13">H.04</td>
          </tr>
        </table>
	</td>
    <td style="border: 1px solid #000; border-left: none; font-weight: bold; padding: 6px 0 0 4px;">
        <table cellpadding="0" cellspacing="0">
       	  <tr>
            <td colspan="2" style="font-size: 9px;">JUMLAH LEMBAR SPT</td>
          </tr>
       	  <tr>
            <td colspan="2" style="font-size: 9px; padding-top: -2px;">TERMASUK LAMPIRAN :</td>
          </tr>
       	  <tr>
            <td align="center" style="font-size: 8px; padding-top: -2px;" width="106" valign="top">(DIISI OLEH PETUGAS)</td>
            <td>
            	<table cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="border-bottom: 1px solid #000;" width="35"></td>
                    <td width="3"></td>
                    <td style="border-bottom: 1px solid #000;" width="35"></td>
                  </tr>
                  <tr>
                    <td style="color: #0CF; font-size: 8px;" align="center">H.05</td>
                    <td></td>
                    <td style="color: #0CF; font-size: 8px;" align="center">H.06</td>
                  </tr>
                </table>
            </td>
          </tr>
        </table>
    </td>
  </tr>
</table>
<br/>
<font style="font-size:12px"><b> &nbsp; A. IDENTITAS PEMOTONG</b></font><br/>
<table style="border:solid 1px #000; margin: 0; padding: 0 0 10px 0;" cellspacing="0" cellpadding="0">	
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;">1.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" width="48">NPWP</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" width="7" align="center">:</td>
    <td style="font-size: 8px; padding: 5px 0 0 0; color:#0CF;" width="15">A.01</td>
    <td style="font-size: 9px;" colspan="7">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000;" width="190">
            	
            </td>
            <td style="font-size: 14px;"><b>-</b></td>
            <td style="border-bottom: 1px solid #000;" width="50">
            	
            </td>
            <td style="font-size: 14px;"><b>.</b></td>
            <td style="border-bottom: 1px solid #000;" width="50">
            	
            </td>
          </tr>
        </table>
    </td>
  </tr>	
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">2.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">NAMA</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 5px 0 0 0;" width="15">A.02</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;" colspan="6">
    	
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">3.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">ALAMAT</td>
    <td style="font-size:9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size:8px; color:#0CF; padding: 5px 0 0 0;" width="15">A.03</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;" colspan="6">
    	
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15"></td>
    <td style="font-size: 9px; padding: 5px 0 0 0;"></td>
    <td style="font-size:9px; padding: 5px 0 0 0;"></td>
    <td style="font-size:8px; padding: 5px 0 0 0;"></td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;" colspan="6">
    	
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">4.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">NO. TELEPON</td>
    <td style="font-size:9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size:8px; color:#0CF; padding: 5px 0 0 0;" width="15">A.04</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000; padding: 5px 0 0 0;" width="255">
    	
    </td>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;">5.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" width="80">EMAIL</td>
    <td width="14" align="center" style="font-size: 9px; padding: 5px 0 0 0;">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 5px 0 0 0;" width="17">A.05</td>
    <td width="255" style="font-size: 9px; border-bottom: 1px solid #000; padding: 5px 0 0 0;">
    	
    </td>
    <td width="5"></td>
  </tr>
</table>
<br/>
<font style="font-size:12px"><b> &nbsp; B. OBJEK PAJAK</b></font><br/>
<table cellpadding="0" cellspacing="0">
  <tr>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="10" align="center" valign="middle">NO</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="283" align="center" valign="middle">PENERIMA PENGHASILAN</td>
    <td style="padding: 5px; font-size: 8px; border: 1px solid #000; border-right: none;" width="60" align="center" valign="middle">KODE OBJEK<br />PAJAK</td>
    <td style="padding: 5px; font-size: 8px; border: 1px solid #000; border-right: none;" width="60" align="center" valign="middle">JUMLAH<br />PENERIMA<br />PENGHASILAN</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="105" align="center" valign="middle">JUMLAH PENGHASILAN<br />BRUTO (Rp)</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000;" width="105" align="center" valign="middle">JUMLAH PAJAK<br />DIPOTONG (Rp)</td>
  </tr>
  <tr bgcolor="#CCC">
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(1)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(2)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(3)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(4)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(5)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; font-size: 8px;" align="center">(6)</td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	1.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	PEGAWAI TETAP
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-01
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	2.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	PEGAWAI PENSIUN BERKALA
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-02
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	3.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	PEGAWAI TIDAK TETAP
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-03
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	4.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	BUKAN PEGAWAI:
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" bgcolor="#CCC"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" bgcolor="#CCC"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" bgcolor="#CCC"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none;" bgcolor="#CCC"></td>
  </tr>
  <tr>
    <td style="padding: 5px; border-left: 1px solid #000;" align="center"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	4a. &nbsp; DISTRIBUTOR MULTILEVEL MARKETING (MLM)
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-04
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border-left: 1px solid #000;" align="center"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	4b. &nbsp; PETUGAS DINAS LUAR ASURANSI
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-05
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border-left: 1px solid #000;" align="center"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	4c. &nbsp; PENJAJA BARANG DAGANGAN
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-06
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border-left: 1px solid #000;" align="center"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	4d. &nbsp; TENAGA AHLI
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-07
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border-left: 1px solid #000;" align="center"></td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="15">4e.</td>
          	<td style="font-size: 7px;">BUKAN PEGAWAI YANG MENERIMA IMBALAN YANG BERSIFAT<br />BERKESINAMBUNGAN</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-08
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" align="center"></td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="15">4f.</td>
          	<td style="font-size: 7px;">BUKAN PEGAWAI YANG MENERIMA IMBALAN YANG TIDAK BERSIFAT<br />BERKESINAMBUNGAN</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-09
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	5.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	ANGGOTA DEWAN KOMISARIS ATAU DEWAN PENGAWAS YANG TIDAK<br />
        MERANGKAP SEBAGAI PEGAWAI TETAP
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-10
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	6.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	MANTAN PEGAWAI YANG MENERIMA JASA PRODUKSI,TANTIEM, BONUS ATAU<br />
        IMBALAN LAIN
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-11
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	7.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="left">
    	PEGAWAI YANG MELAKUKAN PENARIKAN DANA PENSIUN
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-12
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	8.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	PESERTA KEGIATAN
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-13
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	9.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	PENERIMA PENGHASILAN YANG DIPOTONG P Ph PASAL 21 TIDAK FINAL<br />
       	LAINNYA
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-99
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	10.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	PEGAWAI/PEMBERI JASA/PESERTA KEGIATAN/PENERIMA PENSIUN BERKALA<br />
       	SEBAGAI WAJIB PAJAK LUAR NEGERI
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-100-99
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	11.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="35">JUMLAH</td>
          	<td style="font-size: 7px;">(PENJUMLAHAN ANGKA 1 S.D. 10)</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" bgcolor="#CCC"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr bgcolor="#CCC">
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" align="center"></td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center" colspan="4">
    	PENGHITUNGAN PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="center">
    	JUMLAH (Rp)
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	12.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">
    	<table cellpadding="0" cellspacing="0">
          <tr>
            <td style="font-size: 9px;" width="569">
        		STP PPh PASAL 21 DAN/ATAU PASAL 26 (HANYA POKOK PAJAK)
            </td>
            <td style="color: #0CF; font-size: 7px;" align="right">
        		B.01
            </td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	13.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td colspan="27" style="font-size: 9px;">
            	KELEBIHAN PENYETORAN PPh PASAL 21 DAN/ATAU PASAL 26 DARI:
            </td>
            <td rowspan="3" style="color: #0CF; font-size: 7px; padding-left: 80px;">
            	B.03
            </td>
          </tr>
          <tr>
          	<td valign="top" style="font-size: 7px;" width="70">
            	MASA PAJAK :
            </td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="4"></td>
          	<td width="15">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="15" height="15" />
            </td>
          	<td width="15"></td>
          	<td width="14" style="color: #0CF; font-size: 7px;">
            	B.02
            </td>
          	<td style="border: 1px solid #000; border-top: none;" width="53" height="11">
            	
            </td>
          </tr>
          <tr>
          	<td></td>
          	<td width="15" align="center" style="font-size: 7px;" height="10" valign="bottom">
            	01
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	02
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	03
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	04
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	05
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	06
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	07
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	08
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	09
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	10
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	11
            </td>
          	<td width="4"></td>
          	<td width="15" align="center" style="font-size: 7px;" valign="bottom">
            	12
            </td>
          	<td width="15"></td>
          	<td colspan="2" style="font-size: 7px;" align="right" valign="bottom">
            	TAHUN KALENDER [yyyy]
            </td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	14.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="35">JUMLAH</td>
          	<td style="font-size: 7px;">(PENJUMLAHAN ANGKA 12 S.D. 13)</td>
          	<td style="color: #0CF; font-size: 7px; padding-left: 415px;">B.04</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	15.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">    	 
        <table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="300">PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR</td>
          	<td style="font-size: 7px;">(ANGKA 11 KOLOM 6 - ANGKA 14)</td>
          	<td style="color: #0CF; font-size: 7px; padding-left: 156px;">B.05</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left" colspan="4">  
    	<i>LANJUTKAN PENGISIAN PADA ANGKA 16 & 17 APABILA SPT PEMBETULAN DAN/ATAU PADA ANGKA 18 APABILA PP LEBIH DISETOR</i>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none;" bgcolor="#CCC"></td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	16.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;">
            	PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR PADA SPT YANG DIBETULKAN
            </td>
          	<td style="font-size: 7px; color: #0CF; padding-left: 138px;" rowspan="2">
            	B.06
            </td>
          </tr>
          <tr>
          	<td style="font-size: 7px;">(PINDAHAN DARI BAGIAN B ANGKA 15 DARI SPT YANG DIBETULKAN)</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	17.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left" colspan="4">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;" width="403">
            	PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR KARENA PEMBETULAN
            </td>
          	<td style="font-size: 7px;">(ANGKA 15 - ANGKA 16)</td>
          	<td style="font-size: 7px; color: #0CF; padding-left: 85px;" rowspan="2">
            	B.07
            </td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	18.
    </td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none;" align="left" colspan="4">
    	<table cellpadding="0" cellspacing="0">
          <tr>
            <td width="568" style="font-size: 9px;">
    			KELEBIHAN SETOR PADA ANGKA 15 ATAU ANGKA 17 AKAN DIKOMPENSASIKAN KE MASA PAJAK (mm - yyyy)
            </td>
          	<td style="font-size: 7px; color: #0CF;">
            	B.08
            </td>
         </tr>
       </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	<table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000;" width="34">
                
            </td>
            <td style="font-size: 14px;"><b>-</b></td>
            <td style="border-bottom: 1px solid #000;" width="66">
                
            </td>
          </tr>
        </table>
    </td>
  </tr>
</table>
<br /><br />
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="3">
		
		</td>
		<td width="710" align="right" style="font-size: 9px; font-weight: bold;">
		HALAMAN 1 &nbsp; &nbsp;
		</td>
		<td bgcolor="#000" width="17" height="3">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<br />
<table cellpadding="0" cellspacing="0">
	<tr>
		<td width="756" style="border-bottom:dashed 0.5px #000;" height="14" valign="top"><font style="color:#999; font-size: 14px; font-weight: bold;">a r e a &nbsp; &nbsp;s t a p l e s</font></td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td width="710">
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0" style="margin: 5px 0 0 0; padding: 0;">
  <tr>
    <td style="border: 1px solid #000;" width="451">
       <table cellpadding="0" cellspacing="0" style="margin: 0; padding: 0;">
         <tr>
         	<td style="font-size: 10px; font-weight: bold;" width="97" align="right">NPWP PEMOTONG:</td>
         	<td style="color: #0CF; font-size: 7px;">B.09</td>
            <td>
            	<table cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="border-bottom: 1px solid #000;" width="190">
                        
                    </td>
                    <td style="font-size: 14px;"><b>-</b></td>
                    <td style="border-bottom: 1px solid #000;" width="50">
                        
                    </td>
                    <td style="font-size: 14px;"><b>.</b></td>
                    <td style="border-bottom: 1px solid #000;" width="50">
                        
                    </td>
                  </tr>
                </table>
            </td>
         </tr>
       </table>
	</td>
    <td valign="top" style="margin: 0; padding: 0;">
       <table cellpadding="0" cellspacing="0" >
         <tr>
            <td align="right" width="300" style="padding-right: -2px;">
                <table cellpadding="1" cellspacing="2" align="right">
                  <tr>
                      <td  width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                      <td bgcolor="#000" width="10" height="5"></td>
                      <td width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                      <td width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
                  </tr>
                </table>
                <table cellpadding="0" cellspacing="0" align="right">
                  <tr>
                      <td align="right" height="2"></td>
                  </tr>
                  <tr>
                      <td align="right" style="font-size:14px;">
                      <b>FORMULIR 1721</b>                             
                      </td>
                  </tr>
                </table>
            </td>
         </tr>
       </table>    
    </td>
  </tr>
</table>
<br/>
<font style="font-size:12px"><b> &nbsp; C. OBJEK PAJAK FINAL</b></font><br/>
<table cellpadding="0" cellspacing="0">
  <tr>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="10" align="center" valign="middle">NO</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="283" align="center" valign="middle">PENERIMA PENGHASILAN</td>
    <td style="padding: 5px; font-size: 8px; border: 1px solid #000; border-right: none;" width="60" align="center" valign="middle">KODE OBJEK<br />PAJAK</td>
    <td style="padding: 5px; font-size: 8px; border: 1px solid #000; border-right: none;" width="60" align="center" valign="middle">JUMLAH<br />PENERIMA<br />PENGHASILAN</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000; border-right: none;" width="105" align="center" valign="middle">JUMLAH PENGHASILAN<br />BRUTO (Rp)</td>
    <td style="padding: 5px; font-size: 9px; border: 1px solid #000;" width="105" align="center" valign="middle">JUMLAH PAJAK<br />DIPOTONG (Rp)</td>
  </tr>
  <tr bgcolor="#CCC">
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(1)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(2)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(3)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(4)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="center">(5)</td>
    <td style="padding: 3px; border: 1px solid #000; border-top: none; font-size: 8px;" align="center">(6)</td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	1.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	PENERIMA UANG PESANGON YANG DIBAYARKAN SEKALIGUS
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-401-01
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	2.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	PENERIMA UANG MANFAAT PENSIUN, TUNJANGAN HARI TUA ATAU JAMINAN<br />
        HARI TUA DAN PEMBAYARAN SEJENIS YANG DIBAYARKAN SEKALIGUS
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-401-02
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	3.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 7px;" align="left">
    	PEJABAT NEGARA, PEGAWAI NEGERI SIPIL, ANGGOTA TNI/POLRI DAN<br />
        PENSIUNAN YANG MENERIMA HONORARIUM DAN IMBALAN LAIN YANG<br />
        DIBEBANKAN KEPADA KEUANGAN NEGARA/DAERAH
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-402-01
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	4.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 8px;" align="left">
    	PENERIMA PENGHASILAN YANG DIPOTONG P Ph PASAL 21 FINAL LAINNYA
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	21-499-99
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
  <tr>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="center">
    	5.
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" align="left">
    	<table cellspacing="0" cellpadding="0">
          <tr>
          	<td style="font-size: 9px;">
            	<b>JUMLAH BAGIAN C</b>
            </td>
          	<td style="font-size: 7px;" valign="bottom">(PENJUMLAHAN ANGKA 1 S.D. 5)</td>
          </tr>
        </table>
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none;" bgcolor="#CCC;"></td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; border-right: none; font-size: 9px;" align="left">
    	
    </td>
    <td style="padding: 5px; border: 1px solid #000; border-top: none; font-size: 9px;" align="left">
    	
    </td>
  </tr>
</table>
<br/>
<font style="font-size:12px"><b> &nbsp; D. LAMPIRAN</b></font><br/>
<table cellspacing="0" cellpadding="0">	
  <tr>
    <td style="border: 1px solid #000; border-right: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">1.</td>
            <td style="font-size: 9px;" width="200">FORMULIR 1721 - I</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.01</td>
            <td style="font-size: 9px;">(untuk Satu Masa Pajak)</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.02</td>
          </tr>
        </table>
    </td>
    <td style="border: 1px solid #000; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">5.</td>
            <td width="243" rowspan="2" style="font-size: 9px;">FORMULIR 1721 - IV</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.09</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.10</td>
          </tr>
        </table>
    </td>
  </tr>	
  <tr>
    <td style="border: 1px solid #000; border-right: none; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">2.</td>
            <td style="font-size: 9px;" width="200">FORMULIR 1721 - I</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.03</td>
            <td style="font-size: 9px;">(untuk Satu Tahun Pajak)</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.04</td>
          </tr>
        </table>
    </td>
    <td style="border: 1px solid #000; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">6.</td>
            <td width="200" rowspan="2" style="font-size: 9px;">FORMULIR 1721 - V</td>
            <td></td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.11</td>
          </tr>
        </table>
    </td>
  </tr>	
  <tr>
    <td style="border: 1px solid #000; border-right: none; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">3.</td>
            <td width="200" rowspan="2" style="font-size: 9px;">FORMULIR 1721 - II</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.05</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.06</td>
          </tr>
        </table>
    </td>
    <td style="border: 1px solid #000; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">7.</td>
            <td style="font-size: 9px;" width="243">SURAT SETORAN PAJAK (SSP) DAN/ATAU</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.12</td>
            <td style="font-size: 9px;">BUKTI PEMINDAHBUKUAN (Pbk)</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.13</td>
          </tr>
        </table>
    </td>
  </tr>	
  <tr>
    <td style="border: 1px solid #000; border-right: none; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">4.</td>
            <td width="200" rowspan="2" style="font-size: 9px;">FORMULIR 1721 - III</td>
            <td></td>
            <td rowspan="2" valign="bottom" style="border-bottom: 1px solid #000;" width="30"></td>
            <td rowspan="2" style="font-size: 9px; padding: 0 5px;">LEMBAR</td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.07</td>
            <td style="font-size: 8px; color:#0CF;" width="16">D.08</td>
          </tr>
        </table>
    </td>
    <td style="border: 1px solid #000; border-top: none; padding: 3px 0;">
    	<table cellspacing="0" cellpadding="0">	
          <tr>
            <td rowspan="2" style="padding: 0 5px;">
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="16" height="16" />
            </td>
            <td style="font-size: 9px;">8.</td>
            <td width="200" rowspan="2" style="font-size: 9px;">SURAT KUASA KHUSUS</td>
            <td></td>
          </tr>
          <tr>
            <td style="font-size: 8px; color:#0CF; padding-right: 3px;" width="16">D.14</td>
          </tr>
        </table>
    </td>
  </tr>	
  <tr>
    <td>
    
    </td>
    <td>
    
    </td>
  </tr>	
  <tr>
    <td>
    
    </td>
    <td>
    
    </td>
  </tr>
</table>
<br/>
<font style="font-size:12px"><b> &nbsp; E. PERNYATAAN DAN TANDA TANGAN PEMOTONG</b></font><br/>
<table style="border:solid 1px #000; margin: 0; padding: 0;" cellspacing="0" cellpadding="0">	
  <tr>
    <td style="font-size: 12px; padding: 5px; border-bottom: 1px solid #000;" colspan="11" align="center">
    	Dengan menyadari sepenuhnya atas segala akibatnya termasuk sanksi-sanksi sesuai dengan ketentuan yang berlaku, saya menyatakan<br />
        bahwa apa yang telah saya beritahukan di atas beserta lampiran-lampirannya adalah benar, lengkap dan jelas.
    </td>
  </tr>	
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15" width="7">1.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" colspan="4">
    	<table cellpadding="0" cellspacing="0">
          <tr>
          	<td>
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="23" height="18" />
            </td>
          	<td style="font-size: 8px; color:#0CF;" width="16">E.01</td>
          	<td style="font-size: 9px;" width="180">PEMOTONG</td>
          	<td>
            	<img src="<?php echo base_url() . "report/payroll/"; ?>border.png" width="23" height="18" />
            </td>
          	<td style="font-size: 8px; color:#0CF;" width="16">E.02</td>
          	<td style="font-size: 9px;">KUASA</td>
          </tr>
        </table>
    </td>
    <td width="4"></td>
    <td style="font-size: 9px; padding: 5px 0 0 5px; border-left: 1px solid #000;" width="20">6.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" width="200">
    	TANDA TANGAN :
    </td>
    <td width="2"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">2.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">NPWP</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 11px 0 0 0;" width="23" align="center">E.03</td>
    <td style="padding-top: 10px;">
    	<table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000;" width="250">
                
            </td>
            <td style="font-size: 14px;"><b>-</b></td>
            <td style="border-bottom: 1px solid #000;" width="50">
                
            </td>
            <td style="font-size: 14px;"><b>.</b></td>
            <td style="border-bottom: 1px solid #000;" width="50">
                
            </td>
          </tr>
        </table>
    </td>
    <td width="4"></td>
    <td style="border-left: 1px solid #000;"></td>
    <td></td>
    <td width="2"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">3.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">NAMA</td>
    <td style="font-size:9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 11px 0 0 0;" width="23" align="center">E.04</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;">
    	
    </td>
    <td width="4"></td>
    <td style="border-left: 1px solid #000;"></td>
    <td></td>
    <td width="2"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">5.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">TANGGAL</td>
    <td style="font-size:9px; padding: 5px 0 0 0;">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 11px 0 0 0;" width="23" align="center">E.05</td>
    <td style="padding-top: 10px;">
    	<table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000;" width="50">
                
            </td>
            <td style="font-size: 14px;"><b>-</b></td>
            <td style="border-bottom: 1px solid #000;" width="50">
                
            </td>
            <td style="font-size: 14px;"><b>-</b></td>
            <td style="border-bottom: 1px solid #000;" width="100">
                
            </td>
            <td style="font-size: 9px; padding-left: 4px;">
                (dd - mm - yyyy)
            </td>
          </tr>
        </table>
    </td>
    <td width="4"></td>
    <td style="border-left: 1px solid #000;"></td>
    <td></td>
    <td width="2"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 0 10px;" height="15">4.</td>
    <td style="font-size: 9px; padding: 5px 0 0 0;">TEMPAT</td>
    <td style="font-size:9px; padding: 5px 0 0 0;" align="center">:</td>
    <td style="font-size: 8px; color:#0CF; padding: 11px 0 0 0;" width="23" align="center">E.06</td>
    <td style="font-size: 9px; border-bottom: 1px solid #000; padding: 5px 0 0 0;" width="404">
    	
    </td>
    <td width="4"></td>
    <td style="border-left: 1px solid #000;"></td>
    <td style="border-bottom: 1px solid #000;">
    	
    </td>
    <td width="2"></td>
  </tr>
  <tr>
    <td height="4"></td>
    <td style=""></td>
    <td style=""></td>
    <td style=""></td>
    <td style="">
    	
    </td>
    <td></td>
    <td style="border-left: 1px solid #000;"></td>
    <td>
    	
    </td>
    <td></td>
  </tr>
</table>
<div style="height: 413px; width: 10px;"></div>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="3">
		
		</td>
		<td width="710" align="right" style="font-size: 9px; font-weight: bold;">
		HALAMAN 2 &nbsp; &nbsp;
		</td>
		<td bgcolor="#000" width="17" height="3">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
