<?php

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_terbilang.php";
	include "function_file/function_history.php";
	
	getSystem();
	
	global $label; global $field;
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistsalarya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Salary Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php"); exit;}  	
	
	$empid = getMyCookies("empidcookies");
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
			  </script>";
		exit;
	}

	$query="select * from `tbsecusernamea` where `username`='$keico_username'";		
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	if($r){
		$vslry=$r['viewsalary'];
	}else{
		$vslry="u";
	}
	
	$t=date("Y") - 3;
	$s="select * from `tbempprssalarya` where ";
	
	for($i=1; $i <= 5; $i++){
		$t++;
		$WHERE="empid='$empid' AND LEFT(`date`, 4)='$t' ORDER BY `date` DESC";
		$q=sql_query($s.$WHERE);
		$d=sql_fetch_array($q);
		$samount[$t]=floatval(decrypt($d['salarynew']));
		$sdtreal[$t]=$d['date'];		
		$sdtnum[$t]=sql_num_rows($q);
		
		if($sdtreal[$t] == "" || $sdtreal[$t] == "0000-00-00"){
			if($t==substr(date("Y"), 0, 4)) 
				$sdtreal[$t]=date("Y-m-d");
			else
				$sdtreal[$t]=$t . "-01-01";
		}
	}

	$s="select * from `tbtempsalary` where username='$empid' and status='0'";
	$q=sql_query($s);
	$c=sql_num_rows($q);
	$d=sql_fetch_array($q);
	if($c > 0){
		$g=substr($d['date'],0,4);
		
		$samount[$g];
	}

	if ($_POST['save'] || strtolower($_GET["action"]) == "change"){
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$salary=$_POST['salary'];
		$taxid=$_POST['taxid'];
		$jamsostek=$_POST['jamsostek'];
		$maritalcid=$_POST['maritalcid'];
		$paygrpid=$_POST['paygrpid'];
		$astekcalc=$_POST['astekcalc'];
		$taxmethodid=$_POST['taxmethodid'];
		$otid=$_POST['otid'];
		$transportid=$_POST['transportid'];
		$mealid=$_POST['mealid'];
		$attdid=$_POST['attdid'];
		$vehicle=$_POST['vehicle'];
		$leaveDateallw=$_POST['leaveDateallw'];
		$job=$_POST['job'];
		$commun=$_POST['commun'];
		$houseallw=$_POST['houseallw'];
		
		if($_POST['mealdt'][1]<>""){
			$_POST['mealdt'][1]=date("Y-m-d",strtotime($_POST['mealdt'][1]));
		}
		
		if($_POST['mealdt'][2]<>""){
			$_POST['mealdt'][2]=date("Y-m-d",strtotime($_POST['mealdt'][2]));
		}
		
		if($_POST['mealdt'][3]<>""){
			$_POST['mealdt'][3]=date("Y-m-d",strtotime($_POST['mealdt'][3]));
		}
		
		if($_POST['mealdt'][4]<>""){
			$_POST['mealdt'][4]=date("Y-m-d",strtotime($_POST['mealdt'][4]));
		}
		
		if($_POST['mealdt'][5]<>""){
			$_POST['mealdt'][5]=date("Y-m-d",strtotime($_POST['mealdt'][5]));
		}
		
		if($_POST['transdt'][1]<>""){
			$_POST['transdt'][1]=date("Y-m-d",strtotime($_POST['transdt'][1]));
		}
		
		if($_POST['transdt'][2]<>""){
			$_POST['transdt'][2]=date("Y-m-d",strtotime($_POST['transdt'][2]));
		}
		
		if($_POST['transdt'][3]<>""){
			$_POST['transdt'][3]=date("Y-m-d",strtotime($_POST['transdt'][3]));
		}
		
		if($_POST['transdt'][4]<>""){
			$_POST['transdt'][4]=date("Y-m-d",strtotime($_POST['transdt'][4]));
		}
		
		if($_POST['transdt'][5]<>""){
			$_POST['transdt'][5]=date("Y-m-d",strtotime($_POST['transdt'][5]));
		}
		
		$mealdeducts[1]=array("meal" => $_POST['lunchid'][1], "periode" => $_POST['mealdt'][1]);
		$mealdeducts[2]=array("meal" => $_POST['lunchid'][2], "periode" => $_POST['mealdt'][2]);
		$mealdeducts[3]=array("meal" => $_POST['lunchid'][3], "periode" => $_POST['mealdt'][3]);
		$mealdeducts[4]=array("meal" => $_POST['lunchid'][4], "periode" => $_POST['mealdt'][4]);
		$mealdeducts[5]=array("meal" => $_POST['lunchid'][5], "periode" => $_POST['mealdt'][5]);
		$transdeducts[1]=array("trans" => $_POST['transid'][1], "periode" => $_POST['transdt'][1]);
		$transdeducts[2]=array("trans" => $_POST['transid'][2], "periode" => $_POST['transdt'][2]);
		$transdeducts[3]=array("trans" => $_POST['transid'][3], "periode" => $_POST['transdt'][3]);
		$transdeducts[4]=array("trans" => $_POST['transid'][4], "periode" => $_POST['transdt'][4]);
		$transdeducts[5]=array("trans" => $_POST['transid'][5], "periode" => $_POST['transdt'][5]);
		$ovrautoid=$_POST['ovrautoid'];
		$currid=$_POST['currid'];
		$paythrid=$_POST['paythrid'];
		$paybonusid=$_POST['paybonusid'];
		$paymedicalid=$_POST['paymedicalid'];
		$payhostpitalid=$_POST['payhostpitalid'];
		$payloanid=$_POST['payloanid'];
		$bankid=$_POST['bankid'];
		$accnumber=$_POST['accnumber'];
		$bank2id=$_POST['bank2id'];
		$accnumber2=$_POST['accnumber2'];
		$bank3id=$_POST['bank3id'];
		$accnumber3=$_POST['accnumber3'];
		$accname=$_POST['accname'];
		$salrypertrans=floatval($_POST['salrypertrans']);
		$accname2=$_POST['accname2'];
		$salrypertrans2=floatval($_POST['salrypertrans2']);
		$accname3=$_POST['accname3'];
		$salrypertrans3=floatval($_POST['salrypertrans3']);
		$insurance=$_POST['insurance'];
		$insurance2=$_POST['insurance2'];
		$insurance3=$_POST['insurance3'];
		$insuranceid=$_POST['insuranceid'];
		$insurance2id=$_POST['insurance2id'];
		$insurance3id=$_POST['insurance3id'];
		$typepayment=$_POST['typepayment'];
		if($_POST['datepicker']<>""){
			$datepicker=date("Y-m-d",strtotime($_POST['datepicker']));
		}else{
			$datepicker=$_POST['datepicker'];
		}
		$empgrade=$_POST['gradeid'];
		$typesalary=$_POST['typesalary'];
		$countdatesalary=count($_POST['sdate']);
		$countdate=count($_POST['tdate']);
		$attallow = $_POST['attallow'];
		$service = $_POST['service'];
		$additional = $_POST['additional'];
		$bpjs=$_POST['bpjs'];
		// $datepicker2=$_POST['datepicker2'];
		if($_POST['datepicker2']<>""){
			$datepicker2=date("Y-m-d",strtotime($_POST['datepicker2']));
		}else{
			$datepicker2=$_POST['datepicker2'];
		}
		$SlipNotDisplayed=$_POST['SlipNotDisplayed'];
		$bigleaveDateallw=$_POST['bigleaveDateallw'];
		$bigleavecount=$_POST['bigleavecount'];
		$bankplace1=$_POST['bankplace1'];
		$bankplace2=$_POST['bankplace2'];
		$bankplace3=$_POST['bankplace3'];
		
		
		$rere=0;
		
		for($cds=1;$cds<=$countdatesalary;$cds++){
			$datesalary[$cds]=$_POST['sdate'][$cds];
			$amountsalary[$cds]=str_replace(",","",$_POST['samount'][$cds]);
			if($amountsalary[$cds]<>""){
				$rere++;
			}
		}
		$countdatesalary= $rere;
		
		for($cdsa=1;$cdsa<=$countdate;$cdsa++){
			$tdate[$cdsa]=$_POST['tdate'][$cdsa];
			$tstatus[$cdsa]=$_POST['tstatus'][$cdsa];
		}
		
		if(strtolower($_GET["action"]) == "change"){		
			$samount[getMyCookies("year")]=getMyCookies("salary");
		}
		
		//getDataFromPayroll($paygrpid,$empid);
		if ($_POST['save']) save();
	}else{		
  		$query="select * from `tbempinfa` where `empid`='$empid'";
  		$mysql=sql_query($query);
  		$r=sql_fetch_array($mysql);
	  	$name=$r['firstname'];
	  	$name.=(empty($r['midname']))?"":" ".$r['midname'];
	  	$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
	  	$salary=(empty($r['salary']))?"":" ".$r['salary'];
	  	$salary=@number_format(floatval(decrypt($salary)), 0, '.', ',');
		$taxid=$r['taxid'];
		$jamsostek=$r['jamsostek'];
		$maritalcid=$r['maritalcid'];
		$paygrpid=$r['paygrpid'];
		$astekcalc=$r['astekcalc'];
		$taxmethodid=$r['taxmethodid'];
		$otid=$r['otid'];
		$transportid=$r['transportid'];
		$mealid=$r['mealid'];
		$attdid=$r['attdid'];
		$vehicle=number_format(floatval(decrypt($r['tunjangankomunikasi'])), 0, ".", ",");
		$leaveDateallw=$r['leaveDateallw'];
		$job=$r['tunjangan_jabatan'];//number_format(floatval(decrypt($r['tunjangan_jabatan'])), 0, ".", ",");
		$commun=number_format(floatval(decrypt($r['tunjangan_komunikasi'])), 0, ".", ",");
		$houseallw=number_format(floatval(decrypt($r['tunjanganrumah'])), 0, ".", ",");
		$lunchid=$r['lunchid'];
		$transid=$r['transid'];
		$ovrautoid=$r['ovrautoid'];
		$currid=$r['currid'];
		$paythrid=$r['paythrid'];
		$paybonusid=$r['paybonusid'];
		$paymedicalid=$r['paymedicalid'];
		$payhostpitalid=$r['payhostpitalid'];
		$payloanid=$r['payloanid'];
		$bankid=$r['bankid'];
		$accnumber=$r['accnumber'];
		$bank2id=$r['bank2id'];
		$accnumber2=$r['accnumber2'];
		$bank3id=$r['bank3id'];
		$accnumber3=$r['accnumber3'];
		$accname=$r['accname'];
		$salrypertrans=$r['salrypertrans'];
		$accname2=$r['accname2'];
		$salrypertrans2=$r['salrypertrans2'];
		$accname3=$r['accname3'];
		$salrypertrans3=$r['salrypertrans3'];
		$insurance=$r['insurance'];
		$insurance2=$r['insurance2'];
		$insurance3=$r['insurance3'];
		$insuranceid=$r['insuranceid'];
		$insurance2id=$r['insurance2id'];
		$insurance3id=$r['insurance3id'];
		$typepayment=$r['typepayment'];
		$datepicker=$r['registerdate'];
		$empgrade=$r['empgrade'];
		$typesalary=$r['typesalary'];
		$attallow = $r['attendance_allw'];
		$service = $r['masakerja_allw'];
		$additional=$r['additional_allw'];
		$bpjs=$r['bpjs'];
		$datepicker2=$r['jobdateprocess'];
		$SlipNotDisplayed=$r['Slipnotdisplayed'];
		$bigleaveDateallw=$r['big_leave_allw'];
		$bigleavecount=$r['big_leave_calc'];
		
		$s="select * from `tbemptaxstatusa` where `empid`='$empid'";
		$q=sql_query($s);
		$y=0;
		
		while($d=sql_fetch_array($q)){
			$y++;
			$tstatus[$y]=$d['maritalcid'];
			$tdate[$y]=$d['datet'];
		}
		
		if(isset($_GET['slyselected'])){		
			$samount[getMyCookies("year")]=getMyCookies("salary");
			echo $samount[getMyCookies("year")]."<br />";
		}
	}
	
	$query="SELECT * FROM `tbsecdenyviewa` INNER JOIN `tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` ";
	$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$empid' AND `tbsecusernamea`.`username` = ";
	$query.="'$keico_username' AND `tbsecusernamea`.`viewsalary`='c'";
	
	
  	$mysql=sql_query($query);
	$data=sql_fetch_array($mysql);
  	$num=sql_num_rows($mysql);
	if(strtolower($vslry) == "c"){ 
	  if($num > 0){ 
		  if(($data['empid']==$empid) && strtolower($keico_username)<>"admin"){
			  $vslry="c"; 	
		  }else{
			  $vslry="u"; 
		  }
	  }else{
		  $vslry="c"; 
	  }
	}	
	
	if (strtolower(getMyCookies("keico_username"))=="everyone"){
		if ($empid==getMyCookies("keico_empid")){
			$vslry="c"; 	
			$ro="readonly";
		}
	}
	
	function getDataFromPayroll($groupname,$empid){		
		global $vslry; global $label; global $field; global $paygrpid;
		
		$n=0;
		$sql="select * from `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
		//echo $sql;
		$mys=sql_query($sql);
		while ($r=sql_fetch_array($mys)){
			if (strtolower($groupname)==strtolower($r['leveltrk'])){			
				for ($gf=1; $gf<=35; $gf++){
					if ($r['stmnt'.$gf]=='formslyemployee'){
						$n++;
						
						$desclvl=strtolower(str_replace(" ", "", $r['desc'.$gf]));
						$query="ALTER TABLE `tbempinfa` ADD `" . $desclvl . "` varchar(50) NULL";
						$query2="ALTER TABLE [dbo].[tbempinfa] ADD [" . $desclvl . "] varchar(50) NULL";
						sql_query($query, $query2);
						
						$query="ALTER TABLE `tbempinfa` ADD `" . $desclvl . "` varchar(50) NULL";
						$query2="ALTER TABLE [dbo].[tbempinfa] ADD [" . $desclvl . "] varchar(50) NULL";
						sql_query($query, $query2);
						
						//cari ketabel tbempinfa
						$sql="select * from `tbempinfa` where `empid`='$empid'";
						$chk=sql_query($sql);
						$data=sql_fetch_array($chk);						
						echo "<tr style=\"display:none\">
							<td height=\"27\" style=\"padding-top: 5px;\"><strong>".$r['desc'.$gf]."</strong></td>";
							
							if($_POST["save"]):
								$value=$_POST["field_". $desclvl];
							else:
								$value=decrypt($data[$desclvl]);
							endif;
							
							$values=explode(",", $value);
							$val="";
							for($i=0;$i<count($values);$i++){
								$val.=$values[$i];
							}
							
							$value=number_format(floatval($val), 0, ".", ",");
							
							if(strtolower($r['desc'.$gf]) == "pendidikan") $disable=" readonly"; else $disable="";
							
							if(strtolower($vslry)=='c'){
                           	 	echo "<td colspan=\"3\" style=\"padding-top: 5px; display:none\"><input name=\"field_{$desclvl}\" type=\"text\" id=\"field_{$desclvl}\" size=\"30\" maxlength=\"30\" value=\"{$value}\" onKeyPress=\"return CurrencyValue(event);\"{$disabled} /></td>";
							 }else{
								//echo "<input name='".$r['desc'.$gf]."' type='hidden' id='".$r['desc'.$gf]."' value='".$data_emp[$n]."'>";			
								$encsly1="";			
								for($i=1; $i <= strlen($r['desc'.$gf]); $i++){
									$encsly1.="*";
								}			
								
								echo "<td colspan=\"3\" style=\"padding-top: 5px;\"><input name=\"field_{$desclvl}\" type='text' value='$encsly1' style='background:#FFF; display:none' readonly></td>";
							}
						echo "</tr>";							
					}
				}
			}
		}
	}
	
	function save() {
		global $keico_username;global $now;global $empid;global $name;global $salary;global $taxid;global $jamsostek;global $maritalcid;
		global $paygrpid;global $astekcalc;global $taxmethodid;global $otid;global $lunchid;global $transid;global $ovrautoid;
		global $currid;global $paythrid;global $paybonusid;global $paymedicalid;global $payhostpitalid;global $payloanid;
		global $bankid;global $accnumber;global $bank2id;global $accnumber2;global $bank3id;global $accnumber3;global $accname;
		global $salrypertrans;global $accname2;global $salrypertrans2;global $accname3;global $salrypertrans3;global $insurance;
		global $insurance2;global $insurance3;global $insuranceid;global $insurance2id;global $insurance3id;global $msg;  
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $typepayment;global $datepicker;global $empgrade;
		global $typesalary; global $label; global $field; global $vslry;global $datesalary; global $countdatesalary; global $amountsalary;
		global $statussalary; global $countdate; global $tstatus; global $tdate; global $attallow; global $service; global $additional; 
		global $mealdeducts; global $transdeducts; global $mealid; global $transportid; global $attdid; global $bpjs; global $houseallw; 
		global $vehicle; global $job; global $commun; global $leaveDateallw; global $datepicker2; global $SlipNotDisplayed;
		global $bigleaveDateallw; global $bigleavecount; global $bankplace1; global $bankplace2; global $bankplace3;
		
		
		
		$inth=0;
		$sql="select * from `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
		$mys=sql_query($sql);
		while ($r=sql_fetch_array($mys)){
			for ($gf=1;$gf<=35;$gf++){
				if ($r['stmnt'. $gf]=='formslyemployee'){
					$inth++;
					$desclvl=strtolower(str_replace(" ", "", $r['desc'.$gf]));
					$label[$inth]="`". $desclvl ."`";
					$ff=explode(",", $_POST["field_" . $desclvl]);
					$ff1="";
					for($i=0;$i<count($ff);$i++){
						$ff1.=$ff[$i];
					}
					$field[$inth]=encrypt($ff1);
				}
			}
		}
					
		$salarys=explode(",",$salary);
		$slry="";
		for($i=0;$i<count($salarys);$i++){
			$slry.=$salarys[$i];
		}
		$gaji=encrypt($slry);
		$salary=number_format(floatval($slry), 0, ".", ",");
	
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
	  	
		if ($Rfetch)
		{ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$cekBank=cekValid();
				if($cekBank){
					$yr=date("Y") - 3;
					
					if($_POST["salchange"] == 1){
						for($salaryar=1;$salaryar<=5;$salaryar++){
							$yr++;
							$sdate=$_POST['sdtreal'][$yr];
							$samount=$_POST['samount'][$yr];
							
							if($yr == date("Y")){
								$WHERE="`date` > '$sdate' and LEFT(`date`, 4)='$yr' and `empid`='$empid'";
								$WHERE2="`date` > '$sdate' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr' 
										and `empid`='$empid'";
								$s="DELETE FROM `tbempprssalarya` where ";
								sql_query($s . $WHERE, $s . $WHERE2);
							}
							
							$s="SELECT * FROM `tbempprssalarya` where `date`='$sdate' and 
								`empid`='$empid' ORDER BY `date` DESC";
							$q=sql_query($s);
							$j=sql_num_rows($q);
							
							if($j==0){//
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];
								
								if(($sdate<>"") && ($samount<>"")){
									$samount=str_replace(",","",$samount);
									$samountold=str_replace(",","",$samountold);
									$samountold=encrypt($samountold);
									$samount=encrypt($samount);
									$s="INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`, 
										`date`, `status`) VALUES ('$empid', '$samountold', '$samount', '$sdate', '1')";
									sql_query($s);
									
									if($salaryar>1){
										$olddate=$yr - 1;
										$sdateold=$_POST['sdate'][$olddate];
										$WHERE="`status`='0' where `empid`='$empid' and LEFT(`date`, 4)='$olddate'";
										$WHERE2="`status`='0' where `empid`='$empid' and LEFT(CONVERT(CHAR(4), 
												[fromdate]), 4)='$olddate'";
										$s="UPDATE `tbempprssalarya` SET `status`='0' where ";
										sql_query($s . $WHERE, $s . $WHERE2);
										echo "masuk<br>";
									}
								}
							}else{
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];							
								$samount=str_replace(",","",$samount);
								$samountold=str_replace(",","",$samountold);
								$samountold=encrypt($samountold);
								$samount=encrypt($samount);
								$s="UPDATE `tbempprssalarya` SET `salarynew`='$samount', 
									`status`='1' WHERE `empid`='$empid' and `date`='$sdate'";
								sql_query($s);
								
								$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$yr'";
								$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr'";
								$s="UPDATE `tbempprssalarya` SET `salaryold`='$samountold' WHERE ";
								sql_query($s . $WHERE, $s . $WHERE2);
								
								if($salaryar>1){
									$olddate=$yr - 1;
									$sdateold=$_POST['sdate'][$olddate];
									$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$olddate'";
									$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$olddate'";
									$s="UPDATE `tbempprssalarya` SET `status`='1' where ";
									sql_query($s . $WHERE, $s . $WHERE2);
								}
								// echo "masuk2<br>";
							}
						}
					}
					
					for($salaryar=1;$salaryar<=5;$salaryar++){
						if($_POST['tdate'][$salaryar]<>"" && $_POST['tdate'][$salaryar]<>"0000-00-00"){
							$sdate=date("Y-m-d",strtotime($_POST['tdate'][$salaryar]));
						}else{
							$sdate=$_POST['tdate'][$salaryar];
						}
						$tstatus=$_POST['tstatus'][$salaryar];
						$s="SELECT * FROM `tbemptaxstatusa` where `datet`='$sdate' and `empid`='$empid'";
						$q=sql_query($s);
						$j=sql_num_rows($q);
						if($j==0){
							$oldamount=$salaryar -1;
							$samountold=$_POST['tstatus'][$oldamount];
							if(($sdate<>"") && ($tstatus<>"")){
								$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) 
									VALUES('$empid','$tstatus','$sdate','$now','$keico_username')";
								sql_query($s);
							}
						}else{
							$oldamount=$salaryar -1;
							$samountold=$_POST['tstatus'][$oldamount];
							if(($sdate<>"") && ($samount<>"")){
								$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$samountold',`datet='$sdate' WHERE `empid`='$empid' 
									and `datet`='$sdate'";
								sql_query($s);
							}
						}
					}
					
					$vehicle=encrypt(str_replace(",", "", $vehicle));
					$job=$job;//encrypt(str_replace(",", "", $job));
					$commun=encrypt(str_replace(",", "", $commun));
					$houseallw=encrypt(str_replace(",", "", $houseallw));
					
					$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `currid`='$currid', 
							`taxid`='$taxid', `maritalcid`='$maritalcid', `paygrpid`='$paygrpid', `astekcalc`='$astekcalc', 
							`jamsostek`='$jamsostek', `taxmethodid`='$taxmethodid', `ovrautoid`='$ovrautoid', `otid`='$otid', 
							`transportid`='$transportid', `mealid`='$mealid', `attdid`='$attdid', `paythrid`='$paythrid', 
							`paybonusid`='$paybonusid', `paymedicalid`='$paymedicalid', `payhostpitalid`='$payhostpitalid', 
							`bankid`='$bankid', `accnumber`='$accnumber', `accname`='$accname', `salrypertrans`='$salrypertrans', 
							`bank2id`='$bank2id', `accnumber2`='$accnumber2', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2', 
							`bank3id`='$bank3id', `accnumber3`='$accnumber3', `salrypertrans3`='$salrypertrans3', 
							`insurance`='$insurance', `insuranceid`='$insuranceid', `insurance2`='$insurance2', 
							`insurance2id`='$insurance2id', `insurance3`='$insurance3', `insurance3id`='$insurance3id', 
							`tunjangankendaraan`='$vehicle', `tunjanganrumah`='$houseallw', `tunjangan_jabatan`='$job', `tunjangan_komunikasi`='$commun', `leaveDateallw`='$leaveDateallw', ";
					
					/*if(strtolower($vslry)=='c'){
						if (count($label)>0){
							for ($inth=1;$inth<=count($label);$inth++){
								$sqlquery.=$label[$inth]."='".$field[$inth]."', ";
							}
						}
						
						$sqlquery.="`salary`='$gaji', ";
                    }*/
					
					$sqlquery.="`typepayment`='$typepayment', `accname3`='$accname3', `registerdate`='$datepicker', `empgrade`='$empgrade',
								`typesalary`='$typesalary', `bpjs`='$bpjs', `jobdateprocess`='$datepicker2', `Slipnotdisplayed`='$SlipNotDisplayed', `big_leave_allw`='$bigleaveDateallw',`big_leave_calc`='$bigleavecount', `bankplace1`='$bankplace1',`bankplace2`='$bankplace2',`bankplace3`='$bankplace3'  WHERE `empid`='$empid'";
					
					$vehicle=number_format(floatval(decrypt($vehicle)), 0, ".", ",");
					$job=number_format(floatval(decrypt($job)), 0, ".", ",");
					$commun=number_format(floatval(decrypt($commun)), 0, ".", ",");
					$houseallw=number_format(floatval(decrypt($houseallw)), 0, ".", ",");
							
					$aktif=1;
				}else{
					echo "<script language='javascript'>
						  alert('Save process fail..\\nBank transfer exceeds capacity (max value 100%)..');
						  </script>";
					$msg="Save process fail.. Bank transfer exceeds capacity (max value 100%)..";
				}
			}else{
				echo "<script language='javascript'>
					  alert('You don`t have access to update data..');
					  </script>";
				$msg="You don't have access to update data..";	
			}  
		}
		
		// echo "526 =>".$sqlquery."<br/>";
		// exit;
		$hasil=sql_query($sqlquery);    	  
		if ($hasil)  { 
			if(empty($msg)){
				// Insert or update history employee
				$now=date("Y-m-d H:i:s");
				for($i=1; $i <= 5; $i++){
					$meals=$mealdeducts[$i];
					$arrmeal=$arrmealdeducts[$i];
					
					if($arrmeal["periode"] != ""){
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$arrmeal["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."', 
								'".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					} else if($meals["periode"] != "") {
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$meals["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."',
								'".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					}
					
					$trans=$transdeducts[$i];
					$arrtrans=$arrtransdeducts[$i];
					
					if($arrtrans["periode"] != ""){
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$arrtrans["periode"]."'";
						sql_query($query);
						
						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."',
								'".$keico_username."','$now')";
						sql_query($query);
					} else if($trans["periode"] != "") {
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$trans["periode"]."'";
						sql_query($query);
					
						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."',
								'".$keico_username."','$now')";
						sql_query($query);
					}
				}//===============================================================================
				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid);
				}
				
				clearMyCookies("year");
				clearMyCookies("salary");
				
				echo "<script language='javascript'>
					  alert('Save process success..');
					  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
					  </script>";
			}
		}else{
			if(empty($msg)){				
				echo "<script language='javascript'>
					  alert('Save process fail..');
					  </script>";
				$msg="Save process fail..";
			}
		}
	}
	
	function cekValid(){
		global $bankid;global $accnumber;global $bank2id;global $accnumber2;global $bank3id;global $accnumber3;
		global $accname;global $salrypertrans;global $accname2;global $salrypertrans2;global $accname3;
		global $salrypertrans3;global $empgrade;
		
		$rcdValid1=0; $rcdValid2=0; $rcdValid3=0;
		
		if (!empty($bankid) && !empty($accnumber) && !empty($accname) && !empty($salrypertrans)){
			$rcdValid1=1;
		}
		
		if (!empty($bank2id) && !empty($accnumber2) && !empty($accname2) && !empty($salrypertrans2)){
			$rcdValid2=1;
		}
		
		if (!empty($bank3id) && !empty($accnumber3) && !empty($accname3) && !empty($salrypertrans3)){
			$rcdValid3=1;
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - ($salrypertrans + $salrypertrans2);
				return true;	
			}
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2)) > 100){
				return false;
			}else{
				$salrypertrans2=100 - $salrypertrans;
				return true;	
			}
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans2;
				return true;	
			}
		}
		
		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans) > 100){
				return false;
			}else{
				$salrypertrans=100;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans2) > 100){
				return false;
			}else{
				$salrypertrans2=100;
				return true;	
			}
		}
		
		if ($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if (floatval($salrypertrans3) > 100){
				return false;
			}else{
				$salrypertrans3=100;
				return true;	
			}
		}
		
		if($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			$salrypertrans=0;$salrypertrans2=0;$salrypertrans3=0;
			return true;
		}
	}
	
	if(empty($datepicker) || $datepicker== '0000-00-00' || $datepicker=="NULL"){$datepicker="";}
	
	$salchange=floatval($_COOKIE["salchange"]);
	
	if($_COOKIE["dtchange"] != "") $sdtreal[date("Y")]=$_COOKIE["dtchange"];
	
	@setcookie("salchange", "", time() + 3600, "/");
	@setcookie("dtchange", "", time() + 3600, "/");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
