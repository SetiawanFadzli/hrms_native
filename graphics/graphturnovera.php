<?php
	include "function_file/function_cookies.php";
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$koneksi=@mysql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=@mysql_select_db("hr_hrms", $koneksi);
	$username=getMyCookies("keico_username");
	$company=$_GET['company'];
	$tgl=getMyCookies("year_graphics");	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
				  
	$query="select min(hiredate) as tahunmin from `tbempinfa`";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	if ($r){
		$min_thn=substr($r['tahunmin'],0,4);
	}
	
	
	$max_thn=date('Y');
	
	$n=0;
	for($i=$min_thn;$i<=$max_thn;$i++){		
		$n++;
		$thn[$n]=$i;		
		$thn_prev=$i-1;
		
		//tahun sebelumnya
		if ($n==1){
			$str="SELECT  count(*) as totaljoin from `tbempinfa` where date_format(hiredate,'%Y')='$thn_prev'";
			$dr=@mysql_query($str);
			$drcheck=@mysql_fetch_array($dr);
			if ($drcheck){			
				$ttlemp_prev_thn[$n]=$drcheck['totaljoin'];
			}
		}else{
			$ttlemp_prev_thn[$n]=$totalemp[$n-1]-$ttlemp_exit_thn[$n-1];
		}
		
		//total join karyawan
		$str="SELECT  count(*) as totaljoin from `tbempinfa` where date_format(hiredate,'%Y')='$i'";		
		$dr=@mysql_query($str);
		$drcheck=@mysql_fetch_array($dr);
		if ($drcheck){			
			$ttlemp_join_thn[$n]=$drcheck['totaljoin'];			
		}
		
		//resign
		$str="SELECT  count(*) as totalexit from `tbempinfa` where date_format(resigndate,'%Y')='$i' and 
		(resign_aktif='u' or resign_aktif='')";
		$dr=@mysql_query($str);
		$drcheck=@mysql_fetch_array($dr);
		if ($drcheck){			
			$ttlemp_exit_thn[$n]=$drcheck['totalexit'];
		}
	
	
		$totalemp[$n]=($ttlemp_prev_thn[$n]+$ttlemp_join_thn[$n])-$ttlemp_exit_thn[$n];
	
		if ($totalemp[$n]==0 and $ttlemp_exit_thn[$n]==0){
			$turnover[$n]=0;
			
		}else{			
			$turnover[$n]=round((intval($ttlemp_exit_thn[$n]) * 100) / $totalemp[$n]);		
		}
		
		$retention[$n]=100-$turnover[$n];

	}
	
	$cek=0;
	for ($i=1;$i<=$n;$i++){		
		if ($totalemp[$i]+0>0)$cek=1;
	}
	

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Employees Turnover</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script type="text/javascript" language="Javascript" src="JS/jquery-1.4.2.js"></script>
<script type="text/javascript" language="Javascript" src="JS/jquery.fusioncharts.js"></script>
<script language="Javascript" src="JS/FusionCharts.js"></script>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Employees Turnover</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for all Employees.</b></p>";
	}else{
?>
<center>
    <?php
		echo "<span style='font-size:14px;font-weight:bold;'>".$company."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "400",		
		type: "Column3D",
		type:"Bar2D",
		data: "viewgraphturnovera.php?companyid=<?php echo $_GET["companyid"];?>",
		dataFormat: "URIData"
	});
	</script>
  
    <table width="500" height="70" border="1">
    	<tr bgcolor="#F3F3F3">
        	<td  style="color:#000; font-weight:bold; width:20px">No</td>
            <td style="color:#000; font-weight:bold ">Year</td>
            <td style="color:#000; font-weight:bold ">Prev Emp</td>
            <td style="color:#000; font-weight:bold ">New Join</td>
            <td style="color:#000; font-weight:bold ">Curr Emp</td>
            <td style="color:#000; font-weight:bold ">Exit</td>
            <td style="color:#000;font-weight:bold">Turnover Rate</td>
            <td style="color:#000;font-weight:bold">Retention Rate</td>
        </tr>
        <?php
			for ($i=1;$i<=$n;$i++){		
			  echo "<tr bgcolor=\"#F3F3F3\">
					  <td >$i</td>
					  <td>$thn[$i]</td>
					  <td align=center>$ttlemp_prev_thn[$i]</td>
					  <td align=center><a href=\"javascript:Popup('viewgraphlistmanpower.php?list=join&data=$thn[$i]')\">
					  $ttlemp_join_thn[$i]</a></td>					 
					  <td>$totalemp[$i]</td>
					  <td align=center><a href=\"javascript:Popup('viewgraphlistmanpower.php?list=resign&data=$thn[$i]')\">
					  $ttlemp_exit_thn[$i]</a></td>
					  <td align=center>$turnover[$i] %</td>
					  <td align=center>$retention[$i] %</td>
					  </tr>";		
			}
		?>
    </table>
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