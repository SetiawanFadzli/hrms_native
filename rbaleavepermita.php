<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	// Event yang terjadi pada saat button di tekan
	if($_POST["process"]){
		$empid=str_replace("*", "", $_POST["empid"]);
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$year=$_POST["year"];
		
		if(!empty($empid)){
			$WHERE=" `hr_emp`.`tbempinfa`.`empid` = '$empid'";
		}
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.companyid` = '$companyid'";
			}else{
				$WHERE.=" `tbempinfa`.`companyid` = '$companyid'";
			}
		}
		
		if(!empty($divisionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`divisionid` = '$divisionid'";
			}else{
				$WHERE.=" `tbempinfa`.`divisionid` = '$divisionid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`deptid` = '$deptid'";
			}else{
				$WHERE.=" `tbempinfa`.`deptid` = '$deptid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`titleid` = '$titleid'";
			}else{
				$WHERE.=" `tbempinfa`.`titleid` = '$titleid'";
			}
		}
		
		if(!empty($WHERE)) $WHERE=" WHERE".$WHERE;
		
		$nameshift="";
		
		$query="select * from `hr_emp`.`tbempinfa`".$WHERE." ORDER BY `shiftid` ASC";
		$mysql=@mysql_query($query);
		while($row=@mysql_fetch_array($mysql)){
			// Mendefiniskan Shift, Hari Libur Nasional, Hari Libur Biasa
			$findme="";
			$findme=@stristr($nameshift, strtolower($row["shiftid"]));
			if(empty($findme)){
				if(!empty($nameshift)) $nameshift.="^_^";
				$nameshift.=strtolower($row["shiftid"]);	
				
				// Pendefinisian Hari Libur Nasional
				$query="select * from `hr_atts`.`tbtholidaya`";
				$exec=@mysql_query($query);
				while($r=@mysql_fetch_array($exec)){
					if($r['holidaydate']!="0000-00-00"){
						for($i=0;$i<intval($r['calculation']);$i++){
							$n++;
							$y=substr($r['holidaydate'], 0, 4);
							$m=substr($r['holidaydate'], 5, 2);
							$d=substr($r['holidaydate'], 8, 2);
							$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
							$arrdatelist[$row["shiftid"]][$i]=$dtnew;
							$holdesclist[$row["shiftid"]][$i]=$r['descr'];
						}
					}
				}
				// Akhir pendefinisian Hari Libur Nasional
				
				// Pendefinisian Hari Libur Biasa
				$i=0;
				$query="select * from `hr_atts`.`tbtshifta` where `shiftworktype` = 'off' order by `shiftday` asc";
				$exec=@mysql_query($query);
				while($r=@mysql_fetch_array($exec)){
					$i++;
					$arrcurrentlist[$row["shiftid"]][$i]=strtolower($r['shiftday']).strtolower($r['shiftworkname']).strtolower($r['shiftgroup']);
				}
				// Akhir pendefinisian Hari Libur Biasa
			}
			// Akhir pendefinisian
			
			// Menormalisasikan Leave Credits yang terdapat pada master employee
			if($year==date("Y")){
				$query="UPDATE `hr_emp`.`tbempinfa` set `leavecredits`='".intval($row["maxcredits"])."' ";
				$query.="WHERE `empid`='".$row["empid"]."'";
				@mysql_query($query);
			}
			// Akhir Normalisasi
			
			// Pemrosessan data pada Leave Permit dan juga Monthly Timesheet
			$query="UPDATE `hr_tas`.`tbaleavea` SET `approved`='c', `notapproved`='u', `acc`='$keico_username', `date_acc`='$now'";
			@mysql_query($query);
			
			$query="SELECT * FROM `hr_tas`.`tbaleavea` WHERE `empid`='".$row["empid"]."' AND `approved`='c' AND LEFT(`datet`, 4)='$year'";
			$exec=@mysql_query($query);
			while($r=@mysql_fetch_array($exec)){
				$leaves=@explode(",", $r["leaveid"]);
				$leaveid=$leaves[0];
				$leavedesc=$leaves[1];
				
				if($year==date("Y")){			
					$strsql="SELECT * FROM `hr_atts`.`tbtleavea` WHERE `leaveid`='$leaveid'";				
					$Rquery=@mysql_query($strsql);
					$data=@mysql_fetch_array($Rquery);	
					$bolleave=(intval($data['reduceleave'])==1)?"1":"0";
					
					if ($bolleave==1){
						$strsql="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='".$row["empid"]."'";
						$Rquery=@mysql_query($strsql);
						while($data=@mysql_fetch_array($Rquery)){
							$hasil=intval($data["leavecredits"]) - intval($r["during"]);
							$strsql="UPDATE `hr_emp`.`tbempinfa` SET `leavecredits`='$hasil' WHERE `empid`='".$row["empid"]."'";
							@mysql_query($strsql);  
						}
					}
				}
				
				$during=intval($r["during"]);
				for($i=0; $i<$during; $i++){
					$y=substr($r["datet"], 0, 4);
					$m=substr($r["datet"], 5, 2);
					$d=substr($r["datet"], 8, 2);
					$dtleave=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
								
					$cari="select * from `hr_tas`.`tbamonthlytsa` inner join `hr_emp`.`tbempinfa` on ";
					$cari.="`tbamonthlytsa` .`empid` = `tbempinfa`.`empid` where tbempinfa`.`empid` ";
					$cari.="`= '".$row["empid"]."' and `tbamonthlytsa`.`datem`='$dtleave'";
					$exe=@mysql_query($cari);
					$r=@mysql_fetch_array($exe);	
					if ($r){ 
						$arrdate=$arrdatelist[$row["shiftid"]];
						$fnd="";
						$fnd=@array_search($dtleave, $arrdate);				
						if(empty($fnd)){
							$arrcurrent=$arrcurrentlist[$row["shiftid"]];
							$fnd="";
							$fnd=@array_search(strtolower(date("D", mktime(0, 0, 0, $m, $d + $i, $y))).strtolower($row['shiftid']), $arrcurrent);
							if(empty($fnd)){
								$sqlquery="UPDATE `hr_tas`.`tbamonthlytsa` SET `leaveid`='$leaveid', `remark` = ";
								$sqlquery.="'$leavedesc' WHERE `empid`='".$row["empid"]."' and `datem` = '$dtleave'";
												
								@mysql_query($sqlquery);
							}
						}
					}else{
						$arrdate=$arrdatelist[$row["shiftid"]];
						$fnd="";
						$fnd=@array_search($dtleave, $arrdate);				
						if(empty($fnd)){
							$arrcurrent=$arrcurrentlist[$row["shiftid"]];
							$fnd="";
							$fnd=@array_search(strtolower(date("D", mktime(0, 0, 0, $m, $d + $i, $y))).strtolower($row['shiftid']), $arrcurrent);
							if(empty($fnd)){
								$sqlquery="Insert into `hr_tas`.`tbamonthlytsa` (`empid`, `autom`, `datem`, `leaveid`, `remark`, `normalhour`, ";
								$sqlquery.="`overtime`) values ('".$row["empid"]."', 'c', '$dtleave', '$leaveid', '$leavedesc', '0', '0')";
													
								@mysql_query($sqlquery);
							}
						}
					}	
				}
			}
			// Akhir pemrosessan
		}
		
		$msg="Rollback process success...";
	}
	//Akhir Event
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
	if(empty($year)) $year=date("Y");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Rollback - Leave Permit</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
