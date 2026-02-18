<?php
	//require_once ("report/fpdf16/fpdf.php");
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
	
	
	
	//if(!empty($empid)) $SQL_PARAMETER_WHERE.="`tbempinfa`.`empid`='$empid'";
	
	$s="select * from `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arempid[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"positionid"=>$d['positionid'],"divisionid"=>$d['divisionid']);
	}
	
	
	 $query="SELECT DISTINCT(`empid`),`aprid` FROM `tbapr_quisa`";
	
	$WHERE="";
	if($_GET['empid']<>''){
		$WHERE.=" WHERE `tbapr_quisa`.`empid`='$_GET[empid]' $WHERE";
	}else{
		$WHERE.="";
	}
	
	if($WHERE<>''){
		$WHERE.=" AND ";
	}else{
		$WHERE.=" WHERE ";
	}
	
	$WHERE.="(`tbapr_quisa`.`assessmentdate` BETWEEN '$startdate' and '$enddate')";
	
	$query.=$WHERE;
	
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
		
		$n=0;
		$now=date("Y-m-d");
		while ($r=sql_fetch_array($sql)){
			$pritid=$r['aprid'];
			if($n != 0) echo "<div style=\"page-break-after: always;\"></div> <!-- Akhir page -->";
		
			$n++;
			
			$empid=$r['empid'];
			$firstname=$arempid[$empid]["firstname"];
			$midname=$arempid[$empid]["midname"];
			$lastname=$arempid[$empid]["lastname"];
			$name = $firstname ." ".$midname ." ". $lastname;
			
			$position=$arempid[$empid]['positionid'];
			$position_ex=explode(",",$position);
			$position=$position_ex[1];
			
			$division=$arempid[$empid]['divisionid'];
			$division_ex=explode(",",$division);
			$division=$division_ex[1];
			
			/*$y=substr($r['datefr'], 0, 4);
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
			$page=intval(count($empid) / $numrecords) + 2;*/
			
			
			
			//for($j=1;$j<=$page;$j++){
				?>	
				<!--<div style="width:800px">-->
				
					<table cellpadding="0" cellspacing="0" style="font-size:12px;">
						<tr>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-top:solid 1px #000; font-size:12px; width:53px;">
								<img style="width:53; height:53;" src="image/logo/EMI.file" />
							</td>
							<td style="padding-left:200px; padding-right:200px; border:solid 1px #000; font-size:12px;">
								<h5>FORMULIR PENILIAIAN KINERJA KARYAWAN</h5>
							</td>
						</tr>
					</table>
					<table cellpadding="0" cellspacing="0" style="font-size:12px;">
						<tr>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:60; padding-right:69;">No. Dok : SDM/QHSEEN/FOR/PSM/13-04</td>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:50; padding-right:50;">
								No. Revisi : 01
							</td>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; padding-left:8; padding-right:9;">
								Tgl.Berlaku : 01 November 2016
							</td>
						</tr>
					</table>
					
					<table style="font-size:10px;">
						<tr>
							<td style="font-weight:bold;">Nama</td>
							<td  style="font-weight:bold;">:</td>
							<td  style="font-weight:bold;"><?php echo $name;?></td>
						</tr>
						<tr>
							<td style="font-weight:bold;">
								Jabatan
							</td>
							<td style="font-weight:bold;">:</td>
							<td style="font-weight:bold;"><?php echo $position;?></td>
						</tr>
						<tr>
							<td style="font-weight:bold;">Divisi</td>
							<td style="font-weight:bold;">:</td>
							<td style="font-weight:bold;"><?php echo $division;?></td>
						</tr>
					</table>
					
					<table border="1">
						<tr>
							<td>Evaluator Empid</td>
							<td>Evaluator Name</td>
							<td>Evaluation Date</td>
						</tr>
						<?php
							$emp=$r['empid'];
							$aprid=$r['aprid'];
							$s="SELECT DISTINCT(`evaluator`) FROM `tbapr_quisa` where `empid`='$emp' and `aprid`='$aprid'";
							$q=sql_query($s);
							while($d=sql_fetch_array($q)){
							
						?>
								<tr>
									<td><?php echo $d['evaluator'];?></td>
									<td></td>
									<td></td>
								</tr>
						<?php
							}
						?>
					</table>
					
					<!--<table border="1">
						<tr>
							<?php
							$s="select * from `tbaprtypea`";
							$q=sql_query($s);
							while($d=sql_fetch_array($q)){
							?>
								<td style="font-size:10px; text-align:center; font-weight:bold;" colspan="2"><?php echo $d['type_name'];?></td>
							<?php
							}
							?>
						</tr>
						<tr>
							<?php
								$s="select * from `tbaprtypea`";
								$q=sql_query($s);
								while($d=sql_fetch_array($q)){
							?>
									<td style="font-size:10px; padding-left:40px; padding-right:40px; text-align:center; font-weight:bold;">Uraian</td>
									<td style="font-size:10px;  padding-left:10px; padding-right:10px; font-weight:bold;">Nilai</td>
							<?php
								}
							?>
						</tr>
						<tr>
							<?php
								$s="select * from `tbaprtypea`";
								$q=sql_query($s);
								
								while($d=sql_fetch_array($q)){
									$ttlResult=0;
									$qid=$d['type_id'];
							?>	
									<td>
										<table style="font-size:7px;">
											<?php
												$s2="select DISTINCT(`quest_name`) from `tbaprquisa` WHERE `quest_type`='$qid'";
												$q2=sql_query($s2);
												$no=0;
												while($d2=sql_fetch_array($q2)){
													$no++;
											?>
													<tr>
														<td><?php echo $no;?>.</td>
														<td><?php echo $d2['quest_name'];?></td>
													</tr>
											<?php
												}
											?>
													<tr>
														<td></td>
														<td style="text-align:right;">rata-rata</td>
													</tr>
										</table>
									</td>
									<td>
										<table  style="font-size:7px;">
											<?php
												$s2="select DISTINCT(`quest_name`),`idquis` from `tbaprquisa` WHERE `quest_type`='$qid'";
												
												$q2=sql_query($s2);
												$ttlQuest=0;
												
												while($d2=sql_fetch_array($q2)){
													$ttlQuest++;
													$idquis=$d2['idquis'];
													$s3="select `score` from `tbapr_quisa` where empid='$empid' and `aprid`='$pritid' and `numberapr`='$idquis'";
													
													$q3=sql_query($s3);
													$score=0;
													$countQuest=0;
													
													while($d3=sql_fetch_array($q3)){
														$score+=$d3['score'];
														$countQuest++;
													}
													
													$result = $score / $countQuest;
													
													$result = substr($result,0,4);
													
													$ttlResult+=$result;
													
													if($result==0 || $result==""){
														$result=".....";
													}
											?>
													<tr>
														<td><?php echo $result;?></td>
													</tr>
											<?php
												}
												
												$ttlResult = $ttlResult / $ttlQuest;
												$ttlResult = substr($ttlResult,0,4);
												$aveValue[$d['type_id']]=$ttlResult * $d['aveValue'];
											?>
											<tr>
												<td><?php echo $ttlResult;?></td>
											</tr>
										</table>
									</td>
							<?php
								}
							?>
						</tr>
						<tr>
							<?php
								$s="select * from `tbaprtypea`";
								$q=sql_query($s);
								$noc=0;
								$TOTALNILAI=0;
								while($d=sql_fetch_array($q)){
									$noc++;
							?>
									<td>
										<table style="font-size:10px;">
											<tr>
												<td style="font-weight:bold;">Nilai <?php echo $d['type_name'];?></td>
											</tr>
											<tr>
												<td style="font-style:italic;">(Nilai rata-rata * <?php echo $d['aveValue'];?>)</td>
											</tr>
										</table>
									</td>
									<td>
										<table style="font-size:10px;">
											<tr>
												<td style="text-align:center;"><?php echo $aveValue[$d['type_id']];?></td>
											</tr>
										</table>
									</td>
									
							<?php
								$TOTALNILAI+=$aveValue[$d['type_id']];
								}
							?>
						</tr>
						<tr>
							<td colspan="8">
								<table style="font-size:10px;">
									<tr>
										<td style="font-weight:bold;">TOTAL NILAI</td>
										<td>:</td>
										<td><?php echo $TOTALNILAI;?></td>
									</tr>
									<tr>
										<td></td>
										<td></td>
										<td style="padding-left:550px;">
											<table style="font-size:8px;">
												<tr>
													<td style="text-align:center; font-style:italic;">ttd</td>
												</tr>
												<tr>
													<td  style="text-align:center; text-decoration:underline;">(.............................)</td>
												</tr>
												<tr>
													<td style="text-align:center;">Penilai</td>
												</tr>
												<tr>
													<td>Tanggal &nbsp;&nbsp;&nbsp;<?php echo $now;?></td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>-->
					<br/>
					<!--<table style="border:solid 1px #000;">
						<tr>
							<td>
								<table style="font-size:10px;">
										<tr>
											<td style="font-weight:bold;">Pendapat Yang Dinilai *)</td>
										</tr>
										<tr>
											<td>
												<ol>
													<li>Menerima hasil penilaian</li>
													<li>Keberatan, dengan alasan..........................................................</li>
												</ol>
											</td>
										</tr>
										<tr>
											<td style="padding-left:620px; padding-top:30px;">
												<table style="font-size:8px;">
													<tr>
														<td style="text-align:center;"><i>ttd</i></td>
													</tr>
													<tr>
														<td  style="text-align:center; text-decoration:underline;">(.............................)</td>
													</tr>
													<tr>
														<td style="text-align:center;">Penilai</td>
													</tr>
													<tr>
														<td>Tanggal &nbsp;&nbsp;&nbsp;<?php echo $now;?></td>
													</tr>
												</table>
											</td>
										</tr>
								</table>
								</td>
						</tr>
					</table>-->
					
					<br/>
				
					<!--<table  style="border:solid 1px #000;">
						<tr>
							<td>
							<table style="font-size:10px;">
									<tr>
										<td style="font-weight:bold;">Tanggapan penilai atas keberatan (apabila ada)</td>
									</tr>
									
									<tr>
										<td style="padding-left:620px; padding-top:30px;">
											<table style="font-size:8px;">
												<tr>
													<td style="text-align:center; font-style:italic;">ttd</td>
												</tr>
												<tr>
													<td  style="text-align:center; text-decoration:underline;">(.............................)</td>
												</tr>
												<tr>
													<td style="text-align:center;">Penilai</td>
												</tr>
												<tr>
													<td>Tanggal &nbsp;&nbsp;&nbsp;<?php echo $now;?></td>
												</tr>
											</table>
										</td>
									</tr>
							</table>
							</td>
						</tr>
					</table>-->
					
					<br/>
					
					<!--<table  style="border:solid 1px #000;">
						<tr>
							<td>
							<table style="font-size:10px;">
									<tr>
										<td style="font-weight:bold;">Keputusan Atasan Penilai</td>
									</tr>
									
									<tr>
										<td style="padding-left:620px; padding-top:30px;">
											<table style="font-size:8px;">
												<tr>
													<td style="text-align:center; font-style:italic;">ttd</td>
												</tr>
												<tr>
													<td  style="text-align:center; text-decoration:underline;">(.............................)</td>
												</tr>
												<tr>
													<td style="text-align:center;">Penilai</td>
												</tr>
												<tr>
													<td>Tanggal &nbsp;&nbsp;&nbsp;<?php echo $now;?></td>
												</tr>
											</table>
										</td>
									</tr>
							</table>
							</td>
						</tr>
					</table>-->	
					<br/>
					<!--<table style="border:solid 1px #000;">
						<tr>
							<td>
							<table style="font-size:10px;">
									<tr>
										<td style="font-weight:bold;">Rekomendasi Peningkatan Kompetensi Karyawan ybs.</td>
									</tr>
									
									<tr>
										<td style="padding-left:620px; padding-top:30px;">
											<table style="font-size:8px;">
												<tr>
													<td style="text-align:center; font-style:italic;">ttd</td>
												</tr>
												<tr>
													<td  style="text-align:center; text-decoration:underline;">(.............................)</td>
												</tr>
												<tr>
													<td style="text-align:center;">Penilai</td>
												</tr>
												<tr>
													<td>Tanggal &nbsp;&nbsp;&nbsp;<?php echo $now;?></td>
												</tr>
											</table>
										</td>
									</tr>
							</table>
							</td>
						</tr>
					</table>-->
					
					<!--<div style="width:5px; height:250px;"></div>-->
					
				<!--</div>
				<div style="position:absolute; top:145px; left:-11px;"><b>1.</b></div>
				<div style="position:absolute; top:410px; left:-11px;"><b>2.</b></div>
				<div style="position:absolute; top:578px; left:-11px;"><b>3.</b></div>
				<div style="position:absolute; top:693px; left:-11px;"><b>4.</b></div>
				<div style="position:absolute; top:809px; left:-11px;"><b>5.</b></div>-->
				<page></page>
			<?php
			//}
		}
	}
//@unlink($temp); 
?>