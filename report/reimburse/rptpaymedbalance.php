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
		$deptid = $_POST['deptid'];
		$tahun = $_POST['tahun'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$wulan = $_POST['wulan'];	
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
		if($_POST['preview']){
			$datepicker=date("Y-m-d",mktime(0,0,0,1,1,$tahun));
			$date2=cal_days_in_month(CAL_GREGORIAN,$wulan,$tahun);
			$datepicker2=date("Y-m-d",mktime(0,0,0,$wulan,$date2,$tahun));
			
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
			
			
			if(!empty($datepicker) && !empty($datepicker2)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="(`tbpayreimbursea`.`date_treat` between '$datepicker' and '$datepicker2') and 
				`tbpayreimbursea`.`approved`='c' and `tbpayreimbursea`.`stmnt`='medical'";
				if(!empty($SQL_WHERE2))$SQL_WHERE2.=" AND ";
				$SQL_WHERE2.="(`tbpayreimbursea`.`date_treat` between'$datepicker' and '$datepicker2') and 
				`tbpayreimbursea`.`approved`='c' and `tbpayreimbursea`.`stmnt`='medical'";
			}
			//`tbpayreimbursea`
			$QRY_SELECT="select distinct(`tbempinfa`.`deptid`) as department  from `tbempinfa` inner join 
			`tbpayreimbursea` on `tbempinfa`.`empid`=`tbpayreimbursea`.`empid` where ".$SQL_WHERE." 
			order by department asc ";
			//echo $QRY_SELECT;exit;
			$EXEC_QRY=sql_query($QRY_SELECT);
			$NUMS_QRY=sql_num_rows($EXEC_QRY);
			if($NUMS_QRY > 0){
				$Int_Dept=0;
				$arr_Dept=array();
				$Arr_Emp=array();
				$Arr_Limit=array();
				$Arr_Name=array();
				$Arr_Use=array();
				$Arr_Sisa=array();
				$Arr_TotLim=array();
				$Arr_TotPak=array();
				$Arr_TotSis=array();
				$pdf = new FPDF('P','mm', 'A4');
				while($data_emp=sql_fetch_array($EXEC_QRY)){
					$Int_Dept++;
					$depart=$data_emp['department'];
					$DEPT="";
					$Total_Limit=0;
					$Total_Pakai=0;
					$Total_Leftover=0;

					if(!empty($depart)){
						$dep=explode(",",$depart);
						$DEPT=$dep[1];
					}
					$arr_Dept[$Int_Dept]=$DEPT;
					$int=0;
					
					$query_emp="select `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,
					`tbempinfa`.`lastname`,`tbempinfa`.`paymedicalid`  from `tbempinfa` inner join 
					`tbpayreimbursea` on `tbempinfa`.`empid`=`tbpayreimbursea`.`empid` where ".$SQL_WHERE." and 
					`tbempinfa`.`deptid`='$depart' order by empid asc ";
					$Cek_Emp=sql_query($query_emp);
					while($ono=sql_fetch_array($Cek_Emp)){
						if(!empty($ono['paymedicalid'])){
							$int++;
							$Arr_Emp[$Int_Dept][$int]=$ono['empid'];
							$Arr_Name[$Int_Dept][$int]=$ono['firstname'];
							$Arr_Name[$Int_Dept][$int].=(!empty($ono['midname']))?" ".$ono['midname']:"";
							$Arr_Name[$Int_Dept][$int].=(!empty($ono['lastname']))?" ".$ono['lastname']:"";
							
							$Med_Nom=0;
							
							$query_glass="select * from `tbpaymedicala` where 
							`medicalgrp`='$ono[paymedicalid]' and  `datefr` >='$datepicker' and 
							`datetl` <='$datepicker2' order by datefr asc limit 1 ";
							$exec_glass=sql_query($query_glass);
							while($dpt_glass=sql_fetch_array($exec_glass)){
								$Med_Person=$dpt_glass['personal'];
								$Suppose=$dpt_glass['wife'];
								$Child=$dpt_glass['children'];
								$Max_Child=$dpt_glass['max'];
								$Med_Year=1;
							}
							$Med_Nom=$Med_Person;
							// data wife / Husband
							$qry_wife="select * from `tbempfamilya` where SUBSTRING(`tgl_input`,1,4)<=
							'".substr($datepicker,0,4)."' and (LOWER(`status_family`)='wife' or 
							LOWER(`status_family`)='husband') and `empid`='$ono[empid]' order by updated asc limit 1";
							$exec_wife=sql_query($qry_wife);
							$num_wife=sql_num_rows($exec_wife);
							if($num_wife > 0){
								$Med_Nom+=($num_wife * $Suppose);
							}
							
							// anak
							$qry_child="select * from `tbempfamilya` where SUBSTRING(`tgl_input`,1,4)<=
							'".substr($datepicker,0,4)."' and LOWER(`status_family`)='children' and 
							`empid`='$ono[empid]'";
							$exec_child=sql_query($qry_child);
							$num_child=sql_num_rows($exec_child);
							if($num_child > 0){
								if($num_child > $Max_Child)$num_child=$Max_Child;
								$Med_Nom+=($num_child * $Child);
								
							}
							$limit=0;
						
							$Arr_Limit[$Int_Dept][$int]=$Med_Nom;
							$limit=$Med_Nom;
							$Total_Limit+=$Med_Nom;
							
							
							//query Use
							$total_use=0;
							$query_use="select sum(`ttl_amount`) as total from `tbpayreimbursea` where 
							".$SQL_WHERE2."  and `empid`='$ono[empid]' and ".$SQL_WHERE2;
							$exec_use=sql_query($query_use);
							while($dpt_use=sql_fetch_array($exec_use)){
								$Arr_Use[$Int_Dept][$int]=$dpt_use['total'];
								$total_use=$dpt_use['total'];
								$Total_Pakai+=$dpt_use['total'];
							}
							$Sisa=0;
							$Sisa=$limit - $total_use;
							$Total_Leftover+=$Sisa;
							$Arr_Sisa[$Int_Dept][$int]=$Sisa;
							
						}
						$Arr_TotLim[$Int_Dept]=$Total_Limit;
						$Arr_TotPak[$Int_Dept]=$Total_Pakai;
						$Arr_TotSis[$Int_Dept]=$Total_Leftover;
						
					}
					
				}
				cetak();
				$pdf->Output();
				$pdf->Close();
			}else {
				echo"<script language=\"javascript\">alert('No Records Was Found......................');</script>";
			}
			
		}// end post preview
	}
	function cetak(){	
		global $pdf;
		global $temp;
		global $name_comp;
		global $wulan;
		global $tahun;
		global $Arr_Emp;
		global $Arr_Name;
		global $arr_Dept;
		global $Arr_Limit;
		global $Arr_Use;
		global $Arr_Sisa;
		global $Arr_TotLim;
		global $Arr_TotPak;
		global $Arr_TotSis;
		
		
		
		
		for($y=1;$y<=count($arr_Dept);$y++){
			$w=189;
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
			$pdf->Cell(0, 5, "Summary Medical Group", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(20, 5, "Department", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(80, 5, $arr_Dept[$y], 0, 0,'L');
			$pdf->Cell(20, 5, "Date Process", 0, 0,'L');
			$pdf->Cell(3, 5, ":", 0, 0,'L');
			$pdf->Cell(0, 5, date("F Y",mktime(0,0,0,$wulan,1,$tahun)), 0, 0,'L');
			$pdf->Ln();
			
			$pdf->Cell(0, 3, "", 0, 1,'L');
			$pdf->SetFont('Times','B','7');
			$w2=150;
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFillColor(139,131,134);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(15, 5, "No", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Employee ID", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(40, 5, "Employee Name", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L');
			$pdf->Cell(20, 5, "Medical Budget", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5, "Medical Claim", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(34.6, 5, "Medical Leftover", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->SetFillColor(211,211,211);
			$fill=false;
			for($x=1;$x<=count($Arr_Emp[$y]);$x++){
				if(!empty($Arr_Emp[$y][$x])){
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(15, 5,$x, 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,$Arr_Emp[$y][$x], 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(40, 5,$Arr_Name[$y][$x], 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,number_format($Arr_Limit[$y][$x], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(20, 5,number_format($Arr_Use[$y][$x], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Cell(34.6, 5,number_format($Arr_Sisa[$y][$x], 0, ".", ","), 0, 0,'C',$fill);
					$pdf->Cell(0.1, 5, "", 1, 0,'L',$fill);
					$pdf->Ln();
					$pdf->Cell($w2,0.1,"",1,0,'L',true);	
					$pdf->Ln();	
					$fill= !$fill;
				}
				
			}
			$pdf->SetFont('Times','B','7');
			$pdf->SetFillColor(139,131,134);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(75.2, 5, "Total", 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L');
			$pdf->Cell(20, 5,number_format($Arr_TotLim[$y], 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(20, 5,number_format($Arr_TotPak[$y], 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Cell(34.6, 5,number_format($Arr_TotSis[$y], 0, ".", ","), 0, 0,'C',true);
			$pdf->Cell(0.1, 5, "", 1, 0,'L',true);
			$pdf->Ln();
			$pdf->Cell($w2,0.1,"",1,0,'L',true);	
			$pdf->Ln();
		}
			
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
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Summary Medical Balance Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptpaymedbalance.php&action=change" name="frmTAS">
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
        <td><input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" size="50" readonly>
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
        <td><select name="tahun" id="tahun">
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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear" />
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