<style type="text/css">	
	body {
		background-image: url('images/HRIS Templates2.jpg');
		background-repeat: no-repeat;
	}
</style>
<script language="javascript">
	function showWait(){
		document.getElementById("content").style.visibility="hidden";	
		document.getElementById("wait").style.visibility="visible";	
	}
</script>
</head>

<body id="content">
<form name="frmRB" action="<?php echo $_SERVER["PHP_SELF"];?>" method="post" runat="server">
<div style="top:180px; left:280px; position:absolute;">
<p><span class="organization">Rollback -&gt; Leave Permit</span></p>
  <table width="934" border="0">
    <tr>
    <th width="123" class="asADS" scope="row">Employee ID </th>
    <td width="801"><input name="empid" type="text" value="<?php echo $empid; ?>" size="18" readonly="readonly" style="background:#FFF"/>
      <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=rbaleavepermita.php'" /></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Name</th>
    <td><input name="name" type="text" id="name" size="35" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF"></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Company</th>
    <td><select name="companyid" id="companyid">
      <option value="" >*</option>
      <?php 
		$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya`";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$companys=$data['companyid'].','.$data['companyname'];
			$ya=($companys == $companyid)?"selected":"";
			echo "<option value='$companys' $ya> $companys</option>";
		} 
    ?>
    </select></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Division</th>
    <td height="22"><select name="divisionid" id="divisionid">
      <option value="" >*</option>
      <?php 
		$sqlquery="SELECT * FROM `hr_atts`.`tbtdivisiona`";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$divs=$data['divisionid'].','.$data['divisionname'];
			$ya=($divs == $divisionid)?"selected":"";
			echo "<option value='$divs' $ya> $divs</option>";
		} 
    ?>
    </select></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Department</th>
    <td height="22"><select name="deptid" id="deptid">
      <option value="" >*</option>
      <?php 
		$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta`";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$depts=$data['deptid'].','.$data['deptname'];
			$ya=($depts == $deptid)?"selected":"";
			echo "<option value='$depts' $ya> $depts</option>";
		} 
    ?>
    </select></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Title</th>
    <td><select name="titleid" id="titleid">
      <option value="" >*</option>
      <?php 
		$sqlquery="SELECT * FROM `hr_atts`.`tbtsubdepta`";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$titles=$data['subdeptid'].','.$data['subdeptname'];
			$ya=($titles == $titleid)?"selected":"";
			echo "<option value='$titles' $ya> $titles</option>";
		} 
	?>
    </select>
    </td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Year</th>
    <td><select name="year" id="year">
      <?php
		for($i=1980; $i <= date("Y") + 5; $i++){
			$ya=($i==$year)?"selected":"";
			echo "<option value=\"$i\" $ya> $i</option>";	
		}
	?>
    </select></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">&nbsp;</th>
    <td height="35"><input type="submit" name="process" id="view" value="    Process    " onClick="showWait();" />
      <input type="button" name="clear" id="clear" value="    Clear    " onClick="frmRB.action='<?php echo $_SERVER['PHP_SELF'];?>';frmRB.submit();"></td>
  </tr>
</table>
<?php 
	if(!empty($msg)){
		echo "<br /><br /><strong><span style=\"color:#F00;\">$msg</span></strong>";	
	}
?>
</div>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:250px; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>