.select1 {	min-width: 155px;	
}
.select1 {	min-width: 155px;	
}
</style>
<head>
<title>Employee -> Salary Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	var salchange=0;
	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'dd.mm.yy'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'dd.mm.yy'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#leavedate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'dd.mm.yy'
		});
		
		$( "#leavedate" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#bigleavedate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#bigleavedate" ).datepicker( "option", "showAnim", "slideDown" );
		
		for(i=1; i<=5; i++){
			$( "#sdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$( "#sdate" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#tdate" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'dd.mm.yy'
			});
			
			$( "#tdate" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#mealdt" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'dd.mm.yy'
			});
			
			$( "#mealdt" + i ).datepicker( "option", "showAnim", "slideDown" );
			
			$( "#transdt" + i ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'dd.mm.yy'
			});
			
			$( "#transdt" + i ).datepicker( "option", "showAnim", "slideDown" );
		}
		
		$('#cboxClose').click(function(){
			window.location.href='employee.php?menu=tbempsalarya.php&slyselected=1';
		});
	});
	
	$(document).ready(function(){
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true,
			fixed: true
		});
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("currid").value;
		var d=document.getElementById("salary").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
	
	function myOpenWindow(varfile, idfile) {
		myWindowHandle = window.open(
							varfile, 
							'myWindowName', 
							'resizable, status, scrollbars=yes, width=1100, height=900, top=80, left=80'
						);
	}

	function showSalary(index){
		$('a#showSalary' + index).trigger("click");	
	}
