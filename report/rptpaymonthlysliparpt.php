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
?>
<?php include "phprptinc/ewrcfg3.php"; ?>
<?php include "phprptinc/ewmysql.php"; ?>
<?php include "phprptinc/ewrfn3.php"; ?>
<?php require ("../function_file/function_crypt.php"); ?>
<?php include "../function_file/function_cookies.php"; ?>
<?php

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptrekapmonthly_admin", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekapmonthly_admin_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekapmonthly_admin_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekapmonthly_admin_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekapmonthly_admin_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekapmonthly_admin_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`hr_rpt`.`rptrekapmonthly_".getMyCookies("keico_username")."`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;
$af_empid = NULL; // Popup filter for empid
$af_name = NULL; // Popup filter for name
$af_deptid = NULL; // Popup filter for deptid
$af_titleid = NULL; // Popup filter for titleid
$af_maritalsts = NULL; // Popup filter for maritalsts
$af_January = NULL; // Popup filter for January
$af_February = NULL; // Popup filter for February
$af_March = NULL; // Popup filter for March
$af_April = NULL; // Popup filter for April
$af_May = NULL; // Popup filter for May
$af_June = NULL; // Popup filter for June
$af_July = NULL; // Popup filter for July
$af_August = NULL; // Popup filter for August
$af_September = NULL; // Popup filter for September
$af_October = NULL; // Popup filter for October
$af_November = NULL; // Popup filter for November
$af_December = NULL; // Popup filter for December
$af_THR = NULL; // Popup filter for THR
$af_Bonus = NULL; // Popup filter for Bonus
?>
<?php
$sExport = @$_GET["export"]; // Load export request
if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=Monthly_Rekap_Slip' . date("dmY") .'.xls');
}
if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=Monthly_Rekap_Slip' . date("dmY") .'.doc');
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
$nDisplayGrps = 10; // Groups per page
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
$x_deptid = NULL;
$x_titleid = NULL;
$x_maritalsts = NULL;
$x_January = NULL;
$x_February = NULL;
$x_March = NULL;
$x_April = NULL;
$x_May = NULL;
$x_June = NULL;
$x_July = NULL;
$x_August = NULL;
$x_September = NULL;
$x_October = NULL;
$x_November = NULL;
$x_December = NULL;
$x_THR = NULL;
$x_Bonus = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 200; $rf_name = NULL; $rt_name = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
$o_maritalsts = NULL; $t_maritalsts = NULL; $ft_maritalsts = 200; $rf_maritalsts = NULL; $rt_maritalsts = NULL;
$o_January = NULL; $t_January = NULL; $ft_January = 5; $rf_January = NULL; $rt_January = NULL;
$o_February = NULL; $t_February = NULL; $ft_February = 5; $rf_February = NULL; $rt_February = NULL;
$o_March = NULL; $t_March = NULL; $ft_March = 5; $rf_March = NULL; $rt_March = NULL;
$o_April = NULL; $t_April = NULL; $ft_April = 5; $rf_April = NULL; $rt_April = NULL;
$o_May = NULL; $t_May = NULL; $ft_May = 5; $rf_May = NULL; $rt_May = NULL;
$o_June = NULL; $t_June = NULL; $ft_June = 5; $rf_June = NULL; $rt_June = NULL;
$o_July = NULL; $t_July = NULL; $ft_July = 5; $rf_July = NULL; $rt_July = NULL;
$o_August = NULL; $t_August = NULL; $ft_August = 5; $rf_August = NULL; $rt_August = NULL;
$o_September = NULL; $t_September = NULL; $ft_September = 5; $rf_September = NULL; $rt_September = NULL;
$o_October = NULL; $t_October = NULL; $ft_October = 5; $rf_October = NULL; $rt_October = NULL;
$o_November = NULL; $t_November = NULL; $ft_November = 5; $rf_November = NULL; $rt_November = NULL;
$o_December = NULL; $t_December = NULL; $ft_December = 5; $rf_December = NULL; $rt_December = NULL;
$o_THR = NULL; $t_THR = NULL; $ft_THR = 5; $rf_THR = NULL; $rt_THR = NULL;
$o_Bonus = NULL; $t_Bonus = NULL; $ft_Bonus = 5; $rf_Bonus = NULL; $rt_Bonus = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 20;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
<?php include "phprptinc/header.php"; ?>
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
<div style="padding-right:10px;">
  <p><span class="organization">Monthly Employee Salary (History)</span></p>
  <p><strong>Periode : <?php echo getMyCookies("yearfr");?></strong></p>
</div>

