<?php
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$query="SELECT `start_monthly`, `end_monthly`, `start1_daily`, `end1_daily`, `start2_daily`, `end2_daily` FROM 
			`tbtcutoffa` where `companyid`='$company'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	$cut1=$r["start_monthly"];
	$cut2=$r["end_monthly"];
	
	$start1_daily=$r["start1_daily"];
	$end1_daily=$r["end1_daily"];
	
	$start2_daily=$r["start2_daily"];
	$end2_daily=$r["end2_daily"];
	
	if(empty($cut1)) $cut1="26";
	if(empty($cut2)) $cut2="25";
	
	if(empty($start1_daily)) $start1_daily="26";
	if(empty($end1_daily)) $end1_daily="10";	
	if(empty($start2_daily)) $start2_daily="11";
	if(empty($end2_daily)) $end2_daily="25";