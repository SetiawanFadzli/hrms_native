<?php 
	include "listmenu.php";
		
	$query="delete from `hr_sec`.`tbsecmenuaccessa` where `grpmenuaccessa`='admin'";
	$query2="delete from [hr_sec].[dbo].[tbsecmenuaccessa] where [grpmenuaccessa]='admin'";
	$EXE=sql_query($query, $query2);
	sql_free_result($EXE);
	
	$query="select `modulename`, `mainmenu`, `countmenu`, `submenu`, `valuemenu`, `imagesmenu`, `statusmenu` from `hr_sec`.`tbsecmenulista`";
	$query2="select [modulename], [mainmenu], [countmenu], [submenu], [valuemenu], [imagesmenu], [statusmenu] from [hr_sec].[dbo].[tbsecmenulista]";
	$mysql=sql_query($query, $query2);	
	while($r=sql_fetch_array($mysql)){
		$query="insert into `hr_sec`.`tbsecmenuaccessa` (`grpmenuaccessa`, `statusmenu`, `modulename`, `mainmenu`, `countmenu`, ";
		$query.="`submenu`, `valuemenu`, `active`, `read`, `write`, `update`, `delete`, `approval`, `publish`, `updated`, `userupdated`, `imagesmenu`) values ('admin', ";
		$query.="'".$r['statusmenu']."', '".$r['modulename']."', '".$r['mainmenu']."', '".$r['countmenu']."', '".$r['submenu']."', ";
		$query.="'".$r['valuemenu']."', 'c', 'c', 'c', 'c', 'c', 'c', 'c', '2011-01-01', 'admin', '".$r['imagesmenu']."')";
		
		$query2="insert into [hr_sec].[dbo].[tbsecmenuaccessa] ([grpmenuaccessa], [statusmenu], [modulename], [mainmenu], [countmenu], ";
		$query2.="[submenu], [valuemenu], [active], [read], [write], [update], [delete], [approval], [publish], [updated], [userupdated], ";
		$query2.="[imagesmenu]) values ('admin', '".$r['statusmenu']."', '".$r['modulename']."', '".$r['mainmenu']."', '".$r['countmenu']."";
		$query2.="', '".$r['submenu']."', '".$r['valuemenu']."', 'c', 'c', 'c', 'c', 'c', 'c', 'c','2011-01-01', 'admin', '".$r['imagesmenu']."')";
		
		$EXE=sql_query($query, $query2);
		sql_free_result($EXE);
	}
	sql_free_result($mysql);
	
	$query="delete from `hr_sec`.`tbseccompaccessa` where `grpcompaccessa`='admin'";	
	$query2="delete from [hr_sec].[dbo].[tbseccompaccessa] where [grpcompaccessa]='admin'";
	$EXE=sql_query($query);
	
	$i = 0;
	
	$sqlquery="SELECT `companyid`, `companyname` FROM `hr_atts`.`tbtcompanya`";
	$sqlquery2="SELECT [companyid], [companyname] FROM [hr_atts].[dbo].[tbtcompanya]";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "company";
		$sectionid[$i] = $data['companyid'];
		$sectionname[$i] = $data['companyname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `divisionid`, `divisionname` FROM `hr_atts`.`tbtdivisiona`";
	$sqlquery2="SELECT [divisionid], [divisionname] FROM [hr_atts].[dbo].[tbtdivisiona]";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "division";
		$sectionid[$i] = $data['divisionid'];
		$sectionname[$i] = $data['divisionname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `deptid`, `deptname` FROM `hr_atts`.`tbtdepta`";
	$sqlquery2="SELECT [deptid], [deptname] FROM [hr_atts].[dbo].[tbtdepta]";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "dept";
		$sectionid[$i] = $data['deptid'];
		$sectionname[$i] = $data['deptname'];
	} //end while
	sql_free_result($Rquery);
	
	$sqlquery="SELECT `titleid`, `titlename` FROM `hr_atts`.`tbttitlea`";
	$sqlquery2="SELECT [titleid], [titlename] FROM [hr_atts].[dbo].[tbttitlea]";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$sectionstatus[$i] = "title";
		$sectionid[$i] = $data['titleid'];
		$sectionname[$i] = $data['titlename'];
	} //end while
	sql_free_result($Rquery);
	
	for($j=1;$j<=$i;$j++){
		$query="insert into `hr_sec`.`tbseccompaccessa` (`grpcompaccessa`, `sectionstatus`, `sectionid`, `sectionname`, `active`, ";
		$query.="`approved`, `updated`, `userupdated`, `grppt`, `grpdiv`, `grpdept`) values ('admin', '$sectionstatus[$j]', ";
		$query.="'$sectionid[$j]', '$sectionname[$j]', 'c', 'c', '2011-01-01', 'admin', '', '', '')";
		
		$query2="insert into [hr_sec].[dbo].[tbseccompaccessa] ([grpcompaccessa], [sectionstatus], [sectionid], [sectionname], [active], ";
		$query2.="[approved], [updated], [userupdated], [grppt], [grpdiv], [grpdept]) values ('admin', '$sectionstatus[$j]', ";
		$query2.="'$sectionid[$j]', '$sectionname[$j]', 'c', 'c', '2011-01-01', 'admin', '', '', '')";
		
		$EXE=sql_query($query, $query2);
		sql_free_result($EXE);
	}
	
	$sqlquery="SELECT COUNT(`currid`) AS `ttl` FROM `hr_atts`.`tbtcurrencya` WHERE `currencyid`='rp'";
	$sqlquery2="SELECT COUNT([currid]) AS [ttl] FROM [hr_atts].[dbo].[tbtcurrencya] WHERE `currencyid`='rp'";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	$ROW=sql_fetch_array($Rquery);
	if($ROW > 0):
		$query="insert into `hr_atts`.`tbtcurrencya` (`currid`, `currname`, `simbol`, `conversi`, `currvalue`, `datefr`, `datetl`, 
				`updated`, `username`) VALUES ('rp', 'Rupiah', 'Rp', '1', '1', '1945-01-01', '2099-12-31', '1945-01-01' ,'System HRIS')";
		sql_query($query);
	endif;
	sql_free_result($ROW);
?>