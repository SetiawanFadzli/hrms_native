<?php
	include "function_file/function_cookies.php";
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
	$company=getMyCookies("company_graphics");
	$dept=getMyCookies("department_graphics");
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	//$empid = getMyCookies("empid_graphics");
	$month++;
	$n=0; 
	
	if(!empty($company)){
		if(!empty($where))$where.=" AND ";
		$where.=" `companyid`='$company' ";
	}
	
	if(!empty($where))$where=" where ".$where;	
	
	$query="select * from `tbtdepta` ".$where;	
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$dept[$n]=$r['deptid'];
		$deptname[$n]=$r['deptname'];
		$query = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`tot_jam_kerja`, time)))) as total FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	

		
		$query2="select SUM(DATEPART(second,[tot_jam_kerja]) + 60 * datepart(minute,[tot_jam_kerja]) + 3600 * datepart(hour,[tot_jam_kerja])) as [total] from [rep_sum_daily] where [username]='$username' and 
				[deptid]='".$r['deptname']."'";		
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute);
		$ttl=$row['total'];	
		
		if($DBTYPE=="sql server"){
			$ttl=gmdate("H:i",$row['total']);
		}
		
		$ttl=explode(":", $ttl);	
		$ttl_perdept[$n]=$ttl[0];
		$value[$n]=$ttl[0];
		if (empty($value[$n])){$value[$n]=0;}
		if ($value[$n]=="00"){$value[$n]=0;}
		
		$query_cekEmp="SELECT count(empid) as total_emp FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."' and substring(tot_jam_kerja,1,2) > '0' ";
		
		$query_cekEmp2="SELECT count([empid]) as [total_emp] FROM [rep_sum_daily] where [username]='$username' and [deptid]='".$r['deptname']."' and substring([tot_jam_kerja],1,2) > '00'";
		
		$query_exec=sql_query($query_cekEmp, $query_cekEmp2);
		$hasil=sql_fetch_array($query_exec);
		$jml_emp=$hasil['total_emp'];
		$ttl_emp[$n]=$jml_emp;
	}
	
	$cek=0;
	for ($i=1;$i<=$n;$i++){	
		if ($value[$i]+0>0){$cek=1;}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<?php echo $grabber; ?>
</head>

<body>
<p class='title_top_content'>Graphics -&gt; Working Hour</p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for all department.</b></p>";
	}else{
?>
<center>
    <?php
		echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))." &nbsp;&nbsp;&nbsp;&nbsp; To &nbsp;&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "900",
		height: "400",		
		type: "Column3D",
		data: "graphic/attendance/viewgraphworkhoura.php",
		dataFormat: "URIData"
	});
	
	$(document).ready(function () {     
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
	});
	var stile = "top=150, left=250, width=500, height=800,scrollbars=1";
	  function Popup(apri) {
		window.open(apri, "", stile);
    }
	</script>
    
     </br></br>
    <table width="500" height="100" border="1">
    
   <?php
    if(empty($empid)){
		echo "<tr bgcolor=\"#F3F3F3\">
        <td style=\"color:#000; font-weight:bold; width:20px\">No</td>
        <td style=\"color:#000;font-weight:bold\">Description</td>
		 <td style=\"color:#000;font-weight:bold\">Employee Total</td>
        <td style=\"color:#000;font-weight:bold\">Count</td>
   		</tr>";
		$j=0;

		for ($i=1;$i<=$n;$i++){	
			if($ttl_perdept[$i] > 0){
				$j++;
				$total+=$ttl_emp[$i];
				$total2+=$ttl_perdept[$i];
				
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td>$j</td>
						<td>$deptname[$i]</td>
						<td  align=\"center\">$ttl_emp[$i]</td>
						<td  align=\"center\"><a class=\"iframe\" href=\"attendance_graphic.php?menu=viewlistworkhour.php&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username\">$ttl_perdept[$i]</a> Hours</td>
				</tr>";
			}
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td  align=\"center\" colspan=\"2\">Total</td>
						<td  align=\"center\">".$total." </td>
						<td  align=\"center\">".$total2." Hours</td>
				</tr>";
				
			}
		}
	}else {
		echo "<tr bgcolor=\"#F3F3F3\">
        <td style=\"color:#000; font-weight:bold; width:20px\">No</td>
        <td style=\"color:#000;font-weight:bold\">Description</td>
        <td style=\"color:#000;font-weight:bold\">Count</td>
   		</tr>";
		$j=0;

		for ($i=1;$i<=count($value);$i++){
			
			if($value[$i] > 0){
				$j++;
				$total+=$ttl_array[$i];
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td>$j</td>
						<td>$deptname[$i]</td>
						<td><a class=\"iframe\" href=\"attendance_graphic.php?menu=viewlistworkhour.php&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username\">$ttl_array[$i]</a> Hours</td>
				</tr>";
			}
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td colspan=\"2\" align=\"center\">Total</td>
						<td>".$total." Hours</td>
				</tr>";
				
			}
		}
		
	}
  	
   ?>
    
    </table>
	</center>
<?php
	}
?>
</body>
</html>