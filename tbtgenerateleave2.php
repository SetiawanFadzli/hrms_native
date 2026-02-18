<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================	
	
	if ($_GET['select']=='selectempid') {
		$empid = $_GET['empid'];
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid = $_POST['deptid'];
		$tahun = $_POST['tahun'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];
	}else if ($_POST['generate'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$tahun=$_POST['tahun'];
		if($_POST['generate']){
		set_time_limit(3600);
		
		//include PHPExcel library
		
		
		
		$fileType = 'Excel5';
		$fileName = 'example/annual.xls';
		
		//load Excel template file
		$objReader = PHPExcel_IOFactory::createReader($fileType);
		$objPHPExcel = $objReader->load($fileName);
		$sheet = $objPHPExcel->getSheet();
	
		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN,
				'color' => array('argb' => 'FF000000'),
				 ),
		  	 ),
			);

			
			$datepicker=date("Y-m-d",mktime(0,0,0,1,1,$tahun));
			$tgl_akhir=cal_days_in_month(CAL_GREGORIAN,12,$tahun);
			$datepicker2=date("Y-m-d",mktime(0,0,0,12,$tgl_akhir,$tahun));
			$new_date=date("Y-m-d",mktime(0,0,0,4,1,$tahun));
			$SQL_WHERE="";
		
			if(!empty($companyid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`companyid`='$companyid'";
			}
			if(!empty($divisionid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`divisionid`='$divisionid'";
			}
			
			if(!empty($deptid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`deptid`='$deptid'";
			}
			
			if(!empty($datepicker) && !empty($datepicker2)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`hiredate` < '$datepicker2' ";
			}
			
			
			$DATA_EMP="";
			$YES=0;
			$NO=0;
			$record=1;
			$Query_Infa="select * from `hr_emp`.`tbempinfa` where  ".$SQL_WHERE." order by empid asc";
			//echo $Query_Infa;
			$execute=@mysql_query($Query_Infa);
			while($ada_infa=@mysql_fetch_array($execute)){
				$record++;
				$mulai++;
				$Employee=$ada_infa['empid'];
				$Employee_Name=$ada_infa['firstname'];
				$Employee_Name.=(!empty($ada_infa['midname']))?" ".$ada_infa['midname']:"";
				$Employee_Name.=(!empty($ada_infa['lastname']))?" ".$ada_infa['lastname']:"";
				$position= explode(",", $ada_infa['positionid']);
				$positionid =  $position[1];
				$hiredate=$ada_infa['hiredate'];
				$hiredate2= date("d F Y",strtotime($ada_infa['hiredate']));
				//echo $hiredate." ".$Employee."</br>";
				//Arr Leavecredits
				$Arr_Limit1=array();
				$Arr_Limit2=array();
				$Arr_Value=array();
				$QRY_Leave="select * from `hr_atts`.`tbtleavecredits` where `grade`='$ada_infa[positionid]' and ('$datepicker' between `datefr` and `datetl`) order by `datefr` limit 1 ";
				$Exec=@mysql_query($QRY_Leave);
				while($DT_Leave=@mysql_fetch_array($Exec)){
					for($x=1;$x<=10;$x++){
						if(!empty($DT_Leave['value'.$x])){
							$Arr_Limit1[$x]=$DT_Leave['limit_awal'.$x];
							$Arr_Limit2[$x]=$DT_Leave['limit_akhir'.$x];
							$Arr_Value[$x]=$DT_Leave['value'.$x];
						}
						
					}
				}	
				 $tgl=substr($hiredate,8,2);
				  if(intval($tgl) <=15){
					  $tambah=0;
				  }else {
					  $tambah=1;
				  }
				  $NEW_HIRE=date("Y-m-d",mktime(0,0,0,substr($hiredate,5,2) + $tambah,1,substr($hiredate,0,4)));
				  // Masa kerja 1
				  $Compare=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2)-1,substr($datepicker,0,4)));
				  $New_Comp=date("Y-m-d",mktime(0,0,0,substr($Compare,5,2),substr($Compare,8,2),substr($Compare,0,4)+1));
				 // echo $NEW_HIRE." <-new  ".$New_Comp." <-new comp ".$Compare." <-comp ".$hiredate." <-hire</br>";
				  if(strtotime($NEW_HIRE) > strtotime($Compare))$Compare=$New_Comp;
				  $Masa_Kerja=round((strtotime($Compare) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
				  $Tahun_kerja=round($Masa_Kerja / 12,2);
				  
				  // Masa Kerja2
				  $HIRE2=date("Y-m-d",mktime(0,0,0,substr($NEW_HIRE,5,2),1,substr($datepicker,0,4)));
				// echo $HIRE2." ".$New_Comp."</br>";
				  $Masa_Kerja2=round((strtotime($datepicker2) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
				  $Tahun_kerja2=round($Masa_Kerja2 / 12,2);
				  
				  $MAX=count($Arr_Value);
				  $annualeave=0;
				  for($y=1;$y<=count($Arr_Value);$y++){
					//echo $Tahun_kerja." masa ".$Masa_Kerja." limit ".$Arr_Limit1[$y]." - ".$Arr_Limit2[$y]." bulan ".$Bulan."</br>";
							
					 if($Tahun_kerja < $Arr_Limit1[1]){
						 if($Tahun_kerja2 <=$Arr_Limit1[1]){
							 $leave=round(($Masa_Kerja * $Arr_Value[1]) / 12,1) ;
							 $cek=strstr($leave,".");
							 if($cek){
								$pecah2=explode(".",$leave);
								if($pecah2[1] < 5){
									$nambah2=0;
								}else if($pecah2[1]==5){
									$nambah2=0.5;
								}else {
									$nambah2=1;
								}
								$leave=$pecah2[0] + $nambah2;
							} 
							$annualeave=$leave;
						 }else {
							 $annualeave=$Arr_Value[1];
						 }
						
						
						break; 
					 }else if($Tahun_kerja <=$Arr_Limit2[$y]){
						if($y < $MAX){
							$z=$y+1;
							if($Tahun_kerja2 > $Arr_Limit2[$y] && $Tahun_kerja2 <=$Arr_Limit2[$z]){
								$Bulan=round((strtotime($New_Comp) - strtotime($HIRE2)) / (60 * 60 * 24 * 30));
								
								$Bulan_Old=12 - $Bulan;
								$Leave1=round(($Bulan_Old * $Arr_Value[$y])/12,1);
								$find=strstr($Leave1,".");
								if($find){
									$pecah=explode(".",$Leave1);
									if($pecah[1] < 5){
										$nambah=0;
									}else if($pecah[1]==5){
										$nambah=0.5;
									}else {
										$nambah=1;
									}
									$Leave1=$pecah[0] + $nambah;
								}
								$Leave2=round(($Bulan * $Arr_Value[$z])/12,1);
								$find2=strstr($Leave2,".");
								if($find2){
									$pecah2=explode(".",$Leave2);
									if($pecah2[1] < 5){
										$nambah2=0;
									}else if($pecah2[1]==5){
										$nambah2=0.5;
									}else {
										$nambah2=1;
									}
									$Leave2=$pecah2[0] + $nambah2;
								}
								$annualeave=$Leave1 + $Leave2;
							}else {
								$annualeave=$Arr_Value[$y];
								
							}
						}else if($y==$MAX) {
							$annualeave=$Arr_Value[$y];
						}
						break; 
					 }
					  
				  }
  				    $annual=$annualeave;
					//echo $Employee." -> ".$Employee_Name." : ".$annual." </BR>";
					
					$sheet->setCellValue('A'.$record, $Employee);
					$sheet->setCellValue('B'.$record, $Employee_Name);
					$sheet->setCellValue('C'.$record, $positionid);
					$sheet->setCellValue('D'.$record, $hiredate2);
					$sheet->setCellValue('E'.$record, $annualeave);
					$sheet->getStyle('A'.$record.':E'.$record)->applyFromArray($styleArray);
					$sheet->getStyle('A'.$record)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('A'.$record)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);		
					$sheet->getStyle('E'.$record)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('E'.$record)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);					
					
				  
		}
			
			$filename='Annual Leave.xls'; //just some random filename
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="'.$filename.'"');
			header('Cache-Control: max-age=0');
			
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType);  //downloadable file is in Excel 2003 format (.xls)
			$objWriter->save('php://output'); //send it to user, of course you can save it to disk also!
			 
			
			exit; 
			
			//$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Generate Annual Leave .......Success  : ".$YES."......Failed : ".$NO.".....".$DATA_EMP."</b><br />";
			
		}// end post preview
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	if(empty($tahun))$tahun=date("Y");
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Attendance -> Summary Leave Report</title>
<link href="style/style.css" type="text/css" media="screen" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
<body id="content" <?php echo $load;?>>
<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg</br></br>";}?>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Annual Leave Generate</span></p>
<form method="POST" action="tbtgenerateleave.php?action=change" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Report</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
		  	
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$query="SELECT * FROM `hr_atts`.`tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$query="SELECT * FROM `hr_atts`.`tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=@mysql_query($query);
			while($data=@mysql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      
      <tr>
        <td height="27"><strong>Leave Year</strong></td>
        <td><input type="text" name="tahun" id="tahun" value="<?php echo date("Y");?>" readonly></td>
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="generate" id="generate" value="&nbsp;&nbsp;Generate Leave&nbsp;&nbsp;"/>
       
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmTAS");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>