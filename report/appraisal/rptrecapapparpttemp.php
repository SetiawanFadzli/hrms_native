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
		
		// while ($r=sql_fetch_array($sql)){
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
							<td style="padding-left:130px; padding-right:130px; border:solid 1px #000; font-size:12px;">
								<h5>REKAP PENILAIAN KINERJA KARYAWAN (PERFORMANCE APPRAISAL)</h5>
							</td>
						</tr>
					</table>
					
					<table cellpadding="0" cellspacing="0" style="font-size:12px;">
						<tr>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:60; padding-right:69;">No. Dok : SDM/QHSEEN/FOR/PSM/13-04</td>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; padding-left:60; padding-right:53;">
								No. Revisi : 01
							</td>
							<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; padding-left:8; padding-right:9;">
								Tgl.Berlaku : 01 November 2016
							</td>
						</tr>
					</table>
					
					<br/>
					
					<table border="1">
						<tr>
							
								<td style="font-size:10px; text-align:center; font-weight:bold;">No</td>
								<td style="font-size:10px; text-align:center; font-weight:bold;">Nama</td>
								<td style="font-size:10px; text-align:center; font-weight:bold;">Jabatan</td>
								<td style="font-size:10px; text-align:center; font-weight:bold;">
									<table >
										<Tr>
											<Td style="width:150px; text-align:center;">Penilai</td>
											<td style="width:90px; text-align:center;">Nilai</td>
											<td style="width:60px; text-align:center;">Keterangan</td>
											
										</tr>
									</table>
								</td>
								<Td colspan="2">Rata-rata</td>
							
						</tr>
						<?php
							// $query="SELECT DISTINCT(`empid`),`aprid`,`username`,`evaluator`, (select `aprid` from `tbapredita` where `aprid`=`tbapr_quisa`.`aprid`) FROM `tbapr_quisa`";
							$query="SELECT DISTINCT(`empid`) FROM `tbapr_quisa`";
	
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
							
							$Q=sql_query($query);
							$no_infa=0;
							
							$s_type="select * from `tbaprtypea`";
							$q_type=sql_query($s_type);
							
							while($d_type=sql_fetch_array($q_type)){
								$n++;
								$arrtype[$n]=array("type_nama"=>$d_type['type_name'],"type_id"=>$d_type['type_id'],"aveValue"=>$d_type['aveValue']);
							}
							
							while($D=sql_fetch_array($Q)){
								$no_infa++;
								$empid=$D['empid'];
								$S_infa="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
								$Q_infa=sql_query($S_infa);
								$D_infa=sql_fetch_array($Q_infa);
								$NAME=$D_infa['firstname']." ".$D_infa['midname']." ".$D_infa['lastname'];
								list($POSTID,$POSTNAME)=explode(",",$D_infa['positionid']);
						?>
						<tr>
							<td style="font-size:10px; text-align:center; font-weight:bold;"><?php echo $no_infa;?></td>
							<td style="font-size:10px; text-align:center; font-weight:bold;"><?php echo $NAME;?></td>
							<td style="font-size:10px; text-align:center; font-weight:bold;"><?php echo $POSTNAME;?></td>
							<td style="font-size:10px; text-align:center; font-weight:bold;">
								<table border="1">
									<?php
										$query_eva="SELECT DISTINCT(`evaluator`),`aprid` FROM `tbapr_quisa`";
										$WHERE="";
							
										if($WHERE<>''){
											$WHERE.=" AND ";
										}else{
											$WHERE.=" WHERE ";
										}
										
										$WHERE.="(`tbapr_quisa`.`assessmentdate` BETWEEN '$startdate' and '$enddate')";
										
										if((strtolower($username)=="everyone") || ($empid<>"")){
											if($WHERE<>''){
												$WHERE.=" AND ";
											}
											$WHERE.="(`tbapr_quisa`.`empid`='$empid')";
										}

										$query_eva.=$WHERE;
										$Q_eva=sql_query($query_eva);
										$GRAND_TOTAL_NILAI=0;
										$JUMLAH_EVALUATOR=0;
										while($D_eva=sql_fetch_array($Q_eva)){
											$JUMLAH_EVALUATOR++;
											$TOTALNILAI=0;
											$empid_eva=$D_eva['evaluator'];
											$pritid=$D_eva['aprid'];
											$S_master_eva="SELECT * FROM `tbempinfa` WHERE `empid`='$empid_eva'";
											$Q_master_eva=sql_query($S_master_eva);
											$D_master_eva=sql_fetch_array($Q_master_eva);
											
											for($a=2;$a<=count($arrtype);$a++){
												$ttlResult=0;
												$qid=$arrtype[$a]['type_id'];
												$s2="select DISTINCT(`quest_name`),`idquis` from `tbaprquisa` WHERE `quest_type`='$qid'";
												
												$q2=sql_query($s2);
												$no=0;
												$ttlQuest=0;
												while($d2=sql_fetch_array($q2)){
													$ttlQuest++;
													
													$idquis=$d2['idquis'];
													$a_empid=$empid;
													$s3="select `score`,`evaluator`,`username`,`empid` from `tbapr_quisa` where evaluator='$empid_eva' and `aprid`='$pritid' and `numberapr`='$idquis' and `empid`='$a_empid'";
													
													$q3=sql_query($s3);//Shiroi
													$score=0;
													$countQuest=0;
													while($d3=sql_fetch_array($q3)){
														$score+=$d3['score'];
														$countQuest++;
													}
													
													
													
													$result = $score / $countQuest;
													// echo $result;
													$result = substr($result,0,4);
													
													$ttlResult+=$result;
												}
												
												
												
												$ttlResult = $ttlResult / $ttlQuest;
												
												$ttlResult = substr($ttlResult,0,4);
												$aveValue[$qid]=$ttlResult * $arrtype[$a]['aveValue'];
												// echo $aveValue[$qid]."<br/>";
											}
											
											for($a=2;$a<=count($arrtype);$a++){
												
												$TOTALNILAI+=$aveValue[$arrtype[$a]['type_id']];
											}
											
									?>
									<tr>
										<td style="width:150px; text-align:center; text-align:left;"><?php echo $D_master_eva['firstname']." ".$D_master_eva['midname']." ".$D_master_eva['lastname'];?></td>
										<td style="width:90px; text-align:center; font-size:10px; font-weight:bold;"><?php echo $TOTALNILAI;?></td>
										<td style="width:70px; text-align:center;">
											<?PHP 
												if($TOTALNILAI>=8.5){
													echo "A";
												}elseif($TOTALNILAI>=7.5){
													echo "B";
												}elseif($TOTALNILAI>=6.5){
													echo "C";
												}elseif($TOTALNILAI>=5.6){
													echo "D";
												}else{
													echo "E";
												}
											?>
										</td>
									</tr>
										
									<?php
										$GRAND_TOTAL_NILAI+=$TOTALNILAI;
										}
									?>
									
										
									
								</table>
							</td>
							<TD style="text-align:center">
								<?PHP 
									$NILAI_RATA=SUBSTR($GRAND_TOTAL_NILAI / $JUMLAH_EVALUATOR,0,4);
									
									ECHO $NILAI_RATA;
								?>
							</TD>
							<TD style="text-align:center">
								<?PHP 
									if($NILAI_RATA>=8.5){
										echo "A";
									}elseif($NILAI_RATA>=7.5){
										echo "B";
									}elseif($NILAI_RATA>=6.5){
										echo "C";
									}elseif($NILAI_RATA>=5.6){
										echo "D";
									}else{
										echo "E";
									}
								?>
							</TD>
							
							
							
						</tr>
						<?php
							}
						?>
						
						
						
					</table>
					<br/>
					
					
				<page></page>
			<?php
			//}
		// }
	}
//@unlink($temp); 
?>