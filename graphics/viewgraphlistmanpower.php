<?php
	
	include "../function_file/function_cookies.php";
	include "../function_file/function_CekAccess.php";	
	
	
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$koneksi=@mysql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=@mysql_select_db("hr_hrms", $koneksi);
	
	$criteria=getMyCookies("criteria");		
	$keico_username=getMyCookies("keico_username");
	$company=getMyCookies("companyid");
	$data=$_GET['data'];
	$list=$_GET['list'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />

</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>List <?php echo $data;?></span></p><br />
	<table width="625" height="100" border="0">
	<?php

		switch (strtolower($criteria)){
			case "division":
				
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`branchfrid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `branchfrid`='$company' ";
					}	
					if(!empty($where))$where=" AND ".$where;
					$strsql="SELECT * from `tbtdivisiona` where divisionid='$data' ".$where;				
					$db=@mysql_query($strsql);
					$dr=mysql_fetch_array($db);
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,divisionid FROM `tbempinfa` ";
					$query .= "where `divisionid`='".$dr['divisionid'].",".$dr['divisionname']."'";	
				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					if(!empty($where))$where=" AND ".$where;
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,divisionid FROM `tbempinfa` ";
					$query .= "where (`divisionid`='' or divisionid is null) ".$where;	
				}
				
				$db=@mysql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Division</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=mysql_fetch_array($db)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[divisionid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "department":	
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`branchfrid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					
					$strsql="SELECT * from `tbtdepta` where deptid='$data' ".$where;				
					$db=@mysql_query($strsql);
					$dr=mysql_fetch_array($db);
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,deptid FROM `tbempinfa` ";
					$query .= "where `deptid`='".$dr['deptid'].",".$dr['deptname']."'";	
				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,deptid FROM `tbempinfa` ";
					$query .= "where (`deptid`='' or deptid is null) ".$where;	
				}
				
				$db=@mysql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Department</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=mysql_fetch_array($db)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[deptid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "title":	
				if($data<>"NULL"){
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" `companyid`='$company' ";
					}	
					$divisi=Cek_Access_ListDiv("`division`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;

					$strsql="SELECT * from `tbttitlea` where titleid='$data' ".$where;
					$db=@mysql_query($strsql);
					$dr=mysql_fetch_array($db);
					
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where1=" (".$company.")";
					}else {
						$where1=" (".$company.")";
					}	
					
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where1))$where1.=" and ";
						$where1.=" (".$divisi.")";
					}
					if(!empty($where1))$where1=" AND ".$where1;
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='".$dr['titleid'].",".$dr['titlename']."' ".$where1;	
				}else{
					if(empty($company)){
						$company=Cek_Access_ListComp("`companyid`",$keico_username);
						$where=" (".$company.")";
					}else {
						$where=" (".$company.")";
					}	
					
					$divisi=Cek_Access_ListDiv("`divisionid`",$keico_username);
					if(!empty($divisi)){
						if(!empty($where))$where1.=" and ";
						$where.=" (".$divisi.")";
					}
					if(!empty($where))$where=" AND ".$where;
					
					//cek ke employee
					$query = "SELECT empid,firstname,midname,lastname,titleid FROM `tbempinfa` ";
					$query .= "where `titleid`='' or titleid is null ".$where;		
				}
				
				$db=@mysql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Title</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=mysql_fetch_array($db)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[titleid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "gender":				
				if($data<>"NULL"){	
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
						
					$query = "SELECT * FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			
						//echo $query;
					$execute=@mysql_query($query);
					$row=@mysql_fetch_array($execute);

					$kode[1]="M";
					$dept[1]="Male";
					$query = "SELECT * FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
					$query .= " AND substr(`genderid`,3,1)='$data' ";
					//=====================================
				}else{
					//cek ke employee
					$query = "SELECT `tbemppersinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,`tbemppersinfa`.`genderid` FROM `tbemppersinfa` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` ";
					$query .= "where `tbemppersinfa`.`genderid`=''".$where;
					//echo $query;
				}
				
				$db=@mysql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999" >
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Gender</td>
                    </tr>
				<?php
				$n=0;
				while ($dr=mysql_fetch_array($db)){
					$n++;
					echo "<tr>
							<td>$n</td>
							<td>$dr[empid]</td>
							<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
							<td>$dr[genderid]</td>
						</tr>";
				}?></table><?php
				
				
				break;
			case "turnover":	
				//cek ke employee
				if (strtolower($list)=='resign'){
					$query="SELECT  * from `tbempinfa` where date_format(resigndate,'%Y')='$data' 
					and (resign_aktif='u' or resign_aktif='') order by resigndate";
				}else{
					$query="SELECT  * from `tbempinfa` where date_format(hiredate,'%Y')='$data' order by hiredate";	
				}
				
				$db=@mysql_query($query);
				?><table width="500" height="10" border="1">
					<tr bgcolor="#999999">
                    	<td>No</td>
                    	<td>Empid</td>
                        <td>Name</td>
                        <td>Department</td>
                        <?php if (strtolower($list)=='resign'){
							?><td>Resign Date</td><?php
						}else{?>
                        <td>Join Date</td><?php }?>
                    </tr>
				<?php
				$n=0;
				while ($dr=mysql_fetch_array($db)){
					$n++;
					if (strtolower($list)=='resign'){
						echo "<tr>
								<td>$n</td>
								<td>$dr[empid]</td>
								<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
								<td>$dr[deptid]</td>
								<td>$dr[resigndate]</td>
							</tr>";
					}else{
						echo "<tr>
								<td>$n</td>
								<td>$dr[empid]</td>
								<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
								<td>$dr[deptid]</td>
								<td>$dr[hiredate]</td>
							</tr>";
					}
				}?></table><?php
				
				
				break;
		}
	?>
	</table><br><br><br>
    <input type="button" name="btnclose" id="btnclose" onClick="window.close();" value="     close     " />
</body>
</html>