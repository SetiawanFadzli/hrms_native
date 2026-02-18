<?php
function searchData($emp, $company, $div, $dept, $title, $mode=0){
	$search="";
	$search2="";
	
	if ($emp=='*') { $emp="";}
	if ($company=='*') { $company="";}
	if ($div=='*') { $div="";}
	if ($dept=='*') { $dept="";}
	if ($title=='*') { $title="";}
	
	if (!empty($emp)){
		$search="`empid`='$emp'";
		$search2="[tbempinfa].[empid]='$emp'";
	}
	
	if (!empty($search)){
		if (!empty($company)){$search.=" and `tbempinfa`.`companyid`='$company'"; $search2.=" and [tbempinfa].[companyid]='$company'";}
		
	}else{
		if (!empty($company)){
			$search.="`tbempinfa`.`companyid`='$company'";
			$search2.="[tbempinfa].[companyid]='$company'";
		}
	}
	
	if (!empty($search)){
		if (!empty($div)){$search.=" and `tbempinfa`.`divisionid`='$div'"; $search2.=" and [tbempinfa].[divisionid]='$div'";}
	}else{
		if (!empty($div)){
			$search.="`tbempinfa`.`divisionid`='$div'";
			$search2.="[tbempinfa].[divisionid]='$div'";
		}
	}
	
	if (!empty($search)){
		if (!empty($dept)){$search.=" and `tbempinfa`.`deptid`='$dept'"; $search2.=" and [tbempinfa].[deptid]='$dept'";}
	}else{
		if (!empty($dept)){
			$search.="`tbempinfa`.`deptid`='$dept'";
			$search2.="[tbempinfa].[deptid]='$dept'";
		}
	}
	
	if (!empty($search)){
		if (!empty($title)){$search.=" and `tbempinfa`.`titleid`='$title'"; $search2.=" and [tbempinfa].[titleid]='$title'";}
	}else{
		if (!empty($title)){
			$search.="`tbempinfa`.`titleid`='$title'";
			$search2.="[tbempinfa].[titleid]='$title'";
		}
	}
	
	if($mode == 1):
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return $search;
		elseif(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return $search2;
		endif;
	else:
		return $search;
	endif;
}
?>