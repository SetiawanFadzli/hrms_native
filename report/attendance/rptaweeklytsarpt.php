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
<?php include "function_file/function_cookies.php";?>
<?php

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();
$username = getMyCookies('keico_username');

// Table level constants
define("EW_REPORT_TABLE_VAR", "weekly_report", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "weekly_report_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "weekly_report_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "weekly_report_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "weekly_report_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "weekly_report_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`rep_sum_daily`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "`username`='$username'";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`name` ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;

// Table Level Group SQL
define("EW_REPORT_TABLE_FIRST_GROUP_FIELD", "", TRUE);
$EW_REPORT_TABLE_SQL_SELECT_GROUP = "SELECT DISTINCT " . EW_REPORT_TABLE_FIRST_GROUP_FIELD . " FROM " . $EW_REPORT_TABLE_SQL_FROM;

// Table Level Aggregate SQL
$EW_REPORT_TABLE_SQL_SELECT_AGG = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_AGG_PFX = "";
$EW_REPORT_TABLE_SQL_AGG_SFX = "";
$EW_REPORT_TABLE_SQL_SELECT_COUNT = "SELECT COUNT(*) FROM " . $EW_REPORT_TABLE_SQL_FROM;
$af_username = NULL; // Popup filter for username
$af_empid = NULL; // Popup filter for empid
$af_name = NULL; // Popup filter for name
$af_titleid = NULL; // Popup filter for titleid
$af_deptid = NULL; // Popup filter for deptid
$af_tot_normal = NULL; // Popup filter for tot_normal
$af_real_overtime = NULL; // Popup filter for real_overtime
$af_tdk_masuk = NULL; // Popup filter for tdk_masuk
$af_day_1 = NULL; // Popup filter for day_1
$af_day_2 = NULL; // Popup filter for day_2
$af_day_3 = NULL; // Popup filter for day_3
$af_day_4 = NULL; // Popup filter for day_4
$af_day_5 = NULL; // Popup filter for day_5
$af_day_6 = NULL; // Popup filter for day_6
$af_day_7 = NULL; // Popup filter for day_7
$af_day_8 = NULL; // Popup filter for day_8
$af_day_9 = NULL; // Popup filter for day_9
$af_day_10 = NULL; // Popup filter for day_10
$af_day_11 = NULL; // Popup filter for day_11
$af_day_12 = NULL; // Popup filter for day_12
$af_day_13 = NULL; // Popup filter for day_13
$af_day_14 = NULL; // Popup filter for day_14
?>

<?php
$sExport = @$_REQUEST["export"]; // Load export request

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
$nDisplayGrps = 50; // Groups per page
$nGrpRange = 10;

// Clear field for ext filter
$sClearExtFilter = "";

// Non-Text Extended Filters
// Text Extended Filters
// Custom filters

$ewrpt_CustomFilters = array();
?>

<?php

// Field variables
$x_username = NULL;
$x_empid = NULL;
$x_name = NULL;
$x_titleid = NULL;
$x_deptid = NULL;
$x_vt_normal = NULL;
$x_tot_normal = NULL;
$x_vt_jam_kerja = NULL;
$x_tot_jam_kerja = NULL;
$x_vt_terlambat = NULL;
$x_tot_terlambat = NULL;
$x_vt_ot1 = NULL;
$x_tot_ot1 = NULL;
$x_vt_ot2 = NULL;
$x_tot_ot2 = NULL;
$x_vt_ot3 = NULL;
$x_tot_ot3 = NULL;
$x_vt_ot4 = NULL;
$x_tot_ot4 = NULL;
$x_vt_overtime = NULL;
$x_real_overtime = NULL;
$x_vt_srtlbr = NULL;
$x_tot_srtlbr = NULL;
$x_masuk = NULL;
$x_masuklibur = NULL;
$x_tdk_lengkap = NULL;
$x_tdk_masuk = NULL;
$x_lbr_kerja = NULL;
$x_hari_libur = NULL;
$x_leave1 = NULL;
$x_leave2 = NULL;
$x_leave3 = NULL;
$x_leave4 = NULL;
$x_leave5 = NULL;
$x_leave6 = NULL;
$x_leave7 = NULL;
$x_leave8 = NULL;
$x_leave9 = NULL;
$x_leave10 = NULL;
$x_late = NULL;
$x_v_bulan = NULL;
$x_bulan = NULL;
$x_day_1 = NULL;
$x_day_2 = NULL;
$x_day_3 = NULL;
$x_day_4 = NULL;
$x_day_5 = NULL;
$x_day_6 = NULL;
$x_day_7 = NULL;
$x_day_8 = NULL;
$x_day_9 = NULL;
$x_day_10 = NULL;
$x_day_11 = NULL;
$x_day_12 = NULL;
$x_day_13 = NULL;
$x_day_14 = NULL;
$x_day_15 = NULL;
$x_day_16 = NULL;
$x_day_17 = NULL;
$x_day_18 = NULL;
$x_day_19 = NULL;
$x_day_20 = NULL;
$x_day_21 = NULL;
$x_day_22 = NULL;
$x_day_23 = NULL;
$x_day_24 = NULL;
$x_day_25 = NULL;
$x_day_26 = NULL;
$x_day_27 = NULL;
$x_day_28 = NULL;
$x_day_29 = NULL;
$x_day_30 = NULL;
$x_day_31 = NULL;
$x_temp1 = NULL;
$x_temp2 = NULL;
$x_temp3 = NULL;
$x_temp4 = NULL;
$x_temp5 = NULL;
$x_leave11 = NULL;
$x_leave12 = NULL;
$x_leave13 = NULL;
$x_leave14 = NULL;
$x_leave15 = NULL;
$x_leave16 = NULL;
$x_leave17 = NULL;
$x_leave18 = NULL;
$x_leave19 = NULL;
$x_leave20 = NULL;
$x_leave21 = NULL;
$x_leave22 = NULL;
$x_leave23 = NULL;
$x_leave24 = NULL;
$x_leave25 = NULL;

// Detail variables
$o_username = NULL; $t_username = NULL; $ft_username = 500; $rf_username = NULL; $rt_username = NULL;
$o_empid = NULL; $t_empid = NULL; $ft_empid = 500; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 500; $rf_name = NULL; $rt_name = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 500; $rf_titleid = NULL; $rt_titleid = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 500; $rf_deptid = NULL; $rt_deptid = NULL;
$o_tot_normal = NULL; $t_tot_normal = NULL; $ft_tot_normal = 500; $rf_tot_normal = NULL; $rt_tot_normal = NULL;
$o_real_overtime = NULL; $t_real_overtime = NULL; $ft_real_overtime = 500; $rf_real_overtime = NULL; $rt_real_overtime = NULL;
$o_tdk_masuk = NULL; $t_tdk_masuk = NULL; $ft_tdk_masuk = 500; $rf_tdk_masuk = NULL; $rt_tdk_masuk = NULL;
$o_day_1 = NULL; $t_day_1 = NULL; $ft_day_1 = 500; $rf_day_1 = NULL; $rt_day_1 = NULL;
$o_day_2 = NULL; $t_day_2 = NULL; $ft_day_2 = 500; $rf_day_2 = NULL; $rt_day_2 = NULL;
$o_day_3 = NULL; $t_day_3 = NULL; $ft_day_3 = 500; $rf_day_3 = NULL; $rt_day_3 = NULL;
$o_day_4 = NULL; $t_day_4 = NULL; $ft_day_4 = 500; $rf_day_4 = NULL; $rt_day_4 = NULL;
$o_day_5 = NULL; $t_day_5 = NULL; $ft_day_5 = 500; $rf_day_5 = NULL; $rt_day_5 = NULL;
$o_day_6 = NULL; $t_day_6 = NULL; $ft_day_6 = 500; $rf_day_6 = NULL; $rt_day_6 = NULL;
$o_day_7 = NULL; $t_day_7 = NULL; $ft_day_7 = 500; $rf_day_7 = NULL; $rt_day_7 = NULL;
$o_day_8 = NULL; $t_day_8 = NULL; $ft_day_8 = 500; $rf_day_8 = NULL; $rt_day_8 = NULL;
$o_day_9 = NULL; $t_day_9 = NULL; $ft_day_9 = 500; $rf_day_9 = NULL; $rt_day_9 = NULL;
$o_day_10 = NULL; $t_day_10 = NULL; $ft_day_10 = 500; $rf_day_10 = NULL; $rt_day_10 = NULL;
$o_day_11 = NULL; $t_day_11 = NULL; $ft_day_11 = 500; $rf_day_11 = NULL; $rt_day_11 = NULL;
$o_day_12 = NULL; $t_day_12 = NULL; $ft_day_12 = 500; $rf_day_12 = NULL; $rt_day_12 = NULL;
$o_day_13 = NULL; $t_day_13 = NULL; $ft_day_13 = 500; $rf_day_13 = NULL; $rt_day_13 = NULL;
$o_day_14 = NULL; $t_day_14 = NULL; $ft_day_14 = 500; $rf_day_14 = NULL; $rt_day_14 = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 23;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
<script type="text/javascript">
var EW_REPORT_DATE_SEPARATOR = "/";
if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
</script>
<script type="text/javascript" src="report/phprptjs/ewrpt.js"></script>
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
<!-- Table Container (Begin) -->
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
  <p>
    <!-- top slot -->
    <a name="top"></a>
    <span style="font-weight: bold;	color: #900; font-size:12px">Attendance -> Weekly Report</span></p>
    <?php
        echo "<b>Periode : " . $_SESSION["date1"] . "&nbsp; &nbsp; To &nbsp; &nbsp;" . $_SESSION["date2"] . "</b>";
    ?>
  	<br /><br />
    <?php  
if (@$sExport == "") { ?>
    <a href="<?php echo $uri;?>?menu=rptaweeklytsarpt.php&export=html">Printer Friendly</a> &nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptaweeklytsarpt.php&export=excel">Export to Excel</a> &nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptaweeklytsarpt.php&export=word">Export to Word</a>
    <?php } ?>
    <br /><br /><br />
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
<!-- summary report starts -->
<div id="report_summary">
<table class="ewGrid" cellspacing="0"><tr>
	<td class="ewGridContent">
<!-- Report Grid (Begin) -->
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0" style="width: 1300px;">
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
<?php 
	if (@$sExport <> "") { 
?>
		<td rowspan="2" valign="bottom" class="ewTableHeader">
		Empid
		</td>
<?php 
	} else { 
?>
		<td rowspan="2" class="ewTableHeader" style="width: 100px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Empid</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") {
?>
		<td rowspan="2" valign="bottom" class="ewTableHeader">
		Name
		</td>
<?php 
	} else { 
?>
		<td rowspan="2" class="ewTableHeader" style="width: 200px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Name</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td rowspan="2" valign="bottom" class="ewTableHeader">
		Dept
		</td>
<?php 
	} else { 
?>
		<td  rowspan="2" class="ewTableHeader" style="width: 175px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Dept</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td rowspan="2" valign="bottom" class="ewTableHeader">
		Title
		</td>
<?php 
	} else { 
?>
		<td rowspan="2"  class="ewTableHeader" style="width: 175px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Title</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td  rowspan="2" valign="bottom" class="ewTableHeader">
		Normal
		</td>
<?php 
	} else { 
?>
		<td  rowspan="2" class="ewTableHeader" style="width: 55px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Normal</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td  rowspan="2" valign="bottom" class="ewTableHeader">
		Overtime
		</td>
<?php 
	} else { 
?>
		<td  rowspan="2" class="ewTableHeader" style="width: 55px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Overtime</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td  rowspan="2" valign="bottom" class="ewTableHeader">
		Absenst
		</td>
<?php 
	} else { 
?>
		<td  rowspan="2" class="ewTableHeader" style="width: 55px;">
			<table cellspacing="0" class="ewTableHeaderBtn">
				<tr>
					<td>Absent</td>
				</tr>
			</table>
		</td>
<?php 
	} 
	
	if (@$sExport <> "") { 
?>
		<td COLSPAN="14" valign="bottom" class="ewTableHeader" align="center" >
			Date
		</td>
<?php 
	} else { 
?>
		<td COLSPAN="14" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn" align="">
				<tr>
					<td align="center">Date</td>
				</tr>
			</table>
		</td>
<?php 
	} 
?>
</tr>
<tr>
	<?php 
	//include"../connhr_atts.php";
	$sql="select * from `cutoff` where `cutoff`.`username`='$username'";
	$RqueryR=sql_query($sql);	
	$data=sql_fetch_array($RqueryR);

	for ($i=1;$i<=7;$i++){
		if (@$sExport <> "") { 
	?>
			<td height="18" colspan="2" align="center" valign="bottom" class="ewTableHeader">
				<?php echo $data["day_".($i + 1)] ?>
			</td>
	<?php 
		} else { 
	?>
				<td colspan="2" class="ewTableHeader">
					<table cellspacing="0" class="ewTableHeaderBtn">
						<tr>
							<td align="center"><?php echo $data["day_".($i + 1)] ?></td>
						</tr>
					</table>
				</td>
	<?php 
		} 
	}
	?>
</tr>
	</thead>
	<tbody>
		<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;
	$sItemRowClass = " class=\"ewTableRow\""; // Set row color
	
	if ($nRecCount % 2 <> 1)// Display alternate color for rows
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		
		<td<?php echo $sItemRowClass; ?>>
			<?php echo "<a href='employee.php?menu=tbempinfa.php&action=selectuser&empid=$x_empid'>". ewrpt_ViewValue($x_empid) ."</a>"?>
		</td>
		<td<?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_name) ?>
		</td>
		<td<?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_deptid) ?>
		</td>
		<td<?php echo $sItemRowClass; ?>>
			<?php echo ewrpt_ViewValue($x_titleid) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_tot_normal) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_real_overtime) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_tdk_masuk) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_1) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_2) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_3) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_4) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_5) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_6) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_7) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_8) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_9) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_10) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_11) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_12) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_13) ?>
		</td>
		<td<?php echo $sItemRowClass; ?> align="center" style="width: 50px;">
			<?php echo ewrpt_ViewValue($x_day_14) ?>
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
		<?php
			// Get total count from sql directly
			$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT_COUNT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
			$rstot = $conn->Execute($sSql);
			
			if ($rstot)
				$rstotcnt = ($rstot->RecordCount()>1) ? $rstot->RecordCount() : $rstot->fields[0];
			else
				$rstotcnt = 0;

			// Get total from sql directly
			$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT_AGG, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
			$sSql = $EW_REPORT_TABLE_SQL_AGG_PFX . $sSql . $EW_REPORT_TABLE_SQL_AGG_SFX;

			//echo "sql: " . $sSql . "<br>";
			$rsagg = $conn->Execute($sSql);
			if ($rsagg) {
				
			}
			else {

				// Accumulate grand summary from detail records
				$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, "", "");
				$rs = $conn->Execute($sSql);
				if ($rs) {
					GetRow(1);
					while (!$rs->EOF) {
						AccumulateGrandSummary();
						GetRow(2);
					}
				}
			}
		 
			if ($nTotalGrps > 0) { 
					?>
				<!-- tr><td colspan="22"><span class="phpreportmaker">&nbsp;<br /></span></td></tr -->
				<tr>
					<td colspan="22">
						<table width="649" border="0" cellspacing="2" cellpadding="2">
							<tr style="font-size:10px; border:0;">
								<td width="22" style="border:0;"><strong>:::</strong></td>
								<td width="22" style="border:0;">=</td>
								<td width="155" style="border:0;"><strong>Current Holiday</strong></td>
								<td width="22" style="border:0;"><strong>|||</strong></td>
								<td width="22" style="border:0;"><strong>=</strong></td>
								<td width="155" style="border:0;"><strong>Holiday</strong></td>
								<td width="19" style="border:0;"><strong>A</strong></td>
								<td width="19" style="border:0;"><strong>=</strong></td>
								<td style="border:0;"><strong>Absent</strong></td>
							</tr>
							<?php
								$n=0;
								
								$query="select * from `tbtleavea` order by `leaveid` asc";
								$mysql=sql_query($query);
								
								while($r=sql_fetch_array($mysql)){
									$n++;
									
									$leaveid[$n]=$r['leaveid'];
									$equal[$n]="=";
									$leavename[$n]=$r['leavename'];
								}
						
								$loop=($n % 3 == 0)?0:1;
						
								for($i=1;$i <= (intval($n / 3) + $loop);$i++){
									$j=$j3 + 1;
									$j2=$j + 1;
									$j3=$j2 + 1;
							?>
									<tr style="font-size:10px; border:0;">
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j])) echo $leaveid[$j];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j])) echo $equal[$j];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j])) echo $leavename[$j];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j2])) echo $leaveid[$j2];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j2])) echo $equal[$j2];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j2])) echo $leavename[$j2];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j3])) echo $leaveid[$j3];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j3])) echo $equal[$j3];?></td>
										<td style="border:0; font-weight:bold"><?php if(!empty($leaveid[$j3])) echo $leavename[$j3];?></td>
									</tr>
							<?php
								}
							?>
						</table>
						<p>Grand Total (<?php echo ewrpt_FormatNumber($rstotcnt,0,-2,-2,-2); ?> Detail Records)</p>
					</td>
				</tr>
	<?php 
			} 
	?>
	</tfoot>
