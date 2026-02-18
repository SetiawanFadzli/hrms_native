<?php
session_start();
ob_start();
?>
<style type="text/css">
.organization {
	font-weight: bold;
	color: #900;
	font-size:12px;
	font-family:Tahoma, "Trebuchet MS", Arial;
}
</style>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
include "function_file/function_crypt.php"; 
include "function_file/function_cookies.php";


//buat dapetin company
$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
//============================



// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptpayinstbanka_admin", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptpayinstbanka_admin_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptpayinstbanka_admin_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptpayinstbanka_admin_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptpayinstbanka_admin_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptpayinstbanka_admin_orderby", TRUE);

$username=getMyCookies("keico_username");
$empid=$_REQUEST['empid'];
// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`hr_rpt`.`rptannuala`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;

if($empid<>""){
	
	$EW_REPORT_TABLE_SQL_WHERE = "`username`='$username' and empid='$empid'";
}else{
	
	$EW_REPORT_TABLE_SQL_WHERE = "`username`='$username'";
}
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`companyid` ASC, `divisionid` ASC, `deptid` ASC, `titleid` ASC, `empid` ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;
$af_empid = NULL; // Popup filter for empid
$af_name = NULL; // Popup filter for name
$af_companyid = NULL; // Popup filter for companyid
$af_divisionid = NULL; // Popup filter for divisionid
$af_deptid = NULL; // Popup filter for deptid
$af_titleid = NULL; // Popup filter for titleid
$af_january = NULL; // Popup filter for january
$af_february = NULL; // Popup filter for february
$af_march = NULL; // Popup filter for march
$af_april = NULL; // Popup filter for april
$af_may = NULL; // Popup filter for may
$af_june = NULL; // Popup filter for june
$af_july = NULL; // Popup filter for july
$af_august = NULL; // Popup filter for august
$af_september = NULL; // Popup filter for september
$af_october = NULL; // Popup filter for october
$af_november = NULL; // Popup filter for november
$af_december = NULL; // Popup filter for december
$af_z13 = NULL; // Popup filter for 13
$af_z14 = NULL; // Popup filter for 14
?>
<?php
$sExport = @$_REQUEST["export"]; // Load export request
if ($sExport == "html") {

	// Printer friendly
}
if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=Report Annuall History.xls');
}
if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=Report Annuall History.doc');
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
$x_companyid = NULL;
$x_divisionid = NULL;
$x_deptid = NULL;
$x_titleid = NULL;
$x_january = NULL;
$x_february = NULL;
$x_march = NULL;
$x_april = NULL;
$x_may = NULL;
$x_june = NULL;
$x_july = NULL;
$x_august = NULL;
$x_september = NULL;
$x_october = NULL;
$x_november = NULL;
$x_december = NULL;
$x_z13 = NULL;
$x_z14 = NULL;
$x_updated = NULL;
$x_username = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 200; $rf_name = NULL; $rt_name = NULL;
$o_companyid = NULL; $t_companyid = NULL; $ft_companyid = 200; $rf_companyid = NULL; $rt_companyid = NULL;
$o_divisionid = NULL; $t_divisionid = NULL; $ft_divisionid = 200; $rf_divisionid = NULL; $rt_divisionid = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
$o_january = NULL; $t_january = NULL; $ft_january = 5; $rf_january = NULL; $rt_january = NULL;
$o_february = NULL; $t_february = NULL; $ft_february = 5; $rf_february = NULL; $rt_february = NULL;
$o_march = NULL; $t_march = NULL; $ft_march = 5; $rf_march = NULL; $rt_march = NULL;
$o_april = NULL; $t_april = NULL; $ft_april = 5; $rf_april = NULL; $rt_april = NULL;
$o_may = NULL; $t_may = NULL; $ft_may = 5; $rf_may = NULL; $rt_may = NULL;
$o_june = NULL; $t_june = NULL; $ft_june = 5; $rf_june = NULL; $rt_june = NULL;
$o_july = NULL; $t_july = NULL; $ft_july = 5; $rf_july = NULL; $rt_july = NULL;
$o_august = NULL; $t_august = NULL; $ft_august = 5; $rf_august = NULL; $rt_august = NULL;
$o_september = NULL; $t_september = NULL; $ft_september = 5; $rf_september = NULL; $rt_september = NULL;
$o_october = NULL; $t_october = NULL; $ft_october = 5; $rf_october = NULL; $rt_october = NULL;
$o_november = NULL; $t_november = NULL; $ft_november = 5; $rf_november = NULL; $rt_november = NULL;
$o_december = NULL; $t_december = NULL; $ft_december = 5; $rf_december = NULL; $rt_december = NULL;
$o_z13 = NULL; $t_z13 = NULL; $ft_z13 = 5; $rf_z13 = NULL; $rt_z13 = NULL;
$o_z14 = NULL; $t_z14 = NULL; $ft_z14 = 5; $rf_z14 = NULL; $rt_z14 = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 21;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
<script type="text/javascript" src="report/phprptjs/ewrpt.js"></script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<script src="report/phprptjs/popup.js" type="text/javascript"></script>
<script src="report/phprptjs/ewrptpop.js" type="text/javascript"></script>
<script src="report/FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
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
<link href="report/phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
<style type="text/css">
.organization {
	font-weight: bold;
	color: #900;
	font-size:12px;
	font-family:Tahoma, "Trebuchet MS", Arial;
}
</style>
<div style="padding-right:10px;">
  <p><span class="organization">Annuall Payment History</span></p>
  <p><strong>Periode : <?php echo getMyCookies("yearfr");?></strong></p>