</script>

<style type="text/css">
.select{
	min-width: 155px;	
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Salary Information</div>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempsalarya.php&action=change" method="POST" name="frmEMP">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="120" height="25"><strong>Employee ID</strong></td>
        <td width="275" ><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" readonly style="background:#FFF"/></td>
        <td width="120"><strong>NPWP</strong></td>
        <td><input name="taxid" type="text" id="taxid" value="<?php echo $taxid; ?>" size="35"/></td>
      </tr>
      <tr>
        <td height="25"><strong>Full Name</strong></td>
        <td><input name="name" type="text" id="name" size="35" maxlength="30" readonly value="<?php echo $name;?>" style="background:#FFF"/></td>
        <td><strong>Registered NPWP</strong></td>
        <td>
			<?php
			
			$datepicker=date("d.m.Y",strtotime($datepicker));
			?>
        	<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img style="" src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
        </td>
      </tr>
      <tr>
        <td width="155" height="25"><strong>Currency</strong>
          <span style="vertical-align:top;color:#F00000">*</span></td>
        <td>
        	<select class="select" name="currid" id="currid" <?php echo $ro;?>>
          <option value="">==Select One==</option>
          <?php 
			$query="select * from `tbtcurrencya` order by `currid`, `datefr`, `datetl` ASC";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				if ($idcurr<>$r['currid']){
					$idcurr=$r['currid'];
					$nmcurr=$r['currid'].",".$r['currname'];
					$ya=(strtolower($nmcurr)==strtolower($currid))?"selected":"";
					echo "<option value='$nmcurr' $ya> ".$r['currname']."</option>";
				}
			}
      ?>
        </select class="select"></td>
        <td><strong>Jamsostek</strong></td>
        <td>
        	<input name="jamsostek" type="text" id="jamsostek" value="<?php echo $jamsostek; ?>" size="35"/>
        </td>
      </tr>
      <tr>
        <td width="155" height="25"><strong>Payment Type</strong></td>
        <td><select class="select" name="typepayment" id="typepayment">
          <option value=""></option>
          <?php 
		  	$arrpayment=array(1 => "1,Cash", "2,Transfer");
			for($i=1; $i <= count($arrpayment); $i++){
				$ya=(strtolower($typepayment)==strtolower($arrpayment[$i]))?"selected":"";
				$arrpayment_e=explode(",",$arrpayment[$i]);
				$arrpayment_name=$arrpayment_e[1];
				echo "<option value=\"".strtolower($arrpayment[$i])."\" $ya> ".$arrpayment_name."</option>";
			}
		  ?>
        </select class="select"></td>
        <td><strong>BPJS</strong></td>
        <td>
        	<input name="bpjs" type="text" id="bpjs" value="<?php echo $bpjs; ?>" size="35"/>
        </td>
      </tr>
      <tr>
        <td height="25"><strong>Salary</strong></td>
	    <td></td>
        <td><strong>Tax Status</strong></td>
        <td>
          <input type="hidden" name="ovrautoid" id="ovrautoid" value="<?php echo $ovrautoid;?>"></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td height="25" colspan="2" valign="top">
        	<table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
            	<tr bgcolor="#116B8D">
                	<td width="135" height="25" align="center"><strong>Date</strong></td>
                    <td align="center"><strong>Amount</strong></td>
                </tr>
                <?php
					if(strtolower($vslry)=='c') $typeBox="type=\"text\""; else $typeBox="type=\"password\"";
					
					$output="";
					$OutSal="";
					$a=date("Y") - 3;
					$yr=date("Y");
					for($i=1; $i <= 5; $i++):
						$a++;
						$date_year=$a;
						
						$samount[$a]=str_replace(",", "", $samount[$a]);
						
						if(stristr($samount[$a], "."))
							$samount[$a]=number_format($samount[$a], 2, ".", ",");
						else
							$samount[$a]=number_format($samount[$a], 0, ".", ",");
						
						
						
						// if($sdtnum[$a] > 1){ 
							$onClick=" readonly=\"readonly\" onClick=\"showSalary({$i})\" "; 
							setMyCookies("sdtreal", $sdtreal[$a]);
						// }else{ 
							// $onClick="";
						// }
						
						$output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"sdate[$a]\" value=\"{$date_year}\" style=\"width: 90%; height: 25px; border: none; text-align: left;\" readonly=\"readonly\" /><input type=\"hidden\" name=\"sdtreal[$a]\" id=\"sdtreal{$a}\" value=\"{$sdtreal[$a]}\" />
							</td>
							<td align=\"center\">
								<input $typeBox name=\"samount[$a]\" id=\"samount{$a}\" value=\"{$samount[$a]}\" style=\"width: 90%; height: 100%; border: none; text-align: right;\" maxlength=\"12\" onKeyPress=\"return CurrencyValue(event)\" onChange=\"if('{$samount[$a]}' != this.value){ document.getElementById('salchange').value=1; document.getElementById('sdtreal{$a}').value='".date("Y-m-d")."';}else{ document.getElementById('salchange').value=0; document.getElementById('sdtreal{$a}').value='".$sdtreal[$a]."'}\"$onClick/>
							</td>
						</tr>";
						
						$OutSal.="<a class='iframe' href='employee.php?menu=showsalary.php&year={$date_year}&date={$sdtreal[$a]}' tyle='text-align:left; float:left;' id='showSalary{$i}'></a>";
					endfor;
					
					echo $output;
				?>
				
            </table><input type="hidden" name="salchange" id="salchange" value="<?php echo $salchange; ?>" /><?php echo $OutSal; ?>
            <div style="margin-top: 10px; font-weight: bold;"><a class='iframe' href="employee.php?menu=historysalary.php&id=<?php echo $empid;?>" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>  
        </td>
        <td colspan="2">
        	<table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
            	<tr bgcolor="#116B8D">
                	<td width="135" height="25" align="center"><strong>Date</strong></td>
                    <td align="center"><strong>Status</strong></td>
                </tr>
                <?php 
					$output="";
					$arrmarital=array(1 => "1,S0", "2,K0", "3,K1", "4,K2", "5,K3","6,TK1","7,TK2","8,TK3");
					$query="SELECT `date`, `salarynew` FROM `tbempprssalarya` ORDER BY `date` DESC LIMIT 5";
					for($i=1; $i <= 5; $i++):
						if($tdate[$i]<>"" && $tdate[$i]<>"0000-00-00"){
							$tdate[$i]=date("d.m.Y",strtotime($tdate[$i]));
						}
						$output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"tdate[$i]\" id=\"tdate{$i}\" value=\"{$tdate[$i]}\" style=\"width: 90%; height: 100%; border: none; text-align: left;\" />
							</td>
							<td align=\"center\">
								<select name=\"tstatus[$i]\" style=\"width: 100%; margin-top: 0;border: none;\">";
								
						$output.="<option value=\"\"></option>";
						
						for($j=1; $j <= count($arrmarital); $j++){
							$ya=(strtolower($arrmarital[$j]) == strtolower($tstatus[$i]))?"selected":"";
							$output.="<option value=\"".$arrmarital[$j]."\" $ya> ".$arrmarital[$j]."</option>";
						}  
						
						$output.="</select>
							</td>
						</tr>";
					endfor;
					
					echo $output;
				?>
            </table>
            <div style="margin-top: 10px; font-weight: bold;"><a href="javascript:void();" class="linkquest" onClick="myOpenWindow ('employee.php?menu=historystatus.php&id=<?php echo $empid;?>','<?php echo $empid; ?>')" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="0" style="border:1px solid #CCC">
          <tr>
            <td colspan="4" height="30" class="title_in_box2">Payroll Group</td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
		   <tr>
            <td height="5"><b>Slip Not Displayed</b></td>
			<td><input name="SlipNotDisplayed" type="checkbox" <?php if($SlipNotDisplayed=="on"){echo "checked='checked'";}?>></td><!--centangan ini agar slip tidak muncul , jika ada kasus karyawan sudah masuk cut off pengajian tetapi belum mendapatkan gaji-->
			<td></td>
			<td></td>
			
          </tr>
          <tr>
            <td width="147" height="27"><strong>Payroll Component</strong></td>
            <td width="285"><select class="select" name="paygrpid" id="paygrpid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`leveltrk`) FROM `tbpayleveltrka` where `companyid`='$company'";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$ya=(strtolower($data['leveltrk'])==strtolower($paygrpid))?"selected":"";
		  			echo "<option value='".$data['leveltrk']."' $ya> ".$data['leveltrk']."</option>";
				}
		  ?>
              </select class="select">
              <!--<a href="javascript:void();" class="linkquest" onClick="clickIMG('tbemplista.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Payroll Component" onClick="myOpenWindow ('settings.php?menu=tbpayleveltrka.php&id=<?php echo $paygrpid;?>','<?php echo $paygrpid; ?>')"></a>--></td>
            <td height="27"><strong>Meal Allow.</strong></td>
            <td><select name="mealid" id="mealid" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
			$sqlquery="SELECT DISTINCT `mealgrp` FROM `tbpaymeala`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["mealgrp"]) == strtolower($mealid))?"selected":"";
				echo "<option value=\"".$data["mealgrp"]."\" $ya> ".$data["mealgrp"]."</option>";
			} 
		?>
            </select></td>
            </tr>
          <tr>
            <td height="27"><strong>PPH21 Parameter</strong></td>
            <td><select class="select" name="astekcalc" id="astekcalc">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`taxarea`) FROM `tbpayparama`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['taxarea'])==strtolower($astekcalc))?"selected":""; 
					echo "<option value='".$data['taxarea']."' $ya> ".$data['taxarea']."</option>";
				}
		  ?>
            </select class="select"></td>
            <td height="27"><strong>Attendance Allow.</strong></td>
            <td><select name="attdid" id="transportid" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
			$sqlquery="SELECT DISTINCT `attdgrp` FROM `tbpayattda`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["attdgrp"]) == strtolower($attdid))?"selected":"";
				echo "<option value=\"".$data["attdgrp"]."\" $ya> ".$data["attdgrp"]."</option>";
			} 
		?>
            </select></td>
            </tr>
          <tr>
            <td height="27"><strong>Tax Method</strong></td>
            <td><select class="select" name="taxmethodid" id="taxmethodid">
              <option value=""></option>
              <?php 
				if(strtolower($taxmethodid)=="1,gross"){$ya1="";$ya1="selected";}
				if(strtolower($taxmethodid)=="2,gross up"){$ya2="";$ya2="selected";}
				if(strtolower($taxmethodid)=="3,nett"){$ya3="";$ya3="selected";}
		  ?>
              <option value="1,Gross" <?php echo $ya1;?>>Gross</option>
              <option value="2,Gross Up" <?php echo $ya2;?>>Gross Up</option>
              <option value="3,Nett" <?php echo $ya3;?>>Nett</option>
            </select class="select"></td>
            <!--<td><strong>Vehicle Allow.</strong></td>
            <td><input type="text" size="24" name="vehicle" value="<?php echo $vehicle?>"/></td> Vehicle Allow-->
			<td><strong>Job Allow.</strong></td>
            <td><!--<input type="text" size="24" name="job" value="<?php echo $job?>"/>-->
				
				<select class="select" name="job" id="job" style="width:10px;">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT `jobgroup` FROM `tbpayjobalwa`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['jobgroup'])==strtolower($job))?"selected":"";
					echo "<option value='".$data['jobgroup']."' $ya> ".$data['jobgroup']."</option>";
				}
		  ?>
            </select class="select" >
			<?php
			if(trim($datepicker2)<>"" && ($datepicker2<>"0000-00-00")){
				// echo "1139 ".$datepicker2."<br/>";
				$datepicker2=date("d.m.Y",strtotime($datepicker2));
			}
			?>
			<input type="text" style="width:155px" placeholder="Job Date Active" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"/>
			<img style="" src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
			</td> 
            </tr>
          <tr>
            <td height="27"><strong>Overtime Group</strong></td>
            <td><select class="select" name="otid" id="otid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['payotid'])==strtolower($otid))?"selected":"";
					echo "<option value='".$data['payotid']."' $ya> ".$data['payotid']."</option>";
				}
		  ?>
            </select class="select"></td>
            <!--<td><span id="result_box" lang="en"><strong>House Allow.</strong></span></td>
            <td><input type="text" size="24" name="houseallw" value="<?php echo $houseallw?>"/></td> House Allow--> 
			<td><strong>Communication Allow.</strong></td>
            <td><input type="text" size="24" name="commun" value="<?php echo $commun?>"/></td> 
            </tr>
          <tr>
            <td height="27"><strong>Transport Allow.</strong></td>
            <td><select name="transportid" id="transportid" class="select" onChange="URLSubmit();">
              <option value=""></option>
              <?php 
			$sqlquery="SELECT DISTINCT `transgrp` FROM `tbpaytransa`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["transgrp"]) == strtolower($transportid))?"selected":"";
				echo "<option value=\"".$data["transgrp"]."\" $ya> ".$data["transgrp"]."</option>";
			} 
		?>
            </select></td>
            <td><strong>THR Payment</strong></td>
            <td><select class="select" name="paythrid" id="paythrid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`thrgrp`) FROM `tbpaythra`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['thrgrp'])==strtolower($paythrid))?"selected":"";
					echo "<option value='".$data['thrgrp']."' $ya> ".$data['thrgrp']."</option>";
				}
		  ?>
            </select class="select"></td>
            </tr>
			<tr>
				 <td height="27"><strong>Leave Allow Date</strong></td><!--Custom EMI-->
				 <td>
					<?php
					$leaveDateallw=date("d.m.Y",strtotime($leaveDateallw));
					?>
					<input  type="text" id="leavedate" name="leaveDateallw" value="<?php echo $leaveDateallw;?>"/>
				 </td>
			
         
            <td><strong>FEE 13th</strong></td>
            <td><select class="select" name="paybonusid" id="paybonusid">
              <option value=""></option>
              <?php 
				$sqlquery="SELECT DISTINCT (`bonusgrp`) FROM `tbpaybonusa`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['bonusgrp'])==strtolower($paybonusid))?"selected":"";
					echo "<option value='".$data['bonusgrp']."' $ya> ".$data['bonusgrp']."</option>";
				}
		  ?>
            </select class="select">      
              <!--<a class='iframe' href="settings.php?menu=tbpaybonusa.php&id=<?php echo $paybonusid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="FEE 13 Table"></a>-->
              </td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
		 
		  
		  <tr>
				 <td height="27"><strong>Big Leave Allow Date</strong></td><!--Custom EMI-->
				 <td>
					<input  type="text" id="bigleavedate" name="bigleaveDateallw" value="<?php echo $bigleaveDateallw;?>"/>
					<select name="bigleavecount">
						<option></option>
						<?php
							for($R=1;$R<=3;$R++){
								if($bigleavecount==$R){
									$ya="selected='selected'";
								}else{
									$ya="";
								}
						?>
								<option <?php echo $ya;?> value="<?php echo $R;?>"><?php echo $R;?></option>
						<?php
							}
						?>
					</select>
					
				 </td>
			
         
            <td><strong></strong></td>
            <td>    
              <!--<a class='iframe' href="settings.php?menu=tbpaybonusa.php&id=<?php echo $paybonusid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="FEE 13 Table"></a>-->
              </td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
		  
		  
		  <tr>
			<td height="27" colspan="2"><strong>Meal Deduction</strong></td>
