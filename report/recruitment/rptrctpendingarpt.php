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

include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php"; 
include "report/phprptinc/ewrfn3.php"; 
include "report/phprptinc/ewsearch.php"; 
include "function_file/function_cookies.php";

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "tbrctpersinfa", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "tbrctpersinfa_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "tbrctpersinfa_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "tbrctpersinfa_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "tbrctpersinfa_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "tbrctpersinfa_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`tbrctpersinfa` inner join `tbrctplana` on `tbrctpersinfa`.`requestid`=`tbrctplana`.`requestid`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT `tbrctpersinfa`.* FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = getMyCookies("reportrecruit");
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`tbrctpersinfa`.`requestid`";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;
$af_empid = NULL; // Popup filter for empid
$af_firstname = NULL; // Popup filter for firstname
$af_midname = NULL; // Popup filter for midname
$af_lastname = NULL; // Popup filter for lastname
$af_relid = NULL; // Popup filter for relid
$af_genderid = NULL; // Popup filter for genderid
$af_maritalid = NULL; // Popup filter for maritalid
$af_numofchild = NULL; // Popup filter for numofchild
$af_burdofchild = NULL; // Popup filter for burdofchild
$af_email = NULL; // Popup filter for email
$af_hometelp = NULL; // Popup filter for hometelp
$af_homehp = NULL; // Popup filter for homehp
$af_homefax = NULL; // Popup filter for homefax
$af_age = NULL; // Popup filter for age
$af_nationality = NULL; // Popup filter for nationality
$af_ethnic = NULL; // Popup filter for ethnic
$af_drvlicenseid = NULL; // Popup filter for drvlicenseid
$af_citizenid = NULL; // Popup filter for citizenid
$af_blindcolor = NULL; // Popup filter for blindcolor
$af_reason = NULL; // Popup filter for reason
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
$nDisplayGrps = -1; // Groups per page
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
$x_birthday = NULL;
$x_hometown = NULL;
$x_relid = NULL;
$x_genderid = NULL;
$x_address1 = NULL;
$x_city1 = NULL;
$x_province1 = NULL;
$x_postcode1 = NULL;
$x_address2 = NULL;
$x_city2 = NULL;
$x_province2 = NULL;
$x_postcode2 = NULL;
$x_maritalid = NULL;
$x_numofchild = NULL;
$x_burdofchild = NULL;
$x_email = NULL;
$x_hometelp = NULL;
$x_homehp = NULL;
$x_homefax = NULL;
$x_age = NULL;
$x_weight = NULL;
$x_height = NULL;
$x_blood = NULL;
$x_nationality = NULL;
$x_ethnic = NULL;
$x_drvlicenseid = NULL;
$x_citizenid = NULL;
$x_blindcolor = NULL;
$x_flags = NULL;
$x_requestid = NULL;
$x_reason = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_midname = NULL; $t_midname = NULL; $ft_midname = 200; $rf_midname = NULL; $rt_midname = NULL;
$o_lastname = NULL; $t_lastname = NULL; $ft_lastname = 200; $rf_lastname = NULL; $rt_lastname = NULL;
$o_relid = NULL; $t_relid = NULL; $ft_relid = 200; $rf_relid = NULL; $rt_relid = NULL;
$o_genderid = NULL; $t_genderid = NULL; $ft_genderid = 200; $rf_genderid = NULL; $rt_genderid = NULL;
$o_maritalid = NULL; $t_maritalid = NULL; $ft_maritalid = 200; $rf_maritalid = NULL; $rt_maritalid = NULL;
$o_numofchild = NULL; $t_numofchild = NULL; $ft_numofchild = 200; $rf_numofchild = NULL; $rt_numofchild = NULL;
$o_burdofchild = NULL; $t_burdofchild = NULL; $ft_burdofchild = 200; $rf_burdofchild = NULL; $rt_burdofchild = NULL;
$o_email = NULL; $t_email = NULL; $ft_email = 200; $rf_email = NULL; $rt_email = NULL;
$o_hometelp = NULL; $t_hometelp = NULL; $ft_hometelp = 200; $rf_hometelp = NULL; $rt_hometelp = NULL;
$o_homehp = NULL; $t_homehp = NULL; $ft_homehp = 200; $rf_homehp = NULL; $rt_homehp = NULL;
$o_homefax = NULL; $t_homefax = NULL; $ft_homefax = 200; $rf_homefax = NULL; $rt_homefax = NULL;
$o_age = NULL; $t_age = NULL; $ft_age = 3; $rf_age = NULL; $rt_age = NULL;
$o_nationality = NULL; $t_nationality = NULL; $ft_nationality = 200; $rf_nationality = NULL; $rt_nationality = NULL;
$o_ethnic = NULL; $t_ethnic = NULL; $ft_ethnic = 200; $rf_ethnic = NULL; $rt_ethnic = NULL;
$o_drvlicenseid = NULL; $t_drvlicenseid = NULL; $ft_drvlicenseid = 200; $rf_drvlicenseid = NULL; $rt_drvlicenseid = NULL;
$o_citizenid = NULL; $t_citizenid = NULL; $ft_citizenid = 200; $rf_citizenid = NULL; $rt_citizenid = NULL;
$o_blindcolor = NULL; $t_blindcolor = NULL; $ft_blindcolor = 200; $rf_blindcolor = NULL; $rt_blindcolor = NULL;
$o_reason = NULL; $t_reason = NULL; $ft_reason = 200; $rf_reason = NULL; $rt_reason = NULL;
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
<div style="padding-right:10px;">
  <p><span class="organization">Recruitment -&gt; Applicant Pending Report</span></p>
