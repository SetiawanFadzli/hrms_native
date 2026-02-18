<?php 
	if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip'))
		ob_start("ob_gzhandler");
	else
		ob_start();
		
	set_time_limit(3600);
	session_start();
	
	include 'common/function/function.php';
	include "connhr_sec.php";
	include "function_file/function_crypt.php";
	include 'function_file/function_cookies.php';
	include "function_file/function_sec.php";	
	require "function_file/function_CekAccess.php";	
	
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	
	$modulename=array(1 => "organization", "employee", "attendance", "payroll", "benefit", "reimburse", "appraisal", 
					  	   "training", "recruitment", "notification", "admin", 
						   "maintenance","equipment","settings");
    $modulelnk=array(1 => "mainLeftOrg.php", "mainLeftEmp.php", "mainLeftTas.php", "mainLeftPays.php", "mainLeftBenefit.php", 
						   "mainLeftReimburse.php", "mainLeftAppraisal.php", "mainLeftTraining.php", "mainLeftRecruit.php", 
						   "mainLeftNotifi.php", "mainLeftAdmin.php", "mainLeftMainten.php", "mainLeftEquip.php", 
						   "mainLeftSettings.php");	
	
	//baca company yang dipilih			
	if ($_GET["action"] == "change"){
		clearMyCookies("companyselect_".getMyCookies('keico_username'));
		setMyCookies("companyselect_".getMyCookies('keico_username'), $_GET['id']);	
		
		$pageactive=getMyCookies("pageactive_".getMyCookies('keico_username'));
		echo "<script language='javascript'>parent.top.location ='Main.php'; </script>";	
		//echo "<script language='javascript'>main.frame.location.href ='$pageactive'; 
	}		 
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	list($idcompany, $namecompany)=explode(",", $companyids);
	
	$query="SELECT * FROM `hr_atts`.`tbtcompanya` WHERE `companyid` = '{$idcompany}'"; 
	$query2="SELECT * FROM [hr_atts].[dbo].[tbtcompanya] WHERE [companyid] = '{$idcompany}'";
	$result=sql_query($query, $query2);
	$r=sql_fetch_array($result);
	$compimg=$r["imagedir"];
	
	$sql="SELECT * FROM `hr_sec`.`tbsecusernamea` WHERE `username`='$username'";
	$sql2="SELECT * FROM [hr_sec].[dbo].[tbsecusernamea] WHERE [username]='$username'";	
	$result=sql_query($sql, $sql2);
	$r=sql_fetch_array($result);
	$vwsly=$r['viewsalary'];
	if($r['grpmenuaccessa']!=""){
		$thisuser=$r['grpmenuaccessa'];
		$query="select * from `hr_sec`.`tbsecmenuaccessa` where `grpmenuaccessa`='$thisuser' 
				and `statusmenu`='3sub' order by `valuemenu` ASC";
		$query2="select * from [hr_sec].[dbo].[tbsecmenuaccessa] where [grpmenuaccessa]='$thisuser' 
				and [statusmenu]='3sub' order by [valuemenu] ASC";
		$mysql=sql_query($query, $query2);
		$n=0;
		while($r=sql_fetch_array($mysql)){
			$n++;
			
			$URI=$r['valuemenu'];			
			$find=stristr($URI , "?");
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}else{
				$menu=$URI;
			}
			
			$arrmenu[$n]=strtolower($menu);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
			$arrmenuapp[$n]=strtolower($r['approval']);
		}
		
		$query="select * from `hr_sec`.`tbsecmenuaccessa` where `grpmenuaccessa`='$thisuser' 
				and `statusmenu`='1module' order by `modulename` ASC";
		$query2="select * from [hr_sec].[dbo].[tbsecmenuaccessa] where [grpmenuaccessa]='$thisuser' 
				and [statusmenu]='1module' order by [modulename] ASC";		
		$mysql=sql_query($query, $query2);
		$n=0;		
		while($r=sql_fetch_array($mysql)){
			$fnd=@array_search(strtolower($r['modulename']), $modulename);
			
			if($fnd > 0){
				$allowmenu[$fnd]=strtolower($r['read']);
				$imgmenu[$fnd]=$r['imagesmenu'];
				$lnkmenu[$fnd]=$r['valuemenu'];
			}
		}
	
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
	}	
	
	if (getMyCookies('keico_username')=="everyone" || getMyCookies('keico_username')=="guest"){
		$query="select * from `hr_sec`.`tbsecmenuaccessa` where `grpmenuaccessa`='".getMyCookies('keico_username')."' 
				and `statusmenu`='3sub' order by `valuemenu` ASC";
		$query2="select * from [hr_sec].[dbo].[tbsecmenuaccessa] where [grpmenuaccessa]='".getMyCookies('keico_username')."' 
				and [statusmenu]='3sub' order by [valuemenu] ASC";
		$mysql=sql_query($query, $query2);
		$n=0;
		while($r=sql_fetch_array($mysql)){
			$n++;
			
			$URI=$r['valuemenu'];			
			$find=stristr($URI , "?");
			if(!empty($find)){
				$params=substr($find, 1, strlen($URI) - 1);
				$param=explode("&", str_replace("&amp;", "&", $params));
				
				for($i=0; $i < count($param); $i++){
					$values=explode("=", $param[$i], 2);	
					$arrParam[strtolower($values[0])]=strtolower($values[1]);
				}
				
				$menu=$arrParam["menu"];
			}else{
				$menu=$URI;
			}
			
			$arrmenu[$n]=strtolower($menu);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
			$arrmenuapp[$n]=strtolower($r['approval']);
		}
		
		$query="select * from `hr_sec`.`tbsecmenuaccessa` where `grpmenuaccessa`='".getMyCookies('keico_username')."' ";
		$query.="and `statusmenu`='1module' order by `modulename` ASC";		
		$query2="select * from [hr_sec].[dbo].[tbsecmenuaccessa] where [grpmenuaccessa]='".getMyCookies('keico_username')."' ";
		$query2.="and [statusmenu]='1module' order by [modulename] ASC";	
		$mysql=sql_query($query, $query2);
		
		$n=0;		
		while($r=sql_fetch_array($mysql)){
			$fnd=intval(@array_search(strtolower($r['modulename']), $modulename));
			if($fnd > 0){
				$allowmenu[$fnd]=strtolower($r['read']);
				$imgmenu[$fnd]=$r['imagesmenu'];
				$lnkmenu[$fnd]=$r['valuemenu'];
			}
		}
		
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
		$_SESSION['arrmenuapp_'.$username]=$arrmenuapp;
	}	
	
	$n=0;
	$query="select * from `hr_atts`.`tbtholidaya`";
	$query2="select * from [hr_atts].[dbo].[tbtholidaya]";
	$mysql=sql_query($query, $query2);
	while($row=sql_fetch_array($mysql)){
		if($row['holidaydate']!="0000-00-00"){
			for($i=0;$i<intval($row['calculation']);$i++){
				$n++;
				$y=substr($row['holidaydate'], 0, 4);
				$m=substr($row['holidaydate'], 5, 2);
				$d=substr($row['holidaydate'], 8, 2);
				$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
				$arrdate[$n]=$dtnew;
				$arrholiday[$n]=$row['descr'];
			}
		}
	}
	
	
	$_SESSION['arrdate_'.$username]=$arrdate;
	$_SESSION['arrholiday_'.$username]=$arrholiday;
	
	$n=0;
	$query="select * from `hr_emp`.`tbempinfa` inner join `hr_atts`.`tbtshifta` on 
			`tbempinfa`.`shiftid` = `tbtshifta`.`shiftgroup` where 
			`tbtshifta`.`shiftworktype` = 'off' order by `shiftday` asc";
	$query2="select * from [hr_emp].[dbo].[tbempinfa] inner join [hr_atts].[dbo].[tbtshifta] on 
			[tbempinfa].[shiftid] = [tbtshifta].[shiftgroup] where 
			[tbtshifta].[shiftworktype] = 'off' order by [shiftday] asc";
	$mysql=sql_query($query, $query2);
	while($row=sql_fetch_array($mysql)){
		$n++;
		$arrcurrent[$n]=strtolower($row['shiftday']).strtolower($row['shiftworkname']).strtolower($row['shiftgroup']);
	}
		
	$_SESSION['currentholiday_'.$username]=$arrcurrent;	
	$_SESSION['viewsalary_'.$username]=$vwsly;		
	$ip=$_SERVER['REMOTE_ADDR'];
		
	$strPage="";
	$strStatus="";
	
	unset($_SESSION["menupageallow_".$username]);
	unset($_SESSION["statusallow_".$username]);
	
	$query="select * from `hr_sec`.`tbseckonipa` where `ipaddr`='$ip'";
	$query2="select * from [hr_sec].[dbo].[tbseckonipa] where [ipaddr]='$ip'";
	$mysql=sql_query($query, $query2);
	while($r=sql_fetch_array($mysql)){
		$strPage.=",".strtolower($r['menupage']);
		$strStatus.=",".strtolower($r['status']);
	}
	
	$_SESSION["menupageallow_".$username]=$strPage;
	$_SESSION["statusallow_".$username]=$strStatus;
		
	$strPage="";
	$strStatus="";
	
	unset($_SESSION["menupageblok_".$username]);
	unset($_SESSION["statusblok_".$username]);
		
	$query="select * from `hr_sec`.`tbsecmenuipa`";
	$query2="select * from [hr_sec].[dbo].[tbsecmenuipa]";
	$mysql=sql_query($query, $query2);
	while($r=sql_fetch_array($mysql)){
		$strPage.=",".strtolower($r['menupage']);
		$strStatus.=",".strtolower($r['cekstatus']);
	}
		
	$_SESSION["menupageblok_".$username]=$strPage;
	$_SESSION["statusblok_".$username]=$strStatus;
	
	$sqlquery="SELECT * FROM `hr_sec`.`tbsecusernamea` WHERE `username`='".getMyCookies("keico_username")."'";
	$sqlquery2="SELECT * FROM [hr_sec].[dbo].[tbsecusernamea] WHERE [username]='".getMyCookies("keico_username")."'";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	$data=sql_fetch_array($Rquery);
	$grpcompaccessa=$data['grpcompaccessa'];
	
	$sqlquery="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";	
	$sqlquery2="SELECT * FROM [hr_sec].[dbo].[tbseccompaccessa] WHERE [grpcompaccessa]='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery, $sqlquery2);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				if ($icompany > 1) {$company.=" OR "; $company2.=" OR ";}
				$company.=" (`tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%')";
				$company2.=" ([tbempinfa].[companyid] LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division.=" OR "; $division2.=" OR ";}
				$division.=" (`tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%')";
				$division2.=" ([tbempinfa].[divisionid] LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				if ($idept > 1) {$dept.=" OR "; $dept2.=" OR ";}
				$dept.=" (`tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%')";
				$dept2.=" ([tbempinfa].[deptid] LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="title") {
				$ititle++; 
				if ($ititle > 1) {$title.=" OR "; $title2.=" OR ";}
				$title.=" (`tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%')";
				$title2.=" ([tbempinfa].[titleid] LIKE '%".$data['sectionname']."%')";
			} 
		}
	}	
		
	$company="";
	if (strtolower(getMyCookies("keico_username"))=="admin"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username);	
		if (empty($company)) { $company="`tbtcomppolicya`.`company`='".$company."'"; $company2="[tbtcomppolicya].[company]='".$company."'";}
	}
	
	if (!empty($companyids)){ //untuk otorisasi kalo hanya pilih department itu aja...
		$company=" (`tbempinfa`.`companyid`='$companyids')";
		$company2=" ([tbempinfa].[companyid]='$companyids')";
	}	
	
	$start=date("H:i:s");
	
	//baca yang request
	//1. baca yang leave	
	$sql="SELECT count(*) as total from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbaleavea` on `tbempinfa`.`empid`=
		`tbaleavea`.`empid` where ((`tbaleavea`.`approved`='' and `tbaleavea`.`notapproved`='')) ";
	$sql2="SELECT count(*) as [total] from [hr_emp].[dbo].[tbempinfa] inner join [hr_tas].[dbo].[tbaleavea] on [tbempinfa].[empid]=
		[tbaleavea].[empid] where (([tbaleavea].[approved]='' and [tbaleavea].[notapproved]='')) ";
	//if ($company<>""){ $sql.=" and ($company)";	}
	
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$myquery=sql_query($sql, $sql2);
	//echo $sql2;
	$ada=sql_fetch_array($myquery);
	$request=$ada['total'];
	
	if (sql_num_rows($mys)!=0) SendSMS("Leave", $sql, "Leave", $sql2);
	
	//2. baca manual input
	$sql="SELECT * from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid` 
		where `tbarawdata`.`nodeid`='0000000' and ((`tbarawdata`.`approved`='' and `tbarawdata`.`notapproved`='') or 
		(`tbarawdata`.`approved` is null and `tbarawdata`.`notapproved` is null))";
	$sql2="SELECT * from [hr_emp].[dbo].[tbempinfa] inner join [hr_tas].[dbo].[tbarawdata] on [tbempinfa].[empid]=[tbarawdata].[empid] 
		where [tbarawdata].[nodeid]='0000000' and (([tbarawdata].[approved]='' and [tbarawdata].[notapproved]='') or 
		([tbarawdata].[approved] is null and [tbarawdata].[notapproved] is null))";
	if ($company<>""){ $sql.=" and ($company)";	$sql2.=" and ({$company2})"; }

	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$mys=sql_query($sql, $sql2);
	$request+=sql_num_rows($mys);
	if (sql_num_rows($mys)!=0) SendSMS("ManualInput", $sql, "MI", $sql2);
	
	//3. baca overtime
	$sql="SELECT * from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbaovertimea` on `tbempinfa`.`empid`=`tbaovertimea`.`empid` where 
		((`tbaovertimea`.`approved`='' and `tbaovertimea`.`notapproved`='') or (`tbaovertimea`.`approved` is null and 
		`tbaovertimea`.`notapproved` is null))";
	$sql2="SELECT * from [hr_emp].[dbo].[tbempinfa] inner join [hr_tas].[dbo].[tbaovertimea] on [tbempinfa].[empid]=[tbaovertimea].[empid] where 
		(([tbaovertimea].[approved]='' and [tbaovertimea].[notapproved]='') or ([tbaovertimea].[approved] is null and 
		[tbaovertimea].[notapproved] is null))";
	if ($company<>""){ $sql.=" and ($company)";	$sql2.=" and ({$company2})"; }
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}	
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$mys=sql_query($sql, $sql2);
	$request+=sql_num_rows($mys);
	if (sql_num_rows($mys)!=0) SendSMS("Overtime", $sql, "OT", $sql2);
	
	//4. baca outpermit
	$sql="SELECT * from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbaoutpermita` on `tbempinfa`.`empid`=`tbaoutpermita`.`empid` 
		where ((`tbaoutpermita`.`approved`='' and `tbaoutpermita`.`notapproved`='') or (`tbaoutpermita`.`approved` is null and 
		`tbaoutpermita`.`notapproved` is null)) ";
	$sql2="SELECT * from [hr_emp].[dbo].[tbempinfa] inner join [hr_tas].[dbo].[tbaoutpermita] on [tbempinfa].[empid]=[tbaoutpermita].[empid] 
		where (([tbaoutpermita].[approved]='' and [tbaoutpermita].[notapproved]='') or ([tbaoutpermita].[approved] is null and 
		[tbaoutpermita].[notapproved] is null)) ";
	if ($company<>""){ $sql.=" and ($company)";	$sql2.=" and ({$company2})"; }
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}	
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$mys=sql_query($sql, $sql2);
	$request+=sql_num_rows($mys);
	if (sql_num_rows($mys)!=0) SendSMS("OutPermit", $sql, "OP", $sql2);
	
	//5. baca latepermit
	$sql="SELECT * from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbalatepermita` on `tbempinfa`.`empid`=
		`tbalatepermita`.`empid` where ((`tbalatepermita`.`approved`='' and `tbalatepermita`.`notapproved`='') 
		or (`tbalatepermita`.`approved` is null and `tbalatepermita`.`notapproved` is null)) ";
	$sql2="SELECT * from [hr_emp].[dbo].[tbempinfa] inner join [hr_tas].[dbo].[tbalatepermita] on [tbempinfa].[empid]=
		[tbalatepermita].[empid] where (([tbalatepermita].[approved]='' and [tbalatepermita].[notapproved]='') 
		or ([tbalatepermita].[approved] is null and [tbalatepermita].[notapproved] is null)) ";
	if ($company<>""){ $sql.=" and ($company)";	$sql2.=" and ({$company2})"; }
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}	
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$mys=sql_query($sql, $sql2);
	$request+=sql_num_rows($mys);
	if (sql_num_rows($mys)!=0) SendSMS("LatePermit", $sql, "LP", $sql2);
	
	//5. baca transfer
	$sql ="select * from `hr_emp`.`tbempinfa` inner join `hr_emp`.`tbemptransfera` on `tbempinfa`.`empid`=
		`tbemptransfera`.`empid` where (`tbemptransfera`.`approved` = '')";
	$sql2 ="select * from [hr_emp].[dbo].[tbempinfa] inner join [hr_emp].[dbo].[tbemptransfera] on [tbempinfa].[empid]=
		[tbemptransfera].[empid] where ([tbemptransfera].[approved] = '')";
	if ($company<>""){ $sql.=" and ($company)";	$sql2.=" and ({$company2})"; }
	if (strtolower(getMyCookies("keico_username"))!="admin" and (getMyCookies("keico_empid")!='')){
		$sql.=" and (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
		$sql2.=" and ([tbempinfa].[supervisor]='".getMyCookies("keico_empid")."') ";
	}	
	
	if (!empty($company)){ $sql.=" AND (".$company.")"; $sql2.=" AND (".$company2.")"; }
	if (!empty($division)){ $sql.=" AND (".$division.")"; $sql2.=" AND (".$division2.")"; }
	if (!empty($dept)){ $sql.=" AND (".$dept.")"; $sql2.=" AND (".$dept2.")"; }
	if (!empty($title)){ $sql.=" AND (".$title.")"; $sql2.=" AND (".$title2.")"; }
	
	$mys=sql_query($sql, $sql2);
	$request+=sql_num_rows($mys);
	if (sql_num_rows($mys)!=0) SendSMS("Transfer", $sql, "TP", $sql2);
		
	//karena suka ada data yang kosong maka cek deh, klo ada hapus
	$query5="delete from `hr_smsd`.`outbox` where `TextDecoded`=''";
	$query52="delete from [hr_smsd].[dbo].[outbox] where [TextDecoded]=''";
 	$mysql5=sql_query($query5, $query52);
		
	function SendSMS($desc, $query, $code, $query2=""){	
		/*$now=date('Y-m-d');
		
		$print='';
		$companysms='';
		$divisionsms='';
		$deptsms='';
		$titlesms='';
		$nohp='';
		$empidsms='';
		$inthp=0;
		$print=$query;
		$print2=$query2; 
		
		$sqlquery="SELECT * FROM `hr_sec`.`tbsecusernamea`";
		$sqlquery="SELECT * FROM [hr_sec].[dbo].[tbsecusernamea]";
		$Rquery=sql_query($sqlquery, $sqlquery2);
		while($data=sql_fetch_array($Rquery)){						
			if ($data['empid']!=''){	//klo gak ada nomor empidnya berarti gak dikirim sms								
				$sqlquery1="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE `grpcompaccessa`='".$data['grpcompaccessa']."'";	
				$sqlquery12="SELECT * FROM [hr_sec].[dbo].[tbseccompaccessa] WHERE [grpcompaccessa]='".$data['grpcompaccessa']."'";	
				$Rquery1=sql_query($sqlquery1, $sqlquery12);
				while($data1=sql_fetch_array($Rquery1)){
					if ($data1['active']=='c'){
						if ($data1['sectionstatus']=="company") {
							$icompanysms++; 
							if ($icompanysms > 1) {$companysms=$companysms." OR "; $companysms2=$companysms2." OR ";}
							$companysms=$companysms." (`tbempinfa`.`companyid` LIKE '%".$data1['sectionname']."%')";
							$companysms2=$companysms2." ([tbempinfa].[companyid] LIKE '%".$data1['sectionname']."%')";
						} else if ($data1['sectionstatus']=="division") {
							$idivisionsms++; 
							if ($idivisionsms > 1) {$divisionsms=$divisionsms." OR "; $divisionsms2=$divisionsms2." OR ";}
							$divisionsms=$divisionsms." (`tbempinfa`.`divisionid` LIKE '%".$data1['sectionname']."%')";
							$divisionsms2=$divisionsms2." ([tbempinfa].[divisionid] LIKE '%".$data1['sectionname']."%')";
						} else if ($data1['sectionstatus']=="dept") {
							$ideptsms++; 
							if ($ideptsms > 1) {$deptsms=$deptsms." OR "; $deptsms2=$deptsms2." OR ";}
							$deptsms=$deptsms." (`tbempinfa`.`deptid` LIKE '%".$data1['sectionname']."%')";
							$deptsms2=$deptsms2." ([tbempinfa].[deptid] LIKE '%".$data1['sectionname']."%')";
						} else if ($data1['sectionstatus']=="title") {
							$ititlesms++; 
							if ($ititlesms > 1) {$titlesms=$titlesms." OR "; $titlesms2=$titlesms2." OR ";}
							$titlesms=$titlesms." (`tbempinfa`.`titleid` LIKE '%".$data1['sectionname']."%')";
							$titlesms2=$titlesms2." ([tbempinfa].[titleid] LIKE '%".$data1['sectionname']."%')";
						} 
					}
				}//end while
				
				if (!empty($companysms)){
					$print.=" AND (".$companysms.")";
					$print2.=" AND (".$companysms2.")";
				}
				
				if (!empty($divisionsms)){
					$print.=" AND (".$divisionsms.")";
					$print2.=" AND (".$divisionsms2.")";
				}
				
				if (!empty($deptsms)){
					$print.=" AND (".$deptsms.")";
					$print2.=" AND (".$deptsms2.")";
				}
				
				if (!empty($titlesms)){
					$print.=" AND (".$titlesms.")";
					$print2.=" AND (".$titlesms2.")";
				}
				
				$q=sql_query($print, $print2);
				while($m=sql_fetch_array($q)){													
					$empidsms=$m['empid'];					
					$namesms=$m['firstname']." ".$m['midlename']." ".$m['lastname'];
					$datet=$m['datet'];
					$during=$m['during'];					
					//dapatkan empid svp-nya (data dari user yang di query)
					if (!empty($m['supervisor'])){						
						$l="select * from `hr_emp`.`tbemppersinfa` where `empid`='".$m['supervisor']."'";
						$l2="select * from [hr_emp].[dbo].[tbemppersinfa] where [empid]='".$m['supervisor']."'";
						$qq=sql_query($l, $l2);
						$mm=sql_fetch_array($qq);
						if (!empty($mm['homehp'])){
							$inthp++;
							$nohp[$inthp]=$mm['homehp'];
						}
					}	
					
					//dapatkan empid svp-nya (data dari user security)
					if (!empty($data['empid'])){						
						$l="select * from `hr_emp`.`tbemppersinfa` where `empid`='".$data['empid']."'";
						$l2="select * from [hr_emp].[dbo].[tbemppersinfa] where [empid]='".$data['empid']."'";
						$qq=sql_query($l, $l2);
						$mm=sql_fetch_array($qq);
						if (!empty($mm['homehp'])){
							$inthp++;
							$nohp[$inthp]=$mm['homehp'];						
						}					
					}	
					
					//load alat
					$q="select * from `hr_smsd`.`phones`";
					$q2="select * from [hr_smsd].[dbo].[phones]";
					$r=sql_query($q, $q2);
					$mm=sql_fetch_array($r);
					$phone=$mm['ID'];
					
					//lalu kirim sms
					for ($inti=1;$inti<=count($nohp);$inti++){
						//cek dulu ke tabel hr_noti jadi tidak dikirim berulang2
						$query5="select * from  `hr_noti`.`tbnotisendsmsa` where `empid`='$empidsms' and 
								`identic`='$datet' and `codeid`='$code' and `notification`='$desc' and 
								`subject`='$desc' and `empids`='$nohp[$inti]'";
						$query52="select * from  [hr_noti].[dbo].[tbnotisendsmsa] where [empid]='$empidsms' and 
								[identic]='$datet' and [codeid]='$code' and [notification]='$desc' and 
								[subject]='$desc' and [empids]='$nohp[$inti]'";
						$mysql5=sql_query($query5, $query52);
						$mm=sql_fetch_array($mysql5);
						if (!$mm){		
							if ($nohp[$inti]<>''){
								//simpan ke tabel tbnotisendsmsa
								$query5="INSERT INTO `hr_noti`.`tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
								$query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
								$query5.=" ('".$empidsms."','".$namesms."', '".$datet."'";
								$query5.=",'".$code."','".$desc."','".$desc."'";
								$query5.=",'".$phone."','".$emailm."','".$nohp[$inti]."'";
								$query5.=",'$now','system', '$now')";
								$mysql5=sql_query($query5);	
									
								//Kirim SMS ke DB SMS Gateway
								$sqlquery ="INSERT INTO `hr_smsd`.`outbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, `Text`";
								$sqlquery.=", `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, `ID`, `MultiPart`, `RelativeValidity`";
								$sqlquery.=", `SenderID`, `SendingTimeOut`, `DeliveryReport`, `CreatorID`) VALUES (CURRENT_TIMESTAMP";
								$sqlquery.=", '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, '$nohp[$inti]', 'Default_No_Compression', NULL";
								$sqlquery.=", '-1', '".$empidsms.",".$namesms.",".$desc.",".$datet.",".$during."', NULL, 'false', '-1', '$phone', '0000-00-00 00:00:00'";
								$sqlquery.=", 'default', 'system')";
								$Rquery=sql_query($sqlquery); 
								
								
							}				
						}	
								
					}						
				}
			}					
		} */
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="refresh" content="120">
<title>HRIS SYSTEM -&gt; HEADER</title>
<link href="common/style/superfish.css" media="screen" rel="stylesheet" type="text/css" />
 
<link rel="stylesheet" href="common/style/bootstrap.css"/>

<script src="common/script/jquery-1.9.1.min.js" type="text/javascript"></script>
<script language="javascript" src="js/time_refresh_text.js"></script>
<script language="javascript" src="common/script/superclick.js"></script>
<script src="common/script/bootstrap-tooltip.js"></script>
<script src="common/script/bootstrap-popover.js"></script>
<script src="common/script/application.js"></script> 
<script type="text/javascript">
//mendeklarasikan variabel
var pijaronline;
var rfunc;
var module;
cek=1;
ss=0;  
ns=0;
	
//window.setTimeout("delayTitle()",2500)	
function waktu() {
   pijaronline = setTimeout( "waktu()", 3600);
   waktuku = new Date();
   
   var dayarray = new Array("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"); 
   var montharray = new Array("January","February","March","April","May","Juni","July","August","September","October","November","December"); 
   // Mengambil Nilai Waktu
   hari=waktuku.getDay();
   tgl=waktuku.getDate();
   bln=waktuku.getMonth();
   thn=waktuku.getFullYear() 
   
   jam   = waktuku.getHours();
   menit = waktuku.getMinutes();
   detik = waktuku.getSeconds();
   
   // Mengatur format waktu
   if (jam < 10)   jam   = "0" + jam;
   if (menit < 10) menit = "0" + menit;
   if (detik < 10) detik = "0" + detik;
   
   // Mengatur variabel isi/content
   document.getElementById("multazam").innerHTML = "<b>" + " <?php echo "Welcome : " . ucwords(getMyCookies('keico_name'))."&nbsp;&nbsp;&nbsp;&nbsp;| "; ?>" + dayarray[hari]+ " | "+montharray[bln] + " " + tgl + ", " + thn + " | " + jam + ":" + menit + ":" + detik + "</b>"; 
   }
   
   function refSystem(){		
		var XMLHttpRequestObject = false;
		
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
		
		if(XMLHttpRequestObject){
			XMLHttpRequestObject.open("GET", "refsystem.php");
			XMLHttpRequestObject.onreadystatechange = function(){
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200){
					document.getElementById('refsystem').innerHTML=XMLHttpRequestObject.responseText;
				}
			}
		}
		
		XMLHttpRequestObject.send(null);
		
		//setTimeout('refSystem()', 50000);
   }
   
   function fi(){
  	$("div").filter("#welcome").fadeIn("slow");
	}
	  
	function fo(){
		$("div").filter("#welcome").fadeOut("slow");
	}
   
   function delayTitle(){
	   	ss=ss+1;
		if (ss==2 && cek==0){
			cek=1;
			rfunc=fi();
			ss=0;		
			ns=ns+1;
			if (ns==1){
				document.getElementById("welcome").innerHTML="WELCOME";
			}else if(ns==2){			
				document.getElementById("welcome").innerHTML="<?php echo strtoupper(getMyCookies('keico_name'));?>";
			}else if(ns==3){			
				document.getElementById("welcome").innerHTML="Welcome : <?php echo ucwords(getMyCookies('keico_name'));?>";
				ns=0;
			}
		}else if (ss==5 && cek==1){
			cek=0;
			rfunc=fo();
			ss=0;
		}
	
		//setTimeout("delayTitle()", 500);
   }
  
  
   var stile = "top=150, left=250, width=400, height=800";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
	
	(function($){ //create closure so we can safely use $ as alias for jQuery

		$(document).ready(function(){
			
			

			// initialise plugin
			var menu = $('#menu ').superclick({
				//add options here if required
			});

			// buttons to demonstrate Superclick's public methods
			$('.destroy').on('click', function(){
				menu .superclick('destroy');
				return false;
			});

			$('.init').on('click', function(){
				menu .superclick();
				return false;
			});

			$('.open').on('click', function(){
				menu .children('li:first').superclick('show');
				return false;
			});

			$('.close').on('click', function(){
				menu .children('li:first').superclick('hide');
				return false;
			});

			$('.closeall').on('click', function(){
				menu .superclick('reset');
				return false;
			});
		});

	})(jQuery);
	
	//window.setTimeout('refSystem()', 500);
