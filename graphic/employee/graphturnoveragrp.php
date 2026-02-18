<?php
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";
	
	$myFile = "syshrms.dat";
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
	$company=getMyCookies("companyid");
	$tgl=getMyCookies("year_graphics");	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$query="select min(`hiredate`) as `tahunmin` from `tbempinfa`";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	if ($r){
		$min_thn=substr($r['tahunmin'],0,4);
	}	
	
	$max_thn=date('Y');
	$min_thn=$max_thn - 7;
	
	$n=0;
	for($i=$min_thn;$i<=$max_thn;$i++){		
		$n++;
		$thn[$n]=$i;		
		$thn_prev=$i - 1;
		
		//tahun sebelumnya
		if ($n==1){
			$str="SELECT  count(*) as `totaljoin` from `tbempinfa` where date_format(`hiredate`,'%Y')='$thn_prev'";	
			$str2="SELECT  count(*) as [totaljoin] from [tbempinfa] where LEFT([hiredate],4)='$thn_prev'";
			$dr=sql_query($str, $str2);
			$drcheck=sql_fetch_array($dr);
			if ($drcheck){			
				$ttlemp_prev_thn[$n]=$drcheck['totaljoin'];
			}
		}else{
			$ttlemp_prev_thn[$n]=$totalemp[$n-1] - $ttlemp_exit_thn[$n-1];
		}
		
		//total join karyawan
		$str="SELECT count(*) as `totaljoin` from `tbempinfa` where date_format(`hiredate`,'%Y')='$i'";		
		$str2="SELECT count(*) as [totaljoin] from [tbempinfa] where LEFT([hiredate], 4)='$i'";
		$dr=sql_query($str, $str2);
		$drcheck=sql_fetch_array($dr);
		if ($drcheck){			
			$ttlemp_join_thn[$n]=$drcheck['totaljoin'];			
		}		
		
		//resign
		$str="SELECT  count(*) as `totalexit` from `tbempinfa` where date_format(`resigndate`,'%Y')='$i' and 
			(`resign_aktif`='u' or `resign_aktif`='')";
		$str2="SELECT  count(*) as [totalexit] from [tbempinfa] where Left([resigndate], 4) = '$i' and 
			([resign_aktif]='u' or [resign_aktif]='')";
		$dr=sql_query($str, $str2);
		$drcheck=sql_fetch_array($dr);
		if ($drcheck)	
			$ttlemp_exit_thn[$n]=$drcheck['totalexit'];
	
		$totalemp[$n]=($ttlemp_prev_thn[$n] + $ttlemp_join_thn[$n]) - $ttlemp_exit_thn[$n];
		
		if ($totalemp[$n] == 0 && $ttlemp_exit_thn[$n] == 0)
			$turnover[$n]=0;
		else		
			$turnover[$n]=round((intval($ttlemp_exit_thn[$n]) * 100) / $totalemp[$n]);
		
		$retention[$n]=100-$turnover[$n];

	}

	$cek=0;
	for ($i=1; $i <=$n; $i++){		
		if (($turnover[$i]+0) > 0) $cek=1;
	}
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Employees Turnover</title>
<?php echo $grabber;?>
<style>
	td{
		padding: 0 10px;	
	}
</style>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Employees Turnover</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for All Years.</b></p>";
	}else{
?>
<center>
    <?php
		echo "<span style='font-size: 14px; font-weight: bold;'>".$company."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "400",		
		type: "Column3D",
		data: "graphic/employee/viewgraphturnovera.php?companyid=<?php echo $company;?>",
		dataFormat: "URIData"
	});
	</script>
    <br /><br />
    <table height="70" border="1" style="border-collapse: collapse;">
    	<tr bgcolor="#F3F3F3">
        	<td height="25" style="color:#000; font-weight:bold; width:35px" align="center">No</td>
            <td style="color:#000; font-weight:bold" width="75" align="center">Year</td>
            <td style="color:#000; font-weight:bold" width="85" align="center">Prev Emp</td>
            <td style="color:#000; font-weight:bold" width="85" align="center">New Join</td>
            <td style="color:#000; font-weight:bold" width="85" align="center">Curr Emp</td>
            <td style="color:#000; font-weight:bold" width="75" align="center">Exit</td>
            <td style="color:#000;font-weight:bold" width="115" align="center">Turnover Rate</td>
            <td style="color:#000;font-weight:bold" width="115" align="center">Retention Rate</td>
        </tr>
        <?php
			for ($i=1; $i <= $n; $i++){		
			  echo "<tr bgcolor=\"#F3F3F3\">
					  <td height=\"25\">$i</td>
					  <td align=\"center\">$thn[$i]</td>
					  <td align=right>$ttlemp_prev_thn[$i]</td>
					  <td align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&list=join&data=$thn[$i]')\">
					  $ttlemp_join_thn[$i]</a></td>					 
					  <td align=right>$totalemp[$i]</td>
					  <td align=right><a href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&list=resign&data=$thn[$i]')\">
					  $ttlemp_exit_thn[$i]</a></td>
					  <td align=right>$turnover[$i] %</td>
					  <td align=right>$retention[$i] %</td>
					  </tr>";		
			}
		?>
    </table>
    <br /><br />
	</center>
<?php
	}
?>
<script type="text/javascript">
 <!--
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
 //-->
</script>
</body>
</html>