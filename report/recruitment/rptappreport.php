<?php
	include "function_file/function_getsys.php";
	require_once "function_file/function_paging.php";
	include ("jpgraph/jpgraph.php");
	include ("jpgraph/jpgraph_line.php");
	require_once ("report/fpdf16/fpdf.php");
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();		
		
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$QUERY="";
	if ($_POST["view"]){
		$requestid = $_POST['requestid'];
		$requestid2 = $_POST['requestid'];
		$empid = $_POST['empid'];
		$company = $_POST['companyid'];
		
		if($empid=="*"){
			$QUERY="";	
		}else{		
			if(!empty($empid)){
				if (!empty($QUERY)){
					$QUERY.=" and `tbrctassfacanswa`.`empid` = '$empid'";
				}else{
					$QUERY="`tbrctassfacanswa`.`empid` = '$empid'";	
				}
			}
		}
		if(!empty($company)){
			if (!empty($QUERY)){
				$QUERY.=" and `tbrctpersinfa`.`company_dest` = '$company'";
			}else{
				$QUERY="`tbrctpersinfa`.`company_dest` = '$company'";	
			}
		}		
		if($requestid=="*"){
			$QUERY2="";	
		}else{
			if(!empty($requestid)){
				if (!empty($QUERY2)){
					$QUERY2.=" and `tbrctrequesta`.`requestid` = '$requestid'";
				}else{
					$QUERY2="`tbrctrequesta`.`requestid` = '$requestid'";	
				}
			}			
		}
		if(!empty($company)){
			if (!empty($QUERY2)){
				$QUERY2.=" and `tbrctrequesta`.`company_rq` = '$company'";
			}else{
				$QUERY2="`tbrctrequesta`.`company_rq` = '$company'";	
			}
		}			

		
		if (!empty($QUERY)) $QUERY = " and ".$QUERY;
		if (!empty($QUERY2)) $QUERY2 = " where ".$QUERY2;
		
		$pdf = new FPDF('P','mm', 'A4');
		$pdf->SetTitle("Payroll - Aplicant Report", false);
		$pdf->SetCreator("PT. Hastings Mitratama", false);		
		$query = "SELECT * FROM `tbrctrequesta`".$QUERY2;
		///echo $query;
		$sqlQuery = sql_query($query);
		$numQuery = sql_num_rows($sqlQuery);
		if($numQuery > 0){			
			while($atas = sql_fetch_array($sqlQuery)){
				$no="";
				$vacancyID = $atas['requestid'];
				$vacancyName = $atas['request_name'];
				$requestBy = $atas['name_rq'];
	/*			echo $vancancyName."<br>";
				echo $requestBy."<br>";
	*/			
				$pdf->AddPage();
				$pdf->SetFont('Times','','11');
				$pdf->Cell((30),7, "Vacancy Name  : ", 0, 0, 'L',false);
				$pdf->Cell((20),7, $vacancyName, 0, 0, 'L',false);
				$pdf->Ln();
				$pdf->Cell((30),4, "Request By        : ", 0, 0, 'L',false);
				$pdf->Cell((20),4, $requestBy, 0, 0, 'L',false);
				$pdf->Ln();
				$pdf->Ln();
				//HEADER
				$pdf->Cell((10),7, "No", 1, 0, 'C',false);
				$pdf->Cell((45),7, "Applicant Name", 1, 0, 'L',false);
				$pdf->Cell((25),7, "Interview By", 1, 0, 'L',false);
				$pdf->Cell((45),7, "Interviewer", 1, 0, 'L',false);
				$pdf->Cell((30),7, "Date Interview", 1, 0, 'L',false);
				$pdf->Cell((20),7, "Status", 1, 0, 'L',false);
				$pdf->Cell((15),7, "Value", 1, 0, 'L',false);
				$pdf->Ln();
				$query2 = "SELECT * FROM `tbrctpersinfa` INNER JOIN `tbrctassfacanswa` ON `tbrctpersinfa`.`empid` = 
				`tbrctassfacanswa`.`empid` where `tbrctpersinfa`.`requestid` = '$vacancyID'".$QUERY." ORDER BY `tbrctpersinfa`.`empid` asc";
				//$query2 = "SELECT * FROM `tbrctpersinfa` where `tbrctpersinfa`.`requestid` = '$vacancyID'";
				$sqlQuery2 = sql_query($query2);
				$num = sql_num_rows($sqlQuery2);
				while($dalam = sql_fetch_array($sqlQuery2)){
					$no++;
					//HEADER
					$recruitID = $dalam['empid']; 
					$nameRCT=$dalam['firstname'];
					$nameRCT.=(!empty($dalam['midname']))?" ".$dalam['midname']:"";
					$nameRCT.=(!empty($dalam['lastname']))?" ".$dalam['lastname']:"";
					$interviewStep = $dalam['interview_step'];
					
					$appraiserid = $dalam['appraiserid'];
					$queryName = "select * from `tbempinfa` where empid = '$appraiserid'";
					$sqlQueryName = sql_query($queryName);
					$dataName = sql_fetch_array($sqlQueryName);
					$nameAppraiserid=$dataName['firstname'];
					$nameAppraiserid.=(!empty($dataName['midname']))?" ".$dataName['midname']:"";
					$nameAppraiserid.=(!empty($dataName['lastname']))?" ".$dataName['lastname']:"";				
					
					$date = $dalam['updated'];
					$status = $dalam['resultstatus'];
					$value=$dalam['resultvalue'];
					//echo "Recruit ID = ".$recruitID."  Name = ".$nameRCT."  STEP = ".$interviewStep."  appraise = ".$appraiserid."  DATE = ".$date."  STATUS = ".$status."  VALUE = ".$value."<br>";
					$pdf->Cell((10),5, $no, 1, 0, 'C',false);
					$pdf->Cell((45),5, $nameRCT, 1, 0, 'L',false);
					$pdf->Cell((25),5, $interviewStep, 1, 0, 'L',false);
					$pdf->Cell((45),5, $nameAppraiserid, 1, 0, 'L',false);
					$pdf->Cell((30),5, $date, 1, 0, 'L',false);
					$pdf->Cell((20),5, $status, 1, 0, 'L',false);
					$pdf->Cell((15),5, $value, 1, 0, 'L',false);				
					$pdf->Ln();
					}
			}
		}else{
			echo "Record Not Found..!";exit;
		}
			$pdf->Output();
			$pdf->Close();
		//saveimage();

		//header("location:".$uri."?menu=rptappreportarpt.php");
		exit;
	}else if(strtolower($_GET["action"]) == "findreq"){
		$findid1=$_POST["findid1"];
		$load="onLoad='showFind();'";
		$page=1;
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid2=$_POST["findid2"];
		$load="onLoad='showFind2();'";
		$page=1;
	}else if(strtolower($_GET["action"]) == "selected"){
		$requestid=$_GET["requestid"];	
	
		if(empty($empid)) $empid=$_POST["empid"];
		if(empty($requestid)) $requestid=$_POST["requestid"];
		setMyCookies("requestid",$requestid);
	}else if(strtolower($_GET["action"]) == "selected2"){
		$requestid=getMyCookies("requestid");
	
		if(empty($empid)) $empid=$_GET["empid"];
		$name=$_GET['name'];
		$companyid2=$_GET["company"];
	}
	
	if (empty($empid) || $empid == "*"){ $empid="*"; $name="*";}
	if (empty($requestid) || $requestid == "*")  $requestid="*"; 
	
	
	function destroyCOOKIE(){
		clearMyCookies("empidrct");
		clearMyCookies("requestid");
		clearMyCookies("requestidrct");
		clearMyCookies("companyidrct");
		clearMyCookies("divisionidrct");
		clearMyCookies("deptidrct");
		clearMyCookies("titleidrct");
		clearMyCookies("queryrct");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Request Applicant Report</title>
<?php echo $grabber; ?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		document.getElementById("srcEMP2").style.display="none";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Applicant Report</p>
<form name="frmRCT" method="post" action="<?php echo $uri;?>?menu=rptappreport.php&action=change">
  <div id='container'>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="123" height="27"><strong>Request ID</strong></td>
          <td width="713"><input type="text" name="requestid" id="requestid" value="<?php echo $requestid;?>" style="background:#FFF"/>
            <input type="button" name="searchreq" id="search" value="search" onClick="showFind();"/></td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Recruit ID</strong></td>
          <td><input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF"/>
            <input type="button" name="searchemp" id="search" value="search" onClick="showFind2();"/></td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Name</strong></td>
          <td><input name="name" type="text" id="name" size="35" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Company</strong></td>
          <td><select name="companyid" id="companyid" onChange="frmRCT.submit();">
            <?php
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
			$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$comp[$i]'";
			}else{
			$sqlquery="SELECT * FROM `tbtcompanya`";
			}
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
				}
			}
		?>
          </select></td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
    </div>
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmRCT.action='<?php echo $uri; ?>?menu=rptappreport.php';frmRCT.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>

<?php printListReqPlan("frmRCT","","");//printListReqPlan("frmRCT","",getMyCookies("keico_empid"));?>
<?php printListApp("frmRCT",1,$requestid);?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>