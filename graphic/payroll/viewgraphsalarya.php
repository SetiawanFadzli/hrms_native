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
	$company=getMyCookies("companyid");
	
	$year=getMyCookies("year");	
	$criteria=getMyCookies("criteria");	
	$dept=$_GET['department'];	
	//echo $dept;
	//get cutt of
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
		//echo $query."<br>";
		$sql=sql_query($query);
		while ($r=sql_fetch_array($sql)){	
			$salary=decrypt($r['netto']);
			$ammount_month[$i]+=$salary;				
		}
			$amount_month[$i]="12";
	}
	
		
			 
	echo "<graph caption='Percentage Of Salary Graph' xAxisName='Month' yAxisName='Percentase' numberPrefix=''>";
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
		
	for ($i=1;$i<=12;$i++) {
		echo "<set name='$month[$i]' value='$ammount_month[$i]' color='$colors[$i]' />";
	}
			  
	echo "</graph>";
	
?>