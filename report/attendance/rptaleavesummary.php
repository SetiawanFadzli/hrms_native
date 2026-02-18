<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	require_once "PHPExcel/Classes/PHPExcel/IOFactory.php";	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//echo $companyids;
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_GET['select']=='selectempid') {
		$empid = $_GET['empid'];
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$deptid = $_POST['deptid'];
		$tahun = $_POST['tahun'];	
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];
	}else if ($_POST['preview'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$tahun=$_POST['tahun'];
		if($_POST['preview']){
			$datepicker=date("Y-m-d",mktime(0,0,0,1,1,$tahun+1));
			$SQL_WHERE="";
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
			
			if(!empty($datepicker)){
				if(!empty($SQL_WHERE))$SQL_WHERE.=" AND ";
				$SQL_WHERE.="`tbempleavetemp`.`datet`='$datepicker' and `tbempinfa`.`resigndate` >='$datepicker' and 
				`tbempleavetemp`.`leavecredits` < 0";
			}
			
			$QRY_SELECT="select `tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,
			`tbempleavetemp`.`leavecredits` from `tbempinfa` inner join `tbempleavetemp` on 
			`tbempinfa`.`empid`=`tbempleavetemp`.`empid` where ".$SQL_WHERE." order by empid asc ";
			$EXEC_QRY=sql_query($QRY_SELECT);
			$NUMS_QRY=sql_num_rows($EXEC_QRY);
			if($NUMS_QRY > 0){
				$fileType = 'Excel5';
				$fileName = 'common/bin/cuti.xls';
				$objReader = PHPExcel_IOFactory::createReader($fileType);
				$objPHPExcel = $objReader->load($fileName);
				
				
				$styleArray = array(
									 'borders' => array(
												'outline' => array(
												'style' => PHPExcel_Style_Border::BORDER_THICK,
												'color' => array('argb' => 'FF000000'),
													 ),
											   ),
										);
				
				$count=0;
				$mulai=1;
				while($ONO_QRY=sql_fetch_array($EXEC_QRY)){
					$mulai++;
					$Employee=$ONO_QRY['empid'];
					$Emp_Name=$ONO_QRY['firstname'];
					$Emp_Name.=(!empty($ONO_QRY['midname']))?" ".$ONO_QRY['midname']:"";
					$Emp_Name.=(!empty($ONO_QRY['lastname']))?" ".$ONO_QRY['lastname']:"";
					
					$Sisa=$ONO_QRY['leavecredits'];
					
					$sheet = $objPHPExcel->getSheet($count);
					$sheet->setTitle("Leave Summary ".$tahun);
					$sheet->getStyle('A'.$mulai)->getNumberFormat()->setFormatCode('0000');
					$sheet->getStyle('A'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('A'.$mulai)->applyFromArray($styleArray);
					$sheet->setCellValue('A'.$mulai,$Employee);
					
					$sheet->getStyle('B'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('B'.$mulai)->applyFromArray($styleArray);
					$sheet->setCellValue('B'.$mulai,$Emp_Name);
					
					$sheet->getStyle('C'.$mulai)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->getStyle('C'.$mulai)->applyFromArray($styleArray);
					$sheet->setCellValue('C'.$mulai,$Sisa);
					
				}
	
				$filename="Leave Summary ".$tahun.".xls"; //just some random filename
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment;filename="'.$filename.'"');
				header('Cache-Control: max-age=0');
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $fileType); 
				$objWriter->save('php://output'); 
				exit; 
					
				
			}else {
				echo"<script language=\"javascript\">alert('No Records Was Found......................');</script>";
			}
			
		}// end post preview
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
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
<p class="title_top_content">Leave Summary Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptaleavesummary.php&action=change" name="frmTAS">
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
        <td><input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" readonly size="35"></td>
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
        <td height="27"><strong>Leave Year</strong></td>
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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report"  />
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
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptaleavesummary.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>