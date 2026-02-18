<?php
	include "../connhr_bgt.php";
	include "../function_file/function_crypt.php";
	include "../function_file/function_cookies.php";
			  
	$username=getMyCookies("keico_username");
	$datefr=getMyCookies("startdate_graphics");
	$datetl=getMyCookies("enddate_graphics");
	
	if(empty($datefr) || empty($datetl)){
		echo "
<script language='javascript'>
window.location='../viewbudgetcomparea.php';
</script>
";
	}
	
	$n=0;
	
	$query="select * from `tbtprocntrcta`";
	$mysql=@mysql_query($query);	
	while($r=@mysql_fetch_array($mysql)){
		$projectid[$n]=$r['projectid'];
		$value[$n]=0;
		$query = "SELECT * FROM `tbbgtprocessa` ";
		$query .= "where `projectid`='".$projectid[$n]."' and `datet` between '$datefr' and '$datetl'";	
		$execute=@mysql_query($query);
		while($row=@mysql_fetch_array($execute)){
			$value[$n]+=floatval(decrypt($row['grandtotal']));
		}
			
		$n++;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Budgeting - Graphics Budget Compare</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script type="text/javascript" language="Javascript" src="JS/jquery-1.4.2.js"></script>
<script type="text/javascript" language="Javascript" src="JS/jquery.fusioncharts.js"></script>
<script language="Javascript" src="JS/FusionCharts.js"></script>
</head>

<body>
<p><span class="organization">Budgeting -&gt; Graphics Budgeting Compare</span></p>
<?php
	if($n!=0){
		$cekvalid=0;
		
		for($j=0;$j<$n;$j++){
			if ($value[$j]!=0){$cekvalid=1; break;}
		}
		
		if($cekvalid!=0){
?>
<center>
    <?php
		echo "<span style='font-size:10px;font-weight:bold;color:#F00;'>PERIODE :</span><br /><span style='font-size:10px;font-weight:bold;'>".$datefr." &nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp; ".$datetl."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "400",		
		type: "Column3D",
		data: "viewbudgetcomparea.php",
		dataFormat: "URIData"
	});
	</script>
	</center>
<?php
		}else{
			echo "&nbsp;&nbsp;&nbsp;<b>No data found or empty values for selected date...</b>" ;
		}
	}
?>
<table border="0" cellspacing="2" cellpadding="2">
<?php
	$m=1;
	$n=0;
	$query="select * from `tbbgtlista`";
	$mysql=@mysql_query($query);	
	while($r=@mysql_fetch_array($mysql)){
		$m++;
		$n++;
		if ($n % 3 == 0 || $n == 1){
			echo "
<tr>
";
		}
		
		echo "
<td width='410'>
<span id='myChart".$m."Container'>Loading FusionCharts!</span>
	
	<script type='text/javascript'>
	$('#myChart".$m."Container').insertFusionCharts({
		swfPath: 'Charts/',
		id: 'chart1',
		width: '400',
		height: '300',		
		type: 'Column3D',
		data: 'viewbudgetcomparea2.php?data=".$r['projectid']."',
		dataFormat: 'URIData'
	});
	</script>
</td>
";

		if ($n % 3 == 0 || $n == 1){
			echo "
</tr>
";
			$n=0;
		}
	}
?>
</table>
<span style="color:#F00; line-height:17px; font-weight:bold;">
&nbsp;&nbsp;&nbsp;Description :<br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;B&nbsp;=&nbsp;Billion<br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;M&nbsp;=&nbsp;Million<br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;K&nbsp;=&nbsp;Thousands<br />
</span>
</body>
</html>