<?php
	include "../function_file/function_cookies.php";
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$koneksi=@mysql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=@mysql_select_db("hr_hrms", $koneksi);
	$username=getMyCookies("keico_username");
	$company=getMyCookies("company_graphics");
	$empid=getMyCookies("empid_graphics");
	$division=getMyCookies("division_graphics");
	$dept=getMyCookies("department_graphics");
	$title=getMyCookies("title_graphics");
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$month++;
	$n=0;
	$where="";
	
	if(!empty($empid)){
		if(!empty($where))$where.=" AND ";
		$where.=" `empid`='$empid' ";
	}
	
	if(!empty($company)){
		if(!empty($where))$where.=" AND ";
		$where.=" `companyid`='$company' ";
	}
	
	if(!empty($division)){
		if(!empty($where))$where.=" AND ";
		if(empty($empid)){
			$where.=" `branchfrid`='$division' ";
		}else {
			$where.=" `divisionid`='$division' ";
		}
	}
	if(!empty($dept)){
		if(!empty($where))$where.=" AND ";
		$deptid=explode(",",$dept);
		if(empty($empid)){
			$where.=" `deptid`='$deptid[0]' ";
		}else {
			$where.=" `deptid`='$dept' ";
		}
	}
	
	if(!empty($where))$where=" where ".$where;		  
	if(empty($empid)){			  
		$query="select * from `tbtdepta` ".$where;
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$n++;
			$dept[$n]=$r['deptid'];
			$query = "SELECT sum(`tdk_masuk`) as total,sum(`masuk`) as totmasuk";		
			$query .= " FROM `rep_sum_daily` where `username`='$username' ";
			$query .="and `deptid`='".$r['deptname']."'";
	
			$execute=@mysql_query($query);
			$row=@mysql_fetch_array($execute);
			$ttl=$row['total'];//jumlah tidak masuk perdepartment		
			$ttlmasuk=$row['totmasuk'];
			$total_perdept[$n]=$ttl;
				
			$query = "SELECT count(*) as ttlemp FROM `rep_sum_daily` ";
			$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	
			$execute=@mysql_query($query);
			$row=@mysql_fetch_array($execute);
			$ttlemp=$row['ttlemp'];//jumlah employee
			$ttl_emp[$n]=$ttlemp;		
				
			//lalu cari jumlah hari dalam bulannya
			//$tgl=date('Y');
			$query = "SELECT * from `tbtstandardworka` where `companyid` = ";
			$query .= "'$company' and yearfr='$tgl'";
			$execute=@mysql_query($query);
			$row=@mysql_fetch_array($execute);
			$harikerja=intval($row[$month]);
			$ttlwork=intval($row[$month]) * $ttlemp;	
			
			if ($ttlwork==0 || intval($ttl)==0){
				$value[$n]=0;
			}else{
				$value[$n]=(intval($ttl) * 100) / $ttlwork;
			}
			
			//echo $dept[$n]." ttl dept ".$ttl." jumlah org ".$ttlemp." total work ".$ttlwork."--".$value[$n]."<br>";
			if($value[$n]>100){$value[$n]=100;}
			if($value[$n]<=0){$value[$n]=0;}
			
			
		}
	}else {
		$query_emp="select * from `tbempinfa` ".$where;
		$exec=@mysql_query($query_emp);
		//echo $query_emp;
		while($ada=@mysql_fetch_array($exec)){
			$query = "SELECT * FROM `rep_sum_daily` ";
			$query .= "where `username`='$username' and `empid`='$empid'";	
			
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
				$ttl_masuk=$r['masuk'];
				$ttl_absen=$r['tdk_masuk'];//jumlah masuk perdepartment	
				$ttl_libur=$r['hari_libur'];
				$ttl_leave=0;
				for($k=1;$k<=31;$k++){
					if($r['leave'.$k] > 0){
						$ttl_leave+=$r['leave'.$k];
					}
				}
			 $ttl_array=array(1=>$ttl_absen,$ttl_masuk,$ttl_leave,$ttl_libur);
			//lalu cari jumlah hari dalam bulannya
			//$tgl=date('Y');
			//echo $ttl_absen;
			$query = "SELECT * from `tbtstandardworka` where `companyid` = ";
			$query .= "'$ada[companyid]' and yearfr='$tgl'";			
	
		  
			$execute=@mysql_query($query);
			$row=@mysql_fetch_array($execute);
			$harikerja=intval($row[$month]) ;
			
			if ($harikerja==0 || intval($ttl_absen)==0){
				$value=0;
			}else{
				$value_leave=round((intval($ttl_leave)  / $harikerja) * 100,2);
				$value_libur=round((intval($ttl_libur)  / $harikerja) * 100,2);
				$value_masuk=round((intval($ttl_masuk)  / $harikerja) * 100,2);
				$value_keluar=round((intval($ttl_absen)  / $harikerja) * 100,2);
				$value=array(1=>$value_keluar,$value_masuk,$value_leave,$value_libur);
			}
		 	$dept=array(1=>"Absent","Present","Leave","Public Holiday");
			//echo $dept[$n]." ttl dept ".$ttl." jumlah org ".$ttlemp." total work ".$ttlwork."--".$value[$n]."<br>";
			
		}
	}
	
	$cek=0;
	
	if(empty($empid)){
		for ($i=1;$i<=$n;$i++){	
			if ($value[$i]+0>0)$cek=1;
		}
	}else {
		for ($i=1;$i<=count($value);$i++){
			if ($value[$i] > 0)$cek=1;
		}
		
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Not Present</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="JS/jquery-1.4.2.js"></script>
<script type="text/javascript" src="JS/jquery.fusioncharts.js"></script>
<SCRIPT LANGUAGE="Javascript" SRC="JS/FusionCharts.js"></SCRIPT>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Not Present</span></p>
<?php
	if ($cek==0){
		if(!empty($empid)){
			echo "<p style='padding-left:15px'><b>Data Record's Null for You.</b></p>";
		}else {
			echo "<p style='padding-left:15px'><b>Data Record's Null for all department.</b></p>";
		}
	}else{
?>
<center>
    <?php
		$month=substr($_GET["startdate"],5,2)+0;
		echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))." &nbsp;&nbsp;&nbsp;&nbsp; To &nbsp;&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
	?>
	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "400",		
		type: "Column3D",
		data: "viewgraphabsenta.php?valmonth=<?php echo $month;?>&companyid=<?php echo $_GET["companyid"];?>",
		dataFormat: "URIData"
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
			if($total_perdept[$i] > 0){
				$j++;
				$total+=$ttl_emp[$i];
				$total2+=$total_perdept[$i];
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td>$j</td>
						<td>$dept[$i]</td>
						<td  align=\"center\">$ttl_emp[$i]</td>
						<td  align=\"center\"><a href=\"javascript:Popup('viewlistabsenta.php?empid=$empid&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username')\">$total_perdept[$i]</a> Days</td>
				</tr>";
			}
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td  align=\"center\" colspan=\"2\">Total</td>
						<td  align=\"center\">".$total." </td>
						<td  align=\"center\">".$total2." Days</td>
				</tr>";
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td colspan=\"2\" align=\"center\">Work Standard</td>
						<td colspan=\"2\" align=\"center\">".$harikerja." Days</td>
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
						<td>$dept[$i]</td>
						<td><a href=\"javascript:Popup('viewlistabsenta.php?empid=$empid&category=$dept[$i]&bulan=$month&tahun=$tgl&username=$username')\">$ttl_array[$i]</a> Days</td>
				</tr>";
			}
			if($i==count($value)){
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td colspan=\"2\" align=\"center\">Total</td>
						<td>".$total." Days</td>
				</tr>";
				echo "<tr bgcolor=\"#CCCCCC\" height=\"25\">
						<td colspan=\"2\" align=\"center\">Work Standard</td>
						<td>".$harikerja." Days</td>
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