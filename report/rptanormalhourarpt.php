<?php
session_start();
ob_start();
?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "phprptinc/ewrcfgb3.php"; ?>
<?php include "phprptinc/ewmysql.php"; ?>
<?php include "phprptinc/ewrfn3.php"; ?>
<?php include "phprptinc/function_getdate.php"; ?>
<?php

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptanormalhoura", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptanormalhoura_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptanormalhoura_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptanormalhoura_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptanormalhoura_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptanormalhoura_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "tbanormalhoura inner join tbempinfa on tbanormalhoura.empid=tbempinfa.empid";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT tbanormalhoura.empid, tbempinfa.firstname, tbempinfa.midname, tbempinfa.lastname, tbempinfa.deptid, tbanormalhoura.t1, tbanormalhoura.t2, tbanormalhoura.t3, tbanormalhoura.t4, tbanormalhoura.t5, tbanormalhoura.t6, tbanormalhoura.t7, tbanormalhoura.t8, tbanormalhoura.t9, tbanormalhoura.t10, tbanormalhoura.t11, tbanormalhoura.t12, tbanormalhoura.t13, tbanormalhoura.t14, tbanormalhoura.t15, tbanormalhoura.t16, tbanormalhoura.t17, tbanormalhoura.t18, tbanormalhoura.t19, tbanormalhoura.t20, tbanormalhoura.t21, tbanormalhoura.t22, tbanormalhoura.t23, tbanormalhoura.t24, tbanormalhoura.t25, tbanormalhoura.t26, tbanormalhoura.t27, tbanormalhoura.t28, tbanormalhoura.t29, tbanormalhoura.t30, tbanormalhoura.t31, tbanormalhoura.total FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";
$af_empid = NULL; // Popup filter for empid
$af_firstname = NULL; // Popup filter for firstname
$af_midname = NULL; // Popup filter for midname
$af_lastname = NULL; // Popup filter for lastname
$af_deptid = NULL; // Popup filter for deptid
$af_t1 = NULL; // Popup filter for t1
$af_t2 = NULL; // Popup filter for t2
$af_t3 = NULL; // Popup filter for t3
$af_t4 = NULL; // Popup filter for t4
$af_t5 = NULL; // Popup filter for t5
$af_t6 = NULL; // Popup filter for t6
$af_t7 = NULL; // Popup filter for t7
$af_t8 = NULL; // Popup filter for t8
$af_t9 = NULL; // Popup filter for t9
$af_t10 = NULL; // Popup filter for t10
$af_t11 = NULL; // Popup filter for t11
$af_t12 = NULL; // Popup filter for t12
$af_t13 = NULL; // Popup filter for t13
$af_t14 = NULL; // Popup filter for t14
$af_t15 = NULL; // Popup filter for t15
$af_t16 = NULL; // Popup filter for t16
$af_t17 = NULL; // Popup filter for t17
$af_t18 = NULL; // Popup filter for t18
$af_t19 = NULL; // Popup filter for t19
$af_t20 = NULL; // Popup filter for t20
$af_t21 = NULL; // Popup filter for t21
$af_t22 = NULL; // Popup filter for t22
$af_t23 = NULL; // Popup filter for t23
$af_t24 = NULL; // Popup filter for t24
$af_t25 = NULL; // Popup filter for t25
$af_t26 = NULL; // Popup filter for t26
$af_t27 = NULL; // Popup filter for t27
$af_t28 = NULL; // Popup filter for t28
$af_t29 = NULL; // Popup filter for t29
$af_t30 = NULL; // Popup filter for t30
$af_t31 = NULL; // Popup filter for t31
$af_total = NULL; // Popup filter for total
?>
<?php
$sExport = @$_GET["export"]; // Load export request
if ($sExport == "html") {

	// Printer friendly
}
if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
}
if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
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
$x_firstname = NULL;
$x_midname = NULL;
$x_lastname = NULL;
$x_deptid = NULL;
$x_t1 = NULL;
$x_t2 = NULL;
$x_t3 = NULL;
$x_t4 = NULL;
$x_t5 = NULL;
$x_t6 = NULL;
$x_t7 = NULL;
$x_t8 = NULL;
$x_t9 = NULL;
$x_t10 = NULL;
$x_t11 = NULL;
$x_t12 = NULL;
$x_t13 = NULL;
$x_t14 = NULL;
$x_t15 = NULL;
$x_t16 = NULL;
$x_t17 = NULL;
$x_t18 = NULL;
$x_t19 = NULL;
$x_t20 = NULL;
$x_t21 = NULL;
$x_t22 = NULL;
$x_t23 = NULL;
$x_t24 = NULL;
$x_t25 = NULL;
$x_t26 = NULL;
$x_t27 = NULL;
$x_t28 = NULL;
$x_t29 = NULL;
$x_t30 = NULL;
$x_t31 = NULL;
$x_total = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_midname = NULL; $t_midname = NULL; $ft_midname = 200; $rf_midname = NULL; $rt_midname = NULL;
$o_lastname = NULL; $t_lastname = NULL; $ft_lastname = 200; $rf_lastname = NULL; $rt_lastname = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_t1 = NULL; $t_t1 = NULL; $ft_t1 = 3; $rf_t1 = NULL; $rt_t1 = NULL;
$o_t2 = NULL; $t_t2 = NULL; $ft_t2 = 3; $rf_t2 = NULL; $rt_t2 = NULL;
$o_t3 = NULL; $t_t3 = NULL; $ft_t3 = 3; $rf_t3 = NULL; $rt_t3 = NULL;
$o_t4 = NULL; $t_t4 = NULL; $ft_t4 = 3; $rf_t4 = NULL; $rt_t4 = NULL;
$o_t5 = NULL; $t_t5 = NULL; $ft_t5 = 3; $rf_t5 = NULL; $rt_t5 = NULL;
$o_t6 = NULL; $t_t6 = NULL; $ft_t6 = 3; $rf_t6 = NULL; $rt_t6 = NULL;
$o_t7 = NULL; $t_t7 = NULL; $ft_t7 = 3; $rf_t7 = NULL; $rt_t7 = NULL;
$o_t8 = NULL; $t_t8 = NULL; $ft_t8 = 3; $rf_t8 = NULL; $rt_t8 = NULL;
$o_t9 = NULL; $t_t9 = NULL; $ft_t9 = 3; $rf_t9 = NULL; $rt_t9 = NULL;
$o_t10 = NULL; $t_t10 = NULL; $ft_t10 = 3; $rf_t10 = NULL; $rt_t10 = NULL;
$o_t11 = NULL; $t_t11 = NULL; $ft_t11 = 3; $rf_t11 = NULL; $rt_t11 = NULL;
$o_t12 = NULL; $t_t12 = NULL; $ft_t12 = 3; $rf_t12 = NULL; $rt_t12 = NULL;
$o_t13 = NULL; $t_t13 = NULL; $ft_t13 = 3; $rf_t13 = NULL; $rt_t13 = NULL;
$o_t14 = NULL; $t_t14 = NULL; $ft_t14 = 3; $rf_t14 = NULL; $rt_t14 = NULL;
$o_t15 = NULL; $t_t15 = NULL; $ft_t15 = 3; $rf_t15 = NULL; $rt_t15 = NULL;
$o_t16 = NULL; $t_t16 = NULL; $ft_t16 = 3; $rf_t16 = NULL; $rt_t16 = NULL;
$o_t17 = NULL; $t_t17 = NULL; $ft_t17 = 3; $rf_t17 = NULL; $rt_t17 = NULL;
$o_t18 = NULL; $t_t18 = NULL; $ft_t18 = 3; $rf_t18 = NULL; $rt_t18 = NULL;
$o_t19 = NULL; $t_t19 = NULL; $ft_t19 = 3; $rf_t19 = NULL; $rt_t19 = NULL;
$o_t20 = NULL; $t_t20 = NULL; $ft_t20 = 3; $rf_t20 = NULL; $rt_t20 = NULL;
$o_t21 = NULL; $t_t21 = NULL; $ft_t21 = 3; $rf_t21 = NULL; $rt_t21 = NULL;
$o_t22 = NULL; $t_t22 = NULL; $ft_t22 = 3; $rf_t22 = NULL; $rt_t22 = NULL;
$o_t23 = NULL; $t_t23 = NULL; $ft_t23 = 3; $rf_t23 = NULL; $rt_t23 = NULL;
$o_t24 = NULL; $t_t24 = NULL; $ft_t24 = 3; $rf_t24 = NULL; $rt_t24 = NULL;
$o_t25 = NULL; $t_t25 = NULL; $ft_t25 = 3; $rf_t25 = NULL; $rt_t25 = NULL;
$o_t26 = NULL; $t_t26 = NULL; $ft_t26 = 3; $rf_t26 = NULL; $rt_t26 = NULL;
$o_t27 = NULL; $t_t27 = NULL; $ft_t27 = 3; $rf_t27 = NULL; $rt_t27 = NULL;
$o_t28 = NULL; $t_t28 = NULL; $ft_t28 = 3; $rf_t28 = NULL; $rt_t28 = NULL;
$o_t29 = NULL; $t_t29 = NULL; $ft_t29 = 3; $rf_t29 = NULL; $rt_t29 = NULL;
$o_t30 = NULL; $t_t30 = NULL; $ft_t30 = 3; $rf_t30 = NULL; $rt_t30 = NULL;
$o_t31 = NULL; $t_t31 = NULL; $ft_t31 = 3; $rf_t31 = NULL; $rt_t31 = NULL;
$o_total = NULL; $t_total = NULL; $ft_total = 3; $rf_total = NULL; $rt_total = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 38;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
<?php } 
$periode1=$_GET["periode1"];
$periode2=$_GET["periode2"];
$nmbln=array("","Januari","Februari","April","Maret","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
$get_Year1=substr($periode1,0,4);
$get_Month1=substr($periode1,5,2)+0;
$get_Day1=substr($periode1,8,2);
$get_Year2=substr($periode2,0,4);
$get_Month2=substr($periode2,5,2)+0;
$get_Day2=substr($periode2,8,2);
$get_Periode1=$get_Day1. " " . $nmbln[$get_Month1]. " " . $get_Year1;
$get_Periode2=$get_Day2. " " . $nmbln[$get_Month2]. " " . $get_Year2;
if (@$sExport == "") { ?>
<a href="rptanormalhourarpt.php?export=html&periode1=<?php echo $periode1;?>&periode2=<?php echo $periode2;?>">Printer Friendly</a>
&nbsp;&nbsp;<a href="rptanormalhourarpt.php?export=excel&periode1=<?php echo $periode1;?>&periode2=<?php echo $periode2;?>">Export to Excel</a>
&nbsp;&nbsp;<a href="rptanormalhourarpt.php?export=word&periode1=<?php echo $periode1;?>&periode2=<?php echo $periode2;?>">Export to Word</a>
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
<?php } 	
	$from_years=substr($periode1,0,4);
	$from_month=substr($periode1,5,2);
	$from_date=substr($periode1,8,2);
	$to_years=substr($periode2,0,4);
	$to_month=substr($periode2,5,2);
	$to_date=substr($periode2,8,2);
	$periode1=$from_date."-".$from_month."-".$from_years;
	$periode2=$to_date."-".$to_month."-".$to_years;
	$from_date=$from_date+0;
	$from_month=$from_month+0;
	$from_years=$from_years+0;
	$to_date=$to_date+0;
	$to_month=$to_month+0;
	$to_years=to_years+0;
	echo "<strong>Period</strong> : &nbsp;&nbsp;$get_Periode1&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;$get_Periode2<br /><br />";
?>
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
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr>
<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
		Employee ID
		</td>
<?php } else { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
			<table cellspacing="0" class="ewTableHeaderBtn" style="vertical-align:middle;text-align:center"><tr>
			<td>Employee ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
		Name
		</td>
<?php } else { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
			<table cellspacing="0" class="ewTableHeaderBtn" style="vertical-align:middle;text-align:center"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
		Department
		</td>
<?php } else { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
			<table cellspacing="0" class="ewTableHeaderBtn" style="vertical-align:middle;text-align:center"><tr>
			<td>Department</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" colspan="31" style="text-align:center">
		Date
		</td>
<?php } else { ?>
		<td class="ewTableHeader" colspan="31" style="text-align:center">
			<table cellspacing="0" class="ewTableHeaderBtn" style="text-align:center"><tr>
			<td>Date</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
		Total
		</td>
<?php } else { ?>
		<td class="ewTableHeader" rowspan="2" style="vertical-align:middle;text-align:center">
			<table cellspacing="0" class="ewTableHeaderBtn" style="vertical-align:middle;text-align:center"><tr>
			<td>Total</td>
			</tr></table>
		</td>
<?php } ?>
	</tr>
    <tr>
    <?php
	$jmlhari=getDate1($from_month,$from_years);
	$i=$from_date;
	for($k=0;$k<=30;$k++){	
		if ($i>$jmlhari){$i=1;}
		if (@$sExport <> "") {
			echo "<td valign='bottom' class='ewTableHeader'>$i</td>";
		} else { 
			echo "<td class='ewTableHeader'><table cellspacing='0' class='ewTableHeaderBtn'><tr><td>$i</td></tr></table>
		</td>";
		}
		$i++;
	}
