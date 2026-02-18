<?php
	//require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	set_time_limit(3600);
	$myFile =	"syshrms.dat";
	$fh 	=	@fopen($myFile, 'r');
	$data 	=	@explode("^=^", @fread($fh, @filesize($myFile)));
	@
	fclose($fh);
	
	$myurls			=	explode("/", $_SERVER["PHP_SELF"]);
	$uris			=	explode("?", $myurls[count($myurls) - 1]);
	$uri			=	$uris[0];
	$server			=	$data[0];
	$user			=	$data[1];
	$pass			=	$data[2];
	$DBTYPE			=	$data[3];
	$DB				=	$data[4];
	$koneksi		=	sql_connect($server, $user, $pass);
	$pilih_db		=	sql_select_db($DB, $koneksi);
	$username		=	getMyCookies('keico_username');
	
	if($username == "everyone"){
		$usernmae_empid	=	getMyCookies("keico_empid");
	}else{
		$usernmae_empid	=	$_GET["empid"];
	}
	
	$now			=	date("Y-m-d");
	$norequest		=	str_replace("*", "", $_POST["norequest"]);
	$empid			=	str_replace("*", "", $_GET["empid"]);
	$companyid		=	$_POST["companyid"];
	$divisionid		=	$_POST["divisionid"];
	$deptid			=	$_POST["deptid"];
	$titleid		=	$_POST["titleid"];
	
	$empid			=	getMyCookies("empidpay");
	$divisionid		=	getMyCookies("divisionidpay");
	$deptid			=	getMyCookies("deptidpay");
	$titleid		=	getMyCookies("titleidpay");
	$startdate		=	getMyCookies("datepickerpay");
	$enddate=getMyCookies("datepickerpay2");
	$companyid=getMyCookies("companyidpay");
	
	$s_type="select * from `tbaprtypea`";
	$q_type=sql_query($s_type);
	
	while($d_type=sql_fetch_array($q_type)){
		$n++;
		$arrtype[$n]=array("type_nama"=>$d_type['type_name'],"type_id"=>$d_type['type_id'],"aveValue"=>$d_type['aveValue']);
	}
	
	/*$s_eval="select `score`,`evaluator`,`username`,`empid` from `tbapr_quisa`";// where evaluator='$evaluator' and `aprid`='$pritid' and `numberapr`='$idquis' and `empid`='$a_empid'";
	$q_eval=sql_query($s_eval);
	while($d_eval=sql_fetch_array($q_eval)){//score
		$n++;
		$arreval[$d_eval['evaluator']][$d_eval['aprid']][$d_eval['numberapr']][$d_eval['empid']]=array("score"=>$d_eval['score'],"empid"=>$d_eval['empid'],"username"=>$d_eval['username']);
	}*/
	
	$s="select * from `tbempinfa`";
	$q=sql_query($s);
	
	while($d=sql_fetch_array($q)){
		$arempid[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"positionid"=>$d['positionid'],"divisionid"=>$d['divisionid']);
	}
	
	
	 $query="SELECT DISTINCT(`empid`),`aprid`,`username`,`evaluator`, (select `aprid` from `tbapredita` where `aprid`=`tbapr_quisa`.`aprid`) FROM `tbapr_quisa`";
	
	$WHERE="";
	
	if($WHERE<>''){
		$WHERE.=" AND ";
	}else{
		$WHERE.=" WHERE ";
	}
	
	$WHERE.="(`tbapr_quisa`.`assessmentdate` BETWEEN '$startdate' and '$enddate')";
	
	if((strtolower($username)=="everyone") || ($usernmae_empid<>"")){
		if($WHERE<>''){
			$WHERE.=" AND ";
		}
		$WHERE.="(`tbapr_quisa`.`empid`='$usernmae_empid')";
	}

	$query.=$WHERE;
	
	// echo $query;
	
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
			
			$empid=$r['empid'];//
			$evaluator=$r['evaluator'];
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
			
				?>	
				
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
							<?php
							for($a=1;$a<=count($arrtype);$a++){
							?>
								<td style="font-size:10px; text-align:center; font-weight:bold;" colspan="2"><?php echo $arrtype[$a]['type_nama'];?></td>
							<?php
							}
							?>
						</tr>
						<tr>
							<?php
								for($a=1;$a<=count($arrtype);$a++){
							?>
									<td style="font-size:10px; padding-left:40px; padding-right:40px; text-align:center; font-weight:bold;">Uraian</td>
									<td style="font-size:10px;  padding-left:10px; padding-right:10px; font-weight:bold;">Nilai</td>
							<?php
								}
							?>
						</tr>
						<tr>
							<?php
								for($a=1;$a<=count($arrtype);$a++){
									$ttlResult=0;
									$qid=$arrtype[$a]['type_id'];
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
													$a_empid=$r['empid'];
													
													$s3="select `score`,`evaluator`,`username`,`empid` from `tbapr_quisa` where evaluator='$evaluator' and `aprid`='$pritid' and `numberapr`='$idquis' and `empid`='$a_empid'";
													$q3=sql_query($s3);//Shiroi
													$score=0;
													$countQuest=0;
													
													while($d3=sql_fetch_array($q3)){
														$score+=$d3['score'];
														$countQuest++;
														$DISPLAY_EVALUATOR=$d3['empid'];
														$p_username=$d3['username'];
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
												$aveValue[$qid]=$ttlResult * $arrtype[$a]['aveValue'];
											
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
								$noc=0;
								$TOTALNILAI=0;
								// while($d=sql_fetch_array($q)){
								for($a=1;$a<=count($arrtype);$a++){
									$noc++;
							?>
									<td>
										<table style="font-size:10px;">
											<tr>
												<td style="font-weight:bold;">Nilai <?php echo $arrtype[$a]['type_nama'];?></td>
											</tr>
											<tr>
												<td style="font-style:italic;">(Nilai rata-rata * <?php echo  $arrtype[$a]['aveValue'];?>)</td>
											</tr>
										</table>
									</td>
									<td>
										<table style="font-size:10px;">
											<tr>
												<td style="text-align:center;"><?php echo $aveValue[$arrtype[$a]['type_id']];?></td>
											</tr>
										</table>
									</td>
									
							<?php
								$TOTALNILAI+=$aveValue[$arrtype[$a]['type_id']];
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
												<?php
												$b_evaluator=$r['evaluator'];
												$a_username=$r['username'];
												$c_empid	=	$r['empid'];
												if(strtolower($a_username)=="everyone"){
													$s="SELECT * FROM `tbempinfa` WHERE `empid`='$b_evaluator'";
													$q=sql_query($s);
													$d=sql_fetch_array($q);
													$DISPLAY_NAME=$d['firstname']." ".$d['midname']." ".$d['lastname'];
													
													$s2="SELECT * FROM `tbempinfa` WHERE `empid`='$c_empid'";
													$q2=sql_query($s2);
													$d2=sql_fetch_array($q2);
													$DISPLAY_NAME2=$d2['firstname']." ".$d2['midname']." ".$d2['lastname'];
												}else{
													$DISPLAY_NAME="";
												}
												?>
												<tr>
													<td style="text-align:center;"><?php echo $DISPLAY_NAME;?></td>
												</tr>
												<tr>
													<td style="text-align:center;"></td>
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
					</table>
					<br/>
					
					<table style="border:solid 1px #000;">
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
														<td style="text-align:center;"><?php echo $DISPLAY_NAME2;?></td>
													</tr>
													<tr>
														<td style="text-align:center;"></td>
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
					</table>
					
					<br/>
				
					<table  style="border:solid 1px #000;">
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
													<td style="text-align:center;"><?php echo $DISPLAY_NAME;?></td>
												</tr>
												<tr>
													<td style="text-align:center;"></td>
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
					</table>
					
					<br/>
					
					<table  style="border:solid 1px #000;">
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
													<td style="text-align:center;"></td>
												</tr>
												<tr>
													<td style="text-align:center;"></td>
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
					</table>	
					<br/>
					<table style="border:solid 1px #000;">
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
													<td style="text-align:center;"><?php echo $DISPLAY_NAME;?></td>
												</tr>
												<tr>
													<td style="text-align:center;"></td>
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
					</table>
					
				<page></page>
			<?php
			//}
		}
	}
//@unlink($temp); 
?>