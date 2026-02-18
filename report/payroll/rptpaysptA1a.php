<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	getSystem();
		
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys 
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");	
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$yearfr=$_POST["from_years"];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$empid=$_POST['empid'];
		$divisionid=$_POST['divisionid'];
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$type=$_POST['type'];
		$monthfr=$_POST['monthfr'];
		$jenis=$_POST['jenis'];
	}else{	
		$divisionid=getMyCookies("dividpay");
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$monthfr=getMyCookies("monthfr");
		$yearfr=getMyCookies("yearfr");
	}
	
	$yearfr=(empty($yearfr))? date("Y"): $yearfr;
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$from_years=(empty($yearfr))?date("Y"):$yearfr;
	
	$S="SELECT * FROM `tbpayprocessa`";
	$Q=sql_query($S);
	while($D=sql_fetch_array($Q)){
		$ARR_PRO[$D['empid']][$D['datetl']]=array("pphpaid"=>$D['pph21paid'],"bruto"=>$D['bruto']);
	}
	
	if ($_POST["view"]){
		
		$empid=str_replace("*","",$_POST["empid"]);	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$divisionid=str_replace("*","",$_POST["divisionid"]);
		$yearfr=$_POST["yearfr"];
	
		$datefr=$yearfr."-01-15";
		$datetl=$yearfr."-12-15";
		
		if($empid != ""){
			$where="AND (b.`empid`='$empid')";
		}	
		
		if($divisionid != ""){
			$where="AND (b.`divisionid`='$divisionid')";
		}	
		
		if($deptid != ""){
			$where="AND (b.`deptid`='$deptid')";
		}	
		
		if($titleid != ""){
			$where="AND (b.`titleid`='$titleid')";
		}
		
		if($DBTYPE=="sql server"){
			$s="SELECT COUNT(a.`empid`) AS `ttl` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`=
				'$companyid') and (a.`datetl` between '$datefr' and '$datetl') AND a.`processpay`='sly'" . $where;
			
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$num=$d['ttl'];
				
		}else{
			$s="SELECT a.* FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`=
				'$companyid') and (a.`datetl` between '$datefr' and '$datetl') AND a.`processpay`='sly'" . $where;
				
			$q=sql_query($s);
			$num=sql_num_rows($q);
		}
		
			
		if($_POST['jenis']=="masa"){
			// if($num > 0){			
				setMyCookies("empidpay", $empid);
				setMyCookies("dividpay", $divisionid);
				setMyCookies("deptidpay", $deptid);
				setMyCookies("titleidpay", $titleid);	
				setMyCookies("companyidpay", $companyid);
				setMyCookies("empid",$empid);
				setMyCookies("monthfr", sprintf("%02d",$_POST['monthfr2']));	
				setMyCookies("yearfr",$_POST['yearfr2']);
				
				header("location: ".$uri."?menu=rptpayspt1721A1a_masa.php");
			/*} else {
				echo "<h3 style=\"margin: 20px;\">No Data Result.</h3>";
				exit;
			}*/
		}else{
			if($num > 0){			
				setMyCookies("empidpay", $empid);
				setMyCookies("dividpay", $divisionid);
				setMyCookies("deptidpay", $deptid);
				setMyCookies("titleidpay", $titleid);	
				setMyCookies("companyidpay", $companyid);
				setMyCookies("empid",$empid);
				setMyCookies("monthfr", sprintf("%02d",$_POST['monthfr']));	
				setMyCookies("yearfr",$yearfr);
				
				header("location: ".$uri."?menu=rptpayspt1721A1a.php");
			} else {
				echo "<h3 style=\"margin: 20px;\">No Data Result.</h3>";
				exit;
			}
		}
	}else if($_POST["clear"]){		
		$empid="";$name="";$deptid="";$titleid="";$from_years=date("Y");
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("monthfr");
		clearMyCookies("yearfr");
	}else if($_POST['export']){
		$empid=$_POST["empid"];	
		$from_years=$_POST["yearfr"];
		$companyid=$_POST['companyid'];
		$deptid=$_POST['deptid'];	
		$titleid=$_POST['titleid'];
		$rectification=$_POST['rectification'];

		$csv_output="";		
		$where="";
		
		if ($rectification=="")$rectification=0;//pembetulan
		if (strlen($empid)>=2)  $where=" `tbempinfa`.`empid`='$empid'";
		
		if (strlen($companyid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`companyid`='$companyid'";
			}else{
				$where=" and `tbempinfa`.`companyid`='$companyid'";
			}
		}
		
		if (strlen($deptid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`deptid`='$deptid'";
			}else{
				$where=" and `tbempinfa`.`deptid`='$deptid'";
			}
		}
		
		if (strlen($titleid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`titleid`='$titleid'";
			}else{
				$where=" and `tbempinfa`.`titleid`='$titleid'";
			}
		}
		
	
	
		 if($_POST['type']==1){
			$intc=0;
			$filename = "1721A1_".date("d-m-Y_H-i",time());
			$query="select * from `tbempinfa`".($where<>''?" where ".$where ."":'')." order by `tbempinfa`.`empid`";
			
			$mys=sql_query($query);	
			$csv_output="Masa Pajak;Tahun Pajak;Pembetulan;Nomor Bukti Potong;Masa Perolehan Awal;Masa Perolehan Akhir;NPWP;NIK;Nama;Alamat;Jenis Kelamin;Status PTKP;Jumlah Tanggungan;Nama Jabatan;WP Luar Negeri;Kode Negara;Kode Pajak;Jumlah 1;Jumlah 2;Jumlah 3;Jumlah 4;Jumlah 5;Jumlah 6;Jumlah 7;Jumlah 8;Jumlah 9;Jumlah 10;Jumlah 11;Jumlah 12;Jumlah 13;Jumlah 14;Jumlah 15;Jumlah 16;Jumlah 17;Jumlah 18;Jumlah 19;Jumlah 20;Status Pindah;NPWP Pemotong;Nama Pemotong;Tanggal Bukti Potong"." \r\n";;//
			
			while ($rowr = sql_fetch_array($mys)) {	
					$strnpwp='';
					$a='';
					
					for ($inth=0; $inth<=strlen($rowr['taxid']);$inth++){
						$a=substr($rowr['taxid'],$inth,1);	
						if ($a<>'.'){
							if ($a<>'-')$strnpwp.=$a;
						}
					}
					
					if (strlen($strnpwp)==15) {	
						$intc++;										
						//masa kerja 
						if (substr($rowr['hiredate'],0,4)<'$from_years'){
							$hire_month=1;
						}else if (substr($rowr['hiredate'],0,4)>='$from_years'){
							$hire_month=substr($rowr['hiredate'],5,2);
						}
						
						//resigndate
						if (substr($rowr['resigndate'],0,4)>'$from_years'){
							$resign_month=12;
						}else if (substr($rowr['resigndate'],0,4)<='$from_years'){
							$resign_month=substr($rowr['resigndate'],5,2);
						}
						
						$sql="select * from `tbemppersinfa` where `empid`='$rowr[empid]'";
						$ms=sql_query($sql);
						$rowf=sql_fetch_array($ms);				
						
						$nomorBuktiPotong=0;
						$masaPerolehanAwal=0;
						$masaPerolehanAkhir=0;
						$NPWP=$rowr['taxid'];
						$empid=$rowr['empid'];
						$name=trim($rowr['firstname']." ".trim($rowr['midname']." ".$rowr['lastname']));
						$address=str_replace(",","",$rowf['address1']);
						$gender=$rowf['genderid'];
						list($maritalid,$maritalstatus)=explode(",",$rowr['maritalcid']);
						$marital=substr($maritalstatus,0,1);
						$S="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$rowr[empid]'";
						
						$Q=sql_query($S);
						$D=sql_fetch_array($Q);
						$rx=strlen($D['maritalcid']);
						
						$jumlahTanggungan=substr($D['maritalcid'],intval($rx) - 1,1);
						list($positionid,$position)=explode(",",$rowr['positionid']);
						$WP="0";
						$kodeNegara="0";
						$kodePajak="0";
						
						$jumlah=array();
						
						for($j=1;$j<=20;$j++){
							$jumlah[$j]="0";
						}
						$statusPindah ="0";
						$NPWPPemotong="0";
						$namaPemotong="0";
						$tanggalBuktiPotong="0";
						$statuspeg=substr(strstr($rowr['positionid'],","),1,strlen(strstr($rowr['positionid'],","))-1);//status pegawai 
						
						$csv_output.= "12;".$from_years.";".$rectification.";".$nomorBuktiPotong.";".$masaPerolehanAwal.";".$masaPerolehanAkhir.";".$NPWP.";".$empid.";".$name.";".$address.";".(strtolower($rowf['genderid'])=='1,male'?"M":"F").";".$marital.";".$jumlahTanggungan.";".$position.";".$WP.";".$kodeNegara.";".$kodePajak.";";
						
						for($j=1;$j<=20;$j++){
							$csv_output.=$jumlah[$j].";";
						}
						
						$csv_output.=$statusPindah.";".$NPWPPemotong.";".$namaPemotong.";".$tanggalBuktiPotong."\r\n";
					}//endif npwp
				}//end with
			}elseif($_POST['type']==2){
				$intc=0;
				$filename = "1721A2_".date("d-m-Y_H-i",time());
				$query="select * from `tbempinfa`".($where<>''?" where ".$where ."":'')." order by `tbempinfa`.`empid`";
				$mys=sql_query($query);	
				$csv_output="Masa Pajak;Tahun Pajak;Pembetulan;NPWP;Nama;Kode Pajak;Jumlah Bruto;Jumlah PPh;Kode Negara"."\r\n";
			
				while ($rowr = sql_fetch_array($mys)) {				
					$intc++;
					
					//masa kerja
					if (substr($rowr['hiredate'],0,4)<'$from_years'){
						$hire_month=1;
					}else if (substr($rowr['hiredate'],0,4)>='$from_years'){
						$hire_month=substr($rowr['hiredate'],5,2);
					}
					
					//resigndate
					if (substr($rowr['resigndate'],0,4)>'$from_years'){
						$resign_month=12;
					}else if (substr($rowr['resigndate'],0,4)<='$from_years'){
						$resign_month=substr($rowr['resigndate'],5,2);
					}
					
					if ($hire_month==1 && $resign_month==12){
						$flag_status=0;
					}else{
						$flag_status=2;
					}
					
					$sql="select * from `tbemppersinfa` where `empid`='$rowr[empid]'";
					$ms=sql_query($sql);
					$rowf=sql_fetch_array($ms);				
					
					$month=$_POST['monthfr'];
					if(strlen($month)==1){
						$month="0".$month;
					}
					$year=$_POST['yearfr'];
					$taxid=$rowr['taxid'];
					$name=trim($rowr['firstname']." ".trim($rowr['midname']." ".$rowr['lastname']));
					$kodePajak="21-100-01";
					$jumlahBruto=decrypt($ARR_PRO[$rowr['empid']][$year."-".$month."-15"]["bruto"]);
					$jumlahPPH=decrypt($ARR_PRO[$rowr['empid']][$year."-".$month."-15"]["pphpaid"]);
					$kodeNegara="0";
					$csv_output.= $month.";".$year.";0;".$taxid.";".$name.";".$rowr['empid'].";".$name.";".$kodePajak.";".$jumlahBruto.";".$jumlahPPH.";".$kodeNegara."";
					$csv_output.="\r\n";
				}
			}
		
			if ($intc>=1){
				header("Content-type: application/vnd.ms-excel");
				header("Content-disposition: csv" . date("Y-m-d") . ".csv");
				header( "Content-disposition: filename=".$filename.".csv");
				 
				print $csv_output;
				exit;
			}
		}
	
	if (empty($empid)){$empid="*";$name="*";}
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Monthly Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">SPT 1721 A1</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaysptA1a.php&action=change" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr >
          <td width="123" height="27"><strong>Employee ID</strong></td>
          <td width="713">
          <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
          </td>
        </tr>
        <tr >
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
		<tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
			<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
				  <?php 
					echo $companyid;
					$comp= explode(",",$companyid);
					$i=0;
					
					if (!empty($companyid)){
						$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
					}else{
						$sqlquery="SELECT * FROM `tbtcompanya`";
						?><option value="" >*</option><?php
					}
					
					$Rquery=sql_query($sqlquery);
					
					while($data=sql_fetch_array($Rquery)){ 
						$compName=$data['companyname'];
						$companys=$data['companyid'].','.$data['companyname'];
						$find=array_search($compName,$ArrComp);
						
						if($find){
							$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
							echo "<option value='$companys' $ya> $compName</option>";
						}
					}
				?>
			</select>
        </td>
       </tr>
	   <tr>
			<td height="27"><strong>Division</strong></td>
			<td>
				<select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
					<option value="">*</option>
					<?php
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){
						$key=$data['divisionid'] . ',' . $data['divisionname'];

						$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";

						echo "<option value='$key'{$ya}>$key</option>";
					}
					?>
				</select>
			</td>
		</tr>	
		
        <tr >
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
              <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
                  <option value="">*</option>
                  <?php
                  $sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
                  $Rquery=sql_query($sqlquery);
                  while($data=sql_fetch_array($Rquery)){
                      $key=$data['deptid'] . ',' . $data['deptname'];

                      $ya=(strtolower($key) == strtolower($deptid))? " selected": "";

                      echo "<option value='$key'{$ya}>$key</option>";
                  }
                  ?>
              </select>
          </td>
        </tr>
        <tr >
          <td height="27"><strong>Position</strong></td>
          <td>
              <select name="titleid" id="titleid">
                  <option value="">*</option>
                  <?php
                  $sqlquery="SELECT * FROM `tbtpositiona` WHERE `companyid`='$companyids' ORDER BY `positionid` ASC";
                  $Rquery=sql_query($sqlquery);
                  while($data=sql_fetch_array($Rquery)){
                      $key=$data['positionid'] . ',' . $data['descr'];
                      $ya=(strtolower($key) == strtolower($titleid))? " selected": "";
                      echo "<option value='$key'{$ya}>$key</option>";
                  }
                  ?>
              </select>
          </td>
        </tr>
		<tr >
          <td height="27"><strong>Type</strong></td>
          <td>
              <select name="jenis" id="jenis" onChange="submit();">
                <option value="personal" <?php if($_POST['jenis']=="personal"){echo "selected='selected'";}?>>Personal</option>
                <option value="masa" <?php if($_POST['jenis']=="masa"){echo "selected='selected'";}?>>Masa</option> 
              </select>
          </td>
        </tr>
		<?php
		if((!isset($_POST['jenis'])) || ($_POST['jenis']=="personal")){
		?>
		<tr>
			<td height="27"><strong>Year</strong></td>
			<td>
				<!--<select name="monthfr">
                <?php
					$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
					for($i=1; $i <= 12; $i++){
						$ya=($i == $monthfr)? " selected": "";
						
						echo "<option value=\"$i\"{$ya}>".$arr[$i]."</option>";	
					}
				?>
                </select>-->
				<select name="yearfr">
                <?php
					for($i=2008; $i <= (date("Y") + 1); $i++){
						$ya=($i == $yearfr)? " selected": "";
						
						echo "<option value=\"$i\"{$ya}>$i</option>";	
					}
				?>
                </select>
			</td>
		</tr>
		<?php
			if($type=="2"){
		?>
		<tr>
			<td height="27"><strong>Month</strong></td>
			<td>
				<select name="monthfr">
                <?php
					$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
					for($i=1; $i <= 12; $i++){
						$ya=($i == $monthfr)? " selected": "";
						
						echo "<option value=\"$i\"{$ya}>".$arr[$i]."</option>";	
					}
				?>
                </select>
			</td>
		</tr>
		<?php
			}
		?>
		<tr >
          <td height="27"><strong>Duration</strong></td>
          <td>
              <input value="1" type="radio" name="type" onChange="submit();" <?php if($type=="1"){echo "checked='checked'";}?>/> Year &nbsp;&nbsp;&nbsp; <input value="2" type="radio" name="type" onChange="submit();" <?php if($type=="2"){echo "checked='checked'";}?>/> Month
          </td>
        </tr>
		<?php
		}else{
		?>
			<tr>
				<td height="27"><strong>Month</strong></td>
				<td>
					<select name="monthfr2">
					<?php
						$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
						for($i=1; $i <= 12; $i++){
							$ya=($i == $monthfr)? " selected": "";
							
							echo "<option value=\"$i\"{$ya}>".$arr[$i]."</option>";	
						}
					?>
					</select>
				</td>
			</tr>
			<tr>
				<td height="27"><strong>Year</strong></td>
				<td>
					<select name="yearfr2">
					<?php
						for($i=2008; $i <= (date("Y") + 1); $i++){
							$ya=($i == $yearfr2)? " selected": "";
							
							echo "<option value=\"$i\"{$ya}>$i</option>";	
						}
					?>
					</select>
				</td>
			</tr>
		<?php
		}
		?>
		
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
    </div>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
          <td height="5"></td>
          
        </tr>
        <tr>
          <td class="asADS">
              <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
              <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
			  <input type="submit" name="export" id="clear" class="button_delete" value="Export to CSV">
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
    </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>