?>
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
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_firstname) ." ". ewrpt_ViewValue($x_midname) ." ".ewrpt_ViewValue($x_lastname) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_deptid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t1) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t2) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t3) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t4) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t5) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t6) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t7) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t8) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t9) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t10) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t11) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t12) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t13) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t14) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t15) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t16) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t17) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t18) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t19) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t20) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t21) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t22) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t23) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t24) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t25) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t26) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t27) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t28) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t29) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t30) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_t31) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_total) ?>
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
<form action="rptanormalhourarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="rptanormalhourarpt.php?start=<?php echo $Pager->FirstButton->Start ?>"><img src="phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="rptanormalhourarpt.php?start=<?php echo $Pager->PrevButton->Start ?>"><img src="phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="rptanormalhourarpt.php?start=<?php echo $Pager->NextButton->Start ?>"><img src="phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="rptanormalhourarpt.php?start=<?php echo $Pager->LastButton->Start ?>"><img src="phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_t1'] = $rs->fields('t1');
		$GLOBALS['x_t2'] = $rs->fields('t2');
		$GLOBALS['x_t3'] = $rs->fields('t3');
		$GLOBALS['x_t4'] = $rs->fields('t4');
		$GLOBALS['x_t5'] = $rs->fields('t5');
		$GLOBALS['x_t6'] = $rs->fields('t6');
		$GLOBALS['x_t7'] = $rs->fields('t7');
		$GLOBALS['x_t8'] = $rs->fields('t8');
		$GLOBALS['x_t9'] = $rs->fields('t9');
		$GLOBALS['x_t10'] = $rs->fields('t10');
		$GLOBALS['x_t11'] = $rs->fields('t11');
		$GLOBALS['x_t12'] = $rs->fields('t12');
		$GLOBALS['x_t13'] = $rs->fields('t13');
		$GLOBALS['x_t14'] = $rs->fields('t14');
		$GLOBALS['x_t15'] = $rs->fields('t15');
		$GLOBALS['x_t16'] = $rs->fields('t16');
		$GLOBALS['x_t17'] = $rs->fields('t17');
		$GLOBALS['x_t18'] = $rs->fields('t18');
		$GLOBALS['x_t19'] = $rs->fields('t19');
		$GLOBALS['x_t20'] = $rs->fields('t20');
		$GLOBALS['x_t21'] = $rs->fields('t21');
		$GLOBALS['x_t22'] = $rs->fields('t22');
		$GLOBALS['x_t23'] = $rs->fields('t23');
		$GLOBALS['x_t24'] = $rs->fields('t24');
		$GLOBALS['x_t25'] = $rs->fields('t25');
		$GLOBALS['x_t26'] = $rs->fields('t26');
		$GLOBALS['x_t27'] = $rs->fields('t27');
		$GLOBALS['x_t28'] = $rs->fields('t28');
		$GLOBALS['x_t29'] = $rs->fields('t29');
		$GLOBALS['x_t30'] = $rs->fields('t30');
		$GLOBALS['x_t31'] = $rs->fields('t31');
		$GLOBALS['x_total'] = $rs->fields('total');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_midname'];
		$val[4] = $GLOBALS['x_lastname'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_t1'];
		$val[7] = $GLOBALS['x_t2'];
		$val[8] = $GLOBALS['x_t3'];
		$val[9] = $GLOBALS['x_t4'];
		$val[10] = $GLOBALS['x_t5'];
		$val[11] = $GLOBALS['x_t6'];
		$val[12] = $GLOBALS['x_t7'];
		$val[13] = $GLOBALS['x_t8'];
		$val[14] = $GLOBALS['x_t9'];
		$val[15] = $GLOBALS['x_t10'];
		$val[16] = $GLOBALS['x_t11'];
		$val[17] = $GLOBALS['x_t12'];
		$val[18] = $GLOBALS['x_t13'];
		$val[19] = $GLOBALS['x_t14'];
		$val[20] = $GLOBALS['x_t15'];
		$val[21] = $GLOBALS['x_t16'];
		$val[22] = $GLOBALS['x_t17'];
		$val[23] = $GLOBALS['x_t18'];
		$val[24] = $GLOBALS['x_t19'];
		$val[25] = $GLOBALS['x_t20'];
		$val[26] = $GLOBALS['x_t21'];
		$val[27] = $GLOBALS['x_t22'];
		$val[28] = $GLOBALS['x_t23'];
		$val[29] = $GLOBALS['x_t24'];
		$val[30] = $GLOBALS['x_t25'];
		$val[31] = $GLOBALS['x_t26'];
		$val[32] = $GLOBALS['x_t27'];
		$val[33] = $GLOBALS['x_t28'];
		$val[34] = $GLOBALS['x_t29'];
		$val[35] = $GLOBALS['x_t30'];
		$val[36] = $GLOBALS['x_t31'];
		$val[37] = $GLOBALS['x_total'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_midname'] = "";
		$GLOBALS['x_lastname'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_t1'] = "";
		$GLOBALS['x_t2'] = "";
		$GLOBALS['x_t3'] = "";
		$GLOBALS['x_t4'] = "";
		$GLOBALS['x_t5'] = "";
		$GLOBALS['x_t6'] = "";
		$GLOBALS['x_t7'] = "";
		$GLOBALS['x_t8'] = "";
		$GLOBALS['x_t9'] = "";
		$GLOBALS['x_t10'] = "";
		$GLOBALS['x_t11'] = "";
		$GLOBALS['x_t12'] = "";
		$GLOBALS['x_t13'] = "";
		$GLOBALS['x_t14'] = "";
		$GLOBALS['x_t15'] = "";
		$GLOBALS['x_t16'] = "";
		$GLOBALS['x_t17'] = "";
		$GLOBALS['x_t18'] = "";
		$GLOBALS['x_t19'] = "";
		$GLOBALS['x_t20'] = "";
		$GLOBALS['x_t21'] = "";
		$GLOBALS['x_t22'] = "";
		$GLOBALS['x_t23'] = "";
		$GLOBALS['x_t24'] = "";
		$GLOBALS['x_t25'] = "";
		$GLOBALS['x_t26'] = "";
		$GLOBALS['x_t27'] = "";
		$GLOBALS['x_t28'] = "";
		$GLOBALS['x_t29'] = "";
		$GLOBALS['x_t30'] = "";
		$GLOBALS['x_t31'] = "";
		$GLOBALS['x_total'] = "";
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
			$_SESSION["sort_rptanormalhoura_empid"] = "";
			$_SESSION["sort_rptanormalhoura_firstname"] = "";
			$_SESSION["sort_rptanormalhoura_midname"] = "";
			$_SESSION["sort_rptanormalhoura_lastname"] = "";
			$_SESSION["sort_rptanormalhoura_deptid"] = "";
			$_SESSION["sort_rptanormalhoura_t1"] = "";
			$_SESSION["sort_rptanormalhoura_t2"] = "";
			$_SESSION["sort_rptanormalhoura_t3"] = "";
			$_SESSION["sort_rptanormalhoura_t4"] = "";
			$_SESSION["sort_rptanormalhoura_t5"] = "";
			$_SESSION["sort_rptanormalhoura_t6"] = "";
			$_SESSION["sort_rptanormalhoura_t7"] = "";
			$_SESSION["sort_rptanormalhoura_t8"] = "";
			$_SESSION["sort_rptanormalhoura_t9"] = "";
			$_SESSION["sort_rptanormalhoura_t10"] = "";
			$_SESSION["sort_rptanormalhoura_t11"] = "";
			$_SESSION["sort_rptanormalhoura_t12"] = "";
			$_SESSION["sort_rptanormalhoura_t13"] = "";
			$_SESSION["sort_rptanormalhoura_t14"] = "";
			$_SESSION["sort_rptanormalhoura_t15"] = "";
			$_SESSION["sort_rptanormalhoura_t16"] = "";
			$_SESSION["sort_rptanormalhoura_t17"] = "";
			$_SESSION["sort_rptanormalhoura_t18"] = "";
			$_SESSION["sort_rptanormalhoura_t19"] = "";
			$_SESSION["sort_rptanormalhoura_t20"] = "";
			$_SESSION["sort_rptanormalhoura_t21"] = "";
			$_SESSION["sort_rptanormalhoura_t22"] = "";
			$_SESSION["sort_rptanormalhoura_t23"] = "";
			$_SESSION["sort_rptanormalhoura_t24"] = "";
			$_SESSION["sort_rptanormalhoura_t25"] = "";
			$_SESSION["sort_rptanormalhoura_t26"] = "";
			$_SESSION["sort_rptanormalhoura_t27"] = "";
			$_SESSION["sort_rptanormalhoura_t28"] = "";
			$_SESSION["sort_rptanormalhoura_t29"] = "";
			$_SESSION["sort_rptanormalhoura_t30"] = "";
			$_SESSION["sort_rptanormalhoura_t31"] = "";
			$_SESSION["sort_rptanormalhoura_total"] = "";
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
