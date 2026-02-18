<?php
	$company=Cek_Access_ListComp("`tbtcutoffa`.`companyid`",getMyCookies('keico_username')); //get nama company
	if ($company=="") {
		$ss="SELECT `companyid` FROM `hr_emp`.`tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
		$ss2="SELECT [companyid] FROM [hr_emp].[dbo].[tbempinfa] where [empid]='".getMyCookies("keico_empid")."'";
		$xx=sql_query($ss, $ss2);
		$fetch=sql_fetch_array($xx);
		if ($fetch){
			$comp_s=$fetch['companyid'];	
			$ex=explode(",",$comp_s);				  
		}
		
		$company="`companyid` like '%".$ex[1]."%'";	
	}
	
	$query="SELECT `start_monthly`, `end_monthly`, `start1_daily`, `end1_daily`, `start2_daily`, `end2_daily` FROM 
			`hr_atts`.`tbtcutoffa` where $company";
			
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
?>