</div>
<br />
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri; ?>?menu=rptrctpendingarpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri; ?>?menu=rptrctpendingarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri; ?>?menu=rptrctpendingarpt.php&export=word">Export to Word</a>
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
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Recruit ID
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Recruit ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Citizen ID</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Citizen ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">Name</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Religion
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Religion</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Gender
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Gender</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Marital
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Marital</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Email
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Email</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Home Telp
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Home Telp</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Home HP
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Home HP</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Nationality
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Nationality</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Ethnic
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Ethnic</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Drive License
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Drive License</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Blind Color
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Blind Color</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader">
		Reason
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Reason</td>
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
<?php
	if($x_requestid != $requestid){
		$requestid=$x_requestid;
		echo "<tr>
		<td style='background:#F3F3F3; height: 25px; font-weight:bold' colspan='14'>Request ID : $requestid</td>
		</tr>";		
	}
?>
	<tr>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_citizenid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_firstname)." ".ewrpt_ViewValue($x_midname).ewrpt_ViewValue($x_lastname) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php 
$relid=@explode(",", ewrpt_ViewValue($x_relid));
echo $relid[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php
$genderid=@explode(",", ewrpt_ViewValue($x_genderid));
echo $genderid[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php
$marital=@explode(",", ewrpt_ViewValue($x_maritalid));
echo $marital[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_email) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_hometelp) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_homehp) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_nationality) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_ethnic) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_drvlicenseid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php 
if(strtolower(ewrpt_ViewValue($x_blindcolor)) == "c"){
	echo "Yes";
}else if(strtolower(ewrpt_ViewValue($x_blindcolor)) == "u"){
	echo "No";
}
?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_reason) ?>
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
<form action="<?php echo $uri; ?>?menu=rptrctrejectarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $uri; ?>?menu=rptrctrejectarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $uri; ?>?menu=rptrctrejectarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $uri; ?>?menu=rptrctrejectarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $uri; ?>?menu=rptrctrejectarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		$GLOBALS['x_birthday'] = $rs->fields('birthday');
		$GLOBALS['x_hometown'] = $rs->fields('hometown');
		$GLOBALS['x_relid'] = $rs->fields('relid');
		$GLOBALS['x_genderid'] = $rs->fields('genderid');
		$GLOBALS['x_address1'] = $rs->fields('address1');
		$GLOBALS['x_city1'] = $rs->fields('city1');
		$GLOBALS['x_province1'] = $rs->fields('province1');
		$GLOBALS['x_postcode1'] = $rs->fields('postcode1');
		$GLOBALS['x_address2'] = $rs->fields('address2');
		$GLOBALS['x_city2'] = $rs->fields('city2');
		$GLOBALS['x_province2'] = $rs->fields('province2');
		$GLOBALS['x_postcode2'] = $rs->fields('postcode2');
		$GLOBALS['x_maritalid'] = $rs->fields('maritalid');
		$GLOBALS['x_numofchild'] = $rs->fields('numofchild');
		$GLOBALS['x_burdofchild'] = $rs->fields('burdofchild');
		$GLOBALS['x_email'] = $rs->fields('email');
		$GLOBALS['x_hometelp'] = $rs->fields('hometelp');
		$GLOBALS['x_homehp'] = $rs->fields('homehp');
		$GLOBALS['x_homefax'] = $rs->fields('homefax');
		$GLOBALS['x_age'] = $rs->fields('age');
		$GLOBALS['x_weight'] = $rs->fields('weight');
		$GLOBALS['x_height'] = $rs->fields('height');
		$GLOBALS['x_blood'] = $rs->fields('blood');
		$GLOBALS['x_nationality'] = $rs->fields('nationality');
		$GLOBALS['x_ethnic'] = $rs->fields('ethnic');
		$GLOBALS['x_drvlicenseid'] = $rs->fields('drvlicenseid');
		$GLOBALS['x_citizenid'] = $rs->fields('citizenid');
		$GLOBALS['x_blindcolor'] = $rs->fields('blindcolor');
		$GLOBALS['x_flags'] = $rs->fields('flags');
		$GLOBALS['x_requestid'] = $rs->fields('requestid');
		$GLOBALS['x_reason'] = $rs->fields('reason');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_midname'];
		$val[4] = $GLOBALS['x_lastname'];
		$val[5] = $GLOBALS['x_relid'];
		$val[6] = $GLOBALS['x_genderid'];
		$val[7] = $GLOBALS['x_maritalid'];
		$val[8] = $GLOBALS['x_numofchild'];
		$val[9] = $GLOBALS['x_burdofchild'];
		$val[10] = $GLOBALS['x_email'];
		$val[11] = $GLOBALS['x_hometelp'];
		$val[12] = $GLOBALS['x_homehp'];
		$val[13] = $GLOBALS['x_homefax'];
		$val[14] = $GLOBALS['x_age'];
		$val[15] = $GLOBALS['x_nationality'];
		$val[16] = $GLOBALS['x_ethnic'];
		$val[17] = $GLOBALS['x_drvlicenseid'];
		$val[18] = $GLOBALS['x_citizenid'];
		$val[19] = $GLOBALS['x_blindcolor'];
		$val[20] = $GLOBALS['x_reason'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_midname'] = "";
		$GLOBALS['x_lastname'] = "";
		$GLOBALS['x_birthday'] = "";
		$GLOBALS['x_hometown'] = "";
		$GLOBALS['x_relid'] = "";
		$GLOBALS['x_genderid'] = "";
		$GLOBALS['x_address1'] = "";
		$GLOBALS['x_city1'] = "";
		$GLOBALS['x_province1'] = "";
		$GLOBALS['x_postcode1'] = "";
		$GLOBALS['x_address2'] = "";
		$GLOBALS['x_city2'] = "";
		$GLOBALS['x_province2'] = "";
		$GLOBALS['x_postcode2'] = "";
		$GLOBALS['x_maritalid'] = "";
		$GLOBALS['x_numofchild'] = "";
		$GLOBALS['x_burdofchild'] = "";
		$GLOBALS['x_email'] = "";
		$GLOBALS['x_hometelp'] = "";
		$GLOBALS['x_homehp'] = "";
		$GLOBALS['x_homefax'] = "";
		$GLOBALS['x_age'] = "";
		$GLOBALS['x_weight'] = "";
		$GLOBALS['x_height'] = "";
		$GLOBALS['x_blood'] = "";
		$GLOBALS['x_nationality'] = "";
		$GLOBALS['x_ethnic'] = "";
		$GLOBALS['x_drvlicenseid'] = "";
		$GLOBALS['x_citizenid'] = "";
		$GLOBALS['x_blindcolor'] = "";
		$GLOBALS['x_flags'] = "";
		$GLOBALS['x_requestid'] = "";
		$GLOBALS['x_reason'] = "";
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
				$nDisplayGrps = 3; // Non-numeric, load default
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
			$nDisplayGrps = 3; // Load default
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
			$_SESSION["sort_tbrctpersinfa_empid"] = "";
			$_SESSION["sort_tbrctpersinfa_firstname"] = "";
			$_SESSION["sort_tbrctpersinfa_midname"] = "";
			$_SESSION["sort_tbrctpersinfa_lastname"] = "";
			$_SESSION["sort_tbrctpersinfa_relid"] = "";
			$_SESSION["sort_tbrctpersinfa_genderid"] = "";
			$_SESSION["sort_tbrctpersinfa_maritalid"] = "";
			$_SESSION["sort_tbrctpersinfa_numofchild"] = "";
			$_SESSION["sort_tbrctpersinfa_burdofchild"] = "";
			$_SESSION["sort_tbrctpersinfa_email"] = "";
			$_SESSION["sort_tbrctpersinfa_hometelp"] = "";
			$_SESSION["sort_tbrctpersinfa_homehp"] = "";
			$_SESSION["sort_tbrctpersinfa_homefax"] = "";
			$_SESSION["sort_tbrctpersinfa_age"] = "";
			$_SESSION["sort_tbrctpersinfa_nationality"] = "";
			$_SESSION["sort_tbrctpersinfa_ethnic"] = "";
			$_SESSION["sort_tbrctpersinfa_drvlicenseid"] = "";
			$_SESSION["sort_tbrctpersinfa_citizenid"] = "";
			$_SESSION["sort_tbrctpersinfa_blindcolor"] = "";
			$_SESSION["sort_tbrctpersinfa_reason"] = "";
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