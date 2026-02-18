<?php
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
	
	//Array Month
	$arr_month=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	//================================================================================================================================================
	
	//Array Employee
	$s="select * from `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arempid[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"positionid"=>$d['positionid'],"divisionid"=>$d['divisionid']);
	}
	//================================================================================================================================================
	
	//Array Competency
	$s="SELECT * FROM `tbaprcompa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arrcompa[$d['idcomp']][$d['numberquest']]=array("askdesc"=>$d['askdesc'],"choiceA"=>$d['choicea'],"choiceB"=>$d['choiceb'],"choiceC"=>$d['choicec'],"choiceD"=>$d['choiced'],"choiceE"=>$d['choicee']);
	}
	//================================================================================================================================================
	
	$query="SELECT DISTINCT(`aprid`),`empid` FROM `tbapr_quisacomp`";
	
	
	
	if($_GET['empid']<>""){
		if($WHERE<>''){
			$WHERE.=" AND ";
		}else{
			$WHERE.=" WHERE ";
		}
		$mpid=$_GET['empid'];
		$WHERE.="(`tbapr_quisacomp`.`empid`='$mpid')";
	}
	
	if($WHERE<>''){
		$WHERE.=" AND ";
	}else{
		$WHERE.=" WHERE ";
	}
	
	$WHERE.=" (`tbapr_quisacomp`.`assessmentdate` BETWEEN '$startdate' and '$enddate')";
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
		$tcount=0;
		$tEmpid="";
		
		while ($r=sql_fetch_array($sql)){
			$pritid=$r['aprid'];
			
			if($n != 0) echo "<div style=\"page-break-after: always;\"></div> <!-- Akhir page -->";
		
			$n++;
			
			$empid=$r['empid'];
			$compId=$r['aprid'];
			$evaluator=$r['evaluator'];
			
			$s="SELECT * FROM `tbaprcomplista` WHERE `idcomp`='$compId'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$compName=$d['namecomp'];
			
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
					<td style="border-left:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; padding-left:55; padding-right:52;">
						<?php
							$now_month=ceil(date("m"));
							$now_date=date("d");
							$now_year=date("Y");
						?>
						Tgl.Berlaku : <?php echo $now_date;?> <?php echo $arr_month[$now_month];?> <?php echo $now_year;?>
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
				<tr>
					<td style="font-weight:bold;">Competency ID</td>
					<td style="font-weight:bold;">:</td>
					<td style="font-weight:bold;"><?php echo $compId;?></td>
				</tr>
				<tr>
					<td style="font-weight:bold;">Competency Name</td>
					<td style="font-weight:bold;">:</td>
					<td style="font-weight:bold;"><?php echo $compName;?></td>
				</tr>
			</table>
			<br/>
			<?php
				$s="SELECT * FROM `tbapr_quisacomp` WHERE `empid`='$empid' AND `aprid`='$compId' ORDER BY `evaluator` ASC";
				$q=sql_query($s);
				$n=1;
				$averindex=0;
				$totave=0;
				$arraver=array();
				
				while($d=sql_fetch_array($q)){
					$aprid=$d['aprid'];
					$numbapr=$d['numberapr'];
					$question=$arrcompa[$aprid][$numbapr]['askdesc'];
					$answer=$arrcompa[$aprid][$numbapr]['choice'.$d['indicatorapr']];
					$score = $d['score'];
					$evaluator=$d['evaluator'];
					
					if($tempEvaluator<>$evaluator){
						echo "<br/>";
					}
			?>
					<table cellpadding="0" cellspacing="0" style="font-size:9px;">
						<?php
							if($tEmpid<>$empid){
								$tempEvaluator="";
							}
							
							if($tempEvaluator<>$evaluator){
								$n=1;
								$ave=0;
								$tes="A";
								
								if(strtolower($evaluator)<>"admin"){
									$firstname=$arempid[$evaluator]["firstname"];
									$midname=$arempid[$evaluator]["midname"];
									$lastname=$arempid[$evaluator]["lastname"];
									$name = $firstname ." ".$midname ." ". $lastname;
									$empidAppraiser = $evaluator;
									
									list($positionid,$position) = explode(",",$arempid[$evaluator]["positionid"]);
									list($divisionid,$division) = explode(",",$arempid[$evaluator]["divisionid"]);
								}else{
									$name=$evaluator;
									$empidAppraiser = " - ";
									$position =  " - ";
									$division = " - ";
								}
						?>
								<tr>
									<td colspan="5" style="font-size:9px; height:10px; border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; padding-left:5px;">
										Appraiser : <?php echo $name;?>
									</td>
								</tr>
								<tr>
									<td colspan="5" style="font-size:9px; height:10px; border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; padding-left:5px;">
										Empid : <?php echo $empidAppraiser;?>
									</td>
								</tr>
								<tr>
									 <td colspan="5" style="font-size:9px; height:10px; border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; padding-left:5px;">
										Position : <?php echo $position; ?>
									</td>
								</tr>
								<tr>
									<td colspan="5" style="font-size:9px; height:10px; border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; padding-left:5px;">
										Division : <?php echo $division;?>
									</td>
								</tr>
						<?php
							$tEmpid=$empid;	
							}	
						?>
						<tr>
							<td width="20" rowspan="2" style="border-left:solid 1px #000; border-right:solid 1px #000; border-top:solid 1px #000; border-bottom:solid 1px #000; text-align:center;">
								<?php echo $n;?>
							</td>
							<td style="font-weight:bold; border-top:solid 1px #000; padding-left:5px;">Q</td>
							<td style="border-top:solid 1px #000;">:</td>
							<td style="border-top:solid 1px #000;" width="620">
								<?php echo $question;?>
							</td>
							<td width="50" style="border-top:solid 1px #000; border-bottom:solid 1px #000; border-right:solid 1px #000; border-left:solid 1px #000; text-align:center;" rowspan="2">
								<?php echo $score;?>
							</td>
						</tr>
						<tr>
							<td style="font-weight:bold; border-bottom:solid 1px #000; padding-left:5px;">A</td>
							<td style="border-bottom:solid 1px #000;">:</td>
							<td style="border-bottom:solid 1px #000; ">
								<?php echo $answer;?>
							</td>
						</tr>
						<?php
						$ave+=$score;	
						
						if($n==count($arrcompa[$aprid])){
							$rcount=count($arrcompa[$aprid]);
							$aver=floor($ave / $rcount);
							$totave+=floor($aver);
							$averindex++;
						?>
								<tr>
									<td colspan="4" style="border-left:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000; text-align:center;">Average</td>
									<td style="border-right:solid 1px #000; border-bottom:solid 1px #000; text-align:center;">
										<?php echo $aver;?>
									</td>
								</tr>
							<?php
						}
						?>
					</table>
				<?php
					$n++;
					$tempEvaluator=$evaluator;
				}	
				?>
					<br/>
				<?php
					$totave=round($totave / $averindex,2);
					$tcount++;
				?>
					<table cellpadding="0" cellspacing="0">
						<tr>
							<td style="border-left:solid 1px #000; border-top:solid 1px #000; border-bottom:solid 1px #000; padding:15px;">AVERAGE TOTAL : </td>
							<td style="border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000; padding:15px;">
								<?php echo $totave;?>
							</td>
						</tr>
					</table>
				<?php
					if($tcount>=1){
				?>
						<page></page>
				<?php
					}
		}
	}
	
//Last Edited 2015 May 27
//By Shiroi Qiliq
//Custom EMI
?>