<?php
	include "function_file/function_cookies.php";	
	$myFile = "syshrms.dat";
	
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
	$company=getMyCookies("companyid");
	$criteria=getMyCookies("criteria");	
	$keico_username=getMyCookies("keico_username");
	$n=0;	
	switch (strtolower($criteria)){
		case "division":
		
		// untuk mendapatkan Where 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`branchfrid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `branchfrid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`divisionname`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			
			if(!empty($where))$where=" Where ".$where;	
			// end get where 1
			
			// Get Where 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			// end Where 2
					
			$query="select * from `tbtdivisiona` ".$where;
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['divisionid'];
				$dept[$n]=$r['divisionname'];
				
				$query = "SELECT count(divisionid) as total FROM `tbempinfa` ";
				$query .= "where `divisionid`='".$r['divisionid'].",".$r['divisionname']."'";	
				
				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa`  ".$where2;				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}	
			}	

			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`divisionid`='' or divisionid is null) ";
			$query = "SELECT count(divisionid) as total FROM `tbempinfa` ".$where2;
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
				
			break;
		case "department":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`branchfrid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`deptname`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			// END WHERE 1
			
			// GET WHERE 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbtdepta` ".$where;
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['deptid'];
				$dept[$n]=$r['deptname'];
				$query = "SELECT count(deptid) as total FROM `tbempinfa` ";
				$query .= "where `deptid`='".$r['deptid'].",".$r['deptname']."'";	
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where2;				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}						
			}
			
			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`deptid`='' or deptid is null) ";
			$query = "SELECT count(deptid) as total FROM `tbempinfa` ".$where2;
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
			break;
		case "title":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`division`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`branchfrid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			//$title=Cek_Access_ListTitle("`titlename`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			//END WHERE 1
			
			// GET WHERE 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			$deptid2=Cek_Access_ListDept("`deptid`",$keico_username);
			if(!empty($deptid2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$deptid2.") ";
			}
			
			
			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbttitlea` ".$where;
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['titleid'];
				$dept[$n]=$r['titlename'];
				$query = "SELECT count(titleid) as total FROM `tbempinfa` ".$where2;
				$query .= " AND (`titleid`='".$r['titleid'].",".$r['titlename']."')";		
				

				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where2;	
						
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}						
			}	
			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`titleid`='' or titleid is null) ";
			$query = "SELECT count(titleid) as total FROM `tbempinfa` ".$where2;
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
			break;
		case "education":
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			
			$query="select * from `tbteducationa` order by grade asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['eduid'];
				$dept[$n]=$r['eduid'];
				$query = "SELECT count(eduid) as total FROM `tbempeducationa` inner join `tbempinfa` on `tbempeducationa`.`empid`=`tbempinfa`.`empid` ".$where;
				$query .= " AND  `eduid`='".$r['eduid'].",".$r['descr']."'  ";	
				
				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where;				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}
			}	
			break;
		case "gender": 	
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
				
			$query = "SELECT count(*) as ttlemp FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			
				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttlemp=$row['ttlemp'];//jumlah employee					
			
			
			$kode[1]="M";
			$dept[1]="Male";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='1,Male'";	
				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[1]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[1]=0;
			}else{
				$value[1]=(intval($ttl) * 100) / $ttlemp;
			}		

			$kode[2]="F";
			$dept[2]="Female";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='2,Female'";	
				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[2]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[2]=0;
			}else{
				$value[2]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$kode[3]="NULL";
			$dept[3]="NULL";			
			$totalC[3]=intval($ttlemp)-($totalC[1]+$totalC[2]);
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[3]=0;
			}else{
				$value[3]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$n=3;								
			break;
	}	
	//var_dump($dept);
		echo "<graph caption='Percentage By $criteria' xAxisName='$criteria' yAxisName='Percentase' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<=$n;$i++) {
			echo "<set name='$dept[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>