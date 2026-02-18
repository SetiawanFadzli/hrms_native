<?php
/**
 * Edit : Rahim Pulungan
 * Date : 06 Oct 2015
 */

	include 'common/function/function.php';
	include "function_file/function_pass.php";	
	include "function_file/function_crypt.php";
	include 'function_file/function_cookies.php';	
	require "function_file/function_CekAccess.php";	

	$keico_empid=getMyCookies("keico_empid");
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));	
	if (strtolower(getMyCookies("keico_username")) != "everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");					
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
	
	//baca yang request
	//1. baca yang leave
	$sql="SELECT * from `tbempinfa` inner join `tbaleavea` on `tbempinfa`.`empid`=`tbaleavea`.`empid` where 
		(((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND
		(`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
		(`tbaleavea`.`approved`='c' AND (`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
		((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND `tbaleavea`.`approved2`='c'))";
	
    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	
	if(strtolower(getMyCookies("keico_username")) == 'admin'){
		$sql.=" AND (((`tbaleavea`.`acc`<>'admin') and (`tbaleavea`.`acc`<>'Administrator')) OR (`tbaleavea`.`acc` IS NULL)) ";
	}
	
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }

	$Rquery=sql_query($sql);
	$ada=sql_fetch_array($Rquery);
	$request=sql_num_rows($Rquery);
    //echo "Leave Permit:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);

	if (sql_num_rows($mys)!=0) SendSMS("Leave", $sql);
	
	//2. baca manual input
    if (strtolower(getMyCookies("keico_username")) == 'admin'){
        $sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid`
            where `tbarawdata`.`nodeid`='0000000' AND (`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` is null)";

        if ($company != "") $sql.=" AND ($company)";
        if (!empty($division)){ $sql.=" AND (".$division.")";}
        if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
        if (!empty($title)){ $sql.=" AND (".$title.")"; }

        $Rquery=sql_query($sql);
        $request+=sql_num_rows($Rquery);
        //echo "Manual Input:" . sql_num_rows($Rquery) . "<Br />";
        sql_free_result($Rquery);

        if (sql_num_rows($mys)!=0) SendSMS("ManualInput", $sql);
    }
	
	//3. baca overtime
	$sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbaovertimea` on `tbempinfa`.`empid`=`tbaovertimea`.`empid` where 
		(((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND
		(`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
		(`tbaovertimea`.`approved`='c' AND (`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
		((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND `tbaovertimea`.`approved2`='c'))";

    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
    //echo "Overtime:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);
	
	if (sql_num_rows($mys)!=0) SendSMS("Overtime", $sql);
	
	//4. baca outpermit
	$sql="SELECT `tbempinfa`.`empid`,`tbaoutpermita`.`datet` from `tbempinfa` inner join `tbaoutpermita` on `tbempinfa`.`empid`=`tbaoutpermita`.`empid` WHERE 
		(((`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` is null) AND
		(`tbaoutpermita`.`approved2`='' OR `tbaoutpermita`.`approved2` is null)) OR 
		(`tbaoutpermita`.`approved`='c' AND (`tbaoutpermita`.`approved2`='' OR `tbaoutpermita`.`approved2` is null)) OR 
		((`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` is null) AND `tbaoutpermita`.`approved2`='c'))";

    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }

	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
    //echo "Early Out:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);	
	if (sql_num_rows($mys)!=0) SendSMS("OutPermit", $sql);
	
	//5. baca latepermit
	$sql="SELECT * from `tbempinfa` inner join `tbalatepermita` on `tbempinfa`.`empid`=`tbalatepermita`.`empid` where 
		(((`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` is null) AND
		(`tbalatepermita`.`approved2`='' OR `tbalatepermita`.`approved2` is null)) OR 
		(`tbalatepermita`.`approved`='c' AND (`tbalatepermita`.`approved2`='' OR `tbalatepermita`.`approved2` is null)) OR 
		((`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` is null) AND `tbalatepermita`.`approved2`='c'))";

    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
    //echo "Late Permit:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);
	
	if (sql_num_rows($mys)!=0) SendSMS("LatePermit", $sql);
	
	//5. baca reentry
	$sql="SELECT * from `tbempinfa` inner join `tbareentrypera` on `tbempinfa`.`empid`=`tbareentrypera`.`empid` where 
		(((`tbareentrypera`.`approved`='' OR `tbareentrypera`.`approved` is null) AND
		(`tbareentrypera`.`approved2`='' OR `tbareentrypera`.`approved2` is null)) OR 
		(`tbareentrypera`.`approved`='c' AND (`tbareentrypera`.`approved2`='' OR `tbareentrypera`.`approved2` is null)) OR 
		((`tbareentrypera`.`approved`='' OR `tbareentrypera`.`approved` is null) AND `tbareentrypera`.`approved2`='c'))";

    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }
	
	$Rquery=sql_query($sql);
	$request+=sql_num_rows($Rquery);
    //echo "Re-Entry Permit:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);
	
	if (sql_num_rows($mys)!=0) SendSMS("ReEntry", $sql);

    //6. baca other leave
    $sql="SELECT * from `tbempinfa` inner join `tbaotherleavea` on `tbempinfa`.`empid`=`tbaotherleavea`.`empid` where
		(((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` is null) AND
		(`tbaotherleavea`.`approved2`='' OR `tbaotherleavea`.`approved2` is null)) OR 
		(`tbaotherleavea`.`approved`='c' AND (`tbaotherleavea`.`approved2`='' OR `tbaotherleavea`.`approved2` is null)) OR 
		((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` is null) AND `tbaotherleavea`.`approved2`='c'))";

    if ($company != "") $sql.=" AND ($company)";
    if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
    if (!empty($division)){ $sql.=" AND (".$division.")";}
    if (!empty($dept)){ $sql.=" AND (".$dept.")"; }
    if (!empty($title)){ $sql.=" AND (".$title.")"; }

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Other Leave:" . sql_num_rows($Rquery) . "<Br />";
    sql_free_result($Rquery);

	//7. baca transfer
	$sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbemptransfera` on
		`tbempinfa`.`empid`=`tbemptransfera`.`empid` where `tbemptransfera`.`approved` = '' OR 
		`tbemptransfera`.`approved` is null";

	if ($company != "") $sql.=" AND ($company)";
	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$request += sql_num_rows($Rquery);
    //echo "Transfer:" . sql_num_rows($Rquery) . "<Br />";
	if (sql_num_rows($mys) != 0) SendSMS("Transfer", $sql);
	sql_free_result($Rquery);

    if (strtolower(getMyCookies("keico_username")) == 'admin') {
        //award
        $sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempaward` on
            `tbempinfa`.`empid`=`tbempaward`.`empid` where `tbempaward`.`approved` = '' OR 
			`tbempaward`.`approved` is null";

        if ($company != "") $sql.=" AND ($company)";
        if (!empty($division)) $sql .= " AND (" . $division . ")";
        if (!empty($dept)) $sql .= " AND (" . $dept . ")";
        if (!empty($title)) $sql .= " AND (" . $title . ")";

        $Rquery = sql_query($sql);
        $ada = sql_fetch_array($Rquery);
        $request += sql_num_rows($Rquery);
		//echo "Award:" . sql_num_rows($Rquery) . "<Br />";
        if (sql_num_rows($mys) != 0) SendSMS("Leave", $sql);
        sql_free_result($Rquery);
		
		// memorandum
        $sql = "select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempmemorandum` on
            `tbempinfa`.`empid`=`tbempmemorandum`.`empid` where `tbempmemorandum`.`approved` = '' OR 
			`tbempmemorandum`.`approved` is null";

        if ($company != "") $sql.=" AND ($company)";
        if (!empty($division)) $sql .= " AND (" . $division . ")";
        if (!empty($dept)) $sql .= " AND (" . $dept . ")";
        if (!empty($title)) $sql .= " AND (" . $title . ")";
		
        $Rquery = sql_query($sql);
        $ada = sql_fetch_array($Rquery);
        $request+= sql_num_rows($Rquery);
		//echo "Memorandum:" . sql_num_rows($Rquery) . "<Br />";
        if (sql_num_rows($mys) != 0) SendSMS("Leave", $sql, "Leave", $sql2);
        sql_free_result($Rquery);
    }

	//training
	$sql = "select * from `tbempinfa` inner join `tbtrarequesta` on `tbempinfa`.`empid`=`tbtrarequesta`.`empid` where
		(((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND
		(`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
		(`tbtrarequesta`.`approved`='c' AND (`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
		((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND `tbtrarequesta`.`approved2`='c'))";

	if ($company != "") $sql.=" AND ($company)";
	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$ada = sql_fetch_array($Rquery);
	$request += sql_num_rows($Rquery);
    //echo "Training:" . sql_num_rows($Rquery) . "<Br />";
	if (sql_num_rows($mys) != 0) SendSMS("Training", $sql);
	sql_free_result($Rquery);

	//recruitment
	$sql = "select * from `tbempinfa` inner join `tbrctrequesta` on `tbempinfa`.`empid`=`tbrctrequesta`.`empid`
		  where `tbrctrequesta`.`flags` = '' OR `tbrctrequesta`.`flags` is NULL";

	if ($company != "") $sql.=" AND ($company)";
	if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
	if (!empty($division)) $sql .= " AND (" . $division . ")";
	if (!empty($dept)) $sql .= " AND (" . $dept . ")";
	if (!empty($title)) $sql .= " AND (" . $title . ")";

	$Rquery = sql_query($sql);
	$ada = sql_fetch_array($Rquery);
	$request += sql_num_rows($Rquery);
    //echo "Recruitment:" . sql_num_rows($Rquery) . "<Br />";
	if (sql_num_rows($mys) != 0) SendSMS("Recruitment", $sql);
	sql_free_result($Rquery);

	//karena suka ada data yang kosong maka cek deh, klo ada hapus
	$query5 = "delete from `tbsmsoutbox` where `TextDecoded`=''";
	$Rquery = sql_query($query5);
	sql_free_result($Rquery);
	
	function SendSMS($desc, $query, $code="", $query2=""){
		/*$now=date('Y-m-d');
		
		$print='';
		$print2='';
		$companysms='';
		$divisionsms='';
		$deptsms='';
		$titlesms='';
		$nohp='';
		$empidsms='';
		$inthp=0;
		
		$sqlquery="SELECT * FROM `tbsecusernamea`";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){						
			if ($data['empid']!=''){	//klo gak ada nomor empidnya berarti gak dikirim sms								
				$sqlquery1="SELECT * FROM ``tbseccompaccessa` WHERE `grpcompaccessa`='".$data['grpcompaccessa']."'";					
				$Rquery1=sql_query($sqlquery1);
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
				
				//status $print tidak diketahui mengarah kemana
				$q=sql_query($print, $print2);
				while($m=sql_fetch_array($q)){													
					$empidsms=$m['empid'];					
					$namesms=$m['firstname']." ".$m['midlename']." ".$m['lastname'];
					$datet=$m['datet'];
					$during=$m['during'];					
					//dapatkan empid svp-nya (data dari user yang di query)
					if (!empty($m['supervisor'])){						
						$l="select `homehp` from `tbemppersinfa` where `empid`='".$m['supervisor']."'";
						$qq=sql_query($l);
						$mm=sql_fetch_array($qq);
						if (!empty($mm['homehp'])){
							$inthp++;
							$nohp[$inthp]=$mm['homehp'];
						}
					}	
					
					//dapatkan empid svp-nya (data dari user security)
					if (!empty($data['empid'])){						
						$l="select `homehp` from `tbemppersinfa` where `empid`='".$data['empid']."'";
						$qq=sql_query($l);
						$mm=sql_fetch_array($qq);
						if (!empty($mm['homehp'])){
							$inthp++;
							$nohp[$inthp]=$mm['homehp'];						
						}					
					}	
					
					//load alat
					$q="select `ID` from `tbsmsphones`";
					$r=sql_query($q);
					$mm=sql_fetch_array($r);
					$phone=$mm['ID'];
					
					//lalu kirim sms
					for ($inti=1;$inti<=count($nohp);$inti++){
						//cek dulu ke tabel hr_noti jadi tidak dikirim berulang2
						$query5="select * from `tbnotisendsmsa` where `empid`='$empidsms' AND 
								`identic`='$datet' AND `codeid`='$code' AND `notification`='$desc' AND 
								`subject`='$desc' AND `empids`='$nohp[$inti]'";
						$mysql5=sql_query($query5);
						$mm=sql_fetch_array($mysql5);
						if (!$mm){		
							if ($nohp[$inti]<>''){
								//simpan ke tabel tbnotisendsmsa
								$query5="INSERT INTO `tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
								$query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
								$query5.=" ('".$empidsms."','".$namesms."', '".$datet."'";
								$query5.=",'".$code."','".$desc."','".$desc."'";
								$query5.=",'".$phone."','".$emailm."','".$nohp[$inti]."'";
								$query5.=",'$now','system', '$now')";
								$mysql5=sql_query($query5);	
									
								//Kirim SMS ke DB SMS Gateway
								$sqlquery ="INSERT INTO `tbsmsoutbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, `Text`";
								$sqlquery.=", `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, `ID`, `MultiPart`, ";
								$sqlquery.="`RelativeValidity`, `SenderID`, `SendingTimeOut`, `DeliveryReport`, `CreatorID`) ";
								$sqlquery.="VALUES (CURRENT_TIMESTAMP, '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, ";
								$sqlquery.="'$nohp[$inti]', 'Default_No_Compression', NULL, '-1', '".$empidsms.", ".$namesms.", ";
								$sqlquery.=$desc.", ".$datet.", ".$during."', NULL, 'false', '-1', '$phone', '0000-00-00 00:00:00', 
								$sqlquery.="'default', 'system')";
									
								//Kirim SMS ke DB SMS Gateway
								$sqlquery2 ="INSERT INTO [tbsmsoutbox] ([UpdatedInDB], [InsertIntoDB], [SendingDateTime]";
								$sqlquery2.=", [DestinationNumber], [Coding], [Class], [TextDecoded], [MultiPart], [RelativeValidity]";
								$sqlquery2.=", [SenderID], [SendingTimeOut], [DeliveryReport], [CreatorID]) VALUES (CURRENT_TIMESTAMP";
								$sqlquery2.=", CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '$nohp[$inti]', 'Default_No_Compression'";
								$sqlquery2.=", '-1', '".$empidsms.",".$namesms.",".$desc.",".$datet.",".$during."', 'false', '-1'";
								$sqlquery2.=", '$phone', CURRENT_TIMESTAMP, 'default', 'system')";
								
								$Rquery=sql_query($sqlquery); 
								sql_free_result($Rquery);
							}				
						}	
								
					}//end for						
				}//end while
			}//endif						
		} */
	}
	if($request<>0){
		$bg_color_active_records="#ffffff";
	}else{
		$bg_color_active_records="#116B8D";	
	}
?>

<div style="float: left; width: 1px; line-height: 28px; color: #fff;"></div><div style="float: left; width:95%"><marquee  behavior="scroll" loop="-1" direction="left" scrolldelay="30" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()"><div id='request'><a class="iframe"  href="javascript:Popup('notification.php?menu=ntfmain.php&data=request')" ><?php if (strtolower(getMyCookies("keico_username"))!="guest"){ if ($request<>0) { ?> <font style="font-size:16px"><b><?php echo $request;?> Active Request</font> </b><?php }} ?></a></div></marquee></div><div style="float: right; width: 1px; line-height: 28px; color: #fff;">:.</div><div style="clear: both;"></div>						
<!--<div style="float: left; width: 1px; line-height: 28px; color: #fff;"></div><div style="float: left; width:95%"><marquee  behavior="scroll" loop="-1" direction="left" scrolldelay="30" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()"><div id='request'><a class="iframe"  href="javascript: parent.mainFrame.showcolorbox();" ><?php if (strtolower(getMyCookies("keico_username"))!="guest"){ if ($request<>0) { ?> <font style="font-size:16px"><b><?php echo $request;?> Active Request</font> </b><?php }} ?></a></div></marquee></div><div style="float: right; width: 1px; line-height: 28px; color: #fff;">:.</div><div style="clear: both;"></div>
<style>	
	#container .footer .notif #refsystem{
		border-top: 1px solid #333;
		border-bottom: 1px solid #333;
	}
</style>-->
						
						
	