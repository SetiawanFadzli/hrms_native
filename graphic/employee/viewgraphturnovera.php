<?php
	include "../../common/function/function.php";	
	include "../../function_file/function_cookies.php";	
	include "../../function_file/function_CekAccess.php";	
	$myFile = "../../syshrms.dat";
	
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
	$username=getMyCookies("keico_username");
	//$company=getMyCookies("company_graphics");
	$company=getMyCookies("companyid");
	
	$query="select min(`hiredate`) as `tahunmin` from `tbempinfa`";
	if(strtolower($DBTYPE)=="sql server"){
		$query = convert_query($query, 1);
	}else{
		$query = $query;	
	}
	
	$mysql=sql_query($query);	
	$r=sql_fetch_array($mysql);
	if ($r){
		$min_thn=substr($r['tahunmin'],0,4);
	}
	
	$max_thn=date('Y');
	$min_thn=$max_thn - 7;
	
	$n=0;
	for($i=$min_thn; $i <= $max_thn; $i++){		
		$n++;
		$thn[$n]=$i;		
		$thn_prev=$i-1;
		
		//tahun sebelumnya
		if ($n==1){
			$str="SELECT  count(*) as `totaljoin` from `tbempinfa` where date_format(`hiredate`,'%Y')='$thn_prev'";			
			$str2="SELECT  count(*) as [totaljoin] from [dbo].[tbempinfa] where LEFT([hiredate],4)='$thn_prev'";
			$dr=sql_query($str, $str2);			
			$drcheck=sql_fetch_array($dr);
			if ($drcheck)			
				$ttlemp_prev_thn[$n]=$drcheck['totaljoin'];
		}else{
			$ttlemp_prev_thn[$n]=$totalemp[$n-1];
		}	

		//total karyawan
		$str="SELECT  count(*) as `totaljoin` from `tbempinfa` where date_format(`hiredate`,'%Y')='$i'";			
		$str="SELECT  count(*) as [totaljoin] from [dbo].[tbempinfa] where LEFT([hiredate],4)='$i'";	
		$dr=sql_query($str, $str2);
		$drcheck=sql_fetch_array($dr);
		if ($drcheck){			
			$ttlemp_join_thn[$n]=$drcheck['totaljoin'];			
		}
		
		$totalemp[$n]=$ttlemp_prev_thn[$n] + $ttlemp_join_thn[$n];
		//resign
		$str="SELECT  count(*) as `totalexit` from `tbempinfa` where date_format(`resigndate`,'%Y')='$i' and 
			(`resign_aktif`='u' or `resign_aktif`='')";
		$str2="SELECT  count(*) as [totalexit] from [dbo].[tbempinfa] where LEFT([resigndate], 4) = '$i' and 
			([resign_aktif]='u' or [resign_aktif]='')";
		$dr=sql_query($str, $str2);
		$drcheck=sql_fetch_array($dr);
		if ($drcheck)		
			$ttlemp_exit_thn[$n]=$drcheck['totalexit'];
		
		if ($totalemp[$n]==0 and $ttlemp_exit_thn[$n]==0)
			$turnover[$n]=0;
		else			
			$turnover[$n]=round((intval($ttlemp_exit_thn[$n]) * 100) / $totalemp[$n]);	

		if($turnover[$n]>100) $turnover[$n]=100;
		if($turnover[$n]<=0) $turnover[$n]=0;
	}
			  
	echo "<graph caption='Percentage Of Employees Turnover' xAxisName='Year' yAxisName='Percentase' numberPrefix=''>";
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
		
	for ($i=1;$i<=$n;$i++) {
		
		echo "<set name='$thn[$i]' value='$turnover[$i]' color='$colors[$i]' />";
	}
			  
	echo "</graph>";
?>