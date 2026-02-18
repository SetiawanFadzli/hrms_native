<?php
	include "function_file/function_getsys.php";
	include "function_file/function_importexcell.php";
	getSystem();

	$valuemenu="tbempimpexca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}
	
	
	$toprocess=$_POST["toprocess"];
	$ya1="";
	$ya2="";
	$ya3="";
	$ya4="";
	$ya5="";
	$ya6="";
	$ya7="";
	$ya8="";
	$ya9="";
	$ya10="";
	$ya11="";
	if ($toprocess==2){
		$ya2="selected";
	}else if($toprocess==1){
		$ya1="selected";
	}else if($toprocess==3){
		$ya3="selected";
	}else if($toprocess==4){
		$ya4="selected";
	}else if($toprocess==5){
		$ya5="selected";
	}else if($toprocess==6){
		$ya6="selected";
	}else if($toprocess==7){
		$ya7="selected";
	}else if($toprocess==8){
		$ya8="selected";
	}else if($toprocess==9){
		$ya9="selected";
	}else if($toprocess==10){
		$ya10="selected";
	}else if($toprocess==11){
		$ya11="selected";
	}		
	
	if($_POST["download1"]){
		$myfile="example/test result.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download2"]){
		$myfile="example/Contract.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download3"]){
		$myfile="example/Emergency.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download4"]){
		$myfile="example/Family.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download5"]){
		$myfile="example/education.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if($_POST["download6"]){
		$myfile="example/certificate.xls";
		
		echo "<script language=\"javascript\">window.open('$myfile', '_blank');</script>";
	}else if ($_POST["process"]){
		// Company List
		$companyid=array();
		$companyname=array();
		$companyid2=array();
		$companyname2=array();
		$fnd=0;
		$query="select * from `tbtcompanya`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$companyid[$fnd]=$r['companyid'];
			$companyname[$fnd]=$r['companyname'];
			$companyid2[$fnd]=strtolower($r['companyid']);
			$companyname2[$fnd]=strtolower($r['companyname']);
		}
		
		// End Company List
		
		// Division List
		$divid=array();
		$divname=array();
		$divid2=array();
		$divname2=array();
		$divisidetail=array();
		$fnd=0;
		$query="select * from `tbtdivisiona`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$divid[$fnd]=$r['divisionid'];
			$divname[$fnd]=$r['divisionname'];
			$divid2[$fnd]=strtolower($r['divisionid']);
			$divname2[$fnd]=strtolower($r['divisionname']);
			$divisidetail[$fnd]=strtolower($r['divisionname']."^_^".$r['branchfrid']);
		}
		// End Division List
		
		// Department List
		$deptid=array();
		$deptname=array();
		$deptid2=array();
		$deptname2=array();
		$deptdetail=array();
		$fnd=0;
		$query="select * from `tbtdepta`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$deptid[$fnd]=$r['deptid'];
			$deptname[$fnd]=$r['deptname'];
			$deptid2[$fnd]=strtolower($r['deptid']);
			$deptname2[$fnd]=strtolower($r['deptname']);
			$deptdetail[$fnd]=strtolower($r['deptname']."^_^".$r['companyid']."^_^".$r['branchfrid']);
		}
		// End Department List
		
		// Position List
		$posid=array();
		$posname=array();
		$posid2=array();
		$posname2=array();
		$ketemu=0;
		$query_pos="select * from `tbtpositiona` order by positionid asc";
		$exec=sql_query($query_pos);
		while($data_pos=sql_fetch_array($exec)){
			$ketemu++;
			$posid[$ketemu]=$data_pos['positionid'];
			$posname[$ketemu]=$data_pos['descr'];
			$posid2[$ketemu]=strtolower($data_pos['positionid']);
			$posname2[$ketemu]=strtolower($data_pos['descr']);
			
		}
		
		// End Position List
		
		// Title List
		$titleid=array();
		$titlename=array();
		$titleid2=array();
		$titlename2=array();
		$titledetail=array();
		$fnd=0;
		$query="select * from `tbttitlea`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$titleid[$fnd]=$r['titleid'];
			$titlename[$fnd]=$r['titlename'];
			$titleid2[$fnd]=strtolower($r['titleid']);
			$titlename2[$fnd]=strtolower($r['titlename']);
			$titledetail[$fnd]=strtolower($r['titlename']."^_^".$r['companyid']."^_^".$r['division']."^_^".$r['branchfrid']);
		}
		// End Title List
		
		// Employee Status List
		$stid=array();
		$stname=array();
		$stid2=array();
		$stname2=array();
		$stids=array(1=>"1","2","3");
		$stnames=array(1=>"Contract","Permanent","Not Active");
		for ($i=1;$i<=3;$i++){
			$stid[$i]=$stids[$i];
			$stname[$i]=$stnames[$i];
			$stid2[$i]=strtolower($stids[$i]);
			$stname2[$i]=strtolower($stnames[$i]);
		}
		// End Employee Status List
		
		// Employee Category List
		$catid=array();
		$catname=array();
		$catids=array(1=>"1","2","3","4");
		$catnames=array(1=>"Monthly","Daily","Honorer","Expatriat");
		for ($i=1;$i<=4;$i++){
			$catid[$i]=$catids[$i];
			$catname[$i]=$catnames[$i];
			$catid2[$i]=strtolower($catids[$i]);
			$catname2[$i]=strtolower($catnames[$i]);
		}
		// End Employee Category List
		
		// Currency List
		$currid=array();
		$currname=array();
		$currid2=array();
		$currname2=array();
		$fnd=0;
		$query="select * from `tbtcurrencya`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$currid[$fnd]=$r['currid'];
			$currname[$fnd]=$r['currname'];
			$currid2[$fnd]=strtolower($r['currid']);
			$currname2[$fnd]=strtolower($r['currname']);
		}
		
		

		// End Currency List
		
		// Tax Method List
		$taxid=array();
		$taxname=array();
		$taxid2=array();
		$taxname2=array();
		$taxids=array(1=>"1","2");
		$taxnames=array(1=>"Gross","Gross Up");
		for ($i=1;$i<=2;$i++){
			$taxid[$i]=$taxids[$i];
			$taxname[$i]=$taxnames[$i];
			$taxid2[$i]=strtolower($taxids[$i]);
			$taxname2[$i]=strtolower($taxnames[$i]);
		}
		// End Tax Method List
		
		// Tax Status List
		$marid=array();
		$marname=array();
		$marid2=array();
		$marname2=array();
		$marids=array(1=>"1","2","3","4","5","6","7","8");
		$marnames=array(1=>"S0","K0","K1","K2","K3","TK1","TK2","TK3");
		for ($i=1;$i<=count($marids);$i++){
			$marid[$i]=$marids[$i];
			$marname[$i]=$marnames[$i];
			$marid2[$i]=strtolower($marids[$i]);
			$marname2[$i]=strtolower($marnames[$i]);
		}
		// End Tax Method List
		
		// Bank List
		$bankid=array();
		$bankname=array();
		$bankid2=array();
		$bankname2=array();
		$fnd=0;
		$query="select * from `tbtbanka`";
		$mysql=sql_query($query);
		while ($r=sql_fetch_array($mysql)){
			$fnd++;
			$bankid[$fnd]=$r['bankid'];
			$bankid2[$fnd]=strtolower($r['bankid']);
			$bankname[$fnd]=$r['bankname'];
			$bankname2[$fnd]=strtolower($r['bankname']);
		}
		// End Bank List
		
		// list shift Group
		$Shift=array();
		$Shift2=array();
		$get=0;
		$query_sht="select distinct(shiftgroup) from `tbtshifta`";
		$exec_sht=sql_query($query_sht);
		while($data_sht=sql_fetch_array($exec_sht)){
			$get++;
			$Shift[$get]=$data_sht['shiftgroup'];
			$Shift2[$get]=strtolower($data_sht['shiftgroup']);
		}
		
		// list Schedule
		$schedule=array();
		$schedule2=array();
		$int_sc=0;
		$query_schedule="select distinct(groupid) from `tbashfscha`";
		$pro_schedule=sql_query($query_schedule);
		while($sch=sql_fetch_array($pro_schedule)){
			$int_sc++;
			$schedule[$int_sc]=$sch['groupid'];
			$schedule2[$int_sc]=strtolower($sch['groupid']);
			
		}
		
		// array payroll componen
		$payroll=array();
		$payroll2=array();
		$payrolldetail=array();
		$fnd=0;
		$query="SELECT * FROM `tbpayleveltrka`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$fnd++;
			$payroll[$fnd]=$r['leveltrk'];
			$payroll2[$fnd]=strtolower($r['leveltrk']);
			$payrolldetail[$fnd]=strtolower($r['leveltrk']."^_^".$r['companyid']);
		}
		
		//overtime array
		$OT_Group=array();
		$OT_Group2=array();
		$fnd=0;
		$query="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$fnd++;
			$OT_Group[$fnd]=$r['payotid'];
			$OT_Group2[$fnd]=strtolower($r['payotid']);
		}
		
		// array transport
			$trans=array();
			$trans1=array();
			$fnd=0;
			$query="SELECT DISTINCT(`transgrp`) FROM `tbpaytransa`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$trans[$fnd]=$r['transgrp'];
				$trans1[$fnd]=strtolower($r['transgrp']);
			}
			
			// array Shift Allw
			$SHF_Allw=array();
			$SHF_Allw2=array();
			$fnd=0;
			$query="SELECT DISTINCT `shiftpaygrp` FROM `tbpayshift`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$SHF_Allw[$fnd]=$r['shiftpaygrp'];
				$SHF_Allw2[$fnd]=strtolower($r['shiftpaygrp']);
				
			}
			
			// array meal
			$makan=array();
			$makan1=array();
			$fnd=0;
			$query="SELECT DISTINCT(`mealgrp`) FROM `tbpaymeala`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$makan[$fnd]=$r['mealgrp'];
				$makan1[$fnd]=strtolower($r['mealgrp']);
			}
			
			// array Attendance
			$Attendance=array();
			$Attendance2=array();
			$fnd=0;
			$query="SELECT DISTINCT(`transgrp`) FROM `tbpayattendance`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$Attendance[$fnd]=$r['transgrp'];
				$Attendance2[$fnd]=strtolower($r['transgrp']);
			}
			
			
			// array Training
			$Training=array();
			$Training2=array();
			$fnd=0;
			$query="SELECT DISTINCT(`traininggrp`) FROM `tbpaytraining`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$Training[$fnd]=$r['traininggrp'];
				$Training2[$fnd]=strtolower($r['traininggrp']);
			}
			
			// array Point Hire
			$PointHire=array();
			$PointHire2=array();
			$fnd=0;
			$query="select distinct(name) as pointname from `tbtpointhire` order by name asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$fnd++;
				$PointHire[$fnd]=$r['pointname'];
				$PointHire2[$fnd]=strtolower($r['pointname']);
			}
			
			$arr_eduid=array();
			$arr_eduid2=array();
			$arr_eduname=array();
			$arr_eduname2=array();
			$int_edu=0;
			$qry_edu="select * from `tbteducationa` order by eduid asc";
			$exec_edu=sql_query($qry_edu);
			while($dt_edu=sql_fetch_array($exec_edu)){
				$int_edu++;
				$arr_eduid[$int_edu]=$dt_edu['eduid'];
				$arr_eduid2[$int_edu]=strtolower($dt_edu['eduid']);
				$arr_eduname[$int_edu]=$dt_edu['descr'];
				$arr_eduname2[$int_edu]=strtolower($dt_edu['descr']);
			}
			
			$arr_certificatid=array();
			$arr_certificatid2=array();
			$arr_certiname=array();
			$arr_certiname2=array();
			$int_certifi=0;
			$qry_cert="select * from `tbtcertifica` order by certificid asc";
			$exec_cert=sql_query($qry_cert);
			while($dt_cert=sql_fetch_array($exec_cert)){
				$int_certifi++;
				$arr_certificatid[$int_certifi]=$dt_cert['certificid'];
				$arr_certificatid2[$int_certifi]=strtolower($dt_cert['certificid']);
				$arr_certiname[$int_certifi]=$dt_cert['descr'];
				$arr_certiname2[$int_certifi]=strtolower($dt_cert['descr']);
			}
			
		
		$arrMenikah=array(1=>"1,Single","2,Married");
		$arrKawin=array(1=>"single","married");
		
		$genderid=array(1 => "1", "2");
		$gendernm=array(1 => "male", "female");
		
		$relid=array(1 => "1", "2", "3", "4", "5");
		$relnm=array(1 => "islam", "kristen", "khatolik","hindu", "budha");
		
		$bloods=array(1=>"-", "A", "B", "AB", "O");
		
		$nmmonth_ind=array(1=>"januari", "februari", "maret", "april", "mei", "juni", "juli", "agustus", 
							   "september", "oktober", "november", "desember");
			
		$nmmonth_eng=array(1=>"january", "february", "march", "april", "may", "june", "july", "august", 
							   "september", "october", "novemver", "december");
		
		$overtime=array(1=>"1,No","2,SPL","3,Auto");
		$overtime2=array(1=>"no","spl","auto");
		
		$arrCategory=array(1=>"I","II","Probation");
		$arrCategory2=array(1=>"i","ii","probation");
		
		$family=array(1 => "Children", "Father", "Husband", "Mother", "Siblings", "Wife","Uncle","Aunt");
		
			
		if($_POST['toprocess']==1){
			set_time_limit(3600);
			if (!empty($_FILES['files']['tmp_name']) || $_FILES['files']['type']=="application/vnd.ms-excel"){
				$data = new Spreadsheet_Excel_Reader($_FILES['files']['tmp_name']);
				$baris = $data->rowcount($sheet_index=0);
				//echo $baris;
				$yes = 0;
				$no=0;
				$EMPLOYEE="";
				$Resigndate=date("Y-m-d",mktime(0,0,0,date("m"),date("d"),date("Y")+5));
				$hal="Import Data Master And Personal Employee";
				for ($i=2; $i<=$baris; $i++){
					
					for ($j=1;$j<=76;$j++){
						$value[$j]=$data->val($i, $j);
						if(!empty($value[1])){
							if ($j==1) $empid=$value[$j];
							if ($j==2){ // Pecah Nama Jika Ada
								$names=array();
								$firstname=""; $midname=""; $lastname="";
								$names=explode(" ",$value[$j]);
								$firstname=$names[0];
								if (empty($names[2])){									
									$lastname=$names[1];
								}else{
									$midname=$names[1];
									for($k=2;$k<=count(names)+1;$k++){
										if($k>2){$lastname.=" ";}
										$lastname.=$names[$k];
									}
								}
							}	
								
							if ($j==3) $applayfor = $value[$j];
							if ($j==4) $iqtest = $value[$j];
							if ($j==5) $technicaltest = $value[$j]; 
							if ($j==6) $personality = $value[$j]; 								
							if ($j==7) $characteristic = $value[$j];							
							if ($j==8) $finalresult = $value[$j]; 
							if ($j==9){ 
								$date = $value[$j];
								if(!empty($date)){
									$datepicker = date("Y-m-d",strtotime($value[$j]));
								}else{
									$datepicker = "";
								}
//								echo $datepicker;	
							}  
							
						}// end if empty
					}// end for kolom
					if(!empty($empid)){// && !empty($applayfor) && !empty($iqtest)&& !empty($technicaltest) && !empty($personality) && !empty($characteristic) && !empty(
					//$finalresult) && !empty($datepicker)){
						$query_infa="select * from `tbemprecrslta` where `empid`='$empid'";
						$proses_infa=sql_query($query_infa);
						$num_infa=sql_num_rows($proses_infa);
						if($num_infa > 0){
							$query="UPDATE `tbemprecrslta` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
							$query.="`applayfor`='$applayfor', `daterecr`='$datepicker', `iqtest`='$iqtest', `technicaltest`='$technicaltest', ";
							$query.="`personality`='$personality', `characteristic`='$characteristic', `finalresult`='$finalresult' WHERE ";
							$query.="`empid`='$empid'";	
						}else {
							$query="INSERT INTO `tbemprecrslta` (`empid`, `applayfor`, `daterecr`, ";
							$query.="`iqtest`, `technicaltest`, `personality`, `characteristic`, `finalresult`, `weighting`, ";
							$query.="`updated`, `username`) VALUES ('$empid', '$applayfor', '$datepicker', '$iqtest', ";
							$query.="'$technicaltest', '$personality', '$characteristic', '$finalresult', '$weight', '$now', ";
							$query.="'$keico_username')";   
						}
						//echo $query."</br>";
						$hasil = sql_query($query);
						if($hasil){
							$yes++;
						}else{
							$no++;	
						}
					}
				}// end for baris
				$prc=1;
			}// end file
			//echo $yes;
		}
		// end to process
	}
	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		if(!empty($EMPLOYEE)){
			echo "Employee Failed : ".$EMPLOYEE."<br /><br />";	
		}
		echo "<a href='tbempimpexca2.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again..";
		Log_User("-----", $hal, "-----");
	}else{
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee - Import MS. Excell to Data</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Import Data Employee From MS. Excel 2003 or Less</span></p><br />
<form action="tbempimpexca2.php" method="post" name="frmImp" enctype="multipart/form-data">
<table width="1000" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="93" height="25" valign="top"><strong>File Import</strong></td>
    <td width="267" height="25" valign="top"><input type="file" name="files" id="files"></td>
    <td width="620" rowspan="18"><table width="510" border="1" cellspacing="0" cellpadding="0" bordercolor="#FF0000">
      <tr>
        <td width="572" style="padding:0"><table width="504" border="1" cellspacing="2" cellpadding="2">
          <tr>
            <td width="492" style="line-height:20px"><strong>Format Needed :</strong><br />&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;<strong>Master Employee</strong><br>
              <div style="padding-left:20px"><table width="476" border="0" cellspacing="0" cellpadding="0" style="line-height:20px">
                <tr>
                  <td width="151">1. Emp ID</td>
                  <td width="157">12. Emp. Category</td>
                  <td width="168">23. EMail</td>
                </tr>
                <tr>
                  <td>2. Name</td>
                  <td>13. Group Shift</td>
                  <td>24. Bank ID 1</td>
                </tr>
                <tr>
                  <td>3. User ID</td>
                  <td>14. Schedule ID</td>
                  <td>25. No. Credit 1</td>
                </tr>
                <tr>
                  <td>4. Card ID</td>
                  <td>15. Annual Leave</td>
                  <td>26.&nbsp;Bank ID 2</td>
                </tr>
                <tr>
                  <td>5. Company ID</td>
                  <td>16. Leave Credit</td>
                  <td>27. No. Credit 2</td>
                </tr>
                <tr>
                  <td>6. Division ID</td>
                  <td>17. Max Credit</td>
                  <td>28. Bank ID 3</td>
                </tr>
                <tr>
                  <td>7. Dept ID</td>
                  <td>18. Jamsostek ID</td>
                  <td>29. No. Credit 3</td>
                </tr>
                <tr>
                  <td>8. Position ID</td>
                  <td>19. NPWP</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>9. Title ID</td>
                  <td>20. Currency</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>10. Hire Date</td>
                  <td>21.  Tax Method</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>11. Emp. Status</td>
                  <td>22. Marital Status</td>
                  <td>&nbsp;</td>
                </tr>
              </table>
              </div>
              <br />
              
            &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;<strong>Master Personal</strong>
            <div style="padding-left:20px">
              <table width="476" border="0" cellspacing="0" cellpadding="0" style="line-height:20px">
                <tr>
                  <td width="151">1. Emp ID</td>
                  <td width="157">8. No. HP</td>
                  <td width="168">15. Emergency Status</td>
                  </tr>
                <tr>
                  <td>2. Birthday&nbsp;</td>
                  <td>9. Weight</td>
                  <td>16. Emergency Address</td>
                  </tr>
                <tr>
                  <td>3. Home Town</td>
                  <td>10. Height</td>
                  <td>17. Emergency Telp</td>
                  </tr>
                <tr>
                  <td>4. Religion</td>
                  <td>11. Blood</td>
                  <td>18. Emergency Born Date</td>
                  </tr>
                <tr>
                  <td>5. Gender</td>
                  <td>12. Nationality</td>
                  <td>19. Emergency Gender</td>
                </tr>
                <tr>
                  <td>6. Current Address</td>
                  <td>13. Count Child</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>7. No. Telp</td>
                  <td>14. Emergency Name</td>
                  <td>&nbsp;</td>
                </tr>
              </table>
            </div></td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr valign="top">
    <td><strong>To</strong></td>
    <td>
      <select name="toprocess" id="toprocess">
        <option value="1" <?php echo $ya1;?>>Employee - Test Result</option>
        </select>
    </td>
    </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td><input type="submit" name="process" id="process" value="process"></td>
    </tr>
  <tr>
    <td height="15"></td>
    <td></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>
    <input type="submit" name="download1" id="download1" value="  Download Example Test Result  "></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

</form>
</body>
<?php }?>
</html>