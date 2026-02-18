<?php
	include "../../function_file/function_cookies.php";
	include "../../common/function/function.php";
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
	$company=getMyCookies("company_graphics");
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$month++;
	$n=0;
	$where="";
	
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
		$query = "SELECT sum(`masuk`) as `total` FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	
		$query2 = "SELECT sum(CONVERT(INT, [masuk])) as [total] FROM [rep_sum_daily] ";
		$query2 .= "where [username]='$username' and [deptid]='".$r['deptname']."'";
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute);
		$ttl[$n]=floatval($row['total']);//jumlah masuk perdepartment	
		
		$query = "SELECT count(*) as `ttlemp` FROM `rep_sum_daily` ";
		$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	
		$execute=sql_query($query);
		$row=sql_fetch_array($execute);
		$ttlemp[$n]=$row['ttlemp'];//jumlah employee	
		
		$query = "SELECT * from `tbtstandardworka` where `companyid` = ";
		$query .= "'$company' and `yearfr`='$tgl'";		
		
		$execute=sql_query($query);
		$row=sql_fetch_array($execute);
		$ttlstdwork=intval($row[$month]);
		$ttlwork=intval($row[$month]) * $ttlemp[$n];
		
		if ($ttlwork==0 || intval($ttl)==0){
			$value[$n]=0;
		}else{
			$value[$n]=(intval($ttl[$n]) * 100) / $ttlwork;
		}		
			
	}
	
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
	
	echo "<graph caption='Percentage Of Present' xAxisName='Department ID' yAxisName='Percentase' numberPrefix=''>";
	
	for ($i=1;$i<=$n;$i++) {
		echo "<set name='$dept[$i]' value='$ttl[$i]' color='$colors[$i]' />";
	}	
			  
	echo "</graph>";
?>