<?php
if(!function_exists(Cek_Access_Comp)){
	function Cek_Access_Comp($keico_username){	
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
		
		/*$sqlquery="SELECT * FROM (SELECT `tbtcompanya`.`branchfr`, `tbtcompanya`.`levels`, `tbtcompanya`.`companyid`, 
				  `tbseccompaccessa`.`active`, `tbseccompaccessa`.`sectionname`, `tbseccompaccessa`.`sectionstatus` FROM 
				  `tbseccompaccessa` INNER JOIN `tbtcompanya` on `tbseccompaccessa`.`sectionname`=
				  `tbtcompanya`.`companyname` WHERE `grpcompaccessa`='$grpcompaccessa' and 
				  `tbseccompaccessa`.`sectionstatus`='company') `A` ORDER BY `branchfr`, `levels`, `companyid`";*/
				  
		$sqlquery="SELECT * FROM (SELECT `tbtcompanya`.`branchfr`, `tbtcompanya`.`levels`, `tbtcompanya`.`companyid`, 
				  `tbseccompaccessa`.`active`, `tbseccompaccessa`.`sectionname`, `tbseccompaccessa`.`sectionstatus` FROM 
				  `tbseccompaccessa` INNER JOIN `tbtcompanya` on `tbseccompaccessa`.`sectionname`=
				  `tbtcompanya`.`companyname` WHERE `grpcompaccessa`='$grpcompaccessa' and 
				  `tbseccompaccessa`.`sectionstatus`='company') `A` ORDER BY `companyid` DESC";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			}
		}
		
		return $ArrComp;
	}
}

if(!function_exists(Cek_Access_Div)){
	function Cek_Access_Div($keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="division") {
					$idivision++; 
					$ArrDiv[$idivision]=$data['sectionname'];
				} 
			}
		}
		
		$ArrDiv[$idivision+1]="";
		return $ArrDiv;
	}
}

if(!function_exists(Cek_Access_Dept)){
	function Cek_Access_Dept($keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="dept") {
					$idept++; 
					$ArrDept[$idept]=$data['sectionname'];
				}
			}
		}
		
		$ArrDept[$idept+1]="";
		return $ArrDept;
	}
}

if(!function_exists(Cek_Access_Title)){
	function Cek_Access_Title($keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="title") {
					$ititle++; 
					$ArrTitle[$ititle]=$data['sectionname'];
				}
			}
		}
		
		return $ArrTitle;
	}
}

if(!function_exists(Cek_Access_ListComp)){
	function Cek_Access_ListComp($field,$keico_username){
		
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys	
		$comp= explode(",",$companyids);
		$i=1;
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="company") {
					$icompany++; 
					if ($icompany > 1) {$company=$company." OR ";}
					
					if (!empty($companyids)){
						$company=$field." LIKE '%$comp[$i]%'";
					}else{
						$company.=" (".$field." LIKE '%".$data['sectionname']."%')";
					}
				} 
			}
		}
		
		return $company;	
	}
}

if(!function_exists(Cek_Access_ListDiv)){
	function Cek_Access_ListDiv($field,$keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`,`grpdiv`, `sectionname`, `sectionstatus`, `sectionid` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa' and `active`='c'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="division") {
					if($data['sectionname']<>" "){
						$idivision++; 
						
						if ($idivision > 1) {$division=$division." OR ";}
						$division.=" (".$field." LIKE '%".$data['sectionid'].",".$data['sectionname']."%') "; 
						
					}
				} 
			}
		}
		
		return $division;
	}
}

if(!function_exists(Cek_Access_ListDept)){
	function Cek_Access_ListDept($field,$keico_username){
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="dept") {
					$idept++; 
					if ($idept > 1) {$dept=$dept." OR ";}
					$dept=$dept." (".$field." LIKE '%".$data['sectionname']."%')";
				} 
			}
		}
		
		if(!empty($dept))$dept.=" OR ";
		$dept.=" (".$field." LIKE '%%')";
		
		
		return $dept;
	}
}

if(!function_exists(Cek_Access_ListTitle)){
	function Cek_Access_ListTitle($field,$keico_username){
		
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$grpmenuaccessa=trim($data['grpmenuaccessa']);
		$grpcompaccessa=trim($data['grpcompaccessa']);
		$viewnotcomplete= trim($data['viewnotcomplete']);
		$viewallemployee= trim($data['viewallemployee']);
		
		$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
		$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
				  `grpcompaccessa`='$grpcompaccessa'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){
				if ($data['sectionstatus']=="title") {
					$ititle++; 
					if ($ititle > 1) {$title=$title." OR ";}
					$title=$title." (".$field." LIKE '%".$data['sectionname']."%')";
				} 
			}
		}
		 
		if ($ititle > 1) {$title=$title." OR ";}
		$title=$title." (".$field." = '')";

		return $title;
	}
}

if(!function_exists(Cek_Access_ListPos)){
	function Cek_Access_ListPos($field){
		$myquery="select `positionid`, `descr` from `tbtpositiona`";
		$execute=sql_query($myquery);
		$int=0;
		while($sql=sql_fetch_array($execute)){
			$int++;
			$arrPos[$int]=$sql['positionid'].",".$sql['descr'];
		}
		for($i=1;$i<=count($arrPos);$i++){
			if ($i > 1) {$pos=$pos." OR ";}
			$pos=$pos." (".$field." LIKE '%".$arrPos[$i]."%')";
		}
		
		if ($i > 1) {$pos=$pos." OR ";}		
		$pos=$pos." (".$field." = '')";
		
		return $pos;
	}
}