</table>
</div>
<div class="ewGridLowerPanel">
<form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptaweeklytsarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		<td align="right" valign="top" nowrap><span class="phpreportmaker">Groups Per Page&nbsp;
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
</td></tr></table>
</div>
<!-- Summary Report Ends -->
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
<?php
$conn->Close();

// display elapsed time
if (defined("EW_REPORT_DEBUG_ENABLED"))
	echo ewrpt_calcElapsedTime($starttime);
?>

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
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_vt_normal'] = $rs->fields('vt_normal');
		$GLOBALS['x_tot_normal'] = $rs->fields('tot_normal');
		$GLOBALS['x_vt_jam_kerja'] = $rs->fields('vt_jam_kerja');
		$GLOBALS['x_tot_jam_kerja'] = $rs->fields('tot_jam_kerja');
		$GLOBALS['x_vt_terlambat'] = $rs->fields('vt_terlambat');
		$GLOBALS['x_tot_terlambat'] = $rs->fields('tot_terlambat');
		$GLOBALS['x_vt_ot1'] = $rs->fields('vt_ot1');
		$GLOBALS['x_tot_ot1'] = $rs->fields('tot_ot1');
		$GLOBALS['x_vt_ot2'] = $rs->fields('vt_ot2');
		$GLOBALS['x_tot_ot2'] = $rs->fields('tot_ot2');
		$GLOBALS['x_vt_ot3'] = $rs->fields('vt_ot3');
		$GLOBALS['x_tot_ot3'] = $rs->fields('tot_ot3');
		$GLOBALS['x_vt_ot4'] = $rs->fields('vt_ot4');
		$GLOBALS['x_tot_ot4'] = $rs->fields('tot_ot4');
		$GLOBALS['x_vt_overtime'] = $rs->fields('vt_overtime');
		$GLOBALS['x_real_overtime'] = $rs->fields('real_overtime');
		$GLOBALS['x_vt_srtlbr'] = $rs->fields('vt_srtlbr');
		$GLOBALS['x_tot_srtlbr'] = $rs->fields('tot_srtlbr');
		$GLOBALS['x_masuk'] = $rs->fields('masuk');
		$GLOBALS['x_masuklibur'] = $rs->fields('masuklibur');
		$GLOBALS['x_tdk_lengkap'] = $rs->fields('tdk_lengkap');
		$GLOBALS['x_tdk_masuk'] = $rs->fields('tdk_masuk');
		$GLOBALS['x_lbr_kerja'] = $rs->fields('lbr_kerja');
		$GLOBALS['x_hari_libur'] = $rs->fields('hari_libur');
		$GLOBALS['x_leave1'] = $rs->fields('leave1');
		$GLOBALS['x_leave2'] = $rs->fields('leave2');
		$GLOBALS['x_leave3'] = $rs->fields('leave3');
		$GLOBALS['x_leave4'] = $rs->fields('leave4');
		$GLOBALS['x_leave5'] = $rs->fields('leave5');
		$GLOBALS['x_leave6'] = $rs->fields('leave6');
		$GLOBALS['x_leave7'] = $rs->fields('leave7');
		$GLOBALS['x_leave8'] = $rs->fields('leave8');
		$GLOBALS['x_leave9'] = $rs->fields('leave9');
		$GLOBALS['x_leave10'] = $rs->fields('leave10');
		$GLOBALS['x_late'] = $rs->fields('late');
		$GLOBALS['x_v_bulan'] = $rs->fields('v_bulan');
		$GLOBALS['x_bulan'] = $rs->fields('bulan');
		$GLOBALS['x_day_1'] = $rs->fields('day_1');
		$GLOBALS['x_day_2'] = $rs->fields('day_2');
		$GLOBALS['x_day_3'] = $rs->fields('day_3');
		$GLOBALS['x_day_4'] = $rs->fields('day_4');
		$GLOBALS['x_day_5'] = $rs->fields('day_5');
		$GLOBALS['x_day_6'] = $rs->fields('day_6');
		$GLOBALS['x_day_7'] = $rs->fields('day_7');
		$GLOBALS['x_day_8'] = $rs->fields('day_8');
		$GLOBALS['x_day_9'] = $rs->fields('day_9');
		$GLOBALS['x_day_10'] = $rs->fields('day_10');
		$GLOBALS['x_day_11'] = $rs->fields('day_11');
		$GLOBALS['x_day_12'] = $rs->fields('day_12');
		$GLOBALS['x_day_13'] = $rs->fields('day_13');
		$GLOBALS['x_day_14'] = $rs->fields('day_14');
		$GLOBALS['x_day_15'] = $rs->fields('day_15');
		$GLOBALS['x_day_16'] = $rs->fields('day_16');
		$GLOBALS['x_day_17'] = $rs->fields('day_17');
		$GLOBALS['x_day_18'] = $rs->fields('day_18');
		$GLOBALS['x_day_19'] = $rs->fields('day_19');
		$GLOBALS['x_day_20'] = $rs->fields('day_20');
		$GLOBALS['x_day_21'] = $rs->fields('day_21');
		$GLOBALS['x_day_22'] = $rs->fields('day_22');
		$GLOBALS['x_day_23'] = $rs->fields('day_23');
		$GLOBALS['x_day_24'] = $rs->fields('day_24');
		$GLOBALS['x_day_25'] = $rs->fields('day_25');
		$GLOBALS['x_day_26'] = $rs->fields('day_26');
		$GLOBALS['x_day_27'] = $rs->fields('day_27');
		$GLOBALS['x_day_28'] = $rs->fields('day_28');
		$GLOBALS['x_day_29'] = $rs->fields('day_29');
		$GLOBALS['x_day_30'] = $rs->fields('day_30');
		$GLOBALS['x_day_31'] = $rs->fields('day_31');
		$GLOBALS['x_temp1'] = $rs->fields('temp1');
		$GLOBALS['x_temp2'] = $rs->fields('temp2');
		$GLOBALS['x_temp3'] = $rs->fields('temp3');
		$GLOBALS['x_temp4'] = $rs->fields('temp4');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_leave11'] = $rs->fields('leave11');
		$GLOBALS['x_leave12'] = $rs->fields('leave12');
		$GLOBALS['x_leave13'] = $rs->fields('leave13');
		$GLOBALS['x_leave14'] = $rs->fields('leave14');
		$GLOBALS['x_leave15'] = $rs->fields('leave15');
		$GLOBALS['x_leave16'] = $rs->fields('leave16');
		$GLOBALS['x_leave17'] = $rs->fields('leave17');
		$GLOBALS['x_leave18'] = $rs->fields('leave18');
		$GLOBALS['x_leave19'] = $rs->fields('leave19');
		$GLOBALS['x_leave20'] = $rs->fields('leave20');
		$GLOBALS['x_leave21'] = $rs->fields('leave21');
		$GLOBALS['x_leave22'] = $rs->fields('leave22');
		$GLOBALS['x_leave23'] = $rs->fields('leave23');
		$GLOBALS['x_leave24'] = $rs->fields('leave24');
		$GLOBALS['x_leave25'] = $rs->fields('leave25');
		$val[1] = $GLOBALS['x_username'];
		$val[2] = $GLOBALS['x_empid'];
		$val[3] = $GLOBALS['x_name'];
		$val[4] = $GLOBALS['x_titleid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_tot_normal'];
		$val[7] = $GLOBALS['x_real_overtime'];
		$val[8] = $GLOBALS['x_tdk_masuk'];
		$val[9] = $GLOBALS['x_day_1'];
		$val[10] = $GLOBALS['x_day_2'];
		$val[11] = $GLOBALS['x_day_3'];
		$val[12] = $GLOBALS['x_day_4'];
		$val[13] = $GLOBALS['x_day_5'];
		$val[14] = $GLOBALS['x_day_6'];
		$val[15] = $GLOBALS['x_day_7'];
		$val[16] = $GLOBALS['x_day_8'];
		$val[17] = $GLOBALS['x_day_9'];
		$val[18] = $GLOBALS['x_day_10'];
		$val[19] = $GLOBALS['x_day_11'];
		$val[20] = $GLOBALS['x_day_12'];
		$val[21] = $GLOBALS['x_day_13'];
		$val[22] = $GLOBALS['x_day_14'];
	} else {		
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_vt_normal'] = "";
		$GLOBALS['x_tot_normal'] = "";
		$GLOBALS['x_vt_jam_kerja'] = "";
		$GLOBALS['x_tot_jam_kerja'] = "";
		$GLOBALS['x_vt_terlambat'] = "";
		$GLOBALS['x_tot_terlambat'] = "";
		$GLOBALS['x_vt_ot1'] = "";
		$GLOBALS['x_tot_ot1'] = "";
		$GLOBALS['x_vt_ot2'] = "";
		$GLOBALS['x_tot_ot2'] = "";
		$GLOBALS['x_vt_ot3'] = "";
		$GLOBALS['x_tot_ot3'] = "";
		$GLOBALS['x_vt_ot4'] = "";
		$GLOBALS['x_tot_ot4'] = "";
		$GLOBALS['x_vt_overtime'] = "";
		$GLOBALS['x_real_overtime'] = "";
		$GLOBALS['x_vt_srtlbr'] = "";
		$GLOBALS['x_tot_srtlbr'] = "";
		$GLOBALS['x_masuk'] = "";
		$GLOBALS['x_masuklibur'] = "";
		$GLOBALS['x_tdk_lengkap'] = "";
		$GLOBALS['x_tdk_masuk'] = "";
		$GLOBALS['x_lbr_kerja'] = "";
		$GLOBALS['x_hari_libur'] = "";
		$GLOBALS['x_leave1'] = "";
		$GLOBALS['x_leave2'] = "";
		$GLOBALS['x_leave3'] = "";
		$GLOBALS['x_leave4'] = "";
		$GLOBALS['x_leave5'] = "";
		$GLOBALS['x_leave6'] = "";
		$GLOBALS['x_leave7'] = "";
		$GLOBALS['x_leave8'] = "";
		$GLOBALS['x_leave9'] = "";
		$GLOBALS['x_leave10'] = "";
		$GLOBALS['x_late'] = "";
		$GLOBALS['x_v_bulan'] = "";
		$GLOBALS['x_bulan'] = "";
		$GLOBALS['x_day_1'] = "";
		$GLOBALS['x_day_2'] = "";
		$GLOBALS['x_day_3'] = "";
		$GLOBALS['x_day_4'] = "";
		$GLOBALS['x_day_5'] = "";
		$GLOBALS['x_day_6'] = "";
		$GLOBALS['x_day_7'] = "";
		$GLOBALS['x_day_8'] = "";
		$GLOBALS['x_day_9'] = "";
		$GLOBALS['x_day_10'] = "";
		$GLOBALS['x_day_11'] = "";
		$GLOBALS['x_day_12'] = "";
		$GLOBALS['x_day_13'] = "";
		$GLOBALS['x_day_14'] = "";
		$GLOBALS['x_day_15'] = "";
		$GLOBALS['x_day_16'] = "";
		$GLOBALS['x_day_17'] = "";
		$GLOBALS['x_day_18'] = "";
		$GLOBALS['x_day_19'] = "";
		$GLOBALS['x_day_20'] = "";
		$GLOBALS['x_day_21'] = "";
		$GLOBALS['x_day_22'] = "";
		$GLOBALS['x_day_23'] = "";
		$GLOBALS['x_day_24'] = "";
		$GLOBALS['x_day_25'] = "";
		$GLOBALS['x_day_26'] = "";
		$GLOBALS['x_day_27'] = "";
		$GLOBALS['x_day_28'] = "";
		$GLOBALS['x_day_29'] = "";
		$GLOBALS['x_day_30'] = "";
		$GLOBALS['x_day_31'] = "";
		$GLOBALS['x_temp1'] = "";
		$GLOBALS['x_temp2'] = "";
		$GLOBALS['x_temp3'] = "";
		$GLOBALS['x_temp4'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_leave11'] = "";
		$GLOBALS['x_leave12'] = "";
		$GLOBALS['x_leave13'] = "";
		$GLOBALS['x_leave14'] = "";
		$GLOBALS['x_leave15'] = "";
		$GLOBALS['x_leave16'] = "";
		$GLOBALS['x_leave17'] = "";
		$GLOBALS['x_leave18'] = "";
		$GLOBALS['x_leave19'] = "";
		$GLOBALS['x_leave20'] = "";
		$GLOBALS['x_leave21'] = "";
		$GLOBALS['x_leave22'] = "";
		$GLOBALS['x_leave23'] = "";
		$GLOBALS['x_leave24'] = "";
		$GLOBALS['x_leave25'] = "";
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
				$nDisplayGrps = 50; // Non-numeric, load default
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
			$nDisplayGrps = 50; // Load default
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
			$_SESSION["sort_weekly_report_empid"] = "";
			$_SESSION["sort_weekly_report_name"] = "";
			$_SESSION["sort_weekly_report_titleid"] = "";
			$_SESSION["sort_weekly_report_deptid"] = "";
			$_SESSION["sort_weekly_report_tot_normal"] = "";
			$_SESSION["sort_weekly_report_real_overtime"] = "";
			$_SESSION["sort_weekly_report_tdk_masuk"] = "";
			$_SESSION["sort_weekly_report_day_1"] = "";
			$_SESSION["sort_weekly_report_day_2"] = "";
			$_SESSION["sort_weekly_report_day_3"] = "";
			$_SESSION["sort_weekly_report_day_4"] = "";
			$_SESSION["sort_weekly_report_day_5"] = "";
			$_SESSION["sort_weekly_report_day_6"] = "";
			$_SESSION["sort_weekly_report_day_7"] = "";
			$_SESSION["sort_weekly_report_day_8"] = "";
			$_SESSION["sort_weekly_report_day_9"] = "";
			$_SESSION["sort_weekly_report_day_10"] = "";
			$_SESSION["sort_weekly_report_day_11"] = "";
			$_SESSION["sort_weekly_report_day_12"] = "";
			$_SESSION["sort_weekly_report_day_13"] = "";
			$_SESSION["sort_weekly_report_day_14"] = "";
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