</div>
<br />
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri;?>?menu=rptannualarpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptannualarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptannualarpt.php&export=word">Export to Word</a>
<br /><br />
<?php } ?>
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
	
	if(@$sExport <> ""){
		$border1="background-color:#ACB5FD; border:1px solid #000;"; 
		$border2="border:1px solid #000;"; 
	}else{		
		$border1=""; 
		$border2="";	
	}

	// Show header
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		EmployeeID
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Employee ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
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
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Company
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Company</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Division
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Division</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Department
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Department</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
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
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		January
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>January</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		February
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>February</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		March
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>March</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		April
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>April</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		May
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>May</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		June
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>June</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		July
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>July</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		August
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>August</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		September
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>September</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		October
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>October</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		November
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>November</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		December
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>December</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		13
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>13</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		14
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>14</td>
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
		
		if (@$sExport <> "") {
			$ncolor++;
			if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
		}

		// Display alternate color for rows
		if ($nRecCount % 2 <> 1)
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_name) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_companyid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_divisionid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_deptid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo ewrpt_ViewValue($x_titleid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_january))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_february))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_march))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_april))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_may))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_june))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_july))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_august))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_september))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_october))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_november))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_december))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_z13))),0,".",",") ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_z14))),0,".",",") ?>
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
<form action="rptannualarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="rptannualarpt.php?start=<?php echo $Pager->FirstButton->Start ?>"><img src="phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="rptannualarpt.php?start=<?php echo $Pager->PrevButton->Start ?>"><img src="phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="rptannualarpt.php?start=<?php echo $Pager->NextButton->Start ?>"><img src="phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="rptannualarpt.php?start=<?php echo $Pager->LastButton->Start ?>"><img src="phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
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
//var_dump($rs);
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_january'] = $rs->fields('january');
		$GLOBALS['x_february'] = $rs->fields('february');
		$GLOBALS['x_march'] = $rs->fields('march');
		$GLOBALS['x_april'] = $rs->fields('april');
		$GLOBALS['x_may'] = $rs->fields('may');
		$GLOBALS['x_june'] = $rs->fields('june');
		$GLOBALS['x_july'] = $rs->fields('july');
		$GLOBALS['x_august'] = $rs->fields('august');
		$GLOBALS['x_september'] = $rs->fields('september');
		$GLOBALS['x_october'] = $rs->fields('october');
		$GLOBALS['x_november'] = $rs->fields('november');
		$GLOBALS['x_december'] = $rs->fields('december');
		$GLOBALS['x_z13'] = $rs->fields('13');
		$GLOBALS['x_z14'] = $rs->fields('14');
		$GLOBALS['x_updated'] = $rs->fields('updated');
		$GLOBALS['x_username'] = $rs->fields('username');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_name'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_divisionid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_titleid'];
		$val[7] = $GLOBALS['x_january'];
		$val[8] = $GLOBALS['x_february'];
		$val[9] = $GLOBALS['x_march'];
		$val[10] = $GLOBALS['x_april'];
		$val[11] = $GLOBALS['x_may'];
		$val[12] = $GLOBALS['x_june'];
		$val[13] = $GLOBALS['x_july'];
		$val[14] = $GLOBALS['x_august'];
		$val[15] = $GLOBALS['x_september'];
		$val[16] = $GLOBALS['x_october'];
		$val[17] = $GLOBALS['x_november'];
		$val[18] = $GLOBALS['x_december'];
		$val[19] = $GLOBALS['x_z13'];
		$val[20] = $GLOBALS['x_z14'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_divisionid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_january'] = "";
		$GLOBALS['x_february'] = "";
		$GLOBALS['x_march'] = "";
		$GLOBALS['x_april'] = "";
		$GLOBALS['x_may'] = "";
		$GLOBALS['x_june'] = "";
		$GLOBALS['x_july'] = "";
		$GLOBALS['x_august'] = "";
		$GLOBALS['x_september'] = "";
		$GLOBALS['x_october'] = "";
		$GLOBALS['x_november'] = "";
		$GLOBALS['x_december'] = "";
		$GLOBALS['x_z13'] = "";
		$GLOBALS['x_z14'] = "";
		$GLOBALS['x_updated'] = "";
		$GLOBALS['x_username'] = "";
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
			$_SESSION["sort_rptannuala_empid"] = "";
			$_SESSION["sort_rptannuala_name"] = "";
			$_SESSION["sort_rptannuala_companyid"] = "";
			$_SESSION["sort_rptannuala_divisionid"] = "";
			$_SESSION["sort_rptannuala_deptid"] = "";
			$_SESSION["sort_rptannuala_titleid"] = "";
			$_SESSION["sort_rptannuala_january"] = "";
			$_SESSION["sort_rptannuala_february"] = "";
			$_SESSION["sort_rptannuala_march"] = "";
			$_SESSION["sort_rptannuala_april"] = "";
			$_SESSION["sort_rptannuala_may"] = "";
			$_SESSION["sort_rptannuala_june"] = "";
			$_SESSION["sort_rptannuala_july"] = "";
			$_SESSION["sort_rptannuala_august"] = "";
			$_SESSION["sort_rptannuala_september"] = "";
			$_SESSION["sort_rptannuala_october"] = "";
			$_SESSION["sort_rptannuala_november"] = "";
			$_SESSION["sort_rptannuala_december"] = "";
			$_SESSION["sort_rptannuala_z13"] = "";
			$_SESSION["sort_rptannuala_z14"] = "";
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
