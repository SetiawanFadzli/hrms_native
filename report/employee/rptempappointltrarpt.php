<?php
session_start();
ob_start();
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_crypt.php"; ?>
<?php include "function_file/function_cookies.php"; ?>
<?php

/*if(isset($_POST['empid']) && isset($_POST['companyid']) && isset($_POST['divisionid']) && isset($_POST['deptid']) && isset($_POST['titleid']) && isset($_POST['subdeptid']) && isset($_POST['positionid']) && isset($_POST['poolid']) && isset($_POST['datepicker']) && isset($_POST['datepicker2'])){
	$empid=str_replace("*", "", $_POST['empid']);
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$subdeptid=$_POST['subdeptid'];
		$positionid=$_POST['positionid'];
		$poolid=$_POST['poolid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		setcookie('empid',$empid,time()+60*60*60*24);
		setcookie('company',$companyid,time()+60*60*60*24);
		setcookie('division',$divisionid,time()+60*60*60*24);
		setcookie('dept',$deptid,time()+60*60*60*24);
		setcookie('title',$titleid,time()+60*60*60*24);
		setcookie('position',$positionid,time()+60*60*60*24);
		setcookie('subdept',$subdeptid,time()+60*60*60*24);
		setcookie('pool',$poolid,time()+60*60*60*24);
		setcookie('
		',$datepicker,time()+60*60*60*24);
		setcookie('datetl',$datepicker2,time()+60*60*60*24);
}
else
{
	    $empid=$_COOKIE['empid'];
		$companyid=$_COOKIE['company'];
		$divisionid=$_COOKIE['division'];
		$deptid=$_COOKIE['dept'];
		$titleid=$_COOKIE['title'];
		$subdeptid=$_COOKIE['subdept'];
		$positionid=$_COOKIE['position'];
		$poolid=$_COOKIE['pool'];
		$datepicker=$_COOKIE['datefr'];
		$datepicker2=$_COOKIE['datetl'];
}*/
        $empid=getMyCookies("empid");
		$companyid=getMyCookies("companyid");
		$divisionid=getMyCookies("divisionid");
		$deptid=getMyCookies("deptid");
		$titleid=getMyCookies("titleid");
		$subdeptid=getMyCookies("subdeptid");
		$positionid=getMyCookies("positionid");
		$poolid=getMyCookies("poolid");
		$datepicker=getMyCookies("datepicker");
		$datepicker2=getMyCookies("datepicker2");
		//echo $companyid;
		if(!empty($empid)){
			if(!empty($WHERE)){
				$WHERE=" and `tbempappointltra`.`empid` = '$empid'";
			}else{
				if($empid<>"*"){
					$WHERE="`tbempappointltra`.`empid` = '$empid'";
				}else{
					$WHERE="";
				}
			}
			
		}
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`companyid` = '$companyid'";
			}else{
				$WHERE.=" `tbempinfa`.`companyid` = '$companyid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`deptid` = '$deptid'";
			}else{
				$WHERE.=" `tbempinfa`.`deptid` = '$deptid'";
			}
		}
		
		if(!empty($divisionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`divisionid` = '$divisionid'";
			}else{
				$WHERE.=" `tbempinfa`.`divisionid` = '$divisionid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`titleid` = '$titleid'";
			}else{
				$WHERE.=" `tbempinfa`.`titleid` = '$titleid'";
			}
		}
		
		if(!empty($positionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`positionid` = '$positionid'";
			}else{
				$WHERE.=" `tbempinfa`.`positionid` = '$positionid'";
			}
		}
		
		if(!empty($poolid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`poolid` = '$poolid'";
			}else{
				$WHERE.=" `tbempinfa`.`poolid` = '$poolid'";
			}
		}
		
		if(!empty($subdeptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbempinfa`.`subdeptid` = '$subdeptid'";
			}else{
				$WHERE.=" `tbempinfa`.`subdeptid` = '$subdeptid'";
			}
		}
		if(!empty($WHERE)) $WHERE.=" AND ";
		    $WHERE.=" (`tbempappointltra`.`datet` BETWEEN '$datepicker' AND '$datepicker2')";

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "tbempappointltra", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "tbempappointltra_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "tbempappointltra_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "tbempappointltra_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "tbempappointltra_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "tbempappointltra_orderby", TRUE);

// Table level SQL
global $WHERE; global $companyid;global $divisionid;global $deptid;global $titleid;global $subdeptid;global $datepicker;global $datepicker2;global $positionid;global $poolid;global $empid; 
$EW_REPORT_TABLE_SQL_FROM = "`tbempinfa` inner join `tbempappointltra` on `tbempinfa`.`empid`=`tbempappointltra`.`empid` where ".$WHERE;
$EW_REPORT_TABLE_SQL_SELECT = "SELECT `tbempinfa`.`empid`, `tbempinfa`.`firsttitle`, `tbempinfa`.`edutitle`,
`tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`,
`tbempappointltra`.`nocontract`,
`tbempappointltra`.`projectid`,
`tbempinfa`.`titleid`,
`tbempappointltra`.`datet`,
`tbempinfa`.`empstsid`,
`tbempappointltra`.`empcatid`,
`tbempinfa`.`hiredate`,
`tbempinfa`.`resigndate`,
`tbempappointltra`.`reason`,
`tbempappointltra`.`datefr`,
`tbempappointltra`.`datetl`
 FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "";
//echo $EW_REPORT_TABLE_SQL_SELECT.$EW_REPORT_TABLE_SQL_WHERE."  masuk";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;

$af_empid = NULL; // Popup filter for empid
$af_name = NULL; // Popup filter for name
$af_nocontract = NULL; // Popup filter for nocontract
$af_projectid = NULL; // Popup filter for projectid
$af_datet = NULL; // Popup filter for datet
$af_empstsid = NULL; // Popup filter for empstsid
$af_empcatid = NULL; // Popup filter for empcatid
$af_datefr = NULL; // Popup filter for datefr
$af_datetl = NULL; // Popup filter for datetl
$af_descr = NULL; // Popup filter for descr
$af_prjctallwnce = NULL; // Popup filter for prjctallwnce
$af_persallwnce = NULL; // Popup filter for persallwnce
$af_siteallwnce = NULL; // Popup filter for siteallwnce
$af_mealallwnce = NULL; // Popup filter for mealallwnce
$af_transallwnce = NULL; // Popup filter for transallwnce
$af_otherallwnce = NULL; // Popup filter for otherallwnce
$af_mdclplan = NULL; // Popup filter for mdclplan
$af_facilities = NULL; // Popup filter for facilities
$af_titleid = NULL; // Popup filter for facilities
?>
<?php
$sExport = @$_REQUEST["export"]; // Load export request
if ($sExport == "html") {

	// Printer friendly
}
if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=Employee_Contract_' . date("Ymd") .'.xls');
}
if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=Employee_Contract_' . date("Ymd") .'.doc');
}
?>
<?php

// Initialize common variables
// Paging variables

$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 100; // Groups per page
$nGrpRange = 10;

// Clear field for ext filter
$sClearExtFilter = "";

// Non-Text Extended Filters
// Text Extended Filters
// Custom filters

$ewrpt_CustomFilters = array();
?>
<?php
?>
<?php

// Field variables
$x_empid = NULL;
$x_name = NULL;
$x_nocontract = NULL;
$x_projectid = NULL;
$x_datet = NULL;
$x_empstsid = NULL;
$x_empcatid = NULL;
$x_datefr = NULL;
$x_datetl = NULL;
$x_descr = NULL;
$x_updated = NULL;
$x_username = NULL;
$x_prjctallwnce = NULL;
$x_persallwnce = NULL;
$x_siteallwnce = NULL;
$x_mealallwnce = NULL;
$x_transallwnce = NULL;
$x_otherallwnce = NULL;
$x_mdclplan = NULL;
$x_facilities = NULL;
$x_titleid = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 200; $rf_name = NULL; $rt_name = NULL;
$o_nocontract = NULL; $t_nocontract = NULL; $ft_nocontract = 200; $rf_nocontract = NULL; $rt_nocontract = NULL;
$o_projectid = NULL; $t_projectid = NULL; $ft_projectid = 200; $rf_projectid = NULL; $rt_projectid = NULL;
$o_datet = NULL; $t_datet = NULL; $ft_datet = 133; $rf_datet = NULL; $rt_datet = NULL;
$o_empstsid = NULL; $t_empstsid = NULL; $ft_empstsid = 200; $rf_empstsid = NULL; $rt_empstsid = NULL;
$o_empcatid = NULL; $t_empcatid = NULL; $ft_empcatid = 200; $rf_empcatid = NULL; $rt_empcatid = NULL;
$o_datefr = NULL; $t_datefr = NULL; $ft_datefr = 133; $rf_datefr = NULL; $rt_datefr = NULL;
$o_datetl = NULL; $t_datetl = NULL; $ft_datetl = 133; $rf_datetl = NULL; $rt_datetl = NULL;
$o_descr = NULL; $t_descr = NULL; $ft_descr = 200; $rf_descr = NULL; $rt_descr = NULL;
$o_prjctallwnce = NULL; $t_prjctallwnce = NULL; $ft_prjctallwnce = 200; $rf_prjctallwnce = NULL; $rt_prjctallwnce = NULL;
$o_persallwnce = NULL; $t_persallwnce = NULL; $ft_persallwnce = 200; $rf_persallwnce = NULL; $rt_persallwnce = NULL;
$o_siteallwnce = NULL; $t_siteallwnce = NULL; $ft_siteallwnce = 200; $rf_siteallwnce = NULL; $rt_siteallwnce = NULL;
$o_mealallwnce = NULL; $t_mealallwnce = NULL; $ft_mealallwnce = 200; $rf_mealallwnce = NULL; $rt_mealallwnce = NULL;
$o_transallwnce = NULL; $t_transallwnce = NULL; $ft_transallwnce = 200; $rf_transallwnce = NULL; $rt_transallwnce = NULL;
$o_otherallwnce = NULL; $t_otherallwnce = NULL; $ft_otherallwnce = 200; $rf_otherallwnce = NULL; $rt_otherallwnce = NULL;
$o_mdclplan = NULL; $t_mdclplan = NULL; $ft_mdclplan = 200; $rf_mdclplan = NULL; $rt_mdclplan = NULL;
$o_facilities = NULL; $t_facilities = NULL; $ft_facilities = 200; $rf_facilities = NULL; $rt_facilities = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 18;
$nGrps = 1;
$val = ewrpt_InitArray($nDtls, 0);
$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$grandsmry = ewrpt_InitArray($nDtls, 0);
$grandmn = ewrpt_InitArray($nDtls, NULL);
$grandmx = ewrpt_InitArray($nDtls, NULL);

// Set up if accumulation required
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

// Set up groups per page dynamically
SetUpDisplayGrps();

// Set up popup filter
SetupPopup();

// Extended filter
$sExtendedFilter = "";

// Build popup filter
$sPopupFilter = GetPopupFilter();

//echo "popup filter: " . $sPopupFilter . "<br>";
if ($sPopupFilter <> "") {
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}

// No filter
$bFilterApplied = FALSE;

// Get sort
$sSort = getSort();

// Get total count
$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
$nTotalGrps = GetCnt($sSql);

if ($nDisplayGrps <= 0) // Display all groups
	$nDisplayGrps = $nTotalGrps;
$nStartGrp = 1;

// Show header
$bShowFirstHeader = ($nTotalGrps > 0);

//$bShowFirstHeader = TRUE; // Uncomment to always show header
// Set up start position if not export all

if (EW_REPORT_EXPORT_ALL && @$sExport <> "")
    $nDisplayGrps = $nTotalGrps;
else
    SetUpStartGroup(); 

// Get current page records
$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);
?>
<?php include "report/phprptinc/header.php"; ?>
<?php if (@$sExport == "") { ?>
<script type="text/javascript">
var EW_REPORT_DATE_SEPARATOR = "/";
if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
</script>
<script type="text/javascript" src="phprptjs/ewrpt.js"></script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<script src="phprptjs/popup.js" type="text/javascript"></script>
<script src="phprptjs/ewrptpop.js" type="text/javascript"></script>
<script src="FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
<script type="text/javascript">
var EW_REPORT_POPUP_ALL = "(All)";
var EW_REPORT_POPUP_OK = "  OK  ";
var EW_REPORT_POPUP_CANCEL = "Cancel";
var EW_REPORT_POPUP_FROM = "From";
var EW_REPORT_POPUP_TO = "To";
var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
var EW_REPORT_POPUP_NO_VALUE = "No value selected!";

// popup fields
</script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<!-- Table Container (Begin) -->
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } ?>
<div style="font-size:12px;">
  <p><span class="organization">Contract Report Employee</span></p>
</div>
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&export=word">Export to Word</a>
<?php } ?>
<br /><br />
<?php if (@$sExport == "") { ?>
</div></td></tr>
<!-- Top Container (End) -->
<tr>
	<!-- Left Container (Begin) -->
	<td valign="top"><div id="ewLeft" class="phpreportmaker">
	<!-- Left slot -->
	</div></td>
	<!-- Left Container (End) -->
	<!-- Center Container - Report (Begin) -->
	<td valign="top" class="ewPadding"><div id="ewCenter" class="phpreportmaker">
	<!-- center slot -->
<?php } ?>
<!-- summary report starts -->
<div id="report_summary">
<table class="ewGrid" cellspacing="0"><tr>
	<td class="ewGridContent">
<!-- Report Grid (Begin) -->
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0">
<?php

// Set the last group to display if not export all
if (EW_REPORT_EXPORT_ALL && @$sExport <> "") {
	$nStopGrp = $nTotalGrps;
} else {
	$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
}

// Stop group <= total number of groups
if (intval($nStopGrp) > intval($nTotalGrps))
	$nStopGrp = $nTotalGrps;
$nRecCount = 0;

// Get first row
if ($nTotalGrps > 0) {
	GetRow(1);
	$nGrpCount = 1;
}
while (($rs && !$rs->EOF) || $bShowFirstHeader) {

	// Show header
	if(@$sExport <> ""){
		$border1="background-color:#ACB5FD; border:1px solid #000;"; 
		$border2="border:1px solid #000;"; 
		$fs="mso-number-format:\@";
	}else{		
		$border1=""; 
		$border2="";	
	}
	
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Employee ID
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Employee ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Name
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		No. Contract
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>No. Contract</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Title
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Title</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Contract Date
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Contract Date</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Status
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Status</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Category
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Category</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Periode Contract
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Periode Contract</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" height="25">
		Description
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Description</td>
			</tr></table>
		</td>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";

		// Display alternate color for rows
		if ($nRecCount % 2 <> 1)
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
		<?php //echo ewrpt_ViewValue($x_firsttitle) ?>
			<?php //if($x_firsttitle<>""){echo ".";}?>
<?php echo ewrpt_ViewValue($x_firstname) ." ". ewrpt_ViewValue($x_midname) ." ".ewrpt_ViewValue($x_lastname) ?>

<?php //if($x_edutitle<>""){echo ".";}?>
			<?php //echo ewrpt_ViewValue($x_edutitle) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo ewrpt_ViewValue($x_nocontract) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php $title=@explode(",", ewrpt_ViewValue($x_titleid)); echo $title[1]; ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo date("d M Y", strtotime(ewrpt_ViewValue(ewrpt_FormatDateTime($x_datet,5)))) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php 
	$empstatus = explode(",",ewrpt_ViewValue($x_empstsid));
echo $empstatus[1] ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php 
$empcatid = explode(",",ewrpt_ViewValue($x_empcatid));
echo $empcatid[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo date("d M Y", strtotime(ewrpt_ViewValue(ewrpt_FormatDateTime($x_datefr,5))))." - ".
date("d M Y", strtotime(ewrpt_ViewValue(ewrpt_FormatDateTime($x_datetl,5)))) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo ewrpt_ViewValue($x_descr) ?>
</td>
	</tr>
<?php

		// Accumulate page summary
		AccumulateSummary();

		// Get next record
		GetRow(2);
	$nGrpCount++;
} // End while
?>
	</tbody>
	<tfoot>
	</tfoot>
</table>
</div>
<?php if (@$sExport == "") { ?>
<div class="ewGridLowerPanel">
<form action="<?php echo $uri;?>?menu=rptempappointltrarpt.php&page=1" name="ewpagerform" id="ewpagerform" class="ewForm" method="post"	>
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempappointltrarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($sFilter == "0=101") { ?>
	<span class="phpreportmaker">Please enter search criteria</span>
	<?php } else { ?>
	<span class="phpreportmaker">No records found</span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($nTotalGrps > 0) { ?>
		<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td align="right" valign="top" nowrap><span class="phpreportmaker">Records Per Page&nbsp;
<select name="<?php echo EW_REPORT_TABLE_GROUP_PER_PAGE; ?>" onChange="this.form.submit();" class="phpreportmaker">
<option value="1"<?php if ($nDisplayGrps == 1) echo " selected" ?>>1</option>
<option value="2"<?php if ($nDisplayGrps == 2) echo " selected" ?>>2</option>
<option value="3"<?php if ($nDisplayGrps == 3) echo " selected" ?>>3</option>
<option value="4"<?php if ($nDisplayGrps == 4) echo " selected" ?>>4</option>
<option value="5"<?php if ($nDisplayGrps == 5) echo " selected" ?>>5</option>
<option value="10"<?php if ($nDisplayGrps == 10) echo " selected" ?>>10</option>
<option value="20"<?php if ($nDisplayGrps == 20) echo " selected" ?>>20</option>
<option value="50"<?php if ($nDisplayGrps == 50) echo " selected" ?>>50</option>
<option value="ALL"<?php if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] == -1) echo " selected" ?>>All</option>
</select>
		</span></td>
<?php } ?>
	</tr>
</table>
</form>
</div>
<?php } ?>
</td></tr></table>
</div>
<!-- Summary Report Ends -->
<?php if (@$sExport == "") { ?>
	</div><br /></td>
	<!-- Center Container - Report (End) -->
	<!-- Right Container (Begin) -->
	<td valign="top"><div id="ewRight" class="phpreportmaker">
	<!-- Right slot -->
	</div></td>
	<!-- Right Container (End) -->
</tr>
<!-- Bottom Container (Begin) -->
<tr><td colspan="3"><div id="ewBottom" class="phpreportmaker">
	<!-- Bottom slot -->
	</div><br /></td></tr>
<!-- Bottom Container (End) -->
</table>
<!-- Table Container (End) -->
<?php } ?>
<?php
$conn->Close();

// display elapsed time
if (defined("EW_REPORT_DEBUG_ENABLED"))
	echo ewrpt_calcElapsedTime($starttime);
?>
<?php include "report/phprptinc/footer.php"; ?>
<?php

// Accummulate summary
function AccumulateSummary() {
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

					// skip
				} else {
					$smry[$ix][$iy] += $valwrk;
					if (is_null($mn[$ix][$iy])) {
						$mn[$ix][$iy] = $valwrk;
						$mx[$ix][$iy] = $valwrk;
					} else {
						if ($mn[$ix][$iy] > $valwrk) $mn[$ix][$iy] = $valwrk;
						if ($mx[$ix][$iy] < $valwrk) $mx[$ix][$iy] = $valwrk;
					}
				}
			}
		}
	}
	$cntx = count($smry);
	for ($ix = 1; $ix < $cntx; $ix++) {
		$cnt[$ix][0]++;
	}
}

// Reset level summary
function ResetLevelSummary($lvl) {
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	// Clear summary values
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy] = 0;
			if ($col[$iy]) {
				$smry[$ix][$iy] = 0;
				$mn[$ix][$iy] = NULL;
				$mx[$ix][$iy] = NULL;
			}
		}
	}
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnt[$ix][0] = 0;
	}

	// Clear old values
	// Reset record count

	$nRecCount = 0;
}

// Accummulate grand summary
function AccumulateGrandSummary() {
	global $cnt, $col, $val, $grandsmry, $grandmn, $grandmx;
	@$cnt[0][0]++;
	for ($iy = 1; $iy < count($grandsmry); $iy++) {
		if ($col[$iy]) {
			$valwrk = $val[$iy];
			if (is_null($valwrk) || !is_numeric($valwrk)) {

				// skip
			} else {
				$grandsmry[$iy] += $valwrk;
				if (is_null($grandmn[$iy])) {
					$grandmn[$iy] = $valwrk;
					$grandmx[$iy] = $valwrk;
				} else {
					if ($grandmn[$iy] > $valwrk) $grandmn[$iy] = $valwrk;
					if ($grandmx[$iy] < $valwrk) $grandmx[$iy] = $valwrk;
				}
			}
		}
	}
}

// Get count
function GetCnt($sql) {
	global $conn;
	//echo "sql (GetCnt): " . $sql . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);

	//echo "wrksql: (rsgrp)" . $sSql . "<br>";
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}

// Get row values
function GetRow($opt) {
	global $rs, $val;
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
//		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_nocontract'] = $rs->fields('nocontract');
		$GLOBALS['x_projectid'] = $rs->fields('projectid');
		$GLOBALS['x_datet'] = $rs->fields('datet');
		$GLOBALS['x_empstsid'] = $rs->fields('empstsid');
		$GLOBALS['x_empcatid'] = $rs->fields('empcatid');
		$GLOBALS['x_datefr'] = $rs->fields('datefr');
		$GLOBALS['x_datetl'] = $rs->fields('datetl');
		$GLOBALS['x_descr'] = $rs->fields('descr');
		$GLOBALS['x_updated'] = $rs->fields('updated');
		$GLOBALS['x_username'] = $rs->fields('username');
		$GLOBALS['x_prjctallwnce'] = $rs->fields('prjctallwnce');
		$GLOBALS['x_persallwnce'] = $rs->fields('persallwnce');
		$GLOBALS['x_siteallwnce'] = $rs->fields('siteallwnce');
		$GLOBALS['x_mealallwnce'] = $rs->fields('mealallwnce');
		$GLOBALS['x_transallwnce'] = $rs->fields('transallwnce');
		$GLOBALS['x_otherallwnce'] = $rs->fields('otherallwnce');
		$GLOBALS['x_mdclplan'] = $rs->fields('mdclplan');
		$GLOBALS['x_facilities'] = $rs->fields('facilities');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_firsttitle'] = $rs->fields('firsttitle');
		$GLOBALS['x_edutitle'] = $rs->fields('edutitle');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_nocontract'];
		$val[4] = $GLOBALS['x_projectid'];
		$val[5] = $GLOBALS['x_datet'];
		$val[6] = $GLOBALS['x_empstsid'];
		$val[6] = $GLOBALS['x_empcatid'];
		$val[7] = $GLOBALS['x_datefr'];
		$val[8] = $GLOBALS['x_datetl'];
		$val[9] = $GLOBALS['x_descr'];
		$val[10] = $GLOBALS['x_prjctallwnce'];
		$val[11] = $GLOBALS['x_persallwnce'];
		$val[12] = $GLOBALS['x_siteallwnce'];
		$val[13] = $GLOBALS['x_mealallwnce'];
		$val[14] = $GLOBALS['x_transallwnce'];
		$val[15] = $GLOBALS['x_otherallwnce'];
		$val[16] = $GLOBALS['x_mdclplan'];
		$val[17] = $GLOBALS['x_facilities'];
		$val[17] = $GLOBALS['x_titleid'];
		$val[18] = $GLOBALS['x_firsttitle'];
		$val[19] = $GLOBALS['x_edutitle'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_nocontract'] = "";
		$GLOBALS['x_projectid'] = "";
		$GLOBALS['x_datet'] = "";
		$GLOBALS['x_empstsid'] = "";
		$GLOBALS['x_empcatid'] = "";
		$GLOBALS['x_datefr'] = "";
		$GLOBALS['x_datetl'] = "";
		$GLOBALS['x_descr'] = "";
		$GLOBALS['x_updated'] = "";
		$GLOBALS['x_username'] = "";
		$GLOBALS['x_prjctallwnce'] = "";
		$GLOBALS['x_persallwnce'] = "";
		$GLOBALS['x_siteallwnce'] = "";
		$GLOBALS['x_mealallwnce'] = "";
		$GLOBALS['x_transallwnce'] = "";
		$GLOBALS['x_otherallwnce'] = "";
		$GLOBALS['x_mdclplan'] = "";
		$GLOBALS['x_facilities'] = "";
		$GLOBALS['x_titleid'] = "";
	}
}

//  Set up starting group
function SetUpStartGroup() {
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	// Exit if no groups
	if ($nDisplayGrps == 0)
		return;

	// Check for a 'start' parameter
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {
		$nStartGrp = $_REQUEST[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_REQUEST["pageno"] != "") {
		$nPageNo = $_REQUEST["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartGrp = ($nPageNo-1)*$nDisplayGrps+1;
			if ($nStartGrp <= 0) {
				$nStartGrp = 1;
			} elseif ($nStartGrp >= intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1) {
				$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1;
			}
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
		} else {
			$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
	}

	// Check if correct start group counter
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter
		$nStartGrp = 1; // Reset start group counter
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (intval($nStartGrp) > intval($nTotalGrps)) { // Avoid starting group > total groups
		$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to last page first group
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (($nStartGrp-1) % $nDisplayGrps <> 0) {
		$nStartGrp = intval(($nStartGrp-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to page boundary
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	}
}

// Set up popup
function SetupPopup() {
	global $conn, $sFilter;

	// Initialize popup
	// Process post back form

	if (count($_POST) > 0) {
		$sName = @$_POST["popup"]; // Get popup form name
		if ($sName <> "") {
		$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				if (trim($arValues[0]) == "") // Select all
					$arValues = EW_REPORT_INIT_VALUE;
				$_SESSION["sel_$sName"] = $arValues;
				$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
				$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
				ResetPager();
			}
		}

	// Get 'reset' command
	} elseif (@$_REQUEST["cmd"] <> "") {
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}

	// Load selection criteria to array
}

// Reset pager
function ResetPager() {

	// Reset start position (reset command)
	global $nStartGrp, $nTotalGrps;
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}
?>
<?php

// Set up number of groups displayed per page
function SetUpDisplayGrps() {
	global $nDisplayGrps, $nStartGrp;
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	if ($sWrk <> "") {
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 100; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session

		// Reset start position (reset command)
		$nStartGrp = 1;
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 100; // Load default
		}
	}
}
?>
<?php

// Return poup filter
function GetPopupFilter() {
	$sWrk = "";
	return $sWrk;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort()
{

	// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_tbempappointltra_empid"] = "";
			$_SESSION["sort_tbempappointltra_name"] = "";
			$_SESSION["sort_tbempappointltra_nocontract"] = "";
			$_SESSION["sort_tbempappointltra_projectid"] = "";
			$_SESSION["sort_tbempappointltra_datet"] = "";
			$_SESSION["sort_tbempappointltra_empstsid"] = "";
			$_SESSION["sort_tbempappointltra_empcatid"] = "";
			$_SESSION["sort_tbempappointltra_datefr"] = "";
			$_SESSION["sort_tbempappointltra_datetl"] = "";
			$_SESSION["sort_tbempappointltra_descr"] = "";
			$_SESSION["sort_tbempappointltra_prjctallwnce"] = "";
			$_SESSION["sort_tbempappointltra_persallwnce"] = "";
			$_SESSION["sort_tbempappointltra_siteallwnce"] = "";
			$_SESSION["sort_tbempappointltra_mealallwnce"] = "";
			$_SESSION["sort_tbempappointltra_transallwnce"] = "";
			$_SESSION["sort_tbempappointltra_otherallwnce"] = "";
			$_SESSION["sort_tbempappointltra_mdclplan"] = "";
			$_SESSION["sort_tbempappointltra_facilities"] = "";
			$_SESSION["sort_tbempappointltra_titleid"] = "";
		}

	// Check for an Order parameter
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
