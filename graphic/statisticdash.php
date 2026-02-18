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
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);

	$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
	
	if (empty($comp_select)){
		if (strtolower(getMyCookies("keico_username")) != "everyone" && 
		  strtolower(getMyCookies("keico_username")) != "guest"){
			$ArrComp=Cek_Access_Comp(getMyCookies('keico_username'));
			$comp_select=$ArrComp[1];
		}else{
			$qry="SELECT `companyid` FROM `tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
			$qry2="SELECT [companyid] FROM [dbo].[tbempinfa] where [empid]='".getMyCookies("keico_empid")."'";
			$x=sql_query($qry, $qry2);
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
		
		
		function randid($randid){
			global $value; global $n; global $dept; global $totalC; global $comp_select; global $divid; 
			global $deptid; global $ttl_var;
			
			if($randid == 1) {
				$n=0;
				$query="select `divisionid`, `divisionname` from `tbtdivisiona` where `branchfrid`='$comp_select'";
				$mysql=sql_query($query);
				
				while($r=sql_fetch_array($mysql)){		
					$found=array_search($r['divisionid'].",".$r['divisionname'], $divid);
					if ($found){
						$n++;
						$kode[$n]=$r['divisionid'];
						$dept[$n]=$r['divisionname'];
						$query = "SELECT count(`divisionid`) as `total` FROM `tbempinfa` where `divisionid`=
								'".$r['divisionid'].",".$r['divisionname']."' and  `companyid`='$comp_select'";
						$execute=sql_query($query);
						$row=sql_fetch_array($execute);
						$ttl=$row['total'];
						$ttl=$ttl;
						$totalC[$n]=$ttl." Emp";
						
						$query = "SELECT count(`empid`) as `ttlemp` FROM `tbempinfa` where `companyid`='$comp_select'";	
						$execute=sql_query($query);
						$row=sql_fetch_array($execute);
						$ttlemp=$row['ttlemp'];//jumlah employee	
						if ($ttlemp==0 || intval($ttl)==0){
							$value[$n]=0;
						}else{
							$value[$n]=(intval($ttl) * 100) / $ttlemp;
						}
						$ttl_var+=$value[$n];					
					}
				}
			} else if($randid==2){
				$n=0;
				$query="select `deptid`, `deptname` from `tbtdepta` where `companyid`='$comp_select'";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){		
					$found=array_search($r['deptid'].",".$r['deptname'], $deptid);
					if ($found){
						$n++;
						$kode[$n]=$r['deptid'];
						$dept[$n]=$r['deptname'];
						$query = "SELECT count(deptid) as total FROM `tbempinfa` where `deptid`=
								'".$r['deptid'].",".$r['deptname']."'";	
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
						$ttl_var+=$value[$n];
					}
				}
				
				//cari deptiv yang kosong
				/*$n++;
				$kode[$n]="NULL";
				$dept[$n]="NULL";
				$query = "SELECT count(`deptid`) as `total` FROM `tbempinfa` where `companyid`='$comp_select' 
						 and `deptid`='' or deptid is null";
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}
				
				$ttl_var+=$value[$n];*/
			} else if($randid == 3){				
				$n=0;
				$status[1]="1,Contract";
				$status[2]="2,Permanent";
				$status[3]="3,Not Active";
				for ($c=1;$c<=3;$c++){
					$n++;
					$kode[$n]=substr($status[$c],1,1);
					$dept[$n]=substr($status[$c],2,11);
					
					$query = "SELECT count(`empstsid`) as `total` FROM `tbempinfa` where `empstsid`=
							'".$status[$c]."' and `companyid`='$comp_select'";
					
					$execute=sql_query($query);
					$row=sql_fetch_array($execute);
					$ttl=$row['total'];
					$ttl=$ttl;
					$totalC[$n]=$ttl;	
					
					$query = "SELECT count(`empid`) as `ttlemp` FROM `tbempinfa`";	
					$execute=sql_query($query);
					$row=sql_fetch_array($execute);
					$ttlemp=$row['ttlemp'];//jumlah employee	
					if ($ttlemp==0 || intval($ttl)==0){
						$value[$n]=0;
					}else{
						$value[$n]=(intval($ttl) * 100) / $ttlemp;
					}
					$ttl_var+=$value[$n];				
				}
			} else if($randid==4){		//Leave status
				global $value; global $n; global $dept; global $totalC; global $comp_select; 
				global $deptid; global $ttl_var;
				
				$n=0;
				
				//baca kode2 leave			
				$query = "SELECT * FROM `tbtleavea` ";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){	
					$n++;
					$kode[$n]=$r['leaveid'];
					$dept[$n]=$r['leavename'];
					$kodecuti=$r['leaveid'].",".$r['leavename'];
					
					$query = "SELECT count(`tbaleavea`.`empid`) as total FROM `tbaleavea` inner join `tbempinfa` 
							 on `tbaleavea`.`empid`=`tbempinfa`.`empid` where `tbaleavea`.`datet` between '$tgl1' 
							 and '$tgl2' and `tbaleavea`.`leaveid`='$kodecuti' and `tbaleavea`.`approved`='c' and 
							 `tbempinfa`.`companyid`='$comp_select'";
					
					$execute=sql_query($query);
					$row=sql_fetch_array($execute);
					$ttl=$row['total'];
					$ttl=$ttl;
					$totalC[$n]=$ttl;	
					$value[$n]=$ttl;
					$ttl_var+=$value[$n];
				}
			}
		}
		
		for($a=1;$a<=5;$a++){
			$randid= rand(1, 4);
			randid($randid);
			if(($ttl_var <> 0) || ($ttl_var <> "")){
				break;
			}else{
				$a-=1;
			}
		}
		
		
		//$randid =4;	//diacak yang akan ditampilkan	
		$caption = $cap[$randid];
		$xAxisName=$xAxis[$randid];
		$yAxisName="Percentage";
		
	}else if (strtolower(getMyCookies("keico_username"))=="everyone"){	
			$caption="Total Leave Permit/Overtime";
			$xAxisName="Leave Status/OT Status";
			$yAxisName="Total";
						
			$from_month=date("m");
			$from_years=date("Y");
			
			//cari tanggal cuttof
			$sql="select `start_monthly`, `end_monthly` from `tbtcutoffa`";
			$mys=sql_query($sql);
			$r=sql_fetch_array($mys);
			
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $r['start_monthly'], $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $r['end_monthly'], $from_years));
			
			//cari yang cuti
			$n=0;
			$sql="select `leaveid`, `leavename` from `tbtleavea`";
			$mys=sql_query($sql);
			while ($data=sql_fetch_array($mys)){								
				$query = "SELECT * FROM `tbaleavea` where `empid`='".getMyCookies("keico_empid")."' 
						and `datet` between '$datepicker' and '$datepicker2' and `leaveid`=
						'".$data['leaveid'].",".$data['leavename']."' and `approved`='c'";
				$execute=sql_query($query);
				$ttl=sql_num_rows($execute);
				if ($ttl<>0){
					$n++;
					$dept[$n]=$data['leavename'];
					$value[$n]=$ttl;
				}
			}
			
			//cari yang overtime
			$ttl=0;
			$query = "SELECT `empid` FROM `tbaovertimea` where `empid`='".getMyCookies("keico_empid")."' 
					and `startdate` between '$datepicker' and '$datepicker2' and `approved`='c'";	
			$execute=sql_query($query);
			$ttl=sql_num_rows($execute);
			if ($ttl<>0){
				$n++;
				$dept[$n]="Overtime";
				$value[$n]=$ttl;
			}
	}

	
	//================================================================================
//echo "<graph caption='".$caption."' xAxisName='".$xAxisName."' yAxisName='".$yAxisName."' numberPrefix=''>";
echo "<graph caption='".$caption."' startingangle='120' showlabels='0' showlegend='1' enablemultislicing='0' slicingdistance='15' showpercentvalues='1' showpercentintooltip='1' theme='fint'>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0; $i <= $n; $i++) {
			//echo "masuk ". $i."==".$dept[$i].":".$totalC[$i]." val ".$value[$i]."<br>";
			echo "<set label='$dept[$i]:$totalC[$i]' value='$value[$i]' color='$colors[$i]'  />";
		}
				  
		echo "</graph>";