<td height="27" colspan="2"><strong>Transport Deduction</strong></td>
		  </tr>
		  <tr>
			<td height="27" colspan="2">
            	<table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse;" width="90%">
                  <tr bgcolor="#116B8D">
                  	<td height="25" width="135" align="center" style="color: #FFF"><strong>Periode</strong></td>
                  	<td align="center" style="color: #FFF"><strong>Meal Group</strong></td>
                  </tr>
				  <?php
				  	  $j=4;		
					  $k=0;			
					  $query="SELECT * FROM `tbempmealdeduca` WHERE `empid`='$empid' ORDER BY `date` DESC";								
					  $mysql=mysql_query($query);
					  $bar=mysql_num_rows($mysql);
					  while($r=mysql_fetch_array($mysql)){
						  $k++;
													  
						  $arrmeal[$k]=array("periode" => $r["date"], "meal" => $r["meal"]);	
												  
						  $j--;
						  
						  if($j == 0) break;
					  }
					  
					  $_SESSION["mealdeduct"]=$arrmeal;
				  	
                      for($i=1; $i <= 5; $i++){
                  ?>
                  <tr>
                  	<td height="25" align="center">
						<?php
						if($arrmeal[$i - 1]["periode"]<>"" && $arrmeal[$i - 1]["periode"]<>"0000-00-00"){
							$arrmeal[$i - 1]["periode"]=date("d.m.Y",strtotime($arrmeal[$i - 1]["periode"]));
						}	
						
						?>
                    	<input type="text" name="mealdt[<?php echo $i; ?>]" id="mealdt<?php echo $i; ?>" value="<?php echo $arrmeal[$i - 1]["periode"];?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style="width: 95%; border: none;" />
                    </td>
                    <td>
                    	<select class="select1" name="lunchid[<?php echo $i; ?>]" style="width: 100%; height: 100%; padding: 0; margin: 0;">
                      	<option value=""></option>
                      	<?php 
							$sqlquery="SELECT DISTINCT(`mealgrp`) FROM `tbpaymealdeducta`";
							$Rquery=sql_query($sqlquery);
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['mealgrp'])==strtolower($arrmeal[$i - 1]["meal"]))?"selected":"";
								echo "<option value='".$data['mealgrp']."'  $ya> ".$data['mealgrp']."</option>";
							}
					  	?>
                    	</select>
                    </td>
                  </tr>
				  <?php
                      }
                  ?>
                </table>
            </td>
			<td height="27" colspan="2">
            	<table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse;" width="90%">
                  <tr bgcolor="#116B8D">
                  	<td height="25" width="135" align="center" style="color: #FFF"><strong>Periode</strong></td>
                  	<td align="center" style="color: #FFF"><strong>Transport Group</strong></td>
                  </tr>
				  <?php
					  $j=4;		
					  $k=0;			
					  $query="SELECT * FROM `tbemptransdeduca` WHERE `empid`='$empid' ORDER BY `date` DESC";								
					  $mysql=mysql_query($query);
					  $bar=mysql_num_rows($mysql);
					  while($r=mysql_fetch_array($mysql)){
						  $k++;
													  
						  $arrtrans[$k]=array("periode" => $r["date"], "trans" => $r["transport"]);	
												  
						  $j--;
						  
						  if($j == 0) break;
					  }
					  
					  $_SESSION["transdeduct"]=$arrtrans;
					  
                      for($j=1; $j <= 5; $j++){
						if($arrtrans[$i - 1]["periode"]<>"" && $arrtrans[$i - 1]["periode"]<>"0000-00-00"){
							$arrtrans[$i - 1]["periode"]=date("d.m.Y",strtotime($arrtrans[$i - 1]["periode"]));
						}	
                  ?>
                  <tr>
                  	<td height="25" align="center">
                    	<input type="text" name="transdt[<?php echo $j; ?>]" id="transdt<?php echo $j; ?>" value="<?php echo $arrtrans[$j - 1]["periode"];?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style="width: 95%; border: none;">
                    </td>
                    <td>
                    	<select name="transid[<?php echo $j; ?>]" style="width: 100%; height: 100%; padding: 0; margin: 0;">
                      	<option value=""></option>
                      	<?php 
							$sqlquery="SELECT DISTINCT(`transgrp`) FROM `tbpaytransdeducta`";
							$Rquery=sql_query($sqlquery);
							while($data=sql_fetch_array($Rquery)){ 
								$ya=(strtolower($data['transgrp'])==strtolower($arrtrans[$j - 1]["trans"]))?"selected":"";
								echo "<option value='".$data['transgrp']."'  $ya> ".$data['transgrp']."</option>";
							}
		  				?>
                    	</select>
                    </td>
                  </tr>
				  <?php
                      }
                  ?>
                </table>
             </td>
		  </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="10" class="title_in_box2">Transfer Payment</td>
    </tr>
    <tr>
      <td height="5" colspan="10"></td>
    </tr>
    <tr>
      <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 1</strong></td>
      <td width="187" style="padding:0">
      <select name="bankid" id="bankid" class="select">
      <option value=""></option>
      <?php 
		  $sqlquery="SELECT * FROM `tbtbanka`";
		  $Rquery=sql_query($sqlquery);
		  while($data=sql_fetch_array($Rquery)){ 
			  $bank=$data['bankid'].",".$data['bankname'];
			  $bank_name=$data['bankname'];
			  $ya=(strtolower($bank)==strtolower($bankid))?"selected":""; 
			  echo "<option value='$bank' $ya>$bank_name</option>";
		  }
	  ?>
      </select>
      </td>
      <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Place 1</strong></td>
      <td width="187" style="padding:0">
      <select name="bankplace1" id="bankplace1" class="select">
      <option value=""></option>
		<option value="jakarta">Jakarta</option>
		<option value="bandung">Bandung</option>
		<option value="semarang">Semarang</option>
		<option value="jayapura">Jayapura</option>
		<option value="purwokerto">Purwokerto</option>
      </select>
      </td>
      <td width="59" align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td width="106" style="padding:0"><strong>
        <input type="text" name="accnumber" value="<?php echo $accnumber; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="63" align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td width="103" style="padding:0"><strong>
        <input type="text" name="accname" value="<?php echo $accname; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="89" align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td width="97" style="padding:0"><strong>
        <input name="salrypertrans" type="text" onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 2</strong></td>
      <td style="padding:0"><select name="bank2id" id="bank2id" class="select">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$bank=$data['bankid'].",".$data['bankname'];
				$bank_name=$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank2id))?"selected":""; 
				echo "<option value='$bank' $ya>$bank_name</option>";
			}
		?>
      </select></td>
	  <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Place 2</strong></td>
      <td width="187" style="padding:0">
      <select name="bankplace2" id="bankplace2" class="select">
      <option value=""></option>
     <option value="jakarta">Jakarta</option>
		<option value="bandung">Bandung</option>
		<option value="semarang">Semarang</option>
		<option value="jayapura">Jayapura</option>
		<option value="purwokerto">Purwokerto</option>
      </select>
      </td>
      <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accnumber2" value="<?php echo $accnumber2; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accname2" value="<?php echo $accname2; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input name="salrypertrans2" type="text" onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans2; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 3</strong></td>
      <td style="padding:0"><select name="bank3id" id="bank3id" class="select">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$bank=$data['bankid'].",".$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank3id))?"selected":""; 
				echo "<option value='$bank' $ya> $bank</option>";
			}
		?>
      </select></td>
	  <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Place 3</strong></td>
      <td width="187" style="padding:0">
      <select name="bankplace3" id="bankplace3" class="select">
      <option value=""></option>
     <option value="jakarta">Jakarta</option>
		<option value="bandung">Bandung</option>
		<option value="semarang">Semarang</option>
		<option value="jayapura">Jayapura</option>
		<option value="purwokerto">Purwokerto</option>
      </select>
      </td>
      <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accnumber3" value="<?php echo $accnumber3; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accname3" value="<?php echo $accname3; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input name="salrypertrans3" type="text" onKeyPress="return NumberOnlyevent()" value="<?php echo $salrypertrans3; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="5" colspan="8"></td>
    </tr>
  </table>
</div>
<div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
  <table width="850" border="0" cellspacing="2" cellpadding="2" style="display:none;">
    <tr>
      <td height="30" colspan="4" class="title_in_box2">Insurance Information</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
    <tr>
      <td width="125" height="27"><strong>Insurance 1</strong></td>
      <td width="273"><input type="text" name="insurance" value="<?php echo $insurance; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td width="162" style="padding:0"><strong>Insurance ID</strong></td>
      <td width="264" style="padding:0"><input type="text" name="insuranceid" value="<?php echo $insuranceid; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 2</strong></td>
      <td><input type="text" name="insurance2" value="<?php echo $insurance2; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" name="insurance2id" value="<?php echo $insurance2id; ?>" size="30" onKeyPress="return NumberNstring(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 3</strong></td>
      <td><input type="text" name="insurance3" value="<?php echo $insurance3; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" name="insurance3id" value="<?php echo $insurance3id; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
  </table>
</div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box2"></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td class="asADS"><input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();"/>
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="back" value="Back to list" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistsalarya.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br />
        <br />
        <span style="color:#F00000;font-weight:bold;">* = Required
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Transfer Bank should value 100</span></span></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
  <br /><br />
  </form>
<script>$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>
</body>
</html>