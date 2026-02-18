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
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	$norequest=$_POST["norequest"];
	$date=$_POST["datefr"];
	$time=$_POST["timefr"];
	
	if(!empty($date)) $WHERE=" and `datet` = '$date'";
	if(!empty($time)) {
		$times=@explode(" - ",$time);
		$time1=$times[0];
		$time2=$times[1];
		$WHERE.=" and `timefr` = '$time1' and `timetl` = '$time2'";
	}
	
	$query="select * from `tbtraattsa` where `norequest`='$norequest'".$WHERE;
	$sql=sql_query($query);
	$ttl=sql_num_rows($sql);
	
	if($ttl<0){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		
		
		$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
		//echo $query;exit;
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if(!$row){
			$query="select * from `tbtcompanya` where `companyname`='".$compn[1]."' ORDER BY `branchfr`";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
		}
		
		$companyid=$row['companyid'];
		$company=$row['companyname'];
		$temp="";
		if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
		$query2="select * from `tbtraattsa` where `norequest`='$norequest'".$WHERE;
		
		$sql2=sql_query($query2);
		
		while($r=sql_fetch_array($sql2)){
		
			
			$y=substr($r['datet'], 0, 4);
			$m=substr($r['datet'], 5, 2);
			$d=substr($r['datet'], 8, 2);
			$date=date("d F Y", mktime(0, 0, 0, $m, $d, $y));
			
			$wkt1=substr($r['timefr'], 0, 5);
			$wkt2=substr($r['timetl'], 0, 5);
			$wkt=$wkt1." - ".$wkt2;
									   
			$location1=trim(substr($r['location'], 0, 100));
			$location2=trim(substr($r['location'], 101, 75));
			
			$atts=@explode(",", $r['chkarr']);
			
			$empid=@explode(",", $r['attendee']);
			$names=@explode(",", $r['names']);
			$chkarr=@explode(",",$r['chkarr']);
			
			$titles=@explode(",", $r['title_attendee']);
		
			$positions=@explode(",", $r['position_attendee']);
			
			$numrecords=30;
			$page=intval(count($empid) / $numrecords) + 1;
		
			$w=190;
			
			for($j=1;$j<=$page;$j++){	
				?>
				<div style="margin-left:250px;"><h2><?php echo $company;?></h2></div>
				<div style="margin-left:300px;"><h4>Attendance Training</h4></div>
				<div style="border:solid 1px #000">
					<table>
						<tr>
							<td>No. Request</td>
							<Td>:</td>
							<td width="400"><?php echo $r['norequest'];?></td>
							<Td>Date</td>
							<td>:</td>
							<td><?php echo $date;?></td>
						</tr>
						<tr>
							<td>Topic</td>
							<Td>:</td>
							<td><?php echo substr($r['topic'],0,50)."...";?></td>
							<Td>Time</td>
							<Td>:</td>
							<Td><?php echo $wkt;?></td>
						</tr>
						<tr>
							<td>Mentor</td>
							<td>:</td>
							<td><?php echo $r['name']."  (".$r['mentorid'].")";?></td>
							<Td>Type</td>
							<Td>:</td>
							<Td><?php echo $r['typetra'];?></td>
						</tr>
						<tr>
							<td>Location</td>
							<td>:</td>
							<td><?php echo $location1;?></td>
							<td>No. Pages</td>
							<td>:</td>
							<td><?php echo "Page ".$j." of ".$page;?></td>
						</tr>
					</table>
				</div>
				<br/>
				<div style="border:solid 1px #000; width:450px">
					<div style="background-color:#999; color:#fff">
						<table>
							<tr>
								<td align="center" width="130">Attendees</td>
								<td align="center" width="130">Full Name</td>
								<!--<td align="center" width="130">Position</td>-->
								<td align="center" width="240">Signatures</td>
								<td align="center" width="130">Present/Absent</td>
							</tr>
						</table>
					</div>
					<table cellpadding="0" cellspacing="0">
						<?php
						$names=explode(",",$r['names']);
						// echo $empid;
						
						for($i=1;$i<=$numrecords;$i++){
							$empid_emp=$empid[$i - 1];
							$names_emp=$names[$i - 1];
							$chkarr_emp=$chkarr[$i - 1];
							
							$s="select `positionid` from `tbempinfa` where `empid`='$empid_emp'";
							
							$q=sql_query($s);
							$d=sql_fetch_array($q);
							$position_emp=$d['positionid'];
						
						?>
							<tr>
								<Td border="1px" align="center" width="130"><?php echo $i;?></td>
								<Td border="1px" align="center" width="130"><?php echo $names_emp;?></td>
								<!--<td border="1px" align="center" width="130"><?php echo $position_emp;?></td>-->
								<Td border="1px" align="center" width="194"></td>
								<td border="1px" align="center" width="194">
									<?php
										if($chkarr_emp=="c"){
											echo "Present";
										}elseif($chkarr_emp=="u"){
											echo "Absent";
										}else{
											echo "";
										}
									?>
								</td>
							</tr>
					<?php
						}
					?>
					</table>
				</div>
				<div style="width:1px; height:5px"></div>
				<div style="border:solid 1px #000; height:200px">
					Attachments
				</div>
				<?php
			}
		}
	}	
?>