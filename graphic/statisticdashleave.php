<?php
	include "../common/function/function.php";	
	include "../function_file/function_cookies.php";	

	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db("hr_hrms", $koneksi);

	$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
	
	if (empty($comp_select)){
		if (strtolower(getMyCookies("keico_username"))<>"everyone" && strtolower(getMyCookies("keico_username"))<>"guest"){
			$ArrComp=Cek_Access_Comp(getMyCookies('keico_username'));
			$comp_select=$ArrComp[1];
		}else{
			$qry="SELECT `companyid` FROM `tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
			$x=sql_query($qry);
			$fetch=sql_fetch_array($x);
     	    if ($fetch){
			  $comp_select=$fetch['companyid'];					  
			}					
		}
	}
	
	$xx=explode(",",$comp_select);
	$comp_name=$xx[1];
	
	//baca hak aksesnya untuk yang login selain karyawan

	if ((strtolower(getMyCookies("keico_username"))<>"everyone") && (strtolower(getMyCookies("keico_username"))<>"guest")){
		$sqlquery="SELECT `grpcompaccessa` FROM `tbsecusernamea` WHERE `username`='".getMyCookies("keico_username")."'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$grpcompaccessa=$data['grpcompaccessa'];	
		
		$sqlquery="SELECT `sectionid`, `sectionname`, `sectionstatus`, `active` FROM `tbseccompaccessa` 
					WHERE `grpcompaccessa`='$grpcompaccessa'";	
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			if ($data['active']=='c'){			
				if ($data['sectionstatus']=="dept") {
					$idept++; 				
					$deptid[$idept].=$data['sectionid'].",".$data['sectionname'];
				}
				if ($data['sectionstatus']=="division") {
					$iddiv++; 				
					$divid[$iddiv].=$data['sectionid'].",".$data['sectionname'];
				}
			}
		}
		
		
		//$caption="Employees By Department of ".$comp_name;
		$cap[1]="Employees By Division";
		$cap[2]="Employees By Department";
		$cap[3]="Employees Status";
		
		$tgl1=date('Y-m')."-01";
		$tgl2=date('Y-m')."-30";
		$cap[4]="Recapitulation Leave Status on ".$tgl1." to ".$tgl2;
		
		$xAxis[1]="Division";
		$xAxis[2]="Department";
		$xAxis[3]="Employee Status";
		$xAxis[4]="Leave Status";
		
		
		//$randid = rand(1, 4);	//diacak yang akan ditampilkan	
		$randid =1;	//diacak yang akan ditampilkan	
		$caption = $cap[$randid];
		$xAxisName=$xAxis[$randid];
		$yAxisName="Percentase";
		
		$user=getMyCookies("keico_username");
		
		
		if ($randid==1) {
			$query="select `divisionid`, `divisionname` from `tbtdivisiona` where `branchfrid`='$comp_select'";
			$mysql=sql_query($query, $query2);
			while($r=sql_fetch_array($mysql)){		
				$found=array_search($r['divisionid'].",".$r['divisionname'], $divid);
				if ($found){
					$n++;
					$kode[$n]=$r['divisionid'];
					$dept[$n]=$r['divisionname'];
					$query = "SELECT count(divisionid) as total FROM `tbempinfa` ";
					$query .= "where `divisionid`='".$r['divisionid'].",".$r['divisionname']."' and `companyid`='$comp_select'";	
					
					$execute=sql_query($query);
					$row=sql_fetch_array($execute);
					$ttl=$row['total'];
					$ttl=$ttl;
					$totalC[$n]=$ttl;
					
					$query = "SELECT count(`empid`) as `ttlemp` FROM `tbempinfa` where `companyid`='$comp_select'";						
					$execute=sql_query($query);
					$row=sql_fetch_array($execute);
					$ttlemp=$row['ttlemp'];//jumlah employee	
					if ($ttlemp==0 || intval($ttl)==0){
						$value[$n]=0;
					}else{
						$value[$n]=(intval($ttl) * 100) / $ttlemp;
					}	
				}
			}
			
			//cari ddeptiv yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			$query = "SELECT count(`divisionid`) as `total` FROM `tbempinfa` ";
			$query .= "where `companyid`='$comp_select' and `divisionid`='' or divisionid is null";
			$execute=sql_query($query, $query2);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[$n]=$ttl;
			if ($ttlemp==0 || intval($ttl)==0){
				$value[$n]=0;
			}else{
				$value[$n]=(intval($ttl) * 100) / $ttlemp;
			}
		}
	}else if (strtolower(getMyCookies("keico_username"))=="everyone"){
			
			$caption="Leave Permit";
			$xAxisName="Leave Status/OT Status";
			$yAxisName="Total";
						
			$from_month=date("m");
			$from_years=date("Y");
			
			$user=getMyCookies("keico_empid");
			$datenow=date("Y-m-d");
			$date_exp=date("Y-m-d",mktime(0,0,0,substr($datenow,5,2),substr($datenow,8,2)-30));
			
			$s_approve="select * from `tbaleavea` where empid='$user' and (datet between '$date_exp' 
						and '$datenow') and (approved='c')";
			$q_approve=sql_query($s_approve);
			$c_approve=sql_num_rows($q_approve);
			$dept[0]="Approve";
			
			if($c_approve > 0){
				while($d_approve=sql_fetch_array($q_approve)){
					$value[0]++;
				}
			}else{
				$value[0]=0;
			}
			
			$s_reject="select * from `tbaleavea` where empid='$user' and (datet between '$date_exp' and 
					 '$datenow') and (notapproved='c')";
			$q_reject=sql_query($s_reject);
			$c_reject=sql_num_rows($q_reject);
			$dept[1]="Reject";
			
			if($c_reject > 0){
				while($d_reject=sql_fetch_array($q_reject)){
					$value[1]++;
				}
			}else{
				$value[1]=0;
			}
			
			$s_pending="select * from `tbaleavea` where `empid`='$user'  and (`approved`='' and `notapproved`='')";
			$q_pending=sql_query($s_pending);
			$c_pending=sql_num_rows($q_pending);
			$dept[2]="Pending";
			
			if($c_pending > 0){
				while($d_pending=sql_fetch_array($q_pending)){
					$value[2]++;
				}
			}else{
				$value[2]=0;
			}
			
				if($value[0]==0 && $value[1]==0 && $value[2]==0){
		$dept[0]="Data Leave Is Null";
		$value[0]=100;
		$n=0;
	}else{
		$n=3;
	}
			
			
			
			
	}
	
	
	//================================================================================
echo "<graph caption='".$caption."' xAxisName='".$xAxisName."' yAxisName='".$yAxisName."' numberPrefix=''>";
		$colors = array('008ED6','8BBA00','CC6600','FF8E46','008E8E','D64646','','588526','','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<=$n;$i++) {
			echo "<set name='$dept[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>