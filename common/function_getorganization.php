<?php
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", fread($fh, filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_atts", $koneksi);

	$company=$_GET["company"];
	$division=$_GET["division"];
	$department=$_GET["department"];
	$divID=$_GET["iddiv"];
	
	$n=0;
	$query="select * from `hr_atts`.`tbttitlea`";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$ttlid[$n]=$r['titleid'];
		$ttlnm[$n]=$r['titlename'];
		$ttlfull[$n]=$r['titleid'].",".$r['titlename'];
	}
	
	if(strtolower($divID) == "divisionlist"){
?>
<select name="divisionid" id="divisionid" onchange="selectChange('departmentlist');">
<?php
        echo "<option value=''> ===Select One=== </option>";
		$sqlquery="SELECT * FROM `hr_atts`.`tbtdivisiona` where `branchfrid`='$company'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$divs=$data['divisionid'].','.$data['divisionname'];
			$ya=(strtolower($division)== strtolower($divs))?"selected":"";
			echo "<option value='$divs' $ya> $divs</option>";
		} 
?>
</select>
<?php
	}else if(strtolower($divID) == "departmentlist"){
?>
<select name="department" id="department" onchange="selectChange('positionlist');">
<?php
        echo "<option value=''> ===Select One=== </option>";
		$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `hr_atts`.`tbtdepta`.`branchfrid` = '$division'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$dept=$data['deptid'].','.$data['deptname'];
			$ya=(strtolower($department)== strtolower($dept))?"selected":"";
			echo "<option value='$dept' $ya> $dept</option>";
		} 
?>
</select>
<?php
	}else if(strtolower($divID) == "positionlist"){
		echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
		$numttl=count($ttlid);
		
		if($numttl % 3 != 0) $numttl = $numttl  + ($numttl % 3);
		
		$rnttl=0;
		
		for ($i=1;$i<=$numttl;$i++){
			$rnttl++;
			if($rnttl == 1){ echo "<tr>";}
			
			if(!empty($ttlid[$i])){
				$query="select * from `hr_atts`.`tbttitlea` where `branchfrid`='$department' and `titleid`='".$ttlid[$i]."' ";
				$query.="order by `titlename` asc";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				if($r){
					$a="";
					$color="";
				}else{
					$a="disabled";
					$color="color:#CCCCCC";
				}
				
				echo "<td width='200' style='padding:1px'><input name='chkttl".$i."' type='checkbox' $a ".$ttlchk[$i]."/>";
				echo "&nbsp;&nbsp;&nbsp;&nbsp;<span style='$color'>".$ttlnm[$i]."</span></td>";		
			}else{
				echo "<td width='200'></td>";
			}
			
			if($rnttl == 3){ echo "</tr>"; $rnttl = 0;}
		}
		echo "</table>";
	}
?>