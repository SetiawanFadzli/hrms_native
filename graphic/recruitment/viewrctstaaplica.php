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
	
	$opt1=getMyCookies("opt1");//baca flags status karyawan
	$opt2=getMyCookies("opt2");	//filter
	$id_job=getMyCookies("id_job");	//filter
	
	list($kodejob,$nama)=explode(",",$id_job);
	
	switch (strtolower($opt2)){
		case "1"://position
			$strfield="positionid";
			$criteria="Position";
			break;
		case "2"://experience
			$strfield="positionid";
			$criteria="Experience";
			break;
		case "3"://education
			$criteria="Education";
			break;
		case "4"://gender			
			$strfield="genderid";
			$criteria="Gender";
			break;
		case "5"://age
			$strfield="age";
			$criteria="Age";
			break;
	}

	$n=0;
	/*if ($opt1=='' or $opt1=='0'){
		$query="select * from `tbrctpersinfa` where ` ";
	}elseif ($opt1=='1'){
		$query="select * from `hr_atts`.`tbtdivisiona`";
	}elseif ($opt1=='2'){
		$query="select * from `hr_atts`.`tbtdivisiona`";
	}
	*/
	
	
	$n=0;	
	if ($opt2=="1" || $opt2=="4"){	
		$query="select distinct(`".$strfield."`) from `tbrctpersinfa` where `requestid`='$kodejob'";
		$execute=sql_query($query);			
		echo $execute;
		while ($rd=sql_fetch_array($execute)){	
			echo "Masuk";
			$n++;	
			$nama=explode(",",$rd[$strfield]);
			$kode[$n]=$nama[1];
									
			$query = "SELECT count(`".$strfield."`)  as total FROM `tbrctpersinfa` ";
			$query .= "where `".$strfield."`='".$rd[$strfield]."' and `requestid`='$kodejob'";				
	
	
			$execute1=sql_query($query);
			$row1=sql_fetch_array($execute1);
			$totalfield[$n]=$row1['total'];
			$total1+=$totalfield[$n];
			//total perrequest
			$query = "SELECT count(`requestid`) as total FROM `tbrctpersinfa` where `requestid`='$kodejob'";
			$execute1=sql_query($query);
			$row1=sql_fetch_array($execute1);
			$totalreq[$n]=$row1['total'];
			//dalam persen
			$value[$n]=(intval($totalfield[$n]) * 100) / $totalreq[$n];
	
		}
	}elseif ($opt2=="5"){//umur
		$n++;
		$thn=date('Y');//dapatkan tahun skr
		
		$kode[$n]="1-20";
		$query="select count(*) as total from `tbrctpersinfa` where `requestid`='$kodejob' and 
				($thn - substring(`birthday`,1,4)) between '1' and '20'";
		$query2="select count(*) as [total] from [tbrctpersinfa] where [requestid]='$kodejob' 
				and  ($thn - CONVERT(INT, substring(CAST([birthday] AS CHAR(20)), 1, 4))) between '1' and '20'";
		$execute1=sql_query($query, $query2);
		$row1=sql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="21-30";
		$query="select count(*) as `total` from `tbrctpersinfa` where `requestid`='$kodejob' and 
				($thn - substring(`birthday`,1,4)) between '21' and '30'";
		$query2="select count(*) as [total] from [tbrctpersinfa] where [requestid]='$kodejob' 
				and  ($thn - CONVERT(INT, substring(CAST([birthday] AS CHAR(20)), 1, 4))) between '21' and '30'";
		$execute1=sql_query($query, $query2);
		$row1=sql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="31-40";
		$query="select count(*) as `total` from `tbrctpersinfa` where `requestid`='$kodejob' and 
				($thn - substring(`birthday`,1,4)) between '31' and '40'";
		$query2="select count(*) as [total] from [tbrctpersinfa] where [requestid]='$kodejob' 
				and  ($thn - CONVERT(INT, substring(CAST([birthday] AS CHAR(20)), 1, 4))) between '31' and '40'";
		$execute1=sql_query($query, $query2);
		$row1=sql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		
		$kode[$n]="41-50";
		$query="select count(*) as `total` from `tbrctpersinfa` where `requestid`='$kodejob' and 
				($thn - substring(`birthday`,1,4)) between '41' and '50'";
				echo $query." 4";
		$query2="select count(*) as [total] from [tbrctpersinfa] where [requestid]='$kodejob' 
				and  ($thn - CONVERT(INT, substring(CAST([birthday] AS CHAR(20)), 1, 4))) between '41' and '50'";
		$execute1=sql_query($query, $query2);
		$row1=sql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="51-60";
		$query="select count(*) as `total` from `tbrctpersinfa` where `requestid`='$kodejob' and 
				($thn - substring(`birthday`,1,4)) between '51' and '60'";
		$query2="select count(*) as [total] from [tbrctpersinfa] where [requestid]='$kodejob' 
				and  ($thn - CONVERT(INT, substring(CAST([birthday] AS CHAR(20)), 1, 4))) between '51' and '60'";
		$execute1=sql_query($query, $query2);
		$row1=sql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		
		for ($i=1;$i<=$n;$i++){
			//total perrequest
			$query = "SELECT count(`requestid`) as total FROM `tbrctpersinfa` where `requestid`='$kodejob'";
			$execute1=sql_query($query);
			$row1=sql_fetch_array($execute1);
			$totalreq[$i]=$row1['total'];
			//dalam persen
			$value[$i]=(intval($totalfield[$i]) * 100) / $totalreq[$i];		
		}		
	}//endif opt2
	

	$cek=0;
	for ($i=1;$i<=$n;$i++){				
		if ($value[$i]+0>0)$cek=1;
		
	}

	

		echo "<graph caption='Percentage By $criteria' xAxisName='$criteria' yAxisName='Percentase' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<=$n;$i++) {
			echo "<set name='$kode[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>