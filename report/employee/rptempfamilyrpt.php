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
<?php include "function_file/function_cookies.php"; ?>
<?php
// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptempfamilya", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptempfamilya_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptempfamilya_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptempfamilya_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptempfamilya_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptempfamilya_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`tbempinfa`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT DISTINCT(`empid`), CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) AS `fullname`, `firsttitle`, `edutitle`, `companyid`,  `divisionid`, `deptid`, `positionid`, `titleid` FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = getMyCookies("queryemp");
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";//TRIM(CONCAT(TRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";
$af_empid = NULL; // Popup filter for empid
$af_fullname = NULL; // Popup filter for firstname
$af_companyid = NULL; // Popup filter for companyid
$af_divisionid = NULL; // Popup filter for divisionid
$af_deptid = NULL; // Popup filter for deptid
$af_titleid = NULL; // Popup filter for titleid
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
$x_fullname = NULL;
$x_companyid = NULL;
$x_divisionid = NULL;
$x_deptid = NULL;
$x_titleid = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_fullname = NULL; $t_fullname = NULL; $ft_fullname = 200; $rf_fullname = NULL; $rt_fullname = NULL;
$o_companyid = NULL; $t_companyid = NULL; $ft_companyid = 200; $rf_companyid = NULL; $rt_companyid = NULL;
$o_divisionid = NULL; $t_divisionid = NULL; $ft_divisionid = 200; $rf_divisionid = NULL; $rt_divisionid = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 14;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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
var EW_REPORT_DATE_SEPARATOR = "-";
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
<span class="organization" style="font-size:12px">Family Report Employee</span><br /><br />
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&export=word">Export to Word</a>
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
	$query="SELECT `status_family` FROM `tbempfamilya` WHERE `empid`='{$x_empid}'";
	
	$mysql=sql_query($query);
	$parents=0; $siblings=0; $spouse=0; $childrens=0; $total_family=0;
	while($r=sql_fetch_array($mysql)){
		$status=strtolower($r["status_family"]);
		if($status == "father" || $status == "mother"):
			$parents++;
		elseif($status == "siblings"):
			$siblings++;
		elseif($status == "husband" || $status == "wife"):
			$spouse++;
		elseif($status == "children"):
			$childrens++;
		endif;	
		
		$total_family++;
	}
	
	if(@$sExport <> ""){
		$border1="background-color:#ACB5FD; border:1px solid #000;"; 
		$border2="border:1px solid #000;";
		$fs="mso-number-format:\@";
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
		Total Family
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Total Family</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Parents
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Parents</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Siblings
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Siblings</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Husband/Wife
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Husband/Wife</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		Children
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Children</td>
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
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color.' '.$fs;?>">
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
		<?php //echo ewrpt_ViewValue($x_firsttitle) ?>
			<?php //if($x_firsttitle<>""){echo ".";}?>
<?php echo ewrpt_ViewValue($x_fullname) ?>
<?php //if($x_edutitle<>""){echo ".";}?>
			<?php //echo ewrpt_ViewValue($x_edutitle) ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php 
$company=@explode(",", $x_companyid);
echo $company[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php 
$division=@explode(",", $x_divisionid);
echo $division[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php
$dept=@explode(",", $x_deptid);
echo $dept[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php
$title=@explode(",", $x_titleid);
echo $title[1];
?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $total_family ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $parents ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $siblings ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $spouse ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
<?php echo $childrens ?>
</td>
	</tr>
    <?php 
		$select = "select * from `tbempfamilya` WHERE `empid`='$x_empid' and `status_family` IN ('Wife', 'Husband', 'Children')
					ORDER BY `born` DESC";
		$qselect = @mysql_query($select);
		$count = @mysql_num_rows($qselect);
		if($count > 0){
	?>
    <tr>
    	<td style="<?php echo $border2.' '.$color.' '.$fs;?> background: #F0F0F0; border: none;" rowspan="<?php echo ($count + 2);?>">&nbsp;</td> 
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
		No
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>No</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" colspan="3">
		Family Name
		</td>
<?php } else { ?>
		<td class="ewTableHeader" colspan="3">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Family Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" colspan="3">
		Family Status
		</td>
<?php } else { ?>
		<td class="ewTableHeader" colspan="3">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Family Status</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" colspan="3">
		Age
		</td>
<?php } else { ?>
		<td class="ewTableHeader" colspan="3">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Age</td>
			</tr></table>
		</td>
<?php } ?>
	</tr>
    <?php 
		} 
		$nn=0;
		while($list = @mysql_fetch_array($qselect)){
			$nn++;
	?>
    <tr>
		<td<?php echo $sItemRowClass; ?> align="right" style="<?php echo $border2.' '.$color;?>">
<?php echo $nn; ?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" colspan="3">
<?php echo $list["name_family"];?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" colspan="3">
<?php echo $list["status_family"];?>
</td>
		<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" colspan="3">
<?php 
if($list["born"] == "0000-00-00" || $list["born"] == ""){
	$tanggal="---";
}else{
	$tanggal = floor((strtotime(date("Y-m-d")) - strtotime($list["born"])) / (86400 * 365));
	echo $tanggal;
}
?>
</td>
	</tr>
    <?php 
		} 
	if($count > 0){
?>
	<tr>
		<td style="background: #F0F0F0; height: 5px; border: none;" colspan="10"></td> 
    </tr>
<?php
		}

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
<form action="employee_report.php?menu=rptempfamilyrpt.php&page=1" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptempfamilyrpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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

	//echo "sql (GetCnt): " . convert_query($sql) . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
 //convert_query($wrksql);
	//echo "wrksql: (rsgrp)" . convert_query($sSql) . "<br>";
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
		$GLOBALS['x_fullname'] = $rs->fields('fullname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_firsttitle'] = $rs->fields('firsttitle');
		$GLOBALS['x_edutitle'] = $rs->fields('edutitle');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_fullname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_divisionid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_titleid'];
		$val[7] = $GLOBALS['x_firsttitle'];
		$val[8] = $GLOBALS['x_edutitle'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_fullname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_divisionid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_firsttitle'] = "";
		$GLOBALS['x_edutitle'] = "";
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
			$_SESSION["sort_rptempfamilya_empid"] = "";
			$_SESSION["sort_rptempfamilya_fullname"] = "";
			$_SESSION["sort_rptempfamilya_companyid"] = "";
			$_SESSION["sort_rptempfamilya_divisionid"] = "";
			$_SESSION["sort_rptempfamilya_deptid"] = "";
			$_SESSION["sort_rptempfamilya_titleid"] = "";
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
