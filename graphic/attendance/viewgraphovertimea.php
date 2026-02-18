<?php
	include "../../common/function/function.php";
	include "../../function_file/function_cookies.php";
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
	$empid=getMyCookies("empid_graphics");
	$division=getMyCookies("division_graphics");
	$dept=getMyCookies("department_graphics");
	$title=getMyCookies("title_graphics");
	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$n=0;
	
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
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$n++;
			$dept[$n]=$r['deptid'];
			$deptname[$n]=$r['deptname'];
			$query = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`real_overtime`, time)))) as total FROM `rep_sum_daily` ";
			$query .= "where `username`='$username' and `deptid`='".$r['deptname']."'";	

			$query2="select SUM(DATEPART(second,[real_overtime]) + 60 * datepart(minute,[real_overtime]) + 3600 * datepart(hour,[real_overtime])) AS 
					[total] from [rep_sum_daily] where [username]='$username' and [deptid]='".$r['deptname']."'";
					
			
			
			$execute=sql_query($query, $query2);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];	
			
			if($DBTYPE=="sql server"){
				$ttl=gmdate("H:i",$row['total']);
			}
			$ttl=explode(":", $ttl);	
			$ttl_perdept[$n]=intval($ttl[0]);
			$value[$n]=$ttl[0];
			if (empty($value[$n])){$value[$n]=0;}
			if ($value[$n]=="00"){$value[$n]=0;}
			
			$query_cekEmp="SELECT count(empid) as total_emp FROM `rep_sum_daily` where `username`='$username' 
							and `deptid`='".$r['deptname']."' and substring(real_overtime,1,2) > '00' ";
			
			$query_cekEmp2="SELECT count([empid]) as [total_emp] FROM [rep_sum_daily] where 
							[username]='$username' and [deptid]='".$r['deptname']."' and substring([tot_jam_kerja],1,2) > '00'";
							
			
			$query_exec=sql_query($query_cekEmp, $query_cekEmp2);
			$hasil=sql_fetch_array($query_exec);
			$jml_emp=$hasil['total_emp'];
			$ttl_emp[$n]=$jml_emp;
		}
	}else {
		$query_emp="select * from `tbempinfa` ".$where;
		$exec=sql_query($query_emp);
		//echo $query_emp;
		while($ada=sql_fetch_array($exec)){
			$query = "SELECT SEC_TO_TIME(TIME_TO_SEC(CONVERT(`real_overtime`, time))) as total FROM `rep_sum_daily`  ";
			$query .= "where `username`='$username' and `empid`='$empid'";	

			$query2="select [gettime](SUM(DATEDIFF(SECOND, 0, CAST([real_overtime] AS time)))) AS 
					[totall] from [rep_sum_daily] where [username]='$username' and [empid]='$empid'";
					
			$mysql=sql_query($query, $query2);
			$r=sql_fetch_array($mysql);
			$ttl_overtime=$r['total'];
			$ttl_overtime=explode(":", $ttl_overtime);
			
			$value_ot=intval($ttl_overtime[0]);
			$ttl_array=array(1=>$value_ot);
			if (empty($value_ot)){$value_ot=0;}
			if ($value_ot=="0"){$value_ot=0;}
			$value=array(1=>$value_ot);
		 	$dept=array(1=>"Overtime");
		}
	}
	
	if(empty($empid)){		  
		echo "<graph caption='Overtime' xAxisName='Department ID' yAxisName='Hours' numberPrefix=''>";
	}else {
		echo "<graph caption='Overtime' xAxisName='Overtime Record' yAxisName='Hours' numberPrefix=''>";
	}
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
	
	if(empty($empid)){	
		for ($i=0;$i<=$n;$i++) {
			//$bulan=konversi_bulan($data[bulan]);
			echo "<set name='$deptname[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
	}else {
		for ($i=0;$i<=count($value);$i++) {
			//$bulan=konversi_bulan($data[bulan]);
			if($value[$i] > 0){
				echo "<set name='$deptname[$i]' value='$value[$i]' color='$colors[$i]' />";
			}
		}
	}
	echo "</graph>";
?>