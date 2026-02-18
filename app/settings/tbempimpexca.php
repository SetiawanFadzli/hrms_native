<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();
	
	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
<?php
	$toprocess=$_POST["toprocess"];

	// echo "28 =>".$toprocess."<br/>";
	
	if (empty($toprocess) || $toprocess==1){
		$ya1="selected"; $ya2=""; $ya3="";
		$ya4="";$ya5="";
	}else if($toprocess==3){
		$ya1=""; $ya2="selected"; $ya3="";
		$ya4="";$ya5="";
	}
	
	if($_POST["download1"]){
		
		if($_POST['toprocess']==1){
		}elseif($_POST['toprocess']==2){
		}elseif($_POST['toprocess']==3){
		}elseif($_POST['toprocess']==4){
		}elseif($_POST['toprocess']==5){
		}elseif($_POST['toprocess']==6){
		}elseif($_POST['toprocess']==7){
		}elseif($_POST['toprocess']==8){
		}elseif($_POST['toprocess']==9){
			// $myfile="common/bin/training.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==10){
			// $myfile="common/bin/skill.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==11){
			// $myfile="common/bin/test result.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==12){
			// $myfile="common/bin/contract.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==13){
			// $myfile="common/bin/Equipment.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==14){
			// $myfile="common/bin/other.xls";
			// echo "<script>window.open('$myfile', '_blank');<//script>";
		}elseif($_POST['toprocess']==15){
			
			header("location:app/settings/expbenefitbik.php");
		}
	} 
	
	if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		$yes=0;
		$no=0;
		$now=date("Y-m-d");
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			$arr=array();
			$n=0;
			
			if($toprocess != 3){
				$arr=array();
				$arr1=array();
				$arr2=array();
				$arr3=array();
				$arr4=array();
				$arr5=array();
				$arr6=array();
				$arr7=array();
				$arr8=array();
				$arr9=array();
				$arr10=array();
				$arr11=array();
				$arr12=array();
				$arr13=array();
				$arr14=array();
				$arr15=array();
				$arr16=array();
				$query="select * from `tbtcompanya`";
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr1["id"][$n]=strtolower($r["companyid"]);
					$arr1["name"][$n]=strtolower($r["companyname"]);
					$arr1["full"][$n]=$r["companyid"] . "," . $r["companyname"];
					$arr1["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
				}// End Company List
			
				$query="select * from `tbtdivisiona`"; // Division List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr2["id"][$n]=strtolower($r["divisionid"]);
					$arr2["name"][$n]=strtolower($r["divisionname"]);
					$arr2["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
					$arr2["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);	
				}// End Division List
			
				$query="select * from `tbtdepta`";// Dept List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr3["id"][$n]=strtolower($r["deptid"]);
					$arr3["name"][$n]=strtolower($r["deptname"]);
					$arr3["full"][$n]=$r["deptid"] . "," . $r["deptname"];
					$arr3["str"][$n]=strtolower($r["deptid"] . "," . $r["deptname"]);
				}// End Department List
			
				
				$query="select * from `tbtpositiona`";
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr4["id"][$n]=strtolower($r["positionid"]);
					$arr4["name"][$n]=strtolower($r["descr"]);
					$arr4["full"][$n]=$r["positionid"] . "," . $r["descr"];
					$arr4["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
				}// End Position List
			
				$query="select * from `tbttitlea`";// Title List
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr5["id"][$n]=strtolower($r["titleid"]);
					$arr5["name"][$n]=strtolower($r["titlename"]);
					$arr5["full"][$n]=$r["titleid"] . "," . $r["titlename"];
					$arr5["str"][$n]=strtolower($r["titleid"] . "," . $r["titlename"]);
				}// End Title List
			
				// Employee Status List
				$stids=array(1=>"1","2","3");
				$stnames=array(1=>"Contract","Permanent","Not Active");
				
				for ($i=1;$i<=3;$i++){
					$arr6["id"][$i]=strtolower($stids[$i]);
					$arr6["name"][$i]=strtolower($stnames[$i]);
					$arr6["full"][$i]=$stids[$i] . "," . $stnames[$i];
					$arr6["str"][$i]=strtolower($stids[$i] . "," . $stnames[$i]);
				}// End Employee Status List
			
				$catids=array(1=>"1","2","3","4");// Employee Category List
				$catnames=array(1=>"Monthly","Daily","Honorer","Expatriat");
				
				for ($i=1;$i<=4;$i++){
					$arr7["id"][$i]=strtolower($catids[$i]);
					$arr7["name"][$i]=strtolower($catnames[$i]);
					$arr7["full"][$i]=$catids[$i] . "," . $catnames[$i];
					$arr7["str"][$i]=strtolower($catids[$i] . "," . $catnames[$i]);
				}// End Employee Category List
				
				$relid=array(1 => "1", "2", "3", "4", "5");//religion list
				$relnm=array(1 => "Islam", "Kristen", "Khatolik", "Hindu", "Budha");
				for($i=1;$i<=5;$i++){
					$arr8["id"][$i]=strtolower($relid[$i]);
					$arr8["name"][$i]=strtolower($relnm[$i]);
					$arr8["full"][$i]=$relid[$i] . "," . $relnm[$i];
					$arr8["str"][$i]=strtolower($relid[$i] . "," . $relnm[$i]);
				}// End religion list
				
				//Genre List
				$genid=array(1 => "1", "2");
				$gennm=array(1 => "Male", "Female");
				for($i=1;$i<=2;$i++){
					$arr9["id"][$i]=strtolower($genid[$i]);
					$arr9["name"][$i]=strtolower($gennm[$i]);
					$arr9["full"][$i]=$genid[$i] . "," . $gennm[$i];
					$arr9["str"][$i]=strtolower($genid[$i] . "," . $gennm[$i]);
				}// end genre list
			
				$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
				$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
				for($i=1;$i<=10;$i++){
					$arr10["id"][$i]=strtolower($eduid[$i]);
					$arr10["name"][$i]=strtolower($eduname[$i]);
					$arr10["full"][$i]=$eduid[$i] . "," . $eduname[$i];
					$arr10["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
				} // end education list
			
				$taxmethodid=array(1 => "1", "2", "3");//tax method List
				$taxmethodnm=array(1 => "Gross", "Gross Up", "Nett");
				for($i=1;$i<=3;$i++){
					$arr11["id"][$i]=strtolower($taxmethodid[$i]);
					$arr11["name"][$i]=strtolower($taxmethodnm[$i]);
					$arr11["full"][$i]=$taxmethodid[$i] . "," . $taxmethodnm[$i];
					$arr11["str"][$i]=strtolower($taxmethodid[$i] . "," . $taxmethodnm[$i]);
				}// end tax method list
				
				$taxstsid=array(1 => "1", "2", "3", "4", "5", "6", "7", "8");//tax status list
				$taxstsnm=array(1 => "S0", "K0", "K1", "K2", "K3", "TK1", "TK2", "TK3");
				for($i=1;$i<=8;$i++){
					$arr12["id"][$i]=strtolower($taxstsid[$i]);
					$arr12["name"][$i]=strtolower($taxstsnm[$i]);
					$arr12["full"][$i]=$taxstsid[$i] . "," . $taxstsnm[$i];
					$arr12["str"][$i]=strtolower($taxstsid[$i] . "," . $taxstsnm[$i]);
				}//end tax status list
				
				$query="select * from `tbtbanka`";//bank name list
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr13["id"][$n]=strtolower($r["bankid"]);
					$arr13["name"][$n]=strtolower($r["bankname"]);
					$arr13["full"][$n]=$r["bankid"] . "," . $r["bankname"];
					$arr13["str"][$n]=strtolower($r["bankid"] . "," . $r["bankname"]);
				}//bank name list
				
				$query="select * from `tbtlanga`";//language list
				$sql=@sql_query($query);
				
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr14["id"][$n]=strtolower($r["langid"]);
					$arr14["name"][$n]=strtolower($r["descr"]);
					$arr14["full"][$n]=$r["langid"] . "," . $r["descr"];
					$arr14["str"][$n]=strtolower($r["langid"] . "," . $r["descr"]);
				}//end language list
				
				
				$skilllngid=array(1 => "1", "2", "3"); //skill language List
				$skilllngnm=array(1 => "Passive", "Active", "Both");
				
				for($i=1;$i<=3;$i++){
					$arr15["id"][$i]=strtolower($skilllngid[$i]);
					$arr15["name"][$i]=strtolower($skilllngnm[$i]);
					$arr15["full"][$i]=$skilllngid[$i] . "," . $skilllngnm[$i];
					$arr15["str"][$i]=strtolower($skilllngid[$i] . "," . $skilllngnm[$i]);
				}// end skill language list
				
				$query="select * from `tbtskilla`";//skill List
				$sql=@sql_query($query);
				while ($r=@sql_fetch_array($sql)){
					$n++;
					$arr16["id"][$n]=strtolower($r['skillid']);
					$arr16["name"][$n]=strtolower($r['descr']);
					$arr16["full"][$n]=$r['skillid'] . "," . $r['descr'];
					$arr16["str"][$n]=strtolower($r['skillid'] . "," . $r['descr']);
				}// end skill language list
				
			}elseif($toprocess == 3){
				$eduid=array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
				$eduname=array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
				
				for($i=1;$i<=10;$i++){
					$arr["id"][$i]=strtolower($eduid[$i]);
					$arr["name"][$i]=strtolower($eduname[$i]);
					$arr["full"][$i]=$eduid[$i] . "," . $eduname[$i];
					$arr["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
				} // end education list
			}
			
			$objPHPExcel = PHPExcel_IOFactory::load($path);// Reader excell 
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="1"){
					$query="";
					$hal="Import Data Master Employee";
					
					$maxdata=readMax();
					$value[3]=findArray($value[3]);
					$t_cmpny=$value[3];
					
					$s="select * from tbempinfa where companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$num=sql_num_rows($q);
					
					if(($num + 1) >= $maxdata){//Pengecekan pada table MAX DATA
						$msg="Reject by system. Employee data has reached the maximum.";
					}else{
						$msg="";
						
						if(!empty($value[0])){
							$query="select * from `tbempinfa` where `tbempinfa`.`empid`='".trim($value[0])."'";
							$sql=@sql_query($query);
							$r=@sql_fetch_array($sql);
							
							if(!$r){	// setelah data dibaca, sisipkan ke dalam tabel						
								$query="INSERT INTO `tbempinfa` (`empid`, `firstname`, `midname`, `lastname`, `userid`, ";
								$query.="`companyid`, `divisionid`, `deptid`, `positionid`, `titleid`, `hiredate`, ";
								$query.="`empstsid`, `empcatid`, `shiftid`,`groupid`,  `annualleave`, `leavecredits`, `maxcredits`, ";
								$query.="`jamsostek`, `taxid`,`currid`, `taxmethodid`, `maritalcid`, `email`,  `bankid`, `accnumber`, ";
								$query.="`bank2id`, `accnumber2`, `bank3id`, `accnumber3`, `empgrade`, `updated`, `username`) VALUES (";
								$ket=0;
							}else{
								$ket=1;
							}
							
							for ($j=0;$j<=28;$j++){
								if ($j==1){ // Pecah Nama Jika Ada
									$name=$value[$j];
									$name_ex=explode(" ",$name);
									$firstname=$name_ex[0];
									$midname=$name_ex[1];
									$lastname=$name_ex[2];
								}
								
								if ($j==3){ // find company
									$value[$j]=findArray($value[$j], $arr1);
									$cmpny=$value[$j];
								} // end find
								
								if ($j==4){ // find division
									$value[$j]=findArray($value[$j], $arr2);	
									$dvi=$value[$j];
								} // end find
								
								if ($j==5){ // find department
									$value[$j]=findArray($value[$j], $arr3);		
								} // end find
								
								if ($j==6){ // find position
									$value[$j]=findArray($value[$j], $arr4);
								} // end find
								
								if ($j==7){ // find title
									$value[$j]=findArray($value[$j], $arr5);
								} // end find
								
								if ($j==8){ // find employee hiredate
									if(!empty($value[$j])) $value[$j]=formatDate($value[$j]);
								} // end find
														
								if ($j==9){ // find employee status
									$value[$j]=findArray($value[$j], $arr6);
								} // end find
								
								if ($j==10){ // find employee category
									$value[$j]=findArray(trim($value[$j]), $arr7);
								} // end find
								
								if ($j==19){ // find tax method
									$value[$j]=findArray($value[$j], $arr11);
								}
								
								if ($j==20){ // find Marital Status
									$value[$j]=findArray($value[$j]);
									if(substr(strtolower($value[$j]), 0, 1) == "m"){
										$marital="2,Married";
									}else if(substr(strtolower($value[$j]), 0, 1) == "s"){
										$marital="1,Single";
									}
								} // end find
								
								if ($j==22 || $j==24 || $j==26){ // find bank
									$value[$j]=findArray($value[$j], $arr13);
								}
									
								if ($ket==0){//Input tbempinfa Name
									if ($j==1){
										$query.="'$firstname', '$midname', '$lastname', ";
									}else{
										$query.="'".$value[$j]."', ";
									}
								}
							}
							
							if ($ket==0){
								$query.="'$now', '$keico_username')";
							}else if ($ket==1){
								$query="update `tbempinfa` set `empid`='".$value[0]."', ";
								
								if($firstname==""){
									$firstname=$r['firstname'];
								}
								
								$query.="`firstname`='$firstname',";
								
								if($midname==""){
									$midname=$r['midname'];
								}
								
								$query.="`midname`='$midname',";
								
								if($lastname==""){
									$lastname=$r['lastname'];	
								}
								
								$query.="`lastname`='$lastname',";
								
								if($value[2]==""){
									$value[2]=$r['userid'];	
								}
								
								$query.="`userid`='".$value[2]."',";
								
								if($value[3]==""){
									$value[3]=$r['companyid'];
								}
								
								$query.="`companyid`='".$value[3]."',";
								
								if($value[4]==""){
									$value[4]=$r['divisionid'];
								}
								
								$query.="`divisionid`='".$value[4]."',";
								
								if($value[5]==""){
									$value[5]=$r['deptid'];
								}
								
								$query.="`deptid`='".$value[5]."',";
								
								if($value[6]==""){
									$value[6]=$r['positionid'];
								}
								$query.=" `positionid`='".$value[6]."',";
								
								if($value[7]=="" or $value[7]==","){
									$value[7]=$r['titleid'];
								}
								
								$query.="`titleid`='".$value[7]."',";
								
								if($value[8]=="" or $value[8]=="0000-00-00"){
									$hireDate=$r['hiredate'];
								}
								
								$query.="`hiredate`='".$value[8]."',";
								
								if($value[9]==""){
									$value[9]=$r['empstsid'];
								}
								
								$query.="`empstsid`='".$value[9]."',";
								
								if($value[10]==""){
									$value[10]=$r['empcatid'];
								}
								
								$query.="`empcatid`='".$value[10]."',";
								
								if($value[11]==""){
									$value[11]=$r['groupid'];
								}
								
								$query.="`groupid`='".$value[11]."',";
								
								if($value[12]==""){
									$value[12]=$r['shiftid'];
								}
								
								$query.=" `shiftid`='".$value[12]."',";
								
								if($value[13]==""){
									$value[13]=$r['annualleave'];
								}
								
								$query.="`annualleave`='".$value[13]."',";
								
								if($value[14]==""){
									$value[14]=$r['leavecredits'];
								}
								
								$query.="`leavecredits`='".$value[14]."',";
								
								if($value[15]==""){
									$value[15]=$r['maxcredits'];
								}
								$query.="`maxcredits`='".$value[15]."',";
								
								if($value[16]==""){
									$value[16]=$r['jamsostek'];
								}
								$query.="`jamsostek`='".$value[16]."',";
								
								if($value[17]==""){
									$value[17]=$r['taxid'];
								}
								
								$query.="`taxid`='".$value[17]."',";
								
								if($value[18]==""){
									$value[18]=$r['currid'];
								}
								
								$query.="`currid`='".$value[18]."',";
								
								if($value[19]==""){
									$value[19]=$r['taxmethodid'];
								}
								$query.="`taxmethodid`='".$value[19]."',";
								
								if($value[20]==""){
									$value[20]=$r['maritalcid'];
								}
								$query.="`maritalcid`='".$value[20]."',";
								
								if($value[21]==""){
									$value[21]=$r['email'];
								}
								$query.="`email`='".$value[21]."',";
								
								if($value[22]==""){
									$value[22]=$r['bankid'];
								}
								$query.="`bankid`='".$value[22]."',";
								
								if($value[23]==""){
									$value[23]=$r['accnumber'];
								}
								$query.="`accnumber`='".$value[23]."',";
								
								if($value[24]==""){
									$value[24]=$r['bank2id'];
								}
								$query.="`bank2id`='".$value[24]."',";
								
								if($value[25]==""){
									$value[25]=$r['accnumber2'];
								}
								$query.="`accnumber2`='".$value[25]."',";
								
								if($value[26]==""){
									$value[26]=$r['bank3id'];
								}
								$query.="`bank3id`='".$value[26]."',";
								
								if($value[27]==""){
									$value[27]=$r['accnumber3'];
								}
								$query.="`accnumber3`='".$value[27]."',";
								
								if($value[28]==""){
									$value[28]=$r['empgrade'];
								}
								$query.="`empgrade`='".$value[28]."',";
								
								$query.="`updated`='$now', `username`='$keico_username' where `empid`='$value[0]'";
							}
							$hasil = @sql_query($query);
							
							if ($hasil){
								$yes++;
								$sql="select * from `tbemppersinfa` where `empid`='".trim($value[0])."'";
								$sql=@sql_query($sql);
								$r=@sql_fetch_array($sql);	
								
								if(!$r){
									$querys="INSERT INTO `tbemppersinfa` (`empid`, `firstname`, `midname`, `lastname`, ";
									$querys.="`maritalid`, `relid`,`hometown`, `birthday`, `genderid`,`address1`,";
									$querys.="`hometelp`,`homehp`,`weight`,`height`, `blood`, `nationality`,`updated`,`username`) ";
									$querys.=" VALUES ('".$value[0]."', '$firstname', '$midname', '$lastname', '$marital', ";
									$ket=0;
								}else{
									$ket=1;
								}
								
								for ($j=29;$j<=39;$j++){
									if ($j==29){ // find religion
										$value[$j]=findArray($value[$j], $arr8);
									} // end find
									
									if($j==31){ // find birthday 
										if(!empty($value[$j])) $value[$j]=formatDate($value[$j]);
									} // end find
									
									if ($j==32){ // find gender
										$value[$j]=findArray($value[$j], $arr9);
									} // end find
									
									if ($ket==0){//Input tbempinfa Name
										$querys.="'".$value[$j]."', ";
									}
								}
								
								if($ket==0){
									$querys.="'$now', '$keico_username')";
								}elseif($ket==1){
									$querys="update `tbemppersinfa` set `empid`='".$value[0]."', ";
									$querys.="`maritalid`='".$marital."',";
									
									if($value[29]==""){
										$value[29]=$r['relid'];	
									}
									$querys.="`relid`='".$value[29]."',";
									
									if($value[30]==""){
										$value[30]=$r['hometown'];
									}
									$querys.="`hometown`='".$value[30]."',";
									
									if($value[31]=="" || $value[31]=="0000-00-00"){
										$value[31]=$r['birthday'];
									}
									$querys.="`birthday`='".$value[31]."',";
									
									if($value[32]==""){
										$value[32]=$r['genderid'];
									}
									$querys.="`genderid`='".$value[32]."',";
									
									if($value[33]==""){
										$value[33]=$r['address1'];
									}
									$querys.=" `address1`='".$value[33]."',";
									
									if($value[34]==""){
										$value[34]=$r['hometelp'];
									}
									$querys.="`hometelp`='".$value[34]."',";
									
									if($value[35]==""){
										$value[35]=$r['homehp'];
									}
									$querys.="`homehp`='".$value[35]."',";
									
									if($value[36]==""){
										$value[36]=$r['weight'];
									}
									$querys.="`weight`='".$value[36]."',";
									
									if($value[37]==""){
										$value[37]=$r['height'];
									}
									$querys.="`height`='".$value[37]."',";
									
									if($value[38]==""){
										$value[38]=$r['blood'];
									}
									$querys.=" `blood`='".$value[38]."',";
									
									if($value[39]==""){
										$value[39]=$r['nationality'];
									}
									$querys.="`nationality`='".$value[39]."',";
																		
									$querys.="`updated`='$now',`username`='$keico_username' WHERE `empid`='$value[0]'";
								}
								sql_query($querys);
								
							}else{
								$no++;	
							}	
						}
					}
				}else if($toprocess=="2"){
					$query="";
					$hal="Import Data Salary Employee";
					
					$msg="";
					if(!empty($value[0])){
						$query="select * from `tbempinfa` where `tbempinfa`.`empid`='".trim($value[0])."'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if($r){	// setelah data dibaca, sisipkan ke dalam tabel	
							for ($j=0;$j<=22;$j++){
								if ($j==1){ // Pecah Nama Jika Ada
									$name=$value[$j];
									$name_ex=explode(" ",$name);
									$firstname=$name_ex[0];
									$midname=$name_ex[1];
									$lastname=$name_ex[2];
								}
								
								if ($j==2){ // find tax status
									$value[$j]=findArray($value[$j], $arr12);
								} // end find
								
								if ($j==4 || $j==6 || $j==8){ // find register npwp
									if(!empty($value[$j])) $value[$j]=formatDate($value[$j]);
								} // end find
								
								if($j==10){
									$value[$j]=findArray($value[$j]);
									$salary=str_replace(",","",$value[$j]);
									$salary=encrypt($salary);	
								}
								
								if ($j==13){ // find tax method
									$value[$j]=findArray($value[$j], $arr11);
								} // end find
								
								if ($j==18){ // find bank
									$value[$j]=findArray($value[$j], $arr13);
								} // end find
							}
						
							$query="update `tbempinfa` set `empid`='".$value[0]."', ";
							
							if($firstname==""){
								$firstname=$r['firstname'];
							}
							$query.="`firstname`='$firstname',";
							
							if($midname==""){
								$midname=$r['midname'];
							}
							$query.="`midname`='$midname',";
							
							if($lastname==""){
								$lastname=$r['lastname'];	
							}
							$query.="`lastname`='$lastname',";
							
							if($value[3]==""){
								$value[3]=$r['taxid'];
							}
							$query.="`taxid`='".$value[3]."',";
							
							if($value[4]=="" || $value[4]=="0000-00-00"){
								$value[4]=$r['registerdate'];
							}
							$query.="`registerdate`='".$value[4]."',";
							
							if($value[5]==""){
								$value[5]=$r['jamsostek'];
							}
							$query.="`jamsostek`='".$value[5]."',";
							
							if($value[6]=="" || $value[6]=="0000-00-00"){
								$value[6]=$r['registerdatejamsostek'];
							}
							$query.=" `registerdatejamsostek`='".$value[6]."',";
							
							if($value[7]==""){
								$value[7]=$r['bpjs'];
							}
							$query.="`bpjs`='".$value[7]."',";
							
							if($value[8]=="" || $value[8]=="0000-00-00"){
								$hireDate=$r['registerdatebpjs'];
							}
							$query.="`registerdatebpjs`='".$value[8]."',";
							
							if($value[9]==""){
								$value[9]=$r['currid'];
							}
							$query.="`currid`='".$value[9]."',";
							
							if($salary==""){
								$salary=$r['salary'];
							}
							$query.="`salary`='".$salary."',";
							
							if($value[11]==""){
								$value[11]=$r['paygrpid'];
							}
							$query.="`paygrpid`='".$value[11]."',";
							
							if($value[12]==""){
								$value[12]=$r['astekcalc'];
							}
							$query.=" `astekcalc`='".$value[12]."',";
							
							if($value[13]==""){
								$value[13]=$r['taxmethodid'];
							}
							$query.="`taxmethodid`='".$value[13]."',";
							
							if($value[14]==""){
								$value[14]=$r['tunjangankendaraan'];
							}
							$query.="`tunjangankendaraan`='".$value[14]."',";
							
							if($value[15]==""){
								$value[15]=$r['tunjangankomunikasi'];
							}
							$query.="`tunjangankomunikasi`='".$value[15]."',";
							
							if($value[16]==""){
								$value[16]=$r['paythrid'];
							}
							$query.="`paythrid`='".$value[16]."',";
							
							if($value[17]==""){
								$value[17]=$r['typepayment'];
							}
							$query.="`typepayment`='".$value[17]."',";
							
							if($value[18]==""){
								$value[18]=$r['bankid'];
							}
							$query.="`bankid`='".$value[18]."',";
							
							if($value[19]==""){
								$value[19]=$r['accnumber'];
							}
							$query.="`accnumber`='".$value[19]."',";
							
							if($value[20]==""){
								$value[20]=$r['accname'];
							}
							$query.="`accname`='".$value[20]."',";
							
							$query.="`updated`='$now', `username`='$keico_username' where `empid`='$value[0]'";
						}
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
							$y=date("Y");
							$date=$y."-01-01";
							
							$sql="select * from `tbempprssalarya` where `empid`='".trim($value[0])."'";
							$sql=@sql_query($sql);
							$r=@sql_fetch_array($sql);	
							if(!$r){
								$querys="INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`, `date`, `status`) ";
								$querys.=" VALUES ('".$value[0]."', '$salary', '$salary', '$date','1')";
								sql_query($querys);
							}
							
							if(!empty($value[2])){		
								$status=findArray($value[2],$arr12);				  
							  	$ceksts = "select * from `tbemptaxstatusa` where `empid`='".$value[0]."' and `datet`='$date'";
								$qsts = sql_query($ceksts);	
							  	$rsts = sql_fetch_array($qsts);
								
								if(!$rsts){
									$query="INSERT INTO `tbemptaxstatusa` (`empid`, `maritalcid`, `datet`, `updated`, `username`) ";
									$query.="VALUES ('$value[0]','$status','$date','$now','$keico_username')";
								}else{
									$query="UPDATE `tbemptaxstatusa` set `maritalcid`='$status', `updated`='$now', 
											`username`='$keico_username' where `empid`='$rsts[empid]' and `datet`='$rsts[datet]'";
								}
								sql_query($query);
							}
						}else{
							$no++;	
						}	
					}
				}elseif($toprocess=="Education"){
					$query="";
					$hal="Import Data Education";
					
					if(!empty($value[0])){
						$query="select * from `tbempeducationa` where `empid`='".trim($value[0])."' and `eduid`='$value[1]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempeducationa` (`empid`, `eduid`, `certificate`, `datefr`, `datetl`, ";// setelah data dibaca, sisipkan ke dalam tabel	
							$query.="`placee`, `schooln`, `descr`, `major`,`score`,`negara`,`beforescore`,`oldunit`,`updated`,`username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=12;$j++){
							if ($j==1){ // cari level education
								$value[$j]=findArray($value[$j], $arr);
								$schoolLevel=$value[$j];
							}
							
							if ($j==2){ // find datefr
								$value[$j]=formatDate($value[$j]);
								$datefr=$value[$j];
							} // end find
							
							if ($j==3){ // find datetl
								$value[$j]=$value[$j];
								$datetl=$value[$j];
							} // end find
							
							if ($j==4){ // school name
								$value[$j]=$value[$j];
								$schoolName=$value[$j];		
							} // end find
							
							if ($j==5){ // School Address
								$value[$j]=$value[$j];
								$schoolAddress=$value[$j];	
							} // end find
							$kotakab="";
							if ($j==6){ // Certificate
								$S="SELECT * FROM `tbtkotakab` WHERE `namakabupaten` LIKE '%".$value[6]."'";
								$Q=sql_query($S);
								$D=sql_fetch_array($Q);
								$kotakab=$D['kodeprovinsi'];
							} // end find
							
							if ($j==7){ // Descr
								$value[$j]=$value[$j];
								$descr=$value[$j];
							} // end find
						}
						
						$query.="'".$value[0]."','".$value[1]."','".$value[8]."','".$value[2]."','".$value[3]."','".$kotakab."','".$value[4]."','".$value[9]."','".$value[5]."','".$value[10]."','".$value[7]."','".$value[11]."','".$value[12]."',";
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempeducationa` set `empid`='".$value[0]."', ";
							
							if($schoolLevel==""){
								$schoolLevel=$r['eduid'];
							}
							$query.="`eduid`='$schoolLevel',";
							
							if($datefr==""){
								$datefr=$r['datefr'];
							}						
							$query.="`datefr`='$datefr',";
							
							if($datetl==""){
								$datetl=$r['datetl'];
							}
							$query.="`datetl`='$datetl',";
							
							if($schoolName==""){
								$schoolName=$r['schooln'];
							}
							$query.="`schooln`='$schoolName',";
							
							if($schoolAddress==""){
								$schoolAddress=$r['placee'];
							}
							$query.="`placee`='$schoolAddress',";
							
							if($certificate==""){
								$certificate=$r['certificate'];
							}
							$query.="`certificate`='$certificate',";
							
							if($descr==""){
								$descr=$r['descr'];
							}
							$query.="`descr`='$descr'";
							
							$query.=" WHERE `empid`='".$r['empid']."'";
						}
						echo $query;
						$hasil = @sql_query($query);
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
					
				}elseif($toprocess=="4"){
					$query="";
					$hal="Import Data Family";
					
					if(!empty($value[0])){
						$query="select * from `tbempfamilya` where `empid`='".trim($value[0])."' and `status_family`='$value[2]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `born`, `sex`, `telpnum`, ";
							$query.="`tgl_input`, `updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=5;$j++){
							if ($j==3){ // find borndate
								$value[$j]=formatDate($value[$j]);
							} // end find
							
							if ($j==4){ // find gender
								$value[$j]=findArray($value[$j],$arr9);
							} // end find
							
							if ($ket==0){//Input
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempfamilya` set `empid`='".$value[0]."', ";
							
							if($value[1]==""){
								$value[1]=$r['name_family'];
							}
							$query.="`name_family`='$value[1]',";
							
							if($value[2]==""){
								$value[2]=$r['status_family'];
							}
							$query.="`status_family`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['born'];
							}
							$query.="`born`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['sex'];
							}
							$query.="`sex`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['telpnum'];
							}
							$query.="`telpnum`='$value[5]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."' 
										and `status_family`='".$r['status_family']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="5"){
					
					$query="";
					$hal="Import Data Emergency";
					
					if(!empty($value[0])){
						$query="select * from `tbempemergencya` where `empid`='".trim($value[0])."'	and `status_family`='$value[2]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if(!$r){						
							$query="INSERT INTO `tbempemergencya` (`empid`, `name_family`, `status_family`, `address`, `telpnum`, ";
							$query.="`born`, `sex`, `descr`, `updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=7;$j++){
							if ($j==5){ // find borndate
								$value[$j]=formatDate($value[$j]);
							} // end find
							
							if ($j==6){ // find gender
								$value[$j]=findArray($value[$j],$arr9);
							} // end find
							
							if ($ket==0){//Input
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempemergencya` set `empid`='".$value[0]."', ";
							
							if($value[1]==""){
								$value[1]=$r['name_family'];
							}
							$query.="`name_family`='$value[1]',";
							
							if($value[2]==""){
								$value[2]=$r['status_family'];
							}
							$query.="`status_family`='$value[2]',";
							
							if($value[3]==""){
								$value[3]=$r['address'];
							}
							$query.="`address`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['telpnum'];
							}
							$query.="`telpnum`='$value[4]',";
							
							if($value[5]=="" || $value[5]=="0000-00-00"){
								$value[5]=$r['born'];
							}
							$query.="`born`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['sex'];
							}
							$query.="`sex`='$value[6]',";
							
							if($value[7]==""){
								$value[7]=$r['descr'];
							}
							$query.="`descr`='$value[7]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `status_family`='".$r['status_family']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="6"){
					
					$query="";
					$hal="Import Data Experience";
					
					if(!empty($value[0])){
						$value[3]=formatDate($value[3]);
						$query="select * from `tbempexprhista` where `empid`='".trim($value[0])."'	and `datefr`='$value[3]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempexprhista` (`empid`, `company`, `address`, `datefr`, `datetl`, ";
							$query.="`lastposition`, `reason`, `descr`, `updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=7;$j++){
							if ($j==4){ // find date
								$value[$j]=formatDate($value[$j]);
							} // end find
							
							if ($ket==0){//Input
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempexprhista` set `empid`='".$value[0]."', ";
							
							if($value[1]==""){
								$value[1]=$r['company'];
							}
							$query.="`company`='$value[1]',";
							
							if($value[2]==""){
								$value[2]=$r['address'];
							}
							$query.="`address`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['datefr'];
							}
							$query.="`datefr`='$value[3]',";
							
							if($value[4]=="" || $value[4]=="0000-00-00"){
								$value[4]=$r['datetl'];
							}
							$query.="`datetl`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['lastposition'];
							}
							$query.="`lastposition`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['reason'];
							}
							$query.="`reason`='$value[6]',";
							
							if($value[7]==""){
								$value[7]=$r['descr'];
							}
							$query.="`descr`='$value[7]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `company`='".$r['company']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="7"){
					$query="";
					$hal="Import Data Mistake";
					
					if(!empty($value[0])){
						$value[3]=formatDate($value[3]);
						$query="select * from `tbempmistakea` where `empid`='".trim($value[0])."'	and `datem`='$value[3]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `letterno`, `datem`, `descr`, ";
							$query.="`updated`, `username`) VALUES (";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=0;$j<=4;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempmistakea` set `empid`='".$value[0]."', ";
							
							if($value[1]==""){
								$value[1]=$r['warndescr'];
							}
							$query.="`warndescr`='$value[1]',";
							
							if($value[2]==""){
								$value[2]=$r['letterno'];
							}
							$query.="`letterno`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['datem'];
							}
							$query.="`datem`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['descr'];
							}
							$query.="`descr`='$value[4]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `datem`='".$r['datem']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="8"){
					
					$query="";
					$hal="Import Data Language";
					
					if(!empty($value[0])){
						$value[2]=findArray($value[2],$arr14);
						$value[3]=findArray($value[3],$arr15);
						$query="select * from `tbemplanguagea` where `empid`='".trim($value[0])."'	and `langid`='$value[2]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if(!$r){						
							$query="INSERT INTO `tbemplanguagea` (`empid`, `langid`, `authority`, `passiveval`, `activeval`, ";
							$query.="`descr`, `weighting`, `updated`, `username`) VALUES ( '$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=7;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbemplanguagea` set `empid`='".$value[0]."', ";
							if($value[2]==""){
								$value[2]=$r['langid'];
							}
							$query.="`langid`='$value[2]',";
							
							if($value[3]==""){
								$value[3]=$r['authority'];
							}
							$query.="`authority`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['passiveval'];
							}
							$query.="`passiveval`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['activeval'];
							}
							$query.="`activeval`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['descr'];
							}
							$query.="`descr`='$value[6]',";
							
							if($value[7]==""){
								$value[7]=$r['weighting'];
							}
							$query.="`weighting`='$value[7]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `langid`='".$r['langid']."'";
						}
						
						$hasil = @sql_query($query);
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="9"){
					
					$query="";
					$hal="Import Data Training";
					
					if(!empty($value[0])){
						$value[3]=formatDate($value[3]);
						$value[4]=formatDate($value[4]);
						$query="select * from `tbemptraininga` where `empid`='".trim($value[0])."' and `typetra`='$value[5]' 
								and `datefr`='$value[3]' and `datetl`='$value[4]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){					
							$query="INSERT INTO `tbemptraininga` (`empid`, `topic`, `datefr`, `datetl`, `typetra`, ";
							$query.="`address`, `provider`, `descr`, `updated`, `username`) VALUES ( '$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=8;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbemptraininga` set `empid`='".$value[0]."', ";
							
							if($value[2]==""){
								$value[2]=$r['topic'];
							}
							$query.="`topic`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['datefr'];
							}
							$query.="`datefr`='$value[3]',";
							
							if($value[4]=="" || $value[4]=="0000-00-00"){
								$value[4]=$r['datetl'];
							}
							$query.="`datetl`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['typetra'];
							}
							$query.="`typetra`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['address'];
							}
							$query.="`address`='$value[6]',";
							
							if($value[7]==""){
								$value[7]=$r['provider'];
							}
							$query.="`provider`='$value[7]',";
							
							if($value[8]==""){
								$value[8]=$r['descr'];
							}
							$query.="`descr`='$value[8]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `typetra`='".$r['typetra']."' and `datefr`='".$r['datefr']."' and `datetl`='".$r['datetl']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="10"){
					
					$query="";
					$hal="Import Data Skill";
					
					if(!empty($value[0])){
						$value[2]=findArray($value[2],$arr16);
						$query="select * from `tbempskillsa` where `empid`='".trim($value[0])."' and `skills`='$value[2]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempskillsa` (`empid`, `skills`, `descr`, `weighting`, ";
							$query.="`updated`, `username`) VALUES ('$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=4;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempskillsa` set `empid`='".$value[0]."', ";
							
							if($value[2]==""){
								$value[2]=$r['skills'];
							}
							$query.="`skills`='$value[2]',";
							
							if($value[3]==""){
								$value[3]=$r['descr'];
							}
							$query.="`descr`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['weighting'];
							}
							$query.="`weighting`='$value[4]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `skills`='".$r['skills']."'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
							$cek = "select * from `tbtskilla` where `descr`='$value[2]'";
							$qcek = @mysql_query($cek);
							$dcek = @mysql_fetch_array($qcek);
							if($dcek==0){
								@mysql_query("insert into `tbtskilla` (`skillid`, `descr`, `updated`, `username`) VALUES 
												('$date', '$value[2]', '$now', '$keico_username')");
							}
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="11"){
					
					$query="";
					$hal="Import Data Test Result";
					
					if(!empty($value[0])){
						$value[2]=findArray($value[2],$arr16);
						$value[3]=formatDate($value[3]);
						$query="select * from `tbemprecrslta` where `empid`='".trim($value[0])."'  AND `applayfor`='$value[2]' AND ";
						$query.="`daterecr`='$value[3]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if(!$r){						
							$query="INSERT INTO `tbemprecrslta` (`empid`, `applayfor`, `daterecr`, ";
							$query.="`iqtest`, `technicaltest`, `personality`, `varcharacteristic`, `finalresult`, ";
							$query.="`updated`, `username`) VALUES ('$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=8;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbemprecrslta` set `empid`='".$value[0]."', ";
							
							if($value[2]==""){
								$value[2]=$r['applayfor'];
							}
							$query.="`applayfor`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['daterecr'];
							}
							$query.="`daterecr`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['iqtest'];
							}
							$query.="`iqtest`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['technicaltest'];
							}
							$query.="`technicaltest`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['personality'];
							}
							$query.="`personality`='$value[6]',";
							
							if($value[7]==""){
								$value[7]=$r['varcharacteristic'];
							}
							$query.="`varcharacteristic`='$value[7]',";
							
							if($value[8]==""){
								$value[8]=$r['finalresult'];
							}
							$query.="`finalresult`='$value[8]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."'
										and `applayfor`='".$r['applayfor']."' and `daterecr`='".$r['daterecr']."' ";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="12"){
					
					$query="";
					$hal="Import Data Contract";
					
					if(!empty($value[0])){
						$qry=@sql_fetch_array(@sql_query("select * from `tbempinfa` where `empid`='$value[0]'"));
						$nocontract=date("YmdHis");
						$value[2]=formatDate($value[2]);
						$value[3]=formatDate($value[3]);
						$value[4]=formatDate($value[4]);
						$query="select * from `tbempappointltra` where `empid`='".trim($value[0])."'  AND `datet`='$value[2]' AND ";
						$query.="`datefr`='$value[3]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempappointltra` (`nocontract`, `titleid`, `empid`, `datet`, `datefr`, ";
							$query.="`datetl`, `empstsid`, `descr`, `updated`, `username`) VALUES ('$nocontract', '$qry[positionid]',
									'$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=6;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempappointltra` set `empid`='".$value[0]."', ";
							
							if($value[2]=="" || $value[2]=="0000-00-00"){
								$value[2]=$r['datet'];
							}
							$query.="`datet`='$value[2]',";
							
							if($value[3]=="" || $value[3]=="0000-00-00"){
								$value[3]=$r['datefr'];
							}
							$query.="`datefr`='$value[3]',";
							
							if($value[4]=="" || $value[4]=="0000-00-00"){
								$value[4]=$r['datetl'];
							}
							$query.="`datetl`='$value[4]',";
							
							if($value[5]==""){
								$value[5]=$r['empstsid'];
							}
							$query.="`empstsid`='$value[5]',";
							
							if($value[6]==""){
								$value[6]=$r['descr'];
							}
							$query.="`descr`='$value[6]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `nocontract`='$r[nocontract]' and 
										`empid`='".$r['empid']."' AND `datet`='$r[datet]' AND `datefr`='$r[datefr]'";
						}
						
						$hasil = @sql_query($query);
						
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
							
							if($value[5]=="2,Permanent"){
								@sql_query("UPDATE `tbempinfa` set `empstsid`='$value[5]' where `empid`='$value[0]'");	
							}
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="13"){
					
					$query="";
					$hal="Equipment";
					
					if(!empty($value[0])){
						$now = date("Y-m-d");
						$toolname = $value[2];
						$quantity = $value[3];
						
						$qr=@sql_fetch_array(@sql_query("select * from `tbempinfa` where `empid`='$value[0]'"));
						$title = $qr['titleid'];
						
						$qry=@sql_fetch_array(@sql_query("select * from `tbequipment` where `toolname`='$value[2]'"));
						$toolid = $qry['toolid'];
						$ownership = $qry['ownership'];
						$category = $qry['category'];
						$condition = $qry['condition'];
						
						$query="select * from `tbequipempneed` where `empid`='".trim($value[0])."'  AND `toolid`='$toolid' AND ";
						$query.="`toolname`='$toolname'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if(!$r){						
							$query="INSERT INTO `tbequipempneed` (`toolid`, `toolname`, `quantity`, `category`, `condition`, ";
							$query.="`ownership`, `title`, `empid`, `dated`, `username`) VALUES ('$toolid',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=3;$j++){
							if ($ket==0){
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$category', '$condition', '$ownership', '$title', '$value[0]', '$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbequipempneed` set `empid`='".$value[0]."', ";
							
							if($value[2]==""){
								$value[2]=$r['toolname'];
							}
							$query.="`toolname`='$value[2]',";
							
							if($value[3]==""){
								$value[3]=$r['quantity'];
							}
							$query.="`quantity`='$value[3]',";
							
							if($category==""){
								$category=$r['category'];
							}
							$query.="`category`='$category',";
							
							if($condition==""){
								$condition=$r['condition'];
							}
							$query.="`condition`='$condition',";
							
							if($ownership==""){
								$ownership=$r['ownership'];
							}
							$query.="`ownership`='$ownership',";
							
							$query.=" `dated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."' 
										AND `toolname`='$r[toolname]'";
						}
						
						$hasil = @sql_query($query);
						
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
					}
				}elseif($toprocess=="14"){
					
					$query="";
					$hal="Import Data Other";
					
					if(!empty($value[0])){
						$value[2]=formatDate($value[2]);
						$query="select * from `tbempothera` where `empid`='".trim($value[0])."'  AND `dateo`='$value[2]' and ";
						$query.="`about`='$value[3]'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){						
							$query="INSERT INTO `tbempothera` (`empid`, `dateo`, `about`, ";
							$query.="`descr`, `updated`, `username`) VALUES ('$value[0]',";
							$ket=0;
						}else{
							$ket=1;
						}
						
						for ($j=2;$j<=4;$j++){
							if ($ket==0){//Input
								$query.="'".$value[$j]."', ";
							}
						}
						
						if ($ket==0){
							$query.="'$now', '$keico_username')";
						}else if ($ket==1){
							$query="update `tbempothera` set `empid`='".$value[0]."', ";
							
							if($value[2]=="" || $value[2]=="0000-00-00"){
								$value[2]=$r['dateo'];
							}
							$query.="`dateo`='$value[2]',";
							
							if($value[3]==""){
								$value[3]=$r['about'];
							}
							$query.="`about`='$value[3]',";
							
							if($value[4]==""){
								$value[4]=$r['descr'];
							}
							$query.="`descr`='$value[4]',";
							
							$query.=" `updated`='$now', `username`='$keico_username' WHERE `empid`='".$r['empid']."' AND 
										`dateo`='$r[dateo]' AND `about`='$r[about]'";
						}
						
						$hasil = @sql_query($query);
					
						// jika proses insert data sukses, maka counter $sukses bertambah
						// jika gagal, maka counter $gagal yang bertambah
						if ($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}elseif($toprocess=="Negara/Provinsi/Kota/Kabupaten"){
					for ($i=2; $i<=$highestRow; $i++){
						$value=array();
						
						for ($col = 0; $col < $highestColumnIndex; $col++) {
						   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
						   $value[] = $cell->getValue();
						}
							$empid=$value[0];
							$kodenegara=$value[2];
							$kodeprovinsi=$value[3];
							$kodekabupaten=$value[4];
							$S="select * from `tbemppersinfa` WHERE `empid`='$empid'";
							$Q=sql_query($S);
							$D=sql_fetch_array($Q);
							
							if($D){
								$yes++;
								if($kodenegara<>""){
									sql_query("UPDATE `tbemppersinfa` SET `negara`='$kodenegara' WHERE `empid`='$empid'");
								}
								if($kodeprovinsi<>""){
									sql_query("UPDATE `tbemppersinfa` SET `provinsi`='$kodeprovinsi' WHERE `empid`='$empid'");
								}
								if($kodekabupaten<>""){
									sql_query("UPDATE `tbemppersinfa` SET `kotakab`='$kodekabupaten' WHERE `empid`='$empid'");
								}
							//}else{
							}else{
								$yes++;
								sql_query("INSERT INTO `tbemppersinfa` (`empid`,`negara`,`provinsi`,`kotakab`) VALUES ('$empid','$kodenegara','$kodeprovinsi','$kodekabupaten')");
							}
						}
						$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
						echo $msg;
					
				}
			}
			$prc=1; 
		}
	}
	//function
	function findArray($value, $arr){
		$str=strtolower($value);
		$find=array_search($str, $arr["id"]);
		
		if($find > 0){
			if($find > 0) $str=$arr["full"][$find];
		} else {
			$find=array_search($str, $arr["name"]);
			
			if($find > 0){
				if($find > 0) $str=$arr["full"][$find];
			} else {
				$find=array_search($str, $arr["str"]);	
				if($find > 0) $str=$arr["full"][$find]; else $str=$value;
			}
		}
		return $str;
	}
	//
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		
		return $value;
	}
	
	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="125" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										$arr=array(1 => "Master_Employee","Salary_Employee","Education","Family", "Emergency", 
													"Experience", "Mistake", "Language", "Training", "Skill", "Test_Result",
													"Contract", "Equipment", "Other","Negara/Provinsi/Kota/Kabupaten");
										for ($i=1; $i <= count($arr); $i++){
											$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
												echo "<option value=\"$arr[$i]\" $ya> $arr[$i]</option>";
										}
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input type="button" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
			<script>
				$(document).ready(function(e) {
					$("input[name='download1']").click(function(){
						var target=$("select[name='toprocess']").val();
						// alert(target);
						if(target=="Negara/Provinsi/Kota/Kabupaten"){
							window.open('settings.php?menu=expbenefitbik.php', '_blank');
						}else{
							if(target != ""){
								window.open('settings.php?menu=tbtexporta.php&target=' + target, '_blank');
							} else {
								alert('Please select criteria first.');	
							}
						}
					});
				});
			</script>
		</body>
		<!--END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>