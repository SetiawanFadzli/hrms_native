<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	include "report/fpdf16/fpdf.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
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
		$datepicker=$_POST["datepicker"];
		$reimburse=$_POST["reimburse"];
		$deptid = $_POST['deptid'];
		$tahun = $_POST['tahun'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$wulan = $_POST['wulan'];	
		$periode = $_POST['periode'];
		$ya2=($periode=="1")?"selected":"";	
		$ya1=($periode=="15")?"selected":"";		

		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];
	}else if ($_POST['preview'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$tahun=$_POST['tahun'];
		$wulan = $_POST['wulan'];
		$reimburse=$_POST["reimburse"];
		$periode = $_POST['periode'];
		$ya2=($periode=="1")?"selected":"";		
		$ya1=($periode=="15")?"selected":"";		
		
		if($_POST['preview']){			
			$periode = $_POST['periode'];
			$ya2=($periode=="1")?"selected":"";		
			$ya1=($periode=="15")?"selected":"";		
			
			// company
			$Comp=explode(",",$companyid);
			$query_comp="select * from `tbtcompanya` where `companyid`='$Comp[0]'";
			$exe=sql_query($query_comp);
			$row=sql_fetch_array($exe);
			if(!$row){
				$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
				$query_sql="select * from [tbtcompanya] ORDER BY [branchfr] ASC";
				$exe=sql_query($query, $query_sql);
				$row=sql_fetch_array($exe);
			}
			$name_comp=$row['companyname'];
			if(!empty($row['imagedir'])){
				$image = ImageCreateFromString($row['imagedir']); 
				$temp = 'tra.jpg'; 
				ImageJPEG($image,$temp,75); 
			}
				
			
			$SQL_WHERE="";
			$SQL_WHERE2="";
			if(!empty($empid)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempinfa`.`empid`='$empid'";
			}
			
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
			if(!empty($reimburse)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbpayreimbursea`.`stmnt`='$reimburse'";
				/*if(!empty($SQL_WHERE2))$SQL_WHERE2.=" AND ";
				$SQL_WHERE2.="`tbpayreimbursea`.`stmnt`='$reimburse'";
*/			}
			
			if($periode=="1"){
				if($wulan >= 1){
					$datepicker=date("Y-m-d",mktime(0,0,0,($wulan)-1,15,$tahun));
				}
//				$datepicker=date("Y-m-d",mktime(0,0,0,($wulan)-1,15,$tahun));
				
				$date_greg=cal_days_in_month(CAL_GREGORIAN,$wulan, $tahun);
				$datepicker2 = date("Y-m-d",mktime(0,0,0,($wulan)-1,$date_greg,$tahun));
				//echo $datepicker."==".$datepicker2;
			}else if($periode=="15"){
				$datepicker=date("Y-m-d",mktime(0,0,0,$wulan,1,$tahun));
				$datepicker2=date("Y-m-d",mktime(0,0,0,$wulan,14,$tahun));
				//echo $datepicker."==>".$datepicker2;exit;
			}
			if(!empty($datepicker) && !empty($datepicker2)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="(`tbpayreimbursea`.`date_treat` between '$datepicker' and '$datepicker2') and 
				`tbpayreimbursea`.`approved`='c'";
				if(!empty($SQL_WHERE2))$SQL_WHERE2.=" AND ";
				$SQL_WHERE2.="(`tbpayreimbursea`.`date_treat` between '$datepicker' and '$datepicker2') and 
				`tbpayreimbursea`.`approved`='c'";
			}
			//
//				echo $QRY_SELECT;
	
				
			
			
			//`tbpayreimbursea`
			$int = 0;
			$QRY_SELECT2 = "SELECT distinct(`tbempinfa`.`empid`),`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,`tbempinfa`.`deptid`,`tbempinfa`.`bankid`,
			`tbempinfa`.`accnumber` FROM  `tbempinfa` INNER JOIN `tbpayreimbursea` ON  `tbempinfa`.`empid` = `tbpayreimbursea`.`empid` where
			 ".$SQL_WHERE."";
			$cek = sql_query($QRY_SELECT2);
			$num = sql_num_rows($cek);
			//echo $QRY_SELECT2;
			if($num > 0){
				$int1=0;
				$int2=0;
				$arrID=array();
				$ArrName=array();
				$Arr_Nominal=array();
				$Arr_Rek=array();
				$Arr_Dept=array();
				$Arr_Bank=array();
				$arrID2=array();
				$ArrName2=array();
				$Arr_Nominal2=array();
				$Arr_Rek2=array();
				$Arr_Dept2=array();
				$Arr_Bank2=array();

				$pdf = new FPDF('P','mm', 'A4');	
								
				while($data2 = sql_fetch_array($cek)){
					$int++;
					$EMPLOYEE=$data2['empid'];
					$EMPLOYEE_NAME=$data2['firstname'];
					$EMPLOYEE_NAME.=(!empty($data2['midname']))?" ".$data2['midname']:"";
					$EMPLOYEE_NAME.=(!empty($data2['lastname']))?" ".$data2['lastname']:"";
					$EMPLOYEE_NOREK=$data2['accnumber'];
					$DEPT="";
					if(!empty($data2['bankid'])){
						$bank=explode(",",$data2['bankid']);
						$BANK=$bank[1];
					}					
					
					if(!empty($data2['deptid'])){
						$depart=explode(",",$data2['deptid']);
						$DEPT=$depart[1];
					}
					
					// data Reimburse
						$QRY_SELECT = "SELECT SUM(`tbpayreimbursea`.`ttl_amount`) AS TOTAL  FROM `tbempinfa` INNER JOIN `tbpayreimbursea` ON
						`tbempinfa`.`empid` = `tbpayreimbursea`.`empid` where ".$SQL_WHERE." and `stmnt` = 'medical' and `tbpayreimbursea`.`empid` = 
						'$EMPLOYEE'";
						//echo $QRY_SELECT;
						$EXEC_QRY=sql_query($QRY_SELECT);
						$NUMS_QRY=sql_num_rows($EXEC_QRY);
						while($data_emp=sql_fetch_array($EXEC_QRY)){
							$EMPLOYEE_TOTAL = $data_emp['TOTAL'];
						}
						
						if($EMPLOYEE_TOTAL > 100000){
							$int1++;
							$arrID[$int1]=$EMPLOYEE;
							$ArrName[$int1]=$EMPLOYEE_NAME;
							$Arr_Nominal[$int1]=$EMPLOYEE_TOTAL;
							$Arr_Bank[$int1]=$BANK;
							$Arr_Dept[$int1]=$DEPT;
							$Arr_Rek[$int1]=$EMPLOYEE_NOREK;
						}else{
							
							$int2++;	
							$arrID2[$int2]=$EMPLOYEE;
							$ArrName2[$int2]=$EMPLOYEE_NAME;
							$Arr_Nominal2[$int2]=$EMPLOYEE_TOTAL;
							$Arr_Bank2[$int2]=$BANK;
							$Arr_Dept2[$int2]=$DEPT;
							$Arr_Rek2[$int2]=$EMPLOYEE_NOREK;
							//cetak2();
						}
				}// end while
					cetak();
					//
						$pdf->Output();
						$pdf->Close();		
			}else{
				echo"<script language=\"javascript\">alert('No Records Was Found......................');</script>";	
			}
		}
	}
	function judul(){
		global $pdf;
		global $temp;
		global $name_comp;
		global $periode;
		global $EMPLOYEE_TOTAL;
		
		$pdf->AddPage();	
		if(!empty($temp)){$pdf->Image($temp,96.5,5,18,18);}
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(32,5,"",0,0,"L");	
		$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
		$pdf->Cell(0, 5, $name_comp, 0, 0,'C');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->AddFont('Monotype Corsiva','','monotype-corsiva.php');
		$pdf->SetFont('Monotype Corsiva','','16');
//		$keterangan;
		$pdf->Cell(0, 5, "Medical Transfer", 0, 0,'C');		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(15, 5, "Periode : ", 0, 0,'',false);
		$pdf->Cell(5, 5, $periode, 0, 0,'',false);
		$pdf->SetFont('Times','','7');
		$pdf->Ln();
		$pdf->Cell(0, 3, "", 0, 1,'L');
		$pdf->SetFont('Times','B','7');
		$w2=190.5;
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$pdf->SetFillColor(139,131,134);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(20, 5, "Employee ID", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(50, 5, "Employee Name", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(30.0, 5, "Departement", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "Total Claim", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "No. Rekening", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "Bank", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Ln();
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$pdf->SetFont('Times','','7');
		$pdf->SetFillColor(211,211,211);
		$fill=false;				
				
	}
	function judul2(){
		global $pdf;
		global $temp;
		global $name_comp;
		global $periode;
		global $EMPLOYEE_TOTAL;
		
		$pdf->AddPage();	
		if(!empty($temp)){$pdf->Image($temp,96.5,5,18,18);}
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(32,5,"",0,0,"L");	
		$pdf->Ln();	$pdf->Ln();	$pdf->Ln();
		$pdf->Cell(0, 5, $name_comp, 0, 0,'C');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->AddFont('Monotype Corsiva','','monotype-corsiva.php');
		$pdf->SetFont('Monotype Corsiva','','16');
//		$keterangan;
		$pdf->Cell(0, 5, "Medical Cash", 0, 0,'C');		
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFont('Arial','B','8');
		$pdf->Cell(15, 5, "Periode : ", 0, 0,'',false);
		$pdf->Cell(5, 5, $periode, 0, 0,'',false);
		$pdf->SetFont('Times','','7');
		$pdf->Ln();
		$pdf->Cell(0, 3, "", 0, 1,'L');
		$pdf->SetFont('Times','B','7');
		$w2=190.5;
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$pdf->SetFillColor(139,131,134);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(20, 5, "Employee ID", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(50, 5, "Employee Name", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
		$pdf->Cell(30.0, 5, "Departement", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "Total Claim", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "No. Rekening", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Cell(30.0, 5, "Bank", 0, 0,'C',true);
		$pdf->Cell(0.1, 5, "", 1, 0,'L');
		$pdf->Ln();
		$pdf->Cell($w2,0.1,"",1,0,'L',true);	
		$pdf->Ln();
		$pdf->SetFont('Times','','7');
		$pdf->SetFillColor(211,211,211);
		$fill=false;				
				
	}	
	function cetak(){	
		global $pdf;
		global $temp;
		global $name_comp;
		global $wulan;
		global $tahun;
		global $EMPLOYEE;
		global $EMPLOYEE_NAME;
		global $DEPT;
		global $Arr_Date;
		global $Arr_Stmnt;
		global $Arr_Total;
		global $arr_Desc;
		global $Total_Reimburse;
		global $BANK;
		global $EMPLOYEE_NOREK;
		global $EMPLOYEE_TOTAL;
		
		global $arrID;
		global $ArrName;
		global $Arr_Nominal;
		global $Arr_Dept;
		global $Arr_Bank;
		global $Arr_Rek;
		
		global $arrID2;
		global $ArrName2;
		global $Arr_Nominal2;
		global $Arr_Dept2;
		global $Arr_Bank2;
		global $Arr_Rek2;
		

		$w2=190.5;
		judul();
		//echo count($EMPLOYEE_TOTAL)."<br>";		
		for($x=1;$x<=count($arrID);$x++){
			//echo $x;
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(20, 5,$arrID[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(50, 5,$ArrName[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Dept[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,number_format($Arr_Nominal[$x], 0, '.', ','), 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Rek[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Bank[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Ln();
				$pdf->Cell($w2,0.1,"",1,0,'L',true);	
				$pdf->Ln();	
				//$fill= !$fill;
		}
		if(!empty($arrID2)){
				$w2=190.5;
				judul2();
				for($x=1;$x<=count($arrID2);$x++){
			//echo $x;
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(20, 5,$arrID2[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(50, 5,$ArrName2[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Dept2[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,number_format($Arr_Nominal2[$x], 0, '.', ','), 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Rek2[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Cell(30, 5,$Arr_Bank2[$x], 0, 0,'C',$fill);
				$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
				$pdf->Ln();
				$pdf->Cell($w2,0.1,"",1,0,'L',true);	
				$pdf->Ln();	
				//$fill= !$fill;
		}
		}
			//var_dump($EMPLOYEE_NAME);
		
	}

	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	if(empty($tahun))$tahun=date("Y");
	if(empty($wulan))$wulan=date("m");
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
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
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
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	function validData(){
		var a=document.getElementById("periode").value;	
		if(a.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">History Reimburse Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptpaymedperiode.php&action=change" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td><input type="text" style="width:255px;" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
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
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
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
        <td height="27"><strong>Date</strong></td>
        <td><select name="wulan" id="wulan">
          <?php
        	for($k=1;$k<=12;$k++){
				$bln=sprintf("%02d",$k);
				$bln_name=date("F",mktime(0,0,0,$bln,1,date("Y")));
				$ya=($wulan==$bln)?"selected":"";
				echo"<option value=\"$bln\" $ya>$bln_name</option>";
				
			}
        ?>
        </select>
          &nbsp;&nbsp;&nbsp;
          <select name="tahun" id="tahun">
            <?php
        	$Sak_iki=date("Y")+1;
			for($y=2000;$y<=$Sak_iki;$y++){
				$ya=($y==$tahun)?"selected":"";

				echo"<option value=\"$y\" $ya>$y</option>";
				
			}
		
		?>
          </select></td>
      </tr>
       <tr>
        <td height="27"><strong>Periode</strong></td>
        <td>
        <select name="periode" id="periode">
        <option value="">*</option>
        <option value="1" <?php echo $ya2;?>>1</option>
        <option value="15"<?php echo $ya1;?>>15</option>        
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
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return validData()" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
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
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>