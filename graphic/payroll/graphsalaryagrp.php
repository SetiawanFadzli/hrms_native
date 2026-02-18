<?php
	include "function_file/function_cookies.php";
	include "function_file/function_crypt.php";
	
	
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	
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
	$year=getMyCookies("year");	
	$criteria=getMyCookies("criteria");	
	
	$dept=$_GET['department'];	
	//echo $_GET['department'];	
	$query="select * from `tbtcutoffa` limit 1";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	if ($r){
		$startmonthly=$r['start_monthly'];
		$endmonthly=$r['end_monthly'];
		
		$start1daily=$r['start1_daily'];
		$end1daily=$r['end1_daily'];
		
		$start2daily=$r['start2_daily'];
		$end2daily=$r['end2_daily'];
	}
		
	for ($i=1;$i<=12;$i++){
		switch ($i){
			case 1: $month[$i]="Jan";break;
			case 2: $month[$i]="Feb";break;
			case 3: $month[$i]="Mar";break;
			case 4: $month[$i]="Apr";break;
			case 5: $month[$i]="May";break;
			case 6: $month[$i]="Jun";break;
			case 7: $month[$i]="Jul";break;
			case 8: $month[$i]="Aug";break;
			case 9: $month[$i]="Sept";break;
			case 10: $month[$i]="Oct";break;
			case 11: $month[$i]="Nov";break;
			case 12: $month[$i]="Dec";break;
		}
	}
	
	$ammount_total=0;
	for ($i=1;$i<=12;$i++){
		if ($i>12){
			$monthend=sprintf("%02d", 1);
		}else{
			$monthend=sprintf("%02d", $i);
		}
	
		$ammount_month[$i]=0;
			$innerjoin=" inner join `tbempinfa` on `tbpayprocessa`.`empid`=`tbempinfa`.`empid` where `tbpayprocessa`.`empid`=`tbempinfa`.`empid`";
			if (strlen($companyid)>1){
				$comp=" and `tbempinfa`.`companyid`='$companyid'";
				$innerjoin=$innerjoin.$comp;
			}
		if ($i>12){
			$yearm=$year+1;
			$month1=sprintf("%02d", $i);	
			$months2=sprintf("%02d", $i+1);	
			$query="select * from `tbpayprocessa`".$innerjoin." and (`tbpayprocessa`.`datefr`='$year-$month1-$startmonthly' or 
			`tbpayprocessa`.`datefr`='$year-$month1-$start1daily' or `tbpayprocessa`.`datefr`='$year-$months2-$start2daily') and 
			(`tbpayprocessa`.`datetl`='$yearm-$monthend-$endmonthly'
			or `tbpayprocessa`.`datetl`='$yearm-$monthend-$end1daily' or `tbpayprocessa`.`datetl`='$yearm-$monthend-$end2daily')";		
		}elseif($i==1){
			$yearm=$year-1;
			$monthf=12;
			$query="select * from `tbpayprocessa`".$innerjoin." and (`tbpayprocessa`.`datefr`='$yearm-$monthf-$startmonthly' or 
			`tbpayprocessa`.`datefr`='$yearm-$monthf-$start1daily' or `tbpayprocessa`.`datefr`='$year-$monthend-$start2daily') and 
			(`tbpayprocessa`.`datetl`='$year-$monthend-$endmonthly'
			or `tbpayprocessa`.`datetl`='$year-$monthend-$end1daily' or `tbpayprocessa`.`datetl`='$year-$monthend-$end2daily')";		
		}else{
			$month1=sprintf("%02d", $i-1);	
			$months2=sprintf("%02d", $i);	
			$query="select * from `tbpayprocessa`".$innerjoin." and (`tbpayprocessa`.`datefr`='$year-$month1-$startmonthly' or 
			`tbpayprocessa`.`datefr`='$year-$month1-$start1daily' or `tbpayprocessa`.`datefr`='$year-$months2-$start2daily') and 
			(`tbpayprocessa`.`datetl`='$year-$monthend-$endmonthly'
			or `tbpayprocessa`.`datetl`='$year-$monthend-$end1daily' or `tbpayprocessa`.`datetl`='$year-$monthend-$end2daily')";		
		}
		
		if (strlen($dept)>1){
			$query.=" and `tbpayprocessa`.`deptid`='$dept'";
		}
		//convert_query($query);

		//echo $query."<br>";
		$sql=sql_query($query);
		while ($r=sql_fetch_array($sql)){	
			$salary=decrypt($r['netto']);
			$ammount_month[$i]+=$salary;				
		}	
		
		$ammount_total+=$ammount_month[$i];
	}
		
	
	$cek=0;
	for ($i=1;$i<=12;$i++){		
		if ($ammount_month[$i]+0>0)$cek=1;
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Salary Graph</title>
<?php echo $grabber; ?>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Salary Graph</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for Salary.</b></p>";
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
		data: "graphic/payroll/viewgraphsalarya.php?companyid=<?php echo getMyCookies("companyid");?>&department=<?php echo $_GET["department"];?>",
		dataFormat: "URIData"
	});
	</script>
	<br />
    <hr width="500" />
    <br />
    <strong>Years : &nbsp; <?php echo $year; ?></strong>
    <br /><br />
    <table height="70" border="1" style="border-collapse: collapse;">
    	<tr bgcolor="#F3F3F3">
        	<td height="30" style="color:#000; font-weight:bold; width:35px;" align="center">No</td>
            <td style="color:#000; font-weight:bold " width="65" align="center">Month</td>
            <td style="color:#000; font-weight:bold " width="205" align="center">Total Salary (Rp)</td>     
        <?php
			for ($i=1;$i<=12;$i++){		
			  echo "<tr bgcolor=\"#FFFFFF\">
					  <td height=\"25\" style=\"padding-left: 3px;\">$i</td>
					  <td align=center>$month[$i]</td>
					  <td align=right style=\"padding-right: 3px;\">".number_format($ammount_month[$i], 0, ".", ",")."</td>					
					  </tr>";						
			}
			
			 echo "<tr bgcolor=\"#F3F3F3\">
					<td align=center colspan=2 height=\"30\">Total</td>
					<td align=right>".number_format($ammount_total, 0, ".", ",")."</td>	
				</tr>";	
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