<br />
<?php if (@$sExport == "") { ?>
<a href="rptpaymonthlysliparpt.php?export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="rptpaymonthlysliparpt.php?export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="rptpaymonthlysliparpt.php?export=word">Export to Word</a>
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

	// Show header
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>Department</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Department</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
		Title</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Title</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
		Marital Status
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Marital Status</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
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
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
		THR
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>THR</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border1;?>'>
		Bonus
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Bonus</td>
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
<?php 
 $depts=explode(",",ewrpt_ViewValue($x_deptid));
  echo $depts[1]; 
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php 
 $titles=explode(",",ewrpt_ViewValue($x_titleid));
  echo $titles[1]; 
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php 
 $maritals=explode(",",ewrpt_ViewValue($x_maritalsts));
  echo $maritals[1]; 
?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_January))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_February))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_March))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_April))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_May))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_June))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_July))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_August))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_September))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_October))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_November))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_December))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_THR))), 0, '.', ',') ?>
</td>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_Bonus))), 0, '.', ',') ?>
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
<form action="rptpaymonthlysliparpt.php" name="ewpagerform" id="ewpagerform" class="ewForm">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="rptpaymonthlysliparpt.php?start=<?php echo $Pager->FirstButton->Start ?>"><img src="phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="rptpaymonthlysliparpt.php?start=<?php echo $Pager->PrevButton->Start ?>"><img src="phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="rptpaymonthlysliparpt.php?start=<?php echo $Pager->NextButton->Start ?>"><img src="phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="rptpaymonthlysliparpt.php?start=<?php echo $Pager->LastButton->Start ?>"><img src="phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
<?php include "phprptinc/footer.php"; ?>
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
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_maritalsts'] = $rs->fields('maritalsts');
		$GLOBALS['x_January'] = $rs->fields('January');
		$GLOBALS['x_February'] = $rs->fields('February');
		$GLOBALS['x_March'] = $rs->fields('March');
		$GLOBALS['x_April'] = $rs->fields('April');
		$GLOBALS['x_May'] = $rs->fields('May');
		$GLOBALS['x_June'] = $rs->fields('June');
		$GLOBALS['x_July'] = $rs->fields('July');
		$GLOBALS['x_August'] = $rs->fields('August');
		$GLOBALS['x_September'] = $rs->fields('September');
		$GLOBALS['x_October'] = $rs->fields('October');
		$GLOBALS['x_November'] = $rs->fields('November');
		$GLOBALS['x_December'] = $rs->fields('December');
		$GLOBALS['x_THR'] = $rs->fields('THR');
		$GLOBALS['x_Bonus'] = $rs->fields('Bonus');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_name'];
		$val[3] = $GLOBALS['x_deptid'];
		$val[4] = $GLOBALS['x_titleid'];
		$val[5] = $GLOBALS['x_maritalsts'];
		$val[6] = $GLOBALS['x_January'];
		$val[7] = $GLOBALS['x_February'];
		$val[8] = $GLOBALS['x_March'];
		$val[9] = $GLOBALS['x_April'];
		$val[10] = $GLOBALS['x_May'];
		$val[11] = $GLOBALS['x_June'];
		$val[12] = $GLOBALS['x_July'];
		$val[13] = $GLOBALS['x_August'];
		$val[14] = $GLOBALS['x_September'];
		$val[15] = $GLOBALS['x_October'];
		$val[16] = $GLOBALS['x_November'];
		$val[17] = $GLOBALS['x_December'];
		$val[18] = $GLOBALS['x_THR'];
		$val[19] = $GLOBALS['x_Bonus'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_maritalsts'] = "";
		$GLOBALS['x_January'] = "";
		$GLOBALS['x_February'] = "";
		$GLOBALS['x_March'] = "";
		$GLOBALS['x_April'] = "";
		$GLOBALS['x_May'] = "";
		$GLOBALS['x_June'] = "";
		$GLOBALS['x_July'] = "";
		$GLOBALS['x_August'] = "";
		$GLOBALS['x_September'] = "";
		$GLOBALS['x_October'] = "";
		$GLOBALS['x_November'] = "";
		$GLOBALS['x_December'] = "";
		$GLOBALS['x_THR'] = "";
		$GLOBALS['x_Bonus'] = "";
	}
}

//  Set up starting group
function SetUpStartGroup() {
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	// Exit if no groups
	if ($nDisplayGrps == 0)
		return;

	// Check for a 'start' parameter
	if (@$_GET[EW_REPORT_TABLE_START_GROUP] != "") {
		$nStartGrp = $_GET[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_GET["pageno"] != "") {
		$nPageNo = $_GET["pageno"];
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
	} elseif (@$_GET["cmd"] <> "") {
		$sCmd = $_GET["cmd"];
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
	$sWrk = @$_GET[EW_REPORT_TABLE_GROUP_PER_PAGE];
	if ($sWrk <> "") {
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 10; // Non-numeric, load default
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
			$nDisplayGrps = 10; // Load default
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
	if (strlen(@$_GET["cmd"]) > 0) {
		$sCmd = @$_GET["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_rptrekapmonthly_admin_empid"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_name"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_deptid"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_titleid"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_maritalsts"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_January"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_February"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_March"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_April"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_May"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_June"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_July"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_August"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_September"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_October"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_November"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_December"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_THR"] = "";
			$_SESSION["sort_rptrekapmonthly_admin_Bonus"] = "";
		}

	// Check for an Order parameter
	} elseif (strlen(@$_GET[EW_REPORT_TABLE_ORDER_BY]) > 0) {
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_GET[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_GET[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_GET[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
