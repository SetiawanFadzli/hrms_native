<?php 
	include "listmenu.php";
		
	$query="delete from `tbsecmenuaccessa` where `grpmenuaccessa`='admin'";
	$EXE=sql_query($query);
	sql_free_result($EXE);
	
	$query="select `modulename`, `mainmenu`, `countmenu`, `submenu`, `valuemenu`, `imagesmenu`, `statusmenu` 
			from `tbsecmenulista`";
	$mysql=sql_query($query);	
	while($r=sql_fetch_array($mysql)){
		$query="insert into `tbsecmenuaccessa` (`grpmenuaccessa`, `statusmenu`, `modulename`, `mainmenu`, `countmenu`, 
				`submenu`, `valuemenu`, `active`, `read`, `write`, `update`, `delete`, `approval`, `publish`, `updated`, 
				`userupdated`, `imagesmenu`) values ('admin', '".$r['statusmenu']."', '".$r['modulename']."', 
				'".$r['mainmenu']."', '".$r['countmenu']."', '".$r['submenu']."', '".$r['valuemenu']."', 'c', 'c', 'c', 
				'c', 'c', 'c', 'c', '2011-01-01', 'admin', '".$r['imagesmenu']."')";
				
		$EXE=sql_query($query);
		sql_free_result($EXE);
	}
	sql_free_result($mysql);
	
	$query="delete from `tbseccompaccessa` where `grpcompaccessa`='admin'";	
	$EXE=sql_query($query);
	
	$i = 0;	
	$sqlquery="SELECT `companyid`, `companyname` FROM `tbtcompanya`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "company";
		$sectionid[$i] = $data['companyid'];
		$sectionname[$i] = $data['companyname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `divisionid`, `divisionname` FROM `tbtdivisiona`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "division";
		$sectionid[$i] = $data['divisionid'];
		$sectionname[$i] = $data['divisionname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `deptid`, `deptname` FROM `tbtdepta`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "dept";
		$sectionid[$i] = $data['deptid'];
		$sectionname[$i] = $data['deptname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `titleid`, `titlename` FROM `tbttitlea`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "title";
		$sectionid[$i] = $data['titleid'];
		$sectionname[$i] = $data['titlename'];
	} //end while
	sql_free_result($Rquery);
	
	for($j=1;$j<=$i;$j++){
		$query="insert into `tbseccompaccessa` (`grpcompaccessa`, `sectionstatus`, `sectionid`, `sectionname`, `active`, ";
		$query.="`approved`, `updated`, `userupdated`, `grppt`, `grpdiv`, `grpdept`) values ('admin', '$sectionstatus[$j]', ";
		$query.="'$sectionid[$j]', '$sectionname[$j]', 'c', 'c', '2011-01-01', 'admin', '', '', '')";		
		$EXE=sql_query($query);
		sql_free_result($EXE);
	}
	
	$sqlquery="SELECT COUNT(`currid`) AS `ttl` FROM `tbtcurrencya` WHERE `currid`='rp'";
	$Rquery=sql_query($sqlquery);
	$ROW=sql_fetch_array($Rquery);
	if($ROW == 0):
		$query="insert into `tbtcurrencya` (`currid`, `currname`, `simbol`, `conversi`, `currvalue`, `datefr`, `datetl`, 
				`updated`, `username`) VALUES ('rp', 'Rupiah', 'Rp', '1', '1', '1945-01-01', '2099-12-31', '1945-01-01', 
				'System HRIS')";
		sql_query($query);
	endif;
	sql_free_result($ROW);