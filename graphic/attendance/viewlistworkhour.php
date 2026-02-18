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
	$company=getMyCookies("company_graphics");
	$division=getMyCookies("division_graphics");
	$category=$_GET["category"];		
	$empid=$_GET['empid'];
	$bulan=$_GET['bulan'];
	$tahun=$_GET['tahun'];
	$username=$_GET['username'];
	$datefr=sprintf("%04d",$tahun)."-".sprintf("%02d",$bulan)."-01";
	$countday=cal_days_in_month(CAL_GREGORIAN, substr($datefr,5,2), substr($datefr,0,4));
	$akhir=intval($countday);
	$datefl=substr($datefr,0,4)."-".substr($datefr,5,2)."-".$akhir;
	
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
	if(!empty($category)){
		if(!empty($where))$where.=" AND ";
		if(empty($empid)){
			$where.=" `deptid`='$category' ";
		}else {
			$query="select * from `tbtdepta` WHERE `deptid` = '$category'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$name=$category . "," . $r["deptname"];
			$where.=" `deptid`='$name' ";
		}
	}
	
	if(!empty($where))$WHERE=" where ".$where;	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">List <?php echo $category;?></p>
	<table width="625" height="100" border="0">
	<?php
      if(!empty($empid)){
		  //cek ke employee
		  $query_emp="select * from `tbempinfa` ".$WHERE;
		  $cek_exec=sql_query($query_emp);
		  $cek_find=sql_fetch_array($cek_exec);
		  if($cek_find){
			  $query="select * from `rep_sum_daily` where `username`='$username' and `empid`='$empid' and (`datem` between '$datefr' and '$datefl') order by datem asc ";
			  $db=sql_query($query);
			  ?><table width="500" height="10" border="1">
				  <tr bgcolor="#999999">
					  <td align="center">No</td>
					  <td align="center">Date</td>
					  <td align="center">Total Working Hour</td>
				  </tr>
			  <?php
			  $n=0;
			  while ($dr=sql_fetch_array($db)){
				  if($dr['day'] =='0' and $dr['leaveid']=='' and $dr['totalworking'] !='00:00' and ($dr['timein'] !='' || $dr['timeout'] !='')){
					  $n++;
					  echo "<tr>
						  <td>$n</td>
						  <td>$dr[datem]</td>
						  <td>".$dr['totalworking']." </td>
					  </tr>";
				  }
				  
			  }?></table><?php
		  
		  }
				
		
	// klo tidak ada empid	
	  }else {
		 $n=0;
		 $query="select * from `tbtdepta` ".$WHERE;
		 //echo $query;
		 $mysql=sql_query($query);
		 while($r=sql_fetch_array($mysql)){	
		   if($r['deptid'] == $category){
			  echo" <table width=\"500\" height=\"10\" border=\"1\">
						<tr bgcolor=\"#999999\">
							<td align=\"center\">No</td>
							<td align=\"center\">Employee ID</td>
							<td align=\"center\">Employee Name</td>
							<td align=\"center\">Total Working Hour</td>
			</tr>";
			  $query_cek="SELECT * FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."' and substring(`tot_jam_kerja`,1,2) > '00'";
			  $exec_cek=sql_query($query_cek);
			  while($find=sql_fetch_array($exec_cek)){
				  $WH=explode(":",$find['tot_jam_kerja']);
				//if(intval($WH[0]) > 0){
					$n++;
					echo "<tr>
								<td>$n</td>
								<td>$find[empid]</td>
								<td>$find[name]</td>
								<td>".$WH[0]." Hours</td>
							</tr>";
				//}
			  }
			echo "</table>";
			break;
		   }
		 	
		 }
	  }
	?>
	</table><br />
    <input type="button" name="btnclose" id="btnclose" class="button_delete" onClick="window.close();" value="Close" />
</body>
</html>