</script>
<style>
	body{
		width:100%;	
	}
	
	#hover_company{
		width:115px; 
		height:5px; 
		position:absolute;
		padding-top:-999px;
		opacity:3;
		transition:1s;
	}
	
	#example:hover a #hover_company{
		transition:1s;
		height:85px;
		
		background-color:#0A384A;
		opacity:0.5;
		color:#fff;
	}
	
	#multazam{
		color:#fff;	
	}
	
	#navigation{
		-webkit-border-radius:0px 0px 20px 20px;	
	}
</style>

</head>
<body onload="waktu();">
<form method="post" action="MainTop.php?action=change" name="frmTop" id="frmTop" enctype="multipart/form-data">
<div class="row-fluid">
		<div class="span12" style="min-width:1375px;">
			<div class="row-fluid" style="background-color:#116B8D; height: 104px;">
				<div class="span12">
					<div class="row-fluid">
						<div id="example" class="span2" style="padding:5px 5px 5px 55px; max-width: 200px; margin: 2px 0;">
							<a style="" href="" data-toggle="popover" title=""  data-html="true" data-content="<ul> <?php 
			$query="SELECT `companyid`, `companyname` FROM `hr_atts`.`tbtcompanya` ORDER BY `branchfr`, `levels` ASC"; 
			$query2="SELECT [companyid], [companyname] FROM [hr_atts].[dbo].[tbtcompanya] ORDER BY [branchfr], [levels] ASC";
			$mysql=sql_query($query, $query2);
			while($r=sql_fetch_array($mysql)){
				$value=$r["companyid"].",".$r["companyname"];
				$ya=($value == $companyids)?" selected": ""; 
				echo "<li><a href='mainTop.php?action=change&id={$value}' >".$value."</a></li>";	
			}
		?></ul>">
								<div id="hover_company" style="">
                                	
                                </div>
								<div style="min-width: 115px; height: 85px;"><img src="<?php echo $compimg; ?>" alt="Company Logo" style="width: 115px; height: 85px;" />		</div>	
							</a>
						</div>
						<div class="span9" style="width:77%">
							<div class="navbar" >
								<div class="navbar-inner" style="min-width:750px; max-width:1050px;" id="navigation">
                                	<?php 
										$n=0;
	
										if(empty($thisuser)) $thisuser=getMyCookies("keico_username");
										echo "<ul class=\"sf-menu nav\" id=\"menu\">";
										foreach($modulename as $module):
											$n++;
											if($allowmenu[$n] == "c"):
												$query="SELECT `valuemenu` FROM `hr_sec`.`tbsecmenuaccessa` WHERE `statusmenu`='1Module' 
														AND `modulename`='$module' AND `grpmenuaccessa`='$thisuser' AND `read`='c'";
												$query2="SELECT [valuemenu] FROM [hr_sec].[dbo].[tbsecmenuaccessa] WHERE [statusmenu]='1Module' 
														AND [modulename]='$module' AND [grpmenuaccessa]='$thisuser' AND [read]='c'";
												
												$mysql=sql_query($query, $query2);
												$r=sql_fetch_array($mysql);
												
												echo "<li class=\"current\" style=\"margin-left:-25px;\">
												<a href=\"javascript:void()\" onClick=\"parent.leftFrame.location='{$modulelnk[$n]}';parent.mainFrame.location='{$r["valuemenu"]}'\"><img src=\"{$imgmenu[$n]}\" width=\"55\" height=\"55\" border=\"0\" /></a></li>";
											endif;
										endforeach;
										echo "</ul>";
									?>
                                    <div class="span1" style="min-width:130px; float:right; ">
                                    	<img src="images/keico2.png"/>
                                    </div>
								</div>
							</div>
						</div>
					</div>
					<div style="width: 100%; min-width:1375px; max-width:1375px; position: absolute; top: 90px;">
						 <?php
							if($request<>0){
								$bg_color_active_records="#ffffff";
							}else{
								$bg_color_active_records="#116B8D";	
							}
						?>
						<div class="span3" style="margin-top:-23px; margin-left:225px; background-color:<?php echo $bg_color_active_records?>; border-radius:13px;">
							<marquee class="span12" style="padding-top:5px"  behavior="scroll" loop="-1" width="70%" direction="left" height="15" scrolldelay="50" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()"><div id='request'><a href="javascript:Popup('notification.php?menu=ntfmain.php&data=request')"><?php if (strtolower(getMyCookies("keico_username"))!="guest"){ if ($request<>0) {echo $request; ?> Active Request <?php }} ?></blink></a></div></marquee>
						</div>
						<div class="span5" style="margin-top:-20px; Padding:5px; max-width: 550px;" id="multazam">
                        	 <!--<div id="multazam"></div>-->                      
							<!--<label id="multazam"></label>-->	
						</div>
						
						<div class="span2" style="margin-top:-20px; Padding:5px; color:#fff;">
							<a href="javascript: void();" onclick="parent.leftFrame.location='mainLeft.php'; parent.mainFrame.location='mainFill.php';" style="color:#fff">Home</a>&nbsp;&nbsp;<img src="images/home.gif" width="18" height="18" title="Home" align="absmiddle" />&nbsp;&nbsp;|&nbsp;&nbsp;<a href="index.php" target="_top" style="color:#fff">Logout</a>&nbsp;&nbsp;<img src="images/closed.png" width="18" height="18" title="Log Out" align="absmiddle" />
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<div id="eventrefreshtimerows"></div>
</form>
</body>
</html>
<?php 
	ob_end_flush();
?>
