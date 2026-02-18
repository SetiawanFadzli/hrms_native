<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db("hr_hrms_emi", $koneksi);
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	$norequest=str_replace("*", "", $_POST["norequest"]);
	$empid=str_replace("*", "", $_POST["empid"]);
	$companyid=$_POST["companyid"];
	$divisionid=$_POST["divisionid"];
	$deptid=$_POST["deptid"];
	$titleid=$_POST["titleid"];
	$empid=getMyCookies("empidpay");
	$divisionid=getMyCookies("divisionidpay");
	$deptid=getMyCookies("deptidpay");
	$titleid=getMyCookies("titleidpay");
	$startdate=getMyCookies("datepickerpay");
	$enddate=getMyCookies("datepickerpay2");
	$companyid=getMyCookies("companyidpay");
	
	if(!empty($empid)) $SQL_PARAMETER_WHERE.="`tbtrarequesta`.`empid`='$empid'";
	if(!empty($companyid)) $SQL_PARAMETER_WHERE.="and `tbempinfa`.`companyid`='$companyid'";
	if(!empty($divisionid)) $SQL_PARAMETER_WHERE.=" and `tbempinfa`.`divisionid`='$divisionid'";
	if(!empty($deptid)) $SQL_PARAMETER_WHERE.=" and `tbempinfa`.`deptid`='$deptid'";
	if(!empty($titleid)) $SQL_PARAMETER_WHERE.=" and `tbempinfa`.`titleid`='$titleid'";
	
	if (!empty($SQL_PARAMETER_WHERE)){
		$SQL_PARAMETER_WHERE=" and ".$SQL_PARAMETER_WHERE;
	}
	
	$SQL_PARAMETER_WHERE.=" AND (`approved`='c' and `approved2`='c')";
	
	$WHERE=$SQL_PARAMETER_WHERE." order by `tbtrarequesta`.`empid` asc ";
	$query="select `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`titleid`,";
	$query.="`tbempinfa`.`firstname`,`tbempinfa`.`midname`, `tbempinfa`.`lastname`,`tbempinfa`.`positionid`,";
	$query.="`tbtrarequesta`.* FROM ";
	$query.="`tbtrarequesta` inner join `tbempinfa` on `tbtrarequesta`.`empid` = `tbempinfa`.`empid`";
	
	if($_GET['norequest']<>'' && $_GET['norequest']!="*"){
		$query.=" WHERE norequest='$_GET[norequest]' $WHERE";
	}else{
		$query.=" WHERE (`approved`='c' and `approved2`='c')";
		if($empid <>'' && $empid <> "*"){
			$query.=" AND (`tbtrarequesta`.`empid`='$empid')";
		}
	}
	
	
	
	$sql=sql_query($query);
	$ttl=intval(sql_num_rows($sql));
	
	if ($ttl==0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$r['companyid']."' ORDER BY `branchfr` LIMIT 1";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
		}
		$temp="";
		
		while ($r=sql_fetch_array($sql)){
			for($a=1;$a<=18;$a++){
				$arr_hour_desc[$r['norequest']][$a]=array("hour"=>$r['hour'.$a],"descHour"=>$r['descHour'.$a]);
			}
			
			$y=substr($r['datefr'], 0, 4);
			$m=substr($r['datefr'], 5, 2);
			$d=substr($r['datefr'], 8, 2);
			$date1=date("d M Y", mktime(0, 0, 0, $m, $d, $y));
			$y2=substr($r['datetl'], 0, 4);
			$m2=substr($r['datetl'], 5, 2);
			$d2=substr($r['datetl'], 8, 2);
			$date2=date("d M Y", mktime(0, 0, 0, $m2, $d2, $y2));
			$location1=trim(substr($r['location'], 0, 100));
			$location2=trim(substr($r['location'], 101, 75));
			$atts=@explode(",", $r['chkarr']);
			$empid=@explode(",", $r['attendee']);
			$names=@explode(",", $r['names']);
			$titles=@explode(",", $r['title_attendee']);
			$positions=@explode(",", $r['position_attendee']);
			$purpose1=@explode("^", $r['purpose1']);
			$purpose2=@explode("^", $r['purpose2']);
			$numrecords=40;
			$page=intval(count($empid) / $numrecords) + 2;
			
			//for($j=1;$j<=$page;$j++){
				?>	
				<div style="width:800px"><h4 style="text-align:center">Training Request</h4></div>
				<div style="background-color:#999; color:#fff; padding:5px">Requested By</div>
				<div>
					<table>
						<tr>
							<td height="15">No. Request</td>
							<td>:</td>
							<td><?php echo $r['norequest'];?> Tes</td>
							<td>Date</td>
							<td>:</td>
							<td><?php echo $date1." - ". $date2;?></td>
						</tr>
						<tr>
							<td height="15">Name</td>
							<td>:</td>
							<td><?php echo $r['name']."  (".$r['empid'].")"?></td>
						</tr>
						<tr>
							<td height="15">Dept / Title</td>
							<td>:</td>
							<td><?php echo $r['deptid']." / ".$r['titleid'];?></td>
							<td>Position</td>
							<td>:</td>
							<td><?php echo $r['positionid'];?></td>
						</tr>
						<tr>
							<td height="15">Topic</td>
							<td>:</td>
							<td><?php echo substr($r['topic'],0,50)."...";?></td>
							<td>Training Type</td>
							<td>:</td>
							<?php
								$query="select * from `tbtratypea` where `trainingid`='".$r['typetra']."'";
								$exe=sql_query($query);
								$row=sql_fetch_array($exe);
							?>
							<td><?php echo $row['trainingname']?></td>
						</tr>
						<TR>
							<td height="15">Organizer</td>
							<td>:</td>
							<Td><?php echo $r['provider']?></td>
							<td>Pages</td>
							<td>:</td>
							<td><?php echo "Page ".$j." of ".$page;?></td>
						</tr>
						<tr>
							<td height="15">Location</td>
							<td>:</td>
							<td><?php echo $location1;?></td>
						</tr>
					</table>
				</div>
				<table border="1" cellpadding="0" cellspacing="0">
					<Tr>
						<Td style="background-color:#999; color:#fff; padding:5px; text-align:center" colspan="4">Attendees</td>
					</tr>
					<tr>
						<td align="center" bgcolor="#666" width="50">
							<font style="color:#fff">No.</font>
						</td>
						<td align="center" bgcolor="#666" width="150">
							<font style="color:#fff">Employee ID</font>
						</td>
						<td align="center" bgcolor="#666" width="250">
							<font style="color:#fff">Full Names</font>
						</td>
						
						<Td align="center" bgcolor="#666" width="210">
							<font style="color:#fff">Position</font>
						</td>
					</tr>
					<?php
						$names=explode(",",$r['names']);
					
						for($i=1;$i<=$numrecords;$i++){
							$arr=($i - 1) + (($j - 1) * $numrecords);
							$empid_emp=$empid[$i - 1];
							$names_emp=$names[$i - 1];
							$position_emp=$positions[$i-1];
					?>
							<tr>
								<td><?php echo $i?></td>
								<td><?php echo $empid_emp;?></td>
								<td><?php echo $names_emp;?></td>
								
								<Td><?php echo $position_emp;?></td>
							</tr>
					<?php
						}
					?>
				</table>
				<div id="separator" style="width:300px; height:39px"></div>
				<div style="width:800px"><h4 style="text-align:center">Training Request</h4></div>
				<div style="background-color:#999; color:#fff; padding:5px">Requested By</div>
				<div>
					<table>
						<tr>
							<td height="15">No. Request</td>
							<td>:</td>
							<td><?php echo $r['norequest'];?></td>
							<td>Date</td>
							<td>:</td>
							<td><?php echo $date1." - ". $date2;?></td>
						</tr>
						<tr>
							<td height="15">Name</td>
							<td>:</td>
							<td><?php echo $r['name']."  (".$r['empid'].")"?></td>
						</tr>
						<tr>
							<td height="15">Dept / Title</td>
							<td>:</td>
							<td><?php echo $r['deptid']." / ".$r['titleid'];?></td>
							<td>Position</td>
							<td>:</td>
							<td><?php echo $r['positionid'];?></td>
						</tr>
						<tr>
							<td height="15">Topic</td>
							<td>:</td>
							<td><?php echo substr($r['topic'],0,50)."...";?></td>
							<td>Training Type</td>
							<td>:</td>
							<?php
								$query="select * from `tbtratypea` where `trainingid`='".$r['typetra']."'";
								$exe=sql_query($query);
								$row=sql_fetch_array($exe);
							?>
							<td><?php echo $row['trainingname']?></td>
						</tr>
						<TR>
							<td height="15">Organizer</td>
							<td>:</td>
							<Td><?php echo $r['provider']?></td>
							<td>Pages</td>
							<td>:</td>
							<td><?php echo "Page ".$j." of ".$page;?></td>
						</tr>
						<tr>
							<td height="15">Location</td>
							<td>:</td>
							<td><?php echo $location1;?></td>
						</tr>
					</table>
				</div>
				<table border="1" cellpadding="0" cellspacing="0">
					<tr>
						<Td style="background-color:#999; color:#fff; padding:5px; text-align:center" colspan="3">Schedule Training</td>
					</tr>
					<tr>
						<Td width="200">No</td>
						<td width="260">Time</td>
						<Td width="268">Description</td>
					</tr>
					<?php
						for($i=1;$i<=18;$i++){
					?>
							<tr>
								<Td><?php echo $i?></td>
								<Td><?php echo $arr_hour_desc[$r['norequest']][$i]['hour']?></td>
								<td><?php echo $arr_hour_desc[$r['norequest']][$i]['descHour']?></td>
							</tr>
					<?php
						}
					?>
				</table>
				<div id="separator" style="width:300px; height:444px"></div>				
			<?php
			//}
		}
	}
@unlink($temp); 
?>